<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('maintenance_temperature_logs', function (Blueprint $table) {
      $table->id();
      $table->date('tanggal')->index();

      $table->foreignId('machine_id')->nullable()->constrained('machines')->nullOnDelete();
      $table->string('mesin_kode', 50)->index(); // snapshot kode mesin (biar aman)
      $table->string('motor', 50)->index();

      $table->decimal('suhu', 6, 1)->nullable(); // contoh 75.5
      $table->string('pic', 100)->nullable();

      $table->timestamps();

      $table->unique(['tanggal','mesin_kode','motor'], 'uniq_temp_cell');
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('maintenance_temperature_logs');
  }
};
