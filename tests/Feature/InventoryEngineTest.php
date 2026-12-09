<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use App\Models\StockAdjustment;
use App\Models\StockAdjustmentItem;
use App\Models\StockLedger;
use App\Models\Unit;
use App\Models\User;
use App\Services\FormulationService;
use App\Services\InventoryService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class InventoryEngineTest extends TestCase
{
    /** @var list<int> */
    private array $createdProductIds = [];

    protected function tearDown(): void
    {
        if ($this->createdProductIds !== []) {
            StockLedger::query()->whereIn('product_id', $this->createdProductIds)->delete();

            $adjustmentIds = StockAdjustmentItem::query()
                ->whereIn('product_id', $this->createdProductIds)
                ->pluck('adjustment_id')
                ->unique()
                ->all();

            StockAdjustmentItem::query()->whereIn('product_id', $this->createdProductIds)->delete();
            StockAdjustment::query()->whereIn('id', $adjustmentIds)->delete();

            // Hapus juga baris approval pusat agar tidak menjadi yatim setelah
            // dokumen penyesuaian uji dihapus.
            if ($adjustmentIds !== []) {
                \App\Models\DocumentApproval::query()
                    ->where('document_type', \App\Models\DocumentApproval::TYPE_STOCK_ADJUSTMENT)
                    ->whereIn('document_id', $adjustmentIds)
                    ->delete();
            }
            // Saldo stok per lokasi wajib ikut dibersihkan: tanpa ini baris
            // product_stocks menjadi yatim dan mengotori rekonsiliasi stok dev.
            DB::table('product_stocks')->whereIn('product_id', $this->createdProductIds)->delete();
            Product::query()->whereIn('id', $this->createdProductIds)->delete();

            $this->createdProductIds = [];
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
        $code = 'TEST-INV-' . strtoupper(Str::random(10));

        $product = Product::query()->create(array_merge([
            'product_code' => $code,
            'name' => 'Test Product ' . $code,
            'slug' => Str::slug($code),
            'type' => 'fragrance_oil',
            'gender' => 'unisex',
            'base_unit_id' => Unit::query()->where('symbol', 'ml')->value('id'),
            'cost_price' => 1000.00,
            'retail_price' => 2000.00,
            'stock_quantity' => 0.00,
            'min_stock_alert' => 10.00,
            'is_active' => true,
        ], $attributes));

        $this->createdProductIds[] = (int) $product->id;

        return $product;
    }

    /**
     * PRD acceptance case:
     * 1 botol racikan 30ml dengan rasio Standar 1:1
     * => bibit -15ml, pelarut -15ml, botol -1 pcs.
     */
    public function test_formulation_consumes_components_for_30ml_blend(): void
    {
        $inventory = app(InventoryService::class);
        $formulation = app(FormulationService::class);

        $bibit = $this->makeProduct(['type' => 'fragrance_oil', 'cost_price' => 10000]);
        $solvent = $this->makeProduct(['type' => 'solvent', 'cost_price' => 2000]);
        $bottle = $this->makeProduct(['type' => 'bottle', 'cost_price' => 3000]);

        $inventory->stockIn(productId: (int) $bibit->id, qty: 100, referenceType: InventoryService::REF_PURCHASE_RECEIVE);
        $inventory->stockIn(productId: (int) $solvent->id, qty: 100, referenceType: InventoryService::REF_PURCHASE_RECEIVE);
        $inventory->stockIn(productId: (int) $bottle->id, qty: 20, referenceType: InventoryService::REF_PURCHASE_RECEIVE);

        $ledgers = $formulation->consumeComponents(
            bibit: $bibit,
            solvent: $solvent,
            bottle: $bottle,
            bottleCapacityMl: 30.0,
            ratio: FormulationService::RATIO_STANDARD,
            qtyBottles: 1.0,
            context: [
                'reference_type' => InventoryService::REF_POS_SALE,
                'reference_id' => 99,
                'note' => 'Racikan uji 30ml',
            ],
        );

        $this->assertCount(3, $ledgers);

        $bibit->refresh();
        $solvent->refresh();
        $bottle->refresh();

        $this->assertEqualsWithDelta(85.0, (float) $bibit->stock_quantity, 0.0001);
        $this->assertEqualsWithDelta(85.0, (float) $solvent->stock_quantity, 0.0001);
        $this->assertEqualsWithDelta(19.0, (float) $bottle->stock_quantity, 0.0001);

        $bibitLedger = $ledgers[0];
        $this->assertEqualsWithDelta(15.0, (float) $bibitLedger->qty_out, 0.0001);
        $this->assertEqualsWithDelta(0.0, (float) $bibitLedger->qty_in, 0.0001);
        $this->assertEqualsWithDelta(85.0, (float) $bibitLedger->balance_after, 0.0001);
        $this->assertEquals(InventoryService::REF_POS_SALE, $bibitLedger->reference_type);
        $this->assertEquals(99, (int) $bibitLedger->reference_id);
    }

    public function test_super_two_to_one_ratio_scales_bibit_and_solvent(): void
    {
        $formulation = app(FormulationService::class);

        $composition = $formulation->calculateComposition(30.0, FormulationService::RATIO_SUPER);

        $this->assertEqualsWithDelta(20.0, $composition['bibit_qty'], 0.0001);
        $this->assertEqualsWithDelta(10.0, $composition['solvent_qty'], 0.0001);
        $this->assertSame(1, $composition['bottle_qty']);
    }

    public function test_pure_preset_skips_solvent(): void
    {
        $formulation = app(FormulationService::class);

        $composition = $formulation->calculateComposition(50.0, FormulationService::RATIO_PURE);

        $this->assertEqualsWithDelta(50.0, $composition['bibit_qty'], 0.0001);
        $this->assertEqualsWithDelta(0.0, $composition['solvent_qty'], 0.0001);
    }

    public function test_blend_price_calculates_hpp_and_margin(): void
    {
        $formulation = app(FormulationService::class);

        $bibit = new Product(['cost_price' => 10000]);
        $solvent = new Product(['cost_price' => 2000]);
        $bottle = new Product(['cost_price' => 3000]);

        $pricing = $formulation->calculateBlendPrice(
            bibit: $bibit,
            solvent: $solvent,
            bottle: $bottle,
            bottleCapacityMl: 30.0,
            ratio: FormulationService::RATIO_STANDARD,
            markupMultiplier: 2.0,
        );

        // Bibit: 15ml * 10.000 = 150.000
        // Pelarut: 15ml * 2.000 = 30.000
        // Botol: 3.000
        $this->assertEqualsWithDelta(150000.0, $pricing['hpp_bibit'], 0.0001);
        $this->assertEqualsWithDelta(30000.0, $pricing['hpp_solvent'], 0.0001);
        $this->assertEqualsWithDelta(3000.0, $pricing['hpp_bottle'], 0.0001);
        $this->assertEqualsWithDelta(183000.0, $pricing['total_hpp'], 0.0001);
        $this->assertEqualsWithDelta(366000.0, $pricing['sell_price'], 0.0001);
        $this->assertEqualsWithDelta(50.0, $pricing['margin'], 0.0001);
    }

    public function test_consume_components_rolls_back_when_stock_insufficient(): void
    {
        $inventory = app(InventoryService::class);
        $formulation = app(FormulationService::class);

        $bibit = $this->makeProduct(['type' => 'fragrance_oil']);
        $bottle = $this->makeProduct(['type' => 'bottle']);

        $inventory->stockIn(productId: (int) $bibit->id, qty: 10, referenceType: InventoryService::REF_PURCHASE_RECEIVE);
        $inventory->stockIn(productId: (int) $bottle->id, qty: 5, referenceType: InventoryService::REF_PURCHASE_RECEIVE);

        try {
            $formulation->consumeComponents(
                bibit: $bibit,
                solvent: null,
                bottle: $bottle,
                bottleCapacityMl: 30.0,
                ratio: FormulationService::RATIO_PURE,
                qtyBottles: 1.0,
            );
            $this->fail('Expected RuntimeException was not thrown.');
        } catch (RuntimeException) {
            // expected: bibit 30ml > stock 10ml
        }

        $bibit->refresh();
        $bottle->refresh();

        $this->assertEqualsWithDelta(10.0, (float) $bibit->stock_quantity, 0.0001);
        $this->assertEqualsWithDelta(5.0, (float) $bottle->stock_quantity, 0.0001);
    }

    public function test_admin_can_access_inventory_views(): void
    {
        $auth = $this->getAdminSession();

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get('/admin/inventory/stock-ledger')
            ->assertStatus(200);

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get('/admin/inventory/adjustments')
            ->assertStatus(200);

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get('/admin/inventory/adjustments/add')
            ->assertStatus(200);

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get('/admin/inventory/formulation')
            ->assertStatus(200);
    }

    public function test_inventory_datatables_endpoints_return_valid_data(): void
    {
        $auth = $this->getAdminSession();
        $dtParams = [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => ''],
            'order' => [['column' => 0, 'dir' => 'desc']],
        ];

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson('/admin/inventory/stock-ledger/datatables?' . http_build_query($dtParams))
            ->assertStatus(200)
            ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson('/admin/inventory/adjustments/datatables?' . http_build_query($dtParams))
            ->assertStatus(200)
            ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);
    }

    public function test_admin_can_post_stock_adjustment(): void
    {
        $auth = $this->getAdminSession();

        $product = $this->makeProduct(['stock_quantity' => 50, 'cost_price' => 1000]);

        $response = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/inventory/adjustments/save', [
                'type' => 'opname',
                'adjustment_date' => now()->toDateString(),
                'notes' => 'Opname bulanan',
                'items' => [
                    ['product_id' => $product->id, 'physical_qty' => 42],
                ],
            ]);

        $response->assertStatus(200)
            ->assertJson(['success' => __('perfume.success_adjustment_submitted')]);

        $adjustment = StockAdjustment::query()->latest('id')->first();
        $this->assertNotNull($adjustment);
        $this->assertEquals('opname', $adjustment->type);
        $this->assertSame(StockAdjustment::STATUS_PENDING, $adjustment->status);

        // Stok belum berubah sebelum approval.
        $product->refresh();
        $this->assertEqualsWithDelta(50.0, (float) $product->stock_quantity, 0.0001);

        $item = $adjustment->items()->where('product_id', $product->id)->first();
        $this->assertNotNull($item);
        $this->assertEqualsWithDelta(50.0, (float) $item->system_qty, 0.0001);
        $this->assertEqualsWithDelta(42.0, (float) $item->physical_qty, 0.0001);
        $this->assertEqualsWithDelta(-8.0, (float) $item->diff_qty, 0.0001);

        // Setelah disetujui, stok baru diperbarui.
        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson(route('inventory.adjustments.approvals.approve', $adjustment->id))
            ->assertOk()
            ->assertJsonPath('status', StockAdjustment::STATUS_APPROVED);

        $product->refresh();
        $this->assertEqualsWithDelta(42.0, (float) $product->stock_quantity, 0.0001);
        $this->assertSame(StockAdjustment::STATUS_APPROVED, $adjustment->fresh()->status);
    }

    public function test_stock_adjustment_rejection_does_not_change_stock(): void
    {
        $auth = $this->getAdminSession();

        $product = $this->makeProduct(['stock_quantity' => 30, 'cost_price' => 1000]);

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/inventory/adjustments/save', [
                'type' => 'opname',
                'adjustment_date' => now()->toDateString(),
                'items' => [
                    ['product_id' => $product->id, 'physical_qty' => 25],
                ],
            ])->assertOk();

        $adjustment = StockAdjustment::query()->latest('id')->firstOrFail();

        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson(route('inventory.adjustments.approvals.reject', $adjustment->id), [
                'approval_notes' => 'Hitungan belum diverifikasi',
            ])
            ->assertOk()
            ->assertJsonPath('status', StockAdjustment::STATUS_REJECTED);

        $product->refresh();
        $this->assertEqualsWithDelta(30.0, (float) $product->stock_quantity, 0.0001);
        $this->assertSame(StockAdjustment::STATUS_REJECTED, $adjustment->fresh()->status);
        $this->assertSame('Hitungan belum diverifikasi', $adjustment->fresh()->approval_notes);
    }

    public function test_low_stock_query_returns_products_below_threshold(): void
    {
        $inventory = app(InventoryService::class);

        $low = $this->makeProduct(['stock_quantity' => 2, 'min_stock_alert' => 10, 'is_active' => true]);
        $this->makeProduct(['stock_quantity' => 50, 'min_stock_alert' => 10, 'is_active' => true]);

        $result = $inventory->getLowStockProducts(20);

        $this->assertTrue($result->contains('id', $low->id));
        $this->assertGreaterThanOrEqual(1, $inventory->getLowStockCount());
    }
}
