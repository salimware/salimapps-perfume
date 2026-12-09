<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptItem;
use App\Models\Location;
use App\Models\PayablePayment;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PurchasingService
{
    public function __construct(
        private readonly InventoryService $inventory,
        private readonly LocationContext $locations,
    ) {}

    /**
     * Membuat Surat Pesanan Pembelian (Purchase Order) baru ke supplier.
     *
     * @param array{
     *     supplier_id: int,
     *     po_date?: string,
     *     expected_delivery_date?: string|null,
     *     discount_amount?: float,
     *     tax_amount?: float,
     *     shipping_cost?: float,
     *     notes?: string|null,
     *     items: list<array{
     *         product_id: int,
     *         unit_id?: int,
     *         multiplier?: float,
     *         quantity: float,
     *         unit_cost: float,
     *         notes?: string|null
     *     }>
     * } $data
     */
    public function createPurchaseOrder(array $data, int $userId): PurchaseOrder
    {
        if (empty($data['items']) || !is_array($data['items'])) {
            throw new RuntimeException('Pesanan pembelian harus memiliki minimal 1 item produk.');
        }

        $supplier = Supplier::query()->find($data['supplier_id']);
        if (!$supplier) {
            throw new RuntimeException('Supplier tidak ditemukan.');
        }

        return DB::transaction(function () use ($data, $supplier, $userId): PurchaseOrder {
            // Guard gudang: pembelian ke supplier hanya boleh dari lokasi gudang.
            $locationId = $this->locations->assertWarehouseAccess(
                !empty($data['location_id']) ? (int) $data['location_id'] : null
            );

            $poNo = $this->generatePoNo();
            $poDate = !empty($data['po_date']) ? Carbon::parse($data['po_date']) : Carbon::today();
            $expectedDelivery = !empty($data['expected_delivery_date']) ? Carbon::parse($data['expected_delivery_date']) : null;

            $subtotal = 0.0;
            $processedItems = [];

            foreach ($data['items'] as $item) {
                $qty = (float) ($item['quantity'] ?? 0);
                $unitCost = (float) ($item['unit_cost'] ?? 0);

                if ($qty <= 0) {
                    throw new RuntimeException('Kuantitas produk harus lebih dari nol.');
                }
                if ($unitCost < 0) {
                    throw new RuntimeException('Harga beli produk tidak boleh bernilai negatif.');
                }

                $product = Product::query()->find($item['product_id']);
                if (!$product) {
                    throw new RuntimeException("Produk dengan ID {$item['product_id']} tidak ditemukan.");
                }

                $unitId = !empty($item['unit_id']) ? (int) $item['unit_id'] : (int) $product->base_unit_id;
                $multiplier = (float) ($item['multiplier'] ?? 1.0);

                if ($unitId !== (int) $product->base_unit_id && $multiplier <= 1.0) {
                    $prodUnit = ProductUnit::query()
                        ->where('product_id', $product->id)
                        ->where('unit_id', $unitId)
                        ->first();
                    if ($prodUnit && (float) $prodUnit->multiplier > 0) {
                        $multiplier = (float) $prodUnit->multiplier;
                    }
                }

                $baseQuantity = round($qty * $multiplier, 4);
                $baseUnitCost = $multiplier > 0 ? round($unitCost / $multiplier, 4) : $unitCost;
                $lineSubtotal = round($qty * $unitCost, 2);

                $subtotal += $lineSubtotal;

                $processedItems[] = [
                    'product_id' => $product->id,
                    'unit_id' => $unitId,
                    'multiplier' => $multiplier,
                    'quantity' => $qty,
                    'base_quantity' => $baseQuantity,
                    'unit_cost' => $unitCost,
                    'base_unit_cost' => $baseUnitCost,
                    'subtotal' => $lineSubtotal,
                    'received_quantity' => 0.0,
                    'notes' => $item['notes'] ?? null,
                ];
            }

            $discount = max(0.0, (float) ($data['discount_amount'] ?? 0));
            $tax = max(0.0, (float) ($data['tax_amount'] ?? 0));
            $shipping = max(0.0, (float) ($data['shipping_cost'] ?? 0));
            $grandTotal = max(0.0, $subtotal - $discount + $tax + $shipping);

            $po = PurchaseOrder::create([
                'po_no' => $poNo,
                'supplier_id' => $supplier->id,
                'location_id' => $locationId,
                'po_date' => $poDate,
                'expected_delivery_date' => $expectedDelivery,
                'status' => PurchaseOrder::STATUS_SUBMITTED,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'shipping_cost' => $shipping,
                'grand_total' => $grandTotal,
                'notes' => $data['notes'] ?? null,
                'created_by' => $userId,
            ]);

            foreach ($processedItems as $line) {
                $line['purchase_order_id'] = $po->id;
                PurchaseOrderItem::create($line);
            }

            return $po->load(['items.product', 'items.unit', 'supplier']);
        });
    }

    /**
     * Ajukan PO baru sebagai dokumen menunggu approval.
     */
    public function submitPurchaseOrderForApproval(array $data, int $userId): PurchaseOrder
    {
        $po = $this->createPurchaseOrder($data, $userId);

        $po->status = PurchaseOrder::STATUS_PENDING;
        $po->save();

        return $po->refresh()->load(['items.product', 'items.unit', 'supplier']);
    }

    public function approvePurchaseOrder(int $poId, ?int $userId = null): PurchaseOrder
    {
        return DB::transaction(function () use ($poId, $userId): PurchaseOrder {
            $po = PurchaseOrder::query()->lockForUpdate()->find($poId);

            if (!$po) {
                throw new RuntimeException('Purchase order tidak ditemukan.');
            }

            $this->locations->assertWarehouseAccess((int) $po->location_id);

            if ($po->status !== PurchaseOrder::STATUS_PENDING) {
                throw new RuntimeException('Purchase order tidak berada pada status menunggu persetujuan.');
            }

            $po->status = PurchaseOrder::STATUS_SUBMITTED;
            $po->approved_by = $userId ?: (int) (auth()->id() ?? 0) ?: null;
            $po->save();

            return $po->refresh()->load(['items.product', 'items.unit', 'supplier']);
        });
    }

    public function rejectPurchaseOrder(int $poId, string $reason): PurchaseOrder
    {
        return DB::transaction(function () use ($poId, $reason): PurchaseOrder {
            $po = PurchaseOrder::query()->lockForUpdate()->find($poId);

            if (!$po) {
                throw new RuntimeException('Purchase order tidak ditemukan.');
            }

            if ($po->status !== PurchaseOrder::STATUS_PENDING) {
                throw new RuntimeException('Purchase order tidak berada pada status menunggu persetujuan.');
            }

            $po->status = PurchaseOrder::STATUS_CANCELLED;
            $po->notes = trim(($po->notes ?? '') . " [Ditolak: {$reason}]");
            $po->save();

            return $po->refresh();
        });
    }

    public function updatePurchaseOrder(PurchaseOrder $po, array $data): PurchaseOrder
    {
        return DB::transaction(function () use ($po, $data): PurchaseOrder {
            $po = PurchaseOrder::query()->lockForUpdate()->findOrFail($po->id);

            // Guard gudang: PO hanya boleh diubah pada lokasi gudang.
            $this->locations->assertWarehouseAccess((int) $po->location_id);

            if (!in_array($po->status, [PurchaseOrder::STATUS_SUBMITTED, PurchaseOrder::STATUS_PENDING], true) || $po->goodsReceipts()->exists()) {
                throw new RuntimeException('Purchase order yang sudah diproses penerimaan barang tidak dapat diedit.');
            }

            $supplier = Supplier::query()->find($data['supplier_id'] ?? null);
            if (!$supplier) {
                throw new RuntimeException('Supplier tidak ditemukan.');
            }
            if (empty($data['items']) || !is_array($data['items'])) {
                throw new RuntimeException('Pesanan pembelian harus memiliki minimal 1 item produk.');
            }

            $subtotal = 0.0;
            $processedItems = [];
            foreach ($data['items'] as $item) {
                $qty = (float) ($item['quantity'] ?? 0);
                $unitCost = (float) ($item['unit_cost'] ?? 0);
                if ($qty <= 0) {
                    throw new RuntimeException('Kuantitas produk harus lebih dari nol.');
                }
                if ($unitCost < 0) {
                    throw new RuntimeException('Harga beli produk tidak boleh bernilai negatif.');
                }

                $product = Product::query()->find($item['product_id'] ?? null);
                if (!$product) {
                    throw new RuntimeException('Produk tidak ditemukan.');
                }

                $unitId = $poItem
                    ? (int) $poItem->unit_id
                    : (!empty($item['unit_id']) ? (int) $item['unit_id'] : (int) $product->base_unit_id);
                $multiplier = $poItem
                    ? (float) $poItem->multiplier
                    : (float) ($item['multiplier'] ?? 1.0);
                $baseQuantity = round($qty * $multiplier, 4);
                $baseUnitCost = $multiplier > 0 ? round($unitCost / $multiplier, 4) : $unitCost;
                $lineSubtotal = round($qty * $unitCost, 2);
                $subtotal += $lineSubtotal;

                $processedItems[] = [
                    'product_id' => $product->id,
                    'unit_id' => $unitId,
                    'multiplier' => $multiplier,
                    'quantity' => $qty,
                    'base_quantity' => $baseQuantity,
                    'base_unit_cost' => $baseUnitCost,
                    'unit_cost' => $unitCost,
                    'subtotal' => $lineSubtotal,
                    'received_quantity' => 0.0,
                    'notes' => $item['notes'] ?? null,
                ];
            }

            $discount = max(0.0, (float) ($data['discount_amount'] ?? 0));
            $tax = max(0.0, (float) ($data['tax_amount'] ?? 0));
            $shipping = max(0.0, (float) ($data['shipping_cost'] ?? 0));

            $po->update([
                'supplier_id' => $supplier->id,
                'po_date' => !empty($data['po_date']) ? Carbon::parse($data['po_date']) : $po->po_date,
                'expected_delivery_date' => !empty($data['expected_delivery_date']) ? Carbon::parse($data['expected_delivery_date']) : null,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'shipping_cost' => $shipping,
                'grand_total' => max(0.0, $subtotal - $discount + $tax + $shipping),
                'notes' => $data['notes'] ?? null,
            ]);

            $po->items()->delete();
            foreach ($processedItems as $line) {
                $po->items()->create($line);
            }

            return $po->load(['items.product', 'items.unit', 'supplier']);
        });
    }

    /**
     * Membatalkan PO bila belum diproses barang masuk.
     */
    public function cancelPurchaseOrder(int $poId, string $reason, int $userId): PurchaseOrder
    {
        return DB::transaction(function () use ($poId, $reason): PurchaseOrder {
            $po = PurchaseOrder::query()->lockForUpdate()->find($poId);

            if (!$po) {
                throw new RuntimeException('Purchase order tidak ditemukan.');
            }

            // Guard gudang: pembatalan PO hanya boleh dilakukan pada lokasi gudang.
            $this->locations->assertWarehouseAccess((int) $po->location_id);

            if ($po->status === PurchaseOrder::STATUS_CANCELLED) {
                throw new RuntimeException('Purchase order sudah berstatus dibatalkan.');
            }

            if ($po->status === PurchaseOrder::STATUS_RECEIVED || $po->status === PurchaseOrder::STATUS_PARTIAL) {
                throw new RuntimeException('Purchase order yang sudah memiliki penerimaan barang fisik tidak dapat dibatalkan.');
            }

            $po->status = PurchaseOrder::STATUS_CANCELLED;
            $po->notes = trim(($po->notes ?? '') . " [Dibatalkan: {$reason}]");
            $po->save();

            return $po;
        });
    }

    /**
     * Penerimaan Barang Fisik (Goods Receipt Note / GRN) dari Supplier.
     * Mengkalkulasi Moving Average Cost (HPP) otomatis dan menambah stok inventaris secara append-only.
     *
     * @param array{
     *     purchase_order_id?: int|null,
     *     supplier_id: int,
     *     receipt_date?: string,
     *     supplier_delivery_note?: string|null,
     *     supplier_invoice_no?: string|null,
     *     due_date?: string|null,
     *     paid_amount?: float,
     *     payment_method?: string,
     *     payment_reference?: string|null,
     *     notes?: string|null,
     *     items: list<array{
     *         purchase_order_item_id?: int|null,
     *         product_id: int,
     *         unit_id?: int,
     *         multiplier?: float,
     *         quantity: float,
     *         unit_cost: float,
     *         condition?: string,
     *         batch_no?: string|null,
     *         notes?: string|null
     *     }>
     * } $data
     */
    public function createGoodsReceipt(array $data, int $userId): GoodsReceipt
    {
        $grn = $this->submitGoodsReceipt($data, $userId);

        return $this->approveGoodsReceipt((int) $grn->id, $userId);
    }

    /**
     * Ajukan GRN sebagai dokumen menunggu approval.
     *
     * Header dan item disimpan, tetapi stok, HPP, hutang supplier, pembayaran
     * awal, dan received_quantity PO belum disentuh sampai dokumen disetujui.
     *
     * @param array<string, mixed> $data
     */
    public function submitGoodsReceipt(array $data, int $userId): GoodsReceipt
    {
        if (empty($data['items']) || !is_array($data['items'])) {
            throw new RuntimeException('Penerimaan barang harus memiliki minimal 1 item produk.');
        }

        $supplier = Supplier::query()->find($data['supplier_id']);
        if (!$supplier) {
            throw new RuntimeException('Supplier tidak ditemukan.');
        }

        return DB::transaction(function () use ($data, $supplier, $userId): GoodsReceipt {
            $poId = !empty($data['purchase_order_id']) ? (int) $data['purchase_order_id'] : null;
            $po = $poId
                ? PurchaseOrder::query()->with('items')->lockForUpdate()->find($poId)
                : null;

            if ($poId && !$po) {
                throw new RuntimeException('Purchase order referensi tidak ditemukan.');
            }

            // Guard gudang: penerimaan barang dari supplier hanya boleh di lokasi gudang.
            // Lokasi efektif mengikuti lokasi PO bila ada.
            $locationId = $this->locations->assertWarehouseAccess(
                $po?->location_id !== null
                    ? (int) $po->location_id
                    : (!empty($data['location_id']) ? (int) $data['location_id'] : null)
            );

            if ($po && !in_array($po->status, [PurchaseOrder::STATUS_SUBMITTED, PurchaseOrder::STATUS_PARTIAL], true)) {
                throw new RuntimeException('Purchase order tidak dapat digunakan untuk penerimaan barang.');
            }

            if ($po && (int) $po->supplier_id !== (int) $supplier->id) {
                throw new RuntimeException('Supplier GRN harus sama dengan supplier pada purchase order.');
            }

            $grnNo = $this->generateGrnNo();
            $receiptDate = !empty($data['receipt_date']) ? Carbon::parse($data['receipt_date']) : Carbon::today();

            // Tanggal jatuh tempo otomatis dari termin supplier jika tidak diisi
            $dueDate = null;
            if (!empty($data['due_date'])) {
                $dueDate = Carbon::parse($data['due_date']);
            } elseif ($supplier->payment_terms_days > 0) {
                $dueDate = $receiptDate->copy()->addDays((int) $supplier->payment_terms_days);
            }

            $totalInvoice = 0.0;
            $grnLines = [];

            // 1. Validasi and prep items
            foreach ($data['items'] as $item) {
                $qty = (float) ($item['quantity'] ?? 0);
                $unitCost = (float) ($item['unit_cost'] ?? 0);

                if ($qty <= 0) {
                    continue; // Skip zero quantity lines
                }

                $poItem = null;
                if ($po) {
                    $poItemId = (int) ($item['purchase_order_item_id'] ?? 0);
                    $poItem = $po->items->firstWhere('id', $poItemId);

                    if (!$poItem && $poItemId === 0) {
                        $matchingItems = $po->items
                            ->where('product_id', (int) ($item['product_id'] ?? 0))
                            ->filter(fn ($candidate): bool => (float) $candidate->received_quantity < (float) $candidate->quantity);
                        $poItem = $matchingItems->count() === 1 ? $matchingItems->first() : null;
                    }

                    if (!$poItem || (int) $poItem->product_id !== (int) ($item['product_id'] ?? 0)) {
                        throw new RuntimeException('Item GRN harus berasal dari item purchase order yang dipilih.');
                    }

                    $remainingQty = max(0.0, (float) $poItem->quantity - (float) $poItem->received_quantity);
                    if ($qty > $remainingQty + 0.0001) {
                        throw new RuntimeException("Qty diterima untuk item PO melebihi sisa qty ({$remainingQty}).");
                    }

                    $unitCost = (float) $poItem->unit_cost;
                }

                $product = Product::query()->lockForUpdate()->find($item['product_id']);
                if (!$product) {
                    throw new RuntimeException("Produk dengan ID {$item['product_id']} tidak ditemukan.");
                }

                $unitId = !empty($item['unit_id']) ? (int) $item['unit_id'] : (int) $product->base_unit_id;
                $multiplier = (float) ($item['multiplier'] ?? 1.0);

                if ($unitId !== (int) $product->base_unit_id && $multiplier <= 1.0) {
                    $prodUnit = ProductUnit::query()
                        ->where('product_id', $product->id)
                        ->where('unit_id', $unitId)
                        ->first();
                    if ($prodUnit && (float) $prodUnit->multiplier > 0) {
                        $multiplier = (float) $prodUnit->multiplier;
                    }
                }

                $baseQuantity = round($qty * $multiplier, 4);
                $baseUnitCost = $multiplier > 0 ? round($unitCost / $multiplier, 4) : $unitCost;
                $lineSubtotal = round($qty * $unitCost, 2);

                $totalInvoice += $lineSubtotal;

                $grnLines[] = [
                    'product' => $product,
                    'purchase_order_item_id' => $poItem?->id ?? (!empty($item['purchase_order_item_id']) ? (int) $item['purchase_order_item_id'] : null),
                    'product_id' => $product->id,
                    'unit_id' => $unitId,
                    'multiplier' => $multiplier,
                    'quantity' => $qty,
                    'base_quantity' => $baseQuantity,
                    'unit_cost' => $unitCost,
                    'base_unit_cost' => $baseUnitCost,
                    'subtotal' => $lineSubtotal,
                    'condition' => $item['condition'] ?? 'good',
                    'batch_no' => $item['batch_no'] ?? null,
                    'notes' => $item['notes'] ?? null,
                ];
            }

            if (empty($grnLines)) {
                throw new RuntimeException('Tidak ada kuantitas barang yang valid untuk diterima.');
            }

            $paidAmount = min($totalInvoice, max(0.0, (float) ($data['paid_amount'] ?? 0)));
            $paymentStatus = GoodsReceipt::PAYMENT_UNPAID;
            if ($paidAmount >= $totalInvoice && $totalInvoice > 0) {
                $paymentStatus = GoodsReceipt::PAYMENT_PAID;
            } elseif ($paidAmount > 0) {
                $paymentStatus = GoodsReceipt::PAYMENT_PARTIAL;
            }

            // 2. Buat header GRN
            $grn = GoodsReceipt::create([
                'grn_no' => $grnNo,
                'purchase_order_id' => $po?->id,
                'supplier_id' => $supplier->id,
                'location_id' => $locationId,
                'receipt_date' => $receiptDate,
                'supplier_delivery_note' => $data['supplier_delivery_note'] ?? null,
                'supplier_invoice_no' => $data['supplier_invoice_no'] ?? null,
                'invoice_amount' => $totalInvoice,
                'paid_amount' => $paidAmount,
                'payment_method' => $data['payment_method'] ?? 'transfer',
                'payment_reference' => $data['payment_reference'] ?? null,
                'payment_status' => $paymentStatus,
                'due_date' => $dueDate,
                'status' => GoodsReceipt::STATUS_PENDING,
                'notes' => $data['notes'] ?? null,
                'received_by' => $userId,
            ]);

            // 3. Simpan snapshot item GRN. Efek stok/HPP/hutang ditunda sampai approval.
            foreach ($grnLines as $line) {
                GoodsReceiptItem::create([
                    'goods_receipt_id' => $grn->id,
                    'purchase_order_item_id' => $line['purchase_order_item_id'],
                    'product_id' => $line['product_id'],
                    'unit_id' => $line['unit_id'],
                    'multiplier' => $line['multiplier'],
                    'quantity' => $line['quantity'],
                    'base_quantity' => $line['base_quantity'],
                    'unit_cost' => $line['unit_cost'],
                    'base_unit_cost' => $line['base_unit_cost'],
                    'subtotal' => $line['subtotal'],
                    'condition' => $line['condition'],
                    'batch_no' => $line['batch_no'],
                    'notes' => $line['notes'],
                ]);
            }

            return $grn->load(['items.product', 'items.unit', 'supplier', 'purchaseOrder']);
        });
    }

    /**
     * Setujui GRN: terapkan moving average HPP, stok masuk, pembayaran awal,
     * hutang supplier, dan received_quantity PO.
     */
    public function approveGoodsReceipt(int $grnId, ?int $userId = null): GoodsReceipt
    {
        return DB::transaction(function () use ($grnId, $userId): GoodsReceipt {
            $grn = GoodsReceipt::query()->with('items')->lockForUpdate()->find($grnId);

            if (!$grn) {
                throw new RuntimeException('Bukti penerimaan barang tidak ditemukan.');
            }

            if ($grn->status !== GoodsReceipt::STATUS_PENDING) {
                throw new RuntimeException('GRN tidak berada pada status menunggu persetujuan.');
            }

            $this->locations->assertWarehouseAccess(
                $grn->location_id !== null ? (int) $grn->location_id : null
            );

            $supplier = Supplier::query()->lockForUpdate()->find($grn->supplier_id);
            if (!$supplier) {
                throw new RuntimeException('Supplier tidak ditemukan.');
            }

            $userId = $userId ?: (int) (auth()->id() ?? 0) ?: null;

            foreach ($grn->items as $item) {
                $product = Product::query()->lockForUpdate()->find((int) $item->product_id);

                if (!$product) {
                    throw new RuntimeException("Produk dengan ID {$item->product_id} tidak ditemukan.");
                }

                // Moving Average Cost:
                // New HPP = ((Current Stock * Current HPP) + (Incoming Qty * Incoming Unit Cost)) / (Current Stock + Incoming Qty)
                $currentStock = $this->inventory->availableQty($product, (int) $grn->location_id);
                $currentHpp = (float) $product->cost_price;
                $incomingQty = (float) $item->base_quantity;
                $incomingCost = (float) $item->base_unit_cost;

                if ($currentStock <= 0) {
                    $newHpp = $incomingCost;
                } else {
                    $totalValueBefore = $currentStock * $currentHpp;
                    $incomingValue = $incomingQty * $incomingCost;
                    $totalQty = $currentStock + $incomingQty;
                    $newHpp = $totalQty > 0 ? ($totalValueBefore + $incomingValue) / $totalQty : $incomingCost;
                }

                $product->cost_price = round($newHpp, 4);
                $product->save();

                $this->inventory->stockIn(
                    productId: (int) $product->id,
                    qty: $incomingQty,
                    referenceType: InventoryService::REF_PURCHASE_RECEIVE,
                    referenceId: (int) $grn->id,
                    note: "Penerimaan Barang Supplier GRN #{$grn->grn_no} - {$supplier->name}",
                    unitCost: round((float) $item->base_unit_cost, 4),
                    createdBy: $userId,
                    locationId: (int) $grn->location_id,
                );

                if (!empty($item->purchase_order_item_id)) {
                    $poItem = PurchaseOrderItem::query()->lockForUpdate()->find($item->purchase_order_item_id);
                    if ($poItem) {
                        $poItem->received_quantity = round((float) $poItem->received_quantity + (float) $item->quantity, 4);
                        $poItem->save();
                    }
                }
            }

            // Update status PO jika terkait.
            if ($grn->purchase_order_id) {
                $po = PurchaseOrder::query()->with('items')->lockForUpdate()->find($grn->purchase_order_id);
                if ($po) {
                    $po->status = $po->isFullyReceived()
                        ? PurchaseOrder::STATUS_RECEIVED
                        : PurchaseOrder::STATUS_PARTIAL;
                    $po->save();
                }
            }

            // Catat pembayaran uang muka / tunai awal bila ada.
            if ((float) $grn->paid_amount > 0) {
                PayablePayment::create([
                    'payment_no' => $this->generatePaymentNo(),
                    'goods_receipt_id' => $grn->id,
                    'supplier_id' => $supplier->id,
                    'payment_date' => $grn->receipt_date,
                    'amount' => (float) $grn->paid_amount,
                    'payment_method' => $grn->payment_method ?: 'transfer',
                    'reference_no' => $grn->payment_reference,
                    'notes' => 'Pembayaran langsung / DP saat barang diterima',
                    'created_by' => $userId,
                ]);
            }

            $unpaidDebt = max(0.0, (float) $grn->invoice_amount - (float) $grn->paid_amount);
            if ($unpaidDebt > 0) {
                $supplier->increment('current_debt', $unpaidDebt);
            }

            $grn->status = GoodsReceipt::STATUS_RECEIVED;
            $grn->save();

            return $grn->refresh()->load(['items.product', 'items.unit', 'supplier', 'purchaseOrder']);
        });
    }

    /**
     * Tolak GRN tanpa menyentuh stok, hutang, maupun PO.
     */
    public function rejectGoodsReceipt(int $grnId, string $reason): GoodsReceipt
    {
        return DB::transaction(function () use ($grnId, $reason): GoodsReceipt {
            $grn = GoodsReceipt::query()->lockForUpdate()->find($grnId);

            if (!$grn) {
                throw new RuntimeException('Bukti penerimaan barang tidak ditemukan.');
            }

            if ($grn->status !== GoodsReceipt::STATUS_PENDING) {
                throw new RuntimeException('GRN tidak berada pada status menunggu persetujuan.');
            }

            $grn->status = GoodsReceipt::STATUS_REJECTED;
            $grn->notes = trim(($grn->notes ?? '') . " [Ditolak: {$reason}]");
            $grn->save();

            return $grn->refresh();
        });
    }

    /**
     * Membatalkan GRN dan membalikkan penambahan stok lewat mutasi reversal append-only.
     */
    public function cancelGoodsReceipt(int $grnId, string $reason, int $userId): GoodsReceipt
    {
        return DB::transaction(function () use ($grnId, $reason): GoodsReceipt {
            $grn = GoodsReceipt::query()->lockForUpdate()->find($grnId);

            if (!$grn) {
                throw new RuntimeException('Bukti penerimaan barang tidak ditemukan.');
            }

            // Guard gudang: pembatalan GRN mengembalikan stok gudang, bukan outlet.
            $this->locations->assertWarehouseAccess(
                $grn->location_id !== null ? (int) $grn->location_id : null
            );

            if ($grn->status === GoodsReceipt::STATUS_CANCELLED) {
                throw new RuntimeException('Penerimaan barang sudah dibatalkan sebelumnya.');
            }

            // Dokumen yang belum disetujui belum pernah mengubah stok/hutang.
            if (in_array($grn->status, [GoodsReceipt::STATUS_PENDING, GoodsReceipt::STATUS_REJECTED], true)) {
                $grn->status = GoodsReceipt::STATUS_CANCELLED;
                $grn->notes = trim(($grn->notes ?? '') . " [Dibatalkan: {$reason}]");
                $grn->save();

                return $grn;
            }

            // Reversal stok menggunakan mutasi append-only
            $this->inventory->reverseReference(
                referenceType: InventoryService::REF_PURCHASE_RECEIVE,
                referenceId: (int) $grn->id,
                note: "Pembatalan GRN {$grn->grn_no}: {$reason}"
            );

            // Revert PO item received_quantity bila ada
            if ($grn->purchase_order_id) {
                foreach ($grn->items as $it) {
                    if ($it->purchase_order_item_id) {
                        $poItem = PurchaseOrderItem::query()->lockForUpdate()->find($it->purchase_order_item_id);
                        if ($poItem) {
                            $poItem->received_quantity = max(0.0, (float) $poItem->received_quantity - (float) $it->quantity);
                            $poItem->save();
                        }
                    }
                }

                $po = PurchaseOrder::query()->lockForUpdate()->find($grn->purchase_order_id);
                if ($po) {
                    $po->status = $po->items()->where('received_quantity', '>', 0)->exists()
                        ? PurchaseOrder::STATUS_PARTIAL
                        : PurchaseOrder::STATUS_SUBMITTED;
                    $po->save();
                }
            }

            // Kurangi hutang supplier atas sisa hutang yang belum lunas
            $unpaid = (float) $grn->remaining_debt;
            if ($unpaid > 0) {
                $supplier = Supplier::query()->lockForUpdate()->find($grn->supplier_id);
                if ($supplier) {
                    $supplier->decrement('current_debt', min($unpaid, (float) $supplier->current_debt));
                }
            }

            $grn->status = GoodsReceipt::STATUS_CANCELLED;
            $grn->notes = trim(($grn->notes ?? '') . " [Dibatalkan: {$reason}]");
            $grn->save();

            return $grn;
        });
    }

    /**
     * Mengambil rekomendasi barang yang perlu di-restock (stok <= batas minimum).
     */
    public function getLowStockSuggestions(?int $locationId = null): Collection
    {
        // Saran restock selalu dihitung pada stok gudang (bukan stok outlet).
        $locationId = $locationId ?? $this->locations->assertWarehouseAccess();

        return $this->inventory->getLowStockProducts(50, $locationId)
            ->load(['baseUnit', 'brand', 'productUnits.unit']);
    }

    public function generatePoNo(): string
    {
        $prefix = 'PO-' . date('YmdHis') . '-';
        return $prefix . str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
    }

    public function generateGrnNo(): string
    {
        $prefix = 'GRN-' . date('YmdHis') . '-';
        return $prefix . str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
    }

    public function generatePaymentNo(): string
    {
        $prefix = 'PAY-AP-' . date('YmdHis') . '-';
        return $prefix . str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
    }
}
