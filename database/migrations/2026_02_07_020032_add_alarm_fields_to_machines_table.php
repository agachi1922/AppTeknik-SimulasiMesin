<?php

// database/migrations/xxxx_add_alarm_fields_to_machines_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::table('machines', function (Blueprint $table) {
      $table->boolean('alarm_on')->default(false)->after('is_active');
      $table->timestamp('alarm_started_at')->nullable()->after('alarm_on');
      $table->timestamp('alarm_last_event_at')->nullable()->after('alarm_started_at');
    });
  }
  public function down(): void {
    Schema::table('machines', function (Blueprint $table) {
      $table->dropColumn(['alarm_on','alarm_started_at','alarm_last_event_at']);
    });
  }
};
