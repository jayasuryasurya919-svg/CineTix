<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Eventix</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --bg:#050b1a; --text:#e8f1ff; --muted:#94a3b8; --accent:#38bdf8; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: "DM Sans", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 14% 18%, rgba(56, 189, 248, 0.2), transparent 35%),
                radial-gradient(circle at 86% 82%, rgba(99, 102, 241, 0.18), transparent 36%),
                linear-gradient(145deg, #030712, var(--bg));
            padding: 20px;
        }
        .card {
            width: min(640px, 100%);
            border-radius: 24px;
            padding: 30px;
            border: 1px solid rgba(148, 163, 184, 0.25);
            background: rgba(15, 23, 42, 0.72);
            box-shadow: 0 24px 60px rgba(2, 6, 23, 0.45);
            text-align: center;
        }
        .code {
            font-size: clamp(3.8rem, 10vw, 6.2rem);
            line-height: 1;
            margin: 0;
            letter-spacing: -0.03em;
            font-weight: 800;
            color: #7dd3fc;
        }
        h1 { margin: 10px 0 8px; font-size: clamp(1.3rem, 2.8vw, 2rem); }
        p { margin: 0; color: var(--muted); }
        .actions { margin-top: 24px; display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; }
        .btn {
            text-decoration: none;
            border-radius: 12px;
            padding: 10px 16px;
            font-weight: 700;
            border: 1px solid rgba(148, 163, 184, 0.28);
            color: var(--text);
            background: rgba(30, 41, 59, 0.65);
        }
        .btn.primary {
            color: #06202a;
            border: 0;
            background: linear-gradient(135deg, #7dd3fc, var(--accent));
        }
    </style>
</head>
<body>
    <main class="card">
        <p class="code">404</p>
        <h1>Halaman tidak ditemukan</h1>
        <p>URL yang Anda akses tidak tersedia atau sudah dipindahkan.</p>
        <div class="actions">
            <a href="{{ url('/') }}" class="btn primary">Kembali ke Beranda</a>
            <a href="{{ route('public.showtimes') }}" class="btn">Lihat Jadwal</a>
        </div>
    </main>
</body>
</html>
