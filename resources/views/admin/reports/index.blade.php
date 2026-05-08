@extends('admin.layouts.app')

@section('content')
    <style>
        .reports-hero {
            position: relative;
            overflow: hidden;
            border-radius: 28px;
            border: 1px solid rgba(148, 163, 184, 0.16);
            padding: 1.75rem;
            background:
                radial-gradient(circle at 82% 18%, rgba(56, 189, 248, 0.12), transparent 24%),
                radial-gradient(circle at 18% 0%, rgba(59, 130, 246, 0.12), transparent 26%),
                linear-gradient(145deg, rgba(12, 24, 49, 0.98), rgba(20, 38, 70, 0.94));
            box-shadow: 0 24px 46px rgba(15, 23, 42, 0.14);
        }
        [data-theme="light"] .reports-hero {
            background:
                radial-gradient(circle at 82% 18%, rgba(56, 189, 248, 0.18), transparent 24%),
                radial-gradient(circle at 18% 0%, rgba(59, 130, 246, 0.12), transparent 26%),
                linear-gradient(145deg, #f8fbff, #edf4ff);
        }
        .reports-kicker {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            border-radius: 999px;
            padding: .38rem .82rem;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            background: rgba(59, 130, 246, .14);
            border: 1px solid rgba(125, 211, 252, .24);
            color: #bfdbfe;
        }
        [data-theme="light"] .reports-kicker { color: #1d4ed8; }
        .reports-title {
            margin: .95rem 0 .5rem;
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            font-weight: 800;
            color: #f8fafc;
        }
        [data-theme="light"] .reports-title { color: #0f172a; }
        .reports-subtitle {
            color: rgba(226, 232, 240, .78);
            max-width: 640px;
            margin-bottom: 0;
        }
        [data-theme="light"] .reports-subtitle { color: #526277; }
        .reports-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: .85rem;
            margin-top: 1.2rem;
        }
        .reports-stat-card {
            border-radius: 20px;
            padding: .95rem 1rem;
            border: 1px solid rgba(148, 163, 184, .14);
            background: rgba(255, 255, 255, .06);
            backdrop-filter: blur(8px);
        }
        [data-theme="light"] .reports-stat-card { background: rgba(255, 255, 255, .72); }
        .reports-stat-value {
            font-size: 1.35rem;
            font-weight: 800;
            color: #f8fafc;
        }
        [data-theme="light"] .reports-stat-value { color: #0f172a; }
        .reports-stat-label {
            margin-top: .25rem;
            font-size: .78rem;
            color: rgba(226, 232, 240, .72);
        }
        [data-theme="light"] .reports-stat-label { color: #64748b; }
        .reports-toolbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: .8rem;
            padding: .95rem 1rem;
            border-radius: 20px;
            border: 1px solid rgba(148, 163, 184, .16);
            background: color-mix(in srgb, var(--adm-surface) 98%, #1d4ed8 2%);
            margin-top: 1rem;
        }
        .reports-toolbar-copy {
            color: var(--adm-muted);
            font-size: .9rem;
        }
        .reports-toolbar-chips {
            display: flex;
            flex-wrap: wrap;
            gap: .45rem;
        }
        .reports-toolbar-chip {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            border-radius: 999px;
            padding: .3rem .68rem;
            font-size: .74rem;
            color: var(--adm-accent);
            background: rgba(59, 130, 246, .1);
            border: 1px solid rgba(59, 130, 246, .16);
        }
        .report-card {
            border-radius: 24px;
            overflow: hidden;
        }
        .card-surface.p-4 {
            border-radius: 24px;
            border-color: rgba(148, 163, 184, 0.16);
        }
        .badge.bg-primary-subtle {
            border-radius: 999px;
            padding: .42rem .72rem;
        }
        .report-card-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: .75rem;
            margin-bottom: .85rem;
        }
        .report-card-kicker {
            font-size: .74rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--adm-accent);
            font-weight: 700;
            margin-bottom: .35rem;
        }
        @media (max-width: 991.98px) {
            .reports-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 575.98px) {
            .reports-stat-grid {
                grid-template-columns: 1fr;
            }
            .reports-hero,
            .reports-toolbar,
            .report-card {
                border-radius: 16px;
            }
            .reports-hero {
                padding: 1rem;
            }
            .reports-toolbar {
                padding: 0.9rem;
            }
            .report-card {
                padding: 1rem !important;
            }
            .report-card-head {
                flex-direction: column;
            }
            .report-card .btn {
                width: 100%;
            }
        }
    </style>

    <div class="card-surface p-4 mb-4">
        <section class="reports-hero">
            <span class="reports-kicker"><i class="bi bi-bar-chart-line"></i> Reporting Center</span>
            <h1 class="reports-title">Laporan Eventix</h1>
            <p class="reports-subtitle">Pantau data inti platform dan unduh laporan CSV yang paling sering dibutuhkan untuk operasional, audit, dan rekap kerja admin.</p>

            <div class="reports-stat-grid">
                <div class="reports-stat-card">
                    <div class="reports-stat-value">{{ number_format((int) ($stats['events'] ?? 0)) }}</div>
                    <div class="reports-stat-label">Total Event</div>
                </div>
                <div class="reports-stat-card">
                    <div class="reports-stat-value">{{ number_format((int) ($stats['studios'] ?? 0)) }}</div>
                    <div class="reports-stat-label">Studio / Ruang</div>
                </div>
                <div class="reports-stat-card">
                    <div class="reports-stat-value">{{ number_format((int) ($stats['sessions'] ?? 0)) }}</div>
                    <div class="reports-stat-label">Sesi Terdaftar</div>
                </div>
                <div class="reports-stat-card">
                    <div class="reports-stat-value">{{ number_format((int) ($stats['bookings'] ?? 0)) }}</div>
                    <div class="reports-stat-label">Total Pesanan</div>
                </div>
            </div>
        </section>

        <div class="reports-toolbar">
            <div class="reports-toolbar-copy">Pilih laporan sesuai kebutuhan, lalu ekspor langsung tanpa harus masuk ke setiap modul satu per satu.</div>
            <div class="reports-toolbar-chips">
                <span class="reports-toolbar-chip"><i class="bi bi-download"></i>CSV export</span>
                <span class="reports-toolbar-chip"><i class="bi bi-archive"></i>Siap audit</span>
                <span class="reports-toolbar-chip"><i class="bi bi-lightning-charge"></i>Akses cepat</span>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card-surface p-4 h-100 report-card">
                <div class="report-card-head">
                    <div>
                        <div class="report-card-kicker">Master Data</div>
                        <h2 class="h6 page-title">Data Event</h2>
                    </div>
                    <span class="badge bg-primary-subtle text-primary">CSV</span>
                </div>
                <p class="text-muted">Daftar event aktif dan nonaktif untuk kebutuhan rekap, monitoring, dan pengecekan cepat oleh tim admin.</p>
                <a class="btn btn-outline-light" href="{{ route('admin.events.export') }}">Export Event</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-surface p-4 h-100 report-card">
                <div class="report-card-head">
                    <div>
                        <div class="report-card-kicker">Master Data</div>
                        <h2 class="h6 page-title">Data Studio</h2>
                    </div>
                    <span class="badge bg-primary-subtle text-primary">CSV</span>
                </div>
                <p class="text-muted">Daftar studio, ruang, dan panggung lengkap dengan keterangannya untuk dokumentasi venue dan setup acara.</p>
                <a class="btn btn-outline-light" href="{{ route('admin.studios.export') }}">Export Studio</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-surface p-4 h-100 report-card">
                <div class="report-card-head">
                    <div>
                        <div class="report-card-kicker">Operasional</div>
                        <h2 class="h6 page-title">Data Sesi</h2>
                    </div>
                    <span class="badge bg-primary-subtle text-primary">CSV</span>
                </div>
                <p class="text-muted">Semua jadwal sesi beserta harga tiket untuk monitoring penjualan, pengecekan jam tayang, dan validasi kuota.</p>
                <a class="btn btn-outline-light" href="{{ route('admin.jadwals.export') }}">Export Sesi</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-surface p-4 h-100 report-card">
                <div class="report-card-head">
                    <div>
                        <div class="report-card-kicker">Kombinasi Data</div>
                        <h2 class="h6 page-title">Laporan Event + Sesi</h2>
                    </div>
                    <span class="badge bg-primary-subtle text-primary">CSV</span>
                </div>
                <p class="text-muted">Gabungan informasi event dan sesi dalam satu file agar lebih praktis untuk presentasi, rekap owner, atau audit internal.</p>
                <a class="btn btn-outline-light" href="{{ route('admin.reports.event-jadwal') }}">Export Gabungan</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-surface p-4 h-100 report-card">
                <div class="report-card-head">
                    <div>
                        <div class="report-card-kicker">Transaksi</div>
                        <h2 class="h6 page-title">Data Pesanan</h2>
                    </div>
                    <span class="badge bg-primary-subtle text-primary">CSV</span>
                </div>
                <p class="text-muted">Pesanan masuk dari pelanggan, lengkap untuk kebutuhan verifikasi pembayaran, rekonsiliasi, dan laporan operasional.</p>
                <a class="btn btn-outline-light" href="{{ route('admin.pemesanans.export') }}">Export Pesanan</a>
            </div>
        </div>
    </div>
@endsection
