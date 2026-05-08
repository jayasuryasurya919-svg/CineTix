<!doctype html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Eventix - Sistem Pemesanan Tiket Event">
    <title>Eventix</title>
    <link rel="icon" href="{{ asset('images/logo-eventix-brand.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --ct-primary: #3b82f6;
            --ct-primary-2: #0ea5e9;
            --ct-text: #0f172a;
            --ct-muted: #64748b;
            --ct-border: rgba(15, 23, 42, 0.2);
            --ct-border-strong: rgba(15, 23, 42, 0.28);
            --ct-surface: #ffffff;
            --ct-surface-2: #f8faff;
            --ct-nav: rgba(255, 255, 255, 0.95);
            --ct-bg:
                linear-gradient(180deg, #f8fbff 0%, #eef4fb 52%, #e9f0f8 100%);
            --ct-shadow-soft: 0 10px 30px rgba(15, 23, 42, 0.08);
            --ct-shadow-strong: 0 18px 46px rgba(15, 23, 42, 0.14);
            --ct-tint-soft: rgba(59, 130, 246, 0.06);
        }
        [data-theme="dark"] {
            --ct-text: #e2e8f0;
            --ct-muted: #94a3b8;
            --ct-border: rgba(148, 163, 184, 0.22);
            --ct-border-strong: rgba(148, 163, 184, 0.34);
            --ct-surface: rgba(10, 20, 38, 0.95);
            --ct-surface-2: rgba(15, 26, 48, 0.85);
            --ct-nav: rgba(4, 11, 25, 0.95);
            --ct-bg:
                radial-gradient(circle at 15% 15%, rgba(59, 130, 246, 0.12), transparent 38%),
                radial-gradient(circle at 85% 75%, rgba(14, 165, 233, 0.1), transparent 35%),
                linear-gradient(145deg, #020617 0%, #071228 42%, #0b1730 100%);
            --ct-tint-soft: rgba(59, 130, 246, 0.12);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: var(--ct-bg);
            color: var(--ct-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background 0.25s ease, color 0.25s ease;
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                radial-gradient(rgba(148, 163, 184, 0.08) 1px, transparent 1px);
            background-size: 24px 24px;
            opacity: 0.22;
            z-index: -1;
        }
        [data-theme="light"] body::before {
            opacity: 0.08;
        }
        [data-theme="light"] body {
            background:
                radial-gradient(circle at 12% 14%, rgba(255, 255, 255, 0.92) 0%, rgba(255, 255, 255, 0) 30%),
                radial-gradient(circle at 88% 82%, rgba(232, 223, 209, 0.58) 0%, rgba(232, 223, 209, 0) 28%),
                linear-gradient(180deg, #faf6ef 0%, #f2ece2 100%);
        }
        .brand-title { font-family: 'Playfair Display', serif; letter-spacing: 0.5px; }
        .brand-mark {
            width: clamp(132px, 15vw, 190px);
            height: auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            box-shadow: none;
            border: 0;
            flex: 0 0 auto;
        }
        .brand-mark img {
            width: 100%;
            height: auto;
            object-fit: contain;
            display: block;
        }
        [data-theme="light"] .brand-mark {
            padding: 0;
            border-radius: 0;
            background: transparent;
            border: 0;
            box-shadow: none;
        }
        [data-theme="light"] .brand-mark img {
            filter: invert(16%) sepia(18%) saturate(1516%) hue-rotate(307deg) brightness(92%) contrast(91%);
        }
        .theme-toggle-plain {
            background: transparent !important;
            border: 1px solid transparent !important;
            color: var(--ct-text) !important;
        }
        .theme-toggle-plain:hover {
            background: rgba(59, 130, 246, 0.12) !important;
            border-color: rgba(59, 130, 246, 0.25) !important;
        }
        
        /* Navbar */
        .navbar {
            background: var(--ct-nav);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--ct-border);
            padding: 1rem 0;
            z-index: 1030;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }
        [data-theme="light"] .navbar {
            background: rgba(255, 255, 255, 0.95);
            border-bottom-color: var(--ct-border-strong);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }
        .navbar-toggler {
            border: none;
            padding: 0.5rem;
        }
        .navbar-toggler:focus { box-shadow: none; }
        .navbar-toggler i { font-size: 1.5rem; }
        .nav-link {
            padding: 0.6rem 1.2rem !important;
            border-radius: 10px;
            transition: all 0.2s ease;
            font-weight: 500;
            color: var(--ct-text) !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
        }
        .nav-link:hover {
            background: rgba(59, 130, 246, 0.12);
            color: var(--ct-primary) !important;
        }
        .nav-link.active {
            background: rgba(59, 130, 246, 0.15);
            color: var(--ct-primary) !important;
            font-weight: 600;
        }
        .nav-link.active::after {
            content: "";
            position: absolute;
            left: 14px;
            right: 14px;
            bottom: 4px;
            height: 2px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--ct-primary), var(--ct-primary-2));
        }
        [data-theme="light"] .navbar .navbar-brand,
        [data-theme="light"] .navbar .nav-link,
        [data-theme="light"] .navbar .btn,
        [data-theme="light"] .navbar .dropdown-toggle,
        [data-theme="light"] .navbar .navbar-toggler {
            color: #0f172a !important;
        }
        [data-theme="light"] .nav-link:hover {
            background: rgba(59, 130, 246, 0.12);
            color: #0f172a !important;
        }
        [data-theme="light"] .nav-link.active {
            background: rgba(59, 130, 246, 0.15);
            color: #2563eb !important;
        }
        [data-theme="light"] .navbar .btn-outline-light,
        [data-theme="light"] .navbar .theme-toggle-plain {
            border-color: rgba(15, 23, 42, 0.16) !important;
            background: rgba(255, 255, 255, 0.94) !important;
            color: #0f172a !important;
        }
        [data-theme="light"] .navbar .btn-outline-light:hover,
        [data-theme="light"] .navbar .theme-toggle-plain:hover {
            background: rgba(59, 130, 246, 0.12) !important;
            border-color: rgba(59, 130, 246, 0.32) !important;
        }
        [data-theme="dark"] .nav-link {
            color: #e2e8f0 !important;
        }
        [data-theme="dark"] .nav-link:hover,
        [data-theme="dark"] .nav-link.active {
            color: #60a5fa !important;
        }
        
        /* Navbar Actions */
        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .navbar-actions .btn {
            border-radius: 10px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        /* Notification Dropdown */
        .notification-dropdown {
            min-width: 340px;
            max-width: 380px;
            border-radius: 16px;
            border: 1px solid var(--ct-border);
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.15);
        }
        [data-theme="dark"] .notification-dropdown {
            background: var(--ct-surface);
            border-color: var(--ct-border);
        }
        .notification-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--ct-border);
        }
        .notification-item {
            padding: 0.875rem 1.25rem;
            border-bottom: 1px solid var(--ct-border);
            transition: background 0.2s ease;
        }
        .notification-item:hover {
            background: rgba(59, 130, 246, 0.06);
        }
        .notification-item.unread {
            background: rgba(59, 130, 246, 0.08);
        }
        .notification-footer {
            padding: 0.75rem 1.25rem;
            border-top: 1px solid var(--ct-border);
        }
        
        /* Main Content */
        main {
            flex: 1;
            padding: 2rem 0;
        }
        main > .container {
            max-width: 1280px;
        }
        .page-shell {
            position: relative;
            padding: clamp(0.75rem, 1vw, 1.15rem);
            border-radius: 24px;
            border: 1px solid color-mix(in srgb, var(--ct-border) 85%, transparent);
            background:
                linear-gradient(168deg, color-mix(in srgb, var(--ct-surface) 95%, #e2e8f0 5%), var(--ct-surface));
            box-shadow: var(--ct-shadow-soft);
            isolation: isolate;
        }
        [data-theme="dark"] .page-shell {
            background:
                linear-gradient(162deg, rgba(9, 18, 34, 0.92), rgba(13, 27, 49, 0.82));
            border-color: rgba(148, 163, 184, 0.22);
        }
        .page-stack > * + * {
            margin-top: 1rem;
        }
        .page-stack .glass-card,
        .page-stack .hero,
        .page-stack .table-responsive,
        .page-stack .card {
            animation: fadeIn 0.34s ease both;
        }
        .page-stack .glass-card:nth-child(2),
        .page-stack .hero:nth-child(2),
        .page-stack .table-responsive:nth-child(2),
        .page-stack .card:nth-child(2) {
            animation-delay: 0.04s;
        }
        .page-stack .glass-card:nth-child(3),
        .page-stack .hero:nth-child(3),
        .page-stack .table-responsive:nth-child(3),
        .page-stack .card:nth-child(3) {
            animation-delay: 0.08s;
        }
        
        /* Cards */
        .glass-card {
            background:
                linear-gradient(160deg, color-mix(in srgb, var(--ct-surface) 96%, #1d4ed8 4%), var(--ct-surface));
            border: 1px solid var(--ct-border);
            box-shadow: var(--ct-shadow-soft);
            border-radius: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .glass-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.11);
        }
        .page-title,
        .section-title {
            letter-spacing: -0.01em;
        }
        
        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--ct-primary), var(--ct-primary-2));
            border: none;
            box-shadow: 0 4px 16px rgba(59, 130, 246, 0.3);
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(59, 130, 246, 0.4);
        }
        .btn-outline-light {
            border-color: var(--ct-border-strong);
            color: #0f172a;
            background: #ffffff;
            transition: all 0.2s ease;
        }
        .btn-outline-light:hover {
            background: rgba(59, 130, 246, 0.15);
            color: #0f172a;
            border-color: var(--ct-primary);
        }
        [data-theme="dark"] .btn-outline-light {
            border-color: var(--ct-border);
            color: var(--ct-text);
            background: var(--ct-surface-2);
        }
        [data-theme="dark"] .btn-outline-light:hover {
            color: #fff;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #f0f4ff 0%, #e0e8f5 100%);
            border: 1px solid var(--ct-border);
            border-radius: 24px;
            padding: 2.5rem;
        }
        [data-theme="dark"] .hero {
            background:
                radial-gradient(circle at 70% 15%, rgba(59, 130, 246, 0.12), transparent 35%),
                linear-gradient(120deg, rgba(10, 20, 38, 0.88), rgba(17, 32, 59, 0.82));
            border-color: rgba(148, 163, 184, 0.22);
        }
        
        /* Poster */
        .poster-box {
            width: 100%;
            max-width: 100px;
            height: 140px;
            border-radius: 14px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.06);
        }
        .poster-box.poster-feature {
            width: 100%;
            height: 220px;
            max-width: none;
        }
        .poster-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }
        
        /* Pills */
        .pill {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.25);
            padding: 0.4rem 1rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.3px;
            display: inline-block;
        }
        [data-theme="dark"] .pill {
            background: rgba(59, 130, 246, 0.12);
            color: #93c5fd;
        }
        
        /* Tables */
        .table {
            color: var(--ct-text);
        }
        [data-theme="dark"] .table {
            color: #e2e8f0;
        }
        .table thead th {
            color: var(--ct-muted);
            border-color: var(--ct-border);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            background: color-mix(in srgb, var(--ct-surface) 92%, #1d4ed8 8%);
        }
        [data-theme="dark"] .table thead th {
            color: #94a3b8;
            background: rgba(30, 41, 59, 0.78);
        }
        .table tbody td {
            border-color: var(--ct-border);
            background: color-mix(in srgb, var(--ct-surface) 97%, #1d4ed8 3%);
        }
        .table tbody tr:hover td { background: var(--ct-tint-soft); }
        [data-theme="dark"] .table tbody td { background: rgba(15, 23, 42, 0.72); }
        [data-theme="dark"] .table tbody tr:hover td { background: rgba(59, 130, 246, 0.12); }
        .table-responsive {
            border: 1px solid var(--ct-border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08);
            background: color-mix(in srgb, var(--ct-surface) 96%, #1d4ed8 4%);
        }
        [data-theme="dark"] .table-responsive {
            background: rgba(15, 23, 42, 0.72);
            border-color: rgba(148, 163, 184, 0.22);
        }
        
        /* Forms */
        .form-control,
        .form-select {
            background: var(--ct-surface-2);
            color: var(--ct-text);
            border-color: var(--ct-border);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: rgba(30, 41, 59, 0.8);
            color: #e2e8f0;
            border-color: rgba(148, 163, 184, 0.2);
        }
        .form-control:focus,
        .form-select:focus {
            border-color: var(--ct-primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
            background: var(--ct-surface-2);
            color: var(--ct-text);
        }
        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background-color: rgba(30, 41, 59, 0.95);
            color: #f8fafc;
        }
        .form-control::placeholder { color: var(--ct-muted); }
        [data-theme="dark"] .form-control::placeholder { color: #64748b; }
        .form-text { color: #64748b; }
        [data-theme="dark"] .form-text { color: #94a3b8; }
        :is(.btn, .form-control, .form-select, .nav-link, .dropdown-item):focus-visible {
            outline: 2px solid color-mix(in srgb, var(--ct-primary) 65%, white 35%);
            outline-offset: 2px;
        }
        
        /* Pagination */
        .pagination .page-link {
            color: var(--ct-text);
            background-color: var(--ct-surface);
            border-color: var(--ct-border);
            border-radius: 8px;
            margin: 0 2px;
        }
        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--ct-primary), #4f46e5);
            border-color: transparent;
        }
        
        /* Badges */
        .badge.bg-info-subtle {
            background: rgba(59, 130, 246, 0.15) !important;
            color: var(--ct-primary);
        }
        
        /* List Group */
        .list-group-item {
            background: transparent;
            border-color: var(--ct-border);
            color: var(--ct-text);
            padding: 1rem 0;
        }
        
        /* Footer */
        .footer {
            border-top: 1px solid var(--ct-border);
            color: var(--ct-muted);
            padding: 1.5rem 0;
            background: var(--ct-surface);
            box-shadow: inset 0 1px 0 rgba(148, 163, 184, 0.08);
        }
        
        /* Section Title */
        .section-title {
            font-family: 'Playfair Display', serif;
        }
        
        /* Alert */
        .alert {
            border-radius: 12px;
            border: none;
        }
        .btn {
            border-radius: 12px;
            font-weight: 600;
        }
        .dropdown-menu {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 14px;
            border-color: var(--ct-border);
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.14);
        }
        .dropdown-item {
            color: var(--ct-text);
        }
        .dropdown-item:hover,
        .dropdown-item:focus {
            background: rgba(59, 130, 246, 0.08);
            color: var(--ct-primary);
        }
        [data-theme="dark"] .dropdown-menu {
            background: rgba(15, 23, 42, 0.96);
            border-color: rgba(148, 163, 184, 0.2);
        }
        [data-theme="dark"] .dropdown-item {
            color: #e2e8f0;
        }
        [data-theme="dark"] .dropdown-item:hover,
        [data-theme="dark"] .dropdown-item:focus {
            background: rgba(148, 163, 184, 0.12);
            color: #f8fafc;
        }
        .alert-success { background: rgba(16, 185, 129, 0.15); color: #059669; }
        [data-theme="dark"] .alert-success { color: #34d399; }
        .alert-danger { background: rgba(239, 68, 68, 0.15); color: #dc2626; }
        [data-theme="dark"] .alert-danger { color: #f87171; }
        .alert-warning { background: rgba(245, 158, 11, 0.15); color: #d97706; }
        [data-theme="dark"] .alert-warning { color: #fbbf24; }
        .alert-info { background: rgba(59, 130, 246, 0.15); color: #2563eb; }
        [data-theme="dark"] .alert-info { color: #60a5fa; }
        [data-theme="light"] .page-shell,
        [data-theme="light"] .page-shell :is(
            h1, h2, h3, h4, h5, h6,
            p, span, label, small, strong,
            th, td, li, div, a,
            .page-title, .section-title, .form-label,
            .form-text, .text-muted, .table, .table *,
            .pagination .page-link
        ) {
            color: #000000 !important;
        }
        [data-theme="dark"] .page-shell,
        [data-theme="dark"] .page-shell :is(
            h1, h2, h3, h4, h5, h6,
            p, span, label, small, strong,
            th, td, li, div, a,
            .page-title, .section-title, .form-label,
            .form-text, .text-muted, .table, .table *,
            .pagination .page-link
        ) {
            color: #ffffff !important;
        }
        [data-theme="light"] .page-shell .form-control,
        [data-theme="light"] .page-shell .form-select,
        [data-theme="light"] .page-shell .input-group-text {
            color: #000000 !important;
        }
        [data-theme="dark"] .page-shell .form-control,
        [data-theme="dark"] .page-shell .form-select,
        [data-theme="dark"] .page-shell .input-group-text {
            color: #ffffff !important;
        }
        
        /* Theme Toggle */
        #themeToggle {
            transition: all 0.2s ease;
        }
        #themeToggle:hover { transform: scale(1.02); }
        
        /* ==================== ANDROID RESPONSIVE STYLES ==================== */
        
        /* Tablet & Desktop */
        @media (max-width: 991.98px) {
            .hero { padding: 1.5rem; }
            .glass-card { border-radius: 16px; }
            .notification-dropdown {
                min-width: 300px;
                max-width: 340px;
            }
        }
        
        /* Mobile Landscape & Tablet Portrait */
        @media (max-width: 767.98px) {
            main { padding: 1rem 0; }
            .page-shell {
                padding: 0.65rem;
                border-radius: 16px;
            }
            .hero { 
                padding: 1rem;
                border-radius: 16px;
            }
            .hero .display-5 { font-size: 1.25rem !important; }
            .hero .display-6 { font-size: 1.5rem !important; }
            .poster-box.poster-feature { height: 160px; }
            .poster-box { 
                max-width: 80px; 
                height: 110px; 
            }
            .glass-card { 
                padding: 0.875rem;
                border-radius: 12px;
            }
            .btn-mobile-block { width: 100%; margin-bottom: 0.5rem; }
            .table-responsive { border-radius: 12px; }
            .navbar-actions {
                flex-direction: column;
                width: 100%;
                gap: 0.5rem;
            }
            .navbar-actions .btn {
                width: 100%;
                justify-content: center;
            }
            .notification-dropdown {
                min-width: 280px;
                max-width: 100%;
                width: calc(100vw - 2rem);
            }
            .nav-link {
                padding: 0.75rem 1rem !important;
                border-radius: 8px;
                margin-bottom: 0.25rem;
            }
            .nav-link i {
                font-size: 1.1rem;
                margin-right: 0.5rem;
            }
            .pill {
                padding: 0.3rem 0.75rem;
                font-size: 0.75rem;
            }
            .section-title {
                font-size: 1.1rem;
            }
            .form-control, .form-select {
                padding: 0.625rem 0.875rem;
                font-size: 0.875rem;
            }
            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }
            .btn-lg {
                padding: 0.625rem 1.25rem;
                font-size: 0.9375rem;
            }
        }
        
        /* Mobile Portrait - Android Phones */
        @media (max-width: 575.98px) {
            .page-shell {
                border-radius: 12px;
            }
            .navbar-brand { font-size: 1.1rem; }
            .brand-mark {
                width: 124px;
            }
            .navbar-toggler {
                padding: 0.375rem;
            }
            .navbar-toggler i {
                font-size: 1.25rem;
            }
            .dropdown-menu { 
                width: 100%;
                border-radius: 12px;
            }
            .hero { 
                padding: 0.875rem;
                border-radius: 12px;
            }
            .hero .g-4 { gap: 0.75rem !important; }
            .hero h1, .hero .display-4, .hero .display-5, .hero .display-6 {
                font-size: 1.25rem !important;
                line-height: 1.4;
            }
            .hero p {
                font-size: 0.875rem !important;
            }
            .poster-box.poster-feature { height: 140px; }
            .poster-box { 
                max-width: 70px; 
                height: 95px; 
            }
            .glass-card { 
                padding: 0.75rem;
                border-radius: 10px;
            }
            .notification-dropdown {
                min-width: auto;
                width: calc(100vw - 1.5rem);
                margin: 0 0.75rem;
            }
            .notification-header,
            .notification-item,
            .notification-footer {
                padding: 0.75rem 1rem;
            }
            .table {
                font-size: 0.8125rem;
            }
            .table thead th {
                font-size: 0.6875rem;
                padding: 0.625rem 0.5rem;
            }
            .table tbody td {
                padding: 0.625rem 0.5rem;
            }
            .pagination .page-link {
                padding: 0.375rem 0.625rem;
                font-size: 0.8125rem;
            }
            .alert {
                padding: 0.75rem 1rem;
                font-size: 0.875rem;
            }
            .footer {
                padding: 1rem 0;
                font-size: 0.75rem;
            }
            .list-group-item {
                padding: 0.75rem 0;
            }
        }
        
        /* Small Android Phones */
        @media (max-width: 360px) {
            .navbar-brand { font-size: 1rem; }
            .brand-mark {
                width: 110px;
            }
            .hero { 
                padding: 0.75rem;
                border-radius: 10px;
            }
            .hero h1, .hero .display-4, .hero .display-5, .hero .display-6 {
                font-size: 1.1rem !important;
            }
            .hero p {
                font-size: 0.8125rem !important;
            }
            .poster-box.poster-feature { height: 120px; }
            .poster-box { 
                max-width: 60px; 
                height: 80px; 
            }
            .glass-card { 
                padding: 0.625rem;
                border-radius: 8px;
            }
            .btn-lg {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }
            .pill {
                padding: 0.25rem 0.625rem;
                font-size: 0.6875rem;
            }
            .section-title {
                font-size: 1rem;
            }
            .form-control, .form-select {
                padding: 0.5rem 0.75rem;
                font-size: 0.8125rem;
            }
            .table {
                font-size: 0.75rem;
            }
        }
        
        /* Android Landscape Mode */
        @media (max-height: 500px) and (orientation: landscape) {
            .navbar {
                padding: 0.5rem 0;
            }
            .hero {
                padding: 0.75rem;
            }
            .poster-box.poster-feature { height: 100px; }
            main {
                padding: 0.75rem 0;
            }
        }
        
        /* Touch-friendly for Android */
        @media (pointer: coarse) {
            .btn, .nav-link, .form-control, .form-select {
                min-height: 44px;
            }
            .navbar-toggler {
                min-height: 44px;
                min-width: 44px;
            }
            .notification-item {
                min-height: 44px;
            }
            .page-link {
                min-height: 36px;
                min-width: 36px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeIn 0.3s ease forwards; }
        
        /* Text Muted */
        .text-muted { color: var(--ct-muted) !important; }
        [data-theme="light"] .text-muted { color: #526277 !important; }
        [data-theme="light"] .text-light,
        [data-theme="light"] .text-white {
            color: #0f172a !important;
        }
        [data-theme="dark"] .text-muted {
            color: #b4c0d3 !important;
        }
        [data-theme="dark"] .text-secondary,
        [data-theme="dark"] .text-body-secondary {
            color: #cbd5e1 !important;
        }
        [data-theme="dark"] .card,
        [data-theme="dark"] .modal-content {
            background: var(--ct-surface);
            border-color: var(--ct-border);
            color: #e2e8f0;
        }
        [data-theme="light"] .modal-content {
            background: rgba(255, 255, 255, 0.98);
            border-color: var(--ct-border-strong);
            color: #0f172a;
        }
        [data-theme="light"] :is(
            .glass-card,
            .hero,
            .table-responsive,
            .notification-dropdown,
            .dropdown-menu,
            .list-group-item,
            .pagination .page-link,
            .page-shell,
            .card,
            .card-header,
            .card-footer,
            .modal-content,
            .form-control,
            .form-select,
            .input-group-text,
            .btn-outline-light
        ) {
            border-color: var(--ct-border) !important;
        }
        [data-theme="light"] :is(
            .navbar,
            .footer,
            .table thead th,
            .table tbody td,
            .notification-header,
            .notification-item,
            .notification-footer
        ) {
            border-color: var(--ct-border-strong) !important;
        }
        [data-theme="dark"] .card-header,
        [data-theme="dark"] .card-footer {
            background: rgba(15, 23, 42, 0.84) !important;
            border-color: var(--ct-border);
            color: #e2e8f0;
        }
        [data-theme="dark"] .bg-white {
            background: rgba(15, 23, 42, 0.84) !important;
        }
        [data-theme="dark"] .text-dark,
        [data-theme="dark"] .text-black {
            color: #e2e8f0 !important;
        }
        [data-theme="dark"] .input-group-text {
            background: rgba(30, 41, 59, 0.84);
            border-color: rgba(148, 163, 184, 0.3);
            color: #cbd5e1;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--ct-border); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--ct-muted); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container-fluid px-3 px-lg-4">
        @php
            $isUserLoggedIn = auth()->check();
            $homeRoute = $isUserLoggedIn ? route('user.dashboard') : route('public.landing');
        @endphp
        <a class="navbar-brand brand-title d-flex align-items-center gap-2" href="{{ $homeRoute }}">
            <span class="brand-mark">
                <img src="{{ asset('images/logo-eventix-brand.png') }}" alt="Eventix">
            </span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar" aria-controls="userNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list"></i>
        </button>
        
        <div class="collapse navbar-collapse" id="userNavbar">
            @php
                $userNav = $isUserLoggedIn ? auth()->user() : null;
                $userUnreadCount = $userNav ? $userNav->unreadNotifications()->count() : 0;
                $userLatestNotifications = $userNav ? $userNav->notifications()->latest()->take(5)->get() : collect();
            @endphp
            
            <!-- Main Navigation -->
            <ul class="navbar-nav mx-auto align-items-lg-center">
                @if ($isUserLoggedIn)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                            <i class="bi bi-house-door"></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.bookings.create*') ? 'active' : '' }}" href="{{ route('user.bookings.create') }}">
                            <i class="bi bi-ticket-perforated"></i>
                            <span>Pesan Tiket</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.bookings.index') ? 'active' : '' }}" href="{{ route('user.bookings.index') }}">
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.vouchers.*') ? 'active' : '' }}" href="{{ route('user.vouchers.index') }}">
                            <i class="bi bi-gift"></i>
                            <span>Voucher</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.wishlists.*') ? 'active' : '' }}" href="{{ route('user.wishlists.index') }}">
                            <i class="bi bi-heart"></i>
                            <span>Wishlist</span>
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.landing') ? 'active' : '' }}" href="{{ route('public.landing') }}">
                            <i class="bi bi-house-door d-lg-none"></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.showtimes') ? 'active' : '' }}" href="{{ route('public.showtimes') }}">
                            <i class="bi bi-calendar-event d-lg-none"></i>
                            <span>Showtimes</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.login') ? 'active' : '' }}" href="{{ route('user.login') }}">
                            <i class="bi bi-box-arrow-in-right d-lg-none"></i>
                            <span>Login</span>
                        </a>
                    </li>
                @endif
            </ul>
            
            <!-- Right Actions -->
            <div class="navbar-actions ms-lg-3 mt-3 mt-lg-0">
                @if ($isUserLoggedIn)
                    <!-- Notifications -->
                    <div class="dropdown">
                        <button class="btn btn-outline-light position-relative" data-bs-toggle="dropdown" type="button" aria-label="Notifikasi">
                            <i class="bi bi-bell"></i>
                            @if ($userUnreadCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ $userUnreadCount > 9 ? '9+' : $userUnreadCount }}
                                    <span class="visually-hidden">notifikasi belum dibaca</span>
                                </span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end notification-dropdown p-0">
                            <div class="notification-header d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Notifikasi</span>
                                @if($userUnreadCount > 0)
                                    <form method="post" action="{{ route('user.notifications.read-all') }}" class="m-0">
                                        @csrf
                                        <button class="btn btn-link btn-sm text-decoration-none p-0" type="submit">Tandai dibaca</button>
                                    </form>
                                @endif
                            </div>
                            <div class="notification-list" style="max-height: 320px; overflow-y: auto;">
                                @forelse ($userLatestNotifications as $notification)
                                    <a class="notification-item d-block text-decoration-none {{ is_null($notification->read_at) ? 'unread' : '' }}"
                                       href="{{ $notification->data['url'] ?? '#' }}">
                                        <div class="d-flex align-items-start gap-2">
                                            <i class="bi bi-info-circle text-primary mt-1"></i>
                                            <div class="flex-grow-1">
                                                <div class="fw-medium small">{{ $notification->data['title'] ?? 'Notifikasi' }}</div>
                                                <div class="text-muted small text-truncate" style="max-width: 260px;">{{ $notification->data['message'] ?? '-' }}</div>
                                                <div class="text-muted smaller" style="font-size: 0.75rem;">{{ $notification->created_at->diffForHumans() }}</div>
                                            </div>
                                            @if(is_null($notification->read_at))
                                                <span class="badge bg-primary rounded-pill" style="width: 8px; height: 8px; padding: 0;"></span>
                                            @endif
                                        </div>
                                    </a>
                                @empty
                                    <div class="text-center py-4 text-muted">
                                        <i class="bi bi-bell-slash fs-4 mb-2 d-block"></i>
                                        <small>Belum ada notifikasi</small>
                                    </div>
                                @endforelse
                            </div>
                            <div class="notification-footer text-center">
                                <a class="text-decoration-none small" href="{{ route('user.notifications.index') }}">
                                    Lihat Semua Notifikasi <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Theme Toggle -->
                    <button class="btn btn-outline-light" type="button" id="themeToggle" aria-label="Toggle tema">
                        <i class="bi bi-moon-stars"></i>
                    </button>
                    
                    <!-- Logout -->
                    <form method="post" action="{{ route('user.logout') }}" class="d-inline">
                        @csrf
                        <button class="btn btn-outline-light" type="submit">
                            <i class="bi bi-box-arrow-right d-lg-none"></i>
                            <span class="d-none d-lg-inline">Logout</span>
                        </button>
                    </form>
                @else
                    <!-- Guest Actions -->
                    <button class="btn theme-toggle-plain" type="button" id="themeToggle" aria-label="Toggle tema">
                        <i class="bi bi-moon-stars me-1"></i>
                        <span class="theme-label">Dark</span>
                    </button>
                @endif
            </div>
        </div>
    </div>
</nav>

<main>
    <div class="container">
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
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="page-shell fade-in">
            <div class="page-stack">
                @yield('content')
            </div>
        </div>
    </div>
</main>

<footer class="footer">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="footer-section">
                    <h6 class="fw-bold mb-3">Tentang Eventix</h6>
                    <p class="small text-muted mb-0">Platform pemesanan tiket event yang cepat, rapi, dan terpercaya untuk berbagai acara di berbagai kota.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="footer-section">
                    <h6 class="fw-bold mb-3">Navigasi</h6>
                    <ul class="list-unstyled small">
                        <li><a href="{{ route('public.landing') }}" class="text-muted text-decoration-none">Beranda</a></li>
                        <li><a href="{{ route('public.showtimes') }}" class="text-muted text-decoration-none">Jadwal Event</a></li>
                        <li><a href="{{ route('user.bookings.index') }}" class="text-muted text-decoration-none">Pesanan Saya</a></li>
                        <li><a href="{{ route('user.vouchers.index') }}" class="text-muted text-decoration-none">Voucher</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-3">
                <div class="footer-section">
                    <h6 class="fw-bold mb-3">Kontak & Dukungan</h6>
                    <ul class="list-unstyled small">
                        <li><i class="bi bi-envelope me-2"></i><a href="mailto:support@eventix.test" class="text-muted text-decoration-none">support@eventix.test</a></li>
                        <li><i class="bi bi-telephone me-2"></i>+62 XXX-XXXX-XXXX</li>
                        <li><i class="bi bi-clock me-2"></i>Operasional 24/7</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-3">
                <div class="footer-section">
                    <h6 class="fw-bold mb-3">Keamanan & Privasi</h6>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-muted text-decoration-none">Kebijakan Privasi</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Kebijakan Transaksi</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <hr class="my-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 py-3 small">
            <div>&copy; 2026 Eventix. Semua hak dilindungi.</div>
            <div>
                <span class="me-3"><i class="bi bi-shield-check me-1"></i>Transaksi Aman (SSL)</span>
                <span><i class="bi bi-check-circle me-1"></i>Sertifikasi Resmi</span>
            </div>
        </div>
    </div>
</footer>

<style>
    .footer {
        background: rgba(15, 23, 42, 0.72);
        border-top: 1px solid rgba(148, 163, 184, 0.12);
        padding: 2rem 0 1rem;
        margin-top: 3rem;
        font-size: 0.9rem;
    }
    [data-theme="light"] .footer {
        background: #f5f8fc;
        border-top-color: rgba(15, 23, 42, 0.1);
    }
    .footer a:hover {
        color: var(--ct-accent) !important;
    }
    .footer-section h6 {
        color: #f8fafc;
    }
    [data-theme="light"] .footer-section h6 {
        color: #0f172a;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function() {
        const root = document.documentElement;
        const stored = localStorage.getItem('eventix-theme');
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        const initial = stored || (prefersDark ? 'dark' : 'light');
        root.setAttribute('data-theme', initial);
        
        // Theme Toggle
        const btn = document.getElementById('themeToggle');
        const syncTheme = () => {
            if (!btn) return;
            const theme = root.getAttribute('data-theme') || 'light';
            const label = btn.querySelector('.theme-label');
            const icon = btn.querySelector('i');
            
            if (theme === 'dark') {
                if (label) label.textContent = 'Light';
                if (icon) icon.className = 'bi bi-sun me-1';
            } else {
                if (label) label.textContent = 'Dark';
                if (icon) icon.className = 'bi bi-moon-stars me-1';
            }
        };
        
        if (btn) {
            syncTheme();
            btn.addEventListener('click', function() {
                const current = root.getAttribute('data-theme') || 'light';
                const next = current === 'light' ? 'dark' : 'light';
                root.setAttribute('data-theme', next);
                localStorage.setItem('eventix-theme', next);
                syncTheme();
            });
        }
        
        // System theme detection
        if (!stored && window.matchMedia) {
            const mq = window.matchMedia('(prefers-color-scheme: dark)');
            mq.addEventListener('change', (e) => {
                if (!localStorage.getItem('eventix-theme')) {
                    root.setAttribute('data-theme', e.matches ? 'dark' : 'light');
                    syncTheme();
                }
            });
        }
    })();
</script>
</body>
</html>



