<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'capacity_ml')) {
            Schema::table('products', function (Blueprint $table) {
                $table->decimal('capacity_ml', 12, 2)->default(0.00)->after('min_stock_alert');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'capacity_ml')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('capacity_ml');
            });
        }
    }
};
