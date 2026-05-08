<?php

namespace App\Repositories;

use App\Models\Event;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class EventRepository
{
    /**
     * Get all active events with upcoming schedules.
     */
    public function getActiveEventsWithSchedules(): Collection
    {
        return Event::where('is_active', true)
            ->whereHas('jadwals', function ($q) {
                $today = now()->toDateString();
                $nowTime = now()->format('H:i:s');
                $q->where(function ($sub) use ($today, $nowTime) {
                    $sub->whereDate('tanggal', '>', $today)
                        ->orWhere(function ($inner) use ($today, $nowTime) {
                            $inner->whereDate('tanggal', $today)
                                ->whereTime('jam_mulai', '>=', $nowTime);
                        });
                });
            })
            ->with(['jadwals' => function ($q) {
                $today = now()->toDateString();
                $nowTime = now()->format('H:i:s');
                $q->where(function ($sub) use ($today, $nowTime) {
                    $sub->whereDate('tanggal', '>', $today)
                        ->orWhere(function ($inner) use ($today, $nowTime) {
                            $inner->whereDate('tanggal', $today)
                                ->whereTime('jam_mulai', '>=', $nowTime);
                        });
                })->orderBy('tanggal')->orderBy('jam_mulai');
            }])
            ->orderBy('judul')
            ->get();
    }

    /**
     * Get paginated active events.
     */
    public function getPaginatedActiveEvents(int $perPage = 12, ?string $genre = null): LengthAwarePaginator
    {
        $query = Event::where('is_active', true)
            ->whereHas('jadwals', function ($q) {
                $today = now()->toDateString();
                $nowTime = now()->format('H:i:s');
                $q->where(function ($sub) use ($today, $nowTime) {
                    $sub->whereDate('tanggal', '>', $today)
                        ->orWhere(function ($inner) use ($today, $nowTime) {
                            $inner->whereDate('tanggal', $today)
                                ->whereTime('jam_mulai', '>=', $nowTime);
                        });
                });
            });

        if ($genre) {
            $query->where('genre', 'like', "%{$genre}%");
        }

        return $query->orderBy('judul')
            ->paginate($perPage);
    }

    /**
     * Get event by ID with relations.
     */
    public function getEventById(int $id, array $relations = []): ?Event
    {
        $query = Event::where('id', $id)->where('is_active', true);

        if (!empty($relations)) {
            $query->with($relations);
        }

        return $query->first();
    }

    /**
     * Get available genres.
     */
    public function getAvailableGenres(): Collection
    {
        return Event::where('is_active', true)
            ->whereNotNull('genre')
            ->pluck('genre')
            ->flatMap(fn ($genre) => collect(explode(',', $genre))
                ->map(fn ($item) => trim($item))
                ->filter())
            ->unique()
            ->sort()
            ->values();
    }

    /**
     * Search events by keyword.
     */
    public function searchEvents(string $keyword): Collection
    {
        return Event::where('is_active', true)
            ->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('genre', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            })
            ->orderBy('judul')
            ->get();
    }

    /**
     * Get events by venue.
     */
    public function getEventsByVenue(int $venueId): Collection
    {
        return Event::where('is_active', true)
            ->whereHas('jadwals.studio', function ($q) use ($venueId) {
                $q->where('venue_id', $venueId);
            })
            ->with(['jadwals' => function ($q) use ($venueId) {
                $q->whereHas('studio', function ($sq) use ($venueId) {
                    $sq->where('venue_id', $venueId);
                });
            }])
            ->orderBy('judul')
            ->get();
    }

    /**
     * Get featured events (with most schedules).
     */
    public function getFeaturedEvents(int $limit = 6): Collection
    {
        return Event::where('is_active', true)
            ->withCount(['jadwals' => function ($q) {
                $today = now()->toDateString();
                $q->whereDate('tanggal', '>=', $today);
            }])
            ->having('jadwals_count', '>', 0)
            ->orderByDesc('jadwals_count')
            ->limit($limit)
            ->get();
    }
}
