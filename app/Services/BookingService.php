<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\Jadwal;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use App\Support\PublicAsset;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BookingService
{
    private const DEFAULT_SERVICE_FEE = 5000;
    private const DEFAULT_PLATFORM_FEE_PERCENT = 5.0;

    public function __construct(
        private readonly NotificationService $notificationService
    ) {
    }

    /**
     * Ticket class multipliers
     */
    private const CLASS_MULTIPLIERS = [
        'economy' => 0.8,
        'regular' => 1.0,
        'vip' => 1.5,
        'vvip' => 2.0,
    ];

    /**
     * Create a new booking
     *
     * @throws \Exception
     */
    public function createBooking(Jadwal $jadwal, array $data, ?int $userId): Pemesanan
    {
        return DB::transaction(function () use ($jadwal, $data, $userId) {
            // Lock the schedule row to prevent race conditions
            $lockedJadwal = Jadwal::lockForUpdate()->find($jadwal->id);
            
            if (!$lockedJadwal) {
                throw new \Exception('Sesi tidak ditemukan.');
            }

            // Check availability
            // IMPORTANT: bypass cache inside the transaction to avoid stale availability.
            $availability = $this->checkAvailability($lockedJadwal, false);
            $requestedQty = (int) $data['qty'];
            
            if ($availability['remaining_total'] < $requestedQty) {
                throw new \Exception('Tiket tidak tersedia. Sisa tiket: ' . $availability['remaining_total']);
            }

            $isWeddingEvent = (bool) $lockedJadwal->event?->isWeddingEvent();
            $voucherDiscount = 0;

            if ($isWeddingEvent) {
                $seatClass = 'Undangan';
                $pricePerTicket = 0;
                $ticketSubtotal = 0;
            } else {
                $seatClass = $this->normalizeKelas($data['seat_class'] ?? 'Regular');
                $basePrice = (int) $lockedJadwal->harga_tiket;
                $multiplier = self::CLASS_MULTIPLIERS[strtolower($seatClass)] ?? 1.0;
                $pricePerTicket = (int) round($basePrice * $multiplier);
                $ticketSubtotal = $pricePerTicket * $requestedQty;

                if (!empty($data['voucher_code'])) {
                    $voucherDiscount = $this->applyVoucher($data['voucher_code'], $ticketSubtotal, $userId);
                }
            }

            $pricing = $this->buildPricingBreakdown($ticketSubtotal, $voucherDiscount, $isWeddingEvent);

            // Create booking
            $pemesanan = Pemesanan::create([
                'user_id' => $userId,
                'jadwal_id' => $lockedJadwal->id,
                'nama_pemesan' => $data['nama_pemesan'],
                'no_hp' => $data['no_hp'],
                'guest_email' => $isWeddingEvent ? ($data['guest_email'] ?? null) : null,
                'guest_identity_type' => $isWeddingEvent ? ($data['guest_identity_type'] ?? null) : null,
                'guest_identity_number' => $isWeddingEvent ? ($data['guest_identity_number'] ?? null) : null,
                'total_tiket' => $requestedQty,
                'subtotal_tiket' => $pricing['subtotal_tiket'],
                'total_harga' => $pricing['grand_total'],
                'service_fee' => $pricing['service_fee'],
                'platform_fee' => $pricing['platform_fee'],
                'vendor_payout' => $pricing['vendor_payout'],
                'grand_total' => $pricing['grand_total'],
                'status' => $isWeddingEvent ? 'paid' : 'pending',
                'payment_method' => $isWeddingEvent ? 'undangan' : null,
                'paid_at' => $isWeddingEvent ? now() : null,
                'verification_status' => $isWeddingEvent ? 'approved' : 'pending',
                'verified_at' => $isWeddingEvent ? now() : null,
                'voucher_code' => $isWeddingEvent ? null : ($data['voucher_code'] ?? null),
                'voucher_discount' => $voucherDiscount,
            ]);

            // Create booking details
            for ($i = 0; $i < $requestedQty; $i++) {
                DetailPemesanan::create([
                    'pemesanan_id' => $pemesanan->id,
                    'jadwal_id' => $lockedJadwal->id,
                    'kelas' => $seatClass,
                    'harga' => $pricePerTicket,
                ]);
            }

            // Clear availability cache
            $this->clearAvailabilityCache($lockedJadwal->id);

            // Log booking creation
            Log::info('Booking created', [
                'booking_id' => $pemesanan->id,
                'user_id' => $userId,
                'jadwal_id' => $lockedJadwal->id,
                'qty' => $requestedQty,
                'subtotal_tiket' => $pricing['subtotal_tiket'],
                'voucher_discount' => $voucherDiscount,
                'service_fee' => $pricing['service_fee'],
                'platform_fee' => $pricing['platform_fee'],
                'vendor_payout' => $pricing['vendor_payout'],
                'grand_total' => $pricing['grand_total'],
                'is_wedding_invitation' => $isWeddingEvent,
            ]);

            return $pemesanan;
        });
    }

    /**
     * Cancel a pending booking
     *
     * @throws \Exception
     */
    public function cancelBooking(Pemesanan $pemesanan, int $userId): bool
    {
        return DB::transaction(function () use ($pemesanan, $userId) {
            // Verify ownership
            if ($pemesanan->user_id !== $userId) {
                throw new \Exception('Anda tidak memiliki akses untuk membatalkan pesanan ini.');
            }

            // Check status
            if (strtolower($pemesanan->status) !== 'pending') {
                throw new \Exception('Hanya pesanan dengan status PENDING yang dapat dibatalkan.');
            }

            // Delete details first
            $pemesanan->detailPemesanans()->delete();
            
            // Delete booking
            $pemesanan->delete();

            // Clear cache
            if ($pemesanan->jadwal_id) {
                $this->clearAvailabilityCache($pemesanan->jadwal_id);
            }

            Log::info('Booking cancelled', [
                'booking_id' => $pemesanan->id,
                'user_id' => $userId,
            ]);

            return true;
        });
    }

    /**
     * Confirm payment for a booking
     *
     * @throws \Exception
     */
    public function confirmPayment(Pemesanan $pemesanan, int $userId): Pemesanan
    {
        return DB::transaction(function () use ($pemesanan, $userId) {
            if ($pemesanan->user_id !== $userId) {
                throw new \Exception('Anda tidak memiliki akses untuk pesanan ini.');
            }

            if (strtolower($pemesanan->status) === 'paid') {
                return $pemesanan;
            }

            if (strtolower($pemesanan->status) !== 'pending') {
                throw new \Exception('Pesanan tidak dapat dikonfirmasi.');
            }

            $pemesanan->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            // Send notifications
            $this->notificationService->notifyPaymentConfirmed($pemesanan);

            Log::info('Payment confirmed', [
                'booking_id' => $pemesanan->id,
                'user_id' => $userId,
                'amount' => $pemesanan->total_harga,
            ]);

            return $pemesanan;
        });
    }

    /**
     * Submit payment proof for admin verification.
     *
     * This keeps the booking status as `pending` until an admin approves.
     *
     * @throws \Exception
     */
    public function submitPaymentProof(
        Pemesanan $pemesanan,
        int $userId,
        UploadedFile $proof,
        ?string $paymentMethod = null,
        ?string $paymentReference = null
    ): Pemesanan
    {
        return DB::transaction(function () use ($pemesanan, $userId, $proof, $paymentMethod, $paymentReference) {
            if ($pemesanan->user_id !== $userId) {
                throw new \Exception('Anda tidak memiliki akses untuk pesanan ini.');
            }

            $status = strtolower((string) $pemesanan->status);
            if ($status === 'paid') {
                return $pemesanan;
            }
            if ($status !== 'pending') {
                throw new \Exception('Pesanan tidak dapat dibayar.');
            }

            // Remove old proof if re-submitting
            if (!empty($pemesanan->payment_proof_path)) {
                try {
                    PublicAsset::delete($pemesanan->payment_proof_path);
                } catch (\Throwable $e) {
                    // ignore storage cleanup failures
                }
            }

            $path = PublicAsset::storeUploadedFile($proof, 'uploads/payment-proofs');

            $pemesanan->update([
                'payment_method' => $paymentMethod ?: $pemesanan->payment_method ?: 'qris',
                'payment_reference' => $paymentReference ?: null,
                'payment_proof_path' => $path,
                'payment_submitted_at' => now(),
                'verification_status' => 'pending',
                'verification_note' => null,
                'verified_at' => null,
                'verified_by' => null,
            ]);

            $this->notificationService->notifyPaymentSubmitted($pemesanan);

            Log::info('Payment proof submitted', [
                'booking_id' => $pemesanan->id,
                'user_id' => $userId,
                'path' => $path,
            ]);

            return $pemesanan;
        });
    }

    /**
     * Check schedule availability 
     */ 
    public function checkAvailability(Jadwal $jadwal, bool $useCache = true): array 
    { 
        $cacheKey = "jadwal_availability:{$jadwal->id}"; 
        if (!$useCache) {
            return $this->computeAvailability($jadwal);
        }

        return Cache::remember($cacheKey, 60, fn () => $this->computeAvailability($jadwal));
    } 

    private function computeAvailability(Jadwal $jadwal): array
    {
        $maxTickets = (int) $jadwal->max_tiket_regular;

        $soldTickets = DetailPemesanan::where('jadwal_id', $jadwal->id)
            ->whereHas('pemesanan', function ($q) {
                // pending and paid both reserve capacity
                $q->whereIn('status', ['pending', 'paid']);
            })
            ->count();

        $remaining = max(0, $maxTickets - $soldTickets);

        return [
            'max_total' => $maxTickets,
            'sold_total' => $soldTickets,
            'remaining_total' => $remaining,
            'is_sold_out' => $remaining === 0,
            'percentage_sold' => $maxTickets > 0 ? round(($soldTickets / $maxTickets) * 100, 2) : 0,
        ];
    }

    /**
     * Get ticket price by class
     */
    public function getTicketPrice(Jadwal $jadwal, string $kelas): int
    {
        $basePrice = (int) $jadwal->harga_tiket;
        $multiplier = self::CLASS_MULTIPLIERS[strtolower($kelas)] ?? 1.0;
        
        return (int) round($basePrice * $multiplier);
    }

    /**
     * Get all available ticket classes
     */
    public function getTicketClasses(): array
    {
        return [
            'economy' => ['name' => 'Economy', 'multiplier' => 0.8, 'icon' => 'bi-circle'],
            'regular' => ['name' => 'Regular', 'multiplier' => 1.0, 'icon' => 'bi-circle-fill'],
            'vip' => ['name' => 'VIP', 'multiplier' => 1.5, 'icon' => 'bi-star'],
            'vvip' => ['name' => 'VVIP', 'multiplier' => 2.0, 'icon' => 'bi-star-fill'],
        ];
    }

    /**
     * @return array{subtotal_tiket:int,service_fee:int,platform_fee:int,vendor_payout:int,grand_total:int}
     */
    private function buildPricingBreakdown(int $ticketSubtotal, int $voucherDiscount, bool $isWeddingEvent): array
    {
        if ($isWeddingEvent) {
            return [
                'subtotal_tiket' => 0,
                'service_fee' => 0,
                'platform_fee' => 0,
                'vendor_payout' => 0,
                'grand_total' => 0,
            ];
        }

        $settings = AppSetting::getValues([
            'platform_service_fee' => (string) self::DEFAULT_SERVICE_FEE,
            'platform_fee_percent' => (string) self::DEFAULT_PLATFORM_FEE_PERCENT,
        ]);

        $serviceFee = max(0, (int) ($settings['platform_service_fee'] ?? self::DEFAULT_SERVICE_FEE));
        $platformFeePercent = max(0, (float) ($settings['platform_fee_percent'] ?? self::DEFAULT_PLATFORM_FEE_PERCENT));
        $netTicketRevenue = max(0, $ticketSubtotal - max(0, $voucherDiscount));
        $platformFee = (int) round($netTicketRevenue * ($platformFeePercent / 100));
        $grandTotal = $netTicketRevenue > 0 ? $netTicketRevenue + $serviceFee : 0;
        $vendorPayout = max(0, $netTicketRevenue - $platformFee);

        return [
            'subtotal_tiket' => max(0, $ticketSubtotal),
            'service_fee' => $grandTotal > 0 ? $serviceFee : 0,
            'platform_fee' => $platformFee,
            'vendor_payout' => $vendorPayout,
            'grand_total' => $grandTotal,
        ];
    }

    /**
     * Validate ticket class
     */
    public function isValidKelas(string $kelas): bool
    {
        return array_key_exists(strtolower($kelas), self::CLASS_MULTIPLIERS);
    }

    /**
     * Normalize ticket class name
     */
    public function normalizeKelas(string $kelas): string
    {
        $normalized = strtolower(trim($kelas));
        
        $mapping = [
            'economy' => 'Economy',
            'eco' => 'Economy',
            'regular' => 'Regular',
            'reg' => 'Regular',
            'vip' => 'VIP',
            'vvip' => 'VVIP',
            'premium' => 'VVIP',
        ];

        return $mapping[$normalized] ?? 'Regular';
    }

    /**
     * Apply voucher discount
     */
    public function applyVoucher(string $code, int $totalPrice, ?int $userId = null): int
    {
        $voucher = \App\Models\Voucher::where('code', strtoupper($code))
            ->first();

        if (!$voucher) {
            return 0;
        }

        if (!$voucher->isValid()) {
            return 0;
        }

        $claimed = null;
        if ($userId !== null) {
            $claimed = DB::table('user_vouchers')
                ->where('user_id', $userId)
                ->where('voucher_id', $voucher->id)
                ->whereNull('used_at')
                ->first();

            if (!$claimed) {
                throw new \Exception('Voucher belum diklaim atau sudah pernah digunakan.');
            }
        }

        $discount = (int) round($voucher->calculateDiscount($totalPrice));
        if ($discount <= 0) {
            return 0;
        }

        $voucher->increment('used_count');

        if ($claimed) {
            DB::table('user_vouchers')
                ->where('id', $claimed->id)
                ->update([
                    'used_at' => now(),
                    'updated_at' => now(),
                ]);
        }

        return $discount;
    }

    /**
     * Get user booking history
     */
    public function getUserBookings(int $userId, array $filters = []): \Illuminate\Pagination\LengthAwarePaginator
    {
        $query = Pemesanan::with(['jadwal.event', 'jadwal.studio', 'detailPemesanans'])
            ->where('user_id', $userId);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['from_date'])) {
            $query->whereHas('jadwal', function ($q) use ($filters) {
                $q->whereDate('tanggal', '>=', $filters['from_date']);
            });
        }

        if (!empty($filters['to_date'])) {
            $query->whereHas('jadwal', function ($q) use ($filters) {
                $q->whereDate('tanggal', '<=', $filters['to_date']);
            });
        }

        return $query->orderByDesc('created_at')->paginate(10);
    }

    /**
     * Build availability data for a schedule
     *
     * @param Jadwal $jadwal
     * @param \Illuminate\Support\Collection|null $bookedRows
     * @return array
     */
    public function buildAvailability(Jadwal $jadwal, ?\Illuminate\Support\Collection $bookedRows = null): array
    {
        $availability = $this->checkAvailability($jadwal);
        
        return [
            'max_total' => $availability['max_total'],
            'sold_total' => $availability['sold_total'],
            'remaining_total' => $availability['remaining_total'],
            'is_sold_out' => $availability['is_sold_out'],
            'percentage_sold' => $availability['percentage_sold'],
            'classes' => $this->buildKelasStats($jadwal, $availability['remaining_total']),
        ];
    }

    /**
     * Build class statistics for a schedule
     *
     * @param Jadwal $jadwal
     * @param int $remaining
     * @return \Illuminate\Support\Collection
     */
    public function buildKelasStats(Jadwal $jadwal, int $remaining): \Illuminate\Support\Collection
    {
        if ($jadwal->event?->isWeddingEvent()) {
            return collect([
                [
                    'kelas' => 'Undangan',
                    'harga' => 0,
                    'remaining' => $remaining,
                ],
            ]);
        }

        $classes = collect();
        $ticketClasses = $this->getTicketClasses();
        
        foreach ($ticketClasses as $key => $info) {
            $classes->push([
                'kelas' => $info['name'],
                'harga' => $this->getTicketPrice($jadwal, $key),
                'remaining' => $remaining,
            ]);
        }
        
        return $classes;
    }


    /**
     * Attach availability data to a collection of schedules
     *
     * @param \Illuminate\Support\Collection $jadwals
     * @return \Illuminate\Support\Collection
     */
    public function attachAvailabilityToCollection(\Illuminate\Support\Collection $jadwals): \Illuminate\Support\Collection
    {
        return $jadwals->map(function (Jadwal $jadwal) {
            $jadwal->availability = $this->buildAvailability($jadwal);
            return $jadwal;
        });
    }

    /**
     * Get class multiplier
     *
     * @param string $kelas
     * @return float
     */
    public function getKelasMultiplier(string $kelas): float
    {
        return self::CLASS_MULTIPLIERS[strtolower($kelas)] ?? 1.0;
    }

    /**
     * Clear availability cache
     */
    private function clearAvailabilityCache(int $jadwalId): void
    {
        Cache::forget("jadwal_availability:{$jadwalId}");
    }


}
