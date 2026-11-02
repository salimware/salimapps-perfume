<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('sections')) {
            Schema::create('sections', function (Blueprint $table) {
                $table->increments('section_id');
                $table->string('section_name', 90)->nullable();
                $table->string('section_type', 30)->default('html');
                $table->longText('content')->nullable();
                $table->dateTime('date_added')->nullable();
                $table->integer('sort_order')->default(0);
                $table->integer('user_id')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
