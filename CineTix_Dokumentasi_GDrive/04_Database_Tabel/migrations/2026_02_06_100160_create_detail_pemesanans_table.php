<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('booking_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')->constrained('pemesanans')->cascadeOnDelete();
            $table->foreignId('jadwal_id')->constrained('jadwals')->cascadeOnDelete();
            $table->string('kelas', 50)->default('regular');
            $table->unsignedInteger('harga');
            $table->timestamps();

            $table->index(['pemesanan_id', 'jadwal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_details');
    }
};
