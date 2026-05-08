<?php

namespace App\Actions;

use App\Models\Pemesanan;
use App\Services\BookingService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessPaymentAction
{
    public function __construct(
        private readonly BookingService $bookingService,
        private readonly NotificationService $notificationService
    ) {
    }

    /**
     * Execute the payment processing action.
     *
     * @throws \Exception
     */
    public function execute(Pemesanan $pemesanan, int $userId): Pemesanan
    {
        return DB::transaction(function () use ($pemesanan, $userId) {
            // Validate ownership
            if ($pemesanan->user_id !== $userId) {
                throw new \Exception('Anda tidak memiliki akses untuk membayar pesanan ini.');
            }

            // Check if payment is needed
            if (!$this->needsPayment($pemesanan)) {
                throw new \Exception('Pesanan ini tidak memerlukan pembayaran.');
            }

            // Log payment attempt
            Log::info('Processing payment', [
                'booking_id' => $pemesanan->id,
                'user_id' => $userId,
                'amount' => $pemesanan->total_harga,
                'status_before' => $pemesanan->status,
            ]);

            // Process payment via booking service
            $pemesanan = $this->bookingService->confirmPayment($pemesanan, $userId);

            Log::info('Payment processed successfully', [
                'booking_id' => $pemesanan->id,
                'status_after' => $pemesanan->status,
            ]);

            return $pemesanan;
        });
    }

    /**
     * Check if payment is needed.
     */
    public function needsPayment(Pemesanan $pemesanan): bool
    {
        // Only pending bookings need payment
        return strtolower($pemesanan->status) === 'pending';
    }

    /**
     * Calculate payment amount including any fees.
     */
    public function calculatePaymentAmount(Pemesanan $pemesanan): int
    {
        $amount = (int) $pemesanan->total_harga;

        // Add any additional fees here if needed
        // e.g., payment gateway fee, service fee, etc.

        return $amount;
    }

    /**
     * Validate payment can be processed.
     */
    public function validate(Pemesanan $pemesanan, int $userId): array
    {
        $errors = [];

        // Check ownership
        if ($pemesanan->user_id !== $userId) {
            $errors[] = 'Anda tidak memiliki akses untuk pesanan ini.';
        }

        // Check status
        if (!$this->needsPayment($pemesanan)) {
            $errors[] = 'Pesanan ini tidak memerlukan pembayaran atau sudah lunas.';
        }

        // Check if expired (if expiry is implemented)
        // if ($pemesanan->expires_at && $pemesanan->expires_at->isPast()) {
        //     $errors[] = 'Pesanan sudah expired.';
        // }

        return $errors;
    }
}

