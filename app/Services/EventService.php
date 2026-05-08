<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Jadwal;
use App\Support\PublicAsset;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EventService
{
    /**
     * Get active events with caching
     */
    public function getActiveEvents(array $filters = [], int $perPage = 10): \Illuminate\Pagination\LengthAwarePaginator
    {
        $cacheKey = 'events:active:' . md5(serialize($filters) . $perPage . request('page', 1));

        return Cache::remember($cacheKey, 300, function () use ($filters, $perPage) {
            $query = Event::where('is_active', true);

            if (!empty($filters['q'])) {
                $q = $filters['q'];
                $query->where(function ($sub) use ($q) {
                    $sub->where('judul', 'like', "%{$q}%")
                        ->orWhere('genre', 'like', "%{$q}%")
                        ->orWhere('rating', 'like', "%{$q}%");
                });
            }

            if (!empty($filters['genre'])) {
                $query->where('genre', $filters['genre']);
            }

            return $query->orderBy('created_at', 'desc')->paginate($perPage);
        });
    }

    /**
     * Get event detail with schedules
     */
    public function getEventWithSchedules(int $eventId): ?Event
    {
        $cacheKey = "event:{$eventId}:with_schedules";

        return Cache::remember($cacheKey, 600, function () use ($eventId) {
            return Event::with(['jadwals' => function ($q) {
                $q->where('tanggal', '>=', now()->toDateString())
                    ->orWhere(function ($sub) {
                        $sub->where('tanggal', now()->toDateString())
                            ->where('jam_mulai', '>=', now()->format('H:i:s'));
                    })
                    ->orderBy('tanggal')
                    ->orderBy('jam_mulai')
                    ->with('studio.venue');
            }])->find($eventId);
        });
    }

    /**
     * Create new event
     */
    public function createEvent(array $data): Event
    {
        return DB::transaction(function () use ($data) {
            // Handle poster upload
            if (!empty($data['poster']) && $data['poster']->isValid()) {
                $data['poster'] = $this->uploadPoster($data['poster']);
            } else {
                unset($data['poster']);
            }

            $event = Event::create($data);

            // Clear cache
            $this->clearEventCache();

            Log::info('Event created', ['event_id' => $event->id, 'judul' => $event->judul]);

            return $event;
        });
    }

    /**
     * Update event
     */
    public function updateEvent(Event $event, array $data): Event
    {
        return DB::transaction(function () use ($event, $data) {
            // Handle poster upload
            if (!empty($data['poster']) && $data['poster']->isValid()) {
                // Delete old poster
                $this->deletePoster($event->poster);
                $data['poster'] = $this->uploadPoster($data['poster']);
            } else {
                unset($data['poster']);
            }

            $event->update($data);

            // Clear cache
            $this->clearEventCache();
            Cache::forget("event:{$event->id}:with_schedules");

            Log::info('Event updated', ['event_id' => $event->id]);

            return $event;
        });
    }

    /**
     * Delete event
     */
    public function deleteEvent(Event $event): bool
    {
        return DB::transaction(function () use ($event) {
            // Check if event has bookings
            $hasBookings = Jadwal::where('event_id', $event->id)
                ->whereHas('pemesanans')
                ->exists();

            if ($hasBookings) {
                throw new \Exception('Event tidak dapat dihapus karena memiliki pemesanan.');
            }

            // Delete poster
            $this->deletePoster($event->poster);

            // Delete event
            $event->delete();

            // Clear cache
            $this->clearEventCache();
            Cache::forget("event:{$event->id}:with_schedules");

            Log::info('Event deleted', ['event_id' => $event->id]);

            return true;
        });
    }

    /**
     * Get event statistics
     */
    public function getEventStats(): array
    {
        $cacheKey = 'events:stats';

        return Cache::remember($cacheKey, 3600, function () {
            return [
                'total' => Event::count(),
                'active' => Event::where('is_active', true)->count(),
                'inactive' => Event::where('is_active', false)->count(),
                'with_schedules' => Event::has('jadwals')->count(),
                'total_schedules' => Jadwal::count(),
                'upcoming_schedules' => Jadwal::where('tanggal', '>=', now()->toDateString())->count(),
            ];
        });
    }

    /**
     * Export events to CSV
     */
    public function exportToCsv(array $filters = []): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $query = Event::with('admin');

        if (!empty($filters['q'])) {
            $q = $filters['q'];
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('genre', 'like', "%{$q}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('is_active', $filters['status'] === 'active');
        }

        $events = $query->orderByDesc('id')->get();
        $filename = 'laporan_event_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($events) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['ID', 'Judul', 'Genre', 'Durasi', 'Rating', 'Status', 'Dibuat', 'Dibuat Oleh']);

            foreach ($events as $event) {
                fputcsv($output, [
                    $event->id,
                    $event->judul,
                    $event->genre ?? '-',
                    $event->durasi,
                    $event->rating ?? '-',
                    $event->is_active ? 'Aktif' : 'Nonaktif',
                    $event->created_at->format('Y-m-d H:i:s'),
                    $event->admin ? trim(($event->admin->name ?? 'Admin') . ' <' . ($event->admin->email ?? '-') . '>') : 'Tidak tercatat',
                ]);
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * Upload poster image
     */
    private function uploadPoster($file): string
    {
        return PublicAsset::storeUploadedFile($file, 'uploads/posters');
    }

    /**
     * Delete poster image
     */
    private function deletePoster(?string $posterPath): void
    {
        PublicAsset::delete($posterPath);
    }

    /**
     * Clear event cache
     */
    private function clearEventCache(): void
    {
        Cache::forget('events:active');
    }
}
