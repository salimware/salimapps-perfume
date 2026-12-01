<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Tabel Master Pemasok / Supplier
        if (!Schema::hasTable('suppliers')) {
            Schema::create('suppliers', function (Blueprint $table) {
                $table->id();
                $table->string('supplier_code', 30)->unique();
                $table->string('name', 150);
                $table->string('category', 50)->default('importer'); // importer, distributor, manufacturer, other
                $table->string('contact_person', 100)->nullable();
                $table->string('phone', 50)->nullable();
                $table->string('email', 100)->nullable();
                $table->text('address')->nullable();
                $table->unsignedInteger('payment_terms_days')->default(0); // 0 = Tunai / COD, 14, 30, 60 hari
                $table->string('bank_name', 50)->nullable();
                $table->string('bank_account_no', 50)->nullable();
                $table->string('bank_account_holder', 100)->nullable();
                $table->decimal('current_debt', 15, 2)->default(0.00);
                $table->text('notes')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['name', 'category']);
            });
        }

        // 2. Tabel Pesanan Pembelian (Purchase Orders / PO)
        if (!Schema::hasTable('purchase_orders')) {
            Schema::create('purchase_orders', function (Blueprint $table) {
                $table->id();
                $table->string('po_no', 40)->unique();
                $table->unsignedBigInteger('supplier_id');
                $table->date('po_date');
                $table->date('expected_delivery_date')->nullable();
                $table->string('status', 20)->default('submitted'); // draft, submitted, partial_received, received, cancelled
                $table->decimal('subtotal', 15, 2)->default(0.00);
                $table->decimal('discount_amount', 15, 2)->default(0.00);
                $table->decimal('tax_amount', 15, 2)->default(0.00);
                $table->decimal('shipping_cost', 15, 2)->default(0.00);
                $table->decimal('grand_total', 15, 2)->default(0.00);
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamps();

                $table->index('supplier_id');
                $table->index('po_date');
                $table->index('status');
            });
        }

        // 3. Tabel Rincian Item PO (Purchase Order Items)
        if (!Schema::hasTable('purchase_order_items')) {
            Schema::create('purchase_order_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('purchase_order_id');
                $table->unsignedBigInteger('product_id');
                $table->unsignedBigInteger('unit_id');
                $table->decimal('multiplier', 12, 4)->default(1.0000);
                $table->decimal('quantity', 12, 4);
                $table->decimal('base_quantity', 14, 4);
                $table->decimal('unit_cost', 15, 2);
                $table->decimal('base_unit_cost', 15, 4);
                $table->decimal('subtotal', 15, 2);
                $table->decimal('received_quantity', 12, 4)->default(0.0000);
                $table->string('notes', 255)->nullable();
                $table->timestamps();

                $table->index('purchase_order_id');
                $table->index('product_id');
            });
        }

        // 4. Tabel Bukti Penerimaan Barang (Goods Receipt Notes / GRN)
        if (!Schema::hasTable('goods_receipts')) {
            Schema::create('goods_receipts', function (Blueprint $table) {
                $table->id();
                $table->string('grn_no', 40)->unique();
                $table->unsignedBigInteger('purchase_order_id')->nullable();
                $table->unsignedBigInteger('supplier_id');
                $table->date('receipt_date');
                $table->string('supplier_delivery_note', 100)->nullable(); // No. Surat Jalan Supplier
                $table->string('supplier_invoice_no', 100)->nullable(); // No. Faktur Tagihan Supplier
                $table->decimal('invoice_amount', 15, 2)->default(0.00);
                $table->decimal('paid_amount', 15, 2)->default(0.00);
                $table->string('payment_status', 20)->default('unpaid'); // unpaid, partial, paid
                $table->date('due_date')->nullable();
                $table->string('status', 20)->default('received'); // received, cancelled
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('received_by')->nullable();
                $table->timestamps();

                $table->index('purchase_order_id');
                $table->index('supplier_id');
                $table->index('receipt_date');
                $table->index('due_date');
                $table->index('payment_status');
            });
        }

        // 5. Tabel Rincian Item GRN (Goods Receipt Items)
        if (!Schema::hasTable('goods_receipt_items')) {
            Schema::create('goods_receipt_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('goods_receipt_id');
                $table->unsignedBigInteger('purchase_order_item_id')->nullable();
                $table->unsignedBigInteger('product_id');
                $table->unsignedBigInteger('unit_id');
                $table->decimal('multiplier', 12, 4)->default(1.0000);
                $table->decimal('quantity', 12, 4);
                $table->decimal('base_quantity', 14, 4);
                $table->decimal('unit_cost', 15, 2);
                $table->decimal('base_unit_cost', 15, 4);
                $table->decimal('subtotal', 15, 2);
                $table->string('condition', 30)->default('good'); // good, damaged, seal_broken
                $table->string('batch_no', 100)->nullable();
                $table->string('notes', 255)->nullable();
                $table->timestamps();

                $table->index('goods_receipt_id');
                $table->index('product_id');
            });
        }

        // 6. Tabel Pembayaran Hutang Dagang (Payable Payments)
        if (!Schema::hasTable('payable_payments')) {
            Schema::create('payable_payments', function (Blueprint $table) {
                $table->id();
                $table->string('payment_no', 40)->unique();
                $table->unsignedBigInteger('goods_receipt_id');
                $table->unsignedBigInteger('supplier_id');
                $table->date('payment_date');
                $table->decimal('amount', 15, 2);
                $table->string('payment_method', 30); // transfer, cash, giro, other
                $table->string('source_account', 100)->nullable();
                $table->string('reference_no', 100)->nullable();
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->index('goods_receipt_id');
                $table->index('supplier_id');
                $table->index('payment_date');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payable_payments');
        Schema::dropIfExists('goods_receipt_items');
        Schema::dropIfExists('goods_receipts');
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('suppliers');
    }
};
