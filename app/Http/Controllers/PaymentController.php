<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Transaction;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\MidtransService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class PaymentController extends Controller
{
    public function __construct(
        private ActivityLogger $activityLogger,
        private MidtransService $midtrans,
    ) {
    }

    public function create(Transaction $transaction)
    {
        if ($transaction->payment()->exists()) {
            return redirect()->route('transactions.show', $transaction)
                ->with('info', 'Transaksi ini sudah dibayar.');
        }

        $transaction->load('customer', 'details.clothingType');

        return view('payments.create', [
            'transaction' => $transaction,
            'snapJsUrl' => $this->midtrans->snapJsUrl(),
            'clientKey' => $this->midtrans->clientKey(),
            'isProduction' => $this->midtrans->isProduction(),
        ]);
    }

    public function snap(Request $request, Transaction $transaction)
    {
        if ($transaction->payment()->exists()) {
            return response()->json([
                'success' => true,
                'already_paid' => true,
                'message' => 'Transaksi ini sudah dibayar.',
                'redirect_url' => route('transactions.show', $transaction),
            ]);
        }

        $transaction->load('customer', 'details.clothingType');

        if (! $request->boolean('force_new') && filled($transaction->midtrans_order_id) && filled($transaction->midtrans_snap_token)) {
            try {
                $statusPayload = $this->midtrans->getTransactionStatus($transaction->midtrans_order_id);

                if ($this->midtrans->isPaidStatus($statusPayload)) {
                    $this->finalizeMidtransPayment($transaction, $statusPayload, Auth::user());

                    return response()->json([
                        'success' => true,
                        'already_paid' => true,
                        'message' => 'Pembayaran Midtrans sudah lunas dan berhasil dikonfirmasi.',
                        'redirect_url' => route('transactions.show', $transaction),
                    ]);
                }

                if (! $this->midtrans->isExpiredOrCancelledStatus($statusPayload)) {
                    return response()->json([
                        'success' => true,
                        'already_paid' => false,
                        'order_id' => $transaction->midtrans_order_id,
                        'snap_token' => $transaction->midtrans_snap_token,
                    ]);
                }
            } catch (Throwable) {
                // Pending orders that have not yet chosen a payment channel on Snap return 404 from /status; reuse token cleanly.
                return response()->json([
                    'success' => true,
                    'already_paid' => false,
                    'order_id' => $transaction->midtrans_order_id,
                    'snap_token' => $transaction->midtrans_snap_token,
                ]);
            }
        }

        $orderId = $this->generateOrderId($transaction);

        try {
            $snap = $this->midtrans->createSnapTransaction($transaction, $orderId);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        $transaction->update([
            'midtrans_order_id' => $orderId,
            'midtrans_snap_token' => $snap['token'],
        ]);

        return response()->json([
            'success' => true,
            'already_paid' => false,
            'order_id' => $orderId,
            'snap_token' => $snap['token'],
            'redirect_url' => $snap['redirect_url'],
        ]);
    }

    public function verify(Request $request, Transaction $transaction)
    {
        if ($transaction->payment()->exists()) {
            return response()->json([
                'success' => true,
                'paid' => true,
                'message' => 'Transaksi ini sudah dibayar.',
                'redirect_url' => route('transactions.show', $transaction),
            ]);
        }

        $orderId = (string) ($request->input('order_id') ?: $transaction->midtrans_order_id);
        if ($orderId === '' || $orderId !== $transaction->midtrans_order_id) {
            return response()->json([
                'success' => false,
                'paid' => false,
                'message' => 'Order Midtrans belum dibuat atau tidak cocok dengan transaksi ini.',
            ], 422);
        }

        try {
            $statusPayload = $this->midtrans->getTransactionStatus($orderId);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'paid' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        $midtransGross = (int) round((float) ($statusPayload['gross_amount'] ?? 0));
        $expectedGross = (int) round((float) $transaction->grand_total);
        if ($midtransGross !== $expectedGross) {
            return response()->json([
                'success' => false,
                'paid' => false,
                'message' => 'Nominal pembayaran Midtrans tidak sesuai dengan total transaksi.',
            ], 422);
        }

        if ($this->midtrans->isPaidStatus($statusPayload)) {
            $this->finalizeMidtransPayment($transaction, $statusPayload, Auth::user());

            session()->flash('success', 'Pembayaran via Midtrans berhasil dikonfirmasi!');

            return response()->json([
                'success' => true,
                'paid' => true,
                'message' => 'Pembayaran via Midtrans berhasil dikonfirmasi!',
                'redirect_url' => route('transactions.show', $transaction),
            ]);
        }

        $txStatus = (string) ($statusPayload['transaction_status'] ?? 'pending');

        if ($this->midtrans->isExpiredOrCancelledStatus($statusPayload)) {
            $transaction->update([
                'midtrans_snap_token' => null,
            ]);

            return response()->json([
                'success' => false,
                'paid' => false,
                'status' => $txStatus,
                'message' => "Pembayaran Midtrans berstatus '{$txStatus}'. Silakan buat sesi pembayaran baru.",
            ]);
        }

        return response()->json([
            'success' => true,
            'paid' => false,
            'status' => $txStatus,
            'message' => "Pembayaran masih menunggu penyelesaian di Midtrans (status: {$txStatus}).",
        ]);
    }

    public function notification(Request $request)
    {
        $payload = $request->all();

        if (! $this->midtrans->verifyNotificationSignature($payload)) {
            return response()->json([
                'success' => false,
                'message' => 'Signature Midtrans tidak valid.',
            ], 403);
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $transaction = Transaction::with('user')->where('midtrans_order_id', $orderId)->first();

        if (! $transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        $midtransGross = (int) round((float) ($payload['gross_amount'] ?? 0));
        $expectedGross = (int) round((float) $transaction->grand_total);
        if ($midtransGross !== $expectedGross) {
            return response()->json([
                'success' => false,
                'message' => 'Nominal pembayaran tidak sesuai.',
            ], 422);
        }

        if ($this->midtrans->isPaidStatus($payload)) {
            $this->finalizeMidtransPayment($transaction, $payload, $transaction->user);
        } elseif ($this->midtrans->isExpiredOrCancelledStatus($payload)) {
            $transaction->update(['midtrans_snap_token' => null]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Notifikasi Midtrans berhasil diproses.',
        ]);
    }

    private function finalizeMidtransPayment(Transaction $transaction, array $payload, ?User $actor): Payment
    {
        return DB::transaction(function () use ($transaction, $payload, $actor) {
            $lockedTransaction = Transaction::whereKey($transaction->id)
                ->lockForUpdate()
                ->firstOrFail();

            $existing = $lockedTransaction->payment()->first();
            if ($existing) {
                return $existing;
            }

            $paymentType = (string) ($payload['payment_type'] ?? '');
            $amountPaid = (float) ($payload['gross_amount'] ?? $lockedTransaction->grand_total);
            $paidAtRaw = $payload['settlement_time'] ?? ($payload['transaction_time'] ?? null);
            $paidAt = filled($paidAtRaw) ? Carbon::parse($paidAtRaw) : now();
            $methodLabel = $this->midtrans->formatPaymentMethodLabel($paymentType);

            $payment = Payment::create([
                'transaction_id' => $lockedTransaction->id,
                'midtrans_order_id' => (string) ($payload['order_id'] ?? $lockedTransaction->midtrans_order_id),
                'midtrans_transaction_id' => $payload['transaction_id'] ?? null,
                'amount_paid' => $amountPaid,
                'change' => 0,
                'payment_method' => $methodLabel,
                'midtrans_payment_type' => $paymentType !== '' ? $paymentType : null,
                'paid_at' => $paidAt,
            ])->fresh();

            $logValues = [
                'transaction_id' => $payment->transaction_id,
                'midtrans_order_id' => $payment->midtrans_order_id,
                'midtrans_transaction_id' => $payment->midtrans_transaction_id,
                'amount_paid' => $payment->amount_paid,
                'change' => $payment->change,
                'payment_method' => $payment->payment_method,
                'midtrans_payment_type' => $payment->midtrans_payment_type,
                'paid_at' => $payment->paid_at,
            ];

            $description = "Pembayaran Midtrans transaksi {$lockedTransaction->transaction_number} berhasil dicatat.";

            if ($actor !== null) {
                $this->activityLogger->log(
                    activity: 'payment.created',
                    description: $description,
                    subject: $payment,
                    newValues: $logValues,
                    actor: $actor,
                );
            } else {
                $this->activityLogger->logSystem(
                    activity: 'payment.created',
                    description: $description,
                    subject: $payment,
                    newValues: $logValues,
                );
            }

            return $payment;
        });
    }

    private function generateOrderId(Transaction $transaction): string
    {
        $prefix = Str::limit($transaction->transaction_number, 38, '');

        return $prefix . '-' . strtoupper(Str::random(6));
    }
}
