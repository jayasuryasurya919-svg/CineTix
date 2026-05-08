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
        // Events table indexes
        if (Schema::hasTable('events')) {
            Schema::table('events', function (Blueprint $table) {
                if (!$this->hasIndex('events', 'events_is_active_index')) {
                    $table->index('is_active', 'events_is_active_index');
                }
                if (!$this->hasIndex('events', 'events_judul_index')) {
                    $table->index('judul', 'events_judul_index');
                }
                if (!$this->hasIndex('events', 'events_created_at_index')) {
                    $table->index('created_at', 'events_created_at_index');
                }
            });
        }

        // Jadwals/Sessions table indexes
        if (Schema::hasTable('jadwals')) {
            Schema::table('jadwals', function (Blueprint $table) {
                if (!$this->hasIndex('jadwals', 'jadwals_event_id_index')) {
                    $table->index('event_id', 'jadwals_event_id_index');
                }
                if (!$this->hasIndex('jadwals', 'jadwals_studio_id_index')) {
                    $table->index('studio_id', 'jadwals_studio_id_index');
                }
                if (!$this->hasIndex('jadwals', 'jadwals_tanggal_index')) {
                    $table->index('tanggal', 'jadwals_tanggal_index');
                }
                if (!$this->hasIndex('jadwals', 'jadwals_tanggal_jam_mulai_index')) {
                    $table->index(['tanggal', 'jam_mulai'], 'jadwals_tanggal_jam_mulai_index');
                }
            });
        }

        // Bookings table indexes
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (!$this->hasIndex('bookings', 'bookings_user_id_index')) {
                    $table->index('user_id', 'bookings_user_id_index');
                }
                if (!$this->hasIndex('bookings', 'bookings_jadwal_id_index')) {
                    $table->index('jadwal_id', 'bookings_jadwal_id_index');
                }
                if (!$this->hasIndex('bookings', 'bookings_status_index')) {
                    $table->index('status', 'bookings_status_index');
                }
                if (!$this->hasIndex('bookings', 'bookings_created_at_index')) {
                    $table->index('created_at', 'bookings_created_at_index');
                }
                if (!$this->hasIndex('bookings', 'bookings_user_status_index')) {
                    $table->index(['user_id', 'status'], 'bookings_user_status_index');
                }
            });
        }

        // Booking details indexes - using pemesanan_id (original column name)
        if (Schema::hasTable('booking_details')) {
            Schema::table('booking_details', function (Blueprint $table) {
                if (!$this->hasIndex('booking_details', 'booking_details_pemesanan_id_index')) {
                    $table->index('pemesanan_id', 'booking_details_pemesanan_id_index');
                }
                if (!$this->hasIndex('booking_details', 'booking_details_jadwal_id_index')) {
                    $table->index('jadwal_id', 'booking_details_jadwal_id_index');
                }
            });
        }

        // Studios table indexes
        if (Schema::hasTable('studios')) {
            Schema::table('studios', function (Blueprint $table) {
                if (!$this->hasIndex('studios', 'studios_venue_id_index')) {
                    $table->index('venue_id', 'studios_venue_id_index');
                }
            });
        }


        // Venues table indexes
        if (Schema::hasTable('venues')) {
            Schema::table('venues', function (Blueprint $table) {
                if (!$this->hasIndex('venues', 'venues_kota_index')) {
                    $table->index('kota', 'venues_kota_index');
                }
                if (!$this->hasIndex('venues', 'venues_is_active_index')) {
                    $table->index('is_active', 'venues_is_active_index');
                }
            });
        }

        // Users table indexes - only add if column exists
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if ($this->hasColumn('users', 'email') && !$this->hasIndex('users', 'users_email_index')) {
                    $table->index('email', 'users_email_index');
                }
                if ($this->hasColumn('users', 'phone') && !$this->hasIndex('users', 'users_phone_index')) {
                    $table->index('phone', 'users_phone_index');
                }
            });
        }

        // Notifications table indexes
        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                if (!$this->hasIndex('notifications', 'notifications_notifiable_index')) {
                    $table->index(['notifiable_type', 'notifiable_id'], 'notifications_notifiable_index');
                }
                if (!$this->hasIndex('notifications', 'notifications_read_at_index')) {
                    $table->index('read_at', 'notifications_read_at_index');
                }
                if (!$this->hasIndex('notifications', 'notifications_created_at_index')) {
                    $table->index('created_at', 'notifications_created_at_index');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop all indexes safely
        if (Schema::hasTable('events')) {
            Schema::table('events', function (Blueprint $table) {
                try {
                    $table->dropIndex(['events_is_active_index']);
                    $table->dropIndex(['events_judul_index']);
                    $table->dropIndex(['events_created_at_index']);
                } catch (\Exception $e) {
                    // Index might not exist
                }
            });
        }

        if (Schema::hasTable('jadwals')) {
            Schema::table('jadwals', function (Blueprint $table) {
                try {
                    $table->dropIndex(['jadwals_event_id_index']);
                    $table->dropIndex(['jadwals_studio_id_index']);
                    $table->dropIndex(['jadwals_tanggal_index']);
                    $table->dropIndex(['jadwals_tanggal_jam_mulai_index']);
                } catch (\Exception $e) {
                    // Index might not exist
                }
            });
        }

        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                try {
                    $table->dropIndex(['bookings_user_id_index']);
                    $table->dropIndex(['bookings_jadwal_id_index']);
                    $table->dropIndex(['bookings_status_index']);
                    $table->dropIndex(['bookings_created_at_index']);
                    $table->dropIndex(['bookings_user_status_index']);
                } catch (\Exception $e) {
                    // Index might not exist
                }
            });
        }

        if (Schema::hasTable('booking_details')) {
            Schema::table('booking_details', function (Blueprint $table) {
                try {
                    $table->dropIndex(['booking_details_pemesanan_id_index']);
                    $table->dropIndex(['booking_details_jadwal_id_index']);
                } catch (\Exception $e) {
                    // Index might not exist
                }
            });
        }

        if (Schema::hasTable('studios')) {
            Schema::table('studios', function (Blueprint $table) {
                try {
                    $table->dropIndex(['studios_venue_id_index']);
                } catch (\Exception $e) {
                    // Index might not exist
                }
            });
        }


        if (Schema::hasTable('venues')) {
            Schema::table('venues', function (Blueprint $table) {
                try {
                    $table->dropIndex(['venues_kota_index']);
                    $table->dropIndex(['venues_is_active_index']);
                } catch (\Exception $e) {
                    // Index might not exist
                }
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                try {
                    $table->dropIndex(['users_email_index']);
                    $table->dropIndex(['users_phone_index']);
                } catch (\Exception $e) {
                    // Index might not exist
                }
            });
        }

        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                try {
                    $table->dropIndex(['notifications_notifiable_index']);
                    $table->dropIndex(['notifications_read_at_index']);
                    $table->dropIndex(['notifications_created_at_index']);
                } catch (\Exception $e) {
                    // Index might not exist
                }
            });
        }
    }

    /**
     * Check if index exists
     */
    private function hasIndex(string $table, string $index): bool
    {
        try {
            $indexes = Schema::getIndexes($table);
            return collect($indexes)->contains('name', $index);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check if column exists in table
     */
    private function hasColumn(string $table, string $column): bool
    {
        try {
            $columns = Schema::getColumnListing($table);
            return in_array($column, $columns);
        } catch (\Exception $e) {
            return false;
        }
    }
};
