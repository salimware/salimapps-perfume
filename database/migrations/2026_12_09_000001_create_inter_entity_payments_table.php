<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Pembayaran / kliring piutang antar-entitas (gudang -> outlet) untuk
        // penjualan internal dengan settlement_status = unpaid.
        if (!Schema::hasTable('inter_entity_payments')) {
            Schema::create('inter_entity_payments', function (Blueprint $table): void {
                $table->id();
                $table->string('payment_no', 50)->unique();
                $table->unsignedBigInteger('sales_order_id');
                $table->unsignedBigInteger('receiver_location_id'); // gudang (kreditur)
                $table->unsignedBigInteger('payer_location_id');    // outlet (debitur)
                $table->date('payment_date');
                $table->decimal('amount', 15, 2)->default(0.00);
                $table->string('payment_method', 20)->default('clearing'); // clearing, transfer, cash, giro, qris, other
                $table->string('reference_no', 100)->nullable();
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->index('sales_order_id');
                $table->index('receiver_location_id');
                $table->index('payer_location_id');
                $table->index('payment_date');
                $table->index('created_by');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('inter_entity_payments');
    }
};
