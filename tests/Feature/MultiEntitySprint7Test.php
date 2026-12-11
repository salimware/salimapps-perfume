<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerSegment;
use App\Models\DocumentApproval;
use App\Models\GoodsReceipt;
use App\Models\InterEntityPayment;
use App\Models\InternalSaleDraft;
use App\Models\Location;
use App\Models\PosCart;
use App\Models\PriceList;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\StockLedger;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Services\InterEntitySettlementService;
use App\Services\DocumentApprovalService;
use App\Services\InternalSaleService;
use App\Services\LocationContext;
use App\Services\PricingService;
use App\Services\PurchasingService;
use App\Services\ReportService;
use App\Services\StockTransferService;
use App\Services\WholesaleService;
use Illuminate\Support\Facades\Crypt;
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

    /** @var list<int> */
    private array $supplierIds = [];

    /** @var list<int> */
    private array $poIds = [];

    /** @var list<int> */
    private array $grnIds = [];

    protected function tearDown(): void
    {
        if ($this->grnIds !== []) {
            DocumentApproval::query()
                ->where('document_type', DocumentApproval::TYPE_GOODS_RECEIPT)
                ->whereIn('document_id', $this->grnIds)
                ->delete();
            \App\Models\PayablePayment::query()->whereIn('goods_receipt_id', $this->grnIds)->delete();
            \App\Models\GoodsReceiptItem::query()->whereIn('goods_receipt_id', $this->grnIds)->delete();
            \App\Models\StockLedger::query()
                ->where('reference_type', \App\Services\InventoryService::REF_PURCHASE_RECEIVE)
                ->whereIn('reference_id', $this->grnIds)
                ->delete();
            \App\Models\GoodsReceipt::query()->whereIn('id', $this->grnIds)->delete();
            $this->grnIds = [];
        }

        if ($this->poIds !== []) {
            DocumentApproval::query()
                ->where('document_type', DocumentApproval::TYPE_PURCHASE_ORDER)
                ->whereIn('document_id', $this->poIds)
                ->delete();
            \App\Models\PurchaseOrderItem::query()->whereIn('purchase_order_id', $this->poIds)->delete();
            \App\Models\PurchaseOrder::query()->whereIn('id', $this->poIds)->delete();
            $this->poIds = [];
        }

        if ($this->userIds !== []) {
            PosCart::query()->whereIn('user_id', $this->userIds)->delete();
            DB::table('user_locations')->whereIn('user_id', $this->userIds)->delete();
            User::query()->whereIn('user_id', $this->userIds)->delete();
            $this->userIds = [];
        }

        if ($this->userGroupIds !== []) {
            \App\Models\UserGroup::query()->whereIn('user_group_id', $this->userGroupIds)->delete();
            $this->userGroupIds = [];
        }

        if ($this->orderIds !== []) {
            InterEntityPayment::query()->whereIn('sales_order_id', $this->orderIds)->delete();
            StockTransfer::query()->whereIn('internal_sale_id', $this->orderIds)->delete();
            StockTransferItem::query()->whereIn('product_id', $this->productIds)->delete();
            SalesOrderItem::query()->whereIn('sales_order_id', $this->orderIds)->delete();
            SalesOrder::query()->whereIn('id', $this->orderIds)->delete();
            $this->orderIds = [];
        }

        if ($this->productIds !== []) {
            StockLedger::query()->whereIn('product_id', $this->productIds)->delete();

            // Dokumen penyesuaian yang dibuat test wajib ikut dibersihkan beserta
            // item dan baris approval pusatnya. Tanpa ini, setelah produk uji
            // dihapus, item penyesuaian menjadi yatim (product_id hilang) dan
            // memunculkan nama produk "-" di inbox approval.
            $adjustmentIds = \App\Models\StockAdjustmentItem::query()
                ->whereIn('product_id', $this->productIds)
                ->pluck('adjustment_id')
                ->unique()
                ->all();

            if ($adjustmentIds !== []) {
                DocumentApproval::query()
                    ->where('document_type', DocumentApproval::TYPE_STOCK_ADJUSTMENT)
                    ->whereIn('document_id', $adjustmentIds)
                    ->delete();
                \App\Models\StockAdjustmentItem::query()->whereIn('adjustment_id', $adjustmentIds)->delete();
                \App\Models\StockAdjustment::query()->whereIn('id', $adjustmentIds)->delete();
            }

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
                DocumentApproval::query()
                    ->where('document_type', DocumentApproval::TYPE_STOCK_TRANSFER)
                    ->whereIn('document_id', $transferIds)
                    ->delete();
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

        if ($this->supplierIds !== []) {
            \App\Models\PurchaseOrderItem::query()
                ->whereIn('purchase_order_id', \App\Models\PurchaseOrder::query()->whereIn('supplier_id', $this->supplierIds)->pluck('id')->all())
                ->delete();
            \App\Models\PurchaseOrder::query()->whereIn('supplier_id', $this->supplierIds)->delete();
            Supplier::query()->whereIn('id', $this->supplierIds)->delete();
            $this->supplierIds = [];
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

    private function makeSupplier(array $attributes = []): Supplier
    {
        $code = 'TEST-SUP-' . strtoupper(Str::random(6));

        $supplier = Supplier::query()->create(array_merge([
            'supplier_code' => $code,
            'name' => 'Supplier ' . $code,
            'category' => 'importer',
            'contact_person' => 'Bpk. Test',
            'phone' => '0811' . random_int(100000, 999999),
            'email' => strtolower($code) . '@supplier.test',
            'address' => 'Jl. Pergudangan Test',
            'payment_terms_days' => 30,
            'current_debt' => 0.0,
            'is_active' => true,
        ], $attributes));

        $this->supplierIds[] = (int) $supplier->id;

        return $supplier;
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

        // Pembatalan hanya boleh untuk faktur yang belum menerima pembayaran/kliring.
        $order = app(InternalSaleService::class)->create([
            'buyer_location_id' => $outlet->id,
            'items' => [['product_id' => $product->id, 'quantity' => 5, 'unit_price' => 50000]],
            'settlement_status' => SalesOrder::SETTLEMENT_UNPAID,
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

    /**
     * Admin sementara untuk pengujian impersonasi agar tidak bergantung pada
     * data pengguna yang sedang dipakai (grup 1 = akses lintas menu).
     */
    private function makeAdmin(): User
    {
        $user = User::query()->create([
            'user_name' => 'admin-test-' . strtolower(Str::random(8)),
            'full_name' => 'Admin Impersonation Test',
            'email' => strtolower(Str::random(8)) . '@example.test',
            'password' => bcrypt('secret'),
            'user_group_id' => 1,
            'role' => 'admin',
            'status' => 1,
        ]);

        $this->userIds[] = (int) $user->user_id;

        return $user;
    }

    /**
     * @param  list<Location>  $locations
     */
    private function supervisorUser(array $locations): User
    {
        $group = \App\Models\UserGroup::query()->create([
            'user_group_name' => 'Test Supervisor ' . strtolower(Str::random(6)),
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
            'user_name' => 'supervisor-' . strtolower(Str::random(8)),
            'full_name' => 'Supervisor Multi Outlet Test',
            'email' => strtolower(Str::random(8)) . '@example.test',
            'password' => bcrypt('secret'),
            'user_group_id' => (int) $group->user_group_id,
            'location_id' => (int) $locations[0]->id,
            'role' => 'staff',
            'status' => 1,
        ]);

        $user->syncLocations(array_map(fn (Location $location) => (int) $location->id, $locations));
        $user->save();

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

    public function test_supervisor_can_be_assigned_multiple_outlets(): void
    {
        $admin = $this->admin();
        $outletA = $this->makeOutlet();
        $outletB = $this->makeOutlet();
        $session = ['user' => $admin->toArray()];

        $payload = [
            'user_name' => 'supervisor-' . strtolower(Str::random(6)),
            'full_name' => 'Supervisor Multi Outlet',
            'email' => strtolower(Str::random(8)) . '@example.test',
            'phone' => '081200000001',
            'user_group_id' => 1,
            'location_ids' => [(int) $outletA->id, (int) $outletB->id],
            'role' => 'staff',
            'status' => 1,
            'password' => 'rahasia123',
            'confirm' => 'rahasia123',
        ];

        $response = $this->actingAs($admin)->withSession($session)->post(route('users.save'), $payload);
        $response->assertOk()->assertJson(['status' => 'success']);

        $user = User::query()->where('user_name', $payload['user_name'])->firstOrFail();
        $this->userIds[] = (int) $user->user_id;

        $this->assertSame([(int) $outletA->id, (int) $outletB->id], $user->accessibleLocationIds());
        $this->assertSame((int) $outletA->id, (int) $user->location_id);
        $this->assertSame(2, DB::table('user_locations')->where('user_id', (int) $user->user_id)->count());

        // Edit: ganti daftar lokasi menjadi hanya outlet B.
        $editPayload = array_merge($payload, [
            'primary_key' => Crypt::encryptString((string) $user->user_id),
            'location_ids' => [(int) $outletB->id],
            'password' => '',
            'confirm' => '',
        ]);

        $this->actingAs($admin)->withSession($session)->post(route('users.save'), $editPayload)
            ->assertOk()->assertJson(['status' => 'success']);

        $user->refresh();
        $this->assertSame([(int) $outletB->id], $user->accessibleLocationIds());
        $this->assertSame((int) $outletB->id, (int) $user->location_id);
    }

    public function test_supervisor_multi_outlet_scope_covers_all_linked_outlets_only(): void
    {
        $admin = $this->admin();
        $session = ['user' => $admin->toArray()];
        $outletA = $this->makeOutlet();
        $outletB = $this->makeOutlet();
        $outletC = $this->makeOutlet();
        $product = $this->makeProduct(20.0, 40000.0, 90000.0);
        $token = Str::upper(Str::random(8));

        foreach (['A' => $outletA, 'B' => $outletB, 'C' => $outletC] as $suffix => $outlet) {
            $this->actingAs($admin)->withSession($session)->post(route('inventory.adjustments.save'), [
                'scope' => 'outlet',
                'location_id' => $outlet->id,
                'type' => 'opname',
                'adjustment_date' => now()->toDateString(),
                'notes' => 'Supervisor-' . $suffix . '-' . $token,
                'items' => [
                    ['product_id' => $product->id, 'physical_qty' => 5],
                ],
            ])->assertOk();
        }

        $supervisor = $this->supervisorUser([$outletA, $outletB]);
        $supervisorSession = [
            'user' => array_merge($supervisor->toArray(), [
                'user_group' => [
                    'user_group_id' => (int) $supervisor->user_group_id,
                    'permissions' => json_encode(['menu-inventory', 'menu-reports', 'menu-pos']),
                ],
            ]),
        ];

        $context = app(LocationContext::class);
        $this->actingAs($supervisor)->withSession($supervisorSession);

        $this->assertFalse($context->isGlobal());
        $this->assertTrue($context->isOutletUser());
        $this->assertSame(
            [(int) $outletA->id, (int) $outletB->id],
            $context->visibleLocationIds()
        );

        $url = route('inventory.adjustments.datatables') . '?' . http_build_query([
            'scope' => 'outlet',
            'search' => ['value' => $token],
            'length' => 50,
        ]);

        $json = $this->actingAs($supervisor)->withSession($supervisorSession)
            ->getJson($url)->assertOk()->json();

        $names = collect($json['data'])->pluck('location_name')->unique()->sort()->values()->all();
        $expected = collect([$outletA->name, $outletB->name])->sort()->values()->all();

        $this->assertSame($expected, $names);
        $this->assertNotContains($outletC->name, $names);
    }

    public function test_admin_can_impersonate_active_user_and_return(): void
    {
        $admin = $this->makeAdmin();
        $adminSession = ['user' => $admin->toArray()];
        $target = $this->outletUser($this->makeOutlet());

        $rows = $this->actingAs($admin)->withSession($adminSession)
            ->getJson(route('users.datatables') . '?draw=1&start=0&length=100')
            ->assertOk()->json('data');

        $targetRow = collect($rows)->firstWhere('user_id', (int) $target->user_id);
        $adminRow = collect($rows)->firstWhere('user_id', (int) $admin->user_id);

        $this->assertNotNull($targetRow);
        $this->assertTrue((bool) $targetRow['can_impersonate']);
        $this->assertFalse((bool) ($adminRow['can_impersonate'] ?? false));

        $response = $this->actingAs($admin)->withSession($adminSession)->post(route('users.impersonate'), [
            'primary_key' => Crypt::encryptString((string) $target->user_id),
        ]);

        $response->assertOk()->assertJson(['status' => 'success']);
        $response->assertSessionHas('impersonator_id', (int) $admin->user_id);
        $response->assertSessionHas('user', fn ($user) => (int) $user['user_id'] === (int) $target->user_id);

        $this->actingAs($target)->withSession([
            'user' => $target->toArray(),
            'impersonator_id' => (int) $admin->user_id,
        ])->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee('has-impersonation-banner', false)
            ->assertSee('impersonation-banner', false)
            ->assertSee(__('user.text_impersonation_mode'))
            ->assertSee(__('user.text_stop_impersonate'));

        $stop = $this->actingAs($target)->withSession([
            'user' => $target->toArray(),
            'impersonator_id' => (int) $admin->user_id,
        ])->post(route('users.impersonate.stop'));

        $stop->assertRedirect(route('users'));
        $stop->assertSessionMissing('impersonator_id');
        $stop->assertSessionHas('user', fn ($user) => (int) $user['user_id'] === (int) $admin->user_id);
    }

    public function test_impersonation_rejects_self_inactive_and_non_admin(): void
    {
        $admin = $this->makeAdmin();
        $adminSession = ['user' => $admin->toArray()];

        // Tidak boleh masuk sebagai akun sendiri.
        $this->actingAs($admin)->withSession($adminSession)->post(route('users.impersonate'), [
            'primary_key' => Crypt::encryptString((string) $admin->user_id),
        ])->assertStatus(422)->assertJson(['status' => 'error']);

        // Pengguna nonaktif tidak boleh di-impersonasi.
        $inactive = $this->outletUser($this->makeOutlet());
        $inactive->status = 0;
        $inactive->save();

        $this->actingAs($admin)->withSession($adminSession)->post(route('users.impersonate'), [
            'primary_key' => Crypt::encryptString((string) $inactive->user_id),
        ])->assertStatus(422)->assertJson(['status' => 'error']);

        // Staf dengan akses menu pengguna tetap tidak boleh melakukan impersonasi.
        $permissions = json_encode(['menu-dashboard', 'menu-user']);
        $group = \App\Models\UserGroup::query()->create([
            'user_group_name' => 'Test User Admin ' . strtolower(Str::random(6)),
            'permissions' => $permissions,
        ]);
        $this->userGroupIds[] = (int) $group->user_group_id;

        $staff = User::query()->create([
            'user_name' => 'staff-admin-' . strtolower(Str::random(8)),
            'full_name' => 'Staff Menu User Test',
            'email' => strtolower(Str::random(8)) . '@example.test',
            'password' => bcrypt('secret'),
            'user_group_id' => (int) $group->user_group_id,
            'role' => 'staff',
            'status' => 1,
        ]);
        $this->userIds[] = (int) $staff->user_id;

        $staffSession = [
            'user' => array_merge($staff->toArray(), [
                'user_group' => [
                    'user_group_id' => (int) $group->user_group_id,
                    'permissions' => $permissions,
                ],
            ]),
        ];

        $this->actingAs($staff)->withSession($staffSession)->post(route('users.impersonate'), [
            'primary_key' => Crypt::encryptString((string) $admin->user_id),
        ])->assertStatus(403)->assertJson(['status' => 'error']);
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

    public function test_pos_page_shows_store_info_of_logged_in_user(): void
    {
        $outlet = $this->makeOutlet();
        $user = $this->outletUser($outlet);

        $session = [
            'user' => array_merge($user->toArray(), [
                'user_group' => [
                    'user_group_id' => (int) $user->user_group_id,
                    'permissions' => json_encode(['menu-pos']),
                ],
            ]),
        ];

        $this->actingAs($user)->withSession($session)->get(route('pos.index'))
            ->assertOk()
            ->assertSee('id="badge-pos-store"', false)
            ->assertSee('id="btn-add-customer"', false)
            ->assertSee('id="modal-add-customer"', false)
            ->assertSee(__('perfume.text_store') . ': ' . $outlet->name)
            ->assertSee('(' . $outlet->code . ')');
    }

    public function test_pos_can_add_customer_from_quick_form(): void
    {
        $outlet = $this->makeOutlet();
        $user = $this->outletUser($outlet);

        $session = [
            'user' => array_merge($user->toArray(), [
                'user_group' => [
                    'user_group_id' => (int) $user->user_group_id,
                    'permissions' => json_encode(['menu-pos']),
                ],
            ]),
        ];

        $payload = [
            'customer_name' => 'Pelanggan POS ' . Str::random(6),
            'phone' => '0812999' . random_int(1000, 9999),
            'email' => strtolower(Str::random(6)) . '@example.test',
            'address' => 'Jl. Uji POS',
        ];

        $response = $this->actingAs($user)->withSession($session)
            ->post(route('pos.customers.save'), $payload);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('customer.customer_name', $payload['customer_name'])
            ->assertJsonPath('customer.phone', $payload['phone']);

        $customerId = (int) $response->json('customer.customer_id');
        $this->customerIds[] = $customerId;

        $this->assertDatabaseHas('customers', [
            'customer_id' => $customerId,
            'customer_name' => $payload['customer_name'],
            'customer_type' => 'retail',
            'status' => 1,
        ]);

        // Opsi pelanggan di POS membawa avatar (inisial/thumbnail) via data-content.
        $this->actingAs($user)->withSession($session)->get(route('pos.index'))
            ->assertOk()
            ->assertSee('data-content=', false)
            ->assertSee('pos-customer-avatar', false)
            ->assertSee($payload['customer_name'], false);

        // Nama pelanggan wajib diisi.
        $this->actingAs($user)->withSession($session)
            ->post(route('pos.customers.save'), ['customer_name' => ''])
            ->assertStatus(422)
            ->assertJsonPath('status', 'error');
    }

    public function test_pos_customer_search_filters_active_customers_server_side(): void
    {
        $outlet = $this->makeOutlet();
        $user = $this->outletUser($outlet);

        $session = [
            'user' => array_merge($user->toArray(), [
                'user_group' => [
                    'user_group_id' => (int) $user->user_group_id,
                    'permissions' => json_encode(['menu-pos']),
                ],
            ]),
        ];

        $keyword = 'Wangi Cari ' . Str::random(6);
        $active = $this->makeCustomer([
            'customer_name' => $keyword,
            'customer_type' => 'retail',
            'status' => 1,
            'phone' => '0812988' . random_int(1000, 9999),
        ]);
        $inactive = $this->makeCustomer([
            'customer_name' => 'Wangi Nonaktif ' . Str::random(6),
            'customer_type' => 'retail',
            'status' => 0,
        ]);

        // Pencarian hanya mengembalikan pelanggan aktif yang cocok.
        $res = $this->actingAs($user)->withSession($session)
            ->getJson(route('pos.customers.search', ['q' => $keyword]))
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $ids = collect($res->json('results'))->pluck('id')->all();
        $this->assertContains((int) $active->customer_id, $ids);
        $this->assertNotContains((int) $inactive->customer_id, $ids);

        // Setiap hasil membawa value + content (avatar) untuk bootstrap-select.
        foreach ($res->json('results') as $row) {
            $this->assertArrayHasKey('value', $row);
            $this->assertArrayHasKey('content', $row);
            $this->assertStringContainsString('pos-customer-avatar', $row['content']);
        }

        // Muat pelanggan spesifik dari draft (termasuk yang nonaktif) via customer_id.
        $this->actingAs($user)->withSession($session)
            ->getJson(route('pos.customers.search', ['customer_id' => $inactive->customer_id]))
            ->assertOk()
            ->assertJsonPath('results.0.id', $inactive->customer_id);
    }

    public function test_pos_index_shows_new_customer_within_recent_subset(): void
    {
        $outlet = $this->makeOutlet();
        $user = $this->outletUser($outlet);

        $session = [
            'user' => array_merge($user->toArray(), [
                'user_group' => [
                    'user_group_id' => (int) $user->user_group_id,
                    'permissions' => json_encode(['menu-pos']),
                ],
            ]),
        ];

        // Pelanggan terbaru (customer_id tertinggi) tetap tampil di dropdown awal.
        $latest = $this->makeCustomer([
            'customer_name' => 'Pelanggan Terbaru ' . Str::random(6),
            'status' => 1,
        ]);

        $this->actingAs($user)->withSession($session)
            ->get(route('pos.index'))
            ->assertOk()
            ->assertSee($latest->customer_name, false)
            ->assertSee('pos-customer-avatar', false);
    }

    public function test_pos_search_returns_raw_product_name_for_client_escaping(): void
    {
        $outlet = $this->makeOutlet();
        $user = $this->outletUser($outlet);

        $session = [
            'user' => array_merge($user->toArray(), [
                'user_group' => [
                    'user_group_id' => (int) $user->user_group_id,
                    'permissions' => json_encode(['menu-pos']),
                ],
            ]),
        ];

        $product = $this->makeProduct();
        $product->update(['name' => 'English Pear & Freesia (Luzi)']);

        $response = $this->actingAs($user)->withSession($session)
            ->getJson(route('pos.search', ['q' => 'English Pear']))
            ->assertOk();

        $match = collect($response->json('results'))->firstWhere('id', (int) $product->id);

        $this->assertNotNull($match);
        // JSON harus berisi teks mentah; escaping dilakukan sekali oleh JS klien.
        $this->assertSame('English Pear & Freesia (Luzi)', $match['name']);
        $this->assertStringNotContainsString('&amp;', (string) $match['name']);
    }

    public function test_pos_cart_draft_is_saved_and_restored(): void
    {
        $outlet = $this->makeOutlet();
        $user = $this->outletUser($outlet);

        $session = [
            'user' => array_merge($user->toArray(), [
                'user_group' => [
                    'user_group_id' => (int) $user->user_group_id,
                    'permissions' => json_encode(['menu-pos']),
                ],
            ]),
        ];

        $directItem = [
            'item_type' => 'direct_product',
            'product_id' => 999999,
            'product_code' => 'DRAFT-01',
            'product_name' => 'Produk Draft POS',
            'unit_symbol' => 'pcs',
            'quantity' => 2,
            'unit_price' => 15000,
            'discount_amount' => 0,
        ];

        $blendItem = [
            'item_type' => 'custom_blend',
            'product_id' => null,
            'product_name' => 'Racikan Draft POS',
            'unit_symbol' => 'pcs',
            'quantity' => 1,
            'unit_price' => 50000,
            'discount_amount' => 0,
            'bibit_id' => 101,
            'bottle_id' => 102,
            'solvent_id' => 103,
            'bottle_capacity' => 30,
            'ratio' => 'standard',
            'bottle_label' => 'Racikan 30ml',
        ];

        $heldItem = array_merge($directItem, ['product_name' => 'Nota Ditahan POS']);

        $this->actingAs($user)->withSession($session)->postJson(route('pos.cart.save'), [
            'items' => [$directItem, $blendItem],
            'held_items' => [$heldItem],
            'customer_id' => null,
            'discount_amount' => 5000,
            'notes' => 'Catatan draft kasir',
        ])
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('item_count', 2)
            ->assertJsonPath('held_count', 1);

        $this->assertDatabaseHas('pos_carts', [
            'user_id' => (int) $user->user_id,
            'location_id' => (int) $outlet->id,
            'discount_amount' => 5000,
        ]);

        $this->actingAs($user)->withSession($session)->getJson(route('pos.cart.state'))
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(2, 'items')
            ->assertJsonCount(1, 'held_items')
            ->assertJsonPath('items.1.product_name', 'Racikan Draft POS')
            ->assertJsonPath('items.1.bottle_capacity', 30)
            ->assertJsonPath('held_items.0.product_name', 'Nota Ditahan POS')
            ->assertJsonPath('discount_amount', 5000)
            ->assertJsonPath('notes', 'Catatan draft kasir');

        // Keranjang kosong (setelah checkout / dibersihkan) menghapus draft.
        $this->actingAs($user)->withSession($session)->postJson(route('pos.cart.save'), [
            'items' => [],
            'held_items' => [],
        ])
            ->assertOk()
            ->assertJsonPath('item_count', 0)
            ->assertJsonPath('held_count', 0);

        $this->assertDatabaseMissing('pos_carts', [
            'user_id' => (int) $user->user_id,
            'location_id' => (int) $outlet->id,
        ]);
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
        $response->assertOk()->assertJsonPath('success', __('perfume.success_adjustment_submitted'));

        $adjustment = \App\Models\StockAdjustment::query()
            ->where('location_id', $outlet->id)
            ->where('notes', 'Opname Prioritas 2')
            ->firstOrFail();

        // Sebelum approval stok belum berubah dan belum ada ledger.
        $this->assertSame(\App\Models\StockAdjustment::STATUS_PENDING, $adjustment->status);
        $this->assertSame(5.0, (float) DB::table('product_stocks')->where('product_id', $product->id)->where('location_id', $outlet->id)->value('quantity'));
        $this->assertSame(0, StockLedger::query()->where('reference_id', $adjustment->id)->count());

        $this->actingAs($admin)->withSession($session)
            ->postJson(route('inventory.adjustments.approvals.approve', $adjustment->id))
            ->assertOk()
            ->assertJsonPath('status', \App\Models\StockAdjustment::STATUS_APPROVED);

        $adjustment->refresh();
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

            // Setujui agar mutasi stok (kartu stok) terbentuk.
            $adjustment = \App\Models\StockAdjustment::query()->latest('id')->firstOrFail();
            $this->actingAs($admin)->withSession($session)
                ->postJson(route('inventory.adjustments.approvals.approve', $adjustment->id))
                ->assertOk();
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
            $this->assertStringContainsString(__('perfume.text_all_locations'), $html);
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
        $this->assertStringNotContainsString(__('perfume.text_all_locations'), $html);
        $this->assertStringContainsString('disabled', $html);

        // Datatable ledger & adjustment otomatis ter-scope ke lokasi outlet.
        $json = $this->actingAs($user)->withSession($session)->get(route('inventory.stock-ledger.datatables'))
            ->assertOk()->json();
        $this->assertArrayHasKey('data', $json);

        $adjJson = $this->actingAs($user)->withSession($session)->get(route('inventory.adjustments.datatables'))
            ->assertOk()->json();
        $this->assertArrayHasKey('data', $adjJson);
    }

    public function test_customer_segment_mapping_is_saved_and_defaulted_from_customer_type(): void
    {
        $admin = $this->admin();
        $session = ['user' => $admin->toArray()];
        $wholesaleSegmentId = CustomerSegment::idForType(CustomerSegment::TYPE_WHOLESALE);
        $this->assertNotNull($wholesaleSegmentId);

        // 1. Segmen eksplisit tersimpan apa adanya.
        $this->actingAs($admin)->withSession($session)->postJson(route('customers.save'), [
            'customer_name' => 'Pelanggan Segmen Eksplisit',
            'customer_type' => 'grosir',
            'segment_id' => $wholesaleSegmentId,
            'phone' => '081200000001',
            'status' => 1,
        ])->assertOk()->assertJsonPath('status', 'success');

        $explicit = Customer::query()->where('customer_name', 'Pelanggan Segmen Eksplisit')->firstOrFail();
        $this->customerIds[] = (int) $explicit->customer_id;
        $this->assertSame((int) $wholesaleSegmentId, (int) $explicit->segment_id);

        // 2. Segmen kosong -> default dari tipe pelanggan lama.
        $this->actingAs($admin)->withSession($session)->postJson(route('customers.save'), [
            'customer_name' => 'Pelanggan Segmen Default',
            'customer_type' => 'reseller',
            'phone' => '081200000002',
            'status' => 1,
        ])->assertOk()->assertJsonPath('status', 'success');

        $defaulted = Customer::query()->where('customer_name', 'Pelanggan Segmen Default')->firstOrFail();
        $this->customerIds[] = (int) $defaulted->customer_id;
        $this->assertSame(
            (int) CustomerSegment::idForType(CustomerSegment::TYPE_RESELLER),
            (int) $defaulted->segment_id
        );

        // 3. Datatable pelanggan memuat kolom segmen.
        $json = $this->actingAs($admin)->withSession($session)
            ->get(route('customers.datatables') . '?search=Pelanggan Segmen Eksplisit&length=10')
            ->assertOk()->json();

        $this->assertArrayHasKey('data', $json);
        $this->assertNotCount(0, $json['data']);
        $this->assertArrayHasKey('segment_name', $json['data'][0]);
        $this->assertNotSame('-', $json['data'][0]['segment_name']);

        // 4. Update tanpa mengirim segmen/tipe tidak menghapus data lama.
        $this->actingAs($admin)->withSession($session)->postJson(route('customers.save'), [
            'primary_key' => Crypt::encryptString((string) $explicit->customer_id),
            'customer_name' => 'Pelanggan Segmen Eksplisit Diubah',
            'phone' => '081200000003',
            'status' => 1,
        ])->assertOk()->assertJsonPath('status', 'success');

        $explicit->refresh();
        $this->assertSame('Pelanggan Segmen Eksplisit Diubah', $explicit->customer_name);
        $this->assertSame((int) $wholesaleSegmentId, (int) $explicit->segment_id);
        $this->assertSame('grosir', (string) $explicit->customer_type);
    }

    public function test_purchase_orders_and_goods_receipts_are_restricted_to_warehouse_locations(): void
    {
        $outlet = $this->makeOutlet();
        $outletUser = $this->outletUser($outlet);
        $supplier = $this->makeSupplier();
        $product = $this->makeProduct(10.0, 40000.0, 90000.0);

        $this->actingAs($outletUser);

        /** @var PurchasingService $purchasing */
        $purchasing = app(PurchasingService::class);

        // 1. Outlet tidak boleh membuat PO ke supplier.
        try {
            $purchasing->createPurchaseOrder([
                'supplier_id' => $supplier->id,
                'location_id' => $outlet->id,
                'po_date' => now()->toDateString(),
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 1, 'unit_cost' => 40000.0],
                ],
            ], (int) $outletUser->user_id);

            $this->fail('PO dari lokasi outlet seharusnya ditolak.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('hanya dapat dilakukan pada lokasi gudang', $e->getMessage());
        }

        $this->assertSame(
            0,
            \App\Models\PurchaseOrder::query()->where('supplier_id', $supplier->id)->count()
        );

        // 2. Outlet juga tidak boleh membuat GRN.
        try {
            $purchasing->createGoodsReceipt([
                'supplier_id' => $supplier->id,
                'location_id' => $outlet->id,
                'receipt_date' => now()->toDateString(),
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 1, 'unit_cost' => 40000.0],
                ],
            ], (int) $outletUser->user_id);

            $this->fail('GRN dari lokasi outlet seharusnya ditolak.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('hanya dapat dilakukan pada lokasi gudang', $e->getMessage());
        }

        // 3. Halaman form PO/GRN tidak dapat diakses outlet karena menu purchasing
        //    sengaja tidak diberikan ke grup outlet (ditolak di middleware permission).
        $session = [
            'user' => array_merge($outletUser->toArray(), [
                'user_group' => [
                    'user_group_id' => (int) $outletUser->user_group_id,
                    'permissions' => json_encode(['menu-inventory']),
                ],
            ]),
        ];

        $this->actingAs($outletUser)->withSession($session)
            ->get(route('purchasing.order.add'))
            ->assertRedirect(route('error.denied'));

        $this->actingAs($outletUser)->withSession($session)
            ->get(route('purchasing.receipt.add'))
            ->assertRedirect(route('error.denied'));

        // 3b. Bahkan bila outlet diberi menu-purchasing, guard gudang tetap menolak
        //     dan mengalihkan form ke halaman daftar (bukan error 500).
        //     Permission diubah di DB karena RefreshSessionMiddleware memuat ulang
        //     grup pengguna dari database pada setiap request.
        \App\Models\UserGroup::query()
            ->whereKey((int) $outletUser->user_group_id)
            ->update(['permissions' => json_encode(['menu-inventory', 'menu-purchasing'])]);

        $this->actingAs($outletUser)->withSession($session)
            ->get(route('purchasing.order.add'))
            ->assertRedirect(route('purchasing.orders'));

        $this->actingAs($outletUser)->withSession($session)
            ->get(route('purchasing.receipt.add'))
            ->assertRedirect(route('purchasing.receipts'));

        // 4. User global (admin) tetap bisa membuat PO di gudang default.
        $admin = $this->admin();
        $this->actingAs($admin);
        $po = app(PurchasingService::class)->createPurchaseOrder([
            'supplier_id' => $supplier->id,
            'po_date' => now()->toDateString(),
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1, 'unit_cost' => 40000.0],
            ],
        ], (int) $admin->user_id);

        $this->assertSame((int) Location::defaultWarehouseId(), (int) $po->location_id);
    }

    public function test_internal_sale_unpaid_settlement_progresses_to_paid(): void
    {
        $admin = $this->admin();
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(100.0, 40000.0, 90000.0);

        $order = app(InternalSaleService::class)->create([
            'buyer_location_id' => $outlet->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 50000],
            ],
            'tax_rate' => 0,
            'settlement_status' => SalesOrder::SETTLEMENT_UNPAID,
            'fulfill' => true,
        ], (int) $admin->user_id);
        $this->orderIds[] = (int) $order->id;

        $this->assertSame(SalesOrder::SETTLEMENT_UNPAID, $order->settlement_status);
        $this->assertSame(SalesOrder::PAYMENT_UNPAID, $order->payment_status);
        $this->assertSame(0.0, (float) $order->paid_amount);
        $this->assertSame(100000.0, (float) $order->grand_total);

        /** @var InterEntitySettlementService $settlement */
        $settlement = app(InterEntitySettlementService::class);
        $this->assertSame(100000.0, $settlement->outletBalance((int) $outlet->id));

        // 1. Kliring sebagian -> status partial, settlement tetap unpaid.
        $first = $settlement->recordPayment([
            'sales_order_id' => (int) $order->id,
            'amount' => 40000.0,
            'payment_method' => InterEntityPayment::METHOD_CLEARING,
            'reference_no' => 'KLIRING-1',
        ], (int) $admin->user_id);

        $order->refresh();
        $this->assertSame(40000.0, (float) $order->paid_amount);
        $this->assertSame(SalesOrder::PAYMENT_PARTIAL, $order->payment_status);
        $this->assertSame(SalesOrder::SETTLEMENT_UNPAID, $order->settlement_status);
        $this->assertSame(60000.0, $settlement->outletBalance((int) $outlet->id));
        $this->assertSame((int) Location::defaultWarehouseId(), (int) $first->receiver_location_id);
        $this->assertSame((int) $outlet->id, (int) $first->payer_location_id);
        $this->assertStringStartsWith('IEP-', (string) $first->payment_no);

        // 2. Nominal melebihi sisa tagihan ditolak.
        try {
            $settlement->recordPayment([
                'sales_order_id' => (int) $order->id,
                'amount' => 70000.0,
            ], (int) $admin->user_id);

            $this->fail('Pembayaran melebihi sisa tagihan seharusnya ditolak.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('melebihi sisa tagihan', $e->getMessage());
        }

        // 3. Pelunasan sisa lewat endpoint web (route internal-sales.pay) -> paid.
        $session = ['user' => $admin->toArray()];
        $this->actingAs($admin)->withSession($session)->postJson(route('internal-sales.pay'), [
            'primary_key' => Crypt::encryptString((string) $order->id),
            'amount' => 60000.0,
            'payment_method' => InterEntityPayment::METHOD_TRANSFER,
            'payment_date' => now()->toDateString(),
        ])->assertOk()->assertJsonStructure(['success', 'payment_no']);

        $order->refresh();
        $this->assertSame(100000.0, (float) $order->paid_amount);
        $this->assertSame(SalesOrder::PAYMENT_PAID, $order->payment_status);
        $this->assertSame(SalesOrder::SETTLEMENT_PAID, $order->settlement_status);
        $this->assertSame(0.0, $settlement->outletBalance((int) $outlet->id));
        $this->assertSame(0.0, $settlement->warehouseBalance((int) Location::defaultWarehouseId()));
        $this->assertSame(2, InterEntityPayment::query()->where('sales_order_id', $order->id)->count());

        // 4. Faktur lunas tidak dapat menerima pembayaran lagi.
        try {
            $settlement->recordPayment([
                'sales_order_id' => (int) $order->id,
                'amount' => 1000.0,
            ], (int) $admin->user_id);

            $this->fail('Faktur lunas seharusnya menolak pembayaran baru.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('sudah lunas', $e->getMessage());
        }

        // 5. Riwayat kliring tetap tampil pada faktur yang sudah lunas.
        $paidHtml = $this->actingAs($admin)->withSession($session)
            ->get(route('internal-sales.invoice', ['primary_key' => Crypt::encryptString((string) $order->id)]))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString(__('perfume.text_internal_receivable_settlement'), $paidHtml);
        $this->assertStringContainsString(__('perfume.text_settled_clearing'), $paidHtml);
        $this->assertStringNotContainsString('id="button-pay"', $paidHtml);
        $this->assertStringContainsString('KLIRING-1', $paidHtml);
    }

    public function test_internal_sale_invoice_shows_settlement_panel_for_unpaid_order(): void
    {
        $admin = $this->admin();
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(50.0, 40000.0, 90000.0);

        $order = app(InternalSaleService::class)->create([
            'buyer_location_id' => $outlet->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1, 'unit_price' => 75000],
            ],
            'tax_rate' => 0,
            'settlement_status' => SalesOrder::SETTLEMENT_UNPAID,
            'fulfill' => true,
        ], (int) $admin->user_id);
        $this->orderIds[] = (int) $order->id;

        app(InterEntitySettlementService::class)->recordPayment([
            'sales_order_id' => (int) $order->id,
            'amount' => 25000.0,
            'payment_method' => InterEntityPayment::METHOD_CLEARING,
        ], (int) $admin->user_id);

        $session = ['user' => $admin->toArray()];
        $html = $this->actingAs($admin)->withSession($session)
            ->get(route('internal-sales.invoice', ['primary_key' => Crypt::encryptString((string) $order->id)]))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString(__('perfume.text_internal_receivable_settlement'), $html);
        $this->assertStringContainsString(__('perfume.text_internal_sale_remaining_label'), $html);
        $this->assertStringContainsString('50.000', $html);
        $this->assertStringContainsString('id="button-pay"', $html);
        $this->assertStringContainsString('id="iep-amount"', $html);

        // Datatable internal sales menampilkan sisa tagihan pada badge settlement.
        $json = $this->actingAs($admin)->withSession($session)
            ->get(route('internal-sales.datatables') . '?length=100')
            ->assertOk()->json();

        $row = collect($json['data'])->firstWhere('id', (int) $order->id);
        $this->assertNotNull($row);
        $this->assertStringContainsString('Belum Lunas', (string) $row['settlement_badge']);
        $this->assertStringContainsString('50.000', (string) $row['settlement_badge']);
    }

    /**
     * Regresi P4: outlet tidak boleh mengubah dokumen gudang (PO/GRN) maupun
     * melihat dokumen yang bukan milik lokasinya.
     */
    public function test_outlet_cannot_cancel_or_view_warehouse_purchasing_documents(): void
    {
        $admin = $this->admin();
        $outlet = $this->makeOutlet();
        $outletUser = $this->outletUser($outlet);
        $supplier = $this->makeSupplier();
        $product = $this->makeProduct(0.0, 40000.0, 90000.0);

        $this->actingAs($admin);
        $purchasing = app(PurchasingService::class);

        // PO tanpa penerimaan, khusus untuk menguji pembatalan.
        $po = $purchasing->createPurchaseOrder([
            'supplier_id' => $supplier->id,
            'po_date' => now()->toDateString(),
            'items' => [['product_id' => $product->id, 'quantity' => 5, 'unit_cost' => 40000.0]],
        ], (int) $admin->user_id);
        $this->poIds[] = (int) $po->id;

        // PO terpisah untuk menghasilkan GRN (agar GRN punya referensi PO yang valid).
        $poForGrn = $purchasing->createPurchaseOrder([
            'supplier_id' => $supplier->id,
            'po_date' => now()->toDateString(),
            'items' => [['product_id' => $product->id, 'quantity' => 5, 'unit_cost' => 40000.0]],
        ], (int) $admin->user_id);
        $this->poIds[] = (int) $poForGrn->id;

        $grn = $purchasing->createGoodsReceipt([
            'purchase_order_id' => (int) $poForGrn->id,
            'supplier_id' => $supplier->id,
            'receipt_date' => now()->toDateString(),
            'items' => [['product_id' => $product->id, 'quantity' => 5, 'unit_cost' => 40000.0]],
        ], (int) $admin->user_id);
        $this->grnIds[] = (int) $grn->id;

        $warehouseId = (int) Location::defaultWarehouseId();
        $stockAfterGrn = (float) ProductStock::query()
            ->where('product_id', $product->id)
            ->where('location_id', $warehouseId)
            ->value('quantity');
        $this->assertSame(5.0, $stockAfterGrn);

        // Permission dinaikkan di DB (RefreshSessionMiddleware memuat ulang grup dari DB)
        // agar tes benar-benar menguji guard service, bukan middleware permission.
        \App\Models\UserGroup::query()
            ->whereKey((int) $outletUser->user_group_id)
            ->update(['permissions' => json_encode(['menu-inventory', 'menu-purchasing'])]);

        $session = ['user' => $outletUser->toArray()];

        // 1. Pembatalan PO gudang ditolak & status tidak berubah.
        $cancelPo = $this->actingAs($outletUser)->withSession($session)
            ->postJson(route('purchasing.order.cancel'), [
                'po_id' => (int) $po->id,
                'reason' => 'Percobaan batal dari outlet',
            ]);

        $cancelPo->assertStatus(422);
        // Ditolak bisa lewat guard lokasi ("tidak memiliki akses") atau guard gudang
        // ("hanya dapat dilakukan pada lokasi gudang") — keduanya sah.
        $cancelErrorMessage = (string) $cancelPo->json('error');
        $this->assertTrue(
            str_contains($cancelErrorMessage, 'hanya dapat dilakukan pada lokasi gudang')
            || str_contains($cancelErrorMessage, 'tidak memiliki akses'),
            'Pesan penolakan tidak sesuai: ' . $cancelErrorMessage
        );

        $poStatusBefore = $po->refresh()->status;
        $this->assertSame(PurchaseOrder::STATUS_SUBMITTED, $poStatusBefore);

        // 2. Pembatalan GRN gudang ditolak & stok gudang tidak berubah.
        $this->actingAs($outletUser)->withSession($session)
            ->postJson(route('purchasing.receipt.cancel'), [
                'grn_id' => (int) $grn->id,
                'reason' => 'Percobaan batal GRN dari outlet',
            ])
            ->assertStatus(422);

        $this->assertNotSame(GoodsReceipt::STATUS_CANCELLED, $grn->refresh()->status);
        $this->assertSame(
            $stockAfterGrn,
            (float) ProductStock::query()
                ->where('product_id', $product->id)
                ->where('location_id', $warehouseId)
                ->value('quantity')
        );

        // 3. Outlet tidak dapat membuka rincian / cetak PO & GRN gudang:
        //    dialihkan kembali ke daftar dengan pesan error, bukan menampilkan data.
        $poToken = Crypt::encryptString((string) $po->id);
        $grnToken = Crypt::encryptString((string) $grn->id);

        foreach ([
            route('purchasing.order.show', ['id' => $poToken]),
            route('purchasing.order.print', ['id' => $poToken]),
        ] as $url) {
            $this->actingAs($outletUser)->withSession($session)->get($url)
                ->assertRedirect(route('purchasing.orders'));
        }

        foreach ([
            route('purchasing.receipt.show', ['id' => $grnToken]),
            route('purchasing.receipt.print', ['id' => $grnToken]),
        ] as $url) {
            $this->actingAs($outletUser)->withSession($session)->get($url)
                ->assertRedirect(route('purchasing.receipts'));
        }

        // 4. Endpoint saran restock tidak lagi menghasilkan error 500 untuk outlet.
        $this->actingAs($outletUser)->withSession($session)
            ->get(route('purchasing.order.low_stock'))
            ->assertOk()
            ->assertJsonPath('products', []);
    }

    /**
     * Regresi P4: faktur internal yang sudah menerima kliring tidak boleh dibatalkan
     * (mencegah pembayaran yatim dan piutang yang hilang dari laporan).
     */
    public function test_internal_sale_with_payment_cannot_be_voided(): void
    {
        $admin = $this->admin();
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(50.0, 40000.0, 90000.0);

        $order = app(InternalSaleService::class)->create([
            'buyer_location_id' => $outlet->id,
            'items' => [['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 50000]],
            'tax_rate' => 0,
            'settlement_status' => SalesOrder::SETTLEMENT_UNPAID,
            'fulfill' => true,
        ], (int) $admin->user_id);
        $this->orderIds[] = (int) $order->id;

        $settlement = app(InterEntitySettlementService::class);
        $settlement->recordPayment([
            'sales_order_id' => (int) $order->id,
            'amount' => 40000.0,
            'payment_method' => InterEntityPayment::METHOD_CLEARING,
        ], (int) $admin->user_id);

        try {
            app(InternalSaleService::class)->void($order, 'Percobaan batal setelah kliring', (int) $admin->user_id);
            $this->fail('Faktur internal yang sudah dibayar seharusnya tidak dapat dibatalkan.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('sudah menerima pembayaran', $e->getMessage());
        }

        $order->refresh();
        $this->assertNotSame(SalesOrder::STATUS_VOID, $order->status);
        $this->assertSame(40000.0, (float) $order->paid_amount);
        $this->assertSame(60000.0, $settlement->outletBalance((int) $outlet->id));
        $this->assertSame(1, InterEntityPayment::query()->where('sales_order_id', $order->id)->count());

        // Stok outlet tetap utuh (transfer tidak dibalik).
        $this->assertSame(
            2.0,
            (float) ProductStock::query()
                ->where('product_id', $product->id)
                ->where('location_id', $outlet->id)
                ->value('quantity')
        );
    }

    /**
     * Regresi P5: outlet tidak boleh mengubah master lintas entitas (lokasi,
     * segmen pelanggan, price list) meskipun grupnya memiliki `menu-multi-entity`.
     */
    public function test_outlet_cannot_write_multi_entity_master_data(): void
    {
        $outlet = $this->makeOutlet();
        $outletUser = $this->outletUser($outlet);

        // Simulasikan kondisi terburuk: grup outlet bahkan diberi permission master
        // spesifik (mis. salah konfigurasi admin). Guard controller harus tetap menolak.
        \App\Models\UserGroup::query()
            ->whereKey((int) $outletUser->user_group_id)
            ->update([
                'permissions' => json_encode([
                    'menu-dashboard',
                    'menu-inventory',
                    'menu-stock-transfers',
                    'menu-multi-entity',
                    'menu-locations',
                    'menu-customer-segments',
                    'menu-price-lists',
                ]),
            ]);

        $session = ['user' => $outletUser->toArray()];

        $locationCount = Location::query()->count();
        $segmentCount = CustomerSegment::query()->count();
        $priceListCount = PriceList::query()->count();

        // 1. Master lokasi: save ditolak (403), tidak ada lokasi baru.
        $this->actingAs($outletUser)->withSession($session)
            ->postJson(route('locations.save'), [
                'code' => 'OUT-HACK-' . strtoupper(Str::random(4)),
                'name' => 'Lokasi Buatan Outlet',
                'type' => Location::TYPE_OUTLET,
                'is_active' => 1,
            ])
            ->assertStatus(403);

        $this->assertSame($locationCount, Location::query()->count());

        // 2. Master segmen pelanggan: save ditolak (403).
        $this->actingAs($outletUser)->withSession($session)
            ->postJson(route('customer-segments.save'), [
                'code' => 'SEG-HACK-' . strtoupper(Str::random(4)),
                'name' => 'Segmen Buatan Outlet',
                'type' => CustomerSegment::TYPE_DISTRIBUTOR,
                'is_active' => 1,
            ])
            ->assertStatus(403);

        $this->assertSame($segmentCount, CustomerSegment::query()->count());

        // 3. Master price list: save ditolak (403) walau payload item valid.
        $this->actingAs($outletUser)->withSession($session)
            ->postJson(route('price-lists.save'), [
                'code' => 'PL-HACK-' . strtoupper(Str::random(4)),
                'name' => 'Price List Buatan Outlet',
                'segment_id' => CustomerSegment::idForType(CustomerSegment::TYPE_WHOLESALE),
                'items_json' => json_encode([['product_id' => 1, 'unit_price' => 1000]]),
                'is_active' => 1,
            ])
            ->assertStatus(403);

        $this->assertSame($priceListCount, PriceList::query()->count());

        // 4. Endpoint baca (datatables/metrics) juga ditolak.
        foreach ([
            route('locations.datatables'),
            route('locations.metrics'),
            route('customer-segments.datatables'),
            route('customer-segments.metrics'),
            route('price-lists.datatables'),
            route('price-lists.metrics'),
        ] as $url) {
            $this->actingAs($outletUser)->withSession($session)->get($url)
                ->assertStatus(403);
        }
    }

    /**
     * Regresi P5: permission master multi-entitas dipisah dari `menu-multi-entity`
     * sehingga outlet tidak dapat membuka halaman master sama sekali.
     */
    public function test_multi_entity_master_routes_require_dedicated_permission(): void
    {
        $outlet = $this->makeOutlet();
        $outletUser = $this->outletUser($outlet);

        // Grup outlet dengan menu induk saja (tanpa permission master spesifik).
        \App\Models\UserGroup::query()
            ->whereKey((int) $outletUser->user_group_id)
            ->update([
                'permissions' => json_encode([
                    'menu-dashboard',
                    'menu-inventory',
                    'menu-stock-transfers',
                    'menu-multi-entity',
                ]),
            ]);

        $session = ['user' => $outletUser->toArray()];

        foreach ([
            'locations',
            'locations.add',
            'customer-segments',
            'customer-segments.add',
            'price-lists',
            'price-lists.add',
            'internal-sales',
            'internal-sales.add',
        ] as $name) {
            $this->actingAs($outletUser)->withSession($session)->get(route($name))
                ->assertRedirect(route('error.denied'));
        }
    }

    /**
     * Regresi P5: admin/gudang tetap dapat mengelola master multi-entitas.
     */
    public function test_admin_can_still_manage_multi_entity_master_data(): void
    {
        $admin = $this->admin();
        $session = ['user' => $admin->toArray()];

        $createdLocationId = null;
        $createdSegmentId = null;
        $createdPriceListId = null;

        try {
            // Master lokasi.
            $code = 'OUT-P5-' . strtoupper(Str::random(5));
            $this->actingAs($admin)->withSession($session)
                ->postJson(route('locations.save'), [
                    'code' => $code,
                    'name' => 'Outlet P5 ' . $code,
                    'type' => Location::TYPE_OUTLET,
                    'parent_location_id' => Location::defaultWarehouseId(),
                    'is_active' => 1,
                ])
                ->assertOk()
                ->assertJsonStructure(['success', 'redirect']);

            $location = Location::query()->where('code', $code)->first();
            $this->assertNotNull($location);
            $createdLocationId = (int) $location->id;

            // Master segmen pelanggan.
            $segmentCode = 'SEG-P5-' . strtoupper(Str::random(5));
            $this->actingAs($admin)->withSession($session)
                ->postJson(route('customer-segments.save'), [
                    'code' => $segmentCode,
                    'name' => 'Segmen P5 ' . $segmentCode,
                    'type' => CustomerSegment::TYPE_DISTRIBUTOR,
                    'default_discount' => 5,
                    'is_active' => 1,
                ])
                ->assertOk();

            $segment = CustomerSegment::query()->where('code', $segmentCode)->first();
            $this->assertNotNull($segment);
            $createdSegmentId = (int) $segment->id;

            // Master price list.
            $product = $this->makeProduct(10.0, 40000.0, 90000.0);
            $priceListCode = 'PL-P5-' . strtoupper(Str::random(5));
            $this->actingAs($admin)->withSession($session)
                ->postJson(route('price-lists.save'), [
                    'code' => $priceListCode,
                    'name' => 'Price List P5 ' . $priceListCode,
                    'segment_id' => $createdSegmentId,
                    'items_json' => json_encode([
                        ['product_id' => (int) $product->id, 'unit_price' => 55000, 'min_qty' => 1],
                    ]),
                    'is_active' => 1,
                ])
                ->assertOk();

            $priceList = PriceList::query()->where('code', $priceListCode)->first();
            $this->assertNotNull($priceList);
            $createdPriceListId = (int) $priceList->id;
            $this->assertSame(1, $priceList->items()->count());

            // Halaman master tetap dapat dibuka admin.
            foreach (['locations', 'customer-segments', 'price-lists'] as $name) {
                $this->actingAs($admin)->withSession($session)->get(route($name))->assertOk();
            }
        } finally {
            if ($createdPriceListId !== null) {
                \App\Models\PriceListItem::query()->where('price_list_id', $createdPriceListId)->delete();
                PriceList::query()->whereKey($createdPriceListId)->delete();
            }
            if ($createdSegmentId !== null) {
                CustomerSegment::query()->whereKey($createdSegmentId)->delete();
            }
            if ($createdLocationId !== null) {
                Location::query()->whereKey($createdLocationId)->delete();
            }
        }
    }

    /**
     * Regresi P5: outlet retail-only tidak boleh membuka modul grosir B2B, surat
     * jalan, maupun piutang pelanggan — sebelumnya lolos lewat `menu-inventory`.
     */
    public function test_outlet_cannot_access_wholesale_b2b_modules(): void
    {
        $outlet = $this->makeOutlet();
        $outletUser = $this->outletUser($outlet);
        $customer = $this->makeCustomer();
        $product = $this->makeProduct(50.0, 40000.0, 90000.0);

        // Grup outlet dengan menu-inventory (kondisi nyata Kepala Outlet).
        \App\Models\UserGroup::query()
            ->whereKey((int) $outletUser->user_group_id)
            ->update([
                'permissions' => json_encode([
                    'menu-dashboard',
                    'menu-pos',
                    'menu-inventory',
                    'menu-stock-transfers',
                ]),
            ]);

        $session = ['user' => $outletUser->toArray()];

        // 1. Halaman modul grosir & piutang ditolak di middleware permission.
        foreach ([
            'wholesale.orders',
            'wholesale.order.add',
            'wholesale.delivery-orders',
            'wholesale.receivables',
        ] as $name) {
            $this->actingAs($outletUser)->withSession($session)->get(route($name))
                ->assertRedirect(route('error.denied'));
        }

        // 2. Endpoint tulis grosir juga ditolak.
        $ordersBefore = SalesOrder::query()->where('order_type', SalesOrder::TYPE_WHOLESALE)->count();

        $this->actingAs($outletUser)->withSession($session)
            ->postJson(route('wholesale.order.save'), [
                'customer_id' => (int) $customer->customer_id,
                'product_id' => [(int) $product->id],
                'quantity' => [1],
                'unit_price' => [1500],
            ])
            ->assertRedirect(route('error.denied'));

        $this->assertSame(
            $ordersBefore,
            SalesOrder::query()->where('order_type', SalesOrder::TYPE_WHOLESALE)->count()
        );
    }

    /**
     * Regresi P5: guard gudang di controller grosir tetap menolak walau outlet
     * (keliru) diberi permission `menu-wholesale`.
     */
    public function test_wholesale_controller_guard_blocks_outlet_even_with_permission(): void
    {
        $outlet = $this->makeOutlet();
        $outletUser = $this->outletUser($outlet);

        \App\Models\UserGroup::query()
            ->whereKey((int) $outletUser->user_group_id)
            ->update([
                'permissions' => json_encode([
                    'menu-dashboard',
                    'menu-pos',
                    'menu-inventory',
                    'menu-wholesale',
                ]),
            ]);

        $session = ['user' => $outletUser->toArray()];

        // Halaman dialihkan ke dashboard dengan pesan error (bukan 500).
        $this->actingAs($outletUser)->withSession($session)->get(route('wholesale.orders'))
            ->assertRedirect(route('dashboard.index'));

        // Endpoint JSON mengembalikan 403.
        $this->actingAs($outletUser)->withSession($session)
            ->getJson(route('wholesale.orders.datatables'))
            ->assertStatus(403);

        $this->actingAs($outletUser)->withSession($session)
            ->getJson(route('wholesale.orders.metrics'))
            ->assertStatus(403);
    }

    /**
     * Regresi P5: memisahkan `menu-stock-transfers` dari induk `menu-multi-entity`
     * tidak boleh menghilangkan akses outlet untuk mengajukan permintaan barang.
     */
    public function test_outlet_sidebar_still_shows_stock_transfers_menu(): void
    {
        $outlet = $this->makeOutlet();
        $outletUser = $this->outletUser($outlet);

        \App\Models\UserGroup::query()
            ->whereKey((int) $outletUser->user_group_id)
            ->update([
                'permissions' => json_encode([
                    'menu-dashboard',
                    'menu-pos',
                    'menu-inventory',
                    'menu-stock-transfers',
                ]),
            ]);

        $session = ['user' => $outletUser->toArray()];

        // Halaman tetap dapat diakses.
        $this->actingAs($outletUser)->withSession($session)->get(route('stock-transfers'))->assertOk();

        // Menu Transfer Stok tampil di sidebar (bukan tersembunyi karena induknya absen).
        $html = $this->actingAs($outletUser)->withSession($session)
            ->get(route('stock-transfers'))
            ->getContent();

        $this->assertStringContainsString('id="menu-stock-transfers"', $html);
        // Master multi-entitas tidak ikut muncul.
        $this->assertStringNotContainsString('id="menu-locations"', $html);
        $this->assertStringNotContainsString('id="menu-price-lists"', $html);
    }

    /**
     * Regresi P5 lanjutan: outlet boleh MEMBACA faktur penjualan internal miliknya
     * (read-only) tetapi tetap tidak boleh menerbitkan, melunasi, atau membatalkan.
     */
    public function test_outlet_can_read_own_internal_sales_but_cannot_write(): void
    {
        $outlet = $this->makeOutlet();
        $otherOutlet = $this->makeOutlet();
        $outletUser = $this->outletUser($outlet);
        $product = $this->makeProduct(100.0, 40000.0, 90000.0);
        $admin = $this->admin();

        \App\Models\UserGroup::query()
            ->whereKey((int) $outletUser->user_group_id)
            ->update([
                'permissions' => json_encode([
                    'menu-dashboard',
                    'menu-pos',
                    'menu-inventory',
                    'menu-stock-transfers',
                    'menu-internal-sale-invoices',
                ]),
            ]);

        // Dua faktur internal: satu untuk outlet ini, satu untuk outlet lain.
        $ownOrder = app(InternalSaleService::class)->create([
            'buyer_location_id' => $outlet->id,
            'items' => [['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 50000]],
            'tax_rate' => 0,
            'settlement_status' => SalesOrder::SETTLEMENT_UNPAID,
            'fulfill' => true,
        ], (int) $admin->user_id);
        $this->orderIds[] = (int) $ownOrder->id;

        $foreignOrder = app(InternalSaleService::class)->create([
            'buyer_location_id' => $otherOutlet->id,
            'items' => [['product_id' => $product->id, 'quantity' => 1, 'unit_price' => 50000]],
            'tax_rate' => 0,
            'settlement_status' => SalesOrder::SETTLEMENT_UNPAID,
            'fulfill' => true,
        ], (int) $admin->user_id);
        $this->orderIds[] = (int) $foreignOrder->id;

        $session = ['user' => $outletUser->toArray()];

        // 1. Halaman daftar & faktur miliknya dapat dibuka.
        $indexResponse = $this->actingAs($outletUser)->withSession($session)->get(route('internal-sales'));
        $indexResponse->assertOk();

        $html = $indexResponse->getContent();
        // Menu faktur internal tampil lewat permission baca, tanpa master multi-entitas.
        $this->assertStringContainsString('id="menu-internal-sales"', $html);
        $this->assertStringNotContainsString('id="menu-locations"', $html);
        // Tombol "Tambah" (terbit faktur) tidak dirender untuk outlet.
        $this->assertStringNotContainsString(route('internal-sales.add'), $html);

        $this->actingAs($outletUser)->withSession($session)
            ->get(route('internal-sales.invoice', ['primary_key' => Crypt::encryptString((string) $ownOrder->id)]))
            ->assertOk();

        // 2. Datatables hanya berisi faktur outlet sendiri.
        $response = $this->actingAs($outletUser)->withSession($session)
            ->getJson(route('internal-sales.datatables'))
            ->assertOk();

        $ids = array_column($response->json('data'), 'id');
        $this->assertContains((int) $ownOrder->id, $ids);
        $this->assertNotContains((int) $foreignOrder->id, $ids);

        // 3. Faktur outlet lain tidak dapat dibuka (dialihkan, bukan 500 / bocor).
        $this->actingAs($outletUser)->withSession($session)
            ->get(route('internal-sales.invoice', ['primary_key' => Crypt::encryptString((string) $foreignOrder->id)]))
            ->assertRedirect(route('internal-sales'));

        // 4. Jalur tulis ditolak middleware permission (redirect ke halaman ditolak).
        $this->actingAs($outletUser)->withSession($session)->get(route('internal-sales.add'))
            ->assertRedirect(route('error.denied'));

        $this->actingAs($outletUser)->withSession($session)
            ->postJson(route('internal-sales.save'), [
                'buyer_location_id' => $outlet->id,
                'product_id' => [$product->id],
                'quantity' => [1],
                'unit_price' => [50000],
            ])
            ->assertRedirect(route('error.denied'));

        $this->actingAs($outletUser)->withSession($session)
            ->postJson(route('internal-sales.pay'), [
                'primary_key' => Crypt::encryptString((string) $ownOrder->id),
                'amount' => 10000,
            ])
            ->assertRedirect(route('error.denied'));

        $this->actingAs($outletUser)->withSession($session)
            ->postJson(route('internal-sales.void'), [
                'primary_key' => Crypt::encryptString((string) $ownOrder->id),
                'reason' => 'Percobaan outlet',
            ])
            ->assertRedirect(route('error.denied'));

        // 5. Tidak ada dokumen baru, tidak ada pelunasan, dan faktur tidak dibatalkan.
        $this->assertSame(2, SalesOrder::query()
            ->where('order_type', SalesOrder::TYPE_INTERNAL_SALE)
            ->whereIn('id', [(int) $ownOrder->id, (int) $foreignOrder->id])
            ->count());
        $this->assertSame(0, InterEntityPayment::query()->where('sales_order_id', (int) $ownOrder->id)->count());
        $this->assertSame(SalesOrder::SETTLEMENT_UNPAID, $ownOrder->refresh()->settlement_status);
        $this->assertNotSame(SalesOrder::STATUS_VOID, $ownOrder->status);
    }

    /**
     * Regresi P5 lanjutan: guard gudang di controller penjualan internal tetap
     * menolak outlet walau permission tulis sengaja diberikan (defense in depth).
     */
    public function test_internal_sale_write_guard_blocks_outlet_even_with_permission(): void
    {
        $outlet = $this->makeOutlet();
        $outletUser = $this->outletUser($outlet);
        $product = $this->makeProduct(100.0, 40000.0, 90000.0);

        \App\Models\UserGroup::query()
            ->whereKey((int) $outletUser->user_group_id)
            ->update([
                'permissions' => json_encode([
                    'menu-dashboard',
                    'menu-pos',
                    'menu-inventory',
                    'menu-internal-sales',
                ]),
            ]);

        $session = ['user' => $outletUser->toArray()];

        $ordersBefore = SalesOrder::query()->where('order_type', SalesOrder::TYPE_INTERNAL_SALE)->count();

        // Halaman form dialihkan ke dashboard dengan pesan error.
        $this->actingAs($outletUser)->withSession($session)->get(route('internal-sales.add'))
            ->assertRedirect(route('dashboard.index'));

        // Endpoint tulis mengembalikan 403 dan tidak membuat dokumen.
        $this->actingAs($outletUser)->withSession($session)
            ->postJson(route('internal-sales.save'), [
                'buyer_location_id' => $outlet->id,
                'product_id' => [$product->id],
                'quantity' => [1],
                'unit_price' => [50000],
            ])
            ->assertStatus(403);

        $this->assertSame(
            $ordersBefore,
            SalesOrder::query()->where('order_type', SalesOrder::TYPE_INTERNAL_SALE)->count()
        );
    }

    /**
     * Regresi P5 lanjutan: admin/gudang tetap dapat menerbitkan penjualan internal
     * dan melihat semua faktur (jalur baca & tulis tidak ikut rusak).
     */
    public function test_admin_can_still_use_internal_sale_read_and_write_routes(): void
    {
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(100.0, 40000.0, 90000.0);
        $admin = $this->admin();
        $session = ['user' => $admin->toArray()];

        $this->actingAs($admin)->withSession($session)->get(route('internal-sales'))->assertOk();
        $this->actingAs($admin)->withSession($session)->get(route('internal-sales.add'))->assertOk();

        $this->actingAs($admin)->withSession($session)
            ->postJson(route('internal-sales.save'), [
                'buyer_location_id' => $outlet->id,
                'product_id' => [$product->id],
                'quantity' => [3],
                'unit_price' => [50000],
                'tax_rate' => 0,
                'settlement_status' => SalesOrder::SETTLEMENT_UNPAID,
            ])
            ->assertOk()
            ->assertJsonStructure(['success', 'redirect']);

        $order = SalesOrder::query()
            ->where('order_type', SalesOrder::TYPE_INTERNAL_SALE)
            ->where('buyer_location_id', $outlet->id)
            ->latest('id')
            ->first();

        $this->assertNotNull($order);
        $this->orderIds[] = (int) $order->id;

        // Pelunasan kliring oleh gudang tetap berjalan.
        $this->actingAs($admin)->withSession($session)
            ->postJson(route('internal-sales.pay'), [
                'primary_key' => Crypt::encryptString((string) $order->id),
                'amount' => (float) $order->grand_total,
                'payment_method' => InterEntityPayment::METHOD_CLEARING,
            ])
            ->assertOk();

        $this->assertSame(
            SalesOrder::SETTLEMENT_PAID,
            $order->refresh()->settlement_status
        );
    }

    /**
     * Draft/keranjang temporer penjualan internal: simpan, baca, pulihkan di form,
     * lalu bersihkan. Item & field header tetap utuh setelah disimpan (persisten
     * antar-refresh per user).
     */
    public function test_internal_sale_draft_save_load_clear(): void
    {
        $admin = $this->admin();
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct();
        $session = ['user' => $admin->toArray()];

        // Simpan draft (header + item).
        $this->actingAs($admin)->withSession($session)
            ->postJson(route('internal-sales.draft.save'), [
                'buyer_location_id' => $outlet->id,
                'settlement_status' => SalesOrder::SETTLEMENT_UNPAID,
                'discount_amount' => 5000,
                'tax_rate' => 11,
                'shipping_cost' => 2000,
                'notes' => 'Draft test',
                'fulfill' => 1,
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 3, 'unit_price' => 45000],
                ],
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $draft = InternalSaleDraft::query()->with('items')->where('user_id', $admin->user_id)->first();
        $this->assertNotNull($draft);
        $this->assertSame((int) $outlet->id, (int) $draft->buyer_location_id);
        $this->assertSame(SalesOrder::SETTLEMENT_UNPAID, $draft->settlement_status);
        $this->assertSame(5000.0, (float) $draft->discount_amount);
        $this->assertSame(11.0, (float) $draft->tax_rate);
        $this->assertSame(2000.0, (float) $draft->shipping_cost);
        $this->assertSame('Draft test', $draft->notes);
        $this->assertTrue((bool) $draft->fulfill);
        $this->assertSame(1, $draft->items->count());
        $this->assertSame((int) $product->id, (int) $draft->items->first()->product_id);
        $this->assertSame(3.0, (float) $draft->items->first()->quantity);
        $this->assertSame(45000.0, (float) $draft->items->first()->unit_price);

        // Ambil draft via endpoint JSON.
        $this->actingAs($admin)->withSession($session)
            ->getJson(route('internal-sales.draft'))
            ->assertOk()
            ->assertJsonPath('exists', true)
            ->assertJsonPath('buyer_location_id', (int) $outlet->id)
            ->assertJsonPath('settlement_status', SalesOrder::SETTLEMENT_UNPAID)
            ->assertJsonPath('items.0.product_id', (int) $product->id)
            ->assertJsonPath('items.0.quantity', 3)
            ->assertJsonPath('items.0.unit_price', 45000);

        // Form entry memuat draft (diteruskan ke view).
        $this->actingAs($admin)->withSession($session)
            ->get(route('internal-sales.add'))
            ->assertOk();

        // Bersihkan draft.
        $this->actingAs($admin)->withSession($session)
            ->postJson(route('internal-sales.draft.clear'))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertNull(InternalSaleDraft::query()->where('user_id', $admin->user_id)->first());
    }

    /**
     * Setelah penjualan internal berhasil diterbitkan, draft temporer user
     * harus ikut terhapus agar tidak dipulihkan pada halaman entry berikutnya.
     */
    public function test_internal_sale_save_clears_draft(): void
    {
        $admin = $this->admin();
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(100.0, 40000.0, 90000.0);
        $session = ['user' => $admin->toArray()];

        $this->actingAs($admin)->withSession($session)
            ->postJson(route('internal-sales.draft.save'), [
                'buyer_location_id' => $outlet->id,
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 50000],
                ],
            ])
            ->assertOk();

        $this->assertNotNull(InternalSaleDraft::query()->where('user_id', $admin->user_id)->first());

        $this->actingAs($admin)->withSession($session)
            ->postJson(route('internal-sales.save'), [
                'buyer_location_id' => $outlet->id,
                'product_id' => [$product->id],
                'quantity' => [2],
                'unit_price' => [50000],
                'tax_rate' => 0,
                'settlement_status' => SalesOrder::SETTLEMENT_PAID,
            ])
            ->assertOk()
            ->assertJsonStructure(['success', 'redirect']);

        $order = SalesOrder::query()
            ->where('order_type', SalesOrder::TYPE_INTERNAL_SALE)
            ->where('buyer_location_id', $outlet->id)
            ->latest('id')
            ->first();
        $this->assertNotNull($order);
        $this->orderIds[] = (int) $order->id;

        $this->assertNull(InternalSaleDraft::query()->where('user_id', $admin->user_id)->first());
    }

    /**
     * Menu Penyesuaian Stok kini dipisah: dokumen gudang dan toko hanya
     * menampilkan dokumen sesuai tipe lokasinya, dan form mengikuti scope.
     */
    public function test_stock_adjustment_menu_scope_separates_warehouse_and_store(): void
    {
        $admin = $this->admin();
        $session = ['user' => $admin->toArray()];
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(20.0, 40000.0, 90000.0);
        $warehouseId = Location::defaultWarehouseId();
        $token = Str::upper(Str::random(8));

        // Dokumen penyesuaian gudang.
        $this->actingAs($admin)->withSession($session)->post(route('inventory.adjustments.save'), [
            'scope' => 'warehouse',
            'location_id' => $warehouseId,
            'type' => 'opname',
            'adjustment_date' => now()->toDateString(),
            'notes' => 'Scope-Gudang-' . $token,
            'items' => [
                ['product_id' => $product->id, 'physical_qty' => 18],
            ],
        ])->assertOk()->assertJsonPath('success', __('perfume.success_adjustment_submitted'));

        // Dokumen penyesuaian toko/outlet.
        $this->actingAs($admin)->withSession($session)->post(route('inventory.adjustments.save'), [
            'scope' => 'outlet',
            'location_id' => $outlet->id,
            'type' => 'opname',
            'adjustment_date' => now()->toDateString(),
            'notes' => 'Scope-Toko-' . $token,
            'items' => [
                ['product_id' => $product->id, 'physical_qty' => 3],
            ],
        ])->assertOk()->assertJsonPath('success', __('perfume.success_adjustment_submitted'));

        $warehouseDoc = \App\Models\StockAdjustment::query()->where('notes', 'Scope-Gudang-' . $token)->firstOrFail();
        $storeDoc = \App\Models\StockAdjustment::query()->where('notes', 'Scope-Toko-' . $token)->firstOrFail();

        $fetch = function (string $scope, string $search) use ($admin, $session) {
            $url = route('inventory.adjustments.datatables') . '?' . http_build_query([
                'scope' => $scope,
                'search' => ['value' => $search],
                'length' => 10,
            ]);

            return $this->actingAs($admin)->withSession($session)->getJson($url)->assertOk();
        };

        // Scope gudang hanya memuat dokumen gudang, bukan dokumen toko.
        $fetch('warehouse', 'Scope-Gudang-' . $token)
            ->assertJsonPath('recordsFiltered', 1)
            ->assertJsonPath('data.0.adjustment_no', $warehouseDoc->adjustment_no)
            ->assertJsonPath('data.0.notes', 'Scope-Gudang-' . $token);

        // Scope toko hanya memuat dokumen toko.
        $fetch('outlet', 'Scope-Toko-' . $token)
            ->assertJsonPath('recordsFiltered', 1)
            ->assertJsonPath('data.0.adjustment_no', $storeDoc->adjustment_no)
            ->assertJsonPath('data.0.notes', 'Scope-Toko-' . $token);

        // Halaman index membawa scope ke view.
        $this->actingAs($admin)->withSession($session)
            ->get(route('inventory.adjustments', ['scope' => 'warehouse']))
            ->assertOk()
            ->assertViewHas('scope', 'warehouse');

        // Menu approval terpisah juga mengikuti scope & hanya memuat pending.
        $this->actingAs($admin)->withSession($session)
            ->get(route('inventory.adjustments.approvals', ['scope' => 'warehouse']))
            ->assertOk()
            ->assertViewHas('scope', 'warehouse')
            ->assertViewHas('status', \App\Models\StockAdjustment::STATUS_PENDING);

        $approvalUrl = route('inventory.adjustments.approvals.datatables') . '?' . http_build_query([
            'scope' => 'warehouse',
            'status' => \App\Models\StockAdjustment::STATUS_PENDING,
            'search' => ['value' => 'Scope-Gudang-' . $token],
            'length' => 10,
        ]);

        $this->actingAs($admin)->withSession($session)->getJson($approvalUrl)
            ->assertOk()
            ->assertJsonPath('recordsFiltered', 1)
            ->assertJsonPath('data.0.adjustment_no', $warehouseDoc->adjustment_no);

        // Satu menu approval di grup Manajemen, dengan filter jenis lokasi.
        $menus = \App\Helpers\Menu::getListMenu();
        $management = collect($menus)->firstWhere('id', 'menu-management');
        $this->assertNotNull($management);
        $managementIds = collect($management['children'] ?? [])->pluck('id')->all();
        $this->assertContains('menu-document-approval', $managementIds);
        $this->assertNotContains('menu-stock-adjustment-approval', $managementIds);
        $this->assertNotContains('menu-stock-adjustment-approval-warehouse', $managementIds);
        $this->assertNotContains('menu-stock-adjustment-approval-store', $managementIds);

        $this->actingAs($admin)->withSession($session)
            ->get(route('inventory.adjustments.approvals', ['location_type' => 'warehouse']))
            ->assertOk()
            ->assertViewHas('locationType', 'warehouse');

        $filteredApprovalUrl = route('inventory.adjustments.approvals.datatables') . '?' . http_build_query([
            'location_type' => 'warehouse',
            'status' => \App\Models\StockAdjustment::STATUS_PENDING,
            'search' => ['value' => $token],
            'length' => 50,
        ]);

        $filtered = $this->actingAs($admin)->withSession($session)->getJson($filteredApprovalUrl)->assertOk();
        $filteredIds = collect($filtered->json('data'))->pluck('adjustment_no')->all();
        $this->assertContains($warehouseDoc->adjustment_no, $filteredIds);
        $this->assertNotContains($storeDoc->adjustment_no, $filteredIds);

        // Form add mengikuti scope dan lokasi yang dipilih.
        $this->actingAs($admin)->withSession($session)
            ->get(route('inventory.adjustments.add', ['scope' => 'outlet', 'location_id' => $outlet->id]))
            ->assertOk()
            ->assertViewHas('scope', 'outlet')
            ->assertViewHas('locationId', fn ($id) => (int) $id === (int) $outlet->id);

        // Lokasi yang tidak sesuai scope ditolak.
        $this->actingAs($admin)->withSession($session)
            ->get(route('inventory.adjustments.add', ['scope' => 'warehouse', 'location_id' => $outlet->id]))
            ->assertRedirect(route('error.denied'));

        // Bersihkan dokumen uji.
        \App\Models\DocumentApproval::query()
            ->where('document_type', \App\Models\DocumentApproval::TYPE_STOCK_ADJUSTMENT)
            ->whereIn('document_id', [$warehouseDoc->id, $storeDoc->id])
            ->delete();
        \App\Models\StockAdjustmentItem::query()
            ->whereIn('adjustment_id', [$warehouseDoc->id, $storeDoc->id])
            ->delete();
        \App\Models\StockAdjustment::query()
            ->whereIn('id', [$warehouseDoc->id, $storeDoc->id])
            ->delete();
    }

    public function test_stock_transfer_submission_registers_in_central_approval_inbox(): void
    {
        $admin = $this->admin();
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(40.0, 40000.0, 90000.0);
        $user = $this->outletUser($outlet);

        $this->actingAs($user);

        $transfer = app(StockTransferService::class)->createOutletRequest([
            'to_location_id' => $outlet->id,
            'notes' => 'Permintaan untuk approval pusat',
            'items' => [['product_id' => $product->id, 'quantity' => 5]],
        ], (int) $user->user_id);

        $response = $this->withSession(['user' => $user->toArray()])
            ->postJson(route('stock-transfers.action'), [
                'primary_key' => Crypt::encryptString((string) $transfer->id),
                'action' => 'submit',
            ]);
        $response->assertOk();

        $approval = DocumentApproval::query()
            ->where('document_type', DocumentApproval::TYPE_STOCK_TRANSFER)
            ->where('document_id', (int) $transfer->id)
            ->first();

        $this->assertNotNull($approval);
        $this->assertSame(DocumentApproval::STATUS_PENDING, $approval->status);
        $this->assertSame(StockTransfer::STATUS_SUBMITTED, $transfer->refresh()->status);

        $this->actingAs($admin);
        app(DocumentApprovalService::class)->approve($approval, (int) $admin->user_id);

        $this->assertSame(DocumentApproval::STATUS_APPROVED, $approval->refresh()->status);
        $this->assertSame(StockTransfer::STATUS_APPROVED, $transfer->refresh()->status);
    }

    public function test_document_approval_inbox_lists_and_approves_documents(): void
    {
        $admin = $this->admin();
        $session = ['user' => $admin->toArray()];
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(10.0, 40000.0, 90000.0);
        $token = Str::upper(Str::random(8));

        // Ajukan penyesuaian stok outlet; dokumen harus menunggu approval.
        $this->actingAs($admin)->withSession($session)->post(route('inventory.adjustments.save'), [
            'scope' => 'outlet',
            'location_id' => $outlet->id,
            'type' => 'opname',
            'adjustment_date' => now()->toDateString(),
            'notes' => 'Inbox-' . $token,
            'items' => [
                ['product_id' => $product->id, 'physical_qty' => 7],
            ],
        ])->assertOk();

        $adjustment = \App\Models\StockAdjustment::query()
            ->where('notes', 'Inbox-' . $token)
            ->firstOrFail();

        $approval = DocumentApproval::query()
            ->where('document_type', DocumentApproval::TYPE_STOCK_ADJUSTMENT)
            ->where('document_id', (int) $adjustment->id)
            ->firstOrFail();

        $this->assertSame(DocumentApproval::STATUS_PENDING, $approval->status);

        $this->actingAs($admin)->withSession($session)
            ->get(route('document-approvals'))
            ->assertOk()
            ->assertSee(__('perfume.text_document_approval'), false);

        $url = route('document-approvals.datatables') . '?' . http_build_query([
            'document_type' => DocumentApproval::TYPE_STOCK_ADJUSTMENT,
            'status' => DocumentApproval::STATUS_PENDING,
            'search' => ['value' => $adjustment->adjustment_no],
            'length' => 10,
        ]);

        $this->actingAs($admin)->withSession($session)->getJson($url)
            ->assertOk()
            ->assertJsonPath('recordsFiltered', 1)
            ->assertJsonPath('data.0.document_no', $adjustment->adjustment_no);

        $this->actingAs($admin)->withSession($session)
            ->getJson(route('document-approvals.detail', ['approval' => (int) $approval->id]))
            ->assertOk()
            ->assertJsonPath('document_no', $adjustment->adjustment_no)
            ->assertJsonStructure(['document_type_label', 'item_columns', 'items', 'can_approve'])
            // Nama produk pada baris pertama tidak boleh kosong / "-".
            ->assertJsonPath('items.0.0', fn ($label) => str_contains((string) $label, (string) $product->product_code));

        $this->actingAs($admin)->withSession($session)
            ->postJson(route('document-approvals.approve', ['approval' => (int) $approval->id]), [
                'approval_notes' => 'Disetujui lewat inbox',
            ])
            ->assertOk()
            ->assertJsonPath('status', DocumentApproval::STATUS_APPROVED);

        $this->assertSame(DocumentApproval::STATUS_APPROVED, $approval->refresh()->status);
        $this->assertSame(\App\Models\StockAdjustment::STATUS_APPROVED, $adjustment->refresh()->status);

        // Bersihkan dokumen uji.
        DocumentApproval::query()->whereKey((int) $approval->id)->delete();
        \App\Models\StockAdjustmentItem::query()->where('adjustment_id', (int) $adjustment->id)->delete();
        \App\Models\StockAdjustment::query()->whereKey((int) $adjustment->id)->delete();
    }

    public function test_document_approval_datatables_returns_metrics_and_locations_by_type(): void
    {
        $admin = $this->makeAdmin();
        $outlet = $this->makeOutlet();
        $session = ['user' => $admin->toArray()];
        $warehouseId = (int) Location::defaultWarehouseId();

        // Semua jenis lokasi: outlet uji ikut dalam daftar lokasi filter.
        $all = $this->actingAs($admin)->withSession($session)
            ->getJson(route('document-approvals.datatables') . '?draw=1&start=0&length=10&status=pending')
            ->assertOk()
            ->assertJsonStructure(['metrics' => ['pending', 'approved_today', 'rejected'], 'locations']);
        $allIds = collect($all->json('locations'))->pluck('id')->all();
        $this->assertContains((int) $outlet->id, $allIds);
        $this->assertContains($warehouseId, $allIds);

        // Jenis outlet: daftar lokasi hanya berisi outlet (gudang tersingkir),
        // sehingga filter jenis lokasi dapat memakai AJAX tanpa reload halaman.
        $outletRes = $this->actingAs($admin)->withSession($session)
            ->getJson(route('document-approvals.datatables') . '?draw=1&start=0&length=10&status=pending&location_type=outlet')
            ->assertOk();
        $outletIds = collect($outletRes->json('locations'))->pluck('id')->all();
        $this->assertContains((int) $outlet->id, $outletIds);
        $this->assertNotContains($warehouseId, $outletIds);

        // location_id yang tipenya tidak cocok dengan location_type diabaikan.
        $mismatch = $this->actingAs($admin)->withSession($session)
            ->getJson(route('document-approvals.datatables') . '?' . http_build_query([
                'draw' => 1,
                'start' => 0,
                'length' => 10,
                'status' => 'pending',
                'location_type' => 'outlet',
                'location_id' => $warehouseId,
            ]))
            ->assertOk();
        $mismatchIds = collect($mismatch->json('locations'))->pluck('id')->all();
        $this->assertNotContains($warehouseId, $mismatchIds);
        $this->assertContains((int) $outlet->id, $mismatchIds);
    }

    public function test_stock_adjustment_approval_datatables_returns_locations_by_type(): void
    {
        $admin = $this->makeAdmin();
        $outlet = $this->makeOutlet();
        $session = ['user' => $admin->toArray()];
        $warehouseId = (int) Location::defaultWarehouseId();

        $res = $this->actingAs($admin)->withSession($session)
            ->getJson(route('inventory.adjustments.approvals.datatables') . '?draw=1&start=0&length=10&status=pending&location_type=outlet')
            ->assertOk()
            ->assertJsonStructure(['metrics' => ['pending', 'approved_today', 'rejected'], 'locations']);

        $ids = collect($res->json('locations'))->pluck('id')->all();
        $this->assertContains((int) $outlet->id, $ids);
        $this->assertNotContains($warehouseId, $ids);
    }

    public function test_stock_transfer_datatables_labels_origin_and_filters_by_origin(): void
    {
        $admin = $this->makeAdmin();
        $outlet = $this->makeOutlet();
        $product = $this->makeProduct(100.0, 40000.0, 90000.0);
        $outletUser = $this->outletUser($outlet);

        $adminSession = ['user' => $admin->toArray()];
        $outletSession = [
            'user' => array_merge($outletUser->toArray(), [
                'user_group' => [
                    'user_group_id' => (int) $outletUser->user_group_id,
                    'permissions' => json_encode(['menu-stock-transfers', 'menu-inventory']),
                ],
            ]),
        ];

        // (b) Transfer terkait penjualan internal (jalur faktur gudang).
        // Dibuat saat sesi admin aktif karena service menuntut akses gudang.
        $this->actingAs($admin)->withSession($adminSession);
        $order = app(InternalSaleService::class)->create([
            'buyer_location_id' => (int) $outlet->id,
            'items' => [['product_id' => (int) $product->id, 'quantity' => 3, 'unit_price' => 50000]],
            'tax_rate' => 0,
            'settlement_status' => SalesOrder::SETTLEMENT_PAID,
            'fulfill' => true,
        ], (int) $admin->user_id);
        $this->orderIds[] = (int) $order->id;
        $internalTransfer = StockTransfer::query()->where('internal_sale_id', $order->id)->firstOrFail();

        // (a) Permintaan dari sisi outlet.
        $this->actingAs($outletUser)->withSession($outletSession)
            ->post(route('stock-transfers.save'), [
                'to_location_id' => (int) $outlet->id,
                'request_date' => now()->toDateString(),
                'product_id' => [(int) $product->id],
                'quantity' => [2],
            ])->assertOk()->assertJsonStructure(['success']);
        $outletRequest = StockTransfer::query()
            ->where('to_location_id', $outlet->id)
            ->where('requested_by', $outletUser->user_id)
            ->whereNull('internal_sale_id')
            ->latest('id')->firstOrFail();

        // (c) Transfer yang dibuat gudang/admin (tanpa faktur).
        $this->actingAs($admin)->withSession($adminSession)
            ->post(route('stock-transfers.save'), [
                'to_location_id' => (int) $outlet->id,
                'request_date' => now()->toDateString(),
                'product_id' => [(int) $product->id],
                'quantity' => [1],
            ])->assertOk()->assertJsonStructure(['success']);
        $warehouseTransfer = StockTransfer::query()
            ->where('to_location_id', $outlet->id)
            ->where('requested_by', $admin->user_id)
            ->whereNull('internal_sale_id')
            ->latest('id')->firstOrFail();

        $base = route('stock-transfers.datatables') . '?draw=1&start=0&length=100&status=all';
        $rows = collect($this->actingAs($admin)->withSession($adminSession)
            ->getJson($base)->assertOk()->json('data'))
            ->keyBy('id');

        $this->assertSame('outlet_request', $rows[(int) $outletRequest->id]['origin'] ?? null);
        $this->assertSame('internal_sale', $rows[(int) $internalTransfer->id]['origin'] ?? null);
        $this->assertSame('warehouse', $rows[(int) $warehouseTransfer->id]['origin'] ?? null);
        $this->assertStringContainsString(
            __('perfume.text_transfer_origin_outlet_request'),
            (string) ($rows[(int) $outletRequest->id]['origin_badge'] ?? '')
        );

        // Filter asal menyaring daftar sesuai jenisnya.
        $filtered = $this->actingAs($admin)->withSession($adminSession)
            ->getJson($base . '&origin=outlet_request')->assertOk();
        $filteredIds = collect($filtered->json('data'))->pluck('id')->all();
        $this->assertContains((int) $outletRequest->id, $filteredIds);
        $this->assertNotContains((int) $internalTransfer->id, $filteredIds);
        $this->assertNotContains((int) $warehouseTransfer->id, $filteredIds);

        // Filter periode (request_date) menyaring daftar & metrik transfer.
        $today = now()->toDateString();
        $period = $this->actingAs($admin)->withSession($adminSession)
            ->getJson($base . '&start_date=' . $today . '&end_date=' . $today)->assertOk();
        $periodIds = collect($period->json('data'))->pluck('id')->all();
        $this->assertContains((int) $outletRequest->id, $periodIds);
        $this->assertContains((int) $warehouseTransfer->id, $periodIds);

        $future = $this->actingAs($admin)->withSession($adminSession)
            ->getJson($base . '&start_date=2999-01-01&end_date=2999-01-02')->assertOk();
        $futureIds = collect($future->json('data'))->pluck('id')->all();
        $this->assertNotContains((int) $outletRequest->id, $futureIds);
        $this->assertNotContains((int) $internalTransfer->id, $futureIds);

        $metrics = $this->actingAs($admin)->withSession($adminSession)
            ->getJson(route('stock-transfers.metrics') . '?start_date=2999-01-01&end_date=2999-01-02')
            ->assertOk();
        $this->assertSame(0, (int) $metrics->json('total'));

        // Transfer (a) & (c) dibersihkan manual; penjualan internal + transfer
        // terkait dibersihkan tearDown lewat $this->orderIds.
        foreach ([$outletRequest->id, $warehouseTransfer->id] as $transferId) {
            StockTransferItem::query()->where('stock_transfer_id', $transferId)->delete();
            StockTransfer::query()->whereKey($transferId)->delete();
        }
    }

    public function test_stock_transfer_supports_inter_outlet_and_return_to_warehouse(): void
    {
        $outletA = $this->makeOutlet();
        $outletB = $this->makeOutlet();
        $product = $this->makeProduct(100.0, 40000.0, 90000.0);
        $supervisor = $this->supervisorUser([$outletA, $outletB]);
        $warehouseId = (int) Location::defaultWarehouseId();

        $supervisorSession = ['user' => $supervisor->toArray()];

        // Supervisor membuat transfer antar toko A -> B.
        $this->actingAs($supervisor)->withSession($supervisorSession)
            ->post(route('stock-transfers.save'), [
                'from_location_id' => (int) $outletA->id,
                'to_location_id' => (int) $outletB->id,
                'request_date' => now()->toDateString(),
                'product_id' => [(int) $product->id],
                'quantity' => [2],
            ])->assertOk()->assertJsonStructure(['success']);
        $interStore = StockTransfer::query()
            ->where('from_location_id', $outletA->id)
            ->where('to_location_id', $outletB->id)
            ->latest('id')->firstOrFail();

        // Supervisor membuat retur B -> gudang.
        $this->actingAs($supervisor)->withSession($supervisorSession)
            ->post(route('stock-transfers.save'), [
                'from_location_id' => (int) $outletB->id,
                'to_location_id' => $warehouseId,
                'request_date' => now()->toDateString(),
                'product_id' => [(int) $product->id],
                'quantity' => [1],
            ])->assertOk()->assertJsonStructure(['success']);
        $returnTransfer = StockTransfer::query()
            ->where('from_location_id', $outletB->id)
            ->where('to_location_id', $warehouseId)
            ->latest('id')->firstOrFail();

        // Keduanya terlihat oleh supervisor (sisi asal) dan berlabel location.
        $base = route('stock-transfers.datatables') . '?draw=1&start=0&length=100&status=all';
        $rows = collect($this->actingAs($supervisor)->withSession($supervisorSession)
            ->getJson($base)->assertOk()->json('data'))->keyBy('id');
        $this->assertSame('location', $rows[(int) $interStore->id]['origin'] ?? null);
        $this->assertSame('location', $rows[(int) $returnTransfer->id]['origin'] ?? null);

        $filtered = $this->actingAs($supervisor)->withSession($supervisorSession)
            ->getJson($base . '&origin=location')->assertOk();
        $filteredIds = collect($filtered->json('data'))->pluck('id')->all();
        $this->assertContains((int) $interStore->id, $filteredIds);
        $this->assertContains((int) $returnTransfer->id, $filteredIds);

        // Detail dapat dibuka sisi tujuan (staf outlet B) dengan label asal lokasi.
        $outletBUser = $this->outletUser($outletB);
        $this->actingAs($outletBUser)->withSession(['user' => $outletBUser->toArray()])
            ->get(route('stock-transfers.show', ['primary_key' => Crypt::encryptString((string) $interStore->id)]))
            ->assertOk()
            ->assertSee(__('perfume.text_transfer_origin_location'), false);

        // Bersihkan dokumen uji; item produk ikut dibersihkan tearDown lewat productIds.
        foreach ([$interStore->id, $returnTransfer->id] as $transferId) {
            StockTransferItem::query()->where('stock_transfer_id', $transferId)->delete();
            StockTransfer::query()->whereKey($transferId)->delete();
        }
    }
}
