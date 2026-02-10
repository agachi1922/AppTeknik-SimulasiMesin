<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('maintenance_repair_logs', function (Blueprint $table) {
      $table->id();

      $table->date('tanggal');
      $table->foreignId('mesin_id')->nullable()->constrained('machines')->nullOnDelete();

      $table->text('permasalahan');
      $table->text('perbaikan')->nullable();

      $table->string('pic')->nullable();
      $table->text('sparepart')->nullable();

      // breakdown & downtime (buat MTTR / MTBF)
      $table->boolean('is_breakdown')->default(false);
      $table->dateTime('downtime_start')->nullable();
      $table->dateTime('downtime_end')->nullable();
      $table->unsignedInteger('downtime_minutes')->nullable(); // simpan hasil hitung

      $table->text('catatan')->nullable();

      $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

      $table->timestamps();

      $table->index(['tanggal','mesin_id']);
      $table->index(['is_breakdown','tanggal']);
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('maintenance_repair_logs');
  }
};
