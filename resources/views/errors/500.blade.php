<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Eventix</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --bg:#13070b; --text:#fff1f2; --muted:#fecdd3; --accent:#fb7185; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: "DM Sans", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 16% 18%, rgba(251, 113, 133, 0.18), transparent 35%),
                radial-gradient(circle at 84% 82%, rgba(244, 63, 94, 0.16), transparent 36%),
                linear-gradient(145deg, #1f0a12, var(--bg));
            padding: 20px;
        }
        .card {
            width: min(640px, 100%);
            border-radius: 24px;
            padding: 30px;
            border: 1px solid rgba(251, 113, 133, 0.32);
            background: rgba(58, 18, 30, 0.6);
            box-shadow: 0 24px 60px rgba(28, 8, 16, 0.45);
            text-align: center;
        }
        .code {
            font-size: clamp(3.8rem, 10vw, 6.2rem);
            line-height: 1;
            margin: 0;
            letter-spacing: -0.03em;
            font-weight: 800;
            color: #fda4af;
        }
        h1 { margin: 10px 0 8px; font-size: clamp(1.3rem, 2.8vw, 2rem); }
        p { margin: 0; color: var(--muted); }
        .actions { margin-top: 24px; display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; }
        .btn {
            text-decoration: none;
            border-radius: 12px;
            padding: 10px 16px;
            font-weight: 700;
            border: 1px solid rgba(251, 113, 133, 0.32);
            color: var(--text);
            background: rgba(127, 29, 29, 0.35);
        }
        .btn.primary {
            color: #3f0b1b;
            border: 0;
            background: linear-gradient(135deg, #fda4af, var(--accent));
        }
    </style>
</head>
<body>
    <main class="card">
        <p class="code">500</p>
        <h1>Server sedang bermasalah</h1>
        <p>Terjadi kesalahan internal. Silakan muat ulang beberapa saat lagi.</p>
        <div class="actions">
            <a href="{{ url('/') }}" class="btn primary">Kembali ke Beranda</a>
            <a href="{{ url()->current() }}" class="btn">Coba Lagi</a>
        </div>
    </main>
</body>
</html>
