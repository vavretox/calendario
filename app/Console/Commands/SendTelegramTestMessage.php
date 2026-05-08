<?php

namespace App\Console\Commands;

use App\Services\TelegramService;
use Illuminate\Console\Command;
use Throwable;

class SendTelegramTestMessage extends Command
{
    protected $signature = 'telegram:test-message
        {chat_id : Chat ID de Telegram}
        {--message= : Mensaje personalizado}';

    protected $description = 'Envía un mensaje de prueba por Telegram.';

    public function handle(TelegramService $telegram): int
    {
        $message = $this->option('message') ?: 'Prueba local de Mi Calendario: Telegram está configurado correctamente.';

        try {
            $telegram->sendMessage((string) $this->argument('chat_id'), $message);
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info('Mensaje de prueba enviado.');

        return self::SUCCESS;
    }
}
