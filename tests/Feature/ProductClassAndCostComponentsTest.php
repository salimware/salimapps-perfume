<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\CostComponent;
use App\Models\PosPayment;
use App\Models\Product;
use App\Models\ProductCostComponent;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\StockLedger;
use App\Models\Unit;
use App\Models\User;
use App\Services\ReportService;
use App\Services\SalesService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProductClassAndCostComponentsTest extends TestCase
{
    /** @var list<int> */
    private array $createdProductIds = [];

    /** @var list<int> */
    private array $createdComponentIds = [];

    /** @var list<int> */
    private array $createdOrderIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdOrderIds)) {
            PosPayment::whereIn('sales_order_id', $this->createdOrderIds)->delete();
            SalesOrderItem::whereIn('sales_order_id', $this->createdOrderIds)->delete();
            SalesOrder::whereIn('id', $this->createdOrderIds)->delete();
        }

        if (!empty($this->createdProductIds)) {
            StockLedger::whereIn('product_id', $this->createdProductIds)->delete();
            ProductCostComponent::whereIn('product_id', $this->createdProductIds)->delete();
            // Saldo stok per lokasi wajib ikut dibersihkan: tanpa ini baris
            // product_stocks menjadi yatim dan mengotori rekonsiliasi stok dev.
            DB::table('product_stocks')->whereIn('product_id', $this->createdProductIds)->delete();
            Product::whereIn('id', $this->createdProductIds)->delete();
        }

        if (!empty($this->createdComponentIds)) {
            ProductCostComponent::whereIn('cost_component_id', $this->createdComponentIds)->delete();
            CostComponent::whereIn('id', $this->createdComponentIds)->delete();
        }

        parent::tearDown();
    }

    private function getAdminSession(): array
    {
        $user = User::where('user_id', 1)->firstOrFail();

        return [
            'user' => $user,
            'session' => [
                'user' => $user->toArray(),
                'user_id' => $user->user_id,
                'user_group_id' => $user->user_group_id,
                'username' => $user->username,
                'logged_in' => true,
            ],
        ];
    }

    private function createUnitIfMissing(string $symbol = 'pcs'): Unit
    {
        return Unit::firstOrCreate(
            ['symbol' => $symbol],
            ['name' => strtoupper($symbol), 'type' => 'piece', 'is_active' => true]
        );
    }

    public function test_product_auto_derives_item_class_from_type_when_omitted(): void
    {
        $unit = $this->createUnitIfMissing('pcs');

        $raw = Product::create([
            'product_code' => 'TEST-CLS-RAW-' . strtoupper(Str::random(5)),
            'name' => 'Test Raw Material',
            'slug' => 'test-cls-raw-' . Str::lower(Str::random(6)),
            'type' => 'fragrance_oil',
            'base_unit_id' => $unit->id,
            'cost_price' => 1000,
            'retail_price' => 2000,
        ]);
        $this->createdProductIds[] = (int) $raw->id;

        $finished = Product::create([
            'product_code' => 'TEST-CLS-FIN-' . strtoupper(Str::random(5)),
            'name' => 'Test Finished Perfume',
            'slug' => 'test-cls-fin-' . Str::lower(Str::random(6)),
            'type' => 'finished_perfume',
            'base_unit_id' => $unit->id,
            'cost_price' => 25000,
            'retail_price' => 75000,
        ]);
        $this->createdProductIds[] = (int) $finished->id;

        $service = Product::create([
            'product_code' => 'TEST-CLS-SRV-' . strtoupper(Str::random(5)),
            'name' => 'Jasa Racik Khusus',
            'slug' => 'test-cls-srv-' . Str::lower(Str::random(6)),
            'type' => 'accessory',
            'item_class' => Product::ITEM_CLASS_SERVICE,
            'base_unit_id' => $unit->id,
            'cost_price' => 0,
            'retail_price' => 10000,
        ]);
        $this->createdProductIds[] = (int) $service->id;

        $this->assertSame(Product::ITEM_CLASS_RAW_MATERIAL, $raw->item_class);
        $this->assertSame(Product::ITEM_CLASS_FINISHED_GOOD, $finished->item_class);
        $this->assertSame(Product::ITEM_CLASS_SERVICE, $service->item_class);
    }

    public function test_quick_store_cost_component_and_validation(): void
    {
        $auth = $this->getAdminSession();

        $invalid = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/cost-components/quick-store', [
                'name' => '',
                'type' => 'invalid_type',
                'default_cost' => -100,
            ]);

        $invalid->assertStatus(422)
            ->assertJsonStructure(['error' => ['name', 'type', 'default_cost']]);

        $valid = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/cost-components/quick-store', [
                'name' => 'Hardbox Magnetik Test',
                'type' => CostComponent::TYPE_PACKAGING,
                'default_cost' => 4500,
            ]);

        $valid->assertStatus(200)
            ->assertJsonPath('component.name', 'Hardbox Magnetik Test')
            ->assertJsonPath('component.type', CostComponent::TYPE_PACKAGING)
            ->assertJsonPath('component.default_cost', 4500);

        $createdId = (int) $valid->json('component.id');
        $this->createdComponentIds[] = $createdId;

        $this->assertDatabaseHas('cost_components', [
            'id' => $createdId,
            'name' => 'Hardbox Magnetik Test',
            'type' => 'packaging',
            'default_cost' => 4500.00,
        ]);
    }

    public function test_product_save_syncs_item_class_cost_components_and_filters_endpoints(): void
    {
        $auth = $this->getAdminSession();
        $unit = $this->createUnitIfMissing('pcs');

        $compBox = CostComponent::create([
            'code' => 'TEST-CC-BOX-' . strtoupper(Str::random(4)),
            'name' => 'Box Test',
            'type' => CostComponent::TYPE_PACKAGING,
            'default_cost' => 3000,
            'is_active' => true,
        ]);
        $compLabel = CostComponent::create([
            'code' => 'TEST-CC-LBL-' . strtoupper(Str::random(4)),
            'name' => 'Label Test',
            'type' => CostComponent::TYPE_PACKAGING,
            'default_cost' => 500,
            'is_active' => true,
        ]);
        $this->createdComponentIds[] = (int) $compBox->id;
        $this->createdComponentIds[] = (int) $compLabel->id;

        $code = 'TEST-FG-' . strtoupper(Str::random(6));

        // 1. Create finished_good product with 2 cost components
        $saveResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/products/save', [
                'product_code' => $code,
                'name' => 'EDP Signature Test 50ml',
                'type' => 'finished_perfume',
                'item_class' => Product::ITEM_CLASS_FINISHED_GOOD,
                'gender' => 'unisex',
                'base_unit_id' => $unit->id,
                'cost_price' => 30000,
                'retail_price' => 95000,
                'stock_quantity' => 20,
                'min_stock_alert' => 5,
                'is_active' => 1,
                'cost_components' => [
                    [
                        'cost_component_id' => $compBox->id,
                        'quantity' => 1,
                        'unit_cost' => 3000,
                        'notes' => 'Box luar',
                    ],
                    [
                        'cost_component_id' => $compLabel->id,
                        'quantity' => 2,
                        'unit_cost' => 500,
                        'notes' => 'Label depan & belakang',
                    ],
                ],
            ]);

        $saveResponse->assertStatus(200)
            ->assertJson(['success' => __('perfume.success_save')]);

        $product = Product::with('costComponentLines')->where('product_code', $code)->firstOrFail();
        $this->createdProductIds[] = (int) $product->id;

        $this->assertSame(Product::ITEM_CLASS_FINISHED_GOOD, $product->item_class);
        $this->assertCount(2, $product->costComponentLines);
        $this->assertEqualsWithDelta(4000.0, $product->component_cost, 0.01);
        $this->assertEqualsWithDelta(34000.0, $product->full_cost, 0.01);

        // 2. DataTables filter by item_class=finished_good returns the product with full_cost
        $dtResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson('/admin/products/datatables?' . http_build_query([
                'draw' => 1,
                'start' => 0,
                'length' => 20,
                'item_class' => Product::ITEM_CLASS_FINISHED_GOOD,
                'search' => ['value' => $code],
            ]));

        $dtResponse->assertStatus(200);
        $rows = $dtResponse->json('data');
        $this->assertCount(1, $rows);
        $this->assertSame(Product::ITEM_CLASS_FINISHED_GOOD, $rows[0]['item_class']);
        $this->assertEqualsWithDelta(4000.0, (float) $rows[0]['component_cost'], 0.01);
        $this->assertEqualsWithDelta(34000.0, (float) $rows[0]['full_cost'], 0.01);

        // 3. Filtering by raw_material excludes this finished_good
        $dtRaw = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson('/admin/products/datatables?' . http_build_query([
                'draw' => 1,
                'start' => 0,
                'length' => 20,
                'item_class' => Product::ITEM_CLASS_RAW_MATERIAL,
                'search' => ['value' => $code],
            ]));
        $dtRaw->assertStatus(200);
        $this->assertCount(0, $dtRaw->json('data'));

        // 4. Quick search & POS search filter by item_class
        $quickFinished = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson('/admin/products/quick-search?q=' . urlencode($code) . '&item_class=finished_good');
        $quickFinished->assertStatus(200)->assertJsonFragment(['product_code' => $code]);

        $posFinished = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson('/admin/pos/search?q=' . urlencode($code) . '&item_class=finished_good');
        $posFinished->assertStatus(200)->assertJsonFragment(['product_code' => $code]);

        $posRaw = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson('/admin/pos/search?q=' . urlencode($code) . '&item_class=raw_material');
        $posRaw->assertStatus(200)->assertJsonCount(0, 'results');

        // 5. Update product replaces cost components cleanly
        $primaryKey = Crypt::encryptString((string) $product->id);
        $updateResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/products/save', [
                'primary_key' => $primaryKey,
                'product_code' => $code,
                'name' => 'EDP Signature Test 50ml Updated',
                'type' => 'finished_perfume',
                'item_class' => Product::ITEM_CLASS_FINISHED_GOOD,
                'gender' => 'unisex',
                'base_unit_id' => $unit->id,
                'cost_price' => 30000,
                'retail_price' => 95000,
                'stock_quantity' => 20,
                'min_stock_alert' => 5,
                'is_active' => 1,
                'cost_components' => [
                    [
                        'cost_component_id' => $compBox->id,
                        'quantity' => 1,
                        'unit_cost' => 3500,
                    ],
                ],
            ]);
        $updateResponse->assertStatus(200);

        $product->refresh();
        $product->load('costComponentLines');
        $this->assertCount(1, $product->costComponentLines);
        $this->assertEqualsWithDelta(33500.0, $product->full_cost, 0.01);

        // 6. Deleting product cleans up product_cost_components rows
        $deleteResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/products/delete', [
                'selected' => [$primaryKey],
            ]);
        $deleteResponse->assertStatus(200);
        $this->assertSame(0, ProductCostComponent::where('product_id', $product->id)->count());
    }

    public function test_sales_ledger_and_profit_loss_report_include_cost_components(): void
    {
        $unit = $this->createUnitIfMissing('pcs');

        $comp = CostComponent::create([
            'code' => 'TEST-CC-RPT-' . strtoupper(Str::random(4)),
            'name' => 'Kemasan & Jasa Test',
            'type' => CostComponent::TYPE_PACKAGING,
            'default_cost' => 5000,
            'is_active' => true,
        ]);
        $this->createdComponentIds[] = (int) $comp->id;

        $product = Product::create([
            'product_code' => 'TEST-RPT-FG-' . strtoupper(Str::random(5)),
            'name' => 'Parfum Jadi P&L Test',
            'slug' => 'parfum-jadi-pl-' . Str::lower(Str::random(6)),
            'type' => 'finished_perfume',
            'item_class' => Product::ITEM_CLASS_FINISHED_GOOD,
            'base_unit_id' => $unit->id,
            'cost_price' => 20000,
            'retail_price' => 60000,
            'stock_quantity' => 10,
            'min_stock_alert' => 2,
            'is_active' => true,
        ]);
        $this->createdProductIds[] = (int) $product->id;

        ProductCostComponent::create([
            'product_id' => $product->id,
            'cost_component_id' => $comp->id,
            'quantity' => 1,
            'unit_cost' => 5000,
            'subtotal' => 5000,
        ]);

        // Full cost = 20.000 + 5.000 = 25.000; jual 2 pcs @ 60.000 = 120.000, COGS = 50.000
        $salesService = app(SalesService::class);
        $order = $salesService->createSale([
            'order_type' => SalesOrder::TYPE_RETAIL,
            'order_date' => '2026-01-15',
            'user_id' => 1,
            'items' => [
                [
                    'item_type' => SalesOrderItem::TYPE_DIRECT,
                    'product_id' => $product->id,
                    'quantity' => 2,
                    'unit_price' => 60000,
                ],
            ],
            'payments' => [
                [
                    'method' => PosPayment::METHOD_CASH,
                    'amount' => 120000,
                ],
            ],
        ]);
        $this->createdOrderIds[] = (int) $order->id;
        $order->update(['order_date' => '2026-01-15']);

        // Pastikan kartu stok mencatat unit_cost = full_cost (25.000)
        $ledger = StockLedger::where('product_id', $product->id)
            ->where('reference_id', $order->id)
            ->firstOrFail();
        $this->assertEqualsWithDelta(25000.0, (float) $ledger->unit_cost, 0.01);

        // Pastikan ReportService::getProfitAndLossReport menghitung COGS = 2 * 25.000 = 50.000
        $reportService = app(ReportService::class);
        $report = $reportService->getProfitAndLossReport('2026-01-15', '2026-01-15', 'retail');
        $this->assertEqualsWithDelta(120000.0, $report['summary']['net_sales'], 0.01);
        $this->assertEqualsWithDelta(50000.0, $report['summary']['total_cogs'], 0.01);
        $this->assertEqualsWithDelta(70000.0, $report['summary']['gross_profit'], 0.01);
    }
}
