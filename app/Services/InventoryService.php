<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\StockLedger;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InventoryService
{
    public const REF_POS_SALE = 'pos_sale';
    public const REF_WHOLESALE_INVOICE = 'wholesale_invoice';
    public const REF_PURCHASE_RECEIVE = 'purchase_receive';
    public const REF_ADJUSTMENT = 'adjustment';
    public const REF_LOSS = 'loss';
    public const REF_OPNAME = 'opname';
    public const REF_REVERSAL = 'reversal';

    public const DIRECTION_IN = 'in';
    public const DIRECTION_OUT = 'out';

    public const TYPE_ADJUSTMENT = 'adjustment';
    public const TYPE_EVAPORATION = 'evaporation';
    public const TYPE_SPILLAGE = 'spillage';
    public const TYPE_TESTER = 'tester';
    public const TYPE_DAMAGE = 'damage';
    public const TYPE_CORRECTION = 'correction';
    public const TYPE_OPNAME = 'opname';

    public const ADJUSTMENT_TYPES = [
        self::TYPE_ADJUSTMENT,
        self::TYPE_EVAPORATION,
        self::TYPE_SPILLAGE,
        self::TYPE_TESTER,
        self::TYPE_DAMAGE,
        self::TYPE_CORRECTION,
        self::TYPE_OPNAME,
    ];

    /**
     * Stok masuk (in) untuk satu produk dan catat kartu stok.
     *
     * Catatan: method ini tidak membuka transaksi sendiri. Bila dipanggil sebagai bagian
     * dari alur multi-komponen, bungkus dengan DB::transaction() atau gunakan bulkMutate().
     */
    public function stockIn(
        int $productId,
        float $qty,
        string $referenceType,
        ?int $referenceId = null,
        ?string $note = null,
        ?float $unitCost = null,
        ?int $createdBy = null,
    ): StockLedger {
        return $this->applyMutation(
            productId: $productId,
            qty: $qty,
            direction: self::DIRECTION_IN,
            referenceType: $referenceType,
            referenceId: $referenceId,
            note: $note,
            unitCost: $unitCost,
            createdBy: $createdBy,
        );
    }

    /**
     * Stok keluar (out) untuk satu produk dan catat kartu stok.
     *
     * @throws RuntimeException bila stok tidak mencukupi
     */
    public function stockOut(
        int $productId,
        float $qty,
        string $referenceType,
        ?int $referenceId = null,
        ?string $note = null,
        ?float $unitCost = null,
        ?int $createdBy = null,
    ): StockLedger {
        return $this->applyMutation(
            productId: $productId,
            qty: $qty,
            direction: self::DIRECTION_OUT,
            referenceType: $referenceType,
            referenceId: $referenceId,
            note: $note,
            unitCost: $unitCost,
            createdBy: $createdBy,
        );
    }

    /**
     * Inti logika mutasi stok.
     *
     * Mengunci baris produk (lockForUpdate) agar aman dari race condition
     * saat dua kasir menjual produk yang sama bersamaan.
     */
    public function applyMutation(
        int $productId,
        float $qty,
        string $direction,
        string $referenceType,
        ?int $referenceId = null,
        ?string $note = null,
        ?float $unitCost = null,
        ?int $createdBy = null,
    ): StockLedger {
        if ($qty <= 0) {
            throw new RuntimeException('Jumlah mutasi stok harus lebih besar dari nol.');
        }

        if (!in_array($direction, [self::DIRECTION_IN, self::DIRECTION_OUT], true)) {
            throw new RuntimeException("Arah mutasi stok tidak valid: {$direction}");
        }

        $product = Product::query()->lockForUpdate()->find($productId);

        if (!$product) {
            throw new RuntimeException("Produk dengan ID {$productId} tidak ditemukan.");
        }

        $currentStock = (float) $product->stock_quantity;

        if ($direction === self::DIRECTION_OUT && $currentStock < $qty) {
            throw new RuntimeException(
                "Stok tidak mencukupi untuk produk {$product->product_code} - {$product->name}. "
                . "Stok tersedia: {$currentStock}, dibutuhkan: {$qty}."
            );
        }

        $newBalance = $direction === self::DIRECTION_IN
            ? $currentStock + $qty
            : $currentStock - $qty;

        $product->stock_quantity = round($newBalance, 4);
        $product->save();

        return StockLedger::create([
            'product_id' => $productId,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'qty_in' => $direction === self::DIRECTION_IN ? round($qty, 4) : 0,
            'qty_out' => $direction === self::DIRECTION_OUT ? round($qty, 4) : 0,
            'balance_after' => round($newBalance, 4),
            'unit_cost' => $unitCost ?? (float) ($product->cost_price ?? 0),
            'notes' => $note,
            'created_by' => $createdBy ?? Auth::id(),
        ]);
    }

    /**
     * Mutasi beberapa produk dalam satu transaksi atomik.
     *
     * @param  list<array{product_id:int, qty:float, direction?:string, reference_type:string, reference_id?:int|null, note?:string|null, unit_cost?:float|null}>  $mutations
     * @return list<StockLedger>
     */
    public function bulkMutate(array $mutations, ?int $createdBy = null): array
    {
        return DB::transaction(function () use ($mutations, $createdBy): array {
            $ledgers = [];

            foreach ($mutations as $m) {
                $ledgers[] = $this->applyMutation(
                    productId: (int) $m['product_id'],
                    qty: (float) $m['qty'],
                    direction: (string) ($m['direction'] ?? self::DIRECTION_OUT),
                    referenceType: (string) $m['reference_type'],
                    referenceId: isset($m['reference_id']) ? (int) $m['reference_id'] : null,
                    note: $m['note'] ?? null,
                    unitCost: isset($m['unit_cost']) ? (float) $m['unit_cost'] : null,
                    createdBy: $createdBy,
                );
            }

            return $ledgers;
        });
    }

    /**
     * Konversi kuantitas dari satuan sekunder (mis. kaleng, lusin) ke satuan dasar produk.
     */
    public function convertToBaseUnit(Product $product, int $unitId, float $qty): float
    {
        if ((int) $product->base_unit_id === $unitId) {
            return $qty;
        }

        $productUnit = ProductUnit::query()
            ->where('product_id', $product->id)
            ->where('unit_id', $unitId)
            ->first();

        if (!$productUnit) {
            throw new RuntimeException(
                "Konversi satuan tidak tersedia untuk produk {$product->product_code} (unit_id: {$unitId})."
            );
        }

        $multiplier = (float) $productUnit->multiplier;

        if ($multiplier <= 0) {
            throw new RuntimeException("Multiplier konversi satuan tidak valid untuk produk {$product->product_code}.");
        }

        return round($qty * $multiplier, 4);
    }

    public function stockInByUnit(
        Product $product,
        int $unitId,
        float $qty,
        string $referenceType,
        ?int $referenceId = null,
        ?string $note = null,
        ?int $createdBy = null,
    ): StockLedger {
        $baseQty = $this->convertToBaseUnit($product, $unitId, $qty);

        return $this->stockIn(
            productId: (int) $product->id,
            qty: $baseQty,
            referenceType: $referenceType,
            referenceId: $referenceId,
            note: $note,
            unitCost: null,
            createdBy: $createdBy,
        );
    }

    public function stockOutByUnit(
        Product $product,
        int $unitId,
        float $qty,
        string $referenceType,
        ?int $referenceId = null,
        ?string $note = null,
        ?int $createdBy = null,
    ): StockLedger {
        $baseQty = $this->convertToBaseUnit($product, $unitId, $qty);

        return $this->stockOut(
            productId: (int) $product->id,
            qty: $baseQty,
            referenceType: $referenceType,
            referenceId: $referenceId,
            note: $note,
            unitCost: null,
            createdBy: $createdBy,
        );
    }

    public function hasStock(int $productId, float $qty): bool
    {
        $stock = (float) Product::query()->whereKey($productId)->value('stock_quantity');

        return $stock >= $qty;
    }

    /**
     * Periksa ketersediaan stok untuk beberapa kebutuhan sekaligus.
     *
     * @param  list<array{product_id:int, qty:float}>  $requirements
     * @return list<array{product_id:int, required:float, available:float, shortage:float}>
     */
    public function checkAvailability(array $requirements): array
    {
        $result = [];

        foreach ($requirements as $req) {
            $product = Product::query()->find((int) $req['product_id']);
            $required = round((float) $req['qty'], 4);
            $available = $product ? (float) $product->stock_quantity : 0.0;

            if (!$product || $available < $required) {
                $result[] = [
                    'product_id' => (int) $req['product_id'],
                    'required' => $required,
                    'available' => $available,
                    'shortage' => round($required - $available, 4),
                ];
            }
        }

        return $result;
    }

    public function getLowStockProducts(int $limit = 20): Collection
    {
        return Product::query()
            ->where('is_active', true)
            ->whereRaw('stock_quantity <= min_stock_alert')
            ->orderByRaw('(stock_quantity - min_stock_alert) asc')
            ->limit($limit)
            ->get();
    }

    public function getLowStockCount(): int
    {
        return (int) Product::query()
            ->where('is_active', true)
            ->whereRaw('stock_quantity <= min_stock_alert')
            ->count();
    }

    public function getLedger(int $productId, int $limit = 50): Collection
    {
        return StockLedger::query()
            ->where('product_id', $productId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Terapkan satu baris penyesuaian stok ke sistem.
     *
     * Selisih positif => stok masuk, selisih negatif => stok keluar.
     * Untuk jenis "opname" & "correction" stok di-set langsung ke stok fisik,
     * sedangkan jenis loss (susut, tumpah, tester, damage) memotong selisih absolut.
     *
     * @param  array{product_id:int|string, physical_qty:float|string, unit_id?:int|string|null, unit_cost?:float|string|null}  $item
     * @return StockLedger|null Null bila tidak ada selisih.
     */
    public function adjustStock(
        int $adjustmentId,
        string $adjustmentType,
        array $item,
        ?int $createdBy = null,
    ): ?StockLedger {
        $product = Product::query()->lockForUpdate()->find((int) $item['product_id']);

        if (!$product) {
            throw new RuntimeException("Produk dengan ID {$item['product_id']} tidak ditemukan.");
        }

        $physicalQty = (float) $item['physical_qty'];

        if (!empty($item['unit_id']) && (int) $item['unit_id'] !== (int) $product->base_unit_id) {
            $physicalQty = $this->convertToBaseUnit($product, (int) $item['unit_id'], $physicalQty);
        }

        $currentStock = (float) $product->stock_quantity;
        $diff = round($physicalQty - $currentStock, 4);

        if ($diff === 0.0) {
            return null;
        }

        $unitCost = isset($item['unit_cost']) ? (float) $item['unit_cost'] : (float) $product->cost_price;

        if ($diff > 0) {
            return $this->applyMutation(
                productId: (int) $product->id,
                qty: $diff,
                direction: self::DIRECTION_IN,
                referenceType: self::REF_ADJUSTMENT,
                referenceId: $adjustmentId,
                note: "Penyesuaian stok ({$adjustmentType})",
                unitCost: $unitCost,
                createdBy: $createdBy,
            );
        }

        return $this->applyMutation(
            productId: (int) $product->id,
            qty: abs($diff),
            direction: self::DIRECTION_OUT,
            referenceType: self::REF_ADJUSTMENT,
            referenceId: $adjustmentId,
            note: "Penyesuaian stok ({$adjustmentType})",
            unitCost: $unitCost,
            createdBy: $createdBy,
        );
    }

    /**
     * Batalkan semua mutasi stok dari satu dokumen sumber (mis. void nota POS).
     *
     * Tidak menghapus baris ledger. Sebagai gantinya membuat baris balik (reversal)
     * untuk setiap mutasi asli, sehingga kartu stok tetap append-only dan jejak audit utuh.
     * Harus dipanggil di dalam DB::transaction() oleh pemanggil.
     *
     * @return list<StockLedger> Baris reversal yang terbentuk.
     */
    public function reverseReference(string $referenceType, int $referenceId, ?string $note = null): array
    {
        $originals = StockLedger::query()
            ->where('reference_type', $referenceType)
            ->where('reference_id', $referenceId)
            ->orderBy('id')
            ->get();

        $reversals = [];

        // Urutkan terbalik: komponen terakhir dikembalikan lebih dulu.
        foreach ($originals->reverse() as $ledger) {
            $isIn = (float) $ledger->qty_in > 0;

            $reversals[] = $this->applyMutation(
                productId: (int) $ledger->product_id,
                qty: (float) ($isIn ? $ledger->qty_in : $ledger->qty_out),
                direction: $isIn ? self::DIRECTION_OUT : self::DIRECTION_IN,
                referenceType: self::REF_REVERSAL,
                referenceId: $referenceId,
                note: $note ?? "Pembatalan {$referenceType} #{$referenceId}",
                unitCost: (float) $ledger->unit_cost,
            );
        }

        return $reversals;
    }
}
