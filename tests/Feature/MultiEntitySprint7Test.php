<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerSegment;
use App\Models\Location;
use App\Models\PriceList;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\StockLedger;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\Unit;
use App\Models\User;
use App\Services\InternalSaleService;
use App\Services\LocationContext;
use App\Services\PricingService;
use App\Services\ReportService;
use App\Services\StockTransferService;
use App\Services\WholesaleService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class MultiEntitySprint7Test extends TestCase
{
    /** @var list<int> */
    private array $productIds = [];

    /** @var list<int> */
    private array $locationIds = [];

    /** @var list<int> */
    private array $orderIds = [];

    /** @var list<int> */
    private array $priceListIds = [];

    /** @var list<int> */
    private array $customerIds = [];

    /** @var list<int> */
    private array $userIds = [];

    /** @var list<int> */
    private array $userGroupIds = [];

    protected function tearDown(): void
    {
        if ($this->userIds !== []) {
            User::query()->whereIn('user_id', $this->userIds)->delete();
            $this->userIds = [];
        }

        if ($this->userGroupIds !== []) {
            \App\Models\UserGroup::query()->whereIn('user_group_id', $this->userGroupIds)->delete();
            $this->userGroupIds = [];
        }

        if ($this->orderIds !== []) {
            StockTransfer::query()->whereIn('internal_sale_id', $this->orderIds)->delete();
            StockTransferItem::query()->whereIn('product_id', $this->productIds)->delete();
            SalesOrderItem::query()->whereIn('sales_order_id', $this->orderIds)->delete();
            SalesOrder::query()->whereIn('id', $this->orderIds)->delete();
            $this->orderIds = [];
        }

        if ($this->productIds !== []) {
            StockLedger::query()->whereIn('product_id', $this->productIds)->delete();
            ProductStock::query()->whereIn('product_id', $this->productIds)->delete();
            StockTransferItem::query()->whereIn('product_id', $this->productIds)->delete();
            Product::query()->whereIn('id', $this->productIds)->delete();
            $this->productIds = [];
        }

        if ($this->priceListIds !== []) {
            \App\Models\PriceListItem::query()->whereIn('price_list_id', $this->priceListIds)->delete();
            PriceList::query()->whereIn('id', $this->priceListIds)->delete();
            $this->priceListIds = [];
        }

        if ($this->locationIds !== []) {
            $transferIds = StockTransfer::query()
                ->whereIn('to_location_id', $this->locationIds)
                ->orWhereIn('from_location_id', $this->locationIds)
                ->pluck('id')
                ->all();

            if ($transferIds !== []) {
                StockTransferItem::query()->whereIn('stock_transfer_id', $transferIds)->delete();
                StockTransfer::query()->whereIn('id', $transferIds)->delete();
            }

            Location::query()->whereIn('id', $this->locationIds)->delete();
            $this->locationIds = [];
        }

        if ($this->customerIds !== []) {
            Customer::query()->whereIn('customer_id', $this->customerIds)->delete();
            $this->customerIds = [];
        }

        parent::tearDown();
    }

    private function admin(): User
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();
        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        return $user;
    }

    private function makeOutlet(array $attributes = []): Location
    {
        $code = 'OUT-TEST-' . strtoupper(Str::random(6));

        $location = Location::query()->create(array_merge([
            'code' => $code,
            'name' => 'Outlet Test ' . $code,
            'type' => Location::TYPE_OUTLET,
            'parent_location_id' => Location::defaultWarehouseId(),
            'segment_id' => CustomerSegment::idForType(CustomerSegment::TYPE_RETAIL),
            'city' => 'Jakarta',
            'tax_mode' => Location::TAX_MODE_NON_TAX,
            'default_tax_rate' => 0,
            'is_active' => true,
        ], $attributes));

        $this->locationIds[] = (int) $location->id;

        return $location;
    }

    private function makeProduct(float $stock = 100.0, float $cost = 40000.0, float $retail = 90000.0): Product
    {
        $code = 'TEST-ME-' . strtoupper(Str::random(8));

        $product = Product::query()->create([
            'product_code' => $code,
            'name' => 'Product ' . $code,
            'slug' => Str::slug($code),
            'type' => 'finished_perfume',
            'gender' => 'unisex',
            'base_unit_id' => Unit::query()->where('symbol', 'pcs')->value('id') ?? 1,
            'cost_price' => $cost,
            'retail_price' => $retail,
            'stock_quantity' => $stock,
            'min_stock_alert' => 1,
            'is_active' => true,
        ]);

        $this->productIds[] = (int) $product->id;

        return $product;
    }

    private function makeCustomer(array $attributes = []): Customer
    {
        $customer = Customer::query()->create(array_merge([
            'customer_name' => 'Customer ' . Str::random(6),
            'customer_type' => 'reseller',
            'credit_limit' => 10000000.0,
            'payment_terms_days' => 14,
            'status' => 1,
        ], $attributes));

        $this->customerIds[] = (int) $customer->customer_id;

        return $customer;
    }

    private function internalPriceList(Product $product, float $price): PriceList
    {
        $priceList = PriceList::query()->create([
            'code' => 'PL-TEST-' . strtoupper(Str::random(6)),
            'name' => 'Internal Test',
            'segment_id' => CustomerSegment::idForType(CustomerSegment::TYPE_INTERNAL_OUTLET),
            'location_id' => null,
            'valid_from' => now()->toDateString(),
            'is_active' => true,
        ]);

        $priceList->items()->create([
            'product_id' => (int) $product->id,
            'min_qty' => 1,
            'unit_price' => $price,
            'discount_percent' => 0,
            'is_active' => true,
        ]);

        $this->priceListIds[] = (int) $priceList->id;

        return $priceList;
    }

    public function test_internal_sale_creates_tax_invoice_and_moves_stock_atomically(): void
    {
        $user = $this->admin();
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(100.0, 40000.0, 90000.0);

        $order = app(InternalSaleService::class)->create([
            'buyer_location_id' => $outlet->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 10, 'unit_price' => 50000],
            ],
            'tax_rate' => 0,
            'settlement_status' => SalesOrder::SETTLEMENT_PAID,
            'fulfill' => true,
        ], (int) $user->user_id);

        $this->orderIds[] = (int) $order->id;

        $this->assertSame(SalesOrder::TYPE_INTERNAL_SALE, $order->order_type);
        $this->assertSame(SalesOrder::STATUS_COMPLETED, $order->status);
        $this->assertSame(SalesOrder::SETTLEMENT_PAID, $order->settlement_status);
        $this->assertStringStartsWith('FPI-', (string) $order->tax_invoice_no);
        $this->assertSame(0.0, (float) $order->tax_rate);
        $this->assertSame(0.0, (float) $order->tax_amount);
        $this->assertSame(500000.0, (float) $order->grand_total);

        $transfer = StockTransfer::query()->where('internal_sale_id', $order->id)->first();
        $this->assertNotNull($transfer);
        $this->assertSame(StockTransfer::STATUS_RECEIVED, $transfer->status);

        $warehouseId = Location::defaultWarehouseId();
        $this->assertSame(90.0, (float) ProductStock::query()->where('product_id', $product->id)->where('location_id', $warehouseId)->value('quantity'));
        $this->assertSame(10.0, (float) ProductStock::query()->where('product_id', $product->id)->where('location_id', $outlet->id)->value('quantity'));
        // Stok konsolidasi tetap 100 karena hanya berpindah lokasi.
        $this->assertSame(100.0, (float) $product->refresh()->stock_quantity);

        $session = ['user' => $user->toArray()];
        $this->actingAs($user)->withSession($session)
            ->get(route('internal-sales.invoice', ['primary_key' => \Illuminate\Support\Facades\Crypt::encryptString((string) $order->id)]))
            ->assertStatus(200);
        $this->actingAs($user)->withSession($session)
            ->get(route('stock-transfers.show', ['primary_key' => \Illuminate\Support\Facades\Crypt::encryptString((string) $transfer->id)]))
            ->assertStatus(200);
    }

    public function test_internal_sale_uses_segment_price_list_before_fallback(): void
    {
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(50.0, 40000.0, 90000.0);
        $this->internalPriceList($product, 45000.0);

        $segmentId = CustomerSegment::idForType(CustomerSegment::TYPE_INTERNAL_OUTLET);
        $price = app(PricingService::class)->resolve($product, $segmentId, (int) $outlet->id, 10);

        $this->assertSame(45000.0, $price);
    }

    public function test_internal_sale_void_reverses_stock_transfer(): void
    {
        $user = $this->admin();
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(30.0, 40000.0, 90000.0);

        $order = app(InternalSaleService::class)->create([
            'buyer_location_id' => $outlet->id,
            'items' => [['product_id' => $product->id, 'quantity' => 5, 'unit_price' => 50000]],
            'fulfill' => true,
        ], (int) $user->user_id);
        $this->orderIds[] = (int) $order->id;

        app(InternalSaleService::class)->void($order, 'Salah input outlet', (int) $user->user_id);

        $this->assertSame(SalesOrder::STATUS_VOID, $order->refresh()->status);
        $transfer = StockTransfer::query()->where('internal_sale_id', $order->id)->first();
        $this->assertSame(StockTransfer::STATUS_CANCELLED, $transfer->status);

        $warehouseId = Location::defaultWarehouseId();
        $this->assertSame(30.0, (float) ProductStock::query()->where('product_id', $product->id)->where('location_id', $warehouseId)->value('quantity'));
        $this->assertSame(0.0, (float) ProductStock::query()->where('product_id', $product->id)->where('location_id', $outlet->id)->value('quantity'));
    }

    public function test_outlet_stock_cannot_go_negative_when_transfer_exceeds_stock(): void
    {
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(5.0, 40000.0, 90000.0);

        $before = StockTransfer::query()->where('to_location_id', $outlet->id)->count();

        try {
            app(StockTransferService::class)->createAndComplete([
                'from_location_id' => Location::defaultWarehouseId(),
                'to_location_id' => $outlet->id,
                'items' => [['product_id' => $product->id, 'quantity' => 10]],
            ]);
            $this->fail('Transfer melebihi stok seharusnya gagal.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('tidak mencukupi', $e->getMessage());
        }

        $this->assertSame($before, StockTransfer::query()->where('to_location_id', $outlet->id)->count());
        $this->assertSame(0.0, (float) ProductStock::query()->where('product_id', $product->id)->where('location_id', $outlet->id)->value('quantity') ?? 0.0);
    }

    public function test_wholesale_channel_rejects_internal_outlet_customer(): void
    {
        $outlet = $this->makeOutlet();
        $customer = $this->makeCustomer([
            'customer_type' => 'internal_outlet',
            'segment_id' => CustomerSegment::idForType(CustomerSegment::TYPE_INTERNAL_OUTLET),
            'location_id' => $outlet->id,
        ]);
        $product = $this->makeProduct(20.0);

        $this->expectException(RuntimeException::class);

        app(WholesaleService::class)->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'items' => [['product_id' => $product->id, 'quantity' => 1, 'unit_price' => 50000]],
        ], (int) $this->admin()->user_id);
    }

    public function test_profit_loss_report_excludes_internal_sales_by_default(): void
    {
        $user = $this->admin();
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(20.0, 40000.0, 90000.0);

        $order = app(InternalSaleService::class)->create([
            'buyer_location_id' => $outlet->id,
            'items' => [['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 50000]],
            'fulfill' => true,
        ], (int) $user->user_id);
        $this->orderIds[] = (int) $order->id;

        $reports = app(ReportService::class);
        $today = now()->toDateString();

        $consolidated = $reports->getProfitAndLossReport($today, $today);
        $internalOnly = $reports->getProfitAndLossReport($today, $today, 'internal');

        $this->assertArrayNotHasKey('internal_sale', $consolidated['channels']);
        $this->assertNotContains($order->id, $consolidated['orders']->pluck('id')->all());
        $this->assertContains($order->id, $internalOnly['orders']->pluck('id')->all());
        $this->assertGreaterThanOrEqual(100000.0, (float) $internalOnly['summary']['net_sales']);
    }

    private function outletUser(Location $location): User
    {
        $group = \App\Models\UserGroup::query()->create([
            'user_group_name' => 'Test Outlet ' . strtolower(Str::random(6)),
            'permissions' => json_encode([
                'menu-dashboard',
                'menu-pos',
                'menu-inventory',
                'menu-stock-ledger',
                'menu-stock-transfers',
            ]),
        ]);
        $this->userGroupIds[] = (int) $group->user_group_id;

        $user = User::query()->create([
            'user_name' => 'outlet-' . strtolower(Str::random(8)),
            'full_name' => 'Outlet User Test',
            'email' => strtolower(Str::random(8)) . '@example.test',
            'password' => bcrypt('secret'),
            'user_group_id' => (int) $group->user_group_id,
            'location_id' => (int) $location->id,
            'role' => 'staff',
            'status' => 1,
        ]);

        $this->userIds[] = (int) $user->user_id;

        return $user;
    }

    public function test_outlet_user_is_scoped_to_own_location(): void
    {
        $outletA = $this->makeOutlet();
        $outletB = $this->makeOutlet();
        $user = $this->outletUser($outletA);

        $this->actingAs($user);

        $context = app(LocationContext::class);

        $this->assertFalse($context->isGlobal());
        $this->assertTrue($context->isOutletUser());
        $this->assertSame((int) $outletA->id, $context->optionalLocationId());
        $this->assertSame((int) $outletA->id, $context->locationId());

        try {
            $context->assertLocationAccess((int) $outletB->id);
            $this->fail('User outlet seharusnya tidak dapat mengakses outlet lain.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('tidak memiliki akses', $e->getMessage());
        }

        $scoped = $context->scope(ProductStock::query())->whereIn('location_id', [$outletA->id, $outletB->id])->get();
        $this->assertTrue($scoped->every(fn ($row) => (int) $row->location_id === (int) $outletA->id));
    }

    public function test_internal_sale_applies_configurable_tax_rate(): void
    {
        $user = $this->admin();
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(30.0, 40000.0, 90000.0);

        $order = app(InternalSaleService::class)->create([
            'buyer_location_id' => $outlet->id,
            'items' => [['product_id' => $product->id, 'quantity' => 4, 'unit_price' => 50000]],
            'tax_rate' => 11,
            'fulfill' => false,
        ], (int) $user->user_id);
        $this->orderIds[] = (int) $order->id;

        $this->assertSame(11.0, (float) $order->tax_rate);
        $this->assertSame(22000.0, (float) $order->tax_amount);
        $this->assertSame(222000.0, (float) $order->grand_total);
        $this->assertStringStartsWith('FPI-', (string) $order->tax_invoice_no);

        // fulfill=false: stok belum berpindah, dokumen transfer masih draft.
        $transfer = StockTransfer::query()->where('internal_sale_id', $order->id)->first();
        $this->assertNotNull($transfer);
        $this->assertSame(StockTransfer::STATUS_DRAFT, $transfer->status);
        $this->assertFalse(ProductStock::query()->where('product_id', $product->id)->where('location_id', $outlet->id)->exists());
        $this->assertSame(30.0, (float) $product->refresh()->stock_quantity);
    }

    public function test_internal_pricing_falls_back_to_cost_without_price_list(): void
    {
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(10.0, 40000.0, 90000.0);
        $segmentId = CustomerSegment::idForType(CustomerSegment::TYPE_INTERNAL_OUTLET);

        $resolved = app(PricingService::class)->resolveWithSource($product, $segmentId, (int) $outlet->id, 1);

        $this->assertSame(40000.0, (float) $resolved['price']);
        $this->assertSame(PricingService::PRICE_SOURCE_INTERNAL_COST, $resolved['source']);
    }

    public function test_internal_sale_unpaid_settlement_stays_receivable(): void
    {
        $user = $this->admin();
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(20.0, 40000.0, 90000.0);

        $order = app(InternalSaleService::class)->create([
            'buyer_location_id' => $outlet->id,
            'items' => [['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 50000]],
            'settlement_status' => SalesOrder::SETTLEMENT_UNPAID,
            'fulfill' => false,
        ], (int) $user->user_id);
        $this->orderIds[] = (int) $order->id;

        $this->assertSame(SalesOrder::SETTLEMENT_UNPAID, $order->settlement_status);
        $this->assertSame(SalesOrder::PAYMENT_UNPAID, $order->payment_status);
        $this->assertSame(0.0, (float) $order->paid_amount);
        $this->assertSame(100000.0, (float) $order->grand_total);
    }

    public function test_internal_sale_rolls_back_when_warehouse_stock_insufficient(): void
    {
        $user = $this->admin();
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(5.0, 40000.0, 90000.0);

        $ordersBefore = SalesOrder::query()->where('order_type', SalesOrder::TYPE_INTERNAL_SALE)->count();
        $transfersBefore = StockTransfer::query()->where('to_location_id', $outlet->id)->count();

        try {
            app(InternalSaleService::class)->create([
                'buyer_location_id' => $outlet->id,
                'items' => [['product_id' => $product->id, 'quantity' => 10, 'unit_price' => 50000]],
                'fulfill' => true,
            ], (int) $user->user_id);
            $this->fail('Penjualan internal melebihi stok gudang seharusnya gagal.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('tidak mencukupi', $e->getMessage());
        }

        $this->assertSame($ordersBefore, SalesOrder::query()->where('order_type', SalesOrder::TYPE_INTERNAL_SALE)->count());
        $this->assertSame($transfersBefore, StockTransfer::query()->where('to_location_id', $outlet->id)->count());
        $this->assertSame(5.0, (float) $product->refresh()->stock_quantity);
        $this->assertFalse(ProductStock::query()->where('product_id', $product->id)->where('location_id', $outlet->id)->exists());
    }

    public function test_outlet_user_can_request_and_receive_stock_but_cannot_approve(): void
    {
        $admin = $this->admin();
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(40.0, 40000.0, 90000.0);
        $user = $this->outletUser($outlet);

        $this->actingAs($user);

        $transfer = app(StockTransferService::class)->createOutletRequest([
            'to_location_id' => $outlet->id,
            'notes' => 'Permintaan outlet',
            'items' => [['product_id' => $product->id, 'quantity' => 5]],
        ], (int) $user->user_id);

        $this->assertSame(Location::defaultWarehouseId(), (int) $transfer->from_location_id);
        $this->assertSame((int) $outlet->id, (int) $transfer->to_location_id);
        $this->assertSame(StockTransfer::STATUS_DRAFT, $transfer->status);

        $transfer = app(StockTransferService::class)->submit($transfer, (int) $user->user_id);
        $this->assertSame(StockTransfer::STATUS_SUBMITTED, $transfer->status);

        try {
            app(StockTransferService::class)->approve($transfer, (int) $user->user_id);
            $this->fail('Outlet seharusnya tidak dapat menyetujui permintaannya sendiri.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('tidak memiliki akses', $e->getMessage());
        }

        $this->actingAs($admin);
        $transfer = app(StockTransferService::class)->approve($transfer, (int) $admin->user_id);
        $transfer = app(StockTransferService::class)->ship($transfer, (int) $admin->user_id);
        $this->assertSame(StockTransfer::STATUS_IN_TRANSIT, $transfer->status);

        $this->actingAs($user);
        $transfer = app(StockTransferService::class)->receive($transfer, (int) $user->user_id);
        $this->assertSame(StockTransfer::STATUS_RECEIVED, $transfer->status);
        $this->assertSame(5.0, (float) ProductStock::query()->where('product_id', $product->id)->where('location_id', $outlet->id)->value('quantity'));
        $this->assertSame(35.0, (float) ProductStock::query()->where('product_id', $product->id)->where('location_id', Location::defaultWarehouseId())->value('quantity'));
    }

    public function test_admin_can_assign_user_to_outlet_with_staff_role(): void
    {
        $admin = $this->admin();
        $outlet = $this->makeOutlet();
        $session = ['user' => $admin->toArray()];

        $payload = [
            'user_name' => 'outlet-staff-' . strtolower(Str::random(6)),
            'full_name' => 'Staff Outlet Test',
            'email' => strtolower(Str::random(8)) . '@example.test',
            'phone' => '081200000000',
            'user_group_id' => 1,
            'location_id' => (int) $outlet->id,
            'role' => 'staff',
            'status' => 1,
            'password' => 'rahasia123',
            'confirm' => 'rahasia123',
        ];

        $response = $this->actingAs($admin)->withSession($session)->post(route('users.save'), $payload);
        $response->assertOk()->assertJson(['status' => 'success']);

        $user = User::query()->where('user_name', $payload['user_name'])->firstOrFail();
        $this->userIds[] = (int) $user->user_id;

        $this->assertSame((int) $outlet->id, (int) $user->location_id);
        $this->assertSame('staff', $user->role);

        $invalid = $this->actingAs($admin)->withSession($session)->post(route('users.save'), array_merge($payload, [
            'user_name' => $invalidName = 'outlet-admin-' . strtolower(Str::random(6)),
            'email' => strtolower(Str::random(8)) . '@example.test',
            'role' => 'admin',
        ]));
        $invalid->assertOk()->assertJsonPath('status', 'error');
        $this->assertArrayHasKey('role', $invalid->json('error'));
        $this->assertNull(User::query()->where('user_name', $invalidName)->first());

        $created = User::query()->where('user_name', $payload['user_name'])->first();
        $this->assertSame('staff', $created->role);
    }

    public function test_outlet_user_http_flow_respects_menu_permissions(): void
    {
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(25.0, 40000.0, 90000.0);
        $user = $this->outletUser($outlet);

        $session = [
            'user' => array_merge($user->toArray(), [
                'user_group' => [
                    'user_group_id' => (int) $user->user_group_id,
                    'permissions' => json_encode(['menu-stock-transfers', 'menu-pos']),
                ],
            ]),
        ];

        $first = $this->actingAs($user)->withSession($session)->get(route('stock-transfers'));
        $first->assertOk();
        $this->actingAs($user)->withSession($session)->get(route('stock-transfers.add'))->assertOk();

        // Outlet tidak boleh membuka master price list / penjualan internal.
        $this->actingAs($user)->withSession($session)->get(route('price-lists'))->assertRedirect(route('error.denied'));
        $this->actingAs($user)->withSession($session)->get(route('internal-sales'))->assertRedirect(route('error.denied'));

        $response = $this->actingAs($user)->withSession($session)->post(route('stock-transfers.save'), [
            'request_date' => now()->toDateString(),
            'notes' => 'Permintaan via HTTP',
            'product_id' => [$product->id],
            'quantity' => [3],
        ]);
        $response->assertOk()->assertJsonStructure(['success', 'redirect']);

        $transfer = StockTransfer::query()->where('to_location_id', $outlet->id)->latest('id')->firstOrFail();
        $this->assertSame(Location::defaultWarehouseId(), (int) $transfer->from_location_id);
        $this->assertSame(StockTransfer::STATUS_DRAFT, $transfer->status);
        $this->assertSame(3.0, (float) $transfer->items->first()->qty_requested);
    }

    public function test_multi_entity_admin_pages_are_accessible(): void
    {
        $user = $this->admin();
        $session = ['user' => $user->toArray()];

        foreach (['internal-sales', 'stock-transfers', 'locations', 'customer-segments', 'price-lists'] as $name) {
            $response = $this->actingAs($user)->withSession($session)->get(route($name));
            $response->assertStatus(200);
        }

        foreach (['internal-sales.add', 'stock-transfers.add', 'locations.add', 'customer-segments.add', 'price-lists.add'] as $name) {
            $response = $this->actingAs($user)->withSession($session)->get(route($name));
            $response->assertStatus(200);
        }
    }

    public function test_legacy_stock_reconciliation_per_location_matches_consolidated_total(): void
    {
        $warehouseId = Location::defaultWarehouseId();
        $this->assertGreaterThan(0, $warehouseId);

        $sumStocks = (float) DB::table('product_stocks')
            ->join('products', 'products.id', '=', 'product_stocks.product_id')
            ->where('product_stocks.location_id', $warehouseId)
            ->sum('product_stocks.quantity');
        $sumProducts = (float) Product::query()->sum('stock_quantity');

        $this->assertEqualsWithDelta($sumProducts, $sumStocks, 0.0001);
        $this->assertSame(0, StockLedger::query()->whereNull('location_id')->count());
    }

    public function test_stock_adjustment_is_scoped_to_location_and_writes_ledger(): void
    {
        $admin = $this->admin();
        $session = ['user' => $admin->toArray()];
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(10.0, 40000.0, 90000.0);

        // Seed stok di lokasi warehouse dan outlet.
        $warehouseId = Location::defaultWarehouseId();
        DB::table('product_stocks')->updateOrInsert(
            ['product_id' => $product->id, 'location_id' => $warehouseId],
            ['quantity' => 10.0, 'updated_at' => now()]
        );
        DB::table('product_stocks')->updateOrInsert(
            ['product_id' => $product->id, 'location_id' => $outlet->id],
            ['quantity' => 5.0, 'updated_at' => now()]
        );

        // Penyesuaian di outlet: fisik 7 (selisih +2), sistem harus 5.
        $response = $this->actingAs($admin)->withSession($session)->post(route('inventory.adjustments.save'), [
            'location_id' => $outlet->id,
            'type' => 'opname',
            'adjustment_date' => now()->toDateString(),
            'notes' => 'Opname Prioritas 2',
            'items' => [
                ['product_id' => $product->id, 'physical_qty' => 7],
            ],
        ]);
        $response->assertOk()->assertJsonPath('success', __('perfume.success_adjustment'));

        $adjustment = \App\Models\StockAdjustment::query()
            ->where('location_id', $outlet->id)
            ->where('notes', 'Opname Prioritas 2')
            ->firstOrFail();

        $item = $adjustment->items->first();
        $this->assertSame(5.0, (float) $item->system_qty);
        $this->assertSame(7.0, (float) $item->physical_qty);
        $this->assertSame(2.0, (float) $item->diff_qty);

        // Stok warehouse tidak berubah; outlet menjadi 7.
        $this->assertSame(10.0, (float) DB::table('product_stocks')->where('product_id', $product->id)->where('location_id', $warehouseId)->value('quantity'));
        $this->assertSame(7.0, (float) DB::table('product_stocks')->where('product_id', $product->id)->where('location_id', $outlet->id)->value('quantity'));

        // Ledger tercatat dengan location_id outlet.
        $ledger = StockLedger::query()
            ->where('product_id', $product->id)
            ->where('location_id', $outlet->id)
            ->where('reference_id', $adjustment->id)
            ->firstOrFail();
        $this->assertSame(2.0, (float) $ledger->qty_in);
        $this->assertSame(7.0, (float) $ledger->balance_after);

        // Datatable hanya memunculkan penyesuaian di lokasi tsb.
        $data = \App\Models\StockAdjustment::getDataTable(['location_id' => $outlet->id, 'length' => 10]);
        $this->assertTrue($data['records']->every(fn ($r) => (int) $r->location_name !== null && (int) $r->id === (int) $adjustment->id));
    }

    public function test_stock_ledger_and_adjustment_list_respect_location_filter(): void
    {
        $admin = $this->admin();
        $session = ['user' => $admin->toArray()];
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(4.0, 40000.0, 90000.0);

        // Buat satu penyesuaian di warehouse dan satu di outlet.
        foreach ([Location::defaultWarehouseId(), $outlet->id] as $locId) {
            $response = $this->actingAs($admin)->withSession($session)->post(route('inventory.adjustments.save'), [
                'location_id' => $locId,
                'type' => 'correction',
                'adjustment_date' => now()->toDateString(),
                'items' => [
                    ['product_id' => $product->id, 'physical_qty' => 2],
                ],
            ]);
            $response->assertOk();
        }

        // Filter datatable ledger per lokasi.
        $json = $this->actingAs($admin)->withSession($session)->get(
            route('inventory.stock-ledger.datatables') . '?location_id=' . $outlet->id . '&product_id=' . $product->id
        )->assertOk()->json();

        $this->assertArrayHasKey('data', $json);
        $this->assertNotCount(0, $json['data']);
        // Semua baris milik lokasi outlet.
        $outletLedgerIds = StockLedger::query()
            ->where('location_id', $outlet->id)
            ->where('product_id', $product->id)
            ->pluck('id')
            ->all();
        foreach ($json['data'] as $row) {
            $this->assertContains((int) $row['id'], $outletLedgerIds);
        }

        // Filter datatable adjustment per lokasi.
        $adjJson = $this->actingAs($admin)->withSession($session)->get(
            route('inventory.adjustments.datatables') . '?location_id=' . $outlet->id
        )->assertOk()->json();

        $this->assertNotCount(0, $adjJson['data']);
        foreach ($adjJson['data'] as $row) {
            $this->assertSame($outlet->name, $row['location_name']);
        }
    }

    public function test_report_pages_render_location_filter_for_global_and_scoped_users(): void
    {
        $admin = $this->admin();
        $session = ['user' => $admin->toArray()];
        $outlet = $this->makeOutlet();

        // Halaman laporan menampilkan pilihan lokasi & nilai isGlobal=true untuk admin.
        foreach (['profit_loss', 'best_sellers', 'cash_flow', 'stock_audit'] as $page) {
            $html = $this->actingAs($admin)->withSession($session)->get(route("perfume.reports.$page"))
                ->assertOk()->getContent();

            $this->assertStringContainsString('name="location_id"', $html);
            $this->assertStringContainsString('Semua Lokasi (Konsolidasi)', $html);
            $this->assertStringContainsString(e($outlet->name), $html);
        }

        // Filter laporan per lokasi benar-benar menscope data.
        $product = $this->makeProduct(10.0, 40000.0, 90000.0);
        DB::table('product_stocks')->updateOrInsert(
            ['product_id' => $product->id, 'location_id' => $outlet->id],
            ['quantity' => 3.0, 'updated_at' => now()]
        );

        $audit = app(ReportService::class)->getStockMovementAuditReport(now()->toDateString(), now()->toDateString(), null, (int) $outlet->id);
        $this->assertArrayHasKey('summary', $audit);
        $this->assertArrayHasKey('records', $audit);
        $this->assertTrue($audit['records']->every(fn ($r) => (int) $r->location_id === (int) $outlet->id));
    }

    public function test_outlet_user_report_and_ledger_are_scoped_without_global_option(): void
    {
        $outlet = $this->makeOutlet();
        $user = $this->outletUser($outlet);
        $session = [
            'user' => array_merge($user->toArray(), [
                'user_group' => [
                    'user_group_id' => (int) $user->user_group_id,
                    'permissions' => json_encode(['menu-inventory', 'menu-reports', 'menu-pos']),
                ],
            ]),
        ];

        // User outlet tidak boleh memilih lokasi lain; halaman tidak punya opsi "Semua Lokasi".
        $html = $this->actingAs($user)->withSession($session)->get(route('perfume.reports.profit_loss'))
            ->assertOk()->getContent();
        $this->assertStringNotContainsString('Semua Lokasi (Konsolidasi)', $html);
        $this->assertStringContainsString('disabled', $html);

        // Datatable ledger & adjustment otomatis ter-scope ke lokasi outlet.
        $json = $this->actingAs($user)->withSession($session)->get(route('inventory.stock-ledger.datatables'))
            ->assertOk()->json();
        $this->assertArrayHasKey('data', $json);

        $adjJson = $this->actingAs($user)->withSession($session)->get(route('inventory.adjustments.datatables'))
            ->assertOk()->json();
        $this->assertArrayHasKey('data', $adjJson);
    }
}
