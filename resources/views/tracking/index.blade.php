@extends('layouts.tracking')
@section('title', $transaction ? 'Lacak ' . $transaction->transaction_number . ' - Laundry-Pos' : 'Lacak Pesanan - Laundry-Pos')

@push('styles')
<style>
    .hero-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fbff 100%);
        border: 1px solid #dbeafe;
        position: relative;
        overflow: hidden;
    }
    .hero-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #0f2a47 0%, #0284c7 100%);
    }
    .hero-title {
        font-size: 24px;
        font-weight: 700;
        color: #0f2a47;
        margin-bottom: 6px;
    }
    .hero-subtitle {
        font-size: 14px;
        color: #475569;
        margin-bottom: 18px;
        max-width: 720px;
    }
    .search-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: stretch;
    }
    .search-input-wrap {
        flex: 1 1 280px;
    }
    .search-input {
        width: 100%;
        padding: 12px 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 9px;
        font-size: 15px;
        font-family: inherit;
        color: #0f172a;
        background: #ffffff;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .search-input:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
    }
    .field-error {
        color: #dc2626;
        font-size: 13px;
        margin-top: 8px;
    }
    .guide-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-top: 20px;
    }
    .guide-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .guide-step {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: #eff6ff;
        color: #0f2a47;
        font-weight: 700;
        font-size: 13px;
        margin-bottom: 8px;
    }
    .guide-item h3 {
        font-size: 14.5px;
        color: #0f2a47;
        margin-bottom: 4px;
    }
    .guide-item p {
        font-size: 13px;
        color: #64748b;
    }

    /* Not Found */
    .not-found-box {
        text-align: center;
        padding: 34px 20px;
    }
    .not-found-icon {
        width: 52px;
        height: 52px;
        margin: 0 auto 12px;
        border-radius: 50%;
        background: #fef2f2;
        color: #dc2626;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 700;
        border: 1px solid #fecaca;
    }
    .not-found-box h2 {
        font-size: 19px;
        color: #0f2a47;
        margin-bottom: 6px;
    }
    .not-found-box p {
        color: #475569;
        font-size: 14px;
        max-width: 500px;
        margin: 0 auto;
    }

    /* Result Header */
    .result-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
        padding-bottom: 18px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 22px;
    }
    .trx-code-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 6px;
    }
    .trx-code {
        font-size: 22px;
        font-weight: 700;
        color: #0f2a47;
        letter-spacing: 0.2px;
    }
    .trx-id-pill {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        padding: 2px 9px;
        border-radius: 9999px;
    }
    .badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 9999px;
        font-size: 12.5px;
        font-weight: 700;
        border: 1px solid transparent;
    }
    .result-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }
    .unpaid-pdf-note {
        font-size: 12.5px;
        color: #64748b;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        padding: 7px 12px;
    }

    /* Progress Stepper */
    .tracker-section {
        margin-bottom: 6px;
    }
    .section-title {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #0f2a47;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .section-title::before {
        content: "";
        width: 4px;
        height: 16px;
        border-radius: 4px;
        background: #0284c7;
        display: inline-block;
    }
    .progress-bar-track {
        height: 6px;
        background: #e2e8f0;
        border-radius: 9999px;
        overflow: hidden;
        margin-bottom: 20px;
    }
    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #0f2a47 0%, #0284c7 100%);
        border-radius: 9999px;
        transition: width .3s ease;
    }
    .stepper-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
    }
    .step-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        background: #f8fafc;
        position: relative;
    }
    .step-card.completed {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }
    .step-card.current {
        background: #eff6ff;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.10);
    }
    .step-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }
    .step-circle {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
        background: #e2e8f0;
        color: #475569;
    }
    .step-card.completed .step-circle {
        background: #16a34a;
        color: #ffffff;
    }
    .step-card.current .step-circle {
        background: #0284c7;
        color: #ffffff;
    }
    .step-tag {
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 9999px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .step-card.completed .step-tag {
        background: #dcfce7;
        color: #166534;
    }
    .step-card.current .step-tag {
        background: #dbeafe;
        color: #1e40af;
    }
    .step-card.pending .step-tag {
        background: #f1f5f9;
        color: #64748b;
    }
    .step-label {
        font-size: 14px;
        font-weight: 700;
        color: #0f2a47;
        margin-bottom: 4px;
    }
    .step-card.pending .step-label {
        color: #64748b;
    }
    .step-desc {
        font-size: 12px;
        color: #475569;
        line-height: 1.45;
    }
    .step-card.pending .step-desc {
        color: #94a3b8;
    }

    /* Info Grid */
    .two-col {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 20px;
    }
    .two-col .card {
        margin-bottom: 0;
    }
    .kv-list {
        width: 100%;
        border-collapse: collapse;
    }
    .kv-list tr {
        border-bottom: 1px solid #f1f5f9;
    }
    .kv-list tr:last-child {
        border-bottom: none;
    }
    .kv-list th {
        text-align: left;
        padding: 9px 10px 9px 0;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        width: 44%;
        vertical-align: top;
    }
    .kv-list td {
        padding: 9px 0;
        font-size: 13.5px;
        color: #0f172a;
        font-weight: 500;
        vertical-align: top;
    }

    /* Details Table */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .detail-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 520px;
    }
    .detail-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 10px 12px;
        text-align: left;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #cbd5e1;
    }
    .detail-table td {
        padding: 11px 12px;
        font-size: 14px;
        color: #1e293b;
        border-bottom: 1px solid #e2e8f0;
    }
    .text-right { text-align: right !important; }
    .text-center { text-align: center !important; }
    .summary-row td {
        background: #f8fafc;
        font-weight: 600;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
    }
    .grand-total-row td {
        background: #eff6ff;
        color: #0f2a47;
        font-weight: 700;
        font-size: 15.5px;
        border-top: 2px solid #0f2a47;
        border-bottom: none;
    }
    .grand-total-amount {
        color: #0284c7 !important;
        font-size: 17px !important;
    }
    .readonly-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 13px;
        color: #475569;
    }

    @media (max-width: 820px) {
        .stepper-grid { grid-template-columns: repeat(2, 1fr); }
        .two-col { grid-template-columns: 1fr; }
        .guide-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 520px) {
        .stepper-grid { grid-template-columns: 1fr; }
        .hero-title { font-size: 20px; }
        .trx-code { font-size: 18px; }
    }
