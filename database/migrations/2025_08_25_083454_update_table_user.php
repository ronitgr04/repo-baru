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
        Schema::table('tabel_user', function (Blueprint $table) {
            $table->integer('total_login')->default(0)->after('level');
            $table->timestamp('last_login_at')->nullable()->after('total_login');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tabel_user', function (Blueprint $table) {
            $table->dropColumn(['total_login', 'last_login_at']);
        });
    }
};
