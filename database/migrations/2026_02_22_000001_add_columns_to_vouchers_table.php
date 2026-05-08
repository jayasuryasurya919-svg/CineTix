<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            if (!Schema::hasColumn('vouchers', 'min_purchase')) {
                $table->decimal('min_purchase', 12, 2)->default(0)->after('value');
            }
            if (!Schema::hasColumn('vouchers', 'max_discount')) {
                $table->decimal('max_discount', 12, 2)->nullable()->after('min_purchase');
            }
            if (!Schema::hasColumn('vouchers', 'usage_limit')) {
                $table->integer('usage_limit')->default(100)->after('max_discount');
            }
            if (!Schema::hasColumn('vouchers', 'used_count')) {
                $table->integer('used_count')->default(0)->after('usage_limit');
            }
            if (!Schema::hasColumn('vouchers', 'valid_from')) {
                $table->timestamp('valid_from')->after('used_count');
            }
            if (!Schema::hasColumn('vouchers', 'valid_until')) {
                $table->timestamp('valid_until')->after('valid_from');
            }
            if (!Schema::hasColumn('vouchers', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('valid_until');
            }
            if (!Schema::hasColumn('vouchers', 'description')) {
                $table->text('description')->nullable()->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $columns = ['min_purchase', 'max_discount', 'usage_limit', 'used_count', 'valid_from', 'valid_until', 'is_active', 'description'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('vouchers', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
