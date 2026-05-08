@extends('admin.layouts.app')

@section('content')
    <!-- Header -->
    <div class="card-surface p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 page-title mb-1">Data Pesanan</h1>
                <p class="text-muted mb-0">Pantau dan kelola pesanan tiket.</p>
            </div>
            <div class="d-flex gap-2 page-actions">
                <a class="btn btn-outline-primary" href="{{ route('admin.pemesanans.export', request()->query()) }}">
                    <i class="bi bi-download me-2"></i>Export CSV
                </a>
                <a class="btn btn-primary" href="{{ route('admin.pemesanans.create') }}">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Pesanan
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card-surface p-3 booking-stat-card h-100">
                <div class="booking-stat-label">Total Pesanan</div>
                <div class="booking-stat-value">{{ number_format($stats['total']) }}</div>
                <div class="booking-stat-copy">Semua booking yang tercatat di sistem.</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-surface p-3 booking-stat-card h-100">
                <div class="booking-stat-label">Menunggu Verifikasi</div>
                <div class="booking-stat-value text-warning-emphasis">{{ number_format($stats['pending_verification']) }}</div>
                <div class="booking-stat-copy">Sudah upload bukti, belum direview admin.</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-surface p-3 booking-stat-card h-100">
                <div class="booking-stat-label">Sudah Dibayar</div>
                <div class="booking-stat-value text-success">{{ number_format($stats['paid']) }}</div>
                <div class="booking-stat-copy">Pesanan yang statusnya sudah paid.</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-surface p-3 booking-stat-card h-100">
                <div class="booking-stat-label">Ditolak</div>
                <div class="booking-stat-value text-danger">{{ number_format($stats['rejected']) }}</div>
                <div class="booking-stat-copy">Perlu unggah ulang bukti pembayaran.</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-surface p-3 booking-stat-card h-100">
                <div class="booking-stat-label">Vendor Siap Diproses</div>
                <div class="booking-stat-value text-info-emphasis">{{ number_format($stats['vendor_ready']) }}</div>
                <div class="booking-stat-copy">Hak vendor sudah bisa diproses oleh admin.</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-surface p-3 booking-stat-card h-100">
                <div class="booking-stat-label">Vendor Selesai</div>
                <div class="booking-stat-value text-primary">{{ number_format($stats['vendor_completed']) }}</div>
                <div class="booking-stat-copy">Penyaluran vendor sudah ditandai selesai.</div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card-surface p-4 mb-4">
        <form method="get" action="{{ route('admin.pemesanans.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-medium">Cari</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input class="form-control border-start-0 ps-0" name="q" value="{{ request('q') }}" placeholder="Nama / No HP">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Event</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bi bi-film text-muted"></i>
                        </span>
                        <select class="form-select border-start-0 ps-0" name="event_id">
                            <option value="">Semua Event</option>
                            @foreach ($events as $event)
                                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>{{ $event->judul }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Studio</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bi bi-building text-muted"></i>
                        </span>
                        <select class="form-select border-start-0 ps-0" name="studio_id">
                            <option value="">Semua Studio</option>
                            @foreach ($studios as $studio)
                                <option value="{{ $studio->id }}" {{ request('studio_id') == $studio->id ? 'selected' : '' }}>{{ $studio->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Status</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bi bi-funnel text-muted"></i>
                        </span>
                        <select class="form-select border-start-0 ps-0" name="status">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                            <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Verifikasi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bi bi-shield-check text-muted"></i>
                        </span>
                        <select class="form-select border-start-0 ps-0" name="verification_status">
                            <option value="">Semua</option>
                            <option value="pending" {{ request('verification_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('verification_status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('verification_status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Metode Pembayaran</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bi bi-wallet2 text-muted"></i>
                        </span>
                        <select class="form-select border-start-0 ps-0" name="payment_method">
                            <option value="">Semua Metode</option>
                            <option value="qris" {{ request('payment_method') == 'qris' ? 'selected' : '' }}>QRIS</option>
                            <option value="dana" {{ request('payment_method') == 'dana' ? 'selected' : '' }}>DANA</option>
                            <option value="gopay" {{ request('payment_method') == 'gopay' ? 'selected' : '' }}>GoPay</option>
                            <option value="shopeepay" {{ request('payment_method') == 'shopeepay' ? 'selected' : '' }}>ShopeePay</option>
                            <option value="bank_transfer" {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Penyaluran Vendor</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bi bi-cash-coin text-muted"></i>
                        </span>
                        <select class="form-select border-start-0 ps-0" name="vendor_settlement_status">
                            <option value="">Semua</option>
                            <option value="pending" {{ request('vendor_settlement_status') == 'pending' ? 'selected' : '' }}>Belum diproses</option>
                            <option value="ready" {{ request('vendor_settlement_status') == 'ready' ? 'selected' : '' }}>Siap diproses</option>
                            <option value="completed" {{ request('vendor_settlement_status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="held" {{ request('vendor_settlement_status') == 'held' ? 'selected' : '' }}>Ditahan</option>
                            <option value="not_applicable" {{ request('vendor_settlement_status') == 'not_applicable' ? 'selected' : '' }}>Tidak berlaku</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Tanggal Dari</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bi bi-calendar text-muted"></i>
                        </span>
                        <input class="form-control border-start-0 ps-0" type="date" name="tanggal_from" value="{{ request('tanggal_from') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Tanggal Sampai</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bi bi-calendar-check text-muted"></i>
                        </span>
                        <input class="form-control border-start-0 ps-0" type="date" name="tanggal_to" value="{{ request('tanggal_to') }}">
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-end gap-2 filter-actions">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-funnel me-2"></i>Terapkan
                    </button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.pemesanans.index') }}">
                        <i class="bi bi-x-lg me-2"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="card-surface p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle mobile-card-table">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 60px;">#</th>
                        <th>Pelanggan</th>
                        <th>Event</th>
                        <th>Studio</th>
                        <th>Jadwal</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($pemesanans as $pemesanan)
                    <tr class="pemesanan-row">
                        <td class="ps-4 text-muted no-label">#{{ $pemesanan->id }}</td>
                        <td data-label="Pelanggan">
                            <div class="customer-info">
                                <div class="customer-name fw-semibold">{{ $pemesanan->nama_pemesan }}</div>
                                <div class="customer-phone text-muted small">
                                    <i class="bi bi-telephone me-1"></i>{{ $pemesanan->no_hp ?? '-' }}
                                </div>
                            </div>
                        </td>
                        <td data-label="Event">
                            <span class="badge bg-primary-subtle text-primary">
                                <i class="bi bi-film me-1 small"></i>
                                {{ $pemesanan->jadwal?->event?->judul ?? '-' }}
                            </span>
                        </td>
                        <td data-label="Studio">
                            <span class="text-muted">
                                <i class="bi bi-building me-1"></i>
                                {{ $pemesanan->jadwal?->studio?->nama ?? '-' }}
                            </span>
                        </td>
                        <td data-label="Jadwal">
                            <div class="schedule-info">
                                <div class="fw-medium">
                                    <i class="bi bi-calendar-event me-1 text-muted"></i>
                                    {{ optional($pemesanan->jadwal?->tanggal)->format('d M Y') }}
                                </div>
                                <div class="text-muted small">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $pemesanan->jadwal?->jam_mulai ?? '-' }}
                                    @if ($pemesanan->jadwal?->jam_selesai)
                                        - {{ $pemesanan->jadwal?->jam_selesai }}
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td data-label="Pembayaran">
                            <div class="fw-semibold">{{ $pemesanan->payment_method_label }}</div>
                            @if (!empty($pemesanan->payment_reference))
                                <div class="text-muted small">Ref: {{ $pemesanan->payment_reference }}</div>
                            @endif
                        </td>
                        <td data-label="Total">
                            <span class="fw-semibold text-success">
                                Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                            </span>
                        </td>
                        <td data-label="Status">
                            @php $status = strtolower((string) $pemesanan->status); @endphp
                            @if($status === 'paid')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    <i class="bi bi-check-circle me-1 small"></i>Paid
                                </span>
                            @elseif($status === 'pending')
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                    <i class="bi bi-hourglass-split me-1 small"></i>Pending
                                </span>
                            @elseif($status === 'cancelled')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                    <i class="bi bi-x-circle me-1 small"></i>Cancelled
                                </span>
                            @elseif($status === 'failed' || $status === 'expired')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                    <i class="bi bi-x-octagon me-1 small"></i>{{ strtoupper($status) }}
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                    {{ $pemesanan->status }}
                                </span>
                            @endif
                            @if (!empty($pemesanan->payment_proof_path))
                                @php $v = strtolower((string) ($pemesanan->verification_status ?? 'pending')); @endphp
                                <div class="mt-1">
                                    @if ($v === 'approved')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Verif: Approved</span>
                                    @elseif ($v === 'rejected')
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Verif: Rejected</span>
                                    @else
                                        <span class="badge bg-info-subtle text-info border border-info-subtle">Verif: Pending</span>
                                    @endif
                                </div>
                                @if ($v === 'rejected' && !empty($pemesanan->verification_note))
                                    <div class="text-muted small mt-1">{{ \Illuminate\Support\Str::limit($pemesanan->verification_note, 72) }}</div>
                                @endif
                            @endif
                            <div class="mt-1">
                                <span class="badge {{ $pemesanan->vendor_settlement_status_badge_class }}">
                                    Vendor: {{ $pemesanan->vendor_settlement_status_label }}
                                </span>
                            </div>
                        </td>
                        <td class="text-end pe-4">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.pemesanans.show', $pemesanan) }}">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <div class="empty-state">
                                <div class="empty-icon mb-3">
                                    <i class="bi bi-cart-x display-4 text-muted"></i>
                                </div>
                                <h5 class="text-muted mb-2">Belum ada data Pesanan</h5>
                                <p class="text-muted small mb-3">Pesanan dari pelanggan akan muncul di sini.</p>
                                <a href="{{ route('admin.pemesanans.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-2"></i>Tambah Pesanan
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $pemesanans->links() }}
    </div>

    <style>
        .booking-stat-card {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 20px;
            background:
                radial-gradient(circle at top right, rgba(59, 130, 246, 0.06), transparent 36%),
                linear-gradient(160deg, color-mix(in srgb, var(--adm-surface) 98%, #1d4ed8 2%), var(--adm-surface));
            box-shadow: 0 14px 28px rgba(15,23,42,.06);
        }
        .booking-stat-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--adm-muted);
            font-weight: 700;
        }
        .booking-stat-value {
            margin-top: 0.4rem;
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--adm-text);
        }
        .booking-stat-copy {
            margin-top: 0.4rem;
            font-size: 0.82rem;
            color: var(--adm-muted);
            line-height: 1.45;
        }
        .pemesanan-row {
            transition: all 0.2s ease;
        }
        .pemesanan-row:hover {
            background: rgba(59, 130, 246, 0.05) !important;
            transform: scale(1.002);
        }
        [data-theme="dark"] .pemesanan-row:hover {
            background: rgba(59, 130, 246, 0.1) !important;
        }
        .customer-info {
            display: flex;
            flex-direction: column;
            gap: 0.18rem;
        }
        .customer-name {
            color: var(--adm-text);
        }
        .schedule-info {
            display: flex;
            flex-direction: column;
            gap: 0.18rem;
        }
        .bg-primary-subtle {
            background: rgba(124, 58, 237, 0.12) !important;
        }
        .bg-warning-subtle {
            background: rgba(245, 158, 11, 0.12) !important;
        }
        .bg-success-subtle {
            background: rgba(16, 185, 129, 0.12) !important;
        }
        .bg-danger-subtle {
            background: rgba(239, 68, 68, 0.12) !important;
        }
        .bg-secondary-subtle {
            background: rgba(100, 116, 139, 0.12) !important;
        }
        .text-success {
            color: #10b981 !important;
        }
        [data-theme="dark"] .text-success {
            color: #34d399 !important;
        }
        .empty-state {
            padding: 2rem;
        }
        .empty-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }
        [data-theme="dark"] .empty-icon {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        }
        .input-group-text {
            border-radius: 12px 0 0 12px;
        }
        .form-select.border-start-0,
        .form-control.border-start-0 {
            border-radius: 0 12px 12px 0;
        }
        .card-surface.p-4,
        .card-surface.p-3,
        .card-surface.p-0{
            border-radius:24px;
            border-color:rgba(148, 163, 184, 0.16);
        }
        @media (max-width: 768px) {
            .page-actions {
                width: 100%;
                flex-direction: column;
            }
            .page-actions .btn {
                width: 100%;
            }
            .filter-actions {
                flex-direction: column;
            }
            .filter-actions .btn {
                width: 100%;
            }
        }
    </style>
@endsection
