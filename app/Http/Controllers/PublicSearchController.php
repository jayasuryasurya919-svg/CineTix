<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Jadwal;
use App\Models\Venue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PublicSearchController extends Controller
{
    /**
     * AJAX search for events and venues.
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([
                'events' => [],
                'venues' => [],
                'jadwals' => [],
            ]);
        }

        $events = $this->searchEvents($query);
        $venues = $this->searchVenues($query);
        $jadwals = $this->searchJadwals($query);

        return response()->json([
            'events' => $events,
            'venues' => $venues,
            'jadwals' => $jadwals,
            'count' => count($events) + count($venues) + count($jadwals),
        ]);
    }

    /**
     * Search events by keyword.
     */
    private function searchEvents(string $query): array
    {
        return Event::where('is_active', true)
            ->whereHas('jadwals', function ($jadwalQuery) {
                $jadwalQuery->whereHas('studio.venue', fn ($venueQuery) => $venueQuery->where('is_active', true));
                $this->applyUpcomingScheduleFilter($jadwalQuery);
            })
            ->where(function ($q) use ($query) {
                $q->where('judul', 'like', "%{$query}%")
                    ->orWhere('genre', 'like', "%{$query}%")
                    ->orWhere('deskripsi', 'like', "%{$query}%");
            })
            ->orderBy('judul')
            ->limit(10)
            ->get()
            ->map(function (Event $event) {
                return [
                    'id' => $event->id,
                    'title' => $event->judul,
                    'genre' => $event->genre,
                    'rating' => $event->rating,
                    'poster' => $event->poster_url ?: asset('images/no-poster.png'),
                    'url' => route('user.events.show', $event),
                ];
            })
            ->toArray();
    }

    /**
     * Search venues by keyword.
     */
    private function searchVenues(string $query): array
    {
        return Venue::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('nama', 'like', "%{$query}%")
                    ->orWhere('kota', 'like', "%{$query}%")
                    ->orWhere('alamat', 'like', "%{$query}%");
            })
            ->orderBy('nama')
            ->limit(5)
            ->get()
            ->map(function (Venue $venue) {
                return [
                    'id' => $venue->id,
                    'name' => $venue->nama,
                    'city' => $venue->kota,
                    'address' => Str::limit($venue->alamat, 50),
                    'url' => route('public.showtimes', ['venue_id' => $venue->id]),
                ];
            })
            ->toArray();
    }

    /**
     * Search upcoming schedules.
     */
    private function searchJadwals(string $query): array
    {
        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');

        return Jadwal::whereHas('event', fn ($q) => $q->where('is_active', true))
            ->whereHas('studio.venue', fn ($q) => $q->where('is_active', true))
            ->where(function ($q) use ($today, $nowTime) {
                $q->whereDate('tanggal', '>', $today)
                    ->orWhere(function ($sub) use ($today, $nowTime) {
                        $sub->whereDate('tanggal', $today)
                            ->whereTime('jam_mulai', '>=', $nowTime);
                    });
            })
            ->whereHas('event', fn ($q) => $q->where('judul', 'like', "%{$query}%"))
            ->with(['event', 'studio.venue'])
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->limit(10)
            ->get()
            ->map(function (Jadwal $jadwal) {
                return [
                    'id' => $jadwal->id,
                    'event_title' => $jadwal->event?->judul,
                    'venue' => $jadwal->studio?->venue?->nama,
                    'city' => $jadwal->studio?->venue?->kota,
                    'date' => $jadwal->tanggal?->format('d M'),
                    'time' => $jadwal->jam_mulai?->format('H:i'),
                    'price' => $jadwal->harga_tiket,
                    'url' => route('user.bookings.create', ['jadwal_id' => $jadwal->id]),
                ];
            })
            ->toArray();
    }

    /**
     * Get search suggestions for autocomplete.
     */
    public function suggestions(Request $request): JsonResponse
    {
        $query = $request->get('q', '');

        if ($request->get('trend')) {
            $today = now()->toDateString();
            $nowTime = now()->format('H:i:s');

            $trendCount = Jadwal::query()
                ->whereHas('event', fn ($q) => $q->where('is_active', true))
                ->whereHas('studio.venue', fn ($q) => $q->where('is_active', true))
                ->where(function ($q) use ($today, $nowTime) {
                    $q->whereDate('tanggal', '>=', $today)
                        ->orWhere(function ($sub) use ($today, $nowTime) {
                            $sub->whereDate('tanggal', $today)
                                ->whereTime('jam_mulai', '>=', $nowTime);
                        });
                })
                ->count();

            return response()->json(['trend' => $trendCount]);
        }
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $suggestions = collect();

        // Event suggestions
        $events = Event::where('is_active', true)
            ->whereHas('jadwals', function ($jadwalQuery) {
                $jadwalQuery->whereHas('studio.venue', fn ($venueQuery) => $venueQuery->where('is_active', true));
                $this->applyUpcomingScheduleFilter($jadwalQuery);
            })
            ->where('judul', 'like', "%{$query}%")
            ->limit(5)
            ->get();
        
        foreach ($events as $event) {
            $suggestions->push([
                'type' => 'event',
                'text' => $event->judul,
                'icon' => 'bi-calendar-event',
                'url' => route('user.events.show', $event),
            ]);
        }

        // Genre suggestions
        $genres = Event::where('is_active', true)
            ->whereHas('jadwals', function ($jadwalQuery) {
                $jadwalQuery->whereHas('studio.venue', fn ($venueQuery) => $venueQuery->where('is_active', true));
                $this->applyUpcomingScheduleFilter($jadwalQuery);
            })
            ->whereNotNull('genre')
            ->pluck('genre')
            ->flatMap(fn ($g) => explode(',', $g))
            ->map(fn ($g) => trim($g))
            ->filter()
            ->unique()
            ->filter(fn ($g) => stripos($g, $query) !== false)
            ->take(3);

        foreach ($genres as $genre) {
            $suggestions->push([
                'type' => 'genre',
                'text' => $genre,
                'icon' => 'bi-tag',
                'url' => route('public.showtimes', ['genre' => $genre]),
            ]);
        }

        // City/Venue suggestions
        $venues = Venue::where('is_active', true)
            ->where('kota', 'like', "%{$query}%")
            ->limit(3)
            ->get();

        foreach ($venues as $venue) {
            $suggestions->push([
                'type' => 'city',
                'text' => $venue->kota,
                'icon' => 'bi-geo-alt',
                'url' => route('public.showtimes', ['kota' => $venue->kota]),
            ]);
        }

        return response()->json($suggestions->toArray());
    }

    /**
     * Constrain schedule-aware queries to future sessions only.
     */
    private function applyUpcomingScheduleFilter($query, string $table = 'jadwals'): void
    {
        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');

        $query->where(function ($builder) use ($table, $today, $nowTime) {
            $builder->whereDate($table . '.tanggal', '>', $today)
                ->orWhere(function ($sub) use ($table, $today, $nowTime) {
                    $sub->whereDate($table . '.tanggal', $today)
                        ->whereTime($table . '.jam_mulai', '>=', $nowTime);
                });
        });
    }
}

