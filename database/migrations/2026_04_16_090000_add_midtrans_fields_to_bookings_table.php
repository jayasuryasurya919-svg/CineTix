<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('gateway_provider', 50)->nullable()->after('payment_reference');
            $table->string('gateway_transaction_id', 120)->nullable()->after('gateway_provider');
            $table->string('gateway_token', 150)->nullable()->after('gateway_transaction_id');
            $table->text('gateway_redirect_url')->nullable()->after('gateway_token');
            $table->string('gateway_status', 50)->nullable()->after('gateway_redirect_url');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'gateway_provider',
                'gateway_transaction_id',
                'gateway_token',
                'gateway_redirect_url',
                'gateway_status',
            ]);
        });
    }
};
