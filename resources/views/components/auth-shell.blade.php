@props([
    'pageTitle' => 'Auth - Eventix',
    'badge' => 'Eventix Access',
    'heroTitle' => '',
    'heroCopy' => '',
    'chips' => [],
    'panelTitle' => 'Welcome',
    'panelSubtitle' => '',
    'backRoute' => 'public.landing',
    'variant' => 'user',
])
@php
    $isAdmin = $variant === 'admin';
    $loginBgUrl = asset('images/login-bg.png');
@endphp
<!doctype html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title>{{ $pageTitle }}</title>
    <link rel="icon" href="{{ asset('images/logo-eventix-brand.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        /* ===== TOKENS ===== */
        :root {
            --accent:  {{ $isAdmin ? '#1d4ed8' : '#1d4ed8' }};
            --accent2: {{ $isAdmin ? '#0f766e' : '#0f766e' }};
            --accent3: {{ $isAdmin ? '#f59e0b' : '#fbbf24' }};
            --brand:   {{ $isAdmin ? '#1d4ed8' : '#1d4ed8' }};
            --bg-deep: {{ $isAdmin ? '#08101f' : '#080d19' }};
            --bg-mid:  {{ $isAdmin ? '#101c34' : '#0f172b' }};
            --surface:     rgba(255,255,255,.055);
            --surface-hov: rgba(255,255,255,.085);
            --glass:       rgba(255,255,255,.042);
            --line:        rgba(255,255,255,.10);
            --line-soft:   rgba(255,255,255,.055);
            --text:    #f1f5ff;
            --muted:   rgba(200,215,255,.65);
            --muted2:  rgba(200,215,255,.40);
            --glow-a:  {{ $isAdmin ? 'rgba(124,107,255,.22)' : 'rgba(99,102,241,.22)' }};
            --glow-b:  {{ $isAdmin ? 'rgba(78,163,255,.12)' : 'rgba(167,139,250,.12)' }};
            --shadow-cta: {{ $isAdmin ? 'rgba(124,107,255,.38)' : 'rgba(99,102,241,.38)' }};
            --focus-ring: {{ $isAdmin ? 'rgba(124,107,255,.18)' : 'rgba(99,102,241,.18)' }};
            --t:   .28s cubic-bezier(.16,1,.3,1);
            --tf:  .18s cubic-bezier(.16,1,.3,1);
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth}
        body{
            min-height:100svh; font-family:'Outfit',sans-serif; color:var(--text);
            display:grid; place-items:center; padding:clamp(10px,2.5vw,24px);
            transition:background var(--t),color var(--t); overflow-x:hidden;
            background:{{ $isAdmin ? '#08101f' : '#080d19' }};
        }
        /* Deep background */
        body::before{
            content:''; position:fixed; inset:0; z-index:-2;
            background:
                radial-gradient(ellipse 72% 65% at 14% 14%, var(--glow-a), transparent 52%),
                radial-gradient(ellipse 62% 58% at 86% 82%, var(--glow-b), transparent 48%),
                linear-gradient(158deg, var(--bg-deep) 0%, var(--bg-mid) 100%);
        }
        /* Grain noise */
        body::after{
            content:''; position:fixed; inset:0; z-index:-1; pointer-events:none;
            background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.86' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
            background-size:180px; opacity:.024;
        }
        /* Animated ambient orbs */
        .orb{position:fixed;border-radius:50%;pointer-events:none;z-index:-1;filter:blur(80px);animation:float-orb 20s ease-in-out infinite}
        .orb-a{width:540px;height:540px;top:-170px;left:-150px;background:radial-gradient(circle,{{ $isAdmin ? 'rgba(124,107,255,.15)' : 'rgba(99,102,241,.15)' }},transparent 65%);animation-duration:24s}
        .orb-b{width:420px;height:420px;bottom:-130px;right:-110px;background:radial-gradient(circle,{{ $isAdmin ? 'rgba(78,163,255,.09)' : 'rgba(167,139,250,.11)' }},transparent 65%);animation-duration:18s;animation-delay:-7s}
        @keyframes float-orb{0%,100%{transform:translate(0,0) scale(1)}33%{transform:translate(38px,-26px) scale(1.05)}66%{transform:translate(-18px,36px) scale(.97)}}

        /* Back button */
        .quick-back{
            position:fixed;top:18px;left:18px;z-index:99;
            display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:999px;
            font-size:.83rem;font-weight:600;text-decoration:none;
            border:1px solid var(--line);background:var(--glass);color:var(--text);
            backdrop-filter:blur(14px) saturate(160%);-webkit-backdrop-filter:blur(14px) saturate(160%);
            transition:all var(--tf);
        }
        .quick-back i{font-size:.9rem;transition:transform var(--tf)}
        .quick-back:hover{border-color:var(--accent);color:var(--accent);background:var(--surface-hov)}
        .quick-back:hover i{transform:translateX(-3px)}

        /* Shell */
        .shell{
            width:min(1280px,100%);
            min-height:min(780px,calc(100svh - 44px));
            border-radius:28px;overflow:hidden;position:relative;isolation:isolate;
            display:grid;grid-template-columns:{{ $isAdmin ? '1.05fr .95fr' : '1.28fr .72fr' }};
            border:1px solid var(--line-soft);
            box-shadow:0 0 0 1px rgba(255,255,255,.04),0 48px 100px rgba(0,0,0,.42),0 12px 32px rgba(0,0,0,.24);
            animation:shell-in .72s cubic-bezier(.16,1,.3,1) both;
            background:linear-gradient(135deg, rgba(2, 6, 23, 0.94), rgba(6, 12, 28, 0.92));
        }
        @keyframes shell-in{from{opacity:0;transform:translateY(24px) scale(.982)}to{opacity:1;transform:translateY(0) scale(1)}}
        /* BG image */
        .shell-bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;opacity:.18;z-index:0;pointer-events:none;filter:brightness(.36) saturate(.72) contrast(1.08);transition:opacity var(--t),filter var(--t)}

        /* Grid overlay */
        .shell-grid{
            position:absolute;inset:0;z-index:0;pointer-events:none;
            background-image:linear-gradient(var(--line-soft) 1px,transparent 1px),linear-gradient(90deg,var(--line-soft) 1px,transparent 1px);
            background-size:52px 52px;
            -webkit-mask-image:radial-gradient(ellipse 65% 75% at 30% 50%,rgba(0,0,0,.16) 0%,transparent 65%);
            mask-image:radial-gradient(ellipse 65% 75% at 30% 50%,rgba(0,0,0,.16) 0%,transparent 65%);
            opacity:.5;
        }
        /* Shell inner glows */
        .shell::before{
            content:'';position:absolute;inset:0;z-index:0;pointer-events:none;
            background:
                radial-gradient(ellipse 52% 58% at 18% 20%,{{ $isAdmin ? 'rgba(124,107,255,.16)' : 'rgba(99,102,241,.16)' }},transparent 44%),
                radial-gradient(ellipse 44% 44% at 80% 78%,{{ $isAdmin ? 'rgba(78,163,255,.08)' : 'rgba(167,139,250,.09)' }},transparent 40%);
        }
        .shell::after{
            content:'';
            position:absolute;
            inset:0;
            z-index:1;
            pointer-events:none;
            background:
                linear-gradient(90deg, rgba(4, 8, 20, 0.88) 0%, rgba(4, 8, 20, 0.72) 34%, rgba(4, 8, 20, 0.58) 60%, rgba(4, 8, 20, 0.76) 100%),
                linear-gradient(180deg, rgba(2, 6, 23, 0.08), rgba(2, 6, 23, 0.46));
        }

        /* Hero & panel wrapper z */
        .hero,.panel-wrap{position:relative;z-index:2}

        /* â”€â”€ Hero â”€â”€ */
        .hero{padding:clamp(36px,5.5vw,68px);display:flex;flex-direction:column;justify-content:space-between;gap:2rem}
        .auth-logo{display:block;width:clamp(140px,16vw,195px)}
        .auth-logo img{width:100%;height:auto;display:block}

        .hero-badge{
            display:inline-flex;align-items:center;gap:8px;padding:6px 14px;border-radius:999px;width:fit-content;
            border:1px solid {{ $isAdmin ? 'rgba(124,107,255,.32)' : 'rgba(99,102,241,.32)' }};
            background:{{ $isAdmin ? 'rgba(124,107,255,.09)' : 'rgba(99,102,241,.09)' }};
            color:var(--accent3);font-size:.77rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;
            backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);
        }
        .badge-dot{width:6px;height:6px;border-radius:50%;background:var(--accent);box-shadow:0 0 8px var(--accent);animation:pulse-dot 2.4s ease-in-out infinite}
        @keyframes pulse-dot{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.3;transform:scale(.65)}}

        .hero-title{
            font-family:'Instrument Serif',Georgia,serif;font-style:italic;
            font-size:clamp(2.1rem,4.4vw,3.6rem);line-height:1.06;font-weight:400;
            max-width:13ch;letter-spacing:-.01em;
            color:#f8fafc;
            text-shadow:0 18px 40px rgba(2, 6, 23, 0.42);
        }
        [data-theme="dark"] .hero-title{
            background:linear-gradient(135deg,#ffffff 0%,#fef3c7 48%,#fbbf24 100%);
            -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
        }
        .hero-copy{margin-top:12px;max-width:48ch;color:rgba(226,232,240,.78);font-size:.96rem;line-height:1.72;font-weight:400}
        .hero-meta{display:flex;gap:8px;flex-wrap:wrap;margin-top:8px}
        .chip{
            padding:6px 14px;border-radius:999px;
            border:1px solid var(--line);background:var(--glass);
            backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);
            color:var(--muted);font-size:.82rem;font-weight:500;transition:all var(--tf);
        }
        .chip:hover{border-color:var(--accent);color:var(--accent)}
        /* Stats row at bottom of hero */
        .hero-bottom{
            display:flex;gap:1.5rem;align-items:flex-end;
            padding-top:1.2rem;border-top:1px solid var(--line-soft);
        }
        .hero-stat{display:flex;flex-direction:column;gap:3px}
        .hero-stat-num{
            font-size:1.3rem;font-weight:800;
            background:linear-gradient(135deg,var(--accent),var(--accent2));
            -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
        }
        .hero-stat-lbl{font-size:.72rem;color:var(--muted2);font-weight:600;text-transform:uppercase;letter-spacing:.07em}

        /* â”€â”€ Panel â”€â”€ */
        .panel-wrap{padding:clamp(20px,3vw,36px);display:flex;align-items:center}
        .panel{
            width:100%;max-width:420px;margin-left:auto;
            position:relative;overflow:hidden;border-radius:22px;
            border:1px solid var(--line);
            background:{{ $isAdmin ? 'rgba(8,10,28,.84)' : 'rgba(5,10,24,.84)' }};
            backdrop-filter:blur(24px) saturate(180%);-webkit-backdrop-filter:blur(24px) saturate(180%);
            padding:clamp(28px,3.5vw,44px);
            box-shadow:0 0 0 1px rgba(255,255,255,.04) inset,0 24px 64px rgba(0,0,0,.24);
            animation:panel-in .66s .14s cubic-bezier(.16,1,.3,1) both;
        }
        @keyframes panel-in{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
        /* Accent shimmer top edge */
        .panel::before{
            content:'';position:absolute;top:0;left:10%;right:10%;height:1.5px;
            background:linear-gradient(90deg,transparent,var(--accent),var(--accent2),var(--accent),transparent);
            opacity:.7;
        }
        /* Corner glow inside panel */
        .panel::after{
            content:'';position:absolute;top:-50px;right:-50px;width:130px;height:130px;
            border-radius:50%;pointer-events:none;
            background:radial-gradient(circle,{{ $isAdmin ? 'rgba(124,107,255,.16)' : 'rgba(99,102,241,.16)' }},transparent 65%);
        }
        .panel h1{font-size:clamp(1.55rem,2.6vw,2.1rem);font-weight:800;line-height:1.1;margin:0;letter-spacing:0;color:var(--text)}
        .panel p{margin:10px 0 22px;color:rgba(200,215,255,.7);font-size:.9rem;line-height:1.64}

        /* Inputs */
        .input-group{position:relative;margin-bottom:.9rem}
        .input{
            width:100%;border-radius:12px;border:1px solid var(--line);
            background:var(--glass);color:var(--text);
            padding:13px 15px;font-family:'Outfit',sans-serif;font-size:.93rem;
            transition:border-color var(--tf),box-shadow var(--tf),background var(--tf);
        }
        .input::placeholder{color:var(--muted2)}
        .input:focus{
            outline:none;border-color:var(--accent);background:var(--surface);
            box-shadow:0 0 0 3px var(--focus-ring),0 0 22px {{ $isAdmin ? 'rgba(29,78,216,.08)' : 'rgba(29,78,216,.08)' }};
            color:var(--text);
        }
        .input-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--muted2);font-size:1rem}
        .input.with-icon{padding-left:40px}
        .password-wrapper{position:relative}
        .password-toggle{
            position:absolute;right:12px;top:50%;transform:translateY(-50%);
            background:none;border:none;color:var(--muted2);cursor:pointer;padding:4px;font-size:1rem;
            display:flex;align-items:center;justify-content:center;min-width:36px;min-height:36px;
            transition:color var(--tf);
        }
        .password-toggle:hover{color:var(--accent)}

        /* Form check */
        .form-check-label{color:var(--muted);font-size:.88rem}
        .form-check-input{background:transparent;border-color:var(--line)}
        .form-check-input:checked{background-color:var(--accent);border-color:var(--accent)}

        /* CTA Button */
        .btn-login{
            border:0;width:100%;margin-top:14px;padding:15px 20px;border-radius:13px;
            background:linear-gradient(135deg,var(--accent) 0%,var(--accent2) 100%);
            color:#fff;font-weight:700;font-size:.97rem;font-family:'Outfit',sans-serif;letter-spacing:.02em;
            cursor:pointer;position:relative;overflow:hidden;
            display:flex;align-items:center;justify-content:center;gap:8px;
            transition:all var(--tf);
            box-shadow:0 6px 24px var(--shadow-cta),0 2px 8px {{ $isAdmin ? 'rgba(78,163,255,.2)' : 'rgba(99,102,241,.2)' }};
        }
        .btn-login::before{
            content:'';position:absolute;top:0;left:-100%;width:55%;height:100%;
            background:linear-gradient(90deg,transparent,rgba(255,255,255,.18),transparent);
            transition:left .6s ease;
        }
        .btn-login:hover::before{left:160%}
        .btn-login:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 14px 36px var(--shadow-cta),0 4px 14px {{ $isAdmin ? 'rgba(78,163,255,.28)' : 'rgba(99,102,241,.28)' }}}
        .btn-login:active:not(:disabled){transform:translateY(0)}
        .btn-login:disabled{opacity:.65;cursor:not-allowed}
        .btn-login .spinner{width:18px;height:18px;border:2px solid rgba(255,255,255,.28);border-top-color:#fff;border-radius:50%;animation:spin .75s linear infinite}
        @keyframes spin{to{transform:rotate(360deg)}}

        /* Switch row & links */
        .switch-row{margin-top:16px;display:flex;justify-content:space-between;align-items:center;gap:10px;color:var(--muted);font-size:.88rem}
        a{color:var(--accent);text-decoration:none;font-weight:600;transition:color var(--tf)}
        a:hover{color:var(--accent3)}
        /* Error box */
        .error-box{
            border:1px solid rgba(255,100,100,.22);background:rgba(180,20,28,.22);
            color:#ffd0d0;border-radius:12px;padding:12px 16px;font-size:.87rem;margin-bottom:16px;
        }
        .error-box ul{margin:0;padding-left:18px}

        html[data-theme="light"],
        html[data-theme="light"] body{
            color-scheme:dark !important;
            background:{{ $isAdmin ? '#08101f' : '#080d19' }} !important;
        }

        /* â”€â”€ Responsive â”€â”€ */
        @media(max-width:1100px){
            .shell{grid-template-columns:1fr;min-height:auto}
            .hero{padding:36px 32px 22px;text-align:center;align-items:center}
            .hero-title{max-width:none;font-size:clamp(1.9rem,5.5vw,2.7rem)}
            .hero-copy{max-width:44ch;font-size:.93rem;margin:10px auto 0}
            .hero-meta{justify-content:center}
            .hero-bottom{justify-content:center}
            .panel-wrap{padding:20px 28px 36px}
            .panel{max-width:480px;margin:0 auto}
        }
        @media(max-width:767.98px){
            body{padding:12px}
            .shell{border-radius:22px;min-height:calc(100svh - 24px)}
            .hero{padding:26px 20px 18px}
            .hero-badge{font-size:.72rem}
            .hero-title{font-size:1.6rem;margin-top:14px}
            .hero-copy{font-size:.875rem;margin-top:8px}
            .hero-meta,.hero-bottom{margin-top:14px;gap:7px}
            .chip{padding:5px 12px;font-size:.78rem}
            .panel-wrap{padding:14px 20px 28px}
            .panel{padding:26px;border-radius:18px}
            .panel h1{font-size:1.55rem}
            .quick-back{top:12px;left:12px;padding:8px 14px}
            .theme-btn-auth{top:12px;right:12px}
            .orb,
            .shell-bg,
            .shell-grid{display:none}
            .quick-back,
            .panel,
            .shell{box-shadow:none!important}
            .quick-back,
            .panel{backdrop-filter:none!important;-webkit-backdrop-filter:none!important}
            *,*::before,*::after{transition:none!important;animation:none!important}
        }
        @media(max-width:575.98px){
            body{padding:8px}
            .shell{border-radius:18px;min-height:calc(100svh - 16px);box-shadow:0 20px 44px rgba(0,0,0,.42)}
            .hero{padding:14px 14px 6px;gap:1rem}
            .auth-logo img{max-height:28px}
            .hero-badge{font-size:.68rem;padding:6px 12px}
            .hero-title{font-size:1.22rem;line-height:1.16;margin-top:10px}
            .hero-copy{font-size:.8rem;line-height:1.58;max-width:none}
            .hero-meta{margin-top:10px;gap:6px}
            .chip{padding:5px 10px;font-size:.73rem}
            .hero-meta .chip:nth-child(n+3){display:none}
            .panel-wrap{
                justify-content:center;
                overflow:hidden;
                padding:6px 14px 22px;
            }
            .panel{
                width:100%!important;
                max-width:100%!important;
                flex:1 1 auto;
                margin-inline:auto;
                padding:20px;
                border-radius:16px;
            }
            .panel h1{font-size:1.32rem}
            .btn-login{padding:13px 16px;font-size:.92rem}
            .switch-row{
                flex-direction:column;
                align-items:stretch;
                gap:10px;
                text-align:center;
            }
            .switch-row > *{max-width:100%;overflow-wrap:anywhere}
            .hero-bottom{display:none}
            .hero-stat-num{font-size:1.08rem}
            .quick-back span{display:none}
            .quick-back{width:40px;height:40px;padding:0;justify-content:center}
        }
        @media(max-width:360px){
            body{padding:6px}
            .shell{border-radius:14px}
            .hero-title{font-size:1.08rem}
            .panel{padding:16px}
        }
        @media(max-height:500px) and (orientation:landscape){
            body{padding:8px}
            .shell{min-height:auto;grid-template-columns:1fr 1fr}
            .hero{padding:18px;justify-content:center}
            .hero-title{font-size:1.55rem}
            .hero-bottom{display:none}
            .panel-wrap{padding:18px}
            .panel{padding:18px}
        }
        @media(pointer:coarse){
            .input,.btn-login,.password-toggle,.form-check-input{min-height:44px}
            .chip{min-height:32px;display:inline-flex;align-items:center}
        }
    </style>
</head>
<body>
<div class="orb orb-a"></div>
<div class="orb orb-b"></div>

<a class="quick-back" href="{{ route($backRoute) }}"><i class="bi bi-arrow-left"></i><span>Kembali</span></a>

<div class="shell">
    <img class="shell-bg" src="{{ $loginBgUrl }}" alt="" aria-hidden="true">
    <div class="shell-grid" aria-hidden="true"></div>

    <section class="hero">
        <div>
            <span class="auth-logo"><img src="{{ asset('images/logo-eventix-brand.png') }}" alt="Eventix"></span>
        </div>

        <div>
            <span class="hero-badge"><span class="badge-dot"></span>{{ $badge }}</span>
            <h1 class="hero-title">{{ $heroTitle }}</h1>
            <p class="hero-copy">{{ $heroCopy }}</p>
            @if (!empty($chips))
                <div class="hero-meta">
                    @foreach ($chips as $chip)<span class="chip">{{ $chip }}</span>@endforeach
                </div>
            @endif
        </div>

        <div class="hero-bottom">
            @if($isAdmin)
                <div class="hero-stat"><span class="hero-stat-num">Admin</span><span class="hero-stat-lbl">Akses</span></div>
                <div class="hero-stat"><span class="hero-stat-num">Event</span><span class="hero-stat-lbl">Kelola</span></div>
                <div class="hero-stat"><span class="hero-stat-num">Booking</span><span class="hero-stat-lbl">Pantau</span></div>
            @else
                <div class="hero-stat"><span class="hero-stat-num">Event</span><span class="hero-stat-lbl">Jelajah</span></div>
                <div class="hero-stat"><span class="hero-stat-num">Tiket</span><span class="hero-stat-lbl">Pesan</span></div>
                <div class="hero-stat"><span class="hero-stat-num">QR</span><span class="hero-stat-lbl">Check-in</span></div>
            @endif
        </div>
    </section>

    <div class="panel-wrap">
        <section class="panel">
            <h1>{{ $panelTitle }}</h1>
            @if (!empty($panelSubtitle))<p>{{ $panelSubtitle }}</p>@endif
            {{ $messages ?? '' }}
            {{ $form }}
            {{ $footer ?? '' }}
        </section>
    </div>
</div>

<script>
document.querySelectorAll('[data-toggle-password]').forEach(function(button){
    button.addEventListener('click',function(){
        const target=document.getElementById(button.getAttribute('data-target'));
        if(!target)return;
        const nextType=target.getAttribute('type')==='password'?'text':'password';
        target.setAttribute('type',nextType);
        const icon=button.querySelector('i');
        if(icon){icon.classList.toggle('bi-eye');icon.classList.toggle('bi-eye-slash')}
    });
});
document.querySelectorAll('form[data-loading-text]').forEach(function(form){
    form.addEventListener('submit',function(){
        const submitBtn=form.querySelector('[data-submit-btn]');
        if(!submitBtn)return;
        submitBtn.disabled=true;
        submitBtn.innerHTML='<div class="spinner"></div><span>'+form.getAttribute('data-loading-text')+'</span>';
    });
});
(function(){
    const root=document.documentElement;
    root.setAttribute('data-theme','dark');
    root.style.colorScheme='dark';
    root.style.background='{{ $isAdmin ? '#08101f' : '#080d19' }}';
    try{localStorage.removeItem('eventix-theme')}catch(e){}
})();
</script>
{{ $scripts ?? '' }}
</body>
</html>
