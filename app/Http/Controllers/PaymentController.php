<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function create(Transaction $transaction)
    {
        if ($transaction->payment()->exists()) {
            return redirect()->route('transactions.show', $transaction)
                ->with('info', 'This transaction has already been paid.');
        }

        $transaction->load('customer', 'details.clothingType');
        return view('payments.create', compact('transaction'));
    }

    public function store(Request $request, Transaction $transaction)
    {
        if ($transaction->payment()->exists()) {
            return redirect()->route('transactions.show', $transaction)
                ->with('error', 'This transaction has already been paid.');
        }

        $validated = $request->validate([
            'amount_paid' => ['required', 'numeric', 'min:' . $transaction->grand_total],
            'payment_method' => ['required', 'in:Cash,QRIS'],
        ], [
            'amount_paid.required' => 'Amount paid is required.',
            'amount_paid.numeric' => 'Amount paid must be a valid number.',
            'amount_paid.min' => 'Amount paid must be at least Rp ' . number_format($transaction->grand_total, 0, ',', '.'),
            'payment_method.required' => 'Payment method is required.',
            'payment_method.in' => 'Payment method must be Cash or QRIS.',
        ]);

        $amountPaid = (float) $validated['amount_paid'];
        $grandTotal = (float) $transaction->grand_total;
        $change = $amountPaid - $grandTotal;

        $payment = DB::transaction(function () use ($transaction, $amountPaid, $change, $validated) {
            return Payment::create([
                'transaction_id' => $transaction->id,
                'amount_paid' => $amountPaid,
                'change' => $change,
                'payment_method' => $validated['payment_method'],
                'paid_at' => now(),
            ]);
        });

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Payment processed successfully! Change: Rp ' . number_format($change, 0, ',', '.'));
    }
}
