@extends('user.layouts.app')

@section('content')
    <style>
        .review-shell,
        .review-card {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 24px;
            background: linear-gradient(180deg, rgba(255,255,255,.94), rgba(255,255,255,.84));
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
        }
        [data-theme="dark"] .review-shell,
        [data-theme="dark"] .review-card {
            background: linear-gradient(180deg, rgba(7,14,28,.94), rgba(11,22,42,.9));
            border-color: rgba(148, 163, 184, 0.12);
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.26);
        }
        .review-shell {
            padding: 18px 20px;
        }
        .review-stars {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .review-star-option {
            position: relative;
        }
        .review-star-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .review-star-label {
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 18px;
            background: rgba(37, 99, 235, 0.06);
            color: var(--ct-text);
            padding: 0.75rem 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            cursor: pointer;
            transition: all 0.2s ease;
            min-width: 76px;
            justify-content: center;
            font-weight: 700;
        }
        .review-star-label i {
            color: #f59e0b;
        }
        .review-star-option input:checked + .review-star-label,
        .review-star-label:hover {
            background: rgba(59, 130, 246, 0.16);
            border-color: rgba(59, 130, 246, 0.42);
            transform: translateY(-1px);
        }
        .review-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.28rem 0.7rem;
            border-radius: 999px;
            background: rgba(37, 99, 235, 0.06);
            color: var(--ct-primary);
            border: 1px solid rgba(148, 163, 184, 0.18);
            font-size: 0.78rem;
            font-weight: 600;
        }
        @media (max-width: 768px) {
            .review-shell,
            .review-card {
                border-radius: 14px;
            }
            .review-shell,
            .glass-card.p-4.review-card {
                padding: 1rem !important;
            }
            .review-shell .btn,
            .review-card .btn {
                width: 100%;
            }
            .review-stars {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .review-star-label {
                width: 100%;
            }
        }
    </style>

    <div class="review-shell mb-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h1 class="h4 mb-1 brand-title">Beri Review Event</h1>
                <div class="text-muted">Bagikan pengalamanmu setelah menghadiri event.</div>
            </div>
            <a class="btn btn-outline-light" href="{{ route('user.bookings.show', $pemesanan) }}">Kembali ke Detail</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="glass-card p-4 review-card h-100">
                <div class="review-chip mb-3">
                    <i class="bi bi-ticket-perforated"></i>
                    Booking #{{ $pemesanan->id }}
                </div>
                <h5 class="mb-1">{{ $pemesanan->jadwal?->event?->judul ?? '-' }}</h5>
                <div class="text-muted mb-3">{{ $pemesanan->jadwal?->studio?->nama ?? '-' }}</div>
                <div class="small text-muted">
                    {{ optional($pemesanan->jadwal?->tanggal)->format('d/m/Y') }}
                    {{ $pemesanan->jadwal?->jam_mulai ?? '-' }}
                    @if ($pemesanan->jadwal?->jam_selesai)
                        - {{ $pemesanan->jadwal->jam_selesai }}
                    @endif
                </div>
                @if ($review)
                    <div class="mt-3 small">
                        <span class="badge {{ $review->is_approved ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $review->is_approved ? 'Review Disetujui' : 'Menunggu Persetujuan' }}
                        </span>
                    </div>
                @endif
            </div>
        </div>
        <div class="col-lg-7">
            <div class="glass-card p-4 review-card">
                <form method="post" action="{{ route('user.bookings.review.submit', $pemesanan) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Rating</label>
                        <div class="review-stars">
                            @for ($i = 1; $i <= 5; $i++)
                                <div class="review-star-option">
                                    <input
                                        type="radio"
                                        id="rating_{{ $i }}"
                                        name="rating"
                                        value="{{ $i }}"
                                        {{ (int) old('rating', $review->rating ?? 0) === $i ? 'checked' : '' }}
                                    >
                                    <label class="review-star-label" for="rating_{{ $i }}">
                                        <i class="bi bi-star-fill"></i>{{ $i }}
                                    </label>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="comment">Komentar</label>
                        <textarea
                            class="form-control"
                            id="comment"
                            name="comment"
                            rows="6"
                            placeholder="Ceritakan pengalamanmu di event ini."
                        >{{ old('comment', $review->comment ?? '') }}</textarea>
                        <div class="form-text">Review akan ditinjau admin sebelum tampil.</div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-send"></i>{{ $review ? 'Perbarui Review' : 'Kirim Review' }}
                        </button>
                        <a class="btn btn-outline-light" href="{{ route('user.bookings.show', $pemesanan) }}">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
