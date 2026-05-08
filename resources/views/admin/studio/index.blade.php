@extends('admin.layouts.app')

@section('content')
    <div class="card-surface p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 page-title mb-1">Data Ruang / Panggung</h1>
                <p class="text-muted mb-0">Kelola ruang atau panggung di dalam tempat acara.</p>
            </div>
            <div class="d-flex gap-2 page-actions">
                <a class="btn btn-outline-light" href="{{ route('admin.studios.export', request()->query()) }}">Export CSV</a>
                <a class="btn btn-primary" href="{{ route('admin.studios.create') }}">Tambah Ruang / Panggung</a>
            </div>
        </div>
    </div>

    <div class="card-surface p-4 mb-4">
        <form method="get" action="{{ route('admin.studios.index') }}">
            <div class="row g-3">
                <div class="col-md-6 col-lg-6">
                    <label class="form-label">Cari</label>
                    <input class="form-control " name="q" value="{{ request('q') }}" placeholder="Nama / Keterangan">
                </div>
                <div class="col-md-6 col-lg-4">
                    <label class="form-label">Venue</label>
                    <select class="form-select " name="venue_id">
                        <option value="">Semua Venue</option>
                        @foreach ($venues as $venue)
                            <option value="{{ $venue->id }}" {{ (string) request('venue_id') === (string) $venue->id ? 'selected' : '' }}>
                                {{ $venue->nama }} - {{ $venue->kota }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-lg-2 d-flex align-items-end gap-2 filter-actions">
                    <button class="btn btn-primary" type="submit">Terapkan</button>
                    <a class="btn btn-outline-light" href="{{ route('admin.studios.index') }}">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="card-surface p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2 bulk-actions">
        <div class="text-muted small">Pilih beberapa studio untuk dihapus sekaligus.</div>
        <button class="btn btn-outline-danger btn-sm btn-action-delete" type="button" id="bulkDeleteBtn">Hapus Terpilih</button>
    </div>

    <div class="card-surface p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle data-table">
                <thead>
                <tr>
                    <th>
                        <input class="form-check-input" type="checkbox" id="checkAll">
                    </th>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Venue</th>
                    <th>Keterangan</th>
                    <th class="text-end">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($studios as $studio)
                    <tr>
                        <td>
                            <input class="form-check-input studio-check" type="checkbox" value="{{ $studio->id }}">
                        </td>
                        <td>{{ $studio->id }}</td>
                        <td class="fw-semibold">{{ $studio->nama }}</td>
                        <td>{{ $studio->venue?->nama ?? '-' }}</td>
                        <td class="text-muted">{{ $studio->keterangan ?? '-' }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary btn-action-edit" href="{{ route('admin.studios.edit', $studio) }}">Edit</a>
                            <form class="d-inline" method="post" action="{{ route('admin.studios.destroy', $studio) }}" onsubmit="return confirm('Hapus Studio ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger btn-action-delete" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data ruang / panggung.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <form id="bulkDeleteForm" method="post" action="{{ route('admin.studios.bulk-delete') }}">
        @csrf
    </form>

    <div class="mt-3">
        {{ $studios->links() }}
    </div>

    <script>
        (function () {
            const checkAll = document.getElementById('checkAll');
            const checks = document.querySelectorAll('.studio-check');
            const bulkBtn = document.getElementById('bulkDeleteBtn');
            const bulkForm = document.getElementById('bulkDeleteForm');
            if (!checkAll) return;
            checkAll.addEventListener('change', () => {
                checks.forEach((cb) => cb.checked = checkAll.checked);
            });

            if (bulkBtn && bulkForm) {
                bulkBtn.addEventListener('click', () => {
                    const selected = Array.from(checks).filter((cb) => cb.checked);
                    if (selected.length === 0) {
                        alert('Pilih minimal 1 Studio.');
                        return;
                    }
                    if (!confirm('Hapus semua Studio terpilih?')) return;
                    // reset hidden inputs
                    bulkForm.querySelectorAll('input[name=\"studio_ids[]\"]').forEach((el) => el.remove());
                    selected.forEach((cb) => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'studio_ids[]';
                        input.value = cb.value;
                        bulkForm.appendChild(input);
                    });
                    bulkForm.submit();
                });
            }
        })();
    </script>
    <style>
        .card-surface.p-4,
        .card-surface.p-3,
        .card-surface.p-0 {
            border-radius: 24px;
            border-color: rgba(148, 163, 184, 0.16);
        }
        .bulk-actions {
            border: 1px solid rgba(148, 163, 184, 0.16);
            background: linear-gradient(160deg, color-mix(in srgb, var(--adm-surface) 98%, #1d4ed8 2%), var(--adm-surface));
        }
        .data-table tbody tr:hover td {
            background: rgba(59, 130, 246, 0.05);
        }
        [data-theme="dark"] .data-table tbody tr:hover td {
            background: rgba(59, 130, 246, 0.1);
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
        }
    </style>
@endsection





