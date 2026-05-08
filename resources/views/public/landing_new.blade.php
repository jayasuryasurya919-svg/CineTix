@extends('user.layouts.app')

@section('content')
{{-- Hero Section --}}
<section class="hero-section position-relative overflow-hidden">
    <div class="hero-background">
        <div class="gradient-orbs">
            <div class="gradient-orb orb-1"></div>
            <div class="gradient-orb orb-2"></div>
            <div class="gradient-orb orb-3"></div>
        <div class="grid-pattern"></div>
    
    <div class="container position-relative">
        <div class="row min-vh-75 align-items-center py-5">
            <div class="col-lg-7">
                <div class="hero-content animate-fade-in">
                    <span class="hero-badge">
                        <span class="pulse-dot"></span>
                        Eventix Platform
                    </span>
                    <h1 class="hero-title mt-4">
                        Pesan Tiket Event<br>
                        <span class="text-gradient">Cepat, Rapi, &amp; Bebas Antre</span>
                    </h1>
                    <p class="hero-description mt-4 mb-4">
                        Nikmati pengalaman pemesanan tiket yang modern dan efisien untuk berbagai event.
                        Kelola reservasi Anda dengan mudah dan dapatkan tiket digital langsung di genggaman.
                    </p>
                    
                    <div class="hero-actions d-flex flex-wrap gap-3">
                        <a href="{{ route('public.showtimes') }}" class="btn btn-primary btn-lg px-4">
                            <i class="bi bi-calendar-event me-2"></i>Lihat Jadwal
                        </a>
                        <a href="{{ route('user.login') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-person me-2"></i>Login
                        </a>
                        <a href="{{ route('user.register') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-person-plus me-2"></i>Daftar
                        </a>
                    </div>
            </div>
            
            <div class="col-lg-5 mt-5 mt-lg-0">
                <div class="hero-stats-card animate-slide-up">
                    <div class="stats-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h3 class="mb-0">
                                <span class="status-indicator"></span>
                                Eventix Stats
                            </h3>
                            <span class="live-badge">
                                <i class="bi bi-circle-fill"></i> Live
                            </span>
                        </div>
                    
                    <div class="stats-grid mt-4">
                        <div class="stat-item">
                            <div class="stat-value stat-blue">{{ number_format($stats['events']) }}</div>
                            <div class="stat-label">Events</div>
                        <div class="stat-item">
                            <div class="stat-value stat-cyan">{{ number_format($stats['studios']) }}</div>
                            <div class="stat-label">Studios</div>
                        <div class="stat-item">
                            <div class="stat-value stat-violet">{{ number_format($stats['jadwals']) }}</div>
                            <div class="stat-label">Sessions</div>
                    </div>
                    
                    <div class="stats-footer mt-4">
                        <p class="mb-0 text-muted small">
                            <i class="bi bi-graph-up-arrow me-2"></i>
                            Sistem real-time yang membantu mengelola event dengan efisien
                        </p>
                    </div>
            </div>
    </div>
</section>

{{-- Features Section --}}
<section class="features-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Mengapa Memilih Eventix?</h2>
            <p class="text-muted mt-3">Platform pemesanan tiket event terbaik untuk pengalaman Anda</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <div class="feature-icon bg-primary-subtle">
                        <i class="bi bi-lightning-charge text-primary"></i>
                    </div>
                    <h4 class="mt-3">Pemesanan Cepat</h4>
                    <p class="text-muted mb-0">Proses pemesanan yang cepat dan mudah dalam beberapa klik saja.</p>
                </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <div class="feature-icon bg-success-subtle">
                        <i class="bi bi-shield-check text-success"></i>
                    </div>
                    <h4 class="mt-3">Aman &amp; Terjamin</h4>
                    <p class="text-muted mb-0">Sistem keamanan tingkat tinggi untuk melindungi data Anda.</p>
                </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <div class="feature-icon bg-warning-subtle">
                        <i class="bi bi-qr-code text-warning"></i>
                    </div>
                    <h4 class="mt-3">E-Ticket Digital</h4>
                    <p class="text-muted mb-0">Tiket digital dengan QR code yang mudah divalidasi.</p>
                </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <div class="feature-icon bg-info-subtle">
                        <i class="bi bi-clock-history text-info"></i>
                    </div>
                    <h4 class="mt-3">Riwayat Lengkap</h4>
                    <p class="text-muted mb-0">Simpan semua riwayat pemesanan Anda dengan mudah.</p>
                </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <div class="feature-icon bg-danger-subtle">
                        <i class="bi bi-gift text-danger"></i>
                    </div>
                    <h4 class="mt-3">Voucher &amp; Promo</h4>
                    <p class="text-muted mb-0">Nikmati berbagai voucher dan promo menarik.</p>
                </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <div class="feature-icon bg-purple-subtle">
                        <i class="bi bi-headset text-purple"></i>
                    </div>
                    <h4 class="mt-3">Dukungan 24/7</h4>
                    <p class="text-muted mb-0">Tim support siap membantu Anda kapan saja.</p>
                </div>
        </div>
