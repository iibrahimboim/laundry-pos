<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">
    <title>@yield('title', 'Laundry POS')</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; background: #f1f5f9; color: #0f172a; line-height: 1.5; }
        .nav-shell { max-width: 1200px; margin: 16px auto 0; padding: 0 20px; position: sticky; top: 12px; z-index: 100; }
        nav { background: rgba(255, 255, 255, 0.94); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid #dbeafe; box-shadow: 0 10px 28px rgba(5, 40, 76, 0.08); color: #0f172a; padding: 8px 14px 8px 18px; border-radius: 9999px; display: flex; align-items: center; flex-wrap: wrap; min-height: 60px; gap: 6px; }
        nav .brand-logo { display: inline-flex; align-items: center; gap: 8px; padding: 4px 10px 4px 4px; margin-right: 6px; border-radius: 9999px; text-decoration: none; transition: transform .18s ease, background .18s ease; flex-shrink: 0; }
        nav .brand-logo:hover { background: #f0f9ff; transform: translateY(-1px); }
        nav .brand-logo-icon { height: 30px; width: auto; display: block; }
        nav .brand-logo-wordmark { height: 19px; width: auto; display: block; }
        nav .nav-links { display: flex; align-items: center; flex-wrap: wrap; gap: 4px; }
        nav a:not(.brand-logo) { color: #475569; text-decoration: none; font-size: 13.5px; font-weight: 500; padding: 8px 14px; border-radius: 9999px; transition: background .18s ease, color .18s ease, transform .18s ease, box-shadow .18s ease; white-space: nowrap; }
        nav a:not(.brand-logo):hover { background: #e0f2fe; color: #0369a1; transform: translateY(-1px); }
        nav a:not(.brand-logo).active { background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); color: #ffffff; font-weight: 600; box-shadow: 0 4px 12px rgba(14, 165, 233, 0.28); }
        nav .nav-user-area { margin-left: auto; display: flex; align-items: center; gap: 8px; }
        nav .user-pill { display: inline-flex; align-items: center; gap: 6px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 9999px; padding: 5px 12px; font-size: 13px; color: #0f172a; font-weight: 600; white-space: nowrap; }
        nav .user-role-tag { background: #e0f2fe; color: #0369a1; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 9999px; }
        nav .user-role-tag.admin { background: #e0e7ff; color: #3730a3; }
        nav .btn-logout { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; border-radius: 9999px; padding: 7px 15px; font-size: 13px; font-weight: 600; cursor: pointer; transition: background .18s ease, color .18s ease, border-color .18s ease, transform .15s ease, box-shadow .18s ease; }
        nav .btn-logout:hover { background: #dc2626; color: #ffffff; border-color: #dc2626; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25); }
        nav .btn-logout:active { transform: scale(.97); }
        @media (max-width: 1080px) {
            nav { border-radius: 24px; padding: 12px 14px; gap: 8px; }
            nav .nav-user-area { margin-left: 0; width: 100%; justify-content: space-between; padding-top: 6px; border-top: 1px solid #e2e8f0; }
        }
        .container { max-width: 1200px; margin: 20px auto 28px; padding: 0 20px; }
        .card { background: #fff; border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,.08); padding: 24px; margin-bottom: 20px; }
        .card h2 { font-size: 20px; margin-bottom: 16px; color: #1a1a2e; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { background: #f8f9fa; font-weight: 600; color: #64748b; text-transform: uppercase; font-size: 12px; letter-spacing: .5px; }
        tr:hover td { background: #f8f9fa; }
        .btn { display: inline-block; padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: 500; text-decoration: none; border: none; cursor: pointer; transition: background .15s, transform .1s; }
        .btn:active { transform: scale(.97); }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-success { background: #16a34a; color: #fff; }
        .btn-success:hover { background: #15803d; }
        .btn-warning { background: #f59e0b; color: #fff; }
        .btn-warning:hover { background: #d97706; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm { padding: 5px 10px; font-size: 13px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 4px; color: #374151; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; font-family: inherit; transition: border-color .15s; }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.12); }
        .form-group textarea { resize: vertical; min-height: 80px; }
        .form-group .error { color: #dc2626; font-size: 13px; margin-top: 4px; }
        .alert { padding: 12px 16px; border-radius: 6px; font-size: 14px; margin-bottom: 16px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .search-bar { display: flex; gap: 8px; margin-bottom: 16px; }
        .search-bar input { flex: 1; }
        .actions { display: flex; gap: 6px; }
        .text-right { text-align: right; }
        .text-muted { color: #64748b; font-size: 13px; }
        .flex-between { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .empty-state { text-align: center; padding: 40px 20px; color: #94a3b8; }
        .empty-state p { font-size: 15px; }
        .table-responsive { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        /* Modal */
        .modal-overlay { display:none; position:fixed; inset:0; background:rgba(15,23,42,.55); z-index:999; }
        .modal-overlay.active { display:flex; align-items:center; justify-content:center; }
        .modal-box { background:#fff; border-radius:12px; padding:28px; width:100%; max-width:460px; margin:16px; box-shadow:0 20px 60px rgba(0,0,0,.25); position:relative; }
        .modal-box h3 { font-size:18px; margin-bottom:16px; color:#1a1a2e; }
        .modal-actions { display:flex; gap:8px; margin-top:16px; }
        .toast { position:fixed; top:20px; right:20px; z-index:1000; padding:12px 18px; border-radius:8px; font-size:14px; font-weight:500; display:none; }
        .toast.success { background:#dcfce7; color:#166534; border:1px solid #bbf7d0; }
        .toast.error { background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="nav-shell">
        <nav>
            <a href="{{ route('dashboard') }}" class="brand-logo" aria-label="Laundry-Pos">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Ikon Laundry-Pos" class="brand-logo-icon">
                <img src="{{ asset('images/logo-wordmark.png') }}" alt="Laundry-Pos" class="brand-logo-wordmark">
            </a>
            <div class="nav-links">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dasbor</a>
                <a href="{{ route('transactions.index') }}" class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}">Transaksi</a>
                <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">Pelanggan</a>
                <a href="{{ route('clothing-types.index') }}" class="{{ request()->routeIs('clothing-types.*') ? 'active' : '' }}">Jenis Pakaian</a>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">Daftar Pengguna</a>
                    <a href="{{ route('admin.activity-logs.index') }}" class="{{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">Riwayat Aktivitas</a>
                @endif
            </div>
            <div class="nav-user-area">
                <span class="user-pill">
                    <span>{{ Auth::user()->name }}</span>
                    <span class="user-role-tag {{ Auth::user()->role === 'admin' ? 'admin' : '' }}">{{ Auth::user()->role === 'admin' ? 'Admin' : 'Kasir' }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-logout">Keluar</button>
                </form>
            </div>
        </nav>
    </div>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('info'))
            <div class="alert" style="background:#e0f2fe;color:#0369a1;border:1px solid #bae6fd;">{{ session('info') }}</div>
        @endif

        @yield('content')
    </div>

    <div id="toast-success" class="toast success"></div>
    <div id="toast-error" class="toast error"></div>

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script>
        var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        if (window.jQuery) { jQuery.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrfToken } }); }
        function showToast(type, msg) {
            var el = document.getElementById('toast-' + type);
            el.textContent = msg; el.style.display = 'block';
            setTimeout(function(){ el.style.display = 'none'; }, 3000);
        }
        function handleAjaxError(xhr) {
            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                var msgs = [];
                Object.values(xhr.responseJSON.errors).forEach(function(arr){ msgs = msgs.concat(arr); });
                showToast('error', msgs[0]);
            } else if (xhr.status === 403) { showToast('error', 'Anda tidak memiliki akses untuk tindakan ini.');
            } else if (xhr.status === 404) { showToast('error', 'Data tidak ditemukan.');
            } else if (xhr.status === 401) { window.location.href = '{{ route('login') }}';
            } else { showToast('error', (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan pada server.'); }
        }
    </script>
    @stack('scripts')
</body>
</html>
