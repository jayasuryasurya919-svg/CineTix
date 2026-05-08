@extends('user.layouts.app')

@section('content')
    <style>
        .price-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        .price-line + .price-line {
            margin-top: .35rem;
        }
        .price-divider {
            border-top: 1px dashed var(--ct-border);
            margin: .65rem 0;
        }
        [data-theme="dark"] .price-divider {
            border-top-color: rgba(148, 163, 184, 0.25);
        }
        .price-discount {
            color: #16a34a;
            font-weight: 600;
        }
        [data-theme="dark"] .price-discount {
            color: #4ade80;
        }
        .payment-card {
            border: 1px solid rgba(148, 163, 184, 0.16);
            background: linear-gradient(180deg, rgba(255,255,255,.94), rgba(255,255,255,.84));
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
            border-radius: 24px;
            padding: 1.8rem;
        }
        [data-theme="dark"] .payment-card {
            background: linear-gradient(180deg, rgba(7,14,28,.94), rgba(11,22,42,.9));
            border-color: rgba(148, 163, 184, 0.12);
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.26);
        }
        .payment-card .text-muted {
            color: var(--ct-muted) !important;
        }
        [data-theme="dark"] .payment-card .text-muted {
            color: #94a3b8 !important;
        }
        .qris-container {
            border: 1px solid var(--ct-border);
            border-radius: 12px;
            padding: 1rem;
            background: #fff;
            display: inline-block;
        }
        [data-theme="dark"] .qris-container {
            border-color: rgba(148, 163, 184, 0.2);
            background: #fff;
        }
        .info-box {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 18px;
            padding: 1rem;
            margin-bottom: 1rem;
            background: color-mix(in srgb, var(--ct-surface-2) 98%, #1d4ed8 2%);
        }
        [data-theme="dark"] .info-box {
            background: rgba(30, 41, 59, 0.5);
            border-color: rgba(148, 163, 184, 0.2);
        }
        .info-box .text-muted {
            color: var(--ct-muted) !important;
        }
        [data-theme="dark"] .info-box .text-muted {
            color: #94a3b8 !important;
        }
        .info-box .fw-semibold,
        .info-box .h4 {
            color: var(--ct-text);
        }
        [data-theme="dark"] .info-box .fw-semibold,
        [data-theme="dark"] .info-box .h4 {
            color: #f1f5f9;
        }
        .payment-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-top: 0.75rem;
        }
        .payment-chip {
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
        [data-theme="dark"] .payment-chip {
            color: #bfdbfe;
            background: rgba(59, 130, 246, 0.2);
            border-color: rgba(96, 165, 250, 0.36);
        }
        .payment-step-list {
            margin: 0;
            padding-left: 1rem;
        }
        .payment-step-list li + li {
            margin-top: 0.32rem;
        }
        .payment-method-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            margin-bottom: 1rem;
        }
        .payment-method-card {
            position: relative;
        }
        .payment-method-card input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .payment-method-label {
            display: block;
            height: 100%;
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 20px;
            padding: 1rem;
            background: color-mix(in srgb, var(--ct-surface-2) 98%, #1d4ed8 2%);
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .payment-method-label:hover {
            border-color: rgba(59, 130, 246, 0.35);
            transform: translateY(-1px);
        }
        .payment-method-card input:checked + .payment-method-label {
            border-color: rgba(37, 99, 235, 0.5);
            background: rgba(59, 130, 246, 0.12);
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.12);
        }
        .payment-method-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.45rem;
        }
        .payment-method-title {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 700;
            color: var(--ct-text);
        }
        .payment-method-copy {
            font-size: 0.84rem;
            color: var(--ct-muted);
        }
        .payment-active-panel {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 20px;
            padding: 1rem;
            background: color-mix(in srgb, var(--ct-surface) 98%, #1d4ed8 2%);
            margin-bottom: 1rem;
        }
        .payment-reference-box {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 18px;
            padding: 0.9rem 1rem;
            background: color-mix(in srgb, var(--ct-surface) 98%, transparent);
        }
        .payment-proof-preview {
            width: min(280px, 100%);
            border-radius: 14px;
            border: 1px solid var(--ct-border);
            background: #fff;
            padding: 0.35rem;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
        }
        .payment-proof-preview img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 10px;
            object-fit: cover;
        }
        .payment-proof-file-card {
            width: min(320px, 100%);
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 18px;
            padding: 0.9rem 1rem;
            background: color-mix(in srgb, var(--ct-surface) 98%, transparent);
        }
        @media (max-width: 768px) {
            .payment-method-grid {
                grid-template-columns: 1fr;
            }
            .payment-card {
                padding: 1rem;
                border-radius: 14px;
            }
            .price-line {
                align-items: flex-start;
                flex-direction: column;
                gap: 0.2rem;
            }
            .payment-card > .d-flex .btn {
                width: 100%;
            }
            .payment-method-label,
            .payment-active-panel,
            .payment-reference-box,
            .info-box {
                border-radius: 14px;
            }
        }
    </style>

    <div class="payment-card">
        @php
            $isWeddingInvitation = (bool) $pemesanan->jadwal?->event?->isWeddingEvent();
            $voucherDiscount = (int) ($pemesanan->voucher_discount ?? 0);
            $subtotal = $pemesanan->subtotal_tiket_amount;
            $serviceFee = $pemesanan->service_fee_amount;
            $activeMethod = $paymentMethods[$selectedMethod] ?? $paymentMethods['qris'];
            $currentProofUrl = $pemesanan->payment_proof_url;
            $currentProofExt = strtolower(pathinfo((string) $pemesanan->payment_proof_path, PATHINFO_EXTENSION));
            $currentProofIsImage = in_array($currentProofExt, ['jpg', 'jpeg', 'png', 'webp'], true);
        @endphp
        @if ($isWeddingInvitation)
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h1 class="h4 mb-1 brand-title">Undangan Siap Digunakan</h1>
                    <div class="text-muted">Acara pernikahan tidak memerlukan pembayaran. Akses tamu sudah aktif.</div>
                </div>
                <a class="btn btn-primary" href="{{ route('user.bookings.ticket', $pemesanan) }}">Buka Undangan</a>
            </div>
            <div class="info-box mb-0">
                <div class="text-muted small">Status Akses</div>
                <div class="fw-semibold">Undangan aktif untuk {{ $pemesanan->total_tiket }} tamu</div>
                <div class="text-muted small mt-2">Silakan buka undangan digital atau e-ticket untuk check-in di lokasi acara.</div>
            </div>
        @else
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h1 class="h4 mb-1 brand-title">Pilih Metode Pembayaran</h1>
                <div class="text-muted">Pilih metode yang kamu gunakan, lakukan pembayaran, lalu unggah bukti agar diverifikasi admin.</div>
                <div class="payment-chip-row">
                    <a class="payment-chip" href="{{ route('user.bookings.show', $pemesanan) }}"><i class="bi bi-receipt"></i>Detail Pesanan</a>
                    <span class="payment-chip"><i class="bi bi-hash"></i>ID {{ $pemesanan->id }}</span>
                    <span class="payment-chip"><i class="bi bi-shield-check"></i>Pembayaran Aman</span>
                </div>
            </div>
            <a class="btn btn-outline-light" href="{{ route('user.bookings.index') }}">Kembali</a>
        </div>

        @if (strtolower((string) ($pemesanan->verification_status ?? 'pending')) === 'rejected')
            <div class="alert alert-danger mb-4">
                <div class="fw-semibold mb-1">Bukti sebelumnya ditolak</div>
                <div class="small">{{ $pemesanan->verification_note ?: 'Silakan unggah ulang bukti pembayaran yang lebih jelas atau sesuai metode yang dipilih.' }}</div>
            </div>
        @endif

        <div class="row g-4 align-items-center">
            <div class="col-lg-5 text-center">
                @if (($activeMethod['kind'] ?? 'qr') === 'qr')
                    <div class="qris-container">
                        <img src="{{ $activeMethod['image_url'] }}" alt="QRIS Pesanan #{{ $pemesanan->id }}" style="width:320px;max-width:100%;height:auto;">
                    </div>
                    <div class="text-muted small mt-2">Scan menggunakan aplikasi pembayaran yang mendukung QRIS.</div>
                @else
                    <div class="info-box text-start">
                        <div class="text-muted small mb-1">{{ $activeMethod['instruction_title'] ?? 'Metode Pembayaran' }}</div>
                        <div class="fw-semibold">{{ $activeMethod['account_name'] ?? '-' }}</div>
                        <div class="h4 mb-0 mt-2">{{ $activeMethod['account_number'] ?? '-' }}</div>
                        <div class="text-muted small mt-2">Nominal tagihan: Rp {{ number_format((int) $pemesanan->total_harga, 0, ',', '.') }}</div>
                    </div>
                    <div class="text-muted small mt-2">Transfer ke akun tujuan di atas, lalu unggah bukti pembayaran.</div>
                @endif
            </div>
            <div class="col-lg-7">
                <div class="info-box">
                <div class="text-muted small mb-2">Metode Pembayaran</div>
                <div class="payment-method-grid">
                        @foreach ($paymentMethods as $methodKey => $method)
                            <div class="payment-method-card">
                                <input type="radio" id="paymentMethodPreview{{ $methodKey }}" name="payment_method_preview" value="{{ $methodKey }}" {{ $selectedMethod === $methodKey ? 'checked' : '' }} data-method-switch>
                                <label class="payment-method-label" for="paymentMethodPreview{{ $methodKey }}">
                                    <div class="payment-method-top">
                                        <span class="payment-method-title">
                                            <i class="bi {{ $method['icon'] }}"></i>{{ $method['label'] }}
                                        </span>
                                        @if ($selectedMethod === $methodKey)
                                            <span class="badge bg-primary">Aktif</span>
                                        @endif
                                    </div>
                                    <div class="payment-method-copy">{{ $method['summary'] }}</div>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="payment-active-panel">
                    <div class="fw-semibold mb-1">{{ $activeMethod['instruction_title'] ?? 'Instruksi Pembayaran' }}</div>
                    <div class="text-muted small mb-3">{{ $activeMethod['summary'] ?? '' }}</div>
                    <ol class="payment-step-list text-muted small mb-0">
                        @foreach (($activeMethod['steps'] ?? []) as $step)
                            <li>{{ $step }}</li>
                        @endforeach
                    </ol>
                </div>
                <div class="info-box">
                    <div class="text-muted small mb-1">Langkah Pembayaran</div>
                    <ol class="payment-step-list text-muted small">
                        <li>Pilih metode pembayaran yang benar.</li>
                        <li>Lakukan transfer atau scan sesuai instruksi metode aktif.</li>
                        <li>Unggah bukti pembayaran, lalu klik <strong>"Kirim Bukti Pembayaran"</strong>.</li>
                    </ol>
                </div>
                <div class="info-box">
                    <div class="text-muted small">ID Pesanan</div>
                    <div class="fw-semibold">#{{ $pemesanan->id }}</div>
                </div>
                <div class="info-box">
                    <div class="text-muted small">Event</div>
                    <div class="fw-semibold">{{ $pemesanan->jadwal?->event?->judul ?? '-' }}</div>
                    <div class="text-muted small">
                        {{ optional($pemesanan->jadwal?->tanggal)->format('d/m/Y') }}
                        {{ $pemesanan->jadwal?->jam_mulai ?? '-' }}
                    </div>
                </div>
                <div class="info-box">
                    <div class="text-muted small mb-1">Ringkasan Pembayaran</div>
                    <div class="price-line">
                        <span class="text-muted">Subtotal Tiket</span>
                        <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                    </div>
                    <div class="price-line">
                        <span class="text-muted">Diskon Voucher{{ $pemesanan->voucher_code ? ' (' . strtoupper((string) $pemesanan->voucher_code) . ')' : '' }}</span>
                        <span class="price-discount">- Rp {{ number_format($voucherDiscount, 0, ',', '.') }}</span>
                    </div>
                    <div class="price-line">
                        <span class="text-muted">Biaya Layanan</span>
                        <strong>Rp {{ number_format($serviceFee, 0, ',', '.') }}</strong>
                    </div>
                    <div class="price-divider"></div>
                    <div class="price-line">
                        <span class="fw-semibold">Total Akhir</span>
                        <div class="h4 mb-0">Rp {{ number_format($pemesanan->grand_total_amount, 0, ',', '.') }}</div>
                    </div>
                </div>
                @if (($activeMethod['kind'] ?? '') === 'gateway')
                    <div class="info-box">
                        <div class="fw-semibold mb-2">Pembayaran Otomatis</div>
                        <div class="text-muted small mb-3">
                            Kamu akan diarahkan ke halaman pembayaran Midtrans yang aman. Setelah transaksi berhasil, status pesanan akan diperbarui otomatis tanpa upload bukti manual.
                        </div>
                        @if ($pemesanan->payment_reference && strtolower((string) $pemesanan->payment_method) === 'midtrans')
                            <div class="payment-reference-box mb-3">
                                <div class="text-muted small">Order ID Aktif</div>
                                <div class="fw-semibold">{{ $pemesanan->payment_reference }}</div>
                            </div>
                        @endif
                        <form method="post" action="{{ route('user.bookings.pay.midtrans', $pemesanan) }}">
                            @csrf
                            <button class="btn btn-primary" type="submit">
                                {{ $pemesanan->payment_reference && strtolower((string) $pemesanan->payment_method) === 'midtrans' ? 'Buka Ulang Halaman Midtrans' : 'Lanjutkan ke Midtrans' }}
                            </button>
                        </form>
                    </div>
                @else
                    <form method="post" action="{{ route('user.bookings.pay.confirm', $pemesanan) }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="payment_method" id="paymentMethodField" value="{{ $selectedMethod }}">
                        <div class="mb-3 payment-reference-box">
                            <label class="form-label fw-semibold">Nomor Referensi Transaksi <span class="text-muted small">(Opsional)</span></label>
                            <input class="form-control" type="text" name="payment_reference" value="{{ old('payment_reference', $pemesanan->payment_reference) }}" placeholder="{{ $activeMethod['reference_hint'] ?? 'Isi nomor referensi jika ada' }}">
                            <div class="text-muted small mt-2">{{ $activeMethod['reference_hint'] ?? 'Isi nomor referensi transaksi jika tersedia di aplikasi pembayaran.' }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Bukti Pembayaran</label>
                            <input class="form-control" type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.webp,.pdf" required id="paymentProofInput">
                            <div class="text-muted small mt-2">Format: JPG/PNG/WEBP/PDF, maks 3MB. Bukti yang dipilih akan dipreview di bawah.</div>
                            @if ($currentProofUrl)
                                <div class="mt-3" id="paymentProofCurrentWrap">
                                    <div class="fw-semibold small mb-2">Bukti Yang Saat Ini Tersimpan</div>
                                    @if ($currentProofIsImage)
                                        <a class="payment-proof-preview d-inline-block" href="{{ $currentProofUrl }}" target="_blank" rel="noopener">
                                            <img src="{{ $currentProofUrl }}" alt="Bukti pembayaran pesanan #{{ $pemesanan->id }}">
                                        </a>
                                    @else
                                        <a class="payment-proof-file-card d-inline-flex align-items-center gap-2 text-decoration-none" href="{{ $currentProofUrl }}" target="_blank" rel="noopener">
                                            <i class="bi bi-file-earmark-pdf fs-4"></i>
                                            <span>Lihat bukti pembayaran PDF</span>
                                        </a>
                                    @endif
                                </div>
                            @endif
                            <div class="mt-3 d-none" id="paymentProofNewWrap">
                                <div class="fw-semibold small mb-2">Preview Bukti Baru</div>
                                <div class="payment-proof-preview d-none" id="paymentProofImageWrap">
                                    <img id="paymentProofPreviewImg" src="" alt="Preview bukti pembayaran baru">
                                </div>
                                <div class="payment-proof-file-card d-none" id="paymentProofFileWrap">
                                    <i class="bi bi-file-earmark-text fs-4"></i>
                                    <div>
                                        <div class="fw-semibold" id="paymentProofFileName">File bukti dipilih</div>
                                        <div class="text-muted small">File non-gambar akan dibuka setelah diunggah.</div>
                                    </div>
                                </div>
                            </div>
                            @if ($pemesanan->payment_submitted_at)
                                <div class="alert alert-info mt-3 mb-0">
                                    Bukti pembayaran sudah terkirim pada {{ optional($pemesanan->payment_submitted_at)->format('d/m/Y H:i') }}.
                                    Jika perlu, kamu bisa unggah ulang bukti yang benar.
                                </div>
                            @endif
                        </div>
                        <button class="btn btn-primary" type="submit">
                            {{ strtolower((string) ($pemesanan->verification_status ?? 'pending')) === 'rejected' ? 'Kirim Ulang Bukti Pembayaran' : 'Kirim Bukti Pembayaran' }}
                        </button>
                        @if (strtolower((string) $pemesanan->status) === 'paid')
                            <a class="btn btn-outline-light ms-2" href="{{ route('user.bookings.open', $pemesanan) }}">Lihat Tiket</a>
                        @endif
                    </form>
                @endif
            </div>
        </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const radios = document.querySelectorAll('[data-method-switch]');
            const methodField = document.getElementById('paymentMethodField');
            const paymentProofInput = document.getElementById('paymentProofInput');
            const paymentProofNewWrap = document.getElementById('paymentProofNewWrap');
            const paymentProofImageWrap = document.getElementById('paymentProofImageWrap');
            const paymentProofFileWrap = document.getElementById('paymentProofFileWrap');
            const paymentProofPreviewImg = document.getElementById('paymentProofPreviewImg');
            const paymentProofFileName = document.getElementById('paymentProofFileName');
            const paymentProofCurrentWrap = document.getElementById('paymentProofCurrentWrap');

            radios.forEach(function (radio) {
                radio.addEventListener('change', function () {
                    if (!this.checked) return;
                    const url = new URL(window.location.href);
                    url.searchParams.set('method', this.value);
                    window.location.href = url.toString();
                });
            });

            if (methodField) {
                const activeRadio = document.querySelector('[data-method-switch]:checked');
                if (activeRadio) {
                    methodField.value = activeRadio.value;
                }
            }

            if (paymentProofInput) {
                paymentProofInput.addEventListener('change', function () {
                    const file = this.files && this.files[0];

                    if (!file) {
                        paymentProofNewWrap.classList.add('d-none');
                        paymentProofImageWrap.classList.add('d-none');
                        paymentProofFileWrap.classList.add('d-none');
                        if (paymentProofCurrentWrap) {
                            paymentProofCurrentWrap.classList.remove('opacity-50');
                        }
                        return;
                    }

                    paymentProofNewWrap.classList.remove('d-none');
                    if (paymentProofCurrentWrap) {
                        paymentProofCurrentWrap.classList.add('opacity-50');
                    }

                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function (event) {
                            paymentProofPreviewImg.src = event.target.result;
                            paymentProofImageWrap.classList.remove('d-none');
                            paymentProofFileWrap.classList.add('d-none');
                        };
                        reader.readAsDataURL(file);
                    } else {
                        paymentProofFileName.textContent = file.name;
                        paymentProofImageWrap.classList.add('d-none');
                        paymentProofFileWrap.classList.remove('d-none');
                    }
                });
            }
        });
    </script>
@endsection
