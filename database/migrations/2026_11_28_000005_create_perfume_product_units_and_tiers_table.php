<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('product_units')) {
            Schema::create('product_units', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id');
                $table->unsignedBigInteger('unit_id');
                $table->decimal('multiplier', 12, 2)->default(1.00); // Rasio ke base_unit
                $table->string('barcode', 50)->nullable();
                $table->decimal('cost_price', 15, 2)->nullable();
                $table->decimal('retail_price', 15, 2)->nullable();
                $table->timestamps();

                $table->index('product_id');
                $table->index('unit_id');
                $table->index('barcode');
            });
        }

        if (!Schema::hasTable('product_tier_prices')) {
            Schema::create('product_tier_prices', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id');
                $table->unsignedBigInteger('unit_id')->nullable();
                $table->string('customer_type', 30)->default('all'); // all, retail, reseller, distributor
                $table->decimal('min_quantity', 10, 2)->default(1.00);
                $table->decimal('max_quantity', 10, 2)->nullable();
                $table->decimal('price', 15, 2);
                $table->timestamps();

                $table->index('product_id');
                $table->index('unit_id');
                $table->index('customer_type');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_tier_prices');
        Schema::dropIfExists('product_units');
    }
};
