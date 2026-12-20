<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\HeaderUtils;

class PublicTrackingController extends Controller
{
    private const STATUS_STEPS = [
        [
            'key' => 'Received',
            'label' => 'Diterima',
            'description' => 'Cucian telah diterima dan dicatat di gerai laundry.',
        ],
        [
            'key' => 'Processing',
            'label' => 'Sedang Diproses',
            'description' => 'Cucian sedang dalam proses pencucian, pengeringan, atau penyetrikaan.',
        ],
        [
            'key' => 'Ready for Pickup',
            'label' => 'Siap Diambil',
            'description' => 'Cucian telah selesai dan siap diambil di gerai.',
        ],
        [
            'key' => 'Picked Up',
            'label' => 'Sudah Diambil',
            'description' => 'Pesanan telah diserahkan kepada pelanggan.',
        ],
    ];

    public function index(Request $request)
    {
        $code = trim((string) $request->query('code', ''));
        $transaction = null;
        $notFound = false;
        $timelineSteps = [];
        $currentStatusMeta = null;
        $maskedPhone = '-';

        if ($code !== '') {
            $transaction = $this->findTransactionByCode($code);

            if ($transaction === null) {
                $notFound = true;
            } else {
                $timelineSteps = $this->buildTimelineSteps($transaction->status);
                $currentStatusMeta = $this->resolveStatusMeta($transaction->status);
                $maskedPhone = $this->maskPhone($transaction->customer?->phone);
            }
        }

        return view('tracking.index', compact(
            'code',
            'transaction',
            'notFound',
            'timelineSteps',
            'currentStatusMeta',
            'maskedPhone',
        ));
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:100'],
        ], [
            'code.required' => 'Silakan masukkan nomor atau ID transaksi terlebih dahulu.',
            'code.max' => 'Kode transaksi terlalu panjang.',
        ]);

        return redirect()->route('tracking.index', [
            'code' => trim($validated['code']),
        ]);
    }

    public function receiptPdf(Request $request, string $transactionNumber)
    {
        $normalized = trim($transactionNumber);

        $transaction = Transaction::with(['customer', 'user', 'details.clothingType', 'payment'])
            ->whereRaw('UPPER(transaction_number) = ?', [strtoupper($normalized)])
            ->first();

        if (! $transaction) {
            abort(404, 'Transaksi tidak ditemukan.');
        }

        if (! $transaction->payment) {
            return redirect()
                ->route('tracking.index', ['code' => $transaction->transaction_number])
                ->with('error', 'Struk PDF hanya dapat diakses setelah transaksi berstatus Lunas.');
        }

        $pdfBytes = Pdf::loadView('transactions.receipt-pdf', compact('transaction'))
            ->setPaper('a4', 'portrait')
            ->output();

        $filename = $this->buildSafePdfFilename($transaction->transaction_number);
        $disposition = $request->query('mode') === 'inline'
            ? HeaderUtils::DISPOSITION_INLINE
            : HeaderUtils::DISPOSITION_ATTACHMENT;

        return response($pdfBytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => HeaderUtils::makeDisposition($disposition, $filename),
        ]);
    }

    private function findTransactionByCode(string $rawCode): ?Transaction
    {
        $code = trim($rawCode);
        if ($code === '') {
            return null;
        }

        $relations = ['customer', 'user', 'details.clothingType', 'payment'];

        // Utamakan pencarian berdasarkan Nomor Transaksi (misal TRX-20261220-001)
        $transaction = Transaction::with($relations)
            ->whereRaw('UPPER(transaction_number) = ?', [strtoupper($code)])
            ->first();

        if ($transaction !== null) {
            return $transaction;
        }

        // Fallback pencarian berdasarkan ID angka transaksi (mendukung format "12" atau "#12")
        $numericCandidate = ltrim($code, '#');
        if ($numericCandidate !== '' && preg_match('/^\d+$/', $numericCandidate) === 1) {
            $id = (int) $numericCandidate;
            if ($id > 0) {
                return Transaction::with($relations)->find($id);
            }
        }

        return null;
    }

    private function buildTimelineSteps(string $currentStatus): array
    {
        $orderMap = array_flip(array_column(self::STATUS_STEPS, 'key'));
        $currentIndex = $orderMap[$currentStatus] ?? -1;

        $steps = [];
        foreach (self::STATUS_STEPS as $index => $step) {
            if ($currentIndex >= 0 && $index < $currentIndex) {
                $state = 'completed';
            } elseif ($currentIndex >= 0 && $index === $currentIndex) {
                $state = 'current';
            } else {
                $state = 'pending';
            }

            $steps[] = [
                'number' => $index + 1,
                'key' => $step['key'],
                'label' => $step['label'],
                'description' => $step['description'],
                'state' => $state,
            ];
        }

        return $steps;
    }

    private function resolveStatusMeta(string $status): array
    {
        $map = [
            'Received' => [
                'label' => 'Diterima',
                'bg' => '#e0f2fe',
                'color' => '#0369a1',
                'border' => '#bae6fd',
                'progress_percent' => 25,
            ],
            'Processing' => [
                'label' => 'Sedang Diproses',
                'bg' => '#fef3c7',
                'color' => '#92400e',
                'border' => '#fde68a',
                'progress_percent' => 50,
            ],
            'Ready for Pickup' => [
                'label' => 'Siap Diambil',
                'bg' => '#dbeafe',
                'color' => '#1e40af',
                'border' => '#bfdbfe',
                'progress_percent' => 75,
            ],
            'Picked Up' => [
                'label' => 'Sudah Diambil',
                'bg' => '#dcfce7',
                'color' => '#166534',
                'border' => '#bbf7d0',
                'progress_percent' => 100,
            ],
        ];

        return $map[$status] ?? [
            'label' => $status,
            'bg' => '#f1f5f9',
            'color' => '#334155',
            'border' => '#cbd5e1',
            'progress_percent' => 0,
        ];
    }

    private function maskPhone(?string $phone): string
    {
        $phone = trim((string) ($phone ?? ''));
        if ($phone === '') {
            return '-';
        }

        $length = strlen($phone);
        if ($length <= 4) {
            return str_repeat('*', $length);
        }

        $visibleStart = min(4, max(2, (int) floor($length / 3)));
        $visibleEnd = min(3, max(2, (int) floor($length / 4)));
        $maskedLength = max(2, $length - $visibleStart - $visibleEnd);

        return substr($phone, 0, $visibleStart)
            . str_repeat('•', $maskedLength)
            . substr($phone, -$visibleEnd);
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
