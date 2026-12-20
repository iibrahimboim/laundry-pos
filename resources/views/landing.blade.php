<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">
    <title>Laundry-Pos &mdash; Sistem Manajemen &amp; Pelacakan Laundry</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg-page: #f8fafc;
            --bg-surface: #ffffff;
            --navy: #0f2a47;
            --navy-hover: #1b436e;
            --blue: #0284c7;
            --blue-soft: #eff6ff;
            --blue-border: #dbeafe;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --border-strong: #cbd5e1;
            --radius-lg: 18px;
            --radius-md: 12px;
            --shadow-subtle: 0 4px 16px rgba(15, 42, 71, 0.05);
        }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg-page);
            color: var(--text-primary);
            line-height: 1.55;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Sticky Floating Capsule Navbar (seragam dengan mesin kasir) */
        .nav-shell {
            max-width: 1120px;
            width: 100%;
            margin: 16px auto 0;
            padding: 0 24px;
            position: sticky;
            top: 12px;
            z-index: 100;
        }
        .capsule-nav {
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
        .capsule-nav .brand-logo {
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
        .capsule-nav .brand-logo:hover {
            background: #f0f9ff;
            transform: translateY(-1px);
        }
        .capsule-nav .brand-logo-icon { height: 30px; width: auto; display: block; }
        .capsule-nav .brand-logo-wordmark { height: 19px; width: auto; display: block; }
        .capsule-nav .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px;
        }
        .capsule-nav .nav-links a {
            color: #475569;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 9999px;
            transition: background .18s ease, color .18s ease, transform .18s ease;
            white-space: nowrap;
        }
        .capsule-nav .nav-links a:hover {
            background: #e0f2fe;
            color: #0369a1;
            transform: translateY(-1px);
        }
        .capsule-nav .nav-links a.active {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            color: #ffffff;
            font-weight: 600;
        }
        .capsule-nav .nav-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .capsule-nav .btn-staff-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--navy);
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 9999px;
            transition: background .18s ease, transform .15s ease;
            white-space: nowrap;
        }
        .capsule-nav .btn-staff-pill:hover {
            background: var(--navy-hover);
            transform: translateY(-1px);
        }
        .capsule-nav .btn-staff-pill:active { transform: scale(.97); }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            font-family: inherit;
            transition: background .16s ease, border-color .16s ease, color .16s ease, transform .1s ease;
            white-space: nowrap;
        }
        .btn:active { transform: scale(0.98); }
        .btn-outline {
            background: var(--bg-surface);
            color: var(--navy);
            border-color: var(--border-strong);
        }
        .btn-outline:hover {
            background: var(--blue-soft);
            border-color: #93c5fd;
        }
        .btn-primary {
            background: var(--navy);
            color: #ffffff;
        }
        .btn-primary:hover {
            background: var(--navy-hover);
        }
        .btn-blue {
            background: var(--blue);
            color: #ffffff;
        }
        .btn-blue:hover {
            background: #0369a1;
        }
        .btn-icon {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        /* Main Container */
        .page-wrap {
            flex: 1;
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 40px 24px 64px;
        }

        /* Hero Section */
        .hero {
            text-align: center;
            max-width: 780px;
            margin: 0 auto 40px;
        }
        .kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 9999px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-border);
            color: var(--navy);
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 18px;
        }
        .kicker-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--blue);
        }
        .hero h1 {
            font-size: 38px;
            line-height: 1.2;
            letter-spacing: -0.02em;
            color: var(--navy);
            font-weight: 700;
            margin-bottom: 14px;
        }
        .hero p {
            font-size: 16px;
            color: var(--text-secondary);
            max-width: 610px;
            margin: 0 auto 28px;
        }
        .hero-search {
            display: flex;
            align-items: stretch;
            gap: 10px;
            max-width: 620px;
            margin: 0 auto 12px;
            background: var(--bg-surface);
            border: 1px solid var(--border-strong);
            border-radius: 14px;
            padding: 7px;
            box-shadow: var(--shadow-subtle);
        }
        .hero-search input {
            flex: 1;
            min-width: 0;
            border: none;
            background: transparent;
            padding: 10px 14px;
            font-size: 14.5px;
            font-family: inherit;
            color: var(--text-primary);
        }
        .hero-search input:focus { outline: none; }
        .hero-search input::placeholder { color: #94a3b8; }
        .hero-helper {
            font-size: 13px;
            color: var(--text-muted);
        }
        .hero-helper a {
            color: var(--blue);
            text-decoration: none;
            font-weight: 600;
        }
        .hero-helper a:hover { text-decoration: underline; }

        /* Bento Grid */
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 20px;
        }
        .bento-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 26px;
            box-shadow: var(--shadow-subtle);
            transition: border-color .18s ease, transform .18s ease;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .bento-card:hover {
            border-color: #cbd5e1;
            transform: translateY(-2px);
        }
        .span-7 { grid-column: span 7; }
        .span-5 { grid-column: span 5; }
        .span-4 { grid-column: span 4; }

        .card-eyebrow {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--blue);
        }
        .bento-card h2 {
            font-size: 20px;
            color: var(--navy);
            font-weight: 700;
            line-height: 1.3;
        }
        .bento-card p {
            font-size: 14px;
            color: var(--text-secondary);
        }

        /* Interactive 4-Stage Simulator */
        .stage-tabs {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-top: 2px;
        }
        .stage-tab {
            border: 1px solid var(--border);
            background: var(--bg-page);
            color: var(--text-secondary);
            border-radius: 10px;
            padding: 10px 8px;
            font-size: 12.5px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background .15s ease, border-color .15s ease, color .15s ease;
            text-align: center;
        }
        .stage-tab:hover {
            border-color: #93c5fd;
            color: var(--navy);
        }
        .stage-tab.active {
            background: var(--navy);
            border-color: var(--navy);
            color: #ffffff;
        }
        .sim-panel {
            background: var(--bg-page);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 18px;
            margin-top: auto;
        }
        .sim-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }
        .sim-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }
        .sim-percent {
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
        }
        .sim-track {
            height: 8px;
            background: #e2e8f0;
            border-radius: 9999px;
            overflow: hidden;
            margin-bottom: 12px;
        }
        .sim-fill {
            height: 100%;
            width: 25%;
            background: var(--blue);
            border-radius: 9999px;
            transition: width .28s ease;
        }
        .sim-desc {
            font-size: 13.5px;
            color: var(--text-secondary);
        }

        /* Interactive Price Estimator */
        .rate-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
        }
        .rate-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--navy);
        }
        .rate-unit {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
        }
        .min-pill {
            font-size: 12px;
            font-weight: 600;
            color: var(--navy);
            background: var(--blue-soft);
            border: 1px solid var(--blue-border);
            padding: 4px 10px;
            border-radius: 9999px;
        }
        .estimator-box {
            background: var(--bg-page);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 16px;
            margin-top: auto;
        }
        .estimator-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            font-size: 13.5px;
            color: var(--text-secondary);
        }
        .estimator-weight {
            font-weight: 700;
            color: var(--navy);
        }
        .weight-slider {
            width: 100%;
            accent-color: var(--navy);
            cursor: pointer;
            margin-bottom: 14px;
        }
        .estimator-result {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 12px;
            border-top: 1px solid var(--border);
        }
        .estimator-result span {
            font-size: 13px;
            color: var(--text-muted);
        }
        .estimator-result strong {
            font-size: 19px;
            color: var(--blue);
            font-weight: 700;
        }

        /* Compact Feature Cards */
        .feature-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-border);
            color: var(--navy);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .feature-icon svg {
            width: 20px;
            height: 20px;
        }
        .chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: auto;
            padding-top: 4px;
        }
        .chip {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            background: var(--bg-page);
            border: 1px solid var(--border);
            border-radius: 9999px;
            padding: 3px 10px;
        }

        /* Footer */
        .footer {
            background: var(--bg-surface);
            border-top: 1px solid var(--border);
        }
        .footer-inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 13px;
            color: var(--text-muted);
        }
        .footer-link {
            color: var(--navy);
            font-weight: 600;
            text-decoration: none;
        }
        .footer-link:hover { color: var(--blue); }

        @media (max-width: 960px) {
            .span-7, .span-5, .span-4 { grid-column: span 6; }
            .span-7 { grid-column: span 12; }
            .span-5 { grid-column: span 12; }
        }
        @media (max-width: 680px) {
            .page-wrap { padding: 28px 16px 48px; }
            .nav-shell { padding: 0 16px; margin-top: 12px; }
            .capsule-nav { border-radius: 24px; padding: 12px 14px; gap: 8px; }
            .capsule-nav .nav-right { margin-left: 0; width: 100%; justify-content: flex-end; padding-top: 6px; border-top: 1px solid #e2e8f0; }
            .hero h1 { font-size: 28px; }
            .hero p { font-size: 14.5px; }
            .hero-search { flex-direction: column; padding: 10px; }
            .span-4 { grid-column: span 12; }
            .stage-tabs { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <div class="nav-shell">
        <nav class="capsule-nav" aria-label="Navigasi Utama">
            <a href="{{ route('landing') }}" class="brand-logo" aria-label="Laundry-Pos Beranda">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Ikon Laundry-Pos" class="brand-logo-icon">
                <img src="{{ asset('images/logo-wordmark.png') }}" alt="Laundry-Pos" class="brand-logo-wordmark">
            </a>

            <div class="nav-links">
                <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('tracking.index') }}" class="{{ request()->routeIs('tracking.*') ? 'active' : '' }}">Cek Status Cucian</a>
            </div>

            <div class="nav-right">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-staff-pill">Buka Dasbor</a>
                @else
                    <a href="{{ route('login') }}" class="btn-staff-pill">
                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Login Staf
                    </a>
                @endauth
            </div>
        </nav>
    </div>

    <main class="page-wrap">
        <section class="hero">
            <div class="kicker">
                <span class="kicker-dot" aria-hidden="true"></span>
                Sistem Manajemen &amp; Pelacakan Laundry
            </div>
            <h1>Laundry Lebih Terukur, Status Cucian Terpantau Kapan Saja</h1>
            <p>
                Laundry-Pos menghubungkan operasional kasir yang rapi dengan portal pelacakan pelanggan tanpa login.
                Cukup masukkan nomor transaksi untuk melihat progres cucian Anda.
            </p>

            <form method="POST" action="{{ route('tracking.search') }}" class="hero-search">
                @csrf
                <input
                    type="text"
                    name="code"
                    placeholder="Masukkan Nomor Transaksi (TRX-...) atau ID"
                    autocomplete="off"
                    required
                    aria-label="Nomor Transaksi atau ID Transaksi"
                >
                <button type="submit" class="btn btn-blue">Lacak Sekarang</button>
            </form>
            <p class="hero-helper">
                Ingin melihat panduan lengkap? Kunjungi <a href="{{ route('tracking.index') }}">halaman pelacakan pelanggan</a>.
            </p>
        </section>

        <section class="bento-grid" aria-label="Fitur Utama Laundry-Pos">
            <!-- Kartu 1: Simulasi Progres 4 Tahap -->
            <article class="bento-card span-7">
                <div>
                    <div class="card-eyebrow">Simulasi Alur Pesanan</div>
                    <h2>Pelacakan 4 Tahap Real-Time</h2>
                </div>
                <p>Pilih setiap tahap di bawah untuk melihat bagaimana progres cucian ditampilkan kepada pelanggan.</p>

                <div class="stage-tabs" role="tablist" aria-label="Tahapan status cucian">
                    <button type="button" class="stage-tab active" data-stage="0" role="tab" aria-selected="true">Diterima</button>
                    <button type="button" class="stage-tab" data-stage="1" role="tab" aria-selected="false">Diproses</button>
                    <button type="button" class="stage-tab" data-stage="2" role="tab" aria-selected="false">Siap Diambil</button>
                    <button type="button" class="stage-tab" data-stage="3" role="tab" aria-selected="false">Sudah Diambil</button>
                </div>

                <div class="sim-panel" role="tabpanel">
                    <div class="sim-header">
                        <span class="sim-badge" id="sim-badge">Tahap 1 &bull; Diterima</span>
                        <span class="sim-percent" id="sim-percent">25%</span>
                    </div>
                    <div class="sim-track" aria-hidden="true">
                        <div class="sim-fill" id="sim-fill" style="width: 25%;"></div>
                    </div>
                    <p class="sim-desc" id="sim-desc">
                        Cucian telah diterima, ditimbang, dan dicatat dengan nomor transaksi unik di sistem.
                    </p>
                </div>
            </article>

            <!-- Kartu 2: Estimator Tarif Kiloan -->
            <article class="bento-card span-5">
                <div>
                    <div class="card-eyebrow">Simulasi Biaya</div>
                    <h2>Tarif Kiloan Transparan</h2>
                </div>
                <div class="rate-row">
                    <div>
                        <span class="rate-value">Rp 5.000</span>
                        <span class="rate-unit">/ kg</span>
                    </div>
                    <span class="min-pill">Minimal 3 kg</span>
                </div>
                <p>Geser berat cucian untuk melihat estimasi biaya kiloan sebelum menambahkan item pakaian satuan.</p>

                <div class="estimator-box">
                    <div class="estimator-top">
                        <span>Perkiraan Berat</span>
                        <span class="estimator-weight" id="est-weight-label">5 kg</span>
                    </div>
                    <input
                        type="range"
                        id="weight-slider"
                        class="weight-slider"
                        min="3"
                        max="20"
                        step="1"
                        value="5"
                        aria-label="Pilih berat cucian dalam kilogram"
                    >
                    <div class="estimator-result">
                        <span>Estimasi Biaya Kiloan</span>
                        <strong id="est-cost-label">Rp 25.000</strong>
                    </div>
                </div>
            </article>

            <!-- Kartu 3: Pembayaran Digital Midtrans -->
            <article class="bento-card span-4">
                <div class="feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                        <line x1="2" y1="10" x2="22" y2="10"></line>
                    </svg>
                </div>
                <div>
                    <div class="card-eyebrow">Pembayaran</div>
                    <h2>Integrasi Midtrans</h2>
                </div>
                <p>Mendukung pembayaran non-tunai modern dengan verifikasi status otomatis dan aman.</p>
                <div class="chip-row">
                    <span class="chip">QRIS</span>
                    <span class="chip">e-Wallet</span>
                    <span class="chip">Virtual Account</span>
                </div>
            </article>

            <!-- Kartu 4: Struk PDF Resmi -->
            <article class="bento-card span-4">
                <div class="feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="8" y1="13" x2="16" y2="13"></line>
                        <line x1="8" y1="17" x2="13" y2="17"></line>
                    </svg>
                </div>
                <div>
                    <div class="card-eyebrow">Dokumentasi</div>
                    <h2>Struk PDF Resmi A4</h2>
                </div>
                <p>Bukti pembayaran berlogo lengkap dengan rincian biaya dan nama kasir, siap diunduh setelah lunas.</p>
                <div class="chip-row">
                    <span class="chip">Format A4</span>
                    <span class="chip">Pratinjau &amp; Unduh</span>
                </div>
            </article>

            <!-- Kartu 5: Akses Aman & Terpisah -->
            <article class="bento-card span-4">
                <div class="feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                </div>
                <div>
                    <div class="card-eyebrow">Keamanan</div>
                    <h2>Akses Aman &amp; Terpisah</h2>
                </div>
                <p>Portal pelanggan bersifat hanya-baca dan terpisah penuh dari panel kasir serta admin berproteksi RBAC.</p>
                <div class="chip-row">
                    <span class="chip">Read-Only</span>
                    <span class="chip">Rate-Limited</span>
                    <span class="chip">Audit Log</span>
                </div>
            </article>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-inner">
            <span><strong>Laundry-Pos</strong> &mdash; &copy; 2026</span>
            <a href="{{ route('tracking.index') }}" class="footer-link">Cek Status Cucian &rarr;</a>
        </div>
    </footer>

    <script>
        (function () {
            var stages = [
                {
                    badge: 'Tahap 1 \u2022 Diterima',
                    percent: 25,
                    color: '#0284c7',
                    bg: '#e0f2fe',
                    text: '#0369a1',
                    border: '#bae6fd',
                    desc: 'Cucian telah diterima, ditimbang, dan dicatat dengan nomor transaksi unik di sistem.'
                },
                {
                    badge: 'Tahap 2 \u2022 Sedang Diproses',
                    percent: 50,
                    color: '#d97706',
                    bg: '#fef3c7',
                    text: '#92400e',
                    border: '#fde68a',
                    desc: 'Cucian sedang dalam proses pencucian, pengeringan, atau penyetrikaan oleh petugas.'
                },
                {
                    badge: 'Tahap 3 \u2022 Siap Diambil',
                    percent: 75,
                    color: '#1d4ed8',
                    bg: '#dbeafe',
                    text: '#1e40af',
                    border: '#bfdbfe',
                    desc: 'Pesanan telah selesai dikerjakan dan siap diambil di gerai laundry.'
                },
                {
                    badge: 'Tahap 4 \u2022 Sudah Diambil',
                    percent: 100,
                    color: '#16a34a',
                    bg: '#dcfce7',
                    text: '#166534',
                    border: '#bbf7d0',
                    desc: 'Pesanan telah diserahkan kepada pelanggan dan transaksi selesai.'
                }
            ];

            var tabs = document.querySelectorAll('.stage-tab');
            var badgeEl = document.getElementById('sim-badge');
            var percentEl = document.getElementById('sim-percent');
            var fillEl = document.getElementById('sim-fill');
            var descEl = document.getElementById('sim-desc');

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    var idx = parseInt(tab.getAttribute('data-stage'), 10);
                    var data = stages[idx];
                    if (!data) return;

                    tabs.forEach(function (btn) {
                        btn.classList.remove('active');
                        btn.setAttribute('aria-selected', 'false');
                    });
                    tab.classList.add('active');
                    tab.setAttribute('aria-selected', 'true');

                    badgeEl.textContent = data.badge;
                    badgeEl.style.background = data.bg;
                    badgeEl.style.color = data.text;
                    badgeEl.style.borderColor = data.border;
                    percentEl.textContent = data.percent + '%';
                    fillEl.style.width = data.percent + '%';
                    fillEl.style.background = data.color;
                    descEl.textContent = data.desc;
                });
            });

            var slider = document.getElementById('weight-slider');
            var weightLabel = document.getElementById('est-weight-label');
            var costLabel = document.getElementById('est-cost-label');
            var pricePerKg = 5000;

            function formatRupiah(amount) {
                return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            if (slider && weightLabel && costLabel) {
                slider.addEventListener('input', function () {
                    var kg = parseInt(slider.value, 10) || 3;
                    weightLabel.textContent = kg + ' kg';
                    costLabel.textContent = formatRupiah(kg * pricePerKg);
                });
            }
        })();
    </script>
</body>
</html>