</section>

{{-- Preview Section --}}
@if(count($previewItems) > 0)
<section class="preview-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Preview Eventix</h2>
            <p class="text-muted mt-3">Cuplikan suasana event dan pengalaman booking yang lebih cepat</p>
        </div>
        
        <div class="preview-carousel-wrapper">
            <div id="previewCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    @foreach($previewItems as $index => $item)
                        <button type="button" data-bs-target="#previewCarousel" 
                                data-bs-slide-to="{{ $index }}" 
                                class="{{ $index === 0 ? 'active' : '' }}"
                                aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                aria-label="Slide {{ $index + 1 }}"></button>
                    @endforeach
                </div>
                
                <div class="carousel-inner rounded-4 overflow-hidden">
                    @foreach($previewItems as $index => $item)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            @if($item['kind'] === 'video')
                                <video class="d-block w-100 preview-video" 
                                       @if(!empty($item['poster'])) poster="{{ $item['poster'] }}" @endif
                                       controls preload="auto">
                                    @foreach(($item['sources'] ?? []) as $source)
                                        <source src="{{ $source['src'] }}" type="{{ $source['type'] }}">
                                    @endforeach
                                </video>
                            @else
                                <img src="{{ $item['src'] }}" 
                                     alt="{{ $item['title'] }}" 
                                     class="d-block w-100 preview-image"
                                     loading="lazy">
                            @endif
                            <div class="carousel-caption">
                                <h5>{{ $item['title'] }}</h5>
                                <p>{{ $item['subtitle'] }}</p>
                            </div>
                    @endforeach
                </div>
                
                <button class="carousel-control-prev" type="button" data-bs-target="#previewCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#previewCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
    </div>
</section>
@endif

{{-- CTA Section --}}
<section class="cta-section py-5">
    <div class="container">
        <div class="cta-card rounded-4 p-5 text-center">
            <h2 class="mb-3">Siap Memesan Tiket Event?</h2>
            <p class="text-muted mb-4">Daftar sekarang dan nikmati pengalaman pemesanan yang mudah dan cepat</p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ route('user.register') }}" class="btn btn-primary btn-lg px-5">
                    <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                </a>
                <a href="{{ route('public.showtimes') }}" class="btn btn-outline-light btn-lg px-5">
                    <i class="bi bi-calendar-check me-2"></i>Lihat Jadwal
                </a>
            </div>
    </div>
</section>

<style>
/* Hero Section Styles */
.hero-section {
    min-height: 85vh;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
}

.hero-background {
    position: absolute;
    inset: 0;
    overflow: hidden;
}

.gradient-orbs {
    position: absolute;
    inset: 0;
}

.gradient-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.4;
}

.orb-1 {
    width: 400px;
    height: 400px;
    background: linear-gradient(135deg, #3b82f6, #06b6d4);
    top: -100px;
    right: -100px;
    animation: float 8s ease-in-out infinite;
}

.orb-2 {
    width: 300px;
    height: 300px;
    background: linear-gradient(135deg, #8b5cf6, #ec4899);
    bottom: -50px;
    left: -50px;
    animation: float 10s ease-in-out infinite reverse;
}

.orb-3 {
    width: 250px;
    height: 250px;
    background: linear-gradient(135deg, #10b981, #22d3ee);
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    animation: pulse 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translate(0, 0); }
    50% { transform: translate(30px, -30px); }
}

@keyframes pulse {
    0%, 100% { opacity: 0.3; transform: translate(-50%, -50%) scale(1); }
    50% { opacity: 0.5; transform: translate(-50%, -50%) scale(1.1); }
}

.grid-pattern {
    position: absolute;
    inset: 0;
    background-image: 
        linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
    background-size: 50px 50px;
}

.min-vh-75 {
    min-height: 75vh;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 600;
    color: #60a5fa;
    background: rgba(59, 130, 246, 0.15);
    border: 1px solid rgba(59, 130, 246, 0.3);
}

.pulse-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10b981;
    animation: pulse-dot 2s ease-in-out infinite;
}

@keyframes pulse-dot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.5; transform: scale(1.2); }
}

.hero-title {
    font-size: clamp(2.5rem, 5vw, 4rem);
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.02em;
}

.text-gradient {
    background: linear-gradient(135deg, #60a5fa, #a78bfa, #f472b6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-description {
    font-size: 1.125rem;
    color: rgba(226, 232, 240, 0.8);
    max-width: 500px;
}

.hero-actions .btn {
    min-width: 160px;
}

.hero-stats-card {
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.9), rgba(15, 23, 42, 0.95));
    border: 1px solid rgba(59, 130, 246, 0.3);
    border-radius: 24px;
    padding: 2rem;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

