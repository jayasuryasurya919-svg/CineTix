﻿@extends('user.layouts.app')

@section('content')
    <style>
        .hero {
            background:
                radial-gradient(circle at 84% 14%, rgba(56, 189, 248, 0.08), transparent 34%),
                linear-gradient(140deg, rgba(7, 14, 28, 0.96), rgba(11, 22, 42, 0.92));
            border-color: rgba(148, 163, 184, 0.14);
            border: 1px solid rgba(148, 163, 184, 0.14);
            border-radius: 30px;
            padding: 2.3rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 28px 52px rgba(2, 6, 23, 0.26);
        }
        .hero::after {
            content: "";
            position: absolute;
            inset: -30% -10% auto auto;
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.25), transparent 60%);
            pointer-events: none;
        }
        [data-theme="light"] .hero {
            background:
                radial-gradient(circle at 80% 12%, rgba(56, 189, 248, 0.12), transparent 35%),
                linear-gradient(135deg, #ffffff 0%, #f7fafe 58%, #eef5ff 100%);
            border-color: rgba(148, 163, 184, 0.18);
        }
        .hero .pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(148, 163, 184, 0.2);
            color: #dbeafe;
            font-weight: 600;
            font-size: 0.78rem;
        }
        [data-theme="light"] .hero .pill {
            color: #1e3a8a;
            background: rgba(59, 130, 246, 0.12);
        }
        .hero .btn-outline-light {
            border-color: rgba(148, 163, 184, 0.4);
            color: #e2e8f0;
            background: rgba(15, 23, 42, 0.35);
        }
        [data-theme="light"] .hero .btn-outline-light {
            color: #1e293b;
            background: rgba(255, 255, 255, 0.6);
        }
        .hero-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.9rem;
            margin-top: 1.2rem;
        }
        .hero-summary-card {
            border-radius: 20px;
            padding: 0.95rem 1rem;
            border: 1px solid rgba(148, 163, 184, 0.14);
            background: rgba(12, 23, 44, 0.44);
        }
        [data-theme="light"] .hero-summary-card {
            background: rgba(255, 255, 255, 0.84);
            border-color: rgba(148, 163, 184, 0.16);
        }
        .hero-summary-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #93c5fd;
            font-weight: 700;
        }
        [data-theme="light"] .hero-summary-label {
            color: #2563eb;
        }
        .hero-summary-value {
            margin-top: 0.35rem;
            font-size: 1rem;
            font-weight: 800;
            color: #f8fafc;
        }
        [data-theme="light"] .hero-summary-value {
            color: #0f172a;
        }
        .account-card {
            border-radius: 24px;
            border: 1px solid rgba(148, 163, 184, 0.14);
            background:
                radial-gradient(circle at top right, rgba(59, 130, 246, 0.08), transparent 34%),
                color-mix(in srgb, var(--ct-surface) 98%, #1d4ed8 2%);
            box-shadow: 0 18px 34px rgba(15, 23, 42, 0.08);
        }
        .account-card-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
        }
        .account-card-kicker {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--ct-primary);
            font-weight: 700;
            margin-bottom: 0.35rem;
        }
        .account-card-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-top: 0.9rem;
        }
        .account-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            border-radius: 999px;
            padding: 0.38rem 0.78rem;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            border: 1px solid rgba(16, 185, 129, 0.28);
            background: rgba(16, 185, 129, 0.16);
            color: #047857;
            box-shadow: 0 8px 18px rgba(16, 185, 129, 0.12);
        }
        .account-status-badge i {
            color: inherit;
        }
        [data-theme="dark"] .account-status-badge {
            color: #d1fae5;
            background: rgba(16, 185, 129, 0.22);
            border-color: rgba(110, 231, 183, 0.32);
            box-shadow: 0 10px 22px rgba(5, 150, 105, 0.2);
        }
        .account-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.35rem 0.68rem;
            border-radius: 999px;
            font-size: 0.74rem;
            color: var(--ct-muted);
            border: 1px solid rgba(96, 165, 250, 0.18);
            background: color-mix(in srgb, var(--ct-surface-2) 95%, #1d4ed8 5%);
        }
        .dashboard-kpi {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 18px;
            padding: 1rem;
            background:
                radial-gradient(circle at 100% 0, rgba(59, 130, 246, 0.08), transparent 48%),
                color-mix(in srgb, var(--ct-surface-2) 94%, #1d4ed8 6%);
            text-align: center;
            transition: all 0.25s ease;
        }
        .dashboard-kpi:hover {
            border-color: #7dd3fc;
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(37, 99, 235, 0.1);
        }
        .dashboard-kpi .value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #60a5fa;
        }
        [data-theme="light"] .dashboard-kpi .value {
            color: #1d4ed8;
        }
        .dashboard-kpi .label {
            font-size: 0.75rem;
            color: color-mix(in srgb, var(--ct-muted) 84%, #cbd5e1 16%);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .event-card {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 24px;
            background:
                linear-gradient(165deg, color-mix(in srgb, var(--ct-surface-2) 95%, #1d4ed8 5%), var(--ct-surface-2));
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
        }
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 34px rgba(15, 23, 42, 0.1);
            border-color: rgba(148, 163, 184, 0.24);
        }
        .event-card .poster-wrapper {
            position: relative;
            height: 200px;
            overflow: hidden;
        }
        .event-card .poster-wrapper::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 35%, rgba(2, 6, 23, 0.78) 100%);
            pointer-events: none;
        }
        .event-card .poster-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .event-card-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 2;
            border-radius: 999px;
            padding: 0.25rem 0.65rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            background: rgba(251, 191, 36, 0.92);
            color: #1f2937;
        }
        .event-card-go {
            position: absolute;
            right: 12px;
            bottom: 12px;
            z-index: 2;
            width: 46px;
            height: 46px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(241, 245, 249, 0.95));
            color: #2563eb !important;
            font-size: 1.05rem;
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 14px 26px rgba(15, 23, 42, 0.24);
            text-decoration: none;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: transform 0.2s ease, box-shadow 0.2s ease, color 0.2s ease, background 0.2s ease;
        }
        .event-card-go i {
            color: #2563eb !important;
            font-weight: 700;
            text-shadow: none;
        }
        .event-card-go:hover {
            transform: translateY(-2px) scale(1.03);
            color: #1d4ed8 !important;
            background: linear-gradient(135deg, #ffffff, #dbeafe);
            box-shadow: 0 18px 30px rgba(37, 99, 235, 0.24);
        }
        .event-card-go:hover i {
            color: #1d4ed8 !important;
        }
        [data-theme="dark"] .event-card-go {
            background: linear-gradient(135deg, #ffffff, #dbeafe);
            color: #2563eb !important;
            border-color: rgba(255, 255, 255, 0.88);
            box-shadow: 0 18px 30px rgba(0, 0, 0, 0.36);
        }
        [data-theme="dark"] .event-card-go i {
            color: #2563eb !important;
        }
        [data-theme="dark"] .event-card-go:hover {
            color: #1d4ed8 !important;
            background: linear-gradient(135deg, #ffffff, #bfdbfe);
        }
        [data-theme="dark"] .event-card-go:hover i {
            color: #1d4ed8 !important;
        }
        .event-card:hover .poster-wrapper img {
            transform: scale(1.05);
        }
        .event-card .content {
            padding: 1.25rem;
        }
        .event-card .title {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }
        .event-card .meta {
            font-size: 0.875rem;
            color: var(--ct-muted);
            margin-bottom: 0.25rem;
        }
        .event-card .meta i {
            color: #60a5fa;
        }
        .event-card .actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        .session-card {
            border: 1px solid rgba(96, 165, 250, 0.16);
            border-radius: 12px;
            padding: 1rem;
            background:
                linear-gradient(160deg, color-mix(in srgb, var(--ct-surface-2) 94%, #1d4ed8 6%), var(--ct-surface-2));
            margin-bottom: 0.75rem;
            transition: all 0.2s ease;
        }
        .session-card:hover {
            border-color: #60a5fa;
            background: color-mix(in srgb, var(--ct-surface-2) 90%, #2563eb 10%);
        }
        .session-card:last-child {
            margin-bottom: 0;
        }
        .session-card .event-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        .session-card .details {
            font-size: 0.875rem;
            color: var(--ct-muted);
        }
        .session-card .price {
            font-weight: 600;
            color: var(--ct-primary);
            margin-top: 0.5rem;
        }
        .filter-bar {
            background: color-mix(in srgb, var(--ct-surface-2) 95%, #1d4ed8 5%);
            border: 1px solid rgba(96, 165, 250, 0.14);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }
        .quick-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-bottom: 0.9rem;
        }
        .quick-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.7rem;
            border-radius: 999px;
            font-size: 0.76rem;
            text-decoration: none;
            color: var(--ct-muted);
            background: color-mix(in srgb, var(--ct-surface) 90%, #1d4ed8 10%);
            border: 1px solid rgba(96, 165, 250, 0.18);
        }
        .quick-chip:hover {
            color: var(--ct-primary);
            border-color: rgba(59, 130, 246, 0.35);
        }
        .quick-chip.active {
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            border-color: transparent;
        }
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--ct-border);
        }
        .section-header h2 {
            margin: 0;
            font-size: 1.25rem;
        }
        .section-header .pill {
            background: rgba(59, 130, 246, 0.16);
            border: 1px solid rgba(96, 165, 250, 0.35);
            color: #bfdbfe;
        }
        .alert.alert-info {
            border: 1px solid rgba(59, 130, 246, 0.2);
            background: rgba(59, 130, 246, 0.12);
            color: var(--ct-text);
        }
        .quick-info-card {
            padding: 1.5rem;
            border-left: 4px solid #3b82f6;
            background:
                linear-gradient(165deg, color-mix(in srgb, var(--ct-surface) 96%, #1d4ed8 4%), var(--ct-surface));
        }
        .quick-info-card.info { border-left-color: #3b82f6; }
        .quick-info-card.success { border-left-color: #10b981; }
        .quick-info-card.warning { border-left-color: #f59e0b; }
        .dashboard-panel {
            border-radius: 20px;
            box-shadow: 0 14px 28px rgba(2, 6, 23, 0.08);
        }
        .dashboard-panel .section-title {
            font-weight: 700;
        }

        /* ==================== RESPONSIVE STYLES ==================== */
        
        /* Mobile: up to 576px */
        @media (max-width: 576px) {
            .hero {
                padding: 1rem;
            }
            .hero h1 {
                font-size: 1.25rem !important;
            }
            .hero .row {
                row-gap: 1rem;
            }
            .hero .btn-lg {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
                width: 100%;
                justify-content: center;
            }
            .hero .d-flex.flex-wrap.gap-2 {
                gap: 0.5rem !important;
            }
            .hero .glass-card {
                padding: 1rem !important;
            }
            .account-card-head {
                flex-direction: column;
            }
            .account-card-meta {
                gap: 0.4rem;
            }
            .hero-summary-grid {
                grid-template-columns: 1fr;
            }
            .dashboard-kpi .value {
                font-size: 1.25rem;
            }
            .dashboard-kpi .label {
                font-size: 0.625rem;
            }
            .event-card .poster-wrapper {
                height: 150px;
            }
            .event-card .content {
                padding: 0.75rem;
            }
            .event-card .title {
                font-size: 0.875rem;
            }
            .event-card .meta {
                font-size: 0.75rem;
            }
            .event-card .actions {
                flex-direction: column;
                gap: 0.25rem;
            }
            .event-card .actions .btn {
                width: 100%;
            }
            .session-card {
                padding: 0.75rem;
            }
            .session-card .event-title {
                font-size: 0.875rem;
            }
            .session-card .details {
                font-size: 0.75rem;
            }
            .filter-bar {
                padding: 0.75rem;
            }
            .filter-bar .form-select,
            .filter-bar .btn {
                font-size: 0.875rem;
            }
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            .section-header .btn,
            .section-header a {
                width: 100%;
            }
            .section-header h2 {
                font-size: 1rem;
            }
            .quick-info-card {
                padding: 1rem;
            }
            .quick-info-card h3 {
                font-size: 0.875rem;
            }
            .dashboard-panel {
                border-radius: 16px;
            }
        }

        /* Tablet: 577px - 768px */
        @media (min-width: 577px) and (max-width: 768px) {
            .hero h1 {
                font-size: 1.5rem !important;
            }
            .event-card .poster-wrapper {
                height: 180px;
            }
            .dashboard-kpi .value {
                font-size: 1.35rem;
            }
        }

        /* Tablet: 769px - 991px */
        @media (min-width: 769px) and (max-width: 991px) {
            .hero h1 {
                font-size: 1.75rem !important;
            }
            .event-card .poster-wrapper {
                height: 190px;
            }
        }

        /* Fix for small mobile screens */
        @media (max-width: 360px) {
            .hero .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            .hero .d-flex.flex-wrap.gap-2 {
                flex-direction: column;
            }
            .hero {
                padding: 0.85rem;
            }
            .dashboard-kpi {
                padding: 0.5rem;
            }
            .dashboard-kpi .value {
                font-size: 1rem;
            }
            .dashboard-kpi .label {
                font-size: 0.5rem;
            }
            .hero .glass-card,
            .dashboard-panel,
            .quick-info-card {
                padding: 0.85rem !important;
            }
        }
    </style>
    <!-- Hero Section with Video Preview -->
    <div class="hero mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="pill mb-3 d-inline-block">
                    <i class="bi bi-ticket-perforated me-1"></i>Eventix • Pemesanan Resmi
                </span>
                <h1 class="display-6 mt-3 brand-title">Pengalaman pesan tiket event yang lebih cepat dan rapi.</h1>
                <p class="text-muted mb-4">Atur sesi, pilih kelas tiket, dan simpan riwayat pesanan dalam satu tempat.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-primary btn-lg" href="{{ route('public.showtimes') }}">
                        <i class="bi bi-ticket-perforated me-2"></i>Pesan Tiket
                    </a>
                    <a class="btn btn-outline-light btn-lg" href="{{ route('user.bookings.index') }}">
                        <i class="bi bi-clock-history me-2"></i>Lihat Riwayat
                    </a>
                </div>
                <div class="hero-summary-grid">
                    <div class="hero-summary-card">
                        <div class="hero-summary-label">Pesanan Aktif</div>
                        <div class="hero-summary-value">{{ $totalPemesanans }} tiket tersimpan</div>
                    </div>
                    <div class="hero-summary-card">
                        <div class="hero-summary-label">Event Tayang</div>
                        <div class="hero-summary-value">{{ $events->total() }} event siap dipilih</div>
                    </div>
                    <div class="hero-summary-card">
                        <div class="hero-summary-label">Sesi Hari Ini</div>
                        <div class="hero-summary-value">{{ $jadwals->count() }} opsi terdekat</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="glass-card p-4 account-card">
                    <div class="account-card-head mb-3">
                        <div>
                            <div class="account-card-kicker">Dashboard Akun</div>
                            <div class="fw-semibold fs-5">{{ auth()->user()->name }}</div>
                            <div class="small text-muted">{{ auth()->user()->email }}</div>
                        </div>
                        <span class="account-status-badge">
                            <i class="bi bi-check-circle me-1"></i>Aktif
                        </span>
                    </div>
                    <div class="account-card-meta">
                        <span class="account-chip"><i class="bi bi-shield-check"></i>Akun terverifikasi</span>
                        <span class="account-chip"><i class="bi bi-phone"></i>E-ticket digital</span>
                    </div>
                    <hr class="my-3" style="border-color: var(--ct-border);">
                    <div class="row g-3">
                        <div class="col-4">
                            <div class="dashboard-kpi">
                                <div class="value">{{ $totalPemesanans }}</div>
                                <div class="label">Tiket</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="dashboard-kpi">
                                <div class="value">{{ $events->count() }}</div>
                                <div class="label">Event</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="dashboard-kpi">
                                <div class="value">{{ $jadwals->count() }}</div>
                                <div class="label">Sesi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Events Section -->
        <div class="col-lg-7">
            <div class="glass-card p-4 h-100 dashboard-panel">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">Event Tayang</h2>
                        <span class="text-muted small">{{ $events->total() }} event tersedia</span>
                    </div>
                    <span class="pill">{{ $events->count() }} ditampilkan</span>
                </div>
                
                <!-- Filter Bar -->
                <div class="filter-bar">
                    <form method="get" action="{{ route('user.dashboard') }}">
                        <div class="quick-chip-row">
                            <a class="quick-chip {{ $genre ? '' : 'active' }}" href="{{ route('user.dashboard') }}">
                                <i class="bi bi-grid"></i>Semua
                            </a>
                            @foreach (collect($genres)->take(4) as $genreChip)
                                <a class="quick-chip {{ $genreChip === $genre ? 'active' : '' }}"
                                   href="{{ route('user.dashboard', ['genre' => $genreChip]) }}">
                                    <i class="bi bi-dot"></i>{{ $genreChip }}
                                </a>
                            @endforeach
                        </div>
                        <div class="row g-2 align-items-center">
                            <div class="col-md-8">
                                <label class="form-label small text-muted mb-1">Filter Genre</label>
                                <select class="form-select" name="genre">
                                    <option value="">Semua Genre</option>
                                    @foreach ($genres as $genreItem)
                                        <option value="{{ $genreItem }}" {{ $genreItem === $genre ? 'selected' : '' }}>
                                            {{ $genreItem }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-muted mb-1">&nbsp;</label>
                                <button class="btn btn-outline-light w-100" type="submit">
                                    <i class="bi bi-funnel me-1"></i>Terapkan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                @if ($events->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-film fs-1 mb-3 d-block"></i>
                        <p>Belum ada event aktif saat ini.</p>
                        <a href="{{ route('public.showtimes') }}" class="btn btn-outline-light btn-sm">Lihat Jadwal</a>
                    </div>
                @else
                    <div class="row g-3">
                        @foreach ($events as $event)
                            <div class="col-md-6">
                                <div class="event-card">
                                    <div class="poster-wrapper">
                                        @if ($event->poster_url)
                                            <img src="{{ $event->poster_url }}" alt="{{ $event->judul }}">
                                        @else
                                            <div class="h-100 d-flex align-items-center justify-content-center bg-secondary-subtle">
                                                <i class="bi bi-film fs-1 text-muted"></i>
                                            </div>
                                        @endif
                                        <span class="event-card-badge">Featured</span>
                                        <a href="{{ route('user.events.show', $event) }}" class="event-card-go" aria-label="Buka detail event">
                                            <i class="bi bi-arrow-up-right"></i>
                                        </a>
                                    </div>
                                    <div class="content">
                                        <div class="title">{{ $event->judul }}</div>
                                        <div class="meta">
                                            <i class="bi bi-tag me-1"></i>{{ $event->genre ?? 'Genre belum diisi' }}
                                        </div>
                                        @php
                                            $venues = $eventVenues->get($event->id, collect());
                                        @endphp
                                        @if ($venues->isNotEmpty())
                                            <div class="meta">
                                                <i class="bi bi-geo-alt me-1"></i>{{ $venues->implode(', ') }}
                                            </div>
                                        @endif
                                        <div class="meta">
                                            <i class="bi bi-clock me-1"></i>{{ $event->durasi }} menit
                                            <span class="mx-1">•</span>
                                            <i class="bi bi-star me-1"></i>{{ $event->rating ?? '-' }}
                                        </div>
                                        <div class="actions">
                                            <a class="btn btn-sm btn-primary" href="{{ route('user.events.show', $event) }}">
                                                <i class="bi bi-eye me-1"></i>Detail
                                            </a>
                                            <form method="post" action="{{ route('user.wishlists.store', $event) }}" class="d-inline">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-danger" type="submit" title="Tambah ke Wishlist">
                                                    <i class="bi bi-heart"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="mt-4">
                    {{ $events->links() }}
                </div>
            </div>
        </div>

        <!-- Sessions Section -->
        <div class="col-lg-5">
            <div class="glass-card p-4 h-100 dashboard-panel">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">Sesi Terdekat</h2>
                        <span class="text-muted small">{{ now()->format('d F Y') }}</span>
                    </div>
                    <form method="get" action="{{ route('user.dashboard') }}" id="nearbyForm" class="m-0">
                        <input type="hidden" name="genre" value="{{ $genre }}">
                        <input type="hidden" name="lat" id="nearbyLat" value="{{ $lat }}">
                        <input type="hidden" name="lng" id="nearbyLng" value="{{ $lng }}">
                        <button class="btn btn-sm btn-outline-light" type="button" id="nearbyBtn">
                            <i class="bi bi-geo-alt me-1"></i>Lokasi
                        </button>
                    </form>
                </div>
                
                <div class="alert alert-info mb-3">
                    <i class="bi bi-info-circle me-2"></i>
                    <small>Menampilkan sesi untuk hari ini, diurutkan dari venue terdekat.</small>
                </div>

                @if ($jadwals->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-calendar-x fs-1 mb-3 d-block"></i>
                        <p>Belum ada sesi untuk hari ini.</p>
                    </div>
                @else
                    <div class="sessions-list">
                        @foreach ($jadwals as $jadwal)
                            <div class="session-card">
                                <div class="event-title">{{ $jadwal->event?->judul ?? '-' }}</div>
                                <div class="details">
                                    <i class="bi bi-calendar me-1"></i>
                                    {{ optional($jadwal->tanggal)->format('d/m/Y') }}
                                    <span class="mx-1">•</span>
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $jadwal->jam_mulai }}{{ $jadwal->jam_selesai ? ' - ' . $jadwal->jam_selesai : '' }}
                                </div>
                                <div class="details">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $jadwal->studio?->nama ?? '-' }}
                                    @if (property_exists($jadwal, 'distance_km') && $jadwal->distance_km !== null)
                                        <span class="mx-1">•</span>
                                        <i class="bi bi-pin-map me-1"></i>
                                        {{ number_format($jadwal->distance_km, 1) }} km
                                    @endif
                                </div>
                                <div class="price">
                                    Rp {{ number_format($jadwal->harga_tiket, 0, ',', '.') }}
                                    @if (!empty($jadwal->is_sold_out))
                                        <span class="badge bg-danger ms-2">SOLD OUT</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Info Cards -->
        <div class="col-12">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="glass-card quick-info-card info h-100 dashboard-panel">
                        <h3 class="h6 mb-3 d-flex align-items-center">
                            <i class="bi bi-lightning-charge me-2 text-primary"></i>
                            Langkah Cepat
                        </h3>
                        <ol class="text-muted mb-0 small">
                            <li class="mb-2">Pilih sesi yang tersedia</li>
                            <li class="mb-2">Tentukan kelas tiket</li>
                            <li>Simpan tiket dan riwayat</li>
                        </ol>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card quick-info-card success h-100 dashboard-panel">
                        <h3 class="h6 mb-3 d-flex align-items-center">
                            <i class="bi bi-stars me-2 text-success"></i>
                            Keunggulan
                        </h3>
                        <ul class="text-muted mb-0 small list-unstyled">
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Antrean lebih singkat</li>
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Tiket tidak bentrok</li>
                            <li><i class="bi bi-check2 text-success me-2"></i>Dashboard real-time</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    @php
                        $supportWhatsApp = preg_replace('/\D+/', '', (string) config('app.support_whatsapp', '6281200000000'));
                        $supportWhatsAppLabel = config('app.support_whatsapp_label', '+62 812-0000-0000');
                        $supportMessage = rawurlencode('Halo admin Eventix, saya butuh bantuan terkait pemesanan/event di Eventix.');
                    @endphp
                    <div class="glass-card quick-info-card warning h-100 dashboard-panel">
                        <h3 class="h6 mb-3 d-flex align-items-center">
                            <i class="bi bi-headset me-2 text-warning"></i>
                            Butuh Bantuan?
                        </h3>
                        <p class="text-muted mb-3 small">Hubungi tim Eventix untuk bantuan pemesanan.</p>
                        <a href="https://wa.me/{{ $supportWhatsApp }}?text={{ $supportMessage }}" class="btn btn-sm btn-outline-light w-100" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp me-1"></i>{{ $supportWhatsAppLabel }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
