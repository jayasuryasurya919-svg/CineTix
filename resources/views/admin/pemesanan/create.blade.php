@extends('admin.layouts.app')

@section('content')
    <style>
        .admin-booking-summary {
            border: 1px dashed rgba(96, 165, 250, 0.28);
            border-radius: 16px;
            padding: 1rem 1.1rem;
            background: rgba(59, 130, 246, 0.06);
        }
        [data-theme="dark"] .admin-booking-summary {
            background: rgba(37, 99, 235, 0.12);
            border-color: rgba(96, 165, 250, 0.32);
        }
        .admin-booking-summary-row {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            align-items: center;
        }
        .admin-booking-summary-row + .admin-booking-summary-row {
            margin-top: 0.45rem;
        }
        .admin-booking-summary-total {
            border-top: 1px dashed var(--adm-border);
            margin-top: 0.7rem;
            padding-top: 0.7rem;
        }
        [data-theme="dark"] .admin-booking-summary-total {
            border-top-color: rgba(148, 163, 184, 0.22);
        }
    </style>

    <div class="card-surface p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 page-title mb-1">Tambah Pesanan</h1>
                <p class="text-muted mb-0">Input Pesanan untuk pelanggan.</p>
            </div>
            <a class="btn btn-outline-light" href="{{ route('admin.pemesanans.index') }}">Kembali</a>
        </div>
    </div>

    <div class="card-surface p-4 mb-3">
        <form method="get" action="{{ route('admin.pemesanans.create') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label">Pilih Sesi</label>
                    <select class="form-select " name="jadwal_id" required>
                        <option value="">Pilih Sesi</option>
                        @foreach ($jadwals as $jadwal)
                            <option value="{{ $jadwal->id }}" {{ (string) request('jadwal_id') === (string) $jadwal->id ? 'selected' : '' }} {{ !empty($jadwal->is_sold_out) ? 'disabled' : '' }}>
                                {{ $jadwal->event?->judul ?? '-' }} - {{ $jadwal->studio?->nama ?? '-' }}
                                ({{ optional($jadwal->tanggal)->format('d/m/Y') }} {{ $jadwal->jam_mulai }}{{ $jadwal->jam_selesai ? ' - ' . $jadwal->jam_selesai : '' }})
                                {{ !empty($jadwal->is_sold_out) ? ' - SOLD OUT' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-outline-light" type="submit">Lihat Kelas</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card-surface p-4">
        <form method="post" action="{{ route('admin.pemesanans.store') }}">
            @csrf
            <input type="hidden" name="jadwal_id" value="{{ request('jadwal_id') }}">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Pemesan</label>
                    <input class="form-control " name="nama_pemesan" value="{{ old('nama_pemesan') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. HP</label>
                    <input class="form-control " name="no_hp" value="{{ old('no_hp') }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Kelas Tiket</label>
                <select class="form-select" name="seat_class" required>
                    <option value="">Pilih Kelas</option>
                    @foreach ($kelasStats as $kelas)
                        <option value="{{ $kelas['kelas'] }}" data-remaining="{{ (int) $kelas['remaining'] }}" {{ old('seat_class') === $kelas['kelas'] ? 'selected' : '' }} {{ $kelas['remaining'] <= 0 ? 'disabled' : '' }}>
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

            <div class="mb-3">
                <label class="form-label">Jumlah Tiket</label>
                <input class="form-control" type="number" name="qty" min="1" id="adminQtyInput" value="{{ old('qty', 1) }}" required>
                <div class="text-muted small mt-2" id="adminQtyHint">Jumlah tiket akan mengikuti sisa kelas yang dipilih.</div>
            </div>

            <div class="admin-booking-summary mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <div class="fw-semibold">Ringkasan Pesanan Admin</div>
                        <div class="text-muted small">Estimasi ini membantu admin memastikan kelas, kuantitas, dan total sebelum menyimpan pesanan.</div>
                    </div>
                    @if ($selectedJadwal)
                        <span class="badge bg-primary-subtle text-primary">{{ optional($selectedJadwal->tanggal)->format('d/m/Y') }} {{ $selectedJadwal->jam_mulai }}</span>
                    @endif
                </div>
                <div class="admin-booking-summary-row">
                    <span class="text-muted">Event</span>
                    <strong>{{ $selectedJadwal?->event?->judul ?? '-' }}</strong>
                </div>
                <div class="admin-booking-summary-row">
                    <span class="text-muted">Studio</span>
                    <strong>{{ $selectedJadwal?->studio?->nama ?? '-' }}</strong>
                </div>
                <div class="admin-booking-summary-row">
                    <span class="text-muted">Kelas</span>
                    <strong id="adminSummaryClass">Belum dipilih</strong>
                </div>
                <div class="admin-booking-summary-row">
                    <span class="text-muted">Harga per tiket</span>
                    <strong id="adminSummaryPrice">Rp 0</strong>
                </div>
                <div class="admin-booking-summary-row">
                    <span class="text-muted">Jumlah tiket</span>
                    <strong id="adminSummaryQty">{{ (int) old('qty', 1) }}</strong>
                </div>
                <div class="admin-booking-summary-row admin-booking-summary-total">
                    <span class="fw-semibold">Estimasi total</span>
                    <strong class="h5 mb-0" id="adminSummaryTotal">Rp 0</strong>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit" id="adminBookingSubmitBtn" {{ !$selectedJadwal || collect($kelasStats)->sum('remaining') <= 0 ? 'disabled' : '' }}>Simpan</button>
                <a class="btn btn-outline-light" href="{{ route('admin.pemesanans.index') }}">Batal</a>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const seatClass = document.querySelector('select[name="seat_class"]');
            const qtyInput = document.getElementById('adminQtyInput');
            const qtyHint = document.getElementById('adminQtyHint');
            const summaryClass = document.getElementById('adminSummaryClass');
            const summaryPrice = document.getElementById('adminSummaryPrice');
            const summaryQty = document.getElementById('adminSummaryQty');
            const summaryTotal = document.getElementById('adminSummaryTotal');
            const submitBtn = document.getElementById('adminBookingSubmitBtn');

            if (!seatClass || !qtyInput) return;

            const formatCurrency = (value) => new Intl.NumberFormat('id-ID').format(Math.max(0, Number(value) || 0));
            const extractUnitPrice = (option) => {
                const match = option ? option.textContent.match(/Rp\s([\d.]+)/) : null;
                return match ? Number(String(match[1]).replace(/\./g, '')) : 0;
            };

            const updateState = () => {
                const selected = seatClass.options[seatClass.selectedIndex];
                const remaining = selected ? Number(selected.getAttribute('data-remaining')) : NaN;
                const unitPrice = extractUnitPrice(selected);
                const qty = Math.max(1, Number(qtyInput.value || 1));

                if (Number.isFinite(remaining) && remaining > 0) {
                    qtyInput.max = String(remaining);
                    if (qty > remaining) {
                        qtyInput.value = String(remaining);
                    }
                    if (qtyHint) qtyHint.textContent = 'Sisa tiket kelas ini: ' + remaining + '.';
                } else {
                    qtyInput.removeAttribute('max');
                    if (qtyHint) qtyHint.textContent = 'Jumlah tiket akan mengikuti sisa kelas yang dipilih.';
                }

                if (summaryClass) summaryClass.textContent = selected && selected.value ? selected.value : 'Belum dipilih';
                if (summaryPrice) summaryPrice.textContent = 'Rp ' + formatCurrency(unitPrice);
                if (summaryQty) summaryQty.textContent = String(Math.max(1, Number(qtyInput.value || 1)));
                if (summaryTotal) summaryTotal.textContent = 'Rp ' + formatCurrency(unitPrice * Math.max(1, Number(qtyInput.value || 1)));
                if (submitBtn) submitBtn.disabled = !(selected && selected.value && unitPrice > 0);
            };

            seatClass.addEventListener('change', updateState);
            qtyInput.addEventListener('input', updateState);
            qtyInput.addEventListener('change', updateState);
            updateState();
        })();
    </script>

@endsection
