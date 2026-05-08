<?php

namespace App\Actions;

use App\Models\Pemesanan;
use App\Services\BookingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CancelBookingAction
{
    public function __construct(
        private readonly BookingService $bookingService
    ) {
    }

    /**
     * Execute the cancel booking action.
     *
     * @throws \Exception
     */
    public function execute(Pemesanan $pemesanan, int $userId): bool
    {
        return DB::transaction(function () use ($pemesanan, $userId) {
            // Validate ownership
            if ($pemesanan->user_id !== $userId) {
                throw new \Exception('Anda tidak memiliki akses untuk membatalkan pesanan ini.');
            }

            // Check if can be cancelled
            if (!$this->canCancel($pemesanan)) {
                throw new \Exception('Pesanan ini tidak dapat dibatalkan.');
            }

            // Log before cancellation
            $bookingData = [
                'booking_id' => $pemesanan->id,
                'user_id' => $userId,
                'event' => $pemesanan->jadwal?->event?->judul,
                'schedule' => $pemesanan->jadwal?->tanggal?->format('Y-m-d'),
                'total_price' => $pemesanan->total_harga,
                'ticket_count' => $pemesanan->total_tiket,
            ];

            Log::info('Attempting to cancel booking', $bookingData);

            // Use the booking service to cancel
            $result = $this->bookingService->cancelBooking($pemesanan, $userId);

            if ($result) {
                Log::info('Booking cancelled successfully', $bookingData);
            }

            return $result;
        });
    }

    /**
     * Check if booking can be cancelled.
     */
    public function canCancel(Pemesanan $pemesanan): bool
    {
        // Only pending bookings can be cancelled
        return strtolower($pemesanan->status) === 'pending';
    }

    /**
     * Get cancellation refund amount (if applicable).
     */
    public function getRefundAmount(Pemesanan $pemesanan): int
    {
        if (!$this->canCancel($pemesanan)) {
            return 0;
        }

        // For now, full refund for pending bookings
        // Can be extended with refund policy logic
        return (int) $pemesanan->total_harga;
    }
}

