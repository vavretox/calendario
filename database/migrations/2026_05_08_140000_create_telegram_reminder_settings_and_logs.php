<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('event_telegram_reminder_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('reminder_key', 40);
            $table->timestamp('sent_at');
            $table->timestamps();
            $table->unique(['event_id', 'reminder_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_telegram_reminder_logs');
        Schema::dropIfExists('app_settings');
    }
};
