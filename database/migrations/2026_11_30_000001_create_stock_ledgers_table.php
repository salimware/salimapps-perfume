<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('stock_ledgers')) {
            Schema::create('stock_ledgers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id');
                $table->string('reference_type', 40);
                $table->unsignedBigInteger('reference_id')->nullable();
                $table->decimal('qty_in', 14, 4)->default(0.0000);
                $table->decimal('qty_out', 14, 4)->default(0.0000);
                $table->decimal('balance_after', 14, 4)->default(0.0000);
                $table->decimal('unit_cost', 15, 4)->default(0.0000);
                $table->string('notes', 255)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->index(['product_id', 'created_at']);
                $table->index(['reference_type', 'reference_id']);
                $table->index('created_at');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_ledgers');
    }
};
