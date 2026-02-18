<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('factory_alarms', function (Blueprint $table) {
        $table->id();

        $table->foreignId('factory_machine_id')
              ->constrained('factory_machines')
              ->cascadeOnDelete();

        $table->enum('status', ['open','in_progress','closed'])
              ->default('open');

        $table->enum('handled_by_role', ['tech','maint'])
              ->nullable();

        $table->timestamp('opened_at')->nullable();
        $table->timestamp('in_progress_at')->nullable();
        $table->timestamp('closed_at')->nullable();

        $table->text('note')->nullable();

        $table->timestamps();

        $table->index(['factory_machine_id','status']);
    });
}

    public function down(): void
    {
        Schema::dropIfExists('factory_alarms');
    }
};
