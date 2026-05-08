@extends('user.layouts.app')

@section('content')
<style>
    .notification-head,
    .notification-wrap {
        border: 1px solid rgba(148, 163, 184, 0.16);
        border-radius: 24px;
        background: linear-gradient(180deg, rgba(255,255,255,.94), rgba(255,255,255,.84));
        box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
    }
    .notification-head {
        padding: 22px 24px;
        margin-bottom: 1rem;
        background:
            radial-gradient(circle at top right, rgba(59, 130, 246, 0.08), transparent 34%),
            linear-gradient(150deg, color-mix(in srgb, var(--ct-surface) 98%, #1d4ed8 2%), var(--ct-surface));
    }
    .notification-list-item {
        border-bottom: 1px solid var(--ct-border);
        padding: 1rem 1.1rem;
    }
    .notification-list-item:last-child {
        border-bottom: 0;
    }
    .notification-list-item.is-unread {
        background: rgba(59, 130, 246, 0.05);
    }
    .notification-meta {
        font-size: 0.8rem;
        color: var(--ct-muted);
    }
    .notification-head {
        display: grid;
        gap: 1rem;
    }
    .notification-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        border-radius: 999px;
        padding: 0.38rem 0.78rem;
        background: rgba(59, 130, 246, 0.12);
        border: 1px solid rgba(96, 165, 250, 0.24);
        color: var(--ct-primary);
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        font-weight: 700;
    }
    .notification-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.85rem;
    }
    .notification-summary-card {
        border-radius: 20px;
        padding: 0.9rem 1rem;
        border: 1px solid rgba(148, 163, 184, 0.16);
        background: color-mix(in srgb, var(--ct-surface-2) 98%, #1d4ed8 2%);
    }
    .notification-summary-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--ct-muted);
        font-weight: 700;
    }
    .notification-summary-value {
        margin-top: 0.35rem;
        font-size: 1.02rem;
        font-weight: 800;
        color: var(--ct-text);
    }
    .notification-toolbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.8rem;
        margin-bottom: 1rem;
        padding: 0.95rem 1rem;
        border-radius: 20px;
        border: 1px solid rgba(148, 163, 184, 0.16);
        background: color-mix(in srgb, var(--ct-surface) 98%, #1d4ed8 2%);
    }
    .notification-toolbar-copy {
        color: var(--ct-muted);
        font-size: 0.9rem;
    }
    .notification-toolbar-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
    }
    .notification-toolbar-chip {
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
    .notification-empty {
        text-align: center;
        padding: 3rem 1rem;
    }
    @media (max-width: 768px) {
        .notification-head,
        .notification-wrap {
            border-radius: 16px;
        }
        .notification-head {
            padding: 16px;
        }
        .notification-summary {
            grid-template-columns: 1fr;
        }
        .notification-toolbar {
            align-items: flex-start;
        }
        .notification-list-item .d-flex {
            flex-direction: column;
            gap: 0.75rem;
        }
        .notification-list-item .btn {
            width: 100%;
            margin-left: 0 !important;
        }
    }
</style>

@php
    $unreadCount = $notifications->whereNull('read_at')->count();
    $infoCount = $notifications->filter(fn ($notification) => ($notification->data['level'] ?? null) === 'info')->count();
@endphp

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="notification-head">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <div class="notification-kicker">
                        <i class="bi bi-bell"></i>
                        Notification Center
                    </div>
                    <h1 class="section-title h3 mb-1 mt-3">Notifikasi</h1>
                    <p class="text-muted mb-0">Daftar semua notifikasi yang diterima dan update penting yang perlu Anda cek.</p>
                </div>
                @if($unreadCount > 0)
                    <form method="post" action="{{ route('user.notifications.read-all') }}">
                        @csrf
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="bi bi-check-all me-1"></i>Tandai Semua Dibaca
                        </button>
                    </form>
                @endif
            </div>

            <div class="notification-summary">
                <div class="notification-summary-card">
                    <div class="notification-summary-label">Total Notifikasi</div>
                    <div class="notification-summary-value">{{ number_format($notifications->total()) }}</div>
                </div>
                <div class="notification-summary-card">
                    <div class="notification-summary-label">Belum Dibaca</div>
                    <div class="notification-summary-value">{{ number_format($unreadCount) }}</div>
                </div>
                <div class="notification-summary-card">
                    <div class="notification-summary-label">Info Sistem</div>
                    <div class="notification-summary-value">{{ number_format($infoCount) }}</div>
                </div>
            </div>
        </div>

        <div class="notification-toolbar">
            <div class="notification-toolbar-copy">Buka notifikasi yang relevan lalu lanjutkan aksi seperti cek pembayaran, booking, atau detail event yang ditautkan.</div>
            <div class="notification-toolbar-chips">
                <span class="notification-toolbar-chip"><i class="bi bi-lightning-charge"></i>Update real-time</span>
                <span class="notification-toolbar-chip"><i class="bi bi-link-45deg"></i>Tautan langsung</span>
                <span class="notification-toolbar-chip"><i class="bi bi-shield-check"></i>Status tersimpan</span>
            </div>
        </div>

        <div class="notification-wrap">
            <div class="list-group list-group-flush">
                @forelse($notifications as $notification)
                    <div class="list-group-item notification-list-item {{ is_null($notification->read_at) ? 'is-unread' : '' }}">
                        <div class="d-flex w-100 justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    @if(is_null($notification->read_at))
                                        <span class="badge bg-primary">Baru</span>
                                    @endif
                                    @if(isset($notification->data['level']))
                                        <span class="badge bg-{{ $notification->data['level'] === 'danger' ? 'danger' : ($notification->data['level'] === 'warning' ? 'warning text-dark' : 'info') }}">
                                            {{ ucfirst($notification->data['level']) }}
                                        </span>
                                    @endif
                                </div>
                                <h5 class="mb-1">{{ $notification->data['title'] ?? 'Notifikasi' }}</h5>
                                <p class="mb-1 text-muted">{{ $notification->data['message'] ?? '-' }}</p>
                                <small class="notification-meta">
                                    <i class="bi bi-clock me-1"></i>{{ $notification->created_at->diffForHumans() }}
                                    | {{ $notification->created_at->format('d M Y H:i') }}
                                </small>
                            </div>
                            @if(isset($notification->data['url']))
                                <a class="btn btn-sm btn-outline-primary ms-2" href="{{ $notification->data['url'] }}">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="notification-empty text-muted">
                        <i class="bi bi-bell-slash fs-1 d-block mb-3"></i>
                        <p>Belum ada notifikasi</p>
                    </div>
                @endforelse
            </div>

            @if($notifications->hasPages())
                <div class="p-3 border-top">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
