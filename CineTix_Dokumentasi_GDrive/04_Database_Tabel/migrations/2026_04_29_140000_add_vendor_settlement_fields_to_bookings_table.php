<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'vendor_settlement_status')) {
                $table->string('vendor_settlement_status', 30)->default('pending')->after('vendor_payout');
            }

            if (!Schema::hasColumn('bookings', 'vendor_settlement_reference')) {
                $table->string('vendor_settlement_reference', 120)->nullable()->after('vendor_settlement_status');
            }

            if (!Schema::hasColumn('bookings', 'vendor_settlement_note')) {
                $table->text('vendor_settlement_note')->nullable()->after('vendor_settlement_reference');
            }

            if (!Schema::hasColumn('bookings', 'vendor_settlement_processed_at')) {
                $table->timestamp('vendor_settlement_processed_at')->nullable()->after('vendor_settlement_note');
            }

            if (!Schema::hasColumn('bookings', 'vendor_settlement_processed_by')) {
                $table->foreignId('vendor_settlement_processed_by')->nullable()->after('vendor_settlement_processed_at')->constrained('admins')->nullOnDelete();
            }
        });

        DB::table('bookings')
            ->where('status', 'paid')
            ->whereRaw('COALESCE(vendor_payout, 0) > 0')
            ->update([
                'vendor_settlement_status' => 'ready',
            ]);

        DB::table('bookings')
            ->whereRaw('COALESCE(vendor_payout, 0) <= 0')
            ->update([
                'vendor_settlement_status' => 'not_applicable',
            ]);
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'vendor_settlement_processed_by')) {
                $table->dropForeign(['vendor_settlement_processed_by']);
            }

            $columns = [
                'vendor_settlement_status',
                'vendor_settlement_reference',
                'vendor_settlement_note',
                'vendor_settlement_processed_at',
                'vendor_settlement_processed_by',
            ];

            $existing = array_values(array_filter($columns, fn (string $column) => Schema::hasColumn('bookings', $column)));

            if ($existing !== []) {
                $table->dropColumn($existing);
            }
        });
    }
};
