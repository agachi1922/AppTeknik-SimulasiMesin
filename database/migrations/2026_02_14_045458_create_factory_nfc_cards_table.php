<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('factory_nfc_cards', function (Blueprint $table) {
            $table->id();
            $table->string('uid', 32)->unique();          // contoh: 1A6A507B
            $table->enum('role', ['tech', 'maint']);      // mapping role
            $table->string('label')->nullable();          // opsional: nama orang/divisi
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factory_nfc_cards');
    }
};
