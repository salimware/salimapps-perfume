<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Modifikasi tabel customers untuk mendukung plafon kredit & termin pembayaran
        Schema::table('customers', function (Blueprint $table) {
            if (!Schema::hasColumn('customers', 'customer_type')) {
                $table->string('customer_type', 20)->default('retail')->after('customer_name'); // retail, reseller, distributor
            }
            if (!Schema::hasColumn('customers', 'credit_limit')) {
                $table->decimal('credit_limit', 15, 2)->default(0.00)->after('customer_type');
            }
            if (!Schema::hasColumn('customers', 'payment_terms_days')) {
                $table->unsignedInteger('payment_terms_days')->default(0)->after('credit_limit'); // 0 = COD/Tunai, 7, 14, 30 hari
            }
        });

        // 2. Modifikasi tabel sales_orders untuk field grosir, tempo, & pengiriman
        Schema::table('sales_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('sales_orders', 'due_date')) {
                $table->date('due_date')->nullable()->after('order_date');
            }
            if (!Schema::hasColumn('sales_orders', 'shipping_address')) {
                $table->text('shipping_address')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('sales_orders', 'shipping_cost')) {
                $table->decimal('shipping_cost', 15, 2)->default(0.00)->after('tax_amount');
            }
            if (!Schema::hasColumn('sales_orders', 'expedition')) {
                $table->string('expedition', 100)->nullable()->after('shipping_address');
            }
            if (!Schema::hasColumn('sales_orders', 'tracking_no')) {
                $table->string('tracking_no', 100)->nullable()->after('expedition');
            }
            if (!Schema::hasColumn('sales_orders', 'reference_no')) {
                $table->string('reference_no', 100)->nullable()->after('order_no'); // PO number from client
            }
        });

        // 3. Tabel Surat Jalan (Delivery Orders / DO)
        if (!Schema::hasTable('delivery_orders')) {
            Schema::create('delivery_orders', function (Blueprint $table) {
                $table->id();
                $table->string('do_no', 40)->unique();
                $table->unsignedBigInteger('sales_order_id');
                $table->date('delivery_date');
                $table->string('driver_name', 100)->nullable();
                $table->string('vehicle_plate', 30)->nullable();
                $table->string('expedition', 100)->nullable();
                $table->string('tracking_no', 100)->nullable();
                $table->string('recipient_name', 100)->nullable();
                $table->string('status', 20)->default('shipped'); // draft, shipped, delivered, cancelled
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->index('sales_order_id');
                $table->index('delivery_date');
                $table->index('status');
                $table->index('created_by');
            });
        }

        // 4. Tabel Item Surat Jalan (Delivery Order Items)
        if (!Schema::hasTable('delivery_order_items')) {
            Schema::create('delivery_order_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('delivery_order_id');
                $table->unsignedBigInteger('sales_order_item_id');
                $table->unsignedBigInteger('product_id')->nullable();
                $table->string('product_name', 200);
                $table->decimal('quantity', 12, 2)->default(0.00);
                $table->string('unit_symbol', 20)->nullable();
                $table->string('notes', 255)->nullable();
                $table->timestamps();

                $table->index('delivery_order_id');
                $table->index('sales_order_item_id');
                $table->index('product_id');
            });
        }

        // 5. Tabel Pembayaran Piutang & Cicilan (Receivable Payments)
        if (!Schema::hasTable('receivable_payments')) {
            Schema::create('receivable_payments', function (Blueprint $table) {
                $table->id();
                $table->string('payment_no', 40)->unique();
                $table->unsignedBigInteger('sales_order_id');
                $table->unsignedBigInteger('customer_id');
                $table->date('payment_date');
                $table->decimal('amount', 15, 2)->default(0.00);
                $table->string('payment_method', 20)->default('transfer'); // cash, transfer, giro, qris, other
                $table->string('reference_no', 100)->nullable(); // Nomor slip / bukti transfer / cek
                $table->string('destination_account', 100)->nullable(); // Rekening penerima (BCA, Mandiri, Kas Toko)
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->index('sales_order_id');
                $table->index('customer_id');
                $table->index('payment_date');
                $table->index('payment_method');
                $table->index('created_by');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('receivable_payments');
        Schema::dropIfExists('delivery_order_items');
        Schema::dropIfExists('delivery_orders');

        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dropColumn(['due_date', 'shipping_address', 'shipping_cost', 'expedition', 'tracking_no', 'reference_no']);
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['customer_type', 'credit_limit', 'payment_terms_days']);
        });
    }
};