.status-indicator {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #10b981;
    margin-right: 8px;
    animation: pulse-dot 2s ease-in-out infinite;
}

.live-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    color: #10b981;
    background: rgba(16, 185, 129, 0.15);
    border: 1px solid rgba(16, 185, 129, 0.3);
}

.live-badge i {
    font-size: 0.5rem;
    animation: pulse-dot 1.5s ease-in-out infinite;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
}

.stat-item {
    text-align: center;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 16px;
}

.stat-value {
    font-size: 2.5rem;
    font-weight: 800;
    line-height: 1;
}

.stat-blue { color: #60a5fa; }
.stat-cyan { color: #22d3ee; }
.stat-violet { color: #a78bfa; }

.stat-label {
    font-size: 0.875rem;
    color: rgba(226, 232, 240, 0.7);
    margin-top: 0.5rem;
}

/* Features Section */
.features-section {
    background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
}

.section-title {
    font-size: 2rem;
    font-weight: 700;
}

.feature-card {
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.9));
    border: 1px solid rgba(59, 130, 246, 0.2);
    border-radius: 20px;
    padding: 2rem;
    transition: all 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
    border-color: rgba(59, 130, 246, 0.5);
    box-shadow: 0 20px 40px -10px rgba(59, 130, 246, 0.3);
}

.feature-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.bg-primary-subtle { background: rgba(59, 130, 246, 0.15); }
.bg-success-subtle { background: rgba(16, 185, 129, 0.15); }
.bg-warning-subtle { background: rgba(245, 158, 11, 0.15); }
.bg-info-subtle { background: rgba(6, 182, 212, 0.15); }
.bg-danger-subtle { background: rgba(239, 68, 68, 0.15); }
.bg-purple-subtle { background: rgba(139, 92, 246, 0.15); }
.text-purple { color: #8b5cf6; }

.feature-card h4 {
    font-weight: 600;
}

/* Preview Section */
.preview-section {
    background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
}

.preview-carousel-wrapper {
    max-width: 900px;
    margin: 0 auto;
}

.preview-video,
.preview-image {
    height: 450px;
    object-fit: cover;
}

.carousel-caption {
    background: linear-gradient(180deg, transparent, rgba(0,0,0,0.8));
    padding: 2rem 1rem 1rem;
    border-radius: 0 0 1rem 1rem;
}

.carousel-caption h5 {
    font-weight: 700;
    font-size: 1.25rem;
}

.carousel-indicators [data-bs-target] {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: rgba(255,255,255,0.5);
    border: none;
    margin: 0 4px;
}

.carousel-indicators .active {
    background-color: #60a5fa;
}

/* CTA Section */
.cta-section {
    background: linear-gradient(180deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
}

.cta-card {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(139, 92, 246, 0.2));
    border: 1px solid rgba(59, 130, 246, 0.3);
}

.cta-card h2 {
    font-weight: 700;
}

/* Animations */
.animate-fade-in {
    animation: fadeIn 0.6s ease-out;
}

.animate-slide-up {
    animation: slideUp 0.6s ease-out 0.2s both;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Light Theme */
[data-theme="light"] .hero-section {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #f8fafc 100%);
}

[data-theme="light"] .hero-description {
    color: #475569;
}

[data-theme="light"] .hero-stats-card {
    background: linear-gradient(135deg, #ffffff, #f8fafc);
    border-color: rgba(59, 130, 246, 0.2);
}

[data-theme="light"] .status-indicator {
    background: #059669;
}

[data-theme="light"] .stat-label {
    color: #64748b;
}

[data-theme="light"] .stat-item {
    background: rgba(59, 130, 246, 0.05);
}

[data-theme="light"] .feature-card {
    background: linear-gradient(135deg, #ffffff, #f8fafc);
    border-color: rgba(59, 130, 246, 0.15);
}

[data-theme="light"] .feature-card:hover {
    border-color: rgba(59, 130, 246, 0.4);
}

[data-theme="light"] .features-section,
[data-theme="light"] .preview-section,
[data-theme="light"] .cta-section {
    background: linear-gradient(180deg, #f8fafc 0%, #e2e8f0 100%);
}

[data-theme="light"] .cta-card {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(139, 92, 246, 0.1));
}

/* Responsive */
@media (max-width: 991.98px) {
    .hero-section {
        min-height: auto;
        padding: 3rem 0;
    }
    
    .preview-video,
    .preview-image {
        height: 300px;
    }
}

@media (max-width: 575.98px) {
    .hero-title {
        font-size: 2rem;
    }
    
    .hero-actions {
        flex-direction: column;
    }
    
    .hero-actions .btn {
        width: 100%;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .stat-item {
        padding: 0.75rem;
    }
    
    .stat-value {
        font-size: 2rem;
    }
}
</style>
@endsection
