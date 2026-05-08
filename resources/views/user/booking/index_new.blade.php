@extends('user.layouts.app')

@section('content')
<div class="booking-history-page">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3">
            <div>
                <h1 class="page-title mb-1">
                    <i class="bi bi-clock-history me-2"></i>Riwayat Pemesanan
                </h1>
                <p class="text-muted mb-0">Kelola dan lihat semua pemesanan tiket Anda</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('user.bookings.export') }}" class="btn btn-outline-primary">
                    <i class="bi bi-download me-2"></i>Export CSV
                </a>
                <a href="{{ route('user.bookings.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>Pesan Tiket
                </a>
            </div>
    </div>

    <!-- Filters -->
    <div class="card-surface mb-4">
        <form method="get" action="{{ route('user.bookings.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Lunas</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <div class="d-flex gap-2 w-100">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-2"></i>Filter
                    </button>
                    <a href="{{ route('user.bookings.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
        </form>
    </div>

    <!-- Booking Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon bg-primary-subtle">
                    <i class="bi bi-ticket-perforated text-primary"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ $bookings->total() }}</div>
                    <div class="stat-label">Total Pesanan</div>
            </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon bg-warning-subtle">
                    <i class="bi bi-hourglass-split text-warning"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ $bookings->where('status', 'pending')->count() }}</div>
                    <div class="stat-label">Pending</div>
            </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon bg-success-subtle">
                    <i class="bi bi-check-circle text-success"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ $bookings->where('status', 'paid')->count() }}</div>
                    <div class="stat-label">Lunas</div>
            </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon bg-info-subtle">
                    <i class="bi bi-currency-dollar text-info"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value">Rp {{ number_format($bookings->sum('total_harga'), 0, ',', '.') }}</div>
                    <div class="stat-label">Total Pengeluaran</div>
            </div>
    </div>

    <!-- Bookings List -->
    @forelse($bookings as $booking)
        <div class="booking-card mb-3">
            <div class="booking-header">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="booking-id">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span>
                        <span class="booking-date">{{ $booking->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <span class="badge {{ $booking->status_badge_class }}">
                        {{ $booking->status_label }}
                    </span>
                </div>
            
            <div class="booking-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <div class="event-info">
                            <h5 class="event-title mb-2">
                                {{ $booking->jadwal->event->judul ?? 'Event' }}
                            </h5>
                            <div class="event-details">
                                <div class="detail-item">
                                    <i class="bi bi-calendar-event"></i>
                                    <span>{{ \Carbon\Carbon::parse($booking->jadwal->tanggal)->format('d M Y') }}</span>
                                </div>
                                <div class="detail-item">
                                    <i class="bi bi-clock"></i>
                                    <span>{{ $booking->jadwal->jam_mulai }}</span>
                                </div>
                                <div class="detail-item">
                                    <i class="bi bi-geo-alt"></i>
                                    <span>{{ $booking->jadwal->studio->venue->nama ?? '-' }}, {{ $booking->jadwal->studio->venue->kota ?? '-' }}</span>
                                </div>
                                <div class="detail-item">
                                    <i class="bi bi-people"></i>
                                    <span>{{ $booking->total_tiket }} Tiket</span>
                                </div>
                        </div>
                    <div class="col-md-4">
                        <div class="price-info text-md-end">
                            <div class="price-label">Total Pembayaran</div>
                            <div class="price-value">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</div>
                            @if($booking->voucher_discount > 0)
                                <div class="discount-badge">
                                    <i class="bi bi-tag-fill me-1"></i>Diskon Rp {{ number_format($booking->voucher_discount, 0, ',', '.') }}
                                </div>
                            @endif
                        </div>
                </div>
            
            <div class="booking-footer">
                <div class="d-flex flex-wrap gap-2 justify-content-between">
                    <div class="action-buttons">
                        <a href="{{ route('user.bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye me-1"></i>Detail
                        </a>
                        @if($booking->status === 'paid')
                            <a href="{{ route('user.bookings.ticket', $booking) }}" class="btn btn-sm btn-success">
                                <i class="bi bi-qr-code me-1"></i>Lihat Tiket
                            </a>
                        @endif
                        @if($booking->status === 'pending')
                            <a href="{{ route('user.bookings.pay', $booking) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-credit-card me-1"></i>Bayar
                            </a>
                        @endif
                    </div>
                    <div class="booking-timer" id="timer-{{ $booking->id }}">
                        @if($booking->status === 'pending' && $booking->expired_at)
                            <span class="text-muted">
                                <i class="bi bi-hourglass-bottom me-1"></i>
                                Kadaluarsa: {{ $booking->expired_at->diffForHumans() }}
                            </span>
                        @endif
                    </div>
            </div>
    @empty
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-ticket-perforated"></i>
            </div>
            <h4>Belum Ada Pemesanan</h4>
            <p class="text-muted">Anda belum memiliki pemesanan tiket. Mulai pesan sekarang!</p>
            <a href="{{ route('user.bookings.create') }}" class="btn btn-primary mt-3">
                <i class="bi bi-plus-lg me-2"></i>Pesan Tiket
            </a>
        </div>
    @endforelse

    <!-- Pagination -->
    @if($bookings->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $bookings->appends(request()->query())->links() }}
        </div>
    @endif
</div>

<style>
.booking-history-page {
    animation: fadeIn 0.3s ease;
}

.page-header {
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--ct-border);
}

