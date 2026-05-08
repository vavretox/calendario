<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\SharedCalendar;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(): View
    {
        $sharedCalendars = SharedCalendar::query()
            ->with('user:id,name')
            ->where('shared_with_user_id', Auth::id())
            ->orderBy('id')
            ->get()
            ->map(fn (SharedCalendar $shared): array => [
                'key' => 'user:'.$shared->user_id,
                'name' => $shared->user?->name ?? 'Calendario compartido',
                'color' => '#6366f1',
                'shared' => true,
                'permission' => $shared->permission,
            ]);

        $reminderUsers = User::query()
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'telegram_chat_id', 'notify_telegram'])
            ->map(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'telegramActive' => $user->notify_telegram && (bool) $user->telegram_chat_id,
            ]);

        $calendarSidebar = [
            'mine' => [
                [
                    'key' => 'user:'.Auth::id(),
                    'name' => Auth::user()?->name ?? 'Mi calendario',
                    'color' => '#f59e0b',
                    'shared' => false,
                    'permission' => 'edit',
                ],
            ],
            'shared' => $sharedCalendars,
        ];

        return view('calendar.index', compact('reminderUsers', 'calendarSidebar'));
    }

    public function getEvents(Request $request): JsonResponse
    {
        $userId = Auth::id();
        $start = $request->filled('start') ? Carbon::parse($request->query('start')) : null;
        $end = $request->filled('end') ? Carbon::parse($request->query('end')) : null;
        $sharedCalendars = SharedCalendar::where('shared_with_user_id', $userId)->get();
        $sharedByOwner = $sharedCalendars->keyBy('user_id');
        $ownerIds = collect([$userId])->merge($sharedCalendars->pluck('user_id'))->unique()->values();
        $todayIsVisible = $start && $end && $start->lte(now()) && $end->gte(now()->startOfDay());

        $events = Event::query()
            ->with(['user', 'reminderRecipients'])
            ->whereIn('user_id', $ownerIds)
            ->when($start && $end, function ($query) use ($start, $end, $todayIsVisible): void {
                $query->where(function ($dateQuery) use ($start, $end, $todayIsVisible): void {
                    $dateQuery->where(function ($overlapQuery) use ($start, $end): void {
                        $overlapQuery->where('start_date', '<', $end)
                            ->where('end_date', '>', $start);
                    });

                    if ($todayIsVisible) {
                        $dateQuery->orWhere(function ($taskQuery): void {
                            $taskQuery->where('event_type', 'task')
                                ->whereNull('completed_at')
                                ->whereNotNull('task_due_at')
                                ->where('task_due_at', '<', now()->startOfDay());
                        });
                    }
                });
            })
            ->orderBy('start_date')
            ->get();

        $events->each(function (Event $event) use ($userId, $sharedByOwner): void {
            if ($event->user_id !== $userId) {
                $shared = $sharedByOwner->get($event->user_id);
                $event->shared = true;
                $event->permission = $shared?->permission ?? 'view';
            }
        });

        return response()->json($this->formatEventsForCalendar($events));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'color' => ['nullable', 'string', 'max:20'],
            'all_day' => ['nullable', 'boolean'],
            'event_type' => ['nullable', Rule::in(['event', 'task'])],
            'task_due_at' => ['nullable', 'date'],
            'completed_at' => ['nullable', 'date'],
            'reminder_user_ids' => ['nullable', 'array'],
            'reminder_user_ids.*' => ['integer', Rule::exists('users', 'id')],
        ]);

        if (($validated['event_type'] ?? 'event') === 'task') {
            $validated['all_day'] = true;
            $validated['task_due_at'] = $validated['task_due_at'] ?? $validated['start_date'];
            $validated['end_date'] = $validated['end_date'] ?? $validated['start_date'];
        }

        $event = Event::create([
            ...Arr::except($validated, 'reminder_user_ids'),
            'user_id' => Auth::id(),
            'color' => $validated['color'] ?? (($validated['event_type'] ?? 'event') === 'task' ? '#16a34a' : '#4285f4'),
            'all_day' => $validated['all_day'] ?? false,
            'event_type' => $validated['event_type'] ?? 'event',
        ]);

        $event->reminderRecipients()->sync($validated['reminder_user_ids'] ?? []);

        return response()->json($this->formatEventForCalendar($event), 201);
    }

    public function update(Request $request, Event $event): JsonResponse
    {
        if ($event->user_id !== Auth::id()) {
            $shared = SharedCalendar::where('user_id', $event->user_id)
                ->where('shared_with_user_id', Auth::id())
                ->where('permission', 'edit')
                ->first();

            if (! $shared) {
                return response()->json(['error' => 'No autorizado'], 403);
            }
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'start_date' => ['sometimes', 'required', 'date'],
            'end_date' => ['sometimes', 'required', 'date'],
            'color' => ['nullable', 'string', 'max:20'],
            'all_day' => ['nullable', 'boolean'],
            'event_type' => ['nullable', Rule::in(['event', 'task'])],
            'task_due_at' => ['nullable', 'date'],
            'completed_at' => ['nullable', 'date'],
            'reminder_user_ids' => ['nullable', 'array'],
            'reminder_user_ids.*' => ['integer', Rule::exists('users', 'id')],
        ]);

        if (($validated['event_type'] ?? $event->event_type) === 'task') {
            $validated['all_day'] = true;
            $validated['task_due_at'] = $validated['task_due_at'] ?? ($validated['start_date'] ?? $event->task_due_at ?? $event->start_date);
            $validated['end_date'] = $validated['end_date'] ?? ($validated['start_date'] ?? $event->start_date);
        }

        if (
            array_key_exists('reminder_user_ids', $validated)
            || array_key_exists('start_date', $validated)
            || array_key_exists('end_date', $validated)
        ) {
            $event->forceFill(['telegram_notified_at' => null]);
            $event->telegramReminderLogs()->delete();
        }

        $event->update(Arr::except($validated, 'reminder_user_ids'));

        if (array_key_exists('reminder_user_ids', $validated)) {
            $event->reminderRecipients()->sync($validated['reminder_user_ids'] ?? []);
        }

        return response()->json($this->formatEventForCalendar($event));
    }

    public function destroy(Event $event): JsonResponse
    {
        if ($event->user_id !== Auth::id()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $event->delete();

        return response()->json(['message' => 'Evento eliminado']);
    }

    private function formatEventsForCalendar(Collection $events): array
    {
        return $events->map(fn (Event $event) => $this->formatEventForCalendar($event))->values()->all();
    }

    private function formatEventForCalendar(Event $event): array
    {
        $isTask = $event->event_type === 'task';
        $isCompleted = (bool) $event->completed_at;
        $dueDate = $event->task_due_at ?? $event->start_date;
        $startDate = $isTask ? $dueDate : $event->start_date;
        $endDate = $event->end_date;

        if ($isTask && ! $isCompleted && $startDate?->isPast()) {
            $startDate = now()->startOfDay();
            $endDate = now()->endOfDay();
        }

        return [
            'id' => $event->id,
            'title' => $isTask ? ($isCompleted ? '[x] ' : '[ ] ').$event->title : $event->title,
            'start' => $startDate?->toIso8601String(),
            'end' => $endDate?->toIso8601String(),
            'allDay' => $event->all_day || $isTask,
            'backgroundColor' => $event->color,
            'borderColor' => $event->color,
            'description' => $event->description,
            'location' => $event->location,
            'eventType' => $event->event_type,
            'taskDueAt' => $event->task_due_at?->toIso8601String(),
            'completedAt' => $event->completed_at?->toIso8601String(),
            'reminderUserIds' => $event->reminderRecipients->pluck('id')->all(),
            'calendarKey' => 'user:'.$event->user_id,
            'ownerId' => $event->user_id,
            'ownerName' => $event->user?->name,
            'shared' => (bool) ($event->shared ?? false),
            'permission' => $event->permission ?? 'edit',
        ];
    }
}
