@extends('admin.layouts.app')

@section('title', 'Voucher Management')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><i class="bi bi-ticket-perforated text-warning me-2"></i>Voucher Management</h1>
            <p class="text-muted">Kelola promo codes dan diskon</p>
        </div>
        <a href="{{ route('admin.vouchers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Buat Voucher
        </a>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card-surface stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-primary-soft rounded-circle p-3 me-3">
                            <i class="bi bi-ticket-perforated text-primary fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Total Voucher</h6>
                            <h3 class="mb-0">{{ $stats['total'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-surface stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-success-soft rounded-circle p-3 me-3">
                            <i class="bi bi-check-circle text-success fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Aktif</h6>
                            <h3 class="mb-0">{{ $stats['active'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-surface stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-warning-soft rounded-circle p-3 me-3">
                            <i class="bi bi-clock-history text-warning fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Kadaluarsa</h6>
                            <h3 class="mb-0">{{ $stats['expired'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-surface stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-danger-soft rounded-circle p-3 me-3">
                            <i class="bi bi-x-octagon text-danger fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Habis Terpakai</h6>
                            <h3 class="mb-0">{{ $stats['fully_redeemed'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-surface mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.vouchers.index') }}" class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="q" class="form-control border-start-0"
                               placeholder="Cari kode voucher..." value="{{ request('q') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-select">
                        <option value="">Semua Tipe</option>
                        <option value="percentage" {{ request('type') === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                        <option value="fixed" {{ request('type') === 'fixed' ? 'selected' : '' }}>Nominal (Rp)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="bi bi-funnel me-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card-surface">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Tipe</th>
                            <th>Nilai</th>
                            <th>Penggunaan</th>
                            <th>Validitas</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vouchers as $voucher)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="voucher-icon bg-primary-soft rounded p-2 me-2">
                                        <i class="bi bi-ticket-perforated text-primary"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold text-uppercase">{{ $voucher->code }}</h6>
                                        <small class="text-muted">{{ Str::limit($voucher->description, 30) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($voucher->type === 'percentage')
                                    <span class="badge bg-info">Persentase</span>
                                @else
                                    <span class="badge bg-warning">Nominal</span>
                                @endif
                            </td>
                            <td>
                                @if($voucher->type === 'percentage')
                                    <strong>{{ $voucher->value }}%</strong>
                                    @if($voucher->max_discount)
                                        <br><small class="text-muted">Max: Rp {{ number_format($voucher->max_discount, 0, ',', '.') }}</small>
                                    @endif
                                @else
                                    <strong>Rp {{ number_format($voucher->value, 0, ',', '.') }}</strong>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="fw-bold">{{ $voucher->used_count }}</span>
                                        <span class="text-muted">/ {{ $voucher->usage_limit }}</span>
                                    </div>
                                    <div class="progress flex-grow-1" style="height: 6px; width: 60px;">
                                        <div class="progress-bar {{ $voucher->used_count >= $voucher->usage_limit ? 'bg-danger' : 'bg-success' }}"
                                             style="width: {{ min(100, ($voucher->used_count / $voucher->usage_limit) * 100) }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    <div class="text-muted">Dari: {{ $voucher->valid_from->format('d M Y') }}</div>
                                    <div class="text-muted">Sampai: {{ $voucher->valid_until->format('d M Y') }}</div>
                                </div>
                            </td>
                            <td>
                                @if($voucher->is_active && $voucher->isValid())
                                    <span class="badge bg-success">Aktif</span>
                                @elseif(!$voucher->is_active)
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @else
                                    <span class="badge bg-danger">Kadaluarsa</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('admin.vouchers.edit', $voucher) }}" class="btn btn-sm btn-outline-primary btn-action-edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.vouchers.toggle', $voucher) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-{{ $voucher->is_active ? 'warning' : 'success' }}">
                                            <i class="bi bi-{{ $voucher->is_active ? 'pause' : 'play' }}"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.vouchers.destroy', $voucher) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus voucher ini?')">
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
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                    Belum ada voucher
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($vouchers->hasPages())
        <div class="card-footer bg-transparent">
            {{ $vouchers->links() }}
        </div>
        @endif
    </div>
</div>

<style>
.voucher-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.bg-danger-soft { background: rgba(220, 53, 69, 0.15); }
.container-fluid .card-surface{
    border-radius:24px;
    border-color:rgba(148, 163, 184, 0.16);
}
.container-fluid .table-responsive{
    border-radius:0 0 24px 24px;
}
.btn-group .btn{
    min-width:40px;
}
.badge.bg-success,
.badge.bg-secondary,
.badge.bg-danger,
.badge.bg-info,
.badge.bg-warning{
    border-radius:999px;
    padding:.42rem .72rem;
}
</style>
@endsection
