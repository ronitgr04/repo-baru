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
            $table->decimal('latitude', 10, 8)->nullable()->after('alamat')->comment('Latitude kantor');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude')->comment('Longitude kantor');
            $table->integer('radius_absensi')->default(1000)->after('longitude')->comment('Radius absensi dalam meter (default: 1000m = 1km)');
            $table->boolean('enable_location_check')->default(true)->after('radius_absensi')->comment('Aktifkan pengecekan lokasi untuk absensi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tabel_setting_absensi', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'radius_absensi', 'enable_location_check']);
        });
    }
};