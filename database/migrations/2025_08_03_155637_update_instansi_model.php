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
            $table->time('jam_mulai_absensi')->default('07:00:00')->after('website');
            $table->time('jam_akhir_absensi')->default('17:00:00')->after('jam_mulai_absensi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tabel_setting_absensi', function (Blueprint $table) {
            $table->dropColumn(['jam_mulai_absensi', 'jam_akhir_absensi']);
        });
    }
};
