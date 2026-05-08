<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use App\Services\TelegramReminderSettings;
use App\Services\TelegramService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Throwable;

class TelegramOperationsController extends Controller
{
    public function index(TelegramReminderSettings $settingsService): View
    {
        $now = now();
        $minutes = (int) config('services.telegram.reminder_minutes', 30);
        $stages = $settingsService->stages();

        $stats = [
            'botConfigured' => (bool) config('services.telegram.bot_token'),
            'lastRunAt' => Cache::get('telegram_reminders.last_run_at'),
            'lastSuccessAt' => Cache::get('telegram_reminders.last_success_at'),
            'lastSentCount' => Cache::get('telegram_reminders.last_sent_count', 0),
            'lastErrorCount' => Cache::get('telegram_reminders.last_error_count', 0),
            'lastError' => Cache::get('telegram_reminders.last_error'),
            'windowMinutes' => $minutes,
        ];

        $users = User::query()
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'telegram_chat_id', 'notify_telegram']);

        $readyUsers = $users
            ->filter(fn (User $user): bool => $user->notify_telegram && (bool) $user->telegram_chat_id)
            ->values();

        $pendingUsers = $users
            ->reject(fn (User $user): bool => $user->notify_telegram && (bool) $user->telegram_chat_id)
            ->values();

        $upcomingEvents = Event::query()
            ->with(['user', 'reminderRecipients'])
            ->where('event_type', 'event')
            ->whereBetween('start_date', [$now, $now->copy()->addMinutes($minutes)])
            ->orderBy('start_date')
            ->limit(10)
            ->get()
            ->map(function (Event $event): array {
                $recipients = collect([$event->user])
                    ->merge($event->reminderRecipients)
                    ->filter(fn ($user): bool => $user && $user->notify_telegram && (bool) $user->telegram_chat_id)
                    ->unique('id')
                    ->values();

                return [
                    'title' => $event->title,
                    'startsAt' => $event->start_date,
                    'recipients' => $recipients,
                ];
            });

        return view('telegram.index', compact('stats', 'readyUsers', 'pendingUsers', 'upcomingEvents', 'stages'));
    }

    public function updateMessages(Request $request, TelegramReminderSettings $settings): RedirectResponse
    {
        $validated = $request->validate([
            'stages' => ['required', 'array'],
            'stages.*.enabled' => ['nullable', 'boolean'],
            'stages.*.template' => ['required', 'string', 'max:2000'],
        ]);

        $settings->update($validated['stages']);

        return back()->with('success', 'Mensajes de Telegram actualizados.');
    }

    public function sendTest(Request $request, TelegramService $telegram): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $user = User::findOrFail($validated['user_id']);

        if (! $user->notify_telegram || ! $user->telegram_chat_id) {
            return back()->with('error', 'El usuario seleccionado no tiene Telegram activo.');
        }

        try {
            $telegram->sendMessage(
                $user->telegram_chat_id,
                '<b>Prueba de Telegram</b>'."\n".'El sistema de calendario puede enviar recordatorios correctamente.'
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'No se pudo enviar la prueba: '.$exception->getMessage());
        }

        return back()->with('success', 'Mensaje de prueba enviado a '.$user->name.'.');
    }
}
