@extends('admin.layouts.app')

@section('title', 'Detail Audit Log')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Detail Audit Log</h2>
            <p class="text-muted mb-0">Log #{{ $audit->id }} pada {{ $audit->created_at->format('d M Y H:i:s') }}</p>
        </div>
        <a href="{{ route('admin.audit.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-surface p-4">
                <h5 class="mb-3">Informasi Aktivitas</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="text-muted small">Aksi</div>
                        <div class="fw-semibold">{{ ucfirst($audit->action) }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Waktu</div>
                        <div class="fw-semibold">{{ $audit->created_at->format('d M Y H:i:s') }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Entity</div>
                        <div class="fw-semibold">{{ $audit->entity_type ? class_basename($audit->entity_type) : '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Entity ID</div>
                        <div class="fw-semibold">{{ $audit->entity_id ?? '-' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted small">Deskripsi</div>
                        <div class="fw-semibold">{{ $audit->description ?: '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-surface p-4">
                <h5 class="mb-3">Metadata</h5>
                <div class="mb-3">
                    <div class="text-muted small">User</div>
                    <div class="fw-semibold">
                        @if ($audit->user)
                            {{ $audit->user->nama ?? $audit->user->name ?? 'Unknown' }}
                        @else
                            System
                        @endif
                    </div>
                    <div class="text-muted small">{{ $audit->user_type ? class_basename($audit->user_type) : '-' }}</div>
                </div>
                <div class="mb-3">
                    <div class="text-muted small">IP Address</div>
                    <code>{{ $audit->ip_address ?? '-' }}</code>
                </div>
                <div>
                    <div class="text-muted small">User Agent</div>
                    <div class="small">{{ $audit->user_agent ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="card-surface p-4 h-100">
                <h5 class="mb-3">Old Values</h5>
                @if (!empty($audit->old_values))
                    <pre class="mb-0 small bg-body-secondary-subtle rounded p-3" style="max-height: 360px; overflow:auto;">{{ json_encode($audit->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                @else
                    <p class="text-muted mb-0">Tidak ada data lama.</p>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card-surface p-4 h-100">
                <h5 class="mb-3">New Values</h5>
                @if (!empty($audit->new_values))
                    <pre class="mb-0 small bg-body-secondary-subtle rounded p-3" style="max-height: 360px; overflow:auto;">{{ json_encode($audit->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                @else
                    <p class="text-muted mb-0">Tidak ada data baru.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
