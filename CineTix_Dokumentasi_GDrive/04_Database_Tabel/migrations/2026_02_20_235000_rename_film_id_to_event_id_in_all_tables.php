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
        // Rename in jadwals table
        Schema::table('jadwals', function (Blueprint $table) {
            if (Schema::hasColumn('jadwals', 'film_id') && !Schema::hasColumn('jadwals', 'event_id')) {
                $table->renameColumn('film_id', 'event_id');
            }
        });

        // Rename in reviews table (if exists)
        if ($this->tableExists('reviews')) {
            Schema::table('reviews', function (Blueprint $table) {
                if (Schema::hasColumn('reviews', 'film_id') && !Schema::hasColumn('reviews', 'event_id')) {
                    $table->renameColumn('film_id', 'event_id');
                }
            });
        }

        // Rename in wishlists table (if exists)
        if ($this->tableExists('wishlists')) {
            Schema::table('wishlists', function (Blueprint $table) {
                if (Schema::hasColumn('wishlists', 'film_id') && !Schema::hasColumn('wishlists', 'event_id')) {
                    $table->renameColumn('film_id', 'event_id');
                }
            });
        }
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert jadwals table
        Schema::table('jadwals', function (Blueprint $table) {
            if (Schema::hasColumn('jadwals', 'event_id') && !Schema::hasColumn('jadwals', 'film_id')) {
                $table->renameColumn('event_id', 'film_id');
            }
        });

        // Revert reviews table
        if ($this->tableExists('reviews')) {
            Schema::table('reviews', function (Blueprint $table) {
                if (Schema::hasColumn('reviews', 'event_id') && !Schema::hasColumn('reviews', 'film_id')) {
                    $table->renameColumn('event_id', 'film_id');
                }
            });
        }

        // Revert wishlists table
        if ($this->tableExists('wishlists')) {
            Schema::table('wishlists', function (Blueprint $table) {
                if (Schema::hasColumn('wishlists', 'event_id') && !Schema::hasColumn('wishlists', 'film_id')) {
                    $table->renameColumn('event_id', 'film_id');
                }
            });
        }
    }

};
