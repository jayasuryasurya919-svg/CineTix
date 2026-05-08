<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rename pemesanans to bookings
        if (Schema::hasTable('pemesanans') && !Schema::hasTable('bookings')) {
            Schema::rename('pemesanans', 'bookings');
        }
        
        // Rename detail_pemesanans to booking_details
        if (Schema::hasTable('detail_pemesanans') && !Schema::hasTable('booking_details')) {
            Schema::rename('detail_pemesanans', 'booking_details');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bookings') && !Schema::hasTable('pemesanans')) {
            Schema::rename('bookings', 'pemesanans');
        }
        
        if (Schema::hasTable('booking_details') && !Schema::hasTable('detail_pemesanans')) {
            Schema::rename('booking_details', 'detail_pemesanans');
        }
    }
};
