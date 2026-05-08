<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'guest_email')) {
                $table->string('guest_email')->nullable()->after('no_hp');
            }

            if (!Schema::hasColumn('bookings', 'guest_identity_type')) {
                $table->string('guest_identity_type', 30)->nullable()->after('guest_email');
            }

            if (!Schema::hasColumn('bookings', 'guest_identity_number')) {
                $table->string('guest_identity_number', 60)->nullable()->after('guest_identity_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $dropColumns = [];

            foreach (['guest_email', 'guest_identity_type', 'guest_identity_number'] as $column) {
                if (Schema::hasColumn('bookings', $column)) {
                    $dropColumns[] = $column;
                }
            }

            if ($dropColumns !== []) {
                $table->dropColumn($dropColumns);
            }
        });
    }
};
