<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('products', 'item_class')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('item_class', 20)->nullable()->after('type');
                $table->index('item_class');
            });
        }

        // Backfill klasifikasi item dari jenis produk yang sudah ada.
        DB::table('products')
            ->whereIn('type', ['fragrance_oil', 'solvent', 'bottle', 'accessory'])
            ->update(['item_class' => 'raw_material']);

        DB::table('products')
            ->where('type', 'finished_perfume')
            ->update(['item_class' => 'finished_good']);

        DB::table('products')
            ->whereNull('item_class')
            ->update(['item_class' => 'raw_material']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'item_class')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropIndex(['item_class']);
                $table->dropColumn('item_class');
            });
        }
    }
};
