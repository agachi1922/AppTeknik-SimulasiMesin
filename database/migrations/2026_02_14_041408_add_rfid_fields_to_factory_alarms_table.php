<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('factory_alarms', function (Blueprint $table) {
            if (!Schema::hasColumn('factory_alarms', 'nfc_uid')) {
                $table->string('nfc_uid', 32)->nullable()->index()->after('handled_by_role');
            }
            if (!Schema::hasColumn('factory_alarms', 'confirmed_at')) {
                $table->timestamp('confirmed_at')->nullable()->after('in_progress_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('factory_alarms', function (Blueprint $table) {
            if (Schema::hasColumn('factory_alarms', 'nfc_uid')) $table->dropColumn('nfc_uid');
            if (Schema::hasColumn('factory_alarms', 'confirmed_at')) $table->dropColumn('confirmed_at');
        });
    }
};
