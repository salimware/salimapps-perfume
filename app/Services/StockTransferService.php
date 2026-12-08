<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Location;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Transfer barang antar lokasi (gudang -> outlet / retur outlet -> gudang).
 *
 * Mutasi stok selalu melalui InventoryService dan dicatat append-only pada kartu stok.
 */
class StockTransferService
{
    public function __construct(
        private readonly InventoryService $inventory,
        private readonly LocationContext $locations,
    ) {
    }

    /**
     * @param  array{
     *   from_location_id?:int|null,
     *   to_location_id:int,
     *   internal_sale_id?:int|null,
     *   request_date?:string|null,
     *   notes?:string|null,
     *   items:list<array{product_id:int, quantity:float, unit_price?:float|null, unit_cost?:float|null, unit_id?:int|null}>
     * }  $payload
     */
    public function create(array $payload, ?int $userId = null): StockTransfer
    {
        return DB::transaction(function () use ($payload, $userId): StockTransfer {
            $fromId = $this->locations->locationId(
                isset($payload['from_location_id']) ? (int) $payload['from_location_id'] : null
            );
            $toId = $this->locations->assertOutletAccess((int) ($payload['to_location_id'] ?? 0));

            if ($fromId === $toId) {
                throw new RuntimeException('Lokasi asal dan tujuan transfer tidak boleh sama.');
            }

            $items = array_values((array) ($payload['items'] ?? []));
            if ($items === []) {
                throw new RuntimeException('Transfer harus memiliki minimal satu item produk.');
            }

            $transfer = StockTransfer::create([
                'transfer_no' => $this->generateTransferNo(),
                'internal_sale_id' => $payload['internal_sale_id'] ?? null,
                'from_location_id' => $fromId,
                'to_location_id' => $toId,
                'request_date' => $payload['request_date'] ?? now()->toDateString(),
                'status' => StockTransfer::STATUS_DRAFT,
                'notes' => $payload['notes'] ?? null,
                'requested_by' => $userId ?? auth()->id(),
            ]);

            $totalValue = 0.0;

            foreach ($items as $idx => $line) {
                $product = Product::query()->with(['baseUnit'])->find((int) ($line['product_id'] ?? 0));
                if (!$product) {
                    throw new RuntimeException('Item transfer baris ke-' . ($idx + 1) . ' tidak memiliki produk valid.');
                }

                $qty = round((float) ($line['quantity'] ?? 0), 4);
                if ($qty <= 0) {
                    throw new RuntimeException('Kuantitas item transfer harus lebih besar dari nol.');
                }

                $unitCost = isset($line['unit_cost'])
                    ? (float) $line['unit_cost']
                    : $this->averageCost($product, $fromId);
                $unitPrice = isset($line['unit_price']) ? (float) $line['unit_price'] : $unitCost;
                $subtotal = round($qty * $unitPrice, 2);
                $totalValue += $subtotal;

                StockTransferItem::create([
                    'stock_transfer_id' => (int) $transfer->id,
                    'product_id' => (int) $product->id,
                    'unit_id' => $line['unit_id'] ?? $product->base_unit_id,
                    'qty_requested' => $qty,
                    'qty_approved' => $qty,
                    'qty_shipped' => 0,
                    'qty_received' => 0,
                    'unit_price' => round($unitPrice, 4),
                    'unit_cost' => round($unitCost, 4),
                    'subtotal' => $subtotal,
                    'notes' => $line['notes'] ?? null,
                ]);
            }

            $transfer->total_value = round($totalValue, 2);
            $transfer->save();

            return $transfer->refresh()->load('items');
        });
    }

    public function approve(StockTransfer $transfer, ?int $userId = null): StockTransfer
    {
        return DB::transaction(function () use ($transfer, $userId): StockTransfer {
            $transfer = StockTransfer::query()->lockForUpdate()->findOrFail($transfer->id);

            if (!in_array($transfer->status, [StockTransfer::STATUS_DRAFT, StockTransfer::STATUS_SUBMITTED], true)) {
                throw new RuntimeException("Transfer {$transfer->transfer_no} tidak dapat disetujui pada status {$transfer->status}.");
            }

            $transfer->status = StockTransfer::STATUS_APPROVED;
            $transfer->approved_date = now()->toDateString();
            $transfer->approved_by = $userId ?? auth()->id();

            foreach ($transfer->items as $item) {
                if ((float) $item->qty_approved <= 0) {
                    $item->qty_approved = $item->qty_requested;
                    $item->save();
                }
            }

            $transfer->save();

            return $transfer->refresh()->load('items');
        });
    }

