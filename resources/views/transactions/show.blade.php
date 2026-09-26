@extends('layouts.app')
@section('title', 'Transaction Detail - ' . $transaction->transaction_number)

@section('content')
<div class="card" style="max-width: 700px; margin: 0 auto;">
    <div class="flex-between" style="border-bottom: 2px solid #f1f5f9; padding-bottom: 16px; margin-bottom: 16px;">
        <div>
            <h2 style="margin-bottom:4px;">{{ $transaction->transaction_number }}</h2>
            <p class="text-muted">Created on {{ $transaction->created_at->format('d F Y, H:i') }}</p>
            <p style="margin-top:4px; font-weight:600; color:#2563eb;">
                Estimated Ready: {{ $transaction->estimated_ready_at ? $transaction->estimated_ready_at->format('d F Y, H:i') : '-' }}
            </p>
        </div>
        <span class="badge" style="background:#e0f2fe; color:#0369a1; font-size:14px; padding:6px 12px;">
            Status: {{ $transaction->status }}
        </span>
    </div>

    <div style="margin-bottom: 24px;">
        <h3 style="font-size:16px; margin-bottom:12px; color:#334155;">Customer</h3>
        <table>
            <tr>
                <th style="width: 140px;">Name</th>
                <td>{{ $transaction->customer->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Phone</th>
                <td>{{ $transaction->customer->phone ?? '-' }}</td>
            </tr>
            <tr>
                <th>Address</th>
                <td>{{ $transaction->customer->address ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div style="margin-bottom: 24px;">
        <h3 style="font-size:16px; margin-bottom:12px; color:#4d6688;">Order Details</h3>
        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Qty / Weight</th>
                    <th class="text-right">Rate</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Laundry Service (Weight-Based)</td>
                    <td class="text-right">{{ number_format($transaction->weight, 1) }} kg</td>
                    <td class="text-right">Rp {{ number_format($transaction->price_per_kg, 0, ',', '.') }} / kg</td>
                    <td class="text-right"><strong>Rp {{ number_format($transaction->laundry_cost, 0, ',', '.') }}</strong></td>
                </tr>
                @forelse($transaction->details as $detail)
                    <tr>
                        <td>{{ $detail->clothingType->name ?? 'Deleted Item' }}</td>
                        <td class="text-right">{{ $detail->quantity }} pcs</td>
                        <td class="text-right">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-muted" style="text-align:center;">No clothing items</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right" style="padding-top:12px;">Laundry Cost:</td>
                    <td class="text-right" style="padding-top:12px;">Rp {{ number_format($transaction->laundry_cost, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-right">Clothing Cost:</td>
                    <td class="text-right">Rp {{ number_format($transaction->clothing_cost, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-right" style="font-weight:700; font-size:16px; border-top:2px solid #1a1a2e; padding-top:10px;">Grand Total:</td>
                    <td class="text-right" style="font-weight:700; font-size:18px; color:#2563eb; border-top:2px solid #1a1a2e; padding-top:10px;">
                        Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="actions flex-between" style="border-top: 1px solid #e2e8f0; padding-top: 16px;">
        <a href="{{ route('transactions.index') }}" class="btn btn-warning">Back to Transactions</a>
        @if($transaction->payment()->exists())
            <span class="badge" style="background: #dcfce7; color: #166534; padding: 6px 12px; font-size: 13px;">Paid</span>
        @else
            <a href="{{ route('payments.create', $transaction) }}" class="btn btn-success">Process Payment</a>
        @endif
    </div>
</div>

@if($transaction->payment()->exists())
    <div class="card" style="margin-top: 20px; max-width: 700px; margin-left: auto; margin-right: auto;">
        <h3 style="font-size:16px; margin-bottom:12px; color:#334155;">Payment Details</h3>
        <table>
            <tr>
                <th style="width: 140px;">Amount Paid</th>
                <td>Rp {{ number_format($transaction->payment->amount_paid, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Change</th>
                <td>Rp {{ number_format($transaction->payment->change, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Payment Method</th>
                <td>{{ $transaction->payment->payment_method }}</td>
            </tr>
            <tr>
                <th>Paid At</th>
                <td>{{ $transaction->payment->paid_at->format('d F Y, H:i') }}</td>
            </tr>
        </table>
    </div>
@endif
@endsection
