<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('productions', function (Blueprint $table) {
            $table->string('issue_status')->default('closed')->after('keterangan'); // open/closed
            $table->timestamp('issue_resolved_at')->nullable()->after('issue_status');
        });
    }

    public function down(): void
    {
        Schema::table('productions', function (Blueprint $table) {
            $table->dropColumn(['issue_status', 'issue_resolved_at']);
        });
    }
};
