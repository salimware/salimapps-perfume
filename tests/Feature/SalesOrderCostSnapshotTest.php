<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\CostComponent;
use App\Models\Customer;
use App\Models\PosPayment;
use App\Models\Product;
use App\Models\ProductCostComponent;
use App\Models\ReceivablePayment;
use App\Models\SalesItemComponent;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\StockLedger;
use App\Models\Unit;
use App\Models\User;
use App\Services\FormulationService;
use App\Services\ReportService;
use App\Services\SalesService;
use App\Services\WholesaleService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class SalesOrderCostSnapshotTest extends TestCase
{
    /** @var list<int> */
    private array $createdProductIds = [];

    /** @var list<int> */
    private array $createdComponentIds = [];

    /** @var list<int> */
    private array $createdCustomerIds = [];

    /** @var list<int> */
    private array $createdOrderIds = [];

    protected function tearDown(): void
    {
        if ($this->createdOrderIds !== []) {
            $itemIds = SalesOrderItem::whereIn('sales_order_id', $this->createdOrderIds)->pluck('id')->all();
            if ($itemIds !== []) {
                SalesItemComponent::whereIn('sales_order_item_id', $itemIds)->delete();
            }
            PosPayment::whereIn('sales_order_id', $this->createdOrderIds)->delete();
            ReceivablePayment::whereIn('sales_order_id', $this->createdOrderIds)->delete();
            SalesOrderItem::whereIn('sales_order_id', $this->createdOrderIds)->delete();
            StockLedger::whereIn('reference_id', $this->createdOrderIds)
                ->whereIn('reference_type', ['pos_sale', 'wholesale_invoice', 'reversal'])
                ->delete();
            SalesOrder::whereIn('id', $this->createdOrderIds)->delete();
        }

        if ($this->createdProductIds !== []) {
            StockLedger::whereIn('product_id', $this->createdProductIds)->delete();
            ProductCostComponent::whereIn('product_id', $this->createdProductIds)->delete();
            // Saldo stok per lokasi wajib ikut dibersihkan: tanpa ini baris
            // product_stocks menjadi yatim dan mengotori rekonsiliasi stok dev.
            DB::table('product_stocks')->whereIn('product_id', $this->createdProductIds)->delete();
            Product::whereIn('id', $this->createdProductIds)->delete();
        }

        if ($this->createdComponentIds !== []) {
            ProductCostComponent::whereIn('cost_component_id', $this->createdComponentIds)->delete();
            CostComponent::whereIn('id', $this->createdComponentIds)->delete();
        }

        if ($this->createdCustomerIds !== []) {
            Customer::whereIn('customer_id', $this->createdCustomerIds)->delete();
        }

        parent::tearDown();
    }

    private function unit(string $symbol = 'pcs', string $type = 'piece'): Unit
    {
        return Unit::firstOrCreate(
            ['symbol' => $symbol],
            ['name' => strtoupper($symbol), 'type' => $type, 'is_active' => true]
        );
    }

    private function adminSession(): array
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

    public function test_pos_direct_sale_locks_cost_snapshot_when_product_cost_changes_later(): void
    {
        $unit = $this->unit('pcs');

        $comp = CostComponent::create([
            'code' => 'SNP-CC-' . strtoupper(Str::random(4)),
            'name' => 'Box Snapshot Test',
            'type' => CostComponent::TYPE_PACKAGING,
            'default_cost' => 4000,
            'is_active' => true,
        ]);
        $this->createdComponentIds[] = (int) $comp->id;

        $product = Product::create([
            'product_code' => 'SNP-POS-' . strtoupper(Str::random(5)),
            'name' => 'Parfum Snapshot POS',
            'slug' => 'parfum-snapshot-pos-' . Str::lower(Str::random(6)),
            'type' => 'finished_perfume',
            'item_class' => Product::ITEM_CLASS_FINISHED_GOOD,
            'base_unit_id' => $unit->id,
            'cost_price' => 20000,
            'retail_price' => 65000,
            'stock_quantity' => 10,
            'min_stock_alert' => 2,
            'is_active' => true,
        ]);
        $this->createdProductIds[] = (int) $product->id;

        $lineComp = ProductCostComponent::create([
            'product_id' => $product->id,
            'cost_component_id' => $comp->id,
            'quantity' => 1,
            'unit_cost' => 4000,
            'subtotal' => 4000,
        ]);

        // Saat transaksi: full_cost = 20.000 + 4.000 = 24.000; qty 3 -> COGS = 72.000
        $salesService = app(SalesService::class);
        $order = $salesService->createSale([
            'order_type' => SalesOrder::TYPE_RETAIL,
            'user_id' => 1,
            'items' => [
                [
                    'item_type' => SalesOrderItem::TYPE_DIRECT,
                    'product_id' => $product->id,
                    'quantity' => 3,
                    'unit_price' => 65000,
                ],
            ],
            'payments' => [
                [
                    'method' => PosPayment::METHOD_CASH,
                    'amount' => 195000,
                ],
            ],
        ]);
        $this->createdOrderIds[] = (int) $order->id;
        $order->update(['order_date' => '2026-01-20']);

        $item = SalesOrderItem::where('sales_order_id', $order->id)->firstOrFail();
        $this->assertEqualsWithDelta(24000.0, (float) $item->unit_cost, 0.01);
        $this->assertEqualsWithDelta(72000.0, (float) $item->subtotal_cost, 0.01);

        // Simulasi HPP naik drastis setelah GRN / revisi komponen HPP
        $product->update(['cost_price' => 45000]);
        $lineComp->update(['unit_cost' => 10000, 'subtotal' => 10000]);

        // Laporan Laba Rugi untuk tanggal transaksi historis HARUS tetap memakai snapshot 72.000
        $report = app(ReportService::class)->getProfitAndLossReport('2026-01-20', '2026-01-20', 'retail');
        $this->assertEqualsWithDelta(195000.0, $report['summary']['net_sales'], 0.01);
        $this->assertEqualsWithDelta(72000.0, $report['summary']['total_cogs'], 0.01);
        $this->assertEqualsWithDelta(123000.0, $report['summary']['gross_profit'], 0.01);

        // CSV Export Laba Rugi juga memakai snapshot historis 72.000
        $auth = $this->adminSession();
        $csvResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get('/admin/reports/export/profit-loss?start_date=2026-01-20&end_date=2026-01-20');
        $csvResponse->assertStatus(200);
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString('72000', $csvContent);
        $this->assertStringContainsString('123000', $csvContent);
    }

    public function test_wholesale_sale_locks_cost_snapshot_and_records_full_cost_in_stock_ledger(): void
    {
        $unit = $this->unit('pcs');

        $comp = CostComponent::create([
            'code' => 'SNP-WCC-' . strtoupper(Str::random(4)),
            'name' => 'Kemasan Karton Grosir Test',
            'type' => CostComponent::TYPE_PACKAGING,
            'default_cost' => 2500,
            'is_active' => true,
        ]);
        $this->createdComponentIds[] = (int) $comp->id;

        $product = Product::create([
            'product_code' => 'SNP-WHL-' . strtoupper(Str::random(5)),
            'name' => 'Parfum Grosir Snapshot',
            'slug' => 'parfum-grosir-snapshot-' . Str::lower(Str::random(6)),
            'type' => 'finished_perfume',
            'item_class' => Product::ITEM_CLASS_FINISHED_GOOD,
            'base_unit_id' => $unit->id,
            'cost_price' => 17500,
            'retail_price' => 45000,
            'wholesale_price' => 35000,
            'stock_quantity' => 20,
            'min_stock_alert' => 2,
            'is_active' => true,
        ]);
        $this->createdProductIds[] = (int) $product->id;

        ProductCostComponent::create([
            'product_id' => $product->id,
            'cost_component_id' => $comp->id,
            'quantity' => 1,
            'unit_cost' => 2500,
            'subtotal' => 2500,
        ]);

        $customer = Customer::create([
            'customer_name' => 'Reseller Snapshot ' . Str::random(5),
            'customer_type' => 'reseller',
            'credit_limit' => 5000000.0,
            'payment_terms_days' => 14,
            'phone' => '08129999' . random_int(1000, 9999),
            'address' => 'Jl. Grosir Test',
            'status' => 1,
        ]);
        $this->createdCustomerIds[] = (int) $customer->customer_id;

        // full_cost saat order = 17.500 + 2.500 = 20.000; qty 5 -> COGS = 100.000; sales = 175.000
        $order = app(WholesaleService::class)->createWholesaleOrder([
            'customer_id' => $customer->customer_id,
            'order_date' => '2026-01-21',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 5,
                    'unit_price' => 35000,
                ],
            ],
            'paid_amount' => 175000,
            'payment_method' => ReceivablePayment::METHOD_TRANSFER,
        ], 1);
        $this->createdOrderIds[] = (int) $order->id;

        $item = SalesOrderItem::where('sales_order_id', $order->id)->firstOrFail();
        $this->assertEqualsWithDelta(20000.0, (float) $item->unit_cost, 0.01);
        $this->assertEqualsWithDelta(100000.0, (float) $item->subtotal_cost, 0.01);

        $ledger = StockLedger::where('reference_id', $order->id)
            ->where('reference_type', 'wholesale_invoice')
            ->firstOrFail();
        $this->assertEqualsWithDelta(20000.0, (float) $ledger->unit_cost, 0.01);

        // Naikkan HPP setelah faktur terbit
        $product->update(['cost_price' => 33000]);

        // Laporan Laba Rugi grosir tetap melaporkan COGS 100.000 & Laba Kotor 75.000
        $report = app(ReportService::class)->getProfitAndLossReport('2026-01-21', '2026-01-21', 'wholesale');
        $this->assertEqualsWithDelta(175000.0, $report['summary']['net_sales'], 0.01);
        $this->assertEqualsWithDelta(100000.0, $report['summary']['total_cogs'], 0.01);
        $this->assertEqualsWithDelta(75000.0, $report['summary']['gross_profit'], 0.01);
    }

    public function test_custom_blend_persists_cost_snapshot_and_legacy_null_falls_back_gracefully(): void
    {
        $ml = $this->unit('ml', 'volume');
        $pcs = $this->unit('pcs', 'piece');

        $bibit = Product::create([
            'product_code' => 'SNP-OIL-' . strtoupper(Str::random(5)),
            'name' => 'Bibit Snapshot',
            'slug' => 'bibit-snapshot-' . Str::lower(Str::random(6)),
            'type' => 'fragrance_oil',
            'base_unit_id' => $ml->id,
            'cost_price' => 1000,
            'retail_price' => 2500,
            'stock_quantity' => 500,
            'is_active' => true,
        ]);
        $solvent = Product::create([
            'product_code' => 'SNP-SOL-' . strtoupper(Str::random(5)),
            'name' => 'Absolut Snapshot',
            'slug' => 'absolut-snapshot-' . Str::lower(Str::random(6)),
            'type' => 'solvent',
            'base_unit_id' => $ml->id,
            'cost_price' => 100,
            'retail_price' => 300,
            'stock_quantity' => 500,
            'is_active' => true,
        ]);
        $bottle = Product::create([
            'product_code' => 'SNP-BTL-' . strtoupper(Str::random(5)),
            'name' => 'Botol 30ml Snapshot',
            'slug' => 'botol-snapshot-' . Str::lower(Str::random(6)),
            'type' => 'bottle',
            'base_unit_id' => $pcs->id,
            'cost_price' => 3500,
            'retail_price' => 7000,
            'stock_quantity' => 50,
            'is_active' => true,
        ]);
        $this->createdProductIds[] = (int) $bibit->id;
        $this->createdProductIds[] = (int) $solvent->id;
        $this->createdProductIds[] = (int) $bottle->id;

        // 2 botol x 30ml rasio standard (1:1 => 15ml bibit + 15ml solvent per botol):
        // Total bibit = 30ml * 1000 = 30.000; solvent = 30ml * 100 = 3.000; botol = 2 * 3.500 = 7.000
        // Total COGS = 40.000; unit_cost per botol = 20.000
        $order = app(SalesService::class)->createSale([
            'order_type' => SalesOrder::TYPE_RETAIL,
            'user_id' => 1,
            'items' => [
                [
                    'item_type' => SalesOrderItem::TYPE_BLEND,
                    'bibit_id' => $bibit->id,
                    'solvent_id' => $solvent->id,
                    'bottle_id' => $bottle->id,
                    'bottle_capacity' => 30,
                    'ratio' => FormulationService::RATIO_STANDARD,
                    'quantity' => 2,
                    'unit_price' => 50000,
                ],
            ],
            'payments' => [
                [
                    'method' => PosPayment::METHOD_CASH,
                    'amount' => 100000,
                ],
            ],
        ]);
        $this->createdOrderIds[] = (int) $order->id;
        $order->update(['order_date' => '2026-01-22']);

        $item = SalesOrderItem::with('components')->where('sales_order_id', $order->id)->firstOrFail();
        $this->assertEqualsWithDelta(20000.0, (float) $item->unit_cost, 0.01);
        $this->assertEqualsWithDelta(40000.0, (float) $item->subtotal_cost, 0.01);
        $this->assertEqualsWithDelta(40000.0, $item->getEffectiveCogs(), 0.01);

        // Ubah harga modal bahan baku setelah penjualan — P&L harus tetap 40.000
        $bibit->update(['cost_price' => 2500]);
        $bottle->update(['cost_price' => 9000]);

        $report = app(ReportService::class)->getProfitAndLossReport('2026-01-22', '2026-01-22', 'retail');
        $this->assertEqualsWithDelta(40000.0, $report['summary']['total_cogs'], 0.01);
        $this->assertEqualsWithDelta(60000.0, $report['summary']['gross_profit'], 0.01);

        // Uji fallback legacy ketika unit_cost & subtotal_cost bernilai null pada direct_product
        $legacyItem = new SalesOrderItem([
            'product_id' => $bottle->id,
            'item_type' => SalesOrderItem::TYPE_DIRECT,
            'quantity' => 3,
            'unit_cost' => null,
            'subtotal_cost' => null,
        ]);
        $legacyItem->setRelation('product', $bottle->fresh());
        $legacyItem->setRelation('components', collect());
        $this->assertEqualsWithDelta(27000.0, $legacyItem->getEffectiveCogs(), 0.01);
    }
}
