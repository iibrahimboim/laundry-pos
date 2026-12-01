<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function clientKey(): string
    {
        return (string) config('services.midtrans.client_key', '');
    }

    public function serverKey(): string
    {
        return (string) config('services.midtrans.server_key', '');
    }

    public function snapJsUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function snapApiUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function coreApiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /**
     * Create a Midtrans Snap token and redirect URL for a transaction.
     */
    public function createSnapTransaction(Transaction $transaction, string $orderId): array
    {
        $serverKey = $this->serverKey();
        if ($serverKey === '') {
            throw new RuntimeException('Konfigurasi MIDTRANS_SERVER_KEY belum diatur.');
        }

        $grossAmount = (int) round((float) $transaction->grand_total);
        if ($grossAmount <= 0) {
            throw new RuntimeException('Total transaksi harus lebih dari Rp 0 untuk diproses via Midtrans.');
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => Str::limit($transaction->customer?->name ?? 'Pelanggan', 50, ''),
                'phone' => (string) ($transaction->customer?->phone ?? ''),
            ],
        ];

        $items = $this->buildItemDetails($transaction, $grossAmount);
        if ($items !== null) {
            $payload['item_details'] = $items;
        }

        $response = $this->client($serverKey)->post($this->snapApiUrl(), $payload);

        if ($response->failed()) {
            $body = $response->json();
            $errorMsg = is_array($body['error_messages'] ?? null)
                ? implode(', ', $body['error_messages'])
                : ($body['status_message'] ?? $response->body());
            throw new RuntimeException('Gagal membuat transaksi Midtrans Snap: ' . $errorMsg);
        }

        $data = $response->json();
        if (! is_array($data) || empty($data['token'])) {
            throw new RuntimeException('Respons Midtrans Snap tidak berisi token pembayaran.');
        }

        return [
            'token' => (string) $data['token'],
            'redirect_url' => (string) ($data['redirect_url'] ?? ''),
        ];
    }

    /**
     * Fetch the latest transaction status from Midtrans Core API.
     */
    public function getTransactionStatus(string $orderId): array
    {
        $serverKey = $this->serverKey();
        if ($serverKey === '') {
            throw new RuntimeException('Konfigurasi MIDTRANS_SERVER_KEY belum diatur.');
        }

        $url = $this->coreApiBaseUrl() . '/' . rawurlencode($orderId) . '/status';
        $response = $this->client($serverKey)->get($url);

        if ($response->failed()) {
            $body = $response->json();
            $message = is_array($body) ? ($body['status_message'] ?? $response->body()) : $response->body();
            throw new RuntimeException('Gagal memeriksa status Midtrans: ' . $message);
        }

        $data = $response->json();
        if (! is_array($data)) {
            throw new RuntimeException('Format respons status Midtrans tidak valid.');
        }

        return $data;
    }

    /**
     * Determine if Midtrans status payload represents a settled/captured payment.
     */
    public function isPaidStatus(array $payload): bool
    {
        $status = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');

        if ($status === 'settlement') {
            return true;
        }

        if ($status === 'capture') {
            return $fraudStatus === '' || $fraudStatus === 'accept';
        }

        return false;
    }

    /**
     * Determine if Midtrans status payload represents a terminal non-paid state requiring a new order ID.
     */
    public function isExpiredOrCancelledStatus(array $payload): bool
    {
        $status = (string) ($payload['transaction_status'] ?? '');

        return in_array($status, ['deny', 'cancel', 'expire', 'failure'], true);
    }

    /**
     * Verify SHA-512 webhook signature key from Midtrans notification payload.
     */
    public function verifyNotificationSignature(array $payload): bool
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $keys = array_filter([
            $this->serverKey(),
            (string) config('services.midtrans.signature_secret_key', ''),
        ], fn (string $k) => $k !== '');

        foreach ($keys as $key) {
            $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $key);
            if (hash_equals($expected, $signatureKey)) {
                return true;
            }
        }

        return false;
    }

    public function formatPaymentMethodLabel(?string $paymentType): string
    {
        if ($paymentType === null || $paymentType === '') {
            return 'Midtrans';
        }

        $map = [
            'qris' => 'QRIS',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'bank_transfer' => 'Transfer Bank / VA',
            'echannel' => 'Mandiri Bill',
            'permata' => 'Permata VA',
            'credit_card' => 'Kartu Kredit',
            'cstore' => 'Gerai Retail',
            'akulaku' => 'Akulaku',
            'kredivo' => 'Kredivo',
            'dana' => 'DANA',
            'ovo' => 'OVO',
        ];

        $label = $map[$paymentType] ?? Str::headline($paymentType);

        return 'Midtrans (' . $label . ')';
    }

    private function client(string $serverKey): PendingRequest
    {
        return Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->asJson()
            ->timeout(20);
    }

    private function buildItemDetails(Transaction $transaction, int $expectedGrossAmount): ?array
    {
        $items = [];
        $sum = 0;

        $laundryCost = (int) round((float) $transaction->laundry_cost);
        if ((float) $transaction->weight > 0 && $laundryCost > 0) {
            $weightText = number_format((float) $transaction->weight, 1, ',', '.');
            $items[] = [
                'id' => 'LAUNDRY-KILOAN',
                'price' => $laundryCost,
                'quantity' => 1,
                'name' => Str::limit("Laundry Kiloan ({$weightText} kg)", 50, ''),
            ];
            $sum += $laundryCost;
        }

        foreach ($transaction->details as $detail) {
            $price = (int) round((float) $detail->price);
            $qty = (int) $detail->quantity;
            if ($price <= 0 || $qty <= 0) {
                continue;
            }

            $items[] = [
                'id' => 'ITEM-' . $detail->clothing_type_id,
                'price' => $price,
                'quantity' => $qty,
                'name' => Str::limit($detail->clothingType?->name ?? 'Pakaian Tambahan', 50, ''),
            ];
            $sum += ($price * $qty);
        }

        if ($items === [] || $sum !== $expectedGrossAmount) {
            return null;
        }

        return $items;
    }
}
