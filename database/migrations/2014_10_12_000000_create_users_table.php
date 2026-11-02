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
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->bigIncrements('user_id');
                $table->string('user_name', 191);
                $table->string('full_name', 191)->nullable();
                $table->string('email', 191)->nullable()->unique();
                $table->string('phone', 191)->nullable()->unique();
                $table->string('password', 191);
                $table->integer('user_group_id')->default(1);
                $table->string('role', 50)->default('admin');
                $table->text('image')->nullable();
                $table->integer('status')->default(1);
                $table->rememberToken();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
