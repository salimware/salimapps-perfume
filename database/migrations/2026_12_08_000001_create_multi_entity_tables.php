<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Master segmen pelanggan (internal/toko, grosir, reseller, distributor, retail)
        if (!Schema::hasTable('customer_segments')) {
            Schema::create('customer_segments', function (Blueprint $table): void {
                $table->id();
                $table->string('code', 40)->unique();
                $table->string('name', 100);
                $table->string('type', 30)->default('retail'); // internal_outlet, wholesale, reseller, distributor, retail
                $table->decimal('default_discount', 5, 2)->default(0.00);
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['type', 'is_active']);
            });
        }

        // 2. Master lokasi / entitas operasional (gudang pusat & outlet)
        if (!Schema::hasTable('locations')) {
            Schema::create('locations', function (Blueprint $table): void {
                $table->id();
                $table->string('code', 40)->unique();
                $table->string('name', 120);
                $table->string('type', 20)->default('outlet'); // warehouse, outlet
                $table->unsignedBigInteger('parent_location_id')->nullable();
                $table->unsignedBigInteger('segment_id')->nullable();
                $table->string('address', 255)->nullable();
                $table->string('phone', 50)->nullable();
                $table->string('city', 100)->nullable();
                $table->string('tax_mode', 20)->default('non_tax'); // non_tax, tax
                $table->decimal('default_tax_rate', 5, 2)->default(0.00);
                $table->string('receipt_footer', 255)->nullable();
                $table->boolean('is_active')->default(true);
                $table->date('opened_at')->nullable();
                $table->timestamps();

                $table->index(['type', 'is_active']);
                $table->index('parent_location_id');
                $table->index('segment_id');
            });
        }

        // 3. Price list per segmen (opsional per lokasi)
        if (!Schema::hasTable('price_lists')) {
            Schema::create('price_lists', function (Blueprint $table): void {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('name', 120);
                $table->unsignedBigInteger('segment_id');
                $table->unsignedBigInteger('location_id')->nullable();
                $table->date('valid_from')->nullable();
                $table->date('valid_to')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['segment_id', 'location_id', 'is_active'], 'price_lists_segment_location_active_idx');
                $table->index(['valid_from', 'valid_to']);
            });
        }

        if (!Schema::hasTable('price_list_items')) {
            Schema::create('price_list_items', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('price_list_id');
                $table->unsignedBigInteger('product_id');
                $table->decimal('min_qty', 14, 4)->default(1.0000);
                $table->decimal('unit_price', 15, 4)->default(0.0000);
                $table->decimal('discount_percent', 5, 2)->default(0.00);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique(['price_list_id', 'product_id', 'min_qty'], 'price_list_items_unique');
                $table->index('product_id');
            });
        }

        // 4. Saldo stok per lokasi
        if (!Schema::hasTable('product_stocks')) {
            Schema::create('product_stocks', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('product_id');
                $table->unsignedBigInteger('location_id');
                $table->decimal('quantity', 14, 4)->default(0.0000);
                $table->decimal('avg_cost', 15, 4)->default(0.0000);
                $table->decimal('min_stock_alert', 14, 4)->nullable();
                $table->timestamp('last_movement_at')->nullable();
                $table->timestamps();

                $table->unique(['product_id', 'location_id'], 'product_stocks_unique');
                $table->index('location_id');
            });
        }

        // 5. Transfer / pemenuhan penjualan internal
        if (!Schema::hasTable('stock_transfers')) {
            Schema::create('stock_transfers', function (Blueprint $table): void {
                $table->id();
                $table->string('transfer_no', 50)->unique();
                $table->unsignedBigInteger('internal_sale_id')->nullable();
                $table->unsignedBigInteger('from_location_id');
                $table->unsignedBigInteger('to_location_id');
                $table->date('request_date')->nullable();
                $table->date('approved_date')->nullable();
                $table->date('shipped_date')->nullable();
                $table->date('received_date')->nullable();
                $table->string('status', 20)->default('draft'); // draft, submitted, approved, in_transit, received, cancelled
                $table->decimal('total_value', 15, 2)->default(0.00);
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('requested_by')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->unsignedBigInteger('received_by')->nullable();
                $table->timestamps();

                $table->index('internal_sale_id');
                $table->index(['from_location_id', 'to_location_id']);
                $table->index('status');
                $table->index('request_date');
            });
        }

        if (!Schema::hasTable('stock_transfer_items')) {
            Schema::create('stock_transfer_items', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('stock_transfer_id');
                $table->unsignedBigInteger('product_id');
                $table->unsignedBigInteger('unit_id')->nullable();
                $table->decimal('qty_requested', 14, 4)->default(0.0000);
                $table->decimal('qty_approved', 14, 4)->default(0.0000);
                $table->decimal('qty_shipped', 14, 4)->default(0.0000);
                $table->decimal('qty_received', 14, 4)->default(0.0000);
                $table->decimal('unit_price', 15, 4)->default(0.0000);
                $table->decimal('unit_cost', 15, 4)->default(0.0000);
                $table->decimal('subtotal', 15, 2)->default(0.00);
                $table->string('notes', 255)->nullable();
                $table->timestamps();

                $table->index('stock_transfer_id');
                $table->index('product_id');
            });
        }

        // 6. Penambahan kolom lokasi & segmen pada tabel transaksi
        $this->addColumnIfMissing('stock_ledgers', 'location_id', function (Blueprint $table): void {
            $table->unsignedBigInteger('location_id')->nullable()->after('product_id');
            $table->index('location_id');
        });

        $this->addColumnIfMissing('pos_shifts', 'location_id', function (Blueprint $table): void {
            $table->unsignedBigInteger('location_id')->nullable()->after('user_id');
            $table->index('location_id');
        });

        $this->addColumnIfMissing('sales_orders', 'location_id', function (Blueprint $table): void {
            $table->unsignedBigInteger('location_id')->nullable()->after('shift_id');
            $table->index('location_id');
        });
        $this->addColumnIfMissing('sales_orders', 'buyer_location_id', function (Blueprint $table): void {
            $table->unsignedBigInteger('buyer_location_id')->nullable()->after('location_id');
            $table->index('buyer_location_id');
        });
        $this->addColumnIfMissing('sales_orders', 'segment_id', function (Blueprint $table): void {
            $table->unsignedBigInteger('segment_id')->nullable()->after('customer_id');
            $table->index('segment_id');
        });
        $this->addColumnIfMissing('sales_orders', 'price_list_id', function (Blueprint $table): void {
            $table->unsignedBigInteger('price_list_id')->nullable()->after('segment_id');
        });
        $this->addColumnIfMissing('sales_orders', 'tax_mode', function (Blueprint $table): void {
            $table->string('tax_mode', 20)->default('non_tax')->after('tax_amount');
        });
        $this->addColumnIfMissing('sales_orders', 'tax_rate', function (Blueprint $table): void {
            $table->decimal('tax_rate', 5, 2)->default(0.00)->after('tax_mode');
        });
        $this->addColumnIfMissing('sales_orders', 'tax_invoice_no', function (Blueprint $table): void {
            $table->string('tax_invoice_no', 60)->nullable()->after('tax_rate');
        });
        $this->addColumnIfMissing('sales_orders', 'settlement_status', function (Blueprint $table): void {
            $table->string('settlement_status', 20)->default('paid')->after('payment_status');
            $table->index('settlement_status');
        });

        $this->addColumnIfMissing('purchase_orders', 'location_id', function (Blueprint $table): void {
            $table->unsignedBigInteger('location_id')->nullable()->after('supplier_id');
            $table->index('location_id');
        });

        $this->addColumnIfMissing('goods_receipts', 'location_id', function (Blueprint $table): void {
            $table->unsignedBigInteger('location_id')->nullable()->after('supplier_id');
            $table->index('location_id');
        });

        $this->addColumnIfMissing('stock_adjustments', 'location_id', function (Blueprint $table): void {
            $table->unsignedBigInteger('location_id')->nullable()->after('adjustment_no');
            $table->index('location_id');
        });

        $this->addColumnIfMissing('delivery_orders', 'location_id', function (Blueprint $table): void {
            $table->unsignedBigInteger('location_id')->nullable()->after('sales_order_id');
            $table->index('location_id');
        });

        $this->addColumnIfMissing('users', 'location_id', function (Blueprint $table): void {
            $table->unsignedBigInteger('location_id')->nullable()->after('user_group_id');
            $table->index('location_id');
        });

        $this->addColumnIfMissing('customers', 'segment_id', function (Blueprint $table): void {
            $table->unsignedBigInteger('segment_id')->nullable()->after('customer_type');
            $table->index('segment_id');
        });
        $this->addColumnIfMissing('customers', 'location_id', function (Blueprint $table): void {
            $table->unsignedBigInteger('location_id')->nullable()->after('segment_id');
            $table->index('location_id');
        });

        // 7. Seed segmen default & gudang pusat
        $segments = [
            ['code' => 'INTERNAL', 'name' => 'Internal / Toko', 'type' => 'internal_outlet', 'default_discount' => 0, 'sort_order' => 1],
            ['code' => 'GROSIR', 'name' => 'Grosir', 'type' => 'wholesale', 'default_discount' => 5, 'sort_order' => 2],
            ['code' => 'RESELLER', 'name' => 'Reseller', 'type' => 'reseller', 'default_discount' => 3, 'sort_order' => 3],
            ['code' => 'DISTRIBUTOR', 'name' => 'Distributor', 'type' => 'distributor', 'default_discount' => 8, 'sort_order' => 4],
            ['code' => 'RETAIL', 'name' => 'Retail', 'type' => 'retail', 'default_discount' => 0, 'sort_order' => 5],
        ];

        foreach ($segments as $segment) {
            DB::table('customer_segments')->updateOrInsert(
                ['code' => $segment['code']],
                array_merge($segment, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()])
            );
        }

        $internalSegmentId = DB::table('customer_segments')->where('code', 'INTERNAL')->value('id');
        $defaultWarehouseId = DB::table('locations')->where('code', 'GDG-PST')->value('id');

        if (!$defaultWarehouseId) {
            $defaultWarehouseId = DB::table('locations')->insertGetId([
                'code' => 'GDG-PST',
                'name' => 'Gudang Pusat',
                'type' => 'warehouse',
                'segment_id' => $internalSegmentId,
                'tax_mode' => 'non_tax',
                'default_tax_rate' => 0,
                'is_active' => true,
                'opened_at' => now()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 8. Backfill seluruh stok eksisting ke gudang pusat
        DB::table('products')->orderBy('id')->get()->each(function ($product) use ($defaultWarehouseId): void {
            $exists = DB::table('product_stocks')
                ->where('product_id', $product->id)
                ->where('location_id', $defaultWarehouseId)
                ->exists();

            if (!$exists) {
                DB::table('product_stocks')->insert([
                    'product_id' => $product->id,
                    'location_id' => $defaultWarehouseId,
                    'quantity' => $product->stock_quantity ?? 0,
                    'avg_cost' => $product->cost_price ?? 0,
                    'min_stock_alert' => $product->min_stock_alert ?? null,
                    'last_movement_at' => $product->updated_at ?? now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        // 9. Backfill lokasi transaksi lama
        foreach (['stock_ledgers', 'sales_orders', 'pos_shifts', 'purchase_orders', 'goods_receipts', 'stock_adjustments', 'delivery_orders'] as $tableName) {
            DB::table($tableName)->whereNull('location_id')->update(['location_id' => $defaultWarehouseId]);
        }
    }

    public function down(): void
    {
        $this->dropColumnIfExists('customers', 'location_id');
        $this->dropColumnIfExists('customers', 'segment_id');
        $this->dropColumnIfExists('users', 'location_id');
        $this->dropColumnIfExists('delivery_orders', 'location_id');
        $this->dropColumnIfExists('stock_adjustments', 'location_id');
        $this->dropColumnIfExists('goods_receipts', 'location_id');
        $this->dropColumnIfExists('purchase_orders', 'location_id');
        $this->dropColumnIfExists('sales_orders', 'settlement_status');
        $this->dropColumnIfExists('sales_orders', 'tax_invoice_no');
        $this->dropColumnIfExists('sales_orders', 'tax_rate');
        $this->dropColumnIfExists('sales_orders', 'tax_mode');
        $this->dropColumnIfExists('sales_orders', 'price_list_id');
        $this->dropColumnIfExists('sales_orders', 'segment_id');
        $this->dropColumnIfExists('sales_orders', 'buyer_location_id');
        $this->dropColumnIfExists('sales_orders', 'location_id');
        $this->dropColumnIfExists('pos_shifts', 'location_id');
        $this->dropColumnIfExists('stock_ledgers', 'location_id');

        Schema::dropIfExists('stock_transfer_items');
        Schema::dropIfExists('stock_transfers');
        Schema::dropIfExists('product_stocks');
        Schema::dropIfExists('price_list_items');
        Schema::dropIfExists('price_lists');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('customer_segments');
    }

    private function addColumnIfMissing(string $tableName, string $column, callable $callback): void
    {
        if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, $column)) {
            Schema::table($tableName, $callback);
        }
    }

    private function dropColumnIfExists(string $tableName, string $column): void
    {
        if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, $column)) {
            Schema::table($tableName, function (Blueprint $table) use ($column): void {
                $table->dropColumn($column);
            });
        }
    }
};
