<?php

namespace App\Support;

use App\Support\Store\Store;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * The shop owner's own Telegram bot: visitor messages go to their chat,
 * and their replies (Reply to a notification) come back via the webhook.
 */
class Telegram
{
    public static function settings(): array
    {
        return Store::get('settings', fn () => []) + [
            'telegram_token' => null,
            'telegram_bot' => null,
            'telegram_chat_id' => null,
            'telegram_secret' => null,
        ];
    }

    public static function connected(): bool
    {
        $s = self::settings();

        return $s['telegram_token'] && $s['telegram_chat_id'];
    }

    public static function saveSettings(array $values): void
    {
        Store::put('settings', array_merge(self::settings(), $values));
    }

    /** Call a Bot API method; throws with Telegram's own description on failure. */
    public static function api(string $method, array $params = [], ?string $token = null): mixed
    {
        $token ??= self::settings()['telegram_token'];
        if (! $token) {
            throw new RuntimeException('Токен бота не задан');
        }

        $response = Http::timeout(10)->asJson()->post("https://api.telegram.org/bot{$token}/{$method}", $params);
        if (! $response->json('ok')) {
            throw new RuntimeException($response->json('description') ?? "Telegram: HTTP {$response->status()}");
        }

        return $response->json('result');
    }

    /** Checks a token with getMe and stores it; returns the bot's @username. */
    public static function connectToken(string $token): string
    {
        $me = self::api('getMe', [], $token);
        self::saveSettings([
            'telegram_token' => $token,
            'telegram_bot' => $me['username'],
            'telegram_chat_id' => null,
            'telegram_secret' => Str::random(32),
        ]);

        return $me['username'];
    }

    /**
     * Finds the chat of whoever last wrote to the bot, saves it, points the
     * webhook at this site and sends a test message.
     */
    public static function linkChat(string $webhookUrl): array
    {
        self::api('deleteWebhook');
        $updates = self::api('getUpdates', ['limit' => 100]);
        $chat = collect($updates)->map(fn ($u) => $u['message']['chat'] ?? null)->filter()->last();
        if (! $chat) {
            throw new RuntimeException('Сначала напишите своему боту в Telegram любое сообщение, например /start, и нажмите кнопку ещё раз.');
        }

        self::saveSettings(['telegram_chat_id' => $chat['id']]);
        self::api('setWebhook', [
            'url' => $webhookUrl,
            'secret_token' => self::settings()['telegram_secret'],
            'allowed_updates' => ['message'],
        ]);
        self::send("✅ Бот подключён к Мини-Маркету.\n\nСообщения посетителей будут приходить сюда. Чтобы ответить посетителю, нажмите «Ответить» (Reply) на его сообщении.");

        return $chat;
    }

    public static function disconnect(): void
    {
        try {
            self::api('deleteWebhook');
        } catch (\Throwable) {
            // The token may already be revoked; forget it anyway.
        }
        self::saveSettings(['telegram_token' => null, 'telegram_bot' => null, 'telegram_chat_id' => null, 'telegram_secret' => null]);
    }

    public static function send(string $text, ?int $replyTo = null): void
    {
        self::api('sendMessage', array_filter([
            'chat_id' => self::settings()['telegram_chat_id'],
            'text' => $text,
            'reply_to_message_id' => $replyTo,
        ]));
    }

    public static function notifyVisitorMessage(string $chatId, string $text): void
    {
        if (! self::connected()) {
            return;
        }
        try {
            self::send("💬 Посетитель #c{$chatId}\n\n{$text}\n\n↩️ Ответьте на это сообщение (Reply), и ответ появится в чате на сайте.");
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Handles an update from the webhook. */
    public static function handleUpdate(array $update): void
    {
        $message = $update['message'] ?? null;
        $s = self::settings();
        if (! $message || ! isset($message['text']) || (string) $message['chat']['id'] !== (string) $s['telegram_chat_id']) {
            return;
        }

        $quoted = $message['reply_to_message']['text'] ?? '';
        if (preg_match('/#c([a-z0-9]{10})/', $quoted, $m)) {
            $ok = Chat::operatorSays($m[1], $message['text']);
            self::send($ok ? '✓ Отправлено посетителю' : 'Не нашёл этот чат на сайте', $message['message_id']);

            return;
        }

        self::send('Чтобы ответить посетителю, нажмите «Ответить» (Reply) на его сообщении и напишите текст.', $message['message_id']);
    }
}
