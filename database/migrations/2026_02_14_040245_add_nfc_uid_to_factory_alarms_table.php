<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('factory_alarms', function (Blueprint $table) {
        $table->string('nfc_uid', 32)->nullable()->index()->after('handled_by_role');
        $table->timestamp('confirmed_at')->nullable()->after('in_progress_at');
    });
}

    public function down(): void
    {
        Schema::table('factory_alarms', function (Blueprint $table) {
            //
        });
    }
};
