@extends('user.layouts.app')

@section('content')
@php
    $ua = strtolower((string) request()->userAgent());
    $isMobileClient = str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone');
    $featuredEventsView = $isMobileClient ? collect($featuredEvents)->take(3)->values()->all() : $featuredEvents;
    $upcomingEventsView = $isMobileClient ? collect($upcomingEvents)->take(3)->values()->all() : $upcomingEvents;
    $popularEventsView = $isMobileClient ? collect($popularEvents)->take(3)->values()->all() : $popularEvents;
    $cityHighlightsView = $isMobileClient ? collect($cityHighlights)->take(4)->values()->all() : $cityHighlights;
    $previewItemsView = $isMobileClient ? [] : $previewItems;
    $quickCitiesView = $isMobileClient ? collect($quickCities ?? [])->take(4)->values()->all() : ($quickCities ?? []);
@endphp
<section class="landing-shell bg-luminous fade-in">
    <section class="public-hero section-block reveal hero-section">
        @php
            $heroPreview = collect($previewItemsView)->first() ?? collect($previewItems)->first();
            $curatedHeroImagePath = public_path('images/landing-concert-crowd.jpg');
            $curatedHeroImage = is_file($curatedHeroImagePath)
                ? asset('images/landing-concert-crowd.jpg') . '?v=' . filemtime($curatedHeroImagePath)
                : null;
            $heroImage = $curatedHeroImage
                ?? $heroPreview['poster']
                ?? $heroPreview['src']
                ?? collect($featuredEvents)->first()['poster']
                ?? asset('images/landing-light-festival.jpg');
            $heroFocusEvent = collect($upcomingEvents)->first() ?? collect($popularEvents)->first();
            $heroFocusCity = collect($cityHighlights)->first();
        @endphp
        <div class="hero-video has-fallback" style="background-image: url('{{ $heroImage }}');"></div>
        <div class="row g-5 align-items-start">
            <div class="col-xl-7">
                <span class="hero-pill">
                    <i class="bi bi-dot"></i>Eventix &bull; Pemesanan Resmi
                </span>
                <h1 class="hero-title mt-4 mb-4">Pesan Tiket Event Cepat, Rapi, dan Bebas Antre.</h1>
                
                {{-- Search Bar Component --}}
                @include('components.search-bar', [
                    'placeholder' => 'Cari event favoritmu...',
                    'action' => route('public.showtimes')
                ])
                
                <div class="action-group d-flex flex-wrap gap-3 mb-4 mt-4">
                    <a class="btn btn-primary btn-lg" href="{{ route('public.showtimes') }}">
                        <i class="bi bi-calendar-event me-2"></i>Lihat Jadwal
                    </a>
                    <a class="btn btn-outline-light btn-lg" href="{{ route('user.login') }}">
                        <i class="bi bi-person me-2"></i>Login User
                    </a>
                    <a class="btn btn-outline-light btn-lg" href="{{ route('user.register') }}">
                        <i class="bi bi-person-plus me-2"></i>Daftar
                    </a>
                    <a class="btn btn-outline-light btn-lg btn-admin" href="{{ route('admin.login') }}">
                        <i class="bi bi-shield-lock me-2"></i>Admin
                    </a>
                </div>
                <p class="hero-copy mb-0">
                    Nikmati pengalaman pemesanan tiket yang modern dan efisien untuk berbagai event.
                    Kelola reservasi Anda dengan mudah dan dapatkan tiket digital langsung di genggaman.
                </p>
                <div class="trust-row mt-4">
                    <span class="trust-chip"><i class="bi bi-shield-check"></i>Transaksi Aman</span>
                    <span class="trust-chip"><i class="bi bi-lightning-charge"></i>Konfirmasi Cepat</span>
                    <span class="trust-chip"><i class="bi bi-qr-code-scan"></i>E-ticket Instan</span>
                </div>
                @if (!empty($quickCitiesView))
                    <div class="quick-filter mt-4">
                        <span class="quick-label">Kota Populer:</span>
                        <div class="quick-chips">
                            <a class="quick-chip" href="{{ route('public.showtimes') }}">Semua</a>
                            @foreach ($quickCitiesView as $city)
                                <a class="quick-chip" href="{{ route('public.showtimes', ['kota' => $city]) }}">{{ \Illuminate\Support\Str::title($city) }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-xl-5">
                <div class="hero-stat-card">
                    <div class="d-flex align-items-center justify-content-between mb-4 hero-stat-headline">
                        <h2 class="mb-0 fs-3 fw-semibold">
                            <span class="status-dot"></span>Eventix Live
                        </h2>
                        <span class="hero-badge">Aktif</span>
                    </div>
                    <div class="row g-3 text-center hero-stat-grid">
                        <div class="col-6">
                            <div class="hero-stat-unit">
                                <div class="hero-stat-icon"><i class="bi bi-ticket-perforated"></i></div>
                                <div>
                                    <div class="hero-stat-number stat-blue">{{ $stats['events'] }}</div>
                                    <div class="hero-stat-label">Event Tersedia</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="hero-stat-unit">
                                <div class="hero-stat-icon"><i class="bi bi-geo-alt"></i></div>
                                <div>
                                    <div class="hero-stat-number stat-cyan">{{ $stats['venues'] ?? 0 }}</div>
                                    <div class="hero-stat-label">Venue Aktif</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="hero-stat-unit">
                                <div class="hero-stat-icon"><i class="bi bi-easel"></i></div>
                                <div>
                                    <div class="hero-stat-number stat-violet">{{ $stats['studios'] }}</div>
                                    <div class="hero-stat-label">Studio / Panggung</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="hero-stat-unit">
                                <div class="hero-stat-icon"><i class="bi bi-calendar-event"></i></div>
                                <div>
                                    <div class="hero-stat-number stat-blue">{{ $stats['jadwals'] }}</div>
                                    <div class="hero-stat-label">Sesi Siap Booking</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="hero-separator">
                    <p class="hero-stat-copy mb-0">Sistem real-time yang membantu mengelola event dengan efisien.</p>
                </div>
                <div class="hero-spotlight-card mt-4">
                    <div class="hero-spotlight-media" style="background-image: url('{{ $heroImage }}');"></div>
                    <div class="hero-spotlight-overlay"></div>
                    <div class="hero-spotlight-body">
                        <div class="hero-spotlight-kicker">Spotlight Hari Ini</div>
                        <h3>{{ $heroFocusEvent['judul'] ?? ($heroPreview['title'] ?? 'Preview Eventix') }}</h3>
                        <p class="mb-0">{{ $heroFocusEvent['venue'] ?? ($heroPreview['subtitle'] ?? 'Temukan event aktif, pilih sesi favoritmu, lalu lanjut booking dalam satu alur.') }}</p>
                        <div class="hero-spotlight-meta">
                            <span><i class="bi bi-calendar3"></i>{{ $heroFocusEvent['tanggal'] ?? 'Sesi aktif setiap hari' }}</span>
                            <span><i class="bi bi-geo-alt"></i>{{ \Illuminate\Support\Str::title($heroFocusEvent['kota'] ?? ($heroFocusCity['kota'] ?? 'Multi kota')) }}</span>
                        </div>
                    </div>
                </div>
                <div class="hero-mini-grid mt-4">
                    <div class="hero-mini-card">
                        <div class="hero-mini-label">Kota Paling Ramai</div>
                        <div class="hero-mini-value">{{ \Illuminate\Support\Str::title($heroFocusCity['kota'] ?? 'Jakarta') }}</div>
                        <div class="hero-mini-copy">{{ number_format($heroFocusCity['total_sessions'] ?? 0) }} sesi aktif siap dipilih.</div>
                    </div>
                    <div class="hero-mini-card">
                        <div class="hero-mini-label">Promo Siap Diklaim</div>
                        <div class="hero-mini-value">{{ count($promoVouchers) }}</div>
                        <div class="hero-mini-copy">Voucher aktif untuk user baru dan loyal.</div>
                    </div>
                </div>
                @if (!empty($promoVouchers) && !$isMobileClient)
                    <div class="promo-stack mt-4">
                        @foreach ($promoVouchers as $promo)
                            <div class="promo-card">
                                <div class="promo-head">
                                    <span class="promo-badge">Promo</span>
                                    <span class="promo-value">{{ $promo['value'] }}</span>
                                </div>
                                <div class="promo-title">{{ $promo['name'] ?? 'Voucher Eventix' }}</div>
                                <div class="promo-code">
                                    <span>Kode:</span>
                                    <strong>{{ $promo['code'] }}</strong>
                                </div>
                                @if (!empty($promo['cap']))
                                    <div class="promo-cap">{{ $promo['cap'] }}</div>
                                @endif
                                <div class="promo-footer">
                                    <span>Berlaku s.d. {{ $promo['valid_until'] ?? '-' }}</span>
                                    <a href="{{ route('user.register') }}" class="btn btn-outline-light btn-sm">Klaim</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="section-block reveal steps-section">
        <div class="section-head text-center mb-4">
            <h2 class="section-title">Tiga langkah, tiket langsung aman di inbox.</h2>
            <p class="section-subtitle">Pilih event, pilih sesi, dan bayar sekali. Sistem kami mengurus sisanya.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-card-top">
                        <div class="step-index">01</div>
                        <div class="step-icon"><i class="bi bi-search"></i></div>
                    </div>
                    <h3>Pilih Event & Venue</h3>
                    <p class="mb-0">Filter kota, venue, dan tanggal yang paling pas untukmu.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-card-top">
                        <div class="step-index">02</div>
                        <div class="step-icon"><i class="bi bi-ticket-perforated"></i></div>
                    </div>
                    <h3>Pilih Sesi & Kelas</h3>
                    <p class="mb-0">Lihat ketersediaan kursi dan detail kelas tiket secara realtime.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-card-top">
                        <div class="step-index">03</div>
                        <div class="step-icon"><i class="bi bi-qr-code-scan"></i></div>
                    </div>
                    <h3>Bayar & Terima E-Ticket</h3>
                    <p class="mb-0">Unggah bukti pembayaran, tiket langsung siap dipakai.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-block reveal trend-section">
        <div class="trend-card">
            <div>
                <span class="section-kicker">Trend Live</span>
                <h2 class="trend-title">Pemesanan terus bergerak real-time.</h2>
                <p class="trend-subtitle">Pantau aktivitas booking untuk event favoritmu.</p>
            </div>
            <div class="trend-stat">
                <div class="trend-value" data-trend-count>{{ $stats['jadwals'] }}</div>
                <div class="trend-label">Sesi aktif hari ini</div>
            </div>
        </div>
    </section>

    @if (!empty($featuredEventsView))
        <section class="section-block reveal featured-section">
            <div class="section-head text-center mb-4">
                <span class="section-kicker featured-kicker">Pilihan Minggu Ini</span>
                <h2 class="section-title">Featured Events yang lagi hype.</h2>
                <p class="section-subtitle">Kurasi event terpopuler dengan visual, genre, dan durasi yang lengkap.</p>
            </div>
            @php $hasFeaturedCarousel = count($featuredEventsView) > 1; @endphp
            <div class="featured-wrap featured-wrap--overlay">
                @if ($hasFeaturedCarousel)
                    <button class="featured-nav" type="button" data-featured-nav="prev" aria-label="Sebelumnya">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                @endif
                <div class="featured-track {{ $hasFeaturedCarousel ? '' : 'is-single' }}" id="featuredTrack">
                    @foreach ($featuredEventsView as $event)
                        <article class="featured-card">
                            <div class="featured-media" style="background-image: url('{{ $event['poster'] }}');"></div>
                            <div class="featured-body">
                                <div class="featured-title">{{ $event['judul'] }}</div>
                                <div class="featured-meta">
                                    <span><i class="bi bi-tags"></i>{{ $event['genre'] ?? 'Event' }}</span>
                                    <span><i class="bi bi-clock"></i>{{ $event['durasi'] ?? 0 }} menit</span>
                                    <span><i class="bi bi-shield-check"></i>{{ $event['rating'] ?? 'SU' }}</span>
                                </div>
                                <a class="btn btn-outline-light btn-sm" href="{{ route('public.showtimes') }}">
                                    Lihat Jadwal
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
                @if ($hasFeaturedCarousel)
                    <button class="featured-nav" type="button" data-featured-nav="next" aria-label="Berikutnya">
                        <i class="bi bi-arrow-right"></i>
                    </button>
                @endif
            </div>
        </section>
    @endif

    @if (!empty($upcomingEventsView))
        <section class="section-block reveal upcoming-section">
            <div class="section-head text-center mb-4">
                <h2 class="section-title">Jadwal paling dekat dengan lokasi terbaik.</h2>
                <p class="section-subtitle">Sesi terdekat yang siap dipesan hari ini.</p>
            </div>
            @php $hasUpcomingCarousel = count($upcomingEventsView) > 1; @endphp
            <div class="carousel-wrap upcoming-wrap">
                @if ($hasUpcomingCarousel)
                    <button class="featured-nav carousel-nav" type="button" data-upcoming-nav="prev" aria-label="Sebelumnya">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                @endif
                <div class="upcoming-track {{ $hasUpcomingCarousel ? '' : 'is-single' }}" id="upcomingTrack">
                    @foreach ($upcomingEventsView as $event)
                        <article class="upcoming-card">
                            <div class="upcoming-media" style="background-image: url('{{ $event['poster'] }}');"></div>
                            <div class="upcoming-body">
                                <div class="upcoming-title">{{ $event['judul'] }}</div>
                                <div class="upcoming-meta">
                                    <span><i class="bi bi-geo-alt"></i>{{ isset($event['kota']) ? \Illuminate\Support\Str::title($event['kota']) : '-' }}</span>
                                    <span><i class="bi bi-calendar3"></i>{{ $event['tanggal'] ?? '-' }}</span>
                                </div>
                                <div class="upcoming-meta">
                                    <span><i class="bi bi-building"></i>{{ $event['venue'] ?? '-' }}</span>
                                    <span><i class="bi bi-clock"></i>{{ $event['jam_mulai'] ?? '-' }}</span>
                                </div>
                                <div class="upcoming-actions">
                                    <span class="upcoming-chip">{{ $event['rating'] ?? 'SU' }}</span>
                                    <a class="btn btn-outline-light btn-sm" href="{{ route('public.showtimes') }}">Lihat Jadwal</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                @if ($hasUpcomingCarousel)
                    <button class="featured-nav carousel-nav" type="button" data-upcoming-nav="next" aria-label="Berikutnya">
                        <i class="bi bi-arrow-right"></i>
                    </button>
                @endif
            </div>
        </section>
    @endif

    @if (!empty($popularEventsView))
        <section class="section-block reveal popular-section">
            <div class="section-head text-center mb-4">
                <span class="section-kicker">Paling Laris</span>
                <h2 class="section-title">Event dengan pemesanan tertinggi.</h2>
                <p class="section-subtitle">Pilihan terbaik berdasarkan jumlah booking terbaru.</p>
            </div>
            @php $hasPopularCarousel = count($popularEventsView) > 1; @endphp
            <div class="carousel-wrap popular-wrap">
                @if ($hasPopularCarousel)
                    <button class="featured-nav carousel-nav" type="button" data-popular-nav="prev" aria-label="Sebelumnya">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                @endif
                <div class="popular-track {{ $hasPopularCarousel ? '' : 'is-single' }}" id="popularTrack">
                    @foreach ($popularEventsView as $event)
                        <article class="popular-card">
                            <div class="popular-media" style="background-image: url('{{ $event['poster'] }}');"></div>
                            <div class="popular-body">
                                <div class="popular-title">{{ $event['judul'] }}</div>
                                <div class="popular-meta">
                                    <span><i class="bi bi-tags"></i>{{ $event['genre'] ?? 'Event' }}</span>
                                    <span><i class="bi bi-people"></i>{{ $event['total_booked'] }} booking</span>
                                </div>
                                <div class="popular-actions">
                                    <a class="btn btn-outline-light btn-sm" href="{{ route('public.showtimes') }}">Lihat Jadwal</a>
                                    <span class="popular-chip">{{ $event['rating'] ?? 'SU' }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                @if ($hasPopularCarousel)
                    <button class="featured-nav carousel-nav" type="button" data-popular-nav="next" aria-label="Berikutnya">
                        <i class="bi bi-arrow-right"></i>
                    </button>
                @endif
            </div>
        </section>
    @endif

    @if (!empty($cityHighlightsView))
        <section class="section-block reveal city-section">
            <div class="section-head text-center mb-4">
                <span class="section-kicker">Kota Favorit</span>
                <h2 class="section-title">Event ramai di kota-kota ini.</h2>
                <p class="section-subtitle">Pilih kota untuk melihat jadwal terdekat.</p>
            </div>
            <div class="carousel-wrap city-wrap">
                @php
                    $cityGradients = [
                        'linear-gradient(135deg, rgba(30, 64, 175, 0.85), rgba(6, 182, 212, 0.7))',
                        'linear-gradient(135deg, rgba(59, 130, 246, 0.85), rgba(99, 102, 241, 0.7))',
                        'linear-gradient(135deg, rgba(14, 116, 144, 0.85), rgba(56, 189, 248, 0.7))',
                        'linear-gradient(135deg, rgba(15, 23, 42, 0.85), rgba(56, 189, 248, 0.7))',
                        'linear-gradient(135deg, rgba(12, 74, 110, 0.85), rgba(34, 197, 94, 0.6))',
                        'linear-gradient(135deg, rgba(30, 58, 138, 0.85), rgba(14, 165, 233, 0.7))',
                    ];
                    $hasCityCarousel = count($cityHighlightsView) > 1;
                @endphp
                @if ($hasCityCarousel)
                    <button class="featured-nav carousel-nav" type="button" data-city-nav="prev" aria-label="Sebelumnya">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                @endif
                <div class="city-track {{ $hasCityCarousel ? '' : 'is-single' }}" id="cityTrack">
                @foreach ($cityHighlightsView as $city)
                    <a class="city-card city-card--featured" style="--city-gradient: {{ $cityGradients[$loop->index % count($cityGradients)] }};" href="{{ route('public.showtimes', ['kota' => $city['kota']]) }}">
                        <span class="city-badge"><span class="city-badge-dot" aria-hidden="true"></span>Kota Favorit<span class="city-badge-dot" aria-hidden="true"></span></span>
                        <div class="city-name-wrap">
                            <div class="city-name">{{ \Illuminate\Support\Str::title($city['kota']) }}</div>
                            <div class="city-subtitle">Jelajahi venue dan sesi terdekat</div>
                        </div>
                        <div class="city-meta">
                            <span class="city-meta-chip"><i class="bi bi-building"></i>{{ $city['total_venues'] }} venue</span>
                            <span class="city-meta-chip"><i class="bi bi-calendar3"></i>{{ $city['total_sessions'] }} sesi</span>
                        </div>
                    </a>
                @endforeach
                </div>
                @if ($hasCityCarousel)
                    <button class="featured-nav carousel-nav" type="button" data-city-nav="next" aria-label="Berikutnya">
                        <i class="bi bi-arrow-right"></i>
                    </button>
                @endif
            </div>
        </section>
    @endif

    @if (!empty($previewItemsView))
    <section class="section-block reveal preview-section">
        <div class="glass-card overflow-hidden preview-card">
            <div class="preview-head">
                <div>
                    <span class="preview-kicker">Preview Eventix</span>
                    <p class="preview-subtitle mb-0">Cuplikan suasana event dan pengalaman booking yang lebih cepat.</p>
                </div>
                @if(count($previewItemsView) > 1)
                    <div class="preview-controls">
                        <div class="preview-dots">
                            @foreach($previewItemsView as $item)
                                <button type="button" data-bs-target="#previewCarousel" data-bs-slide-to="{{ $loop->index }}" class="preview-dot {{ $loop->first ? 'active' : '' }}" aria-label="Slide {{ $loop->iteration }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
                            @endforeach
                        </div>
                        <button class="preview-nav-btn" type="button" data-bs-target="#previewCarousel" data-bs-slide="prev" aria-label="Sebelumnya">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <button class="preview-nav-btn" type="button" data-bs-target="#previewCarousel" data-bs-slide="next" aria-label="Berikutnya">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                @endif
            </div>

            <div id="previewCarousel" class="carousel slide preview-carousel" data-bs-pause="hover">

                <div class="carousel-inner">
                    @foreach($previewItemsView as $item)
                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                            @if($item['kind'] === 'video')
                                <video class="w-100 d-block preview-media preview-video" @if(!empty($item['poster'])) poster="{{ $item['poster'] }}" @endif controls preload="metadata" playsinline muted>
                                    @foreach(($item['sources'] ?? []) as $source)
                                        <source src="{{ $source['src'] }}" type="{{ $source['type'] }}">
                                    @endforeach
                                </video>
                                <div class="preview-time" data-preview-time>00:00 / --:--</div>
                            @else
                                <img src="{{ $item['src'] }}" alt="{{ $item['title'] }}" class="w-100 d-block preview-media preview-image" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                            @endif
                            <div class="preview-caption">
                                <h3 class="mb-1">{{ $item['title'] }}</h3>
                                <p class="mb-0">{{ $item['subtitle'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    <section class="section-block reveal testimonial-section">
        <div class="section-head text-center mb-4">
            <span class="section-kicker">Testimoni</span>
            <h2 class="section-title">Pengunjung suka pengalaman booking di Eventix.</h2>
            <p class="section-subtitle">Cerita nyata dari pengguna yang sudah menggunakan Eventix.</p>
        </div>
        <div class="testimonial-wrap">
            <button class="featured-nav testimonial-nav" type="button" data-testimonial-nav="prev" aria-label="Sebelumnya">
                <i class="bi bi-arrow-left"></i>
            </button>
            <div class="testimonial-track">
            <article class="testimonial-card">
                <div class="testimonial-stars">*****</div>
                <p>"Checkout cepat, e-ticket langsung masuk. Sangat membantu waktu event ramai."</p>
                <div class="testimonial-user">
                    <div class="avatar">AR</div>
                    <div>
                        <div class="name">Ari Rahman</div>
                        <div class="role">Pengunjung</div>
                    </div>
                </div>
            </article>
            <article class="testimonial-card">
                <div class="testimonial-stars">*****</div>
                <p>"Tampilan jadwalnya rapi, gampang pilih sesi tanpa takut bentrok."</p>
                <div class="testimonial-user">
                    <div class="avatar">DN</div>
                    <div>
                        <div class="name">Dina Nur</div>
                        <div class="role">Penonton event</div>
                    </div>
                </div>
            </article>
            <article class="testimonial-card">
                <div class="testimonial-stars">*****</div>
                <p>"Verifikasi pembayaran cepat. Tidak perlu antri panjang lagi."</p>
                <div class="testimonial-user">
                    <div class="avatar">MS</div>
                    <div>
                        <div class="name">Made Santika</div>
                        <div class="role">User Eventix</div>
                    </div>
                </div>
            </article>
        </div>
    </section>

    <section class="section-block reveal faq-section">
        <div class="section-head text-center mb-4">
            <span class="section-kicker">FAQ</span>
            <h2 class="section-title">Pertanyaan yang sering ditanyakan.</h2>
            <p class="section-subtitle">Jawaban cepat untuk hal yang paling sering ditanya.</p>
        </div>
        <div class="faq-search">
            <i class="bi bi-search"></i>
            <input type="search" id="faqSearch" placeholder="Cari pertanyaan...">
        </div>
        <div class="accordion faq-accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqOneBody" aria-expanded="true" aria-controls="faqOneBody">
                        Bagaimana cara mendapatkan e-ticket?
                    </button>
                </h2>
                <div id="faqOneBody" class="accordion-collapse collapse show" aria-labelledby="faqOne" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Setelah pembayaran dikonfirmasi admin, e-ticket otomatis tersedia di dashboard Anda.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwoBody" aria-expanded="false" aria-controls="faqTwoBody">
                        Apakah bisa ganti jadwal?
                    </button>
                </h2>
                <div id="faqTwoBody" class="accordion-collapse collapse" aria-labelledby="faqTwo" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Hubungi admin sebelum jadwal dimulai. Perubahan bergantung kebijakan event.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqThreeBody" aria-expanded="false" aria-controls="faqThreeBody">
                        Bagaimana cara menggunakan voucher?
                    </button>
                </h2>
                <div id="faqThreeBody" class="accordion-collapse collapse" aria-labelledby="faqThree" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Masukkan kode voucher saat checkout dan sistem akan menghitung potongannya otomatis.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqFour">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqFourBody" aria-expanded="false" aria-controls="faqFourBody">
                        Apakah data saya aman?
                    </button>
                </h2>
                <div id="faqFourBody" class="accordion-collapse collapse" aria-labelledby="faqFour" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Data Anda dilindungi dengan keamanan berlapis dan akses terverifikasi.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-block reveal feature-section">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="glass-card p-4 h-100 feature-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="feature-icon bg-primary-soft rounded-3 me-3">
                            <i class="bi bi-stars text-primary"></i>
                        </div>
                        <h3 class="h5 mb-0">Kenapa Eventix?</h3>
                    </div>
                    <p class="text-muted mb-4">Dibangun untuk venue dengan kebutuhan operasional yang cepat dan akurat.</p>
                    <ul class="list-unstyled mb-0 text-muted feature-list">
                        <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-2"></i>Kelola event, studio, dan kelas tiket</li>
                        <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-2"></i>Riwayat pemesanan otomatis</li>
                        <li><i class="bi bi-check-circle-fill text-primary me-2"></i>Pencegahan tiket ganda</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="glass-card p-4 h-100 feature-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="feature-icon bg-info-soft rounded-3 me-3">
                            <i class="bi bi-lightning-charge text-info"></i>
                        </div>
                        <h3 class="h5 mb-0">Fitur Utama</h3>
                    </div>
                    <ul class="list-unstyled mb-0 text-muted feature-list">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-info me-2"></i>Dashboard admin real-time</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-info me-2"></i>Pemesanan terintegrasi</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-info me-2"></i>Laporan mudah diunduh</li>
                        <li><i class="bi bi-check-circle-fill text-info me-2"></i>Antarmuka responsif</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-12">
                <div class="glass-card p-4 h-100 feature-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="feature-icon bg-success-soft rounded-3 me-3">
                            <i class="bi bi-headset text-success"></i>
                        </div>
                        <h3 class="h5 mb-0">Dukungan</h3>
                    </div>
                    <p class="text-muted mb-4">Tim kami siap membantu implementasi dan training admin.</p>
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-envelope-fill me-2 text-success"></i>
                        <span>support@eventix.test</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-whatsapp me-2 text-success"></i>
                        <span>+62 812-0000-0000</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-block reveal cta-section">
        <div class="cta-shell">
            <div class="cta-copy">
                <span class="section-kicker">Siap Mulai?</span>
                <h2 class="cta-title">Buka jadwal event terbaik hari ini.</h2>
                <p class="cta-subtitle">Jelajahi berbagai event, booking dalam hitungan menit, dan gunakan e-ticket tanpa antre.</p>
            </div>
            <div class="cta-actions">
                <a class="btn btn-primary btn-lg" href="{{ route('public.showtimes') }}">
                    <i class="bi bi-calendar-event me-2"></i>Jelajah Jadwal
                </a>
                <a class="btn btn-outline-light btn-lg" href="{{ route('user.register') }}">
                    <i class="bi bi-person-plus me-2"></i>Buat Akun
                </a>
            </div>
        </div>
    </section>
</section>

<style>
.landing-shell {
    display: flex;
    flex-direction: column;
    gap: 1.4rem;
    position: relative;
    isolation: isolate;
    padding: clamp(1rem, 1vw, 1.4rem);
    border-radius: 34px;
    border: 1px solid rgba(125, 211, 252, 0.16);
    background:
        linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0)),
        linear-gradient(145deg, rgba(2, 6, 23, 0.72), rgba(8, 20, 44, 0.5));
    box-shadow:
        inset 0 1px 0 rgba(191, 219, 254, 0.08),
        0 28px 72px rgba(2, 6, 23, 0.36);
}
.landing-shell::before,
.landing-shell::after {
    content: "";
    position: absolute;
    border-radius: 999px;
    filter: blur(36px);
    z-index: -1;
    pointer-events: none;
}
.landing-shell::before {
    width: 320px;
    height: 320px;
    top: -84px;
    right: -78px;
    background: rgba(59, 130, 246, 0.2);
}
.landing-shell::after {
    width: 250px;
    height: 250px;
    left: -58px;
    bottom: 28px;
    background: rgba(20, 184, 166, 0.12);
}
.landing-shell.bg-elegant {
    background:
        radial-gradient(circle at 14% 14%, rgba(125, 211, 252, 0.14), transparent 36%),
        radial-gradient(circle at 82% 80%, rgba(59, 130, 246, 0.12), transparent 34%),
        linear-gradient(148deg, rgba(3, 8, 24, 0.64), rgba(12, 24, 52, 0.45));
}
.landing-shell.bg-elegant::before {
    background: rgba(56, 189, 248, 0.2);
}
.landing-shell.bg-elegant::after {
    background: rgba(37, 99, 235, 0.16);
}
.landing-shell.bg-aurora {
    background:
        radial-gradient(circle at 18% 16%, rgba(34, 211, 238, 0.2), transparent 34%),
        radial-gradient(circle at 86% 78%, rgba(99, 102, 241, 0.2), transparent 36%),
        radial-gradient(circle at 52% 108%, rgba(16, 185, 129, 0.16), transparent 30%),
        linear-gradient(145deg, rgba(2, 6, 23, 0.58), rgba(15, 23, 42, 0.4));
}
.landing-shell.bg-aurora::before {
    background: rgba(34, 211, 238, 0.2);
}
.landing-shell.bg-aurora::after {
    background: rgba(99, 102, 241, 0.18);
}
.landing-shell.bg-cinematic {
    background:
        radial-gradient(circle at 16% 14%, rgba(251, 146, 60, 0.16), transparent 34%),
        radial-gradient(circle at 84% 78%, rgba(236, 72, 153, 0.14), transparent 36%),
        linear-gradient(152deg, rgba(7, 10, 24, 0.7), rgba(20, 24, 45, 0.55));
}
.landing-shell.bg-cinematic::before {
    background: rgba(251, 146, 60, 0.2);
}
.landing-shell.bg-cinematic::after {
    background: rgba(236, 72, 153, 0.16);
}
.landing-shell.bg-luminous {
    background:
        radial-gradient(circle at 10% 12%, rgba(14, 165, 233, 0.24), transparent 34%),
        radial-gradient(circle at 82% 14%, rgba(99, 102, 241, 0.2), transparent 30%),
        radial-gradient(circle at 78% 84%, rgba(16, 185, 129, 0.16), transparent 28%),
        linear-gradient(150deg, rgba(4, 9, 24, 0.68), rgba(10, 25, 53, 0.5));
}
.landing-shell.bg-luminous::before {
    background: rgba(56, 189, 248, 0.22);
}
.landing-shell.bg-luminous::after {
    background: rgba(129, 140, 248, 0.2);
}
.section-block {
    margin: 0;
    padding: 0.8rem 0;
    border-radius: 28px;
    border: 1px solid rgba(125, 211, 252, 0.14);
    background:
        linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0)),
        linear-gradient(160deg, rgba(8, 16, 34, 0.78), rgba(7, 18, 40, 0.58));
    box-shadow:
        inset 0 1px 0 rgba(191, 219, 254, 0.05),
        0 20px 44px rgba(2, 6, 23, 0.22);
}
.public-hero.section-block {
    background: transparent;
    border: 1px solid rgba(125, 211, 252, 0.12);
    box-shadow: none;
    padding: clamp(1.35rem, 1vw + 1rem, 2.3rem) 0;
}
.section-head {
    max-width: 760px;
    margin-inline: auto;
}
.section-kicker {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.45rem 0.9rem;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.16), rgba(99, 102, 241, 0.14));
    border: 1px solid rgba(96, 165, 250, 0.3);
    color: #bfdbfe;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-size: 0.7rem;
    gap: 0.45rem;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.06);
}
.section-kicker::before,
.section-kicker::after {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 999px;
    background: rgba(125, 211, 252, 0.86);
    border: 0;
    display: inline-block;
}
.featured-section .section-title {
    font-size: clamp(2.2rem, 3.4vw, 3.4rem);
    margin-top: 0.9rem;
}
.featured-kicker {
    padding: 0.45rem 1.1rem;
    border-radius: 999px;
    gap: 0.6rem;
    background: rgba(14, 165, 233, 0.2);
    border-color: rgba(56, 189, 248, 0.55);
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08);
}
.featured-kicker::before,
.featured-kicker::after {
    width: 8px;
    height: 8px;
    border-radius: 999px;
    background: rgba(56, 189, 248, 0.9);
    border: 0;
}
.section-title {
    font-family: "Outfit", sans-serif;
    font-size: clamp(2.05rem, 2.8vw, 3.2rem);
    line-height: 1.04;
    letter-spacing: -0.04em;
    margin-top: 1rem;
    font-weight: 800;
}
.section-subtitle {
    color: rgba(226, 232, 240, 0.72);
    font-size: 1rem;
    line-height: 1.82;
    max-width: 720px;
}
.step-card {
    height: 100%;
    border-radius: 26px;
    padding: 1.75rem;
    background:
        linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0)),
        linear-gradient(150deg, rgba(15, 23, 42, 0.84), rgba(10, 25, 53, 0.78));
    border: 1px solid rgba(96, 165, 250, 0.2);
    box-shadow: 0 18px 34px rgba(2, 6, 23, 0.22);
}
.step-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
}
.step-card h3 {
    margin-top: 1.1rem;
    font-size: 1.24rem;
    font-weight: 700;
    line-height: 1.3;
}
.step-card p {
    color: rgba(226, 232, 240, 0.7);
    line-height: 1.75;
}
.step-index {
    font-weight: 800;
    font-size: 1.2rem;
    letter-spacing: 0.08em;
    color: #38bdf8;
}
.step-icon {
    width: 52px;
    height: 52px;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(59, 130, 246, 0.24);
    background: rgba(59, 130, 246, 0.1);
    color: #7dd3fc;
    font-size: 1.2rem;
}
.featured-wrap {
    display: grid;
    align-items: stretch;
}
.featured-wrap--overlay {
    position: relative;
    padding: 0 2.8rem;
}
.featured-wrap--overlay .featured-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 2;
}
.featured-wrap--overlay .featured-nav[data-featured-nav="prev"] {
    left: 0.4rem;
}
.featured-wrap--overlay .featured-nav[data-featured-nav="next"] {
    right: 0.4rem;
}
.carousel-wrap {
    position: relative;
    display: grid;
    align-items: stretch;
    padding: 0 3.1rem;
}
.carousel-wrap .carousel-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 2;
    width: 48px;
    height: 48px;
    border: 1px solid rgba(148, 163, 184, 0.45);
    background: rgba(8, 16, 34, 0.9);
    box-shadow: 0 12px 22px rgba(2, 6, 23, 0.4);
    line-height: 1;
    font-size: 1.05rem;
}
.carousel-wrap .carousel-nav[data-upcoming-nav="prev"],
.carousel-wrap .carousel-nav[data-popular-nav="prev"] {
    left: 0.4rem;
}
.carousel-wrap .carousel-nav[data-upcoming-nav="next"],
.carousel-wrap .carousel-nav[data-popular-nav="next"] {
    right: 0.4rem;
}
.popular-wrap .carousel-nav {
    top: 42%;
}
.city-wrap .carousel-nav[data-city-nav="prev"] {
    left: -0.6rem;
}
.city-wrap .carousel-nav[data-city-nav="next"] {
    right: -0.6rem;
}
.featured-track {
    display: grid;
    grid-auto-flow: column;
    grid-auto-columns: minmax(260px, 1fr);
    gap: 1.2rem;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    padding: 0.25rem 0 0.9rem;
    scrollbar-gutter: stable both-edges;
}
.featured-track.is-single,
.upcoming-track.is-single,
.popular-track.is-single,
.city-track.is-single {
    display: flex;
    justify-content: center;
    overflow: visible;
    padding-inline: 0;
}
.featured-track.is-single .featured-card,
.upcoming-track.is-single .upcoming-card,
.popular-track.is-single .popular-card,
.city-track.is-single .city-card {
    width: min(100%, 760px);
    max-width: 100%;
}
.featured-track::-webkit-scrollbar {
    height: 8px;
}
.featured-track::-webkit-scrollbar-thumb {
    border-radius: 999px;
    background: rgba(148, 163, 184, 0.4);
}
.upcoming-track,
.popular-track,
.city-track {
    display: grid;
    grid-auto-flow: column;
    grid-auto-columns: minmax(260px, 1fr);
    gap: 1.2rem;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    padding: 0.25rem 0 0.9rem;
    scrollbar-gutter: stable both-edges;
}
.popular-track {
    grid-auto-columns: clamp(260px, 22vw, 318px);
    align-items: stretch;
}
.city-track.is-single .city-card {
    width: min(100%, 560px);
}
.upcoming-track::-webkit-scrollbar,
.popular-track::-webkit-scrollbar,
.city-track::-webkit-scrollbar {
    height: 8px;
}
.upcoming-track::-webkit-scrollbar-thumb,
.popular-track::-webkit-scrollbar-thumb,
.city-track::-webkit-scrollbar-thumb {
    border-radius: 999px;
    background: rgba(148, 163, 184, 0.4);
}
.featured-card {
    scroll-snap-align: start;
    border-radius: 26px;
    overflow: hidden;
    background: linear-gradient(180deg, rgba(12, 21, 40, 0.96), rgba(8, 17, 32, 0.98));
    border: 1px solid rgba(148, 163, 184, 0.14);
    box-shadow: 0 22px 40px rgba(2, 6, 23, 0.28);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    display: flex;
    flex-direction: column;
}
.featured-card:hover {
    transform: translateY(-5px);
    border-color: rgba(255, 255, 255, 0.18);
    box-shadow: 0 28px 48px rgba(2, 6, 23, 0.34);
}
.featured-media {
    height: 190px;
    background-size: cover;
    background-position: center;
}
.featured-body {
    padding: 1.2rem 1.2rem 1.4rem;
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
    flex: 1;
}
.featured-title {
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 0.6rem;
}
.featured-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
    color: rgba(226, 232, 240, 0.7);
    font-size: 0.85rem;
    margin-bottom: 0.9rem;
}
.featured-meta i {
    margin-right: 0.35rem;
    color: #38bdf8;
}
.featured-nav {
    width: 48px;
    height: 48px;
    border-radius: 18px;
    border: 1px solid rgba(148, 163, 184, 0.22);
    background: rgba(9, 17, 31, 0.84);
    color: #e2e8f0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    box-shadow: 0 14px 26px rgba(2, 6, 23, 0.22);
}
.featured-nav:hover {
    border-color: rgba(255, 255, 255, 0.22);
    background: rgba(24, 36, 59, 0.92);
}
.featured-card .btn {
    margin-top: auto;
    width: 100%;
    border-radius: 999px;
    border: 1px solid rgba(148, 163, 184, 0.35);
    padding: 0.55rem 1rem;
}
.upcoming-card {
    height: 100%;
    scroll-snap-align: start;
    border-radius: 26px;
    overflow: hidden;
    background: linear-gradient(180deg, rgba(12, 21, 40, 0.96), rgba(8, 17, 32, 0.98));
    border: 1px solid rgba(148, 163, 184, 0.14);
    box-shadow: 0 22px 40px rgba(2, 6, 23, 0.28);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    display: flex;
    flex-direction: column;
}
.upcoming-card:hover {
    transform: translateY(-5px);
    border-color: rgba(255, 255, 255, 0.18);
    box-shadow: 0 28px 48px rgba(2, 6, 23, 0.34);
}
.upcoming-media {
    height: 190px;
    background-size: cover;
    background-position: center;
}
.upcoming-body {
    padding: 1.2rem 1.2rem 1.4rem;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.upcoming-title {
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 0.6rem;
}
.upcoming-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
    color: rgba(226, 232, 240, 0.7);
    font-size: 0.85rem;
    margin-bottom: 0.65rem;
}
.upcoming-meta i {
    margin-right: 0.35rem;
    color: #38bdf8;
}
.upcoming-actions {
    display: flex;
    align-items: stretch;
    justify-content: flex-start;
    flex-direction: column;
    gap: 0.6rem;
    margin-top: auto;
}
.upcoming-actions .btn {
    width: 100%;
    border-radius: 999px;
    border: 1px solid rgba(148, 163, 184, 0.35);
    padding: 0.55rem 1rem;
}
.upcoming-chip {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.25rem 0.6rem;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
    color: #0f172a;
    background: #facc15;
    align-self: flex-start;
}
.popular-card {
    height: 100%;
    scroll-snap-align: start;
    border-radius: 26px;
    overflow: hidden;
    background: linear-gradient(180deg, rgba(12, 21, 40, 0.96), rgba(8, 17, 32, 0.98));
    border: 1px solid rgba(148, 163, 184, 0.14);
    box-shadow: 0 22px 40px rgba(2, 6, 23, 0.28);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    display: flex;
    flex-direction: column;
    min-height: 0;
}
.popular-card:hover {
    transform: translateY(-5px);
    border-color: rgba(255, 255, 255, 0.18);
    box-shadow: 0 28px 48px rgba(2, 6, 23, 0.34);
}
.popular-media {
    height: 168px;
    background-size: cover;
    background-position: center;
}
.popular-body {
    padding: 1rem 1rem 1.05rem;
    display: flex;
    flex-direction: column;
    flex: 1;
    gap: 0.2rem;
}
.popular-title {
    font-weight: 700;
    font-size: 1rem;
    line-height: 1.35;
    margin-bottom: 0.35rem;
    min-height: 2.7em;
}
.popular-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.45rem 0.75rem;
    color: rgba(226, 232, 240, 0.7);
    font-size: 0.83rem;
    margin-bottom: 0.75rem;
}
.popular-meta i {
    margin-right: 0.35rem;
    color: #38bdf8;
}
.popular-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-direction: row;
    gap: 0.75rem;
    margin-top: auto;
}
.popular-actions .btn {
    width: auto;
    flex: 1 1 auto;
    border-radius: 999px;
    border: 1px solid rgba(148, 163, 184, 0.35);
    padding: 0.58rem 1rem;
    min-height: 44px;
}
.popular-chip {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.38rem 0.72rem;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
    color: #0f172a;
    background: #facc15;
    flex: 0 0 auto;
    align-self: center;
}
.city-card {
    scroll-snap-align: start;
    padding: 1rem 1.1rem;
    border-radius: 22px;
    border: 1px solid rgba(148, 163, 184, 0.14);
    background: linear-gradient(150deg, rgba(12, 21, 40, 0.94), rgba(10, 22, 44, 0.9));
    color: #e2e8f0;
    text-decoration: none;
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}
.city-card:hover {
    transform: translateY(-4px);
    border-color: rgba(255, 255, 255, 0.18);
    box-shadow: 0 16px 32px rgba(2, 6, 23, 0.22);
}
.city-card--featured {
    position: relative;
    overflow: hidden;
    padding: 1.35rem 1.4rem 1.5rem;
    border-radius: 20px;
    border: 1px solid rgba(148, 163, 184, 0.25);
    background: var(--city-gradient);
    box-shadow: 0 20px 36px rgba(2, 6, 23, 0.35);
}
.city-card--featured::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.18), transparent 55%);
    opacity: 0.7;
    pointer-events: none;
}
.city-card--featured::after {
    content: "";
    position: absolute;
    inset: 1px;
    border-radius: inherit;
    border: 1px solid rgba(255, 255, 255, 0.18);
    pointer-events: none;
}
.city-card--featured .city-name,
.city-card--featured .city-name-wrap,
.city-card--featured .city-meta {
    position: relative;
    z-index: 1;
}
.city-card--featured .city-meta {
    color: rgba(226, 232, 240, 0.9);
}
.city-card--featured:hover {
    transform: translateY(-6px);
    box-shadow: 0 26px 46px rgba(2, 6, 23, 0.45);
}
.city-badge {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.7rem;
    width: fit-content;
    padding: 0.52rem 1.08rem;
    border-radius: 16px;
    border: 1px solid rgba(147, 197, 253, 0.9);
    font-size: 0.74rem;
    font-weight: 800;
    letter-spacing: 0.03em;
    text-transform: uppercase;
    color: #0f172a;
    background: linear-gradient(180deg, rgba(239, 246, 255, 0.98), rgba(219, 234, 254, 0.96));
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.75),
        0 6px 14px rgba(59, 130, 246, 0.12);
    margin-bottom: 1rem;
}
.city-badge-dot {
    width: 0.68rem;
    height: 0.68rem;
    border-radius: 999px;
    flex: 0 0 0.68rem;
    background: linear-gradient(180deg, #bfdbfe, #93c5fd);
    box-shadow:
        inset 0 0 0 1px rgba(255, 255, 255, 0.5),
        0 0 0 1px rgba(96, 165, 250, 0.25);
}
.city-name-wrap {
    margin-bottom: 0.95rem;
}
.city-name {
    font-weight: 800;
    font-size: clamp(1.45rem, 2vw, 1.8rem);
    line-height: 1.08;
    letter-spacing: -0.03em;
    margin-bottom: 0.3rem;
}
.city-subtitle {
    color: rgba(226, 232, 240, 0.82);
    font-size: 0.88rem;
    line-height: 1.45;
}
.city-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.7rem;
    color: rgba(226, 232, 240, 0.7);
    font-size: 0.85rem;
}
.city-meta-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.2rem;
    padding: 0.45rem 0.72rem;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    background: rgba(9, 16, 33, 0.16);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
}
.city-meta i {
    margin-right: 0.35rem;
    color: #38bdf8;
}
.reveal {
    opacity: 0;
    transform: translateY(18px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}
.reveal-visible {
    opacity: 1;
    transform: translateY(0);
}
.testimonial-wrap {
    display: grid;
    grid-template-columns: 44px 1fr 44px;
    gap: 0.75rem;
    align-items: stretch;
}
.testimonial-track {
    display: grid;
    grid-auto-flow: column;
    grid-auto-columns: minmax(240px, 1fr);
    gap: 1rem;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    padding-bottom: 0.4rem;
    scrollbar-gutter: stable both-edges;
}
.testimonial-nav {
    min-width: 44px;
}
.testimonial-card {
    scroll-snap-align: start;
    border-radius: 18px;
    padding: 1.4rem;
    background: linear-gradient(160deg, rgba(15, 23, 42, 0.88), rgba(12, 26, 52, 0.84));
    border: 1px solid rgba(59, 130, 246, 0.22);
    box-shadow: 0 16px 30px rgba(2, 6, 23, 0.25);
}
.testimonial-stars {
    color: #facc15;
    font-weight: 700;
    letter-spacing: 0.1em;
    margin-bottom: 0.6rem;
}
.testimonial-user {
    display: flex;
    align-items: center;
    gap: 0.7rem;
    margin-top: 1rem;
}
.testimonial-user .avatar {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #7c6bff, #4ea3ff);
    color: #fff;
    font-weight: 700;
}
.testimonial-user .name {
    font-weight: 700;
}
.testimonial-user .role {
    font-size: 0.8rem;
    color: rgba(226, 232, 240, 0.65);
}
.faq-search {
    position: relative;
    max-width: 520px;
    margin: 0 auto 1rem;
}
.faq-search i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(226, 232, 240, 0.7);
}
.faq-search input {
    width: 100%;
    border-radius: 999px;
    border: 1px solid rgba(59, 130, 246, 0.22);
    background: rgba(15, 23, 42, 0.7);
    color: #e2e8f0;
    padding: 0.6rem 1rem 0.6rem 2.6rem;
}
.faq-search input::placeholder {
    color: rgba(226, 232, 240, 0.6);
}
.faq-accordion .accordion-item {
    border: 0;
    background: transparent;
    margin-bottom: 0.8rem;
}
.faq-accordion .accordion-button {
    border-radius: 14px !important;
    background: linear-gradient(160deg, rgba(15, 23, 42, 0.86), rgba(12, 26, 52, 0.82));
    border: 1px solid rgba(59, 130, 246, 0.22);
    color: #e2e8f0;
    font-weight: 700;
}
.faq-accordion .accordion-button:not(.collapsed) {
    box-shadow: none;
    border-color: rgba(56, 189, 248, 0.55);
}
.faq-accordion .accordion-body {
    border-radius: 0 0 14px 14px;
    border: 1px solid rgba(59, 130, 246, 0.22);
    border-top: none;
    background: rgba(15, 23, 42, 0.6);
    color: rgba(226, 232, 240, 0.8);
}
.trend-card {
    border-radius: 28px;
    padding: 1.9rem 2.1rem;
    background:
        radial-gradient(circle at top right, rgba(96, 165, 250, 0.12), transparent 28%),
        linear-gradient(135deg, rgba(7, 15, 36, 0.92), rgba(12, 34, 63, 0.88));
    border: 1px solid rgba(96, 165, 250, 0.24);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
    box-shadow: 0 20px 40px rgba(2, 6, 23, 0.2);
}
.trend-title {
    font-family: "Playfair Display", serif;
    font-size: clamp(1.8rem, 2.3vw, 2.4rem);
    line-height: 1.1;
    margin: 0.75rem 0 0.45rem;
}
.trend-subtitle {
    color: rgba(226, 232, 240, 0.72);
    max-width: 560px;
    line-height: 1.75;
}
.trend-stat {
    min-width: 220px;
    text-align: right;
}
.trend-value {
    font-size: clamp(2.2rem, 2vw + 1rem, 3.2rem);
    font-weight: 800;
    color: #7dd3fc;
    line-height: 1;
}
.trend-label {
    color: rgba(226, 232, 240, 0.66);
    margin-top: 0.3rem;
}
.public-hero {
    min-height: auto;
    padding: clamp(1.1rem, 1vw + 1rem, 2rem) 0;
    position: relative;
    overflow: hidden;
    isolation: isolate;
}
.hero-video {
    position: absolute;
    inset: -12% -8%;
    z-index: 0;
    opacity: 0.82;
    pointer-events: none;
    background: center/cover no-repeat;
    background-position: center 38%;
    filter: saturate(1.02) contrast(1.02) brightness(0.9);
    transform: scale(1.02);
}
.hero-video::before,
.hero-video::after {
    content: "";
    position: absolute;
    inset: 0;
}
.hero-video::before {
    background:
        linear-gradient(90deg, rgba(4, 10, 26, 0.82) 0%, rgba(4, 10, 26, 0.68) 32%, rgba(4, 10, 26, 0.44) 58%, rgba(4, 10, 26, 0.58) 100%),
        linear-gradient(180deg, rgba(5, 10, 24, 0.2) 0%, rgba(5, 10, 24, 0.5) 100%);
}
.hero-video::after {
    background:
        radial-gradient(circle at 24% 22%, rgba(59, 130, 246, 0.2), transparent 28%),
        radial-gradient(circle at 88% 16%, rgba(251, 113, 133, 0.16), transparent 24%),
        radial-gradient(circle at 75% 78%, rgba(14, 165, 233, 0.12), transparent 26%);
}
.public-hero > .row {
    position: relative;
    z-index: 1;
}
.hero-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    border: 1px solid rgba(148, 163, 184, 0.26);
    border-radius: 999px;
    padding: 0.72rem 1.05rem;
    font-weight: 600;
    color: #dbeafe;
    background: rgba(255, 255, 255, 0.08);
    letter-spacing: 0.02em;
}
.hero-pill .bi {
    font-size: 1.2rem;
    line-height: 1;
}
.hero-title {
    font-family: "Outfit", sans-serif;
    font-size: clamp(2.4rem, 4.5vw, 5rem);
    line-height: 1.02;
    font-weight: 800;
    max-width: 760px;
    letter-spacing: -0.045em;
    text-shadow: 0 16px 34px rgba(2, 6, 23, 0.26);
}
.hero-copy {
    max-width: 700px;
    font-size: clamp(1rem, 0.55vw + 0.92rem, 1.22rem);
    color: rgba(241, 245, 249, 0.8);
    line-height: 1.78;
    text-shadow: 0 6px 18px rgba(2, 6, 23, 0.22);
}
.trust-row {
    display: flex;
    flex-wrap: wrap;
    gap: 0.65rem;
}
.trust-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.5rem 0.9rem;
    border-radius: 999px;
    border: 1px solid rgba(148, 163, 184, 0.18);
    background: rgba(255, 255, 255, 0.08);
    color: #dbe7f8;
    font-weight: 600;
    font-size: 0.88rem;
}
.trust-chip i {
    font-size: 1rem;
    color: #93c5fd;
}
.quick-filter {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.75rem;
}
.quick-label {
    font-weight: 600;
    color: rgba(226, 232, 240, 0.85);
}
.quick-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
}
.quick-chip {
    padding: 0.4rem 0.85rem;
    border-radius: 999px;
    border: 1px solid rgba(148, 163, 184, 0.2);
    color: #e2e8f0;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
    background: rgba(255, 255, 255, 0.06);
    transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease;
}
.quick-chip:hover {
    transform: translateY(-2px);
    border-color: rgba(255, 255, 255, 0.28);
    background: rgba(255, 255, 255, 0.12);
}
.action-group .btn {
    min-width: 158px;
}
.landing-shell .btn {
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}
.landing-shell .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(2, 6, 23, 0.25);
}
.hero-stat-card {
    border-radius: 28px;
    background: linear-gradient(180deg, rgba(7, 14, 28, 0.8), rgba(9, 20, 41, 0.88));
    border: 1px solid rgba(148, 163, 184, 0.14);
    padding: 1.85rem;
    box-shadow: 0 28px 56px rgba(6, 10, 24, 0.28);
    animation: none;
}
.hero-spotlight-card {
    position: relative;
    min-height: 240px;
    overflow: hidden;
    border-radius: 28px;
    border: 1px solid rgba(148, 163, 184, 0.16);
    box-shadow: 0 24px 48px rgba(6, 10, 24, 0.24);
}
.hero-spotlight-media,
.hero-spotlight-overlay {
    position: absolute;
    inset: 0;
}
.hero-spotlight-media {
    background: center/cover no-repeat;
    transform: scale(1.04);
}
.hero-spotlight-overlay {
    background:
        linear-gradient(180deg, rgba(7, 12, 24, 0.14) 0%, rgba(7, 12, 24, 0.78) 65%, rgba(7, 12, 24, 0.94) 100%),
        radial-gradient(circle at top right, rgba(56, 189, 248, 0.2), transparent 35%);
}
.hero-spotlight-body {
    position: relative;
    z-index: 1;
    min-height: 240px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 1.4rem;
}
.hero-spotlight-kicker {
    display: inline-flex;
    width: fit-content;
    margin-bottom: 0.75rem;
    padding: 0.35rem 0.65rem;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.16);
    background: rgba(15, 23, 42, 0.4);
    color: #bae6fd;
    font-size: 0.74rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}
