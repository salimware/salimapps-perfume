<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CustomerSegment;
use App\Models\Location;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\StockTransfer;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Penjualan internal gudang -> outlet beserta faktur penjualan & faktur pajak internal.
 *
 * Stok tidak dipotong dua kali: dokumen penjualan internal membuat stock transfer,
 * dan transfer itulah yang memindahkan stok gudang ke outlet secara atomik.
 */
class InternalSaleService
{
    public function __construct(
        private readonly PricingService $pricing,
        private readonly StockTransferService $transfers,
        private readonly LocationContext $locations,
        private readonly InventoryService $inventory,
    ) {
    }

    /**
     * @param  array{
     *   buyer_location_id:int,
     *   location_id?:int|null,
     *   items:list<array{product_id:int, quantity:float, unit_price?:float|null, discount_amount?:float|null}>,
     *   discount_amount?:float|null,
     *   shipping_cost?:float|null,
     *   tax_rate?:float|null,
     *   tax_mode?:string|null,
     *   settlement_status?:string|null,
     *   notes?:string|null,
     *   fulfill?:bool|null
     * }  $payload
     */
    public function create(array $payload, ?int $userId = null): SalesOrder
    {
        return DB::transaction(function () use ($payload, $userId): SalesOrder {
            $warehouseId = $this->locations->assertWarehouseAccess(
                isset($payload['location_id']) ? (int) $payload['location_id'] : null
            );
            $outletId = $this->locations->assertOutletAccess((int) ($payload['buyer_location_id'] ?? 0));

            $warehouse = Location::query()->findOrFail($warehouseId);
            $outlet = Location::query()->findOrFail($outletId);

            $segmentId = CustomerSegment::idForType(CustomerSegment::TYPE_INTERNAL_OUTLET);
            if (!$segmentId) {
                throw new RuntimeException('Segmen pelanggan internal belum tersedia. Jalankan seeder master segmen.');
            }

            $items = array_values((array) ($payload['items'] ?? []));
            if ($items === []) {
                throw new RuntimeException('Penjualan internal harus memiliki minimal satu item.');
            }

            $subtotal = 0.0;
            $lines = [];

            foreach ($items as $idx => $line) {
                $product = Product::query()
                    ->with(['baseUnit', 'costComponentLines'])
                    ->lockForUpdate()
                    ->find((int) ($line['product_id'] ?? 0));

                if (!$product) {
                    throw new RuntimeException('Item penjualan internal baris ke-' . ($idx + 1) . ' tidak memiliki produk valid.');
                }

                $qty = round((float) ($line['quantity'] ?? 0), 4);
                if ($qty <= 0) {
                    throw new RuntimeException('Kuantitas item penjualan internal harus lebih besar dari nol.');
                }

                $resolved = $this->pricing->resolveWithSource($product, $segmentId, $outletId, $qty);
                $unitPrice = isset($line['unit_price']) && is_numeric($line['unit_price'])
                    ? max(0.0, (float) $line['unit_price'])
                    : (float) $resolved['price'];
                $lineDiscount = max(0.0, (float) ($line['discount_amount'] ?? 0));
                $lineSubtotal = max(0.0, round(($qty * $unitPrice) - $lineDiscount, 2));

                $subtotal += $lineSubtotal;

                $lines[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'discount_amount' => $lineDiscount,
                    'subtotal' => $lineSubtotal,
                    'price_list_id' => $resolved['price_list_id'],
                ];
            }

            $orderDiscount = max(0.0, (float) ($payload['discount_amount'] ?? 0));
            $shippingCost = max(0.0, (float) ($payload['shipping_cost'] ?? 0));
            $taxRate = max(0.0, (float) ($payload['tax_rate'] ?? ($warehouse->default_tax_rate ?? 0)));
            $taxMode = (string) ($payload['tax_mode'] ?? ($taxRate > 0 ? SalesOrder::TAX_MODE_TAX : SalesOrder::TAX_MODE_NON_TAX));
            $taxable = max(0.0, round($subtotal - $orderDiscount, 2));
            $taxAmount = round($taxable * ($taxRate / 100), 2);
            $grandTotal = round($taxable + $taxAmount + $shippingCost, 2);

            $settlement = (string) ($payload['settlement_status'] ?? SalesOrder::SETTLEMENT_PAID);
            if (!in_array($settlement, [SalesOrder::SETTLEMENT_PAID, SalesOrder::SETTLEMENT_UNPAID], true)) {
                throw new RuntimeException('Status settlement penjualan internal tidak valid.');
            }

            $paymentStatus = $settlement === SalesOrder::SETTLEMENT_PAID
                ? SalesOrder::PAYMENT_PAID
                : SalesOrder::PAYMENT_UNPAID;

            $priceListId = null;
            foreach ($lines as $line) {
                if (!empty($line['price_list_id'])) {
                    $priceListId = (int) $line['price_list_id'];
                    break;
                }
            }

            $order = SalesOrder::create([
                'order_no' => $this->generateOrderNo(),
                'order_type' => SalesOrder::TYPE_INTERNAL_SALE,
                'customer_id' => null,
                'segment_id' => (int) $segmentId,
                'price_list_id' => $priceListId,
                'customer_name' => $outlet->name,
                'location_id' => $warehouseId,
                'buyer_location_id' => $outletId,
                'user_id' => $userId ?? auth()->id(),
                'order_date' => $payload['order_date'] ?? now()->toDateString(),
                'subtotal' => round($subtotal, 2),
                'discount_amount' => round($orderDiscount, 2),
                'tax_amount' => $taxAmount,
                'tax_mode' => $taxMode,
                'tax_rate' => round($taxRate, 2),
                'tax_invoice_no' => $this->generateTaxInvoiceNo(),
                'shipping_cost' => round($shippingCost, 2),
                'grand_total' => $grandTotal,
                'paid_amount' => $settlement === SalesOrder::SETTLEMENT_PAID ? $grandTotal : 0.0,
                'change_amount' => 0.0,
                'payment_status' => $paymentStatus,
                'settlement_status' => $settlement,
                'status' => SalesOrder::STATUS_COMPLETED,
                'notes' => $payload['notes'] ?? null,
            ]);

            foreach ($lines as $line) {
                /** @var Product $product */
                $product = $line['product'];
                $unitCost = $product->full_cost;

                SalesOrderItem::create([
                    'sales_order_id' => (int) $order->id,
                    'product_id' => (int) $product->id,
                    'item_type' => SalesOrderItem::TYPE_DIRECT,
                    'product_code' => $product->product_code,
                    'product_name' => $product->name,
                    'unit_symbol' => $product->baseUnit?->symbol ?? 'pcs',
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'unit_cost' => round($unitCost, 2),
                    'discount_amount' => $line['discount_amount'],
                    'subtotal' => $line['subtotal'],
                    'subtotal_cost' => round($line['quantity'] * $unitCost, 2),
                ]);
            }

            $fulfill = $payload['fulfill'] ?? true;

            $transferPayload = [
                'from_location_id' => $warehouseId,
                'to_location_id' => $outletId,
                'internal_sale_id' => (int) $order->id,
                'notes' => 'Pemenuhan penjualan internal ' . $order->order_no,
                'items' => array_map(
                    fn (array $line): array => [
                        'product_id' => (int) $line['product']->id,
                        'quantity' => (float) $line['quantity'],
                        'unit_price' => (float) $line['unit_price'],
                        'unit_cost' => (float) $line['product']->full_cost,
                    ],
                    $lines
                ),
            ];

            if ($fulfill) {
                $this->transfers->createAndComplete($transferPayload, $userId);
            } else {
                $this->transfers->create($transferPayload, $userId);
            }

            return $order->refresh()->load(['items', 'stockTransfer.items']);
        });
    }

