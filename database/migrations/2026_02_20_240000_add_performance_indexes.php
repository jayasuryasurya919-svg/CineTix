<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Check if an index exists on a table.
     *
     * @param string $table
     * @param string $index
     * @return bool
     */
    private function indexExists(string $table, string $index): bool
    {
        $result = DB::select("
            SELECT COUNT(*) as count 
            FROM information_schema.STATISTICS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = ? 
            AND INDEX_NAME = ?
        ", [$table, $index]);
        
        return $result[0]->count > 0;
    }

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
        // Events table indexes
        if ($this->tableExists('events')) {
            Schema::table('events', function (Blueprint $table) {
                if (!$this->indexExists('events', 'idx_events_is_active')) {
                    $table->index('is_active', 'idx_events_is_active');
                }
                if (!$this->indexExists('events', 'idx_events_genre')) {
                    $table->index('genre', 'idx_events_genre');
                }
                if (!$this->indexExists('events', 'idx_events_rating')) {
                    $table->index('rating', 'idx_events_rating');
                }
                if (!$this->indexExists('events', 'idx_events_created_at')) {
                    $table->index('created_at', 'idx_events_created_at');
                }
            });
        }

        // Studios table indexes
        if ($this->tableExists('studios')) {
            Schema::table('studios', function (Blueprint $table) {
                if (!$this->indexExists('studios', 'idx_studios_venue_id')) {
                    $table->index('venue_id', 'idx_studios_venue_id');
                }
                if (!$this->indexExists('studios', 'idx_studios_nama')) {
                    $table->index('nama', 'idx_studios_nama');
                }
            });
        }

        // Jadwals table indexes
        if ($this->tableExists('jadwals')) {
            Schema::table('jadwals', function (Blueprint $table) {
                // Check if event_id exists, otherwise use film_id
                if (Schema::hasColumn('jadwals', 'event_id')) {
                    if (!$this->indexExists('jadwals', 'idx_jadwals_event_id')) {
                        $table->index('event_id', 'idx_jadwals_event_id');
                    }
                } elseif (Schema::hasColumn('jadwals', 'film_id')) {
                    if (!$this->indexExists('jadwals', 'idx_jadwals_film_id')) {
                        $table->index('film_id', 'idx_jadwals_film_id');
                    }
                }
                
                if (!$this->indexExists('jadwals', 'idx_jadwals_studio_id')) {
                    $table->index('studio_id', 'idx_jadwals_studio_id');
                }
                if (!$this->indexExists('jadwals', 'idx_jadwals_tanggal')) {
                    $table->index('tanggal', 'idx_jadwals_tanggal');
                }
                if (!$this->indexExists('jadwals', 'idx_jadwals_tanggal_jam')) {
                    $table->index(['tanggal', 'jam_mulai'], 'idx_jadwals_tanggal_jam');
                }
                if (!$this->indexExists('jadwals', 'idx_jadwals_harga')) {
                    $table->index('harga_tiket', 'idx_jadwals_harga');
                }
            });
        }

        // Pemesanans table indexes
        if ($this->tableExists('pemesanans')) {
            Schema::table('pemesanans', function (Blueprint $table) {
                if (!$this->indexExists('pemesanans', 'idx_pemesanans_user_id')) {
                    $table->index('user_id', 'idx_pemesanans_user_id');
                }
                if (!$this->indexExists('pemesanans', 'idx_pemesanans_jadwal_id')) {
                    $table->index('jadwal_id', 'idx_pemesanans_jadwal_id');
                }
                if (!$this->indexExists('pemesanans', 'idx_pemesanans_status')) {
                    $table->index('status', 'idx_pemesanans_status');
                }
                if (!$this->indexExists('pemesanans', 'idx_pemesanans_created_at')) {
                    $table->index('created_at', 'idx_pemesanans_created_at');
                }
                if (!$this->indexExists('pemesanans', 'idx_pemesanans_user_status')) {
                    $table->index(['user_id', 'status'], 'idx_pemesanans_user_status');
                }
            });
        }

        // Detail Pemesanans table indexes
        if ($this->tableExists('detail_pemesanans')) {
            Schema::table('detail_pemesanans', function (Blueprint $table) {
                if (!$this->indexExists('detail_pemesanans', 'idx_detail_pemesanans_pemesanan_id')) {
                    $table->index('pemesanan_id', 'idx_detail_pemesanans_pemesanan_id');
                }
                if (!$this->indexExists('detail_pemesanans', 'idx_detail_pemesanans_jadwal_id')) {
                    $table->index('jadwal_id', 'idx_detail_pemesanans_jadwal_id');
                }
                if (!$this->indexExists('detail_pemesanans', 'idx_detail_pemesanans_kelas')) {
                    $table->index('kelas', 'idx_detail_pemesanans_kelas');
                }
            });
        }

        // Venues table indexes
        if ($this->tableExists('venues')) {
            Schema::table('venues', function (Blueprint $table) {
                if (!$this->indexExists('venues', 'idx_venues_kota')) {
                    $table->index('kota', 'idx_venues_kota');
                }
                if (!$this->indexExists('venues', 'idx_venues_is_active')) {
                    $table->index('is_active', 'idx_venues_is_active');
                }
            });
        }

        // Reviews table indexes
        if ($this->tableExists('reviews')) {
            Schema::table('reviews', function (Blueprint $table) {
                // Check if event_id exists, otherwise use film_id
                if (Schema::hasColumn('reviews', 'event_id')) {
                    if (!$this->indexExists('reviews', 'idx_reviews_event_id')) {
                        $table->index('event_id', 'idx_reviews_event_id');
                    }
                } elseif (Schema::hasColumn('reviews', 'film_id')) {
                    if (!$this->indexExists('reviews', 'idx_reviews_film_id')) {
                        $table->index('film_id', 'idx_reviews_film_id');
                    }
                }
                
                if (!$this->indexExists('reviews', 'idx_reviews_user_id')) {
                    $table->index('user_id', 'idx_reviews_user_id');
                }
                if (!$this->indexExists('reviews', 'idx_reviews_rating')) {
                    $table->index('rating', 'idx_reviews_rating');
                }
                if (!$this->indexExists('reviews', 'idx_reviews_is_approved')) {
                    $table->index('is_approved', 'idx_reviews_is_approved');
                }
            });
        }

        // Vouchers table indexes
        if ($this->tableExists('vouchers')) {
            Schema::table('vouchers', function (Blueprint $table) {
                if (!$this->indexExists('vouchers', 'idx_vouchers_code')) {
                    $table->index('code', 'idx_vouchers_code');
                }
                if (!$this->indexExists('vouchers', 'idx_vouchers_is_active')) {
                    $table->index('is_active', 'idx_vouchers_is_active');
                }
                if (!$this->indexExists('vouchers', 'idx_vouchers_valid_from')) {
                    $table->index('valid_from', 'idx_vouchers_valid_from');
                }
                if (!$this->indexExists('vouchers', 'idx_vouchers_valid_until')) {
                    $table->index('valid_until', 'idx_vouchers_valid_until');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Events table
        if ($this->tableExists('events')) {
            Schema::table('events', function (Blueprint $table) {
                try { $table->dropIndex('idx_events_is_active'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_events_genre'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_events_rating'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_events_created_at'); } catch (\Exception $e) {}
            });
        }

        // Studios table
        if ($this->tableExists('studios')) {
            Schema::table('studios', function (Blueprint $table) {
                try { $table->dropIndex('idx_studios_venue_id'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_studios_nama'); } catch (\Exception $e) {}
            });
        }

        // Jadwals table
        if ($this->tableExists('jadwals')) {
            Schema::table('jadwals', function (Blueprint $table) {
                // Drop foreign keys first if they exist (to avoid index dependency issues)
                try { $table->dropForeign(['event_id']); } catch (\Exception $e) {}
                try { $table->dropForeign(['film_id']); } catch (\Exception $e) {}
                try { $table->dropForeign(['studio_id']); } catch (\Exception $e) {}
                
                // Then drop indexes
                try { $table->dropIndex('idx_jadwals_event_id'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_jadwals_film_id'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_jadwals_studio_id'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_jadwals_tanggal'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_jadwals_tanggal_jam'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_jadwals_harga'); } catch (\Exception $e) {}
            });
        }


        // Pemesanans table
        if ($this->tableExists('pemesanans')) {
            Schema::table('pemesanans', function (Blueprint $table) {
                // Drop foreign keys first if they exist
                try { $table->dropForeign(['user_id']); } catch (\Exception $e) {}
                try { $table->dropForeign(['jadwal_id']); } catch (\Exception $e) {}
                
                // Then drop indexes
                try { $table->dropIndex('idx_pemesanans_user_id'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_pemesanans_jadwal_id'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_pemesanans_status'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_pemesanans_created_at'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_pemesanans_user_status'); } catch (\Exception $e) {}
            });
        }


        // Detail Pemesanans table
        if ($this->tableExists('detail_pemesanans')) {
            Schema::table('detail_pemesanans', function (Blueprint $table) {
                // Drop foreign keys first if they exist
                try { $table->dropForeign(['pemesanan_id']); } catch (\Exception $e) {}
                try { $table->dropForeign(['jadwal_id']); } catch (\Exception $e) {}
                
                // Then drop indexes
                try { $table->dropIndex('idx_detail_pemesanans_pemesanan_id'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_detail_pemesanans_jadwal_id'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_detail_pemesanans_kelas'); } catch (\Exception $e) {}
            });
        }


        // Venues table
        if ($this->tableExists('venues')) {
            Schema::table('venues', function (Blueprint $table) {
                try { $table->dropIndex('idx_venues_kota'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_venues_is_active'); } catch (\Exception $e) {}
            });
        }

        // Reviews table
        if ($this->tableExists('reviews')) {
            Schema::table('reviews', function (Blueprint $table) {
                // Drop foreign keys first if they exist
                try { $table->dropForeign(['event_id']); } catch (\Exception $e) {}
                try { $table->dropForeign(['film_id']); } catch (\Exception $e) {}
                try { $table->dropForeign(['user_id']); } catch (\Exception $e) {}
                
                // Then drop indexes
                try { $table->dropIndex('idx_reviews_event_id'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_reviews_film_id'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_reviews_user_id'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_reviews_rating'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_reviews_is_approved'); } catch (\Exception $e) {}
            });
        }


        // Vouchers table
        if ($this->tableExists('vouchers')) {
            Schema::table('vouchers', function (Blueprint $table) {
                try { $table->dropIndex('idx_vouchers_code'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_vouchers_is_active'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_vouchers_valid_from'); } catch (\Exception $e) {}
                try { $table->dropIndex('idx_vouchers_valid_until'); } catch (\Exception $e) {}
            });
        }
    }
};