.hero-spotlight-body h3 {
    margin-bottom: 0.45rem;
    color: #f8fafc;
    font-size: 1.28rem;
    font-weight: 800;
}
.hero-spotlight-body p {
    color: rgba(226, 232, 240, 0.78);
    font-size: 0.92rem;
    line-height: 1.55;
}
.hero-spotlight-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.7rem;
    margin-top: 0.95rem;
    color: #dbeafe;
    font-size: 0.82rem;
    font-weight: 600;
}
.hero-spotlight-meta span {
    display: inline-flex;
    align-items: center;
    gap: 0.38rem;
}
.hero-mini-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.9rem;
}
.hero-mini-card {
    border-radius: 18px;
    padding: 1rem 1.05rem;
    background: linear-gradient(145deg, rgba(16, 26, 49, 0.9), rgba(10, 18, 34, 0.84));
    border: 1px solid rgba(148, 163, 184, 0.16);
    box-shadow: 0 14px 28px rgba(2, 6, 23, 0.22);
}
.hero-mini-label {
    color: #7dd3fc;
    font-size: 0.74rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}
.hero-mini-value {
    margin-top: 0.45rem;
    color: #f8fafc;
    font-size: 1.45rem;
    font-weight: 800;
    line-height: 1.08;
}
.hero-mini-copy {
    margin-top: 0.45rem;
    color: rgba(226, 232, 240, 0.72);
    font-size: 0.83rem;
    line-height: 1.45;
}
.promo-stack {
    display: grid;
    gap: 0.9rem;
}
.promo-card {
    border-radius: 18px;
    padding: 1rem 1.1rem;
    background: linear-gradient(150deg, rgba(15, 23, 42, 0.9), rgba(12, 26, 52, 0.86));
    border: 1px solid rgba(148, 163, 184, 0.22);
    box-shadow: 0 16px 28px rgba(2, 6, 23, 0.25);
}
.promo-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.5rem;
}
.promo-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.6rem;
    border-radius: 999px;
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #0f172a;
    background: #facc15;
}
.promo-value {
    font-weight: 700;
    color: #38bdf8;
}
.promo-title {
    font-weight: 700;
    margin-bottom: 0.35rem;
}
.promo-code {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.3rem 0.6rem;
    border-radius: 10px;
    background: rgba(15, 23, 42, 0.6);
    font-size: 0.85rem;
    margin-bottom: 0.4rem;
}
.promo-cap {
    color: rgba(226, 232, 240, 0.75);
    font-size: 0.85rem;
    margin-bottom: 0.4rem;
}
.promo-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.6rem;
    color: rgba(226, 232, 240, 0.7);
    font-size: 0.8rem;
}
.status-dot {
    display: inline-block;
    width: 0.6rem;
    height: 0.6rem;
    border-radius: 50%;
    background: #10b981;
    margin-right: 0.5rem;
}
.hero-badge {
    border-radius: 12px;
    border: 1px solid rgba(56, 189, 248, 0.45);
    background: rgba(14, 116, 144, 0.35);
    color: #bfdbfe;
    font-weight: 600;
    padding: 0.45rem 0.9rem;
}
.hero-stat-number {
    font-size: clamp(2rem, 1vw + 1.6rem, 3.8rem);
    line-height: 1;
    font-weight: 700;
    margin-bottom: 0.5rem;
}
.stat-blue { color: #60a5fa; }
.stat-cyan { color: #22d3ee; }
.stat-violet { color: #a78bfa; }
.hero-stat-label {
    color: rgba(226, 232, 240, 0.78);
    font-size: 0.95rem;
}
.hero-separator {
    border-color: rgba(148, 163, 184, 0.25);
    margin: 1.4rem 0;
}
.hero-stat-copy {
    color: rgba(148, 163, 184, 0.92);
    text-align: center;
}
.preview-card {
    border: 1px solid var(--ct-border);
    max-width: 1220px;
    margin-inline: auto;
    padding: 0.85rem;
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.46), rgba(15, 23, 42, 0.2));
}
.preview-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: 0.2rem 0.2rem 0.8rem 0.2rem;
}
.preview-kicker {
    display: inline-flex;
    align-items: center;
    border-radius: 999px;
    padding: 0.25rem 0.7rem;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.02em;
    color: #93c5fd;
    background: rgba(30, 64, 175, 0.26);
    border: 1px solid rgba(59, 130, 246, 0.45);
}
.preview-subtitle {
    margin-top: 0.35rem;
    color: rgba(203, 213, 225, 0.9);
    font-size: 0.92rem;
}
.preview-controls {
    display: flex;
    align-items: center;
    gap: 0.45rem;
}
.preview-dots {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.35rem 0.55rem;
    border-radius: 999px;
    background: rgba(15, 23, 42, 0.52);
    border: 1px solid rgba(148, 163, 184, 0.24);
}
.preview-dot {
    width: 7px;
    height: 7px;
    border: 0;
    border-radius: 999px;
    opacity: 0.55;
    background: rgba(191, 219, 254, 0.95);
}
.preview-dot.active {
    opacity: 1;
    transform: scale(1.2);
}
.preview-nav-btn {
    width: 36px;
    height: 36px;
    border-radius: 999px;
    border: 1px solid rgba(148, 163, 184, 0.3);
    color: #e2e8f0;
    background: rgba(15, 23, 42, 0.6);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}
