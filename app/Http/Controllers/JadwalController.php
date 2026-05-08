<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Jadwal;
use App\Models\Studio;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $deletedCount = $this->cleanupFinishedSchedules();

        $query = Jadwal::query();

        // Filter by admin's events (except for owner)
        $admin = auth('admin')->user();
        $adminEventIds = [];
        if ($admin && !$admin->is_owner) {
            $adminEventIds = Event::where('admin_id', $admin->id)->pluck('id')->toArray();
            $query->whereIn('event_id', $adminEventIds);
        }

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('studio_id')) {
            $query->where('studio_id', $request->studio_id);
        }

        if ($request->filled('tanggal_from')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_from);
        }

        if ($request->filled('tanggal_to')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_to);
        }

        // Filter events list by admin's events
        if ($admin && !$admin->is_owner) {
            $events = Event::where('admin_id', $admin->id)->orderBy('judul')->get();
        } else {
            $events = Event::orderBy('judul')->get();
        }
        
        $studiosQuery = Studio::with('venue');
        if ($admin && !$admin->is_owner && $this->supportsStudioColumn('admin_id')) {
            $studiosQuery->where('admin_id', $admin->id);
        }
        $studios = $studiosQuery->orderBy('nama')->get();
        $jadwals = (clone $query)
            ->with(['event', 'studio'])
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        $dateRowsCollection = $jadwals
            ->groupBy(fn ($item) => optional($item->tanggal)->format('Y-m-d'))
            ->map(function ($items, $date) {
                $jamSelesai = $items->pluck('jam_selesai')->filter()->max();

                return (object) [
                    'tanggal' => $date,
                    'total_sesi' => $items->count(),
                    'total_event' => $items->pluck('event_id')->filter()->unique()->count(),
                    'jam_mulai' => $items->pluck('jam_mulai')->filter()->min(),
                    'jam_selesai' => $jamSelesai,
                ];
            })
            ->sortBy('tanggal')
            ->values();

        $perPage = 10;
        $page = max(1, (int) $request->get('page', 1));
        $total = $dateRowsCollection->count();
        $currentItems = $dateRowsCollection->slice(($page - 1) * $perPage, $perPage)->values();

        $dateRows = new LengthAwarePaginator(
            $currentItems,
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $stats = [
            'days' => $dateRowsCollection->count(),
            'sessions' => $jadwals->count(),
            'events' => $jadwals->pluck('event_id')->filter()->unique()->count(),
        ];

        return view('admin.jadwal.index', compact('dateRows', 'events', 'studios', 'deletedCount', 'stats'));
    }

    public function dateDetail(Request $request, string $tanggal)
    {
        $date = Carbon::parse($tanggal)->toDateString();
        
        $query = Jadwal::with(['event', 'studio'])
            ->whereDate('tanggal', $date);

        // Filter by admin's events (except for owner)
        $admin = auth('admin')->user();
        if ($admin && !$admin->is_owner) {
            $adminEventIds = Event::where('admin_id', $admin->id)->pluck('id')->toArray();
            $query->whereIn('event_id', $adminEventIds);
        }

        $jadwals = $query->orderBy('jam_mulai')
            ->paginate(10)
            ->withQueryString();

        return view('admin.jadwal.date', compact('jadwals', 'date'));
    }

    public function create()
    {
        // Get events based on admin ownership
        $admin = auth('admin')->user();
        if ($admin && !$admin->is_owner) {
            $events = Event::where('admin_id', $admin->id)->orderBy('judul')->get();
        } else {
            $events = Event::orderBy('judul')->get();
        }
        
        $studiosQuery = Studio::with('venue');
        if ($admin && !$admin->is_owner && $this->supportsStudioColumn('admin_id')) {
            $studiosQuery->where('admin_id', $admin->id);
        }
        $studios = $studiosQuery->orderBy('nama')->get();

        return view('admin.jadwal.create', compact('events', 'studios'));
    }

    public function store(Request $request)
    {
        // Validate event belongs to admin
        $admin = auth('admin')->user();
        $eventRules = ['required', 'exists:events,id'];
        if ($admin && !$admin->is_owner) {
            $eventRules[] = function ($attribute, $value, $fail) use ($admin) {
                $event = Event::find($value);
                if (!$event || $event->admin_id != $admin->id) {
                    $fail('Event yang dipilih bukan milik Anda.');
                }
            };
        }

        $validated = $request->validate([
            'event_id' => $eventRules,
            'studio_id' => [
                'required',
                'exists:studios,id',
                function ($attribute, $value, $fail) use ($admin) {
                    if (!$admin || $admin->is_owner || !$this->supportsStudioColumn('admin_id')) {
                        return;
                    }

                    $studio = Studio::find($value);
                    if (!$studio || $studio->admin_id != $admin->id) {
                        $fail('Ruang/panggung yang dipilih bukan milik Anda.');
                    }
                },
            ],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i'],
            'harga_tiket' => ['required', 'integer', 'min:0'],
            'max_tiket_regular' => ['required', 'integer', 'min:1'],
        ]);

        $event = Event::findOrFail($validated['event_id']);
        $start = Carbon::parse($validated['tanggal'] . ' ' . $validated['jam_mulai']);
        $end = $validated['jam_selesai']
            ? Carbon::parse($validated['tanggal'] . ' ' . $validated['jam_selesai'])
            : (clone $start)->addMinutes($event->durasi);

        if ($end->lessThanOrEqualTo($start)) {
            return back()
                ->withInput()
                ->withErrors(['jam_selesai' => 'Jam selesai harus setelah jam mulai.']);
        }

        $existing = Jadwal::with('event')
            ->where('studio_id', $validated['studio_id'])
            ->whereDate('tanggal', $validated['tanggal'])
            ->get();

        foreach ($existing as $item) {
            $itemStart = Carbon::parse($item->tanggal->format('Y-m-d') . ' ' . $item->jam_mulai);
            $itemEnd = $item->jam_selesai
                ? Carbon::parse($item->tanggal->format('Y-m-d') . ' ' . $item->jam_selesai)
                : (clone $itemStart)->addMinutes($item->event?->durasi ?? 0);

            if ($start->lt($itemEnd) && $end->gt($itemStart)) {
                return back()
                    ->withInput()
                    ->withErrors(['jam_mulai' => 'Jadwal bentrok dengan jadwal lain di studio yang sama.']);
            }
        }

        $sameEventSchedules = Jadwal::with(['event', 'studio.venue'])
            ->where('event_id', $validated['event_id'])
            ->whereDate('tanggal', $validated['tanggal'])
            ->get();
        $targetStudio = Studio::with('venue')->findOrFail($validated['studio_id']);

        foreach ($sameEventSchedules as $item) {
            $itemStart = Carbon::parse($item->tanggal->format('Y-m-d') . ' ' . $item->jam_mulai);
            $itemEnd = $item->jam_selesai
                ? Carbon::parse($item->tanggal->format('Y-m-d') . ' ' . $item->jam_selesai)
                : (clone $itemStart)->addMinutes($item->event?->durasi ?? 0);

            if ($this->isDifferentCityForSameEventDay($targetStudio, $item->studio)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'event_id' => 'Event yang sama di tanggal yang sama hanya boleh dijadwalkan di satu kota.',
                    ]);
            }

            if ($start->lt($itemEnd) && $end->gt($itemStart)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'event_id' => 'Event yang sama tidak boleh berjalan bersamaan di tempat/stage berbeda pada waktu yang sama.',
                    ]);
            }

            if ($this->isTravelGapTooShort($start, $end, $targetStudio, $itemStart, $itemEnd, $item->studio)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'event_id' => 'Jeda jadwal event yang sama antar venue terlalu dekat. Beri jarak minimal 2 jam (kota sama) atau 4 jam (beda kota).',
                    ]);
            }
        }

        $normalizedStartTime = strlen((string) $validated['jam_mulai']) === 5
            ? $validated['jam_mulai'] . ':00'
            : $validated['jam_mulai'];

        $duplicateStartTime = Jadwal::whereDate('tanggal', $validated['tanggal'])
            ->where('jam_mulai', $normalizedStartTime)
            ->exists();

        if ($duplicateStartTime) {
            return back()
                ->withInput()
                ->withErrors(['jam_mulai' => 'Jam mulai sudah dipakai pada tanggal ini. Pilih jam lain.']);
        }

        $validated['jam_selesai'] = $end->format('H:i');

        Jadwal::create($validated);

        return redirect()
            ->route('admin.jadwals.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        // Check authorization - only event owner or owner admin can edit
        $this->authorizeJadwal($jadwal);

        // Get events based on admin ownership
        $admin = auth('admin')->user();
        if ($admin && !$admin->is_owner) {
            $events = Event::where('admin_id', $admin->id)->orderBy('judul')->get();
        } else {
            $events = Event::orderBy('judul')->get();
        }
        
        $studios = Studio::with('venue')->orderBy('nama')->get();

        return view('admin.jadwal.edit', compact('jadwal', 'events', 'studios'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        // Check authorization - only event owner or owner admin can update
        $this->authorizeJadwal($jadwal);

        // Validate event belongs to admin
        $admin = auth('admin')->user();
        $eventRules = ['required', 'exists:events,id'];
        if ($admin && !$admin->is_owner) {
            $eventRules[] = function ($attribute, $value, $fail) use ($admin) {
                $event = Event::find($value);
                if (!$event || $event->admin_id != $admin->id) {
                    $fail('Event yang dipilih bukan milik Anda.');
                }
            };
        }

        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'studio_id' => [
                'required',
                'exists:studios,id',
                function ($attribute, $value, $fail) use ($admin) {
                    if (!$admin || $admin->is_owner || !$this->supportsStudioColumn('admin_id')) {
                        return;
                    }

                    $studio = Studio::find($value);
                    if (!$studio || $studio->admin_id != $admin->id) {
                        $fail('Ruang/panggung yang dipilih bukan milik Anda.');
                    }
                },
            ],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i'],
            'harga_tiket' => ['required', 'integer', 'min:0'],
            'max_tiket_regular' => ['required', 'integer', 'min:1'],
        ]);

        $event = Event::findOrFail($validated['event_id']);
        $start = Carbon::parse($validated['tanggal'] . ' ' . $validated['jam_mulai']);
        $end = $validated['jam_selesai']
            ? Carbon::parse($validated['tanggal'] . ' ' . $validated['jam_selesai'])
            : (clone $start)->addMinutes($event->durasi);

        if ($end->lessThanOrEqualTo($start)) {
            return back()
                ->withInput()
                ->withErrors(['jam_selesai' => 'Jam selesai harus setelah jam mulai.']);
        }

        $existing = Jadwal::with('event')
            ->where('studio_id', $validated['studio_id'])
            ->whereDate('tanggal', $validated['tanggal'])
            ->where('id', '!=', $jadwal->id)
            ->get();

        foreach ($existing as $item) {
            $itemStart = Carbon::parse($item->tanggal->format('Y-m-d') . ' ' . $item->jam_mulai);
            $itemEnd = $item->jam_selesai
                ? Carbon::parse($item->tanggal->format('Y-m-d') . ' ' . $item->jam_selesai)
                : (clone $itemStart)->addMinutes($item->event?->durasi ?? 0);

            if ($start->lt($itemEnd) && $end->gt($itemStart)) {
                return back()
                    ->withInput()
                    ->withErrors(['jam_mulai' => 'Jadwal bentrok dengan jadwal lain di studio yang sama.']);
            }
        }

        $sameEventSchedules = Jadwal::with(['event', 'studio.venue'])
            ->where('event_id', $validated['event_id'])
            ->whereDate('tanggal', $validated['tanggal'])
            ->where('id', '!=', $jadwal->id)
            ->get();
        $targetStudio = Studio::with('venue')->findOrFail($validated['studio_id']);

        foreach ($sameEventSchedules as $item) {
            $itemStart = Carbon::parse($item->tanggal->format('Y-m-d') . ' ' . $item->jam_mulai);
            $itemEnd = $item->jam_selesai
                ? Carbon::parse($item->tanggal->format('Y-m-d') . ' ' . $item->jam_selesai)
                : (clone $itemStart)->addMinutes($item->event?->durasi ?? 0);

            if ($this->isDifferentCityForSameEventDay($targetStudio, $item->studio)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'event_id' => 'Event yang sama di tanggal yang sama hanya boleh dijadwalkan di satu kota.',
                    ]);
            }

            if ($start->lt($itemEnd) && $end->gt($itemStart)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'event_id' => 'Event yang sama tidak boleh berjalan bersamaan di tempat/stage berbeda pada waktu yang sama.',
                    ]);
            }

            if ($this->isTravelGapTooShort($start, $end, $targetStudio, $itemStart, $itemEnd, $item->studio)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'event_id' => 'Jeda jadwal event yang sama antar venue terlalu dekat. Beri jarak minimal 2 jam (kota sama) atau 4 jam (beda kota).',
                    ]);
            }
        }

        $normalizedStartTime = strlen((string) $validated['jam_mulai']) === 5
            ? $validated['jam_mulai'] . ':00'
            : $validated['jam_mulai'];

        $duplicateStartTime = Jadwal::whereDate('tanggal', $validated['tanggal'])
            ->where('jam_mulai', $normalizedStartTime)
            ->where('id', '!=', $jadwal->id)
            ->exists();

        if ($duplicateStartTime) {
            return back()
                ->withInput()
                ->withErrors(['jam_mulai' => 'Jam mulai sudah dipakai pada tanggal ini. Pilih jam lain.']);
        }

        $validated['jam_selesai'] = $end->format('H:i');

        $jadwal->update($validated);

        return redirect()
            ->route('admin.jadwals.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        // Check authorization - only event owner or owner admin can delete
        $this->authorizeJadwal($jadwal);

        $jadwal->delete();

        return redirect()
            ->route('admin.jadwals.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    /**
     * Authorize jadwal access for non-owner admins.
     */
    private function authorizeJadwal(Jadwal $jadwal): void
    {
        $admin = auth('admin')->user();
        
        // Allow if admin is owner
        if ($admin && $admin->is_owner) {
            return;
        }

        // Allow if admin owns the event
        $event = $jadwal->event;
        if ($event && $event->admin_id === $admin->id) {
            return;
        }

        // Deny access
        abort(403, 'Anda tidak memiliki akses ke jadwal ini.');
    }

    public function export(Request $request)
    {
        $query = Jadwal::with(['event.admin', 'studio']);

        // Filter by admin's events (except for owner)
        $admin = auth('admin')->user();
        if ($admin && !$admin->is_owner) {
            $adminEventIds = Event::where('admin_id', $admin->id)->pluck('id')->toArray();
            $query->whereIn('event_id', $adminEventIds);
        }

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('studio_id')) {
            $query->where('studio_id', $request->studio_id);
        }

        if ($request->filled('tanggal_from')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_from);
        }

        if ($request->filled('tanggal_to')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_to);
        }

        $jadwals = $query->orderByDesc('tanggal')->orderByDesc('jam_mulai')->get();
        $filename = 'laporan_jadwal_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($jadwals) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['ID', 'Event', 'Studio', 'Tanggal', 'Jam Mulai', 'Jam Selesai', 'Harga', 'Dibuat Oleh']);

            foreach ($jadwals as $jadwal) {
                fputcsv($output, [
                    $jadwal->id,
                    $jadwal->event?->judul ?? '-',
                    $jadwal->studio?->nama ?? '-',
                    optional($jadwal->tanggal)->format('Y-m-d'),
                    $jadwal->jam_mulai,
                    $jadwal->jam_selesai ?? '-',
                    $jadwal->harga_tiket,
                    $this->formatScheduleCreator($jadwal),
                ]);
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function exportCombined(Request $request)
    {
        $query = Jadwal::with(['event.admin', 'studio']);

        // Filter by admin's events (except for owner)
        $admin = auth('admin')->user();
        if ($admin && !$admin->is_owner) {
            $adminEventIds = Event::where('admin_id', $admin->id)->pluck('id')->toArray();
            $query->whereIn('event_id', $adminEventIds);
        }

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('studio_id')) {
            $query->where('studio_id', $request->studio_id);
        }

        if ($request->filled('tanggal_from')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_from);
        }

        if ($request->filled('tanggal_to')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_to);
        }

        $jadwals = $query->orderByDesc('tanggal')->orderByDesc('jam_mulai')->get();
        $filename = 'laporan_event_jadwal_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($jadwals) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Event', 'Genre', 'Durasi', 'Rating', 'Studio', 'Tanggal', 'Jam Mulai', 'Jam Selesai', 'Harga', 'Dibuat Oleh']);

            foreach ($jadwals as $jadwal) {
                fputcsv($output, [
                    $jadwal->event?->judul ?? '-',
                    $jadwal->event?->genre ?? '-',
                    $jadwal->event?->durasi ?? '-',
                    $jadwal->event?->rating ?? '-',
                    $jadwal->studio?->nama ?? '-',
                    optional($jadwal->tanggal)->format('Y-m-d'),
                    $jadwal->jam_mulai,
                    $jadwal->jam_selesai ?? '-',
                    $jadwal->harga_tiket,
                    $this->formatScheduleCreator($jadwal),
                ]);
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function cleanupFinishedSchedules(): int
    {
        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');

        return Jadwal::where(function ($q) use ($today, $nowTime) {
            $q->whereDate('tanggal', '<', $today)
                ->orWhere(function ($sub) use ($today, $nowTime) {
                    $sub->whereDate('tanggal', $today)
                        ->whereRaw('COALESCE(jam_selesai, jam_mulai) < ?', [$nowTime]);
                });
        })
            ->whereDoesntHave('pemesanans')
            ->delete();
    }

    private function isTravelGapTooShort(
        Carbon $candidateStart,
        Carbon $candidateEnd,
        Studio $candidateStudio,
        Carbon $existingStart,
        Carbon $existingEnd,
        ?Studio $existingStudio
    ): bool {
        if (!$existingStudio) {
            return false;
        }

        $candidateVenueId = (int) ($candidateStudio->venue_id ?? 0);
        $existingVenueId = (int) ($existingStudio->venue_id ?? 0);

        if ($candidateVenueId === 0 || $existingVenueId === 0 || $candidateVenueId === $existingVenueId) {
            return false;
        }

        $candidateCity = trim((string) ($candidateStudio->venue?->kota ?? ''));
        $existingCity = trim((string) ($existingStudio->venue?->kota ?? ''));
        $minGapMinutes = strcasecmp($candidateCity, $existingCity) === 0 ? 120 : 240;

        if ($candidateStart->gte($existingEnd)) {
            $gap = $existingEnd->diffInMinutes($candidateStart);
            return $gap < $minGapMinutes;
        }

        if ($existingStart->gte($candidateEnd)) {
            $gap = $candidateEnd->diffInMinutes($existingStart);
            return $gap < $minGapMinutes;
        }

        return true;
    }

    private function isDifferentCityForSameEventDay(Studio $candidateStudio, ?Studio $existingStudio): bool
    {
        if (!$existingStudio) {
            return false;
        }

        $candidateCity = strtolower(trim((string) ($candidateStudio->venue?->kota ?? '')));
        $existingCity = strtolower(trim((string) ($existingStudio->venue?->kota ?? '')));

        if ($candidateCity === '' || $existingCity === '') {
            return false;
        }

        return $candidateCity !== $existingCity;
    }

    private function formatScheduleCreator(Jadwal $jadwal): string
    {
        $creator = $jadwal->event?->admin;

        if (!$creator) {
            return 'Tidak tercatat';
        }

        return trim(($creator->name ?? 'Admin') . ' <' . ($creator->email ?? '-') . '>');
    }

    private function supportsStudioColumn(string $column): bool
    {
        static $supportMap = [];

        if (!array_key_exists($column, $supportMap)) {
            $supportMap[$column] = Schema::hasColumn('studios', $column);
        }

        return $supportMap[$column];
    }
}
