<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('productions', function (Blueprint $table) {
            $table->foreignId('machine_id')
                ->nullable()
                ->constrained('machines')
                ->nullOnDelete()
                ->after('id');

            // (opsional) biarin dulu kolom nama_mesin buat migrasi data lama
            // nanti kita drop setelah data aman
        });
    }

    public function down(): void
    {
        Schema::table('productions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('machine_id');
        });
    }
};
