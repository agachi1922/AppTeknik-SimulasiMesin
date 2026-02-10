<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('teknisi_troubleshooting_logs', function (Blueprint $table) {
      $table->id();

      $table->date('tanggal');
      $table->foreignId('mesin_id')->nullable()->constrained('machines')->nullOnDelete();

      $table->text('permasalahan');
      $table->text('perbaikan')->nullable();

      // PIC bisa user id atau text. Kita bikin fleksibel:
      $table->string('pic')->nullable();

      // Sparepart simpel dulu (nanti bisa dipecah jadi tabel detail kalau perlu)
      $table->text('sparepart')->nullable();

      $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

      $table->timestamps();
      $table->index(['tanggal', 'mesin_id']);
    });
  }

  public function down(): void {
    Schema::dropIfExists('teknisi_troubleshooting_logs');
  }
};
