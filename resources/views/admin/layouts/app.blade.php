<!doctype html>
<html lang="id" data-theme="dark" style="background:#020614;color-scheme:dark;">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Eventix Admin - Sistem Manajemen Tiket Event">
    <meta name="color-scheme" content="dark">
    <title>Eventix Admin</title>
    <link rel="icon" href="{{ asset('images/logo-eventix-brand.png') }}" type="image/png">
    <script>
        (function () {
            try {
                var root = document.documentElement;
                root.setAttribute('data-theme', 'dark');
                root.style.background = '#020614';
                root.style.colorScheme = 'dark';
                localStorage.removeItem('eventix-theme');
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        /* ===== ADMIN TOKENS ===== */
        :root {
            --adm-accent:#1d4ed8;--adm-accent-2:#0f766e;--adm-accent-3:#f59e0b;
            --adm-text:#162235;--adm-muted:#66758d;--adm-border:rgba(100,116,139,0.15);
            --adm-nav:rgba(255,251,247,0.9);--adm-surface:rgba(255,255,255,0.9);
            --adm-surface-2:#f6f0e6;--adm-sidebar-width:264px;
            --adm-shadow-soft:0 16px 34px rgba(15,23,42,0.08);
            --adm-shadow-strong:0 30px 66px rgba(15,23,42,0.14);
            --adm-tint-soft:rgba(29,78,216,0.07);--t:.28s cubic-bezier(.16,1,.3,1);
        }
        [data-theme="dark"] {
            --adm-text:#e9f0ff;--adm-muted:#92a5c5;--adm-border:rgba(138,180,255,0.12);
            --adm-nav:rgba(4,10,22,0.84);--adm-surface:rgba(8,15,30,0.92);
            --adm-surface-2:rgba(10,20,38,0.88);--adm-shadow-soft:0 18px 38px rgba(1,4,12,0.42);
            --adm-shadow-strong:0 30px 70px rgba(1,4,12,0.58);--adm-tint-soft:rgba(79,209,197,0.12);
        }
        html[data-theme="light"] {
            color-scheme: dark !important;
            background: #020614 !important;
        }
        html[data-theme="light"] body {
            background:
                radial-gradient(circle at 14% 14%, rgba(56,189,248,0.1), transparent 30%),
                radial-gradient(circle at 82% 12%, rgba(99,102,241,0.14), transparent 28%),
                radial-gradient(circle at 70% 80%, rgba(245,158,11,0.08), transparent 24%),
                linear-gradient(150deg,#02050f 0%,#081224 46%,#0b1932 100%) !important;
            color: #e9f0ff !important;
        }
        *,*::before,*::after{box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{
            font-family:'Outfit',system-ui,sans-serif;
            color:var(--adm-text);min-height:100vh;overflow-x:hidden;
            transition:background var(--t),color var(--t);
            background:
                radial-gradient(circle at 12% 14%, rgba(255,255,255,.96), transparent 28%),
                radial-gradient(circle at 84% 16%, rgba(224,236,255,.82), transparent 30%),
                linear-gradient(165deg, #fbf6ee 0%, #f4ede2 44%, #eceff7 100%);
        }
        [data-theme="dark"] body{
            background:
                radial-gradient(circle at 14% 14%, rgba(56,189,248,0.1), transparent 30%),
                radial-gradient(circle at 82% 12%, rgba(99,102,241,0.14), transparent 28%),
                radial-gradient(circle at 70% 80%, rgba(245,158,11,0.08), transparent 24%),
                linear-gradient(150deg,#02050f 0%,#081224 46%,#0b1932 100%);
        }
        body::before{
            content:"";position:fixed;inset:0;pointer-events:none;z-index:-1;
            background-image:
                linear-gradient(rgba(148,163,184,0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148,163,184,0.045) 1px, transparent 1px);
            background-size:34px 34px;
            mask-image: radial-gradient(circle at center, rgba(0,0,0,.7), transparent 92%);
            opacity:.38;
        }
        [data-theme="light"] body::before{opacity:.24}
        [data-theme="light"] body{
            background:radial-gradient(circle at 10% 12%,rgba(255,255,255,.92) 0%,transparent 30%),
                        radial-gradient(circle at 88% 82%,rgba(230,220,210,.58) 0%,transparent 28%),
                        linear-gradient(170deg,#faf7f2 0%,#f1eae2 100%);
        }

        /* ===== NAVBAR ===== */
        .navbar{
            background:var(--adm-nav);border-bottom:1px solid var(--adm-border);
            backdrop-filter:blur(18px) saturate(180%);-webkit-backdrop-filter:blur(18px) saturate(180%);
            z-index:1030;padding:1rem 0;
            box-shadow:0 12px 32px rgba(15,23,42,0.06);transition:background var(--t),border-color var(--t);
        }
        [data-theme="dark"] .navbar{
            background:rgba(4,10,22,.76);border-bottom-color:rgba(138,180,255,0.1);
            box-shadow:0 14px 40px rgba(0,0,0,.28);
        }
        .navbar-toggler{border:none;padding:.5rem;color:var(--adm-text)}
        .navbar-toggler:focus{box-shadow:none}
        .navbar-toggler i{font-size:1.45rem}
        .brand-mark-adm{display:inline-flex;align-items:center;gap:16px;text-decoration:none;color:var(--adm-text)}
        .brand-mark-adm:hover{color:var(--adm-text)}
        .brand-logo-adm{height:68px;width:auto;object-fit:contain;display:block}
        .brand-sep-adm{width:1px;height:28px;background:var(--adm-border)}
        .brand-sub-adm{font-size:.8rem;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:var(--adm-muted)}

        /* Navbar right items */
        .nav-adm-btn{
            height:40px;border-radius:14px;border:1px solid var(--adm-border);
            background:var(--adm-surface);color:var(--adm-text);
            display:inline-flex;align-items:center;justify-content:center;gap:.42rem;
            padding:0 .95rem;font-weight:700;font-size:.84rem;cursor:pointer;
            transition:all var(--t);text-decoration:none;font-family:'Outfit',sans-serif;
            box-shadow:0 8px 20px rgba(15,23,42,.04);
        }
        .nav-adm-btn:hover{border-color:rgba(29,78,216,.2);background:rgba(29,78,216,.08);color:var(--adm-accent);transform:translateY(-1px)}
        [data-theme="dark"] .nav-adm-btn{background:rgba(10,20,38,.76);border-color:rgba(138,180,255,.14);color:#d7e6ff;box-shadow:none}
        [data-theme="dark"] .nav-adm-btn:hover{border-color:rgba(79,209,197,.22);background:rgba(79,209,197,.12);color:#fff}
        .admin-avatar{
            width:30px;height:30px;border-radius:999px;display:inline-flex;align-items:center;justify-content:center;
            background:linear-gradient(135deg,var(--adm-accent),var(--adm-accent-2));
            color:#fff;font-size:.76rem;font-weight:700;overflow:hidden;
        }
        .admin-avatar img{width:100%;height:100%;object-fit:cover;display:block}
        .admin-account-menu{
            min-width:240px;border-radius:14px;border:1px solid var(--adm-border);
            box-shadow:0 16px 40px rgba(15,23,42,.14);
        }
        [data-theme="dark"] .admin-account-menu{background:rgba(9,16,36,.98);border-color:rgba(124,107,255,.2)}
        [data-theme="dark"] .admin-account-menu .dropdown-item{color:#e2eeff}
        [data-theme="dark"] .admin-account-menu .dropdown-item:hover{background:rgba(124,107,255,.12);color:#f8fafc}
        [data-theme="dark"] .admin-account-menu .dropdown-divider{border-color:rgba(124,107,255,.18)}

        /* ===== ADMIN SHELL ===== */
        .admin-shell{
            display:grid;grid-template-columns:var(--adm-sidebar-width) 1fr;
            gap:1.2rem;min-height:calc(100vh - 68px);
            padding:1.35rem;max-width:1540px;margin:0 auto;
            transition:grid-template-columns var(--t);
        }
        .admin-content-shell{
            position:relative;padding:clamp(1rem,1.2vw,1.45rem);
            border-radius:28px;border:1px solid var(--adm-border);
            background:
                linear-gradient(180deg, rgba(255,255,255,.54), rgba(255,255,255,.16)),
                linear-gradient(165deg,color-mix(in srgb,var(--adm-surface) 96%,#e2e8f0 4%),var(--adm-surface));
            box-shadow:var(--adm-shadow-soft);isolation:isolate;overflow:hidden;
        }
        [data-theme="dark"] .admin-content-shell{
            background:
                linear-gradient(180deg, rgba(255,255,255,.02), rgba(255,255,255,0)),
                linear-gradient(162deg,rgba(7,14,28,.94),rgba(10,22,42,.84));
            border-color:rgba(138,180,255,.1);
        }
        .admin-page-stack>*+*{margin-top:1rem}
        .admin-page-stack>*,
        .admin-page-stack .row,
        .admin-page-stack [class*="col-"]{min-width:0}
        .admin-page-stack .card-surface,.admin-page-stack .card,.admin-page-stack .table-responsive{animation:fadeIn .34s ease both}
        .admin-page-stack .card-surface:nth-child(2),.admin-page-stack .card:nth-child(2){animation-delay:.04s}
        .admin-page-stack .card-surface:nth-child(3),.admin-page-stack .card:nth-child(3){animation-delay:.08s}

        /* ===== SIDEBAR ===== */
        .admin-sidebar{
            background:
                linear-gradient(180deg, rgba(255,255,255,.52), rgba(255,255,255,.14)),
                linear-gradient(165deg,color-mix(in srgb,var(--adm-surface) 97%,#1d4ed8 3%),var(--adm-surface));
            border:1px solid var(--adm-border);border-radius:24px;padding:1rem;
            height:calc(100vh - 108px);max-height:calc(100vh - 108px);
            position:sticky;top:1.25rem;
            transition:transform var(--t),opacity var(--t),width var(--t),padding var(--t);
            box-shadow:var(--adm-shadow-soft);
            display:flex;flex-direction:column;
            overflow-x:hidden;overflow-y:auto;overscroll-behavior-y:contain;
            scrollbar-width:thin;scrollbar-color:rgba(124,107,255,.3) transparent;
        }
        [data-theme="dark"] .admin-sidebar{
            background:
                radial-gradient(circle at 0% 0%, rgba(79,209,197,.14), transparent 32%),
                radial-gradient(circle at 82% 18%, rgba(99,102,241,.14), transparent 28%),
                linear-gradient(175deg,rgba(8,15,30,.98),rgba(6,12,24,.98));
            box-shadow:var(--adm-shadow-strong);border-color:rgba(124,107,255,.16);
        }
        .admin-sidebar::-webkit-scrollbar{width:5px}
        .admin-sidebar::-webkit-scrollbar-track{background:transparent}
        .admin-sidebar::-webkit-scrollbar-thumb{border-radius:999px;background:rgba(124,107,255,.3)}
        .admin-sidebar::-webkit-scrollbar-thumb:hover{background:rgba(124,107,255,.5)}

        /* Sidebar brand */
        .admin-sidebar-brand{
            padding:.6rem .7rem .85rem;margin-bottom:.7rem;
            border-bottom:1px solid var(--adm-border);
        }
        .admin-brand-row{display:flex;align-items:center;justify-content:space-between;gap:.5rem}
        .brand-logo-sm-adm{height:68px;width:auto;object-fit:contain;display:block}
        .sidebar-mode-toggle{
            width:28px;height:28px;border-radius:8px;border:1px solid var(--adm-border);
            color:var(--adm-muted);background:transparent;display:inline-flex;align-items:center;justify-content:center;
            cursor:pointer;transition:all var(--t);
        }
        .sidebar-mode-toggle:hover{color:var(--adm-text);border-color:rgba(124,107,255,.45);background:rgba(124,107,255,.12)}
        .sidebar-brand-meta{margin-top:.5rem;padding:0 .15rem;transition:opacity var(--t),transform var(--t),max-height var(--t);transform-origin:left top}
        .brand-compact{display:none}

        /* Sidebar sections */
        .sidebar-section-title{
            padding:.3rem .75rem .12rem;font-size:.66rem;font-weight:700;
            letter-spacing:.08em;text-transform:uppercase;
            color:color-mix(in srgb,var(--adm-muted) 80%,var(--adm-text) 20%);
            opacity:.85;transition:opacity var(--t),transform var(--t),max-height var(--t);transform-origin:left center;
        }
        .admin-sidebar .nav{flex:1 1 auto;min-height:auto;overflow:visible;padding:.12rem .12rem .5rem;gap:.26rem}
        .admin-sidebar .nav-link{
            color:var(--adm-muted);border-radius:13px;padding:.7rem .88rem;font-weight:600;
            transition:all var(--t);display:flex;align-items:center;gap:.7rem;
            position:relative;min-height:44px;line-height:1.1;font-family:'Outfit',sans-serif;
        }
        .admin-sidebar .nav-link i{font-size:1.03rem;width:1.3rem;text-align:center;flex:0 0 1.3rem;transition:transform var(--t)}
        .admin-sidebar .nav-link:hover i{transform:scale(1.14)}
        .admin-sidebar .nav-link .label-text,.admin-sidebar .dropdown-item .label-text{
            white-space:nowrap;display:inline-block;max-width:155px;overflow:hidden;
            transition:opacity var(--t),transform var(--t),max-width var(--t);text-overflow:ellipsis;
        }
        .admin-sidebar .nav-link .badge{margin-left:auto;font-size:.62rem;padding:.2em .48em}
        .admin-sidebar .nav-link.dropdown-toggle::after{
            margin-left:auto;opacity:.65;transition:opacity var(--t),transform var(--t);
            display:inline-block;width:0;height:0;content:"";
            border-top:.3em solid transparent;border-bottom:.3em solid transparent;border-left:.4em solid currentColor;
        }
        .admin-sidebar .nav-link[aria-expanded="true"].dropdown-toggle::after{transform:rotate(90deg)}
        .admin-sidebar .nav-link.active,.admin-sidebar .nav-link:hover{
            background:linear-gradient(135deg, rgba(29,78,216,.12), rgba(15,118,110,.08));color:var(--adm-accent);
        }
        .admin-sidebar .nav-link.active::before{
            content:"";position:absolute;left:7px;top:9px;bottom:9px;width:3px;
            border-radius:999px;background:linear-gradient(180deg,var(--adm-accent),var(--adm-accent-2));
        }
        [data-theme="dark"] .admin-sidebar .nav-link{color:#9ab0cc}
        [data-theme="dark"] .admin-sidebar .nav-link.active,[data-theme="dark"] .admin-sidebar .nav-link:hover{color:#eef6ff;background:linear-gradient(135deg, rgba(138,180,255,.12), rgba(79,209,197,.1))}

        /* Sidebar dropdown */
        .admin-sidebar .dropdown-menu{background:transparent;border:none;padding:0;margin:0;display:block}
        .admin-sidebar .dropdown-item{
            color:var(--adm-muted);border-radius:10px;padding:.58rem .75rem .58rem 2.7rem;
            font-size:.83rem;font-weight:500;transition:all var(--t);
            display:flex;align-items:center;gap:.5rem;position:relative;font-family:'Outfit',sans-serif;
        }
        .admin-sidebar .dropdown-item::before{
            content:"";position:absolute;left:1rem;width:5px;height:5px;border-radius:50%;
            background:var(--adm-muted);opacity:.45;transition:all var(--t);
        }
        .admin-sidebar .dropdown-item:hover::before,.admin-sidebar .dropdown-item.active::before{background:var(--adm-accent);opacity:1}
        [data-theme="dark"] .admin-sidebar .dropdown-item{color:#8898bc}
        .admin-sidebar .dropdown-item:hover,.admin-sidebar .dropdown-item.active{background:rgba(124,107,255,.16);color:var(--adm-accent)}
        [data-theme="dark"] .admin-sidebar .dropdown-item:hover,[data-theme="dark"] .admin-sidebar .dropdown-item.active{background:rgba(124,107,255,.22);color:#c4b5fd}
        .admin-sidebar .collapse{padding:.12rem 0 .08rem}

        /* Sidebar footer */
        .admin-sidebar-footer{border-top:1px solid var(--adm-border);padding-top:.7rem;margin-top:.2rem;flex-shrink:0}
        .sidebar-user-card{
            border:1px solid var(--adm-border);border-radius:14px;padding:.68rem;
            display:grid;grid-template-columns:auto 1fr;gap:.62rem;align-items:center;
            background:linear-gradient(135deg,rgba(124,107,255,.06) 0%,color-mix(in srgb,var(--adm-surface) 90%,transparent) 100%);
            transition:all var(--t);position:relative;overflow:hidden;
        }
        .sidebar-user-card:hover{border-color:rgba(124,107,255,.35);transform:translateY(-1px);box-shadow:0 6px 18px rgba(124,107,255,.14)}
        .sidebar-user-card .avatar{
            width:38px;height:38px;border-radius:11px;display:inline-flex;align-items:center;justify-content:center;
            background:linear-gradient(135deg,var(--adm-accent),var(--adm-accent-2));
            color:#fff;font-size:.82rem;font-weight:700;overflow:hidden;position:relative;
        }
        .sidebar-user-card .avatar img{width:100%;height:100%;object-fit:cover;display:block}
        .sidebar-user-card .user-name{font-size:.83rem;font-weight:700;line-height:1.15;color:var(--adm-text)}
        .sidebar-user-card .user-meta{font-size:.70rem;color:var(--adm-muted);display:flex;align-items:center;gap:.22rem}
        .sidebar-user-card .user-copy{max-width:155px;overflow:hidden;transition:opacity var(--t),transform var(--t),max-width var(--t)}
        .owner-badge{
            display:inline-flex;align-items:center;gap:.18rem;padding:.12rem .4rem;border-radius:5px;
            font-size:.62rem;font-weight:700;background:rgba(124,107,255,.18);
            color:var(--adm-accent);border:1px solid rgba(124,107,255,.28);
        }

        /* Theme segment */
        .theme-segment{
            display:grid;grid-template-columns:1fr 1fr;gap:.3rem;padding:.26rem;
            border:1px solid var(--adm-border);border-radius:12px;
            background:color-mix(in srgb,var(--adm-surface) 92%,transparent);margin-bottom:.6rem;
        }
        .theme-segment .theme-choice{
            border:none;border-radius:9px;background:transparent;color:var(--adm-muted);
            font-size:.76rem;font-weight:600;min-height:30px;
            display:inline-flex;align-items:center;justify-content:center;gap:.3rem;transition:all var(--t);
            font-family:'Outfit',sans-serif;cursor:pointer;
        }
        .theme-segment .theme-choice span{transition:opacity var(--t),transform var(--t),max-width var(--t);max-width:120px;overflow:hidden}
        .theme-segment .theme-choice.is-active{background:linear-gradient(135deg,var(--adm-accent),var(--adm-accent-2));color:#f8fbff;box-shadow:0 10px 22px rgba(29,78,216,.2)}

        /* ===== COMPACT SIDEBAR ===== */
        body.sidebar-compact .admin-shell{grid-template-columns:84px 1fr}
        body.sidebar-compact .admin-sidebar{padding:.7rem .48rem .58rem}
        body.sidebar-compact .admin-sidebar-brand{display:flex;align-items:center;justify-content:center;padding:.2rem .1rem .54rem;margin-bottom:.42rem}
        body.sidebar-compact .admin-brand-row{flex-direction:row;justify-content:center;width:100%;gap:0}
        body.sidebar-compact .admin-brand-row .fw-semibold,.admin-brand-row .brand-full{display:none}
        body.sidebar-compact .admin-brand-row .brand-compact{display:none}
        body.sidebar-compact .sidebar-mode-toggle{width:32px;height:32px;border-radius:10px}
        body.sidebar-compact .sidebar-brand-meta,body.sidebar-compact .sidebar-section-title,
        body.sidebar-compact .admin-sidebar .label-text,body.sidebar-compact .admin-sidebar .nav-link .badge,
        body.sidebar-compact .admin-sidebar .dropdown-toggle::after,
        body.sidebar-compact .sidebar-user-card .user-copy{opacity:0!important;max-width:0!important;max-height:0!important;transform:translateX(-5px);margin:0!important;pointer-events:none}
        body.sidebar-compact .admin-sidebar .nav-link .badge{display:none!important}
        body.sidebar-compact .admin-sidebar .collapse,body.sidebar-compact .admin-sidebar hr{display:none!important}
        body.sidebar-compact .admin-sidebar .nav{padding:.1rem 0 .36rem;gap:.38rem;align-items:center}
        body.sidebar-compact .admin-sidebar .nav-link{justify-content:center;width:48px;min-height:48px;margin-inline:auto;padding:0;border-radius:15px;gap:0}
        body.sidebar-compact .admin-sidebar .nav-link i{width:auto;flex:0 0 auto;margin:0;font-size:1.12rem}
        body.sidebar-compact .admin-sidebar .nav-link i:not(:first-child){display:none}
        body.sidebar-compact .admin-sidebar .nav-link.active::before{left:6px;top:9px;bottom:9px}
        body.sidebar-compact .admin-sidebar-footer{border-top:none;padding-top:.28rem;margin-top:.04rem}
        body.sidebar-compact .theme-segment{grid-template-columns:repeat(2,minmax(0,1fr));gap:.2rem;max-width:56px;margin-inline:auto;margin-bottom:0;padding:.2rem;border-radius:999px}
        body.sidebar-compact .theme-segment .theme-choice{min-height:26px;border-radius:999px;padding:0}
        body.sidebar-compact .theme-segment .theme-choice span{opacity:0;max-width:0;overflow:hidden;transform:translateX(-4px)}
        body.sidebar-compact .sidebar-user-card{grid-template-columns:1fr;justify-items:center;padding:.42rem}
        body.sidebar-compact .sidebar-user-card .avatar{width:30px;height:30px}
        body.sidebar-compact .sidebar-user-card .user-name,body.sidebar-compact .sidebar-user-card .user-meta{display:none}
        body.sidebar-compact .admin-sidebar .nav>*,body.sidebar-compact .admin-sidebar .nav-item,body.sidebar-compact .admin-sidebar .nav-link{min-width:0;max-width:100%}
        body.sidebar-compact .admin-sidebar .nav>.nav-item{display:flex;justify-content:center}
        body.sidebar-compact .admin-sidebar .nav>.nav-link,body.sidebar-compact .admin-sidebar .nav>.nav-item{width:48px;flex:0 0 auto}

        /* Sidebar close btn (mobile) */
        .sidebar-close{display:none;position:absolute;top:1rem;right:1rem;background:none;border:none;font-size:1.5rem;color:var(--adm-muted);cursor:pointer;min-height:44px;min-width:44px}

        /* ===== CARDS ===== */
        .card-surface{
            background:linear-gradient(160deg,color-mix(in srgb,var(--adm-surface) 96%,#1d4ed8 4%),var(--adm-surface));
            border:1px solid var(--adm-border);border-radius:16px;
            box-shadow:var(--adm-shadow-soft);transition:transform var(--t),box-shadow var(--t);
        }
        [data-theme="dark"] .card-surface{background:linear-gradient(165deg,rgba(11,18,38,.98),rgba(9,15,32,.95))}
        .card-surface:hover{transform:translateY(-1px);box-shadow:0 10px 24px rgba(15,23,42,.10)}

        /* ===== STAT CARDS ===== */
        .stat-card{border-radius:16px;padding:1.25rem;border-left:4px solid var(--adm-accent);transition:all var(--t)}
        .stat-card:hover{transform:translateY(-3px)}
        .stat-card:nth-child(1){border-left-color:#7c3aed}
        .stat-card:nth-child(2){border-left-color:#06b6d4}
        .stat-card:nth-child(3){border-left-color:#f59e0b}
        .stat-card:nth-child(4){border-left-color:#10b981}
        .stat-icon{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.35rem}

        /* ===== BUTTONS ===== */
        .btn{border-radius:11px;font-weight:600;min-height:40px;padding:.54rem 1rem;display:inline-flex;align-items:center;justify-content:center;gap:.42rem;border:1px solid transparent;transition:transform var(--t),box-shadow var(--t),background-color var(--t),color var(--t),border-color var(--t);font-family:'Outfit',sans-serif}
        .btn i{line-height:1}
        .btn-sm{min-height:33px;padding:.34rem .7rem;border-radius:9px;font-size:.8rem}
        .btn:hover{transform:translateY(-1px)}
        .btn:active{transform:translateY(0)}
        .btn:disabled,.btn.disabled{opacity:.62;transform:none;box-shadow:none}
        .btn-primary{background:linear-gradient(135deg,#7c6bff,#4ea3ff);border-color:transparent;color:#f8fbff;box-shadow:0 6px 16px rgba(124,107,255,.28)}
        .btn-primary:hover,.btn-primary:focus{color:#fff;box-shadow:0 8px 24px rgba(124,107,255,.38)}
        .btn-outline-primary{border-color:rgba(124,107,255,.38);color:#4c1d95;background:rgba(124,107,255,.08)}
        .btn-outline-primary:hover{background:rgba(124,107,255,.16);border-color:#7c6bff;color:#312e81;box-shadow:0 6px 16px rgba(124,107,255,.20)}
        [data-theme="dark"] .btn-outline-primary{border-color:rgba(147,161,198,.54);color:#ced9ff;background:rgba(124,107,255,.08)}
        [data-theme="dark"] .btn-outline-primary:hover{background:rgba(124,107,255,.22);border-color:#7c6bff;color:#f8fbff}
        .btn-outline-light{border-color:var(--adm-border);color:var(--adm-text);background:color-mix(in srgb,var(--adm-surface) 92%,transparent)}
        .btn-outline-light:hover{border-color:rgba(124,107,255,.38);background:rgba(124,107,255,.10);color:var(--adm-text)}
        [data-theme="dark"] .btn-outline-light{border-color:rgba(91,141,238,.28);color:#c8d8f8;background:rgba(9,16,36,.6)}
        [data-theme="dark"] .btn-outline-light:hover{border-color:rgba(91,141,238,.5);background:rgba(91,141,238,.16);color:#fff}
        .btn-outline-success{border-color:rgba(52,211,153,.5);color:#6ee7b7;background:rgba(16,185,129,.08)}
        .btn-outline-success:hover{border-color:rgba(52,211,153,.76);color:#ecfdf5;background:rgba(16,185,129,.22)}
        .btn-outline-info{border-color:rgba(34,211,238,.46);color:#67e8f9;background:rgba(8,145,178,.08)}
        .btn-outline-info:hover{border-color:rgba(34,211,238,.74);color:#ecfeff;background:rgba(8,145,178,.22)}
        .btn-outline-warning{border-color:rgba(251,191,36,.5);color:#fde68a;background:rgba(217,119,6,.08)}
        .btn-outline-warning:hover{border-color:rgba(251,191,36,.8);color:#fffbeb;background:rgba(217,119,6,.22)}
        .btn-outline-danger{border-color:rgba(248,113,113,.5);color:#fca5a5;background:rgba(220,38,38,.08)}
        .btn-outline-danger:hover{border-color:rgba(248,113,113,.8);color:#fef2f2;background:rgba(220,38,38,.22)}
        .btn-outline-secondary{border-color:rgba(148,163,184,.44);color:#94a3b8;background:rgba(148,163,184,.06)}
        .btn-outline-secondary:hover{background:rgba(148,163,184,.18);color:#f8fafc;border-color:rgba(148,163,184,.62)}

        /* Action buttons */
        .btn-action-view,.btn-action-edit,.btn-action-delete{position:relative;overflow:hidden;border-radius:999px!important;font-weight:700;letter-spacing:.015em;backdrop-filter:blur(3px);-webkit-backdrop-filter:blur(3px);pointer-events:auto;z-index:1}
        .btn-action-view{border-color:rgba(148,163,184,.56)!important;color:#e2e8f0!important;background:linear-gradient(135deg,rgba(51,65,85,.32),rgba(71,85,105,.22))}
        .btn-action-view:hover{border-color:rgba(226,232,240,.9)!important;color:#fff!important;background:linear-gradient(135deg,rgba(71,85,105,.52),rgba(100,116,139,.32));box-shadow:0 8px 20px rgba(51,65,85,.26)}
        .btn-action-edit{border-color:rgba(125,211,252,.70)!important;color:#dbeafe!important;background:linear-gradient(135deg,rgba(30,64,175,.28),rgba(14,116,144,.22))}
        .btn-action-edit:hover{border-color:rgba(191,219,254,.96)!important;color:#f8fbff!important;background:linear-gradient(135deg,rgba(37,99,235,.50),rgba(8,145,178,.34));box-shadow:0 8px 20px rgba(14,116,144,.30)}
        .btn-action-delete{border-color:rgba(252,165,165,.74)!important;color:#fee2e2!important;background:linear-gradient(135deg,rgba(153,27,27,.32),rgba(190,24,93,.24))}
        .btn-action-delete:hover{border-color:rgba(254,202,202,1)!important;color:#fff5f5!important;background:linear-gradient(135deg,rgba(220,38,38,.54),rgba(190,24,93,.32));box-shadow:0 8px 20px rgba(220,38,38,.30)}
        .table-action-bar{display:inline-flex;align-items:center;justify-content:flex-end;gap:.42rem;flex-wrap:nowrap}
        .table-action-bar form{display:inline-flex;margin:0}
        .table-action-bar .btn{min-width:44px}

        /* ===== TABLES ===== */
        .table{color:var(--adm-text)}
        [data-theme="dark"] .table{color:#e2eeff}
        .table thead th{color:var(--adm-muted);border-color:var(--adm-border);font-weight:700;text-transform:uppercase;font-size:.72rem;letter-spacing:.6px;background:color-mix(in srgb,var(--adm-surface) 92%,#1d4ed8 8%)}
        [data-theme="dark"] .table thead th{color:#7090b4;background:rgba(12,20,42,.8)}
        .table tbody td{border-color:var(--adm-border);background:color-mix(in srgb,var(--adm-surface) 97%,#1d4ed8 3%)}
        .table tbody tr:hover td{background:var(--adm-tint-soft)}
        [data-theme="dark"] .table tbody td{background:rgba(9,16,36,.72)}
        [data-theme="dark"] .table tbody tr:hover td{background:rgba(124,107,255,.12)}
        .table-responsive{border:1px solid var(--adm-border);border-radius:14px;overflow:hidden;box-shadow:0 6px 18px rgba(15,23,42,.07);background:color-mix(in srgb,var(--adm-surface) 96%,#1d4ed8 4%)}
        [data-theme="dark"] .table-responsive{border-color:rgba(124,107,255,.14);background:rgba(9,16,36,.7)}

        /* ===== FORMS ===== */
        .form-control,.form-select{background-color:var(--adm-surface);color:var(--adm-text);border-color:var(--adm-border);border-radius:11px;padding:.72rem 1rem;transition:border-color var(--t),box-shadow var(--t);font-family:'Outfit',sans-serif}
        [data-theme="dark"] .form-control,[data-theme="dark"] .form-select{background-color:rgba(9,16,36,.82);color:#e2eeff;border-color:rgba(124,107,255,.18)}
        .form-control:focus,.form-select:focus{border-color:var(--adm-accent);box-shadow:0 0 0 3px rgba(124,107,255,.14)}
        [data-theme="dark"] .form-control:focus,[data-theme="dark"] .form-select:focus{background-color:rgba(9,16,36,.96);color:#fff;border-color:#a78bfa}
        .form-control::placeholder{color:var(--adm-muted)}
        .form-label{color:var(--adm-text);font-weight:500}
        [data-theme="dark"] .form-label{color:#e2eeff}
        .form-text{color:#64748b}
        [data-theme="dark"] .form-text{color:#94a3b8}

        /* ===== PAGINATION ===== */
        .pagination .page-link{color:var(--adm-text);background-color:var(--adm-surface);border-color:var(--adm-border);border-radius:8px;margin:0 2px}
        .pagination .page-item.active .page-link{background:linear-gradient(135deg,var(--adm-accent),var(--adm-accent-2));border-color:transparent;color:#fff}

        /* ===== ALERTS ===== */
        .alert{border-radius:12px;border:none}
        .alert-success{background:rgba(16,185,129,.14);color:#059669}
        [data-theme="dark"] .alert-success{color:#34d399}
        .alert-danger{background:rgba(239,68,68,.14);color:#dc2626}
        [data-theme="dark"] .alert-danger{color:#f87171}
        .alert-info{background:rgba(56,189,248,.16);color:#082f49!important;border:1px solid rgba(14,165,233,.22)}
        [data-theme="dark"] .alert-info{background:rgba(14,165,233,.14);color:#e0f2fe!important;border-color:rgba(125,211,252,.22)}

        /* ===== DROPDOWN ===== */
        .dropdown-menu{background:rgba(255,255,255,.98);border-radius:14px;border-color:var(--adm-border);box-shadow:0 16px 36px rgba(15,23,42,.14)}
        .dropdown-item{color:var(--adm-text)}
        .dropdown-item:hover,.dropdown-item:focus{background:rgba(124,107,255,.08);color:var(--adm-accent)}
        [data-theme="dark"] .dropdown-menu{background:rgba(9,16,36,.97);border-color:rgba(124,107,255,.18)}
        [data-theme="dark"] .dropdown-item{color:#e2eeff}
        [data-theme="dark"] .dropdown-item:hover{background:rgba(124,107,255,.12);color:#f8fafc}

        /* ===== PAGE TITLE ===== */
        .page-title{font-weight:700;letter-spacing:-.01em;font-family:'Outfit',sans-serif}

        /* ===== COLOR OVERRIDES for shells ===== */
        [data-theme="light"] .admin-content-shell,
        [data-theme="light"] .admin-content-shell :is(h1,h2,h3,h4,h5,h6,p,span,label,small,strong,th,td,li,div,a,.page-title,.card-title,.form-label,.form-text,.text-muted,.table,.table *,.pagination .page-link){color:#000000!important}
        [data-theme="dark"] .admin-content-shell,
        [data-theme="dark"] .admin-content-shell :is(h1,h2,h3,h4,h5,h6,p,span,label,small,strong,th,td,li,div,a,.page-title,.card-title,.form-label,.form-text,.text-muted,.table,.table *,.pagination .page-link){color:#ffffff!important}
        [data-theme="light"] .admin-content-shell .form-control,[data-theme="light"] .admin-content-shell .form-select,[data-theme="light"] .admin-content-shell .input-group-text{color:#000000!important}
        [data-theme="dark"] .admin-content-shell .form-control,[data-theme="dark"] .admin-content-shell .form-select,[data-theme="dark"] .admin-content-shell .input-group-text{color:#ffffff!important}
        [data-theme="light"] .admin-content-shell .btn-primary,
        [data-theme="light"] .admin-content-shell .btn-primary:hover,
        [data-theme="light"] .admin-content-shell .btn-primary:focus,
        [data-theme="light"] .admin-content-shell .btn-danger,
        [data-theme="light"] .admin-content-shell .btn-danger:hover,
        [data-theme="light"] .admin-content-shell .btn-danger:focus,
        [data-theme="light"] .admin-content-shell .btn-success,
        [data-theme="light"] .admin-content-shell .btn-success:hover,
        [data-theme="light"] .admin-content-shell .btn-success:focus,
        [data-theme="light"] .admin-content-shell .btn-warning,
        [data-theme="light"] .admin-content-shell .btn-warning:hover,
        [data-theme="light"] .admin-content-shell .btn-warning:focus,
        [data-theme="light"] .admin-content-shell .btn-info,
        [data-theme="light"] .admin-content-shell .btn-info:hover,
        [data-theme="light"] .admin-content-shell .btn-info:focus,
        [data-theme="light"] .admin-content-shell .badge.bg-primary,
        [data-theme="light"] .admin-content-shell .badge.bg-danger,
        [data-theme="light"] .admin-content-shell .badge.bg-success,
        [data-theme="light"] .admin-content-shell .badge.bg-dark,
        [data-theme="light"] .admin-content-shell .badge.text-bg-primary,
        [data-theme="light"] .admin-content-shell .badge.text-bg-danger,
        [data-theme="light"] .admin-content-shell .badge.text-bg-success,
        [data-theme="light"] .admin-content-shell .badge.text-bg-dark,
        [data-theme="light"] .admin-content-shell .btn-action-delete:hover,
        [data-theme="light"] .admin-content-shell .btn-action-edit:hover,
        [data-theme="light"] .admin-content-shell .btn-action-view:hover{
            color:#ffffff!important;
        }
        [data-theme="light"] .admin-content-shell .btn-outline-danger,
        [data-theme="light"] .admin-content-shell .btn-action-delete{
            color:#b91c1c!important;
        }
        [data-theme="light"] .admin-content-shell .btn-outline-warning{
            color:#92400e!important;
        }
        [data-theme="light"] .admin-content-shell .btn-outline-success{
            color:#047857!important;
        }
        [data-theme="light"] .admin-content-shell .btn-outline-info{
            color:#0f766e!important;
        }
        [data-theme="light"] .admin-content-shell .btn-outline-primary:hover,
        [data-theme="light"] .admin-content-shell .btn-outline-secondary:hover,
        [data-theme="light"] .admin-content-shell .btn-outline-danger:hover,
        [data-theme="light"] .admin-content-shell .btn-outline-warning:hover,
        [data-theme="light"] .admin-content-shell .btn-outline-success:hover,
        [data-theme="light"] .admin-content-shell .btn-outline-info:hover{
            color:#ffffff!important;
        }
        .text-muted{color:var(--adm-muted)!important}
        [data-theme="light"] .text-muted{color:#56657f!important}
        [data-theme="dark"] .text-muted{color:#8898bc!important}
        [data-theme="dark"] .text-secondary{color:#93a8cc!important}
        [data-theme="dark"] .card,.modal-content{background:var(--adm-surface);border-color:var(--adm-border);color:#e2eeff}
        [data-theme="light"] .modal-content{background:rgba(255,255,255,.98);border-color:rgba(148,163,184,.22);color:#0f172a}
        [data-theme="dark"] .card-header,.card-footer{background:rgba(9,16,36,.84)!important;border-color:var(--adm-border);color:#e2eeff}
        [data-theme="dark"] .bg-white{background:rgba(9,16,36,.84)!important}
        [data-theme="dark"] .input-group-text{background:rgba(14,24,50,.84);border-color:rgba(124,107,255,.22);color:#93a8cc}
        [data-theme="dark"] .table-light th,[data-theme="dark"] .table-light td{background:rgba(14,24,50,.7)!important;color:#c8d8f8!important;border-color:rgba(124,107,255,.16)!important}
        [data-theme="dark"] .progress{background:rgba(51,65,85,.7)}
        [data-theme="dark"] .badge.bg-warning{color:#111827!important}
        [data-theme="dark"] .badge.bg-success-subtle{
            background:rgba(16,185,129,.2)!important;
            border-color:rgba(16,185,129,.3)!important;
            color:#d1fae5!important;
        }
        [data-theme="dark"] .badge.bg-info-subtle{
            background:rgba(6,182,212,.2)!important;
            border-color:rgba(6,182,212,.3)!important;
            color:#cffafe!important;
        }
        [data-theme="dark"] .badge.bg-primary-subtle{
            background:rgba(59,130,246,.2)!important;
            border-color:rgba(59,130,246,.3)!important;
            color:#dbeafe!important;
        }
        [data-theme="dark"] .badge.bg-secondary-subtle{
            background:rgba(100,116,139,.24)!important;
            border-color:rgba(148,163,184,.24)!important;
            color:#e2e8f0!important;
        }
        [data-theme="dark"] .badge.bg-warning-subtle{
            background:rgba(245,158,11,.22)!important;
            border-color:rgba(245,158,11,.32)!important;
            color:#fef3c7!important;
        }
        [data-theme="dark"] .badge.bg-danger-subtle{
            background:rgba(239,68,68,.2)!important;
            border-color:rgba(239,68,68,.3)!important;
            color:#fee2e2!important;
        }
        [data-theme="dark"] .badge.text-success,
        [data-theme="dark"] .text-success{
            color:#86efac!important;
        }
        [data-theme="dark"] .badge.text-info,
        [data-theme="dark"] .text-info,
        [data-theme="dark"] .text-info-emphasis{
            color:#67e8f9!important;
        }
        [data-theme="dark"] .badge.text-primary,
        [data-theme="dark"] .text-primary{
            color:#93c5fd!important;
        }
        [data-theme="dark"] .badge.text-secondary,
        [data-theme="dark"] .text-secondary{
            color:#cbd5e1!important;
        }
        [data-theme="dark"] .badge.text-danger,
        [data-theme="dark"] .text-danger{
            color:#fca5a5!important;
        }
        [data-theme="dark"] .badge.text-warning,
        [data-theme="dark"] .text-warning{
            color:#fde68a!important;
        }

        /* ===== MOBILE OVERLAY ===== */
        .sidebar-overlay{display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,.5);z-index:1020;backdrop-filter:blur(2px)}

        /* ===== ANIMATIONS ===== */
        @keyframes fadeIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
        .fade-in{animation:fadeIn .32s ease forwards}

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar{width:7px;height:7px}
        ::-webkit-scrollbar-track{background:transparent}
        ::-webkit-scrollbar-thumb{background:var(--adm-border);border-radius:4px}
        ::-webkit-scrollbar-thumb:hover{background:var(--adm-muted)}

        /* ===== RESPONSIVE ===== */
        @media(max-width:1199px){:root{--adm-sidebar-width:240px}}
        @media(max-width:991.98px){
            .admin-shell{grid-template-columns:1fr;padding:1rem;gap:1rem}
            .admin-content-shell{border-radius:15px;padding:.7rem}
            .admin-sidebar{
                position:fixed;top:0;left:0;width:280px;height:100vh;z-index:1030;
                border-radius:0 18px 18px 0;overflow-y:auto;transform:translateX(-108%);padding:1rem;
                box-shadow:0 24px 60px rgba(2,6,23,.26);
            }
            .admin-sidebar.show{transform:translateX(0)}
            .sidebar-overlay.show{display:block}
            .sidebar-close{display:block}
            #adminNavbar{
                margin-top:.85rem;padding:1rem;border-radius:20px;
                border:1px solid var(--adm-border);
                background:color-mix(in srgb,var(--adm-surface) 94%,#7c6bff 6%);
                box-shadow:0 16px 34px rgba(15,23,42,.10);
            }
            [data-theme="dark"] #adminNavbar{
                background:rgba(8,15,34,.96);
                border-color:rgba(124,107,255,.18);
            }
            #adminNavbar .navbar-nav{width:100%;padding-top:.2rem}
            #adminNavbar .nav-item,
            #adminNavbar .dropdown{width:100%}
            #adminNavbar .nav-adm-btn,
            #adminNavbar .dropdown-toggle{
                width:100%;justify-content:center;min-height:46px;border-radius:12px;
                background:color-mix(in srgb,var(--adm-surface) 96%,#ede9fe 4%);
                border:1px solid color-mix(in srgb,var(--adm-border) 80%,transparent);
            }
            [data-theme="dark"] #adminNavbar .nav-adm-btn,
            [data-theme="dark"] #adminNavbar .dropdown-toggle{
                background:rgba(11,20,42,.82);
                border-color:rgba(124,107,255,.15);
            }
            .card-surface{border-radius:15px;padding:1rem}
            .stat-card{padding:1rem;border-radius:12px}
            .page-title{font-size:1.2rem!important}
            .admin-sidebar .nav{gap:.34rem}
            .admin-sidebar .nav-link{min-height:46px;border-radius:12px}
            .admin-sidebar .dropdown-item{min-height:40px;border-radius:12px}
            .sidebar-section-title{margin-top:.35rem}
            .admin-sidebar-footer{margin-top:.55rem;padding-top:.85rem}
            /* Page actions stacking on tablet */
            .page-actions{width:100%;flex-direction:column}
            .page-actions .btn{width:100%;justify-content:center}
            .filter-actions{flex-direction:column;align-items:stretch!important}
            .filter-actions .btn{width:100%;justify-content:center}
        }
        @media(max-width:767.98px){
            .admin-shell{padding:.75rem;gap:.75rem}
            .navbar{padding:.5rem 0}
            .admin-sidebar{width:264px;padding:.95rem}
            .card-surface{border-radius:12px;padding:.875rem}
            .stat-card{padding:.875rem;border-left-width:3px}
            .page-title{font-size:1.1rem!important}
            .btn-mobile-block{width:100%;margin-bottom:.5rem}
            .table-responsive{border-radius:10px;font-size:.8rem;overflow-x:auto}
            .navbar .container-fluid{padding-inline:1rem!important}
            #adminNavbar .navbar-nav{gap:.55rem!important;padding-top:.25rem}
            #adminNavbar .nav-adm-btn,
            #adminNavbar .dropdown-toggle{min-height:44px;font-size:.92rem}
            body::before{display:none}
            .navbar,
            .admin-content-shell,
            .admin-sidebar,
            .card-surface,
            .table-responsive,
            .dropdown-menu,
            .btn-primary{box-shadow:none!important}
            .navbar,
            #adminNavbar,
            .sidebar-overlay{backdrop-filter:none!important;-webkit-backdrop-filter:none!important}
            .card-surface:hover,
            .btn:hover{transform:none}
            *,*::before,*::after{transition:none!important;animation:none!important}
            /* Mobile card-based table rows */
            .mobile-card-table thead{display:none}
            .mobile-card-table tbody tr{
                display:block;border:1px solid var(--adm-border);border-radius:14px;
                margin-bottom:.75rem;padding:.85rem;background:var(--adm-surface);
                box-shadow:0 2px 8px rgba(15,23,42,.06);
            }
            [data-theme="dark"] .mobile-card-table tbody tr{background:rgba(9,16,36,.82)}
            .mobile-card-table tbody td{
                display:flex;align-items:center;justify-content:space-between;
                padding:.4rem 0;border:none;font-size:.85rem;gap:.5rem;
            }
            .mobile-card-table tbody td:first-child{padding-top:0}
            .mobile-card-table tbody td:last-child{
                padding-top:.65rem;border-top:1px solid var(--adm-border);margin-top:.35rem;
                justify-content:flex-end;
            }
            .mobile-card-table tbody td::before{
                content:attr(data-label);font-weight:700;font-size:.72rem;
                text-transform:uppercase;letter-spacing:.06em;
                color:var(--adm-muted);white-space:nowrap;flex-shrink:0;
            }
            .mobile-card-table tbody td.no-label::before{display:none}
            .mobile-card-table tbody td.no-label{justify-content:flex-start;padding-top:0;border-top:none;margin-top:0}
            /* Table action bar on mobile */
            .table-action-bar{justify-content:flex-end;gap:.35rem}
            /* Page header on mobile: stack */
            .page-header-row{flex-direction:column;align-items:flex-start!important}
            .page-header-row .page-actions{width:100%}
        }
        @media(max-width:575.98px){
            .admin-content-shell{border-radius:12px;padding:.6rem}
            .admin-shell{padding:.5rem;gap:.5rem}
            .admin-sidebar{width:242px;padding:.75rem}
            .card-surface{border-radius:10px;padding:.75rem}
            .stat-card{padding:.75rem;border-radius:10px;border-left-width:3px}
            .stat-icon{width:32px;height:32px;font-size:1rem}
            .page-title{font-size:1rem!important}
            .table{font-size:.78rem}
            .table thead th{font-size:.64rem;padding:.54rem .42rem}
            .table tbody td{padding:.54rem .42rem}
            #adminNavbar{padding:.8rem;border-radius:14px}
            #adminNavbar .nav-adm-btn,
            #adminNavbar .dropdown-toggle{border-radius:12px}
            .admin-sidebar .nav-link{font-size:.92rem}
            .admin-sidebar .dropdown-item{font-size:.84rem}
            /* Tighter stat cards on xs */
            .booking-stat-value,.jadwal-stat-value{font-size:1.3rem!important}
        }
        @media(max-width:360px){
            .admin-sidebar{width:224px}
            .card-surface{padding:.625rem;border-radius:8px}
            .page-title{font-size:.93rem!important}
        }
        @media(max-height:500px) and (orientation:landscape){
            .navbar{padding:.38rem 0}
            .admin-sidebar{padding:.72rem}
            .card-surface{padding:.72rem}
        }
        @media(pointer:coarse){
            .btn,.nav-link,.form-control,.form-select,.dropdown-item{min-height:44px}
            .navbar-toggler,.sidebar-close{min-height:44px;min-width:44px}
            .admin-sidebar .nav-link{min-height:44px}
            .page-link{min-height:36px;min-width:36px;display:flex;align-items:center;justify-content:center}
            .form-check-input{min-height:20px;min-width:20px}
        }
    </style>
</head>
<body>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container-fluid px-3 px-lg-4">
        <button class="navbar-toggler me-2" type="button" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="bi bi-list" style="color:var(--adm-text)"></i>
        </button>
        <a class="brand-mark-adm navbar-brand" href="{{ route('admin.dashboard') }}">
            <img class="brand-logo-adm" src="{{ asset('images/logo-eventix-brand.png') }}" alt="Eventix">
            <span class="brand-sep-adm d-none d-sm-block"></span>
            <span class="brand-sub-adm d-none d-sm-block">Admin</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-three-dots-vertical" style="color:var(--adm-text)"></i>
        </button>

        <div class="collapse navbar-collapse" id="adminNavbar">
            @php
                $adminNav = auth('admin')->user();
            @endphp
            <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                @if (auth('admin')->check())
                    <li class="nav-item dropdown">
                        <a class="nav-adm-btn dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="gap:.6rem">
                            <span class="admin-avatar">
                                @if ($adminNav?->profile_photo_url)
                                    <img src="{{ $adminNav->profile_photo_url }}" alt="{{ $adminNav->name }}">
                                @else
                                    {{ strtoupper(substr((string) $adminNav->name, 0, 1)) }}
                                @endif
                            </span>
                            <span class="d-none d-md-inline">{{ $adminNav->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end admin-account-menu" style="padding:.5rem">
                            <li><a class="dropdown-item" href="{{ route('admin.account.edit') }}"><i class="bi bi-person-circle me-2"></i>Informasi Akun</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.account.edit') }}"><i class="bi bi-shield-lock me-2"></i>Ganti Password</a></li>
                            @if ($adminNav->is_owner)
                                <li><a class="dropdown-item" href="{{ route('admin.access-requests.index') }}"><i class="bi bi-person-check me-2"></i>Persetujuan Owner</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="post" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Log Out</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<main class="pb-5">
    <div class="admin-shell">
        <aside class="admin-sidebar" id="adminSidebar">
            <button class="sidebar-close d-lg-none" type="button" id="sidebarClose" aria-label="Close sidebar">
                <i class="bi bi-x-lg"></i>
            </button>

            <div class="admin-sidebar-brand">
                <div class="admin-brand-row">
                    <img class="brand-logo-sm-adm" src="{{ asset('images/logo-eventix-brand.png') }}" alt="Eventix">
                    <div class="fw-semibold" style="font-size:.84rem">
                        <span class="brand-full">Admin Panel</span>
                        <span class="brand-compact">ADM</span>
                    </div>
                    <button class="sidebar-mode-toggle d-none d-lg-inline-flex" type="button" id="sidebarModeToggle" title="Toggle sidebar mode">
                        <i class="bi bi-layout-sidebar-inset"></i>
                    </button>
                </div>
                <div class="sidebar-brand-meta">
                    <div class="text-muted" style="font-size:.72rem">Panel Admin</div>
                    <div class="fw-semibold" style="font-size:.82rem">Kelola Eventix</div>
                </div>
            </div>

            @php
                $manajemenOpen = request()->routeIs('admin.vouchers.*') || request()->routeIs('admin.reviews.*') || request()->routeIs('admin.wishlists.*') || request()->routeIs('admin.audit.*');
                $masterDataOpen = request()->routeIs('admin.venues.*') || request()->routeIs('admin.events.*') || request()->routeIs('admin.studios.*');
                $operasionalOpen = request()->routeIs('admin.jadwals.*') || request()->routeIs('admin.pemesanans.*');
                $komunikasiOpen = request()->routeIs('admin.notifications.*');
            @endphp

            <nav class="nav flex-column">
                <div class="sidebar-section-title">Main</div>
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i><span class="label-text">Dashboard</span></a>
                <a class="nav-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}" href="{{ route('admin.analytics.dashboard') }}"><i class="bi bi-graph-up"></i><span class="label-text">Analytics</span></a>
                <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}"><i class="bi bi-file-earmark-text"></i><span class="label-text">Laporan</span></a>
                <a class="nav-link {{ request()->routeIs('admin.account.*') ? 'active' : '' }}" href="{{ route('admin.account.edit') }}"><i class="bi bi-person-gear"></i><span class="label-text">Pengaturan Akun</span></a>
                <a class="nav-link {{ request()->routeIs('admin.settings.payment.*') ? 'active' : '' }}" href="{{ route('admin.settings.payment.edit') }}"><i class="bi bi-wallet2"></i><span class="label-text">Pembayaran</span></a>
                @if(auth('admin')->user()?->is_owner)
                    <a class="nav-link {{ request()->routeIs('admin.access-requests.*') ? 'active' : '' }}" href="{{ route('admin.access-requests.index') }}"><i class="bi bi-person-check"></i><span class="label-text">Persetujuan Owner</span></a>
                @endif

                <div class="sidebar-section-title">Management</div>
                <div class="nav-item">
                    <a class="nav-link dropdown-toggle {{ $manajemenOpen ? 'active' : '' }}" href="#" data-bs-toggle="collapse" data-bs-target="#manajemenMenu" aria-expanded="{{ $manajemenOpen ? 'true' : 'false' }}"><i class="bi bi-gear-wide-connected"></i><span class="label-text">Manajemen</span></a>
                    <div class="collapse {{ $manajemenOpen ? 'show' : '' }}" id="manajemenMenu">
                        <a class="dropdown-item {{ request()->routeIs('admin.vouchers.*') ? 'active' : '' }}" href="{{ route('admin.vouchers.index') }}"><span class="label-text">Voucher</span></a>
                        <a class="dropdown-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}"><span class="label-text">Review</span></a>
                        <a class="dropdown-item {{ request()->routeIs('admin.wishlists.*') ? 'active' : '' }}" href="{{ route('admin.wishlists.index') }}"><span class="label-text">Wishlist</span></a>
                        <a class="dropdown-item {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}" href="{{ route('admin.audit.index') }}"><span class="label-text">Audit Log</span></a>
                    </div>
                </div>
                <div class="nav-item">
                    <a class="nav-link dropdown-toggle {{ $masterDataOpen ? 'active' : '' }}" href="#" data-bs-toggle="collapse" data-bs-target="#masterDataMenu" aria-expanded="{{ $masterDataOpen ? 'true' : 'false' }}"><i class="bi bi-database"></i><span class="label-text">Master Data</span></a>
                    <div class="collapse {{ $masterDataOpen ? 'show' : '' }}" id="masterDataMenu">
                        <a class="dropdown-item {{ request()->routeIs('admin.venues.*') ? 'active' : '' }}" href="{{ route('admin.venues.index') }}"><span class="label-text">Tempat Acara</span></a>
                        <a class="dropdown-item {{ request()->routeIs('admin.events.*') ? 'active' : '' }}" href="{{ route('admin.events.index') }}"><span class="label-text">Acara</span></a>
                        <a class="dropdown-item {{ request()->routeIs('admin.studios.*') ? 'active' : '' }}" href="{{ route('admin.studios.index') }}"><span class="label-text">Ruang/Panggung</span></a>
                    </div>
                </div>
                <div class="nav-item">
                    <a class="nav-link dropdown-toggle {{ $operasionalOpen ? 'active' : '' }}" href="#" data-bs-toggle="collapse" data-bs-target="#operasionalMenu" aria-expanded="{{ $operasionalOpen ? 'true' : 'false' }}"><i class="bi bi-briefcase"></i><span class="label-text">Operasional</span></a>
                    <div class="collapse {{ $operasionalOpen ? 'show' : '' }}" id="operasionalMenu">
                        <a class="dropdown-item {{ request()->routeIs('admin.jadwals.*') ? 'active' : '' }}" href="{{ route('admin.jadwals.index') }}"><span class="label-text">Sesi</span></a>
                        <a class="dropdown-item {{ request()->routeIs('admin.pemesanans.*') ? 'active' : '' }}" href="{{ route('admin.pemesanans.index') }}"><span class="label-text">Pesanan</span></a>
                    </div>
                </div>

                <div class="sidebar-section-title">Communications</div>
                <div class="nav-item">
                    <a class="nav-link dropdown-toggle {{ $komunikasiOpen ? 'active' : '' }}" href="#" data-bs-toggle="collapse" data-bs-target="#komunikasiMenu" aria-expanded="{{ $komunikasiOpen ? 'true' : 'false' }}">
                        <i class="bi bi-chat-dots"></i><span class="label-text">Komunikasi</span>
                    </a>
                    <div class="collapse {{ $komunikasiOpen ? 'show' : '' }}" id="komunikasiMenu">
                        <a class="dropdown-item {{ request()->routeIs('admin.notifications.create') || request()->routeIs('admin.notifications.index') ? 'active' : '' }}" href="{{ route('admin.notifications.create') }}"><span class="label-text">Email Notifikasi</span></a>
                    </div>
                </div>
            </nav>

            <div class="admin-sidebar-footer">
                @auth('admin')
                <div class="sidebar-user-card mb-3">
                    <div class="avatar">
                        @php $sidebarAdmin = auth('admin')->user(); @endphp
                        @if ($sidebarAdmin?->profile_photo_url)
                            <img src="{{ $sidebarAdmin->profile_photo_url }}" alt="{{ $sidebarAdmin->name }}">
                        @else
                            {{ strtoupper(substr($sidebarAdmin->name, 0, 2)) }}
                        @endif
                    </div>
                    <div class="user-copy">
                        <div class="user-name text-truncate">{{ auth('admin')->user()->name }}</div>
                        <div class="user-meta">
                            @if(auth('admin')->user()->is_owner)
                                <span class="owner-badge"><i class="bi bi-shield-check-fill"></i>Owner</span>
                            @else
                                <i class="bi bi-person-fill"></i>Vendor
                            @endif
                        </div>
                    </div>
                </div>
                @endauth
                <div class="text-center mt-2">
                    <small class="text-muted" style="font-size:.64rem">
                        <i class="bi bi-lightning-charge-fill text-warning me-1"></i>Eventix v1.0
                    </small>
                </div>
            </div>
        </aside>

        <section class="admin-content-shell fade-in">
            <div class="admin-page-stack">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @yield('content')
            </div>
        </section>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
<script>
(function(){
    const root=document.documentElement;
    root.setAttribute('data-theme','dark');
    root.style.background='#020614';
    root.style.colorScheme='dark';
    try{localStorage.removeItem('eventix-theme')}catch(e){}
    const sidebarModeKey='eventix-admin-sidebar';
    const sidebarModeStored=localStorage.getItem(sidebarModeKey);
    if(sidebarModeStored==='compact'&&window.innerWidth>=992){document.body.classList.add('sidebar-compact')}

    // Sidebar compact
    const sidebarModeToggle=document.getElementById('sidebarModeToggle');
    let sidebarTooltips=[];
    const disposeSidebarTooltips=()=>{sidebarTooltips.forEach(t=>t.dispose());sidebarTooltips=[];document.querySelectorAll('#adminSidebar [data-bs-toggle="tooltip"]').forEach(el=>{el.removeAttribute('data-bs-toggle');el.removeAttribute('data-bs-placement');el.removeAttribute('data-bs-title');el.removeAttribute('title')})};
    const initSidebarTooltips=()=>{
        if(typeof bootstrap==='undefined')return;disposeSidebarTooltips();
        if(!document.body.classList.contains('sidebar-compact')||window.innerWidth<992)return;
        const tooltipItems=document.querySelectorAll('#adminSidebar .nav-link, #adminSidebar .dropdown-item');
        tooltipItems.forEach(item=>{
            const labelEl=item.querySelector('.label-text');const label=(labelEl?.textContent||'').trim();if(!label)return;
            item.setAttribute('data-bs-toggle','tooltip');item.setAttribute('data-bs-placement','right');item.setAttribute('data-bs-title',label);item.setAttribute('title',label);
            sidebarTooltips.push(new bootstrap.Tooltip(item,{trigger:'hover focus',container:'body',customClass:'admin-sidebar-tooltip'}));
        });
    };
    const syncSidebarMode=()=>{
        if(window.innerWidth<992){document.body.classList.remove('sidebar-compact');disposeSidebarTooltips();return}
        const mode=localStorage.getItem(sidebarModeKey)||'expanded';
        document.body.classList.toggle('sidebar-compact',mode==='compact');
        if(mode==='compact'){initSidebarTooltips()}else{disposeSidebarTooltips()}
    };
    syncSidebarMode();
    if(sidebarModeToggle){
        sidebarModeToggle.addEventListener('click',()=>{
            const compact=document.body.classList.toggle('sidebar-compact');
            localStorage.setItem(sidebarModeKey,compact?'compact':'expanded');
            if(compact){initSidebarTooltips()}else{disposeSidebarTooltips()}
        });
    }
    const compactParentLinks=document.querySelectorAll('#adminSidebar .nav-item > .nav-link.dropdown-toggle');
    compactParentLinks.forEach(link=>{
        link.addEventListener('click',(event)=>{
            if(window.innerWidth<992||!document.body.classList.contains('sidebar-compact'))return;
            const targetSelector=link.getAttribute('data-bs-target');
            const collapseEl=targetSelector?document.querySelector(targetSelector):link.nextElementSibling;
            const firstChildLink=collapseEl?collapseEl.querySelector('.dropdown-item[href]'):null;
            if(firstChildLink){event.preventDefault();window.location.href=firstChildLink.getAttribute('href')}
        });
    });
    document.addEventListener('keydown',(event)=>{
        const isShortcut=(event.ctrlKey||event.metaKey)&&event.key.toLowerCase()==='b';
        if(!isShortcut||window.innerWidth<992)return;
        const activeTag=(document.activeElement?.tagName||'').toLowerCase();
        const isTypingContext=['input','textarea','select'].includes(activeTag)||document.activeElement?.isContentEditable;
        if(isTypingContext)return;
        event.preventDefault();
        const compact=document.body.classList.toggle('sidebar-compact');
        localStorage.setItem(sidebarModeKey,compact?'compact':'expanded');
        if(compact){initSidebarTooltips()}else{disposeSidebarTooltips()}
    });

    // Mobile sidebar
    const sidebar=document.getElementById('adminSidebar');
    const sidebarToggle=document.getElementById('sidebarToggle');
    const sidebarClose=document.getElementById('sidebarClose');
    const overlay=document.getElementById('sidebarOverlay');
    function toggleSidebar(){sidebar.classList.toggle('show');overlay.classList.toggle('show');document.body.style.overflow=sidebar.classList.contains('show')?'hidden':''}
    function closeSidebar(){sidebar.classList.remove('show');overlay.classList.remove('show');document.body.style.overflow=''}
    if(sidebarToggle)sidebarToggle.addEventListener('click',toggleSidebar);
    if(sidebarClose)sidebarClose.addEventListener('click',closeSidebar);
    if(overlay)overlay.addEventListener('click',closeSidebar);
    window.addEventListener('resize',syncSidebarMode);
    window.addEventListener('popstate',closeSidebar);
})();
</script>
</body>
</html>
