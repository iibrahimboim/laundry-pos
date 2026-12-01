@php
    $statusLabels = [
        'Received' => 'Diterima',
        'Processing' => 'Sedang Diproses',
        'Ready for Pickup' => 'Siap Diambil',
        'Picked Up' => 'Sudah Diambil',
    ];

    $indonesianMonths = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $formatRupiah = function ($amount): string {
        if ($amount === null || $amount === '') {
            return '-';
        }

        $numeric = (float) $amount;
        $hasFraction = abs($numeric - round($numeric)) > 0.00001;

        return 'Rp' . number_format($numeric, $hasFraction ? 2 : 0, ',', '.');
    };

    $formatWeight = function ($weight): string {
        if ($weight === null || $weight === '' || (float) $weight <= 0) {
            return '-';
        }

        $numeric = (float) $weight;
        $needsTwoDecimals = abs(($numeric * 10) - round($numeric * 10)) > 0.0001;

        return number_format($numeric, $needsTwoDecimals ? 2 : 1, ',', '.') . ' kg';
    };

    $formatDateTime = function ($date) use ($indonesianMonths): string {
        if ($date === null || $date === '') {
            return '-';
        }

        $carbon = $date instanceof \DateTimeInterface
            ? $date
            : \Carbon\Carbon::parse($date);

        $day = $carbon->format('d');
        $month = $indonesianMonths[(int) $carbon->format('n')] ?? $carbon->format('F');
        $year = $carbon->format('Y');
        $time = $carbon->format('H:i');

        return "{$day} {$month} {$year}, {$time}";
    };

    $customer = $transaction->customer;
    $cashier = $transaction->user;
    $details = $transaction->details ?? collect();
    $payment = $transaction->payment;
    $statusLabel = $statusLabels[$transaction->status] ?? $transaction->status;
    $statusColors = [
        'Received' => ['bg' => '#e0f2fe', 'text' => '#0369a1', 'border' => '#bae6fd'],
        'Processing' => ['bg' => '#fef3c7', 'text' => '#92400e', 'border' => '#fde68a'],
        'Ready for Pickup' => ['bg' => '#dbeafe', 'text' => '#1e40af', 'border' => '#bfdbfe'],
        'Picked Up' => ['bg' => '#dcfce7', 'text' => '#166534', 'border' => '#bbf7d0'],
    ];
    $statusColor = $statusColors[$transaction->status] ?? ['bg' => '#f1f5f9', 'text' => '#334155', 'border' => '#cbd5e1'];

    $logoIconPath = public_path('images/logo-icon.png');
    $logoWordmarkPath = public_path('images/logo-wordmark.png');
    $logoIconDataUri = file_exists($logoIconPath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoIconPath))
        : null;
    $logoWordmarkDataUri = file_exists($logoWordmarkPath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoWordmarkPath))
        : null;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Bukti Pembayaran Laundry - {{ $transaction->transaction_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 16mm 16mm 18mm 16mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            line-height: 1.45;
            color: #1e293b;
            background-color: #ffffff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table {
            width: 100%;
            border-bottom: 2px solid #1a1a2e;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .header-table td {
            vertical-align: top;
            padding-bottom: 10px;
        }

        .brand-title {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #1a1a2e;
            margin: 0 0 2px 0;
        }

        .doc-title {
            font-size: 13px;
            font-weight: 700;
            color: #1d4ed8;
            margin: 0 0 2px 0;
        }

        .doc-subtitle {
            font-size: 10px;
            color: #64748b;
            margin: 0;
        }

        .header-meta {
            text-align: right;
        }

        .trx-number {
            font-size: 13px;
            font-weight: 700;
            color: #1a1a2e;
            margin: 0 0 6px 0;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            font-size: 10px;
            font-weight: 700;
            border-radius: 3px;
        }

        .info-grid {
            width: 100%;
            margin-bottom: 16px;
        }

        .info-col-left {
            width: 50%;
            vertical-align: top;
            padding-right: 8px;
        }

        .info-col-right {
            width: 50%;
            vertical-align: top;
            padding-left: 8px;
        }

        .panel {
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
        }

        .panel-header {
            background-color: #1a1a2e;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 6px 10px;
        }

        .kv-table td {
            padding: 5px 10px;
            font-size: 10.5px;
            vertical-align: top;
            border-bottom: 1px solid #e2e8f0;
        }

        .kv-table tr:last-child td {
            border-bottom: none;
        }

        .kv-label {
            width: 42%;
            color: #475569;
            font-weight: 600;
        }

        .kv-value {
            width: 58%;
            color: #0f172a;
            font-weight: 400;
        }

        .section-block {
            margin-bottom: 16px;
            page-break-inside: avoid;
        }

        .section-heading {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #1a1a2e;
            border-left: 3px solid #2563eb;
            padding-left: 8px;
            margin: 0 0 8px 0;
        }

        .data-table {
            width: 100%;
            border: 1px solid #cbd5e1;
        }

        .data-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 7px 9px;
            border-bottom: 1px solid #cbd5e1;
            border-right: 1px solid #e2e8f0;
            text-align: left;
        }

        .data-table th:last-child,
        .data-table td:last-child {
            border-right: none;
        }

        .data-table td {
            padding: 7px 9px;
            font-size: 10.5px;
            color: #1e293b;
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        .font-bold {
            font-weight: 700;
        }

        .empty-notice {
            border: 1px dashed #cbd5e1;
            background-color: #f8fafc;
            color: #475569;
            padding: 10px 12px;
            font-size: 10.5px;
            font-style: italic;
        }

        .lower-grid {
            width: 100%;
            margin-top: 4px;
            margin-bottom: 18px;
            page-break-inside: avoid;
        }

        .lower-col-left {
            width: 52%;
            vertical-align: top;
            padding-right: 8px;
        }

        .lower-col-right {
            width: 48%;
            vertical-align: top;
            padding-left: 8px;
        }

        .summary-table {
            width: 100%;
            border: 1px solid #cbd5e1;
        }

        .summary-table td {
            padding: 7px 10px;
            font-size: 10.5px;
            border-bottom: 1px solid #e2e8f0;
        }

        .summary-table .summary-label {
            color: #475569;
            font-weight: 600;
        }

        .summary-table .summary-value {
            text-align: right;
            color: #0f172a;
            font-weight: 600;
        }

        .summary-table .grand-total-row td {
            border-top: 2px solid #1a1a2e;
            border-bottom: none;
            background-color: #eff6ff;
            font-size: 12px;
            font-weight: 700;
            color: #1a1a2e;
            padding: 9px 10px;
        }

        .summary-table .grand-total-row .summary-value {
            color: #1d4ed8;
            font-size: 12.5px;
        }

        .footer {
            margin-top: 20px;
            padding-top: 12px;
            border-top: 1px solid #cbd5e1;
            text-align: center;
            color: #64748b;
            font-size: 10px;
            page-break-inside: avoid;
        }

        .footer-thanks {
            font-size: 11px;
            font-weight: 700;
            color: #1e293b;
            margin: 0 0 3px 0;
        }

        .footer-note {
            margin: 0;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td style="width: 60%;">
                @if($logoIconDataUri && $logoWordmarkDataUri)
                    <table style="width: auto; border-collapse: collapse; margin-bottom: 4px;">
                        <tr>
                            <td style="padding: 0 8px 0 0; vertical-align: middle;">
                                <img src="{{ $logoIconDataUri }}" alt="Ikon Laundry-Pos" style="height: 38px; width: auto; display: block;">
                            </td>
                            <td style="padding: 0; vertical-align: middle;">
                                <img src="{{ $logoWordmarkDataUri }}" alt="Laundry-Pos" style="height: 22px; width: auto; display: block;">
                            </td>
                        </tr>
                    </table>
                @else
                    <p class="brand-title">LAUNDRY POS</p>
                @endif
                <p class="doc-title">Bukti Pembayaran Laundry</p>
                <p class="doc-subtitle">Ringkasan Resmi Transaksi dan Pembayaran Layanan Laundry</p>
            </td>
            <td class="header-meta" style="width: 40%;">
                <p class="trx-number">{{ $transaction->transaction_number }}</p>
                <span class="status-badge" style="background-color: {{ $statusColor['bg'] }}; color: {{ $statusColor['text'] }}; border: 1px solid {{ $statusColor['border'] }};">
                    {{ $statusLabel }}
                </span>
            </td>
        </tr>
    </table>

    <table class="info-grid">
        <tr>
            <td class="info-col-left">
                <div class="panel">
                    <div class="panel-header">Informasi Transaksi</div>
                    <table class="kv-table">
                        <tr>
                            <td class="kv-label">Nomor Transaksi</td>
                            <td class="kv-value font-bold">{{ $transaction->transaction_number }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Tanggal Transaksi</td>
                            <td class="kv-value">{{ $formatDateTime($transaction->created_at) }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Perkiraan Selesai</td>
                            <td class="kv-value">{{ $formatDateTime($transaction->estimated_ready_at) }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Status Laundry</td>
                            <td class="kv-value font-bold">{{ $statusLabel }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Kasir</td>
                            <td class="kv-value">{{ $cashier?->name ?? 'Kasir tidak tercatat' }}</td>
                        </tr>
                    </table>
                </div>
            </td>
            <td class="info-col-right">
                <div class="panel">
                    <div class="panel-header">Informasi Pelanggan</div>
                    <table class="kv-table">
                        <tr>
                            <td class="kv-label">Nama Pelanggan</td>
                            <td class="kv-value font-bold">{{ $customer?->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Nomor Telepon</td>
                            <td class="kv-value">{{ filled($customer?->phone) ? $customer->phone : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Alamat</td>
                            <td class="kv-value">{{ filled($customer?->address) ? $customer->address : '-' }}</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <div class="section-block">
        <p class="section-heading">Rincian Biaya Laundry</p>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 40%;">Layanan</th>
                    <th class="text-right" style="width: 18%;">Berat</th>
                    <th class="text-right" style="width: 21%;">Harga / Kg</th>
                    <th class="text-right" style="width: 21%;">Subtotal Laundry</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Layanan Laundry Kiloan</td>
                    <td class="text-right">{{ $formatWeight($transaction->weight) }}</td>
                    <td class="text-right">{{ (float) $transaction->weight > 0 ? $formatRupiah($transaction->price_per_kg) : '-' }}</td>
                    <td class="text-right font-bold">{{ $formatRupiah($transaction->laundry_cost) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="section-block">
        <p class="section-heading">Rincian Tambahan Jenis Pakaian</p>
        @if($details->isNotEmpty())
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 7%;">No.</th>
                        <th style="width: 39%;">Jenis Pakaian</th>
                        <th class="text-center" style="width: 14%;">Jumlah</th>
                        <th class="text-right" style="width: 20%;">Harga Satuan</th>
                        <th class="text-right" style="width: 20%;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($details as $index => $detail)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $detail->clothingType?->name ?? 'Item Dihapus' }}</td>
                            <td class="text-center">{{ $detail->quantity }} pcs</td>
                            <td class="text-right">{{ $formatRupiah($detail->price) }}</td>
                            <td class="text-right font-bold">{{ $formatRupiah($detail->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-notice">Tidak ada tambahan pakaian.</div>
        @endif
    </div>

    <table class="lower-grid">
        <tr>
            <td class="lower-col-left">
                <p class="section-heading">Informasi Pembayaran</p>
                @if($payment)
                    <div class="panel">
                        <table class="kv-table">
                            <tr>
                                <td class="kv-label">Metode Pembayaran</td>
                                <td class="kv-value font-bold">{{ $payment->payment_method }}</td>
                            </tr>
                            @if($payment->midtrans_order_id)
                                <tr>
                                    <td class="kv-label">ID Order Midtrans</td>
                                    <td class="kv-value">{{ $payment->midtrans_order_id }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td class="kv-label">Jumlah Dibayar</td>
                                <td class="kv-value font-bold">{{ $formatRupiah($payment->amount_paid) }}</td>
                            </tr>
                            @if((float) $payment->change > 0)
                                <tr>
                                    <td class="kv-label">Kembalian</td>
                                    <td class="kv-value">{{ $formatRupiah($payment->change) }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td class="kv-label">Tanggal Pembayaran</td>
                                <td class="kv-value">{{ $formatDateTime($payment->paid_at) }}</td>
                            </tr>
                        </table>
                    </div>
                @else
                    <div class="empty-notice">Belum ada data pembayaran yang tercatat.</div>
                @endif
            </td>
            <td class="lower-col-right">
                <p class="section-heading">Ringkasan Transaksi</p>
                <table class="summary-table">
                    <tr>
                        <td class="summary-label">Biaya Laundry</td>
                        <td class="summary-value">{{ $formatRupiah($transaction->laundry_cost) }}</td>
                    </tr>
                    <tr>
                        <td class="summary-label">Biaya Jenis Pakaian</td>
                        <td class="summary-value">{{ $formatRupiah($transaction->clothing_cost) }}</td>
                    </tr>
                    <tr class="grand-total-row">
                        <td class="summary-label">Total Keseluruhan</td>
                        <td class="summary-value">{{ $formatRupiah($transaction->grand_total) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="footer">
        <p class="footer-thanks">Terima kasih telah mempercayakan layanan laundry Anda kepada Laundry POS.</p>
        <p class="footer-note">Bukti pembayaran ini diterbitkan secara resmi untuk keperluan dokumentasi transaksi pelanggan.</p>
    </div>
</body>
</html>
