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
        .topbar {
            background: rgba(255, 255, 255, 0.96);
            border-bottom: 1px solid #dbeafe;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .topbar-inner {
            max-width: 960px;
            margin: 0 auto;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .brand-icon { height: 32px; width: auto; display: block; }
        .brand-wordmark { height: 20px; width: auto; display: block; }
        .portal-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
            border-radius: 9999px;
            padding: 5px 12px;
            font-size: 12.5px;
            font-weight: 600;
        }
        .portal-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #0284c7;
        }
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .home-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 9999px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #0f2a47;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            transition: background .15s ease, border-color .15s ease;
        }
        .home-btn:hover {
            background: #eff6ff;
            border-color: #93c5fd;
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
        @media (max-width: 640px) {
            .main-wrap { padding: 18px 14px 32px; }
            .card { padding: 18px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('tracking.index') }}" class="brand" aria-label="Laundry-Pos Pelacakan Pesanan">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Ikon Laundry-Pos" class="brand-icon">
                <img src="{{ asset('images/logo-wordmark.png') }}" alt="Laundry-Pos" class="brand-wordmark">
            </a>
            <div class="topbar-actions">
                <a href="{{ route('landing') }}" class="home-btn">&larr; Beranda</a>
                <span class="portal-pill">
                    <span class="portal-dot"></span>
                    Portal Lacak Pesanan Pelanggan
                </span>
            </div>
        </div>
    </header>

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
