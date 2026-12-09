<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\DeliveryOrder;
use App\Models\DeliveryOrderItem;
use App\Models\DocumentApproval;
use App\Models\PosPayment;
use App\Models\Product;
use App\Models\ProductTierPrice;
use App\Models\ReceivablePayment;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\StockLedger;
use App\Models\Unit;
use App\Models\User;
use App\Services\InventoryService;
use App\Services\DocumentApprovalService;
use App\Services\ReceivableService;
use App\Services\WholesaleService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class WholesaleSprint4Test extends TestCase
{
    /** @var list<int> */
    private array $createdProductIds = [];

    /** @var list<int> */
    private array $createdCustomerIds = [];

    /** @var list<int> */
    private array $createdOrderIds = [];

    protected function tearDown(): void
    {
        if ($this->createdOrderIds !== []) {
            $doIds = DeliveryOrder::query()->whereIn('sales_order_id', $this->createdOrderIds)->pluck('id')->all();
            if ($doIds !== []) {
                DocumentApproval::query()
                    ->where('document_type', DocumentApproval::TYPE_DELIVERY_ORDER)
                    ->whereIn('document_id', $doIds)
                    ->delete();
                DeliveryOrderItem::query()->whereIn('delivery_order_id', $doIds)->delete();
                DeliveryOrder::query()->whereIn('id', $doIds)->delete();
            }

            ReceivablePayment::query()->whereIn('sales_order_id', $this->createdOrderIds)->delete();
            PosPayment::query()->whereIn('sales_order_id', $this->createdOrderIds)->delete();
            SalesOrderItem::query()->whereIn('sales_order_id', $this->createdOrderIds)->delete();
            SalesOrder::query()->whereIn('id', $this->createdOrderIds)->delete();
            $this->createdOrderIds = [];
        }

        if ($this->createdProductIds !== []) {
            StockLedger::query()->whereIn('product_id', $this->createdProductIds)->delete();
            ProductTierPrice::query()->whereIn('product_id', $this->createdProductIds)->delete();
            // Saldo stok per lokasi wajib ikut dibersihkan: tanpa ini baris
            // product_stocks menjadi yatim dan mengotori rekonsiliasi stok dev.
            DB::table('product_stocks')->whereIn('product_id', $this->createdProductIds)->delete();
            Product::query()->whereIn('id', $this->createdProductIds)->delete();
            $this->createdProductIds = [];
        }

        if ($this->createdCustomerIds !== []) {
            Customer::query()->whereIn('customer_id', $this->createdCustomerIds)->delete();
            $this->createdCustomerIds = [];
        }

        parent::tearDown();
    }

    private function getAdminSession(): array
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        return [
            'user' => $user,
            'session' => ['user' => $user->toArray()],
        ];
    }

    private function makeCustomer(array $attributes = []): Customer
    {
        $customer = Customer::query()->create(array_merge([
            'customer_name' => 'Reseller ' . Str::random(6),
            'customer_type' => 'reseller',
            'credit_limit' => 5000000.0,
            'payment_terms_days' => 14,
            'phone' => '08123456' . random_int(1000, 9999),
            'address' => 'Jl. Niaga Grosir No. ' . random_int(1, 99),
            'status' => 1,
        ], $attributes));

        $this->createdCustomerIds[] = (int) $customer->customer_id;

        return $customer;
    }

    private function makeProduct(array $attributes = []): Product
    {
        $code = 'TEST-WHL-' . strtoupper(Str::random(8));

        $product = Product::query()->create(array_merge([
            'product_code' => $code,
            'name' => 'Product ' . $code,
            'slug' => Str::slug($code),
            'type' => 'finished_perfume',
            'gender' => 'unisex',
            'base_unit_id' => Unit::query()->where('symbol', 'pcs')->value('id') ?? 1,
            'cost_price' => 50000.00,
            'retail_price' => 100000.00,
            'stock_quantity' => 100.00,
            'min_stock_alert' => 10.00,
            'is_active' => true,
        ], $attributes));

        $this->createdProductIds[] = (int) $product->id;

        return $product;
    }

    /**
     * Test pembuatan Sales Order Grosir B2B memotong stok dengan kartu stok wholesale_invoice.
     */
    public function test_create_wholesale_order_deducts_stock_and_creates_so(): void
    {
        $wholesaleService = app(WholesaleService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 50.0]);

        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'order_date' => now()->toDateString(),
            'due_date' => now()->addDays(14)->toDateString(),
            'reference_no' => 'PO-TEST-001',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 10.0,
                    'unit_price' => 70000.0,
                ],
            ],
            'shipping_cost' => 25000.0,
            'paid_amount' => 200000.0, // DP
            'payment_method' => 'transfer',
        ], (int) $user->user_id);

        $this->createdOrderIds[] = (int) $order->id;

        $this->assertNotNull($order);
        $this->assertStringStartsWith('SO-', $order->order_no);
        $this->assertEquals(SalesOrder::TYPE_WHOLESALE, $order->order_type);
        $this->assertEquals(SalesOrder::STATUS_CONFIRMED, $order->status);
        $this->assertEquals(SalesOrder::PAYMENT_PARTIAL, $order->payment_status);

        // Subtotal: 10 * 70.000 = 700.000 + Ongkir 25.000 = 725.000
        $this->assertEqualsWithDelta(725000.0, (float) $order->grand_total, 0.01);
        $this->assertEqualsWithDelta(200000.0, (float) $order->paid_amount, 0.01);
        $this->assertEqualsWithDelta(525000.0, (float) $order->remaining_balance, 0.01);

        // Cek pengurangan stok produk: 50 - 10 = 40
        $product->refresh();
        $this->assertEqualsWithDelta(40.0, (float) $product->stock_quantity, 0.01);

        // Cek kartu stok tercatat dengan referensi wholesale_invoice
        $ledger = StockLedger::query()
            ->where('product_id', $product->id)
            ->where('reference_id', $order->id)
            ->first();

        $this->assertNotNull($ledger);
        $this->assertEquals(InventoryService::REF_WHOLESALE_INVOICE, $ledger->reference_type);
        $this->assertEqualsWithDelta(10.0, (float) $ledger->qty_out, 0.01);
        $this->assertEqualsWithDelta(40.0, (float) $ledger->balance_after, 0.01);
    }

    /**
     * Test validasi limit plafon kredit pelanggan grosir.
     */
    public function test_wholesale_order_credit_limit_validation(): void
    {
        $wholesaleService = app(WholesaleService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        // Pelanggan dengan limit kredit ketat Rp 1.000.000
        $customer = $this->makeCustomer(['credit_limit' => 1000000.0]);
        $product = $this->makeProduct(['stock_quantity' => 100.0]);

        // Order senilai Rp 1.500.000 tanpa DP -> utang 1.500.000 melebihi limit 1.000.000
        $this->expectException(RuntimeException::class);
        $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 20.0,
                    'unit_price' => 75000.0,
                ],
            ],
            'paid_amount' => 0.0,
            'allow_overlimit' => false,
        ], (int) $user->user_id);
    }

    /**
     * Test penerbitan Surat Jalan (Delivery Order) dari pesanan grosir.
     */
    public function test_create_delivery_order_and_items(): void
    {
        $wholesaleService = app(WholesaleService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $customer = $this->makeCustomer();
        $product = $this->makeProduct();

        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 5.0, 'unit_price' => 50000.0],
            ],
        ], (int) $user->user_id);
        $this->createdOrderIds[] = (int) $order->id;

        // Terbitkan Surat Jalan (DO)
        $do = $wholesaleService->createDeliveryOrder((int) $order->id, [
            'delivery_date' => now()->toDateString(),
            'driver_name' => 'Sopir Budi',
            'vehicle_plate' => 'B 1234 CD',
            'expedition' => 'Kurir Internal',
        ], (int) $user->user_id);

        $this->assertNotNull($do);
        $this->assertStringStartsWith('DO-', $do->do_no);
        $this->assertEquals(DeliveryOrder::STATUS_SHIPPED, $do->status);
        $this->assertEquals('Sopir Budi', $do->driver_name);

        // Verifikasi item surat jalan terbentuk
        $this->assertCount(1, $do->items);
        $doItem = $do->items->first();
        $this->assertEqualsWithDelta(5.0, (float) $doItem->quantity, 0.01);

        // Status pesanan terupdate ke shipped
        $order->refresh();
        $this->assertEquals(SalesOrder::STATUS_SHIPPED, $order->status);
    }

    /**
     * Test pencatatan pembayaran cicilan bertahap piutang (unpaid -> partial -> paid).
     */
    public function test_record_receivable_payment_instalments(): void
    {
        $wholesaleService = app(WholesaleService::class);
        $receivableService = app(ReceivableService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $customer = $this->makeCustomer();
        $product = $this->makeProduct();

        // Buat order Rp 1.000.000 tanpa DP
        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 10.0, 'unit_price' => 100000.0],
            ],
            'paid_amount' => 0.0,
        ], (int) $user->user_id);
        $this->createdOrderIds[] = (int) $order->id;

        $this->assertEquals(SalesOrder::PAYMENT_UNPAID, $order->payment_status);
        $this->assertEqualsWithDelta(1000000.0, (float) $order->remaining_balance, 0.01);

        // Pembayaran Cicilan Tahap 1: Rp 400.000 -> status partial
        $pay1 = $receivableService->recordPayment([
            'sales_order_id' => $order->id,
            'amount' => 400000.0,
            'payment_method' => 'transfer',
            'reference_no' => 'TRF-001',
        ], (int) $user->user_id);

        $this->assertNotNull($pay1);
        $order->refresh();
        $this->assertEquals(SalesOrder::PAYMENT_PARTIAL, $order->payment_status);
        $this->assertEqualsWithDelta(400000.0, (float) $order->paid_amount, 0.01);
        $this->assertEqualsWithDelta(600000.0, (float) $order->remaining_balance, 0.01);

        // Pembayaran Cicilan Tahap 2: Rp 600.000 (Pelunasan) -> status paid
        $pay2 = $receivableService->recordPayment([
            'sales_order_id' => $order->id,
            'amount' => 600000.0,
            'payment_method' => 'cash',
        ], (int) $user->user_id);

        $this->assertNotNull($pay2);
        $order->refresh();
        $this->assertEquals(SalesOrder::PAYMENT_PAID, $order->payment_status);
        $this->assertEqualsWithDelta(1000000.0, (float) $order->paid_amount, 0.01);
        $this->assertEqualsWithDelta(0.0, (float) $order->remaining_balance, 0.01);
    }

    /**
     * Regression: submit ganda pembayaran cicilan identik dalam 5 detik ditolak
     * di server sehingga 1 entri tidak tercatat berkali-kali.
     */
    public function test_record_receivable_payment_rejects_duplicate_submit(): void
    {
        $receivableService = app(ReceivableService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $customer = $this->makeCustomer();
        $product = $this->makeProduct();

        $order = app(WholesaleService::class)->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 10.0, 'unit_price' => 100000.0],
            ],
            'paid_amount' => 0.0,
        ], (int) $user->user_id);
        $this->createdOrderIds[] = (int) $order->id;

        $payload = [
            'sales_order_id' => $order->id,
            'amount' => 300000.0,
            'payment_method' => 'transfer',
            'reference_no' => 'TRF-DUP',
            'payment_date' => now()->toDateString(),
        ];

        $first = $receivableService->recordPayment($payload, (int) $user->user_id);
        $this->assertNotNull($first);
        $this->assertSame(1, ReceivablePayment::query()->where('sales_order_id', $order->id)->count());

        // Submit identik kedua ditolak (guard duplikasi submit).
        try {
            $receivableService->recordPayment($payload, (int) $user->user_id);
            $this->fail('Submit ganda pembayaran identik seharusnya ditolak.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('baru saja disimpan', $e->getMessage());
        }

        $this->assertSame(1, ReceivablePayment::query()->where('sales_order_id', $order->id)->count());
    }

    /**
     * Test pembatalan faktur grosir membalikkan stok melalui kartu stok reversal.
     */
    public function test_cancel_wholesale_order_reverses_stock(): void
    {
        $wholesaleService = app(WholesaleService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 30.0]);

        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 10.0, 'unit_price' => 50000.0],
            ],
        ], (int) $user->user_id);
        $this->createdOrderIds[] = (int) $order->id;

        $product->refresh();
        $this->assertEqualsWithDelta(20.0, (float) $product->stock_quantity, 0.01);

        // Batalkan order
        $cancelled = $wholesaleService->cancelWholesaleOrder((int) $order->id, 'Customer membatalkan pembelian partai', (int) $user->user_id);

        $this->assertEquals(SalesOrder::STATUS_VOID, $cancelled->status);
        $this->assertNotNull($cancelled->voided_at);

        // Stok fisik harus kembali utuh ke 30.0
        $product->refresh();
        $this->assertEqualsWithDelta(30.0, (float) $product->stock_quantity, 0.01);

        // Ledger reversal harus tercatat
        $revLedger = StockLedger::query()
            ->where('product_id', $product->id)
            ->where('reference_type', InventoryService::REF_REVERSAL)
            ->first();

        $this->assertNotNull($revLedger);
        $this->assertEqualsWithDelta(10.0, (float) $revLedger->qty_in, 0.01);
        $this->assertEqualsWithDelta(30.0, (float) $revLedger->balance_after, 0.01);
    }

    /**
     * Regression: faktur grosir berstatus shipped (sudah ada surat jalan aktif)
     * tidak boleh dibatalkan. Stock tidak ikut direvers.
     */
    public function test_cancel_wholesale_order_blocked_when_shipped(): void
    {
        $wholesaleService = app(WholesaleService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 30.0]);

        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 10.0, 'unit_price' => 50000.0],
            ],
        ], (int) $user->user_id);
        $this->createdOrderIds[] = (int) $order->id;

        // Terbitkan surat jalan sehingga status faktur menjadi shipped.
        $wholesaleService->createDeliveryOrder((int) $order->id, [
            'delivery_date' => now()->toDateString(),
            'recipient_name' => 'Penerima Uji',
        ], (int) $user->user_id);
        $order->refresh();
        $this->assertSame(SalesOrder::STATUS_SHIPPED, $order->status);

        $this->expectException(RuntimeException::class);

        // Pembatalan ditolak untuk order shipped.
        $wholesaleService->cancelWholesaleOrder((int) $order->id, 'Tidak bisa membatalkan order terkirim', (int) $user->user_id);
    }

    /**
     * Test laporan umur piutang (Aging Report) dan ringkasan piutang pelanggan.
     */
    public function test_aging_report_and_customer_summary(): void
    {
        $wholesaleService = app(WholesaleService::class);
        $receivableService = app(ReceivableService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $customer = $this->makeCustomer();
        $product = $this->makeProduct();

        // Buat tagihan yang jatuh tempo hari ini
        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'order_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2.0, 'unit_price' => 50000.0],
            ],
            'paid_amount' => 0.0,
        ], (int) $user->user_id);
        $this->createdOrderIds[] = (int) $order->id;

        // Ambil summary per customer
        $summary = $receivableService->getCustomerReceivableSummary((int) $customer->customer_id);
        $this->assertEqualsWithDelta(100000.0, (float) $summary['current_debt'], 0.01);
        $this->assertCount(1, $summary['open_invoices']);

        // Ambil aging report
        $aging = $receivableService->getAgingReport();
        $this->assertGreaterThanOrEqual(100000.0, $aging['summary']['total_receivable']);
        $this->assertNotEmpty($aging['customers']);
    }

    /**
     * Test akses route antarmuka Grosir B2B, DO, dan Piutang.
     */
    public function test_wholesale_views_and_routes_access(): void
    {
        $auth = $this->getAdminSession();

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get('/admin/wholesale/orders')
            ->assertStatus(200);

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get('/admin/wholesale/orders/add')
            ->assertStatus(200);

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get('/admin/wholesale/delivery-orders')
            ->assertStatus(200);

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get('/admin/wholesale/receivables')
            ->assertStatus(200);
    }

    /**
     * Detail buku piutang memakai token customer terenkripsi dan menolak ID mentah.
     */
    public function test_customer_receivable_detail_uses_encrypted_customer_id(): void
    {
        $auth = $this->getAdminSession();
        $customer = $this->makeCustomer();
        $publicId = Crypt::encryptString((string) $customer->customer_id);

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get(route('wholesale.receivable.customer', ['customerId' => $publicId]))
            ->assertStatus(200)
            ->assertSee($customer->customer_name, false);

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get(route('wholesale.receivable.customer', ['customerId' => $customer->customer_id]))
            ->assertStatus(404);
    }

    /**
     * Test edit faktur grosir: stok lama dikembalikan lalu item baru dipotong ulang (append-only).
     */
    public function test_update_wholesale_order_reverses_and_rededucts_stock(): void
    {
        $wholesaleService = app(WholesaleService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $customer = $this->makeCustomer();
        $productA = $this->makeProduct(['stock_quantity' => 40.0]);
        $productB = $this->makeProduct(['stock_quantity' => 40.0]);

        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $productA->id, 'quantity' => 10.0, 'unit_price' => 70000.0],
                ['product_id' => $productB->id, 'quantity' => 5.0, 'unit_price' => 60000.0],
            ],
            'shipping_cost' => 10000.0,
            'paid_amount' => 100000.0,
            'payment_method' => 'transfer',
        ], (int) $user->user_id);
        $this->createdOrderIds[] = (int) $order->id;

        $this->assertEqualsWithDelta(30.0, (float) $productA->refresh()->stock_quantity, 0.01);
        $this->assertEqualsWithDelta(35.0, (float) $productB->refresh()->stock_quantity, 0.01);

        // Edit hanya qty & harga (komposisi produk terkunci).
        $updated = $wholesaleService->updateWholesaleOrder($order, [
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $productA->id, 'quantity' => 4.0, 'unit_price' => 70000.0],
                ['product_id' => $productB->id, 'quantity' => 6.0, 'unit_price' => 55000.0],
            ],
            'shipping_cost' => 0.0,
            'paid_amount' => 300000.0,
            'payment_method' => 'cash',
        ], (int) $user->user_id);

        // A: 10 dikembalikan lalu 4 dipotong => 40 - 4 = 36. B: 5 dikembalikan lalu 6 dipotong => 40 - 6 = 34.
        $this->assertEqualsWithDelta(36.0, (float) $productA->refresh()->stock_quantity, 0.01);
        $this->assertEqualsWithDelta(34.0, (float) $productB->refresh()->stock_quantity, 0.01);

        // Subtotal: 4 * 70.000 + 6 * 55.000 = 280.000 + 330.000 = 610.000
        $this->assertEqualsWithDelta(610000.0, (float) $updated->grand_total, 0.01);
        $this->assertEqualsWithDelta(300000.0, (float) $updated->paid_amount, 0.01);
        $this->assertEquals(SalesOrder::PAYMENT_PARTIAL, $updated->payment_status);
        $this->assertCount(2, $updated->items);

        // Jejak reversal tetap append-only (tidak ada ledger yang dihapus).
        $reversalCount = StockLedger::query()
            ->where('product_id', $productA->id)
            ->where('reference_type', InventoryService::REF_REVERSAL)
            ->count();
        $this->assertGreaterThanOrEqual(1, $reversalCount);

        // DP disinkronkan ke nominal baru (hanya satu baris pembayaran).
        $this->assertEqualsWithDelta(300000.0, (float) ReceivablePayment::query()->where('sales_order_id', $order->id)->sum('amount'), 0.01);
    }

    /**
     * Test edit ditolak bila faktur sudah memiliki surat jalan aktif.
     */
    public function test_update_wholesale_order_blocked_when_delivery_order_exists(): void
    {
        $wholesaleService = app(WholesaleService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 40.0]);

        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 5.0, 'unit_price' => 70000.0],
            ],
        ], (int) $user->user_id);
        $this->createdOrderIds[] = (int) $order->id;

        $wholesaleService->createDeliveryOrder((int) $order->id, [
            'items' => [['sales_order_item_id' => $order->items()->first()->id, 'quantity' => 5.0]],
        ], (int) $user->user_id);

        $this->expectException(RuntimeException::class);

        $wholesaleService->updateWholesaleOrder($order, [
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1.0, 'unit_price' => 70000.0],
            ],
        ], (int) $user->user_id);
    }

    /**
     * Test edit ditolak bila composisi produk diganti (produk terkunci saat edit).
     */
    public function test_update_wholesale_order_rejects_product_changes(): void
    {
        $wholesaleService = app(WholesaleService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $customer = $this->makeCustomer();
        $productA = $this->makeProduct(['stock_quantity' => 30.0]);
        $productB = $this->makeProduct(['stock_quantity' => 30.0]);

        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $productA->id, 'quantity' => 3.0, 'unit_price' => 70000.0],
            ],
        ], (int) $user->user_id);
        $this->createdOrderIds[] = (int) $order->id;

        try {
            $wholesaleService->updateWholesaleOrder($order, [
                'customer_id' => $customer->customer_id,
                'items' => [
                    ['product_id' => $productB->id, 'quantity' => 3.0, 'unit_price' => 70000.0],
                ],
            ], (int) $user->user_id);
            $this->fail('Perubahan produk seharusnya ditolak.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('tidak dapat diganti', $e->getMessage());
        }

        // Stok tidak berubah karena transaksi dibatalkan.
        $this->assertEqualsWithDelta(27.0, (float) $productA->refresh()->stock_quantity, 0.01);
        $this->assertEqualsWithDelta(30.0, (float) $productB->refresh()->stock_quantity, 0.01);

        // Menambah baris produk baru juga ditolak.
        try {
            $wholesaleService->updateWholesaleOrder($order, [
                'customer_id' => $customer->customer_id,
                'items' => [
                    ['product_id' => $productA->id, 'quantity' => 3.0, 'unit_price' => 70000.0],
                    ['product_id' => $productB->id, 'quantity' => 1.0, 'unit_price' => 70000.0],
                ],
            ], (int) $user->user_id);
            $this->fail('Penambahan produk baru seharusnya ditolak.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('tidak dapat diganti', $e->getMessage());
        }

        // Namun mengubah qty & harga untuk produk yang sama tetap boleh.
        $updated = $wholesaleService->updateWholesaleOrder($order, [
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $productA->id, 'quantity' => 2.0, 'unit_price' => 65000.0],
            ],
        ], (int) $user->user_id);

        $this->assertEqualsWithDelta(130000.0, (float) $updated->grand_total, 0.01);
        // A: 3 dikembalikan lalu 2 dipotong => 30 - 2 = 28.
        $this->assertEqualsWithDelta(28.0, (float) $productA->refresh()->stock_quantity, 0.01);
    }

    /**
     * Test halaman edit faktur grosir dapat diakses.
     */
    public function test_edit_wholesale_order_view_access(): void
    {
        $auth = $this->getAdminSession();
        $wholesaleService = app(WholesaleService::class);

        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 20.0]);

        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2.0, 'unit_price' => 50000.0],
            ],
        ], (int) $auth['user']->user_id);
        $this->createdOrderIds[] = (int) $order->id;

        $publicId = Crypt::encryptString((string) $order->id);

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get(route('wholesale.order.edit', ['id' => $publicId]))
            ->assertStatus(200)
            ->assertSee(e(__('perfume.button_save_so_changes')), false)
            // Produk baris lama dikunci saat edit; hanya qty & harga yang bisa diubah.
            ->assertSee("addLine(item.product_id, item.quantity, item.unit_price, true)", false);
    }

    /**
     * Test URL faktur grosir memakai token terenkripsi (hashid) dan menolak ID mentah.
     */
    public function test_wholesale_order_routes_use_hashed_ids(): void
    {
        $auth = $this->getAdminSession();
        $wholesaleService = app(WholesaleService::class);

        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 20.0]);

        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2.0, 'unit_price' => 50000.0],
            ],
        ], (int) $auth['user']->user_id);
        $this->createdOrderIds[] = (int) $order->id;

        $publicId = Crypt::encryptString((string) $order->id);

        // Token valid mengakses semua halaman terkait faktur.
        foreach (['wholesale.order.show', 'wholesale.order.edit', 'wholesale.order.invoice'] as $routeName) {
            $this->actingAs($auth['user'])
                ->withSession($auth['session'])
                ->get(route($routeName, ['id' => $publicId]))
                ->assertStatus(200);
        }

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get(route('wholesale.delivery.create', ['salesOrderId' => $publicId]))
            ->assertStatus(200);

        // ID mentah (atau token rusak) harus ditolak 404.
        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get(route('wholesale.order.show', ['id' => $order->id]))
            ->assertStatus(404);

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get(route('wholesale.order.show', ['id' => 'token-palsu']))
            ->assertStatus(404);

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get(route('wholesale.order.edit', ['id' => $order->id]))
            ->assertStatus(404);
    }

    /**
     * Regression: halaman detail faktur dengan surat jalan aktif tetap termuat dan
     * tautan cetak surat jalan memakai public_id (hashid) yang valid (tidak null).
     */
    public function test_wholesale_order_show_renders_delivery_print_link(): void
    {
        $auth = $this->getAdminSession();
        $wholesaleService = app(WholesaleService::class);

        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 20.0]);

        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2.0, 'unit_price' => 50000.0],
            ],
        ], (int) $auth['user']->user_id);
        $this->createdOrderIds[] = (int) $order->id;

        $do = $wholesaleService->createDeliveryOrder((int) $order->id, [
            'delivery_date' => now()->toDateString(),
            'recipient_name' => 'Penerima Uji',
        ], (int) $auth['user']->user_id);

        $publicId = Crypt::encryptString((string) $order->id);

        // Halaman detail harus termuat (200) tanpa UrlGenerationException meski ada surat jalan,
        // dan tautan cetak memakai public_id (token terenkripsi) yang valid, bukan kosong/null.
        $response = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get(route('wholesale.order.show', ['id' => $publicId]))
            ->assertStatus(200)
            ->assertSee(e($do->do_no), false)
            ->assertSee('delivery-orders/print/', false)
            ->assertDontSee('delivery-orders/print/?', false)
            ->assertDontSee('delivery-orders/print/"', false);

        // Token terenkripsi pada tautan cetak harus ter-resolve kembali ke DO yang sama.
        if (preg_match('#delivery-orders/print/([A-Za-z0-9=+/]+)#', $response->getContent(), $m)) {
            $this->assertSame((int) $do->id, (int) Crypt::decryptString($m[1]));
        } else {
            $this->fail('Tidak menemukan tautan cetak surat jalan dengan token terenkripsi.');
        }
    }

    /**
     * Test halaman daftar surat jalan beserta endpoint datatables-nya
     * (kartu metrik, filter status, dan tautan faktur memakai hashid).
     */
    public function test_delivery_orders_index_and_datatables(): void
    {
        $auth = $this->getAdminSession();
        $wholesaleService = app(WholesaleService::class);

        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 20.0]);

        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2.0, 'unit_price' => 50000.0],
            ],
        ], (int) $auth['user']->user_id);
        $this->createdOrderIds[] = (int) $order->id;

        $do = $wholesaleService->createDeliveryOrder((int) $order->id, [
            'delivery_date' => now()->toDateString(),
            'recipient_name' => 'Penerima Uji',
        ], (int) $auth['user']->user_id);

        // Halaman daftar memuat metrik & toolbar filter (label mengikuti locale aktif).
        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get(route('wholesale.delivery-orders'))
            ->assertStatus(200)
            ->assertSee(__('perfume.metric_do_total'), false)
            ->assertSee(e(__('perfume.text_delivery_orders_filter')), false);

        // Endpoint datatables mengembalikan tautan faktur (hashid) dan status.
        $response = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson(route('wholesale.delivery.datatables', [
                'draw' => 1,
                'start' => 0,
                'length' => 50,
                'status' => 'all',
            ]))
            ->assertStatus(200);

        $rows = collect($response->json('data'));
        $row = $rows->firstWhere('do_no', e($do->do_no));

        $this->assertNotNull($row, 'Surat jalan baru tidak muncul pada endpoint datatables.');
        $this->assertSame('shipped', $row['status']);
        $this->assertNotNull($row['order_url']);

        // Tautan faktur memakai token terenkripsi, bukan ID mentah.
        $this->assertStringStartsWith(url('admin/wholesale/orders/show/'), $row['order_url']);
        $this->assertStringNotContainsString(
            '/show/' . $order->id,
            $row['order_url']
        );

        // Filter status menyaring data sesuai status yang diminta.
        $filtered = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson(route('wholesale.delivery.datatables', [
                'draw' => 2,
                'start' => 0,
                'length' => 50,
                'status' => 'cancelled',
            ]))
            ->assertStatus(200);

        foreach ($filtered->json('data') as $cancelledRow) {
            $this->assertSame('cancelled', $cancelledRow['status']);
        }
    }

    public function test_delivery_order_waits_for_approval_before_shipping(): void
    {
        $wholesaleService = app(WholesaleService::class);
        $approvals = app(DocumentApprovalService::class);
        $auth = $this->getAdminSession();
        $this->actingAs($auth['user']);
        $userId = (int) $auth['user']->user_id;

        $customer = $this->makeCustomer();
        $product = $this->makeProduct();

        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 5.0, 'unit_price' => 50000.0],
            ],
        ], $userId);
        $this->createdOrderIds[] = (int) $order->id;
        $this->assertSame(SalesOrder::STATUS_CONFIRMED, $order->status);

        $do = $wholesaleService->submitDeliveryOrder((int) $order->id, [
            'delivery_date' => now()->toDateString(),
            'driver_name' => 'Sopir Pending',
        ], $userId);

        $this->assertSame(DeliveryOrder::STATUS_PENDING, $do->status);
        $this->assertSame(SalesOrder::STATUS_CONFIRMED, $order->refresh()->status);

        $approval = $approvals->register(DocumentApproval::TYPE_DELIVERY_ORDER, (int) $do->id, [
            'document_no' => $do->do_no,
            'location_id' => (int) $do->location_id,
            'document_date' => $do->delivery_date?->toDateString(),
            'total_qty' => 5.0,
        ]);

        $approvals->approve($approval, $userId);

        $this->assertSame(DocumentApproval::STATUS_APPROVED, $approval->refresh()->status);
        $this->assertSame(DeliveryOrder::STATUS_SHIPPED, $do->refresh()->status);
        $this->assertSame(SalesOrder::STATUS_SHIPPED, $order->refresh()->status);
    }

    public function test_delivery_order_rejection_keeps_sales_order_status(): void
    {
        $wholesaleService = app(WholesaleService::class);
        $approvals = app(DocumentApprovalService::class);
        $auth = $this->getAdminSession();
        $this->actingAs($auth['user']);
        $userId = (int) $auth['user']->user_id;

        $customer = $this->makeCustomer();
        $product = $this->makeProduct();

        $order = $wholesaleService->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 4.0, 'unit_price' => 50000.0],
            ],
        ], $userId);
        $this->createdOrderIds[] = (int) $order->id;

        $do = $wholesaleService->submitDeliveryOrder((int) $order->id, [], $userId);
        $approval = $approvals->register(DocumentApproval::TYPE_DELIVERY_ORDER, (int) $do->id, [
            'document_no' => $do->do_no,
            'location_id' => (int) $do->location_id,
            'document_date' => $do->delivery_date?->toDateString(),
            'total_qty' => 4.0,
        ]);

        $approvals->reject($approval, $userId, 'Alamat pengiriman salah');

        $this->assertSame(DocumentApproval::STATUS_REJECTED, $approval->refresh()->status);
        $this->assertSame(DeliveryOrder::STATUS_REJECTED, $do->refresh()->status);
        $this->assertSame(SalesOrder::STATUS_CONFIRMED, $order->refresh()->status);
    }
}
