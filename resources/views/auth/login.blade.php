<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">
    <title>Masuk - Laundry POS</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; background: #f0f2f5; color: #1a1a2e; line-height: 1.5; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 14px rgba(0,0,0,.1); padding: 34px 32px; width: 100%; max-width: 410px; }
        .login-logo { display: block; width: 220px; max-width: 100%; height: auto; margin: 0 auto 12px; }
        .login-card .subtitle { text-align: center; color: #64748b; font-size: 14px; margin-bottom: 22px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 4px; color: #374151; }
        .form-group input { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; font-family: inherit; transition: border-color .15s; }
        .form-group input:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.12); }
        .form-group .error { color: #dc2626; font-size: 13px; margin-top: 4px; }
        .btn { display: block; width: 100%; padding: 10px 16px; border-radius: 6px; font-size: 14px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; transition: background .15s; }
        .btn-primary { background: #1a1a2e; color: #fff; }
        .btn-primary:hover { background: #2d2d4e; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; padding: 10px 14px; border-radius: 6px; font-size: 14px; margin-bottom: 16px; }
        .remember-group { display: flex; align-items: center; gap: 6px; margin-bottom: 20px; }
        .remember-group label { font-size: 13px; color: #64748b; cursor: pointer; }
    </style>
</head>
<body>
    <div class="login-card">
        <img src="{{ asset('images/logo-full.png') }}" alt="Laundry-Pos - Sistem Kasir &amp; Operasional" class="login-logo">
        <p class="subtitle">Silakan masuk untuk melanjutkan</p>

        @if($errors->any())
            <div class="alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="remember-group">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-primary">Masuk</button>
        </form>
    </div>
</body>
</html>
