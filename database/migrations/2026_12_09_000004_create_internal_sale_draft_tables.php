<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Draft / keranjang temporer penjualan internal (per user).
 *
 * Meniru pola tabel basket pada project acuan: satu baris header draft per user
 * (user_id unique) beserta item-itemnya. Draft otomatis dipulihkan saat halaman
 * entry dimuat ulang dan dihapus setelah penjualan berhasil diterbitkan.
 */
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('internal_sale_drafts')) {
            Schema::create('internal_sale_drafts', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('buyer_location_id')->nullable();
                $table->string('settlement_status', 20)->default('paid');
                $table->decimal('discount_amount', 15, 2)->default(0.00);
                $table->decimal('tax_rate', 5, 2)->default(0.00);
                $table->decimal('shipping_cost', 15, 2)->default(0.00);
                $table->text('notes')->nullable();
                $table->boolean('fulfill')->default(true);
                $table->timestamps();

                $table->unique('user_id');
                $table->index('buyer_location_id');
            });
        }

        if (!Schema::hasTable('internal_sale_draft_items')) {
            Schema::create('internal_sale_draft_items', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('draft_id');
                $table->unsignedBigInteger('product_id');
                $table->decimal('quantity', 14, 4)->default(0.0000);
                $table->decimal('unit_price', 15, 4)->default(0.0000);
                $table->timestamps();

                $table->index('draft_id');
                $table->index('product_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('internal_sale_draft_items');
        Schema::dropIfExists('internal_sale_drafts');
    }
};
