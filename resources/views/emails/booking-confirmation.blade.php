<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pemesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .booking-details {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #666;
        }
        .value {
            color: #333;
        }
        .status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-paid {
            background: #d4edda;
            color: #155724;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 12px;
        }
        .button {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Konfirmasi Pemesanan</h1>
        <p>Terima kasih telah memesan tiket.</p>
    </div>

    <div class="content">
        @php
            $isWeddingInvitation = (bool) $event?->isWeddingEvent();
        @endphp
        <p>Halo <strong>{{ $pemesanan->nama_pemesan }}</strong>,</p>

        <p>{{ $isWeddingInvitation ? 'Undangan Anda telah berhasil dibuat. Berikut detail akses tamu Anda:' : 'Pemesanan Anda telah berhasil dibuat. Berikut detail pemesanan Anda:' }}</p>

        <div class="booking-details">
            <div class="detail-row">
                <span class="label">Kode Pemesanan:</span>
                <span class="value">#{{ $pemesanan->id }}</span>
            </div>

            @if($event)
            <div class="detail-row">
                <span class="label">Event:</span>
                <span class="value">{{ $event->judul }}</span>
            </div>
            @endif

            @if($studio)
            <div class="detail-row">
                <span class="label">Studio:</span>
                <span class="value">{{ $studio->nama }}</span>
            </div>
            @endif

            @if($jadwal)
            <div class="detail-row">
                <span class="label">Tanggal:</span>
                <span class="value">{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d F Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Waktu:</span>
                <span class="value">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai ?? 'Selesai' }}</span>
            </div>
            @endif

            <div class="detail-row">
                <span class="label">{{ $isWeddingInvitation ? 'Total Undangan:' : 'Total Tiket:' }}</span>
                <span class="value">{{ $pemesanan->total_tiket }} {{ $isWeddingInvitation ? 'undangan' : 'tiket' }}</span>
            </div>

            <div class="detail-row">
                <span class="label">{{ $isWeddingInvitation ? 'Biaya Akses:' : 'Total Harga:' }}</span>
                <span class="value">{{ $isWeddingInvitation ? 'Gratis' : 'Rp ' . number_format($pemesanan->total_harga, 0, ',', '.') }}</span>
            </div>

            <div class="detail-row">
                <span class="label">Status:</span>
                <span class="status status-{{ $pemesanan->status }}">{{ strtoupper($pemesanan->status) }}</span>
            </div>
            @if($isWeddingInvitation)
            <div class="detail-row">
                <span class="label">Email Tamu:</span>
                <span class="value">{{ $pemesanan->guest_email ?: '-' }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Verifikasi:</span>
                <span class="value">Password undangan dari penyelenggara</span>
            </div>
            @endif
        </div>

        @if($details && $details->count() > 0)
        <h3>{{ $isWeddingInvitation ? 'Detail Undangan:' : 'Detail Tiket:' }}</h3>
        <div class="booking-details">
            @foreach($details as $detail)
            <div class="detail-row">
                <span class="label">{{ $isWeddingInvitation ? 'Akses' : 'Tiket' }}</span>
                <span class="value">
                    {{ $detail->kelas ?? 'Regular' }} -
                    {{ $isWeddingInvitation ? 'Gratis' : 'Rp ' . number_format((int) ($detail->harga ?? 0), 0, ',', '.') }}
                </span>
            </div>
            @endforeach
        </div>
        @endif

        <div style="text-align: center;">
            <a href="{{ route('user.dashboard') }}" class="button">Lihat Dashboard</a>
        </div>

        <div class="footer">
            <p>Jika Anda memiliki pertanyaan, silakan hubungi kami.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
