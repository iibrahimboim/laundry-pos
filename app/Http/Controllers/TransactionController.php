<?php

namespace App\Http\Controllers;

use App\Models\ClothingType;
use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('customer')
            ->latest()
            ->paginate(15);

        return view('transactions.index', compact('transactions'));
    }

    public function create(Request $request)
    {
        $customers = Customer::orderBy('name')->get();
        $clothingTypes = ClothingType::orderBy('name')->get();

        $itemCount = max((int) $request->input('item_count', 1), 1);

        return view('transactions.create', compact(
            'customers',
            'clothingTypes',
            'itemCount'
        ));
    }

    
    public function store(Request $request)
    {
                // Add another clothing item
        if ($request->input('action') === 'add_item') {
            $itemCount = max((int) $request->input('item_count', 1), 1);

            return redirect()
                ->route('transactions.create', [
                    'item_count' => $itemCount + 1
                ])
                ->withInput();
        }

        $validated = $request->validate([
            'customer_id'                 => 'required|exists:customers,id',
            'weight'                      => 'required|numeric|min:3',
            'estimated_ready_at'          => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    try {
                        $readyAt = \Carbon\Carbon::parse($value);
                        if ($readyAt->lt(now()->subMinutes(2))) {
                            $fail('The estimated ready time cannot be earlier than the transaction creation time.');
                        }
                    } catch (\Exception $e) {
                        $fail('The estimated ready time is not a valid date.');
                    }
                },
            ],
            'items' => 'nullable|array',
            'items.*.clothing_type_id' => 'nullable|exists:clothing_types,id',
            'items.*.quantity' => 'nullable|integer|min:1',
        ], [
            'customer_id.required' => 'Please select a customer.',
            'customer_id.exists' => 'Selected customer is invalid.',
            'weight.required' => 'Laundry weight is required.',
            'weight.numeric' => 'Weight must be a valid number.',
            'weight.min' => 'Minimum laundry weight is 3 kg.',
            'estimated_ready_at.required' => 'Estimated ready time is required.',
            'estimated_ready_at.date' => 'Estimated ready time must be a valid date and time.',
            'items.*.quantity.integer' => 'Quantity must be a whole number.',
            'items.*.quantity.min' => 'Quantity must be at least 1.',
        ]);

        $items = collect($validated['items'] ?? [])
            ->filter(fn ($item) => !empty($item['clothing_type_id']) && !empty($item['quantity']))
            ->values();

        $transaction = DB::transaction(function () use ($validated, $items) {
            $pricePerKg = 5000;
            $weight = (float) $validated['weight'];
            $laundryCost = $weight * $pricePerKg;

            // Generate Transaction Number (TRX-YYYYMMDD-001)
            $todayPrefix = 'TRX-' . date('Ymd') . '-';
            $latestTrx = Transaction::where('transaction_number', 'like', $todayPrefix . '%')
                ->orderBy('id', 'desc')
                ->lockForUpdate()
                ->first();

            if ($latestTrx) {
                $lastSeq = (int) substr($latestTrx->transaction_number, -3);
                $nextSeq = str_pad($lastSeq + 1, 3, '0', STR_PAD_LEFT);
            } else {
                $nextSeq = '001';
            }

            $trxNumber = $todayPrefix . $nextSeq;

            // Create transaction with placeholder totals first
            $transaction = Transaction::create([
                'transaction_number' => $trxNumber,
                'customer_id'        => $validated['customer_id'],
                'weight'             => $weight,
                'price_per_kg'       => $pricePerKg,
                'laundry_cost'       => $laundryCost,
                'clothing_cost'      => 0,
                'grand_total'        => $laundryCost,
                'status'             => 'Received',
                'estimated_ready_at' => $validated['estimated_ready_at'],
            ]);

            $clothingCost = 0;

            foreach ($items as $item) {
                $clothingType = ClothingType::findOrFail($item['clothing_type_id']);
                // SECURITY: price comes from DB, never from browser
                $price = (float) $clothingType->price;
                $quantity = (int) $item['quantity'];
                $subtotal = $price * $quantity;

                $transaction->details()->create([
                    'clothing_type_id' => $clothingType->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);

                $clothingCost += $subtotal;
            }

            $grandTotal = $laundryCost + $clothingCost;

            $transaction->update([
                'clothing_cost' => $clothingCost,
                'grand_total'   => $grandTotal,
            ]);

            return $transaction;
        });

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaction created successfully!');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['customer', 'details.clothingType']);

        return view('transactions.show', compact('transaction'));
    }
}
