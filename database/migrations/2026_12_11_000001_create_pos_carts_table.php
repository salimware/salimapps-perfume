<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('pos_carts')) {
            Schema::create('pos_carts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('location_id')->default(0);
                $table->unsignedBigInteger('customer_id')->nullable();
                $table->decimal('discount_amount', 15, 2)->default(0.00);
                $table->text('notes')->nullable();
                $table->json('items');
                $table->json('held_items')->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'location_id']);
                $table->index('updated_at');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_carts');
    }
};
