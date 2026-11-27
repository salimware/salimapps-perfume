<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('product_code', 50)->unique();
                $table->string('name', 200);
                $table->string('slug', 220)->unique();
                $table->string('type', 30)->default('fragrance_oil'); // fragrance_oil, solvent, bottle, accessory, finished_perfume
                $table->unsignedBigInteger('brand_id')->nullable();
                $table->unsignedBigInteger('inspiration_brand_id')->nullable();
                $table->unsignedBigInteger('fragrance_profile_id')->nullable();
                $table->string('gender', 20)->default('unisex'); // unisex, male, female, not_applicable
                $table->string('top_notes', 255)->nullable();
                $table->string('middle_notes', 255)->nullable();
                $table->string('base_notes', 255)->nullable();
                $table->unsignedBigInteger('base_unit_id')->nullable();
                $table->decimal('cost_price', 15, 2)->default(0.00);
                $table->decimal('retail_price', 15, 2)->default(0.00);
                $table->decimal('stock_quantity', 12, 2)->default(0.00);
                $table->decimal('min_stock_alert', 12, 2)->default(10.00);
                $table->string('image', 255)->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index('type');
                $table->index('brand_id');
                $table->index('inspiration_brand_id');
                $table->index('fragrance_profile_id');
                $table->index('gender');
                $table->index('is_active');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
