<?php

namespace Tests\Feature;

use App\Livewire\Admin\Chats;
use App\Livewire\ChatWidget;
use App\Support\Chat;
use App\Support\Telegram;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class ChatTest extends TestCase
{
    private const TOKEN = '123456789:AAHdqTcvCH1vGWJxfSeofSAs0K5PALDsaw0';

    public function test_widget_bot_answers_and_admin_replies(): void
    {
        Http::fake();
        $this->get('/')->assertSeeLivewire(ChatWidget::class);

        Livewire::test(ChatWidget::class)
            ->call('toggle')->assertSee('Поддержка Мини-Маркета')
            ->call('ask', 'Доставка')->assertSee('Доставляем бесплатно')
            ->set('text', 'Хочу поговорить с человеком')->call('send')->assertSee(Chat::FALLBACK)
            ->set('text', 'Алло?')->call('send');

        $id = Chat::currentId();
        $messages = Chat::messages($id);
        $this->assertSame(['visitor', 'bot', 'visitor', 'bot', 'visitor'], array_column($messages, 'from'));
        $this->assertSame(3, Chat::index()->first()['unread']);
        Http::assertNothingSent(); // Telegram is not connected yet

        session(['admin' => true]);
        Livewire::test(Chats::class)->call('select', $id)->assertSee('Алло?')
            ->set('reply', 'Здравствуйте, чем помочь?')->call('send');
        $this->assertSame(0, Chat::index()->first()['unread']);

        Livewire::test(ChatWidget::class)->set('open', true)->assertSee('Здравствуйте, чем помочь?')->assertSee('Оператор');
    }

    public function test_telegram_connect_notify_and_reply(): void
    {
        session(['admin' => true]);
        Http::fake([
            '*/getMe' => Http::response(['ok' => true, 'result' => ['username' => 'shop_test_bot']]),
            '*/deleteWebhook' => Http::response(['ok' => true, 'result' => true]),
            '*/getUpdates' => Http::response(['ok' => true, 'result' => [['update_id' => 1, 'message' => ['message_id' => 5, 'chat' => ['id' => 777], 'text' => '/start']]]]),
            '*/setWebhook' => Http::response(['ok' => true, 'result' => true]),
            '*/sendMessage' => Http::response(['ok' => true, 'result' => ['message_id' => 9]]),
        ]);

        Livewire::test(Chats::class)
            ->set('token', 'nope')->call('saveToken')->assertHasErrors('token')
            ->set('token', self::TOKEN)->call('saveToken')->assertHasNoErrors()->assertSee('shop_test_bot')
            ->call('linkChat')->assertSet('telegramError', null)->assertSee('Подключён: @shop_test_bot');

        $settings = Telegram::settings();
        $this->assertSame(777, $settings['telegram_chat_id']);
        Http::assertSent(fn (Request $r) => str_ends_with($r->url(), '/setWebhook')
            && $r['url'] === route('telegram.webhook') && $r['secret_token'] === $settings['telegram_secret']);

        // A visitor message is forwarded to Telegram with the chat tag.
        Livewire::test(ChatWidget::class)->set('text', 'Есть ли размер M?')->call('send');
        $id = Chat::currentId();
        Http::assertSent(fn (Request $r) => str_ends_with($r->url(), '/sendMessage')
            && $r['chat_id'] === 777 && str_contains($r['text'], "#c{$id}") && str_contains($r['text'], 'Есть ли размер M?'));

        // Wrong secret is rejected.
        $update = ['message' => ['message_id' => 10, 'chat' => ['id' => 777], 'text' => 'Да, есть!',
            'reply_to_message' => ['text' => "💬 Посетитель #c{$id}\n\nЕсть ли размер M?"]]];
        $this->postJson('/telegram/webhook', $update, ['X-Telegram-Bot-Api-Secret-Token' => 'wrong'])->assertForbidden();

        // Another chat cannot answer visitors.
        $this->postJson('/telegram/webhook', ['message' => ['chat' => ['id' => 1]] + $update['message']], ['X-Telegram-Bot-Api-Secret-Token' => $settings['telegram_secret']])->assertOk();
        $this->assertNotContains('admin', array_column(Chat::messages($id), 'from'));

        $this->postJson('/telegram/webhook', $update, ['X-Telegram-Bot-Api-Secret-Token' => $settings['telegram_secret']])->assertOk();
        $this->assertSame('Да, есть!', collect(Chat::messages($id))->last()['text']);

        Livewire::test(Chats::class)->call('disconnect');
        $this->assertFalse(Telegram::connected());
    }

    public function test_telegram_link_needs_start_message(): void
    {
        session(['admin' => true]);
        Http::fake([
            '*/getMe' => Http::response(['ok' => true, 'result' => ['username' => 'shop_test_bot']]),
            '*/deleteWebhook' => Http::response(['ok' => true, 'result' => true]),
            '*/getUpdates' => Http::response(['ok' => true, 'result' => []]),
        ]);

        Livewire::test(Chats::class)->set('token', self::TOKEN)->call('saveToken')
            ->call('linkChat')->assertSee('Сначала напишите своему боту');
        $this->assertFalse(Telegram::connected());
    }

    public function test_admin_chats_page_needs_login(): void
    {
        $this->get('/admin/chats')->assertRedirect('/admin/login');
        session(['admin' => true]);
        $this->get('/admin/chats')->assertOk()->assertSee('Telegram-бот');
    }
}
