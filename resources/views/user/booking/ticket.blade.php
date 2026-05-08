﻿<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Ticket #{{ $pemesanan->id }} - {{ $pemesanan->jadwal?->event?->judul ?? 'Event' }}</title>
    
    @php
        $event = $pemesanan->jadwal?->event;
        $template = $event?->ticket_template ?? 'classic';
        $primary = $event?->ticket_primary_color ?? '#2563eb';
        $secondary = $event?->ticket_secondary_color ?? '#0ea5e9';
        $accent = $event?->ticket_accent_color ?? '#60a5fa';
        $text = $event?->ticket_text_color ?? '#ffffff';
        $logo = $event?->ticket_logo_asset_url;
        $customCss = $event?->ticket_custom_css;
        $footerText = $event?->ticket_footer_text ?? 'Scan QR saat check-in';
        $verifyUrl = route('user.bookings.ticket', $pemesanan);
        
        // Template presets
        $templates = [
            'classic' => [
                'bg' => 'linear-gradient(145deg, #041225 0%, #071a33 42%, #0a2642 100%)',
                'ticketBg' => 'linear-gradient(126deg, rgba(16, 69, 130, 0.96), rgba(8, 30, 63, 0.98) 52%, rgba(6, 22, 46, 0.98))',
                'stubBg' => 'rgba(8, 27, 53, 0.62)',
            ],
            'modern' => [
                'bg' => 'linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%)',
                'ticketBg' => 'linear-gradient(135deg, rgba(26, 26, 46, 0.98), rgba(22, 33, 62, 0.98))',
                'stubBg' => 'rgba(15, 15, 15, 0.8)',
            ],
            'minimal' => [
                'bg' => 'linear-gradient(180deg, #f8fafc 0%, #e2e8f0 100%)',
                'ticketBg' => 'linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%)',
                'stubBg' => 'rgba(241, 245, 249, 0.9)',
            ],
            'dark' => [
                'bg' => 'linear-gradient(145deg, #000000 0%, #1a1a1a 50%, #0d0d0d 100%)',
                'ticketBg' => 'linear-gradient(145deg, rgba(26, 26, 26, 0.98), rgba(13, 13, 13, 0.98))',
                'stubBg' => 'rgba(0, 0, 0, 0.7)',
            ],
            'light' => [
                'bg' => 'linear-gradient(180deg, #ffffff 0%, #f8fafc 100%)',
                'ticketBg' => 'linear-gradient(180deg, #ffffff 0%, #f8fafc 100%)',
                'stubBg' => 'rgba(255, 255, 255, 0.95)',
            ],
        ];
        
        $currentTemplate = $templates[$template] ?? $templates['classic'];
        $isLight = in_array($template, ['minimal', 'light']);
        $textColor = $isLight ? '#1e293b' : $text;
        $mutedColor = $isLight ? '#64748b' : '#9db0d6';
        $lineColor = $isLight ? 'rgba(0,0,0,0.1)' : 'rgba(255,255,255,0.28)';
    @endphp
    
    <style>
        :root {
            --primary: {{ $primary }};
            --secondary: {{ $secondary }};
            --accent: {{ $accent }};
            --text: {{ $textColor }};
            --muted: {{ $mutedColor }};
            --line: {{ $lineColor }};
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "DM Sans", Arial, sans-serif;
            color: var(--text);
            background: {{ $currentTemplate['bg'] }};
            min-height: 100vh;
        }
        .wrap {
            max-width: 980px;
            margin: 24px auto;
            padding: 0 16px;
        }
        .ticket-hero {
            margin-bottom: 16px;
            padding: 22px 24px;
            border: 1px solid var(--line);
            border-radius: 24px;
            background:
                radial-gradient(circle at top right, {{ $secondary }}24, transparent 34%),
                {{ $isLight ? 'rgba(255,255,255,0.9)' : 'rgba(6, 18, 36, 0.68)' }};
            backdrop-filter: blur(8px);
            box-shadow: 0 22px 44px rgba(0, 6, 20, 0.2);
        }
        .ticket-hero-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
        }
        .ticket-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            border-radius: 999px;
            padding: 0.38rem 0.75rem;
            background: {{ $primary }}20;
            border: 1px solid {{ $primary }}35;
            color: var(--primary);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        .ticket-hero-copy {
            margin-top: 0.8rem;
            color: var(--muted);
            line-height: 1.65;
            max-width: 640px;
        }
        .ticket-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.85rem;
            margin-top: 1rem;
        }
        .ticket-summary-card {
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 0.9rem 1rem;
            background: {{ $isLight ? 'rgba(255,255,255,0.72)' : 'rgba(7, 26, 51, 0.45)' }};
        }
        .ticket-summary-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
            font-weight: 700;
        }
        .ticket-summary-value {
            margin-top: 0.35rem;
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--text);
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
            gap: 10px;
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 12px 14px;
            background: {{ $isLight ? 'rgba(255,255,255,0.86)' : 'rgba(6, 18, 36, 0.62)' }};
            backdrop-filter: blur(8px);
            box-shadow: 0 16px 30px rgba(0, 6, 20, 0.16);
        }
        .btns {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .btn {
            border: 1px solid var(--line);
            background: {{ $isLight ? 'rgba(255,255,255,0.9)' : 'rgba(7, 26, 51, 0.72)' }};
            color: var(--text);
            border-radius: 14px;
            padding: 9px 12px;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
            backdrop-filter: blur(4px);
        }
        .btn.primary {
            background: linear-gradient(120deg, var(--primary), var(--secondary));
            border: none;
            color: #fff;
        }
        .btn:hover {
            transform: translateY(-1px);
        }
        .ticket-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-top: 0.45rem;
        }
        .ticket-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 4px 9px;
            font-size: 11px;
            color: var(--muted);
            background: {{ $isLight ? 'rgba(255,255,255,0.9)' : 'rgba(7, 26, 51, 0.56)' }};
        }
        .ticket-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 1rem;
        }
        .ticket-side-panel {
            display: grid;
            gap: 1rem;
        }
        .ticket-side-card {
            border: 1px solid var(--line);
            border-radius: 22px;
            padding: 16px 18px;
            background: {{ $isLight ? 'rgba(255,255,255,0.88)' : 'rgba(6, 18, 36, 0.68)' }};
            backdrop-filter: blur(8px);
            box-shadow: 0 18px 34px rgba(0, 6, 20, 0.14);
        }
        .ticket-side-title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.8px;
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 8px;
        }
        .ticket-side-list {
            display: grid;
            gap: .75rem;
        }
        .ticket-side-item {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            font-size: 13px;
        }
        .ticket-side-item span:first-child {
            color: var(--muted);
        }
        .ticket-progress {
            display: grid;
            gap: .8rem;
        }
        .ticket-progress-step {
            display: flex;
            gap: .75rem;
            align-items: flex-start;
        }
        .ticket-progress-dot {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: {{ $primary }}24;
            border: 1px solid {{ $primary }}40;
            color: var(--primary);
            font-weight: 800;
            flex-shrink: 0;
        }
        .ticket {
            position: relative;
            border-radius: 28px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.75fr .95fr;
            min-height: 336px;
            box-shadow: 0 24px 48px rgba(0, 6, 20, 0.45);
            background: {{ $currentTemplate['ticketBg'] }};
            border: 1px solid var(--line);
        }
        .ticket::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 16% 20%, {{ $primary }}33, transparent 32%),
                radial-gradient(circle at 84% 76%, {{ $secondary }}33, transparent 30%),
                repeating-linear-gradient(-30deg, {{ $isLight ? 'rgba(0,0,0,0.02)' : 'rgba(255,255,255,0.03)' }}, {{ $isLight ? 'rgba(0,0,0,0.02)' : 'rgba(255,255,255,0.03)' }} 18px, transparent 18px, transparent 36px);
            pointer-events: none;
        }
        .main {
            position: relative;
            padding: 24px 24px 18px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .stub {
            position: relative;
            border-left: 2px dashed var(--line);
            padding: 20px 18px;
            background: {{ $currentTemplate['stubBg'] }};
        }
        .event-kicker {
            font-size: 11px;
            letter-spacing: 2.2px;
            text-transform: uppercase;
            color: var(--primary);
            font-weight: 700;
        }
        .event-title {
            font-size: 42px;
            line-height: .94;
            letter-spacing: 1px;
            margin: 0;
            font-weight: 800;
            text-transform: uppercase;
            color: var(--text);
            text-shadow: 0 4px 18px {{ $primary }}45;
        }
        .event-sub {
            font-size: 15px;
            color: var(--muted);
            font-weight: 600;
            margin-top: 2px;
        }
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px 14px;
            margin-top: auto;
        }
        .meta-item {
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 8px 10px;
            background: {{ $isLight ? 'rgba(255,255,255,0.7)' : 'rgba(5, 19, 39, 0.48)' }};
        }
        .meta-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--muted);
            margin-bottom: 3px;
        }
        .meta-value {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
        }
        .code {
            align-self: flex-start;
            border: 1px solid {{ $primary }}58;
            border-radius: 999px;
            padding: 5px 10px;
            font-size: 11px;
            letter-spacing: .5px;
            font-weight: 700;
            color: var(--primary);
            background: {{ $primary }}35;
        }
        .stub-title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.6px;
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 6px;
        }
        .stub-divider {
            margin: 12px 0;
            border: 0;
            border-top: 1px dashed var(--line);
        }
        .brand-mark {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            font-weight: 800;
            letter-spacing: .4px;
            color: var(--text);
        }
        @if($logo)
        .brand-mark img {
            width: 32px;
            height: 32px;
            object-fit: contain;
            border-radius: 6px;
        }
        @else
        .brand-mark::before {
            content: "";
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: linear-gradient(120deg, var(--secondary), var(--primary));
            box-shadow: 0 0 0 4px {{ $primary }}18;
        }
        @endif
        .stub-event {
            font-size: 18px;
            font-weight: 800;
            line-height: 1.05;
            margin: 0 0 10px;
            color: var(--text);
        }
        .qrbox {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 9px;
            text-align: center;
            background: {{ $isLight ? 'rgba(255,255,255,0.8)' : 'rgba(2, 16, 34, 0.48)' }};
            margin-bottom: 10px;
        }
        .qrbox img {
            width: 130px;
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            border: 1px solid var(--line);
            background: #fff;
            padding: 4px;
        }
        .qrnote {
            margin-top: 6px;
            font-size: 11px;
            color: var(--muted);
        }
        .price-tag {
            margin-top: 8px;
            border: 1px solid {{ $primary }}50;
            border-radius: 999px;
            text-align: center;
            padding: 7px 10px;
            background: {{ $primary }}34;
            font-size: 13px;
            font-weight: 700;
            color: var(--primary);
        }
        .custom-footer {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--line);
            font-size: 11px;
            color: var(--muted);
            text-align: center;
        }
        @media (max-width: 900px) {
            .wrap {
                margin: 14px auto;
                padding: 0 12px;
            }
            .ticket-hero-head {
                flex-direction: column;
            }
            .ticket-summary-grid {
                grid-template-columns: 1fr;
            }
            .topbar {
                flex-direction: column;
                align-items: stretch;
            }
            .btns {
                width: 100%;
                flex-direction: column;
            }
            .btns .btn {
                width: 100%;
                text-align: center;
            }
            .ticket { grid-template-columns: 1fr; }
            .stub { border-left: none; border-top: 2px dashed var(--line); }
            .event-title { font-size: 34px; }
            .meta-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 575.98px) {
            .ticket-hero,
            .ticket-side-card,
            .topbar,
            .ticket {
                border-radius: 16px;
            }
            .ticket-hero,
            .ticket-side-card {
                padding: 14px 15px;
            }
            .event-title {
                font-size: 28px;
            }
        }
        @media (min-width: 1100px) {
            .ticket-layout {
                grid-template-columns: minmax(0, 1fr) 280px;
                align-items: start;
            }
            .ticket-side-panel {
                position: sticky;
                top: 20px;
            }
        }
        @media print {
            @page {
                size: A4 landscape;
                margin: 8mm;
            }
            html, body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            body {
                margin: 0;
                background: {{ $isLight ? '#f8fafc' : '#061a34' }};
            }
            .wrap {
                margin: 0;
                max-width: 100%;
                padding: 0;
            }
            .topbar { display: none !important; }
            .ticket { border-radius: 14px; box-shadow: none; }
            .ticket {
                min-height: 0;
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
        {!! $customCss !!}
    </style>
</head>
<body>
<div class="wrap">
    @php
        $details = $pemesanan->detailPemesanans;
        $totalTickets = $details->count();
        $venueName = $pemesanan->jadwal?->studio?->venue?->nama ?? '-';
        $sessionDate = optional($pemesanan->jadwal?->tanggal)->format('d/m/Y') ?: '-';
        $sessionTime = $pemesanan->jadwal?->jam_mulai ?? '-';
    @endphp

    <div class="ticket-hero">
        <div class="ticket-hero-head">
            <div>
                <div class="ticket-kicker">
                    <i class="bi bi-patch-check-fill"></i>
                    E-Ticket Resmi
                </div>
                <h1 style="margin: 0.85rem 0 0.3rem; font-size: clamp(1.8rem, 4vw, 2.7rem); line-height: 1.05;">{{ $event?->judul ?? 'Eventix' }}</h1>
                <div style="font-weight: 700; color: var(--text);">Booking #{{ $pemesanan->id }} • {{ $totalTickets }} tiket aktif</div>
                <p class="ticket-hero-copy">Simpan tiket ini atau unduh versi PDF. QR di bawah akan dipakai untuk validasi saat check-in event.</p>
            </div>
            <div class="ticket-chip-row" style="margin-top: 0;">
                <span class="ticket-chip">Valid saat check-in</span>
                <span class="ticket-chip">{{ $sessionDate }}</span>
                <span class="ticket-chip">{{ $sessionTime }}</span>
            </div>
        </div>
        <div class="ticket-summary-grid">
            <div class="ticket-summary-card">
                <div class="ticket-summary-label">Venue</div>
                <div class="ticket-summary-value">{{ $venueName }}</div>
            </div>
            <div class="ticket-summary-card">
                <div class="ticket-summary-label">Tanggal Sesi</div>
                <div class="ticket-summary-value">{{ $sessionDate }}</div>
            </div>
            <div class="ticket-summary-card">
                <div class="ticket-summary-label">Jam Mulai</div>
                <div class="ticket-summary-value">{{ $sessionTime }}</div>
            </div>
        </div>
    </div>

    <div class="topbar">
        <div>
            <strong>{{ $event?->judul ?? 'Eventix' }} E-Ticket</strong>
            <div class="ticket-chip-row">
                <span class="ticket-chip">Booking #{{ $pemesanan->id }}</span>
                <span class="ticket-chip">{{ $pemesanan->detailPemesanans->count() }} tiket</span>
                <span class="ticket-chip">Valid saat check-in</span>
            </div>
        </div>
        <div class="btns">
            <a class="btn" href="{{ route('user.bookings.show', $pemesanan) }}">Kembali</a>
            <a class="btn" href="{{ route('user.bookings.ticket.pdf', $pemesanan) }}">Mode PDF</a>
            <button class="btn primary" type="button" onclick="window.print()">Print / Save PDF</button>
        </div>
    </div>

    <div class="ticket-layout">
    <div>
    @foreach($details as $index => $detail)
        @php
            $ticketNumber = $index + 1;
            $individualTicketCode = 'EVX-' . strtoupper(substr(sha1((string) $pemesanan->id . '|' . (string) $detail->id . '|' . (string) $detail->created_at), 0, 10));
            $individualQrPayload = implode('|', [
                'eventix-ticket',
                'booking:' . $pemesanan->id,
                'detail:' . $detail->id,
                'code:' . $individualTicketCode,
                'verify:' . $verifyUrl,
            ]);
            $individualQrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=280x280&data=' . urlencode($individualQrPayload);
        @endphp

        <section class="ticket">
            <div class="main">
                <div class="event-kicker">{{ $event?->judul ?? 'Event' }} Live Pass</div>
                <h1 class="event-title">{{ $pemesanan->jadwal?->event?->judul ?? 'Event' }}</h1>
                <div class="event-sub">Admit One • Valid For Scheduled Session</div>
                <span class="code">{{ $individualTicketCode }}</span>

                <div class="meta-grid">
                    <div class="meta-item">
                        <div class="meta-label">Pemesan</div>
                        <div class="meta-value">{{ $pemesanan->nama_pemesan }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">No. HP</div>
                        <div class="meta-value">{{ $pemesanan->no_hp }}</div>
                    </div>
                    @if ($pemesanan->isWeddingInvitation())
                        <div class="meta-item">
                            <div class="meta-label">Email Tamu</div>
                            <div class="meta-value">{{ $pemesanan->guest_email ?: '-' }}</div>
                        </div>
                        <div class="meta-item">
                            <div class="meta-label">Verifikasi</div>
                            <div class="meta-value">Password undangan penyelenggara</div>
                        </div>
                    @endif
                    <div class="meta-item">
                        <div class="meta-label">Venue / Studio</div>
                        <div class="meta-value">
                            {{ $pemesanan->jadwal?->studio?->venue?->nama ?? '-' }}
                            @if ($pemesanan->jadwal?->studio?->nama)
                                - {{ $pemesanan->jadwal?->studio?->nama }}
                            @endif
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Tanggal & Jam</div>
                        <div class="meta-value">
                            {{ optional($pemesanan->jadwal?->tanggal)->format('d/m/Y') }}
                            {{ $pemesanan->jadwal?->jam_mulai ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

            <aside class="stub">
                <div class="brand-mark">
                    @if($logo)
                        <img src="{{ $logo }}" alt="Logo">
                    @endif
                    {{ $event?->judul ?? 'Eventix' }}
                </div>
                <div class="stub-title">Event Ticket</div>
                <h2 class="stub-event">{{ $pemesanan->jadwal?->event?->judul ?? 'Event' }}</h2>
                <div class="qrbox">
                    <img src="{{ $individualQrUrl }}" alt="QR Ticket {{ $individualTicketCode }}">
                    <div class="qrnote">{{ $footerText }}</div>
                </div>
                <hr class="stub-divider">
                <div class="meta-label">Kelas</div>
                <div class="meta-value">{{ $detail->kelas ?? 'Regular' }}</div>
                <div class="meta-label" style="margin-top:8px;">Tiket</div>
                <div class="meta-value">{{ $ticketNumber }} / {{ $totalTickets }}</div>
                <div class="price-tag">Rp {{ number_format((int) $detail->harga, 0, ',', '.') }}</div>
                @if($event?->ticket_footer_text)
                    <div class="custom-footer">{{ $event->ticket_footer_text }}</div>
                @endif
            </aside>
        </section>

        @if(!$loop->last)
            <div style="page-break-after: always; margin: 20px 0; text-align: center; color: var(--muted);">
                <hr style="border: 1px dashed var(--line); margin: 30px 0;">
            </div>
        @endif
    @endforeach
    </div>

    <aside class="ticket-side-panel">
        <div class="ticket-side-card">
            <div class="ticket-side-title">Status Tiket</div>
            <div class="fw-bold" style="font-size:18px;">Siap digunakan</div>
            <div class="small" style="color:var(--muted); margin-top:4px;">Tunjukkan QR code ini saat check-in di venue untuk validasi masuk.</div>
            <div class="ticket-side-list" style="margin-top:14px;">
                <div class="ticket-side-item">
                    <span>Booking ID</span>
                    <strong>#{{ $pemesanan->id }}</strong>
                </div>
                <div class="ticket-side-item">
                    <span>Metode bayar</span>
                    <strong>{{ $pemesanan->payment_method_label }}</strong>
                </div>
                <div class="ticket-side-item">
                    <span>Total</span>
                    <strong>Rp {{ number_format((int) $pemesanan->total_harga, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        <div class="ticket-side-card">
            <div class="ticket-side-title">Alur Masuk</div>
            <div class="ticket-progress">
                <div class="ticket-progress-step">
                    <span class="ticket-progress-dot">1</span>
                    <div>
                        <div class="fw-semibold">Buka tiket saat tiba</div>
                        <div class="small" style="color:var(--muted);">Pastikan brightness layar cukup terang agar QR mudah dipindai.</div>
                    </div>
                </div>
                <div class="ticket-progress-step">
                    <span class="ticket-progress-dot">2</span>
                        <div>
                            <div class="fw-semibold">Scan oleh petugas</div>
                            <div class="small" style="color:var(--muted);">{{ $pemesanan->isWeddingInvitation() ? 'Petugas venue akan memvalidasi QR undangan yang dibuat dari kata sandi resmi penyelenggara.' : 'Petugas venue akan memvalidasi kode tiket dan nama pemesan.' }}</div>
                        </div>
                    </div>
                <div class="ticket-progress-step">
                    <span class="ticket-progress-dot">3</span>
                    <div>
                        <div class="fw-semibold">Nikmati event</div>
                        <div class="small" style="color:var(--muted);">Simpan halaman ini jika sewaktu-waktu diperlukan untuk pengecekan ulang.</div>
                    </div>
                </div>
            </div>
        </div>
    </aside>
    </div>
</div>

@if (!empty($printMode))
    <script>
        window.addEventListener('load', () => window.print());
    </script>
@endif
</body>
</html>
