﻿@extends('user.layouts.app')

@section('content')
    <style>
        .event-shell {
            display: grid;
            gap: 1.25rem;
        }
        .event-hero {
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid var(--ct-border);
            background:
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.16), transparent 35%),
                linear-gradient(135deg, rgba(11, 18, 32, 0.94), rgba(15, 23, 42, 0.92));
            box-shadow: 0 20px 44px rgba(2, 6, 23, 0.3);
        }
        .event-poster {
            width: 100%;
            height: 420px;
            object-fit: contain;
            object-position: center;
            border-radius: 18px;
            background: #0b1220;
        }
        [data-theme="light"] .event-poster {
            background: #e2e8f0;
        }
        .hero-content-card {
            border-radius: 20px;
            border: 1px solid var(--ct-border);
            background:
                radial-gradient(circle at top right, rgba(59, 130, 246, 0.14), transparent 34%),
                color-mix(in srgb, var(--ct-surface) 96%, #1d4ed8 4%);
            padding: 22px;
            color: var(--ct-text);
            box-shadow: 0 14px 30px rgba(2, 6, 23, 0.12);
        }
        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            border-radius: 999px;
            padding: 0.45rem 0.8rem;
            background: rgba(59, 130, 246, 0.12);
            border: 1px solid rgba(59, 130, 246, 0.22);
            color: var(--ct-primary);
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .hero-copy {
            color: var(--ct-muted);
            font-size: 0.96rem;
            line-height: 1.7;
        }
        .hero-highlight-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.85rem;
            margin-top: 1rem;
        }
        .hero-highlight-card {
            border-radius: 16px;
            padding: 0.95rem 1rem;
            background: rgba(15, 23, 42, 0.32);
            border: 1px solid rgba(148, 163, 184, 0.14);
        }
        [data-theme="light"] .hero-highlight-card {
            background: rgba(59, 130, 246, 0.04);
            border-color: rgba(15, 23, 42, 0.08);
        }
        .hero-highlight-label {
            font-size: 0.72rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--ct-muted);
            font-weight: 700;
        }
        .hero-highlight-value {
            margin-top: 0.35rem;
            font-size: 1rem;
            font-weight: 800;
            color: var(--ct-text);
        }
        .info-card {
            border-radius: 18px;
            border: 1px solid var(--ct-border);
            background: color-mix(in srgb, var(--ct-surface) 96%, #1d4ed8 4%);
            padding: 20px;
            color: var(--ct-text);
            box-shadow: 0 12px 28px rgba(2, 6, 23, 0.1);
        }
        .info-card-sticky {
            position: sticky;
            top: 96px;
        }
        .info-status-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            margin-top: 0.8rem;
            border-radius: 999px;
            padding: 0.45rem 0.72rem;
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.18);
            color: #22c55e;
            font-size: 0.76rem;
            font-weight: 700;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-top: 14px;
        }
        .info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }
        .info-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: var(--ct-primary);
        }
        .tab-pill .nav-link {
            border: 1px solid var(--ct-border);
            border-radius: 999px;
            padding: 8px 16px;
            color: var(--ct-text);
            background: color-mix(in srgb, var(--ct-surface) 94%, #1d4ed8 6%);
        }
        .tab-pill .nav-link.active {
            background: linear-gradient(120deg, #2563eb, #0ea5e9);
            color: #fff;
            border-color: transparent;
        }
        .section-card {
            border: 1px solid var(--ct-border);
            border-radius: 18px;
            background: color-mix(in srgb, var(--ct-surface) 96%, #1d4ed8 4%);
            padding: 22px;
            color: var(--ct-text);
            box-shadow: 0 12px 28px rgba(2, 6, 23, 0.08);
        }
        .section-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            margin-bottom: 0.85rem;
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--ct-primary);
            font-weight: 700;
        }
        .ticket-row {
            border: 1px solid var(--ct-border);
            border-radius: 14px;
            padding: 16px;
            background: color-mix(in srgb, var(--ct-surface) 97%, #1d4ed8 3%);
            color: var(--ct-text);
        }
        .ticket-note-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.85rem;
            margin-top: 1rem;
        }
        .ticket-note-card {
            border-radius: 14px;
            padding: 0.95rem 1rem;
            background: rgba(15, 23, 42, 0.28);
            border: 1px solid rgba(148, 163, 184, 0.14);
        }
        [data-theme="light"] .ticket-note-card {
            background: rgba(59, 130, 246, 0.04);
            border-color: rgba(15, 23, 42, 0.08);
        }
        .ticket-note-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--ct-muted);
            font-weight: 700;
        }
        .ticket-note-value {
            margin-top: 0.3rem;
            font-weight: 700;
        }
        .session-accordion .accordion-item {
            border: 1px solid var(--ct-border);
            border-radius: 14px;
            overflow: hidden;
            background: color-mix(in srgb, var(--ct-surface) 97%, #1d4ed8 3%);
        }
        .session-accordion .accordion-button {
            background: transparent;
            color: var(--ct-text);
            box-shadow: none;
            font-weight: 600;
        }
        .session-accordion .accordion-button:not(.collapsed) {
            background: rgba(59, 130, 246, 0.1);
            color: var(--ct-text);
        }
        .session-accordion .accordion-body {
            border-top: 1px solid var(--ct-border);
        }
        .session-day-hint {
            font-size: 12px;
            font-weight: 600;
            color: var(--ct-primary);
            margin-left: 8px;
        }
        .ticket-row .btn-outline-light {
            border-color: rgba(59, 130, 246, 0.35);
            color: #1e40af;
            background: rgba(59, 130, 246, 0.12);
        }
        .ticket-row .btn-outline-light:hover {
            background: rgba(59, 130, 246, 0.2);
            color: #1e3a8a;
        }
        .section-card .text-muted,
        .info-card .text-muted {
            color: var(--ct-muted) !important;
        }
        .cta-card {
            border-radius: 18px;
            border: 1px solid var(--ct-border);
            background:
                radial-gradient(circle at top right, rgba(14, 165, 233, 0.16), transparent 30%),
                color-mix(in srgb, var(--ct-surface) 96%, #0ea5e9 4%);
            padding: 20px;
            color: var(--ct-text);
            box-shadow: 0 12px 28px rgba(2, 6, 23, 0.08);
        }
        .cta-card .btn {
            min-height: 44px;
        }
        .organizer-card {
            border-radius: 18px;
            border: 1px solid var(--ct-border);
            background: color-mix(in srgb, var(--ct-surface) 97%, #1d4ed8 3%);
            padding: 20px;
            color: var(--ct-text);
            box-shadow: 0 12px 28px rgba(2, 6, 23, 0.08);
        }
        .organizer-avatar {
            width: 50px;
            height: 50px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.18), rgba(14, 165, 233, 0.18));
            color: var(--ct-primary);
            font-size: 1.1rem;
            font-weight: 800;
        }
        .organizer-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.85rem;
            margin-top: 1rem;
        }
        .organizer-meta-card {
            border-radius: 14px;
            padding: 0.85rem 0.9rem;
            background: rgba(15, 23, 42, 0.26);
            border: 1px solid rgba(148, 163, 184, 0.14);
        }
        [data-theme="light"] .organizer-meta-card {
            background: rgba(59, 130, 246, 0.04);
            border-color: rgba(15, 23, 42, 0.08);
        }
        .organizer-meta-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--ct-muted);
            font-weight: 700;
        }
        .organizer-meta-value {
            margin-top: 0.3rem;
            font-weight: 700;
            color: var(--ct-text);
        }
        .review-snapshot {
            margin-top: 1rem;
            border-top: 1px solid var(--ct-border);
            padding-top: 1rem;
        }
        .mobile-bottom-cta {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 40;
            padding: 0.85rem 1rem calc(0.85rem + env(safe-area-inset-bottom));
            border-top: 1px solid var(--ct-border);
            background: color-mix(in srgb, var(--ct-surface) 96%, #0f172a 4%);
            backdrop-filter: blur(16px);
        }
        .mobile-bottom-cta .btn {
            min-height: 46px;
        }
        [data-theme="dark"] .event-poster {
            background: #060d1b;
        }
        [data-theme="dark"] .ticket-row .btn-outline-light {
            color: #dbeafe;
            border-color: rgba(96, 165, 250, 0.4);
            background: rgba(30, 58, 138, 0.28);
        }
        [data-theme="dark"] .ticket-row .btn-outline-light:hover {
            background: rgba(59, 130, 246, 0.34);
            color: #eff6ff;
        }
        @media (max-width: 768px) {
            .event-poster {
                height: 320px;
            }
            .hero-highlight-grid,
            .ticket-note-grid {
                grid-template-columns: 1fr;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .section-card,
            .info-card,
            .hero-content-card,
            .cta-card {
                padding: 16px;
            }
            .ticket-row {
                padding: 12px;
            }
            .info-card-sticky {
                position: static;
            }
            .organizer-meta-grid {
                grid-template-columns: 1fr;
            }
        }
        @media (min-width: 992px) {
            .mobile-bottom-cta {
                display: none;
            }
        }
    </style>

    @php
        $flat = $jadwals->flatten(1);
        $first = $flat->first();
        $firstDate = $first?->tanggal ? \Carbon\Carbon::parse($first->tanggal)->translatedFormat('d F Y') : '-';
        $firstTime = $first?->jam_mulai ?? '-';
        $lastTime = $flat->last()?->jam_mulai ?? $firstTime;
        $venue = $first?->studio?->venue?->nama ?? ($first?->studio?->nama ?? '-');
        $sessions = $flat->count();
        $minPrice = (int) ($flat->min('harga_tiket') ?? 0);
        $organizer = $event->admin;
        $organizerName = $organizer?->name ?: 'Eventix Studio';
        $organizerInitials = collect(explode(' ', trim($organizerName)))->filter()->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->take(2)->implode('');
        $approvedReviews = $event->reviews->where('is_approved', true);
        $avgRating = round((float) ($approvedReviews->avg('rating') ?? 0), 1);
    @endphp

    <div class="event-shell">
        <div class="hero-content-card">
            <div class="hero-kicker">
                <i class="bi bi-stars"></i>
                Detail Event
            </div>
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start gap-4 mt-3">
                <div>
                    <h1 class="h2 mb-2">{{ $event->judul }}</h1>
                    <div class="text-muted">{{ $event->genre ?? 'Event pilihan' }}</div>
                    <p class="hero-copy mt-3 mb-0">
                        Cek ringkasan event, pilih tanggal yang paling pas, lalu lanjut booking digital tanpa antre panjang.
                    </p>
                </div>
                <button class="btn btn-primary" type="button" data-bs-toggle="pill" data-bs-target="#tickets">
                    Lihat tiket & jadwal
                </button>
            </div>
            <div class="hero-highlight-grid">
                <div class="hero-highlight-card">
                    <div class="hero-highlight-label">Mulai dari</div>
                    <div class="hero-highlight-value">
                        {{ $minPrice > 0 ? 'Rp ' . number_format($minPrice, 0, ',', '.') : 'Segera hadir' }}
                    </div>
                </div>
                <div class="hero-highlight-card">
                    <div class="hero-highlight-label">Venue utama</div>
                    <div class="hero-highlight-value">{{ $venue }}</div>
                </div>
                <div class="hero-highlight-card">
                    <div class="hero-highlight-label">Sesi aktif</div>
                    <div class="hero-highlight-value">{{ $sessions }} jadwal</div>
                </div>
            </div>
        </div>

        <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <div class="glass-card p-3 event-hero mb-3">
                @if ($event->poster_url)
                    <img class="event-poster" src="{{ $event->poster_url }}" alt="{{ $event->judul }}">
                @else
                    <div class="event-poster d-flex align-items-center justify-content-center text-muted">Poster</div>
                @endif
            </div>

            <ul class="nav tab-pill gap-2 mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#about" type="button" role="tab">Tentang Event Ini</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tickets" type="button" role="tab">Tiket</button>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="about" role="tabpanel">
                    <div class="section-card mb-3">
                        <div class="section-kicker">
                            <i class="bi bi-info-circle"></i>
                            Overview
                        </div>
                        <h2 class="h5 mb-3">Tentang Event Ini</h2>
                        <span class="pill">Seni & Budaya</span>
                        <p class="text-muted mt-3 mb-0">{{ $event->deskripsi ?? 'Sinopsis belum diisi.' }}</p>
                    </div>
                    <div class="section-card">
                        <div class="section-kicker">
                            <i class="bi bi-shield-check"></i>
                            Panduan Pengunjung
                        </div>
                        <h3 class="h6 mb-3">Syarat & Ketentuan</h3>
                        <ol class="mb-0 text-muted">
                            <li>Datang lebih awal untuk check-in dan penukaran tiket.</li>
                            <li>Dilarang membawa barang berbahaya ke area venue.</li>
                            <li>Ticket yang sudah dibeli tidak dapat dikembalikan.</li>
                        </ol>
                    </div>
                </div>
                <div class="tab-pane fade" id="tickets" role="tabpanel">
                    <div class="section-card">
                        <div class="section-kicker">
                            <i class="bi bi-ticket-perforated"></i>
                            Ticket Options
                        </div>
                        <h2 class="h5 mb-3">Tiket</h2>
                        <div class="text-muted small mb-3">Regular dengan kuota tiket kelas.</div>
                        <div class="ticket-row mb-3">
                            <div class="fw-semibold mb-2">Rincian Kelas Tiket</div>
                            <div class="text-muted small">
                                VIP: area prioritas masuk dengan benefit tambahan.
                            </div>
                            <div class="text-muted small">Regular: kuota tiket umum tanpa nomor seat.</div>
                        </div>
                        <div class="ticket-note-grid mb-3">
                            <div class="ticket-note-card">
                                <div class="ticket-note-label">Akses</div>
                                <div class="ticket-note-value">E-ticket langsung masuk akun</div>
                            </div>
                            <div class="ticket-note-card">
                                <div class="ticket-note-label">Checkout</div>
                                <div class="ticket-note-value">Pilih sesi lalu lanjut booking</div>
                            </div>
                        </div>
                        @if ($jadwals->isEmpty())
                            <div class="text-muted">Belum ada sesi tayang untuk event ini.</div>
                        @else
                            @php
                                $today = now()->toDateString();
                                $tomorrow = now()->addDay()->toDateString();
                                $hasTodaySessions = $jadwals->has($today);
                            @endphp
                            <div class="accordion session-accordion" id="sessionAccordion">
                                @foreach ($jadwals as $date => $sessionsByDate)
                                    @php
                                        $collapseId = 'sessionDay' . $loop->index;
                                        $isOpen = $hasTodaySessions ? ($date === $today) : $loop->first;
                                        $dayHint = $date === $today ? 'Hari ini' : ($date === $tomorrow ? 'Besok' : null);
                                    @endphp
                                    <div class="accordion-item mb-3">
                                        <h3 class="accordion-header" id="heading{{ $collapseId }}">
                                            <button
                                                class="accordion-button {{ $isOpen ? '' : 'collapsed' }}"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#{{ $collapseId }}"
                                                aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                                                aria-controls="{{ $collapseId }}"
                                            >
                                                {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}
                                                @if ($dayHint)
                                                    <span class="session-day-hint">({{ $dayHint }})</span>
                                                @endif
                                            </button>
                                        </h3>
                                        <div
                                            id="{{ $collapseId }}"
                                            class="accordion-collapse collapse {{ $isOpen ? 'show' : '' }}"
                                            aria-labelledby="heading{{ $collapseId }}"
                                            data-bs-parent="#sessionAccordion"
                                        >
                                            <div class="accordion-body">
                                                <div class="d-flex flex-wrap gap-2">
                                                    @foreach ($sessionsByDate as $session)
                                                        @if (!empty($session->is_sold_out))
                                                            <span class="btn btn-sm btn-outline-light disabled" aria-disabled="true">
                                                                {{ $session->jam_mulai }} - {{ $session->jam_selesai ?? '-' }} • SOLD OUT
                                                            </span>
                                                        @else
                                                            <a class="btn btn-sm btn-outline-light"
                                                               href="{{ route('user.bookings.create', ['jadwal_id' => $session->id, 'event_id' => $event->id]) }}">
                                                                {{ $session->jam_mulai }} - {{ $session->jam_selesai ?? '-' }}
                                                            </a>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="info-card info-card-sticky mb-3">
                <div class="fw-semibold fs-5">{{ $event->judul }}</div>
                <div class="text-muted mb-2">{{ $event->genre ?? '-' }}</div>
                <div class="info-status-chip">
                    <i class="bi bi-broadcast-pin"></i>
                    Jadwal aktif
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-dot"></span>
                        <div>
                            <div class="text-muted small">Tanggal</div>
                            <div class="fw-semibold">{{ $firstDate }}</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-dot"></span>
                        <div>
                            <div class="text-muted small">Waktu</div>
                            <div class="fw-semibold">{{ $firstTime }} - {{ $lastTime }}</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-dot"></span>
                        <div>
                            <div class="text-muted small">Lokasi</div>
                            <div class="fw-semibold">{{ $venue }}</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-dot"></span>
                        <div>
                            <div class="text-muted small">Jumlah Sesi</div>
                            <div class="fw-semibold">{{ $sessions }} sesi</div>
                        </div>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-top">
                    <div class="text-muted small">Harga mulai</div>
                    <div class="fw-semibold fs-5">
                        {{ $minPrice > 0 ? 'Rp ' . number_format($minPrice, 0, ',', '.') : 'Menunggu harga' }}
                    </div>
                </div>
            </div>
            <div class="cta-card">
                <div class="fw-semibold">Siap pilih sesi?</div>
                <div class="text-muted small mt-1 mb-3">Langsung buka tab tiket untuk pilih jam tayang yang tersedia.</div>
                <button class="btn btn-primary w-100" type="button" data-bs-toggle="pill" data-bs-target="#tickets">
                    Pilih jadwal sekarang
                </button>
            </div>
            <div class="organizer-card mt-3">
                <div class="section-kicker mb-2">
                    <i class="bi bi-person-badge"></i>
                    Organizer
                </div>
                <div class="d-flex align-items-start gap-3">
                    <div class="organizer-avatar">{{ $organizerInitials !== '' ? $organizerInitials : 'EV' }}</div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $organizerName }}</div>
                        <div class="text-muted small">Penyelenggara event di platform Eventix</div>
                    </div>
                </div>
                <div class="organizer-meta-grid">
                    <div class="organizer-meta-card">
                        <div class="organizer-meta-label">Event aktif</div>
                        <div class="organizer-meta-value">{{ max(1, (int) ($organizer?->events()->count() ?? 1)) }} event</div>
                    </div>
                    <div class="organizer-meta-card">
                        <div class="organizer-meta-label">Rating publik</div>
                        <div class="organizer-meta-value">{{ $avgRating > 0 ? $avgRating . ' / 5' : 'Segera hadir' }}</div>
                    </div>
                </div>
                <div class="review-snapshot">
                    <div class="small text-muted">Sinyal kepercayaan</div>
                    <div class="fw-semibold mt-1">{{ $approvedReviews->count() }} review terpublikasi untuk event ini</div>
                    <div class="text-muted small mt-2">Informasi ini membantu pengunjung merasa lebih yakin sebelum lanjut ke checkout.</div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <div class="mobile-bottom-cta d-lg-none">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <div>
                <div class="text-muted small">Mulai dari</div>
                <div class="fw-semibold">{{ $minPrice > 0 ? 'Rp ' . number_format($minPrice, 0, ',', '.') : 'Segera hadir' }}</div>
            </div>
            <button class="btn btn-primary flex-grow-1" type="button" data-bs-toggle="pill" data-bs-target="#tickets">
                Pilih tiket
            </button>
        </div>
    </div>
@endsection
