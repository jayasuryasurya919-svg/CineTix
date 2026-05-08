@extends('admin.layouts.app')

@section('content')
    <div class="card-surface p-4 mb-4 dashboard-hero">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="small text-muted mb-1">Welcome back</div>
                <h1 class="h3 page-title mb-0">Dashboard Admin Eventix</h1>
            </div>
            <div class="d-flex gap-2">
                <a class="btn btn-primary" href="{{ route('admin.events.create') }}">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Event
                </a>
                <a class="btn btn-outline-primary" href="{{ route('admin.reports.index') }}">
                    <i class="bi bi-file-earmark-text me-2"></i>Laporan
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card-surface p-3 stat-tile h-100">
                <div class="small text-uppercase text-muted mb-1">Event Aktif</div>
                <div class="h4 mb-0">{{ number_format($stats['events']) }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-surface p-3 stat-tile h-100">
                <div class="small text-uppercase text-muted mb-1">Studio</div>
                <div class="h4 mb-0">{{ number_format($stats['studios']) }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-surface p-3 stat-tile h-100">
                <div class="small text-uppercase text-muted mb-1">Sesi Mendatang</div>
                <div class="h4 mb-0">{{ number_format($stats['jadwals']) }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-surface p-3 stat-tile h-100">
                <div class="small text-uppercase text-muted mb-1">Pesanan</div>
                <div class="h4 mb-0">{{ number_format($stats['pemesanans']) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-surface p-3 stat-tile h-100 finance-tile finance-tile--platform">
                <div class="small text-uppercase text-muted mb-1">Revenue Platform</div>
                <div class="h4 mb-1">Rp {{ number_format($stats['platformRevenue'], 0, ',', '.') }}</div>
                <div class="finance-meta">Akumulasi service fee dan komisi vendor dari semua pesanan paid.</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-surface p-3 stat-tile h-100 finance-tile finance-tile--vendor">
                <div class="small text-uppercase text-muted mb-1">Payout Vendor</div>
                <div class="h4 mb-1">Rp {{ number_format($stats['vendorPayout'], 0, ',', '.') }}</div>
                <div class="finance-meta">Total hak vendor dari penjualan tiket bersih setelah potongan komisi.</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-surface p-3 stat-tile h-100 finance-tile finance-tile--gross">
                <div class="small text-uppercase text-muted mb-1">Gross Sales Tiket</div>
                <div class="h4 mb-1">Rp {{ number_format($stats['grossSales'], 0, ',', '.') }}</div>
                <div class="finance-meta">Nilai subtotal tiket sebelum voucher dan fee platform dipisahkan.</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card-surface p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Upcoming Events</h2>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
                </div>
                @if ($upcomingEvents->isEmpty())
                    <div class="empty-note">
                        Belum ada event dengan sesi mendatang. Tambahkan jadwal baru untuk mulai monitoring dari dashboard.
                    </div>
                @else
                    <div class="row g-3">
                        @foreach ($upcomingEvents as $event)
                            <div class="col-md-6 col-lg-4">
                                <a href="{{ $event['route'] }}" class="event-mini d-block text-decoration-none" style="--event-bg: {{ $event['bg'] }};">
                                    <span class="badge event-tag">{{ $event['tag'] }}</span>
                                    <div class="event-title">{{ $event['title'] }}</div>
                                    <div class="event-meta">{{ $event['venue'] }} • {{ $event['date_range'] ?: 'Jadwal segera hadir' }}</div>
                                    <div class="event-week">
                                        @foreach ($event['dates'] as $date)
                                            <span class="event-day {{ !empty($date['is_today']) ? 'event-day--today' : '' }}">
                                                {{ $date['label'] }} {{ $date['date'] }}
                                            </span>
                                        @endforeach
                                    </div>
                                    <div class="event-times">
                                        @foreach ($event['times'] as $time)
                                            <span class="event-time">{{ $time }}</span>
                                        @endforeach
                                    </div>
                                    <div class="event-stats">
                                        <span>{{ $event['session_count'] }} sesi</span>
                                        <span>{{ $event['booked_count'] }} booking</span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="card-surface p-4">
                <h2 class="h5 mb-3">Fokus Hari Ini</h2>
                <div class="row g-3">
                    @foreach ($focusCards as $card)
                        <div class="col-md-6">
                            <div class="today-card">
                                <div class="today-date">{{ $card['label'] }}</div>
                                <div class="today-title">{{ $card['title'] }}</div>
                                <div class="today-meta">{{ $card['meta'] }}</div>
                                <a href="{{ $card['action_url'] }}" class="btn btn-sm {{ $card['button_class'] }} mt-3">{{ $card['action_label'] }}</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card-surface p-4 request-panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Quick Actions</h2>
                    <a href="{{ route('admin.notifications.create') }}" class="small text-decoration-none">Kirim email</a>
                </div>

                @foreach ($actionCards as $card)
                    <div class="request-item {{ $loop->last ? 'mb-0' : '' }}">
                        <div class="request-title">{{ $card['title'] }}</div>
                        <div class="request-text">{{ $card['text'] }}</div>
                        <a href="{{ $card['route'] }}" class="btn btn-sm btn-primary w-100 mt-2">{{ $card['action'] }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <style>
        .dashboard-hero {
            background:
                radial-gradient(circle at 100% 0%, rgba(59, 130, 246, 0.12), transparent 40%),
                radial-gradient(circle at 0% 100%, rgba(14, 165, 233, 0.08), transparent 44%),
                linear-gradient(150deg, color-mix(in srgb, var(--adm-surface) 98%, #1d4ed8 2%), var(--adm-surface));
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 24px;
        }
        .stat-tile {
            border: 1px solid rgba(148, 163, 184, 0.16);
            background:
                radial-gradient(circle at 100% 0%, rgba(59, 130, 246, 0.08), transparent 38%),
                linear-gradient(155deg, color-mix(in srgb, var(--adm-surface) 98%, #1d4ed8 2%), var(--adm-surface));
            border-radius: 20px;
        }
        .stat-tile .h4 {
            color: var(--adm-text);
            font-weight: 700;
        }
        .empty-note {
            border: 1px dashed var(--adm-border);
            border-radius: 14px;
            padding: 1rem 1.1rem;
            color: var(--adm-muted);
            background: color-mix(in srgb, var(--adm-surface) 97%, #1d4ed8 3%);
        }
        .finance-tile {
            position: relative;
            overflow: hidden;
        }
        .finance-tile::after {
            content: "";
            position: absolute;
            width: 120px;
            height: 120px;
            right: -28px;
            bottom: -44px;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(255,255,255,0.16), transparent 68%);
            pointer-events: none;
        }
        .finance-tile--platform {
            background:
                radial-gradient(circle at top right, rgba(16, 185, 129, 0.12), transparent 42%),
                linear-gradient(160deg, color-mix(in srgb, var(--adm-surface) 98%, #059669 2%), var(--adm-surface));
        }
        .finance-tile--vendor {
            background:
                radial-gradient(circle at top right, rgba(59, 130, 246, 0.12), transparent 42%),
                linear-gradient(160deg, color-mix(in srgb, var(--adm-surface) 98%, #2563eb 2%), var(--adm-surface));
        }
        .finance-tile--gross {
            background:
                radial-gradient(circle at top right, rgba(245, 158, 11, 0.12), transparent 42%),
                linear-gradient(160deg, color-mix(in srgb, var(--adm-surface) 98%, #d97706 2%), var(--adm-surface));
        }
        .finance-meta {
            color: var(--adm-muted);
            font-size: 0.84rem;
            line-height: 1.45;
            max-width: 34ch;
        }
        .event-mini {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 20px;
            min-height: 178px;
            padding: 1rem;
            background: var(--event-bg, linear-gradient(155deg, color-mix(in srgb, var(--adm-surface) 98%, #1d4ed8 2%), var(--adm-surface)));
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }
        .event-tag {
            background: rgba(255, 184, 76, 0.95);
            color: #2f2200;
            border-radius: 999px;
            font-size: 0.7rem;
            padding: 0.28rem 0.6rem;
        }
        .event-title {
            margin-top: 1rem;
            color: var(--adm-text);
            font-weight: 700;
            font-size: 1.02rem;
        }
        .event-meta {
            color: var(--adm-muted);
            font-size: 0.84rem;
            line-height: 1.45;
        }
        .event-week {
            display: flex;
            flex-wrap: wrap;
            gap: 0.35rem;
            margin-top: 0.6rem;
        }
        .event-day {
            border-radius: 999px;
            padding: 0.2rem 0.4rem;
            border: 1px solid var(--adm-border);
            background: rgba(59, 130, 246, 0.08);
            color: var(--adm-muted);
            font-size: 0.68rem;
            white-space: nowrap;
        }
        .event-day--today {
            background: rgba(59, 130, 246, 0.2);
            color: var(--adm-text);
            border-color: rgba(59, 130, 246, 0.45);
            font-weight: 600;
        }
        .event-times {
            margin-top: 0.55rem;
            display: flex;
            gap: 0.35rem;
            overflow-x: auto;
            padding-bottom: 0.15rem;
            scroll-snap-type: x mandatory;
        }
        .event-time {
            border-radius: 8px;
            padding: 0.2rem 0.4rem;
            border: 1px dashed rgba(124, 107, 255, 0.45);
            color: var(--adm-text);
            font-size: 0.68rem;
            background: rgba(124, 107, 255, 0.1);
            white-space: nowrap;
            scroll-snap-align: start;
        }
        .event-stats {
            margin-top: auto;
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            padding-top: 0.85rem;
        }
        .event-stats span {
            border-radius: 999px;
            padding: 0.22rem 0.55rem;
            border: 1px solid rgba(124, 107, 255, 0.32);
            background: rgba(124, 107, 255, 0.08);
            color: var(--adm-muted);
            font-size: 0.72rem;
        }
        .today-card {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 20px;
            padding: 1rem;
            min-height: 180px;
            background:
                radial-gradient(circle at 100% 0%, rgba(78, 163, 255, 0.08), transparent 45%),
                linear-gradient(160deg, color-mix(in srgb, var(--adm-surface) 98%, #1d4ed8 2%), var(--adm-surface));
        }
        .today-date {
            color: var(--adm-muted);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.5rem;
        }
        .today-title {
            color: var(--adm-text);
            font-weight: 700;
            font-size: 1.08rem;
            margin-bottom: 0.35rem;
        }
        .today-meta {
            color: var(--adm-muted);
            font-size: 0.88rem;
        }
        .request-panel {
            height: 100%;
        }
        .request-item {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 18px;
            padding: 0.9rem;
            margin-bottom: 0.75rem;
            background:
                radial-gradient(circle at 100% 0%, rgba(59, 130, 246, 0.08), transparent 40%),
                linear-gradient(150deg, color-mix(in srgb, var(--adm-surface) 99%, #1d4ed8 1%), var(--adm-surface));
        }
        .request-title {
            color: var(--adm-text);
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        .request-text {
            color: var(--adm-muted);
            font-size: 0.84rem;
        }
        [data-theme="light"] .event-mini {
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.99), rgba(255, 255, 255, 0.96)) !important;
            border-color: rgba(148, 163, 184, 0.22);
            box-shadow: 0 12px 28px rgba(148, 163, 184, 0.12);
        }
        [data-theme="light"] .event-mini .event-title {
            color: #0f172a !important;
        }
        [data-theme="light"] .event-mini .event-meta {
            color: #475569 !important;
        }
        [data-theme="light"] .event-mini .event-day {
            color: #334155 !important;
            border-color: rgba(148, 163, 184, 0.26);
            background: rgba(255, 255, 255, 0.98);
        }
        [data-theme="light"] .event-mini .event-day--today {
            color: #1d4ed8 !important;
            border-color: rgba(96, 165, 250, 0.36);
            background: rgba(239, 246, 255, 0.98);
        }
        [data-theme="light"] .event-mini .event-time {
            color: #475569 !important;
            border-color: rgba(148, 163, 184, 0.24);
            background: rgba(255, 255, 255, 0.98);
        }
        [data-theme="light"] .event-mini .event-stats span {
            color: #334155 !important;
            border-color: rgba(148, 163, 184, 0.24);
            background: rgba(255, 255, 255, 0.98);
        }
        [data-theme="dark"] .dashboard-hero,
        [data-theme="dark"] .stat-tile,
        [data-theme="dark"] .event-mini,
        [data-theme="dark"] .today-card,
        [data-theme="dark"] .request-item,
        [data-theme="dark"] .empty-note {
            background:
                radial-gradient(circle at 85% 18%, rgba(124, 107, 255, 0.2), transparent 42%),
                linear-gradient(155deg, rgba(11, 18, 36, 0.94), rgba(8, 14, 30, 0.95));
        }
        [data-theme="dark"] .event-meta,
        [data-theme="dark"] .today-date,
        [data-theme="dark"] .today-meta,
        [data-theme="dark"] .request-text,
        [data-theme="dark"] .event-stats span,
        [data-theme="dark"] .empty-note,
        [data-theme="dark"] .finance-meta {
            color: #9cadcf;
        }
        [data-theme="dark"] .event-title,
        [data-theme="dark"] .today-title,
        [data-theme="dark"] .request-title,
        [data-theme="dark"] .stat-tile .h4 {
            color: #edf2ff;
        }
        @media (max-width: 767.98px) {
            .event-mini {
                min-height: 0;
                padding: 0.9rem;
            }
            .today-card {
                min-height: auto;
                padding: 0.95rem;
            }
            .dashboard-hero {
                padding: 1rem !important;
            }
            .dashboard-hero .d-flex.flex-wrap {
                flex-direction: column;
                align-items: flex-start !important;
            }
            .dashboard-hero .d-flex.gap-2 {
                width: 100%;
                flex-direction: column;
            }
            .dashboard-hero .btn,
            .request-item .btn {
                width: 100%;
            }
            .stat-tile {
                padding: 0.95rem !important;
            }
            .stat-tile .h4 {
                font-size: 1.15rem;
            }
        }
        @media (max-width: 575.98px) {
            .dashboard-hero .d-flex.flex-wrap {
                width: 100%;
            }
            .dashboard-hero .btn {
                min-height: 44px;
            }
            .event-mini,
            .today-card,
            .request-item {
                padding: 0.85rem;
            }
        }
    </style>
@endsection
