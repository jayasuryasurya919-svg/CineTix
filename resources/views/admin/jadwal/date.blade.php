@extends('admin.layouts.app')

@section('content')
    @php
        $sessionCount = $jadwals->total();
        $eventCount = $jadwals->getCollection()->pluck('event_id')->filter()->unique()->count();
        $firstSession = $jadwals->getCollection()->pluck('jam_mulai')->filter()->min();
        $lastSession = $jadwals->getCollection()->pluck('jam_selesai')->filter()->max()
            ?: $jadwals->getCollection()->pluck('jam_mulai')->filter()->max();
    @endphp

    <div class="card-surface p-4 mb-4 jadwal-date-hero">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="jadwal-date-kicker">Daily Schedule</div>
                <h1 class="h4 page-title mb-1">Detail Sesi</h1>
                <p class="text-muted mb-0">Tanggal {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</p>
            </div>
            <a class="btn btn-outline-light" href="{{ route('admin.jadwals.index') }}">Kembali</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="card-surface p-3 jadwal-date-stat h-100">
                <div class="jadwal-date-stat-label">Total Sesi</div>
                <div class="jadwal-date-stat-value">{{ number_format($sessionCount) }}</div>
                <div class="jadwal-date-stat-copy">Seluruh sesi pada tanggal ini.</div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card-surface p-3 jadwal-date-stat h-100">
                <div class="jadwal-date-stat-label">Total Event</div>
                <div class="jadwal-date-stat-value">{{ number_format($eventCount) }}</div>
                <div class="jadwal-date-stat-copy">Event unik yang tampil pada hari ini.</div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card-surface p-3 jadwal-date-stat h-100">
                <div class="jadwal-date-stat-label">Rentang Jam</div>
                <div class="jadwal-date-stat-value">{{ $firstSession ?: '-' }}{{ $lastSession ? ' - ' . $lastSession : '' }}</div>
                <div class="jadwal-date-stat-copy">Jendela tayang paling awal sampai terakhir.</div>
            </div>
        </div>
    </div>

    <div class="card-surface p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Event</th>
                    <th>Studio</th>
                    <th>Jam</th>
                    <th>Harga</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($jadwals as $jadwal)
                    <tr class="jadwal-detail-row">
                        <td class="ps-4">{{ $jadwals->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $jadwal->event?->judul ?? '-' }}</div>
                            <div class="text-muted small">Event ID {{ $jadwal->event_id }}</div>
                        </td>
                        <td>
                            <div>{{ $jadwal->studio?->nama ?? '-' }}</div>
                            <div class="text-muted small">{{ $jadwal->studio?->venue?->nama ?? 'Venue tidak tersedia' }}</div>
                        </td>
                        <td>{{ $jadwal->jam_mulai }}{{ $jadwal->jam_selesai ? ' - ' . $jadwal->jam_selesai : '' }}</td>
                        <td>
                            <div class="fw-semibold">Rp {{ number_format($jadwal->harga_tiket, 0, ',', '.') }}</div>
                            <div class="text-muted small">Kuota {{ $jadwal->max_tiket_regular ?? '-' }}</div>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-2 flex-wrap justify-content-end">
                                <a class="btn btn-sm btn-outline-primary btn-action-edit" href="{{ route('admin.jadwals.edit', $jadwal) }}">Edit</a>
                                <form method="post" action="{{ route('admin.jadwals.destroy', $jadwal) }}" onsubmit="return confirm('Hapus sesi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger btn-action-delete" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">Belum ada sesi di tanggal ini.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $jadwals->links() }}
    </div>

    <style>
        .jadwal-date-hero {
            background:
                radial-gradient(circle at top right, rgba(59, 130, 246, 0.1), transparent 34%),
                linear-gradient(155deg, color-mix(in srgb, var(--adm-surface) 96%, #1d4ed8 4%), var(--adm-surface));
        }
        .jadwal-date-kicker {
            display: inline-flex;
            align-items: center;
            padding: 0.38rem 0.72rem;
            border-radius: 999px;
            border: 1px solid rgba(59, 130, 246, 0.22);
            background: rgba(59, 130, 246, 0.08);
            color: var(--adm-primary);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 0.75rem;
        }
        .jadwal-date-stat {
            border: 1px solid rgba(59, 130, 246, 0.12);
            background:
                radial-gradient(circle at top right, rgba(59, 130, 246, 0.08), transparent 36%),
                linear-gradient(160deg, color-mix(in srgb, var(--adm-surface) 97%, #1d4ed8 3%), var(--adm-surface));
        }
        .jadwal-date-stat-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--adm-muted);
            font-weight: 700;
        }
        .jadwal-date-stat-value {
            margin-top: 0.4rem;
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--adm-text);
        }
        .jadwal-date-stat-copy {
            margin-top: 0.4rem;
            font-size: 0.82rem;
            color: var(--adm-muted);
        }
        .jadwal-detail-row {
            transition: background 0.2s ease;
        }
        .jadwal-detail-row:hover {
            background: rgba(59, 130, 246, 0.06) !important;
        }
        [data-theme="dark"] .jadwal-detail-row:hover {
            background: rgba(59, 130, 246, 0.12) !important;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991.98px) {
            .jadwal-date-hero .btn {
                width: 100%;
            }
        }
        @media (max-width: 767.98px) {
            .card-surface.p-4 {
                padding: 1rem !important;
            }
            .jadwal-date-stat {
                padding: 0.75rem !important;
            }
            .jadwal-date-stat-value {
                font-size: 1.15rem;
            }
            .jadwal-date-stat-copy {
                font-size: 0.75rem;
            }
        }
        @media (max-width: 575.98px) {
            .jadwal-date-kicker {
                font-size: 0.65rem;
                padding: 0.3rem 0.6rem;
            }
            .jadwal-date-stat-label {
                font-size: 0.68rem;
            }
            .jadwal-date-stat-value {
                font-size: 1.05rem;
            }
            .jadwal-detail-row td {
                white-space: normal;
            }
        }
    </style>
@endsection
