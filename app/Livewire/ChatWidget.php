<?php

namespace App\Livewire;

use App\Support\Chat;
use Livewire\Component;

class ChatWidget extends Component
{
    public bool $open = false;

    public string $text = '';

    public function toggle(): void
    {
        $this->open = ! $this->open;
    }

    public function ask(string $question): void
    {
        $this->text = $question;
        $this->send();
    }

    public function send(): void
    {
        $text = trim($this->text);
        if ($text === '') {
            return;
        }
        $this->validate(['text' => 'max:1000'], ['max' => 'Слишком длинное сообщение']);

        Chat::visitorSays(Chat::currentId(create: true), $text);
        $this->reset('text');
    }

    public function render()
    {
        return view('livewire.chat-widget', [
            'messages' => Chat::messages(Chat::currentId()),
        ]);
    }
}
