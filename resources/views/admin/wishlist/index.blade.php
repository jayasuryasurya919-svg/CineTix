@extends('admin.layouts.app')

@section('title', 'Manajemen Wishlist')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Manajemen Wishlist</h2>
            <p class="text-muted mb-0">Kelola daftar keinginan pengguna</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="bi bi-heart fs-4 text-primary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Total Wishlist</h6>
                            <h4 class="mb-0">{{ number_format($stats['total']) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="bi bi-people fs-4 text-info"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">User Aktif</h6>
                            <h4 class="mb-0">{{ number_format($stats['unique_users']) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="bi bi-calendar-event fs-4 text-warning"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Event di-wishlist</h6>
                            <h4 class="mb-0">{{ number_format($stats['unique_events']) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="bi bi-trophy fs-4 text-success"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Event Terpopuler</h6>
                            <h6 class="mb-0 text-truncate" style="max-width: 150px;">
                                {{ $stats['most_wished']?->judul ?? '-' }}
                            </h6>
                            <small class="text-muted">
                                {{ $stats['most_wished']?->wishlists_count ?? 0 }} wishlist
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.wishlists.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">User</label>
                    <select name="user_id" class="form-select">
                        <option value="">Semua User</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->nama }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Event</label>
                    <select name="event_id" class="form-select">
                        <option value="">Semua Event</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                {{ $event->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.wishlists.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Wishlists Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Event</th>
                            <th>Catatan</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($wishlists as $wishlist)
                            <tr>
                                <td>#{{ $wishlist->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                            <i class="bi bi-person text-secondary"></i>
                                        </div>
                                        <div class="ms-2">
                                            <div class="fw-medium">{{ $wishlist->user?->nama ?? 'Unknown' }}</div>
                                            <small class="text-muted">{{ $wishlist->user?->email ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($wishlist->event?->poster_url)
                                            <img src="{{ $wishlist->event->poster_url }}" alt="" class="rounded" style="width: 40px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="bg-secondary bg-opacity-10 rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 60px;">
                                                <i class="bi bi-image text-secondary"></i>
                                            </div>
                                        @endif
                                        <div class="ms-2">
                                            <div class="fw-medium">{{ $wishlist->event?->judul ?? 'Unknown' }}</div>
                                            <small class="text-muted">{{ $wishlist->event?->genre ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 200px;">
                                        {{ $wishlist->notes ?? '-' }}
                                    </div>
                                </td>
                                <td>{{ $wishlist->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.wishlists.by-user', $wishlist->user_id) }}" class="btn btn-sm btn-outline-info" title="Lihat wishlist user">
                                            <i class="bi bi-person"></i>
                                        </a>
                                        <a href="{{ route('admin.wishlists.by-event', $wishlist->event_id) }}" class="btn btn-sm btn-outline-warning" title="Lihat wishlist event">
                                            <i class="bi bi-calendar-event"></i>
                                        </a>
                                        <form action="{{ route('admin.wishlists.destroy', $wishlist) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus wishlist ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action-delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Tidak ada wishlist ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($wishlists->hasPages())
            <div class="card-footer bg-white">
                {{ $wishlists->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
