<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\PosPayment;
use App\Models\PosShift;
use App\Models\Product;
use App\Models\ProductTierPrice;
use App\Models\SalesItemComponent;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\StockLedger;
use App\Models\Unit;
use App\Models\User;
use App\Services\FormulationService;
use App\Services\InventoryService;
use App\Services\PosShiftService;
use App\Services\SalesService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class PosTerminalSprint3Test extends TestCase
{
    /** @var list<int> */
    private array $createdProductIds = [];

    /** @var list<int> */
    private array $createdOrderIds = [];

    /** @var list<int> */
    private array $createdShiftIds = [];

    /** @var list<int> */
    private array $createdCustomerIds = [];

    protected function tearDown(): void
    {
        if ($this->createdOrderIds !== []) {
            $itemIds = SalesOrderItem::query()->whereIn('sales_order_id', $this->createdOrderIds)->pluck('id')->all();
            SalesItemComponent::query()->whereIn('sales_order_item_id', $itemIds)->delete();
            SalesOrderItem::query()->whereIn('sales_order_id', $this->createdOrderIds)->delete();
            PosPayment::query()->whereIn('sales_order_id', $this->createdOrderIds)->delete();
            SalesOrder::query()->whereIn('id', $this->createdOrderIds)->delete();
            $this->createdOrderIds = [];
        }

        if ($this->createdShiftIds !== []) {
            PosShift::query()->whereIn('id', $this->createdShiftIds)->delete();
            $this->createdShiftIds = [];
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

    private function makeProduct(array $attributes = []): Product
    {
        $code = 'TEST-POS-' . strtoupper(Str::random(10));

        $product = Product::query()->create(array_merge([
            'product_code' => $code,
            'name' => 'Product ' . $code,
            'slug' => Str::slug($code),
            'type' => 'fragrance_oil',
            'gender' => 'unisex',
            'base_unit_id' => Unit::query()->where('symbol', 'ml')->value('id'),
            'cost_price' => 1000.00,
            'retail_price' => 2500.00,
            'stock_quantity' => 100.00,
            'min_stock_alert' => 10.00,
            'is_active' => true,
        ], $attributes));

        $this->createdProductIds[] = (int) $product->id;

        return $product;
    }

    /**
     * Test siklus buka dan tutup shift kasir rekonsiliasi kas.
     */
    public function test_cashier_shift_lifecycle_and_reconciliation(): void
    {
        $shiftService = app(PosShiftService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        // Buka shift
        $shift = $shiftService->openShift((int) $user->user_id, 150000.0, 'Shift Uji');
        $this->createdShiftIds[] = (int) $shift->id;

        $this->assertEquals(PosShift::STATUS_OPEN, $shift->status);
        $this->assertEqualsWithDelta(150000.0, (float) $shift->opening_cash, 0.01);

        // Kasir tidak boleh buka 2 shift bersamaan
        $this->expectException(RuntimeException::class);
        $shiftService->openShift((int) $user->user_id, 50000.0);
    }

    /**
     * Test tutup shift menghitung selisih kas fisik.
     */
    public function test_close_shift_calculates_cash_difference(): void
    {
        $shiftService = app(PosShiftService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $shift = $shiftService->openShift((int) $user->user_id, 100000.0, 'Shift Selisih');
        $this->createdShiftIds[] = (int) $shift->id;

        // Tutup shift dengan uang fisik 95.000 (kurang 5.000)
        $closed = $shiftService->closeShift((int) $shift->id, 95000.0, 'Uang kurang 5rb');

        $this->assertEquals(PosShift::STATUS_CLOSED, $closed->status);
        $this->assertEqualsWithDelta(100000.0, (float) $closed->closing_cash, 0.01);
        $this->assertEqualsWithDelta(95000.0, (float) $closed->closing_cash_actual, 0.01);
        $this->assertEqualsWithDelta(-5000.0, (float) $closed->cash_difference, 0.01);
    }

    /**
     * Test transaksi checkout produk langsung (direct_product).
     */
    public function test_checkout_direct_product_deducts_stock_and_creates_records(): void
    {
        $salesService = app(SalesService::class);
        $shiftService = app(PosShiftService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $shift = $shiftService->openShift((int) $user->user_id, 50000.0);
        $this->createdShiftIds[] = (int) $shift->id;

        $product = $this->makeProduct(['stock_quantity' => 20.0, 'retail_price' => 15000.0]);

        $order = $salesService->createSale([
            'order_type' => SalesOrder::TYPE_RETAIL_POS,
            'shift_id' => $shift->id,
            'items' => [
                [
                    'item_type' => 'direct_product',
                    'product_id' => $product->id,
                    'quantity' => 2.0,
                    'unit_price' => 15000.0,
                ],
            ],
            'payments' => [
                ['method' => 'cash', 'amount' => 50000.0],
            ],
        ], (int) $user->user_id);

        $this->createdOrderIds[] = (int) $order->id;

        $this->assertNotNull($order);
        $this->assertEqualsWithDelta(30000.0, (float) $order->grand_total, 0.01);
        $this->assertEqualsWithDelta(50000.0, (float) $order->paid_amount, 0.01);
        $this->assertEqualsWithDelta(20000.0, (float) $order->change_amount, 0.01);
        $this->assertEquals(SalesOrder::PAYMENT_PAID, $order->payment_status);

        // Cek stok produk berkurang 20 - 2 = 18
        $product->refresh();
        $this->assertEqualsWithDelta(18.0, (float) $product->stock_quantity, 0.01);

        // Cek riwayat kartu stok
        $ledger = StockLedger::query()->where('product_id', $product->id)->where('reference_id', $order->id)->first();
        $this->assertNotNull($ledger);
        $this->assertEquals(InventoryService::REF_POS_SALE, $ledger->reference_type);
        $this->assertEqualsWithDelta(2.0, (float) $ledger->qty_out, 0.01);
        $this->assertEqualsWithDelta(18.0, (float) $ledger->balance_after, 0.01);
    }

    /**
     * Sementara stok sistem sering belum sinkron: transaksi POS tetap boleh
     * disimpan walau saldo 0/kurang dengan flag allow_negative_stock.
     */
    public function test_checkout_allows_sale_when_system_stock_is_insufficient(): void
    {
        $salesService = app(SalesService::class);
        $shiftService = app(PosShiftService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $shift = $shiftService->openShift((int) $user->user_id, 50000.0);
        $this->createdShiftIds[] = (int) $shift->id;

        $product = $this->makeProduct(['stock_quantity' => 0.0, 'retail_price' => 15000.0]);

        $order = $salesService->createSale([
            'order_type' => SalesOrder::TYPE_RETAIL_POS,
            'shift_id' => $shift->id,
            'allow_negative_stock' => true,
            'items' => [
                [
                    'item_type' => 'direct_product',
                    'product_id' => $product->id,
                    'quantity' => 20.0,
                    'unit_price' => 15000.0,
                ],
            ],
            'payments' => [
                ['method' => 'cash', 'amount' => 300000.0],
            ],
        ], (int) $user->user_id);

        $this->createdOrderIds[] = (int) $order->id;

        $this->assertEqualsWithDelta(300000.0, (float) $order->grand_total, 0.01);
        $this->assertEquals(SalesOrder::PAYMENT_PAID, $order->payment_status);

        // Saldo boleh minus karena penjualan tetap dicatat apa adanya.
        $product->refresh();
        $this->assertEqualsWithDelta(-20.0, (float) $product->stock_quantity, 0.01);

        $ledger = StockLedger::query()
            ->where('product_id', $product->id)
            ->where('reference_id', $order->id)
            ->first();

        $this->assertNotNull($ledger);
        $this->assertEqualsWithDelta(20.0, (float) $ledger->qty_out, 0.01);
        $this->assertEqualsWithDelta(-20.0, (float) $ledger->balance_after, 0.01);
    }

    /**
     * Endpoint checkout POS tetap menyimpan transaksi walau stok sistem 0
     * (flag allow_negative_stock dikirim oleh PosController).
     */
    public function test_pos_checkout_endpoint_ignores_insufficient_system_stock(): void
    {
        // Grup Administrator (user_group_id = 1) melewati pemeriksaan permission
        // tanpa bergantung pada data permission grup di DB dev.
        $user = User::with('userGroup')->where('user_group_id', 1)->first();

        if (!$user) {
            $this->markTestSkipped('No administrator group user found in database.');
        }

        $session = ['user' => $user->toArray()];

        $shift = app(PosShiftService::class)->openShift((int) $user->user_id, 50000.0);
        $this->createdShiftIds[] = (int) $shift->id;

        $product = $this->makeProduct(['stock_quantity' => 0.0, 'retail_price' => 15000.0]);

        $response = $this->actingAs($user)
            ->withSession($session)
            ->postJson(route('pos.checkout'), [
                'items' => [
                    [
                        'item_type' => 'direct_product',
                        'product_id' => $product->id,
                        'quantity' => 20,
                        'unit_price' => 15000,
                    ],
                ],
                'payments' => [
                    ['method' => 'cash', 'amount' => 300000],
                ],
            ]);

        $response->assertOk()->assertJsonStructure(['success', 'order_id', 'order_no', 'grand_total']);

        $orderId = (int) $response->json('order_id');
        $this->createdOrderIds[] = $orderId;

        $this->assertDatabaseHas('sales_orders', [
            'id' => $orderId,
            'order_type' => SalesOrder::TYPE_RETAIL_POS,
        ]);

        $product->refresh();
        $this->assertEqualsWithDelta(-20.0, (float) $product->stock_quantity, 0.01);
    }

    /**
     * Test checkout racikan multi-komponen BOM (bibit + pelarut + botol) dipotong atomik.
     */
    public function test_checkout_custom_blend_consumes_bom_components(): void
    {
        $salesService = app(SalesService::class);
        $shiftService = app(PosShiftService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $shift = $shiftService->openShift((int) $user->user_id, 50000.0);
        $this->createdShiftIds[] = (int) $shift->id;

        $bibit = $this->makeProduct(['type' => 'fragrance_oil', 'stock_quantity' => 100.0, 'cost_price' => 5000.0]);
        $solvent = $this->makeProduct(['type' => 'solvent', 'stock_quantity' => 100.0, 'cost_price' => 1000.0]);
        $bottle = $this->makeProduct(['type' => 'bottle', 'stock_quantity' => 20.0, 'cost_price' => 3000.0]);

        $order = $salesService->createSale([
            'order_type' => SalesOrder::TYPE_RETAIL_POS,
            'shift_id' => $shift->id,
            'items' => [
                [
                    'item_type' => 'custom_blend',
                    'bibit_id' => $bibit->id,
                    'solvent_id' => $solvent->id,
                    'bottle_id' => $bottle->id,
                    'bottle_capacity' => 30.0,
                    'ratio' => FormulationService::RATIO_STANDARD, // 15ml bibit : 15ml pelarut
                    'quantity' => 1.0,
                    'unit_price' => 75000.0,
                    'bottle_label' => 'Baccarat Racik 30ml',
                ],
            ],
            'payments' => [
                ['method' => 'qris', 'amount' => 75000.0, 'reference_no' => 'QRIS-12345'],
            ],
        ], (int) $user->user_id);

        $this->createdOrderIds[] = (int) $order->id;

        $this->assertEqualsWithDelta(75000.0, (float) $order->grand_total, 0.01);
        $this->assertEquals(SalesOrder::PAYMENT_PAID, $order->payment_status);

        // Verifikasi pengurangan stok fisik BOM
        $bibit->refresh();
        $solvent->refresh();
        $bottle->refresh();

        $this->assertEqualsWithDelta(85.0, (float) $bibit->stock_quantity, 0.01); // 100 - 15 = 85
        $this->assertEqualsWithDelta(85.0, (float) $solvent->stock_quantity, 0.01); // 100 - 15 = 85
        $this->assertEqualsWithDelta(19.0, (float) $bottle->stock_quantity, 0.01); // 20 - 1 = 19

        // Verifikasi sales_item_components
        $item = $order->items()->first();
        $this->assertNotNull($item);
        $this->assertEquals('custom_blend', $item->item_type);

        $components = $item->components;
        $this->assertCount(3, $components);
    }

    /**
     * Test pembatalan nota (void) mengembalikan seluruh stok komponen ke kartu stok.
     */
    public function test_void_sale_restores_stock_via_reversal_ledger(): void
    {
        $salesService = app(SalesService::class);
        $shiftService = app(PosShiftService::class);
        $user = User::query()->first();
        $this->assertNotNull($user);

        $shift = $shiftService->openShift((int) $user->user_id, 50000.0);
        $this->createdShiftIds[] = (int) $shift->id;

        $product = $this->makeProduct(['stock_quantity' => 50.0]);

        $order = $salesService->createSale([
            'order_type' => SalesOrder::TYPE_RETAIL_POS,
            'shift_id' => $shift->id,
            'items' => [
                [
                    'item_type' => 'direct_product',
                    'product_id' => $product->id,
                    'quantity' => 5.0,
                    'unit_price' => 10000.0,
                ],
            ],
            'payments' => [
                ['method' => 'cash', 'amount' => 50000.0],
            ],
        ], (int) $user->user_id);

        $this->createdOrderIds[] = (int) $order->id;

        $product->refresh();
        $this->assertEqualsWithDelta(45.0, (float) $product->stock_quantity, 0.01);

        // Batalkan (void) nota
        $voided = $salesService->voidSale((int) $order->id, 'Pelanggan salah pesan', (int) $user->user_id);

        $this->assertEquals(SalesOrder::STATUS_VOID, $voided->status);
        $this->assertNotNull($voided->voided_at);

        // Stok produk harus kembali utuh ke 50.0
        $product->refresh();
        $this->assertEqualsWithDelta(50.0, (float) $product->stock_quantity, 0.01);

        // Cek baris kartu stok reversal terbentuk
        $reversalLedger = StockLedger::query()
            ->where('product_id', $product->id)
            ->where('reference_type', InventoryService::REF_REVERSAL)
            ->first();

        $this->assertNotNull($reversalLedger);
        $this->assertEqualsWithDelta(5.0, (float) $reversalLedger->qty_in, 0.01);
        $this->assertEqualsWithDelta(50.0, (float) $reversalLedger->balance_after, 0.01);
    }

    /**
     * Test akses route antarmuka POS kasir dan search endpoint.
     */
    public function test_pos_terminal_view_and_search_endpoints(): void
    {
        $auth = $this->getAdminSession();

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get('/admin/pos')
            ->assertStatus(200);

        $product = $this->makeProduct(['name' => 'Wangi Aventus Super']);

        $res = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson('/admin/pos/search?q=Aventus')
            ->assertStatus(200)
            ->assertJsonStructure(['results']);

        $this->assertTrue(collect($res->json('results'))->contains('id', $product->id));
    }
}
