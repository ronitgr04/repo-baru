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
        Schema::table('tabel_absensi', function (Blueprint $table) {
            $table->decimal('latitude', 10, 8)->nullable()->after('keterangan')->comment('Latitude lokasi saat absen');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude')->comment('Longitude lokasi saat absen');
            $table->decimal('jarak_dari_kantor', 8, 2)->nullable()->after('longitude')->comment('Jarak dari kantor dalam meter');
            $table->text('alamat_lengkap')->nullable()->after('jarak_dari_kantor')->comment('Alamat lengkap saat absen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tabel_absensi', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'jarak_dari_kantor', 'alamat_lengkap']);
        });
    }
};
