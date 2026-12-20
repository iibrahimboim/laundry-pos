<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">
    <title>@yield('title', 'Lacak Pesanan - Laundry-Pos')</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(180deg, #f0f6fc 0%, #f8fafc 320px, #f1f5f9 100%);
            color: #0f172a;
            line-height: 1.55;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .nav-shell {
            max-width: 960px;
            width: 100%;
            margin: 16px auto 0;
            padding: 0 20px;
            position: sticky;
            top: 12px;
            z-index: 100;
        }
        nav.capsule-nav {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid #dbeafe;
            box-shadow: 0 10px 28px rgba(5, 40, 76, 0.08);
            color: #0f172a;
            padding: 8px 14px 8px 18px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            min-height: 60px;
            gap: 6px;
        }
        nav.capsule-nav .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 10px 4px 4px;
            margin-right: 6px;
            border-radius: 9999px;
            text-decoration: none;
            transition: transform .18s ease, background .18s ease;
            flex-shrink: 0;
        }
        nav.capsule-nav .brand-logo:hover {
            background: #f0f9ff;
            transform: translateY(-1px);
        }
        nav.capsule-nav .brand-logo-icon { height: 30px; width: auto; display: block; }
        nav.capsule-nav .brand-logo-wordmark { height: 19px; width: auto; display: block; }
        nav.capsule-nav .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px;
        }
        nav.capsule-nav .nav-links a {
            color: #475569;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 9999px;
            transition: background .18s ease, color .18s ease, transform .18s ease;
            white-space: nowrap;
        }
        nav.capsule-nav .nav-links a:hover {
            background: #e0f2fe;
            color: #0369a1;
            transform: translateY(-1px);
        }
        nav.capsule-nav .nav-links a.active {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            color: #ffffff;
            font-weight: 600;
        }
        nav.capsule-nav .nav-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .portal-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            color: #0f2a47;
            border: 1px solid #e2e8f0;
            border-radius: 9999px;
            padding: 6px 13px;
            font-size: 12.5px;
            font-weight: 600;
            white-space: nowrap;
        }
        .portal-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #0284c7;
        }
        .main-wrap {
            flex: 1;
            width: 100%;
            max-width: 960px;
            margin: 0 auto;
            padding: 28px 20px 44px;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(15, 42, 71, 0.05);
            padding: 24px;
            margin-bottom: 20px;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 18px;
        }
        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: background .16s ease, border-color .16s ease, color .16s ease, transform .1s ease;
            font-family: inherit;
        }
        .btn:active { transform: scale(0.98); }
        .btn-primary {
            background: #0f2a47;
            color: #ffffff;
        }
        .btn-primary:hover { background: #1b436e; }
        .btn-outline {
            background: #ffffff;
            color: #1e293b;
            border-color: #cbd5e1;
        }
        .btn-outline:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }
        .btn-pdf {
            background: #0284c7;
            color: #ffffff;
        }
        .btn-pdf:hover { background: #0369a1; }
        .footer {
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            padding: 16px 20px;
            text-align: center;
            color: #64748b;
            font-size: 12.5px;
        }
        @media (max-width: 780px) {
            nav.capsule-nav { border-radius: 24px; padding: 12px 14px; gap: 8px; }
            nav.capsule-nav .nav-right { margin-left: 0; width: 100%; justify-content: flex-start; padding-top: 6px; border-top: 1px solid #e2e8f0; }
        }
        @media (max-width: 640px) {
            .nav-shell { padding: 0 14px; margin-top: 12px; }
            .main-wrap { padding: 18px 14px 32px; }
            .card { padding: 18px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="nav-shell">
        <nav class="capsule-nav" aria-label="Navigasi Portal Pelanggan">
            <a href="{{ route('tracking.index') }}" class="brand-logo" aria-label="Laundry-Pos Pelacakan Pesanan">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Ikon Laundry-Pos" class="brand-logo-icon">
                <img src="{{ asset('images/logo-wordmark.png') }}" alt="Laundry-Pos" class="brand-logo-wordmark">
            </a>
            <div class="nav-links">
                <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('tracking.index') }}" class="{{ request()->routeIs('tracking.*') ? 'active' : '' }}">Cek Status Cucian</a>
            </div>
            <div class="nav-right">
                <span class="portal-pill">
                    <span class="portal-dot"></span>
                    Portal Lacak Pesanan Pelanggan
                </span>
            </div>
        </nav>
    </div>

    <main class="main-wrap">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <strong>Laundry-Pos</strong> &mdash; Layanan Pelacakan Status Cucian Pelanggan (Hanya-Baca / Read-Only)
    </footer>
</body>
</html>
