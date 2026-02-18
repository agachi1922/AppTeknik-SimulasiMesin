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
        Schema::table('machines', function (Blueprint $table) {
            $table->string('esp_device_id')->nullable()->after('lokasi');
            $table->string('nfc_uid')->nullable()->after('esp_device_id');
            $table->string('andon_status')->nullable()->index()->after('nfc_uid'); // open/in_progress/closed
            $table->timestamp('last_alarm_at')->nullable()->after('andon_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('machines', function (Blueprint $table) {
            //
        });
    }
};
