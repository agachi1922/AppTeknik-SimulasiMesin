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
        Schema::create('machine_temperature_logs', function (Blueprint $table) {
          $table->id();

          $table->date('tanggal');
          $table->time('jam');

          $table->foreignId('mesin_id')
            ->constrained('machines')
            ->cascadeOnDelete();

          $table->string('titik'); // Barrel 1 / Heater / Mold
          $table->decimal('suhu', 5, 2); // contoh 185.50

          $table->string('pic')->nullable();
          $table->text('keterangan')->nullable();

          $table->timestamps();

          $table->index(['tanggal','mesin_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
