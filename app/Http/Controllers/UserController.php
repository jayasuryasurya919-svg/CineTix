<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Jadwal;
use App\Models\DetailPemesanan;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display user dashboard with events and schedules.
     */
    public function dashboard(Request $request): View
    {
        $events = $this->getFilteredEvents($request);
        $genres = $this->getAvailableGenres();
        $jadwals = $this->getTodaySchedules($request);
        $eventVenues = $this->getEventVenues();
        $totalPemesanans = $this->getUserBookingCount();

        return view('user.dashboard', [
            'events' => $events,
            'jadwals' => $jadwals,
            'totalPemesanans' => $totalPemesanans,
            'genres' => $genres,
            'genre' => $request->get('genre'),
            'eventVenues' => $eventVenues,
            'lat' => $request->filled('lat') ? (float) $request->get('lat') : null,
            'lng' => $request->filled('lng') ? (float) $request->get('lng') : null,
        ]);
    }

    /**
     * Get filtered events based on request parameters.
     * Only shows events with upcoming schedules.
     */
    private function getFilteredEvents(Request $request)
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

        if ($request->filled('genre')) {
            $query->where('genre', 'like', '%' . $request->get('genre') . '%');
        }

        return $query->orderBy('judul')
            ->paginate(6, ['*'], 'event_page')
            ->withQueryString();
    }

    /**
     * Get available genres from active events.
     */
    private function getAvailableGenres(): Collection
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
     * Get today's schedules with availability.
     */
    private function getTodaySchedules(Request $request): Collection
    {
        $jadwals = Jadwal::with(['event', 'studio.venue'])
            ->whereHas('event', fn ($q) => $q->where('is_active', true))
            ->where('max_tiket_regular', '>', 0)
            ->whereHas('studio.venue', fn ($q) => $q->where('is_active', true))
            ->whereDate('tanggal', now()->toDateString())
            ->whereTime('jam_mulai', '>=', now()->format('H:i:s'))
            ->orderBy('jam_mulai')
            ->get();

        $jadwals = $this->attachAvailability($jadwals);

        if ($request->filled(['lat', 'lng'])) {
            $jadwals = $this->sortByDistance($jadwals, (float) $request->get('lat'), (float) $request->get('lng'));
        }

        return $jadwals->take(6);
    }

    /**
     * Sort schedules by distance from user location.
     */
    private function sortByDistance(Collection $jadwals, float $lat, float $lng): Collection
    {
        return $jadwals->map(function ($jadwal) use ($lat, $lng) {
            $venue = $jadwal->studio?->venue;
            $jadwal->distance_km = ($venue && $venue->latitude && $venue->longitude)
                ? $this->calculateDistance($lat, $lng, (float) $venue->latitude, (float) $venue->longitude)
                : null;
            return $jadwal;
        })->sortBy(fn ($jadwal) => $jadwal->distance_km ?? PHP_INT_MAX)->values();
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

    /**
     * Get venues grouped by event.
     */
    private function getEventVenues(): Collection
    {
        return Jadwal::with('studio.venue')
            ->whereHas('event', fn ($q) => $q->where('is_active', true))
            ->where(function ($q) {
                $today = now()->toDateString();
                $nowTime = now()->format('H:i:s');
                $q->whereDate('tanggal', '>', $today)
                    ->orWhere(function ($sub) use ($today, $nowTime) {
                        $sub->whereDate('tanggal', $today)
                            ->whereTime('jam_mulai', '>=', $nowTime);
                    });
            })
            ->get()
            ->groupBy('event_id')
            ->map(fn ($rows) => $rows
                ->map(fn ($j) => $j->studio?->venue?->nama)
                ->filter()
                ->unique()
                ->values());
    }

    /**
     * Get user's total booking count.
     */
    private function getUserBookingCount(): int
    {
        return Pemesanan::where('user_id', Auth::guard('web')->id())->count();
    }

    /**
     * Display event detail with schedules.
     */
    public function eventDetail(Event $event): View
    {
        if (!$event->is_active) {
            abort(404);
        }

        $event->loadMissing([
            'admin',
            'reviews' => fn ($query) => $query->latest()->limit(5),
        ]);

        $jadwals = $this->getEventSchedules($event);

        return view('user.film.show', compact('event', 'jadwals'));
    }

    /**
     * Get upcoming schedules for an event.
     */
    private function getEventSchedules(Event $event): Collection
    {
        $jadwals = Jadwal::with(['studio.venue'])
            ->where('event_id', $event->id)
            ->where(function ($q) {
                $today = now()->toDateString();
                $nowTime = now()->format('H:i:s');
                $q->whereDate('tanggal', '>', $today)
                    ->orWhere(function ($sub) use ($today, $nowTime) {
                        $sub->whereDate('tanggal', $today)
                            ->whereTime('jam_mulai', '>=', $nowTime);
                    });
            })
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return $this->attachAvailability($jadwals)
            ->groupBy(fn ($jadwal) => optional($jadwal->tanggal)->format('Y-m-d'));
    }

    /**
     * Attach availability info to schedules.
     */
    private function attachAvailability(Collection $jadwals): Collection
    {
        if ($jadwals->isEmpty()) {
            return $jadwals;
        }

        $jadwalIds = $jadwals->pluck('id')->all();
        $bookedByJadwal = DetailPemesanan::whereIn('jadwal_id', $jadwalIds)
            ->selectRaw('jadwal_id, COUNT(*) as total')
            ->groupBy('jadwal_id')
            ->pluck('total', 'jadwal_id');

        return $jadwals->map(function ($jadwal) use ($bookedByJadwal) {
            $quota = (int) ($jadwal->max_tiket_regular ?? 0);
            $booked = (int) ($bookedByJadwal[$jadwal->id] ?? 0);
            $jadwal->remaining_total = max(0, $quota - $booked);
            $jadwal->is_sold_out = $jadwal->remaining_total <= 0;
            return $jadwal;
        });
    }
}
