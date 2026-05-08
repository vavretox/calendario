<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->timestamp('task_due_at')->nullable()->after('event_type');
        });

        DB::table('events')
            ->where('event_type', 'task')
            ->whereNull('task_due_at')
            ->update(['task_due_at' => DB::raw('start_date')]);
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('task_due_at');
        });
    }
};
