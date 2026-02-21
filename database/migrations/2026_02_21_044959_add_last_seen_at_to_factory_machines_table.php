<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('factory_machines', function (Blueprint $table) {
        $table->timestamp('last_seen_at')->nullable()->after('last_alarm_at');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('factory_machines', function (Blueprint $table) {
            //
        });
    }
};