    public function ship(StockTransfer $transfer, ?int $userId = null): StockTransfer
    {
        return DB::transaction(function () use ($transfer, $userId): StockTransfer {
            $transfer = StockTransfer::query()->with('items')->lockForUpdate()->findOrFail($transfer->id);

            if (!in_array($transfer->status, [StockTransfer::STATUS_DRAFT, StockTransfer::STATUS_SUBMITTED, StockTransfer::STATUS_APPROVED], true)) {
                throw new RuntimeException("Transfer {$transfer->transfer_no} tidak dapat dikirim pada status {$transfer->status}.");
            }

            if ((int) $transfer->from_location_id === (int) $transfer->to_location_id) {
                throw new RuntimeException('Lokasi asal dan tujuan transfer tidak boleh sama.');
            }

            $requirements = $transfer->items
                ->map(fn (StockTransferItem $item): array => [
                    'product_id' => (int) $item->product_id,
                    'qty' => (float) $item->qty_approved,
                ])
                ->all();

            $shortages = $this->inventory->checkAvailability($requirements, (int) $transfer->from_location_id);
            if ($shortages !== []) {
                $labels = array_map(
                    fn (array $s): string => "produk #{$s['product_id']} (butuh {$s['required']}, tersedia {$s['available']})",
                    $shortages
                );
                throw new RuntimeException('Stok lokasi asal tidak mencukupi: ' . implode('; ', $labels) . '.');
            }

            foreach ($transfer->items as $item) {
                $qty = (float) $item->qty_approved;
                if ($qty <= 0) {
                    continue;
                }

                $this->inventory->stockOut(
                    productId: (int) $item->product_id,
                    qty: $qty,
                    referenceType: InventoryService::REF_STOCK_TRANSFER_OUT,
                    referenceId: (int) $transfer->id,
                    note: "Transfer keluar {$transfer->transfer_no}",
                    unitCost: (float) $item->unit_cost,
                    createdBy: $userId,
                    locationId: (int) $transfer->from_location_id,
                );

                $item->qty_shipped = $qty;
                $item->save();
            }

            $transfer->status = StockTransfer::STATUS_IN_TRANSIT;
            $transfer->shipped_date = now()->toDateString();
            $transfer->save();

            return $transfer->refresh()->load('items');
        });
    }

    /**
     * @param  array<int|string, float>  $receivedQty  Opsional qty aktual per item id.
     */
    public function receive(StockTransfer $transfer, ?int $userId = null, array $receivedQty = []): StockTransfer
    {
        return DB::transaction(function () use ($transfer, $userId, $receivedQty): StockTransfer {
            $transfer = StockTransfer::query()->with('items')->lockForUpdate()->findOrFail($transfer->id);

            if ($transfer->status !== StockTransfer::STATUS_IN_TRANSIT) {
                throw new RuntimeException("Transfer {$transfer->transfer_no} belum dalam perjalanan dan tidak dapat diterima.");
            }

            foreach ($transfer->items as $item) {
                $qty = array_key_exists((int) $item->id, $receivedQty)
                    ? round((float) $receivedQty[(int) $item->id], 4)
                    : (float) $item->qty_shipped;

                if ($qty <= 0) {
                    continue;
                }

                if ($qty > (float) $item->qty_shipped) {
                    throw new RuntimeException('Qty diterima tidak boleh melebihi qty yang dikirim.');
                }

                $this->inventory->stockIn(
                    productId: (int) $item->product_id,
                    qty: $qty,
                    referenceType: InventoryService::REF_STOCK_TRANSFER_IN,
                    referenceId: (int) $transfer->id,
                    note: "Transfer masuk {$transfer->transfer_no}",
                    unitCost: (float) $item->unit_cost,
                    createdBy: $userId,
                    locationId: (int) $transfer->to_location_id,
                );

                $item->qty_received = $qty;
                $item->save();
            }

            $transfer->status = StockTransfer::STATUS_RECEIVED;
            $transfer->received_date = now()->toDateString();
            $transfer->received_by = $userId ?? auth()->id();
            $transfer->save();

            return $transfer->refresh()->load('items');
        });
    }

    public function cancel(StockTransfer $transfer, ?int $userId = null): StockTransfer
    {
        return DB::transaction(function () use ($transfer): StockTransfer {
            $transfer = StockTransfer::query()->lockForUpdate()->findOrFail($transfer->id);

            if ($transfer->status === StockTransfer::STATUS_RECEIVED) {
                throw new RuntimeException('Transfer yang sudah diterima tidak dapat dibatalkan.');
            }

            if ($transfer->status === StockTransfer::STATUS_IN_TRANSIT) {
                $this->inventory->reverseReference(
                    InventoryService::REF_STOCK_TRANSFER_OUT,
                    (int) $transfer->id,
                    "Pembatalan transfer {$transfer->transfer_no}",
                );
            }

            $transfer->status = StockTransfer::STATUS_CANCELLED;
            $transfer->save();

            return $transfer->refresh()->load('items');
        });
    }

    /**
     * Buat + setujui + kirim + terima dalam satu transaksi atomik.
     */
    public function createAndComplete(array $payload, ?int $userId = null): StockTransfer
    {
        return DB::transaction(function () use ($payload, $userId): StockTransfer {
            $transfer = $this->create($payload, $userId);
            $this->approve($transfer, $userId);
            $this->ship($transfer, $userId);

            return $this->receive($transfer, $userId);
        });
    }

    private function averageCost(Product $product, int $locationId): float
    {
        $avg = ProductStock::query()
            ->where('product_id', (int) $product->id)
            ->where('location_id', $locationId)
            ->value('avg_cost');

        if ($avg !== null && (float) $avg > 0) {
            return (float) $avg;
        }

        return (float) ($product->cost_price ?? 0);
    }

    private function generateTransferNo(): string
    {
        do {
            $candidate = 'TRF-' . now()->format('Ymd') . '-'
                . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
        } while (StockTransfer::query()->where('transfer_no', $candidate)->exists());

        return $candidate;
    }
}
