<?php

namespace App\Console\Commands;

use App\Services\TelegramService;
use Illuminate\Console\Command;
use Throwable;

class ListTelegramChats extends Command
{
    protected $signature = 'telegram:list-chats';

    protected $description = 'Lista los chat_id recientes obtenidos desde Telegram getUpdates.';

    public function handle(TelegramService $telegram): int
    {
        try {
            $updates = collect($telegram->getUpdates());
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $chats = $updates
            ->map(fn (array $update): ?array => $this->chatFromUpdate($update))
            ->filter()
            ->unique('id')
            ->values();

        if ($chats->isEmpty()) {
            $this->warn('No hay chats recientes. Escríbele primero un mensaje al bot, por ejemplo /start.');

            return self::SUCCESS;
        }

        $this->table(
            ['Chat ID', 'Tipo', 'Nombre'],
            $chats->map(fn (array $chat): array => [
                $chat['id'],
                $chat['type'] ?? '',
                trim(($chat['first_name'] ?? '').' '.($chat['last_name'] ?? '').' '.($chat['title'] ?? '')),
            ])->all()
        );

        return self::SUCCESS;
    }

    private function chatFromUpdate(array $update): ?array
    {
        return $update['message']['chat']
            ?? $update['edited_message']['chat']
            ?? $update['channel_post']['chat']
            ?? null;
    }
}
