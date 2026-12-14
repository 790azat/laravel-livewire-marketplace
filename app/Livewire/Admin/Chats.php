<?php

namespace App\Livewire\Admin;

use App\Support\Chat;
use App\Support\Telegram;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::admin')]
#[Title('Чаты — Админ-панель')]
class Chats extends Component
{
    use AdminOnly;

    #[Url(as: 'chat', except: null)]
    public ?string $selected = null;

    public string $reply = '';

    public string $token = '';

    public ?string $telegramError = null;

    public function select(string $id): void
    {
        $this->selected = $id;
        $this->reset('reply');
    }

    public function send(): void
    {
        $text = trim($this->reply);
        if ($text === '' || ! $this->selected) {
            return;
        }
        Chat::operatorSays($this->selected, $text);
        $this->reset('reply');
    }

    public function saveToken(): void
    {
        $this->validate(['token' => ['required', 'regex:/^\d+:[A-Za-z0-9_-]{30,}$/']],
            ['required' => 'Вставьте токен от @BotFather', 'regex' => 'Не похоже на токен: он выглядит как 123456789:AA…']);

        $this->telegramError = null;
        try {
            $bot = Telegram::connectToken(trim($this->token));
            $this->reset('token');
            $this->dispatch('toast', message: "Бот @{$bot} найден. Теперь шаг 2");
        } catch (\Throwable $e) {
            $this->telegramError = 'Telegram не принял токен: '.$e->getMessage();
        }
    }

    public function linkChat(): void
    {
        $this->telegramError = null;
        try {
            Telegram::linkChat(route('telegram.webhook'));
            $this->dispatch('toast', message: 'Telegram подключён! Проверьте сообщение от бота');
        } catch (\Throwable $e) {
            $this->telegramError = $e->getMessage();
        }
    }

    public function sendTest(): void
    {
        $this->telegramError = null;
        try {
            Telegram::send('🔔 Тестовое сообщение из админ-панели Мини-Маркета');
            $this->dispatch('toast', message: 'Тестовое сообщение отправлено');
        } catch (\Throwable $e) {
            $this->telegramError = $e->getMessage();
        }
    }

    public function disconnect(): void
    {
        Telegram::disconnect();
        $this->dispatch('toast', message: 'Telegram отключён');
    }

    public function render()
    {
        if ($this->selected) {
            Chat::markRead($this->selected);
        }

        return view('livewire.admin.chats', [
            'chats' => Chat::index(),
            'messages' => $this->selected ? Chat::messages($this->selected) : [],
            'telegram' => Telegram::settings(),
        ]);
    }
}
