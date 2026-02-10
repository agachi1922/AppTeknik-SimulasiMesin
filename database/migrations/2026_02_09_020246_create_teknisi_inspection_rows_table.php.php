<?php

// database/migrations/2026_02_09_000002_create_teknisi_inspection_rows_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('teknisi_inspection_rows', function (Blueprint $table) {
      $table->id();
      $table->foreignId('report_id')->constrained('teknisi_inspection_reports')->cascadeOnDelete();

      $table->time('jam')->nullable();

      // Temp Mould (T1..T4) — di form kiri terlihat T1-T4
      $table->decimal('mould_t1', 6, 2)->nullable();
      $table->decimal('mould_t2', 6, 2)->nullable();
      $table->decimal('mould_t3', 6, 2)->nullable();
      $table->decimal('mould_t4', 6, 2)->nullable();

      // Temp Barrel (T5..T8) — kalau di form kamu memang ada (biar lengkap)
      $table->decimal('barrel_t5', 6, 2)->nullable();
      $table->decimal('barrel_t6', 6, 2)->nullable();
      $table->decimal('barrel_t7', 6, 2)->nullable();
      $table->decimal('barrel_t8', 6, 2)->nullable();

      // Speed / Press
      $table->string('speed')->nullable();
      $table->string('press')->nullable();

      // Time: Inject / Cool / CT
      $table->string('time_inject')->nullable();
      $table->string('time_cool')->nullable();
      $table->string('time_ct')->nullable();

      // Produksi status (T/N/AG/GW/TL/S/R/BMS/BMO/HC)
      $table->string('produksi')->nullable();

      $table->timestamps();
      $table->index(['report_id', 'jam']);
    });
  }

  public function down(): void {
    Schema::dropIfExists('teknisi_inspection_rows');
  }
};
