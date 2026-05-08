@extends('user.layouts.app')

@section('content')
    <style>
        .booking-history-head,
        .booking-history-wrap {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 24px;
            background: linear-gradient(180deg, rgba(255,255,255,.94), rgba(255,255,255,.84));
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
        }
        [data-theme="dark"] .booking-history-head,
        [data-theme="dark"] .booking-history-wrap {
            background: linear-gradient(180deg, rgba(7,14,28,.94), rgba(11,22,42,.9));
            border-color: rgba(148, 163, 184, 0.12);
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.26);
        }
        .booking-history-head {
            padding: 24px;
            margin-bottom: 14px;
            background:
                radial-gradient(circle at top right, rgba(59, 130, 246, 0.08), transparent 34%),
                linear-gradient(150deg, color-mix(in srgb, var(--ct-surface) 98%, #1d4ed8 2%), var(--ct-surface));
        }
        .booking-history-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-bottom: 0.55rem;
            border-radius: 999px;
            padding: 0.4rem 0.78rem;
            background: rgba(59, 130, 246, 0.12);
            border: 1px solid rgba(96, 165, 250, 0.28);
            color: var(--ct-primary);
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 700;
        }
        .booking-history-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-top: 0.75rem;
        }
        .booking-history-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.85rem;
            margin-top: 1rem;
        }
        .booking-history-summary-card {
            border-radius: 20px;
            padding: 0.9rem 1rem;
            border: 1px solid rgba(148, 163, 184, 0.16);
            background: color-mix(in srgb, var(--ct-surface-2) 98%, #1d4ed8 2%);
        }
        .booking-history-summary-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--ct-muted);
            font-weight: 700;
        }
        .booking-history-summary-value {
            margin-top: 0.35rem;
            font-size: 1.02rem;
            font-weight: 800;
            color: var(--ct-text);
        }
        .booking-history-chip {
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
        [data-theme="dark"] .booking-history-chip {
            color: #bfdbfe;
            background: rgba(59, 130, 246, 0.2);
            border-color: rgba(96, 165, 250, 0.36);
        }
        .booking-history-wrap .badge.bg-secondary {
            background: rgba(71, 85, 105, 0.18) !important;
            color: var(--ct-text) !important;
            border: 1px solid rgba(100, 116, 139, 0.32);
        }
        [data-theme="dark"] .booking-history-wrap .badge.bg-secondary {
            color: #e2e8f0 !important;
            background: rgba(51, 65, 85, 0.6) !important;
            border-color: rgba(148, 163, 184, 0.25);
        }
        .booking-history-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
            justify-content: space-between;
            padding: 1.15rem 1.2rem;
            border-bottom: 1px solid var(--ct-border);
            background: color-mix(in srgb, var(--ct-surface) 98%, #1d4ed8 2%);
        }
        .booking-history-toolbar-copy {
            color: var(--ct-muted);
            font-size: 0.88rem;
        }
        .booking-history-wrap thead th {
            background: var(--ct-surface-2);
            border-bottom-color: var(--ct-border);
            color: var(--ct-text);
        }
        [data-theme="dark"] .booking-history-wrap thead th {
            background: rgba(30, 41, 59, 0.8);
            color: #e2e8f0;
            border-bottom-color: rgba(148, 163, 184, 0.2);
        }
        .booking-history-wrap .table td {
            border-color: var(--ct-border);
            color: var(--ct-text);
        }
        [data-theme="dark"] .booking-history-wrap .table td {
            color: #e2e8f0;
            border-color: rgba(148, 163, 184, 0.15);
        }
        /* Text muted styling */
        .booking-history-head .text-muted,
        .booking-history-wrap .text-muted {
            color: var(--ct-muted) !important;
        }
        [data-theme="dark"] .booking-history-head .text-muted,
        [data-theme="dark"] .booking-history-wrap .text-muted {
            color: #94a3b8 !important;
        }
        /* Empty state */
        .booking-history-wrap .text-center.text-muted {
            color: var(--ct-muted) !important;
        }
        [data-theme="dark"] .booking-history-wrap .text-center.text-muted {
            color: #94a3b8 !important;
        }
        /* Table hover effect */
        .booking-history-wrap tbody tr:hover {
            background: rgba(59, 130, 246, 0.06);
        }
        [data-theme="dark"] .booking-history-wrap tbody tr:hover {
            background: rgba(59, 130, 246, 0.12);
        }
        .booking-history-wrap tbody tr.booking-row-missed td {
            background: rgba(239, 68, 68, 0.08);
        }
        [data-theme="dark"] .booking-history-wrap tbody tr.booking-row-missed td {
            background: rgba(239, 68, 68, 0.12);
        }
        .booking-history-wrap tbody tr.booking-row-missed:hover td {
            background: rgba(239, 68, 68, 0.14);
        }
        [data-theme="dark"] .booking-history-wrap tbody tr.booking-row-missed:hover td {
            background: rgba(239, 68, 68, 0.18);
        }
        @media (max-width: 768px) {
            .booking-history-head,
            .booking-history-wrap {
                border-radius: 16px;
            }
            .booking-history-head {
                padding: 16px;
            }
            .booking-history-summary {
                grid-template-columns: 1fr;
            }
            .booking-history-toolbar {
                align-items: flex-start;
                padding: 0.9rem 1rem;
            }
            .booking-history-actions {
                width: 100%;
                flex-direction: column;
            }
            .booking-history-actions form,
            .booking-history-actions form .form-select,
            .booking-history-actions form .btn {
                width: 100%;
            }
            .booking-history-actions form {
                flex-direction: column;
            }
            .booking-history-actions .btn {
                width: 100%;
            }
            .booking-history-table {
                min-width: 760px;
            }
        }
    </style>

    @php
        $totalBookings = $pemesanans->total();
        $currentStatusFilter = $statusFilter ?? 'all';
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 booking-history-head">
        <div>
            <div class="booking-history-kicker">
                <i class="bi bi-clock-history"></i>
                Booking Timeline
            </div>
            <h1 class="h4 mb-1 brand-title">Riwayat Pesanan</h1>
            <div class="text-muted">Daftar Pesanan kamu.</div>
            <div class="booking-history-chip-row">
                <a class="booking-history-chip" href="{{ route('public.showtimes') }}"><i class="bi bi-compass"></i>Jelajah Event</a>
                <a class="booking-history-chip" href="{{ route('user.vouchers.index') }}"><i class="bi bi-ticket-perforated"></i>Voucher</a>
                <span class="booking-history-chip"><i class="bi bi-clock-history"></i>{{ number_format($pemesanans->total()) }} riwayat</span>
            </div>
            <div class="booking-history-summary">
                <div class="booking-history-summary-card">
                    <div class="booking-history-summary-label">Total Riwayat</div>
                    <div class="booking-history-summary-value">{{ number_format($totalBookings) }} pesanan</div>
                </div>
                <div class="booking-history-summary-card">
                    <div class="booking-history-summary-label">Filter Aktif</div>
                    <div class="booking-history-summary-value">{{ $currentStatusFilter === 'all' ? 'Semua status' : ucfirst(str_replace('_', ' ', $currentStatusFilter)) }}</div>
                </div>
                <div class="booking-history-summary-card">
                    <div class="booking-history-summary-label">Aksi Cepat</div>
                    <div class="booking-history-summary-value">Buka tiket atau ekspor data</div>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 booking-history-actions">
            <form method="get" action="{{ route('user.bookings.index') }}" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm" style="min-width: 200px;">
                    <option value="all" {{ ($statusFilter ?? 'all') === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="paid" {{ ($statusFilter ?? '') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ ($statusFilter ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="cancelled" {{ ($statusFilter ?? '') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="payment_missed" {{ ($statusFilter ?? '') === 'payment_missed' ? 'selected' : '' }}>Pembayaran Terlewat</option>
                </select>
                <button class="btn btn-outline-light" type="submit">Filter</button>
            </form>
            <a class="btn btn-outline-light" href="{{ route('user.bookings.export', ['status' => $statusFilter ?? 'all']) }}">Export CSV</a>
            <a class="btn btn-primary" href="{{ route('user.bookings.create') }}">Pesan Tiket</a>
        </div>
    </div>

    <div class="booking-history-wrap p-0">
        <div class="booking-history-toolbar">
            <div class="booking-history-toolbar-copy">
                Pantau status pembayaran, buka e-ticket, atau lanjut review setelah event selesai.
            </div>
            <div class="booking-history-chip-row mt-0">
                <span class="booking-history-chip"><i class="bi bi-shield-check"></i>Status realtime</span>
                <span class="booking-history-chip"><i class="bi bi-file-earmark-arrow-down"></i>Export siap pakai</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table mb-0 align-middle booking-history-table">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Event</th>
                    <th>Sesi</th>
                    <th>Kelas</th>
                    <th>Pembayaran</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($pemesanans as $pemesanan)
                    @php
                        $rawStatus = strtolower((string) $pemesanan->status);
                        $canOpenTicket = in_array($rawStatus, ['paid', 'booked', 'confirmed'], true);
                        $isPaymentMissed = $rawStatus === 'pending' && (($pemesanan->jadwal?->isPast() ?? false) === true);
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
                        $displayStatus = ($isPaymentMissed || $rawStatus === 'expired')
                            ? 'payment_missed'
                            : (($rawStatus === 'pending' && $verificationStatus === 'rejected')
                                ? 'verification_rejected'
                                : (($rawStatus === 'pending' && $hasSubmittedProof) ? 'verification_pending' : $rawStatus));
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
                    <tr class="{{ $displayStatus === 'payment_missed' ? 'booking-row-missed' : '' }}">
                        <td>{{ $pemesanan->id }}</td>
                        <td>{{ $pemesanan->jadwal?->event?->judul ?? '-' }}</td>
                        <td>{{ optional($pemesanan->jadwal?->tanggal)->format('d/m/Y') }} {{ $pemesanan->jadwal?->jam_mulai }}</td>
                        <td>
                            @php
                                $seatCounts = $pemesanan->detailPemesanans
                                    ->map(fn ($detail) => $detail->kelas ?? 'Regular')
                                    ->countBy();
                            @endphp
                            @foreach ($seatCounts as $seatLabel => $count)
                                <span class="badge bg-secondary">
                                    {{ $seatLabel }}{{ $count > 1 ? ' x' . $count : '' }}
                                </span>
                            @endforeach
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $pemesanan->payment_method_label }}</div>
                            @if (!empty($pemesanan->payment_reference))
                                <div class="small text-muted">Ref: {{ $pemesanan->payment_reference }}</div>
                            @endif
                        </td>
                        <td>
                            @php
                                $voucherDiscount = (int) ($pemesanan->voucher_discount ?? 0);
                                $subtotal = $pemesanan->subtotal_tiket_amount;
                            @endphp
                            <div class="fw-semibold">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</div>
                            @if ($voucherDiscount > 0)
                                <div class="small text-muted">
                                    Subtotal tiket: Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </div>
                                <div class="small text-success">
                                    Voucher{{ $pemesanan->voucher_code ? ' ' . strtoupper((string) $pemesanan->voucher_code) : '' }}:
                                    -Rp {{ number_format($voucherDiscount, 0, ',', '.') }}
                                </div>
                            @endif
                            @if ($pemesanan->service_fee_amount > 0)
                                <div class="small text-muted">
                                    Biaya layanan: Rp {{ number_format($pemesanan->service_fee_amount, 0, ',', '.') }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <span
                                class="badge {{ $statusClass }}"
                                @if ($displayStatus === 'payment_missed')
                                    data-bs-toggle="tooltip"
                                    data-bs-title="Waktu pembayaran sudah melewati jadwal sesi."
                                    title="Waktu pembayaran sudah melewati jadwal sesi."
                                @endif
                            >{{ $statusLabel }}</span>
                            @if ($verificationStatus === 'rejected' && !empty($pemesanan->verification_note))
                                <div class="small text-danger mt-1">{{ $pemesanan->verification_note }}</div>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2 flex-wrap">
                                @if (strtolower((string) $pemesanan->status) === 'pending' && !$isPaymentMissed)
                                    @if ($verificationStatus === 'rejected')
                                        <a class="btn btn-sm btn-warning" href="{{ route('user.bookings.pay', $pemesanan) }}">Unggah Ulang</a>
                                    @elseif (!empty($pemesanan->payment_submitted_at))
                                        <span class="btn btn-sm btn-outline-info disabled">Menunggu Verifikasi</span>
                                    @else
                                        <a class="btn btn-sm btn-warning" href="{{ route('user.bookings.pay', $pemesanan) }}">Kirim Bukti</a>
                                    @endif
                                @endif
                                @if ($canOpenTicket)
                                    <a class="btn btn-sm btn-primary" href="{{ route('user.bookings.open', $pemesanan) }}">Buka Tiket</a>
                                    <a class="btn btn-sm btn-outline-light" href="{{ route('user.bookings.ticket.pdf', $pemesanan) }}">PDF</a>
                                @else
                                    <a
                                        class="btn btn-sm btn-outline-info"
                                        href="{{ route('user.bookings.create', ['event_id' => $pemesanan->jadwal?->event_id]) }}"
                                    >Pesan Lagi</a>
                                @endif
                                @if ($canReview)
                                    <a class="btn btn-sm btn-outline-warning" href="{{ route('user.bookings.review', $pemesanan) }}">
                                        {{ $userReview ? 'Edit Review' : 'Beri Review' }}
                                    </a>
                                @endif
                                <a class="btn btn-sm btn-outline-light" href="{{ route('user.bookings.export.single', $pemesanan) }}">CSV</a>
                                <a class="btn btn-sm btn-outline-light" href="{{ route('user.bookings.show', $pemesanan) }}">Detail</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada Pesanan.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $pemesanans->links() }}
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
