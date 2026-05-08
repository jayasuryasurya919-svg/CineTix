<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\Event;
use App\Models\Studio;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;

class JadwalService
{
    /**
     * Get upcoming schedules with filters.
     */
    public function getUpcomingSchedules(array $filters = []): Collection
    {
        $query = Jadwal::with(['event', 'studio.venue'])
            ->whereHas('event', fn ($q) => $q->where('is_active', true))
            ->whereHas('studio.venue', fn ($q) => $q->where('is_active', true))
            ->where('max_tiket_regular', '>', 0);

        $this->applyUpcomingFilter($query);
        $this->applyFilters($query, $filters);

        return $query->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();
    }

    /**
     * Get schedules for a specific event.
     */
    public function getEventSchedules(Event $event): Collection
    {
        return Jadwal::with(['studio.venue'])
            ->where('event_id', $event->id)
            ->where(function ($q) {
                $this->applyUpcomingFilter($q);
            })
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();
    }

    /**
     * Get today's schedules.
     */
    public function getTodaySchedules(): Collection
    {
        return Jadwal::with(['event', 'studio.venue'])
            ->whereDate('tanggal', now()->toDateString())
            ->whereTime('jam_mulai', '>=', now()->format('H:i:s'))
            ->whereHas('event', fn ($q) => $q->where('is_active', true))
            ->where('max_tiket_regular', '>', 0)
            ->orderBy('jam_mulai')
            ->get();
    }

    /**
     * Check if schedule has available quota.
     */
    public function hasAvailableQuota(Jadwal $jadwal, int $requestedQuantity = 1): bool
    {
        $booked = $jadwal->detailPemesanans()->count();
        $remaining = $jadwal->max_tiket_regular - $booked;

        return $remaining >= $requestedQuantity;
    }

    /**
     * Get remaining quota for a schedule.
     */
    public function getRemainingQuota(Jadwal $jadwal): int
    {
        $booked = $jadwal->detailPemesanans()->count();
        return max(0, $jadwal->max_tiket_regular - $booked);
    }

    /**
     * Check for scheduling conflicts.
     */
    public function checkConflicts(Jadwal $newJadwal, ?int $excludeId = null): Collection
    {
        $query = Jadwal::where('studio_id', $newJadwal->studio_id)
            ->whereDate('tanggal', $newJadwal->tanggal)
            ->where(function ($q) use ($newJadwal) {
                $q->whereBetween('jam_mulai', [$newJadwal->jam_mulai, $newJadwal->jam_selesai])
                    ->orWhereBetween('jam_selesai', [$newJadwal->jam_mulai, $newJadwal->jam_selesai])
                    ->orWhere(function ($sub) use ($newJadwal) {
                        $sub->where('jam_mulai', '<=', $newJadwal->jam_mulai)
                            ->where('jam_selesai', '>=', $newJadwal->jam_selesai);
                    });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->get();
    }

    /**
     * Calculate end time based on event duration.
     */
    public function calculateEndTime(string $startTime, int $durationMinutes): string
    {
        return Carbon::createFromFormat('H:i:s', $startTime)
            ->addMinutes($durationMinutes)
            ->format('H:i:s');
    }

    /**
     * Apply upcoming filter to query.
     */
    private function applyUpcomingFilter(Builder $query): void
    {
        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');

        $query->where(function ($q) use ($today, $nowTime) {
            $q->whereDate('tanggal', '>', $today)
                ->orWhere(function ($sub) use ($today, $nowTime) {
                    $sub->whereDate('tanggal', $today)
                        ->whereTime('jam_mulai', '>=', $nowTime);
                });
        });
    }

    /**
     * Apply additional filters.
     */
    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['event_id'])) {
            $query->where('event_id', $filters['event_id']);
        }

        if (!empty($filters['studio_id'])) {
            $query->where('studio_id', $filters['studio_id']);
        }

        if (!empty($filters['venue_id'])) {
            $query->whereHas('studio', fn ($q) => $q->where('venue_id', $filters['venue_id']));
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('tanggal', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('tanggal', '<=', $filters['date_to']);
        }
    }
}
