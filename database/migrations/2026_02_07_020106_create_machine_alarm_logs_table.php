<?php

// database/migrations/xxxx_create_machine_alarm_logs_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('machine_alarm_logs', function (Blueprint $table) {
      $table->id();
      $table->foreignId('machine_id')->constrained('machines')->cascadeOnDelete();
      $table->string('trigger_event', 32)->nullable();      // CALL_TECH / TROUBLE / MANUAL
      $table->string('source_device_id', 32)->nullable();   // dari receiver_id atau transmitter id kalau mau
      $table->timestamp('started_at');
      $table->timestamp('ended_at')->nullable();
      $table->unsignedInteger('duration_seconds')->nullable();
      $table->foreignId('ticket_id')->nullable()->constrained('tickets')->nullOnDelete();
      $table->timestamps();
    });
  }

  public function down(): void {
    Schema::dropIfExists('machine_alarm_logs');
  }
};
