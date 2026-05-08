<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\DetailPemesanan;
use App\Models\Event;
use App\Models\Jadwal;
use App\Models\Pemesanan;
use App\Models\Studio;
use App\Notifications\SystemNotification;
use App\Services\BookingService;
use App\Services\NotificationService;
use App\Traits\HasTicketAvailability;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PemesananController extends Controller
{
    use HasTicketAvailability;

    /**
     * Display bookings list with filters.
     */
    public function index(Request $request): View
    {
        $pemesanans = $this->getFilteredBookings($request);
        $events = Event::orderBy('judul')->get();
        $studios = Studio::orderBy('nama')->get();
        $stats = $this->getBookingStats();

        return view('admin.pemesanan.index', compact('pemesanans', 'events', 'studios', 'stats'));
    }

    /**
     * Get filtered bookings based on request parameters.
     */
    private function getFilteredBookings(Request $request)
    {
        $query = Pemesanan::with(['jadwal.event', 'jadwal.studio']);

        if ($request->filled('q')) {
            $this->applySearchFilter($query, $request->get('q'));
        }

        if ($request->filled('event_id')) {
            $query->whereHas('jadwal', fn ($q) => $q->where('event_id', $request->event_id));
        }

        if ($request->filled('studio_id')) {
            $query->whereHas('jadwal', fn ($q) => $q->where('studio_id', $request->studio_id));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('verification_status')) {
            $query->where('verification_status', $request->verification_status);
        }

        if ($request->filled('vendor_settlement_status')) {
            $query->where('vendor_settlement_status', $request->vendor_settlement_status);
        }

        if ($request->filled('tanggal_from')) {
            $query->whereHas('jadwal', fn ($q) => $q->whereDate('tanggal', '>=', $request->tanggal_from));
        }

        if ($request->filled('tanggal_to')) {
            $query->whereHas('jadwal', fn ($q) => $q->whereDate('tanggal', '<=', $request->tanggal_to));
        }

        return $query->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Build quick booking stats for the admin list view.
     *
     * @return array<string, int>
     */
    private function getBookingStats(): array
    {
        return [
            'total' => Pemesanan::count(),
            'pending_verification' => Pemesanan::where('status', 'pending')
                ->whereNotNull('payment_proof_path')
                ->where(function ($query) {
                    $query->whereNull('verification_status')
                        ->orWhere('verification_status', 'pending');
                })
                ->count(),
            'paid' => Pemesanan::where('status', 'paid')->count(),
            'rejected' => Pemesanan::where('verification_status', 'rejected')->count(),
            'vendor_ready' => Pemesanan::where('vendor_settlement_status', 'ready')->count(),
            'vendor_completed' => Pemesanan::where('vendor_settlement_status', 'completed')->count(),
        ];
    }

    /**
     * Apply search filter to query.
     */
    private function applySearchFilter($query, string $search): void
    {
        $query->where(function ($sub) use ($search) {
            $sub->where('nama_pemesan', 'like', "%{$search}%")
                ->orWhere('no_hp', 'like', "%{$search}%");
        });
    }

    /**
     * Show form to create new booking.
     */
    public function create(Request $request): View
    {
        $jadwals = $this->getAvailableJadwals();
        $selectedJadwal = $this->getSelectedJadwal($request, $jadwals);
        $kelasStats = $this->getKelasStats($selectedJadwal);

        return view('admin.pemesanan.create', compact('jadwals', 'selectedJadwal', 'kelasStats'));
    }

    /**
     * Get available jadwals with availability.
     */
    private function getAvailableJadwals()
    {
        $jadwals = Jadwal::with(['event', 'studio'])
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai')
            ->get();

        return $this->attachAvailability($jadwals);
    }

    /**
     * Get selected jadwal from request.
     */
    private function getSelectedJadwal(Request $request, $jadwals): ?Jadwal
    {
        if (!$request->filled('jadwal_id')) {
            return null;
        }

        $jadwal = Jadwal::find($request->jadwal_id);

        return $jadwal && $jadwals->contains('id', $jadwal->id) ? $jadwal : null;
    }

    /**
     * Get kelas stats for selected jadwal.
     */
    private function getKelasStats(?Jadwal $jadwal): \Illuminate\Support\Collection
    {
        if (!$jadwal) {
            return collect();
        }

        $availability = $this->buildJadwalAvailability($jadwal);

        return $this->buildKelasStats($jadwal, (int) $availability['remaining_total']);
    }

    /**
     * Store new booking.
     */
    public function store(Request $request, BookingService $bookingService): RedirectResponse
    {
        $validated = $this->validateBookingData($request);
        $jadwal = Jadwal::findOrFail($validated['jadwal_id']);

        if ($jadwal->isPast()) {
            return back()
                ->withInput()
                ->withErrors(['jadwal_id' => 'Sesi yang dipilih sudah lewat dan tidak bisa dipesan.']);
        }

        try {
            $pemesanan = $bookingService->createBooking($jadwal, $validated, null);
            $this->notifyAdminsOfNewBooking($pemesanan);

            return redirect()
                ->route('admin.pemesanans.show', $pemesanan)
                ->with('success', 'Pemesanan berhasil dibuat.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['jadwal_id' => $e->getMessage()]);
        }
    }

    /**
     * Notify admins of new booking.
     */
    private function notifyAdminsOfNewBooking(Pemesanan $pemesanan): void
    {
        $eventTitle = $pemesanan->jadwal?->event?->judul ?? 'Event';
        $adminName = Auth::guard('admin')->user()?->name ?? 'Admin';

        Admin::query()->get()->each(function ($admin) use ($pemesanan, $eventTitle, $adminName) {
            $admin->notify(new SystemNotification(
                'Pesanan Baru dari Admin',
                $adminName . ' membuat pesanan #' . $pemesanan->id . ' untuk ' . $eventTitle . '.',
                route('admin.pemesanans.show', $pemesanan),
                'info'
            ));
        });
    }

    /**
     * Show booking details.
     */
    public function show(Pemesanan $pemesanan): View
    {
        $pemesanan->load(['jadwal.event', 'jadwal.studio', 'detailPemesanans']);

        return view('admin.pemesanan.show', compact('pemesanan'));
    }

    /**
     * Approve payment proof and mark booking as paid.
     */
    public function approvePayment(Pemesanan $pemesanan, NotificationService $notificationService): RedirectResponse
    {
        $pemesanan->refresh();

        if (strtolower((string) $pemesanan->status) === 'paid' && strtolower((string) $pemesanan->verification_status) === 'approved') {
            return back()->with('success', 'Pembayaran sudah disetujui.');
        }

        if (strtolower((string) $pemesanan->status) !== 'pending') {
            return back()->withErrors(['verify' => 'Hanya pesanan berstatus PENDING yang bisa diverifikasi.']);
        }

        if (empty($pemesanan->payment_proof_path) || $pemesanan->payment_submitted_at === null) {
            return back()->withErrors(['verify' => 'Bukti pembayaran belum dikirim oleh user.']);
        }

        $adminId = (int) (Auth::guard('admin')->id() ?? 0);

        $pemesanan->update([
            'status' => 'paid',
            'paid_at' => now(),
            'verification_status' => 'approved',
            'verified_at' => now(),
            'verified_by' => $adminId ?: null,
            'vendor_settlement_status' => $pemesanan->vendor_payout_amount > 0 ? 'ready' : 'not_applicable',
        ]);

        $notificationService->notifyPaymentConfirmed($pemesanan);

        return back()->with('success', 'Pembayaran disetujui. Status pesanan menjadi PAID.');
    }

    /**
     * Reject payment proof and keep booking pending for re-submission.
     */
    public function rejectPayment(Request $request, Pemesanan $pemesanan, NotificationService $notificationService): RedirectResponse
    {
        $pemesanan->refresh();

        if (strtolower((string) $pemesanan->status) !== 'pending') {
            return back()->withErrors(['verify' => 'Hanya pesanan berstatus PENDING yang bisa ditolak.']);
        }

        if (empty($pemesanan->payment_proof_path) || $pemesanan->payment_submitted_at === null) {
            return back()->withErrors(['verify' => 'Bukti pembayaran belum dikirim oleh user.']);
        }

        $validated = $request->validate([
            'verification_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $adminId = (int) (Auth::guard('admin')->id() ?? 0);

        $pemesanan->update([
            'status' => 'pending',
            'verification_status' => 'rejected',
            'verification_note' => $validated['verification_note'] ?? null,
            'verified_at' => now(),
            'verified_by' => $adminId ?: null,
            'paid_at' => null,
            'vendor_settlement_status' => $pemesanan->vendor_payout_amount > 0 ? 'pending' : 'not_applicable',
        ]);

        $notificationService->notifyPaymentRejected($pemesanan);

        return back()->with('success', 'Pembayaran ditolak. User dapat mengunggah ulang bukti pembayaran yang benar.');
    }

    /**
     * Export bookings to CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $pemesanans = $this->getFilteredBookingsForExport($request);
        $filename = 'laporan_pemesanan_admin_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(
            fn () => $this->generateCsv($pemesanans),
            $filename,
            ['Content-Type' => 'text/csv']
        );
    }

    /**
     * Get filtered bookings for export.
     */
    private function getFilteredBookingsForExport(Request $request)
    {
        $query = Pemesanan::with(['user', 'jadwal.event.admin', 'jadwal.studio', 'detailPemesanans']);

        if ($request->filled('q')) {
            $this->applySearchFilter($query, $request->get('q'));
        }

        if ($request->filled('event_id')) {
            $query->whereHas('jadwal', fn ($q) => $q->where('event_id', $request->event_id));
        }

        if ($request->filled('studio_id')) {
            $query->whereHas('jadwal', fn ($q) => $q->where('studio_id', $request->studio_id));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('verification_status')) {
            $query->where('verification_status', $request->verification_status);
        }

        if ($request->filled('vendor_settlement_status')) {
            $query->where('vendor_settlement_status', $request->vendor_settlement_status);
        }

        if ($request->filled('tanggal_from')) {
            $query->whereHas('jadwal', fn ($q) => $q->whereDate('tanggal', '>=', $request->tanggal_from));
        }

        if ($request->filled('tanggal_to')) {
            $query->whereHas('jadwal', fn ($q) => $q->whereDate('tanggal', '<=', $request->tanggal_to));
        }

        return $query->orderByDesc('id')->get();
    }

    /**
     * Generate CSV content from bookings.
     */
    private function generateCsv($pemesanans): void
    {
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Nama', 'No HP', 'Event', 'Studio', 'Tanggal', 'Jam', 'Kelas', 'Total Tiket', 'Total Harga', 'Status', 'Verifikasi', 'Status Penyaluran Vendor', 'Metode Pembayaran', 'Dibuat Oleh']);

        foreach ($pemesanans as $pemesanan) {
            $kelas = $this->formatKelasSummary($pemesanan);
            fputcsv($output, [
                $pemesanan->id,
                $pemesanan->nama_pemesan,
                $pemesanan->no_hp,
                $pemesanan->jadwal?->event?->judul ?? '-',
                $pemesanan->jadwal?->studio?->nama ?? '-',
                optional($pemesanan->jadwal?->tanggal)->format('Y-m-d'),
                $pemesanan->jadwal?->jam_mulai ?? '-',
                $kelas,
                $pemesanan->total_tiket,
                $pemesanan->total_harga,
                $pemesanan->status,
                $pemesanan->verification_status ?? 'pending',
                $pemesanan->vendor_settlement_status_label,
                $pemesanan->payment_method_label,
                $this->formatBookingCreator($pemesanan),
            ]);
        }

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

        return 'Admin (tidak tercatat)';
    }

    /**
     * Validate booking data from request.
     */
    private function validateBookingData(Request $request): array
    {
        return $request->validate([
            'jadwal_id' => ['required', 'exists:jadwals,id'],
            'nama_pemesan' => ['required', 'string', 'max:150'],
            'no_hp' => ['required', 'string', 'max:30'],
            'seat_class' => ['required', 'string', 'max:30'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);
    }

    public function updateVendorSettlement(Request $request, Pemesanan $pemesanan): RedirectResponse
    {
        $validated = $request->validate([
            'vendor_settlement_status' => ['required', 'in:pending,ready,completed,held,not_applicable'],
            'vendor_settlement_reference' => ['nullable', 'string', 'max:120'],
            'vendor_settlement_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $targetStatus = $validated['vendor_settlement_status'];

        if (strtolower((string) $pemesanan->status) !== 'paid' && $targetStatus !== 'not_applicable') {
            return back()->withErrors(['vendor_settlement_status' => 'Status penyaluran vendor hanya bisa diubah untuk pesanan yang sudah paid.']);
        }

        if ($pemesanan->vendor_payout_amount <= 0 && $targetStatus !== 'not_applicable') {
            return back()->withErrors(['vendor_settlement_status' => 'Pesanan ini tidak memiliki nilai penyaluran vendor.']);
        }

        $processedAt = $targetStatus === 'completed' ? now() : null;
        $processedBy = $targetStatus === 'completed' ? (Auth::guard('admin')->id() ?: null) : null;

        $pemesanan->update([
            'vendor_settlement_status' => $targetStatus,
            'vendor_settlement_reference' => $validated['vendor_settlement_reference'] ?: null,
            'vendor_settlement_note' => $validated['vendor_settlement_note'] ?: null,
            'vendor_settlement_processed_at' => $processedAt,
            'vendor_settlement_processed_by' => $processedBy,
        ]);

        return back()->with('success', 'Status penyaluran vendor berhasil diperbarui.');
    }
}
