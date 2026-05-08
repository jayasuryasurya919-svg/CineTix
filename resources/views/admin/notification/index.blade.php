@extends('admin.layouts.app')

@section('content')
<style>
    .admin-notification-head,
    .admin-notification-wrap {
        border-radius: 20px;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08);
    }
    .admin-notification-head {
        padding: 1rem 1.2rem;
        background:
            radial-gradient(circle at top right, rgba(59, 130, 246, 0.1), transparent 34%),
            linear-gradient(150deg, color-mix(in srgb, var(--adm-surface) 96%, #1d4ed8 4%), var(--adm-surface));
        border: 1px solid var(--adm-border);
    }
    .admin-notification-row.table-active {
        background: rgba(59, 130, 246, 0.08) !important;
    }
    .admin-notification-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .85rem;
        margin-top: 1rem;
    }
    .admin-notification-summary-card {
        border-radius: 16px;
        padding: .9rem 1rem;
        border: 1px solid rgba(96, 165, 250, 0.18);
        background: color-mix(in srgb, var(--adm-surface) 96%, #1d4ed8 4%);
    }
    .admin-notification-summary-label {
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--adm-muted);
        font-weight: 700;
    }
    .admin-notification-summary-value {
        margin-top: .35rem;
        font-size: 1.02rem;
        font-weight: 800;
        color: var(--adm-text);
    }
    @media (max-width: 768px) {
        .admin-notification-summary {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 767.98px) {
        .admin-notification-head {
            padding: 0.875rem;
        }
        .admin-notification-head .d-flex.gap-2 {
            flex-direction: column;
            width: 100%;
        }
        .admin-notification-head .btn {
            width: 100%;
        }
        .admin-notification-summary-card {
            padding: 0.75rem;
        }
        .admin-notification-summary-label {
            font-size: 0.68rem;
        }
        .admin-notification-summary-value {
            font-size: 0.95rem;
        }
    }
    @media (max-width: 575.98px) {
        .admin-notification-head h1 {
            font-size: 1.25rem;
        }
        .admin-notification-wrap {
            border-radius: 16px;
        }
    }
</style>
@php
    $unreadCount = $notifications->whereNull('read_at')->count();
    $warningCount = $notifications->filter(fn ($notification) => ($notification->data['level'] ?? null) === 'warning')->count();
@endphp
<div class="container-fluid">
    <div class="mb-4 admin-notification-head">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <h1 class="page-title h3 mb-1">Notifikasi</h1>
                <p class="text-muted mb-0">Daftar semua notifikasi yang diterima</p>
            </div>
            <div class="d-flex gap-2">
                @if($unreadCount > 0)
                <form method="post" action="{{ route('admin.notifications.read-all') }}">
                    @csrf
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="bi bi-check-all me-1"></i>Tandai Semua Dibaca
                    </button>
                </form>
                @endif
                <a class="btn btn-primary" href="{{ route('admin.notifications.create') }}">
                    <i class="bi bi-send me-1"></i>Kirim Notifikasi
                </a>
            </div>
        </div>

        <div class="admin-notification-summary">
            <div class="admin-notification-summary-card">
                <div class="admin-notification-summary-label">Total Notifikasi</div>
                <div class="admin-notification-summary-value">{{ number_format($notifications->total()) }}</div>
            </div>
            <div class="admin-notification-summary-card">
                <div class="admin-notification-summary-label">Belum Dibaca</div>
                <div class="admin-notification-summary-value">{{ number_format($unreadCount) }}</div>
            </div>
            <div class="admin-notification-summary-card">
                <div class="admin-notification-summary-label">Perlu Tindak Lanjut</div>
                <div class="admin-notification-summary-value">{{ number_format($warningCount) }}</div>
            </div>
        </div>
    </div>

    <div class="card-surface admin-notification-wrap">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Judul</th>
                        <th>Pesan</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notifications as $notification)
                    <tr class="admin-notification-row {{ is_null($notification->read_at) ? 'table-active' : '' }}">
                        <td>
                            @if(is_null($notification->read_at))
                                <span class="badge bg-primary">Baru</span>
                            @else
                                <span class="badge bg-secondary">Dibaca</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-medium">{{ $notification->data['title'] ?? 'Notifikasi' }}</div>
                            @if(isset($notification->data['level']))
                                <span class="badge bg-{{ $notification->data['level'] === 'danger' ? 'danger' : ($notification->data['level'] === 'warning' ? 'warning text-dark' : 'info') }}">
                                    {{ ucfirst($notification->data['level']) }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="text-wrap" style="max-width: 400px;">
                                {{ $notification->data['message'] ?? '-' }}
                            </div>
                        </td>
                        <td>
                            <div class="text-muted small">
                                {{ $notification->created_at->diffForHumans() }}
                            </div>
                            <div class="text-muted small">
                                {{ $notification->created_at->format('d M Y H:i') }}
                            </div>
                        </td>
                        <td>
                            @if(isset($notification->data['url']))
                            <a class="btn btn-sm btn-outline-primary" href="{{ $notification->data['url'] }}">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Buka
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i class="bi bi-bell-slash fs-1 d-block mb-2"></i>
                            Belum ada notifikasi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($notifications->hasPages())
        <div class="p-3 border-top">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
