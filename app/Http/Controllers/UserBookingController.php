<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\DetailPemesanan;
use App\Models\Jadwal;
use App\Http\Controllers\Admin\PaymentSettingsController;
use App\Models\Pemesanan;
use App\Models\Review;
use App\Models\Venue;
use App\Services\BookingService;
use App\Services\MidtransService;
use App\Services\NotificationService;
use App\Traits\HasTicketAvailability;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserBookingController extends Controller
{
    use HasTicketAvailability;

    /**
     * Display user's bookings list.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $userId = $this->resolveUserId();
        if ($userId === null) {
            return redirect()->route('user.login');
        }

        $statusFilter = strtolower((string) $request->get('status', 'all'));
        $allowedStatus = ['all', 'paid', 'pending', 'cancelled', 'failed', 'expired', 'payment_missed'];
        if (!in_array($statusFilter, $allowedStatus, true)) {
            $statusFilter = 'all';
        }

        $query = Pemesanan::with(['user', 'jadwal.event', 'jadwal.studio', 'detailPemesanans'])
            ->where('user_id', $userId);

        $this->applyStatusFilter($query, $statusFilter);

        $pemesanans = $query->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();
        $this->attachUserReviewsToBookings($pemesanans->getCollection(), $userId);

        return view('user.booking.index', compact('pemesanans', 'statusFilter'));
    }

    /**
     * Show form to create new booking.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $eventId = $request->get('event_id');
        $lat = $request->get('lat');
        $lng = $request->get('lng');
        
        // Find nearest venue and city if location is provided
        $nearestVenue = null;
        $nearestKota = null;
        if ($request->filled(['lat', 'lng'])) {
            $nearestVenue = $this->findNearestVenue((float) $lat, (float) $lng);
            $nearestKota = $nearestVenue?->kota;
        }
        
        $jadwals = $this->getAvailableJadwals($request, $eventId);
        $venues = $this->getFilteredVenues($request, $nearestKota);
        $kotas = $this->getAvailableCities();
        $selectedJadwal = $this->getSelectedJadwal($request, $jadwals);
        $kelasStats = $this->getKelasStats($selectedJadwal);
        $userVouchers = $this->getAvailableUserVouchers($this->resolveUserId());
        $isWeddingInvitation = (bool) $selectedJadwal?->event?->isWeddingEvent();

        return view('user.booking.create', compact(
            'jadwals',
            'selectedJadwal',
            'kelasStats',
            'venues',
            'kotas',
            'eventId',
            'lat',
            'lng',
            'nearestVenue',
            'nearestKota',
            'userVouchers',
            'isWeddingInvitation'
        ));
    }

    /**
     * Get claimed vouchers owned by user that are still usable.
     */
    private function getAvailableUserVouchers(?int $userId): Collection
    {
        if (!$userId) {
            return collect();
        }

        return DB::table('user_vouchers')
            ->join('vouchers', 'vouchers.id', '=', 'user_vouchers.voucher_id')
            ->where('user_vouchers.user_id', $userId)
            ->whereNull('user_vouchers.used_at')
            ->where('vouchers.is_active', true)
            ->where('vouchers.valid_from', '<=', now())
            ->where('vouchers.valid_until', '>=', now())
            ->whereColumn('vouchers.used_count', '<', 'vouchers.usage_limit')
            ->orderByDesc('vouchers.valid_until')
            ->get([
                'vouchers.code',
                'vouchers.name',
                'vouchers.type',
                'vouchers.value',
                'vouchers.min_purchase',
                'vouchers.max_discount',
                'vouchers.valid_until',
            ]);
    }

    /**
     * Get available jadwals with filters.
     */
    private function getAvailableJadwals(Request $request, ?string $eventId): Collection
    {
        $query = Jadwal::with(['event', 'studio.venue'])
            ->whereHas('event', fn ($q) => $q->where('is_active', true))
            ->where('max_tiket_regular', '>', 0)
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
            ->orderBy('jam_mulai');

        if (!empty($eventId)) {
            $query->where('event_id', $eventId);
        }

        if ($request->filled('venue_id')) {
            $query->whereHas('studio.venue', fn ($q) => $q->whereKey($request->venue_id));
        }

        if ($request->filled('kota')) {
            $query->whereHas('studio.venue', fn ($q) => $q->where('kota', $request->kota));
        }

        $jadwals = $this->attachAvailability($query->get());

        if ($request->filled(['lat', 'lng'])) {
            $jadwals = $this->sortByDistance($jadwals, (float) $request->get('lat'), (float) $request->get('lng'));
        }

        return $jadwals;
    }

    /**
     * Get filtered venues.
     */
    private function getFilteredVenues(Request $request, ?string $nearestKota = null): Collection
    {
        return Venue::where('is_active', true)
            ->when($request->filled('kota'), fn ($q) => $q->where('kota', $request->kota))
            ->when(!$request->filled('kota') && $nearestKota, fn ($q) => $q->where('kota', $nearestKota))
            ->orderBy('nama')
            ->get();
    }

    /**
     * Find nearest venue based on user location.
     */
    private function findNearestVenue(float $lat, float $lng): ?Venue
    {
        return Venue::where('is_active', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function ($venue) use ($lat, $lng) {
                $venue->distance_km = $this->calculateDistance(
                    $lat, 
                    $lng, 
                    (float) $venue->latitude, 
                    (float) $venue->longitude
                );
                return $venue;
            })
            ->sortBy('distance_km')
            ->first();
    }

    /**
     * Get available cities.
     */
    private function getAvailableCities(): Collection
    {
        return Venue::where('is_active', true)
            ->orderBy('kota')
            ->distinct()
            ->pluck('kota');
    }

    /**
     * Get selected jadwal from request.
     */
    private function getSelectedJadwal(Request $request, Collection $jadwals): ?Jadwal
    {
        if (!$request->filled('jadwal_id')) {
            return null;
        }

        $jadwal = Jadwal::whereIn('id', $jadwals->pluck('id'))
            ->find($request->jadwal_id);

        if (!$jadwal) {
            return null;
        }

        return $jadwal;
    }

    /**
     * Get kelas stats for selected jadwal.
     */
    private function getKelasStats(?Jadwal $jadwal): Collection
    {
        if (!$jadwal) {
            return collect();
        }

        $availability = $this->buildJadwalAvailability($jadwal);

        return $this->buildKelasStats($jadwal, (int) $availability['remaining_total']);
    }

    /**
     * Sort jadwals by distance from user location.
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
     * Store new booking.
     */
    public function store(
        Request $request,
        BookingService $bookingService,
        NotificationService $notificationService
    ): RedirectResponse
    {
        $userId = $this->resolveUserId();
        if ($userId === null) {
            return redirect()->route('user.login');
        }

        $baseValidated = $request->validate([
            'jadwal_id' => ['required', 'integer', 'exists:jadwals,id'],
        ]);
        $jadwal = Jadwal::with('event')->findOrFail($baseValidated['jadwal_id']);
        $validated = $this->validateBookingData($request, $jadwal);

        if ($jadwal->isPast()) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['jadwal_id' => 'Sesi yang dipilih sudah lewat dan tidak bisa dipesan.']);
        }

        try {
            $pemesanan = $bookingService->createBooking($jadwal, $validated, $userId);
            $notificationService->notifyBookingCreated($pemesanan);

            if ($jadwal->event?->isWeddingEvent()) {
                return redirect()
                    ->route('user.bookings.ticket', $pemesanan)
                    ->with('success', 'Undangan berhasil dibuat dan siap dipakai untuk check-in.');
            }

            return redirect()
                ->route('user.bookings.pay', $pemesanan)
                ->with('success', 'Pemesanan berhasil dibuat. Lanjutkan pembayaran via QRIS.');
        } catch (\Exception $e) {
            $message = $e->getMessage();
            $errorField = str_contains(strtolower($message), 'tiket tidak tersedia') ? 'jadwal_id' : 'booking';

            return redirect()
                ->back()
                ->withInput()
                ->withErrors([$errorField => $message]);
        }
    }

    /**
     * Show booking details.
     */
    public function show(Pemesanan $booking): View|RedirectResponse
    {
        $userId = $this->resolveUserId();
        if ($userId === null) {
            return redirect()->route('user.login');
        }

        $pemesanan = Pemesanan::whereKey($booking->id)
            ->where('user_id', $userId)
            ->first();

        if (!$pemesanan) {
            return $this->denyAccess('ticket');
        }

        $pemesanan = $this->ensureJadwalData($pemesanan);
        $pemesanan->load(['detailPemesanans', 'jadwal.event', 'jadwal.studio']);
        $this->attachUserReviewsToBookings(collect([$pemesanan]), $userId);

        return view('user.booking.show', compact('pemesanan'));
    }

    /**
     * Ensure jadwal data exists on booking.
     */
    private function ensureJadwalData(Pemesanan $pemesanan): Pemesanan
    {
        if ($pemesanan->jadwal_id === null && $pemesanan->detailPemesanans->isNotEmpty()) {
            $jadwalId = $pemesanan->detailPemesanans->first()->jadwal_id;
            $totalTiket = $pemesanan->detailPemesanans->count();
            $totalHarga = $pemesanan->detailPemesanans->sum('harga');

            $pemesanan->update([
                'jadwal_id' => $jadwalId,
                'total_tiket' => $totalTiket,
                'total_harga' => $totalHarga,
            ]);

            $pemesanan->load(['jadwal.event', 'jadwal.studio']);
        }

        return $pemesanan;
    }

    /**
     * Export user's bookings to CSV.
     */
    public function export(Request $request): StreamedResponse|RedirectResponse
    {
        $userId = $this->resolveUserId();
        if ($userId === null) {
            return redirect()->route('user.login');
        }

        $statusFilter = strtolower((string) $request->get('status', 'all'));
        $allowedStatus = ['all', 'paid', 'pending', 'cancelled', 'failed', 'expired', 'payment_missed'];
        if (!in_array($statusFilter, $allowedStatus, true)) {
            $statusFilter = 'all';
        }

        $query = Pemesanan::with(['jadwal.event', 'jadwal.studio', 'detailPemesanans'])
            ->where('user_id', $userId);

        $this->applyStatusFilter($query, $statusFilter);

        $pemesanans = $query->orderByDesc('id')->get();

        $filename = 'riwayat_pemesanan_user_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(
            fn () => $this->generateCsv($pemesanans),
            $filename,
            ['Content-Type' => 'text/csv']
        );
    }

    /**
     * Export single booking to CSV.
     */
    public function exportSingle(Pemesanan $booking): StreamedResponse|RedirectResponse
    {
        $userId = $this->resolveUserId();
        if ($userId === null) {
            return redirect()->route('user.login');
        }

        $pemesanan = Pemesanan::whereKey($booking->id)
            ->where('user_id', $userId)
            ->first();

        if (!$pemesanan) {
            return $this->denyAccess('export');
        }

        $pemesanan->load(['user', 'jadwal.event', 'jadwal.studio', 'detailPemesanans']);
        $filename = 'tiket_pemesanan_' . $pemesanan->id . '.csv';

        return response()->streamDownload(
            fn () => $this->generateSingleCsv($pemesanan),
            $filename,
            ['Content-Type' => 'text/csv']
        );
    }

    /**
     * Show ticket page.
     */
    public function ticket(Pemesanan $booking): View|RedirectResponse
    {
        $userId = $this->resolveUserId();
        if ($userId === null) {
            return redirect()->route('user.login');
        }

        $pemesanan = Pemesanan::whereKey($booking->id)
            ->where('user_id', $userId)
            ->first();

        if (!$pemesanan) {
            return $this->denyAccess('detail');
        }

        $status = strtolower((string) $pemesanan->status);
        if (!in_array($status, ['paid', 'booked', 'confirmed'], true)) {
            return redirect()
                ->route('user.bookings.show', $pemesanan)
                ->withErrors(['ticket' => 'E-ticket hanya tersedia untuk pesanan yang sudah dibayar.']);
        }

        $pemesanan->load(['jadwal.event', 'jadwal.studio.venue', 'detailPemesanans']);

        $verifyUrl = route('user.bookings.show', $pemesanan);
        $printMode = request()->boolean('print');

        return view('user.booking.ticket', compact('pemesanan', 'verifyUrl', 'printMode'));
    }

    /**
     * Show payment page.
     */
    public function pay(Pemesanan $booking): View|RedirectResponse
    {
        $userId = $this->resolveUserId();
        if ($userId === null) {
            return redirect()->route('user.login');
        }

        $pemesanan = Pemesanan::whereKey($booking->id)
            ->where('user_id', $userId)
            ->first();

        if (!$pemesanan) {
            return $this->denyAccess('pay');
        }

        $status = strtolower((string) $pemesanan->status);
        if ($status === 'paid') {
            return redirect()
                ->route('user.bookings.ticket', $pemesanan)
                ->with('success', 'Pesanan ini sudah dibayar. Tiket siap dipakai.');
        }
        if ($status !== 'pending') {
            return redirect()
                ->route('user.bookings.index')
                ->withErrors(['pay' => 'Pesanan dengan status ' . strtoupper($status) . ' tidak bisa dibayar.']);
        }
        if (($pemesanan->jadwal?->isPast() ?? false) === true) {
            return redirect()
                ->route('user.bookings.index')
                ->withErrors(['pay' => 'Waktu pembayaran untuk pesanan ini sudah terlewat.']);
        }

        $pemesanan->load(['jadwal.event', 'jadwal.studio.venue', 'detailPemesanans']);

        $qrisPayload = implode('|', [
            'eventix-qris',
            'booking:' . $pemesanan->id,
            'amount:' . (int) $pemesanan->total_harga,
            'customer:' . ($pemesanan->nama_pemesan ?? '-'),
        ]);
        $qrisUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=360x360&data=' . urlencode($qrisPayload);
        $paymentMethods = $this->paymentMethodOptions($pemesanan, $qrisUrl);
        $selectedMethod = $this->resolvePaymentMethod(
            (string) request()->get('method', $pemesanan->payment_method ?: (array_key_exists('midtrans', $paymentMethods) ? 'midtrans' : 'qris')),
            $paymentMethods
        );

        return view('user.booking.pay', compact('pemesanan', 'qrisUrl', 'paymentMethods', 'selectedMethod'));
    }

    /**
     * Start Midtrans Snap payment flow.
     */
    public function startMidtransPayment(
        Pemesanan $booking,
        MidtransService $midtransService
    ): RedirectResponse {
        $userId = $this->resolveUserId();
        if ($userId === null) {
            return redirect()->route('user.login');
        }

        $pemesanan = Pemesanan::with(['user', 'jadwal.event', 'detailPemesanans'])
            ->whereKey($booking->id)
            ->where('user_id', $userId)
            ->first();

        if (!$pemesanan) {
            return $this->denyAccess('pay');
        }

        if (!$midtransService->enabled()) {
            return redirect()
                ->route('user.bookings.pay', $booking)
                ->withErrors(['pay' => 'Pembayaran Midtrans belum diaktifkan oleh admin.']);
        }

        $status = strtolower((string) $pemesanan->status);
        if ($status === 'paid') {
            return redirect()->route('user.bookings.ticket', $pemesanan);
        }
        if ($status !== 'pending') {
            return redirect()
                ->route('user.bookings.index')
                ->withErrors(['pay' => 'Pesanan dengan status ' . strtoupper($status) . ' tidak bisa dibayar.']);
        }

        try {
            $result = $midtransService->createSnapTransaction($pemesanan);
        } catch (\Throwable $e) {
            return redirect()
                ->route('user.bookings.pay', ['booking' => $pemesanan->id, 'method' => 'midtrans'])
                ->withErrors(['pay' => 'Gagal membuat transaksi Midtrans. ' . $e->getMessage()]);
        }

        $pemesanan->update([
            'payment_method' => 'midtrans',
            'payment_reference' => $result['order_id'],
            'gateway_provider' => 'midtrans',
            'gateway_transaction_id' => null,
            'gateway_token' => $result['token'],
            'gateway_redirect_url' => $result['redirect_url'],
            'gateway_status' => 'pending',
            'verification_status' => 'pending',
        ]);

        return redirect()->away($result['redirect_url']);
    }

    /**
     * Confirm payment for booking. 
     */ 
    public function confirmPayment(Request $request, Pemesanan $booking, BookingService $bookingService): RedirectResponse 
    { 
        $userId = $this->resolveUserId(); 
        if ($userId === null) { 
            return redirect()->route('user.login'); 
        } 

        $pemesanan = Pemesanan::whereKey($booking->id)
            ->where('user_id', $userId)
            ->first();

        if (!$pemesanan) {
            return $this->denyAccess('pay');
        }

        $status = strtolower((string) $pemesanan->status);
        if ($status === 'paid') {
            return redirect()
                ->route('user.bookings.ticket', $pemesanan)
                ->with('success', 'Pesanan ini sudah dibayar. Tiket siap dipakai.');
        }
        if ($status !== 'pending') {
            return redirect()
                ->route('user.bookings.index')
                ->withErrors(['pay' => 'Pesanan dengan status ' . strtoupper($status) . ' tidak bisa dibayar.']);
        }
        if (($pemesanan->jadwal?->isPast() ?? false) === true) { 
            return redirect() 
                ->route('user.bookings.index') 
                ->withErrors(['pay' => 'Waktu pembayaran untuk pesanan ini sudah terlewat.']); 
        } 

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'in:qris,dana,gopay,shopeepay,bank_transfer'],
            'payment_reference' => ['nullable', 'string', 'max:100'],
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:3072'],
        ]);

        try {
            $bookingService->submitPaymentProof(
                $pemesanan,
                $userId,
                $validated['payment_proof'],
                $validated['payment_method'],
                $validated['payment_reference'] ?? null
            );
        } catch (\Exception $e) {
            return redirect()
                ->route('user.bookings.pay', $pemesanan)
                ->withErrors(['pay' => $e->getMessage()]);
        }

        return redirect()
            ->route('user.bookings.show', $pemesanan)
            ->with('success', 'Bukti pembayaran terkirim. Menunggu verifikasi admin.');
    } 

    /**
     * Generate PDF ticket (redirects to print view).
     */
    public function ticketPdf(Pemesanan $booking): RedirectResponse
    {
        $userId = $this->resolveUserId();
        if ($userId === null) {
            return redirect()->route('user.login');
        }

        $pemesanan = Pemesanan::whereKey($booking->id)
            ->where('user_id', $userId)
            ->first();

        if (!$pemesanan) {
            return $this->denyAccess('detail');
        }

        $status = strtolower((string) $pemesanan->status);
        if (!in_array($status, ['paid', 'booked', 'confirmed'], true)) {
            return redirect()
                ->route('user.bookings.show', $pemesanan)
                ->withErrors(['ticket' => 'PDF tiket hanya tersedia untuk pesanan yang sudah dibayar.']);
        }

        return redirect()->route('user.bookings.ticket', ['booking' => $booking->id, 'print' => 1]);
    }

    /**
     * Show review form for a completed booking.
     */
    public function reviewForm(Pemesanan $booking): View|RedirectResponse
    {
        $userId = $this->resolveUserId();
        if ($userId === null) {
            return redirect()->route('user.login');
        }

        $pemesanan = $this->findOwnedBooking($booking->id, $userId);
        if (!$pemesanan) {
            return $this->denyAccess('detail');
        }

        if (!$this->canReviewBooking($pemesanan)) {
            return redirect()
                ->route('user.bookings.show', $pemesanan)
                ->withErrors(['review' => 'Review hanya bisa diberikan setelah event selesai untuk tiket yang sudah dibayar.']);
        }

        $review = $this->findExistingReview($pemesanan, $userId);

        return view('user.booking.review', compact('pemesanan', 'review'));
    }

    /**
     * Store or update review for a completed booking.
     */
    public function submitReview(Request $request, Pemesanan $booking): RedirectResponse
    {
        $userId = $this->resolveUserId();
        if ($userId === null) {
            return redirect()->route('user.login');
        }

        $pemesanan = $this->findOwnedBooking($booking->id, $userId);
        if (!$pemesanan) {
            return $this->denyAccess('detail');
        }

        if (!$this->canReviewBooking($pemesanan)) {
            return redirect()
                ->route('user.bookings.show', $pemesanan)
                ->withErrors(['review' => 'Review hanya bisa diberikan setelah event selesai untuk tiket yang sudah dibayar.']);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $review = $this->findExistingReview($pemesanan, $userId) ?? new Review();
        $review->user_id = $userId;
        $review->event_id = (int) $pemesanan->jadwal?->event_id;
        $review->rating = (int) $validated['rating'];
        $review->comment = trim((string) ($validated['comment'] ?? '')) ?: null;
        $review->is_approved = false;

        if (Schema::hasColumn('reviews', 'booking_id')) {
            $review->booking_id = $pemesanan->id;
        }

        $review->save();

        return redirect()
            ->route('user.bookings.show', $pemesanan)
            ->with('success', 'Review berhasil dikirim. Review akan tampil setelah disetujui admin.');
    }

    /**
     * Cancel booking.
     */
    public function destroy(Pemesanan $booking): RedirectResponse
    {
        $userId = $this->resolveUserId();
        if ($userId === null) {
            return redirect()->route('user.login');
        }

        $pemesanan = Pemesanan::whereKey($booking->id)
            ->where('user_id', $userId)
            ->first();

        if (!$pemesanan) {
            return $this->denyAccess('cancel');
        }

        if (strtolower((string) $pemesanan->status) !== 'pending') {
            return redirect()
                ->route('user.bookings.index')
                ->withErrors(['access' => 'Hanya pesanan dengan status PENDING yang dapat dibatalkan.']);
        }

        $pemesanan->detailPemesanans()->delete();
        $pemesanan->delete();

        return redirect()
            ->route('user.bookings.index')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    /**
     * Resolve user ID from various auth sources.
     */
    private function resolveUserId(): ?int
    {
        return Auth::guard('web')->id() ? (int) Auth::guard('web')->id() : null;
    }

    /**
     * Deny access with appropriate error message.
     */
    private function denyAccess(string $mode): RedirectResponse
    {
        $action = match ($mode) {
            'export' => 'Export tiket',
            'ticket' => 'E-ticket',
            'pay' => 'Pembayaran',
            'cancel' => 'Pembatalan pesanan',
            'review' => 'Review event',
            default => 'Detail pesanan',
        };

        return redirect()
            ->route('user.bookings.index')
            ->withErrors([
                'access' => $action . ' tidak dapat diakses. Pastikan kamu login dengan akun yang digunakan saat memesan tiket.',
            ]);
    }

    /**
     * Validate booking data from request.
     */
    private function validateBookingData(Request $request, Jadwal $jadwal): array
    {
        $isWeddingEvent = (bool) $jadwal->event?->isWeddingEvent();
        $eventInvitationPassword = (string) ($jadwal->event?->invitation_password ?? '');
        $allowedSeatClasses = $this->buildKelasStats($jadwal, max(1, (int) ($jadwal->availability['remaining_total'] ?? $jadwal->max_tiket_regular ?? 1)))
            ->pluck('kelas')
            ->map(fn ($kelas) => $this->normalizeTicketClass((string) $kelas))
            ->unique()
            ->values()
            ->all();

        return $request->validate([
            'jadwal_id' => ['required', 'integer', 'exists:jadwals,id'],
            'nama_pemesan' => ['required', 'string', 'max:150'],
            'no_hp' => ['required', 'string', 'max:30'],
            'guest_email' => ['nullable', 'email', 'max:150'],
            'invitation_password' => $isWeddingEvent
                ? [
                    'required',
                    'string',
                    'min:6',
                    'max:60',
                    function (string $attribute, mixed $value, \Closure $fail) use ($eventInvitationPassword) {
                        if ($eventInvitationPassword === '') {
                            $fail('Penyelenggara belum mengatur kata sandi undangan untuk acara ini.');
                            return;
                        }

                        if (!Hash::check((string) $value, $eventInvitationPassword)) {
                            $fail('Kata sandi undangan tidak cocok.');
                        }
                    },
                    Rule::unique('bookings', 'user_id')->where(
                        fn ($query) => $query->where('jadwal_id', $jadwal->id)
                    ),
                ]
                : ['nullable', 'string', 'max:60'],
            'seat_class' => $isWeddingEvent
                ? ['nullable', 'string', 'max:30']
                : [
                    'required',
                    'string',
                    'max:30',
                    function (string $attribute, mixed $value, \Closure $fail) use ($allowedSeatClasses) {
                        $normalized = $this->normalizeTicketClass((string) $value);
                        if (!in_array($normalized, $allowedSeatClasses, true)) {
                            $fail('Kelas tiket yang dipilih tidak valid.');
                        }
                    },
                ],
            'qty' => $isWeddingEvent
                ? ['required', 'integer', 'in:1']
                : ['required', 'integer', 'min:1', 'max:10'],
            'voucher_code' => $isWeddingEvent
                ? ['nullable', 'prohibited']
                : ['nullable', 'string', 'max:50'],
        ], [
            'invitation_password.unique' => 'Akun ini sudah membuat undangan untuk sesi tersebut.',
            'qty.in' => 'Undangan pernikahan hanya berlaku untuk 1 tamu per akun pada satu sesi.',
        ]);
    }

    /**
     * Generate CSV content from bookings.
     */
    private function generateCsv($pemesanans): void
    {
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Event', 'Studio', 'Tanggal', 'Jam', 'Kelas', 'Total Tiket', 'Subtotal Tiket', 'Diskon Voucher', 'Biaya Layanan', 'Total Harga', 'Status', 'Metode Pembayaran', 'Dibuat Oleh']);

        foreach ($pemesanans as $pemesanan) {
            fputcsv($output, [
                $pemesanan->id,
                $pemesanan->jadwal?->event?->judul ?? '-',
                $pemesanan->jadwal?->studio?->nama ?? '-',
                optional($pemesanan->jadwal?->tanggal)->format('Y-m-d'),
                $pemesanan->jadwal?->jam_mulai ?? '-',
                $this->formatKelasSummary($pemesanan),
                $pemesanan->total_tiket,
                $pemesanan->subtotal_tiket_amount,
                (int) ($pemesanan->voucher_discount ?? 0),
                $pemesanan->service_fee_amount,
                $pemesanan->total_harga,
                $pemesanan->status,
                $pemesanan->payment_method_label,
                $this->formatBookingCreator($pemesanan),
            ]);
        }

        fclose($output);
    }

    /**
     * Generate CSV content for single booking.
     */
    private function generateSingleCsv(Pemesanan $pemesanan): void
    {
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Event', 'Studio', 'Tanggal', 'Jam', 'Kelas', 'Total Tiket', 'Subtotal Tiket', 'Diskon Voucher', 'Biaya Layanan', 'Total Harga', 'Status', 'Metode Pembayaran', 'Nama Pemesan', 'No HP', 'Dibuat Oleh']);

        fputcsv($output, [
            $pemesanan->id,
            $pemesanan->jadwal?->event?->judul ?? '-',
            $pemesanan->jadwal?->studio?->nama ?? '-',
            optional($pemesanan->jadwal?->tanggal)->format('Y-m-d'),
            $pemesanan->jadwal?->jam_mulai ?? '-',
            $this->formatKelasSummary($pemesanan),
            $pemesanan->total_tiket,
            $pemesanan->subtotal_tiket_amount,
            (int) ($pemesanan->voucher_discount ?? 0),
            $pemesanan->service_fee_amount,
            $pemesanan->total_harga,
            $pemesanan->status,
            $pemesanan->payment_method_label,
            $pemesanan->nama_pemesan,
            $pemesanan->no_hp,
            $this->formatBookingCreator($pemesanan),
        ]);

        fclose($output);
    }

    /**
     * Format kelas summary for display.
     */
    private function formatKelasSummary(Pemesanan $pemesanan): string
    {
        return $pemesanan->detailPemesanans
            ->map(fn ($d) => $d->kelas ?? 'Regular')
            ->countBy()
            ->map(fn ($count, $label) => $label . ' x' . $count)
            ->implode(', ');
    }

    /**
     * Format booking creator for export.
     */
    private function formatBookingCreator(Pemesanan $pemesanan): string
    {
        if ($pemesanan->user) {
            return trim(($pemesanan->user->name ?? 'User') . ' <' . ($pemesanan->user->email ?? '-') . '>');
        }

        return 'Tidak tercatat';
    }

    /**
     * Apply user booking status filter to query.
     */
    private function applyStatusFilter(Builder $query, string $statusFilter): void
    {
        if ($statusFilter === 'payment_missed') {
            $today = now()->toDateString();
            $nowTime = now()->format('H:i:s');

            $query->where(function ($q) use ($today, $nowTime) {
                $q->whereRaw('LOWER(status) = ?', ['expired'])
                    ->orWhere(function ($pending) use ($today, $nowTime) {
                        $pending->whereRaw('LOWER(status) = ?', ['pending'])
                            ->whereHas('jadwal', function ($jadwalQuery) use ($today, $nowTime) {
                                $jadwalQuery->whereDate('tanggal', '<', $today)
                                    ->orWhere(function ($sub) use ($today, $nowTime) {
                                        $sub->whereDate('tanggal', $today)
                                            ->whereTime('jam_mulai', '<', $nowTime);
                                    });
                            });
                    });
            });

            return;
        }

        if ($statusFilter !== 'all') {
            $query->whereRaw('LOWER(status) = ?', [$statusFilter]);
        }
    }

    /**
     * Attach the current user's review to each booking by matching event.
     */
    private function attachUserReviewsToBookings(Collection $pemesanans, int $userId): void
    {
        if ($pemesanans->isEmpty()) {
            return;
        }

        $eventIds = $pemesanans
            ->pluck('jadwal.event_id')
            ->filter()
            ->unique()
            ->values();

        if ($eventIds->isEmpty()) {
            return;
        }

        $reviews = Review::where('user_id', $userId)
            ->whereIn('event_id', $eventIds)
            ->get()
            ->keyBy('event_id');

        $pemesanans->each(function (Pemesanan $pemesanan) use ($reviews) {
            $eventId = $pemesanan->jadwal?->event_id;
            $pemesanan->setRelation('userReview', $eventId ? $reviews->get($eventId) : null);
        });
    }

    /**
     * Find an owned booking with the relationships needed for review flow.
     */
    private function findOwnedBooking(int $bookingId, int $userId): ?Pemesanan
    {
        return Pemesanan::with(['detailPemesanans', 'jadwal.event', 'jadwal.studio'])
            ->whereKey($bookingId)
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * Determine whether a booking is eligible for review.
     */
    private function canReviewBooking(Pemesanan $pemesanan): bool
    {
        $status = strtolower((string) $pemesanan->status);
        if (!in_array($status, ['paid', 'booked', 'confirmed'], true)) {
            return false;
        }

        $eventId = (int) ($pemesanan->jadwal?->event_id ?? 0);
        if ($eventId <= 0) {
            return false;
        }

        $endAt = $this->resolveBookingEndTime($pemesanan);

        return $endAt ? $endAt->isPast() : false;
    }

    /**
     * Resolve the booking end time from schedule data.
     */
    private function resolveBookingEndTime(Pemesanan $pemesanan): ?Carbon
    {
        $jadwal = $pemesanan->jadwal;
        if (!$jadwal || !$jadwal->tanggal || !$jadwal->jam_mulai) {
            return null;
        }

        $date = $jadwal->tanggal instanceof Carbon
            ? $jadwal->tanggal->format('Y-m-d')
            : Carbon::parse($jadwal->tanggal)->format('Y-m-d');

        if (!empty($jadwal->jam_selesai)) {
            return Carbon::parse($date . ' ' . $jadwal->jam_selesai);
        }

        $start = Carbon::parse($date . ' ' . $jadwal->jam_mulai);
        $duration = (int) ($jadwal->event?->durasi ?? 0);

        return $start->copy()->addMinutes(max(1, $duration));
    }

    /**
     * Find existing user review for the booking's event.
     */
    private function findExistingReview(Pemesanan $pemesanan, int $userId): ?Review
    {
        $eventId = (int) ($pemesanan->jadwal?->event_id ?? 0);
        if ($eventId <= 0) {
            return null;
        }

        $query = Review::where('user_id', $userId)
            ->where('event_id', $eventId);

        if (Schema::hasColumn('reviews', 'booking_id')) {
            $review = (clone $query)->where('booking_id', $pemesanan->id)->first();
            if ($review) {
                return $review;
            }
        }

        return $query->latest('id')->first();
    }

    /**
     * Get supported payment methods and display instructions.
     *
     * @return array<string, array<string, mixed>>
     */
    private function paymentMethodOptions(Pemesanan $pemesanan, string $qrisUrl): array
    {
        $settings = AppSetting::getValues(PaymentSettingsController::defaultSettings());
        $options = [
            'qris' => [
                'label' => 'QRIS',
                'icon' => 'bi-qr-code-scan',
                'kind' => 'qr',
                'summary' => 'Scan dari aplikasi bank atau e-wallet apa pun.',
                'instruction_title' => 'Bayar dengan QRIS',
                'steps' => [
                    'Buka aplikasi mobile banking atau e-wallet Anda.',
                    'Scan QRIS lalu pastikan nominal pembayaran sesuai tagihan.',
                    'Simpan bukti transaksi dan unggah untuk verifikasi admin.',
                ],
                'image_url' => $qrisUrl,
                'reference_hint' => 'Opsional: isi nomor referensi transaksi bila tersedia.',
            ],
            'dana' => [
                'label' => 'DANA',
                'icon' => 'bi-wallet2',
                'kind' => 'ewallet',
                'summary' => 'Transfer manual ke akun DANA resmi Eventix.',
                'instruction_title' => 'Bayar ke akun DANA',
                'steps' => [
                    'Buka DANA lalu pilih Kirim.',
                    'Kirim tepat sesuai nominal tagihan ke akun tujuan.',
                    'Unggah bukti transfer agar pesanan bisa diverifikasi.',
                ],
                'account_name' => $settings['payment_dana_name'],
                'account_number' => $settings['payment_dana_number'],
                'reference_hint' => 'Isi nomor referensi DANA bila muncul di riwayat.',
            ],
            'gopay' => [
                'label' => 'GoPay',
                'icon' => 'bi-phone',
                'kind' => 'ewallet',
                'summary' => 'Transfer ke nomor bisnis GoPay Eventix.',
                'instruction_title' => 'Bayar ke GoPay',
                'steps' => [
                    'Masuk ke GoPay lalu pilih Transfer atau Kirim.',
                    'Masukkan nomor tujuan Eventix dan nominal tagihan.',
                    'Simpan screenshot bukti transfer dan unggah ke sistem.',
                ],
                'account_name' => $settings['payment_gopay_name'],
                'account_number' => $settings['payment_gopay_number'],
                'reference_hint' => 'Isi nomor referensi GoPay bila tersedia.',
            ],
            'shopeepay' => [
                'label' => 'ShopeePay',
                'icon' => 'bi-bag-check',
                'kind' => 'ewallet',
                'summary' => 'Transfer ke akun ShopeePay tujuan Eventix.',
                'instruction_title' => 'Bayar ke ShopeePay',
                'steps' => [
                    'Buka ShopeePay dan pilih Transfer.',
                    'Kirim tepat sesuai nominal tagihan ke akun Eventix.',
                    'Unggah bukti pembayaran untuk verifikasi admin.',
                ],
                'account_name' => $settings['payment_shopeepay_name'],
                'account_number' => $settings['payment_shopeepay_number'],
                'reference_hint' => 'Isi nomor referensi ShopeePay bila tersedia.',
            ],
            'bank_transfer' => [
                'label' => 'Transfer Bank',
                'icon' => 'bi-bank',
                'kind' => 'bank',
                'summary' => 'Transfer manual ke rekening bank Eventix.',
                'instruction_title' => 'Transfer ke rekening bank',
                'steps' => [
                    'Transfer ke rekening tujuan sesuai nominal tagihan.',
                    $settings['payment_bank_note'] !== ''
                        ? $settings['payment_bank_note']
                        : 'Gunakan nama pemesan sebagai catatan bila memungkinkan.',
                    'Simpan bukti transaksi lalu unggah untuk diverifikasi admin.',
                ],
                'account_name' => $settings['payment_bank_name'],
                'account_number' => $settings['payment_bank_number'],
                'reference_hint' => 'Isi berita transfer atau nomor referensi jika ada.',
            ],
        ];

        if (app(MidtransService::class)->enabled()) {
            $options = [
                'midtrans' => [
                    'label' => 'Midtrans',
                    'icon' => 'bi-credit-card-2-front',
                    'kind' => 'gateway',
                    'summary' => 'Bayar instan via e-wallet, virtual account, kartu, atau QR melalui Midtrans.',
                    'instruction_title' => 'Bayar lewat Midtrans',
                    'steps' => [
                        'Klik lanjutkan ke Midtrans untuk membuka halaman pembayaran resmi.',
                        'Pilih channel pembayaran favorit seperti GoPay, ShopeePay, QRIS, atau Virtual Account.',
                        'Status pembayaran akan diperbarui otomatis setelah transaksi berhasil.',
                    ],
                    'reference_hint' => 'Order ID Midtrans akan dibuat otomatis saat kamu lanjut bayar.',
                ],
            ] + $options;
        }

        return $options;
    }

    /**
     * Resolve active payment method safely.
     *
     * @param array<string, array<string, mixed>> $paymentMethods
     */
    private function resolvePaymentMethod(string $method, array $paymentMethods): string
    {
        return array_key_exists($method, $paymentMethods) ? $method : 'qris';
    }
}
