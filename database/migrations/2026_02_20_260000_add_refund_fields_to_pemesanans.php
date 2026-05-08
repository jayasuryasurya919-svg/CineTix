<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Check if a table exists.
     *
     * @param string $table
     * @return bool
     */
    private function tableExists(string $table): bool
    {
        return Schema::hasTable($table);
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!$this->tableExists('pemesanans')) {
            return;
        }

        Schema::table('pemesanans', function (Blueprint $table) {

            // Add refund-related fields
            $table->enum('refund_status', ['none', 'requested', 'processing', 'approved', 'rejected', 'completed'])
                ->default('none')
                ->after('status');
            $table->text('refund_reason')->nullable()->after('refund_status');
            $table->timestamp('refund_requested_at')->nullable()->after('refund_reason');
            $table->timestamp('refund_processed_at')->nullable()->after('refund_requested_at');
            $table->decimal('refund_amount', 12, 2)->nullable()->after('refund_processed_at');
            $table->text('refund_notes')->nullable()->after('refund_amount');
            $table->foreignId('refund_processed_by')->nullable()->constrained('admins')->nullOnDelete()->after('refund_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!$this->tableExists('pemesanans')) {
            return;
        }

        Schema::table('pemesanans', function (Blueprint $table) {

            $table->dropForeign(['refund_processed_by']);
            $table->dropColumn([
                'refund_status',
                'refund_reason',
                'refund_requested_at',
                'refund_processed_at',
                'refund_amount',
                'refund_notes',
                'refund_processed_by',
            ]);
        });
    }
};
