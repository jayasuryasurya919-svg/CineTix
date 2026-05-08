<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'subtotal_tiket')) {
                $table->unsignedInteger('subtotal_tiket')->nullable()->after('total_tiket');
            }

            if (!Schema::hasColumn('bookings', 'service_fee')) {
                $table->unsignedInteger('service_fee')->default(0)->after('voucher_discount');
            }

            if (!Schema::hasColumn('bookings', 'platform_fee')) {
                $table->unsignedInteger('platform_fee')->default(0)->after('service_fee');
            }

            if (!Schema::hasColumn('bookings', 'vendor_payout')) {
                $table->unsignedInteger('vendor_payout')->default(0)->after('platform_fee');
            }

            if (!Schema::hasColumn('bookings', 'grand_total')) {
                $table->unsignedInteger('grand_total')->nullable()->after('vendor_payout');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $columns = [
                'subtotal_tiket',
                'service_fee',
                'platform_fee',
                'vendor_payout',
                'grand_total',
            ];

            $existing = array_values(array_filter($columns, fn (string $column) => Schema::hasColumn('bookings', $column)));

            if ($existing !== []) {
                $table->dropColumn($existing);
            }
        });
    }
};
