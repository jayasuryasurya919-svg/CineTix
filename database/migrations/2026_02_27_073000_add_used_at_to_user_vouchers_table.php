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
        if (!Schema::hasTable('user_vouchers')) {
            return;
        }

        Schema::table('user_vouchers', function (Blueprint $table) {
            if (!Schema::hasColumn('user_vouchers', 'used_at')) {
                $table->timestamp('used_at')->nullable()->after('claimed_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('user_vouchers')) {
            return;
        }

        Schema::table('user_vouchers', function (Blueprint $table) {
            if (Schema::hasColumn('user_vouchers', 'used_at')) {
                $table->dropColumn('used_at');
            }
        });
    }
};