    public function void(SalesOrder $order, string $reason, ?int $userId = null): SalesOrder
    {
        return DB::transaction(function () use ($order, $reason, $userId): SalesOrder {
            $order = SalesOrder::query()->with(['items', 'stockTransfer.items'])->lockForUpdate()->findOrFail($order->id);

            if ($order->order_type !== SalesOrder::TYPE_INTERNAL_SALE) {
                throw new RuntimeException('Hanya dokumen penjualan internal yang dapat dibatalkan melalui layanan ini.');
            }

            if ($order->status === SalesOrder::STATUS_VOID) {
                throw new RuntimeException("Penjualan internal {$order->order_no} sudah dibatalkan.");
            }

            // Faktur yang sudah menerima kliring/pelunasan tidak boleh dibatalkan:
            // pembatalan akan meninggalkan pembayaran yatim dan menghapus piutang
            // yang sebenarnya masih harus diselesaikan.
            $paidAmount = (float) $order->paid_amount;
            $hasPayments = $paidAmount > 0.0
                || $order->interEntityPayments()->exists();

            if ($hasPayments) {
                throw new RuntimeException(
                    "Penjualan internal {$order->order_no} sudah menerima pembayaran/kliring "
                    . "(Rp " . number_format($paidAmount, 0, ',', '.') . "). "
                    . 'Batalkan pembayaran terlebih dahulu atau gunakan retur, bukan pembatalan dokumen.'
                );
            }

            foreach ($order->stockTransfer as $transfer) {
                if ($transfer->status === StockTransfer::STATUS_RECEIVED) {
                    $this->inventory->reverseReference(
                        InventoryService::REF_STOCK_TRANSFER_IN,
                        (int) $transfer->id,
                        "Pembatalan penjualan internal {$order->order_no}",
                    );
                    $this->inventory->reverseReference(
                        InventoryService::REF_STOCK_TRANSFER_OUT,
                        (int) $transfer->id,
                        "Pembatalan penjualan internal {$order->order_no}",
                    );
                } elseif ($transfer->status === StockTransfer::STATUS_IN_TRANSIT) {
                    $this->inventory->reverseReference(
                        InventoryService::REF_STOCK_TRANSFER_OUT,
                        (int) $transfer->id,
                        "Pembatalan penjualan internal {$order->order_no}",
                    );
                }

                $transfer->status = StockTransfer::STATUS_CANCELLED;
                $transfer->save();
            }

            $order->status = SalesOrder::STATUS_VOID;
            $order->voided_by = $userId ?? auth()->id();
            $order->voided_at = now();
            $order->void_reason = $reason;
            $order->settlement_status = SalesOrder::SETTLEMENT_UNPAID;
            $order->save();

            return $order->refresh();
        });
    }

    private function generateOrderNo(): string
    {
        do {
            $candidate = 'INT-' . now()->format('YmdHis') . '-'
                . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (SalesOrder::query()->where('order_no', $candidate)->exists());

        return $candidate;
    }

    private function generateTaxInvoiceNo(): string
    {
        do {
            $candidate = 'FPI-' . now()->format('Ymd') . '-'
                . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
        } while (SalesOrder::query()->where('tax_invoice_no', $candidate)->exists());

        return $candidate;
    }
}
