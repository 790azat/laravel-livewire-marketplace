<?php

namespace App\Support;

use App\Support\Store\Store;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Visitor chats. Each conversation is its own document ("chat-<id>"),
 * plus a small index ("chats") for the admin list.
 */
class Chat
{
    public const FAQ = [
        ['доставк', 'Доставляем бесплатно от 3 000 ₽, обычно на следующий день. 🚚'],
        ['возврат|вернуть', 'Вернуть товар можно в течение 30 дней, без объяснения причин. ↩️'],
        ['промокод|скидк', 'Промокод DEMO10 даёт −10% на весь заказ, а LARAVEL даёт −15%. 🎉'],
        ['оплат|карт', 'Оплатить можно картой онлайн или при получении. 💳'],
        ['гарант', 'На всю технику действует гарантия 1 год. 🛡️'],
        ['заказ|статус', 'Подскажите номер заказа (например, MM-1001), и оператор проверит статус.'],
    ];

    public const GREETING = 'Здравствуйте! 👋 Я бот Мини-Маркета. Спросите про доставку, оплату, возврат или промокоды, а если нужен человек, оператор ответит прямо здесь.';

    public const FALLBACK = 'Спасибо! Передал ваше сообщение оператору, он ответит здесь в ближайшее время. 🙌';

    /** The visitor's chat id from the session, created when $create is true. */
    public static function currentId(bool $create = false): ?string
    {
        if (! session()->has('chat_id') && $create) {
            session(['chat_id' => Str::lower(Str::random(10))]);
        }

        return session('chat_id');
    }

    public static function find(string $id): ?array
    {
        $chat = Store::get("chat-{$id}", fn () => []);

        return $chat ?: null;
    }

    public static function messages(?string $id): array
    {
        return $id ? (self::find($id)['messages'] ?? []) : [];
    }

    /** Store a visitor message, answer with the bot and notify Telegram. */
    public static function visitorSays(string $id, string $text): void
    {
        $chat = self::find($id) ?? ['id' => $id, 'created_at' => now()->toIso8601String(), 'messages' => []];
        $first = $chat['messages'] === [];

        $chat['messages'][] = self::message('visitor', $text);

        $answer = self::botAnswer($text);
        $lastBot = collect($chat['messages'])->where('from', 'bot')->last()['text'] ?? null;
        if ($answer) {
            $chat['messages'][] = self::message('bot', $answer);
        } elseif ($first || $lastBot !== self::FALLBACK) {
            $chat['messages'][] = self::message('bot', self::FALLBACK);
        }

        self::save($chat, unread: true);
        Telegram::notifyVisitorMessage($id, $text);
    }

    /** Store an operator reply (from the admin panel or Telegram). */
    public static function operatorSays(string $id, string $text): bool
    {
        $chat = self::find($id);
        if (! $chat) {
            return false;
        }
        $chat['messages'][] = self::message('admin', $text);
        self::save($chat, unread: false);

        return true;
    }

    public static function botAnswer(string $text): ?string
    {
        foreach (self::FAQ as [$pattern, $answer]) {
            if (preg_match('/'.$pattern.'/iu', $text)) {
                return $answer;
            }
        }

        return null;
    }

    /** Conversations for the admin, newest first. */
    public static function index(): Collection
    {
        return collect(Store::get('chats', fn () => []))->sortByDesc('updated_at')->values();
    }

    public static function markRead(string $id): void
    {
        $index = Store::get('chats', fn () => []);
        if (($index[$id]['unread'] ?? 0) > 0) {
            $index[$id]['unread'] = 0;
            Store::put('chats', $index);
        }
    }

    private static function message(string $from, string $text): array
    {
        return ['from' => $from, 'text' => $text, 'at' => now()->toIso8601String()];
    }

    private static function save(array $chat, bool $unread): void
    {
        $chat['updated_at'] = now()->toIso8601String();
        Store::put("chat-{$chat['id']}", $chat);

        $index = Store::get('chats', fn () => []);
        $last = end($chat['messages']);
        $lastVisitor = collect($chat['messages'])->where('from', 'visitor')->last();
        $index[$chat['id']] = [
            'id' => $chat['id'],
            'last' => Str::limit(($lastVisitor ?? $last)['text'], 80),
            'count' => count($chat['messages']),
            'unread' => $unread ? ($index[$chat['id']]['unread'] ?? 0) + 1 : 0,
            'updated_at' => $chat['updated_at'],
        ];
        Store::put('chats', $index);
    }
}
