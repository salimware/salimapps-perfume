<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('cost_components')) {
            Schema::create('cost_components', function (Blueprint $table) {
                $table->id();
                $table->string('code', 30)->unique();
                $table->string('name', 100);
                $table->string('type', 30)->default('material'); // material, packaging, labor, overhead
                $table->unsignedBigInteger('unit_id')->nullable();
                $table->decimal('default_cost', 15, 2)->default(0.00);
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index('type');
                $table->index('unit_id');
                $table->index('is_active');
            });
        }

        if (!Schema::hasTable('product_cost_components')) {
            Schema::create('product_cost_components', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id');
                $table->unsignedBigInteger('cost_component_id');
                $table->decimal('quantity', 12, 4)->default(1.0000);
                $table->decimal('unit_cost', 15, 2)->default(0.00);
                $table->decimal('subtotal', 15, 2)->default(0.00);
                $table->string('notes', 255)->nullable();
                $table->timestamps();

                $table->index('product_id');
                $table->index('cost_component_id');
                $table->unique(['product_id', 'cost_component_id'], 'product_cost_component_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_cost_components');
        Schema::dropIfExists('cost_components');
    }
};
