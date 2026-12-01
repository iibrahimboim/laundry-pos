@extends('layouts.app')
@section('title', 'Pembayaran Midtrans - ' . $transaction->transaction_number)

@section('content')
<div class="card" style="max-width: 700px; margin: 0 auto;">
    <div class="flex-between" style="margin-bottom: 12px;">
        <div>
            <h2 style="margin-bottom: 4px;">Pembayaran Midtrans</h2>
            <p class="text-muted">Nomor Transaksi: <strong>{{ $transaction->transaction_number }}</strong></p>
        </div>
        <span class="badge" style="background: {{ $isProduction ? '#dcfce7' : '#fef3c7' }}; color: {{ $isProduction ? '#166534' : '#92400e' }};">
            {{ $isProduction ? 'Midtrans Production' : 'Midtrans Sandbox' }}
        </span>
    </div>

    <div style="background: #f0f4f8; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
        <table style="width: 100%; border: none;">
            <tr style="border: none;">
                <td style="border: none; padding: 6px 0; font-weight: 600;">Pelanggan:</td>
                <td style="border: none; padding: 6px 0; text-align: right;">{{ $transaction->customer->name ?? '-' }}</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none; padding: 6px 0;">Berat Laundry:</td>
                <td style="border: none; padding: 6px 0; text-align: right;">{{ (float) $transaction->weight > 0 ? number_format($transaction->weight, 1, ',', '.') . ' kg' : '-' }}</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none; padding: 6px 0;">Biaya Laundry:</td>
                <td style="border: none; padding: 6px 0; text-align: right;">Rp {{ number_format($transaction->laundry_cost, 0, ',', '.') }}</td>
            </tr>
            @if((float) $transaction->clothing_cost > 0)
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

    <div id="midtrans-status-box" class="alert" style="display:none; background:#e0f2fe; color:#0369a1; border:1px solid #bae6fd;"></div>
    <div id="midtrans-error-box" class="alert alert-danger" style="display:none;"></div>

    @if($transaction->midtrans_order_id)
        <p class="text-muted" style="margin-bottom: 12px;">
            Order Midtrans terakhir: <code id="current-order-id">{{ $transaction->midtrans_order_id }}</code>
        </p>
    @endif

    <p class="text-muted" style="margin-bottom: 20px;">
        Pembayaran diproses melalui <strong>Midtrans Snap</strong> (mendukung QRIS, GoPay, Virtual Account Bank, Kartu Kredit, dan kanal Midtrans lainnya). Status pembayaran diverifikasi langsung ke server Midtrans.
    </p>

    <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
        <button type="button" id="btn-pay-midtrans" class="btn btn-primary">Bayar via Midtrans</button>
        <button type="button" id="btn-verify-midtrans" class="btn btn-success" style="{{ $transaction->midtrans_order_id ? '' : 'display:none;' }}">Cek Status Pembayaran</button>
        <a id="btn-midtrans-redirect" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-warning" style="display:none;">Buka Halaman Midtrans</a>
        <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-warning">Kembali</a>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
<script>
(function($) {
    var snapUrl = "{{ route('payments.snap', $transaction) }}";
    var verifyUrl = "{{ route('payments.verify', $transaction) }}";
    var activeOrderId = @json($transaction->midtrans_order_id);

    function showStatus(msg) {
        $('#midtrans-error-box').hide().text('');
        $('#midtrans-status-box').text(msg).show();
    }

    function showError(msg) {
        $('#midtrans-status-box').hide().text('');
        $('#midtrans-error-box').text(msg).show();
        showToast('error', msg);
    }

    function verifyPayment(orderId) {
        var $verifyBtn = $('#btn-verify-midtrans');
        $verifyBtn.prop('disabled', true).text('Memeriksa Status...');
        showStatus('Memverifikasi status pembayaran ke server Midtrans...');

        $.ajax({
            url: verifyUrl,
            type: 'POST',
            data: { order_id: orderId || activeOrderId },
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            success: function(res) {
                if (res && res.paid && res.redirect_url) {
                    showToast('success', res.message || 'Pembayaran berhasil!');
                    window.location.href = res.redirect_url;
                    return;
                }

                if (res && res.success) {
                    showStatus(res.message || 'Menunggu penyelesaian pembayaran di Midtrans.');
                } else {
                    showError((res && res.message) ? res.message : 'Pembayaran belum selesai atau kedaluwarsa.');
                }
            },
            error: function(xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : 'Gagal memverifikasi status pembayaran Midtrans.';
                showError(msg);
            },
            complete: function() {
                $verifyBtn.prop('disabled', false).text('Cek Status Pembayaran');
            }
        });
    }

    $('#btn-pay-midtrans').on('click', function() {
        var $payBtn = $(this);
        $payBtn.prop('disabled', true).text('Menghubungkan Midtrans...');
        $('#midtrans-error-box').hide().text('');

        $.ajax({
            url: snapUrl,
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            success: function(res) {
                if (res && res.already_paid && res.redirect_url) {
                    showToast('success', res.message || 'Transaksi sudah dibayar.');
                    window.location.href = res.redirect_url;
                    return;
                }

                if (!res || !res.snap_token) {
                    showError('Token pembayaran Midtrans tidak diterima.');
                    return;
                }

                activeOrderId = res.order_id;
                $('#btn-verify-midtrans').show();
                if (res.redirect_url) {
                    $('#btn-midtrans-redirect').attr('href', res.redirect_url).show();
                }

                if (typeof window.snap === 'undefined') {
                    showError('Script Midtrans Snap.js gagal dimuat. Gunakan tombol "Buka Halaman Midtrans" lalu klik "Cek Status Pembayaran".');
                    return;
                }

                window.snap.pay(res.snap_token, {
                    onSuccess: function() {
                        verifyPayment(activeOrderId);
                    },
                    onPending: function() {
                        showStatus('Pembayaran menunggu penyelesaian. Setelah membayar, klik "Cek Status Pembayaran".');
                        verifyPayment(activeOrderId);
                    },
                    onError: function(result) {
                        var errMsg = (result && result.status_message) ? result.status_message : 'Pembayaran Midtrans gagal diproses.';
                        showError(errMsg);
                    },
                    onClose: function() {
                        showStatus('Jendela Midtrans ditutup. Jika sudah membayar, klik "Cek Status Pembayaran".');
                    }
                });
            },
            error: function(xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : 'Gagal membuat sesi pembayaran Midtrans.';
                showError(msg);
            },
            complete: function() {
                $payBtn.prop('disabled', false).text('Bayar via Midtrans');
            }
        });
    });

    $('#btn-verify-midtrans').on('click', function() {
        verifyPayment(activeOrderId);
    });
})(jQuery);
</script>
@endpush
