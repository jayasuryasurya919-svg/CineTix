@extends('admin.layouts.app')

@section('content')
    <!-- Header -->
    <div class="card-surface p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 page-title mb-1">Data Acara</h1>
                <p class="text-muted mb-0">Kelola daftar acara atau pertunjukan yang dijual di Eventix.</p>
            </div>
            <div class="d-flex gap-2 page-actions">
                <a class="btn btn-outline-primary" href="{{ route('admin.events.export', request()->query()) }}">
                    <i class="bi bi-download me-2"></i>Export CSV
                </a>
                <a class="btn btn-primary" href="{{ route('admin.events.create') }}">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Acara
                </a>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card-surface p-4 mb-4">
        <form method="get" action="{{ route('admin.events.index') }}">
            <div class="row g-3">
                <div class="col-md-6 col-lg-5">
                    <label class="form-label">Cari</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input class="form-control border-start-0 ps-0" name="q" value="{{ request('q') }}" placeholder="Judul / Genre / Rating">
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                @if(auth('admin')->user()?->is_owner)
                    <div class="col-md-6 col-lg-2 d-flex align-items-end">
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="me" id="ownerOnly" name="owner" {{ request('owner') === 'me' ? 'checked' : '' }}>
                            <label class="form-check-label" for="ownerOnly">
                                Event saya
                            </label>
                        </div>
                    </div>
                @endif
                <div class="col-md-6 col-lg-{{ auth('admin')->user()?->is_owner ? '2' : '4' }} d-flex align-items-end gap-2 filter-actions">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-funnel me-2"></i>Terapkan
                    </button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.events.index') }}">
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
                        <th style="width: 80px;">Poster</th>
                        <th>Event</th>
                        <th>Pembuat</th>
                        <th>Genre</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($events as $event)
                    @php
                        $admin = auth('admin')->user();
                        $canEdit = $admin && ($admin->is_owner || $event->admin_id === $admin->id);
                    @endphp
                    <tr class="event-row">
                        <td class="ps-4 text-muted no-label">{{ $loop->iteration + ($events->currentPage() - 1) * $events->perPage() }}</td>
                        <td class="no-label">
                            <div class="event-poster">
                                @if($event->poster_url)
                                    <img src="{{ $event->poster_url }}" alt="{{ $event->judul }}" class="poster-thumb">
                                @else
                                    <div class="poster-placeholder">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td data-label="Event">
                            <div class="event-info">
                                <div class="event-title fw-semibold">{{ $event->judul }}</div>
                                <div class="event-meta">
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        <i class="bi bi-star-fill me-1 small"></i>{{ $event->rating ?? 'NR' }}
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td data-label="Pembuat">
                            <div class="event-owner">
                                <div class="fw-semibold">{{ $event->admin?->name ?? 'System' }}</div>
                                @if ($event->admin?->is_owner)
                                    <span class="badge bg-info-subtle text-info-emphasis">Owner Event</span>
                                @else
                                    <span class="badge bg-primary-subtle text-primary">Admin</span>
                                @endif
                            </div>
                        </td>
                        <td data-label="Genre">
                            <span class="badge bg-info-subtle text-info">
                                {{ $event->genre ?? '-' }}
                            </span>
                        </td>
                        <td data-label="Durasi">
                            <span class="text-muted">
                                <i class="bi bi-clock me-1"></i>{{ $event->durasi }} menit
                            </span>
                        </td>
                        <td data-label="Status">
                            @if($event->is_active)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    <i class="bi bi-check-circle-fill me-1 small"></i>Aktif
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                    <i class="bi bi-x-circle-fill me-1 small"></i>Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="table-action-bar">
                                <a class="btn btn-sm btn-action-view" href="{{ route('admin.events.show', $event) }}" title="Lihat detail" aria-label="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a class="btn btn-sm btn-action-edit {{ $canEdit ? '' : 'disabled' }}" href="{{ $canEdit ? route('admin.events.edit', $event) : '#' }}" title="{{ $canEdit ? 'Edit' : 'Tidak punya akses' }}" aria-label="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if ($canEdit)
                                    <form method="post" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Yakin ingin menghapus event ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-action-delete" type="submit" title="Hapus" aria-label="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-action-delete disabled" type="button" title="Tidak punya akses" aria-label="Hapus dinonaktifkan">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="empty-state">
                                <div class="empty-icon mb-3">
                                    <i class="bi bi-calendar-x display-4 text-muted"></i>
                                </div>
                                <h5 class="text-muted mb-2">Belum ada data acara</h5>
                                <p class="text-muted small mb-3">Tambahkan event pertama Anda untuk memulai.</p>
                                <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-2"></i>Tambah Acara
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
        {{ $events->links() }}
    </div>

    <style>
        .event-row {
            transition: all 0.2s ease;
        }
        .event-row:hover {
            background: rgba(59, 130, 246, 0.06) !important;
            transform: scale(1.002);
        }
        [data-theme="dark"] .event-row:hover {
            background: rgba(59, 130, 246, 0.14) !important;
        }
        .event-poster {
            width: 50px;
            height: 70px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 18px rgba(15,23,42,.08);
        }
        .poster-thumb {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .event-row:hover .poster-thumb {
            transform: scale(1.1);
        }
        .poster-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        [data-theme="dark"] .poster-placeholder {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        }
        .event-info {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        .event-owner {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }
        .event-title {
            color: var(--adm-text);
            font-size: 0.95rem;
        }
        .event-meta {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        .bg-success-subtle {
            background: rgba(16, 185, 129, 0.12) !important;
        }
        .bg-secondary-subtle {
            background: rgba(100, 116, 139, 0.12) !important;
        }
        .bg-info-subtle {
            background: rgba(6, 182, 212, 0.12) !important;
        }
        .card-surface.p-4,
        .card-surface.p-0 {
            border-radius: 24px;
            border-color: rgba(148, 163, 184, 0.16);
        }
        .table-action-bar .btn {
            min-width: 42px;
        }
        .badge.bg-info-subtle,
        .badge.bg-primary-subtle,
        .badge.bg-secondary-subtle,
        .badge.bg-success-subtle {
            border-radius: 999px;
            padding: .42rem .68rem;
        }
        .bg-secondary-subtle.text-secondary {
            color: #64748b !important;
        }
        [data-theme="dark"] .bg-secondary-subtle.text-secondary {
            color: #94a3b8 !important;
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
        .form-control.border-start-0 {
            border-radius: 0 12px 12px 0;
        }
        .filter-actions {
            flex-wrap: wrap;
        }
        @media (max-width: 991.98px) {
            .page-actions {
                width: 100%;
                flex-direction: column;
            }
            .page-actions .btn,
            .filter-actions .btn {
                width: 100%;
            }
            .filter-actions {
                flex-direction: column;
                align-items: stretch !important;
            }
        }
        @media (max-width: 767.98px) {
            .card-surface.p-4 {
                padding: 1rem !important;
            }
            .event-poster {
                width: 44px;
                height: 62px;
            }
            .table-action-bar {
                display: flex;
                flex-wrap: nowrap;
                gap: 0.35rem;
                justify-content: flex-end;
            }
        }
    </style>
@endsection
