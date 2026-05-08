@extends('admin.layouts.app')

@section('content')
    <style>
        .event-editor-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 1.25rem;
        }
        .event-editor-side {
            display: grid;
            gap: 1rem;
            align-self: start;
        }
        .event-editor-side .card-surface {
            position: sticky;
            top: 96px;
        }
        .event-preview-poster {
            width: 100%;
            aspect-ratio: 16 / 10;
            border-radius: 16px;
            object-fit: cover;
            background: linear-gradient(135deg, #dbeafe, #e2e8f0);
            border: 1px solid rgba(148, 163, 184, 0.22);
        }
        .event-preview-empty {
            width: 100%;
            aspect-ratio: 16 / 10;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.12), rgba(14, 165, 233, 0.1));
            border: 1px dashed rgba(59, 130, 246, 0.28);
            color: var(--adm-accent);
        }
        .event-preview-meta {
            display: grid;
            gap: .75rem;
        }
        .event-preview-item {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            font-size: .92rem;
        }
        .event-preview-item span:first-child {
            color: var(--adm-muted);
        }
        .event-publish-list {
            display: grid;
            gap: .75rem;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .event-publish-list li {
            display: flex;
            gap: .7rem;
            align-items: flex-start;
        }
        .event-publish-icon {
            width: 1.8rem;
            height: 1.8rem;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(59, 130, 246, 0.12);
            color: var(--adm-accent);
            flex-shrink: 0;
        }
        @media (min-width: 1200px) {
            .event-editor-layout {
                grid-template-columns: minmax(0, 1fr) 340px;
            }
        }
        @media (max-width: 1199px) {
            .event-editor-side .card-surface {
                position: static;
            }
        }
    </style>

    <div class="card-surface p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 page-title mb-1">Edit Acara</h1>
                <p class="text-muted mb-0">Perbarui informasi acara atau pertunjukan.</p>
            </div>
            <a class="btn btn-outline-light" href="{{ route('admin.events.index') }}">Kembali</a>
        </div>
    </div>

    <div class="card-surface p-4">
        <form method="post" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="event-editor-layout">
                <div>
                    @include('admin.event._form', ['event' => $event])
                </div>
                <aside class="event-editor-side">
                    <div class="card-surface p-4">
                        <div class="small text-uppercase fw-semibold text-primary mb-2">Preview</div>
                        <div class="fw-semibold mb-3">Ringkasan event saat ini</div>
                        @if ($event->poster_url)
                            <img class="event-preview-poster mb-3" src="{{ $event->poster_url }}" alt="{{ $event->judul }}">
                        @else
                            <div class="event-preview-empty mb-3">
                                <div class="text-center px-3">
                                    <i class="bi bi-image fs-2 d-block mb-2"></i>
                                    <div class="fw-semibold">Belum ada poster</div>
                                    <div class="small text-muted">Tambahkan poster agar halaman event terlihat lebih kuat.</div>
                                </div>
                            </div>
                        @endif
                        <div class="fw-semibold">{{ old('judul', $event->judul) ?: 'Judul event' }}</div>
                        <div class="text-muted small mt-1">{{ old('genre', $event->genre) ?: 'Kategori belum dipilih' }}</div>
                        <div class="event-preview-meta mt-3">
                            <div class="event-preview-item">
                                <span>Durasi</span>
                                <strong>{{ old('durasi', $event->durasi) ? old('durasi', $event->durasi) . ' menit' : '-' }}</strong>
                            </div>
                            <div class="event-preview-item">
                                <span>Usia</span>
                                <strong>{{ old('rating', $event->rating) ?: '-' }}</strong>
                            </div>
                            <div class="event-preview-item">
                                <span>Status</span>
                                <strong>{{ old('is_active', $event->is_active) ? 'Aktif' : 'Draft / belum aktif' }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="card-surface p-4">
                        <div class="small text-uppercase fw-semibold text-primary mb-2">Publikasi</div>
                        <div class="fw-semibold mb-3">Checklist sebelum update</div>
                        <ul class="event-publish-list">
                            <li><span class="event-publish-icon"><i class="bi bi-check2"></i></span><div><strong>Informasi utama tetap rapi</strong><div class="small text-muted">Judul, kategori, dan deskripsi akan muncul di halaman publik.</div></div></li>
                            <li><span class="event-publish-icon"><i class="bi bi-palette"></i></span><div><strong>Tiket sudah sesuai brand</strong><div class="small text-muted">Warna, logo, dan footer tiket bisa disesuaikan di panel utama.</div></div></li>
                            <li><span class="event-publish-icon"><i class="bi bi-calendar2-event"></i></span><div><strong>Jadwal bisa dibuat setelah update</strong><div class="small text-muted">Simpan dulu perubahan event, lalu atur sesi di menu jadwal.</div></div></li>
                        </ul>
                        <div class="d-grid gap-2 mt-4">
                            <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                            <a class="btn btn-outline-light" href="{{ route('admin.events.index') }}">Batal</a>
                        </div>
                    </div>
                </aside>
            </div>
        </form>
    </div>
@endsection
