<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class TelegramService
{
    /**
     * @throws RuntimeException
     */
    public function sendMessage(string $chatId, string $message): void
    {
        $token = config('services.telegram.bot_token');

        $this->ensureTokenIsConfigured($token);

        Http::asJson()
            ->timeout(10)
            ->post($this->endpoint($token, 'sendMessage'), [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ])
            ->throw();
    }

    public function getUpdates(): array
    {
        $token = config('services.telegram.bot_token');

        $this->ensureTokenIsConfigured($token);

        return Http::timeout(10)
            ->get($this->endpoint($token, 'getUpdates'))
            ->throw()
            ->json('result', []);
    }

    public function getBotInfo(): array
    {
        $token = config('services.telegram.bot_token');

        $this->ensureTokenIsConfigured($token);

        return Http::timeout(10)
            ->get($this->endpoint($token, 'getMe'))
            ->throw()
            ->json('result', []);
    }

    public function getWebhookInfo(): array
    {
        $token = config('services.telegram.bot_token');

        $this->ensureTokenIsConfigured($token);

        return Http::timeout(10)
            ->get($this->endpoint($token, 'getWebhookInfo'))
            ->throw()
            ->json('result', []);
    }

    private function ensureTokenIsConfigured(?string $token): void
    {
        if (! $token) {
            throw new RuntimeException('Falta configurar TELEGRAM_BOT_TOKEN.');
        }
    }

    private function endpoint(string $token, string $method): string
    {
        return rtrim(config('services.telegram.api_url'), '/')."/bot{$token}/{$method}";
    }
}
