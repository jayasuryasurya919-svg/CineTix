<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineTix — Platform Pemesanan Tiket Event</title>
    <link rel="icon" href="{{ asset('images/logo-eventix-brand.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:#060810;--surface:rgba(255,255,255,.042);--border:rgba(255,255,255,.09);
            --border-hi:rgba(255,255,255,.22);--text:#eef2ff;--muted:#7e8fb5;
            --accent:#6d8eff;--accent2:#c084fc;--glow-a:rgba(109,142,255,.22);
            --glow-b:rgba(192,132,252,.16);--t:.26s cubic-bezier(.16,1,.3,1);
        }
        [data-theme="light"] {
            --bg:#f5f7fe;--surface:rgba(255,255,255,.88);--border:rgba(15,23,66,.10);
            --border-hi:rgba(109,142,255,.35);--text:#0c1030;--muted:#5060a0;
            --accent:#3b5ce6;--accent2:#7c3aed;--glow-a:rgba(59,92,230,.12);--glow-b:rgba(124,58,237,.08);
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{min-height:100svh;font-family:'Outfit',system-ui,sans-serif;background:var(--bg);color:var(--text);overflow-x:hidden;transition:background var(--t),color var(--t)}
        .atm{position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden}
        .atm-orb{position:absolute;border-radius:50%;filter:blur(90px);opacity:.55}
        .atm-orb-1{width:60vw;height:60vw;background:radial-gradient(circle,rgba(109,142,255,.28) 0%,transparent 70%);top:-20vw;left:-15vw;animation:orb 18s ease-in-out infinite alternate}
        .atm-orb-2{width:50vw;height:50vw;background:radial-gradient(circle,rgba(192,132,252,.22) 0%,transparent 70%);bottom:-15vw;right:-10vw;animation:orb 22s ease-in-out infinite alternate-reverse}
        .atm-orb-3{width:35vw;height:35vw;background:radial-gradient(circle,rgba(245,207,31,.10) 0%,transparent 70%);top:35%;left:55%;animation:orb 14s ease-in-out infinite alternate}
        .atm-grid{position:absolute;inset:0;background-image:linear-gradient(var(--border) 1px,transparent 1px),linear-gradient(90deg,var(--border) 1px,transparent 1px);background-size:56px 56px;opacity:.38}
        @keyframes orb{from{transform:translate(0,0) scale(1)}to{transform:translate(3vw,4vh) scale(1.06)}}
        [data-theme="light"] .atm-grid{opacity:.14}[data-theme="light"] .atm-orb{opacity:.35}
        .wrapper{position:relative;z-index:1;min-height:100svh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:clamp(20px,5vw,60px) clamp(16px,4vw,48px);gap:36px}
        .theme-btn{position:fixed;top:20px;right:20px;z-index:100;width:44px;height:44px;border-radius:50%;border:1px solid var(--border-hi);background:var(--surface);color:var(--text);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:18px;backdrop-filter:blur(16px);transition:all var(--t)}
        .theme-btn:hover{transform:scale(1.10);border-color:var(--accent)}
        .brand-bar{display:flex;align-items:center;gap:14px;animation:up .7s .05s both}
        .brand-logo-img{height:36px;width:auto;object-fit:contain;display:block}
        [data-theme="light"] .brand-logo-img{filter:invert(16%) sepia(18%) saturate(1516%) hue-rotate(307deg) brightness(92%) contrast(91%)}
        .brand-sep{width:1px;height:24px;background:var(--border-hi)}
        .brand-tagline{font-size:.77rem;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:var(--muted)}
        .card{width:min(780px,100%);background:var(--surface);border:1px solid var(--border);border-radius:26px;backdrop-filter:blur(28px) saturate(160%);-webkit-backdrop-filter:blur(28px) saturate(160%);padding:clamp(32px,5vw,60px) clamp(24px,5vw,56px);position:relative;overflow:hidden;animation:up .7s .1s both;box-shadow:0 0 0 1px rgba(255,255,255,.04),0 40px 100px rgba(0,0,0,.38),0 0 80px var(--glow-a)}
        [data-theme="light"] .card{box-shadow:0 4px 32px var(--glow-a),0 24px 72px rgba(12,16,48,.10),inset 0 1px 0 rgba(255,255,255,.95)}
        .card::before{content:'';position:absolute;top:0;left:10%;right:10%;height:1px;background:linear-gradient(90deg,transparent,var(--accent),var(--accent2),transparent);opacity:.75}
        .card::after{content:'';position:absolute;top:-80px;right:-80px;width:240px;height:240px;border-radius:50%;background:radial-gradient(circle,rgba(192,132,252,.14),transparent 70%);pointer-events:none}
        .eyebrow{display:inline-flex;align-items:center;gap:8px;padding:6px 14px;border-radius:999px;border:1px solid rgba(109,142,255,.30);background:rgba(109,142,255,.10);font-size:.74rem;font-weight:700;letter-spacing:.10em;text-transform:uppercase;color:var(--accent);margin-bottom:20px;animation:up .7s .15s both}
        .eyebrow-dot{width:6px;height:6px;border-radius:50%;background:var(--accent);box-shadow:0 0 7px var(--accent);animation:blink 2.4s ease infinite}
        @keyframes blink{0%,100%{opacity:1}50%{opacity:.4}}
        h1{font-family:'Instrument Serif',Georgia,serif;font-size:clamp(1.9rem,5vw,3.1rem);font-weight:400;font-style:italic;line-height:1.10;letter-spacing:-.01em;margin-bottom:14px;animation:up .7s .18s both}
        [data-theme="dark"] h1{background:linear-gradient(135deg,#eef2ff 30%,#c4b5fd 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        [data-theme="light"] h1{background:linear-gradient(135deg,#0c1030 20%,#3b5ce6 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        .subtitle{font-size:clamp(.91rem,2vw,1.05rem);color:var(--muted);line-height:1.65;max-width:440px;animation:up .7s .21s both}
        .divider{width:100%;height:1px;background:linear-gradient(90deg,transparent,var(--border-hi),transparent);margin:30px 0;animation:up .7s .24s both}
        .actions{display:grid;grid-template-columns:1fr 1fr;gap:11px;animation:up .7s .28s both}
        @media(max-width:440px){.actions{grid-template-columns:1fr}}
        .btn{text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:9px;border-radius:14px;padding:13px 20px;font-family:'Outfit',sans-serif;font-size:.9rem;font-weight:600;border:1px solid var(--border-hi);color:var(--text);background:var(--surface);position:relative;overflow:hidden;transition:all var(--t)}
        .btn::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,.06),transparent);opacity:0;transition:opacity var(--t)}
        .btn:hover::before{opacity:1}
        .btn:hover{border-color:var(--accent);color:var(--text);transform:translateY(-2px);box-shadow:0 8px 28px rgba(0,0,0,.14),0 0 20px var(--glow-a)}
        .btn:active{transform:translateY(0)}
        .btn-icon{width:22px;height:22px;border-radius:7px;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0;transition:transform var(--t)}
        .btn:hover .btn-icon{transform:scale(1.15)}
        .btn-primary{grid-column:1/-1;background:linear-gradient(135deg,var(--accent) 0%,var(--accent2) 100%);border:none;color:#fff!important;font-size:.96rem;font-weight:700;padding:15px 24px;box-shadow:0 6px 24px var(--glow-a),0 2px 8px var(--glow-b)}
        .btn-primary .btn-icon{background:rgba(255,255,255,.18)}
        .btn-primary:hover{box-shadow:0 12px 36px var(--glow-a),0 4px 14px var(--glow-b);border:none}
        .arrow-icon{margin-left:auto;width:28px;height:28px;border-radius:8px;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center}
        .features{display:flex;align-items:center;justify-content:center;gap:clamp(14px,4vw,38px);flex-wrap:wrap;animation:up .7s .38s both}
        .feat-item{display:flex;align-items:center;gap:7px;font-size:.79rem;font-weight:500;color:var(--muted)}
        .feat-icon{width:28px;height:28px;border-radius:8px;background:var(--surface);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:14px}
        .foot-note{font-size:.75rem;color:var(--muted);opacity:.52;animation:up .7s .44s both}
        @keyframes up{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:translateY(0)}}
        @media(max-width:600px){.card{padding:28px 20px;border-radius:20px}h1{font-size:1.75rem}.features{gap:12px}}
        @media(max-width:380px){.wrapper{padding:16px 12px;gap:22px}.card{padding:22px 16px;border-radius:16px}h1{font-size:1.5rem}}
        @media(pointer:coarse){.btn{min-height:48px}.theme-btn{min-height:44px;min-width:44px}}
    </style>
