<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Models\EventTelegramReminderLog;
use App\Services\TelegramReminderSettings;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Throwable;

class SendTelegramEventReminders extends Command
{
    protected $signature = 'calendar:send-telegram-reminders
        {--minutes= : Minutos hacia adelante para buscar eventos}
        {--dry-run : Muestra que enviaria sin llamar a Telegram}';

    protected $description = 'Envia recordatorios de eventos por Telegram segun etapas configuradas.';

    public function handle(TelegramService $telegram, TelegramReminderSettings $settings): int
    {
        $minutes = (int) ($this->option('minutes') ?: config('services.telegram.reminder_minutes', 60));
        $now = now();
        $limit = $now->copy()->addMinutes($minutes);
        $sentCount = 0;
        $errorCount = 0;
        $stages = $settings->enabledStages();

        Cache::put('telegram_reminders.last_run_at', $now);

        $events = Event::query()
            ->with(['user', 'reminderRecipients', 'telegramReminderLogs'])
            ->where('event_type', 'event')
            ->where(function ($query) use ($now, $limit): void {
                $query->whereBetween('start_date', [$now, $limit])
                    ->orWhere(function ($inProgressQuery) use ($now): void {
                        $inProgressQuery->where('start_date', '<=', $now)
                            ->where('end_date', '>=', $now);
                    });
            })
            ->orderBy('start_date')
            ->get();

        if ($events->isEmpty()) {
            Cache::put('telegram_reminders.last_success_at', now());
            Cache::put('telegram_reminders.last_sent_count', 0);
            Cache::put('telegram_reminders.last_error_count', 0);
            $this->info("No hay eventos por revisar en los proximos {$minutes} minutos.");

            return self::SUCCESS;
        }

        foreach ($events as $event) {
            $stage = $this->dueStage($event, $stages);

            if (! $stage) {
                continue;
            }

            $recipients = $this->recipientsFor($event);

            if ($recipients->isEmpty()) {
                $this->warn("El evento {$event->title} no tiene destinatarios con Telegram activo.");

                continue;
            }

            $minutesUntilStart = (int) $now->diffInMinutes($event->start_date, false);
            $message = $settings->render($event, $stage, $minutesUntilStart);

            if ($this->option('dry-run')) {
                $this->line("Se enviaria [{$stage['label']}] a ".$recipients->pluck('email')->implode(', ').": {$event->title}");
                $this->line($message);
                $this->newLine();

                continue;
            }

            try {
                foreach ($recipients as $recipient) {
                    $telegram->sendMessage($recipient->telegram_chat_id, $message);
                }

                $event->forceFill(['telegram_notified_at' => now()])->save();
                EventTelegramReminderLog::create([
                    'event_id' => $event->id,
                    'reminder_key' => $stage['key'],
                    'sent_at' => now(),
                ]);

                $sentCount++;
                $this->info("Notificado [{$stage['label']}]: {$event->title} (".$recipients->pluck('email')->implode(', ').')');
            } catch (Throwable $exception) {
                $errorCount++;
                Cache::put('telegram_reminders.last_error', $exception->getMessage());
                report($exception);
                $this->error("No se pudo notificar {$event->title}: {$exception->getMessage()}");
            }
        }

        Cache::put('telegram_reminders.last_success_at', now());
        Cache::put('telegram_reminders.last_sent_count', $sentCount);
        Cache::put('telegram_reminders.last_error_count', $errorCount);

        return self::SUCCESS;
    }

    private function dueStage(Event $event, Collection $stages): ?array
    {
        $sentKeys = $event->telegramReminderLogs->pluck('reminder_key');

        if ($event->start_date <= now() && $event->end_date >= now()) {
            $stage = $stages->firstWhere('key', 'in_progress');

            return $stage && ! $sentKeys->contains('in_progress') ? $stage : null;
        }

        $minutesUntilStart = (int) now()->diffInMinutes($event->start_date, false);

        if ($minutesUntilStart < 0) {
            return null;
        }

        $beforeStages = $stages
            ->filter(fn (array $stage): bool => $stage['minutes_before'] !== null)
            ->sortBy('minutes_before')
            ->values();

        foreach ($beforeStages as $stage) {
            if ($minutesUntilStart <= (int) $stage['minutes_before'] && ! $sentKeys->contains($stage['key'])) {
                return $stage;
            }
        }

        return null;
    }

    private function recipientsFor(Event $event): Collection
    {
        return collect([$event->user])
            ->merge($event->reminderRecipients)
            ->filter(fn ($user): bool => $user && $user->notify_telegram && (bool) $user->telegram_chat_id)
            ->unique('id')
            ->values();
    }
}