.preview-nav-btn:hover {
    border-color: rgba(96, 165, 250, 0.55);
    background: rgba(30, 41, 59, 0.72);
}
.preview-carousel .carousel-item {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
}
.preview-media {
    aspect-ratio: 16/9;
    object-fit: cover;
    max-height: min(54vh, 560px);
}
.preview-video {
    filter: brightness(1.06) contrast(1.07) saturate(1.08);
    transform: translateZ(0);
}
.preview-caption {
    position: absolute;
    inset: 1rem 1rem auto 1rem;
    padding: 0.9rem 1rem;
    border-radius: 14px;
    background: linear-gradient(180deg, rgba(2, 6, 23, 0.22), rgba(2, 6, 23, 0.74));
    border: 1px solid rgba(148, 163, 184, 0.22);
    color: #e2e8f0;
    backdrop-filter: blur(2px);
}
.preview-caption h3 {
    font-size: clamp(1rem, 1.1vw, 1.35rem);
    font-weight: 700;
}
.preview-caption p {
    color: rgba(226, 232, 240, 0.9);
    font-size: 0.92rem;
}
.preview-time {
    position: absolute;
    top: 1rem;
    right: 1rem;
    z-index: 3;
    border-radius: 999px;
    padding: 0.35rem 0.7rem;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.02em;
    color: #e2e8f0;
    background: rgba(2, 6, 23, 0.64);
    border: 1px solid rgba(148, 163, 184, 0.38);
}
.feature-card {
    border: 1px solid var(--ct-border);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
}
.feature-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(59, 130, 246, 0.1);
    border-color: var(--ct-primary);
}
.feature-icon {
    width: 48px;
    height: 48px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.3s ease;
}
.feature-icon i {
    font-size: 1.25rem !important;
}
.feature-card:hover .feature-icon {
    transform: scale(1.08);
}
.feature-list li {
    display: flex;
    align-items: flex-start;
}
.feature-list li i {
    margin-top: 2px;
    flex-shrink: 0;
}
.bg-primary-soft { background: rgba(59, 130, 246, 0.15); }
.bg-info-soft { background: rgba(6, 182, 212, 0.15); }
.bg-success-soft { background: rgba(16, 185, 129, 0.15); }

