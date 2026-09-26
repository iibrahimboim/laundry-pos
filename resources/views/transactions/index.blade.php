@extends('layouts.app')
@section('title', 'Transactions')

@section('content')
    <div class="card">
        <div class="flex-between">
            <h2>Laundry Transactions</h2>
            <a href="{{ route('transactions.create') }}" class="btn btn-primary">+ New Transaction</a>
        </div>

        @if ($transactions->count())
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Transaction No</th>
                        <th>Customer</th>
                        <th>Weight</th>
                        <th>Grand Total</th>
                        <th>Estimated Ready</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $i => $trx)
                        <tr>
                            <td>{{ $transactions->firstItem() + $i }}</td>
                            <td><strong>{{ $trx->transaction_number }}</strong></td>
                            <td>{{ $trx->customer->name ?? '-' }}</td>
                            <td>{{ number_format($trx->weight, 1) }} kg</td>
                            <td><strong>Rp
                                    {{ number_format($trx->grand_total ?? $trx->laundry_cost, 0, ',', '.') }}</strong></td>
                            <td>{{ $trx->estimated_ready_at ? $trx->estimated_ready_at->format('d M Y H:i') : '-' }}</td>
                            <td><span class="badge" style="background:#e0f2fe; color:#0369a1;">{{ $trx->status }}</span>
                            </td>
                            <td>
                                @if ($trx->payment()->exists())
                                    <span class="badge" style="background:#dcfce7; color:#166534;">Paid</span>
                                @else
                                    <a href="{{ route('payments.create', $trx) }}" class="btn btn-success btn-sm">Pay</a>
                                @endif
                            </td>
                            <td>{{ $trx->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <a href="{{ route('transactions.show', $trx) }}" class="btn btn-success btn-sm">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top:16px; display:flex; justify-content:center; gap:6px;">
                @if ($transactions->onFirstPage())
                    <span class="btn btn-sm" style="background:#e5e7eb; color:#9ca3af;">« Previous</span>
                @else
                    <a href="{{ $transactions->previousPageUrl() }}" class="btn btn-sm btn-primary">« Previous</a>
                @endif

                @for ($page = 1; $page <= $transactions->lastPage(); $page++)
                    @if ($page == $transactions->currentPage())
                        <span class="btn btn-sm btn-primary">{{ $page }}</span>
                    @else
                        <a href="{{ $transactions->url($page) }}" class="btn btn-sm"
                            style="background:#f3f4f6; color:#374151;">{{ $page }}</a>
                    @endif
                @endfor

                @if ($transactions->hasMorePages())
                    <a href="{{ $transactions->nextPageUrl() }}" class="btn btn-sm btn-primary">Next »</a>
                @else
                    <span class="btn btn-sm" style="background:#e5e7eb; color:#9ca3af;">Next »</span>
                @endif
            </div>
        @else
            <div class="empty-state">
                <p>No laundry transactions yet. Click "+ New Transaction" to create one.</p>
            </div>
        @endif
    </div>
@endsection
