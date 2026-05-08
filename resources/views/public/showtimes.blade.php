﻿﻿﻿@extends('user.layouts.app')

@section('content')
<style>
    :root {
        --evx-accent: #3b82f6;
        --evx-accent-2: #0ea5e9;
        --evx-surface-dark: #0b1324;
        --evx-surface-soft: #101a31;
        --evx-stroke: rgba(148, 163, 184, 0.24);
    }
    [data-theme="light"] {
        --evx-surface-dark: #f0f4ff;
        --evx-surface-soft: #e0e8f5;
        --evx-stroke: rgba(15, 23, 42, 0.12);
    }
    .events-hero {
        position: relative;
        overflow: hidden;
        padding: 2.85rem;
        border: 1px solid rgba(148, 163, 184, 0.18);
        border-radius: 32px;
        background:
            radial-gradient(circle at 12% 18%, rgba(59, 130, 246, 0.12), transparent 42%),
            radial-gradient(circle at 88% 72%, rgba(14, 165, 233, 0.1), transparent 36%),
            linear-gradient(125deg, rgba(7, 14, 28, 0.97), rgba(14, 24, 42, 0.95));
        box-shadow: 0 28px 60px rgba(2, 6, 23, 0.32);
    }
    [data-theme="light"] .events-hero {
        background: linear-gradient(135deg, #ffffff 0%, #f7fafe 55%, #eef5ff 100%);
        box-shadow: 0 22px 46px rgba(15, 23, 42, 0.08);
    }
    [data-theme="light"] .events-hero .text-muted {
        color: #334155 !important;
    }
    [data-theme="light"] .events-hero .fw-semibold {
        color: #0f172a;
    }
    .events-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.04), transparent 55%);
        opacity: 0.8;
    }
    [data-theme="light"] .events-hero::after {
        display: none;
    }
    .events-hero > * { position: relative; z-index: 1; }
    
    .filter-card {
        border-radius: 24px;
        position: sticky;
        top: 96px;
    }
    .filter-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 0.8rem;
        margin-bottom: 1rem;
    }
    .filter-title {
        font-size: 1.02rem;
        font-weight: 700;
        color: var(--ct-text);
    }
    .filter-copy {
        margin-top: 0.2rem;
        font-size: 0.84rem;
        color: var(--ct-muted);
    }
    .filter-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border-radius: 999px;
        padding: 0.45rem 0.72rem;
        background: rgba(34, 197, 94, 0.14);
        border: 1px solid rgba(34, 197, 94, 0.22);
        color: #86efac;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }
    [data-theme="light"] .filter-status-badge {
        color: #166534;
        background: rgba(34, 197, 94, 0.08);
        border-color: rgba(34, 197, 94, 0.16);
    }
    .filter-snapshot {
        margin-bottom: 1rem;
        padding: 1rem 1.05rem;
        border-radius: 20px;
        background: rgba(15, 23, 42, 0.3);
        border: 1px solid rgba(148, 163, 184, 0.1);
    }
    [data-theme="light"] .filter-snapshot {
        background: rgba(59, 130, 246, 0.04);
        border-color: rgba(15, 23, 42, 0.08);
    }
    .filter-snapshot-label {
        font-size: 0.72rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #94a3b8;
        font-weight: 700;
    }
    [data-theme="light"] .filter-snapshot-label {
        color: #64748b;
    }
    .filter-snapshot-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.85rem;
        margin-top: 0.8rem;
    }
    .filter-snapshot-value {
        margin-top: 0.22rem;
        font-size: 0.94rem;
        font-weight: 700;
        color: #f8fafc;
        line-height: 1.3;
    }
    [data-theme="light"] .filter-snapshot-value {
        color: #0f172a;
    }
    .filter-card .form-label { font-weight: 600; }
    .filter-card .form-select {
        border-color: var(--ct-border);
        color: var(--ct-text);
        min-height: 44px;
    }
    .filter-card .btn { min-height: 40px; }
    .showtime-overview {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
        margin-bottom: 1.2rem;
    }
    .overview-card {
        border-radius: 22px;
        padding: 1.05rem 1.15rem;
        border: 1px solid rgba(148, 163, 184, 0.14);
        background: linear-gradient(155deg, rgba(9, 16, 31, 0.94), rgba(15, 24, 42, 0.9));
        box-shadow: 0 18px 34px rgba(2, 6, 23, 0.2);
    }
    [data-theme="light"] .overview-card {
        background: linear-gradient(155deg, #ffffff, #f8fbff);
        box-shadow: 0 16px 28px rgba(15, 23, 42, 0.05);
    }
    .overview-label {
        font-size: 0.75rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #94a3b8;
        font-weight: 700;
    }
    [data-theme="light"] .overview-label {
        color: #64748b;
    }
    .overview-value {
        margin-top: 0.45rem;
        font-size: 1.65rem;
        font-weight: 800;
        color: #f8fafc;
        line-height: 1;
    }
    [data-theme="light"] .overview-value {
        color: #0f172a;
    }
    .overview-subtext {
        margin-top: 0.45rem;
        color: #94a3b8;
        font-size: 0.82rem;
    }
    [data-theme="light"] .overview-subtext {
        color: #64748b;
    }
    .results-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .results-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--ct-text);
    }
    .results-copy {
        margin-top: 0.18rem;
        font-size: 0.92rem;
        color: var(--ct-muted);
    }
    .results-subbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.1rem;
        padding: 1rem 1.05rem;
        border-radius: 20px;
        border: 1px solid rgba(148, 163, 184, 0.14);
        background: rgba(15, 23, 42, 0.42);
    }
    [data-theme="light"] .results-subbar {
        background: rgba(255, 255, 255, 0.92);
    }
    .results-subbar-copy {
        font-size: 0.88rem;
        color: #94a3b8;
    }
    [data-theme="light"] .results-subbar-copy {
        color: #64748b;
    }
    .results-subbar-copy strong {
        color: #f8fafc;
    }
    [data-theme="light"] .results-subbar-copy strong {
        color: #0f172a;
    }
    .active-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .active-filter-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        border-radius: 999px;
        padding: 0.4rem 0.78rem;
        background: rgba(59, 130, 246, 0.12);
        border: 1px solid rgba(59, 130, 246, 0.24);
        color: #dbeafe;
        font-size: 0.78rem;
        font-weight: 600;
    }
    [data-theme="light"] .active-filter-chip {
        color: #2563eb;
        background: rgba(59, 130, 246, 0.08);
        border-color: rgba(59, 130, 246, 0.2);
    }
    .active-filter-chip .bi {
        font-size: 0.78rem;
    }
    
    .event-card {
        display: grid;
        grid-template-columns: 120px 1fr;
        gap: 1.25rem;
        padding: 1.25rem;
        border-radius: 28px;
        border: 1px solid rgba(148, 163, 184, 0.14);
        background:
            linear-gradient(138deg, rgba(9, 16, 31, 0.97), rgba(15, 24, 42, 0.95)),
            linear-gradient(90deg, rgba(59, 130, 246, 0.06), transparent);
        color: #e2e8f0;
        box-shadow: 0 22px 44px rgba(2, 6, 23, 0.26);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    [data-theme="light"] .event-card {
        background: linear-gradient(138deg, #ffffff, #f8faff);
        border-color: rgba(148, 163, 184, 0.18);
        color: #0f172a;
        box-shadow: 0 18px 34px rgba(15, 23, 42, 0.05);
    }
    .event-card:hover {
        transform: translateY(-5px);
        border-color: rgba(255, 255, 255, 0.18);
        box-shadow: 0 28px 50px rgba(2, 6, 23, 0.3);
    }
    .event-card-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
    }
    .event-card .poster-box {
        width: 120px;
        height: 170px;
        border-radius: 22px;
        border: 1px solid rgba(148, 163, 184, 0.24);
        overflow: hidden;
        background: var(--evx-surface-dark);
        position: relative;
    }
    .event-card .poster-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .event-card .poster-box::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 42%, rgba(2, 6, 23, 0.74) 100%);
        pointer-events: none;
    }
    .event-poster-badge {
        position: absolute;
        top: 8px;
        left: 8px;
        z-index: 2;
        border-radius: 999px;
        padding: 0.2rem 0.58rem;
        font-size: 0.68rem;
        font-weight: 700;
        background: rgba(251, 191, 36, 0.94);
        color: #111827;
    }
        .event-title { color: #f8fafc; line-height: 1.15; }
        [data-theme="dark"] .event-title { color: #f1f5f9; }
        [data-theme="light"] .event-title { color: #0f172a; }
    .event-meta {

        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        color: #94a3b8;
        font-size: 0.875rem;
    }
    [data-theme="light"] .event-meta { color: #64748b; }
        .price-label { color: #94a3b8; font-size: 0.75rem; }
        [data-theme="dark"] .price-label { color: #cbd5e1; }
        [data-theme="light"] .price-label { color: #64748b; }
        .price-value {

        color: #f8fafc;
        font-size: 1.75rem;
        line-height: 1.05;
        letter-spacing: -0.01em;
    }
    [data-theme="light"] .price-value { color: #0f172a; }
    .price-box { padding: 0; border: 0; background: transparent; }
    .event-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.75rem;
        margin-top: 1rem;
    }
    .event-summary-card {
        padding: 0.8rem 0.9rem;
        border-radius: 18px;
        background: rgba(15, 23, 42, 0.42);
        border: 1px solid rgba(148, 163, 184, 0.14);
    }
    [data-theme="light"] .event-summary-card {
        background: rgba(248, 250, 252, 0.96);
        border-color: rgba(148, 163, 184, 0.14);
    }
    .event-summary-label {
        font-size: 0.7rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #94a3b8;
        font-weight: 700;
    }
    [data-theme="light"] .event-summary-label {
        color: #64748b;
    }
    .event-summary-value {
        margin-top: 0.3rem;
        font-size: 1rem;
        font-weight: 700;
        color: #f8fafc;
    }
    [data-theme="light"] .event-summary-value {
        color: #0f172a;
    }
    .event-section-label {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        margin-top: 1rem;
        margin-bottom: 0.65rem;
        font-size: 0.76rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #93c5fd;
        font-weight: 700;
    }
    [data-theme="light"] .event-section-label {
        color: #2563eb;
    }
    .event-cta-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.9rem;
        margin-top: 1.2rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(148, 163, 184, 0.12);
    }
    .event-cta-copy {
        font-size: 0.82rem;
        color: #94a3b8;
    }
    [data-theme="light"] .event-cta-copy {
        color: #64748b;
    }
    
        .tag {
            background: rgba(59, 130, 246, 0.14);
            border: 1px solid rgba(59, 130, 246, 0.35);
            color: #bfdbfe;
            padding: 0.35rem 0.65rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        [data-theme="dark"] .tag {
            background: rgba(59, 130, 246, 0.2);
            color: #dbeafe;
            border-color: rgba(59, 130, 246, 0.5);
        }
        [data-theme="light"] .tag {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }

    
        .time-chip {
            border-radius: 999px;
            border: 1px solid rgba(59, 130, 246, 0.4);
            background: rgba(59, 130, 246, 0.14);
            color: #dbeafe;
            padding: 0.35rem 0.75rem;
            font-size: 0.75rem;
            text-decoration: none;
            transition: transform 0.15s ease, background-color 0.15s ease;
            display: inline-block;
        }
        [data-theme="dark"] .time-chip {
            background: rgba(59, 130, 246, 0.2);
            color: #eff6ff;
            border-color: rgba(59, 130, 246, 0.5);
        }
        .time-chip:hover {

        transform: translateY(-1px);
        background: rgba(59, 130, 246, 0.25);
        color: #ffffff;
    }
    
    .sold-out-chip {
        border-radius: 999px;
        border: 1px solid rgba(239, 68, 68, 0.35);
        background: rgba(239, 68, 68, 0.12);
        color: #ef4444;
        padding: 0.35rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .venue-card {
            background: rgba(15, 23, 42, 0.46);
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 18px;
            padding: 1rem;
        }
        [data-theme="dark"] .venue-card {
            background: rgba(30, 41, 59, 0.8);
            border-color: rgba(148, 163, 184, 0.25);
        }
        [data-theme="light"] .venue-card {
            background: rgba(15, 23, 42, 0.05);
            border-color: rgba(15, 23, 42, 0.1);
        }
    .venue-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        margin-top: 0.35rem;
    }
    .venue-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border-radius: 999px;
        padding: 0.26rem 0.58rem;
        font-size: 0.72rem;
        background: rgba(148, 163, 184, 0.12);
        color: #cbd5e1;
        border: 1px solid rgba(148, 163, 184, 0.15);
    }
    [data-theme="light"] .venue-meta-chip {
        color: #475569;
        background: rgba(15, 23, 42, 0.04);
        border-color: rgba(15, 23, 42, 0.08);
    }
    .session-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
    }

    
    .detail-toggle {
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .detail-toggle .detail-icon {
        display: inline-block;
        transition: transform 0.2s ease;
        line-height: 1;
    }
    .detail-toggle[aria-expanded="true"] .detail-icon { transform: rotate(180deg); }
    .showtime-quick-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        margin-top: 0.75rem;
    }
    .showtime-genre-strip {
        margin-top: 1rem;
        padding-top: 0.9rem;
        border-top: 1px solid rgba(148, 163, 184, 0.16);
    }
    .showtime-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border: 1px solid rgba(59, 130, 246, 0.32);
        background: rgba(59, 130, 246, 0.14);
        color: #dbeafe;
        border-radius: 999px;
        font-size: 0.72rem;
        padding: 0.27rem 0.65rem;
        text-decoration: none;
    }
    [data-theme="light"] .showtime-chip {
        color: #2563eb;
        background: rgba(59, 130, 246, 0.08);
        border-color: rgba(59, 130, 246, 0.25);
    }
    [data-theme="light"] .showtime-genre-strip {
        border-top-color: rgba(148, 163, 184, 0.2);
    }
    .showtime-chip.active {
        background: linear-gradient(135deg, #2563eb, #0ea5e9);
        border-color: transparent;
        color: #fff;
    }
    
        .event-card .btn-outline-light {
            border-color: rgba(148, 163, 184, 0.4);
            color: #e2e8f0;
            background: rgba(15, 23, 42, 0.55);
        }
        [data-theme="dark"] .event-card .btn-outline-light {
            border-color: rgba(148, 163, 184, 0.3);
            color: #f1f5f9;
            background: rgba(30, 41, 59, 0.6);
        }
        [data-theme="light"] .event-card .btn-outline-light {
            border-color: rgba(15, 23, 42, 0.2);
            color: #0f172a;
            background: transparent;
        }
        .event-card .btn-outline-light:hover {
            background: rgba(59, 130, 246, 0.2);
        }
        [data-theme="dark"] .event-card .btn-outline-light:hover {
            background: rgba(59, 130, 246, 0.3);
            border-color: rgba(59, 130, 246, 0.5);
        }

    
    @media (max-width: 767.98px) {
        .events-hero {
            width: 100%;
            padding: 1.2rem 1rem;
            border-radius: 14px;
            max-width: 100%;
        }
        .events-hero,
        .events-hero * {
            min-width: 0;
        }
        .events-hero .row {
            row-gap: 1rem;
            --bs-gutter-x: 0;
            margin-inline: 0;
        }
        .events-hero .row > [class*="col-"] {
            padding-inline: 0;
        }
        .events-hero h1,
        .events-hero h2,
        .events-hero .fw-semibold {
            overflow-wrap: anywhere;
        }
        .showtime-overview {
            grid-template-columns: 1fr;
        }
        .showtime-quick-filters,
        .active-filter-bar {
            flex-wrap: wrap;
            overflow: visible;
            padding-bottom: 0;
            margin-inline: 0;
            scrollbar-width: none;
        }
        .showtime-quick-filters::-webkit-scrollbar,
        .active-filter-bar::-webkit-scrollbar {
            display: none;
        }
        .showtime-chip,
        .active-filter-chip {
            flex: 0 1 auto;
            white-space: nowrap;
        }
        .showtime-chip {
            font-size: 0.7rem;
            padding: 0.26rem 0.58rem;
        }
        .results-head {
            flex-direction: column;
        }
        .results-subbar {
            flex-direction: column;
            align-items: flex-start;
            padding: 0.9rem;
            border-radius: 14px;
        }
        .results-subbar .btn,
        .results-subbar .form-select,
        .results-subbar .form-control {
            width: 100%;
        }
        .event-card {
            grid-template-columns: 1fr;
            gap: 1rem;
            padding: 1rem;
            border-radius: 14px;
        }
        .event-card-head {
            flex-direction: column;
        }
        .event-card .poster-box {
            width: 100%;
            height: 200px;
        }
        .event-summary {
            grid-template-columns: 1fr;
        }
        .price-value { font-size: 1.5rem; }
        .filter-card {
            position: static;
            border-radius: 16px;
        }
        .filter-snapshot-grid {
            grid-template-columns: 1fr;
        }
        .filter-head {
            flex-direction: column;
            align-items: flex-start;
        }
    }
    @media (max-width: 575.98px) {
        .events-hero {
            padding: 1rem 0.9rem;
            border-radius: 12px;
        }
        .events-hero .d-flex.flex-wrap.gap-2 {
            gap: 0.4rem !important;
        }
        .events-hero .tag {
            font-size: 0.68rem;
            padding: 0.22rem 0.5rem;
        }
        .overview-card,
        .filter-snapshot,
        .results-subbar {
            padding: 0.85rem;
        }
        .results-title {
            font-size: 1.05rem;
        }
        .overview-value {
            font-size: 1.4rem;
        }
        .filter-card {
            padding: 1rem !important;
        }
        .event-card {
            padding: 0.9rem;
            gap: 0.85rem;
        }
        .event-card .poster-box {
            height: 180px;
        }
    }
</style>

@php
    $selectedVenue = collect($venues)->firstWhere('id', (int) $venueId);
    $eventCount = $events->count();
    $visibleVenueCount = $events->flatMap(fn ($item) => collect($item['venues'])->pluck('venue.id'))->filter()->unique()->count();
    $visibleSessionCount = $events->flatMap(fn ($item) => collect($item['venues'])->flatMap(fn ($group) => $group['jadwals']))->count();
@endphp

<div class="hero events-hero mb-4 fade-in">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="pill mb-3 d-inline-block">Events</span>
            <h1 class="display-6 mt-2 brand-title">Temukan Event Favoritmu Hari Ini.</h1>
            <p class="text-muted mt-3">Pilih kota, venue, lalu lakukan pemesanan di jam tayang yang paling pas. Sekali klik langsung lanjut pilih kelas tiket.</p>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <span class="tag">Trending</span>
                <span class="tag">Family Friendly</span>
                <span class="tag">Live Experience</span>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-card p-3">
                <div class="text-muted small">Tips cepat</div>
                <div class="fw-semibold">Login dulu supaya checkout otomatis</div>
                <div class="text-muted small mt-2">Sesi terbaru selalu muncul di atas.</div>
                <div class="showtime-quick-filters">
                    <a class="showtime-chip {{ empty($kota) ? 'active' : '' }}" href="{{ route('public.showtimes') }}">Semua Kota</a>
                    @foreach (collect($kotas)->take(3) as $kotaChip)
                        <a class="showtime-chip {{ $kotaChip === $kota ? 'active' : '' }}" href="{{ route('public.showtimes', ['kota' => $kotaChip]) }}">{{ $kotaChip }}</a>
                    @endforeach
                </div>
                @if (collect($genres)->isNotEmpty())
                    <div class="showtime-genre-strip">
                        <div class="text-muted small mb-2">Genre cepat</div>
                        <div class="showtime-quick-filters">
                            <a class="showtime-chip {{ empty($genre) ? 'active' : '' }}" href="{{ route('public.showtimes', array_filter(['kota' => $kota, 'venue_id' => $venueId])) }}">Semua Genre</a>
                            @foreach (collect($genres)->take(4) as $genreChip)
                                <a class="showtime-chip {{ $genreChip === $genre ? 'active' : '' }}" href="{{ route('public.showtimes', array_filter(['kota' => $kota, 'venue_id' => $venueId, 'genre' => $genreChip])) }}">{{ $genreChip }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="glass-card p-4 filter-card mb-4 mb-lg-0">
            <div class="filter-head">
                <div>
                    <div class="filter-title">Filter Event</div>
                    <div class="filter-copy">Pilih area yang paling dekat lalu lihat sesi yang masih tersedia.</div>
                </div>
                <span class="filter-status-badge">
                    <i class="bi bi-lightning-charge-fill"></i> Live
                </span>
            </div>
            <div class="filter-snapshot">
                <div class="filter-snapshot-label">Ringkasan pencarian</div>
                <div class="filter-snapshot-grid">
                    <div>
                        <div class="filter-snapshot-label">Kota</div>
                        <div class="filter-snapshot-value">{{ $kota ?: 'Semua kota' }}</div>
                    </div>
                    <div>
                        <div class="filter-snapshot-label">Venue</div>
                        <div class="filter-snapshot-value">{{ $selectedVenue?->nama ?: 'Semua venue' }}</div>
                    </div>
                </div>
            </div>
            <form method="get" action="{{ route('public.showtimes') }}">
                <div class="d-grid gap-3">
                    <div>
                        <label class="form-label">Kota</label>
                        <select class="form-select" name="kota">
                            <option value="">Semua Kota</option>
                            @foreach ($kotas as $item)
                                <option value="{{ $item }}" {{ $kota == $item ? 'selected' : '' }}>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Venue</label>
                        <select class="form-select" name="venue_id">
                            <option value="">Semua Venue</option>
                            @foreach ($venues as $venue)
                                <option value="{{ $venue->id }}" {{ (string) $venueId === (string) $venue->id ? 'selected' : '' }}>
                                    {{ $venue->nama }} - {{ $venue->kota }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Genre</label>
                        <select class="form-select" name="genre">
                            <option value="">Semua Genre</option>
                            @foreach ($genres as $genreItem)
                                <option value="{{ $genreItem }}" {{ $genre === $genreItem ? 'selected' : '' }}>
                                    {{ $genreItem }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary flex-grow-1" type="submit">Terapkan</button>
                        <a class="btn btn-outline-light flex-grow-1" href="{{ route('public.showtimes') }}">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="showtime-overview">
            <div class="overview-card">
                <div class="overview-label">Event Tersedia</div>
                <div class="overview-value">{{ number_format($eventCount) }}</div>
                <div class="overview-subtext">Pilihan event yang sesuai filter saat ini.</div>
            </div>
            <div class="overview-card">
                <div class="overview-label">Venue Aktif</div>
                <div class="overview-value">{{ number_format($visibleVenueCount) }}</div>
                <div class="overview-subtext">Venue yang masih punya sesi untuk dipesan.</div>
            </div>
            <div class="overview-card">
                <div class="overview-label">Total Sesi</div>
                <div class="overview-value">{{ number_format($visibleSessionCount) }}</div>
                <div class="overview-subtext">Sesi realtime yang siap dipilih user.</div>
            </div>
        </div>

        <div class="results-head">
            <div>
                <div class="results-title">Hasil pencarian jadwal event</div>
                <div class="results-copy">Tinjau event, bandingkan venue, lalu buka sesi yang paling pas untuk booking.</div>
            </div>
            <div class="active-filter-bar">
                <span class="active-filter-chip">
                    <i class="bi bi-collection-play"></i>
                    {{ $eventCount }} event
                </span>
                <span class="active-filter-chip">
                    <i class="bi bi-geo-alt"></i>
                    {{ $kota ?: 'Semua kota' }}
                </span>
                <span class="active-filter-chip">
                    <i class="bi bi-building"></i>
                    {{ $selectedVenue?->nama ?: 'Semua venue' }}
                </span>
                <span class="active-filter-chip">
                    <i class="bi bi-tags"></i>
                    {{ $genre ?: 'Semua genre' }}
                </span>
            </div>
        </div>
        <div class="results-subbar">
            <div class="results-subbar-copy">
                Menampilkan <strong>{{ number_format($eventCount) }} event</strong> dengan <strong>{{ number_format($visibleSessionCount) }} sesi aktif</strong> untuk area yang sedang Anda pilih.
            </div>
            <div class="active-filter-bar">
                <span class="active-filter-chip">
                    <i class="bi bi-ticket-perforated"></i>
                    e-Ticket siap booking
                </span>
                <span class="active-filter-chip">
                    <i class="bi bi-clock-history"></i>
                    Jadwal terurut terbaru
                </span>
            </div>
        </div>

        @if ($events->isEmpty())
            @include('components.empty-state', [
                'icon' => 'bi-calendar-x',
                'title' => 'Tidak Ada Event',
                'message' => 'Belum ada event untuk filter yang dipilih. Coba pilih kota atau venue lain.',
                'actionUrl' => route('public.showtimes'),
                'actionLabel' => 'Reset Filter'
            ])
        @else
            <div class="d-grid gap-4">
                @foreach ($events as $item)
                    <div class="event-card">
                        <div class="poster-box">
                            @if ($item['event']->poster_url)
                                <img src="{{ $item['event']->poster_url }}" alt="{{ $item['event']->judul }}">
                            @else
                                <div class="h-100 d-flex align-items-center justify-content-center text-muted">Poster</div>
                            @endif
                            <span class="event-poster-badge">Featured</span>
                        </div>
                        <div>
                            <div class="event-card-head">
                                <div>
                                    <div class="fw-semibold fs-5 event-title">{{ $item['event']->judul }}</div>
                                    <div class="event-meta">
                                        <span>{{ $item['event']->genre ?? '-' }}</span>
                                        <span>•</span>
                                        <span>{{ $item['event']->durasi }} menit</span>
                                        <span>•</span>
                                        <span>Rating {{ $item['event']->rating ?? '-' }}</span>
                                    </div>
                                    @if ($item['review_count'] > 0 || $item['wishlist_count'] > 0)
                                        <div class="event-meta mt-2" style="font-size: 0.85rem;">
                                            @if ($item['review_count'] > 0)
                                                <span title="{{ $item['review_count'] }} review terdapat">
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    {{ $item['review_avg_rating'] }}/5 ({{ $item['review_count'] }} review)
                                                </span>
                                            @endif
                                            @if ($item['wishlist_count'] > 0 && $item['review_count'] > 0)
                                                <span>•</span>
                                            @endif
                                            @if ($item['wishlist_count'] > 0)
                                                <span title="Pengguna yang ingin menonton event ini">
                                                    <i class="bi bi-heart-fill text-danger"></i>
                                                    {{ number_format($item['wishlist_count']) }} ingin nonton
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                <div class="text-end price-box">
                                    @php
                                        $allJadwal = collect($item['venues'])->flatMap(fn ($group) => $group['jadwals']);
                                        $minHargaDasar = (int) ($allJadwal->min('harga_tiket') ?? 0);
                                        $minHargaDisplay = $minHargaDasar;
                                    @endphp
                                    <div class="price-label">Mulai dari (Economy)</div>
                                    <div class="fw-semibold price-value">Rp {{ number_format($minHargaDisplay, 0, ',', '.') }}</div>
                                </div>
                            </div>

                            <div class="event-section-label">
                                <i class="bi bi-stars"></i>
                                Highlight experience
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <span class="tag">Kelas VIP</span>
                                <span class="tag">e-Ticket</span>
                                <span class="tag">Kapasitas Real-Time</span>
                            </div>

                            @php
                                $detailId = 'eventDetail' . ($item['event']->id ?? $loop->index);
                                $totalVenue = collect($item['venues'])->count();
                                $totalSesi = collect($item['venues'])->flatMap(fn ($g) => $g['jadwals'])->count();
                            @endphp
                            <div class="event-summary">
                                <div class="event-summary-card">
                                    <div class="event-summary-label">Venue</div>
                                    <div class="event-summary-value">{{ $totalVenue }} lokasi</div>
                                </div>
                                <div class="event-summary-card">
                                    <div class="event-summary-label">Sesi</div>
                                    <div class="event-summary-value">{{ $totalSesi }} jadwal</div>
                                </div>
                                <div class="event-summary-card">
                                    <div class="event-summary-label">Booking</div>
                                    <div class="event-summary-value">Instan & digital</div>
                                </div>
                            </div>

                            <div class="event-cta-row">
                                <div class="event-cta-copy">
                                    Buka sesi untuk lihat waktu tayang dan lanjut ke login user sebelum checkout.
                                </div>
                                <button class="btn btn-sm btn-outline-light detail-toggle"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#{{ $detailId }}"
                                        aria-expanded="false"
                                        aria-controls="{{ $detailId }}">
                                    <span>Lihat Jadwal</span>
                                    <span class="detail-icon">▾</span>
                                </button>
                            </div>

                            <div class="collapse event-sessions mt-3" id="{{ $detailId }}">
                                <div class="d-grid gap-3">
                                    @foreach ($item['venues'] as $group)
                                        <div class="venue-card">
                                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                                <div>
                                                    <div class="fw-semibold">{{ $group['venue']?->nama ?? 'Venue' }}</div>
                                                    <div class="text-muted small">{{ $group['venue']?->kota ?? '' }}</div>
                                                    <div class="venue-meta">
                                                        <span class="venue-meta-chip">
                                                            <i class="bi bi-calendar2-check"></i>
                                                            {{ count($group['jadwals']) }} sesi
                                                        </span>
                                                        <span class="venue-meta-chip">
                                                            <i class="bi bi-phone"></i>
                                                            E-ticket
                                                        </span>
                                                    </div>
                                                </div>
                                                @php
                                                    $venue = $group['venue'];
                                                    $mapUrl = null;
                                                    if ($venue) {
                                                        if ($venue->latitude && $venue->longitude) {
                                                            $mapUrl = 'https://www.google.com/maps?q=' . $venue->latitude . ',' . $venue->longitude;
                                                        } else {
                                                            $query = trim(($venue->nama ?? '') . ' ' . ($venue->kota ?? ''));
                                                            $mapUrl = $query ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($query) : null;
                                                        }
                                                    }
                                                @endphp
                                                @if ($mapUrl)
                                                    <a class="btn btn-sm btn-outline-light" target="_blank" rel="noreferrer" href="{{ $mapUrl }}">
                                                        <i class="bi bi-geo-alt me-1"></i>Maps
                                                    </a>
                                                @endif
                                            </div>
                                            <div class="session-grid">
                                                @foreach ($group['jadwals'] as $jadwal)
                                                    @if (!empty($jadwal->is_sold_out))
                                                        <span class="sold-out-chip">
                                                            {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('D, d M') }} • {{ $jadwal->jam_mulai }} • SOLD OUT
                                                        </span>
                                                    @else
                                                        <a class="time-chip" href="{{ route('user.login') }}?redirect={{ urlencode(route('user.bookings.create', ['jadwal_id' => $jadwal->id])) }}">
                                                            {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('D, d M') }} • {{ $jadwal->jam_mulai }}
                                                        </a>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
