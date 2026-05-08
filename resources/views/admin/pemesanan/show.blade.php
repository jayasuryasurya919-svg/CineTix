@extends('admin.layouts.app')

@section('content')
    <style>
        .admin-booking-head,
        .admin-booking-card {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 24px;
            background: linear-gradient(180deg, rgba(255,255,255,.94), rgba(255,255,255,.84));
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
        }
        .admin-booking-head {
            padding: 1.15rem 1.2rem;
        }
        .admin-booking-card {
            padding: 1.4rem;
        }
        .admin-booking-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-top: 0.75rem;
        }
        .admin-booking-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            border: 1px solid rgba(148, 163, 184, 0.18);
            background: rgba(37, 99, 235, 0.06);
            color: var(--adm-primary);
            border-radius: 999px;
            font-size: 0.73rem;
            padding: 0.24rem 0.65rem;
        }
        .admin-booking-price-line {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            align-items: center;
        }
        .admin-booking-price-line + .admin-booking-price-line {
            margin-top: 0.45rem;
        }
        .admin-booking-divider {
            border-top: 1px dashed var(--adm-border);
            margin: 0.8rem 0;
        }
        .admin-proof-preview {
            width: 180px;
            height: auto;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            padding: 4px;
            background: #fff;
        }
        .admin-verify-box {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 18px;
            padding: 1rem;
            background: rgba(59, 130, 246, 0.04);
        }
        .admin-seat-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
        }
        .admin-seat-badge {
            border-radius: 999px;
            padding: 0.32rem 0.72rem;
            background: rgba(100, 116, 139, 0.14);
            color: var(--adm-text);
            border: 1px solid rgba(100, 116, 139, 0.22);
            font-size: 0.78rem;
            font-weight: 600;
        }
        .admin-ticket-box {
            border-radius: 16px;
            border: 1px solid rgba(59, 130, 246, 0.18);
            background:
                radial-gradient(circle at top right, rgba(59, 130, 246, 0.08), transparent 35%),
                linear-gradient(160deg, color-mix(in srgb, var(--adm-surface) 97%, #1d4ed8 3%), var(--adm-surface));
            padding: 1rem;
        }
        .admin-ticket-code {
            font-size: 1rem;
            font-weight: 800;
            color: var(--adm-text);
            letter-spacing: 0.04em;
        }
        [data-theme="dark"] .admin-booking-head,
        [data-theme="dark"] .admin-booking-card,
        [data-theme="dark"] .admin-ticket-box {
            background: linear-gradient(180deg, rgba(7,14,28,.94), rgba(11,22,42,.9));
            border-color: rgba(148, 163, 184, 0.12);
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.26);
        }
        @media (max-width: 768px) {
            .admin-booking-back,
            .admin-verify-actions .btn {
                width: 100%;
            }
            .admin-booking-head,
            .admin-booking-card,
            .admin-ticket-box,
            .admin-verify-box {
                border-radius: 14px;
            }
            .admin-booking-card {
                padding: 1rem;
            }
            .admin-verify-actions {
                flex-direction: column;
            }
            .admin-booking-price-line {
                align-items: flex-start;
                flex-direction: column;
                gap: 0.2rem;
            }
            .admin-proof-preview {
                width: 100%;
                max-width: 240px;
            }
        }
    </style>

    @php
        $rawStatus = strtolower((string) $pemesanan->status);
        $verificationStatus = strtolower((string) ($pemesanan->verification_status ?? 'pending'));
        $statusClass = match ($rawStatus) {
            'paid', 'booked', 'confirmed' => 'bg-success',
            'pending' => 'bg-warning text-dark',
            'failed', 'expired', 'cancelled' => 'bg-danger',
            default => 'bg-secondary',
        };
        $voucherDiscount = (int) ($pemesanan->voucher_discount ?? 0);
        $subtotal = $pemesanan->subtotal_tiket_amount;
        $serviceFee = $pemesanan->service_fee_amount;
        $platformFee = $pemesanan->platform_fee_amount;
        $vendorPayout = $pemesanan->vendor_payout_amount;
        $vendorSettlementStatus = strtolower((string) ($pemesanan->vendor_settlement_status ?? 'pending'));
        $proofUrl = $pemesanan->payment_proof_url;
        $proofExt = strtolower(pathinfo((string) $pemesanan->payment_proof_path, PATHINFO_EXTENSION));
        $isImageProof = in_array($proofExt, ['jpg', 'jpeg', 'png', 'webp'], true);
        $seatCounts = $pemesanan->detailPemesanans
            ->map(fn ($detail) => $detail->kelas ?? 'Regular')
            ->countBy();
        $ticketCode = 'EVX-' . strtoupper(substr(sha1((string) $pemesanan->id . '|' . (string) $pemesanan->created_at), 0, 10));
        $verifyUrl = route('admin.pemesanans.show', $pemesanan);
        $qrPayload = implode('|', [
            'eventix-ticket',
            'booking:' . $pemesanan->id,
            'code:' . $ticketCode,
            'verify:' . $verifyUrl,
        ]);
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' . urlencode($qrPayload);
    @endphp

    <div class="admin-booking-head mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 page-title mb-1">Detail Pesanan</h1>
                <p class="text-muted mb-0">Lihat data pemesan, bukti pembayaran, dan status verifikasi dalam satu layar.</p>
                <div class="admin-booking-chip-row">
                    <span class="admin-booking-chip"><i class="bi bi-hash"></i>ID {{ $pemesanan->id }}</span>
                    <span class="admin-booking-chip"><i class="bi bi-wallet2"></i>{{ $pemesanan->payment_method_label }}</span>
                    <span class="admin-booking-chip"><i class="bi bi-person"></i>{{ $pemesanan->nama_pemesan }}</span>
                </div>
            </div>
            <a class="btn btn-outline-light admin-booking-back" href="{{ route('admin.pemesanans.index') }}">Kembali</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="admin-booking-card h-100">
                <h6 class="text-muted">Pemesan</h6>
                <div class="fw-semibold">{{ $pemesanan->nama_pemesan }}</div>
                <div class="text-muted">{{ $pemesanan->no_hp }}</div>

                <div class="admin-booking-divider"></div>

                <h6 class="text-muted">Sesi Event</h6>
                <div class="fw-semibold">{{ $pemesanan->jadwal?->event?->judul ?? '-' }}</div>
                <div>{{ $pemesanan->jadwal?->studio?->nama ?? '-' }}</div>
                <div class="text-muted small">
                    {{ optional($pemesanan->jadwal?->tanggal)->format('d/m/Y') }}
                    {{ $pemesanan->jadwal?->jam_mulai }}
                    @if ($pemesanan->jadwal?->jam_selesai)
                        - {{ $pemesanan->jadwal?->jam_selesai }}
                    @endif
                </div>

                <div class="admin-booking-divider"></div>

                <h6 class="text-muted">Kelas Tiket</h6>
                <div class="admin-seat-badges">
                    @foreach ($seatCounts as $seatLabel => $count)
                        <span class="admin-seat-badge">{{ $seatLabel }}{{ $count > 1 ? ' x' . $count : '' }}</span>
                    @endforeach
                </div>

                <div class="admin-booking-divider"></div>

                <h6 class="text-muted">QR Ticket</h6>
                <div class="admin-ticket-box d-flex flex-wrap align-items-center gap-3">
                    <img src="{{ $qrUrl }}" alt="QR Ticket {{ $ticketCode }}" style="width:120px;height:120px;border:1px solid #d1d5db;border-radius:10px;padding:4px;background:#fff;">
                    <div>
                        <div class="admin-ticket-code">{{ $ticketCode }}</div>
                        <div class="text-muted small">Scan QR saat validasi di venue.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="admin-booking-card">
                <h6 class="text-muted">Ringkasan Pembayaran</h6>
                <div class="admin-booking-price-line">
                    <span>Total Tiket</span>
                    <strong>{{ $pemesanan->total_tiket }}</strong>
                </div>
                <div class="admin-booking-price-line">
                    <span>Subtotal Tiket</span>
                    <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                </div>
                <div class="admin-booking-price-line">
                    <span>Diskon Voucher{{ $pemesanan->voucher_code ? ' (' . strtoupper((string) $pemesanan->voucher_code) . ')' : '' }}</span>
                    <span class="text-success fw-semibold">- Rp {{ number_format($voucherDiscount, 0, ',', '.') }}</span>
                </div>
                <div class="admin-booking-price-line">
                    <span>Biaya Layanan User</span>
                    <strong>Rp {{ number_format($serviceFee, 0, ',', '.') }}</strong>
                </div>
                <div class="admin-booking-price-line">
                    <span>Komisi Platform</span>
                    <strong>Rp {{ number_format($platformFee, 0, ',', '.') }}</strong>
                </div>
                <div class="admin-booking-price-line">
                    <span>Payout Vendor</span>
                    <strong>Rp {{ number_format($vendorPayout, 0, ',', '.') }}</strong>
                </div>
                <div class="admin-booking-divider"></div>
                <div class="admin-booking-price-line">
                    <span>Total Akhir</span>
                    <strong>Rp {{ number_format($pemesanan->grand_total_amount, 0, ',', '.') }}</strong>
                </div>
                <div class="admin-booking-price-line">
                    <span>Status</span>
                    <span class="badge {{ $statusClass }}">{{ strtoupper((string) $pemesanan->status) }}</span>
                </div>
                <div class="admin-booking-price-line">
                    <span>Verifikasi</span>
                    @if ($verificationStatus === 'approved')
                        <span class="badge bg-success">APPROVED</span>
                    @elseif ($verificationStatus === 'rejected')
                        <span class="badge bg-danger">REJECTED</span>
                    @else
                        <span class="badge bg-warning text-dark">PENDING</span>
                    @endif
                </div>
                <div class="admin-booking-price-line">
                    <span>Status Penyaluran Vendor</span>
                    <span class="badge {{ $pemesanan->vendor_settlement_status_badge_class }}">{{ $pemesanan->vendor_settlement_status_label }}</span>
                </div>
                @if (!empty($pemesanan->payment_reference))
                    <div class="text-muted small mt-2">Ref: {{ $pemesanan->payment_reference }}</div>
                @endif
                @if (!empty($pemesanan->vendor_settlement_reference))
                    <div class="text-muted small mt-1">Ref vendor: {{ $pemesanan->vendor_settlement_reference }}</div>
                @endif
                @if ($pemesanan->vendor_settlement_processed_at)
                    <div class="text-muted small mt-1">Diproses: {{ optional($pemesanan->vendor_settlement_processed_at)->format('d/m/Y H:i') }}</div>
                @endif

                @if ($verificationStatus === 'rejected' && !empty($pemesanan->verification_note))
                    <div class="alert alert-danger mt-3 mb-0 small">
                        <strong>Catatan penolakan:</strong> {{ $pemesanan->verification_note }}
                    </div>
                @endif
                @if (!empty($pemesanan->vendor_settlement_note))
                    <div class="alert alert-secondary mt-3 mb-0 small">
                        <strong>Catatan penyaluran vendor:</strong> {{ $pemesanan->vendor_settlement_note }}
                    </div>
                @endif

                <div class="admin-booking-divider"></div>

                <h6 class="text-muted">Bukti Pembayaran</h6>
                @if (!empty($pemesanan->payment_proof_path))
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        @if ($isImageProof)
                            <a href="{{ $proofUrl }}" target="_blank" rel="noopener">
                                <img src="{{ $proofUrl }}" alt="Bukti Pembayaran #{{ $pemesanan->id }}" class="admin-proof-preview">
                            </a>
                        @else
                            <a class="btn btn-sm btn-outline-light" href="{{ $proofUrl }}" target="_blank" rel="noopener">
                                <i class="bi bi-file-earmark-pdf me-1"></i>Lihat Bukti (PDF)
                            </a>
                        @endif
                        <div class="text-muted small">
                            @if ($pemesanan->payment_submitted_at)
                                <div>Dikirim: {{ optional($pemesanan->payment_submitted_at)->format('d/m/Y H:i') }}</div>
                            @endif
                            @if ($pemesanan->verified_at)
                                <div>Terverifikasi: {{ optional($pemesanan->verified_at)->format('d/m/Y H:i') }}</div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="text-muted small">Belum ada bukti pembayaran.</div>
                @endif

                @if ($rawStatus === 'pending' && !empty($pemesanan->payment_proof_path))
                    <div class="admin-booking-divider"></div>
                    <div class="admin-verify-box">
                        <h6 class="text-muted mb-3">Aksi Verifikasi</h6>
                        <div class="d-flex flex-wrap gap-2 admin-verify-actions">
                            <form method="post" action="{{ route('admin.pemesanans.verify.approve', $pemesanan) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-success" type="submit">
                                    <i class="bi bi-check2-circle me-1"></i>Approve
                                </button>
                            </form>
                            <form method="post" action="{{ route('admin.pemesanans.verify.reject', $pemesanan) }}" class="d-flex flex-wrap gap-2 flex-grow-1">
                                @csrf
                                @method('PATCH')
                                <input class="form-control" name="verification_note" placeholder="Catatan penolakan (opsional)">
                                <button class="btn btn-danger" type="submit">
                                    <i class="bi bi-x-octagon me-1"></i>Reject
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                @if ($rawStatus === 'paid')
                    <div class="admin-booking-divider"></div>
                    <div class="admin-verify-box">
                        <h6 class="text-muted mb-3">Penyaluran Vendor</h6>
                        @if ($vendorPayout <= 0)
                            <div class="text-muted small">Pesanan ini tidak memiliki nilai penyaluran vendor.</div>
                        @else
                            <form method="post" action="{{ route('admin.pemesanans.vendor-settlement.update', $pemesanan) }}">
                                @csrf
                                @method('PATCH')
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <label class="form-label small text-muted">Status</label>
                                        <select class="form-select" name="vendor_settlement_status">
                                            <option value="pending" {{ $vendorSettlementStatus === 'pending' ? 'selected' : '' }}>Belum diproses</option>
                                            <option value="ready" {{ $vendorSettlementStatus === 'ready' ? 'selected' : '' }}>Siap diproses</option>
                                            <option value="completed" {{ $vendorSettlementStatus === 'completed' ? 'selected' : '' }}>Selesai</option>
                                            <option value="held" {{ $vendorSettlementStatus === 'held' ? 'selected' : '' }}>Ditahan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small text-muted">Referensi</label>
                                        <input class="form-control" name="vendor_settlement_reference" value="{{ old('vendor_settlement_reference', $pemesanan->vendor_settlement_reference) }}" placeholder="Nomor referensi umum">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label small text-muted">Catatan</label>
                                        <textarea class="form-control" name="vendor_settlement_note" rows="3" placeholder="Catatan proses penyaluran vendor">{{ old('vendor_settlement_note', $pemesanan->vendor_settlement_note) }}</textarea>
                                    </div>
                                    <div class="col-12 d-flex flex-wrap gap-2">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="bi bi-save me-1"></i>Simpan Status
                                        </button>
                                        <span class="small text-muted align-self-center">Gunakan status yang umum agar tim operasional dan vendor mudah membacanya.</span>
                                    </div>
                                </div>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
