﻿@extends('user.layouts.app')

@section('content')
    <style>
        .booking-show-head {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 24px;
            background: linear-gradient(180deg, rgba(255,255,255,.94), rgba(255,255,255,.84));
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
            padding: 18px 20px;
        }
        [data-theme="dark"] .booking-show-head {
            background: linear-gradient(180deg, rgba(7,14,28,.94), rgba(11,22,42,.9));
            border-color: rgba(148, 163, 184, 0.12);
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.26);
        }
        .booking-show-card {
            border: 1px solid rgba(148, 163, 184, 0.16);
            background: linear-gradient(180deg, rgba(255,255,255,.94), rgba(255,255,255,.84));
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
            border-radius: 24px;
        }
        [data-theme="dark"] .booking-show-card {
            background: linear-gradient(180deg, rgba(7,14,28,.94), rgba(11,22,42,.9));
            border-color: rgba(148, 163, 184, 0.12);
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.26);
        }
        /* Text muted styling for dark mode */
        .booking-show-head .text-muted,
        .booking-show-card .text-muted {
            color: var(--ct-muted) !important;
        }
        [data-theme="dark"] .booking-show-head .text-muted,
        [data-theme="dark"] .booking-show-card .text-muted {
            color: #94a3b8 !important;
        }
        /* Border styling for dark mode */
        [data-theme="dark"] .booking-show-card hr.border {
            border-color: rgba(148, 163, 184, 0.2) !important;
        }
        /* QR code section */
        .booking-show-card img[alt*="QR"] {
            border: 1px solid #d1d5db;
            background: #fff;
        }
        [data-theme="dark"] .booking-show-card img[alt*="QR"] {
            border-color: rgba(148, 163, 184, 0.3);
            background: #fff;
        }
        .booking-price-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .75rem;
        }
        .booking-price-line + .booking-price-line {
            margin-top: .35rem;
        }
        .booking-price-divider {
            border-top: 1px dashed var(--ct-border);
            margin: .65rem 0;
        }
        [data-theme="dark"] .booking-price-divider {
            border-top-color: rgba(148, 163, 184, 0.25);
        }
        .booking-price-discount {
            color: #16a34a;
            font-weight: 600;
        }
        [data-theme="dark"] .booking-price-discount {
            color: #4ade80;
        }
        .booking-show-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-top: 0.75rem;
        }
        .booking-show-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            border: 1px solid rgba(148, 163, 184, 0.18);
            background: rgba(37, 99, 235, 0.06);
            color: var(--ct-primary);
            border-radius: 999px;
            font-size: 0.73rem;
            padding: 0.24rem 0.65rem;
            text-decoration: none;
        }
        [data-theme="dark"] .booking-show-chip {
            color: #bfdbfe;
            background: rgba(59, 130, 246, 0.2);
            border-color: rgba(96, 165, 250, 0.36);
        }
        .booking-show-card .badge.bg-secondary {
            background: rgba(71, 85, 105, 0.18) !important;
            color: var(--ct-text) !important;
            border: 1px solid rgba(100, 116, 139, 0.32);
        }
        [data-theme="dark"] .booking-show-card .badge.bg-secondary {
            color: #e2e8f0 !important;
            background: rgba(51, 65, 85, 0.6) !important;
            border-color: rgba(148, 163, 184, 0.25);
        }
        .booking-show-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.85rem;
            margin-bottom: 1rem;
        }
        .booking-show-summary-card {
            border-radius: 20px;
            padding: 0.9rem 1rem;
            border: 1px solid rgba(148, 163, 184, 0.16);
            background: color-mix(in srgb, var(--ct-surface-2) 98%, #1d4ed8 2%);
        }
        .booking-show-summary-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--ct-muted);
            font-weight: 700;
        }
        .booking-show-summary-value {
            margin-top: 0.35rem;
            font-size: 1rem;
            font-weight: 800;
            color: var(--ct-text);
        }
        .booking-proof-box {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 20px;
            padding: 0.9rem 1rem;
            background: color-mix(in srgb, var(--ct-surface) 98%, #1d4ed8 2%);
        }
        @media (max-width: 768px) {
            .booking-show-top-action {
                width: 100%;
            }
            .booking-show-chip-row {
                gap: 0.35rem;
            }
            .booking-show-chip {
                width: 100%;
                justify-content: center;
                padding: 0.5rem 0.7rem;
            }
            .booking-show-summary-grid {
                grid-template-columns: 1fr;
            }
            .booking-show-card {
                padding: 1rem !important;
            }
            .booking-seat-badge {
                white-space: normal;
                text-align: left;
            }
            .booking-price-line {
                align-items: flex-start;
                flex-direction: column;
                gap: .2rem;
            }
        }
        @media (max-width: 575.98px) {
            .booking-show-head,
            .booking-show-card {
                border-radius: 14px;
            }
            .booking-show-head {
                padding: 12px 14px;
            }
            .booking-show-summary-card,
            .booking-proof-box {
                padding: 0.8rem 0.9rem;
            }
        }
    </style>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 booking-show-head">
        @php
            $rawStatus = strtolower((string) $pemesanan->status);
            $isWeddingInvitation = (bool) $pemesanan->jadwal?->event?->isWeddingEvent();
            $isPaymentMissed = $rawStatus === 'pending' && (($pemesanan->jadwal?->isPast() ?? false) === true);
            $canOpenTicket = in_array($rawStatus, ['paid', 'booked', 'confirmed'], true);
            $eventEnd = null;
            if ($pemesanan->jadwal?->tanggal && $pemesanan->jadwal?->jam_mulai) {
                $scheduleDate = optional($pemesanan->jadwal->tanggal)->format('Y-m-d');
                $eventEnd = !empty($pemesanan->jadwal?->jam_selesai)
                    ? \Carbon\Carbon::parse($scheduleDate . ' ' . $pemesanan->jadwal->jam_selesai)
                    : \Carbon\Carbon::parse($scheduleDate . ' ' . $pemesanan->jadwal->jam_mulai)
                        ->addMinutes(max(1, (int) ($pemesanan->jadwal?->event?->durasi ?? 0)));
            }
            $canReview = $canOpenTicket && $eventEnd?->isPast() && ($pemesanan->jadwal?->event_id ?? null);
            $userReview = $pemesanan->getRelation('userReview');
            $hasSubmittedProof = !empty($pemesanan->payment_submitted_at);
            $verificationStatus = strtolower((string) ($pemesanan->verification_status ?? 'pending'));
            $displayStatus = ($isPaymentMissed || $rawStatus === 'expired') ? 'payment_missed' : $rawStatus;

            if ($displayStatus === 'pending' && $verificationStatus === 'rejected') {
                $displayStatus = 'verification_rejected';
            } elseif ($displayStatus === 'pending' && $hasSubmittedProof) {
                $displayStatus = 'verification_pending';
            }

            $statusClass = match ($displayStatus) {
                'booked', 'paid', 'confirmed' => 'bg-success',
                'pending' => 'bg-warning text-dark',
                'verification_pending' => 'bg-info',
                'verification_rejected' => 'bg-danger',
                'payment_missed' => 'bg-danger',
                'cancelled', 'failed', 'expired' => 'bg-danger',
                default => 'bg-secondary',
            };

            $statusLabel = match ($displayStatus) {
                'payment_missed' => 'Pembayaran Terlewat',
                'verification_pending' => 'Menunggu Verifikasi',
                'verification_rejected' => 'Bukti Ditolak',
                default => (string) $pemesanan->status,
            };
        @endphp
        <div>
            <h1 class="h4 mb-1 brand-title">Detail Pesanan</h1>
            <div class="text-muted">{{ $isWeddingInvitation ? 'Ringkasan undangan tamu yang sudah dibuat.' : 'Ringkasan tiket yang dipesan.' }}</div>
            <div class="booking-show-chip-row">
                <a class="booking-show-chip" href="{{ route('user.bookings.index') }}"><i class="bi bi-clock-history"></i>Riwayat</a>
                <a class="booking-show-chip" href="{{ route('user.bookings.create') }}"><i class="bi bi-ticket-perforated"></i>{{ $isWeddingInvitation ? 'Buat Undangan Lagi' : 'Pesan Lagi' }}</a>
                <span class="booking-show-chip"><i class="bi bi-hash"></i>ID {{ $pemesanan->id }}</span>
                @if ($isWeddingInvitation)
                    <span class="booking-show-chip"><i class="bi bi-envelope-heart"></i>Undangan Pernikahan</span>
                @endif
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @if ($rawStatus === 'pending' && !$isPaymentMissed)
                <a class="btn btn-warning booking-show-top-action" href="{{ route('user.bookings.pay', $pemesanan) }}">Pilih Pembayaran</a>
            @endif
            @if ($canOpenTicket)
                <a class="btn btn-primary booking-show-top-action" href="{{ route('user.bookings.open', $pemesanan) }}">Buka Tiket</a>
                <a class="btn btn-outline-light booking-show-top-action" href="{{ route('user.bookings.ticket.pdf', $pemesanan) }}">PDF</a>
            @else
                <a
                    class="btn btn-outline-info booking-show-top-action"
                    href="{{ route('user.bookings.create', ['event_id' => $pemesanan->jadwal?->event_id]) }}"
                >Pesan Lagi</a>
            @endif
            @if ($canReview)
                <a class="btn btn-outline-warning booking-show-top-action" href="{{ route('user.bookings.review', $pemesanan) }}">
                    {{ $userReview ? 'Edit Review' : 'Beri Review' }}
                </a>
            @endif
            <a class="btn btn-outline-light booking-show-top-action" href="{{ route('user.bookings.export.single', $pemesanan) }}">Export CSV</a>
            <a class="btn btn-outline-light booking-show-top-action" href="{{ route('user.bookings.index') }}">Kembali</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="glass-card p-4 booking-show-card">
                <h6 class="text-muted">Pemesan</h6>
                <div class="fw-semibold">{{ $pemesanan->nama_pemesan }}</div>
                <div class="text-muted">{{ $pemesanan->no_hp }}</div>
                @if ($isWeddingInvitation)
                    <div class="text-muted mt-2">{{ $pemesanan->guest_email ?: auth()->user()?->email ?: '-' }}</div>
                    <div class="small text-info mt-1">Akses dibuat memakai kata sandi undangan dari penyelenggara.</div>
                @endif

                <hr class="border">

                <h6 class="text-muted">Sesi</h6>
                <div>{{ $pemesanan->jadwal?->event?->judul ?? '-' }}</div>
                <div>{{ $pemesanan->jadwal?->studio?->nama ?? '-' }}</div>
                <div>
                    {{ optional($pemesanan->jadwal?->tanggal)->format('d/m/Y') }}
                    {{ $pemesanan->jadwal?->jam_mulai }}
                    @if ($pemesanan->jadwal?->jam_selesai)
                        - {{ $pemesanan->jadwal?->jam_selesai }}
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="glass-card p-4 booking-show-card">
                @php
                    $voucherDiscount = (int) ($pemesanan->voucher_discount ?? 0);
                    $subtotal = $pemesanan->subtotal_tiket_amount;
                    $serviceFee = $pemesanan->service_fee_amount;
                @endphp
                <div class="booking-show-summary-grid">
                    <div class="booking-show-summary-card">
                        <div class="booking-show-summary-label">Status</div>
                        <div class="booking-show-summary-value">{{ $statusLabel }}</div>
                    </div>
                    <div class="booking-show-summary-card">
                        <div class="booking-show-summary-label">Pembayaran</div>
                        <div class="booking-show-summary-value">{{ $pemesanan->payment_method_label }}</div>
                    </div>
                    <div class="booking-show-summary-card">
                        <div class="booking-show-summary-label">Total Akhir</div>
                        <div class="booking-show-summary-value">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</div>
                    </div>
                </div>
                <h6 class="text-muted">Ringkasan</h6>
                <div>{{ $isWeddingInvitation ? 'Total Undangan' : 'Total Tiket' }}: <strong>{{ $pemesanan->total_tiket }}</strong></div>
                <div class="booking-price-line mt-2">
                    <span>Subtotal Tiket</span>
                    <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                </div>
                <div class="booking-price-line">
                    <span>Diskon Voucher{{ $pemesanan->voucher_code ? ' (' . strtoupper((string) $pemesanan->voucher_code) . ')' : '' }}</span>
                    <span class="booking-price-discount">- Rp {{ number_format($voucherDiscount, 0, ',', '.') }}</span>
                </div>
                <div class="booking-price-line">
                    <span>Biaya Layanan</span>
                    <strong>Rp {{ number_format($serviceFee, 0, ',', '.') }}</strong>
                </div>
                <div class="booking-price-divider"></div>
                <div class="booking-price-line">
                    <span>Total Akhir</span>
                    <strong>Rp {{ number_format($pemesanan->grand_total_amount, 0, ',', '.') }}</strong>
                </div>
                <div class="booking-price-line mt-2">
                    <span>{{ $isWeddingInvitation ? 'Jenis Akses' : 'Metode Pembayaran' }}</span>
                    <strong>{{ $pemesanan->payment_method_label }}</strong>
                </div>
                @if (!empty($pemesanan->payment_reference))
                    <div class="small text-muted mt-1">Ref: {{ $pemesanan->payment_reference }}</div>
                @endif
                <div>
                    Status:
                    <span
                        class="badge {{ $statusClass }}"
                        @if ($displayStatus === 'payment_missed')
                            data-bs-toggle="tooltip"
                            data-bs-title="Waktu pembayaran sudah melewati jadwal sesi."
                            title="Waktu pembayaran sudah melewati jadwal sesi."
                        @endif
                    >{{ $statusLabel }}</span>
                </div>
                @if ($verificationStatus === 'rejected')
                    <div class="alert alert-danger mt-3 mb-0">
                        <div class="fw-semibold mb-1">Bukti pembayaran ditolak</div>
                        <div class="small">{{ $pemesanan->verification_note ?: 'Periksa kembali bukti transfer dan unggah ulang yang lebih jelas.' }}</div>
                    </div>
                @elseif ($displayStatus === 'verification_pending')
                    <div class="alert alert-info mt-3 mb-0 small">
                        Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi admin.
                    </div>
                @endif

                <hr class="border">

                <h6 class="text-muted">{{ $isWeddingInvitation ? 'Status Undangan' : 'Status Pembayaran' }}</h6>
                <div class="booking-proof-box mb-3">
                    @if ($isWeddingInvitation)
                        <div class="fw-semibold text-success mb-1">Undangan aktif dan siap dipakai</div>
                        <div class="small text-muted">Tamu tidak perlu melakukan pembayaran. Saat check-in, petugas cukup memvalidasi QR undangan yang dibuat dengan password resmi penyelenggara.</div>
                    @elseif ($verificationStatus === 'rejected')
                        <div class="fw-semibold text-danger mb-1">Perlu unggah ulang bukti pembayaran</div>
                        <div class="small text-muted">{{ $pemesanan->verification_note ?: 'Periksa kembali bukti transfer lalu unggah ulang yang lebih jelas.' }}</div>
                    @elseif ($displayStatus === 'verification_pending')
                        <div class="fw-semibold text-info mb-1">Bukti pembayaran sedang diverifikasi</div>
                        <div class="small text-muted">Admin sedang memeriksa pembayaran kamu. Tidak perlu kirim ulang sebelum ada notifikasi.</div>
                    @elseif ($canOpenTicket)
                        <div class="fw-semibold text-success mb-1">Pembayaran sudah aman</div>
                        <div class="small text-muted">Tiket siap dipakai untuk check-in dan bisa dibuka kapan saja.</div>
                    @else
                        <div class="fw-semibold mb-1">Pembayaran belum selesai</div>
                        <div class="small text-muted">Selesaikan pembayaran sebelum jadwal sesi dimulai agar tiket tetap aktif.</div>
                    @endif
                </div>

                <hr class="border">

                <h6 class="text-muted">{{ $isWeddingInvitation ? 'Jenis Akses' : 'Kelas Tiket' }}</h6>
                <div class="d-flex flex-wrap gap-2">
                    @php
                        $seatCounts = $pemesanan->detailPemesanans
                            ->map(function ($detail) {
                                $kelas = $detail->kelas ?? 'Regular';
                                return $kelas;
                            })
                            ->countBy();
                    @endphp
                    @foreach ($seatCounts as $seatLabel => $count)
                        <span class="badge bg-secondary booking-seat-badge">
                            {{ $seatLabel }}{{ $count > 1 ? ' x' . $count : '' }}
                        </span>
                    @endforeach
                </div>

                @if ($canReview)
                    <hr class="border">
                    <h6 class="text-muted">Review Event</h6>
                    @if ($userReview)
                        <div class="mb-2">
                            <span class="badge {{ $userReview->is_approved ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $userReview->is_approved ? 'Sudah Direview' : 'Review Menunggu Persetujuan' }}
                            </span>
                        </div>
                        <div class="small mb-2">
                            Rating:
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= (int) $userReview->rating ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                            @endfor
                        </div>
                        @if ($userReview->comment)
                            <div class="small text-muted mb-2">{{ $userReview->comment }}</div>
                        @endif
                    @else
                        <div class="small text-muted mb-2">Event sudah selesai. Kamu bisa memberi rating dan review untuk membantu pengunjung lain.</div>
                    @endif
                    <a class="btn btn-sm btn-outline-warning" href="{{ route('user.bookings.review', $pemesanan) }}">
                        {{ $userReview ? 'Ubah Review' : 'Tulis Review' }}
                    </a>
                @endif

                <hr class="border">

                @php
                    $ticketCode = 'EVX-' . strtoupper(substr(sha1((string) $pemesanan->id . '|' . (string) $pemesanan->created_at), 0, 10));
                    $verifyUrl = route('user.bookings.ticket', $pemesanan);
                    $qrPayload = implode('|', [
                        'eventix-ticket',
                        'booking:' . $pemesanan->id,
                        'code:' . $ticketCode,
                        'verify:' . $verifyUrl,
                    ]);
                    $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' . urlencode($qrPayload);
                @endphp
                <h6 class="text-muted mb-2">QR Ticket</h6>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <img src="{{ $qrUrl }}" alt="QR Ticket {{ $ticketCode }}" style="width:120px;height:120px;border:1px solid #d1d5db;border-radius:10px;padding:4px;background:#fff;">
                    <div>
                        <div class="fw-semibold">{{ $ticketCode }}</div>
                        <div class="text-muted small">Scan QR saat check-in.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof bootstrap === 'undefined' || !bootstrap.Tooltip) return;
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
                bootstrap.Tooltip.getOrCreateInstance(el);
            });
        });
    </script>
@endsection
