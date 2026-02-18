<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('machine_alarm_logs', function (Blueprint $table) {
            $table->string('status')->nullable()->index()->after('source_device_id'); // OPEN/IN_PROGRESS/CLOSED
            $table->string('handled_by_role')->nullable()->after('status');
            $table->text('note')->nullable()->after('handled_by_role');

            $table->timestamp('opened_at')->nullable()->after('note');
            $table->timestamp('in_progress_at')->nullable()->after('opened_at');
            $table->timestamp('closed_at')->nullable()->after('in_progress_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('machine_alarm_logs', function (Blueprint $table) {
            //
        });
    }
};
