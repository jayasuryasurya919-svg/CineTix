@extends('user.layouts.app')

@section('content')
<style>
    .policy-shell {
        display: grid;
        gap: 1.1rem;
    }
    .policy-hero,
    .policy-card,
    .policy-nav {
        border: 1px solid var(--ct-border);
        border-radius: 22px;
        background: var(--ct-surface);
        box-shadow: 0 14px 34px rgba(2, 6, 23, 0.12);
    }
    .policy-hero {
        overflow: hidden;
        padding: clamp(1.3rem, 2vw, 2rem);
        background:
            radial-gradient(circle at top right, rgba(14, 165, 233, 0.12), transparent 28%),
            radial-gradient(circle at top left, rgba(59, 130, 246, 0.12), transparent 24%),
            linear-gradient(145deg, color-mix(in srgb, var(--ct-surface) 94%, #1d4ed8 6%), var(--ct-surface));
    }
    .policy-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        border-radius: 999px;
        padding: 0.38rem 0.82rem;
        background: rgba(59, 130, 246, 0.1);
        border: 1px solid rgba(96, 165, 250, 0.18);
        color: var(--ct-primary);
        font-size: 0.74rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        font-weight: 700;
    }
    .policy-title {
        margin: 0.9rem 0 0.55rem;
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 4vw, 3rem);
        line-height: 1.04;
    }
    .policy-copy {
        max-width: 720px;
        color: var(--ct-muted);
        font-size: 1rem;
        margin-bottom: 0;
    }
    .policy-meta {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.85rem;
        margin-top: 1.2rem;
    }
    .policy-meta-card {
        border-radius: 16px;
        padding: 0.9rem 1rem;
        border: 1px solid rgba(96, 165, 250, 0.14);
        background: color-mix(in srgb, var(--ct-surface-2) 96%, #1d4ed8 4%);
    }
    .policy-meta-label {
        display: block;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--ct-muted);
        font-weight: 700;
    }
    .policy-meta-value {
        display: block;
        margin-top: 0.35rem;
        font-size: 1rem;
        font-weight: 800;
        color: var(--ct-text);
    }
    .policy-nav {
        padding: 0.95rem 1rem;
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        align-items: center;
        justify-content: space-between;
    }
    .policy-nav-copy {
        color: var(--ct-muted);
        font-size: 0.9rem;
    }
    .policy-nav-links {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
    }
    .policy-anchor {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.48rem 0.8rem;
        border-radius: 999px;
        border: 1px solid rgba(59, 130, 246, 0.16);
        background: rgba(59, 130, 246, 0.08);
        color: var(--ct-primary);
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 700;
    }
    .policy-card {
        padding: 1.2rem 1.2rem 1rem;
    }
    .policy-card h2 {
        margin-bottom: 0.55rem;
        font-size: 1.25rem;
    }
    .policy-card p,
    .policy-card li {
        color: var(--ct-muted);
        line-height: 1.7;
    }
    .policy-list {
        margin: 0;
        padding-left: 1.15rem;
    }
    .policy-support {
        display: flex;
        flex-wrap: wrap;
        gap: 0.85rem;
        margin-top: 1rem;
    }
    .policy-support-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        border-radius: 999px;
        padding: 0.46rem 0.8rem;
        border: 1px solid rgba(96, 165, 250, 0.14);
        background: color-mix(in srgb, var(--ct-surface-2) 96%, #1d4ed8 4%);
        color: var(--ct-text);
        text-decoration: none;
        font-size: 0.84rem;
        font-weight: 600;
    }
    @media (max-width: 768px) {
        .policy-meta {
            grid-template-columns: 1fr;
        }
        .policy-nav {
            align-items: flex-start;
        }
        .policy-nav-links {
            width: 100%;
            flex-direction: column;
        }
        .policy-anchor {
            width: 100%;
            justify-content: center;
        }
    }
    @media (max-width: 575.98px) {
        .policy-hero,
        .policy-card,
        .policy-nav {
            border-radius: 16px;
        }
        .policy-hero,
        .policy-card {
            padding: 1rem;
        }
        .policy-nav {
            padding: 0.9rem;
        }
        .policy-title {
            font-size: 1.45rem;
            line-height: 1.16;
        }
        .policy-copy,
        .policy-card p,
        .policy-card li {
            font-size: 0.9rem;
        }
    }
</style>

