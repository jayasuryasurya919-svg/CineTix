@extends('admin.layouts.app')

@section('content')
    @php
        $creatorName = $event->admin?->name ?? 'System';
        $creatorInitial = strtoupper(substr((string) $creatorName, 0, 1));
        $upcomingSchedules = $event->jadwals ?? collect();
        $ticketTemplate = ucfirst((string) ($event->ticket_template ?? 'classic'));
        $statusLabel = $event->is_active ? 'Aktif' : 'Nonaktif';
        $statusClass = $event->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary';
    @endphp

    <div class="card-surface p-4 mb-4 event-show-hero">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="event-show-kicker">Event Overview</div>
                <h1 class="h4 page-title mb-1">Detail Acara</h1>
                <p class="text-muted mb-0">Lihat informasi event, desain tiket, dan sesi terdekat tanpa mengubah data.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-outline-primary" href="{{ route('admin.events.edit', $event) }}">
                    <i class="bi bi-pencil me-2"></i>Edit
                </a>
                <a class="btn btn-outline-primary" href="{{ route('admin.events.index', request()->query()) }}">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card-surface p-3 event-show-card">
                <div class="event-detail-poster">
                    @if ($event->poster_url)
                        <img src="{{ $event->poster_url }}" alt="{{ $event->judul }}">
                    @else
                        <div class="poster-placeholder">
                            <i class="bi bi-image text-muted"></i>
                        </div>
                    @endif
                </div>
                <div class="event-show-palette">
                    <div class="event-show-palette-title">Palet Tiket</div>
                    <div class="event-show-swatches">
                        <span style="background: {{ $event->ticket_primary_color ?? '#2563eb' }}"></span>
                        <span style="background: {{ $event->ticket_secondary_color ?? '#0ea5e9' }}"></span>
                        <span style="background: {{ $event->ticket_accent_color ?? '#60a5fa' }}"></span>
                        <span style="background: {{ $event->ticket_text_color ?? '#ffffff' }}"></span>
                    </div>
                    <div class="text-muted small mt-2">Template {{ $ticketTemplate }}</div>
                </div>
                <div class="event-show-ticket-logo">
                    <div class="event-show-palette-title">Logo Tiket</div>
                    @if ($event->ticket_logo_asset_url)
                        <div class="event-show-ticket-logo-box">
                            <img src="{{ $event->ticket_logo_asset_url }}" alt="Logo tiket {{ $event->judul }}">
                        </div>
                    @else
                        <div class="event-empty-note mt-2">Belum ada logo tiket khusus untuk event ini.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-surface p-4 event-show-card mb-4">
                <div class="event-show-summary-grid">
                    <div class="event-show-summary-card">
                        <div class="event-show-summary-label">Status</div>
                        <div class="event-show-summary-value"><span class="badge {{ $statusClass }}">{{ $statusLabel }}</span></div>
                    </div>
                    <div class="event-show-summary-card">
                        <div class="event-show-summary-label">Durasi</div>
                        <div class="event-show-summary-value">{{ $event->durasi }} menit</div>
                    </div>
                    <div class="event-show-summary-card">
                        <div class="event-show-summary-label">Sesi Terdekat</div>
                        <div class="event-show-summary-value">{{ $upcomingSchedules->count() }}</div>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="label">Judul</div>
                    <div class="value">{{ $event->judul }}</div>
                </div>
                <div class="detail-row">
                    <div class="label">Pembuat</div>
                    <div class="value">
                        <span class="creator-avatar">{{ $creatorInitial }}</span>
                        <span>{{ $creatorName }}</span>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="label">Genre</div>
                    <div class="value">{{ $event->genre ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="label">Rating</div>
                    <div class="value">{{ $event->rating ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="label">Deskripsi</div>
                    <div class="value value-block">{{ $event->deskripsi ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="label">Password Undangan</div>
                    <div class="value">{{ $event->invitation_password ? 'Sudah diatur penyelenggara' : 'Belum diatur' }}</div>
                </div>
            </div>

            <div class="card-surface p-4 event-show-card">
                <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
                    <div>
                        <h2 class="h5 mb-1">Sesi Mendatang</h2>
                        <p class="text-muted mb-0">Preview sampai lima sesi terdekat untuk event ini.</p>
                    </div>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.jadwals.index', ['event_id' => $event->id]) }}">Lihat Semua Sesi</a>
                </div>

                @if ($upcomingSchedules->isEmpty())
                    <div class="event-empty-note">Belum ada sesi terjadwal untuk event ini.</div>
                @else
                    <div class="event-schedule-list">
                        @foreach ($upcomingSchedules as $jadwal)
                            <div class="event-schedule-item">
                                <div>
                                    <div class="fw-semibold">{{ optional($jadwal->tanggal)->format('d M Y') }} • {{ $jadwal->jam_mulai }}{{ $jadwal->jam_selesai ? ' - ' . $jadwal->jam_selesai : '' }}</div>
                                    <div class="text-muted small">{{ $jadwal->studio?->nama ?? '-' }}{{ $jadwal->studio?->venue?->nama ? ' • ' . $jadwal->studio->venue->nama : '' }}</div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-semibold">Rp {{ number_format($jadwal->harga_tiket, 0, ',', '.') }}</div>
                                    <div class="text-muted small">Kuota {{ $jadwal->max_tiket_regular ?? '-' }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .event-show-hero {
            background:
                radial-gradient(circle at top right, rgba(59, 130, 246, 0.08), transparent 34%),
                linear-gradient(155deg, color-mix(in srgb, var(--adm-surface) 98%, #1d4ed8 2%), var(--adm-surface));
        }
        .event-show-kicker {
            display: inline-flex;
            align-items: center;
            padding: 0.38rem 0.72rem;
            border-radius: 999px;
            border: 1px solid rgba(59, 130, 246, 0.24);
            background: rgba(59, 130, 246, 0.08);
            color: var(--adm-primary);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 0.75rem;
        }
        .event-show-card {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 24px;
        }
        .event-detail-poster {
            width: 100%;
            aspect-ratio: 3 / 4;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--adm-border);
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .event-detail-poster img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .poster-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }
        .event-show-palette {
            margin-top: 1rem;
            border-radius: 14px;
            border: 1px dashed var(--adm-border);
            padding: 1rem;
        }
        .event-show-ticket-logo {
            margin-top: 1rem;
            border-radius: 14px;
            border: 1px dashed var(--adm-border);
            padding: 1rem;
        }
        .event-show-ticket-logo-box {
            width: 100%;
            min-height: 120px;
            border-radius: 14px;
            border: 1px solid var(--adm-border);
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            margin-top: 0.75rem;
        }
        .event-show-ticket-logo-box img {
            max-width: 100%;
            max-height: 90px;
            object-fit: contain;
        }
        .event-show-palette-title {
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--adm-muted);
            font-weight: 700;
        }
        .event-show-swatches {
            display: flex;
            gap: 0.55rem;
            margin-top: 0.8rem;
        }
        .event-show-swatches span {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            border: 2px solid rgba(255, 255, 255, 0.55);
            box-shadow: 0 8px 16px rgba(2, 6, 23, 0.14);
        }
        .event-show-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.9rem;
            margin-bottom: 1rem;
        }
        .event-show-summary-card {
            border-radius: 18px;
            padding: 0.95rem 1rem;
            border: 1px solid rgba(148, 163, 184, 0.16);
            background: color-mix(in srgb, var(--adm-surface) 98%, #1d4ed8 2%);
        }
        .event-show-summary-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--adm-muted);
            font-weight: 700;
        }
        .event-show-summary-value {
            margin-top: 0.35rem;
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--adm-text);
        }
        .detail-row {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 1rem;
            padding: 0.7rem 0;
            border-bottom: 1px solid var(--adm-border);
        }
        .detail-row:last-child {
            border-bottom: 0;
        }
        .detail-row .label {
            color: var(--adm-muted);
            font-size: 0.85rem;
        }
        .detail-row .value {
            color: var(--adm-text);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
        }
        .value-block {
            display: block !important;
            line-height: 1.6;
            font-weight: 500 !important;
        }
        .creator-avatar {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #2563eb, #38bdf8);
            color: #f8fafc;
            font-weight: 700;
            font-size: 0.85rem;
            box-shadow: 0 8px 16px rgba(30, 64, 175, 0.25);
        }
        .event-empty-note {
            border: 1px dashed var(--adm-border);
            border-radius: 14px;
            padding: 1rem;
            color: var(--adm-muted);
        }
        .event-schedule-list {
            display: grid;
            gap: 0.85rem;
        }
        .event-schedule-item {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            align-items: center;
            border-radius: 14px;
            border: 1px solid rgba(59, 130, 246, 0.14);
            background: color-mix(in srgb, var(--adm-surface) 97%, #1d4ed8 3%);
            padding: 0.95rem 1rem;
        }
        @media (max-width: 767.98px) {
            .detail-row,
            .event-schedule-item {
                grid-template-columns: 1fr;
                display: grid;
                gap: 0.35rem;
            }
            .event-show-summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection
