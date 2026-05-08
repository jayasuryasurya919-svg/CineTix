@extends('admin.layouts.app')

@section('content')
    <div class="card-surface p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 page-title mb-1">Data Tempat Acara</h1>
                <p class="text-muted mb-0">Kelola lokasi utama tempat acara diselenggarakan.</p>
            </div>
            <div class="d-flex gap-2 page-actions">
                <a class="btn btn-primary" href="{{ route('admin.venues.create') }}">Tambah Tempat Acara</a>
            </div>
        </div>
    </div>

    <div class="card-surface p-4 mb-4">
        <form method="get" action="{{ route('admin.venues.index') }}">
            <div class="row g-3">
                <div class="col-md-6 col-lg-5">
                    <label class="form-label">Cari</label>
                    <input class="form-control " name="q" value="{{ request('q') }}" placeholder="Nama / Kota / Alamat">
                </div>
                <div class="col-md-6 col-lg-3">
                    <label class="form-label">Status</label>
                    <select class="form-select " name="status">
                        <option value="">Semua</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-12 col-lg-4 d-flex align-items-end gap-2 filter-actions">
                    <button class="btn btn-primary" type="submit">Terapkan</button>
                    <a class="btn btn-outline-light" href="{{ route('admin.venues.index') }}">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="card-surface p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle data-table">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Kota</th>
                    <th>Koordinat</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($venues as $venue)
                    <tr>
                        <td>{{ $venue->id }}</td>
                        <td class="fw-semibold">{{ $venue->nama }}</td>
                        <td>{{ $venue->kota }}</td>
                        <td class="text-muted">
                            {{ $venue->latitude ?? '-' }}, {{ $venue->longitude ?? '-' }}
                        </td>
                        <td>
                            <span class="badge {{ $venue->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $venue->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary btn-action-edit" href="{{ route('admin.venues.edit', $venue) }}">Edit</a>
                            <form class="d-inline" method="post" action="{{ route('admin.venues.destroy', $venue) }}" onsubmit="return confirm('Hapus Venue ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger btn-action-delete" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data tempat acara.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $venues->links() }}
    </div>
    <style>
        .card-surface.p-4,
        .card-surface.p-0 {
            border-radius: 24px;
            border-color: rgba(148, 163, 184, 0.16);
        }
        .data-table tbody tr:hover td {
            background: rgba(59, 130, 246, 0.05);
        }
        [data-theme="dark"] .data-table tbody tr:hover td {
            background: rgba(59, 130, 246, 0.1);
        }
        .badge.bg-success,
        .badge.bg-secondary {
            border-radius: 999px;
            padding: .42rem .7rem;
        }
        .filter-actions {
            flex-wrap: wrap;
        }
        @media (max-width: 991.98px) {
            .page-actions {
                width: 100%;
            }
            .page-actions .btn,
            .filter-actions .btn {
                width: 100%;
            }
        }
    </style>
@endsection




