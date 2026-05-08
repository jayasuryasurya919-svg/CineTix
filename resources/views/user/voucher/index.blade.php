@extends('user.layouts.app')

@section('content')
<style>
    .voucher-head,
    .voucher-claim-card,
    .voucher-card {
        border: 1px solid rgba(148, 163, 184, 0.16);
        border-radius: 24px;
        background: linear-gradient(180deg, rgba(255,255,255,.94), rgba(255,255,255,.84));
        box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
    }
    .voucher-head {
        padding: 24px;
        margin-bottom: 14px;
        background:
            radial-gradient(circle at top right, rgba(59, 130, 246, 0.08), transparent 34%),
            linear-gradient(150deg, color-mix(in srgb, var(--ct-surface) 98%, #1d4ed8 2%), var(--ct-surface));
    }
    .voucher-kicker {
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
    .voucher-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.85rem;
        margin-top: 1rem;
    }
    .voucher-summary-card {
        border-radius: 20px;
        padding: 0.9rem 1rem;
        border: 1px solid rgba(148, 163, 184, 0.16);
        background: color-mix(in srgb, var(--ct-surface-2) 98%, #1d4ed8 2%);
    }
    .voucher-summary-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--ct-muted);
        font-weight: 700;
    }
    .voucher-summary-value {
        margin-top: 0.35rem;
        font-size: 1.02rem;
        font-weight: 800;
        color: var(--ct-text);
    }
    .voucher-claim-card {
        padding: 24px;
        margin-bottom: 18px;
        background:
            radial-gradient(circle at top right, rgba(14, 165, 233, 0.08), transparent 32%),
            color-mix(in srgb, var(--ct-surface) 98%, #0ea5e9 2%);
    }
    .voucher-claim-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .voucher-claim-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border-radius: 999px;
        padding: 0.42rem 0.72rem;
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--ct-primary);
        background: rgba(59, 130, 246, 0.1);
        border: 1px solid rgba(59, 130, 246, 0.18);
    }
    .voucher-toolbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.8rem;
        margin-bottom: 1rem;
    }
    .voucher-toolbar-copy {
        color: var(--ct-muted);
        font-size: 0.9rem;
    }
    .voucher-card {
        position: relative;
        overflow: hidden;
        padding: 20px;
        height: 100%;
        transition: all 0.22s ease;
        background:
            radial-gradient(circle at top right, rgba(59, 130, 246, 0.08), transparent 32%),
            linear-gradient(155deg, color-mix(in srgb, var(--ct-surface) 98%, #1d4ed8 2%), var(--ct-surface));
    }
    .voucher-card:hover {
        transform: translateY(-5px);
        border-color: rgba(148, 163, 184, 0.24);
    }
    .voucher-card::after {
        content: "";
        position: absolute;
        right: -24px;
        bottom: -30px;
        width: 100px;
        height: 100px;
        border-radius: 999px;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.12), transparent 68%);
        pointer-events: none;
    }
    .voucher-type-badge {
        font-size: 0.72rem;
        letter-spacing: 0.04em;
    }
    .voucher-empty {
        text-align: center;
        padding: 3rem 1rem;
    }
    .voucher-code {
        font-family: monospace;
        font-weight: 700;
        letter-spacing: 0.03em;
    }
    .voucher-value {
        color: #2563eb;
        font-weight: 700;
    }
    [data-theme="dark"] .voucher-value {
        color: #7dd3fc;
    }
    @media (max-width: 768px) {
        .voucher-head,
        .voucher-claim-card,
        .voucher-card {
            border-radius: 16px;
        }
        .voucher-head {
            padding: 16px;
        }
        .voucher-summary {
            grid-template-columns: 1fr;
        }
        .voucher-claim-head,
        .voucher-toolbar {
            flex-direction: column;
            align-items: flex-start;
        }
        .voucher-claim-form {
            flex-direction: column;
        }
        .voucher-claim-form .form-control {
            width: 100%;
        }
        .voucher-claim-form .btn {
            width: 100%;
        }
    }
</style>

@php
    $voucherCount = $vouchers->total();
@endphp

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="voucher-head d-flex justify-content-between align-items-center">
            <div>
                <div class="voucher-kicker">
                    <i class="bi bi-gift"></i>
                    Rewards & Promo
                </div>
                <h1 class="section-title h3 mb-1">Voucher Saya</h1>
                <p class="text-muted mb-0">Klaim dan gunakan voucher untuk diskon tiket.</p>
                <div class="voucher-summary">
                    <div class="voucher-summary-card">
                        <div class="voucher-summary-label">Voucher Tersedia</div>
                        <div class="voucher-summary-value">{{ number_format($voucherCount) }} promo aktif</div>
                    </div>
                    <div class="voucher-summary-card">
                        <div class="voucher-summary-label">Aksi Cepat</div>
                        <div class="voucher-summary-value">Klaim lalu pakai saat checkout</div>
                    </div>
                    <div class="voucher-summary-card">
                        <div class="voucher-summary-label">Benefit</div>
                        <div class="voucher-summary-value">Potongan harga otomatis</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="voucher-claim-card">
            <div class="voucher-claim-head">
                <div>
                    <h5 class="mb-1"><i class="bi bi-ticket-perforated me-2"></i>Klaim Voucher</h5>
                    <div class="text-muted small">Masukkan kode promo untuk menambahkan voucher ke akun Anda.</div>
                </div>
                <span class="voucher-claim-badge">
                    <i class="bi bi-lightning-charge"></i>
                    Proses cepat
                </span>
            </div>
            <form method="post" action="{{ route('user.vouchers.claim') }}" class="d-flex gap-2 voucher-claim-form">
                @csrf
                <input type="text" name="code" class="form-control" placeholder="Masukkan kode voucher..." required>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Klaim
                </button>
            </form>
        </div>

        <div class="voucher-toolbar">
            <h5 class="mb-0">Voucher Tersedia</h5>
            <div class="voucher-toolbar-copy">Gunakan voucher saat checkout untuk mendapat potongan otomatis.</div>
        </div>
        <div class="row g-3">
            @forelse($vouchers as $voucher)
                <div class="col-md-6 col-lg-4">
                    <div class="voucher-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-primary voucher-type-badge">{{ strtoupper($voucher->type) }}</span>
                            @if($voucher->value >= 100)
                                <span class="h5 mb-0 voucher-value">Rp {{ number_format($voucher->value, 0, ',', '.') }}</span>
                            @else
                                <span class="h5 mb-0 voucher-value">{{ $voucher->value }}%</span>
                            @endif
                        </div>
                        <h5 class="card-title mb-1">{{ $voucher->name }}</h5>
                        <p class="text-muted small mb-2">Kode: <span class="voucher-code">{{ $voucher->code }}</span></p>
                        @if($voucher->description)
                            <p class="text-muted small mb-2">{{ $voucher->description }}</p>
                        @endif
                        <div class="small text-muted">
                            <i class="bi bi-clock me-1"></i>Berlaku sampai: {{ $voucher->valid_until->format('d M Y') }}
                        </div>
                        @if($voucher->min_purchase)
                            <div class="small text-muted">
                                <i class="bi bi-cart me-1"></i>Min. pembelian: Rp {{ number_format($voucher->min_purchase, 0, ',', '.') }}
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="glass-card voucher-empty text-muted">
                        <i class="bi bi-ticket-perforated fs-1 d-block mb-3"></i>
                        <p class="mb-0">Belum ada voucher tersedia.</p>
                    </div>
                </div>
            @endforelse
        </div>

        @if($vouchers->hasPages())
            <div class="mt-4">
                {{ $vouchers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

