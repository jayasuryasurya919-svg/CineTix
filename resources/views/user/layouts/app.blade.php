<!doctype html>
<html lang="id" data-theme="dark" style="background:#020614;color-scheme:dark;">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Eventix - Sistem Pemesanan Tiket Event">
    <meta name="color-scheme" content="dark">
    <title>Eventix</title>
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
        /* ===== TOKENS ===== */
        :root {
            --ct-primary: #1d4ed8;
            --ct-primary-2: #0f766e;
            --ct-accent2: #f59e0b;
            --ct-text: #132033;
            --ct-muted: #627086;
            --ct-border: rgba(15, 23, 42, 0.09);
            --ct-surface: rgba(255, 255, 255, 0.9);
            --ct-surface-2: #f6f2ea;
            --ct-nav: rgba(255, 252, 247, 0.9);
            --ct-bg:
                radial-gradient(circle at 10% 12%, rgba(255, 255, 255, 0.98), transparent 28%),
                radial-gradient(circle at 82% 18%, rgba(225, 236, 255, 0.86), transparent 30%),
                linear-gradient(165deg, #fbf6ee 0%, #f5efe5 42%, #eceff7 100%);
            --ct-shadow-soft: 0 16px 34px rgba(15, 23, 42, 0.07);
            --ct-shadow-strong: 0 30px 70px rgba(15, 23, 42, 0.12);
            --ct-tint-soft: rgba(29, 78, 216, 0.07);
            --ct-glow: rgba(29, 78, 216, 0.16);
            --t: .28s cubic-bezier(.16,1,.3,1);
        }
        [data-theme="dark"] {
            --ct-primary: #8ab4ff;
            --ct-primary-2: #4fd1c5;
            --ct-accent2: #fbbf24;
            --ct-text: #edf3ff;
            --ct-muted: #94a7c6;
            --ct-border: rgba(148, 163, 184, 0.14);
            --ct-surface: rgba(7, 14, 28, 0.9);
            --ct-surface-2: rgba(12, 23, 44, 0.86);
            --ct-nav: rgba(4, 10, 22, 0.84);
            --ct-bg:
                radial-gradient(circle at 14% 18%, rgba(56, 189, 248, 0.12), transparent 30%),
                radial-gradient(circle at 80% 12%, rgba(99, 102, 241, 0.16), transparent 28%),
                radial-gradient(circle at 72% 82%, rgba(245, 158, 11, 0.08), transparent 22%),
                linear-gradient(150deg, #02050f 0%, #081224 46%, #0b1932 100%);
            --ct-tint-soft: rgba(79, 209, 197, 0.1);
            --ct-glow: rgba(138, 180, 255, 0.18);
            --ct-shadow-soft: 0 18px 38px rgba(1, 4, 12, 0.42);
            --ct-shadow-strong: 0 30px 74px rgba(1, 4, 12, 0.58);
        }
        html[data-theme="light"] {
            color-scheme: dark !important;
            background: #020614 !important;
        }
        html[data-theme="light"] body {
            background:
                radial-gradient(circle at 14% 18%, rgba(56, 189, 248, 0.12), transparent 30%),
                radial-gradient(circle at 80% 12%, rgba(99, 102, 241, 0.16), transparent 28%),
                radial-gradient(circle at 72% 82%, rgba(245, 158, 11, 0.08), transparent 22%),
                linear-gradient(150deg, #02050f 0%, #081224 46%, #0b1932 100%) !important;
            color: #edf3ff !important;
        }

        *,*::before,*::after{box-sizing:border-box}
        html{scroll-behavior:smooth}
        body {
            font-family:'Outfit',system-ui,sans-serif;
            background: var(--ct-bg);
            color: var(--ct-text);
            min-height:100vh;
            display:flex;flex-direction:column;
            overflow-x:hidden;
            transition:background var(--t),color var(--t);
        }
        body::before {
            content:"";position:fixed;inset:0;pointer-events:none;
            background-image:
                linear-gradient(rgba(148,163,184,0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148,163,184,0.045) 1px, transparent 1px);
            background-size: 34px 34px;
            mask-image: radial-gradient(circle at center, rgba(0,0,0,.72), transparent 92%);
            opacity:.48;z-index:-1;
        }
        [data-theme="light"] body::before{opacity:.32}
        [data-theme="light"] body{
            background: var(--ct-bg);
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background:var(--ct-nav);
            border-bottom:1px solid var(--ct-border);
            backdrop-filter:blur(18px) saturate(165%);
            -webkit-backdrop-filter:blur(18px) saturate(165%);
            padding:1rem 0;
            z-index:1030;
            box-shadow:0 12px 36px rgba(15,23,42,0.06);
            transition:background var(--t),border-color var(--t),box-shadow var(--t);
        }
        [data-theme="dark"] .navbar{
            background:rgba(4,10,22,.72);
            border-bottom-color:rgba(138,180,255,.12);
            box-shadow:0 14px 42px rgba(0,0,0,.28);
        }
        .navbar-toggler{border:none;padding:.5rem;color:var(--ct-text)}
        .navbar-toggler:focus{box-shadow:none}
        .navbar-toggler i{font-size:1.45rem}
        [data-theme="light"] .navbar-toggler{color:#0f172a}
        [data-theme="dark"] .navbar-toggler{color:#e2eeff}

        /* Brand mark */
        .brand-mark{display:inline-flex;align-items:center;gap:14px;text-decoration:none}
        .brand-mark img{
            height:78px;width:auto;object-fit:contain;display:block;transition:filter var(--t),opacity var(--t),transform var(--t);
            opacity:.98;
        }
        [data-theme="dark"] .brand-mark img{
            filter:brightness(1.28) contrast(1.18) drop-shadow(0 0 10px rgba(148, 163, 184, 0.14));
        }
        .brand-mark:hover img{
            transform:translateY(-1px);
        }
        .brand-sep{
            width:1px;
            height:22px;
            background:linear-gradient(180deg, rgba(148, 163, 184, 0.08), rgba(148, 163, 184, 0.55), rgba(148, 163, 184, 0.08));
        }
        .brand-sub{
            font-size:1.08rem;
            font-weight:700;
            letter-spacing:.14em;
            text-transform:uppercase;
            color:var(--ct-muted);
        }
        [data-theme="dark"] .brand-sub{
            color:#a7b8d8;
        }

        /* Nav links */
        .nav-link {
            padding:.62rem 1.08rem!important;border-radius:999px;
            transition:all var(--t);font-weight:500;
            color:var(--ct-text)!important;
            display:flex;align-items:center;gap:.48rem;position:relative;
        }
        .nav-link:hover{background:rgba(29,78,216,.08);color:var(--ct-primary)!important}
        .nav-link.active{
            background:linear-gradient(135deg, rgba(29,78,216,.12), rgba(15,118,110,.08));
            color:var(--ct-primary)!important;
            font-weight:700;
            box-shadow: inset 0 0 0 1px rgba(29,78,216,.08);
        }
        .nav-link.active::after{
            content:"";position:absolute;left:16px;right:16px;bottom:6px;
            height:3px;border-radius:999px;
            background:linear-gradient(90deg,var(--ct-primary),var(--ct-primary-2),var(--ct-accent2));
        }
        [data-theme="dark"] .nav-link{color:#c8d8f8!important}
        [data-theme="dark"] .nav-link:hover,[data-theme="dark"] .nav-link.active{color:#d9e7ff!important}

        /* Navbar right */
        .navbar-actions{display:flex;align-items:center;gap:.65rem}
        .nav-action-btn{
            height:40px;border-radius:14px;border:1px solid var(--ct-border);
            background:var(--ct-surface);color:var(--ct-text);
            display:inline-flex;align-items:center;justify-content:center;gap:.42rem;
            padding:0 1rem;font-weight:700;font-size:.85rem;cursor:pointer;
            transition:all var(--t);text-decoration:none;
            box-shadow:0 8px 20px rgba(15,23,42,.04);
        }
        .nav-action-btn:hover{border-color:rgba(29,78,216,.2);background:rgba(29,78,216,.07);color:var(--ct-primary);transform:translateY(-1px)}
        .nav-action-btn.icon-only{width:40px;padding:0}
        [data-theme="dark"] .nav-action-btn{background:rgba(10,20,38,.76);border-color:rgba(138,180,255,.16);color:#d7e6ff;box-shadow:none}
        [data-theme="dark"] .nav-action-btn:hover{border-color:rgba(79,209,197,.26);color:#f4fbff;background:rgba(79,209,197,.1)}

        /* Notification badge */
        .notif-badge{
            position:absolute;top:-4px;right:-4px;
            min-width:16px;height:16px;padding:0 4px;
            border-radius:999px;background:#ef4444;
            color:#fff;font-size:.6rem;font-weight:700;
            display:flex;align-items:center;justify-content:center;
            border:2px solid var(--ct-nav);
        }

        /* Notification dropdown */
        .notification-dropdown{
            min-width:340px;max-width:380px;border-radius:18px;
            border:1px solid var(--ct-border);
            box-shadow:0 20px 56px rgba(0,0,0,.16);
            overflow:hidden;
        }
        [data-theme="dark"] .notification-dropdown{background:rgba(9,16,36,.98);border-color:rgba(91,141,238,.2)}
        .notification-header{padding:1rem 1.25rem;border-bottom:1px solid var(--ct-border)}
        .notification-item{padding:.85rem 1.25rem;border-bottom:1px solid var(--ct-border);transition:background var(--t)}
        .notification-item:hover{background:rgba(91,141,238,.07)}
        .notification-item.unread{background:rgba(91,141,238,.09)}
        .notification-footer{padding:.72rem 1.25rem;text-align:center;border-top:1px solid var(--ct-border)}

        /* ===== MAIN ===== */
        main{flex:1;padding:2rem 0}
        main>.container{max-width:1280px}
        .page-shell{
            position:relative;padding:clamp(1rem,1.2vw,1.4rem);
            border-radius:28px;border:1px solid var(--ct-border);
            background:
                linear-gradient(180deg, rgba(255,255,255,.6), rgba(255,255,255,.34)),
                linear-gradient(168deg,color-mix(in srgb,var(--ct-surface) 97%,#e2e8f0 3%),var(--ct-surface));
            box-shadow:var(--ct-shadow-soft);isolation:isolate;overflow:hidden;
        }
        [data-theme="dark"] .page-shell{
            background:
                linear-gradient(180deg, rgba(255,255,255,.02), rgba(255,255,255,0)),
                linear-gradient(162deg,rgba(7,14,28,.94),rgba(10,24,45,.84));
            border-color:rgba(138,180,255,.1);
        }
        .page-stack>*+*{margin-top:1rem}
        .page-stack>*,
        .page-stack .row,
        .page-stack [class*="col-"]{min-width:0}
        .page-stack .glass-card,.page-stack .hero,.page-stack .table-responsive,.page-stack .card{animation:fadeIn .34s ease both}
        .page-stack .glass-card:nth-child(2),.page-stack .card:nth-child(2){animation-delay:.04s}
        .page-stack .glass-card:nth-child(3),.page-stack .card:nth-child(3){animation-delay:.08s}

        /* ===== CARDS ===== */
        .glass-card{
            background:
                linear-gradient(180deg, rgba(255,255,255,.52), rgba(255,255,255,.2)),
                linear-gradient(160deg,color-mix(in srgb,var(--ct-surface) 97%,#1d4ed8 3%),var(--ct-surface));
            border:1px solid var(--ct-border);box-shadow:var(--ct-shadow-soft);
            border-radius:22px;transition:transform var(--t),box-shadow var(--t),border-color var(--t);
        }
        .glass-card:hover{transform:translateY(-3px);box-shadow:0 18px 38px rgba(15,23,42,.11);border-color:rgba(29,78,216,.14)}
        [data-theme="dark"] .glass-card{
            background:
                linear-gradient(180deg, rgba(255,255,255,.02), rgba(255,255,255,0)),
                linear-gradient(165deg,rgba(10,18,34,.98),rgba(8,16,31,.95));
            border-color:rgba(138,180,255,.12);
        }

        /* ===== BUTTONS ===== */
        .btn-primary{
            background:linear-gradient(135deg,var(--ct-primary),var(--ct-primary-2));
            border:none;box-shadow:0 10px 24px rgba(29,78,216,.24);
            font-weight:700;transition:all var(--t);color:#fff;
        }
        .btn-primary:hover{transform:translateY(-1px);box-shadow:0 14px 30px rgba(29,78,216,.28);color:#fff}
        .btn{border-radius:14px;font-weight:700;font-family:'Outfit',sans-serif}
        .btn-outline-light{
            border-color:var(--ct-border);color:var(--ct-text);
            background:var(--ct-surface);transition:all var(--t);
        }
        .btn-outline-light:hover{background:rgba(29,78,216,.08);border-color:rgba(29,78,216,.22);color:var(--ct-text)}
        [data-theme="dark"] .btn-outline-light{border-color:rgba(138,180,255,.18);color:#d7e6ff;background:rgba(10,18,34,.72)}
        [data-theme="dark"] .btn-outline-light:hover{background:rgba(79,209,197,.1);color:#fff;border-color:rgba(79,209,197,.22)}

        /* ===== HERO ===== */
        .hero{
            background:linear-gradient(135deg,#f0f4ff 0%,#e0e8f5 100%);
            border:1px solid var(--ct-border);border-radius:22px;padding:2.5rem;
        }
        [data-theme="dark"] .hero{
            background:radial-gradient(ellipse at 70% 15%,rgba(91,141,238,.14),transparent 40%),
                        linear-gradient(120deg,rgba(9,18,36,.9),rgba(16,28,54,.84));
            border-color:rgba(91,141,238,.18);
        }

        /* ===== POSTER ===== */
        .poster-box{width:100%;max-width:100px;height:140px;border-radius:13px;overflow:hidden;background:rgba(255,255,255,.06)}
        .poster-box.poster-feature{width:100%;height:220px;max-width:none}
        .poster-box img{width:100%;height:100%;object-fit:cover;object-position:center}

        /* ===== PILL ===== */
        .pill{
            background:rgba(91,141,238,.10);color:var(--ct-primary);
            border:1px solid rgba(91,141,238,.22);padding:.4rem 1rem;
            border-radius:999px;font-size:.8rem;font-weight:500;letter-spacing:.3px;display:inline-block;
        }
        [data-theme="dark"] .pill{background:rgba(91,141,238,.14);color:#93c5fd}

        /* ===== TABLES ===== */
        .table{color:var(--ct-text)}
        [data-theme="dark"] .table{color:#e2eeff}
        .table thead th{
            color:var(--ct-muted);border-color:var(--ct-border);
            font-weight:700;text-transform:uppercase;font-size:.72rem;letter-spacing:.6px;
            background:color-mix(in srgb,var(--ct-surface) 92%,#1d4ed8 8%);
        }
        [data-theme="dark"] .table thead th{color:#7090b4;background:rgba(14,24,50,.8)}
        .table tbody td{border-color:var(--ct-border);background:color-mix(in srgb,var(--ct-surface) 97%,#1d4ed8 3%)}
        .table tbody tr:hover td{background:var(--ct-tint-soft)}
        [data-theme="dark"] .table tbody td{background:rgba(9,16,36,.7)}
        [data-theme="dark"] .table tbody tr:hover td{background:rgba(91,141,238,.12)}
        .table-responsive{border:1px solid var(--ct-border);border-radius:14px;overflow:hidden;box-shadow:0 6px 18px rgba(15,23,42,.07);background:var(--ct-surface)}
        [data-theme="dark"] .table-responsive{background:rgba(9,16,36,.7);border-color:rgba(91,141,238,.14)}

        /* ===== FORMS ===== */
        .form-control,.form-select{
            background:var(--ct-surface-2);color:var(--ct-text);
            border-color:var(--ct-border);border-radius:11px;padding:.72rem 1rem;
            transition:border-color var(--t),box-shadow var(--t);font-family:'Outfit',sans-serif;
        }
        [data-theme="dark"] .form-control,[data-theme="dark"] .form-select{
            background:rgba(14,24,50,.82);color:#e2eeff;border-color:rgba(91,141,238,.18);
        }
        .form-control:focus,.form-select:focus{
            border-color:var(--ct-primary);box-shadow:0 0 0 3px rgba(91,141,238,.15);
            background:var(--ct-surface-2);color:var(--ct-text);
        }
        [data-theme="dark"] .form-control:focus,[data-theme="dark"] .form-select:focus{background:rgba(14,24,50,.96);color:#f8fafc}
        .form-control::placeholder{color:var(--ct-muted)}
        .form-label{color:var(--ct-text);font-weight:500}

        /* ===== PAGINATION ===== */
        .pagination .page-link{
            color:var(--ct-text);background-color:var(--ct-surface);
            border-color:var(--ct-border);border-radius:8px;margin:0 2px;
        }
        .pagination .page-item.active .page-link{
            background:linear-gradient(135deg,var(--ct-primary),#4f46e5);border-color:transparent;color:#fff;
        }

        /* ===== DROPDOWN ===== */
        .dropdown-menu{
            background:rgba(255,255,255,.98);border-radius:14px;
            border-color:var(--ct-border);box-shadow:0 16px 36px rgba(15,23,42,.14);
        }
        .dropdown-item{color:var(--ct-text)}
        .dropdown-item:hover,.dropdown-item:focus{background:rgba(91,141,238,.08);color:var(--ct-primary)}
        [data-theme="dark"] .dropdown-menu{background:rgba(9,16,36,.97);border-color:rgba(91,141,238,.18)}
        [data-theme="dark"] .dropdown-item{color:#e2eeff}
        [data-theme="dark"] .dropdown-item:hover{background:rgba(91,141,238,.12);color:#f8fafc}

        /* ===== ALERTS ===== */
        .alert{border-radius:12px;border:none}
        .alert-success{background:rgba(16,185,129,.14);color:#059669}
        [data-theme="dark"] .alert-success{color:#34d399}
        .alert-danger{background:rgba(239,68,68,.14);color:#dc2626}
        [data-theme="dark"] .alert-danger{color:#f87171}
        .alert-warning{background:rgba(245,158,11,.14);color:#d97706}
        [data-theme="dark"] .alert-warning{color:#fbbf24}
        .alert-info{background:rgba(91,141,238,.14);color:#2563eb}
        [data-theme="dark"] .alert-info{color:#93c5fd}

        /* ===== SECTION TITLE ===== */
        .section-title{font-family:'Instrument Serif',Georgia,serif;font-style:italic}
        .page-title{letter-spacing:-.01em;font-family:'Outfit',sans-serif}

        /* ===== LIST GROUP ===== */
        .list-group-item{background:transparent;border-color:var(--ct-border);color:var(--ct-text);padding:1rem 0}

        /* ===== FOOTER ===== */
        .footer{
            border-top:1px solid var(--ct-border);color:var(--ct-muted);
            padding:2rem 0 1.2rem;margin-top:auto;font-size:.9rem;
            background:var(--ct-surface);transition:background var(--t);
        }
        [data-theme="dark"] .footer{
            background:rgba(5,10,24,.72);border-top-color:rgba(91,141,238,.14);
        }
        [data-theme="light"] .footer{background:#f5f8fc;border-top-color:rgba(15,23,42,.09)}
        .footer-brand{height:56px;width:auto;object-fit:contain;display:block}
        .footer a{color:var(--ct-muted);text-decoration:none;transition:color var(--t)}
        .footer a:hover{color:var(--ct-primary)}
        .footer h6{color:var(--ct-text);font-weight:700;margin-bottom:.75rem;font-size:.84rem;letter-spacing:.04em;text-transform:uppercase}
        [data-theme="dark"] .footer h6{color:#c8d8f8}
        .footer-block{
            height:100%;
            padding:1.1rem 1.15rem;
            border-radius:12px;
            border:1px solid color-mix(in srgb,var(--ct-border) 88%,transparent);
            background:linear-gradient(165deg,color-mix(in srgb,var(--ct-surface) 94%,#dbeafe 6%),color-mix(in srgb,var(--ct-surface) 98%,#ffffff 2%));
            box-shadow:0 12px 28px rgba(15,23,42,.06);
        }
        [data-theme="dark"] .footer-block{
            background:linear-gradient(165deg,rgba(9,16,36,.9),rgba(12,24,46,.82));
            border-color:rgba(91,141,238,.14);
            box-shadow:none;
        }
        .footer-bottom{border-top:1px solid var(--ct-border);padding-top:1rem;margin-top:1.5rem;font-size:.78rem}

        /* ===== TEXT HELPERS ===== */
        .text-muted{color:var(--ct-muted)!important}
        [data-theme="light"] .text-muted{color:#5a6a8a!important}
        [data-theme="dark"] .text-muted{color:#8898bc!important}
        [data-theme="dark"] .text-secondary,.text-body-secondary{color:#93a8cc!important}
        [data-theme="dark"] .card,.modal-content{background:var(--ct-surface);border-color:var(--ct-border);color:#e2eeff}
        [data-theme="light"] .modal-content{background:rgba(255,255,255,.98);border-color:rgba(148,163,184,.22);color:#0f172a}
        [data-theme="dark"] .card-header,.card-footer{background:rgba(9,16,36,.84)!important;border-color:var(--ct-border);color:#e2eeff}
        [data-theme="dark"] .bg-white{background:rgba(9,16,36,.84)!important}
        [data-theme="dark"] .input-group-text{background:rgba(14,24,50,.84);border-color:rgba(91,141,238,.22);color:#93a8cc}

        /* ===== COLOR OVERRIDES for LIGHT/DARK shells ===== */
        [data-theme="light"] .page-shell,
        [data-theme="light"] .page-shell :is(h1,h2,h3,h4,h5,h6,p,span,label,small,strong,th,td,li,div,a,.page-title,.section-title,.form-label,.form-text,.text-muted,.table,.table *,.pagination .page-link){color:#000000!important}
        [data-theme="dark"] .page-shell,
        [data-theme="dark"] .page-shell :is(h1,h2,h3,h4,h5,h6,p,span,label,small,strong,th,td,li,div,a,.page-title,.section-title,.form-label,.form-text,.text-muted,.table,.table *,.pagination .page-link){color:#ffffff!important}
        [data-theme="light"] .page-shell .form-control,[data-theme="light"] .page-shell .form-select,[data-theme="light"] .page-shell .input-group-text{color:#000000!important}
        [data-theme="dark"] .page-shell .form-control,[data-theme="dark"] .page-shell .form-select,[data-theme="dark"] .page-shell .input-group-text{color:#ffffff!important}
        [data-theme="light"] .page-shell .btn-primary,
        [data-theme="light"] .page-shell .btn-primary:focus,
        [data-theme="light"] .page-shell .btn-primary:hover,
        [data-theme="light"] .page-shell .btn-danger,
        [data-theme="light"] .page-shell .btn-danger:focus,
        [data-theme="light"] .page-shell .btn-danger:hover,
        [data-theme="light"] .page-shell .btn-success,
        [data-theme="light"] .page-shell .btn-success:focus,
        [data-theme="light"] .page-shell .btn-success:hover,
        [data-theme="light"] .page-shell .btn-warning,
        [data-theme="light"] .page-shell .btn-warning:focus,
        [data-theme="light"] .page-shell .btn-warning:hover,
        [data-theme="light"] .page-shell .btn-info,
        [data-theme="light"] .page-shell .btn-info:focus,
        [data-theme="light"] .page-shell .btn-info:hover,
        [data-theme="light"] .page-shell .badge.bg-primary,
        [data-theme="light"] .page-shell .badge.bg-danger,
        [data-theme="light"] .page-shell .badge.bg-success,
        [data-theme="light"] .page-shell .badge.bg-dark,
        [data-theme="light"] .page-shell .badge.text-bg-primary,
        [data-theme="light"] .page-shell .badge.text-bg-danger,
        [data-theme="light"] .page-shell .badge.text-bg-success,
        [data-theme="light"] .page-shell .badge.text-bg-dark{
            color:#ffffff!important;
        }
        [data-theme="light"] .page-shell .btn-outline-danger{
            color:#b91c1c!important;
        }
        [data-theme="light"] .page-shell .btn-outline-danger:hover{
            color:#ffffff!important;
        }
        [data-theme="light"] .page-shell .btn-outline-warning{
            color:#92400e!important;
        }
        [data-theme="light"] .page-shell .btn-outline-warning:hover{
            color:#ffffff!important;
        }
        [data-theme="light"] .page-shell .btn-outline-success{
            color:#047857!important;
        }
        [data-theme="light"] .page-shell .btn-outline-success:hover{
            color:#ffffff!important;
        }
        [data-theme="light"] .page-shell .btn-outline-info{
            color:#0f766e!important;
        }
        [data-theme="light"] .page-shell .btn-outline-info:hover{
            color:#ffffff!important;
        }
        [data-theme="light"] .page-shell .btn-outline-primary:hover,
        [data-theme="light"] .page-shell .btn-outline-secondary:hover{
            color:#ffffff!important;
        }

        /* ===== THEME TOGGLE BTN ===== */
        #themeToggle{transition:all var(--t)}
        #themeToggle:hover{transform:scale(1.05)}

        /* ===== ANIMATIONS ===== */
        @keyframes fadeIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
        .fade-in{animation:fadeIn .32s ease forwards}

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar{width:7px;height:7px}
        ::-webkit-scrollbar-track{background:transparent}
        ::-webkit-scrollbar-thumb{background:var(--ct-border);border-radius:4px}
        ::-webkit-scrollbar-thumb:hover{background:var(--ct-muted)}

        /* ===== RESPONSIVE ===== */
        @media(max-width:991.98px){
            .hero{padding:1.5rem}
            .glass-card{border-radius:15px}
            .notification-dropdown{min-width:300px;max-width:340px}
            .brand-mark img{height:64px}
        }
        @media(max-width:767.98px){
            main{padding:1rem 0}
            main>.container{padding-inline:.85rem}
            .page-shell{padding:.7rem;border-radius:16px}
            .hero{padding:1rem;border-radius:16px}
            .poster-box.poster-feature{height:160px}
            .poster-box{max-width:80px;height:110px}
            .glass-card{padding:.875rem;border-radius:12px}
            .btn-mobile-block{width:100%;margin-bottom:.5rem}
            .table-responsive{border-radius:11px;overflow-x:auto}
            .navbar>.container-fluid{padding-inline:1rem!important}
            .brand-mark{gap:.7rem;max-width:calc(100% - 58px)}
            .brand-mark img{height:40px}
            .brand-sub{font-size:.86rem;letter-spacing:.1em}
            #userNavbar{
                margin-top:.9rem;padding:1rem;border-radius:18px;
                border:1px solid var(--ct-border);
                background:color-mix(in srgb,var(--ct-surface) 94%,#1d4ed8 6%);
                box-shadow:0 16px 34px rgba(15,23,42,.12);
            }
            [data-theme="dark"] #userNavbar{
                background:rgba(8,16,34,.96);
                border-color:rgba(91,141,238,.18);
            }
            .navbar-nav{width:100%;padding-top:.25rem;gap:.32rem!important}
            .nav-item{width:100%}
            .nav-link{
                display:flex;align-items:center;gap:.72rem;
                padding:.85rem 1rem!important;border-radius:12px;margin-bottom:0;
                background:color-mix(in srgb,var(--ct-surface) 96%,#bfdbfe 4%);
                border:1px solid color-mix(in srgb,var(--ct-border) 82%,transparent);
                font-weight:600;
            }
            [data-theme="dark"] .nav-link{
                background:rgba(11,22,42,.82);
                border-color:rgba(91,141,238,.12);
            }
            .nav-link.active::after{left:16px;right:16px;bottom:8px}
            .navbar-actions{
                flex-direction:column;width:100%;gap:.65rem;padding-top:.75rem;margin-top:.45rem;
                border-top:1px solid color-mix(in srgb,var(--ct-border) 75%,transparent);
            }
            .navbar-actions .nav-action-btn,
            .navbar-actions form,
            .navbar-actions .dropdown{width:100%}
            .navbar-actions .nav-action-btn{
                width:100%;justify-content:center;height:46px;border-radius:12px;
                background:color-mix(in srgb,var(--ct-surface) 95%,#dbeafe 5%);
            }
            .navbar-actions .nav-action-btn span{
                display:inline!important;
            }
            .navbar-actions .nav-action-btn.icon-only{width:100%}
            .notification-dropdown{min-width:280px;max-width:100%;width:calc(100vw - 2rem)}
            .footer{margin-top:2rem}
            .footer .row{row-gap:1.15rem}
            .footer-bottom{padding-top:.35rem;text-align:center}
            body::before{display:none}
            .navbar,
            .page-shell,
            .glass-card,
            .hero,
            .table-responsive,
            .notification-dropdown,
            .btn-primary{box-shadow:none!important}
            .navbar,
            #userNavbar{backdrop-filter:none!important;-webkit-backdrop-filter:none!important}
            .glass-card:hover,
            .btn-primary:hover,
            .nav-link:hover{transform:none}
            *,*::before,*::after{transition:none!important;animation:none!important}
        }
        @media(max-width:575.98px){
            .navbar{padding:.55rem 0}
            .page-shell{border-radius:12px}
            .hero{padding:.875rem;border-radius:12px}
            .hero h1,.hero .display-4,.hero .display-5,.hero .display-6{font-size:1.25rem!important;line-height:1.4}
            .glass-card{padding:.75rem;border-radius:10px}
            .notification-dropdown{min-width:auto;width:calc(100vw - 1.5rem);margin:0 .75rem}
            .table{font-size:.8rem}
            .table thead th{font-size:.66rem;padding:.6rem .5rem}
            .table tbody td{padding:.6rem .5rem}
            .footer{padding:1.5rem 0 .8rem;font-size:.82rem}
            .brand-mark{gap:.55rem}
            .brand-mark img{height:34px}
            .brand-sub{font-size:.78rem}
            #userNavbar{padding:.8rem;border-radius:14px}
            .nav-link{padding:.78rem .9rem!important;font-size:.92rem}
            .navbar-actions{gap:.55rem;padding-top:.65rem}
            .navbar-actions .nav-action-btn{height:44px;font-size:.9rem}
            .footer-brand{height:42px}
            .footer .container{padding-inline:1rem}
            .footer .row > [class*="col-"]{flex:0 0 100%;max-width:100%}
            .footer-block{padding:1rem 1rem .95rem;border-radius:12px}
            .footer h6{margin-bottom:.55rem}
            .footer .list-unstyled{line-height:1.75!important;margin-bottom:0}
            .footer-bottom{flex-direction:column;align-items:flex-start!important;gap:.55rem}
        }
        @media(max-width:767.98px){
            .public-landing-page main{padding:0}
            .public-landing-page main>.container{max-width:100%;padding:0}
            .public-landing-page .page-shell-landing{
                margin-top:0!important;
                padding:0!important;
                border:0!important;
                border-radius:0!important;
                background:transparent!important;
                box-shadow:none!important;
                overflow:visible!important;
            }
            .public-landing-page .page-stack>*+*{margin-top:0}
            .public-landing-page .navbar-public-landing{
                background:rgba(250,248,242,.96)!important;
                border-bottom:1px solid rgba(15,23,42,.08)!important;
                box-shadow:0 10px 24px rgba(15,23,42,.08)!important;
                padding:.95rem 0!important;
            }
            .public-landing-page .navbar-public-landing .container-fluid{padding-inline:1.25rem!important}
            .public-landing-page .navbar-public-landing .brand-mark{gap:.85rem}
            .public-landing-page .navbar-public-landing .brand-mark img{
                height:42px;
            }
            .public-landing-page .navbar-public-landing .brand-sep{display:none!important}
            .public-landing-page .navbar-public-landing .brand-sub{
                display:block!important;
                font-size:1rem;
                letter-spacing:.04em;
                text-transform:none;
                color:#1e3259!important;
                font-weight:800;
            }
            .public-landing-page .navbar-public-landing .navbar-toggler{
                width:54px;height:54px;padding:0;
                border-radius:18px;
                background:#eef2f7;
                color:#1e3259!important;
                box-shadow:inset 0 1px 0 rgba(255,255,255,.8);
            }
            .public-landing-page .navbar-public-landing .navbar-toggler i{font-size:1.8rem}
            .public-landing-page .footer-public-landing{
                margin-top:0;
                padding:2.2rem 0 1rem;
                background:linear-gradient(180deg,#213764 0%,#22345b 100%);
                border-top:none;
                color:rgba(227,234,248,.78);
            }
            .public-landing-page .footer-public-landing .container{padding-inline:1.25rem}
            .public-landing-page .footer-public-landing .footer-brand{
                height:44px;
                filter:brightness(0) invert(1) opacity(.92)!important;
            }
            .public-landing-page .footer-public-landing .footer-block{
                padding:0;
                border:0;
                border-radius:0;
                background:transparent;
                box-shadow:none;
            }
            .public-landing-page .footer-public-landing h6{
                color:#f8fbff;
                font-size:1rem;
                letter-spacing:.03em;
                margin-bottom:1rem;
            }
            .public-landing-page .footer-public-landing a,
            .public-landing-page .footer-public-landing,
            .public-landing-page .footer-public-landing .small{
                color:rgba(227,234,248,.74)!important;
            }
            .public-landing-page .footer-public-landing .row{
                row-gap:1.6rem;
                --bs-gutter-x:1.25rem;
            }
            .public-landing-page .footer-public-landing .row > [class*="col-"]{
                flex:0 0 50%;
                max-width:50%;
            }
            .public-landing-page .footer-public-landing .row > [class*="col-"]:first-child{
                flex:0 0 100%;
                max-width:100%;
            }
            .public-landing-page .footer-public-landing .footer-bottom{
                margin-top:1.4rem;
                padding-top:1rem;
                border-top:1px solid rgba(226,232,240,.12);
                color:rgba(227,234,248,.68);
                text-align:left;
            }
        }
        @media(max-width:575.98px){
            .public-landing-page .footer-public-landing .row > [class*="col-"]{
                flex:0 0 100%;
                max-width:100%;
            }
            .public-landing-page .footer-public-landing .footer-bottom{
                gap:.7rem;
            }
        }
        @media(max-width:360px){
            .hero h1,.hero .display-4,.hero .display-5,.hero .display-6{font-size:1.1rem!important}
            .glass-card{padding:.625rem;border-radius:8px}
        }
        @media(max-height:500px) and (orientation:landscape){
            .navbar{padding:.5rem 0}
            .hero{padding:.75rem}
            .poster-box.poster-feature{height:100px}
            main{padding:.75rem 0}
        }
        @media(pointer:coarse){
            .btn,.nav-link,.form-control,.form-select,.nav-action-btn{min-height:44px}
            .navbar-toggler{min-height:44px;min-width:44px}
            .notification-item{min-height:44px}
            .page-link{min-height:36px;min-width:36px;display:flex;align-items:center;justify-content:center}
        }
    </style>
</head>
<body class="{{ request()->routeIs('public.landing') ? 'public-landing-page' : '' }}">
<nav class="navbar navbar-expand-lg sticky-top {{ request()->routeIs('public.landing') ? 'navbar-public-landing' : '' }}">
    <div class="container-fluid px-3 px-lg-5">
        @php
            $isUserLoggedIn = auth()->check();
            $homeRoute = $isUserLoggedIn ? route('user.dashboard') : route('public.landing');
        @endphp
        <a class="brand-mark navbar-brand" href="{{ $homeRoute }}">
            <img src="{{ asset('images/logo-eventix-brand.png') }}" alt="Eventix">
            <span class="brand-sep d-none d-sm-block"></span>
            <span class="brand-sub d-none d-sm-block">Tiket Event</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar" aria-controls="userNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list" style="color:var(--ct-text)"></i>
        </button>

        <div class="collapse navbar-collapse" id="userNavbar">
            <!-- Main Navigation -->
            <ul class="navbar-nav mx-auto align-items-lg-center gap-1">
                @if ($isUserLoggedIn)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                            <i class="bi bi-house-door"></i><span>Beranda</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.bookings.create*') ? 'active' : '' }}" href="{{ route('user.bookings.create') }}">
                            <i class="bi bi-ticket-perforated"></i><span>Pesan Tiket</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.bookings.index') ? 'active' : '' }}" href="{{ route('user.bookings.index') }}">
                            <i class="bi bi-clock-history"></i><span>Riwayat</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.vouchers.*') ? 'active' : '' }}" href="{{ route('user.vouchers.index') }}">
                            <i class="bi bi-gift"></i><span>Voucher</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.wishlists.*') ? 'active' : '' }}" href="{{ route('user.wishlists.index') }}">
                            <i class="bi bi-heart"></i><span>Wishlist</span>
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.landing') ? 'active' : '' }}" href="{{ route('public.landing') }}">
                            <i class="bi bi-house-door d-lg-none"></i><span>Beranda</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.showtimes') ? 'active' : '' }}" href="{{ route('public.showtimes') }}">
                            <i class="bi bi-calendar-event d-lg-none"></i><span>Jadwal Event</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.login') ? 'active' : '' }}" href="{{ route('user.login') }}">
                            <i class="bi bi-box-arrow-in-right d-lg-none"></i><span>Login</span>
                        </a>
                    </li>
                @endif
            </ul>

            <!-- Right Actions -->
            <div class="navbar-actions ms-lg-3 mt-3 mt-lg-0">
                @if ($isUserLoggedIn)
                    <a class="nav-action-btn" href="mailto:support@eventix.test">
                        <i class="bi bi-envelope-paper"></i>
                        <span class="d-none d-md-inline">Email Support</span>
                    </a>

                    <!-- Logout -->
                    <form method="post" action="{{ route('user.logout') }}" class="d-inline">
                        @csrf
                        <button class="nav-action-btn" type="submit">
                            <i class="bi bi-box-arrow-right d-lg-none"></i>
                            <span class="d-none d-lg-inline">Keluar</span>
                        </button>
                    </form>
                @else
                @endif
            </div>
        </div>
    </div>
</nav>

<main>
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="page-shell fade-in mt-3 {{ request()->routeIs('public.landing') ? 'page-shell-landing' : '' }}">
            <div class="page-stack">
                @yield('content')
            </div>
        </div>
    </div>
</main>

<footer class="footer {{ request()->routeIs('public.landing') ? 'footer-public-landing' : '' }}">
    <div class="container">
        <div class="row g-4 mb-3">
            <div class="col-md-4">
                <div class="footer-block">
                    <img src="{{ asset('images/logo-eventix-brand.png') }}" alt="Eventix" class="footer-brand mb-3">
                    <p class="small mb-0" style="line-height:1.7;max-width:280px">Platform pemesanan tiket event yang cepat, rapi, dan terpercaya untuk berbagai acara di berbagai kota.</p>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-2">
                <div class="footer-block">
                    <h6>Navigasi</h6>
                    <ul class="list-unstyled small" style="line-height:2">
                        <li><a href="{{ route('public.landing') }}">Beranda</a></li>
                        <li><a href="{{ route('public.showtimes') }}">Jadwal Event</a></li>
                        <li><a href="{{ route('user.bookings.index') }}">Pesanan Saya</a></li>
                        <li><a href="{{ route('user.vouchers.index') }}">Voucher</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="footer-block">
                    <h6>Kontak</h6>
                    <ul class="list-unstyled small" style="line-height:2">
                        <li><i class="bi bi-envelope me-2"></i><a href="mailto:support@eventix.test">support@eventix.test</a></li>
                        <li><i class="bi bi-telephone me-2"></i>+62 XXX-XXXX-XXXX</li>
                        <li><i class="bi bi-clock me-2"></i>Operasional 24/7</li>
                    </ul>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="footer-block">
                    <h6>Legal</h6>
                    <ul class="list-unstyled small" style="line-height:2">
                        <li><a href="{{ route('public.policies') }}#privacy">Kebijakan Privasi</a></li>
                        <li><a href="{{ route('public.policies') }}#terms">Syarat & Ketentuan</a></li>
                        <li><a href="{{ route('public.policies') }}#transactions">Kebijakan Transaksi</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <span>&copy; 2026 Eventix. Semua hak dilindungi.</span>
            <div class="d-flex gap-3">
                <span><i class="bi bi-shield-check me-1"></i>SSL Secure</span>
                <span><i class="bi bi-check-circle me-1"></i>Sertifikasi Resmi</span>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
    const root=document.documentElement;
    root.setAttribute('data-theme','dark');
    root.style.background='#020614';
    root.style.colorScheme='dark';
    try{localStorage.removeItem('eventix-theme')}catch(e){}
})();
</script>
</body>
</html>
