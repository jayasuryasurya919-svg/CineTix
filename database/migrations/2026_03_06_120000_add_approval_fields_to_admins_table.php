<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->boolean('is_owner')->default(false)->after('password');
            $table->boolean('is_approved')->default(false)->after('is_owner');
            $table->timestamp('approved_at')->nullable()->after('is_approved');
            $table->foreignId('approved_by')->nullable()->after('approved_at')->constrained('admins')->nullOnDelete();
            $table->timestamp('rejected_at')->nullable()->after('approved_by');
            $table->text('approval_note')->nullable()->after('rejected_at');
            $table->index(['is_owner', 'is_approved']);
        });

        // Existing admins stay active, oldest admin becomes owner.
        DB::table('admins')
            ->update([
                'is_approved' => true,
                'approved_at' => now(),
                'rejected_at' => null,
                'approval_note' => null,
            ]);

        $ownerId = DB::table('admins')->orderBy('id')->value('id');
        if ($ownerId) {
            DB::table('admins')->where('id', $ownerId)->update(['is_owner' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropIndex('admins_is_owner_is_approved_index');
            $table->dropColumn([
                'is_owner',
                'is_approved',
                'approved_at',
                'approved_by',
                'rejected_at',
                'approval_note',
            ]);
        });
    }
};
