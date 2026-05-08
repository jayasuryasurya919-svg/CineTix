@extends('admin.layouts.app')

@section('content')
    <style>
        .analytics-head {
            background:
                radial-gradient(circle at 88% 12%, rgba(59, 130, 246, 0.16), transparent 40%),
                radial-gradient(circle at 12% 90%, rgba(14, 165, 233, 0.12), transparent 34%),
                linear-gradient(145deg, color-mix(in srgb, var(--adm-surface) 95%, #1d4ed8 5%), var(--adm-surface));
            border: 1px solid rgba(96, 165, 250, 0.16);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
        }
        .analytics-head-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            margin-bottom: 0.55rem;
            border-radius: 999px;
            padding: 0.42rem 0.78rem;
            background: rgba(59, 130, 246, 0.12);
            border: 1px solid rgba(59, 130, 246, 0.16);
            color: var(--adm-accent);
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 700;
        }
        .analytics-head-copy {
            max-width: 620px;
        }
        .analytics-head-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
        }
        .analytics-range-form {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .analytics-kpi {
            border: 1px solid rgba(96, 165, 250, 0.14);
            background:
                linear-gradient(160deg, color-mix(in srgb, var(--adm-surface) 96%, #1d4ed8 4%), var(--adm-surface));
            border-radius: 20px;
            min-height: 100%;
            position: relative;
            overflow: hidden;
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.06);
        }
        .analytics-kpi::after {
            content: "";
            position: absolute;
            inset: auto -24px -24px auto;
            width: 90px;
            height: 90px;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.18), transparent 68%);
            pointer-events: none;
        }
        .analytics-kpi-label {
            font-size: 0.76rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--adm-muted);
            font-weight: 700;
        }
        .analytics-kpi-meta {
            margin-top: 0.4rem;
            font-size: 0.8rem;
            color: var(--adm-muted);
        }
        .analytics-kpi .h4 {
            font-weight: 700;
            margin-top: 0.5rem;
        }
        .analytics-chart-card {
            border: 1px solid rgba(96, 165, 250, 0.14);
            background:
                linear-gradient(160deg, color-mix(in srgb, var(--adm-surface) 96%, #1d4ed8 4%), var(--adm-surface));
            border-radius: 22px;
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.06);
        }
        .analytics-panel-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .analytics-panel-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.42rem;
            margin-bottom: 0.45rem;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--adm-accent);
            font-weight: 700;
        }
        .analytics-mini-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            border-radius: 999px;
            padding: 0.42rem 0.72rem;
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--adm-accent);
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.14);
        }
        .analytics-chart-wrap {
            position: relative;
            min-height: 280px;
        }
        .analytics-chart-wrap.sm {
            min-height: 280px;
        }
        .analytics-table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            border-radius: 12px;
            table-layout: fixed;
            width: 100%;
        }
        .analytics-table thead th {
            background: color-mix(in srgb, var(--adm-surface) 90%, #1d4ed8 10%);
            border-bottom: 1px solid rgba(96, 165, 250, 0.16);
            font-size: 0.78rem;
            letter-spacing: 0.04em;
            white-space: nowrap;
        }
        .analytics-table tbody td {
            background: color-mix(in srgb, var(--adm-surface) 97%, #1d4ed8 3%);
            border-top: 1px solid rgba(96, 165, 250, 0.1);
            vertical-align: top;
        }
        .analytics-user-box {
            border: 1px solid rgba(96, 165, 250, 0.18) !important;
            border-radius: 12px !important;
            background: color-mix(in srgb, var(--adm-surface) 96%, #1d4ed8 4%);
        }
        .analytics-creator-cell {
            min-width: 0;
        }
        .analytics-creator-name {
            font-weight: 600;
            color: var(--adm-text);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .analytics-creator-meta {
            font-size: 0.76rem;
            color: var(--adm-muted);
            line-height: 1.2;
            margin-top: 0.18rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .analytics-title-cell {
            min-width: 0;
        }
        .analytics-title-link {
            display: block;
            color: inherit;
            font-weight: 700;
            line-height: 1.35;
            text-decoration: none;
        }
        .analytics-title-link:hover {
            color: var(--adm-accent);
        }
        .analytics-title-meta {
            margin-top: 0.55rem;
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }
        .analytics-detail-btn {
            min-height: 28px;
            padding: 0.26rem 0.68rem;
            border-radius: 999px;
            font-size: 0.74rem;
            line-height: 1;
        }
        .analytics-city-cell,
        .analytics-stats-cell {
            white-space: nowrap;
        }
        .analytics-city-cell {
            font-weight: 600;
            color: var(--adm-text);
        }
        .analytics-stats-cell {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }
        .analytics-stats-value {
            font-weight: 700;
            color: var(--adm-text);
        }
        .analytics-stats-meta {
            margin-top: 0.22rem;
            font-size: 0.76rem;
            color: var(--adm-muted);
            white-space: nowrap;
        }
        .analytics-top-card {
            min-height: 100%;
        }
        .analytics-insight-card {
            border-radius: 22px;
            border: 1px solid rgba(96, 165, 250, 0.14);
            background:
                radial-gradient(circle at top right, rgba(59, 130, 246, 0.1), transparent 34%),
                linear-gradient(160deg, color-mix(in srgb, var(--adm-surface) 96%, #1d4ed8 4%), var(--adm-surface));
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.06);
        }
        .analytics-big-number {
            font-size: clamp(2.3rem, 5vw, 3.2rem);
            font-weight: 800;
            line-height: 1;
            color: var(--adm-text);
        }
        .analytics-progress {
            background: rgba(148, 163, 184, 0.2);
            border-radius: 10px;
            overflow: hidden;
        }
        .analytics-progress .progress-bar {
            background: linear-gradient(90deg, #38bdf8, #3b82f6);
        }
        .analytics-range-select {
            min-width: 128px;
            padding-right: 2.3rem;
            background-position: right 0.75rem center;
            background-size: 14px 10px;
        }
        .analytics-status-meta {
            margin-top: 0.9rem;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.45rem 0.7rem;
        }
        .analytics-status-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            font-size: 0.83rem;
            color: var(--adm-muted);
        }
        .analytics-status-label {
            display: inline-flex;
            align-items: center;
            gap: 0.42rem;
            color: var(--adm-text);
            font-weight: 600;
        }
        .analytics-status-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            display: inline-block;
        }
        .analytics-status-value {
            font-weight: 700;
            color: var(--adm-text);
        }
        [data-theme="dark"] .analytics-head,
        [data-theme="dark"] .analytics-kpi,
        [data-theme="dark"] .analytics-chart-card,
        [data-theme="dark"] .analytics-insight-card {
            border-color: rgba(125, 211, 252, 0.2);
        }
        [data-theme="dark"] .analytics-table thead th {
            background: rgba(30, 41, 59, 0.82);
            color: #cbd5e1;
        }
        [data-theme="dark"] .analytics-table tbody td {
            background: rgba(15, 23, 42, 0.72);
            color: #e2e8f0;
        }
        [data-theme="dark"] .analytics-creator-name {
            color: #e2e8f0;
        }
        [data-theme="dark"] .analytics-creator-meta {
            color: #94a3b8;
        }
        [data-theme="dark"] .analytics-city-cell,
        [data-theme="dark"] .analytics-stats-value {
            color: #e2e8f0;
        }
        [data-theme="dark"] .analytics-stats-meta {
            color: #94a3b8;
        }
        [data-theme="dark"] .analytics-user-box {
            background: rgba(15, 23, 42, 0.7);
            border-color: rgba(125, 211, 252, 0.22) !important;
        }
        @media (max-width: 575.98px) {
            .analytics-head-actions,
            .analytics-range-form,
            .analytics-panel-head {
                flex-direction: column;
                align-items: stretch;
            }
            .analytics-status-meta {
                grid-template-columns: 1fr;
            }
            .analytics-table {
                min-width: 640px;
            }
        }
    </style>

    <div class="card-surface p-4 mb-4 analytics-head">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="analytics-head-kicker">
                    <i class="bi bi-graph-up-arrow"></i>
                    Performance Overview
                </div>
                <h1 class="h3 page-title mb-1">Dashboard Analitik</h1>
                <p class="text-muted mb-0 analytics-head-copy">Pantau performa Eventix, evaluasi tren pendapatan, dan lihat insight operasional dari satu dashboard yang lebih mudah discan.</p>
            </div>
            <div class="analytics-head-actions page-actions">
                <form method="get" class="analytics-range-form">
                    <select name="range" class="form-select analytics-range-select" onchange="this.form.submit()">
                        <option value="7" {{ $dateRange == '7' ? 'selected' : '' }}>7 Hari</option>
                        <option value="30" {{ $dateRange == '30' ? 'selected' : '' }}>30 Hari</option>
                        <option value="90" {{ $dateRange == '90' ? 'selected' : '' }}>90 Hari</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Filter</button>
                </form>
                <a class="btn btn-outline-light" href="{{ route('admin.analytics.export', ['range' => $dateRange]) }}">Export CSV</a>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-lg-2">
            <div class="card-surface p-3 analytics-kpi">
                <div class="analytics-kpi-label">Total Pendapatan</div>
                <div class="h4 mb-0">Rp {{ number_format($metrics['total_revenue'], 0, ',', '.') }}</div>
                <div class="analytics-kpi-meta">Pendapatan kumulatif periode aktif</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="card-surface p-3 analytics-kpi">
                <div class="analytics-kpi-label">Total Pemesanan</div>
                <div class="h4 mb-0">{{ number_format($metrics['total_bookings']) }}</div>
                <div class="analytics-kpi-meta">Seluruh order yang tercatat</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="card-surface p-3 analytics-kpi">
                <div class="analytics-kpi-label">Total Tiket</div>
                <div class="h4 mb-0">{{ number_format($metrics['total_tickets']) }}</div>
                <div class="analytics-kpi-meta">Tiket digital berhasil dibuat</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="card-surface p-3 analytics-kpi">
                <div class="analytics-kpi-label">Rata-rata Nilai</div>
                <div class="h4 mb-0">Rp {{ number_format($metrics['avg_order_value'], 0, ',', '.') }}</div>
                <div class="analytics-kpi-meta">Rerata transaksi per booking</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="card-surface p-3 analytics-kpi">
                <div class="analytics-kpi-label">Rasio Konversi</div>
                <div class="h4 mb-0">{{ number_format($metrics['conversion_rate'], 1) }}%</div>
                <div class="analytics-kpi-meta">Perbandingan kunjungan ke order</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="card-surface p-3 analytics-kpi">
                <div class="analytics-kpi-label">Event Aktif</div>
                <div class="h4 mb-0">{{ $metrics['active_events'] }}</div>
                <div class="analytics-kpi-meta">Event yang sedang tayang</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-surface p-3 analytics-kpi">
                <div class="analytics-kpi-label">Revenue Platform</div>
                <div class="h4 mb-0">Rp {{ number_format($metrics['platform_revenue'], 0, ',', '.') }}</div>
                <div class="analytics-kpi-meta">Gabungan service fee user dan komisi vendor pada booking paid.</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-surface p-3 analytics-kpi">
                <div class="analytics-kpi-label">Payout Vendor</div>
                <div class="h4 mb-0">Rp {{ number_format($metrics['vendor_payout'], 0, ',', '.') }}</div>
                <div class="analytics-kpi-meta">Total nilai bersih yang menjadi hak vendor pada periode terpilih.</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-surface p-3 analytics-kpi">
                <div class="analytics-kpi-label">Gross Sales Tiket</div>
                <div class="h4 mb-0">Rp {{ number_format($metrics['gross_ticket_sales'], 0, ',', '.') }}</div>
                <div class="analytics-kpi-meta">Nilai subtotal tiket sebelum fee platform dan payout dipisahkan.</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Grafik Pendapatan -->
        <div class="col-lg-8">
            <div class="card-surface p-4 analytics-chart-card">
                <div class="analytics-panel-head">
                    <div>
                        <div class="analytics-panel-kicker">
                            <i class="bi bi-activity"></i>
                            Revenue Trend
                        </div>
                        <h2 class="h5 page-title mb-0">Tren Pendapatan</h2>
                    </div>
                    <div class="analytics-mini-badge">
                        <i class="bi bi-calendar-range"></i>
                        {{ $dateRange }} hari
                    </div>
                </div>
                <div class="analytics-chart-wrap">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Status Pemesanan -->
        <div class="col-lg-4">
            <div class="card-surface p-4 analytics-chart-card">
                <div class="analytics-panel-head">
                    <div>
                        <div class="analytics-panel-kicker">
                            <i class="bi bi-pie-chart"></i>
                            Booking Health
                        </div>
                        <h2 class="h5 page-title mb-0">Status Pemesanan</h2>
                    </div>
                </div>
                <div class="analytics-chart-wrap sm">
                    <canvas id="bookingStatusChart"></canvas>
                </div>
                @php
                    $statusTotal = max(1, (int) $bookingTrends['pending'] + (int) $bookingTrends['paid'] + (int) $bookingTrends['cancelled'] + (int) $bookingTrends['refunded']);
                    $statusItems = [
                        ['label' => 'Menunggu', 'count' => (int) $bookingTrends['pending'], 'color' => '#f59e0b'],
                        ['label' => 'Lunas', 'count' => (int) $bookingTrends['paid'], 'color' => '#10b981'],
                        ['label' => 'Dibatalkan', 'count' => (int) $bookingTrends['cancelled'], 'color' => '#ef4444'],
                        ['label' => 'Dikembalikan', 'count' => (int) $bookingTrends['refunded'], 'color' => '#64748b'],
                    ];
                @endphp
                <div class="analytics-status-meta" aria-label="Keterangan status pemesanan">
                    @foreach($statusItems as $item)
                        <div class="analytics-status-item">
                            <span class="analytics-status-label">
                                <span class="analytics-status-dot" style="background: {{ $item['color'] }}"></span>
                                {{ $item['label'] }}
                            </span>
                            <span class="analytics-status-value">
                                {{ number_format($item['count']) }} ({{ number_format(($item['count'] / $statusTotal) * 100, 1) }}%)
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Event Teratas -->
        <div class="col-lg-6">
            <div class="card-surface p-4 analytics-top-card">
                <h2 class="h5 page-title mb-3">Event Teratas Berdasarkan Pendapatan</h2>
                <div class="table-responsive">
                    <table class="table table-sm analytics-table">
                        <colgroup>
                            <col style="width: 46%;">
                            <col style="width: 29%;">
                            <col style="width: 25%;">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Event</th>
                                <th>Pembuat</th>
                                <th class="analytics-stats-cell">Ringkasan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topEvents as $event)
                                @php
                                    $creatorLabel = (string) ($event->creator_label ?? 'Tidak tercatat');
                                    preg_match('/^(.*?)\s*<([^>]+)>$/', $creatorLabel, $creatorParts);
                                    $creatorName = trim($creatorParts[1] ?? $creatorLabel);
                                    $creatorEmail = trim($creatorParts[2] ?? '');
                                @endphp
                                <tr>
                                    <td class="analytics-title-cell">
                                        <a class="analytics-title-link" href="{{ route('admin.events.show', $event->id) }}" title="{{ $event->judul }}">
                                            {{ $event->judul }}
                                        </a>
                                        <div class="analytics-title-meta">
                                            <a class="btn btn-sm btn-outline-light analytics-detail-btn" href="{{ route('admin.events.show', $event->id) }}">Detail</a>
                                        </div>
                                    </td>
                                    <td class="analytics-creator-cell">
                                        <div class="analytics-creator-name" title="{{ $creatorName }}">{{ $creatorName }}</div>
                                        @if ($creatorEmail !== '')
                                            <div class="analytics-creator-meta" title="{{ $creatorEmail }}">{{ $creatorEmail }}</div>
                                        @endif
                                    </td>
                                    <td class="analytics-stats-cell">
                                        <div class="analytics-stats-value">Rp {{ number_format($event->total_revenue, 0, ',', '.') }}</div>
                                        <div class="analytics-stats-meta">{{ $event->booking_count }} pemesanan</div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Venue Teratas -->
        <div class="col-lg-6">
            <div class="card-surface p-4 analytics-top-card">
                <h2 class="h5 page-title mb-3">Venue Teratas Berdasarkan Pendapatan</h2>
                <div class="table-responsive">
                    <table class="table table-sm analytics-table">
                        <colgroup>
                            <col style="width: 36%;">
                            <col style="width: 18%;">
                            <col style="width: 24%;">
                            <col style="width: 22%;">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Venue</th>
                                <th>Kota</th>
                                <th>Pembuat</th>
                                <th class="analytics-stats-cell">Ringkasan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topVenues as $venue)
                                @php
                                    $creatorLabel = (string) ($venue->creator_label ?? 'Tidak tercatat');
                                    preg_match('/^(.*?)\s*<([^>]+)>$/', $creatorLabel, $creatorParts);
                                    $creatorName = trim($creatorParts[1] ?? $creatorLabel);
                                    $creatorEmail = trim($creatorParts[2] ?? '');
                                @endphp
                                <tr>
                                    <td class="analytics-title-cell">
                                        <a class="analytics-title-link" href="{{ route('admin.venues.index', ['q' => $venue->nama]) }}" title="{{ $venue->nama }}">
                                            {{ $venue->nama }}
                                        </a>
                                        <div class="analytics-title-meta">
                                            <a class="btn btn-sm btn-outline-light analytics-detail-btn" href="{{ route('admin.venues.index', ['q' => $venue->nama]) }}">Detail</a>
                                        </div>
                                    </td>
                                    <td class="analytics-city-cell">{{ $venue->kota }}</td>
                                    <td class="analytics-creator-cell">
                                        <div class="analytics-creator-name" title="{{ $creatorName }}">{{ $creatorName }}</div>
                                        @if ($creatorEmail !== '')
                                            <div class="analytics-creator-meta" title="{{ $creatorEmail }}">{{ $creatorEmail }}</div>
                                        @endif
                                    </td>
                                    <td class="analytics-stats-cell">
                                        <div class="analytics-stats-value">Rp {{ number_format($venue->total_revenue, 0, ',', '.') }}</div>
                                        <div class="analytics-stats-meta">{{ $venue->booking_count }} pemesanan</div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card-surface p-4 analytics-top-card">
                <div class="analytics-panel-head">
                    <div>
                        <div class="analytics-panel-kicker">
                            <i class="bi bi-person-badge"></i>
                            Vendor Revenue
                        </div>
                        <h2 class="h5 page-title mb-0">Performa Vendor</h2>
                    </div>
                    <div class="analytics-mini-badge">
                        <i class="bi bi-cash-stack"></i>
                        Gross vs payout
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm analytics-table">
                        <colgroup>
                            <col style="width: 24%;">
                            <col style="width: 10%;">
                            <col style="width: 10%;">
                            <col style="width: 14%;">
                            <col style="width: 12%;">
                            <col style="width: 12%;">
                            <col style="width: 18%;">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Vendor</th>
                                <th class="analytics-stats-cell">Event</th>
                                <th class="analytics-stats-cell">Booking</th>
                                <th class="analytics-stats-cell">Gross Sales</th>
                                <th class="analytics-stats-cell">Service Fee</th>
                                <th class="analytics-stats-cell">Komisi</th>
                                <th class="analytics-stats-cell">Payout Vendor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vendorPerformance as $vendor)
                                <tr>
                                    <td class="analytics-creator-cell">
                                        <div class="analytics-creator-name" title="{{ $vendor->name }}">{{ $vendor->name }}</div>
                                        @if (!empty($vendor->email))
                                            <div class="analytics-creator-meta" title="{{ $vendor->email }}">{{ $vendor->email }}</div>
                                        @endif
                                        <div class="analytics-creator-meta">Revenue platform: Rp {{ number_format($vendor->platform_revenue_total, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="analytics-stats-cell">
                                        <div class="analytics-stats-value">{{ number_format($vendor->event_count) }}</div>
                                    </td>
                                    <td class="analytics-stats-cell">
                                        <div class="analytics-stats-value">{{ number_format($vendor->booking_count) }}</div>
                                    </td>
                                    <td class="analytics-stats-cell">
                                        <div class="analytics-stats-value">Rp {{ number_format($vendor->gross_sales, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="analytics-stats-cell">
                                        <div class="analytics-stats-value">Rp {{ number_format($vendor->service_fee_total, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="analytics-stats-cell">
                                        <div class="analytics-stats-value">Rp {{ number_format($vendor->platform_fee_total, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="analytics-stats-cell">
                                        <div class="analytics-stats-value">Rp {{ number_format($vendor->vendor_payout_total, 0, ',', '.') }}</div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada data vendor untuk periode ini</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Statistik Pengguna -->
        <div class="col-lg-6">
            <div class="card-surface p-4 analytics-insight-card">
                <div class="analytics-panel-head">
                    <div>
                        <div class="analytics-panel-kicker">
                            <i class="bi bi-people"></i>
                            Audience Insights
                        </div>
                        <h2 class="h5 page-title mb-0">Statistik Pengguna</h2>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="border rounded p-3 text-center analytics-user-box">
                            <div class="h3 mb-1">{{ $userStats['new_users'] }}</div>
                            <div class="text-muted small">Pengguna Baru</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3 text-center analytics-user-box">
                            <div class="h3 mb-1">{{ $userStats['active_users'] }}</div>
                            <div class="text-muted small">Pengguna Aktif</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3 text-center analytics-user-box">
                            <div class="h3 mb-1">{{ $userStats['repeat_customers'] }}</div>
                            <div class="text-muted small">Pelanggan Berulang</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3 text-center analytics-user-box">
                            <div class="h3 mb-1">{{ $userStats['total_users'] }}</div>
                            <div class="text-muted small">Total Pengguna</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Keterisian Kursi -->
        <div class="col-lg-6">
            <div class="card-surface p-4 analytics-insight-card">
                <div class="analytics-panel-head">
                    <div>
                        <div class="analytics-panel-kicker">
                            <i class="bi bi-bar-chart-steps"></i>
                            Capacity Snapshot
                        </div>
                        <h2 class="h5 page-title mb-0">Keterisian Kursi</h2>
                    </div>
                </div>
                <div class="text-center mb-3">
                    <div class="analytics-big-number">{{ $occupancyRates['overall_rate'] }}%</div>
                    <div class="text-muted">Persentase Keterisian Keseluruhan</div>
                </div>
                <div class="progress mb-3 analytics-progress" style="height: 30px;">
                    <div class="progress-bar" role="progressbar" 
                         style="width: {{ $occupancyRates['overall_rate'] }}%"
                         aria-valuenow="{{ $occupancyRates['overall_rate'] }}" 
                         aria-valuemin="0" aria-valuemax="100">
                    </div>
                </div>
                <div class="d-flex justify-content-between text-muted small">
                    <span>{{ number_format($occupancyRates['total_booked']) }} terisi</span>
                    <span>{{ number_format($occupancyRates['total_capacity']) }} kapasitas</span>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (() => {
        const revenueCtx = document.getElementById('revenueChart')?.getContext('2d');
        const statusCtx = document.getElementById('bookingStatusChart')?.getContext('2d');
        let revenueChart;
        let statusChart;
        let lastTheme = document.documentElement.getAttribute('data-theme') || 'light';

        const getThemeTokens = () => {
            const css = getComputedStyle(document.documentElement);
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';

            return {
                isDark,
                textColor: (css.getPropertyValue('--adm-text') || '#0f172a').trim(),
                mutedColor: (css.getPropertyValue('--adm-muted') || '#64748b').trim(),
                gridColor: isDark ? 'rgba(148,163,184,0.18)' : 'rgba(15,23,42,0.12)',
                chartBorder: isDark ? '#0f172a' : '#ffffff',
            };
        };

        const buildRevenueChart = () => {
            if (!revenueCtx) return;
            const { textColor, mutedColor, gridColor } = getThemeTokens();

            Chart.defaults.color = textColor;
            Chart.defaults.borderColor = gridColor;

            revenueChart?.destroy();
            revenueChart = new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: @json($revenueData['labels']),
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: @json($revenueData['data']),
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: textColor
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: mutedColor },
                            grid: { color: gridColor }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: mutedColor,
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString();
                                }
                            },
                            grid: { color: gridColor },
                        },
                    }
                }
            });
        };

        const buildStatusChart = () => {
            if (!statusCtx) return;
            const { textColor, chartBorder } = getThemeTokens();

            statusChart?.destroy();
            statusChart = new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Menunggu', 'Lunas', 'Dibatalkan', 'Dikembalikan'],
                    datasets: [{
                        data: [
                            {{ $bookingTrends['pending'] }},
                            {{ $bookingTrends['paid'] }},
                            {{ $bookingTrends['cancelled'] }},
                            {{ $bookingTrends['refunded'] }}
                        ],
                        backgroundColor: ['#f59e0b', '#10b981', '#ef4444', '#64748b'],
                        borderColor: chartBorder,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: textColor
                            }
                        }
                    }
                }
            });
        };

        const renderCharts = () => {
            buildRevenueChart();
            buildStatusChart();
        };

        renderCharts();

        const themeObserver = new MutationObserver(() => {
            const nextTheme = document.documentElement.getAttribute('data-theme') || 'light';
            if (nextTheme === lastTheme) return;
            lastTheme = nextTheme;
            renderCharts();
        });

        themeObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['data-theme']
        });
    })();
</script>
@endpush
