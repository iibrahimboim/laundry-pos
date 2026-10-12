<?php

namespace App\Http\Controllers;

use App\Models\ClothingType;
use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->data($request);
        }

        return view('transactions.index');
    }

    public function data(Request $request)
    {
        $query = Transaction::with(['customer', 'payment'])
            ->select('transactions.*');

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter payment_status
        if ($request->filled('payment_status')) {
            if ($request->input('payment_status') === 'paid') {
                $query->whereHas('payment');
            } elseif ($request->input('payment_status') === 'unpaid') {
                $query->whereDoesntHave('payment');
            }
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('transaction_number', function ($trx) {
                return '<strong style="color:#1e293b; font-weight:600;">' . e($trx->transaction_number) . '</strong>';
            })
            ->addColumn('customer_name', function ($trx) {
                return e($trx->customer->name ?? '-');
            })
            ->filterColumn('customer.name', function ($query, $keyword) {
                $query->whereHas('customer', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('customer_name', function ($query, $keyword) {
                $query->whereHas('customer', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })
            ->orderColumn('customer.name', function ($query, $order) {
                $query->leftJoin('customers', 'customers.id', '=', 'transactions.customer_id')
                    ->orderBy('customers.name', $order)
                    ->select('transactions.*');
            })
            ->orderColumn('customer_name', function ($query, $order) {
                $query->leftJoin('customers', 'customers.id', '=', 'transactions.customer_id')
                    ->orderBy('customers.name', $order)
                    ->select('transactions.*');
            })
            ->editColumn('weight', function ($trx) {
                return number_format($trx->weight, 1, ',', '.') . ' kg';
            })
            ->editColumn('grand_total', function ($trx) {
                return '<strong style="color:#2563eb;">Rp ' . number_format($trx->grand_total ?? $trx->laundry_cost, 0, ',', '.') . '</strong>';
            })
            ->editColumn('estimated_ready_at', function ($trx) {
                return $trx->estimated_ready_at ? $trx->estimated_ready_at->format('d M Y H:i') : '-';
            })
            ->addColumn('status_badge', function ($trx) {
                $map = [
                    'Received' => ['label' => 'Diterima', 'bg' => '#e0f2fe', 'color' => '#0369a1'],
                    'Processing' => ['label' => 'Sedang Diproses', 'bg' => '#fef3c7', 'color' => '#92400e'],
                    'Ready for Pickup' => ['label' => 'Siap Diambil', 'bg' => '#dbeafe', 'color' => '#1e40af'],
                    'Picked Up' => ['label' => 'Sudah Diambil', 'bg' => '#dcfce7', 'color' => '#166534'],
                ];
                $cfg = $map[$trx->status] ?? ['label' => $trx->status, 'bg' => '#f1f5f9', 'color' => '#475569'];
                return '<span class="badge" style="background:' . $cfg['bg'] . '; color:' . $cfg['color'] . '; font-size:12px; font-weight:600; padding:4px 8px; border-radius:12px;">' . e($cfg['label']) . '</span>';
            })
            ->addColumn('payment_badge', function ($trx) {
                if ($trx->payment) {
                    return '<span class="badge" style="background:#dcfce7; color:#166534; font-size:12px; font-weight:600; padding:4px 8px; border-radius:12px;">Sudah Dibayar</span>';
                }
                return '<span class="badge" style="background:#fee2e2; color:#991b1b; font-size:12px; font-weight:600; padding:4px 8px; border-radius:12px;">Belum Dibayar</span>';
            })
            ->editColumn('created_at', function ($trx) {
                return $trx->created_at->format('d M Y H:i');
            })
            ->addColumn('action', function ($trx) {
                $showUrl = route('transactions.show', $trx);
                $buttons = '<div class="actions" style="display:flex; gap:6px; justify-content:center;">';
                $buttons .= '<a href="' . $showUrl . '" class="btn btn-success btn-sm" style="padding:4px 10px; font-size:12px;">Lihat</a>';
                if ($trx->payment) {
                    $receiptUrl = route('transactions.receipt', $trx);
                    $buttons .= '<a href="' . $receiptUrl . '" class="btn btn-primary btn-sm" style="padding:4px 10px; font-size:12px;">Struk</a>';
                } else {
                    $payUrl = route('payments.create', $trx);
                    $buttons .= '<a href="' . $payUrl . '" class="btn btn-warning btn-sm" style="padding:4px 10px; font-size:12px;">Bayar</a>';
                }
                $buttons .= '</div>';
                return $buttons;
            })
            ->rawColumns(['transaction_number', 'grand_total', 'status_badge', 'payment_badge', 'action'])
            ->toJson();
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
                            $fail('Perkiraan waktu selesai tidak boleh lebih awal dari waktu pembuatan transaksi.');
                        }
                    } catch (\Exception $e) {
                        $fail('Perkiraan waktu selesai bukan format tanggal yang valid.');
                    }
                },
            ],
            'items' => 'nullable|array',
            'items.*.clothing_type_id' => 'nullable|exists:clothing_types,id',
            'items.*.quantity' => 'nullable|integer|min:1',
        ], [
            'customer_id.required' => 'Pilih pelanggan terlebih dahulu.',
            'customer_id.exists' => 'Pelanggan yang dipilih tidak valid.',
            'weight.required' => 'Berat laundry wajib diisi.',
            'weight.numeric' => 'Berat laundry harus berupa angka yang valid.',
            'weight.min' => 'Berat laundry minimal 3 kg.',
            'estimated_ready_at.required' => 'Perkiraan waktu selesai wajib diisi.',
            'estimated_ready_at.date' => 'Perkiraan waktu selesai harus berupa tanggal dan waktu yang valid.',
            'items.*.quantity.integer' => 'Jumlah pakaian harus berupa bilangan bulat.',
            'items.*.quantity.min' => 'Jumlah pakaian minimal 1.',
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
            ->with('success', 'Transaksi berhasil dibuat!');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['customer', 'details.clothingType', 'payment']);

        return view('transactions.show', compact('transaction'));
    }

    public function updateStatus(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Received,Processing,Ready for Pickup,Picked Up'],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',
        ]);

        $statusOrder = ['Received' => 0, 'Processing' => 1, 'Ready for Pickup' => 2, 'Picked Up' => 3];
        $currentIdx = $statusOrder[$transaction->status] ?? -1;
        $newIdx = $statusOrder[$validated['status']];

        if ($newIdx !== $currentIdx + 1 && $newIdx !== $currentIdx) {
            if ($newIdx < $currentIdx) {
                return response()->json(['success' => false, 'message' => 'Status tidak boleh mundur ke belakang.'], 422);
            }
            if ($newIdx > $currentIdx + 1) {
                return response()->json(['success' => false, 'message' => 'Status harus diubah secara berurutan.'], 422);
            }
        }

        $transaction->update(['status' => $validated['status']]);

        return response()->json(['success' => true, 'message' => 'Status transaksi berhasil diperbarui.', 'data' => $transaction->fresh()]);
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load(['customer', 'details.clothingType', 'payment']);

        if (!$transaction->payment) {
            return redirect()->route('payments.create', $transaction)
                ->with('error', 'Transaksi belum dibayar. Silakan lakukan pembayaran terlebih dahulu.');
        }

        return view('transactions.receipt', compact('transaction'));
    }
}
