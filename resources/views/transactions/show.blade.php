@extends('layouts.app')
@section('title', 'Detail Transaksi - ' . $transaction->transaction_number)

@php
    $statusLabels = [
        'Received' => 'Diterima',
        'Processing' => 'Sedang Diproses',
        'Ready for Pickup' => 'Siap Diambil',
        'Picked Up' => 'Sudah Diambil',
    ];
@endphp

@section('content')
<div class="card" style="max-width: 700px; margin: 0 auto;">
    <div class="flex-between" style="border-bottom: 2px solid #f1f5f9; padding-bottom: 16px; margin-bottom: 16px;">
        <div>
            <h2 style="margin-bottom:4px;">{{ $transaction->transaction_number }}</h2>
            <p class="text-muted">Dibuat pada {{ $transaction->created_at->format('d F Y, H:i') }}</p>
            <p style="margin-top:4px; font-weight:600; color:#2563eb;">
                Perkiraan Selesai: {{ $transaction->estimated_ready_at ? $transaction->estimated_ready_at->format('d F Y, H:i') : '-' }}
            </p>
        </div>
        <span class="badge" id="status-badge" style="background:#e0f2fe; color:#0369a1; font-size:14px; padding:6px 12px;">
            Status: {{ $statusLabels[$transaction->status] ?? $transaction->status }}
        </span>
    </div>

    <!-- Update Status AJAX -->
    <div id="status-ajax-wrap" style="margin-bottom:16px; display:flex; gap:8px; align-items:center;">
        <select id="status-select" style="padding:7px 12px; border:1px solid #d1d5db; border-radius:6px; font-size:13px;">
            @foreach($statusLabels as $val => $label)
                <option value="{{ $val }}" {{ $transaction->status === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button id="btn-update-status" class="btn btn-primary btn-sm">Perbarui Status</button>
        <span id="status-msg" style="font-size:13px; color:#16a34a; display:none;"></span>
    </div>

    <div style="margin-bottom: 24px;">
        <h3 style="font-size:16px; margin-bottom:12px; color:#334155;">Pelanggan</h3>
        <table>
            <tr>
                <th style="width: 140px;">Nama</th>
                <td>{{ $transaction->customer->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>No. Telepon</th>
                <td>{{ $transaction->customer->phone ?? '-' }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $transaction->customer->address ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div style="margin-bottom: 24px;">
        <h3 style="font-size:16px; margin-bottom:12px; color:#4d6688;">Detail Pesanan</h3>
        <table>
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th class="text-right">Jumlah / Berat</th>
                    <th class="text-right">Tarif</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Layanan Laundry (Kiloan)</td>
                    <td class="text-right">{{ (float) $transaction->weight > 0 ? number_format($transaction->weight, 1, ',', '.') . ' kg' : '-' }}</td>
                    <td class="text-right">{{ (float) $transaction->weight > 0 ? 'Rp ' . number_format($transaction->price_per_kg, 0, ',', '.') . ' / kg' : '-' }}</td>
                    <td class="text-right"><strong>Rp {{ number_format($transaction->laundry_cost, 0, ',', '.') }}</strong></td>
                </tr>
                @forelse($transaction->details as $detail)
                    <tr>
                        <td>{{ $detail->clothingType->name ?? 'Item Dihapus' }}</td>
                        <td class="text-right">{{ $detail->quantity }} pcs</td>
                        <td class="text-right">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-muted" style="text-align:center;">Tidak ada jenis pakaian tambahan</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right" style="padding-top:12px;">Biaya Laundry:</td>
                    <td class="text-right" style="padding-top:12px;">Rp {{ number_format($transaction->laundry_cost, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-right">Biaya Jenis Pakaian:</td>
                    <td class="text-right">Rp {{ number_format($transaction->clothing_cost, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-right" style="font-weight:700; font-size:16px; border-top:2px solid #1a1a2e; padding-top:10px;">Total Keseluruhan:</td>
                    <td class="text-right" style="font-weight:700; font-size:18px; color:#2563eb; border-top:2px solid #1a1a2e; padding-top:10px;">
                        Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="actions flex-between" style="border-top: 1px solid #e2e8f0; padding-top: 16px; flex-wrap: wrap; gap: 8px;">
        <a href="{{ route('transactions.index') }}" class="btn btn-warning">Kembali ke Transaksi</a>
        @if($transaction->payment)
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                <span class="badge" style="background: #dcfce7; color: #166534; padding: 6px 12px; font-size: 13px;">Sudah Dibayar</span>
                <a href="{{ route('transactions.receipt.pdf', $transaction) }}" class="btn btn-success btn-sm">Download PDF</a>
            </div>
        @else
            <a href="{{ route('payments.create', $transaction) }}" class="btn btn-success">Proses Pembayaran</a>
        @endif
    </div>
</div>

@if($transaction->payment)
    <div class="card" style="margin-top: 20px; max-width: 700px; margin-left: auto; margin-right: auto;">
        <h3 style="font-size:16px; margin-bottom:12px; color:#334155;">Detail Pembayaran</h3>
        <table>
            <tr>
                <th style="width: 180px;">Metode Pembayaran</th>
                <td>{{ $transaction->payment->payment_method }}</td>
            </tr>
            @if($transaction->payment->midtrans_order_id)
                <tr>
                    <th>ID Order Midtrans</th>
                    <td><code>{{ $transaction->payment->midtrans_order_id }}</code></td>
                </tr>
            @endif
            @if($transaction->payment->midtrans_transaction_id)
                <tr>
                    <th>ID Transaksi Midtrans</th>
                    <td><code>{{ $transaction->payment->midtrans_transaction_id }}</code></td>
                </tr>
            @endif
            <tr>
                <th>Jumlah Dibayar</th>
                <td>Rp {{ number_format($transaction->payment->amount_paid, 0, ',', '.') }}</td>
            </tr>
            @if((float) $transaction->payment->change > 0)
                <tr>
                    <th>Kembalian</th>
                    <td>Rp {{ number_format($transaction->payment->change, 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr>
                <th>Waktu Pembayaran</th>
                <td>{{ $transaction->payment->paid_at->format('d F Y, H:i') }}</td>
            </tr>
        </table>
    </div>
@endif

@push('scripts')
<script>
(function($){
    var statusLabels = { 'Received':'Diterima','Processing':'Sedang Diproses','Ready for Pickup':'Siap Diambil','Picked Up':'Sudah Diambil' };
    var statusColors = { 'Received':'#e0f2fe; color:#0369a1','Processing':'#fef3c7; color:#92400e','Ready for Pickup':'#dbeafe; color:#1e40af','Picked Up':'#dcfce7; color:#166534' };
    $('#btn-update-status').on('click', function(){
        var status = $('#status-select').val();
        var $btn = $(this);
        $btn.prop('disabled', true).text('Memperbarui...');
        $.ajax({
            url: '{{ route('transactions.updateStatus', $transaction) }}',
            type: 'POST',
            data: { _method: 'PATCH', status: status },
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            success: function(res){
                showToast('success', res.message);
                $('#status-badge').text('Status: ' + (statusLabels[res.data.status] || res.data.status));
                $('#status-badge').attr('style', 'background:' + (statusColors[res.data.status] || '#e0f2fe; color:#0369a1') + '; font-size:14px; padding:6px 12px; border-radius:12px; display:inline-block; font-weight:600;');
            },
            error: function(xhr){
                if(xhr.status === 422 && xhr.responseJSON.message) showToast('error', xhr.responseJSON.message);
                else handleAjaxError(xhr);
            },
            complete: function(){ $btn.prop('disabled', false).text('Perbarui Status'); }
        });
    });
})(jQuery);
</script>
@endpush
@endsection
