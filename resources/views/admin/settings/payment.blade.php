@extends('admin.layouts.app')

@section('content')
<style>
    .settings-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.25rem;
    }
    .settings-side {
        display: grid;
        gap: 1rem;
        align-self: start;
    }
    .settings-preview-list {
        display: grid;
        gap: .75rem;
    }
    .settings-preview-item {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        font-size: .92rem;
    }
    .settings-preview-item span:first-child {
        color: var(--adm-muted);
    }
    .settings-checklist {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: .75rem;
    }
    .settings-checklist li {
        display: flex;
        gap: .7rem;
        align-items: flex-start;
    }
    .settings-check-icon {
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
        .settings-layout {
            grid-template-columns: minmax(0, 1fr) 320px;
        }
        .settings-side .card-surface {
            position: sticky;
            top: 96px;
        }
    }
</style>

<div class="card-surface p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="h4 page-title mb-1">Pengaturan Pembayaran</h1>
            <p class="text-muted mb-0">Kelola akun tujuan untuk DANA, GoPay, ShopeePay, dan transfer bank.</p>
        </div>
    </div>
</div>

<form method="post" action="{{ route('admin.settings.payment.update') }}">
    @csrf
    @method('PATCH')

    <div class="settings-layout">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card-surface p-4 h-100">
                <div class="small text-uppercase fw-semibold text-primary mb-2">E-Wallet</div>
                <h2 class="h5 mb-3">E-Wallet</h2>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-medium">Nama Akun DANA</label>
                        <input class="form-control @error('payment_dana_name') is-invalid @enderror" name="payment_dana_name" value="{{ old('payment_dana_name', $settings['payment_dana_name']) }}">
                        @error('payment_dana_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Nomor DANA</label>
                        <input class="form-control @error('payment_dana_number') is-invalid @enderror" name="payment_dana_number" value="{{ old('payment_dana_number', $settings['payment_dana_number']) }}">
                        @error('payment_dana_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Nama Akun GoPay</label>
                        <input class="form-control @error('payment_gopay_name') is-invalid @enderror" name="payment_gopay_name" value="{{ old('payment_gopay_name', $settings['payment_gopay_name']) }}">
                        @error('payment_gopay_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Nomor GoPay</label>
                        <input class="form-control @error('payment_gopay_number') is-invalid @enderror" name="payment_gopay_number" value="{{ old('payment_gopay_number', $settings['payment_gopay_number']) }}">
                        @error('payment_gopay_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Nama Akun ShopeePay</label>
                        <input class="form-control @error('payment_shopeepay_name') is-invalid @enderror" name="payment_shopeepay_name" value="{{ old('payment_shopeepay_name', $settings['payment_shopeepay_name']) }}">
                        @error('payment_shopeepay_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Nomor ShopeePay</label>
                        <input class="form-control @error('payment_shopeepay_number') is-invalid @enderror" name="payment_shopeepay_number" value="{{ old('payment_shopeepay_number', $settings['payment_shopeepay_number']) }}">
                        @error('payment_shopeepay_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card-surface p-4 h-100">
                <div class="small text-uppercase fw-semibold text-primary mb-2">Bank Transfer</div>
                <h2 class="h5 mb-3">Transfer Bank</h2>
                <div class="mb-3">
                    <label class="form-label fw-medium">Nama Rekening</label>
                    <input class="form-control @error('payment_bank_name') is-invalid @enderror" name="payment_bank_name" value="{{ old('payment_bank_name', $settings['payment_bank_name']) }}">
                    @error('payment_bank_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Nomor Rekening</label>
                    <input class="form-control @error('payment_bank_number') is-invalid @enderror" name="payment_bank_number" value="{{ old('payment_bank_number', $settings['payment_bank_number']) }}">
                    @error('payment_bank_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Catatan Transfer</label>
                    <textarea class="form-control @error('payment_bank_note') is-invalid @enderror" name="payment_bank_note" rows="4">{{ old('payment_bank_note', $settings['payment_bank_note']) }}</textarea>
                    @error('payment_bank_note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="alert alert-info mb-0">
                    Nomor yang Anda isi di sini akan langsung dipakai pada halaman pembayaran user.
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card-surface p-4">
                <div class="small text-uppercase fw-semibold text-primary mb-2">Monetisasi Platform</div>
                <h2 class="h5 mb-3">Fee Platform</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Biaya Layanan User</label>
                        <input class="form-control @error('platform_service_fee') is-invalid @enderror" name="platform_service_fee" type="number" min="0" step="1" value="{{ old('platform_service_fee', $settings['platform_service_fee']) }}">
                        @error('platform_service_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Biaya flat yang ditambahkan ke total bayar user saat checkout.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Komisi Vendor (%)</label>
                        <input class="form-control @error('platform_fee_percent') is-invalid @enderror" name="platform_fee_percent" type="number" min="0" max="100" step="0.01" value="{{ old('platform_fee_percent', $settings['platform_fee_percent']) }}">
                        @error('platform_fee_percent')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Persentase potongan platform dari pendapatan tiket vendor setelah diskon voucher.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <aside class="settings-side">
        <div class="card-surface p-4">
            <div class="small text-uppercase fw-semibold text-primary mb-2">Preview</div>
            <div class="fw-semibold mb-3">Akun yang tampil ke user</div>
            <div class="settings-preview-list">
                <div class="settings-preview-item">
                    <span>DANA</span>
                    <strong>{{ old('payment_dana_number', $settings['payment_dana_number']) }}</strong>
                </div>
                <div class="settings-preview-item">
                    <span>GoPay</span>
                    <strong>{{ old('payment_gopay_number', $settings['payment_gopay_number']) }}</strong>
                </div>
                <div class="settings-preview-item">
                    <span>ShopeePay</span>
                    <strong>{{ old('payment_shopeepay_number', $settings['payment_shopeepay_number']) }}</strong>
                </div>
                <div class="settings-preview-item">
                    <span>Bank</span>
                    <strong>{{ old('payment_bank_number', $settings['payment_bank_number']) }}</strong>
                </div>
                <div class="settings-preview-item">
                    <span>Service Fee</span>
                    <strong>Rp {{ number_format((int) old('platform_service_fee', $settings['platform_service_fee']), 0, ',', '.') }}</strong>
                </div>
                <div class="settings-preview-item">
                    <span>Komisi Vendor</span>
                    <strong>{{ rtrim(rtrim((string) old('platform_fee_percent', $settings['platform_fee_percent']), '0'), '.') }}%</strong>
                </div>
            </div>
        </div>

        <div class="card-surface p-4">
            <div class="small text-uppercase fw-semibold text-primary mb-2">Panduan</div>
            <div class="fw-semibold mb-3">Checklist sebelum simpan</div>
            <ul class="settings-checklist">
                <li><span class="settings-check-icon"><i class="bi bi-check2"></i></span><div><strong>Gunakan akun aktif</strong><div class="small text-muted">Nomor yang disimpan di sini langsung muncul di halaman bayar user.</div></div></li>
                <li><span class="settings-check-icon"><i class="bi bi-shield-check"></i></span><div><strong>Catatan transfer jelas</strong><div class="small text-muted">Bantu user mengisi berita transfer atau referensi transaksi dengan benar.</div></div></li>
                <li><span class="settings-check-icon"><i class="bi bi-wallet2"></i></span><div><strong>Konsisten antar metode</strong><div class="small text-muted">Pastikan nama akun dan nomor tujuan sesuai metode yang dipilih.</div></div></li>
                <li><span class="settings-check-icon"><i class="bi bi-cash-coin"></i></span><div><strong>Fee transparan</strong><div class="small text-muted">Service fee ditagihkan ke user, sedangkan komisi vendor dipotong dari pendapatan tiket yang sudah didiskon.</div></div></li>
            </ul>
            <div class="d-grid gap-2 mt-4">
                <button class="btn btn-primary" type="submit">Simpan Pengaturan</button>
                <a class="btn btn-outline-light" href="{{ route('admin.dashboard') }}">Kembali</a>
            </div>
        </div>
    </aside>
    </div>
</form>
@endsection
