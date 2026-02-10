<?php

// database/migrations/2026_02_09_000001_create_teknisi_inspection_reports_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('teknisi_inspection_reports', function (Blueprint $table) {
      $table->id();
      $table->date('tanggal');
      $table->string('shift')->nullable(); // kalau mau: "Shift 1/2/3"
      $table->foreignId('mesin_id')->nullable()->constrained('machines')->nullOnDelete();

      $table->string('produk')->nullable();
      $table->string('bahan')->nullable();
      $table->string('inject_blowing_no')->nullable();
      $table->string('ct')->nullable(); // di form ada "CT:" kanan atas (opsional)
      $table->text('catatan')->nullable();

      $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
      $table->timestamps();
    });
  }

  public function down(): void {
    Schema::dropIfExists('teknisi_inspection_reports');
  }
};
