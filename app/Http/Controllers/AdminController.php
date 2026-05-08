<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Event;
use App\Models\Jadwal;
use App\Models\Pemesanan;
use App\Models\Studio;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display admin dashboard with statistics.
     */
    public function dashboard(): View
    {
        $stats = $this->getDashboardStats();
        $upcomingEvents = $this->getUpcomingEvents();
        $focusCards = $this->getFocusCards($stats);
        $actionCards = $this->getActionCards($stats);

        return view('admin.dashboard', compact('stats', 'upcomingEvents', 'focusCards', 'actionCards'));
    }

    /**
     * Get dashboard statistics.
     */
    private function getDashboardStats(): array
    {
        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');

        return [
            'events' => Event::where('is_active', true)->count(),
            'studios' => Studio::count(),
            'jadwals' => Jadwal::future()->count(),
            'pemesanans' => Pemesanan::count(),
            'platformRevenue' => (int) Pemesanan::where('status', 'paid')->sum(DB::raw('COALESCE(service_fee, 0) + COALESCE(platform_fee, 0)')),
            'vendorPayout' => (int) Pemesanan::where('status', 'paid')->sum(DB::raw('COALESCE(vendor_payout, 0)')),
            'grossSales' => (int) Pemesanan::where('status', 'paid')->sum(DB::raw('COALESCE(subtotal_tiket, total_harga)')),
            'pendingPayments' => Pemesanan::where('status', 'pending')
                ->whereNotNull('payment_proof_path')
                ->count(),
            'paidToday' => Pemesanan::where('status', 'paid')
                ->whereDate('paid_at', $today)
                ->count(),
            'sessionsToday' => Jadwal::whereDate('tanggal', $today)
                ->whereTime('jam_mulai', '>=', $nowTime)
                ->count(),
            'pendingAdmins' => Admin::where('is_approved', false)->count(),
        ];
    }

    /**
     * Build upcoming event cards from real schedule data.
     *
     * @return \Illuminate\Support\Collection<int, array<string, mixed>>
     */
    private function getUpcomingEvents()
    {
        $gradients = [
            'linear-gradient(160deg, rgba(15, 23, 42, 0.92), rgba(56, 189, 248, 0.18))',
            'linear-gradient(160deg, rgba(15, 23, 42, 0.92), rgba(124, 107, 255, 0.22))',
            'linear-gradient(160deg, rgba(15, 23, 42, 0.92), rgba(16, 185, 129, 0.2))',
            'linear-gradient(160deg, rgba(15, 23, 42, 0.92), rgba(251, 191, 36, 0.18))',
        ];

        return Jadwal::query()
            ->with(['event', 'studio.venue'])
            ->withCount('detailPemesanans')
            ->future()
            ->whereHas('event', fn ($query) => $query->where('is_active', true))
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->limit(6)
            ->get()
            ->groupBy('event_id')
            ->take(3)
            ->values()
            ->map(function ($rows, $index) use ($gradients) {
                $first = $rows->first();
                $event = $first?->event;
                $dates = $rows->take(4)->map(function (Jadwal $jadwal) {
                    return [
                        'label' => optional($jadwal->tanggal)->translatedFormat('D'),
                        'date' => optional($jadwal->tanggal)->format('d/m'),
                        'is_today' => optional($jadwal->tanggal)->isToday() ?? false,
                    ];
                })->values();

                return [
                    'title' => $event?->judul ?? 'Event',
                    'tag' => $rows->sum('detail_pemesanans_count') > 0 ? 'Booking Aktif' : 'Jadwal Baru',
                    'route' => route('admin.events.show', $event?->id ?? 0),
                    'date_range' => $rows->pluck('tanggal')
                        ->filter()
                        ->map(fn (Carbon $date) => $date->format('d/m'))
                        ->unique()
                        ->values()
                        ->implode(' - '),
                    'venue' => $first?->studio?->venue?->nama ?? $first?->studio?->nama ?? 'Venue belum tersedia',
                    'times' => $rows->take(4)->map(fn (Jadwal $jadwal) => $jadwal->jam_mulai)->values()->all(),
                    'dates' => $dates,
                    'bg' => $gradients[$index % count($gradients)],
                    'session_count' => $rows->count(),
                    'booked_count' => (int) $rows->sum('detail_pemesanans_count'),
                ];
            });
    }

    /**
     * Build focus cards for today's admin priorities.
     *
     * @param array<string, int> $stats
     * @return array<int, array<string, string|int>>
     */
    private function getFocusCards(array $stats): array
    {
        return [
            [
                'label' => 'Hari ini',
                'title' => 'Monitoring pembayaran',
                'meta' => $stats['pendingPayments'] . ' pembayaran menunggu verifikasi admin.',
                'action_label' => 'Lihat Pesanan',
                'action_url' => route('admin.pemesanans.index', ['verification_status' => 'pending']),
                'button_class' => 'btn-primary',
            ],
            [
                'label' => 'Prioritas',
                'title' => 'Sesi yang akan tayang',
                'meta' => $stats['sessionsToday'] . ' sesi aktif hari ini yang perlu dipantau.',
                'action_label' => 'Kelola Sesi',
                'action_url' => route('admin.jadwals.index'),
                'button_class' => 'btn-outline-primary',
            ],
        ];
    }

    /**
     * Build quick action cards with real counters.
     *
     * @param array<string, int> $stats
     * @return array<int, array<string, string|int>>
     */
    private function getActionCards(array $stats): array
    {
        return [
            [
                'title' => 'Verifikasi pembayaran',
                'text' => $stats['pendingPayments'] . ' pesanan sudah upload bukti dan menunggu review.',
                'route' => route('admin.pemesanans.index', ['verification_status' => 'pending']),
                'action' => 'Buka Verifikasi',
            ],
            [
                'title' => 'Kelola event aktif',
                'text' => $stats['events'] . ' event aktif siap dipromosikan dan dijadwalkan.',
                'route' => route('admin.events.index'),
                'action' => 'Lihat Event',
            ],
            [
                'title' => 'Ringkasan performa',
                'text' => $stats['paidToday'] . ' pesanan berhasil dibayar hari ini dan siap dipantau.',
                'route' => route('admin.analytics.dashboard'),
                'action' => 'Lihat Analytics',
            ],
        ];
    }
}
