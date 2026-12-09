<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptItem;
use App\Models\DocumentApproval;
use App\Models\PayablePayment;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\StockLedger;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Services\InventoryService;
use App\Services\DocumentApprovalService;
use App\Services\PayableService;
use App\Services\PurchasingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class PurchasingSprint5Test extends TestCase
{
    /** @var list<int> */
    private array $createdSupplierIds = [];

    /** @var list<int> */
    private array $createdProductIds = [];

    /** @var list<int> */
    private array $createdPoIds = [];

    /** @var list<int> */
    private array $createdGrnIds = [];

    protected function tearDown(): void
    {
        if ($this->createdGrnIds !== []) {
            DocumentApproval::query()
                ->where('document_type', DocumentApproval::TYPE_GOODS_RECEIPT)
                ->whereIn('document_id', $this->createdGrnIds)
                ->delete();
            PayablePayment::query()->whereIn('goods_receipt_id', $this->createdGrnIds)->delete();
            GoodsReceiptItem::query()->whereIn('goods_receipt_id', $this->createdGrnIds)->delete();
            StockLedger::query()->where('reference_type', InventoryService::REF_PURCHASE_RECEIVE)
                ->whereIn('reference_id', $this->createdGrnIds)->delete();
            GoodsReceipt::query()->whereIn('id', $this->createdGrnIds)->delete();
            $this->createdGrnIds = [];
        }

        if ($this->createdPoIds !== []) {
            DocumentApproval::query()
                ->where('document_type', DocumentApproval::TYPE_PURCHASE_ORDER)
                ->whereIn('document_id', $this->createdPoIds)
                ->delete();
            PurchaseOrderItem::query()->whereIn('purchase_order_id', $this->createdPoIds)->delete();
            PurchaseOrder::query()->whereIn('id', $this->createdPoIds)->delete();
            $this->createdPoIds = [];
        }

        if ($this->createdProductIds !== []) {
            StockLedger::query()->whereIn('product_id', $this->createdProductIds)->delete();
            // Saldo stok per lokasi wajib ikut dibersihkan: tanpa ini baris
            // product_stocks menjadi yatim dan mengotori rekonsiliasi stok dev.
            DB::table('product_stocks')->whereIn('product_id', $this->createdProductIds)->delete();
            Product::query()->whereIn('id', $this->createdProductIds)->delete();
            $this->createdProductIds = [];
        }

        if ($this->createdSupplierIds !== []) {
            Supplier::query()->whereIn('id', $this->createdSupplierIds)->delete();
            $this->createdSupplierIds = [];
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

    private function makeSupplier(array $attributes = []): Supplier
    {
        $code = 'TEST-SUP-' . strtoupper(Str::random(6));

        $supplier = Supplier::query()->create(array_merge([
            'supplier_code' => $code,
            'name' => 'Supplier ' . $code,
            'category' => 'importer',
            'contact_person' => 'Bpk. Hendra',
            'phone' => '08112233' . random_int(1000, 9999),
            'email' => strtolower($code) . '@supplier.test',
            'address' => 'Jl. Pergudangan Parfum Blok A-' . random_int(1, 99),
            'payment_terms_days' => 30,
            'bank_name' => 'BCA',
            'bank_account_no' => '889900' . random_int(100, 999),
            'bank_account_holder' => 'PT. Luzi Perfume Indonesia',
            'current_debt' => 0.0,
            'is_active' => true,
        ], $attributes));

        $this->createdSupplierIds[] = (int) $supplier->id;

        return $supplier;
    }

    private function makeProduct(array $attributes = []): Product
    {
        $code = 'TEST-PRD-' . strtoupper(Str::random(8));

        $product = Product::query()->create(array_merge([
            'product_code' => $code,
            'name' => 'Bibit Parfum ' . $code,
            'slug' => Str::slug($code),
            'type' => 'fragrance_oil',
            'gender' => 'unisex',
            'base_unit_id' => Unit::query()->where('symbol', 'ml')->value('id') ?? 1,
            'cost_price' => 50000.00,
            'retail_price' => 100000.00,
            'stock_quantity' => 10.00,
            'min_stock_alert' => 5.00,
            'is_active' => true,
        ], $attributes));

        $this->createdProductIds[] = (int) $product->id;

        return $product;
    }

    public function test_supplier_crud_and_status_toggle(): void
    {
        $admin = $this->getAdminSession();

        // 1. Create Supplier via Web Endpoint
        $supCode = 'TEST-SUP-' . strtoupper(Str::random(6));
        $response = $this->actingAs($admin['user'])
            ->withSession($admin['session'])
            ->postJson(route('purchasing.supplier.save'), [
                'supplier_code' => $supCode,
                'name' => 'PT. Bibit Wangi Sejahtera',
                'category' => 'importer',
                'contact_person' => 'Budi Santoso',
                'phone' => '081299887766',
                'payment_terms_days' => 14,
                'bank_name' => 'Mandiri',
                'bank_account_no' => '1234567890',
                'bank_account_holder' => 'PT Bibit Wangi',
                'is_active' => true,
            ]);

        $response->assertOk()->assertJson(['success' => __('perfume.success_supplier_created')]);

        $supplier = Supplier::query()->where('supplier_code', $supCode)->first();
        $this->assertNotNull($supplier);
        $this->createdSupplierIds[] = (int) $supplier->id;
        $this->assertSame(14, (int) $supplier->payment_terms_days);

        // 2. Update Supplier
        $encryptedId = Crypt::encrypt($supplier->id);
        $updateResponse = $this->actingAs($admin['user'])
            ->withSession($admin['session'])
            ->postJson(route('purchasing.supplier.save'), [
                'id' => $encryptedId,
                'supplier_code' => $supCode,
                'name' => 'PT. Bibit Wangi Sejahtera Updated',
                'category' => 'distributor',
                'payment_terms_days' => 21,
            ]);

        $updateResponse->assertOk()->assertJson(['success' => __('perfume.success_supplier_updated')]);
        $supplier->refresh();
        $this->assertSame('PT. Bibit Wangi Sejahtera Updated', $supplier->name);
        $this->assertSame('distributor', $supplier->category);
        $this->assertSame(21, (int) $supplier->payment_terms_days);

        // 3. Toggle Status
        $toggleResponse = $this->actingAs($admin['user'])
            ->withSession($admin['session'])
            ->postJson(route('purchasing.supplier.toggle', ['id' => $encryptedId]));

        $toggleResponse->assertOk()->assertJson(['is_active' => false]);
        $supplier->refresh();
        $this->assertFalse((bool) $supplier->is_active);

        // 4. DataTables Endpoint
        $dtResponse = $this->actingAs($admin['user'])
            ->withSession($admin['session'])
            ->getJson(route('purchasing.suppliers.datatables', ['category' => 'all', 'status' => 'all']));

        $dtResponse->assertOk()
            ->assertJsonStructure(['recordsTotal', 'recordsFiltered', 'data']);
    }

    public function test_purchase_order_lifecycle(): void
    {
        $admin = $this->getAdminSession();
        $supplier = $this->makeSupplier(['payment_terms_days' => 30]);
        $productA = $this->makeProduct(['cost_price' => 40000.0, 'stock_quantity' => 50.0]);
        $productB = $this->makeProduct(['cost_price' => 25000.0, 'stock_quantity' => 20.0]);

        /** @var PurchasingService $purchasingService */
        $purchasingService = app(PurchasingService::class);

        // 1. Create Purchase Order
        $po = $purchasingService->createPurchaseOrder([
            'supplier_id' => $supplier->id,
            'po_date' => Carbon::today()->format('Y-m-d'),
            'expected_delivery_date' => Carbon::today()->addDays(7)->format('Y-m-d'),
            'discount_amount' => 10000.0,
            'tax_amount' => 5000.0,
            'shipping_cost' => 15000.0,
            'notes' => 'Pesanan bibit kaleng segel pabrik',
            'items' => [
                [
                    'product_id' => $productA->id,
                    'quantity' => 10.0,
                    'unit_cost' => 42000.0, // Subtotal = 420,000
                ],
                [
                    'product_id' => $productB->id,
                    'quantity' => 5.0,
                    'unit_cost' => 26000.0, // Subtotal = 130,000
                ],
            ],
        ], (int) $admin['user']->user_id);

        $this->createdPoIds[] = (int) $po->id;

        $this->assertSame(PurchaseOrder::STATUS_SUBMITTED, $po->status);
        $this->assertEquals(550000.0, (float) $po->subtotal); // 420k + 130k
        $this->assertEquals(560000.0, (float) $po->grand_total); // 550k - 10k + 5k + 15k
        $this->assertCount(2, $po->items);

        // 2. Datatables & Metrics
        $dtResponse = $this->actingAs($admin['user'])
            ->withSession($admin['session'])
            ->getJson(route('purchasing.orders.datatables'));
        $dtResponse->assertOk()->assertJsonStructure(['recordsTotal', 'data']);

        $metricsResponse = $this->actingAs($admin['user'])
            ->withSession($admin['session'])
            ->getJson(route('purchasing.orders.metrics'));
        $metricsResponse->assertOk()->assertJsonStructure(['total_po', 'total_amount', 'submitted_count']);

        // 3. Cancel PO
        $cancelPo = $purchasingService->cancelPurchaseOrder($po->id, 'Revisi kebutuhan restock', (int) $admin['user']->user_id);
        $this->assertSame(PurchaseOrder::STATUS_CANCELLED, $cancelPo->status);
        $this->assertStringContainsString('Revisi kebutuhan restock', (string) $cancelPo->notes);
    }

    public function test_goods_receipt_note_and_moving_average_hpp(): void
    {
        $admin = $this->getAdminSession();
        $supplier = $this->makeSupplier(['payment_terms_days' => 14]);

        // Skenario HPP Moving Average:
        // Stok Awal: 10 unit dengan HPP Rp 50.000 = Total Nilai Stok Rp 500.000
        // Barang Masuk: 10 unit dengan Harga Beli Rp 60.000 = Total Masuk Rp 600.000
        // Total Stok Akhir: 20 unit.
        // HPP Baru (Weighted Moving Average) = (500.000 + 600.000) / 20 = Rp 55.000!
        $product = $this->makeProduct([
            'cost_price' => 50000.0,
            'stock_quantity' => 10.0,
        ]);

        /** @var PurchasingService $purchasingService */
        $purchasingService = app(PurchasingService::class);

        // Buat PO terlebih dahulu
        $po = $purchasingService->createPurchaseOrder([
            'supplier_id' => $supplier->id,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 10.0,
                    'unit_cost' => 60000.0,
                ],
            ],
        ], (int) $admin['user']->user_id);
        $this->createdPoIds[] = (int) $po->id;
        $poItem = $po->items->first();

        // Terima Barang Fisik (Goods Receipt Note / GRN)
        $grn = $purchasingService->createGoodsReceipt([
            'purchase_order_id' => $po->id,
            'supplier_id' => $supplier->id,
            'supplier_delivery_note' => 'SJ-TEST-889',
            'supplier_invoice_no' => 'INV-TEST-776',
            'paid_amount' => 200000.0, // Bayar uang muka Rp 200.000 dari total Rp 600.000
            'payment_method' => 'transfer',
            'items' => [
                [
                    'purchase_order_item_id' => $poItem->id,
                    'product_id' => $product->id,
                    'quantity' => 10.0,
                    'unit_cost' => 60000.0,
                    'condition' => 'good',
                    'batch_no' => 'BATCH-202612-A',
                ],
            ],
        ], (int) $admin['user']->user_id);

        $this->createdGrnIds[] = (int) $grn->id;

        // Verifikasi GRN status
        $this->assertSame(GoodsReceipt::STATUS_RECEIVED, $grn->status);
        $this->assertSame(GoodsReceipt::PAYMENT_PARTIAL, $grn->payment_status);
        $this->assertEquals(600000.0, (float) $grn->invoice_amount);
        $this->assertEquals(200000.0, (float) $grn->paid_amount);
        $this->assertEquals(400000.0, (float) $grn->remaining_debt);

        // Verifikasi HPP Moving Average Baru pada Produk
        $product->refresh();
        $this->assertEquals(55000.0, (float) $product->cost_price, 'Moving Average Cost HPP calculation must be exactly 55.000');
        $this->assertEquals(20.0, (float) $product->stock_quantity, 'Stock quantity must increase from 10 to 20');

        // Verifikasi mutasi kartu stok append-only
        $ledger = StockLedger::query()
            ->where('product_id', $product->id)
            ->where('reference_type', InventoryService::REF_PURCHASE_RECEIVE)
            ->where('reference_id', $grn->id)
            ->first();

        $this->assertNotNull($ledger);
        $this->assertEquals(10.0, (float) $ledger->qty_in);
        $this->assertEquals(0.0, (float) $ledger->qty_out);
        $this->assertEquals(20.0, (float) $ledger->balance_after);

        // Verifikasi PO terupdate statusnya menjadi selesai (fully received)
        $po->refresh();
        $this->assertSame(PurchaseOrder::STATUS_RECEIVED, $po->status);
        $poItem->refresh();
        $this->assertEquals(10.0, (float) $poItem->received_quantity);

        // Verifikasi hutang supplier bertambah sebesar sisa hutang (Rp 400.000)
        $supplier->refresh();
        $this->assertEquals(400000.0, (float) $supplier->current_debt);
    }

    public function test_goods_receipt_cancellation_reverses_stock_and_debt(): void
    {
        $admin = $this->getAdminSession();
        $supplier = $this->makeSupplier(['payment_terms_days' => 7]);
        $product = $this->makeProduct([
            'cost_price' => 45000.0,
            'stock_quantity' => 15.0,
        ]);

        /** @var PurchasingService $purchasingService */
        $purchasingService = app(PurchasingService::class);

        $grn = $purchasingService->createGoodsReceipt([
            'supplier_id' => $supplier->id,
            'paid_amount' => 0.0, // Belum bayar sama sekali (hutang penuh)
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 5.0,
                    'unit_cost' => 45000.0,
                ],
            ],
        ], (int) $admin['user']->user_id);

        $this->createdGrnIds[] = (int) $grn->id;

        $product->refresh();
        $this->assertEquals(20.0, (float) $product->stock_quantity); // 15 + 5
        $supplier->refresh();
        $this->assertEquals(225000.0, (float) $supplier->current_debt); // 5 * 45,000

        // Batalkan GRN
        $purchasingService->cancelGoodsReceipt($grn->id, 'Salah input surat jalan', (int) $admin['user']->user_id);

        $grn->refresh();
        $this->assertSame(GoodsReceipt::STATUS_CANCELLED, $grn->status);

        // Stok produk harus berkurang kembali ke 15 via mutasi reversal append-only
        $product->refresh();
        $this->assertEquals(15.0, (float) $product->stock_quantity);

        // Saldo hutang supplier harus kembali berkurang
        $supplier->refresh();
        $this->assertEquals(0.0, (float) $supplier->current_debt);
    }

    public function test_accounts_payable_payment_and_aging_report(): void
    {
        $admin = $this->getAdminSession();
        $supplier = $this->makeSupplier(['payment_terms_days' => 10]);
        $product = $this->makeProduct(['cost_price' => 30000.0, 'stock_quantity' => 5.0]);

        /** @var PurchasingService $purchasingService */
        $purchasingService = app(PurchasingService::class);
        /** @var PayableService $payableService */
        $payableService = app(PayableService::class);

        // 1. Buat GRN dengan sisa hutang Rp 300.000
        $grn = $purchasingService->createGoodsReceipt([
            'supplier_id' => $supplier->id,
            'paid_amount' => 0.0,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 10.0,
                    'unit_cost' => 30000.0, // Total = 300,000
                ],
            ],
        ], (int) $admin['user']->user_id);

        $this->createdGrnIds[] = (int) $grn->id;

        // 2. Bayar cicilan pertama Rp 100.000
        $payment1 = $payableService->recordPayment([
            'goods_receipt_id' => $grn->id,
            'amount' => 100000.0,
            'payment_method' => 'transfer',
            'reference_no' => 'TRF-TEST-001',
            'notes' => 'Cicilan pertama',
        ], (int) $admin['user']->user_id);

        $this->assertSame($grn->id, $payment1->goods_receipt_id);
        $grn->refresh();
        $this->assertSame(GoodsReceipt::PAYMENT_PARTIAL, $grn->payment_status);
        $this->assertEquals(100000.0, (float) $grn->paid_amount);
        $this->assertEquals(200000.0, (float) $grn->remaining_debt);

        $supplier->refresh();
        $this->assertEquals(200000.0, (float) $supplier->current_debt);

        // 3. Bayar pelunasan kedua Rp 200.000
        $payment2 = $payableService->recordPayment([
            'goods_receipt_id' => $grn->id,
            'amount' => 200000.0,
            'payment_method' => 'cash',
            'notes' => 'Pelunasan sisa hutang',
        ], (int) $admin['user']->user_id);

        $grn->refresh();
        $this->assertSame(GoodsReceipt::PAYMENT_PAID, $grn->payment_status);
        $this->assertEquals(300000.0, (float) $grn->paid_amount);
        $this->assertEquals(0.0, (float) $grn->remaining_debt);

        $supplier->refresh();
        $this->assertEquals(0.0, (float) $supplier->current_debt);

        // 4. Aging Report Structure
        $aging = $payableService->getAgingReport();
        $this->assertArrayHasKey('summary', $aging);
        $this->assertArrayHasKey('current', $aging['summary']);
        $this->assertArrayHasKey('bracket_1_30', $aging['summary']);
        $this->assertArrayHasKey('bracket_31_60', $aging['summary']);
        $this->assertArrayHasKey('bracket_over_60', $aging['summary']);
        $this->assertArrayHasKey('total_payable', $aging['summary']);
    }

    public function test_purchasing_views_and_routes_access(): void
    {
        $admin = $this->getAdminSession();
        $supplier = $this->makeSupplier();
        $product = $this->makeProduct();

        /** @var PurchasingService $purchasingService */
        $purchasingService = app(PurchasingService::class);

        $po = $purchasingService->createPurchaseOrder([
            'supplier_id' => $supplier->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2.0, 'unit_cost' => 50000.0],
            ],
        ], (int) $admin['user']->user_id);
        $this->createdPoIds[] = (int) $po->id;

        $grn = $purchasingService->createGoodsReceipt([
            'purchase_order_id' => $po->id,
            'supplier_id' => $supplier->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2.0, 'unit_cost' => 50000.0],
            ],
        ], (int) $admin['user']->user_id);
        $this->createdGrnIds[] = (int) $grn->id;

        $routesToTest = [
            route('purchasing.suppliers'),
            route('purchasing.supplier.add'),
            route('purchasing.supplier.edit', ['id' => Crypt::encrypt($supplier->id)]),
            route('purchasing.orders'),
            route('purchasing.order.add'),
            route('purchasing.order.show', ['id' => Crypt::encryptString((string) $po->id)]),
            route('purchasing.order.print', ['id' => Crypt::encryptString((string) $po->id)]),
            route('purchasing.receipts'),
            route('purchasing.receipt.add', ['purchaseOrderId' => $po->id]),
            route('purchasing.receipt.show', ['id' => Crypt::encryptString((string) $grn->id)]),
            route('purchasing.receipt.print', ['id' => Crypt::encryptString((string) $grn->id)]),
            route('purchasing.payables'),
            route('purchasing.payable.supplier', [
                'supplierToken' => Crypt::encryptString((string) $supplier->id),
            ]),
        ];

        foreach ($routesToTest as $url) {
            $response = $this->actingAs($admin['user'])
                ->withSession($admin['session'])
                ->get($url);

            $response->assertOk();
        }

        $this->actingAs($admin['user'])
            ->withSession($admin['session'])
            ->get(route('purchasing.order.show', ['id' => $po->id]))
            ->assertNotFound();

        $this->actingAs($admin['user'])
            ->withSession($admin['session'])
            ->get(route('purchasing.order.print', ['id' => $po->id]))
            ->assertNotFound();

        $this->actingAs($admin['user'])
            ->withSession($admin['session'])
            ->get(route('purchasing.payable.supplier', ['supplierToken' => $supplier->id]))
            ->assertNotFound();

        $this->actingAs($admin['user'])
            ->withSession($admin['session'])
            ->get(route('purchasing.receipt.show', ['id' => $grn->id]))
            ->assertNotFound();

        $this->actingAs($admin['user'])
            ->withSession($admin['session'])
            ->get(route('purchasing.receipt.print', ['id' => $grn->id]))
            ->assertNotFound();
    }

    public function test_goods_receipt_rejection_does_not_touch_stock_or_debt(): void
    {
        $admin = $this->getAdminSession();
        $this->actingAs($admin['user']);
        $userId = (int) $admin['user']->user_id;

        $supplier = $this->makeSupplier(['payment_terms_days' => 7]);
        $product = $this->makeProduct(['cost_price' => 50000.0, 'stock_quantity' => 10.0]);

        $purchasing = app(PurchasingService::class);
        $approvals = app(DocumentApprovalService::class);
        $inventory = app(InventoryService::class);

        $po = $purchasing->createPurchaseOrder([
            'supplier_id' => $supplier->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 10.0, 'unit_cost' => 60000.0],
            ],
        ], $userId);
        $this->createdPoIds[] = (int) $po->id;
        $poItem = $po->items->first();

        $grn = $purchasing->submitGoodsReceipt([
            'purchase_order_id' => $po->id,
            'supplier_id' => $supplier->id,
            'items' => [
                [
                    'purchase_order_item_id' => $poItem->id,
                    'product_id' => $product->id,
                    'quantity' => 10.0,
                    'unit_cost' => 60000.0,
                ],
            ],
        ], $userId);
        $this->createdGrnIds[] = (int) $grn->id;

        $locationId = (int) $grn->location_id;
        $this->assertSame(GoodsReceipt::STATUS_PENDING, $grn->status);
        $this->assertEqualsWithDelta(10.0, $inventory->availableQty($product->refresh(), $locationId), 0.0001);
        $this->assertSame(0.0, (float) $supplier->refresh()->current_debt);
        $this->assertSame(0.0, (float) $poItem->refresh()->received_quantity);

        $approval = $approvals->register(DocumentApproval::TYPE_GOODS_RECEIPT, (int) $grn->id, [
            'document_no' => $grn->grn_no,
            'location_id' => $locationId,
            'document_date' => $grn->receipt_date?->toDateString(),
            'total_amount' => (float) $grn->invoice_amount,
            'total_qty' => 10.0,
        ]);

        $approvals->reject($approval, $userId, 'Dokumen tidak sesuai');

        $this->assertSame(DocumentApproval::STATUS_REJECTED, $approval->refresh()->status);
        $this->assertSame(GoodsReceipt::STATUS_REJECTED, $grn->refresh()->status);
        $this->assertEqualsWithDelta(10.0, $inventory->availableQty($product->refresh(), $locationId), 0.0001);
        $this->assertSame(0.0, (float) $supplier->refresh()->current_debt);
        $this->assertSame(0.0, (float) $poItem->refresh()->received_quantity);
        $this->assertFalse(PayablePayment::query()->where('goods_receipt_id', $grn->id)->exists());
        $this->assertSame(0, StockLedger::query()
            ->where('reference_type', InventoryService::REF_PURCHASE_RECEIVE)
            ->where('reference_id', $grn->id)
            ->count());
    }

    public function test_goods_receipt_approval_applies_stock_hpp_and_payable(): void
    {
        $admin = $this->getAdminSession();
        $this->actingAs($admin['user']);
        $userId = (int) $admin['user']->user_id;

        $supplier = $this->makeSupplier(['payment_terms_days' => 14]);
        $product = $this->makeProduct(['cost_price' => 50000.0, 'stock_quantity' => 10.0]);

        $purchasing = app(PurchasingService::class);
        $approvals = app(DocumentApprovalService::class);
        $inventory = app(InventoryService::class);

        $po = $purchasing->createPurchaseOrder([
            'supplier_id' => $supplier->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 10.0, 'unit_cost' => 60000.0],
            ],
        ], $userId);
        $this->createdPoIds[] = (int) $po->id;
        $poItem = $po->items->first();

        $grn = $purchasing->submitGoodsReceipt([
            'purchase_order_id' => $po->id,
            'supplier_id' => $supplier->id,
            'items' => [
                [
                    'purchase_order_item_id' => $poItem->id,
                    'product_id' => $product->id,
                    'quantity' => 10.0,
                    'unit_cost' => 60000.0,
                ],
            ],
        ], $userId);
        $this->createdGrnIds[] = (int) $grn->id;

        $locationId = (int) $grn->location_id;
        $approval = $approvals->register(DocumentApproval::TYPE_GOODS_RECEIPT, (int) $grn->id, [
            'document_no' => $grn->grn_no,
            'location_id' => $locationId,
            'document_date' => $grn->receipt_date?->toDateString(),
            'total_amount' => (float) $grn->invoice_amount,
            'total_qty' => 10.0,
        ]);

        $approvals->approve($approval, $userId);
        $approval->refresh();
        $grn->refresh();
        $product->refresh();
        $supplier->refresh();
        $poItem->refresh();
        $po->refresh();

        $this->assertSame(DocumentApproval::STATUS_APPROVED, $approval->status);
        $this->assertSame($userId, (int) $approval->approved_by);
        $this->assertSame(GoodsReceipt::STATUS_RECEIVED, $grn->status);
        // Moving average: ((10 * 50.000) + (10 * 60.000)) / 20 = 55.000.
        $this->assertEqualsWithDelta(55000.0, (float) $product->cost_price, 0.01);
        $this->assertEqualsWithDelta(20.0, $inventory->availableQty($product, $locationId), 0.0001);
        $this->assertEqualsWithDelta(600000.0, (float) $supplier->current_debt, 0.01);
        $this->assertEqualsWithDelta(10.0, (float) $poItem->received_quantity, 0.0001);
        $this->assertSame(PurchaseOrder::STATUS_RECEIVED, $po->status);
    }

    public function test_purchase_order_waits_for_approval_before_submission(): void
    {
        $admin = $this->getAdminSession();
        $this->actingAs($admin['user']);
        $userId = (int) $admin['user']->user_id;

        $supplier = $this->makeSupplier();
        $product = $this->makeProduct();
        $purchasing = app(PurchasingService::class);
        $approvals = app(DocumentApprovalService::class);

        $payload = [
            'supplier_id' => $supplier->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3.0, 'unit_cost' => 50000.0],
            ],
        ];

        $po = $purchasing->submitPurchaseOrderForApproval($payload, $userId);
        $this->createdPoIds[] = (int) $po->id;
        $this->assertSame(PurchaseOrder::STATUS_PENDING, $po->status);

        $approval = $approvals->register(DocumentApproval::TYPE_PURCHASE_ORDER, (int) $po->id, [
            'document_no' => $po->po_no,
            'location_id' => (int) $po->location_id,
            'document_date' => $po->po_date?->toDateString(),
            'total_amount' => (float) $po->grand_total,
        ]);

        $approvals->approve($approval, $userId);
        $po->refresh();
        $this->assertSame(PurchaseOrder::STATUS_SUBMITTED, $po->status);
        $this->assertSame($userId, (int) $po->approved_by);

        $rejectedPo = $purchasing->submitPurchaseOrderForApproval($payload, $userId);
        $this->createdPoIds[] = (int) $rejectedPo->id;
        $rejectedApproval = $approvals->register(DocumentApproval::TYPE_PURCHASE_ORDER, (int) $rejectedPo->id, [
            'document_no' => $rejectedPo->po_no,
            'location_id' => (int) $rejectedPo->location_id,
            'document_date' => $rejectedPo->po_date?->toDateString(),
            'total_amount' => (float) $rejectedPo->grand_total,
        ]);

        $approvals->reject($rejectedApproval, $userId, 'Harga terlalu tinggi');
        $rejectedPo->refresh();
        $this->assertSame(PurchaseOrder::STATUS_CANCELLED, $rejectedPo->status);
        $this->assertStringContainsString('Harga terlalu tinggi', (string) $rejectedPo->notes);
    }
}