</style>
@endpush

@php
    $indonesianMonths = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $formatDateTime = function ($date) use ($indonesianMonths): string {
        if ($date === null || $date === '') {
            return '-';
        }
        $carbon = $date instanceof \DateTimeInterface ? $date : \Carbon\Carbon::parse($date);
        $month = $indonesianMonths[(int) $carbon->format('n')] ?? $carbon->format('F');
        return $carbon->format('d') . ' ' . $month . ' ' . $carbon->format('Y') . ', ' . $carbon->format('H:i');
    };

    $formatRupiah = function ($amount): string {
        if ($amount === null || $amount === '') {
            return '-';
        }
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    };
@endphp

@section('content')
    <section class="card hero-card">
        <h1 class="hero-title">Lacak Status Cucian Anda</h1>
        <p class="hero-subtitle">
            Masukkan <strong>Nomor Transaksi</strong> (contoh: <code>TRX-20261220-001</code>) atau <strong>ID Transaksi</strong>
            yang tertera pada nota untuk memantau perkembangan cucian dan rincian pesanan Anda secara langsung.
        </p>

        <form method="POST" action="{{ route('tracking.search') }}" class="search-form" novalidate>
            @csrf
            <div class="search-input-wrap">
                <input
                    type="text"
                    name="code"
                    id="tracking-code-input"
                    class="search-input"
                    value="{{ old('code', $code) }}"
                    placeholder="Masukkan Nomor Transaksi atau ID Transaksi..."
                    autocomplete="off"
                    required
                    autofocus
                >
            </div>
            <button type="submit" class="btn btn-primary">Lacak Transaksi</button>
            @if($code !== '')
                <a href="{{ route('tracking.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>

        @error('code')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </section>

    @if($code === '')
        <section class="guide-grid" aria-label="Panduan Pelacakan">
            <div class="guide-item">
                <span class="guide-step">1</span>
                <h3>Siapkan Nomor Transaksi</h3>
                <p>Lihat nomor transaksi (misal <strong>TRX-...</strong>) atau ID angka yang tertera pada bukti transaksi laundry Anda.</p>
            </div>
            <div class="guide-item">
                <span class="guide-step">2</span>
                <h3>Masukkan &amp; Cari</h3>
                <p>Ketikkan kode tersebut pada kolom pencarian di atas lalu tekan tombol <strong>Lacak Transaksi</strong>.</p>
            </div>
            <div class="guide-item">
                <span class="guide-step">3</span>
                <h3>Pantau Status &amp; Struk</h3>
                <p>Lihat tahapan proses cucian, perkiraan selesai, rincian biaya, status pembayaran, serta unduh struk PDF bila sudah lunas.</p>
            </div>
        </section>
    @elseif($notFound)
        <section class="card not-found-box">
            <div class="not-found-icon">!</div>
            <h2>Transaksi Tidak Ditemukan</h2>
            <p>
                Kami tidak menemukan data transaksi dengan kode <strong>{{ $code }}</strong>.
                Pastikan nomor transaksi atau ID transaksi yang dimasukkan sudah benar dan tidak terdapat kesalahan ketik.
            </p>
        </section>
    @elseif($transaction)
        <section class="card">
            <div class="result-header">
                <div>
                    <div class="trx-code-row">
                        <span class="trx-code">{{ $transaction->transaction_number }}</span>
                        <span class="trx-id-pill">ID #{{ $transaction->id }}</span>
                    </div>
                    <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:6px;">
                        <span class="badge" style="background:{{ $currentStatusMeta['bg'] }}; color:{{ $currentStatusMeta['color'] }}; border-color:{{ $currentStatusMeta['border'] }};">
                            Status: {{ $currentStatusMeta['label'] }}
                        </span>
                        @if($transaction->payment)
                            <span class="badge" style="background:#dcfce7; color:#166534; border-color:#bbf7d0;">
                                Pembayaran: Lunas
                            </span>
                        @else
                            <span class="badge" style="background:#fee2e2; color:#991b1b; border-color:#fecaca;">
                                Pembayaran: Belum Lunas
                            </span>
                        @endif
                    </div>
                </div>

                <div class="result-actions">
                    @if($transaction->payment)
                        <a href="{{ route('tracking.receipt.pdf', ['transactionNumber' => $transaction->transaction_number, 'mode' => 'inline']) }}"
                           target="_blank"
                           rel="noopener"
                           class="btn btn-outline">
                            Lihat Struk PDF
                        </a>
                        <a href="{{ route('tracking.receipt.pdf', ['transactionNumber' => $transaction->transaction_number]) }}"
                           class="btn btn-pdf">
                            Unduh Struk PDF
                        </a>
                    @else
                        <span class="unpaid-pdf-note">Struk PDF tersedia setelah pembayaran lunas</span>
                    @endif
                </div>
            </div>

            <div class="tracker-section">
                <h2 class="section-title">Progres Status Cucian</h2>
                <div class="progress-bar-track" aria-hidden="true">
                    <div class="progress-bar-fill" style="width: {{ $currentStatusMeta['progress_percent'] }}%;"></div>
                </div>
                <div class="stepper-grid">
                    @foreach($timelineSteps as $step)
                        <div class="step-card {{ $step['state'] }}">
                            <div class="step-top">
                                <span class="step-circle">
                                    @if($step['state'] === 'completed')
                                        &#10003;
                                    @else
                                        {{ $step['number'] }}
                                    @endif
                                </span>
                                <span class="step-tag">
                                    @if($step['state'] === 'completed')
                                        Selesai
                                    @elseif($step['state'] === 'current')
                                        Saat Ini
                                    @else
                                        Menunggu
                                    @endif
                                </span>
                            </div>
                            <div class="step-label">{{ $step['label'] }}</div>
                            <div class="step-desc">{{ $step['description'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="two-col">
            <div class="card">
                <h2 class="section-title">Informasi Pesanan &amp; Pelanggan</h2>
                <table class="kv-list">
                    <tr>
                        <th>Nama Pelanggan</th>
                        <td><strong>{{ $transaction->customer->name ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <th>No. Telepon</th>
                        <td>{{ $maskedPhone }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Masuk</th>
                        <td>{{ $formatDateTime($transaction->created_at) }}</td>
                    </tr>
                    <tr>
                        <th>Perkiraan Selesai</th>
                        <td style="color:#0284c7; font-weight:700;">{{ $formatDateTime($transaction->estimated_ready_at) }}</td>
                    </tr>
                    <tr>
                        <th>Dilayani Oleh</th>
                        <td>{{ $transaction->user->name ?? 'Kasir tidak tercatat' }}</td>
                    </tr>
                </table>
            </div>

            <div class="card">
                <h2 class="section-title">Informasi Pembayaran</h2>
                @if($transaction->payment)
                    <table class="kv-list">
                        <tr>
                            <th>Status Pembayaran</th>
                            <td><strong style="color:#166534;">Lunas (Sudah Dibayar)</strong></td>
                        </tr>
                        <tr>
                            <th>Metode Pembayaran</th>
                            <td>{{ $transaction->payment->payment_method }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah Dibayar</th>
                            <td><strong>{{ $formatRupiah($transaction->payment->amount_paid) }}</strong></td>
                        </tr>
                        @if((float) $transaction->payment->change > 0)
                            <tr>
                                <th>Kembalian</th>
                                <td>{{ $formatRupiah($transaction->payment->change) }}</td>
                            </tr>
                        @endif
                        <tr>
                            <th>Waktu Pembayaran</th>
                            <td>{{ $formatDateTime($transaction->payment->paid_at) }}</td>
                        </tr>
                    </table>
                @else
                    <table class="kv-list">
                        <tr>
                            <th>Status Pembayaran</th>
                            <td><strong style="color:#991b1b;">Belum Lunas</strong></td>
                        </tr>
                        <tr>
                            <th>Total Tagihan</th>
                            <td><strong style="color:#0f2a47;">{{ $formatRupiah($transaction->grand_total) }}</strong></td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td style="color:#64748b;">Silakan selesaikan pembayaran melalui kasir di gerai laundry untuk mengunduh struk resmi PDF.</td>
                        </tr>
                    </table>
                @endif
            </div>
        </section>

        <section class="card">
            <h2 class="section-title">Rincian Layanan &amp; Biaya</h2>
            <div class="table-responsive">
                <table class="detail-table">
                    <thead>
                        <tr>
                            <th>Layanan / Jenis Pakaian</th>
                            <th class="text-right">Jumlah / Berat</th>
                            <th class="text-right">Tarif</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Layanan Laundry Kiloan</strong></td>
                            <td class="text-right">
                                {{ (float) $transaction->weight > 0 ? number_format((float) $transaction->weight, 1, ',', '.') . ' kg' : '-' }}
                            </td>
                            <td class="text-right">
                                {{ (float) $transaction->weight > 0 ? $formatRupiah($transaction->price_per_kg) . ' / kg' : '-' }}
                            </td>
                            <td class="text-right"><strong>{{ $formatRupiah($transaction->laundry_cost) }}</strong></td>
                        </tr>

                        @forelse($transaction->details as $detail)
                            <tr>
                                <td>{{ $detail->clothingType->name ?? 'Item Dihapus' }}</td>
                                <td class="text-right">{{ $detail->quantity }} pcs</td>
                                <td class="text-right">{{ $formatRupiah($detail->price) }}</td>
                                <td class="text-right">{{ $formatRupiah($detail->subtotal) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center" style="color:#64748b; font-style:italic;">
                                    Tidak ada jenis pakaian tambahan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="summary-row">
                            <td colspan="3" class="text-right">Biaya Laundry Kiloan</td>
                            <td class="text-right">{{ $formatRupiah($transaction->laundry_cost) }}</td>
                        </tr>
                        <tr class="summary-row">
                            <td colspan="3" class="text-right">Biaya Jenis Pakaian Tambahan</td>
                            <td class="text-right">{{ $formatRupiah($transaction->clothing_cost) }}</td>
                        </tr>
                        <tr class="grand-total-row">
                            <td colspan="3" class="text-right">Total Keseluruhan</td>
                            <td class="text-right grand-total-amount">{{ $formatRupiah($transaction->grand_total) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        <div class="readonly-banner">
            <span>Halaman ini bersifat <strong>hanya-baca (read-only)</strong> untuk pemantauan status pesanan pelanggan.</span>
            <span>Perlu bantuan? Hubungi kasir di gerai Laundry-Pos dengan menyertakan kode <strong>{{ $transaction->transaction_number }}</strong>.</span>
        </div>
    @endif
@endsection
