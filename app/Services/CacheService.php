<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Jadwal;
use Illuminate\Support\Facades\Cache;

class CacheService
{
    /**
     * Cache TTL in seconds (1 hour)
     */
    private const CACHE_TTL = 3600;

    /**
     * Get active events from cache or database
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActiveEvents()
    {
        return Cache::remember('events.active', self::CACHE_TTL, function () {
            return Event::active()
                ->orderBy('judul')
                ->get();
        });
    }

    /**
     * Get event by ID with caching
     *
     * @param int $id
     * @return Event|null
     */
    public function getEventById(int $id): ?Event
    {
        return Cache::remember("event.{$id}", self::CACHE_TTL, function () use ($id) {
            return Event::find($id);
        });
    }

    /**
     * Get schedules for a specific date with caching
     *
     * @param string $date
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getSchedulesByDate(string $date)
    {
        return Cache::remember("schedules.date.{$date}", self::CACHE_TTL, function () use ($date) {
            return Jadwal::with(['event', 'studio'])
                ->whereDate('tanggal', $date)
                ->orderBy('jam_mulai')
                ->get();
        });
    }

    /**
     * Get upcoming schedules with caching
     *
     * @param int $days
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUpcomingSchedules(int $days = 7)
    {
        $cacheKey = "schedules.upcoming.{$days}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($days) {
            $startDate = now();
            $endDate = now()->addDays($days);

            return Jadwal::with(['event', 'studio'])
                ->whereDate('tanggal', '>=', $startDate)
                ->whereDate('tanggal', '<=', $endDate)
                ->orderBy('tanggal')
                ->orderBy('jam_mulai')
                ->get();
        });
    }

    /**
     * Clear event-related caches
     *
     * @param int|null $eventId
     * @return void
     */
    public function clearEventCache(?int $eventId = null): void
    {
        Cache::forget('events.active');

        if ($eventId) {
            Cache::forget("event.{$eventId}");
        }
    }

    /**
     * Clear schedule-related caches
     *
     * @param string|null $date
     * @return void
     */
    public function clearScheduleCache(?string $date = null): void
    {
        if ($date) {
            Cache::forget("schedules.date.{$date}");
        } else {
            // Clear all schedule caches
            Cache::flush();
        }

        // Clear upcoming schedules cache
        Cache::forget('schedules.upcoming.7');
    }

    /**
     * Get venue list with caching
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActiveVenues()
    {
        return Cache::remember('venues.active', self::CACHE_TTL, function () {
            return \App\Models\Venue::active()
                ->orderBy('nama')
                ->get();
        });
    }

    /**
     * Clear venue cache
     *
     * @return void
     */
    public function clearVenueCache(): void
    {
        Cache::forget('venues.active');
    }
}
