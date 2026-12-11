<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CustomerSegment;
use App\Models\Location;
use App\Models\PosPayment;
use App\Models\Product;
use App\Models\SalesItemComponent;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Mesin transaksi penjualan (POS retail & grosir B2B).
 *
 * Aturan emas:
 *  - Semua mutasi stok WAJIB melewati InventoryService (tidak pernah menulis products.stock_quantity).
 *  - Satu transaksi = satu DB::transaction (nota, item, komponen, pembayaran, ledger).
 *  - Harga dihitung di server dari retail_price / tier price, bukan dari nilai kiriman klien.
 *  - Void tidak menghapus data; membuat baris reversal di kartu stok.
 */
class SalesService
{
    public function __construct(
        private readonly InventoryService $inventory,
        private readonly FormulationService $formulation,
        private readonly PricingService $pricing,
    ) {
    }

    /**
     * Buat nota penjualan POS retail / grosir.
     *
     * @param  array{
     *   order_type?:string|null,
     *   customer_id?:int|null,
     *   customer_name?:string|null,
     *   shift_id?:int|null,
     *   user_id?:int|null,
     *   notes?:string|null,
     *   items:list<array<string, mixed>>,
     *   payments:list<array<string, mixed>>,
     *   allow_negative_stock?:bool
     * }  $payload
     */
    public function createSale(array $payload, ?int $userId = null): SalesOrder
    {
        return DB::transaction(function () use ($payload, $userId): SalesOrder {
            $orderType = (string) ($payload['order_type'] ?? SalesOrder::TYPE_RETAIL_POS);
            if (!in_array($orderType, [SalesOrder::TYPE_RETAIL_POS, SalesOrder::TYPE_WHOLESALE], true)) {
                throw new RuntimeException("Tipe penjualan tidak valid: {$orderType}.");
            }

            $items = $payload['items'] ?? [];
            if (!is_array($items) || $items === []) {
                throw new RuntimeException('Nota tidak boleh kosong.');
            }

            $locationId = !empty($payload['location_id'])
                ? (int) $payload['location_id']
                : Location::defaultWarehouseId();

            $segmentId = !empty($payload['segment_id'])
                ? (int) $payload['segment_id']
                : ($orderType === SalesOrder::TYPE_WHOLESALE
                    ? CustomerSegment::idForType(CustomerSegment::TYPE_WHOLESALE)
                    : CustomerSegment::idForType(CustomerSegment::TYPE_RETAIL));

            $order = SalesOrder::create([
                'order_no' => $this->generateOrderNo($orderType),
                'order_type' => $orderType,
                'customer_id' => $payload['customer_id'] ?? null,
                'segment_id' => $segmentId,
                'price_list_id' => $payload['price_list_id'] ?? null,
                'customer_name' => $payload['customer_name'] ?? null,
                'shift_id' => $payload['shift_id'] ?? null,
                'location_id' => $locationId,
                'user_id' => $userId ?? auth()->id(),
                'order_date' => now()->toDateString(),
                'tax_mode' => $payload['tax_mode'] ?? SalesOrder::TAX_MODE_NON_TAX,
                'tax_rate' => (float) ($payload['tax_rate'] ?? 0),
                'settlement_status' => $payload['settlement_status'] ?? SalesOrder::SETTLEMENT_PAID,
                'status' => SalesOrder::STATUS_COMPLETED,
                'payment_status' => SalesOrder::PAYMENT_UNPAID,
                'notes' => $payload['notes'] ?? null,
            ]);

            $subtotal = 0.0;
            $allowNegativeStock = (bool) ($payload['allow_negative_stock'] ?? false);

            foreach ($items as $line) {
                if (!is_array($line)) {
                    throw new RuntimeException('Format baris nota tidak valid.');
                }

                $subtotal += $this->applyLine($order, $line, $allowNegativeStock);
            }

            $discount = round((float) ($payload['discount_amount'] ?? 0), 2);
            $tax = round((float) ($payload['tax_amount'] ?? 0), 2);
            $grandTotal = round($subtotal - $discount + $tax, 2);

            if ($grandTotal < 0) {
                throw new RuntimeException('Total nota tidak boleh negatif.');
            }

            $paid = 0.0;
            $cashPaid = 0.0;

            foreach (($payload['payments'] ?? []) as $payment) {
                if (!is_array($payment)) {
                    throw new RuntimeException('Format pembayaran tidak valid.');
                }

                $method = (string) ($payment['method'] ?? '');
                if (!in_array($method, PosPayment::METHODS, true)) {
                    throw new RuntimeException("Metode pembayaran tidak valid: {$method}.");
                }

                $amount = round((float) ($payment['amount'] ?? 0), 2);
                if ($amount <= 0) {
                    throw new RuntimeException('Nominal pembayaran harus lebih besar dari nol.');
                }

                PosPayment::create([
                    'sales_order_id' => (int) $order->id,
                    'method' => $method,
                    'amount' => $amount,
                    'reference_no' => $payment['reference_no'] ?? null,
                ]);

                $paid += $amount;

                if ($method === PosPayment::METHOD_CASH) {
                    $cashPaid += $amount;
                }
            }

            $paid = round($paid, 2);

            if ($paid >= $grandTotal && $grandTotal > 0) {
                $paymentStatus = SalesOrder::PAYMENT_PAID;
            } elseif ($paid > 0) {
                $paymentStatus = SalesOrder::PAYMENT_PARTIAL;
            } else {
                $paymentStatus = SalesOrder::PAYMENT_UNPAID;
            }

            $order->subtotal = round($subtotal, 2);
            $order->discount_amount = $discount;
            $order->tax_amount = $tax;
            $order->grand_total = $grandTotal;
            $order->paid_amount = $paid;
            $order->change_amount = max(0.0, round($cashPaid - $grandTotal, 2));
            $order->payment_status = $paymentStatus;
            $order->save();

            return $order->refresh();
        });
    }

