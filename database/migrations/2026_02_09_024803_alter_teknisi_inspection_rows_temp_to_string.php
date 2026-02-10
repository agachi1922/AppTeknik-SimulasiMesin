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
      Schema::table('teknisi_inspection_rows', function (Blueprint $table) {
        $table->string('mould_t1', 50)->nullable()->change();
        $table->string('mould_t2', 50)->nullable()->change();
        $table->string('mould_t3', 50)->nullable()->change();
        $table->string('mould_t4', 50)->nullable()->change();

        $table->string('barrel_t5', 50)->nullable()->change();
        $table->string('barrel_t6', 50)->nullable()->change();
        $table->string('barrel_t7', 50)->nullable()->change();
        $table->string('barrel_t8', 50)->nullable()->change();
      });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teknisi_inspection_rows', function (Blueprint $table) {
            //
        });
    }
};
