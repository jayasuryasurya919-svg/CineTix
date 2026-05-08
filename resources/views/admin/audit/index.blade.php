@extends('admin.layouts.app')

@section('title', 'Audit Log')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Audit Log</h2>
            <p class="text-muted mb-0">Riwayat aktivitas sistem</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="bi bi-activity fs-4 text-primary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Aktivitas Hari Ini</h6>
                            <h4 class="mb-0">{{ number_format($stats['total_today']) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="bi bi-calendar-week fs-4 text-info"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Aktivitas 7 Hari</h6>
                            <h4 class="mb-0">{{ number_format($stats['total_week']) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Aktivitas Hari Ini</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @forelse($stats['actions_today'] as $action => $count)
                            <span class="badge bg-primary">{{ $action }}: {{ $count }}</span>
                        @empty
                            <span class="text-muted">Belum ada aktivitas</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="small text-muted me-1">Filter cepat:</span>
                <a href="{{ route('admin.audit.index', ['quick' => 'auth_activity']) }}"
                   class="btn btn-sm {{ ($quickFilter ?? '') === 'auth_activity' ? 'btn-primary' : 'btn-outline-primary' }}">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Login/Logout
                </a>
                <a href="{{ route('admin.audit.index', ['quick' => 'admin_changes']) }}"
                   class="btn btn-sm {{ ($quickFilter ?? '') === 'admin_changes' ? 'btn-primary' : 'btn-outline-primary' }}">
                    <i class="bi bi-person-gear me-1"></i>Perubahan Admin
                </a>
                <a href="{{ route('admin.audit.index', ['quick' => 'delete_activity']) }}"
                   class="btn btn-sm {{ ($quickFilter ?? '') === 'delete_activity' ? 'btn-primary' : 'btn-outline-primary' }}">
                    <i class="bi bi-trash me-1"></i>Aksi Hapus
                </a>
                <a href="{{ route('admin.audit.index') }}"
                   class="btn btn-sm {{ empty($quickFilter) ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Semua Log
                </a>
            </div>

            <form method="GET" action="{{ route('admin.audit.index') }}" class="row g-3">
                @if(!empty($quickFilter))
                    <input type="hidden" name="quick" value="{{ $quickFilter }}">
                @endif
                <div class="col-md-2">
                    <label class="form-label">Aksi</label>
                    <select name="action" class="form-select">
                        <option value="">Semua Aksi</option>
                        @foreach($actions as $action)
                            <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                {{ ucfirst($action) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tipe User</label>
                    <select name="user_type" class="form-select">
                        <option value="">Semua User</option>
                        <option value="App\Models\Admin" {{ request('user_type') == 'App\Models\Admin' ? 'selected' : '' }}>Admin</option>
                        <option value="App\Models\User" {{ request('user_type') == 'App\Models\User' ? 'selected' : '' }}>User</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Entity</label>
                    <select name="entity_type" class="form-select">
                        <option value="">Semua Entity</option>
                        @foreach($entityTypes as $type)
                            <option value="{{ $type }}" {{ request('entity_type') == $type ? 'selected' : '' }}>
                                {{ class_basename($type) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.audit.index', !empty($quickFilter) ? ['quick' => $quickFilter] : []) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Audit Logs Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>User</th>
                            <th>Aksi</th>
                            <th>Entity</th>
                            <th>Deskripsi</th>
                            <th>IP Address</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>
                                    <div class="fw-medium">{{ $log->created_at->format('d M Y') }}</div>
                                    <small class="text-muted">{{ $log->created_at->format('H:i:s') }}</small>
                                </td>
                                <td>
                                    @if($log->user)
                                        <div class="d-flex align-items-center">
                                            <div class="bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="bi bi-person text-secondary"></i>
                                            </div>
                                            <div class="ms-2">
                                                <div class="fw-medium">{{ $log->user->nama ?? $log->user->name ?? 'Unknown' }}</div>
                                                <small class="text-muted">{{ class_basename($log->user_type) }}</small>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted">System</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ 
                                        $log->action == 'create' ? 'success' : 
                                        ($log->action == 'update' ? 'warning' : 
                                        ($log->action == 'delete' ? 'danger' : 
                                        ($log->action == 'login' ? 'info' : 'secondary'))) 
                                    }}">
                                        {{ ucfirst($log->action) }}
                                    </span>
                                </td>
                                <td>
                                    @if($log->entity_type)
                                        <div class="fw-medium">{{ class_basename($log->entity_type) }}</div>
                                        <small class="text-muted">ID: {{ $log->entity_id }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 200px;">
                                        {{ $log->description ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    <code class="small">{{ $log->ip_address ?? '-' }}</code>
                                </td>
                                <td>
                                    <a href="{{ route('admin.audit.show', $log) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Tidak ada log ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($logs->hasPages())
            <div class="card-footer bg-white">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
