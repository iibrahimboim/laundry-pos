<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Laundry POS')</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; background: #f0f2f5; color: #1a1a2e; line-height: 1.5; }
        nav { background: #1a1a2e; color: #fff; padding: 8px 24px; display: flex; align-items: center; flex-wrap: wrap; min-height: 56px; gap: 8px 18px; }
        nav .brand { font-size: 18px; font-weight: 700; letter-spacing: 0.5px; white-space: nowrap; }
        nav a { color: #cbd5e1; text-decoration: none; font-size: 14px; padding: 6px 12px; border-radius: 6px; transition: background .15s; white-space: nowrap; }
        nav a:hover, nav a.active { background: rgba(255,255,255,.12); color: #fff; }
        .container { max-width: 1200px; margin: 24px auto; padding: 0 20px; }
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
    <nav>
        <span class="brand">LAUNDRY POS</span>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dasbor</a>
        <a href="{{ route('transactions.index') }}" class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}">Transaksi</a>
        <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">Pelanggan</a>
        <a href="{{ route('clothing-types.index') }}" class="{{ request()->routeIs('clothing-types.*') ? 'active' : '' }}">Jenis Pakaian</a>
        @if(Auth::user()->isAdmin())
            <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">Daftar Pengguna</a>
            <a href="{{ route('admin.activity-logs.index') }}" class="{{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">Riwayat Aktivitas</a>
        @endif
        <span style="margin-left:auto;display:flex;align-items:center;gap:12px;">
            <span style="color:#94a3b8;font-size:13px;">{{ Auth::user()->name }} ({{ Auth::user()->role === 'admin' ? 'Admin' : 'Kasir' }})</span>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Keluar</button>
            </form>
        </span>
    </nav>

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
