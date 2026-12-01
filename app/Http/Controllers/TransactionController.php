<?php

namespace App\Http\Controllers;

use App\Models\ClothingType;
use App\Models\Customer;
use App\Models\Transaction;
use App\Services\ActivityLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Yajra\DataTables\Facades\DataTables;

class TransactionController extends Controller
{
    public function __construct(private ActivityLogger $activityLogger)
    {
    }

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

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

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
                return (float) $trx->weight > 0
                    ? number_format($trx->weight, 1, ',', '.') . ' kg'
                    : '-';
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
                if (!$trx->payment) {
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
        if ($request->input('action') === 'add_item') {
            $itemCount = max((int) $request->input('item_count', 1), 1);

            return redirect()
                ->route('transactions.create', [
                    'item_count' => $itemCount + 1
                ])
                ->withInput();
        }

        $validated = $request->validate([
            'customer_id' => [
                'required',
                function ($attribute, $value, $fail) {
                    $exists = Customer::where('id', $value)->exists();
                    if (! $exists) {
                        $fail('Pelanggan yang dipilih tidak valid.');
                    }
                },
            ],
            'weight' => 'nullable|numeric|min:3',
            'estimated_ready_at' => [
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
            'items.*.clothing_type_id' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    if (empty($value)) {
                        return;
                    }
                    $exists = ClothingType::where('id', $value)->exists();
                    if (! $exists) {
                        $fail('Jenis pakaian yang dipilih tidak valid.');
                    }
                },
            ],
            'items.*.quantity' => 'nullable|integer|min:1',
        ], [
            'customer_id.required' => 'Pilih pelanggan terlebih dahulu.',
            'weight.numeric' => 'Berat laundry harus berupa angka yang valid.',
            'weight.min' => 'Berat laundry minimal 3 kg jika diisi.',
            'estimated_ready_at.required' => 'Perkiraan waktu selesai wajib diisi.',
            'estimated_ready_at.date' => 'Perkiraan waktu selesai harus berupa tanggal dan waktu yang valid.',
            'items.*.quantity.integer' => 'Jumlah pakaian harus berupa bilangan bulat.',
            'items.*.quantity.min' => 'Jumlah pakaian minimal 1.',
        ]);

        $items = collect($validated['items'] ?? [])
            ->filter(fn ($item) => !empty($item['clothing_type_id']) && !empty($item['quantity']))
            ->values();

        $hasWeight = isset($validated['weight']) && $validated['weight'] !== '';
        if (! $hasWeight && $items->isEmpty()) {
            return back()
                ->withErrors(['weight' => 'Isi berat laundry (minimal 3 kg) atau pilih minimal satu jenis pakaian tambahan.'])
                ->withInput();
        }

        $transaction = DB::transaction(function () use ($validated, $items, $hasWeight) {
            $pricePerKg = 5000;
            $weight = $hasWeight ? (float) $validated['weight'] : 0.0;
            $laundryCost = $weight * $pricePerKg;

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

            $transaction = Transaction::create([
                'transaction_number' => $trxNumber,
                'customer_id'        => $validated['customer_id'],
                'user_id'            => Auth::id(),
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

            $savedTransaction = $transaction->fresh();

            $this->activityLogger->log(
                activity: 'transaction.created',
                description: "Transaksi {$savedTransaction->transaction_number} berhasil dibuat.",
                subject: $savedTransaction,
                newValues: [
                    'transaction_number' => $savedTransaction->transaction_number,
                    'customer_id' => $savedTransaction->customer_id,
                    'user_id' => $savedTransaction->user_id,
                    'weight' => $savedTransaction->weight,
                    'price_per_kg' => $savedTransaction->price_per_kg,
                    'laundry_cost' => $savedTransaction->laundry_cost,
                    'clothing_cost' => $savedTransaction->clothing_cost,
                    'grand_total' => $savedTransaction->grand_total,
                    'status' => $savedTransaction->status,
                    'estimated_ready_at' => $savedTransaction->estimated_ready_at,
                ],
            );

            return $savedTransaction;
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

        $previousStatus = $transaction->status;
        $newStatus = $validated['status'];

        if ($previousStatus !== $newStatus) {
            $statusLabels = [
                'Received' => 'Diterima',
                'Processing' => 'Sedang Diproses',
                'Ready for Pickup' => 'Siap Diambil',
                'Picked Up' => 'Sudah Diambil',
            ];

            $oldLabel = $statusLabels[$previousStatus] ?? $previousStatus;
            $newLabel = $statusLabels[$newStatus] ?? $newStatus;

            DB::transaction(function () use ($transaction, $previousStatus, $newStatus, $oldLabel, $newLabel) {
                $transaction->update(['status' => $newStatus]);

                $this->activityLogger->log(
                    activity: 'transaction.status_changed',
                    description: "Status transaksi {$transaction->transaction_number} diubah dari {$oldLabel} menjadi {$newLabel}.",
                    subject: $transaction,
                    oldValues: ['status' => $previousStatus],
                    newValues: ['status' => $newStatus],
                );
            });
        }

        return response()->json(['success' => true, 'message' => 'Status transaksi berhasil diperbarui.', 'data' => $transaction->fresh()]);
    }

    public function receiptPdf(Transaction $transaction)
    {
        $transaction->load(['customer', 'user', 'details.clothingType', 'payment']);

        if (!$transaction->payment) {
            return redirect()->route('payments.create', $transaction)
                ->with('error', 'Transaksi belum dibayar. Silakan lakukan pembayaran terlebih dahulu.');
        }

        $pdfBytes = Pdf::loadView('transactions.receipt-pdf', compact('transaction'))
            ->setPaper('a4', 'portrait')
            ->output();

        $filename = $this->buildSafePdfFilename($transaction->transaction_number);

        $this->activityLogger->log(
            activity: 'transaction.receipt_pdf_downloaded',
            description: "Struk PDF transaksi {$transaction->transaction_number} berhasil diunduh.",
            subject: $transaction,
            newValues: [
                'transaction_number' => $transaction->transaction_number,
            ],
        );

        return response($pdfBytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => HeaderUtils::makeDisposition(
                HeaderUtils::DISPOSITION_ATTACHMENT,
                $filename
            ),
        ]);
    }

    private function buildSafePdfFilename(?string $transactionNumber): string
    {
        $sanitized = preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) ($transactionNumber ?? '')) ?? '';
        $sanitized = trim($sanitized, '-_');

        if ($sanitized === '') {
            $sanitized = 'transaksi';
        }

        return 'Struk-' . $sanitized . '.pdf';
    }
}
