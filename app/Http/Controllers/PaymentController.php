<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Transaction;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function __construct(private ActivityLogger $activityLogger)
    {
    }

    public function create(Transaction $transaction)
    {
        if ($transaction->payment()->exists()) {
            return redirect()->route('transactions.show', $transaction)
                ->with('info', 'Transaksi ini sudah dibayar.');
        }

        $transaction->load('customer', 'details.clothingType');
        return view('payments.create', compact('transaction'));
    }

    public function store(Request $request, Transaction $transaction)
    {
        if ($transaction->payment()->exists()) {
            return redirect()->route('transactions.show', $transaction)
                ->with('error', 'Transaksi ini sudah dibayar.');
        }

        $validated = $request->validate([
            'amount_paid' => ['required', 'numeric', 'min:' . $transaction->grand_total],
            'payment_method' => ['required', 'in:Cash,QRIS'],
        ], [
            'amount_paid.required' => 'Jumlah dibayar wajib diisi.',
            'amount_paid.numeric' => 'Jumlah dibayar harus berupa angka yang valid.',
            'amount_paid.min' => 'Jumlah dibayar minimal Rp ' . number_format($transaction->grand_total, 0, ',', '.') . ' (tidak boleh kurang dari total).',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran harus Tunai atau QRIS.',
        ]);

        $amountPaid = (float) $validated['amount_paid'];
        $grandTotal = (float) $transaction->grand_total;
        $change = $amountPaid - $grandTotal;

        $payment = DB::transaction(function () use ($transaction, $amountPaid, $change, $validated) {
            $payment = Payment::create([
                'transaction_id' => $transaction->id,
                'amount_paid' => $amountPaid,
                'change' => $change,
                'payment_method' => $validated['payment_method'],
                'paid_at' => now(),
            ])->fresh();

            $this->activityLogger->log(
                activity: 'payment.created',
                description: "Pembayaran transaksi {$transaction->transaction_number} berhasil dicatat.",
                subject: $payment,
                newValues: [
                    'transaction_id' => $payment->transaction_id,
                    'amount_paid' => $payment->amount_paid,
                    'change' => $payment->change,
                    'payment_method' => $payment->payment_method,
                    'paid_at' => $payment->paid_at,
                ],
            );

            return $payment;
        });

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Pembayaran berhasil diproses! Kembalian: Rp ' . number_format($change, 0, ',', '.'));
    }
}
