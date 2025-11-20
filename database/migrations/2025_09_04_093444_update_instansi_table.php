<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tabel_setting_absensi', function (Blueprint $table) {
            $table->boolean('enable_weekend_holiday')->default(true)->after('enable_location_check');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tabel_setting_absensi', function (Blueprint $table) {
            $table->dropColumn('enable_weekend_holiday');
        });
    }
};