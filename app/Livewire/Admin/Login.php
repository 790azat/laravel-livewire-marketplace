<?php

namespace App\Livewire\Admin;

use App\Support\Admin;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::admin-auth')]
#[Title('Вход в админ-панель')]
class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public ?string $error = null;

    public function mount()
    {
        if (Admin::check()) {
            return $this->redirectRoute('admin.dashboard');
        }
    }

    public function login()
    {
        $key = 'admin-login:'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->error = 'Слишком много попыток. Подождите '.RateLimiter::availableIn($key).' сек.';

            return;
        }

        if (! Admin::attempt($this->email, $this->password)) {
            RateLimiter::hit($key, 60);
            usleep(400_000);
            $this->reset('password');
            $this->error = 'Неверный email или пароль';

            return;
        }

        RateLimiter::clear($key);

        return $this->redirectRoute('admin.dashboard');
    }

    public function render()
    {
        return view('livewire.admin.login');
    }
}
