<?php

namespace App\Support;

use Illuminate\Support\Facades\Hash;

class Admin
{
    public static function email(): string
    {
        return (string) config('marketplace.admin.email');
    }

    public static function attempt(string $email, string $password): bool
    {
        $hash = config('marketplace.admin.password_hash');

        // Without a configured hash only local/testing environments accept "password".
        if (! $hash) {
            if (! app()->environment('local', 'testing')) {
                return false;
            }
            $hash = Hash::make('password');
        }

        $ok = hash_equals(mb_strtolower(self::email()), mb_strtolower(trim($email)))
            && Hash::check($password, $hash);

        if ($ok) {
            session()->regenerate();
            session(['admin' => true]);
        }

        return $ok;
    }

    public static function check(): bool
    {
        return session('admin') === true;
    }

    public static function logout(): void
    {
        session()->forget('admin');
        session()->regenerate();
    }
}
