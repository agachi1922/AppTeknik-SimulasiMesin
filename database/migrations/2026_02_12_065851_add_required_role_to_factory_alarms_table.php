<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('factory_alarms', function (Blueprint $table) {
            $table->enum('required_role', ['tech','maint'])->nullable()->after('handled_by_role');
        });
    }

    public function down(): void
    {
        Schema::table('factory_alarms', function (Blueprint $table) {
            $table->dropColumn('required_role');
        });
    }
};
