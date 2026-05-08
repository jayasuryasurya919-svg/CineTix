<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tableName = Schema::hasTable('bookings') ? 'bookings' : (Schema::hasTable('pemesanans') ? 'pemesanans' : null);

        if ($tableName === null) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($tableName) {
            if (!Schema::hasColumn($tableName, 'payment_method')) {
                $table->string('payment_method', 30)->nullable()->after('status');
            }

            if (!Schema::hasColumn($tableName, 'payment_reference')) {
                $table->string('payment_reference', 100)->nullable()->after('payment_method');
            }
        });
    }

    public function down(): void
    {
        $tableName = Schema::hasTable('bookings') ? 'bookings' : (Schema::hasTable('pemesanans') ? 'pemesanans' : null);

        if ($tableName === null) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($tableName) {
            $dropColumns = [];

            if (Schema::hasColumn($tableName, 'payment_reference')) {
                $dropColumns[] = 'payment_reference';
            }

            if (Schema::hasColumn($tableName, 'payment_method')) {
                $dropColumns[] = 'payment_method';
            }

            if ($dropColumns !== []) {
                $table->dropColumn($dropColumns);
            }
        });
    }
};
