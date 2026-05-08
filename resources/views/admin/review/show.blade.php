@extends('admin.layouts.app')

@section('title', 'Detail Review')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Detail Review</h2>
            <p class="text-muted mb-0">Review #{{ $review->id }}</p>
        </div>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <!-- Review Details -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Informasi Review</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small">User</label>
                            <p class="mb-0 fw-medium">{{ $review->user?->nama ?? 'Anonymous' }}</p>
                            <small class="text-muted">{{ $review->user?->email ?? '-' }}</small>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Event</label>
                            <p class="mb-0 fw-medium">{{ $review->event?->judul ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Rating</label>
                            <div class="text-warning fs-5">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <i class="bi bi-star-fill"></i>
                                    @else
                                        <i class="bi bi-star"></i>
                                    @endif
                                @endfor
                                <span class="text-dark ms-2">({{ $review->rating }}/5)</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Tanggal Review</label>
                            <p class="mb-0 fw-medium">{{ $review->created_at->format('d F Y, H:i') }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Judul</label>
                        <h5 class="mb-0">{{ $review->title ?? 'Tanpa Judul' }}</h5>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Komentar</label>
                        <div class="p-3 bg-light rounded">
                            <p class="mb-0">{{ $review->comment ?? 'Tidak ada komentar' }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label class="text-muted small">Status</label>
                            <p class="mb-0">
                                @if($review->is_approved)
                                    <span class="badge bg-success">Disetujui</span>
                                @else
                                    <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Featured</label>
                            <p class="mb-0">
                                @if($review->is_featured)
                                    <span class="badge bg-info">Ya</span>
                                @else
                                    <span class="badge bg-secondary">Tidak</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Aksi</h5>
                </div>
                <div class="card-body">
                    @if(!$review->is_approved)
                        <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check-lg me-1"></i> Setujui Review
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.reviews.reject', $review) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label class="form-label">Catatan Penolakan (opsional)</label>
                                <textarea name="moderation_note" class="form-control" rows="3" placeholder="Sampaikan alasan singkat kepada pengguna jika perlu"></textarea>
                            </div>
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="bi bi-x-lg me-1"></i> Tolak Review
                            </button>
                        </form>
                    @endif

                    @if(!$review->is_featured)
                        <form action="{{ route('admin.reviews.feature', $review) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-info w-100 text-white">
                                <i class="bi bi-star me-1"></i> Jadikan Featured
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.reviews.unfeature', $review) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-star-fill me-1"></i> Hapus dari Featured
                            </button>
                        </form>
                    @endif

                    <hr>

                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus review ini? Tindakan ini tidak dapat dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-trash me-1"></i> Hapus Review
                        </button>
                    </form>
                </div>
            </div>

            <!-- Event Info -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Informasi Event</h5>
                </div>
                <div class="card-body">
                    @if($review->event)
                        <div class="text-center mb-3">
                            @if($review->event->poster_url)
                                <img src="{{ $review->event->poster_url }}" alt="{{ $review->event->judul }}" class="img-fluid rounded" style="max-height: 150px;">
                            @else
                                <div class="bg-secondary bg-opacity-10 rounded d-flex align-items-center justify-content-center" style="height: 150px;">
                                    <i class="bi bi-image fs-1 text-secondary"></i>
                                </div>
                            @endif
                        </div>
                        <h6>{{ $review->event->judul }}</h6>
                        <p class="text-muted small mb-1">Genre: {{ $review->event->genre ?? '-' }}</p>
                        <p class="text-muted small mb-1">Rating: {{ $review->event->rating ?? '-' }}</p>
                        <p class="text-muted small">Durasi: {{ $review->event->durasi }} menit</p>
                    @else
                        <p class="text-muted mb-0">Event tidak ditemukan</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
