<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\FragranceProfile;
use App\Models\PerfumeBrand;
use App\Models\PosPayment;
use App\Models\Product;
use App\Models\SalesItemComponent;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\StockLedger;
use App\Models\Unit;
use App\Models\User;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;

class ReportsAndCatalogSprint6Test extends TestCase
{
    /** @var list<int> */
    private array $createdOrderIds = [];

    /** @var list<int> */
    private array $createdProductIds = [];

    /** @var list<int> */
    private array $createdProfileIds = [];

    /** @var list<int> */
    private array $createdBrandIds = [];

    protected function tearDown(): void
    {
        if ($this->createdOrderIds !== []) {
            PosPayment::query()->whereIn('sales_order_id', $this->createdOrderIds)->delete();
            $itemIds = SalesOrderItem::query()->whereIn('sales_order_id', $this->createdOrderIds)->pluck('id')->all();
            if ($itemIds !== []) {
                SalesItemComponent::query()->whereIn('sales_order_item_id', $itemIds)->delete();
                SalesOrderItem::query()->whereIn('id', $itemIds)->delete();
            }
            SalesOrder::query()->whereIn('id', $this->createdOrderIds)->delete();
            $this->createdOrderIds = [];
        }

        if ($this->createdProductIds !== []) {
            StockLedger::query()->whereIn('product_id', $this->createdProductIds)->delete();
            Product::query()->whereIn('id', $this->createdProductIds)->delete();
            $this->createdProductIds = [];
        }

        if ($this->createdBrandIds !== []) {
            PerfumeBrand::query()->whereIn('id', $this->createdBrandIds)->delete();
            $this->createdBrandIds = [];
        }

        if ($this->createdProfileIds !== []) {
            FragranceProfile::query()->whereIn('id', $this->createdProfileIds)->delete();
            $this->createdProfileIds = [];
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

    private function makeBrand(string $name = 'Luzi Swiss'): PerfumeBrand
    {
        $code = Str::random(4);
        $brand = PerfumeBrand::query()->create([
            'name' => $name . ' ' . $code,
            'slug' => Str::slug($name . ' ' . $code),
            'country' => 'Switzerland',
            'is_active' => true,
        ]);
        $this->createdBrandIds[] = (int) $brand->id;
        return $brand;
    }

    private function makeProfile(string $name = 'Woody Oriental'): FragranceProfile
    {
        $code = Str::random(4);
        $profile = FragranceProfile::query()->create([
            'name' => $name . ' ' . $code,
            'slug' => Str::slug($name . ' ' . $code),
            'color_badge' => '#8b5cf6',
            'is_active' => true,
        ]);
        $this->createdProfileIds[] = (int) $profile->id;
        return $profile;
    }

    private function makeProduct(array $attributes = []): Product
    {
        $unit = Unit::firstOrCreate(
            ['symbol' => 'ml'],
            ['name' => 'Mililiter', 'type' => 'volume', 'is_base' => true]
        );

        $code = 'TEST-SPRINT6-' . strtoupper(Str::random(6));

        $product = Product::query()->create(array_merge([
            'product_code' => $code,
            'name' => 'Parfum ' . $code,
            'slug' => strtolower($code),
            'type' => 'fragrance_oil',
            'gender' => 'unisex',
            'base_unit_id' => $unit->id,
            'cost_price' => 12000.0,
            'retail_price' => 30000.0,
            'stock_quantity' => 100.0,
            'min_stock_alert' => 10.0,
            'top_notes' => 'Bergamot, Grapefruit',
            'middle_notes' => 'Pink Pepper, Geranium',
            'base_notes' => 'Vetiver, Cedarwood, Benzoin',
            'description' => 'Aroma elegan dengan perpaduan citrus segar dan woody hangat.',
            'is_active' => true,
        ], $attributes));

        $this->createdProductIds[] = (int) $product->id;
        return $product;
    }

    public function test_profit_and_loss_report_service_calculates_cogs_margins_and_channels(): void
    {
        $brand = $this->makeBrand('Luzi');
        $profile = $this->makeProfile('Woody');
        $oil = $this->makeProduct([
            'brand_id' => $brand->id,
            'fragrance_profile_id' => $profile->id,
            'cost_price' => 100.0,
            'retail_price' => 300.0,
        ]);
        $solvent = $this->makeProduct(['cost_price' => 20.0, 'retail_price' => 50.0]);
        $bottle = $this->makeProduct(['type' => 'bottle', 'cost_price' => 3000.0, 'retail_price' => 5000.0]);

        $today = Carbon::today()->toDateString();

        // 1. Create Retail POS Order with Custom Blend
        // Qty: 20ml oil (cost 2000), 10ml solvent (cost 200), 1 bottle (cost 3000) -> COGS = 5200. Grand Total = 35000.
        $retailOrder = SalesOrder::query()->create([
            'order_no' => 'SO-TEST-RET-' . Str::random(5),
            'order_type' => SalesOrder::TYPE_RETAIL,
            'order_date' => $today,
            'subtotal' => 35000.0,
            'discount_amount' => 0.0,
            'tax_amount' => 0.0,
            'shipping_cost' => 0.0,
            'grand_total' => 35000.0,
            'paid_amount' => 35000.0,
            'change_amount' => 0.0,
            'payment_status' => SalesOrder::PAYMENT_PAID,
            'status' => SalesOrder::STATUS_COMPLETED,
        ]);
        $this->createdOrderIds[] = (int) $retailOrder->id;

        $blendItem = SalesOrderItem::query()->create([
            'sales_order_id' => $retailOrder->id,
            'item_type' => SalesOrderItem::TYPE_BLEND,
            'product_name' => 'Blend 30ml Super',
            'unit_symbol' => 'btl',
            'quantity' => 1.0,
            'unit_price' => 35000.0,
            'subtotal' => 35000.0,
        ]);

        SalesItemComponent::query()->create([
            'sales_order_item_id' => $blendItem->id,
            'component_product_id' => $oil->id,
            'component_type' => 'fragrance_oil',
            'qty_used' => 20.0,
            'unit_cost' => 100.0,
            'subtotal_cost' => 2000.0,
        ]);
        SalesItemComponent::query()->create([
            'sales_order_item_id' => $blendItem->id,
            'component_product_id' => $solvent->id,
            'component_type' => 'solvent',
            'qty_used' => 10.0,
            'unit_cost' => 20.0,
            'subtotal_cost' => 200.0,
        ]);
        SalesItemComponent::query()->create([
            'sales_order_item_id' => $blendItem->id,
            'component_product_id' => $bottle->id,
            'component_type' => 'bottle',
            'qty_used' => 1.0,
            'unit_cost' => 3000.0,
            'subtotal_cost' => 3000.0,
        ]);

        PosPayment::query()->create([
            'sales_order_id' => $retailOrder->id,
            'method' => 'cash',
            'amount' => 35000.0,
        ]);

        // 2. Create Wholesale B2B Order with Direct Product
        // Direct product: 5 units of oil at cost 100 -> COGS = 500. Subtotal 1500, discount 100 -> Grand Total = 1400.
        $wholesaleOrder = SalesOrder::query()->create([
            'order_no' => 'SO-TEST-WHO-' . Str::random(5),
            'order_type' => SalesOrder::TYPE_WHOLESALE,
            'order_date' => $today,
            'subtotal' => 1500.0,
            'discount_amount' => 100.0,
            'tax_amount' => 0.0,
            'shipping_cost' => 0.0,
            'grand_total' => 1400.0,
            'paid_amount' => 1400.0,
            'change_amount' => 0.0,
            'payment_status' => SalesOrder::PAYMENT_PAID,
            'status' => SalesOrder::STATUS_COMPLETED,
        ]);
        $this->createdOrderIds[] = (int) $wholesaleOrder->id;

        SalesOrderItem::query()->create([
            'sales_order_id' => $wholesaleOrder->id,
            'product_id' => $oil->id,
            'item_type' => SalesOrderItem::TYPE_DIRECT,
            'product_code' => $oil->product_code,
            'product_name' => $oil->name,
            'unit_symbol' => 'ml',
            'quantity' => 5.0,
            'unit_price' => 300.0,
            'discount_amount' => 100.0,
            'subtotal' => 1400.0,
        ]);

        /** @var ReportService $reportService */
        $reportService = app(ReportService::class);
        $report = $reportService->getProfitAndLossReport($today, $today);

        // Verify summary
        $this->assertGreaterThanOrEqual(2, $report['summary']['total_orders']);
        $this->assertGreaterThanOrEqual(36400.0, $report['summary']['net_sales']);
        $this->assertGreaterThanOrEqual(5700.0, $report['summary']['total_cogs']); // 5200 + 500
        $this->assertGreaterThanOrEqual(30700.0, $report['summary']['gross_profit']);
        $this->assertGreaterThan(0.0, $report['summary']['gross_margin_pct']);

        // Verify channels
        $this->assertGreaterThanOrEqual(1, $report['channels']['retail_pos']['count']);
        $this->assertGreaterThanOrEqual(35000.0, $report['channels']['retail_pos']['net_sales']);
        $this->assertGreaterThanOrEqual(5200.0, $report['channels']['retail_pos']['cogs']);

        $this->assertGreaterThanOrEqual(1, $report['channels']['wholesale_b2b']['count']);
        $this->assertGreaterThanOrEqual(1400.0, $report['channels']['wholesale_b2b']['net_sales']);
        $this->assertGreaterThanOrEqual(500.0, $report['channels']['wholesale_b2b']['cogs']);
    }

    public function test_best_sellers_and_olfactory_distribution_report(): void
    {
        $brand = $this->makeBrand('Iberchem');
        $profile = $this->makeProfile('Citrus Fresh');
        $oil = $this->makeProduct([
            'brand_id' => $brand->id,
            'fragrance_profile_id' => $profile->id,
            'cost_price' => 150.0,
            'retail_price' => 500.0,
        ]);

        $today = Carbon::today()->toDateString();

        $order = SalesOrder::query()->create([
            'order_no' => 'SO-TEST-BST-' . Str::random(5),
            'order_type' => SalesOrder::TYPE_RETAIL,
            'order_date' => $today,
            'subtotal' => 50000.0,
            'discount_amount' => 0.0,
            'tax_amount' => 0.0,
            'shipping_cost' => 0.0,
            'grand_total' => 50000.0,
            'paid_amount' => 50000.0,
            'payment_status' => SalesOrder::PAYMENT_PAID,
            'status' => SalesOrder::STATUS_COMPLETED,
        ]);
        $this->createdOrderIds[] = (int) $order->id;

        SalesOrderItem::query()->create([
            'sales_order_id' => $order->id,
            'product_id' => $oil->id,
            'item_type' => SalesOrderItem::TYPE_DIRECT,
            'product_code' => $oil->product_code,
            'product_name' => $oil->name,
            'unit_symbol' => 'ml',
            'quantity' => 100.0,
            'unit_price' => 500.0,
            'discount_amount' => 0.0,
            'subtotal' => 50000.0,
        ]);

        /** @var ReportService $reportService */
        $reportService = app(ReportService::class);
        $report = $reportService->getTopSellingFragrancesReport($today, $today, 10);

        $this->assertNotEmpty($report['rankings']);
        $matched = collect($report['rankings'])->firstWhere('product_id', $oil->id);
        $this->assertNotNull($matched);
        $this->assertEquals(100.0, $matched['total_qty']);
        $this->assertEquals(50000.0, $matched['total_revenue']);

        $this->assertNotEmpty($report['olfactory_distribution']);
        $matchedProfile = collect($report['olfactory_distribution'])->firstWhere('profile_id', $profile->id);
        $this->assertNotNull($matchedProfile);
        $this->assertGreaterThan(0.0, $matchedProfile['total_volume']);
    }

    public function test_cash_flow_and_stock_audit_reports(): void
    {
        $today = Carbon::today()->toDateString();
        /** @var ReportService $reportService */
        $reportService = app(ReportService::class);

        // Cash flow report
        $cashFlow = $reportService->getCashFlowReport($today, $today);
        $this->assertArrayHasKey('total_inflow', $cashFlow);
        $this->assertArrayHasKey('total_outflow', $cashFlow);
        $this->assertArrayHasKey('net_cash_flow', $cashFlow);
        $this->assertArrayHasKey('daily', $cashFlow);

        // Stock audit report
        $stockAudit = $reportService->getStockMovementAuditReport($today, $today);
        $this->assertArrayHasKey('summary', $stockAudit);
        $this->assertArrayHasKey('by_type', $stockAudit);
        $this->assertArrayHasKey('records', $stockAudit);
        $this->assertArrayHasKey('pos_sale', $stockAudit['by_type']);
        $this->assertArrayHasKey('purchase_receive', $stockAudit['by_type']);
    }

    public function test_admin_can_access_report_views_and_streamed_csv_exports(): void
    {
        $admin = $this->getAdminSession();

        // 1. Profit & Loss View
        $resp = $this->actingAs($admin['user'])->withSession($admin['session'])->get(route('perfume.reports.profit_loss'));
        $resp->assertStatus(200);
        $resp->assertSee(__('perfume.text_report_profit_loss_title'));

        // 2. Best Sellers View
        $resp = $this->actingAs($admin['user'])->withSession($admin['session'])->get(route('perfume.reports.best_sellers'));
        $resp->assertStatus(200);
        $resp->assertSee(__('perfume.text_report_best_sellers_title'));

        // 3. Cash Flow View
        $resp = $this->actingAs($admin['user'])->withSession($admin['session'])->get(route('perfume.reports.cash_flow'));
        $resp->assertStatus(200);
        $resp->assertSee(__('perfume.text_report_cash_flow_title'));

        // 4. Stock Movement Audit View
        $resp = $this->actingAs($admin['user'])->withSession($admin['session'])->get(route('perfume.reports.stock_audit'));
        $resp->assertStatus(200);
        $resp->assertSee(__('perfume.text_report_stock_audit_title'));

        // 5. CSV Exports
        foreach (['profit-loss', 'best-sellers', 'cash-flow', 'stock-audit'] as $type) {
            $csvResp = $this->actingAs($admin['user'])->withSession($admin['session'])->get(route('perfume.reports.export', ['type' => $type]));
            $csvResp->assertStatus(200);
            $this->assertStringContainsString('text/csv', (string) $csvResp->headers->get('Content-Type'));
        }
    }

    public function test_public_perfume_catalog_and_whatsapp_order_integration(): void
    {
        $brand = $this->makeBrand('Luzi Swiss');
        $profile = $this->makeProfile('Oriental Floral');
        $product = $this->makeProduct([
            'name' => 'Baccarat Rouge 540 Scent',
            'slug' => 'baccarat-rouge-540-' . strtolower(Str::random(5)),
            'brand_id' => $brand->id,
            'fragrance_profile_id' => $profile->id,
            'top_notes' => 'Jasmine, Saffron',
            'middle_notes' => 'Amberwood, Ambergris',
            'base_notes' => 'Fir Resin, Cedar',
            'retail_price' => 25000.0,
            'is_active' => true,
        ]);

        // 1. Public Catalog Index
        $response = $this->get(route('catalog.perfume.index'));
        $response->assertStatus(200);
        $response->assertSee('Katalog Aroma & Parfum');
        $response->assertSee($product->name);

        // 2. Public Catalog Search Filter
        $searchResponse = $this->get(route('catalog.perfume.index', ['q' => 'Baccarat']));
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee($product->name);

        // 3. Public API Search
        $apiResponse = $this->getJson(route('catalog.perfume.search', ['term' => 'Baccarat']));
        $apiResponse->assertStatus(200);
        $apiResponse->assertJsonStructure(['results']);
        $this->assertNotEmpty($apiResponse->json('results'));

        // 4. Public Single Product Show Page
        $detailResponse = $this->get(route('catalog.perfume.show', ['slug' => $product->slug]));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($product->name);
        $detailResponse->assertSee('Piramida Aroma');
        $detailResponse->assertSee('Jasmine, Saffron');
        $detailResponse->assertSee('Amberwood, Ambergris');
        $detailResponse->assertSee('Fir Resin, Cedar');
        $detailResponse->assertSee('api.whatsapp.com/send');
    }
}
