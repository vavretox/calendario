<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TelegramReminderSettings
{
    public function stages(): Collection
    {
        $settings = DB::table('app_settings')
            ->where('key', 'like', 'telegram.reminder.%')
            ->pluck('value', 'key');

        return collect(config('services.telegram.reminder_stages', []))
            ->map(function (array $stage) use ($settings): array {
                $key = $stage['key'];

                return [
                    ...$stage,
                    'enabled' => $settings->get("telegram.reminder.{$key}.enabled", '1') === '1',
                    'template' => $settings->get("telegram.reminder.{$key}.template", $stage['template']),
                ];
            });
    }

    public function enabledStages(): Collection
    {
        return $this->stages()
            ->filter(fn (array $stage): bool => (bool) $stage['enabled'])
            ->values();
    }

    public function update(array $stages): void
    {
        foreach ($this->stages() as $stage) {
            $key = $stage['key'];
            $data = Arr::get($stages, $key, []);

            $this->set("telegram.reminder.{$key}.enabled", isset($data['enabled']) ? '1' : '0');
            $this->set("telegram.reminder.{$key}.template", (string) ($data['template'] ?? $stage['template']));
        }
    }

    public function render(Event $event, array $stage, int $minutesUntilStart): string
    {
        $startsAt = $event->start_date->timezone(config('app.timezone'));
        $endsAt = $event->end_date?->timezone(config('app.timezone'));
        $description = trim((string) $event->description);
        $location = trim((string) $event->location);
        $replacements = [
            '{titulo}' => e($event->title),
            '{descripcion}' => $description !== '' ? e($description) : 'Sin descripcion.',
            '{ubicacion}' => $location !== '' ? e($location) : 'Sin ubicacion.',
            '{fecha_inicio}' => $startsAt->format('d/m/Y'),
            '{hora_inicio}' => $startsAt->format('H:i'),
            '{fecha_fin}' => $endsAt?->format('d/m/Y') ?? '',
            '{hora_fin}' => $endsAt?->format('H:i') ?? '',
            '{minutos}' => (string) max(0, $minutesUntilStart),
        ];

        return strtr($stage['template'], $replacements);
    }

    private function set(string $key, string $value): void
    {
        DB::table('app_settings')->updateOrInsert(
            ['key' => $key],
            [
                'value' => $value,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
