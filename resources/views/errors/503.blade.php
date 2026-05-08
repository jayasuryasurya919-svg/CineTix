<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>503 - Eventix</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --bg:#04131b; --text:#e6fbff; --muted:#a5f3fc; --accent:#22d3ee; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: "DM Sans", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 16% 18%, rgba(34, 211, 238, 0.2), transparent 35%),
                radial-gradient(circle at 84% 82%, rgba(6, 182, 212, 0.2), transparent 36%),
                linear-gradient(145deg, #031017, var(--bg));
            padding: 20px;
        }
        .card {
            width: min(640px, 100%);
            border-radius: 24px;
            padding: 30px;
            border: 1px solid rgba(34, 211, 238, 0.35);
            background: rgba(8, 36, 47, 0.62);
            box-shadow: 0 24px 60px rgba(4, 20, 26, 0.48);
            text-align: center;
        }
        .code {
            font-size: clamp(3.8rem, 10vw, 6.2rem);
            line-height: 1;
            margin: 0;
            letter-spacing: -0.03em;
            font-weight: 800;
            color: #67e8f9;
        }
        h1 { margin: 10px 0 8px; font-size: clamp(1.3rem, 2.8vw, 2rem); }
        p { margin: 0; color: var(--muted); }
        .notice {
            margin-top: 14px;
            font-size: 0.95rem;
            opacity: 0.95;
        }
        .actions { margin-top: 24px; display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; }
        .btn {
            text-decoration: none;
            border-radius: 12px;
            padding: 10px 16px;
            font-weight: 700;
            border: 1px solid rgba(34, 211, 238, 0.36);
            color: var(--text);
            background: rgba(8, 47, 73, 0.45);
        }
        .btn.primary {
            color: #053142;
            border: 0;
            background: linear-gradient(135deg, #67e8f9, var(--accent));
        }
    </style>
</head>
<body>
    <main class="card">
        <p class="code">503</p>
        <h1>Eventix sedang maintenance</h1>
        <p>Sistem sedang dalam perawatan untuk peningkatan layanan.</p>
        <p class="notice">Silakan coba lagi dalam beberapa menit.</p>
        <div class="actions">
            <a href="{{ url('/') }}" class="btn primary">Kembali ke Beranda</a>
        </div>
    </main>
</body>
</html>