.page-title {
    font-size: 1.5rem;
    font-weight: 700;
}

.card-surface {
    background: linear-gradient(160deg, var(--ct-surface), color-mix(in srgb, var(--ct-surface) 96%, #1d4ed8 4%));
    border: 1px solid var(--ct-border);
    border-radius: 16px;
    padding: 1.25rem;
}

/* Stat Cards */
.stat-card {
    background: linear-gradient(135deg, var(--ct-surface), rgba(15, 23, 42, 0.05));
    border: 1px solid var(--ct-border);
    border-radius: 14px;
    padding: 1rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.bg-primary-subtle { background: rgba(59, 130, 246, 0.15); }
.bg-warning-subtle { background: rgba(245, 158, 11, 0.15); }
.bg-success-subtle { background: rgba(16, 185, 129, 0.15); }
.bg-info-subtle { background: rgba(6, 182, 212, 0.15); }

.stat-content {
    flex: 1;
    min-width: 0;
}

.stat-value {
    font-size: 1.25rem;
    font-weight: 700;
    line-height: 1.2;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.stat-label {
    font-size: 0.8rem;
    color: var(--ct-muted);
    margin-top: 0.25rem;
}

/* Booking Card */
.booking-card {
    background: linear-gradient(160deg, var(--ct-surface), color-mix(in srgb, var(--ct-surface) 96%, #1d4ed8 4%));
    border: 1px solid var(--ct-border);
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.booking-card:hover {
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
    border-color: rgba(59, 130, 246, 0.3);
}

.booking-header {
    background: rgba(59, 130, 246, 0.05);
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--ct-border);
}

.booking-id {
    font-weight: 700;
    color: var(--ct-primary);
    margin-right: 0.75rem;
}

.booking-date {
    color: var(--ct-muted);
    font-size: 0.875rem;
}

.booking-body {
    padding: 1.25rem;
}

.event-title {
    font-weight: 600;
    font-size: 1.1rem;
    color: var(--ct-text);
}

.event-details {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-top: 0.75rem;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--ct-muted);
    font-size: 0.875rem;
}

.detail-item i {
    color: var(--ct-primary);
}

.price-info {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    align-items: flex-end;
}

.price-label {
    font-size: 0.8rem;
    color: var(--ct-muted);
}

.price-value {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--ct-primary);
}

.discount-badge {
    font-size: 0.75rem;
    color: #10b981;
    background: rgba(16, 185, 129, 0.1);
    padding: 0.25rem 0.5rem;
    border-radius: 6px;
    margin-top: 0.25rem;
}

.booking-footer {
    padding: 1rem 1.25rem;
    border-top: 1px solid var(--ct-border);
    background: rgba(0, 0, 0, 0.02);
}

/* Badge Classes */
.badge.bg-success {
    background: rgba(16, 185, 129, 0.15) !important;
    color: #059669;
}

.badge.bg-warning {
    background: rgba(245, 158, 11, 0.15) !important;
    color: #d97706;
}

.badge.bg-danger {
    background: rgba(239, 68, 68, 0.15) !important;
    color: #dc2626;
}

.badge.bg-secondary {
    background: rgba(107, 114, 128, 0.15) !important;
    color: #4b5563;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: linear-gradient(160deg, var(--ct-surface), color-mix(in srgb, var(--ct-surface) 96%, #1d4ed8 4%));
    border: 1px solid var(--ct-border);
    border-radius: 16px;
}

.empty-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 1.5rem;
    background: rgba(59, 130, 246, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: var(--ct-primary);
}

.empty-state h4 {
    font-weight: 600;
    margin-bottom: 0.5rem;
}

/* Responsive */
@media (max-width: 767.98px) {
    .stat-card {
        padding: 0.875rem;
    }
    
    .stat-icon {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    
    .stat-value {
        font-size: 1rem;
    }
    
    .price-info {
        align-items: flex-start;
        margin-top: 1rem;
    }
    
    .booking-footer .d-flex {
        flex-direction: column;
    }
    
    .action-buttons {
        width: 100%;
    }
    
    .action-buttons .btn {
        flex: 1;
    }
}
</style>
@endsection