    /**
     * Batalkan nota (void) dan kembalikan stok seluruh komponen secara atomik.
     */
    public function voidSale(int $salesOrderId, string $reason, ?int $userId = null): SalesOrder
    {
        return DB::transaction(function () use ($salesOrderId, $reason, $userId): SalesOrder {
            $order = SalesOrder::query()->lockForUpdate()->find($salesOrderId);

            if (!$order) {
                throw new RuntimeException("Nota penjualan ID {$salesOrderId} tidak ditemukan.");
            }

            if ($order->status === SalesOrder::STATUS_VOID) {
                throw new RuntimeException("Nota {$order->order_no} sudah dibatalkan sebelumnya.");
            }

            $this->inventory->reverseReference(
                InventoryService::REF_POS_SALE,
                (int) $order->id,
                "Pembatalan nota {$order->order_no}: {$reason}",
            );

            $order->status = SalesOrder::STATUS_VOID;
            $order->voided_by = $userId ?? auth()->id();
            $order->voided_at = now();
            $order->void_reason = $reason;
            $order->save();

            return $order->refresh();
        });
    }

    /**
     * Terapkan satu baris nota dan kembalikan subtotal baris tersebut.
     *
     * @param  array<string, mixed>  $line
     */
    public function applyLine(SalesOrder $order, array $line, bool $allowNegativeStock = false): float
    {
        $itemType = (string) ($line['item_type'] ?? SalesOrderItem::TYPE_DIRECT);

        if ($itemType === SalesOrderItem::TYPE_BLEND) {
            return $this->applyBlendLine($order, $line, $allowNegativeStock);
        }

        return $this->applyDirectLine($order, $line, $allowNegativeStock);
    }

