<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Simpan snapshot kode & nama produk pada item penyesuaian stok.
 *
 * Dokumen penyesuaian adalah riwayat transaksi. Bila produk aslinya kelak
 * dihapus/di-rename, nama pada dokumen lama tetap harus tampil. Tanpa snapshot,
 * relasi product menjadi null dan modal detail menampilkan "-".
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('stock_adjustment_items')) {
            return;
        }

        if (!Schema::hasColumn('stock_adjustment_items', 'product_code')) {
            Schema::table('stock_adjustment_items', function (Blueprint $table): void {
                $table->string('product_code', 50)->nullable()->after('product_id');
            });
        }

        if (!Schema::hasColumn('stock_adjustment_items', 'product_name')) {
            Schema::table('stock_adjustment_items', function (Blueprint $table): void {
                $table->string('product_name', 200)->nullable()->after('product_code');
            });
        }

        // Backfill snapshot untuk item yang produknya masih ada.
        if (Schema::hasTable('products')) {
            DB::table('stock_adjustment_items')
                ->whereNull('product_name')
                ->orderBy('id')
                ->chunkById(500, function ($items): void {
                    $productIds = collect($items)->pluck('product_id')->filter()->unique()->all();

                    if ($productIds === []) {
                        return;
                    }

                    $products = DB::table('products')
                        ->whereIn('id', $productIds)
                        ->get(['id', 'product_code', 'name'])
                        ->keyBy('id');

                    foreach ($items as $item) {
                        $product = $products->get($item->product_id);

                        if (!$product) {
                            continue;
                        }

                        DB::table('stock_adjustment_items')
                            ->where('id', $item->id)
                            ->update([
                                'product_code' => $product->product_code,
                                'product_name' => $product->name,
                            ]);
                    }
                });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('stock_adjustment_items')) {
            return;
        }

        foreach (['product_name', 'product_code'] as $column) {
            if (Schema::hasColumn('stock_adjustment_items', $column)) {
                Schema::table('stock_adjustment_items', function (Blueprint $table) use ($column): void {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
