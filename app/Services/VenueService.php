<?php

namespace App\Services;

use App\Models\Venue;
use App\Models\Studio;
use Illuminate\Support\Collection;

class VenueService
{
    /**
     * Get all active venues with studio count.
     */
    public function getActiveVenues(): Collection
    {
        return Venue::withCount(['studios' => fn ($q) => $q->where('is_active', true)])
            ->where('is_active', true)
            ->orderBy('nama')
            ->get();
    }

    /**
     * Get venues by city.
     */
    public function getVenuesByCity(string $city): Collection
    {
        return Venue::where('is_active', true)
            ->where('kota', 'like', "%{$city}%")
            ->orderBy('nama')
            ->get();
    }

    /**
     * Get all available cities.
     */
    public function getAvailableCities(): Collection
    {
        return Venue::where('is_active', true)
            ->whereNotNull('kota')
            ->distinct()
            ->pluck('kota')
            ->filter()
            ->sort()
            ->values();
    }

    /**
     * Get venue with full details.
     */
    public function getVenueDetails(Venue $venue): Venue
    {
        return $venue->load([
            'studios' => fn ($q) => $q->where('is_active', true)->withCount('jadwals')
        ]);
    }

    /**
     * Check if venue has available studios.
     */
    public function hasAvailableStudios(Venue $venue): bool
    {
        return $venue->studios()
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Get venue statistics.
     */
    public function getVenueStats(Venue $venue): array
    {
        $studios = $venue->studios()->where('is_active', true)->get();

        return [
            'total_studios' => $studios->count(),
            'total_schedules' => $studios->sum(fn ($s) => $s->jadwals()->count()),
            'total_capacity' => $studios->sum('kapasitas'),
            'active_schedules' => $studios->sum(
                fn ($s) => $s->jadwals()
                    ->whereDate('tanggal', '>=', now()->toDateString())
                    ->count()
            ),
        ];
    }

    /**
     * Search venues by name or city.
     */
    public function searchVenues(string $query): Collection
    {
        return Venue::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('nama', 'like', "%{$query}%")
                    ->orWhere('kota', 'like', "%{$query}%")
                    ->orWhere('alamat', 'like', "%{$query}%");
            })
            ->orderBy('nama')
            ->get();
    }

    /**
     * Get nearby venues based on coordinates.
     */
    public function getNearbyVenues(float $lat, float $lng, float $radiusKm = 10): Collection
    {
        return Venue::where('is_active', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function ($venue) use ($lat, $lng) {
                $venue->distance_km = $this->calculateDistance(
                    $lat,
                    $lng,
                    (float) $venue->latitude,
                    (float) $venue->longitude
                );
                return $venue;
            })
            ->filter(fn ($v) => $v->distance_km <= $radiusKm)
            ->sortBy('distance_km')
            ->values();
    }

    /**
     * Calculate distance using Haversine formula.
     */
    private function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}
