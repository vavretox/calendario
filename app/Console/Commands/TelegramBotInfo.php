<?php

namespace App\Console\Commands;

use App\Services\TelegramService;
use Illuminate\Console\Command;
use Throwable;

class TelegramBotInfo extends Command
{
    protected $signature = 'telegram:bot-info';

    protected $description = 'Muestra información del bot de Telegram sin exponer el token.';

    public function handle(TelegramService $telegram): int
    {
        try {
            $bot = $telegram->getBotInfo();
            $webhook = $telegram->getWebhookInfo();
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->table(['Campo', 'Valor'], [
            ['ID', $bot['id'] ?? ''],
            ['Nombre', $bot['first_name'] ?? ''],
            ['Usuario', '@'.($bot['username'] ?? '')],
            ['Webhook URL', $webhook['url'] ?: '(sin webhook)'],
            ['Updates pendientes', $webhook['pending_update_count'] ?? 0],
        ]);

        return self::SUCCESS;
    }
}
