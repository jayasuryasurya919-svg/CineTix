<?php

namespace App\Repositories;

use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use App\Models\Jadwal;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BookingRepository
{
    /**
     * Get user bookings with details.
     */
    public function getUserBookings(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return Pemesanan::where('user_id', $userId)
            ->with(['jadwal.event', 'jadwal.studio.venue', 'detailPemesanans'])
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    /**
     * Get booking by ID with relations.
     */
    public function getBookingById(int $id, array $relations = []): ?Pemesanan
    {
        $query = Pemesanan::where('id', $id);

        if (!empty($relations)) {
            $query->with($relations);
        }

        return $query->first();
    }

    /**
     * Get user booking by ID (ensures ownership).
     */
    public function getUserBookingById(int $bookingId, int $userId): ?Pemesanan
    {
        return Pemesanan::where('id', $bookingId)
            ->where('user_id', $userId)
            ->with(['jadwal.event', 'jadwal.studio.venue', 'detailPemesanans'])
            ->first();
    }

    /**
     * Get bookings by schedule.
     */
    public function getBookingsBySchedule(int $jadwalId): Collection
    {
        return Pemesanan::whereHas('detailPemesanans', function ($q) use ($jadwalId) {
            $q->where('jadwal_id', $jadwalId);
        })
            ->with('detailPemesanans')
            ->get();
    }

    /**
     * Get total tickets booked for a schedule.
     */
    public function getTotalBookedTickets(int $jadwalId): int
    {
        return DetailPemesanan::where('jadwal_id', $jadwalId)->count();
    }

    /**
     * Get booking statistics for user.
     */
    public function getUserBookingStats(int $userId): array
    {
        $bookings = Pemesanan::where('user_id', $userId)->get();

        return [
            'total_bookings' => $bookings->count(),
            'total_tickets' => $bookings->sum('jumlah_tiket'),
            'total_spent' => $bookings->sum('total_harga'),
            'pending_count' => $bookings->where('status', 'pending')->count(),
            'confirmed_count' => $bookings->where('status', 'confirmed')->count(),
            'cancelled_count' => $bookings->where('status', 'cancelled')->count(),
        ];
    }

    /**
     * Get recent bookings (for admin).
     */
    public function getRecentBookings(int $limit = 20): Collection
    {
        return Pemesanan::with(['user', 'jadwal.event'])
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get bookings by date range.
     */
    public function getBookingsByDateRange(string $startDate, string $endDate): Collection
    {
        return Pemesanan::whereBetween('created_at', [$startDate, $endDate])
            ->with(['user', 'jadwal.event'])
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Check if user has booking for specific schedule.
     */
    public function userHasBookingForSchedule(int $userId, int $jadwalId): bool
    {
        return Pemesanan::where('user_id', $userId)
            ->whereHas('detailPemesanans', function ($q) use ($jadwalId) {
                $q->where('jadwal_id', $jadwalId);
            })
            ->exists();
    }

    /**
     * Get booking details with full relations.
     */
    public function getBookingDetails(int $bookingId): ?Pemesanan
    {
        return Pemesanan::where('id', $bookingId)
            ->with([
                'user',
                'jadwal.event',
                'jadwal.studio.venue',
                'detailPemesanans'
            ])
            ->first();
    }
}
