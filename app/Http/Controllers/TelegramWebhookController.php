<?php

namespace App\Http\Controllers;

use App\Support\Telegram;
use Illuminate\Http\Request;

class TelegramWebhookController
{
    public function __invoke(Request $request)
    {
        $secret = Telegram::settings()['telegram_secret'];
        abort_unless($secret && hash_equals($secret, (string) $request->header('X-Telegram-Bot-Api-Secret-Token')), 403);

        try {
            Telegram::handleUpdate($request->json()->all());
        } catch (\Throwable $e) {
            report($e);
        }

        // Always 200, otherwise Telegram keeps retrying the same update.
        return response()->json(['ok' => true]);
    }
}
