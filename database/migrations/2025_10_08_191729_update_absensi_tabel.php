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
            $table->time('waktu_checkout')->nullable()->after('waktu');
            $table->decimal('latitude_checkout', 10, 8)->nullable()->after('longitude');
            $table->decimal('longitude_checkout', 11, 8)->nullable()->after('latitude_checkout');
            $table->decimal('jarak_checkout', 8, 2)->nullable()->after('jarak_dari_kantor');
            $table->text('alamat_checkout')->nullable()->after('alamat_lengkap');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tabel_absensi', function (Blueprint $table) {
            $table->dropColumn([
                'waktu_checkout',
                'latitude_checkout',
                'longitude_checkout',
                'jarak_checkout',
                'alamat_checkout'
            ]);
        });
    }
};