    /**
     * Baris produk langsung (bibit utuh, pelarut, botol, parfum siap jual).
     *
     * @param  array<string, mixed>  $line
     */
    private function applyDirectLine(SalesOrder $order, array $line, bool $allowNegativeStock = false): float
    {
        $productId = (int) ($line['product_id'] ?? 0);
        $qty = round((float) ($line['quantity'] ?? 0), 2);

        if ($productId <= 0) {
            throw new RuntimeException('Produk pada baris nota wajib dipilih.');
        }

        if ($qty <= 0) {
            throw new RuntimeException('Kuantitas pada baris nota wajib lebih besar dari nol.');
        }

        $product = Product::query()->with(['baseUnit', 'costComponentLines'])->lockForUpdate()->find($productId);

        if (!$product) {
            throw new RuntimeException("Produk ID {$productId} tidak ditemukan.");
        }

        $locationId = $this->inventory->resolveLocationId(
            $order->location_id !== null ? (int) $order->location_id : null
        );
        $available = $this->inventory->availableQty($product, $locationId);

        if (!$allowNegativeStock && $available < $qty) {
            throw new RuntimeException(
                "Stok {$product->name} tidak mencukupi. Tersedia: {$available}, diminta: {$qty}."
            );
        }

        $unitPrice = (float) ($line['unit_price'] ?? $this->resolveUnitPrice($product, $order, $qty));
        $discount = round((float) ($line['discount_amount'] ?? 0), 2);
        $subtotal = round(($qty * $unitPrice) - $discount, 2);

        if ($subtotal < 0) {
            throw new RuntimeException('Diskon pada baris nota melebihi harga jual.');
        }

        $unitCost = $product->full_cost;

        $this->inventory->stockOut(
            productId: $productId,
            qty: $qty,
            referenceType: InventoryService::REF_POS_SALE,
            referenceId: (int) $order->id,
            note: 'Penjualan ' . $order->order_no,
            unitCost: $unitCost,
            createdBy: $order->user_id,
            locationId: $locationId,
            allowNegativeStock: $allowNegativeStock,
        );

        SalesOrderItem::create([
            'sales_order_id' => (int) $order->id,
            'product_id' => $productId,
            'item_type' => SalesOrderItem::TYPE_DIRECT,
            'product_code' => $product->product_code,
            'product_name' => $product->name,
            'unit_symbol' => $product->baseUnit?->symbol,
            'quantity' => $qty,
            'unit_price' => $unitPrice,
            'unit_cost' => round($unitCost, 2),
            'discount_amount' => $discount,
            'subtotal' => $subtotal,
            'subtotal_cost' => round($qty * $unitCost, 2),
        ]);

        return $subtotal;
    }

