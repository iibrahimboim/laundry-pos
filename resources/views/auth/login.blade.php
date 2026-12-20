<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">
    <title>Masuk Staf - Laundry POS</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .login-wrap {
            width: 100%;
            max-width: 420px;
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 14px;
            padding: 7px 12px;
            border-radius: 9px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #0f2a47;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background .15s ease, border-color .15s ease;
        }
        .back-link:hover {
            background: #eff6ff;
            border-color: #93c5fd;
        }
        .login-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(15, 42, 71, 0.06);
            padding: 32px 30px;
            width: 100%;
        }
        .login-logo {
            display: block;
            width: 210px;
            max-width: 100%;
            height: auto;
            margin: 0 auto 12px;
        }
        .staff-badge-wrap {
            text-align: center;
            margin-bottom: 10px;
        }
        .staff-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            color: #0f2a47;
            border: 1px solid #dbeafe;
            border-radius: 9999px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 700;
        }
        .login-card .subtitle {
            text-align: center;
            color: #64748b;
            font-size: 13.5px;
            margin-bottom: 22px;
        }
        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #334155;
        }
        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: #0f172a;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        .form-group input:focus {
            outline: none;
            border-color: #0284c7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12);
        }
        .password-wrap {
            position: relative;
        }
        .password-wrap input {
            padding-right: 44px;
        }
        .toggle-pw {
            position: absolute;
            top: 50%;
            right: 8px;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 6px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .toggle-pw:hover { color: #0f2a47; background: #f1f5f9; }
        .btn {
            display: block;
            width: 100%;
            padding: 11px 16px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            transition: background .15s ease;
        }
        .btn-primary { background: #0f2a47; color: #ffffff; }
        .btn-primary:hover { background: #1b436e; }
        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13.5px;
            margin-bottom: 16px;
        }
        .remember-group {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }
        .remember-group label { font-size: 13px; color: #475569; cursor: pointer; }
        .security-note {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 12px;
            color: #64748b;
        }
        /* Honeypot off-screen */
        .hp-field {
            position: absolute;
            left: -9999px;
            width: 1px;
            height: 1px;
            overflow: hidden;
        }
    </style>
</head>
<body>
    <div class="login-wrap">
        <a href="{{ route('landing') }}" class="back-link">&larr; Kembali ke Beranda</a>

        <div class="login-card">
            <img src="{{ asset('images/logo-full.png') }}" alt="Laundry-Pos - Sistem Kasir &amp; Operasional" class="login-logo">
            <div class="staff-badge-wrap">
                <span class="staff-badge">Area Khusus Admin &amp; Kasir</span>
            </div>
            <p class="subtitle">Silakan masuk menggunakan akun staf yang terdaftar</p>

            @if($errors->any())
                <div class="alert-danger" role="alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="hp-field" aria-hidden="true">
                    <label for="website">Jangan isi kolom ini</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <div class="password-wrap">
                        <input type="password" id="password" name="password" autocomplete="current-password" required>
                        <button type="button" class="toggle-pw" id="btn-toggle-pw" aria-label="Tampilkan atau sembunyikan kata sandi">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="remember-group">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-primary">Masuk</button>
            </form>

            <p class="security-note">
                Akses dilindungi pembatasan percobaan masuk &amp; pencatatan aktivitas.
            </p>
        </div>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('btn-toggle-pw');
            var input = document.getElementById('password');
            if (btn && input) {
                btn.addEventListener('click', function () {
                    input.type = input.type === 'password' ? 'text' : 'password';
                });
            }
        })();
    </script>
</body>
</html>
