<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('products', 'capacity_ml')) {
            return;
        }

        // Backfill kapasitas botol yang belum diisi dari nama produk
        // (misal "Botol Spray Square Kaca 30ml Clear" => 30).
        $bottles = DB::table('products')
            ->where('type', 'bottle')
            ->where(function ($q) {
                $q->whereNull('capacity_ml')->orWhere('capacity_ml', '<=', 0);
            })
            ->get(['id', 'name']);

        foreach ($bottles as $bottle) {
            if (!preg_match('/(\d+(?:[.,]\d+)?)\s*ml/i', (string) $bottle->name, $m)) {
                continue;
            }

            $capacity = (float) str_replace(',', '.', $m[1]);
            if ($capacity <= 0) {
                continue;
            }

            DB::table('products')->where('id', $bottle->id)->update(['capacity_ml' => $capacity]);
        }
    }

    public function down(): void
    {
        // Tidak ada rollback data — kolom dihapus oleh migrasi sebelumnya.
    }
};
