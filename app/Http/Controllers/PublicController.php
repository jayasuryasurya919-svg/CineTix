<?php

namespace App\Http\Controllers;

use App\Models\DetailPemesanan;
use App\Models\Event;
use App\Models\Jadwal;
use App\Models\Review;
use App\Models\Studio;
use App\Models\Venue;
use App\Models\Voucher;
use App\Models\Wishlist;
use App\Support\PublicAsset;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Display public landing page with stats.
     */
    public function landing(): View
    {
        $stats = $this->getPublicStats();
        $previewItems = $this->getPreviewItems();
        $featuredEvents = $this->getFeaturedEvents();
        $popularEvents = $this->getPopularEvents();
        $cityHighlights = $this->getCityHighlights();
        $upcomingEvents = $this->getUpcomingEvents();
        $promoVouchers = $this->getPromoVouchers();
        $quickCities = $this->getQuickCities();

        return view('public.landing', compact(
            'stats',
            'previewItems',
            'featuredEvents',
            'popularEvents',
            'cityHighlights',
            'upcomingEvents',
            'promoVouchers',
            'quickCities'
        ));
    }

    /**
     * Display public policy and support information page.
     */
    public function policies(): View
    {
        return view('public.policies');
    }

    /**
     * Get public statistics.
     */
    private function getPublicStats(): array
    {
        // Menggunakan caching untuk statistik publik selama 10 menit
        return Cache::remember('public_stats', now()->addMinutes(10), function () {
            return [
                'events' => Event::count(),
                'venues' => Venue::count(),
                'studios' => Studio::count(),
                'jadwals' => Jadwal::count(),
            ];
        });
    }

    /**
     * Build landing preview media items (video + images).
     */
    private function getPreviewItems(): array
    {
        $items = [];

        $videoSources = [];
        $mp4Path = public_path('videos/event-preview.mp4');
        $webmPath = public_path('videos/event-preview.webm');
        $posterPath = public_path('images/preview/video-cover.svg');
        $posterUrl = is_file($posterPath) ? asset('images/preview/video-cover.svg') : null;
        $videoFallbackImage = public_path('videos/event-preview.webp');

        if (is_file($mp4Path)) {
            $videoSources[] = [
                'src' => asset('videos/event-preview.mp4') . '?v=' . filemtime($mp4Path),
                'type' => 'video/mp4',
            ];
        }

        if (is_file($webmPath)) {
            $videoSources[] = [
                'src' => asset('videos/event-preview.webm') . '?v=' . filemtime($webmPath),
                'type' => 'video/webm',
            ];
        }

        if (!empty($videoSources)) {
            $items[] = [
                'kind' => 'video',
                'sources' => $videoSources,
                'poster' => $posterUrl,
                'title' => 'Preview Eventix',
                'subtitle' => 'Pengalaman booking event yang cepat dan modern.',
            ];
        } elseif (is_file($videoFallbackImage)) {
            $items[] = [
                'kind' => 'image',
                'src' => asset('videos/event-preview.webp') . '?v=' . filemtime($videoFallbackImage),
                'title' => 'Preview Eventix',
                'subtitle' => 'Pengalaman booking event yang cepat dan modern.',
            ];
        } elseif (is_file(public_path('images/landing-light-festival.jpg'))) {
            $fallbackPath = public_path('images/landing-light-festival.jpg');
            $items[] = [
                'kind' => 'image',
                'src' => asset('images/landing-light-festival.jpg') . '?v=' . filemtime($fallbackPath),
                'title' => 'Preview Eventix',
                'subtitle' => 'Pengalaman booking event yang cepat dan modern.',
            ];
        }

        $spotlightFile = is_file(public_path('images/preview/spotlight.svg'))
            ? 'images/preview/spotlight.svg'
            : (is_file(public_path('images/preview/spotlight.webp')) ? 'images/preview/spotlight.webp' : null);

        $fallbackImages = array_filter([
            $spotlightFile ? ['file' => $spotlightFile, 'title' => 'Spotlight Stage', 'subtitle' => 'Temukan event terbaik dari berbagai kota.'] : null,
            ['file' => 'images/preview/crowd.svg', 'title' => 'Live Crowd', 'subtitle' => 'Booking tiket lebih cepat tanpa antre panjang.'],
            ['file' => 'images/preview/citynight.svg', 'title' => 'City Event Night', 'subtitle' => 'Pilih jadwal, kelas tiket, lalu bayar dalam satu alur.'],
        ]);

        foreach ($fallbackImages as $fallback) {
            $absolutePath = public_path($fallback['file']);
            if (!is_file($absolutePath)) {
                continue;
            }

            $items[] = [
                'kind' => 'image',
                'src' => asset($fallback['file']),
                'title' => $fallback['title'],
                'subtitle' => $fallback['subtitle'],
            ];
        }

        $eventImages = Event::query()
            ->where('is_active', true)
            ->whereHas('jadwals', function ($query) {
                $query->whereHas('studio.venue', fn ($venueQuery) => $venueQuery->where('is_active', true));
                $this->applyUpcomingScheduleFilter($query);
            })
            ->whereNotNull('poster')
            ->where('poster', '!=', '')
            ->orderByDesc('id')
            ->limit(5)
            ->get(['judul', 'poster'])
            ->map(function (Event $event) {
                return [
                    'kind' => 'image',
                    'src' => $this->resolveMediaUrl($event->poster) ?: asset('images/login-bg.png'),
                    'title' => $event->judul,
                    'subtitle' => 'Jelajahi event terbaru dan pilih sesi terbaikmu.',
                ];
            })
            ->values()
            ->all();

        $items = array_merge($items, $eventImages);

        if (empty($items)) {
            $items[] = [
                'kind' => 'image',
                'src' => asset('images/login-bg.png'),
                'title' => 'Eventix Preview',
                'subtitle' => 'Cari event, pilih jadwal, dan booking dalam hitungan detik.',
            ];
        }

        return $items;
    }

    /**
     * Get featured events for landing spotlight.
     */
    private function getFeaturedEvents(): array
    {
        $fallbackPoster = asset('images/login-bg.png');

        return Event::query()
            ->where('is_active', true)
            ->whereHas('jadwals', function ($query) {
                $query->whereHas('studio.venue', fn ($venueQuery) => $venueQuery->where('is_active', true));
                $this->applyUpcomingScheduleFilter($query);
            })
            ->orderByDesc('id')
            ->limit(8)
            ->get(['id', 'judul', 'genre', 'durasi', 'rating', 'poster'])
            ->map(function (Event $event) use ($fallbackPoster) {
                return [
                    'id' => $event->id,
                    'judul' => $event->judul,
                    'genre' => $event->genre,
                    'durasi' => $event->durasi,
                    'rating' => $event->rating,
                    'poster' => $this->resolveMediaUrl($event->poster) ?: $fallbackPoster,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Get popular events based on booking volume.
     */
    private function getPopularEvents(): array
    {
        $fallbackPoster = asset('images/login-bg.png');

        return Event::query()
            ->where('events.is_active', true)
            ->whereHas('jadwals', function ($query) {
                $query->selectRaw('1')
                    ->join('studios', 'studios.id', '=', 'jadwals.studio_id')
                    ->join('venues', 'venues.id', '=', 'studios.venue_id')
                    ->where('venues.is_active', true);
                $this->applyUpcomingScheduleFilter($query, 'jadwals');
            })
            ->withCount(['detailPemesanans as total_booked'])
            ->orderByDesc('total_booked')
            ->limit(6)
            ->get()
            ->map(function ($row) use ($fallbackPoster) {
                return [
                    'id' => $row->id,
                    'judul' => $row->judul,
                    'genre' => $row->genre,
                    'durasi' => (int) $row->durasi,
                    'rating' => $row->rating,
                    'poster' => $this->resolveMediaUrl($row->poster) ?: $fallbackPoster,
                    'total_booked' => (int) $row->total_booked,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Get city highlights for landing.
     */
    private function getCityHighlights(): array
    {
        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');

        return Venue::query()
            ->where('is_active', true)
            ->leftJoin('studios', 'venues.id', '=', 'studios.venue_id')
            ->leftJoin('jadwals', function ($join) use ($today, $nowTime) {
                $join->on('studios.id', '=', 'jadwals.studio_id')
                    ->where(function ($q) use ($today, $nowTime) {
                        $q->whereDate('jadwals.tanggal', '>', $today)
                            ->orWhere(function ($sub) use ($today, $nowTime) {
                                $sub->whereDate('jadwals.tanggal', $today)
                                    ->whereTime('jadwals.jam_mulai', '>=', $nowTime);
                            });
                    });
            })
            ->groupBy('venues.kota')
            ->orderByDesc(DB::raw('COUNT(DISTINCT jadwals.id)'))
            ->limit(6)
            ->get([
                'venues.kota',
                DB::raw('COUNT(DISTINCT venues.id) as total_venues'),
                DB::raw('COUNT(DISTINCT jadwals.id) as total_sessions'),
            ])
            ->map(function ($row) {
                return [
                    'kota' => $row->kota,
                    'total_venues' => (int) $row->total_venues,
                    'total_sessions' => (int) $row->total_sessions,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Get upcoming events with nearest schedule.
     */
    private function getUpcomingEvents(): array
    {
        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');
        $fallbackPoster = asset('images/login-bg.png');

        // Ambil ID event yang memiliki jadwal mendatang secara unik dan efisien
        $eventIds = Jadwal::query()
            ->select('event_id')
            ->tap(fn ($q) => $this->applyUpcomingScheduleFilter($q))
            ->whereHas('studio.venue', fn ($q) => $q->where('is_active', true))
            ->distinct()
            ->limit(6)
            ->pluck('event_id');

        $events = Event::with(['jadwals' => function($q) {
            $this->applyUpcomingScheduleFilter($q);
            $q->orderBy('tanggal')->orderBy('jam_mulai');
        }, 'jadwals.studio.venue'])
        ->whereIn('id', $eventIds)
        ->get();

        return $events->map(function ($event) use ($fallbackPoster) {
            $nextSession = $event->jadwals->first();
            return [
                'id' => $event->id,
                'judul' => $event->judul,
                'genre' => $event->genre,
                'rating' => $event->rating,
                'poster' => $this->resolveMediaUrl($event->poster) ?: $fallbackPoster,
                'tanggal' => optional($nextSession?->tanggal)->format('d M Y'),
                'jam_mulai' => $nextSession?->jam_mulai,
                'venue' => $nextSession?->studio?->venue?->nama,
                'kota' => $nextSession?->studio?->venue?->kota,
            ];
        })->all();
    }

    /**
     * Resolve media URL for hosted assets.
     */
    private function resolveMediaUrl(?string $path): ?string
    {
        return PublicAsset::url($path);
    }

    /**
     * Get active promo vouchers for landing banner.
     */
    private function getPromoVouchers(): array
    {
        $query = Voucher::valid();

        if (auth()->check()) {
            $userId = auth()->id();
            $query->whereNotExists(function ($subQuery) use ($userId) {
                $subQuery->selectRaw('1')
                    ->from('user_vouchers')
                    ->whereColumn('user_vouchers.voucher_id', 'vouchers.id')
                    ->where('user_vouchers.user_id', $userId);
            });
        }

        return $query
            ->orderByDesc('valid_until')
            ->limit(3)
            ->get(['name', 'code', 'type', 'value', 'max_discount', 'valid_until'])
            ->map(function (Voucher $voucher) {
                $valueLabel = $voucher->type === 'percentage'
                    ? ((int) $voucher->value) . '%'
                    : 'Rp ' . number_format((float) $voucher->value, 0, ',', '.');
                $cap = $voucher->max_discount
                    ? 'Maks Rp ' . number_format((float) $voucher->max_discount, 0, ',', '.')
                    : null;

                return [
                    'name' => $voucher->name,
                    'code' => strtoupper($voucher->code),
                    'value' => $valueLabel,
                    'cap' => $cap,
                    'valid_until' => optional($voucher->valid_until)->format('d M Y'),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Get quick city filters for landing.
     */
    private function getQuickCities(): array
    {
        return Venue::query()
            ->where('is_active', true)
            ->whereHas('studios.jadwals', function ($query) {
                $query->whereHas('event', fn ($eventQuery) => $eventQuery->where('is_active', true));
                $this->applyUpcomingScheduleFilter($query);
            })
            ->orderBy('kota')
            ->distinct()
            ->limit(6)
            ->pluck('kota')
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Display showtimes page with events and schedules.
     */
    public function showtimes(Request $request): View
    {
        $kota = $request->get('kota');
        $venueId = $request->get('venue_id');
        $genre = $request->get('genre');

        $venues = $this->getFilteredVenues($kota);
        $kotas = $this->getAvailableCities();
        $genres = $this->getAvailableGenres();
        $events = $this->getGroupedEvents($kota, $venueId, $genre);

        return view('public.showtimes', compact('events', 'venues', 'kotas', 'genres', 'kota', 'venueId', 'genre'));
    }

    /**
     * Get filtered venues based on city.
     */
    private function getFilteredVenues(?string $kota): Collection
    {
        return Venue::where('is_active', true)
            ->when($kota, fn ($q) => $q->where('kota', $kota))
            ->orderBy('nama')
            ->get();
    }

    /**
     * Get available cities from active venues.
     */
    private function getAvailableCities(): Collection
    {
        return Venue::where('is_active', true)
            ->orderBy('kota')
            ->distinct()
            ->pluck('kota');
    }

    /**
     * Get events grouped by venue with availability.
     */
    private function getGroupedEvents(?string $kota, ?string $venueId, ?string $genre = null): LengthAwarePaginator
    {
        $events = Event::query()
            ->where('is_active', true)
            ->when($genre, fn ($q) => $q->whereRaw('LOWER(genre) LIKE ?', ['%' . strtolower($genre) . '%']))
            ->whereHas('jadwals', function ($q) use ($kota, $venueId) {
                $q->whereHas('studio.venue', fn ($venueQuery) => $venueQuery->where('is_active', true))
                    ->where('max_tiket_regular', '>', 0)
                    ->when($kota, fn ($jadwalQuery) => $jadwalQuery->whereHas('studio.venue', fn ($v) => $v->where('kota', $kota)))
                    ->when($venueId, fn ($jadwalQuery) => $jadwalQuery->whereHas('studio.venue', fn ($v) => $v->whereKey($venueId)))
                    ->tap(fn ($jadwalQuery) => $this->applyUpcomingScheduleFilter($jadwalQuery));
            })
            ->orderBy('judul')
            ->paginate(6)
            ->withQueryString();

        $eventIds = $events->getCollection()->pluck('id');
        $jadwals = $this->getFilteredJadwals($kota, $venueId, $eventIds);
        $jadwals = $this->attachAvailability($jadwals);
        
        // Get review aggregates and wishlist counts
        $reviewStats = $this->getReviewStats($eventIds);
        $wishlistCounts = $this->getWishlistCounts($eventIds);

        $groupedByEvent = $jadwals->groupBy('event_id');

        $events->setCollection($events->getCollection()->map(function (Event $event) use ($groupedByEvent, $reviewStats, $wishlistCounts) {
            $items = $groupedByEvent->get($event->id, collect());
            $venueGroups = $items->groupBy(fn ($jadwal) => $jadwal->studio?->venue?->id ?? 0)
                ->map(fn ($rows) => [
                    'venue' => $rows->first()->studio?->venue,
                    'jadwals' => $rows,
                ])
                ->values();

            return [
                'event' => $event,
                'venues' => $venueGroups,
                'review_count' => $reviewStats[$event->id]['count'] ?? 0,
                'review_avg_rating' => $reviewStats[$event->id]['avg_rating'] ?? 0,
                'wishlist_count' => $wishlistCounts[$event->id] ?? 0,
            ];
        }));

        return $events;
    }

    /**
     * Get filtered jadwals based on parameters.
     */
    private function getFilteredJadwals(?string $kota, ?string $venueId, ?Collection $eventIds = null): Collection
    {
        return Jadwal::with(['event', 'studio.venue'])
            ->whereHas('event', fn ($q) => $q->where('is_active', true))
            ->whereHas('studio.venue', fn ($q) => $q->where('is_active', true))
            ->where('max_tiket_regular', '>', 0)
            ->when($eventIds && $eventIds->isNotEmpty(), fn ($q) => $q->whereIn('event_id', $eventIds))
            ->when($kota, fn ($q) => $q->whereHas('studio.venue', fn ($v) => $v->where('kota', $kota)))
            ->when($venueId, fn ($q) => $q->whereHas('studio.venue', fn ($v) => $v->whereKey($venueId)))
            ->tap(fn ($query) => $this->applyUpcomingScheduleFilter($query))
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();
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

    /**
     * Constrain a jadwal-capable query to future sessions only.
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

    /**
     * Get review aggregates by event.
     */
    private function getReviewStats(Collection $eventIds): array
    {
        if ($eventIds->isEmpty()) {
            return [];
        }

        return Review::whereIn('event_id', $eventIds)
            ->where('is_approved', true)
            ->selectRaw('event_id, COUNT(*) as count, AVG(rating) as avg_rating')
            ->groupBy('event_id')
            ->get()
            ->mapWithKeys(fn ($row) => [
                $row->event_id => [
                    'count' => (int) $row->count,
                    'avg_rating' => round((float) $row->avg_rating, 1),
                ]
            ])
            ->all();
    }

    /**
     * Get wishlist counts by event.
     */
    private function getWishlistCounts(Collection $eventIds): array
    {
        if ($eventIds->isEmpty()) {
            return [];
        }

        return Wishlist::whereIn('event_id', $eventIds)
            ->selectRaw('event_id, COUNT(*) as total')
            ->groupBy('event_id')
            ->get()
            ->mapWithKeys(fn ($row) => [$row->event_id => (int) $row->total])
            ->all();
    }

    /**
     * Get available genres for filtering.
     */
    private function getAvailableGenres(): Collection
    {
        return Event::where('is_active', true)
            ->whereHas('jadwals', function ($query) {
                $query->whereHas('studio.venue', fn ($venueQuery) => $venueQuery->where('is_active', true));
                $this->applyUpcomingScheduleFilter($query);
            })
            ->whereNotNull('genre')
            ->distinct()
            ->pluck('genre')
            ->flatMap(fn ($genres) => explode(',', $genres))
            ->map(fn ($g) => trim($g))
            ->filter()
            ->unique()
            ->sort()
            ->take(15)
            ->values();
    }

}
