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
        if (!Schema::hasTable('bookings')) {
            return;
        }

        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'voucher_code')) {
                $table->string('voucher_code', 50)->nullable()->after('status');
            }
            if (!Schema::hasColumn('bookings', 'voucher_discount')) {
                $table->unsignedInteger('voucher_discount')->default(0)->after('voucher_code');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('bookings')) {
            return;
        }

        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'voucher_discount')) {
                $table->dropColumn('voucher_discount');
            }
            if (Schema::hasColumn('bookings', 'voucher_code')) {
                $table->dropColumn('voucher_code');
            }
        });
    }
};
