@extends('user.layouts.app')

@section('content')
    <style>
        .booking-head,
        .booking-filter-card,
        .booking-form-card {
            border: 1px solid rgba(148, 163, 184, 0.16);
            background: linear-gradient(180deg, rgba(255,255,255,.92), rgba(255,255,255,.82));
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
            border-radius: 24px;
        }
        [data-theme="dark"] .booking-head,
        [data-theme="dark"] .booking-filter-card,
        [data-theme="dark"] .booking-form-card {
            background: linear-gradient(180deg, rgba(7,14,28,.94), rgba(11,22,42,.9));
            border-color: rgba(148, 163, 184, 0.12);
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.26);
        }
        .booking-head {
            padding: 18px 20px;
            margin-bottom: 16px;
        }
        .booking-filter-card,
        .booking-form-card {
            padding: 24px;
        }
        .booking-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-bottom: 0.9rem;
        }
        .booking-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            border: 1px solid rgba(148, 163, 184, 0.18);
            background: rgba(37, 99, 235, 0.06);
            color: var(--ct-primary);
            border-radius: 999px;
            font-size: 0.73rem;
            padding: 0.36rem 0.8rem;
            text-decoration: none;
        }
        [data-theme="dark"] .booking-chip {
            color: #dbeafe;
            background: rgba(59, 130, 246, 0.12);
            border-color: rgba(148, 163, 184, 0.16);
        }
        .booking-filter-card select[name="jadwal_id"] {
            min-height: 46px;
        }
        .booking-summary-card {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 20px;
            padding: 1rem 1.1rem;
            background: rgba(248, 250, 252, 0.84);
        }
        [data-theme="dark"] .booking-summary-card {
            background: rgba(15, 23, 42, 0.44);
            border-color: rgba(148, 163, 184, 0.14);
        }
        .booking-summary-row {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            align-items: center;
        }
        .booking-summary-row + .booking-summary-row {
            margin-top: 0.45rem;
        }
        .booking-summary-total {
            border-top: 1px dashed var(--ct-border);
            margin-top: 0.7rem;
            padding-top: 0.7rem;
        }
        [data-theme="dark"] .booking-summary-total {
            border-top-color: rgba(148, 163, 184, 0.22);
        }
        /* Form styling for dark mode consistency */
        .booking-filter-card .form-label,
        .booking-form-card .form-label {
            color: var(--ct-text);
            font-weight: 500;
        }
        [data-theme="dark"] .booking-filter-card .form-label,
        [data-theme="dark"] .booking-form-card .form-label {
            color: #e2e8f0;
        }
        .booking-filter-card .form-select,
        .booking-filter-card .form-control,
        .booking-form-card .form-select,
        .booking-form-card .form-control {
            background: rgba(248, 250, 252, 0.95);
            color: var(--ct-text);
            border-color: rgba(148, 163, 184, 0.22);
            min-height: 50px;
            border-radius: 16px;
        }
        [data-theme="dark"] .booking-filter-card .form-select,
        [data-theme="dark"] .booking-filter-card .form-control,
        [data-theme="dark"] .booking-form-card .form-select,
        [data-theme="dark"] .booking-form-card .form-control {
            background-color: rgba(15, 23, 42, 0.82);
            color: #e2e8f0;
            border-color: rgba(148, 163, 184, 0.16);
        }
        [data-theme="dark"] .booking-filter-card .form-select:focus,
        [data-theme="dark"] .booking-filter-card .form-control:focus,
        [data-theme="dark"] .booking-form-card .form-select:focus,
        [data-theme="dark"] .booking-form-card .form-control:focus {
            background-color: rgba(30, 41, 59, 0.95);
            color: #f8fafc;
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }
        /* Alert styling */
        #geoFeedback.alert-success {
            background: rgba(16, 185, 129, 0.15);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        [data-theme="dark"] #geoFeedback.alert-success {
            color: #34d399;
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(52, 211, 153, 0.3);
        }
        #geoFeedback.alert-warning {
            background: rgba(245, 158, 11, 0.15);
            color: #d97706;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }
        [data-theme="dark"] #geoFeedback.alert-warning {
            color: #fbbf24;
            background: rgba(245, 158, 11, 0.2);
            border-color: rgba(251, 191, 36, 0.3);
        }
        /* Text muted in booking cards */
        .booking-head .text-muted,
        .booking-filter-card .text-muted,
        .booking-form-card .text-muted {
            color: var(--ct-muted) !important;
        }
        [data-theme="dark"] .booking-head .text-muted,
        [data-theme="dark"] .booking-filter-card .text-muted,
        [data-theme="dark"] .booking-form-card .text-muted {
            color: #94a3b8 !important;
        }
        /* Sold out text */
        .text-danger {
            color: #dc2626 !important;
        }
        [data-theme="dark"] .text-danger {
            color: #f87171 !important;
        }
        @media (max-width: 768px) {
            .booking-head,
            .booking-filter-card,
            .booking-form-card {
                border-radius: 20px;
            }
            .booking-head {
                padding: 16px;
            }
            .booking-create-top-action,
            .booking-create-submit .btn {
                width: 100%;
            }
            .booking-create-submit {
                flex-direction: column;
            }
            .booking-type-option {
                width: 100%;
            }
            .booking-summary-row {
                align-items: flex-start;
                flex-direction: column;
                gap: 0.2rem;
            }
            .booking-filter-card .row {
                row-gap: 0.2rem;
            }
            .booking-chip-row {
                gap: 0.35rem;
            }
            .booking-chip {
                font-size: 0.7rem;
                padding: 0.24rem 0.58rem;
            }
        }
        @media (max-width: 575.98px) {
            .booking-head {
                padding: 15px;
            }
            .booking-filter-card,
            .booking-form-card {
                padding: 16px;
            }
            .booking-summary-card {
                padding: 0.85rem 0.9rem;
            }
            .booking-filter-card .btn,
            .booking-form-card .btn {
                min-height: 44px;
            }
        }
    </style>

    @php
        $isWeddingInvitation = (bool) ($isWeddingInvitation ?? false);
        $pageTitle = $isWeddingInvitation ? 'Daftar Undangan' : 'Pesan Tiket';
        $pageCopy = $isWeddingInvitation
            ? 'Pilih sesi acara pernikahan lalu buat akses undangan tamu tanpa pembayaran.'
            : 'Pilih sesi, kelas tiket, dan jumlah tiket.';
        $primaryActionLabel = $isWeddingInvitation ? 'Simpan Undangan' : 'Simpan';
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 booking-head">
        <div>
            <h1 class="h4 mb-1 brand-title">{{ $pageTitle }}</h1>
            <div class="text-muted">{{ $pageCopy }}</div>
        </div>
        <a class="btn btn-outline-light booking-create-top-action" href="{{ route('user.bookings.index') }}">Riwayat</a>
    </div>

    <div class="booking-filter-card mb-3">
        <div id="geoFeedback" class="alert alert-warning d-none mb-3" role="alert"></div>
        <form method="get" action="{{ route('user.bookings.create') }}" id="filterForm">
            <input type="hidden" name="event_id" value="{{ $eventId ?? request('event_id') }}">
            <div class="booking-chip-row">
                <a class="booking-chip" href="{{ route('public.showtimes') }}"><i class="bi bi-compass"></i>Jelajah Event</a>
                @unless ($isWeddingInvitation)
                    <a class="booking-chip" href="{{ route('user.vouchers.index') }}"><i class="bi bi-ticket-perforated"></i>Lihat Voucher</a>
                @endunless
                @if (request('jadwal_id'))
                    <span class="booking-chip"><i class="bi bi-check-circle"></i>Sesi dipilih</span>
                @endif
                @if ($isWeddingInvitation)
                    <span class="booking-chip"><i class="bi bi-envelope-heart"></i>Mode undangan pernikahan</span>
                @endif
            </div>
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Kota</label>
                    <select class="form-select" name="kota" id="kotaSelect">
                        <option value="">Semua Kota</option>
                        @foreach ($kotas as $kota)
                            <option value="{{ $kota }}" {{ request('kota') == $kota || ($nearestKota && !request()->filled('kota') && $nearestKota == $kota) ? 'selected' : '' }}>{{ $kota }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Venue</label>
                    <select class="form-select" name="venue_id" id="venueSelect">
                        <option value="">Semua Venue</option>
                        @foreach ($venues as $venue)
                            <option value="{{ $venue->id }}" {{ request('venue_id') == $venue->id || ($nearestVenue && !request()->filled('venue_id') && $nearestVenue->id == $venue->id) ? 'selected' : '' }}>
                                {{ $venue->nama }} - {{ $venue->kota }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Pilih Sesi</label>
                    <select class="form-select" name="jadwal_id" required>
                        <option value="">Pilih Sesi</option>
                        @foreach ($jadwals as $jadwal)
                            <option value="{{ $jadwal->id }}" {{ (string) request('jadwal_id') === (string) $jadwal->id ? 'selected' : '' }} {{ !empty($jadwal->is_sold_out) ? 'disabled' : '' }}>
                                {{ $jadwal->event?->judul ?? '-' }} - {{ $jadwal->studio?->nama ?? '-' }}
                                ({{ optional($jadwal->tanggal)->format('d/m/Y') }} {{ $jadwal->jam_mulai }}{{ $jadwal->jam_selesai ? ' - ' . $jadwal->jam_selesai : '' }})
                                @if (property_exists($jadwal, 'distance_km') && $jadwal->distance_km !== null)
                                    - {{ number_format($jadwal->distance_km, 1) }} km
                                @endif
                                {{ !empty($jadwal->is_sold_out) ? ' - SOLD OUT' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <input type="hidden" name="lat" id="lat" value="{{ $lat }}">
                <input type="hidden" name="lng" id="lng" value="{{ $lng }}">
                <div class="col-md-3">
                    <button class="btn btn-outline-light w-100" type="submit">Lihat Kelas</button>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-outline-light w-100" type="button" id="useLocation" form="filterForm">Gunakan Lokasi</button>
                </div>
            </div>
        </form>
    </div>

    <div class="booking-form-card">
        <form method="post" action="{{ route('user.bookings.store') }}">
            @csrf
            <input type="hidden" name="jadwal_id" value="{{ request('jadwal_id') }}">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Pemesan</label>
                    <input class="form-control" name="nama_pemesan" value="{{ old('nama_pemesan', auth()->user()->name) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. HP</label>
                    <input class="form-control" name="no_hp" value="{{ old('no_hp') }}" required>
                </div>
            </div>

            @if ($isWeddingInvitation)
                <div class="booking-summary-card mb-3">
                    <div class="fw-semibold mb-1">Verifikasi Kata Sandi Undangan</div>
                    <div class="text-muted small">Masukkan kata sandi undangan dari penyelenggara. Hanya tamu yang menerima password ini yang bisa membuat akses masuk.</div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Tamu</label>
                        <input class="form-control" type="email" name="guest_email" value="{{ old('guest_email', auth()->user()->email) }}" placeholder="nama@email.com">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kata Sandi Undangan</label>
                        <input class="form-control" type="password" name="invitation_password" placeholder="Masukkan kata sandi dari penyelenggara" required>
                        <div class="text-muted small mt-2">Password ini diverifikasi langsung dengan data acara pernikahan.</div>
                    </div>
                </div>
            @endif

            @if ($isWeddingInvitation)
                <input type="hidden" name="seat_class" value="Undangan">
                <div class="mb-3">
                    <label class="form-label">Jenis Akses</label>
                    <input class="form-control" value="Undangan Tamu" readonly>
                    <div class="text-muted small mt-2">Akses masuk ini gratis dan tidak memerlukan pembayaran.</div>
                </div>
            @else
                <div class="mb-3">
                    <label class="form-label">Kelas Tiket</label>
                    <select class="form-select" name="seat_class" id="seatClass" required>
                        <option value="">Pilih Kelas</option>
                        @foreach ($kelasStats as $kelas)
                            <option value="{{ $kelas['kelas'] }}"
                                data-remaining="{{ (int) $kelas['remaining'] }}"
                                {{ old('seat_class') === $kelas['kelas'] ? 'selected' : '' }}
                                {{ $kelas['remaining'] <= 0 ? 'disabled' : '' }}>
                                {{ $kelas['kelas'] }} - Rp {{ number_format($kelas['harga'], 0, ',', '.') }} (sisa {{ $kelas['remaining'] }})
                            </option>
                        @endforeach
                    </select>
                    @if (!$selectedJadwal)
                        <div class="text-muted small mt-2">Pilih sesi dulu untuk menampilkan kelas tiket.</div>
                    @elseif (collect($kelasStats)->sum('remaining') <= 0)
                        <div class="text-danger small mt-2">Sesi ini sudah SOLD OUT.</div>
                    @endif
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">{{ $isWeddingInvitation ? 'Jumlah Undangan' : 'Jumlah Tiket' }}</label>
                @if ($isWeddingInvitation)
                    <input type="hidden" name="qty" id="qtyInput" value="1">
                    <input class="form-control" value="1 tamu" readonly>
                @else
                    <input class="form-control" type="number" name="qty" id="qtyInput" min="1" value="{{ old('qty', 1) }}" required>
                @endif
                <div class="text-muted small mt-2" id="qtyHint">{{ $isWeddingInvitation ? 'Satu akun hanya dapat membuat satu undangan untuk satu sesi dengan password yang valid.' : 'Maksimal tiket mengikuti sisa kelas yang dipilih.' }}</div>
            </div>

            <div class="booking-summary-card mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <div class="fw-semibold">Ringkasan Pesanan</div>
                        <div class="text-muted small">{{ $isWeddingInvitation ? 'Akses undangan dibuat gratis dan langsung aktif setelah disimpan.' : 'Total akan menyesuaikan kelas tiket dan jumlah yang dipilih.' }}</div>
                    </div>
                    @if ($selectedJadwal)
                        <span class="booking-chip">
                            <i class="bi bi-calendar2-event"></i>
                            {{ optional($selectedJadwal->tanggal)->format('d/m/Y') }} {{ $selectedJadwal->jam_mulai }}
                        </span>
                    @endif
                </div>
                <div class="booking-summary-row">
                    <span class="text-muted">Event</span>
                    <strong id="summaryEvent">{{ $selectedJadwal?->event?->judul ?? '-' }}</strong>
                </div>
                @if ($isWeddingInvitation)
                    <div class="booking-summary-row">
                        <span class="text-muted">Verifikasi Masuk</span>
                        <strong>QR + kata sandi undangan valid</strong>
                    </div>
                @endif
                <div class="booking-summary-row">
                    <span class="text-muted">Venue / Studio</span>
                    <strong id="summaryVenue">{{ $selectedJadwal?->studio?->venue?->nama ? $selectedJadwal->studio->venue->nama . ' / ' . $selectedJadwal->studio->nama : ($selectedJadwal?->studio?->nama ?? '-') }}</strong>
                </div>
                <div class="booking-summary-row">
                    <span class="text-muted">{{ $isWeddingInvitation ? 'Jenis Akses' : 'Kelas' }}</span>
                    <strong id="summaryClass">{{ $isWeddingInvitation ? 'Undangan Tamu' : 'Belum dipilih' }}</strong>
                </div>
                <div class="booking-summary-row">
                    <span class="text-muted">{{ $isWeddingInvitation ? 'Biaya per akses' : 'Harga per tiket' }}</span>
                    <strong id="summaryPrice">Rp 0</strong>
                </div>
                <div class="booking-summary-row">
                    <span class="text-muted">{{ $isWeddingInvitation ? 'Jumlah undangan' : 'Jumlah tiket' }}</span>
                    <strong id="summaryQty">{{ (int) old('qty', 1) }}</strong>
                </div>
                <div class="booking-summary-row booking-summary-total">
                    <span class="fw-semibold">{{ $isWeddingInvitation ? 'Total akses' : 'Estimasi subtotal' }}</span>
                    <strong class="h5 mb-0" id="summaryTotal">Rp 0</strong>
                </div>
                <div class="text-muted small mt-2">{{ $isWeddingInvitation ? 'Tidak ada pembayaran untuk undangan pernikahan. Pastikan kata sandi dari penyelenggara diisi benar.' : 'Voucher akan diterapkan setelah kamu memilih kode promo di bawah.' }}</div>
            </div>

            @unless ($isWeddingInvitation)
                <div class="mb-3">
                    <label class="form-label">Voucher Saya (Opsional)</label>
                    <select class="form-select" name="voucher_code">
                        <option value="">Tidak pakai voucher</option>
                        @foreach ($userVouchers as $voucher)
                            <option value="{{ strtoupper((string) $voucher->code) }}"
                                {{ old('voucher_code') === strtoupper((string) $voucher->code) ? 'selected' : '' }}>
                                {{ strtoupper((string) $voucher->code) }} - {{ $voucher->name }}
                                ({{ $voucher->type === 'percentage' ? rtrim(rtrim(number_format((float) $voucher->value, 2, '.', ''), '0'), '.') . '%' : 'Rp ' . number_format((float) $voucher->value, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    <div class="text-muted small mt-2">
                        Hanya menampilkan voucher yang sudah kamu klaim dan belum digunakan.
                        @if ($userVouchers->isEmpty())
                            Kamu belum punya voucher aktif. Klaim dulu di menu Voucher.
                        @endif
                    </div>
                </div>
            @endunless

            <div class="d-flex gap-2 booking-create-submit">
                <button class="btn btn-primary" type="submit" id="bookingSubmitBtn" {{ !$selectedJadwal || collect($kelasStats)->sum('remaining') <= 0 ? 'disabled' : '' }}>{{ $primaryActionLabel }}</button>
                <a class="btn btn-outline-light" href="{{ route('user.bookings.index') }}">Batal</a>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('useLocation');
            const latInput = document.getElementById('lat');
            const lngInput = document.getElementById('lng');
            const kotaSelect = document.querySelector('select[name="kota"]');
            const venueSelect = document.querySelector('select[name="venue_id"]');
            const jadwalSelect = document.querySelector('select[name="jadwal_id"]');
            const seatClass = document.getElementById('seatClass');
            const qtyInput = document.getElementById('qtyInput');
            const qtyHint = document.getElementById('qtyHint');
            const geoFeedback = document.getElementById('geoFeedback');
            const summaryClass = document.getElementById('summaryClass');
            const summaryPrice = document.getElementById('summaryPrice');
            const summaryQty = document.getElementById('summaryQty');
            const summaryTotal = document.getElementById('summaryTotal');
            const submitBtn = document.getElementById('bookingSubmitBtn');
            const isWeddingInvitation = @json($isWeddingInvitation);
            const submitFilterForm = () => {
                if (!kotaSelect || !venueSelect || !jadwalSelect || !venueSelect.form) return;
                jadwalSelect.value = '';
                venueSelect.form.submit();
            };
            const formatCurrency = (value) => new Intl.NumberFormat('id-ID').format(Math.max(0, Number(value) || 0));
            const updateSummary = () => {
                if (!qtyInput) return;
                const qty = Math.max(1, Number(qtyInput.value || 1));

                if (isWeddingInvitation) {
                    if (summaryClass) summaryClass.textContent = 'Undangan Tamu';
                    if (summaryPrice) summaryPrice.textContent = 'Rp ' + formatCurrency(0);
                    if (summaryQty) summaryQty.textContent = String(qty);
                    if (summaryTotal) summaryTotal.textContent = 'Rp ' + formatCurrency(0);
                    if (submitBtn) submitBtn.disabled = false;
                    return;
                }

                if (!seatClass) return;
                const selected = seatClass.options[seatClass.selectedIndex];
                const label = selected && selected.value ? selected.value : 'Belum dipilih';
                const match = selected ? selected.textContent.match(/Rp\s([\d.]+)/) : null;
                const unitPrice = match ? Number(String(match[1]).replace(/\./g, '')) : 0;

                if (summaryClass) summaryClass.textContent = label;
                if (summaryPrice) summaryPrice.textContent = 'Rp ' + formatCurrency(unitPrice);
                if (summaryQty) summaryQty.textContent = String(qty);
                if (summaryTotal) summaryTotal.textContent = 'Rp ' + formatCurrency(unitPrice * qty);
                if (submitBtn) submitBtn.disabled = !(selected && selected.value);
            };
            const updateQtyLimit = () => {
                if (isWeddingInvitation) {
                    updateSummary();
                    return;
                }
                if (!seatClass || !qtyInput) return;
                const selected = seatClass.options[seatClass.selectedIndex];
                const remaining = selected ? Number(selected.getAttribute('data-remaining')) : NaN;

                if (Number.isFinite(remaining) && remaining > 0) {
                    qtyInput.max = String(remaining);
                    if (Number(qtyInput.value || 1) > remaining) {
                        qtyInput.value = String(remaining);
                    }
                    if (qtyHint) {
                        qtyHint.textContent = 'Sisa tiket kelas ini: ' + remaining + '.';
                    }
                    updateSummary();
                    return;
                }

                qtyInput.removeAttribute('max');
                if (qtyHint) {
                    qtyHint.textContent = 'Maksimal tiket mengikuti sisa kelas yang dipilih.';
                }
                updateSummary();
            };

            if (kotaSelect) {
                kotaSelect.addEventListener('change', submitFilterForm);
            }

            if (venueSelect) {
                venueSelect.addEventListener('change', submitFilterForm);
            }
            if (seatClass) {
                seatClass.addEventListener('change', updateQtyLimit);
                updateQtyLimit();
            }
            if (qtyInput) {
                qtyInput.addEventListener('input', updateSummary);
                qtyInput.addEventListener('change', updateSummary);
            }
            updateSummary();

            if (!btn || !navigator.geolocation) {
                if (btn) {
                    btn.disabled = true;
                    btn.title = 'Browser tidak mendukung geolocation';
                }
                return;
            }

            const filterForm = document.getElementById('filterForm');
            const kotaSelectEl = document.getElementById('kotaSelect');
            const venueSelectEl = document.getElementById('venueSelect');
            
            btn.addEventListener('click', () => {
                btn.disabled = true;
                btn.textContent = 'Mendeteksi...';
                if (geoFeedback) {
                    geoFeedback.classList.add('d-none');
                    geoFeedback.textContent = '';
                }
                
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        latInput.value = pos.coords.latitude.toFixed(6);
                        lngInput.value = pos.coords.longitude.toFixed(6);
                        
                        // Show success message
                        if (geoFeedback) {
                            geoFeedback.className = 'alert alert-success mb-3';
                            geoFeedback.textContent = 'Lokasi berhasil dideteksi. Memuat sesi terdekat...';
                            geoFeedback.classList.remove('d-none');
                        }
                        
                        // Clear existing filters to let server determine nearest
                        if (kotaSelectEl) kotaSelectEl.value = '';
                        if (venueSelectEl) venueSelectEl.value = '';
                        
                        // Submit the form
                        if (filterForm) {
                            filterForm.submit();
                        } else {
                            // Fallback: find the closest form
                            const closestForm = btn.closest('form') || document.querySelector('form[method="get"]');
                            if (closestForm) closestForm.submit();
                        }
                    },
                    (error) => {
                        btn.disabled = false;
                        btn.textContent = 'Gunakan Lokasi';
                        
                        let errorMsg = 'Gagal mengambil lokasi. ';
                        switch(error.code) {
                            case error.PERMISSION_DENIED:
                                errorMsg += 'Izin lokasi ditolak. Mohon izinkan akses lokasi di browser.';
                                break;
                            case error.POSITION_UNAVAILABLE:
                                errorMsg += 'Informasi lokasi tidak tersedia.';
                                break;
                            case error.TIMEOUT:
                                errorMsg += 'Waktu deteksi lokasi habis. Coba lagi.';
                                break;
                            default:
                                errorMsg += 'Terjadi kesalahan. Coba lagi.';
                        }
                        
                        if (geoFeedback) {
                            geoFeedback.className = 'alert alert-warning mb-3';
                            geoFeedback.textContent = errorMsg;
                            geoFeedback.classList.remove('d-none');
                        }
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 60000
                    }
                );
            });
        })();
    </script>
@endsection