@keyframes floaty {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
}

.cta-shell {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 2rem;
    padding: clamp(1.8rem, 2vw + 1rem, 2.6rem);
    border-radius: 24px;
    border: 0;
    background: linear-gradient(135deg, rgba(7, 15, 36, 0.9), rgba(12, 34, 63, 0.85));
    box-shadow: 0 24px 50px rgba(2, 6, 23, 0.35);
}
.cta-title {
    font-family: "Playfair Display", serif;
    font-size: clamp(1.8rem, 2.6vw, 2.8rem);
    margin: 0.7rem 0 0.6rem;
}
.cta-subtitle {
    color: rgba(226, 232, 240, 0.75);
    max-width: 520px;
}
.cta-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}
[data-theme="light"] .landing-shell {
    gap: 1.35rem;
    border-color: rgba(148, 163, 184, 0.28);
    background: linear-gradient(160deg, rgba(255, 252, 247, 0.95), rgba(241, 245, 249, 0.92));
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.78),
        0 22px 48px rgba(15, 23, 42, 0.08);
}
[data-theme="light"] .section-block {
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(248, 250, 252, 0.94));
    border-color: rgba(148, 163, 184, 0.22);
    box-shadow: 0 16px 34px rgba(15, 23, 42, 0.06);
}
[data-theme="light"] .public-hero.section-block {
    background: transparent;
    border-color: rgba(148, 163, 184, 0.3);
    box-shadow: none;
}
[data-theme="light"] .landing-shell.bg-elegant {
    background:
        radial-gradient(circle at 11% 14%, rgba(147, 197, 253, 0.34), transparent 36%),
        radial-gradient(circle at 90% 84%, rgba(125, 211, 252, 0.28), transparent 34%),
        linear-gradient(160deg, rgba(255, 255, 255, 0.92), rgba(241, 245, 249, 0.9));
}
[data-theme="light"] .landing-shell.bg-elegant::before {
    background: rgba(59, 130, 246, 0.16);
}
[data-theme="light"] .landing-shell.bg-elegant::after {
    background: rgba(14, 165, 233, 0.13);
}
[data-theme="light"] .landing-shell.bg-aurora {
    background:
        radial-gradient(circle at 12% 16%, rgba(103, 232, 249, 0.34), transparent 35%),
        radial-gradient(circle at 88% 80%, rgba(165, 180, 252, 0.32), transparent 36%),
        radial-gradient(circle at 50% 108%, rgba(134, 239, 172, 0.26), transparent 32%),
        linear-gradient(162deg, rgba(255, 255, 255, 0.95), rgba(240, 249, 255, 0.92));
}
[data-theme="light"] .landing-shell.bg-aurora::before {
    background: rgba(34, 211, 238, 0.16);
}
[data-theme="light"] .landing-shell.bg-aurora::after {
    background: rgba(99, 102, 241, 0.14);
}
[data-theme="light"] .landing-shell.bg-cinematic {
    background:
        radial-gradient(circle at 14% 16%, rgba(254, 215, 170, 0.35), transparent 34%),
        radial-gradient(circle at 86% 82%, rgba(251, 207, 232, 0.33), transparent 35%),
        linear-gradient(162deg, rgba(255, 255, 255, 0.94), rgba(248, 250, 252, 0.9));
}
[data-theme="light"] .landing-shell.bg-cinematic::before {
    background: rgba(251, 146, 60, 0.15);
}
[data-theme="light"] .landing-shell.bg-cinematic::after {
    background: rgba(236, 72, 153, 0.13);
}
[data-theme="light"] .landing-shell.bg-luminous {
    background:
        radial-gradient(circle at 11% 14%, rgba(125, 211, 252, 0.38), transparent 36%),
        radial-gradient(circle at 84% 16%, rgba(165, 180, 252, 0.32), transparent 32%),
        radial-gradient(circle at 78% 88%, rgba(134, 239, 172, 0.28), transparent 30%),
        linear-gradient(162deg, rgba(255, 255, 255, 0.97), rgba(239, 246, 255, 0.93));
}
[data-theme="light"] .landing-shell.bg-luminous::before {
    background: rgba(14, 165, 233, 0.16);
}
[data-theme="light"] .landing-shell.bg-luminous::after {
    background: rgba(99, 102, 241, 0.14);
}
[data-theme="light"] .public-hero {
    min-height: auto;
}
[data-theme="light"] .hero-video {
    opacity: 1;
    filter: saturate(1.04) contrast(1.06) brightness(1.01);
}
[data-theme="light"] .hero-video::before {
    background:
        linear-gradient(90deg, rgba(7, 16, 35, 0.58) 0%, rgba(7, 16, 35, 0.42) 32%, rgba(7, 16, 35, 0.18) 58%, rgba(255, 255, 255, 0.16) 100%),
        linear-gradient(180deg, rgba(255, 255, 255, 0.06) 0%, rgba(15, 23, 42, 0.18) 100%);
}
[data-theme="light"] .hero-video::after {
    background:
        radial-gradient(circle at 18% 18%, rgba(191, 219, 254, 0.18), transparent 28%),
        radial-gradient(circle at 88% 14%, rgba(254, 205, 211, 0.14), transparent 24%),
        radial-gradient(circle at 74% 78%, rgba(186, 230, 253, 0.14), transparent 26%);
}
[data-theme="light"] .public-hero .hero-title {
    color: #ffffff;
    text-shadow: 0 10px 30px rgba(2, 6, 23, 0.42);
}
[data-theme="light"] .public-hero .hero-title,
[data-theme="light"] .public-hero .hero-copy,
[data-theme="light"] .public-hero .hero-pill,
[data-theme="light"] .public-hero .hero-pill .bi,
[data-theme="light"] .public-hero .quick-label,
[data-theme="light"] .public-hero .quick-chip,
[data-theme="light"] .public-hero .trust-chip,
[data-theme="light"] .public-hero .trust-chip i,
[data-theme="light"] .public-hero .hero-spotlight-body,
[data-theme="light"] .public-hero .hero-spotlight-body h3,
[data-theme="light"] .public-hero .hero-spotlight-body p,
[data-theme="light"] .public-hero .hero-spotlight-meta,
[data-theme="light"] .public-hero .hero-spotlight-meta span,
[data-theme="light"] .public-hero .hero-spotlight-meta i,
[data-theme="light"] .public-hero .hero-spotlight-kicker {
    color: #ffffff !important;
}
[data-theme="light"] .public-hero .hero-pill {
    color: #ffffff;
    background: rgba(15, 23, 42, 0.18);
    border-color: rgba(255, 255, 255, 0.22);
    box-shadow: 0 10px 28px rgba(2, 6, 23, 0.16);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}
