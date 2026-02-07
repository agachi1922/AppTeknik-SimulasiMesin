<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('device_commands', function (Blueprint $table) {
            if (!Schema::hasColumn('device_commands', 'acked_at')) {
                $table->timestamp('acked_at')->nullable()->after('status');
            }
            // optional index biar poll cepat
            $table->index(['device_id', 'status', 'acked_at'], 'dc_device_status_acked_idx');
        });
    }

    public function down(): void
    {
        Schema::table('device_commands', function (Blueprint $table) {
            if (Schema::hasColumn('device_commands', 'acked_at')) {
                $table->dropColumn('acked_at');
            }
            $table->dropIndex('dc_device_status_acked_idx');
        });
    }
};
