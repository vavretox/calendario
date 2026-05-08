<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'start_date',
        'end_date',
        'location',
        'color',
        'all_day',
        'event_type',
        'task_due_at',
        'telegram_notified_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'all_day' => 'boolean',
            'task_due_at' => 'datetime',
            'telegram_notified_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reminderRecipients(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'event_reminder_recipients')->withTimestamps();
    }

    public function telegramReminderLogs(): HasMany
    {
        return $this->hasMany(EventTelegramReminderLog::class);
    }
}
