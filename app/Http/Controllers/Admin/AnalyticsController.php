<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Jadwal;
use App\Models\Pemesanan;
use App\Models\Studio;
use App\Models\User;
use App\Models\Venue;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AnalyticsController extends Controller
{
    /**
     * Display the analytics dashboard.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $dateRange = $request->get('range', '30'); // default 30 days
        $startDate = now()->subDays((int) $dateRange);
        $endDate = now();

        // Key metrics
        $metrics = $this->getKeyMetrics($startDate, $endDate);
        
        // Revenue data
        $revenueData = $this->getRevenueData($startDate, $endDate, (int) $dateRange);
        
        // Booking trends
        $bookingTrends = $this->getBookingTrends($startDate, $endDate);
        
        // Top events
        $topEvents = $this->getTopEvents($startDate, $endDate);
        
        // Top venues
        $topVenues = $this->getTopVenues($startDate, $endDate);
        
        // User statistics
        $userStats = $this->getUserStatistics($startDate, $endDate);
        
        // Seat occupancy rates
        $occupancyRates = $this->getOccupancyRates($startDate, $endDate);

        // Vendor performance
        $vendorPerformance = $this->getVendorPerformance($startDate, $endDate);

        return view('admin.analytics.index', compact(
            'metrics',
            'revenueData',
            'bookingTrends',
            'topEvents',
            'topVenues',
            'userStats',
            'occupancyRates',
            'vendorPerformance',
            'dateRange'
        ));
    }

    /**
     * Get key performance metrics.
     *
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return array
     */
    private function getKeyMetrics(Carbon $startDate, Carbon $endDate): array
    {
        $totalRevenue = Pemesanan::where('status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_harga');
        $platformRevenue = Pemesanan::where('status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum(DB::raw('COALESCE(service_fee, 0) + COALESCE(platform_fee, 0)'));
        $vendorPayout = Pemesanan::where('status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum(DB::raw('COALESCE(vendor_payout, 0)'));
        $grossTicketSales = Pemesanan::where('status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum(DB::raw('COALESCE(subtotal_tiket, total_harga)'));

        $totalBookings = Pemesanan::whereBetween('created_at', [$startDate, $endDate])->count();
        
        $totalTickets = Pemesanan::whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_tiket');

        $avgOrderValue = $totalBookings > 0 ? $totalRevenue / $totalBookings : 0;

        $conversionRate = $this->calculateConversionRate($startDate, $endDate);

        return [
            'total_revenue' => $totalRevenue,
            'platform_revenue' => $platformRevenue,
            'vendor_payout' => $vendorPayout,
            'gross_ticket_sales' => $grossTicketSales,
            'total_bookings' => $totalBookings,
            'total_tickets' => $totalTickets,
            'avg_order_value' => $avgOrderValue,
            'conversion_rate' => $conversionRate,
            'active_events' => Event::where('is_active', true)->count(),
            'active_venues' => Venue::where('is_active', true)->count(),
        ];
    }

    /**
     * Calculate conversion rate.
     *
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return float
     */
    private function calculateConversionRate(Carbon $startDate, Carbon $endDate): float
    {
        $totalBookings = Pemesanan::whereBetween('created_at', [$startDate, $endDate])->count();
        $paidBookings = Pemesanan::where('status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        return $totalBookings > 0 ? ($paidBookings / $totalBookings) * 100 : 0;
    }

    /**
     * Get revenue data for charts.
     *
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @param int $days
     * @return array
     */
    private function getRevenueData(Carbon $startDate, Carbon $endDate, int $days): array
    {
        $revenueByDay = Pemesanan::where('status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_harga) as revenue')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('revenue', 'date')
            ->toArray();

        $labels = [];
        $data = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('d M');
            $data[] = $revenueByDay[$date] ?? 0;
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    /**
     * Get booking trends.
     *
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return array
     */
    private function getBookingTrends(Carbon $startDate, Carbon $endDate): array
    {
        $bookingsByStatus = Pemesanan::whereBetween('created_at', [$startDate, $endDate])
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'pending' => $bookingsByStatus['pending'] ?? 0,
            'paid' => $bookingsByStatus['paid'] ?? 0,
            'cancelled' => $bookingsByStatus['cancelled'] ?? 0,
            'refunded' => $bookingsByStatus['refunded'] ?? 0,
        ];
    }

    /**
     * Get top performing events.
     *
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return \Illuminate\Support\Collection
     */
    private function getTopEvents(Carbon $startDate, Carbon $endDate)
    {
        $bookingTable = (new Pemesanan())->getTable();
        $query = Event::select('events.id', 'events.judul')
            ->selectRaw('COUNT(b.id) as booking_count')
            ->selectRaw('SUM(b.total_harga) as total_revenue')
            ->leftJoin('jadwals', 'events.id', '=', 'jadwals.event_id')
            ->leftJoin($bookingTable . ' as b', 'jadwals.id', '=', 'b.jadwal_id')
            ->whereBetween('b.created_at', [$startDate, $endDate])
            ->where('b.status', 'paid')
            ->orderByDesc('total_revenue')
            ->limit(10);

        if (Schema::hasColumn('events', 'admin_id')) {
            $query->leftJoin('admins as creator_admin', 'events.admin_id', '=', 'creator_admin.id')
                ->addSelect('creator_admin.name as creator_name', 'creator_admin.email as creator_email')
                ->groupBy('events.id', 'events.judul', 'creator_admin.name', 'creator_admin.email');
        } else {
            $query->groupBy('events.id', 'events.judul');
        }

        return $query->get()->map(function ($event) {
            $event->creator_label = $this->formatCreatorLabel(
                $event->creator_name ?? null,
                $event->creator_email ?? null
            );

            return $event;
        });
    }

    /**
     * Get top performing venues.
     *
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return \Illuminate\Support\Collection
     */
    private function getTopVenues(Carbon $startDate, Carbon $endDate)
    {
        $bookingTable = (new Pemesanan())->getTable();

        return Venue::select('venues.id', 'venues.nama', 'venues.kota')
            ->selectRaw('COUNT(b.id) as booking_count')
            ->selectRaw('SUM(b.total_harga) as total_revenue')
            ->leftJoin('studios', 'venues.id', '=', 'studios.venue_id')
            ->leftJoin('jadwals', 'studios.id', '=', 'jadwals.studio_id')
            ->leftJoin($bookingTable . ' as b', 'jadwals.id', '=', 'b.jadwal_id')
            ->whereBetween('b.created_at', [$startDate, $endDate])
            ->where('b.status', 'paid')
            ->groupBy('venues.id', 'venues.nama', 'venues.kota')
            ->orderByDesc('total_revenue')
            ->limit(10)
            ->get()
            ->map(function ($venue) {
                $venue->creator_label = 'Tidak tercatat';

                return $venue;
            });
    }

    private function getVendorPerformance(Carbon $startDate, Carbon $endDate)
    {
        if (!Schema::hasColumn('events', 'admin_id')) {
            return collect();
        }

        $bookingTable = (new Pemesanan())->getTable();

        return DB::table('admins')
            ->leftJoin('events', 'admins.id', '=', 'events.admin_id')
            ->leftJoin('jadwals', 'events.id', '=', 'jadwals.event_id')
            ->leftJoin($bookingTable . ' as b', function ($join) use ($startDate, $endDate) {
                $join->on('jadwals.id', '=', 'b.jadwal_id')
                    ->where('b.status', '=', 'paid')
                    ->whereBetween('b.created_at', [$startDate, $endDate]);
            })
            ->select(
                'admins.id',
                'admins.name',
                'admins.email',
                DB::raw('COUNT(DISTINCT events.id) as event_count'),
                DB::raw('COUNT(b.id) as booking_count'),
                DB::raw('COALESCE(SUM(COALESCE(b.subtotal_tiket, b.total_harga)), 0) as gross_sales'),
                DB::raw('COALESCE(SUM(COALESCE(b.service_fee, 0)), 0) as service_fee_total'),
                DB::raw('COALESCE(SUM(COALESCE(b.platform_fee, 0)), 0) as platform_fee_total'),
                DB::raw('COALESCE(SUM(COALESCE(b.vendor_payout, 0)), 0) as vendor_payout_total')
            )
            ->groupBy('admins.id', 'admins.name', 'admins.email')
            ->orderByDesc('gross_sales')
            ->limit(10)
            ->get()
            ->map(function ($vendor) {
                $vendor->platform_revenue_total = (int) $vendor->service_fee_total + (int) $vendor->platform_fee_total;

                return $vendor;
            });
    }

    /**
     * Get user statistics.
     *
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return array
     */
    private function getUserStatistics(Carbon $startDate, Carbon $endDate): array
    {
        $newUsers = User::whereBetween('created_at', [$startDate, $endDate])->count();
        
        $activeUsers = Pemesanan::whereBetween('created_at', [$startDate, $endDate])
            ->distinct('user_id')
            ->count('user_id');

        $repeatCustomers = Pemesanan::select('user_id')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('user_id')
            ->havingRaw('COUNT(*) > 1')
            ->count();

        return [
            'new_users' => $newUsers,
            'active_users' => $activeUsers,
            'repeat_customers' => $repeatCustomers,
            'total_users' => User::count(),
        ];
    }

    /**
     * Get seat occupancy rates.
     *
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return array
     */
    private function getOccupancyRates(Carbon $startDate, Carbon $endDate): array
    {
        $schedules = Jadwal::whereBetween('tanggal', [$startDate, $endDate])
            ->withCount('pemesanans')
            ->get();

        $totalCapacity = $schedules->sum('max_tiket_regular');
        $totalBooked = $schedules->sum('pemesanans_count');

        $overallRate = $totalCapacity > 0 ? ($totalBooked / $totalCapacity) * 100 : 0;

        return [
            'overall_rate' => round($overallRate, 2),
            'total_capacity' => $totalCapacity,
            'total_booked' => $totalBooked,
        ];
    }

    /**
     * Export analytics report.
     *
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function export(Request $request)
    {
        $dateRange = $request->get('range', '30');
        $startDate = now()->subDays((int) $dateRange);
        $endDate = now();

        $metrics = $this->getKeyMetrics($startDate, $endDate);
        $topEvents = $this->getTopEvents($startDate, $endDate);
        $topVenues = $this->getTopVenues($startDate, $endDate);
        $vendorPerformance = $this->getVendorPerformance($startDate, $endDate);

        $filename = 'analytics_report_' . now()->format('Ymd_His') . '.csv';

        $exportedBy = $this->resolveExporterIdentity();

        return response()->streamDownload(function () use ($metrics, $topEvents, $topVenues, $vendorPerformance, $exportedBy) {
            $output = fopen('php://output', 'w');

            // Header
            fputcsv($output, ['Laporan Analitik Eventix']);
            fputcsv($output, ['Dibuat pada:', now()->format('d F Y H:i:s')]);
            fputcsv($output, ['Dibuat oleh:', $exportedBy]);
            fputcsv($output, []);

            // Key Metrics
            fputcsv($output, ['Metrik Utama']);
            fputcsv($output, ['Metrik', 'Nilai']);
            fputcsv($output, ['Total Pendapatan', 'Rp ' . number_format($metrics['total_revenue'], 0, ',', '.')]);
            fputcsv($output, ['Revenue Platform', 'Rp ' . number_format($metrics['platform_revenue'], 0, ',', '.')]);
            fputcsv($output, ['Payout Vendor', 'Rp ' . number_format($metrics['vendor_payout'], 0, ',', '.')]);
            fputcsv($output, ['Gross Sales Tiket', 'Rp ' . number_format($metrics['gross_ticket_sales'], 0, ',', '.')]);
            fputcsv($output, ['Total Pemesanan', $metrics['total_bookings']]);
            fputcsv($output, ['Total Tiket', $metrics['total_tickets']]);
            fputcsv($output, ['Rata-rata Nilai Pesanan', 'Rp ' . number_format($metrics['avg_order_value'], 0, ',', '.')]);
            fputcsv($output, ['Rasio Konversi', number_format($metrics['conversion_rate'], 2) . '%']);
            fputcsv($output, []);

            // Top Events
            fputcsv($output, ['Event Teratas Berdasarkan Pendapatan']);
            fputcsv($output, ['Event', 'Dibuat Oleh', 'Pemesanan', 'Pendapatan']);
            foreach ($topEvents as $event) {
                fputcsv($output, [
                    $event->judul,
                    $event->creator_label ?? 'Tidak tercatat',
                    $event->booking_count,
                    'Rp ' . number_format($event->total_revenue, 0, ',', '.'),
                ]);
            }
            fputcsv($output, []);

            // Top Venues
            fputcsv($output, ['Venue Teratas Berdasarkan Pendapatan']);
            fputcsv($output, ['Venue', 'Kota', 'Dibuat Oleh', 'Pemesanan', 'Pendapatan']);
            foreach ($topVenues as $venue) {
                fputcsv($output, [
                    $venue->nama,
                    $venue->kota,
                    $venue->creator_label ?? 'Tidak tercatat',
                    $venue->booking_count,
                    'Rp ' . number_format($venue->total_revenue, 0, ',', '.'),
                ]);
            }

            fputcsv($output, []);
            fputcsv($output, ['Performa Vendor']);
            fputcsv($output, ['Vendor', 'Email', 'Event Aktif', 'Booking Paid', 'Gross Sales', 'Service Fee', 'Komisi Platform', 'Revenue Platform', 'Payout Vendor']);
            foreach ($vendorPerformance as $vendor) {
                fputcsv($output, [
                    $vendor->name,
                    $vendor->email,
                    $vendor->event_count,
                    $vendor->booking_count,
                    'Rp ' . number_format($vendor->gross_sales, 0, ',', '.'),
                    'Rp ' . number_format($vendor->service_fee_total, 0, ',', '.'),
                    'Rp ' . number_format($vendor->platform_fee_total, 0, ',', '.'),
                    'Rp ' . number_format($vendor->platform_revenue_total, 0, ',', '.'),
                    'Rp ' . number_format($vendor->vendor_payout_total, 0, ',', '.'),
                ]);
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function resolveExporterIdentity(): string
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return 'Tidak tercatat';
        }

        return trim(($admin->name ?? 'Admin') . ' <' . ($admin->email ?? '-') . '>');
    }

    private function formatCreatorLabel(?string $name, ?string $email): string
    {
        if (!$name && !$email) {
            return 'Tidak tercatat';
        }

        return trim(($name ?? 'Tidak tercatat') . ' <' . ($email ?? '-') . '>');
    }
}
