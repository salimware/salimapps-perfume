<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('pos_shifts')) {
            Schema::create('pos_shifts', function (Blueprint $table) {
                $table->id();
                $table->string('shift_no', 40)->unique();
                $table->unsignedBigInteger('user_id');
                $table->decimal('opening_cash', 15, 2)->default(0.00);
                $table->decimal('closing_cash', 15, 2)->default(0.00);
                $table->decimal('closing_cash_actual', 15, 2)->nullable();
                $table->decimal('cash_difference', 15, 2)->default(0.00);
                $table->decimal('total_sales', 15, 2)->default(0.00);
                $table->unsignedInteger('total_transactions')->default(0);
                $table->string('status', 20)->default('open'); // open, closed
                $table->timestamp('opened_at')->nullable();
                $table->timestamp('closed_at')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index('user_id');
                $table->index('status');
                $table->index('opened_at');
            });
        }

        if (!Schema::hasTable('sales_orders')) {
            Schema::create('sales_orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_no', 40)->unique();
                $table->string('order_type', 20)->default('retail_pos'); // retail_pos, wholesale_b2b
                $table->unsignedBigInteger('customer_id')->nullable();
                $table->string('customer_name', 120)->nullable();
                $table->unsignedBigInteger('shift_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->date('order_date');
                $table->decimal('subtotal', 15, 2)->default(0.00);
                $table->decimal('discount_amount', 15, 2)->default(0.00);
                $table->decimal('tax_amount', 15, 2)->default(0.00);
                $table->decimal('grand_total', 15, 2)->default(0.00);
                $table->decimal('paid_amount', 15, 2)->default(0.00);
                $table->decimal('change_amount', 15, 2)->default(0.00);
                $table->string('payment_status', 20)->default('paid'); // paid, partial, unpaid
                $table->string('status', 20)->default('completed'); // completed, void
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('voided_by')->nullable();
                $table->timestamp('voided_at')->nullable();
                $table->string('void_reason', 255)->nullable();
                $table->timestamps();

                $table->index('order_type');
                $table->index('customer_id');
                $table->index('shift_id');
                $table->index('order_date');
                $table->index('payment_status');
                $table->index('status');
            });
        }

        if (!Schema::hasTable('sales_order_items')) {
            Schema::create('sales_order_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sales_order_id');
                $table->unsignedBigInteger('product_id')->nullable();
                $table->string('item_type', 20)->default('direct_product'); // direct_product, custom_blend
                $table->string('product_code', 50)->nullable();
                $table->string('product_name', 200);
                $table->string('unit_symbol', 20)->nullable();
                $table->decimal('quantity', 12, 2)->default(0.00);
                $table->decimal('unit_price', 15, 2)->default(0.00);
                $table->decimal('discount_amount', 15, 2)->default(0.00);
                $table->decimal('subtotal', 15, 2)->default(0.00);
                $table->string('bottle_label', 100)->nullable();
                $table->timestamps();

                $table->index('sales_order_id');
                $table->index('product_id');
                $table->index('item_type');
            });
        }

        if (!Schema::hasTable('sales_item_components')) {
            Schema::create('sales_item_components', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sales_order_item_id');
                $table->unsignedBigInteger('component_product_id');
                $table->string('component_type', 20); // fragrance_oil, solvent, bottle
                $table->decimal('qty_used', 12, 4)->default(0.0000);
                $table->decimal('unit_cost', 15, 2)->default(0.00);
                $table->decimal('subtotal_cost', 15, 2)->default(0.00);
                $table->timestamps();

                $table->index('sales_order_item_id');
                $table->index('component_product_id');
            });
        }

        if (!Schema::hasTable('pos_payments')) {
            Schema::create('pos_payments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sales_order_id');
                $table->string('method', 20); // cash, qris, transfer, card, credit
                $table->decimal('amount', 15, 2)->default(0.00);
                $table->string('reference_no', 100)->nullable();
                $table->timestamps();

                $table->index('sales_order_id');
                $table->index('method');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_payments');
        Schema::dropIfExists('sales_item_components');
        Schema::dropIfExists('sales_order_items');
        Schema::dropIfExists('sales_orders');
        Schema::dropIfExists('pos_shifts');
    }
};
