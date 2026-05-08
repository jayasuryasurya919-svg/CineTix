<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('booking_details', function (Blueprint $table) {
            $table->index(['jadwal_id', 'kelas'], 'bd_jadwal_kelas_idx');
        });

        Schema::table('pemesanans', function (Blueprint $table) {
            $table->index(['user_id', 'id'], 'pemesanans_user_id_id_idx');
        });
    }

    public function down(): void
    {
        Schema::table('booking_details', function (Blueprint $table) {
            $table->dropIndex('bd_jadwal_kelas_idx');
        });

        Schema::table('pemesanans', function (Blueprint $table) {
            $table->dropIndex('pemesanans_user_id_id_idx');
        });
    }
};
