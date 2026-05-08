@extends('user.layouts.app')

@section('content')
@php
    $wishlistCount = $wishlists->count();
@endphp

<style>
    .wishlist-shell {
        display: grid;
        gap: 1.25rem;
    }
    .wishlist-hero {
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(148, 163, 184, 0.16);
        border-radius: 30px;
        padding: clamp(1.25rem, 2vw, 2rem);
        background:
            radial-gradient(circle at 82% 18%, rgba(56, 189, 248, 0.1), transparent 24%),
            radial-gradient(circle at 18% 0%, rgba(59, 130, 246, 0.12), transparent 26%),
            linear-gradient(145deg, rgba(8, 18, 38, 0.98), rgba(11, 23, 43, 0.94));
        box-shadow: 0 26px 50px rgba(2, 6, 23, 0.24);
    }
    [data-theme="light"] .wishlist-hero {
        background:
            radial-gradient(circle at 82% 18%, rgba(56, 189, 248, 0.2), transparent 24%),
            radial-gradient(circle at 18% 0%, rgba(59, 130, 246, 0.14), transparent 26%),
            linear-gradient(145deg, #f8fbff, #e9f1ff);
        box-shadow: 0 18px 38px rgba(37, 99, 235, 0.1);
    }
    .wishlist-hero::after {
        content: "";
        position: absolute;
        right: -60px;
        bottom: -90px;
        width: 220px;
        height: 220px;
        border-radius: 999px;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.18), transparent 64%);
        pointer-events: none;
    }
    .wishlist-hero-copy {
        position: relative;
        z-index: 1;
    }
    .wishlist-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        border-radius: 999px;
        padding: 0.38rem 0.82rem;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        background: rgba(59, 130, 246, 0.16);
        border: 1px solid rgba(125, 211, 252, 0.28);
        color: #bfdbfe;
    }
    [data-theme="light"] .wishlist-kicker {
        color: #1d4ed8;
        background: rgba(59, 130, 246, 0.1);
        border-color: rgba(59, 130, 246, 0.2);
    }
    .wishlist-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(2rem, 3.4vw, 3.2rem);
        line-height: 1.05;
        margin: 0.95rem 0 0.55rem;
        color: #f8fbff;
        letter-spacing: -0.04em;
        font-weight: 800;
    }
    [data-theme="light"] .wishlist-title {
        color: #0f172a;
    }
    .wishlist-subtitle {
        max-width: 620px;
        font-size: 1rem;
        color: rgba(226, 232, 240, 0.82);
        margin-bottom: 0;
    }
    [data-theme="light"] .wishlist-subtitle {
        color: #526277;
    }
    .wishlist-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
        margin-top: 1.4rem;
        max-width: 420px;
    }
    .wishlist-stat {
        border-radius: 20px;
        padding: 0.9rem 1rem;
        border: 1px solid rgba(148, 163, 184, 0.14);
        background: rgba(255, 255, 255, 0.06);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }
    [data-theme="light"] .wishlist-stat {
        background: rgba(255, 255, 255, 0.7);
        border-color: rgba(59, 130, 246, 0.14);
    }
    .wishlist-stat .value {
        display: block;
        font-size: 1.2rem;
        font-weight: 700;
        color: #f8fbff;
    }
    [data-theme="light"] .wishlist-stat .value {
        color: #0f172a;
    }
    .wishlist-stat .label {
        display: block;
        margin-top: 0.2rem;
        font-size: 0.78rem;
        color: rgba(226, 232, 240, 0.72);
    }
    [data-theme="light"] .wishlist-stat .label {
        color: #64748b;
    }
    .wishlist-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        justify-content: flex-end;
        align-items: flex-start;
        position: relative;
        z-index: 1;
    }
    .wishlist-secondary-btn {
        border-radius: 999px;
        padding-inline: 1rem;
        border-color: rgba(148, 163, 184, 0.3);
        background: rgba(255, 255, 255, 0.08);
        color: #f8fbff;
    }
    [data-theme="light"] .wishlist-secondary-btn {
        background: rgba(255, 255, 255, 0.72);
        color: #0f172a;
    }
    .wishlist-toolbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.8rem;
        padding: 0.95rem 1rem;
        border-radius: 20px;
        border: 1px solid rgba(148, 163, 184, 0.16);
        background: color-mix(in srgb, var(--ct-surface) 98%, #1d4ed8 2%);
    }
    .wishlist-toolbar-copy {
        color: var(--ct-muted);
        font-size: 0.9rem;
    }
    .wishlist-toolbar-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
    }
    .wishlist-toolbar-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border-radius: 999px;
        padding: 0.3rem 0.68rem;
        font-size: 0.74rem;
        color: var(--ct-primary);
        background: rgba(59, 130, 246, 0.1);
        border: 1px solid rgba(59, 130, 246, 0.16);
    }
    .wishlist-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }
    .wishlist-card {
        position: relative;
        height: 100%;
        overflow: hidden;
        border-radius: 26px;
        border: 1px solid rgba(148, 163, 184, 0.16);
        background:
            linear-gradient(160deg, color-mix(in srgb, var(--ct-surface) 98%, #1d4ed8 2%), var(--ct-surface));
        box-shadow: 0 18px 34px rgba(15, 23, 42, 0.08);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .wishlist-card:hover {
        transform: translateY(-5px);
        border-color: rgba(148, 163, 184, 0.24);
        box-shadow: 0 24px 42px rgba(15, 23, 42, 0.12);
    }
    .wishlist-card-body {
        display: grid;
        grid-template-columns: 152px minmax(0, 1fr);
        min-height: 100%;
    }
    .wishlist-poster {
        position: relative;
        min-height: 100%;
        background: rgba(15, 23, 42, 0.16);
    }
    .wishlist-poster::after {
        content: "";
        position: absolute;
        inset: auto 0 0 0;
        height: 42%;
        background: linear-gradient(180deg, transparent, rgba(2, 6, 23, 0.55));
        pointer-events: none;
    }
    .wishlist-poster img {
        width: 100%;
        height: 100%;
        min-height: 100%;
        object-fit: cover;
        display: block;
    }
    .wishlist-poster-fallback {
        display: grid;
        place-items: center;
        width: 100%;
        height: 100%;
        min-height: 100%;
        color: #93c5fd;
        background:
            radial-gradient(circle at 30% 20%, rgba(59, 130, 246, 0.22), transparent 28%),
            linear-gradient(145deg, rgba(15, 23, 42, 0.95), rgba(30, 41, 59, 0.9));
    }
    .wishlist-poster-badge {
        position: absolute;
        left: 12px;
        top: 12px;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border-radius: 999px;
        padding: 0.3rem 0.65rem;
        font-size: 0.72rem;
        font-weight: 700;
        background: rgba(15, 23, 42, 0.72);
        color: #f8fafc;
        border: 1px solid rgba(148, 163, 184, 0.2);
        backdrop-filter: blur(10px);
    }
    .wishlist-poster-badge.is-finished {
        background: rgba(127, 29, 29, 0.82);
        border-color: rgba(248, 113, 113, 0.25);
        color: #fecaca;
    }
    .wishlist-content {
        display: flex;
        flex-direction: column;
        padding: 1.15rem 1.15rem 1rem;
        min-width: 0;
    }
    .wishlist-topline {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.8rem;
    }
    .wishlist-genre {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border-radius: 999px;
        padding: 0.28rem 0.72rem;
        background: rgba(59, 130, 246, 0.1);
        border: 1px solid rgba(59, 130, 246, 0.16);
        color: var(--ct-primary);
        font-size: 0.74rem;
        font-weight: 700;
    }
    .wishlist-remove-btn {
        width: 40px;
        height: 40px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(239, 68, 68, 0.18);
        background: rgba(239, 68, 68, 0.08);
        color: #ef4444;
        transition: all 0.2s ease;
    }
    .wishlist-remove-btn:hover {
        background: rgba(239, 68, 68, 0.16);
        border-color: rgba(239, 68, 68, 0.32);
        color: #dc2626;
    }
    .wishlist-event-title {
        font-size: 1.15rem;
        line-height: 1.35;
        font-weight: 700;
        margin-bottom: 0.55rem;
        color: var(--ct-text);
    }
    .wishlist-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.85rem;
        margin-bottom: 0.7rem;
        color: var(--ct-muted);
        font-size: 0.84rem;
    }
    .wishlist-meta span {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .wishlist-meta i {
        color: #60a5fa;
    }
    .wishlist-note {
        color: var(--ct-muted);
        font-size: 0.88rem;
        line-height: 1.55;
        margin-bottom: 1rem;
        min-height: 2.8em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .wishlist-footer {
        margin-top: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .wishlist-date {
        font-size: 0.76rem;
        color: var(--ct-muted);
    }
    .wishlist-open-btn {
        border-radius: 999px;
        padding-inline: 1rem;
    }
    .wishlist-empty {
        position: relative;
        overflow: hidden;
        min-height: 420px;
        border-radius: 24px;
        border: 1px dashed rgba(96, 165, 250, 0.28);
        background:
            radial-gradient(circle at 50% 0%, rgba(59, 130, 246, 0.14), transparent 32%),
            linear-gradient(160deg, color-mix(in srgb, var(--ct-surface) 96%, #1d4ed8 4%), var(--ct-surface));
        display: grid;
        place-items: center;
        text-align: center;
        padding: 2rem;
    }
    .wishlist-empty::before,
    .wishlist-empty::after {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        border-radius: 999px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.12), transparent 65%);
        pointer-events: none;
    }
    .wishlist-empty::before {
        top: -40px;
        left: -30px;
    }
    .wishlist-empty::after {
        right: -40px;
        bottom: -60px;
    }
    .wishlist-empty-inner {
        position: relative;
        z-index: 1;
        max-width: 500px;
    }
    .wishlist-empty-icon {
        width: 96px;
        height: 96px;
        margin: 0 auto 1.1rem;
        border-radius: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2.4rem;
        color: #7dd3fc;
        background: rgba(59, 130, 246, 0.12);
        border: 1px solid rgba(125, 211, 252, 0.22);
        box-shadow: 0 14px 30px rgba(37, 99, 235, 0.12);
    }
    .wishlist-empty-title {
        font-size: clamp(1.5rem, 2.6vw, 2.1rem);
        font-weight: 700;
        margin-bottom: 0.55rem;
        color: var(--ct-text);
    }
    .wishlist-empty-copy {
        color: var(--ct-muted);
        font-size: 1rem;
        line-height: 1.65;
        margin: 0 auto 1.25rem;
        max-width: 440px;
    }
    .wishlist-empty-actions {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    .wishlist-empty-tip {
        margin-top: 1rem;
        font-size: 0.8rem;
        color: var(--ct-muted);
    }
    @media (max-width: 991.98px) {
        .wishlist-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 767.98px) {
        .wishlist-hero {
            border-radius: 18px;
        }
        .wishlist-hero .row {
            gap: 1.25rem 0;
        }
        .wishlist-meta-grid {
            max-width: none;
        }
        .wishlist-hero-actions {
            justify-content: flex-start;
        }
        .wishlist-toolbar {
            align-items: flex-start;
        }
        .wishlist-card {
            border-radius: 18px;
        }
        .wishlist-card-body {
            grid-template-columns: 1fr;
        }
        .wishlist-poster {
            min-height: 240px;
        }
        .wishlist-content {
            padding: 1rem;
        }
        .wishlist-footer {
            flex-direction: column;
            align-items: stretch;
        }
        .wishlist-open-btn,
        .wishlist-remove-btn {
            width: 100%;
        }
        .wishlist-remove-btn {
            border-radius: 12px;
            height: 44px;
        }
        .wishlist-empty {
            min-height: 360px;
            padding: 1.5rem 1rem;
        }
    }
</style>

<div class="wishlist-shell">
    <section class="wishlist-hero">
        <div class="row g-4 align-items-start">
            <div class="col-lg-8 wishlist-hero-copy">
                <span class="wishlist-kicker"><i class="bi bi-heart-pulse"></i> Koleksi Favorit</span>
                <h1 class="wishlist-title">Wishlist Saya</h1>
                <p class="wishlist-subtitle">Simpan event yang menarik buat kamu, pantau lagi nanti, dan kembali ke wishlist saat sudah siap pesan tiket.</p>

                <div class="wishlist-meta-grid">
                    <div class="wishlist-stat">
                        <span class="value">{{ $wishlists->total() }}</span>
                        <span class="label">Total Tersimpan</span>
                    </div>
                    <div class="wishlist-stat">
                        <span class="value">{{ $wishlistCount > 0 ? 'Aktif' : 'Kosong' }}</span>
                        <span class="label">Status Wishlist</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="wishlist-hero-actions">
                    <a class="btn btn-primary" href="{{ route('public.showtimes') }}">
                        <i class="bi bi-search me-1"></i>Jelajahi Event
                    </a>
                    <a class="btn btn-outline-light wishlist-secondary-btn" href="{{ route('user.bookings.create') }}">
                        <i class="bi bi-ticket-perforated me-1"></i>Pesan Tiket
                    </a>
                </div>
            </div>
        </div>
    </section>

    @if($wishlists->count() > 0)
        <section class="wishlist-toolbar">
            <div class="wishlist-toolbar-copy">
                Buka detail event yang sudah kamu simpan, lalu lanjut booking saat jadwal dan venue sudah cocok.
            </div>
            <div class="wishlist-toolbar-chips">
                <span class="wishlist-toolbar-chip"><i class="bi bi-heart"></i>{{ number_format($wishlists->total()) }} favorit</span>
                <span class="wishlist-toolbar-chip"><i class="bi bi-ticket-perforated"></i>Siap lanjut booking</span>
            </div>
        </section>
        <section class="wishlist-grid">
            @foreach($wishlists as $wishlist)
                @php
                    $event = $wishlist->event;
                    $isFinished = false;
                    if ($event && $event->relationLoaded('jadwals') && $event->jadwals->isNotEmpty()) {
                        $isFinished = $event->jadwals->every(fn ($jadwal) => $jadwal->isPast());
                    }
                @endphp
                <article class="wishlist-card">
                    <div class="wishlist-card-body">
                        <div class="wishlist-poster">
                            @if($event?->poster_url)
                                <img src="{{ $event->poster_url }}" alt="{{ $event->judul }}">
                            @else
                                <div class="wishlist-poster-fallback">
                                    <i class="bi bi-image fs-1"></i>
                                </div>
                            @endif
                            <span class="wishlist-poster-badge {{ $isFinished ? 'is-finished' : '' }}">
                                <i class="bi {{ $isFinished ? 'bi-hourglass-split' : 'bi-bookmark-heart' }}"></i>
                                {{ $isFinished ? 'Selesai' : 'Tersimpan' }}
                            </span>
                        </div>
                        <div class="wishlist-content">
                            <div class="wishlist-topline">
                                <span class="wishlist-genre">{{ $event?->genre ?: 'Event' }}</span>
                                <form method="post" action="{{ route('user.wishlists.destroy', $event) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="wishlist-remove-btn" onclick="return confirm('Hapus dari wishlist?')" aria-label="Hapus dari wishlist">
                                        <i class="bi bi-heart-fill"></i>
                                    </button>
                                </form>
                            </div>

                            <h2 class="wishlist-event-title">{{ $event?->judul }}</h2>

                            <div class="wishlist-meta">
                                <span><i class="bi bi-clock"></i>{{ $event?->durasi ?? '-' }} menit</span>
                                @if($event?->rating)
                                    <span><i class="bi bi-star-fill"></i>{{ $event->rating }}</span>
                                @endif
                            </div>

                            <p class="wishlist-note">{{ \Illuminate\Support\Str::limit($event?->deskripsi ?: 'Event ini sudah kamu simpan ke wishlist. Buka detailnya untuk cek sesi yang masih tersedia, lokasi, dan informasi lengkap lainnya.', 120) }}</p>

                            <div class="wishlist-footer">
                                <div class="wishlist-date">Disimpan di wishlist - {{ $wishlist->created_at?->translatedFormat('d M Y') ?? '-' }}</div>
                                <a href="{{ route('user.events.show', $event) }}" class="btn btn-outline-primary wishlist-open-btn">
                                    <i class="bi bi-eye me-1"></i>Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    @else
        <section class="wishlist-empty">
            <div class="wishlist-empty-inner">
                <div class="wishlist-empty-icon">
                    <i class="bi bi-heart"></i>
                </div>
                <h2 class="wishlist-empty-title">Wishlist kamu masih kosong</h2>
                <p class="wishlist-empty-copy">Belum ada event yang kamu simpan. Mulai jelajahi event yang akan datang, lalu tambahkan yang menarik ke wishlist supaya lebih mudah ditemukan lagi nanti.</p>
                <div class="wishlist-empty-actions">
                    <a href="{{ route('public.showtimes') }}" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>Cari Event
                    </a>
                    <a href="{{ route('user.dashboard') }}" class="btn btn-outline-light">
                        <i class="bi bi-house-door me-1"></i>Kembali ke Beranda
                    </a>
                </div>
                <div class="wishlist-empty-tip">Tip: tekan ikon hati pada event yang kamu suka untuk menyimpannya di sini.</div>
            </div>
        </section>
    @endif

    @if($wishlists->hasPages())
        <div class="mt-2">
            {{ $wishlists->links() }}
        </div>
    @endif
</div>
@endsection
