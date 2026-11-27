<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('perfume_brands')) {
            Schema::create('perfume_brands', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('slug', 120)->unique();
                $table->string('type', 30)->default('manufacturer'); // manufacturer, inspiration, both
                $table->string('country', 50)->nullable();
                $table->text('description')->nullable();
                $table->string('logo', 255)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index('type');
                $table->index('is_active');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('perfume_brands');
    }
};
