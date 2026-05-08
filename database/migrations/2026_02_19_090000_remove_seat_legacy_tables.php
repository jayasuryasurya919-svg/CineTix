<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if (Schema::hasTable('detail_pemesanans')) {
            if ($driver !== 'sqlite') {
                $hasKursiFk = DB::selectOne("
                    SELECT CONSTRAINT_NAME
                    FROM information_schema.KEY_COLUMN_USAGE
                    WHERE TABLE_SCHEMA = DATABASE()
                      AND TABLE_NAME = 'detail_pemesanans'
                      AND CONSTRAINT_NAME = 'detail_pemesanans_kursi_id_foreign'
                ");
                $hasUnique = DB::selectOne("
                    SELECT INDEX_NAME
                    FROM information_schema.STATISTICS
                    WHERE TABLE_SCHEMA = DATABASE()
                      AND TABLE_NAME = 'detail_pemesanans'
                      AND INDEX_NAME = 'detail_pemesanans_jadwal_id_kursi_id_unique'
                ");
                $hasPerfIndex = DB::selectOne("
                    SELECT INDEX_NAME
                    FROM information_schema.STATISTICS
                    WHERE TABLE_SCHEMA = DATABASE()
                      AND TABLE_NAME = 'detail_pemesanans'
                      AND INDEX_NAME = 'dp_jadwal_kelas_kursi_idx'
                ");
                $hasJadwalOnlyIndex = DB::selectOne("
                    SELECT INDEX_NAME
                    FROM information_schema.STATISTICS
                    WHERE TABLE_SCHEMA = DATABASE()
                      AND TABLE_NAME = 'detail_pemesanans'
                      AND INDEX_NAME = 'dp_detail_jadwal_idx'
                ");

                Schema::table('detail_pemesanans', function (Blueprint $table) use ($hasKursiFk, $hasUnique, $hasPerfIndex, $hasJadwalOnlyIndex) {
                    if (!$hasJadwalOnlyIndex) {
                        $table->index('jadwal_id', 'dp_detail_jadwal_idx');
                    }
                    if ($hasKursiFk) {
                        $table->dropForeign(['kursi_id']);
                    }
                    if ($hasUnique) {
                        $table->dropUnique(['jadwal_id', 'kursi_id']);
                    }
                    if ($hasPerfIndex) {
                        $table->dropIndex('dp_jadwal_kelas_kursi_idx');
                    }
                });
            }

            if (Schema::hasColumn('detail_pemesanans', 'kursi_id')) {
                Schema::table('detail_pemesanans', function (Blueprint $table) {
                    $table->dropColumn('kursi_id');
                });
            }
        }

        Schema::dropIfExists('jadwal_kursi_layouts');
        Schema::dropIfExists('studio_kursi_custom_patterns');
        Schema::dropIfExists('studio_kursi_patterns');
        Schema::dropIfExists('kursis');
    }

    public function down(): void
    {
        if (!Schema::hasTable('kursis')) {
            Schema::create('kursis', function (Blueprint $table) {
                $table->id();
                $table->foreignId('studio_id')->constrained()->cascadeOnDelete();
                $table->string('kode');
                $table->boolean('is_active')->default(true);
                $table->string('kelas')->default('Regular');
                $table->timestamps();
                $table->unique(['studio_id', 'kode']);
            });
        }

        if (Schema::hasTable('detail_pemesanans') && !Schema::hasColumn('detail_pemesanans', 'kursi_id')) {
            Schema::table('detail_pemesanans', function (Blueprint $table) {
                $table->foreignId('kursi_id')->nullable()->after('jadwal_id');
            });
        }

        $driver = Schema::getConnection()->getDriverName();
        if ($driver !== 'sqlite' && Schema::hasTable('detail_pemesanans') && Schema::hasColumn('detail_pemesanans', 'kursi_id')) {
            Schema::table('detail_pemesanans', function (Blueprint $table) {
                $table->foreign('kursi_id')->references('id')->on('kursis')->nullOnDelete();
                $table->unique(['jadwal_id', 'kursi_id']);
                $table->index(['jadwal_id', 'kelas', 'kursi_id'], 'dp_jadwal_kelas_kursi_idx');
            });
        }

        if (!Schema::hasTable('jadwal_kursi_layouts')) {
            Schema::create('jadwal_kursi_layouts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('jadwal_id')->constrained()->cascadeOnDelete();
                $table->foreignId('kursi_id')->constrained()->cascadeOnDelete();
                $table->unsignedInteger('pos_x');
                $table->unsignedInteger('pos_y');
                $table->timestamps();
                $table->unique(['jadwal_id', 'kursi_id'], 'jadwal_kursi_layout_unique');
                $table->index(['jadwal_id', 'pos_y', 'pos_x'], 'jadwal_kursi_layout_order_idx');
            });
        }

        if (!Schema::hasTable('studio_kursi_patterns')) {
            Schema::create('studio_kursi_patterns', function (Blueprint $table) {
                $table->id();
                $table->foreignId('studio_id')->constrained('studios')->cascadeOnDelete();
                $table->string('pattern_key', 20);
                $table->longText('layout_json');
                $table->timestamps();
                $table->unique(['studio_id', 'pattern_key'], 'studio_kursi_patterns_unique');
            });
        }

        if (!Schema::hasTable('studio_kursi_custom_patterns')) {
            Schema::create('studio_kursi_custom_patterns', function (Blueprint $table) {
                $table->id();
                $table->foreignId('studio_id')->constrained('studios')->cascadeOnDelete();
                $table->string('name', 80);
                $table->longText('layout_json');
                $table->timestamps();
                $table->unique(['studio_id', 'name'], 'studio_kursi_custom_patterns_unique');
            });
        }
    }
};
