<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('device_commands', function (Blueprint $table) {
            $table->id();
            $table->string('device_id'); // sama dengan machine->kode
            $table->string('command');   // contoh: ALARM_OFF
            $table->json('payload')->nullable();

            $table->string('status')->default('PENDING'); // PENDING | DONE
            $table->timestamp('picked_at')->nullable();
            $table->timestamp('done_at')->nullable();

            $table->timestamps();

            $table->index(['device_id', 'status', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_commands');
    }
};
