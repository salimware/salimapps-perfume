<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('sales_order_items', 'unit_cost')) {
            Schema::table('sales_order_items', function (Blueprint $table) {
                $table->decimal('unit_cost', 15, 2)->nullable()->after('unit_price');
                $table->decimal('subtotal_cost', 15, 2)->nullable()->after('subtotal');
            });
        }

        // Backfill snapshot HPP untuk transaksi historis yang belum memiliki unit_cost / subtotal_cost.
        $items = DB::table('sales_order_items')
            ->whereNull('unit_cost')
            ->get(['id', 'sales_order_id', 'product_id', 'item_type', 'quantity']);

        foreach ($items as $item) {
            $qty = (float) $item->quantity;

            // 1. Jika custom blend (punya sales_item_components), ambil dari total komponen.
            $blendTotal = (float) DB::table('sales_item_components')
                ->where('sales_order_item_id', $item->id)
                ->sum('subtotal_cost');

            if ($item->item_type === 'custom_blend' || $blendTotal > 0) {
                $unitCost = $qty > 0 ? round($blendTotal / $qty, 2) : 0.0;
                DB::table('sales_order_items')
                    ->where('id', $item->id)
                    ->update([
                        'unit_cost' => $unitCost,
                        'subtotal_cost' => round($blendTotal, 2),
                    ]);
                continue;
            }

            // 2. Direct product: prioritaskan unit_cost historis dari kartu stok (stock_ledgers).
            $ledgerCost = DB::table('stock_ledgers')
                ->where('reference_id', $item->sales_order_id)
                ->where('product_id', $item->product_id)
                ->whereIn('reference_type', ['pos_sale', 'wholesale_invoice'])
                ->orderBy('id')
                ->value('unit_cost');

            if ($ledgerCost !== null) {
                $unitCost = round((float) $ledgerCost, 2);
            } else {
                $baseCost = (float) (DB::table('products')->where('id', $item->product_id)->value('cost_price') ?? 0);
                $compCost = (float) DB::table('product_cost_components')
                    ->where('product_id', $item->product_id)
                    ->sum('subtotal');
                $unitCost = round($baseCost + $compCost, 2);
            }

            DB::table('sales_order_items')
                ->where('id', $item->id)
                ->update([
                    'unit_cost' => $unitCost,
                    'subtotal_cost' => round($qty * $unitCost, 2),
                ]);
        }
    }

    public function down(): void
    {
        $cols = [];
        if (Schema::hasColumn('sales_order_items', 'unit_cost')) {
            $cols[] = 'unit_cost';
        }
        if (Schema::hasColumn('sales_order_items', 'subtotal_cost')) {
            $cols[] = 'subtotal_cost';
        }

        if (!empty($cols)) {
            Schema::table('sales_order_items', function (Blueprint $table) use ($cols) {
                $table->dropColumn($cols);
            });
        }
    }
};