</head>
<body>
<div class="atm" aria-hidden="true">
    <div class="atm-orb atm-orb-1"></div>
    <div class="atm-orb atm-orb-2"></div>
    <div class="atm-orb atm-orb-3"></div>
    <div class="atm-grid"></div>
</div>
<button class="theme-btn" id="themeBtn" aria-label="Toggle tema">🌙</button>
<div class="wrapper">
    <div class="brand-bar">
        <img class="brand-logo-img" src="{{ asset('images/logo-eventix-brand.png') }}" alt="Eventix">
        <div class="brand-sep"></div>
        <span class="brand-tagline">Event Platform</span>
    </div>
    <main class="card">
        <div class="eyebrow"><span class="eyebrow-dot"></span>Eventix Platform</div>
        <h1>Platform pemesanan tiket event yang cepat & rapi.</h1>
        <p class="subtitle">Pilih jadwal, pesan tiket, dan kelola transaksi — semuanya dalam satu alur yang mulus dan modern.</p>
        <div class="divider"></div>
        <div class="actions">
            <a href="{{ route('public.landing') }}" class="btn btn-primary">
                <span>Masuk ke Landing</span>
                <span class="arrow-icon"><svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M2 7h10M8 3l4 4-4 4" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            </a>
            <a href="{{ route('public.showtimes') }}" class="btn"><span class="btn-icon">📅</span>Lihat Jadwal</a>
            <a href="{{ route('user.login') }}" class="btn"><span class="btn-icon">👤</span>Login User</a>
            <a href="{{ route('admin.login') }}" class="btn"><span class="btn-icon">⚙️</span>Login Admin</a>
        </div>
    </main>
    <div class="features">
        <div class="feat-item"><span class="feat-icon">🔒</span>Transaksi Aman</div>
        <div class="feat-item"><span class="feat-icon">⚡</span>Konfirmasi Cepat</div>
        <div class="feat-item"><span class="feat-icon">🎫</span>E-Ticket Instan</div>
        <div class="feat-item"><span class="feat-icon">📱</span>Mobile Friendly</div>
    </div>
    <p class="foot-note">© 2025 Eventix · Semua hak dilindungi</p>
</div>
<script>
(function(){
    const root=document.documentElement;const btn=document.getElementById('themeBtn');
    const stored=localStorage.getItem('eventix-theme');
    const prefersDark=window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches;
    let theme=stored||(prefersDark?'dark':'light');
    function apply(t){root.setAttribute('data-theme',t);btn.textContent=t==='dark'?'☀️':'🌙'}
    apply(theme);
    btn.addEventListener('click',function(){theme=root.getAttribute('data-theme')==='dark'?'light':'dark';localStorage.setItem('eventix-theme',theme);apply(theme)});
})();
</script>
</body>
</html>
