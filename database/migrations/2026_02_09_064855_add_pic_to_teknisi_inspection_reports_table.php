<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::table('teknisi_inspection_reports', function (Blueprint $table) {
      $table->string('pic')->nullable()->after('mesin_id');
    });
  }

  public function down(): void
  {
    Schema::table('teknisi_inspection_reports', function (Blueprint $table) {
      $table->dropColumn('pic');
    });
  }
};