<div class="policy-shell">
    <section class="policy-hero">
        <span class="policy-kicker"><i class="bi bi-shield-check"></i> Privacy & Support</span>
        <h1 class="policy-title">Kebijakan dan panduan penting untuk pengguna Eventix.</h1>
        <p class="policy-copy">Halaman ini merangkum cara kami menangani data akun, aturan penggunaan platform, dan alur transaksi supaya proses booking tiket terasa lebih jelas dari awal.</p>

        <div class="policy-meta">
            <div class="policy-meta-card">
                <span class="policy-meta-label">Fokus</span>
                <span class="policy-meta-value">Akun, privasi, dan transaksi</span>
            </div>
            <div class="policy-meta-card">
                <span class="policy-meta-label">Cakupan</span>
                <span class="policy-meta-value">Pengguna publik dan user login</span>
            </div>
            <div class="policy-meta-card">
                <span class="policy-meta-label">Bantuan</span>
                <span class="policy-meta-value">Dukungan via email dan admin event</span>
            </div>
        </div>
    </section>

    <section class="policy-nav">
        <div class="policy-nav-copy">Lompat langsung ke bagian yang ingin Anda cek sebelum mendaftar, memesan tiket, atau menghubungi tim support.</div>
        <div class="policy-nav-links">
            <a class="policy-anchor" href="#privacy"><i class="bi bi-lock"></i>Kebijakan Privasi</a>
            <a class="policy-anchor" href="#terms"><i class="bi bi-file-earmark-text"></i>Syarat & Ketentuan</a>
            <a class="policy-anchor" href="#transactions"><i class="bi bi-credit-card"></i>Kebijakan Transaksi</a>
        </div>
    </section>

    <section class="policy-card" id="privacy">
        <h2>Kebijakan Privasi</h2>
        <p>Eventix menggunakan data dasar seperti nama, email, nomor kontak, dan riwayat booking untuk memproses akun, mengirim notifikasi penting, serta menampilkan e-ticket dan status pembayaran Anda.</p>
        <ul class="policy-list">
            <li>Data akun dipakai untuk autentikasi, riwayat booking, notifikasi sistem, dan proses verifikasi pembayaran.</li>
            <li>Informasi pembayaran hanya digunakan untuk kebutuhan konfirmasi transaksi dan tidak ditampilkan secara publik.</li>
            <li>Data event favorit, voucher, dan notifikasi membantu kami menjaga pengalaman user tetap relevan di dashboard Anda.</li>
        </ul>
    </section>

    <section class="policy-card" id="terms">
        <h2>Syarat & Ketentuan</h2>
        <p>Dengan membuat akun atau menggunakan fitur booking di Eventix, Anda setuju untuk memberikan data yang benar, menjaga keamanan akun sendiri, dan mengikuti aturan yang berlaku pada tiap event serta venue.</p>
        <ul class="policy-list">
            <li>Akun tidak boleh dipakai untuk aktivitas penipuan, spam, manipulasi booking, atau penyalahgunaan voucher.</li>
            <li>Ketersediaan kursi, jadwal, harga, dan status event mengikuti data terbaru yang aktif pada sistem.</li>
            <li>Admin berhak meninjau dan menolak bukti pembayaran, review, atau akses admin yang tidak memenuhi ketentuan platform.</li>
        </ul>
    </section>

    <section class="policy-card" id="transactions">
        <h2>Kebijakan Transaksi</h2>
        <p>Pembayaran tiket dilakukan melalui metode yang tersedia pada halaman checkout. User perlu memastikan nominal, metode bayar, dan bukti transfer sesuai agar verifikasi berjalan lancar.</p>
        <ul class="policy-list">
            <li>Status booking dapat menunggu verifikasi sampai admin menyetujui pembayaran yang masuk.</li>
            <li>Jika bukti pembayaran ditolak, user dapat mengunggah ulang bukti yang lebih jelas selama booking masih aktif.</li>
            <li>Perubahan atau kendala jadwal mengikuti kebijakan event dan akan diinformasikan melalui notifikasi di akun Anda bila diperlukan.</li>
        </ul>

        <div class="policy-support">
            <a class="policy-support-chip" href="mailto:support@eventix.test"><i class="bi bi-envelope"></i>support@eventix.test</a>
            <span class="policy-support-chip"><i class="bi bi-headset"></i>Hubungi admin event sebelum sesi dimulai bila perlu bantuan cepat</span>
        </div>
    </section>
</div>
@endsection
