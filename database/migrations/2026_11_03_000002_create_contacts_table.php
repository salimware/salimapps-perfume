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
        if (!Schema::hasTable('contacts')) {
            Schema::create('contacts', function (Blueprint $table) {
                $table->bigIncrements('contact_id');
                $table->string('name', 150);
                $table->string('email', 150);
                $table->string('phone', 50)->nullable();
                $table->string('subject', 255);
                $table->text('message');
                $table->tinyInteger('status')->default(0)->comment('0: unread, 1: read, 2: replied');
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};

