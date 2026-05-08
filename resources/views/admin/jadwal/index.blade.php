@extends('admin.layouts.app')

@section('content')
    <!-- Auto Cleanup Alert -->
    @if (!empty($deletedCount))
        <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-info-circle me-2"></i>
            {{ $deletedCount }} sesi yang sudah selesai (tanpa pesanan) dihapus otomatis.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Header -->
    <div class="card-surface p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 page-title mb-1">Data Sesi</h1>
                <p class="text-muted mb-0">Atur sesi tayang dan harga tiket.</p>
            </div>
            <div class="d-flex gap-2 page-actions">
                <a class="btn btn-outline-primary" href="{{ route('admin.jadwals.export', request()->query()) }}">
                    <i class="bi bi-download me-2"></i>Export CSV
                </a>
                <a class="btn btn-outline-secondary" href="{{ route('admin.reports.event-jadwal', request()->query()) }}">
                    <i class="bi bi-file-earmark-spreadsheet me-2"></i>Export Event + Sesi
                </a>
                <a class="btn btn-primary" href="{{ route('admin.jadwals.create') }}">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Sesi
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="card-surface p-3 jadwal-stat-card h-100">
                <div class="jadwal-stat-label">Hari Aktif</div>
                <div class="jadwal-stat-value">{{ number_format($stats['days']) }}</div>
                <div class="jadwal-stat-copy">Jumlah tanggal yang punya sesi sesuai filter.</div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card-surface p-3 jadwal-stat-card h-100">
                <div class="jadwal-stat-label">Total Sesi</div>
                <div class="jadwal-stat-value">{{ number_format($stats['sessions']) }}</div>
                <div class="jadwal-stat-copy">Semua sesi yang sedang ditampilkan.</div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card-surface p-3 jadwal-stat-card h-100">
                <div class="jadwal-stat-label">Total Event</div>
                <div class="jadwal-stat-value">{{ number_format($stats['events']) }}</div>
                <div class="jadwal-stat-copy">Event unik yang punya jadwal pada hasil filter.</div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card-surface p-4 mb-4">
        <form method="get" action="{{ route('admin.jadwals.index') }}">
            <div class="row g-3">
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
                <div class="col-12 d-flex align-items-end gap-2 filter-actions mt-2">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-funnel me-2"></i>Terapkan
                    </button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.jadwals.index') }}">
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
                        <th>Tanggal</th>
                        <th>Total Sesi</th>
                        <th>Total Event</th>
                        <th>Rentang Jam</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($dateRows as $row)
                    <tr class="jadwal-row">
                        <td class="ps-4 text-muted no-label">{{ $loop->iteration + ($dateRows->currentPage() - 1) * $dateRows->perPage() }}</td>
                        <td data-label="Tanggal">
                            <div class="d-flex align-items-center gap-2">
                                <div class="date-icon bg-primary-subtle text-primary rounded-3 p-2">
                                    <i class="bi bi-calendar-event"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ \Carbon\Carbon::parse($row->tanggal)->format('d M Y') }}</div>
                                    <div class="text-muted small">{{ \Carbon\Carbon::parse($row->tanggal)->format('l') }}</div>
                                </div>
                            </div>
                        </td>
                        <td data-label="Total Sesi">
                            <span class="badge bg-info-subtle text-info border border-info-subtle">
                                <i class="bi bi-clock me-1 small"></i>{{ $row->total_sesi }} sesi
                            </span>
                        </td>
                        <td data-label="Total Event">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                <i class="bi bi-film me-1 small"></i>{{ $row->total_event }} event
                            </span>
                        </td>
                        <td data-label="Jam">
                            <span class="text-muted">
                                <i class="bi bi-clock-history me-1"></i>
                                {{ $row->jam_mulai ?? '-' }}{{ $row->jam_selesai ? ' - ' . $row->jam_selesai : '' }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.jadwals.date', $row->tanggal) }}">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="empty-state">
                                <div class="empty-icon mb-3">
                                    <i class="bi bi-calendar-x display-4 text-muted"></i>
                                </div>
                                <h5 class="text-muted mb-2">Belum ada data Sesi</h5>
                                <p class="text-muted small mb-3">Tambahkan sesi pertama Anda untuk memulai.</p>
                                <a href="{{ route('admin.jadwals.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-2"></i>Tambah Sesi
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
        {{ $dateRows->links() }}
    </div>

    <style>
        .jadwal-stat-card {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 20px;
            background:
                radial-gradient(circle at top right, rgba(59, 130, 246, 0.06), transparent 36%),
                linear-gradient(160deg, color-mix(in srgb, var(--adm-surface) 98%, #1d4ed8 2%), var(--adm-surface));
            box-shadow: 0 14px 28px rgba(15,23,42,.06);
        }
        .jadwal-stat-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--adm-muted);
            font-weight: 700;
        }
        .jadwal-stat-value {
            margin-top: 0.4rem;
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--adm-text);
        }
        .jadwal-stat-copy {
            margin-top: 0.4rem;
            font-size: 0.82rem;
            color: var(--adm-muted);
            line-height: 1.45;
        }
        .jadwal-row {
            transition: all 0.2s ease;
        }
        .jadwal-row:hover {
            background: rgba(59, 130, 246, 0.06) !important;
            transform: scale(1.002);
        }
        [data-theme="dark"] .jadwal-row:hover {
            background: rgba(59, 130, 246, 0.14) !important;
        }
        .date-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px !important;
        }
        .bg-primary-subtle {
            background: rgba(124, 58, 237, 0.12) !important;
        }
        .bg-info-subtle {
            background: rgba(6, 182, 212, 0.12) !important;
        }
        .card-surface.p-4,
        .card-surface.p-3,
        .card-surface.p-0 {
            border-radius: 24px;
            border-color: rgba(148, 163, 184, 0.16);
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

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991.98px) {
            .page-actions {
                width: 100%;
            }
            .page-actions .btn {
                width: 100%;
            }
            .filter-actions {
                flex-direction: column;
                align-items: stretch !important;
            }
            .filter-actions .btn {
                width: 100%;
            }
        }
        @media (max-width: 767.98px) {
            .card-surface.p-4 {
                padding: 1rem !important;
            }
            .jadwal-stat-value {
                font-size: 1.25rem;
            }
            .jadwal-stat-copy {
                font-size: 0.75rem;
            }
            .date-icon {
                width: 32px;
                height: 32px;
            }
        }
        @media (max-width: 575.98px) {
            .jadwal-stat-card {
                padding: 0.75rem !important;
            }
            .jadwal-stat-label {
                font-size: 0.68rem;
            }
            .jadwal-stat-value {
                font-size: 1.1rem;
            }
            .input-group-text {
                border-radius: 10px 0 0 10px;
            }
            .form-select.border-start-0,
            .form-control.border-start-0 {
                border-radius: 0 10px 10px 0;
            }
        }
    </style>
@endsection
