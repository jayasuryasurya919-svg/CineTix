<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function resolveBookingsTable(): ?string
    {
        if (Schema::hasTable('bookings')) {
            return 'bookings';
        }
        if (Schema::hasTable('pemesanans')) {
            return 'pemesanans';
        }

        return null;
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tableName = $this->resolveBookingsTable();
        if ($tableName === null) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($tableName) {
            // Payment timestamps used by BookingService
            if (!Schema::hasColumn($tableName, 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn($tableName, 'payment_submitted_at')) {
                $table->timestamp('payment_submitted_at')->nullable()->after('paid_at');
            }

            // Proof of transfer / payment evidence
            if (!Schema::hasColumn($tableName, 'payment_proof_path')) {
                $table->string('payment_proof_path')->nullable()->after('payment_submitted_at');
            }

            // Admin verification status: Pending/Approved/Rejected
            if (!Schema::hasColumn($tableName, 'verification_status')) {
                $table->enum('verification_status', ['pending', 'approved', 'rejected'])
                    ->default('pending')
                    ->after('payment_proof_path');
            }
            if (!Schema::hasColumn($tableName, 'verification_note')) {
                $table->text('verification_note')->nullable()->after('verification_status');
            }
            if (!Schema::hasColumn($tableName, 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('verification_note');
            }
            if (!Schema::hasColumn($tableName, 'verified_by')) {
                $table->foreignId('verified_by')->nullable()->after('verified_at')
                    ->constrained('admins')
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableName = $this->resolveBookingsTable();
        if ($tableName === null) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($tableName) {
            if (Schema::hasColumn($tableName, 'verified_by')) {
                $table->dropForeign(['verified_by']);
            }

            $columns = [
                'verified_by',
                'verified_at',
                'verification_note',
                'verification_status',
                'payment_proof_path',
                'payment_submitted_at',
                'paid_at',
            ];

            $existing = array_values(array_filter($columns, fn ($col) => Schema::hasColumn($tableName, $col)));
            if (!empty($existing)) {
                $table->dropColumn($existing);
            }
        });
    }
};

