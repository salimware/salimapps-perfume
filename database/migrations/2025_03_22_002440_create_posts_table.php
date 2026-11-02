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
        if (!Schema::hasTable('posts')) {
            Schema::create('posts', function (Blueprint $table) {
                $table->increments('post_id');
                $table->text('title')->nullable();
                $table->text('slug')->nullable();
                $table->longText('content')->nullable();
                $table->text('image')->nullable();
                $table->integer('user_id')->nullable();
                $table->integer('views')->default(0);
                $table->integer('status')->default(2);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
