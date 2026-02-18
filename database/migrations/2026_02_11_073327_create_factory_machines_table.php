<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('factory_machines', function (Blueprint $table) {
        $table->id();
        $table->string('code', 50)->unique();              // INJ-01
        $table->string('name', 120);                      // Injection 1
        $table->string('location', 120)->nullable();      // Line A
        $table->string('esp_device_id', 50)->unique();    // ESP_A_01
        $table->string('nfc_uid', 50)->unique();          // UID NFC tag
        $table->enum('status', ['idle','open','in_progress','closed'])
              ->default('idle');
        $table->timestamp('last_alarm_at')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('factory_machines');
    }
};
