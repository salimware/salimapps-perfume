<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('stock_adjustments')) {
            Schema::create('stock_adjustments', function (Blueprint $table) {
                $table->id();
                $table->string('adjustment_no', 40)->unique();
                $table->string('type', 30)->default('opname');
                $table->date('adjustment_date');
                $table->text('notes')->nullable();
                $table->string('status', 20)->default('posted');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->index('type');
                $table->index('adjustment_date');
                $table->index('status');
            });
        }

        if (!Schema::hasTable('stock_adjustment_items')) {
            Schema::create('stock_adjustment_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('adjustment_id');
                $table->unsignedBigInteger('product_id');
                $table->decimal('system_qty', 14, 4)->default(0.0000);
                $table->decimal('physical_qty', 14, 4)->default(0.0000);
                $table->decimal('diff_qty', 14, 4)->default(0.0000);
                $table->decimal('unit_cost', 15, 4)->default(0.0000);
                $table->timestamps();

                $table->index('adjustment_id');
                $table->index('product_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_adjustment_items');
        Schema::dropIfExists('stock_adjustments');
    }
};