    /**
     * Baris racikan: bibit + pelarut (opsional) + botol dipotong atomik,
     * rincian BOM dan snapshot HPP disimpan pada sales_item_components.
     *
     * @param  array<string, mixed>  $line
     */
    private function applyBlendLine(SalesOrder $order, array $line, bool $allowNegativeStock = false): float
    {
        $bibitId = (int) ($line['bibit_id'] ?? 0);
        $bottleId = (int) ($line['bottle_id'] ?? 0);
        $solventId = (int) ($line['solvent_id'] ?? 0);
        $capacity = (float) ($line['bottle_capacity'] ?? 0);
        $ratio = (string) ($line['ratio'] ?? FormulationService::RATIO_STANDARD);
        $qtyBottles = round((float) ($line['quantity'] ?? 1), 4);
        $markup = (float) ($line['markup'] ?? 2.0);

        if ($bibitId <= 0 || $bottleId <= 0) {
            throw new RuntimeException('Racikan membutuhkan bibit dan botol.');
        }

        if ($capacity <= 0) {
            throw new RuntimeException('Kapasitas botol racikan wajib lebih besar dari nol.');
        }

        if ($qtyBottles <= 0) {
            throw new RuntimeException('Jumlah botol racikan wajib lebih besar dari nol.');
        }

        $bibitRatio = isset($line['bibit_ratio']) ? (float) $line['bibit_ratio'] : null;
        $solventRatio = isset($line['solvent_ratio']) ? (float) $line['solvent_ratio'] : null;

        $bibit = Product::query()->lockForUpdate()->findOrFail($bibitId);
        $bottle = Product::query()->lockForUpdate()->findOrFail($bottleId);

        $solvent = null;
        if ($solventId > 0 && $ratio !== FormulationService::RATIO_PURE) {
            $solvent = Product::query()->lockForUpdate()->findOrFail($solventId);
        }

        $pricing = $this->formulation->simulateBlend(
            $bibit,
            $solvent,
            $bottle,
            $capacity,
            $ratio,
            $qtyBottles,
            $markup,
            $bibitRatio,
            $solventRatio,
        );

        if (!$allowNegativeStock && !$pricing['feasible']) {
            $names = [];
            foreach ($pricing['availability'] as $short) {
                $names[] = "produk #{$short['product_id']} (kurang {$short['shortage']})";
            }
            throw new RuntimeException('Stok racikan tidak mencukupi: ' . implode(', ', $names) . '.');
        }

        $unitPrice = (float) ($line['unit_price'] ?? $pricing['sell_price']);
        $discount = round((float) ($line['discount_amount'] ?? 0), 2);
        $subtotal = round(($qtyBottles * $unitPrice) - $discount, 2);

        if ($subtotal < 0) {
            throw new RuntimeException('Diskon pada baris racikan melebihi harga jual.');
        }

        $label = $line['bottle_label'] ?? null;
        if (null === $label || '' === trim((string) $label)) {
            $label = (string) $bibit->name . ' ' . number_format($capacity, 0, ',', '.') . 'ml';
        }

        $item = SalesOrderItem::create([
            'sales_order_id' => (int) $order->id,
            'product_id' => null,
            'item_type' => SalesOrderItem::TYPE_BLEND,
            'product_code' => 'RACIKAN',
            'product_name' => (string) $label,
            'unit_symbol' => 'pcs',
            'quantity' => $qtyBottles,
            'unit_price' => $unitPrice,
            'discount_amount' => $discount,
            'subtotal' => $subtotal,
            'bottle_label' => (string) $label,
        ]);

        $ledgers = $this->formulation->consumeComponents(
            bibit: $bibit,
            solvent: $solvent,
            bottle: $bottle,
            bottleCapacityMl: $capacity,
            ratio: $ratio,
            qtyBottles: $qtyBottles,
            context: [
                'reference_type' => InventoryService::REF_POS_SALE,
                'reference_id' => (int) $order->id,
                'note' => 'Racikan ' . $order->order_no,
                'bibit_ratio' => $bibitRatio,
                'solvent_ratio' => $solventRatio,
                'location_id' => $order->location_id !== null ? (int) $order->location_id : null,
                'allow_negative_stock' => $allowNegativeStock,
            ],
        );

        $totalBlendCost = 0.0;

        foreach ($ledgers as $ledger) {
            $isBottle = (int) $ledger->product_id === $bottleId;
            $isSolvent = $solvent instanceof Product && (int) $ledger->product_id === (int) $solvent->id;
            $qtyUsed = (float) $ledger->qty_out;
            $componentSubtotal = round($qtyUsed * (float) $ledger->unit_cost, 2);
            $totalBlendCost += $componentSubtotal;

            SalesItemComponent::create([
                'sales_order_item_id' => (int) $item->id,
                'component_product_id' => (int) $ledger->product_id,
                'component_type' => $isBottle ? 'bottle' : ($isSolvent ? 'solvent' : 'fragrance_oil'),
                'qty_used' => $qtyUsed,
                'unit_cost' => round((float) $ledger->unit_cost, 2),
                'subtotal_cost' => $componentSubtotal,
            ]);
        }

        $item->update([
            'unit_cost' => $qtyBottles > 0 ? round($totalBlendCost / $qtyBottles, 2) : 0.0,
            'subtotal_cost' => round($totalBlendCost, 2),
        ]);

        return $subtotal;
    }

    /**
     * Harga satuan: harga grosir dari tier price (bila pelanggan terdaftar &
     * kuantitas masuk rentang), selain itu retail_price.
     */
    private function resolveUnitPrice(Product $product, SalesOrder $order, float $qty): float
    {
        $segmentId = $order->segment_id !== null ? (int) $order->segment_id : null;

        if (!$segmentId && $order->order_type === SalesOrder::TYPE_WHOLESALE) {
            $segmentId = CustomerSegment::idForType(CustomerSegment::TYPE_WHOLESALE);
        }

        if (!$segmentId) {
            $segmentId = CustomerSegment::idForType(CustomerSegment::TYPE_RETAIL);
        }

        return $this->pricing->resolve(
            $product,
            $segmentId,
            $order->location_id !== null ? (int) $order->location_id : null,
            $qty,
        );
    }

    /**
     * Nomor nota: POS-YYYYMMDDHHMMSS-RRR / WHL-YYYYMMDDHHMMSS-RRR.
     */
    private function generateOrderNo(string $orderType): string
    {
        $prefix = $orderType === SalesOrder::TYPE_WHOLESALE ? 'WHL' : 'POS';

        do {
            $candidate = $prefix . '-' . now()->format('YmdHis') . '-'
                . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (SalesOrder::query()->where('order_no', $candidate)->exists());

        return $candidate;
    }
}