[data-theme="light"] .public-hero .hero-pill .bi {
    color: #ffffff !important;
}
[data-theme="light"] .public-hero .hero-copy {
    color: rgba(255, 255, 255, 0.92);
    text-shadow: 0 6px 18px rgba(2, 6, 23, 0.34);
}
[data-theme="light"] .public-hero .trust-chip {
    background: rgba(15, 23, 42, 0.18);
    color: #ffffff;
    border-color: rgba(255, 255, 255, 0.18);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}
[data-theme="light"] .public-hero .trust-chip i {
    color: #7dd3fc;
}
[data-theme="light"] .public-hero .quick-label {
    color: rgba(255, 255, 255, 0.88);
    text-shadow: 0 4px 14px rgba(2, 6, 23, 0.28);
}
[data-theme="light"] .public-hero .quick-chip {
    background: rgba(15, 23, 42, 0.18);
    color: #ffffff;
    border-color: rgba(255, 255, 255, 0.18);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}
[data-theme="light"] .public-hero .quick-chip:hover {
    background: rgba(30, 41, 59, 0.32);
}
[data-theme="light"] .section-kicker {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.08), rgba(20, 184, 166, 0.08));
    color: #1e40af;
    border-color: rgba(59, 130, 246, 0.16);
}
[data-theme="light"] .section-kicker::before,
[data-theme="light"] .section-kicker::after {
    background: rgba(37, 99, 235, 0.52);
    border-color: transparent;
}
[data-theme="light"] .section-subtitle {
    color: #5b6475;
}
[data-theme="light"] .step-card {
    background: linear-gradient(150deg, #ffffff, #f8fafc);
    border-color: rgba(148, 163, 184, 0.2);
    box-shadow: 0 16px 28px rgba(15, 23, 42, 0.05);
}
[data-theme="light"] .step-card p {
    color: #64748b;
}
[data-theme="light"] .featured-card {
    background: linear-gradient(160deg, #ffffff, #f8fbff);
    border-color: rgba(148, 163, 184, 0.18);
    box-shadow: 0 20px 36px rgba(15, 23, 42, 0.05);
}
[data-theme="light"] .featured-title {
    color: #0f172a;
}
[data-theme="light"] .featured-meta {
    color: #475569;
}
[data-theme="light"] .featured-meta i {
    color: #0ea5e9;
}
[data-theme="light"] .featured-nav {
    background: rgba(255, 255, 255, 0.96);
    color: #0f172a;
    border-color: rgba(148, 163, 184, 0.2);
}
[data-theme="light"] .upcoming-card {
    background: linear-gradient(160deg, #ffffff, #f8fbff);
    border-color: rgba(148, 163, 184, 0.18);
    box-shadow: 0 20px 36px rgba(15, 23, 42, 0.05);
}
[data-theme="light"] .upcoming-title {
    color: #0f172a;
}
[data-theme="light"] .upcoming-meta {
    color: #475569;
}
[data-theme="light"] .upcoming-meta i {
    color: #0ea5e9;
}
[data-theme="light"] .popular-card {
    background: linear-gradient(160deg, #ffffff, #f8fbff);
    border-color: rgba(148, 163, 184, 0.18);
    box-shadow: 0 20px 36px rgba(15, 23, 42, 0.05);
}
[data-theme="light"] .popular-title {
    color: #0f172a;
}
[data-theme="light"] .popular-meta {
    color: #475569;
}
[data-theme="light"] .popular-meta i {
    color: #0ea5e9;
}
[data-theme="light"] .city-card {
    background: linear-gradient(150deg, #ffffff, #f8fbff);
    border-color: rgba(148, 163, 184, 0.18);
    color: #0f172a;
    box-shadow: 0 16px 28px rgba(15, 23, 42, 0.04);
}
[data-theme="light"] .city-badge {
    color: #0f172a !important;
    background: linear-gradient(180deg, rgba(239, 246, 255, 0.98), rgba(219, 234, 254, 0.96));
    border: 1px solid rgba(147, 197, 253, 0.9);
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.75),
        0 6px 14px rgba(59, 130, 246, 0.12);
    text-shadow: none !important;
}
[data-theme="light"] .city-card--featured .city-badge,
[data-theme="light"] .city-card--featured:hover .city-badge,
[data-theme="light"] .city-card--featured .city-badge * {
    color: #0f172a !important;
    opacity: 1 !important;
    text-shadow: none !important;
}
[data-theme="light"] .city-meta {
    color: #475569;
}
[data-theme="light"] .city-subtitle {
    color: rgba(241, 245, 249, 0.86);
}
[data-theme="light"] .city-meta-chip {
    border-color: rgba(255, 255, 255, 0.18);
    background: rgba(8, 15, 31, 0.14);
}
[data-theme="light"] .city-meta i {
    color: #0ea5e9;
}
[data-theme="light"] .testimonial-card {
    background: linear-gradient(160deg, #ffffff, #f8fafc);
    border-color: rgba(59, 130, 246, 0.2);
}
[data-theme="light"] .testimonial-user .role {
    color: #64748b;
}
[data-theme="light"] .faq-search i {
    color: #64748b;
}
[data-theme="light"] .faq-search input {
    background: rgba(226, 232, 240, 0.7);
    color: #0f172a;
    border-color: rgba(59, 130, 246, 0.2);
}
[data-theme="light"] .faq-accordion .accordion-button {
    background: linear-gradient(160deg, #ffffff, #f8fafc);
    border-color: rgba(59, 130, 246, 0.2);
    color: #0f172a;
}
[data-theme="light"] .faq-accordion .accordion-body {
    background: #ffffff;
    border-color: rgba(59, 130, 246, 0.2);
    color: #475569;
}
[data-theme="light"] .trend-card {
    background:
        radial-gradient(circle at top right, rgba(191, 219, 254, 0.45), transparent 28%),
        linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(241, 245, 249, 0.92));
    border-color: rgba(148, 163, 184, 0.2);
    box-shadow: 0 18px 36px rgba(15, 23, 42, 0.06);
}
[data-theme="light"] .trend-subtitle,
[data-theme="light"] .trend-label {
    color: #475569;
}
[data-theme="light"] .cta-shell {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.96), rgba(226, 232, 240, 0.85));
    border-color: rgba(59, 130, 246, 0.2);
}
[data-theme="light"] .cta-subtitle {
    color: #475569;
}
[data-theme="light"] .hero-stat-card {
    background: #ffffff;
    border-color: rgba(148, 163, 184, 0.38);
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.12);
}
[data-theme="light"] .hero-spotlight-card {
    border-color: rgba(148, 163, 184, 0.28);
    box-shadow: 0 16px 34px rgba(15, 23, 42, 0.12);
}
[data-theme="light"] .hero-spotlight-overlay {
    background:
        linear-gradient(180deg, rgba(255, 255, 255, 0.08) 0%, rgba(15, 23, 42, 0.34) 56%, rgba(15, 23, 42, 0.76) 100%),
        radial-gradient(circle at top right, rgba(59, 130, 246, 0.2), transparent 35%);
}
[data-theme="light"] .public-hero .hero-spotlight-body,
[data-theme="light"] .public-hero .hero-spotlight-body h3,
[data-theme="light"] .public-hero .hero-spotlight-body p,
[data-theme="light"] .public-hero .hero-spotlight-meta,
[data-theme="light"] .public-hero .hero-spotlight-meta span,
[data-theme="light"] .public-hero .hero-spotlight-meta i {
    color: #ffffff !important;
}
[data-theme="light"] .public-hero .hero-spotlight-kicker {
    color: #ffffff;
    background: rgba(15, 23, 42, 0.18);
    border-color: rgba(255, 255, 255, 0.18);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}
[data-theme="light"] .public-hero .hero-spotlight-body h3 {
    text-shadow: 0 10px 24px rgba(2, 6, 23, 0.32);
}
[data-theme="light"] .public-hero .hero-spotlight-body p,
[data-theme="light"] .public-hero .hero-spotlight-meta {
    text-shadow: 0 6px 18px rgba(2, 6, 23, 0.28);
}
[data-theme="light"] .hero-mini-card {
    background: linear-gradient(145deg, #ffffff, #f8fafc);
    border-color: rgba(59, 130, 246, 0.18);
    box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08);
}
[data-theme="light"] .hero-mini-value {
    color: #0f172a;
}
[data-theme="light"] .hero-mini-copy {
    color: #475569;
}
[data-theme="light"] .promo-card {
    background: linear-gradient(150deg, #ffffff, #f8fafc);
    border-color: rgba(59, 130, 246, 0.2);
}
[data-theme="light"] .promo-title {
    color: #0f172a;
}
[data-theme="light"] .promo-code {
    background: rgba(226, 232, 240, 0.7);
    color: #0f172a;
}
[data-theme="light"] .promo-cap,
[data-theme="light"] .promo-footer {
    color: #475569;
}
[data-theme="light"] .hero-stat-card h2 {
    color: #0f172a;
}
[data-theme="light"] .hero-badge {
    color: #0c4a6e;
    background: rgba(14, 116, 144, 0.14);
    border-color: rgba(14, 116, 144, 0.28);
}
[data-theme="light"] .stat-blue,
[data-theme="light"] .stat-cyan,
[data-theme="light"] .stat-violet { color: #2563eb; }
[data-theme="light"] .stat-cyan { color: #0891b2; }
[data-theme="light"] .stat-violet { color: #7c3aed; }
[data-theme="light"] .hero-stat-label {
    color: #334155;
}
[data-theme="light"] .hero-stat-copy {
    color: #475569;
}
[data-theme="light"] .preview-caption {
    background: linear-gradient(180deg, rgba(248, 250, 252, 0.74), rgba(248, 250, 252, 0.96));
    border-color: rgba(148, 163, 184, 0.35);
    color: #0f172a;
}
[data-theme="light"] .preview-card {
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.74), rgba(248, 250, 252, 0.9));
}
[data-theme="light"] .preview-kicker {
    color: #1d4ed8;
    background: rgba(191, 219, 254, 0.55);
    border-color: rgba(59, 130, 246, 0.35);
}
[data-theme="light"] .preview-subtitle {
    color: #334155;
}
[data-theme="light"] .preview-caption p {
    color: #334155;
}
[data-theme="light"] .preview-time {
    color: #0f172a;
    background: rgba(248, 250, 252, 0.92);
    border-color: rgba(148, 163, 184, 0.42);
}
[data-theme="light"] .preview-dots {
    background: rgba(255, 255, 255, 0.86);
    border-color: rgba(148, 163, 184, 0.3);
}
[data-theme="light"] .preview-dot {
    background: #475569;
}
[data-theme="light"] .preview-nav-btn {
    color: #0f172a;
    background: rgba(255, 255, 255, 0.9);
    border-color: rgba(148, 163, 184, 0.4);
}
[data-theme="light"] .feature-card h3,
[data-theme="light"] .feature-card span {
    color: #0f172a;
}
[data-theme="light"] .feature-card .text-muted,
[data-theme="light"] .feature-card .feature-list li {
    color: #334155 !important;
}
[data-theme="light"] .bg-primary-soft { background: rgba(59, 130, 246, 0.1); }
[data-theme="light"] .bg-info-soft { background: rgba(6, 182, 212, 0.1); }
[data-theme="light"] .bg-success-soft { background: rgba(16, 185, 129, 0.1); }
[data-theme="light"] .landing-shell,
[data-theme="light"] .landing-shell.bg-elegant,
[data-theme="light"] .landing-shell.bg-aurora,
[data-theme="light"] .landing-shell.bg-cinematic,
[data-theme="light"] .landing-shell.bg-luminous {
    background: #ffffff !important;
    border: 0 !important;
    box-shadow: 0 18px 44px rgba(15, 23, 42, 0.05);
}
[data-theme="light"] .landing-shell::before,
[data-theme="light"] .landing-shell::after {
    display: none;
}
[data-theme="light"] .section-block {
    background: #ffffff;
    border: 0 !important;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.04);
}
[data-theme="light"] .public-hero.section-block {
    background: #ffffff;
    border: 0 !important;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.04);
    padding: 1.5rem;
}
[data-theme="light"] .hero-video,
[data-theme="light"] .hero-video::before,
[data-theme="light"] .hero-video::after,
[data-theme="light"] .hero-spotlight-media,
[data-theme="light"] .hero-spotlight-overlay {
    display: none;
}
[data-theme="light"] .public-hero .hero-title,
[data-theme="light"] .public-hero .hero-copy,
[data-theme="light"] .public-hero .hero-pill,
[data-theme="light"] .public-hero .hero-pill .bi,
[data-theme="light"] .public-hero .quick-label,
[data-theme="light"] .public-hero .quick-chip,
[data-theme="light"] .public-hero .trust-chip,
[data-theme="light"] .public-hero .trust-chip i,
[data-theme="light"] .public-hero .hero-spotlight-body,
[data-theme="light"] .public-hero .hero-spotlight-body h3,
[data-theme="light"] .public-hero .hero-spotlight-body p,
[data-theme="light"] .public-hero .hero-spotlight-meta,
[data-theme="light"] .public-hero .hero-spotlight-meta span,
[data-theme="light"] .public-hero .hero-spotlight-meta i,
[data-theme="light"] .public-hero .hero-spotlight-kicker {
    color: #0f172a !important;
    text-shadow: none !important;
}
[data-theme="light"] .public-hero .hero-copy {
    color: #475569 !important;
}
[data-theme="light"] .public-hero .hero-pill,
[data-theme="light"] .public-hero .hero-spotlight-kicker {
    background: rgba(59, 130, 246, 0.08);
    color: #1d4ed8 !important;
    border-color: rgba(96, 165, 250, 0.24);
    box-shadow: none;
    backdrop-filter: none;
    -webkit-backdrop-filter: none;
}
[data-theme="light"] .public-hero .quick-label {
    color: #64748b !important;
}
[data-theme="light"] .public-hero .quick-chip,
[data-theme="light"] .public-hero .trust-chip {
    background: #ffffff;
    color: #334155 !important;
    border-color: rgba(148, 163, 184, 0.18);
    box-shadow: none;
    backdrop-filter: none;
    -webkit-backdrop-filter: none;
}
[data-theme="light"] .public-hero .quick-chip:hover {
    background: #eff6ff;
}
[data-theme="light"] .hero-spotlight-card,
[data-theme="light"] .hero-mini-card,
[data-theme="light"] .hero-stat-card,
[data-theme="light"] .step-card {
    background: #ffffff;
    border-color: rgba(148, 163, 184, 0.28);
    box-shadow: 0 14px 28px rgba(15, 23, 42, 0.05);
}
[data-theme="light"] .step-icon {
    background: rgba(239, 246, 255, 0.9);
    color: #2563eb;
    border-color: rgba(96, 165, 250, 0.24);
}

.landing-shell {
    border-color: rgba(59, 130, 246, 0.1);
}
.section-block {
    border-color: rgba(59, 130, 246, 0.1);
}
.feature-card {
    border-color: rgba(148, 163, 184, 0.14);
    box-shadow: 0 12px 26px rgba(2, 6, 23, 0.18);
}
.feature-card:hover {
    border-color: rgba(96, 165, 250, 0.2);
}
.cta-shell {
    border-color: rgba(56, 189, 248, 0.16);
    box-shadow: 0 18px 38px rgba(2, 6, 23, 0.22);
}
[data-theme="light"] .landing-shell,
[data-theme="light"] .section-block,
[data-theme="light"] .feature-card,
[data-theme="light"] .cta-shell,
[data-theme="light"] .public-hero.section-block,
[data-theme="light"] .hero-spotlight-card,
[data-theme="light"] .hero-mini-card,
[data-theme="light"] .hero-stat-card,
[data-theme="light"] .step-card {
    border-color: rgba(148, 163, 184, 0.28) !important;
}

@media (prefers-reduced-motion: reduce) {
    .landing-shell * {
        animation: none !important;
        transition: none !important;
    }
}

@media (max-width: 1199.98px) {
    .public-hero {
        min-height: auto;
    }
}
@media (max-width: 991.98px) {
    .hero-video {
        background-position: center 34%;
    }
    .hero-title {
        max-width: 100%;
    }
    .hero-copy {
        max-width: 100%;
    }
}
@media (max-width: 575.98px) {
    .page-shell-landing {
        background: transparent !important;
    }
    .landing-shell,
    .section-block,
    .public-hero.section-block,
    .public-hero .col-xl-7,
    .public-hero .col-xl-5 {
        width: 100%;
        max-width: 100%;
    }
    .public-hero .col-xl-7 {
        padding-right: 0 !important;
    }
    .public-hero .col-xl-7 > * {
        width: 100% !important;
        max-width: 100% !important;
    }
    .public-hero .col-xl-7 > .hero-pill {
        width: fit-content !important;
        max-width: 100% !important;
    }
    .public-hero > .row {
        --bs-gutter-x: 0;
        --bs-gutter-y: 0.95rem;
        margin-inline: 0;
    }
    .public-hero > .row > [class*="col-"] {
        padding-inline: 0;
    }
    .hero-video {
        inset: -4% -20%;
        background-position: center 36%;
    }
    .landing-shell {
        gap: 0;
        padding: 0;
        border-radius: 0;
        align-items: stretch;
        background: linear-gradient(180deg, #f9fbff 0%, #eef4fb 100%);
        box-shadow: none;
    }
    .landing-shell::before,
    .landing-shell::after {
        display: none;
    }
    .section-block {
        padding: 1.35rem 1.25rem;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }
    .public-hero.section-block {
        width: 100%;
        max-width: 100%;
        min-height: 720px;
        padding: 0;
        position: relative;
        overflow: hidden;
        background: #0f1c35;
        border-radius: 0 0 28px 28px;
    }
    .public-hero.section-block::after{
        content:"";
        position:absolute;
        inset:0;
        background:linear-gradient(180deg, rgba(7, 14, 30, 0.28) 0%, rgba(8, 16, 36, 0.48) 28%, rgba(8, 17, 35, 0.66) 64%, rgba(22, 35, 33, 0.92) 100%);
        pointer-events:none;
    }
    .section-title {
        font-size: 2rem;
        line-height: 1.08;
        margin-top: 0.25rem;
        color:#1e3259!important;
        letter-spacing:-0.03em;
    }
    .section-subtitle {
        font-size: 1rem;
        display: block;
        color:#64748b!important;
    }
    .hero-pill,
    .action-group,
    .trust-row,
    .quick-filter,
    .hero-spotlight-card,
    .hero-mini-grid,
    .promo-stack,
    .section-kicker,
    .steps-section,
    .trend-section,
    .testimonial-section,
    .faq-section,
    .cta-section {
        display:none!important;
    }
    .public-hero > .row{
        position:relative;
        z-index:1;
        min-height:720px;
        padding:0;
    }
    .public-hero .col-xl-7{
        display:flex;
        flex-direction:column;
        justify-content:flex-end;
        min-height:720px;
        padding: 9.4rem 1.5rem 18rem !important;
    }
    .public-hero .col-xl-5{
        position:absolute;
        left:0;
        right:0;
        bottom:0;
        padding:0 0 0.2rem!important;
    }
    .hero-video{
        inset:0;
        background-position:center center;
        filter:brightness(.62);
    }
    .hero-title {
        margin-top: 0 !important;
        margin-bottom: 1rem !important;
        font-size: 3.05rem;
        line-height: 0.98;
        letter-spacing: -0.045em;
        text-wrap: balance;
        overflow-wrap: anywhere;
        color:#ffffff!important;
    }
    .hero-copy {
        font-size: 0.98rem;
        line-height: 1.72;
        max-width: 20ch;
        color:rgba(241,245,249,.88)!important;
        margin-bottom:0;
    }
    .hero-stat-card {
        margin:0 0.95rem;
        padding: 1rem 1.05rem;
        border-radius: 22px 22px 0 0;
        background: linear-gradient(180deg, rgba(51,65,60,.96), rgba(43,59,55,.98));
        border:1px solid rgba(255,255,255,.12);
        box-shadow: 0 -10px 24px rgba(15,23,42,.18);
        backdrop-filter: blur(14px);
    }
    .hero-stat-headline,
    .hero-separator,
    .hero-stat-copy{
        display:none!important;
    }
    .hero-stat-grid .col-6{
        padding:0;
    }
    .hero-stat-unit{
        display:flex;
        align-items:center;
        gap:.85rem;
        min-height:92px;
        padding:1rem 0.9rem;
        border-top:1px solid rgba(255,255,255,.08);
    }
    .hero-stat-grid .col-6:nth-child(-n+2) .hero-stat-unit{
        border-top:0;
    }
    .hero-stat-grid .col-6:nth-child(odd) .hero-stat-unit{
        border-right:1px solid rgba(255,255,255,.1);
    }
    .hero-stat-icon{
        width:48px;
        height:48px;
        min-width:48px;
        border-radius:14px;
        background:rgba(255,255,255,.08);
        border:1px solid rgba(255,255,255,.12);
        display:flex;
        align-items:center;
        justify-content:center;
        color:#f8fafc;
        font-size:1.25rem;
    }
    .hero-stat-number{
        font-size:1.55rem!important;
        line-height:1;
        text-align:left;
        color:#ffffff!important;
    }
    .hero-stat-label{
        margin-top:.3rem;
        font-size:.78rem!important;
        line-height:1.4;
        text-align:left;
        color:rgba(226,232,240,.8)!important;
    }
    .featured-section{
        padding:2rem 1.35rem 2.2rem;
        background:#f8fbf5;
    }
    .upcoming-section,
    .popular-section,
    .city-section{
        padding:0 1.35rem 2.2rem;
        background:#f8fbf5;
    }
    .featured-section .section-head{
        max-width:none;
        margin-inline:0;
        text-align:left!important;
        margin-bottom:1.4rem!important;
    }
    .upcoming-section .section-head,
    .popular-section .section-head,
    .city-section .section-head{
        max-width:none;
        margin-inline:0;
        text-align:left!important;
        margin-bottom:1.25rem!important;
    }
    .featured-section .section-title{
        font-size:2rem;
        margin-bottom:.45rem;
    }
    .upcoming-section .section-title,
    .popular-section .section-title,
    .city-section .section-title{
        font-size:1.85rem;
        margin-bottom:.4rem;
    }
    .featured-section .section-subtitle{
        max-width:22ch;
    }
    .upcoming-section .section-subtitle,
    .popular-section .section-subtitle,
    .city-section .section-subtitle{
        max-width:24ch;
    }
    .featured-wrap--overlay{
        padding:0;
    }
    .featured-nav{
        display:inline-flex!important;
        width:58px;
        height:58px;
        border-radius:999px;
        background:#ffffff;
        color:#1f3561;
        border:1px solid rgba(210,219,232,.92);
        box-shadow:0 8px 18px rgba(15,23,42,.08);
    }
    .featured-wrap--overlay .featured-nav{
        top:-4.85rem;
        transform:none;
    }
    .featured-wrap--overlay .featured-nav[data-featured-nav="prev"]{
        left:auto;
        right:4.4rem;
    }
    .featured-wrap--overlay .featured-nav[data-featured-nav="next"]{
        right:0;
    }
    .featured-track{
        grid-auto-columns:78%;
        gap:1rem;
        padding:0.25rem 0 1.2rem;
        overflow-x:auto;
        scrollbar-width:none;
    }
    .upcoming-track,
    .popular-track,
    .city-track{
        grid-auto-columns:78%;
        gap:1rem;
        padding:0.25rem 0 1.2rem;
        overflow-x:auto;
        scrollbar-width:none;
        scroll-snap-type:x mandatory;
    }
    .featured-track::-webkit-scrollbar{
        display:none;
    }
    .upcoming-track::-webkit-scrollbar,
    .popular-track::-webkit-scrollbar,
    .city-track::-webkit-scrollbar{
        display:none;
    }
    .featured-card{
        border-radius:28px;
        border:0;
        background:#ffffff;
        box-shadow:0 14px 38px rgba(31,53,97,.12);
        overflow:hidden;
    }
    .upcoming-card,
    .popular-card,
    .city-card{
        border-radius:28px;
        border:0;
        background:#ffffff;
        box-shadow:0 14px 38px rgba(31,53,97,.10);
        overflow:hidden;
        scroll-snap-align:center;
    }
    .featured-media{
        height:370px;
    }
    .upcoming-media,
    .popular-media{
        height:260px;
    }
    .featured-body{
        position:absolute;
        inset:auto 0 0 0;
        padding:1.25rem 1.25rem 1.35rem;
        background:linear-gradient(180deg, transparent, rgba(8,16,34,.84) 56%, rgba(8,16,34,.92) 100%);
    }
    .featured-card{position:relative}
    .featured-title{
        color:#ffffff!important;
        font-size:1.1rem;
        margin-bottom:.3rem;
    }
    .featured-meta{
        color:rgba(226,232,240,.84);
        margin-bottom:.9rem;
    }
    .featured-card .btn{
        width:auto;
        min-width:180px;
        border-radius:18px;
        background:#20459b;
        border-color:#20459b;
        color:#ffffff;
        padding:.78rem 1.15rem;
    }
    .upcoming-body,
    .popular-body{
        padding:1.05rem 1.05rem 1.15rem;
    }
    .upcoming-title,
    .popular-title,
    .city-name{
        color:#1f3561!important;
        font-size:1.05rem;
    }
    .upcoming-meta,
    .popular-meta,
    .city-subtitle,
    .city-meta{
        color:#6f7d97!important;
    }
    .upcoming-actions .btn,
    .popular-actions .btn{
        border-radius:16px;
        background:#20459b;
        border-color:#20459b;
        color:#fff;
        width:100%;
    }
    .carousel-wrap{
        padding:0;
    }
    .carousel-wrap .carousel-nav{
        display:inline-flex!important;
        width:58px;
        height:58px;
        border-radius:999px;
        background:#ffffff;
        color:#1f3561;
        border:1px solid rgba(210,219,232,.92);
        box-shadow:0 8px 18px rgba(15,23,42,.08);
        top:-4.6rem;
        transform:none;
    }
    .carousel-wrap .carousel-nav[data-upcoming-nav="prev"],
    .carousel-wrap .carousel-nav[data-popular-nav="prev"],
    .city-wrap .carousel-nav[data-city-nav="prev"]{
        left:auto;
        right:4.4rem;
    }
    .carousel-wrap .carousel-nav[data-upcoming-nav="next"],
    .carousel-wrap .carousel-nav[data-popular-nav="next"],
    .city-wrap .carousel-nav[data-city-nav="next"]{
        right:0;
    }
    .feature-section{
        padding:0 1.35rem 2.3rem;
        background:#f8fbf5;
    }
    .feature-section .row{
        --bs-gutter-x:0;
        --bs-gutter-y:0;
    }
    .feature-section .row > [class*="col-"]:not(:first-child){
        display:none;
    }
    .feature-card{
        padding:1.5rem 1.25rem!important;
        border-radius:22px;
        background:#ffffff;
        box-shadow:0 12px 30px rgba(31,53,97,.08);
        border:0;
    }
    .feature-card h3{
        color:#1f3561!important;
        font-size:2rem;
        line-height:1.05;
        margin-bottom:.55rem!important;
    }
    .feature-card p,
    .feature-list li,
    .feature-card span{
        color:#71809b!important;
        font-size:.98rem;
        line-height:1.68;
    }
    .feature-card .feature-icon{
        width:56px;
        height:56px;
        min-width:56px;
        border-radius:18px!important;
        background:#eef4ff!important;
    }
}
@media (max-width: 420px) {
    .hero-title {
        font-size: 2.6rem;
    }
    .section-title {
        font-size: 1.8rem;
    }
    .hero-copy,
    .section-subtitle,
    .feature-list li {
        font-size: 0.9rem;
    }
    .public-hero.section-block,
    .public-hero > .row,
    .public-hero .col-xl-7{
        min-height:680px;
    }
    .public-hero .col-xl-7{
        padding: 8.5rem 1.2rem 17rem !important;
    }
    .hero-stat-card{margin:0 .7rem}
    .featured-track{grid-auto-columns:84%}
    .upcoming-track,
    .popular-track,
    .city-track{grid-auto-columns:84%}
    .featured-media{height:330px}
    .upcoming-media,
    .popular-media{height:220px}
    .featured-card .btn{min-width:160px}
    .carousel-wrap .carousel-nav,
    .featured-nav{
        width:52px;
        height:52px;
    }
}
@media (max-width: 767.98px) {
    .landing-shell,
    .section-block,
    .step-card,
    .featured-card,
    .upcoming-card,
    .popular-card,
    .city-card,
    .trend-card,
    .feature-card,
    .cta-shell,
    .hero-stat-card,
    .hero-mini-card,
    .hero-spotlight-card {
        box-shadow: none !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        filter: none !important;
    }
    .landing-shell *,
    .landing-shell *::before,
    .landing-shell *::after {
        animation: none !important;
        transition: none !important;
    }
    .hero-video::before,
    .hero-video::after,
    .landing-shell::before,
    .landing-shell::after {
        display: none !important;
    }
    .popular-track {
        grid-auto-columns: 82%;
    }
    .popular-actions {
        flex-direction: column;
        align-items: stretch;
    }
    .popular-actions .btn {
        width: 100%;
    }
    .popular-chip {
        align-self: flex-start;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const isMobileViewport = window.matchMedia('(max-width: 767.98px)').matches;
    const revealItems = document.querySelectorAll('.reveal');
    if (revealItems.length && isMobileViewport) {
        revealItems.forEach((item) => item.classList.add('reveal-visible'));
    }
    if (revealItems.length && !isMobileViewport) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('reveal-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });
        revealItems.forEach((item) => observer.observe(item));
    }

    const carouselEl = document.getElementById('previewCarousel');
    if (carouselEl && typeof bootstrap !== 'undefined' && bootstrap.Carousel && !isMobileViewport) {
        const carouselApi = bootstrap.Carousel.getOrCreateInstance(carouselEl);
        const formatTime = function (seconds) {
            const safe = Number.isFinite(seconds) && seconds >= 0 ? Math.floor(seconds) : 0;
            const m = String(Math.floor(safe / 60)).padStart(2, '0');
            const s = String(safe % 60).padStart(2, '0');
            return m + ':' + s;
        };

        const bindVideoTimer = function (video) {
            const slide = video.closest('.carousel-item');
            const timer = slide ? slide.querySelector('[data-preview-time]') : null;
            if (!timer) return;

            const update = function () {
                const hasValidDuration = Number.isFinite(video.duration) && video.duration > 0;
                if (!hasValidDuration) {
                    timer.textContent = '00:00 / --:--';
                    return;
                }

                const current = formatTime(video.currentTime);
                const total = formatTime(video.duration);
                timer.textContent = current + ' / ' + total;
            };

            ['loadedmetadata', 'loadeddata', 'canplay', 'timeupdate', 'durationchange', 'seeking', 'play', 'pause'].forEach(function (eventName) {
                video.addEventListener(eventName, update);
            });

            video.addEventListener('error', function () {
                timer.textContent = '00:00 / --:--';
            });

            update();
        };

        const pauseAllVideos = function () {
            carouselEl.querySelectorAll('video').forEach(function (video) {
                video.pause();
            });
        };

        carouselEl.addEventListener('slide.bs.carousel', pauseAllVideos);
        carouselEl.querySelectorAll('video').forEach(bindVideoTimer);
        carouselApi.pause();
    }

    const featuredTrack = document.getElementById('featuredTrack');
    if (featuredTrack) {
        document.querySelectorAll('[data-featured-nav]').forEach(function (button) {
            button.addEventListener('click', function () {
                const dir = button.getAttribute('data-featured-nav');
                const scrollAmount = featuredTrack.clientWidth * 0.85;
                featuredTrack.scrollBy({
                    left: dir === 'next' ? scrollAmount : -scrollAmount,
                    behavior: 'smooth',
                });
            });
        });
    }

    const upcomingTrack = document.getElementById('upcomingTrack');
    if (upcomingTrack) {
        document.querySelectorAll('[data-upcoming-nav]').forEach(function (button) {
            button.addEventListener('click', function () {
                const dir = button.getAttribute('data-upcoming-nav');
                const scrollAmount = upcomingTrack.clientWidth * 0.85;
                upcomingTrack.scrollBy({
                    left: dir === 'next' ? scrollAmount : -scrollAmount,
                    behavior: 'smooth',
                });
            });
        });
    }

    const popularTrack = document.getElementById('popularTrack');
    if (popularTrack) {
        document.querySelectorAll('[data-popular-nav]').forEach(function (button) {
            button.addEventListener('click', function () {
                const dir = button.getAttribute('data-popular-nav');
                const scrollAmount = popularTrack.clientWidth * 0.85;
                popularTrack.scrollBy({
                    left: dir === 'next' ? scrollAmount : -scrollAmount,
                    behavior: 'smooth',
                });
            });
        });
    }

    const cityTrack = document.getElementById('cityTrack');
    if (cityTrack) {
        document.querySelectorAll('[data-city-nav]').forEach(function (button) {
            button.addEventListener('click', function () {
                const dir = button.getAttribute('data-city-nav');
                const scrollAmount = cityTrack.clientWidth * 0.85;
                cityTrack.scrollBy({
                    left: dir === 'next' ? scrollAmount : -scrollAmount,
                    behavior: 'smooth',
                });
            });
        });
    }

    const testimonialTrack = document.querySelector('.testimonial-track');
    if (testimonialTrack) {
        const autoSlide = () => {
            testimonialTrack.scrollBy({ left: testimonialTrack.clientWidth * 0.6, behavior: 'smooth' });
        };
        setInterval(autoSlide, 4500);

        document.querySelectorAll('[data-testimonial-nav]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const dir = btn.getAttribute('data-testimonial-nav');
                testimonialTrack.scrollBy({
                    left: dir === 'next' ? testimonialTrack.clientWidth * 0.6 : -testimonialTrack.clientWidth * 0.6,
                    behavior: 'smooth',
                });
            });
        });
    }

    const trendCountEl = document.querySelector('[data-trend-count]');
    if (trendCountEl) {
        const animateCount = (from, to) => {
            const start = performance.now();
            const duration = 800;
            const step = (now) => {
                const progress = Math.min(1, (now - start) / duration);
                const value = Math.round(from + (to - from) * progress);
                trendCountEl.textContent = value;
                if (progress < 1) {
                    requestAnimationFrame(step);
                }
            };
            requestAnimationFrame(step);
        };

        const refreshTrend = async () => {
            try {
                const response = await fetch("{{ route('public.search.suggestions') }}?trend=1");
                const data = await response.json();
                if (data && typeof data.trend === 'number') {
                    const current = parseInt(trendCountEl.textContent || '0', 10) || 0;
                    animateCount(current, data.trend);
                }
            } catch (error) {
                // ignore
            }
        };
        refreshTrend();
        setInterval(refreshTrend, 15000);
    }

    const faqSearch = document.getElementById('faqSearch');
    if (faqSearch) {
        faqSearch.addEventListener('input', () => {
            const keyword = faqSearch.value.trim().toLowerCase();
            document.querySelectorAll('.faq-accordion .accordion-item').forEach((item) => {
                const text = item.textContent.toLowerCase();
                item.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }

});
</script>
@endsection
