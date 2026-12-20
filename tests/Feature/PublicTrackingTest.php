<?php

namespace Tests\Feature;

use App\Models\ClothingType;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicTrackingTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleTransaction(array $overrides = [], bool $paid = false): Transaction
    {
        $cashier = User::create([
            'name' => 'Kasir Budi',
            'email' => 'kasir.budi.' . uniqid() . '@example.com',
            'password' => bcrypt('password123'),
            'role' => 'cashier',
        ]);

        $customer = Customer::create([
            'name' => 'Siti Aminah',
            'phone' => '081234567890',
            'address' => 'Jl. Mawar No. 10',
        ]);

        $clothingType = ClothingType::create([
            'name' => 'Jaket Tebal',
            'price' => 15000,
        ]);

        $transaction = Transaction::create(array_merge([
            'transaction_number' => 'TRX-20261220-001',
            'customer_id' => $customer->id,
            'user_id' => $cashier->id,
            'weight' => 4.0,
            'price_per_kg' => 5000,
            'laundry_cost' => 20000,
            'clothing_cost' => 15000,
            'grand_total' => 35000,
            'status' => 'Processing',
            'estimated_ready_at' => now()->addDay(),
        ], $overrides));

        $transaction->details()->create([
            'clothing_type_id' => $clothingType->id,
            'quantity' => 1,
            'price' => 15000,
            'subtotal' => 15000,
        ]);

        if ($paid) {
            Payment::create([
                'transaction_id' => $transaction->id,
                'amount_paid' => $transaction->grand_total,
                'change' => 0,
                'payment_method' => 'Midtrans (QRIS)',
                'midtrans_order_id' => 'ORDER-' . $transaction->transaction_number,
                'paid_at' => now(),
            ]);
        }

        return $transaction->fresh(['customer', 'user', 'details.clothingType', 'payment']);
    }

    public function test_public_tracking_page_is_accessible_without_login_and_isolated_from_pos(): void
    {
        $response = $this->get('/tracking');

        $response->assertOk();
        $response->assertSee('Lacak Status Cucian Anda');
        $response->assertSee('Portal Lacak Pesanan Pelanggan');

        // Tidak boleh ada tautan ke halaman mesin kasir / admin / login
        $response->assertDontSee('/dashboard');
        $response->assertDontSee('/transactions');
        $response->assertDontSee('/customers');
        $response->assertDontSee('/clothing-types');
        $response->assertDontSee('/activity-logs');
        $response->assertDontSee('/register');
        $response->assertDontSee('/login');
    }

    public function test_empty_search_fails_validation(): void
    {
        $response = $this->from('/tracking')->post('/tracking', ['code' => '   ']);

        $response->assertRedirect('/tracking');
        $response->assertSessionHasErrors('code');
    }

    public function test_customer_can_track_by_transaction_number_case_insensitive(): void
    {
        $trx = $this->createSampleTransaction(['status' => 'Ready for Pickup'], paid: true);

        $post = $this->post('/tracking', ['code' => 'trx-20261220-001']);
        $post->assertRedirect('/tracking?code=trx-20261220-001');

        $response = $this->get('/tracking?code=trx-20261220-001');
        $response->assertOk();
        $response->assertSee($trx->transaction_number);
        $response->assertSee('ID #' . $trx->id);
        $response->assertSee('Siap Diambil');
        $response->assertSee('Siti Aminah');
        $response->assertSee('0812•••••890');
        $response->assertDontSee('081234567890');
        $response->assertDontSee('Jl. Mawar No. 10');
        $response->assertSee('Kasir Budi');
        $response->assertSee('Jaket Tebal');
        $response->assertSee('Rp 35.000');
        $response->assertSee('Lunas');
        $response->assertSee('Midtrans (QRIS)');
        $response->assertSee('Unduh Struk PDF');
    }

    public function test_customer_can_track_by_numeric_id_and_hash_id_fallback(): void
    {
        $trx = $this->createSampleTransaction(['transaction_number' => 'TRX-20261220-002']);

        $this->get('/tracking?code=' . $trx->id)
            ->assertOk()
            ->assertSee('TRX-20261220-002')
            ->assertSee('Sedang Diproses')
            ->assertSee('Belum Lunas')
            ->assertSee('Struk PDF tersedia setelah pembayaran lunas');

        $this->get('/tracking?code=' . urlencode('#' . $trx->id))
            ->assertOk()
            ->assertSee('TRX-20261220-002');
    }

    public function test_unknown_code_displays_not_found_state(): void
    {
        $response = $this->get('/tracking?code=TRX-99999999-999');

        $response->assertOk();
        $response->assertSee('Transaksi Tidak Ditemukan');
        $response->assertSee('TRX-99999999-999');
    }

    public function test_paid_transaction_allows_public_pdf_receipt_download_and_inline_view(): void
    {
        $trx = $this->createSampleTransaction(['transaction_number' => 'TRX-20261220-003'], paid: true);

        $download = $this->get('/tracking/TRX-20261220-003/receipt/pdf');
        $download->assertOk();
        $download->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('attachment', (string) $download->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-', $download->getContent());

        $inline = $this->get('/tracking/TRX-20261220-003/receipt/pdf?mode=inline');
        $inline->assertOk();
        $inline->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('inline', (string) $inline->headers->get('Content-Disposition'));
    }

    public function test_unpaid_transaction_cannot_download_public_pdf_receipt(): void
    {
        $trx = $this->createSampleTransaction(['transaction_number' => 'TRX-20261220-004'], paid: false);

        $response = $this->get('/tracking/' . $trx->transaction_number . '/receipt/pdf');
        $response->assertRedirect('/tracking?code=' . $trx->transaction_number);
        $response->assertSessionHas('error');
    }

    public function test_guest_customer_cannot_access_pos_routes_or_perform_crud(): void
    {
        $trx = $this->createSampleTransaction(['transaction_number' => 'TRX-20261220-005']);

        // Semua route mesin kasir wajib redirect ke login
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/transactions')->assertRedirect('/login');
        $this->get('/transactions/' . $trx->id)->assertRedirect('/login');
        $this->post('/transactions', [])->assertRedirect('/login');
        $this->patch('/transactions/' . $trx->id . '/status', ['status' => 'Picked Up'])->assertRedirect('/login');
        $this->get('/customers')->assertRedirect('/login');
        $this->post('/customers', ['name' => 'Hacker'])->assertRedirect('/login');
        $this->get('/clothing-types')->assertRedirect('/login');
        $this->get('/register')->assertRedirect('/login');
        $this->get('/activity-logs')->assertRedirect('/login');

        // Status transaksi tetap tidak berubah
        $this->assertSame('Processing', $trx->fresh()->status);

        // Route tracking hanya menerima GET dan POST (pencarian), bukan PUT/PATCH/DELETE
        $this->put('/tracking')->assertStatus(405);
        $this->patch('/tracking')->assertStatus(405);
        $this->delete('/tracking')->assertStatus(405);
    }
}
