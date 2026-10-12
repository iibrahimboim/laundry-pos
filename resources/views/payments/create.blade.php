@extends('layouts.app')
@section('title', 'Proses Pembayaran - ' . $transaction->transaction_number)

@section('content')
<div class="card" style="max-width: 700px; margin: 0 auto;">
    <h2>Proses Pembayaran</h2>
    <p class="text-muted" style="margin-bottom: 16px;">Nomor Transaksi: {{ $transaction->transaction_number }}</p>

    <div style="background: #f0f4f8; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
        <table style="width: 100%; border: none;">
            <tr style="border: none;">
                <td style="border: none; padding: 6px 0; font-weight: 600;">Pelanggan:</td>
                <td style="border: none; padding: 6px 0; text-align: right;">{{ $transaction->customer->name }}</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none; padding: 6px 0;">Berat:</td>
                <td style="border: none; padding: 6px 0; text-align: right;">{{ number_format($transaction->weight, 1) }} kg</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none; padding: 6px 0;">Biaya Laundry:</td>
                <td style="border: none; padding: 6px 0; text-align: right;">Rp {{ number_format($transaction->laundry_cost, 0, ',', '.') }}</td>
            </tr>
            @if($transaction->clothing_cost > 0)
            <tr style="border: none;">
                <td style="border: none; padding: 6px 0;">Biaya Jenis Pakaian:</td>
                <td style="border: none; padding: 6px 0; text-align: right;">Rp {{ number_format($transaction->clothing_cost, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr style="border: none; border-top: 2px solid #1a1a2e; padding-top: 8px;">
                <td style="border: none; padding: 8px 0; font-weight: 700; font-size: 16px;">Total Keseluruhan:</td>
                <td style="border: none; padding: 8px 0; text-align: right; font-weight: 700; font-size: 18px; color: #2563eb;">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <form method="POST" action="{{ route('payments.store', $transaction) }}">
        @csrf

        <div class="form-group">
            <label for="amount_paid">Jumlah Dibayar (Rp) <span style="color:#dc2626">*</span></label>
            <input type="number" id="amount_paid" name="amount_paid" value="{{ old('amount_paid') }}" min="{{ $transaction->grand_total }}" step="100" placeholder="contoh: {{ $transaction->grand_total }}">
            @error('amount_paid') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Metode Pembayaran <span style="color:#dc2626">*</span></label>
            <div style="display: flex; gap: 16px; margin-top: 8px;">
                <label style="display: flex; align-items: center; font-weight: 400; margin-bottom: 0;">
                    <input type="radio" name="payment_method" value="Cash" {{ old('payment_method') == 'Cash' ? 'checked' : '' }} style="margin-right: 6px; width: auto; padding: 0;">
                    Tunai
                </label>
                <label style="display: flex; align-items: center; font-weight: 400; margin-bottom: 0;">
                    <input type="radio" name="payment_method" value="QRIS" {{ old('payment_method') == 'QRIS' ? 'checked' : '' }} style="margin-right: 6px; width: auto; padding: 0;">
                    QRIS
                </label>
            </div>
            @error('payment_method') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div style="display: flex; gap: 8px; margin-top: 24px;">
            <button type="submit" class="btn btn-primary">Proses Pembayaran</button>
            <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-warning">Batal</a>
        </div>
    </form>
</div>
@endsection
