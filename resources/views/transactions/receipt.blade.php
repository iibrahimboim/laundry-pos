@php
    $statusLabels = [
        'Received' => 'Diterima',
        'Processing' => 'Sedang Diproses',
        'Ready for Pickup' => 'Siap Diambil',
        'Picked Up' => 'Sudah Diambil',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - {{ $transaction->transaction_number }}</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Courier New', Courier, monospace; background: #f0f2f5; color: #1a1a2e; line-height: 1.6; padding: 24px; }
        .receipt { background: #fff; max-width: 400px; margin: 0 auto; padding: 32px 24px; border-radius: 10px; box-shadow: 0 2px 12px rgba(0,0,0,.1); }
        .receipt-header { text-align: center; margin-bottom: 16px; }
        .receipt-header h1 { font-size: 20px; letter-spacing: 2px; margin-bottom: 2px; }
        .receipt-header p { font-size: 13px; color: #64748b; }
        .divider { border: none; border-top: 2px dashed #d1d5db; margin: 14px 0; }
        .section-title { font-size: 13px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; }
        .row { display: flex; justify-content: space-between; font-size: 13px; padding: 2px 0; }
        .row .label { color: #64748b; }
        .row .value { font-weight: 600; text-align: right; }
        .item-row { display: flex; justify-content: space-between; font-size: 13px; padding: 3px 0; }
        .item-row .item-name { flex: 1; }
        .item-row .item-detail { text-align: right; white-space: nowrap; }
        .total-section .row { font-size: 14px; }
        .grand-total { font-size: 16px; font-weight: 700; border-top: 2px solid #1a1a2e; padding-top: 8px; margin-top: 6px; }
        .grand-total .value { color: #2563eb; }
        .footer { text-align: center; margin-top: 16px; font-size: 12px; color: #94a3b8; }
        .back-btn { display: block; text-align: center; margin-top: 20px; }
        .back-btn a { display: inline-block; padding: 8px 20px; background: #f59e0b; color: #fff; text-decoration: none; border-radius: 6px; font-family: 'Segoe UI', system-ui, sans-serif; font-size: 14px; font-weight: 500; }
        .back-btn a:hover { background: #d97706; }
        .no-items { font-size: 13px; color: #94a3b8; font-style: italic; padding: 4px 0; }
        .status-badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 700; background: #e0f2fe; color: #0369a1; }
        @media print { .back-btn { display: none; } body { background: #fff; padding: 0; } .receipt { box-shadow: none; } }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="receipt-header">
            <h1>LAUNDRY POS</h1>
            <p>STRUK LAUNDRY</p>
        </div>

        <hr class="divider">

        <div class="row"><span class="label">Nomor Transaksi</span><span class="value">{{ $transaction->transaction_number }}</span></div>
        <div class="row"><span class="label">Tanggal</span><span class="value">{{ $transaction->created_at->format('d M Y H:i') }}</span></div>
        <div class="row"><span class="label">Pelanggan</span><span class="value">{{ $transaction->customer->name ?? '-' }}</span></div>
        <div class="row"><span class="label">No. Telepon</span><span class="value">{{ $transaction->customer->phone ?? '-' }}</span></div>

        <hr class="divider">

        <div class="section-title">Laundry</div>
        <div class="row"><span class="label">Berat</span><span class="value">{{ number_format($transaction->weight, 1) }} kg</span></div>
        <div class="row"><span class="label">Harga/kg</span><span class="value">Rp {{ number_format($transaction->price_per_kg, 0, ',', '.') }}</span></div>
        <div class="row"><span class="label">Biaya Laundry</span><span class="value">Rp {{ number_format($transaction->laundry_cost, 0, ',', '.') }}</span></div>

        <hr class="divider">

        <div class="section-title">Jenis Pakaian</div>
        @forelse($transaction->details as $detail)
            <div class="item-row">
                <span class="item-name">{{ $detail->clothingType->name ?? 'Item Dihapus' }}</span>
                <span class="item-detail">{{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }}&nbsp;&nbsp;&nbsp;Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
            </div>
        @empty
            <div class="no-items">Tidak ada jenis pakaian tambahan</div>
        @endforelse

        <hr class="divider">

        <div class="total-section">
            <div class="row"><span class="label">Biaya Laundry</span><span class="value">Rp {{ number_format($transaction->laundry_cost, 0, ',', '.') }}</span></div>
            <div class="row"><span class="label">Biaya Jenis Pakaian</span><span class="value">Rp {{ number_format($transaction->clothing_cost, 0, ',', '.') }}</span></div>
            <div class="row grand-total"><span>TOTAL KESELURUHAN</span><span class="value">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span></div>
        </div>

        <hr class="divider">

        <div class="section-title">Pembayaran</div>
        <div class="row"><span class="label">Jumlah Dibayar</span><span class="value">Rp {{ number_format($transaction->payment->amount_paid, 0, ',', '.') }}</span></div>
        <div class="row"><span class="label">Metode</span><span class="value">{{ $transaction->payment->payment_method === 'Cash' ? 'Tunai' : $transaction->payment->payment_method }}</span></div>
        <div class="row"><span class="label">Kembalian</span><span class="value">Rp {{ number_format($transaction->payment->change, 0, ',', '.') }}</span></div>
        <div class="row"><span class="label">Waktu Bayar</span><span class="value">{{ $transaction->payment->paid_at->format('d M Y H:i') }}</span></div>

        <hr class="divider">

        <div class="row"><span class="label">Perkiraan Selesai</span><span class="value">{{ $transaction->estimated_ready_at ? $transaction->estimated_ready_at->format('d M Y H:i') : '-' }}</span></div>
        <div class="row"><span class="label">Status</span><span class="value"><span class="status-badge">{{ $statusLabels[$transaction->status] ?? $transaction->status }}</span></span></div>

        <hr class="divider">

        <div class="footer">
            <p>Terima kasih telah menggunakan</p>
            <p><strong>LAUNDRY POS</strong></p>
        </div>
    </div>

    <div class="back-btn">
        <a href="{{ route('transactions.show', $transaction) }}">Kembali ke Transaksi</a>
    </div>
</body>
</html>
