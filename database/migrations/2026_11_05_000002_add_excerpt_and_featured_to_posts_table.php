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
        if (Schema::hasTable('posts')) {
            Schema::table('posts', function (Blueprint $table) {
                if (!Schema::hasColumn('posts', 'excerpt')) {
                    $table->text('excerpt')->nullable()->after('content');
                }
                if (!Schema::hasColumn('posts', 'is_featured')) {
                    $table->tinyInteger('is_featured')->default(0)->after('status');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('posts')) {
            Schema::table('posts', function (Blueprint $table) {
                if (Schema::hasColumn('posts', 'is_featured')) {
                    $table->dropColumn('is_featured');
                }
                if (Schema::hasColumn('posts', 'excerpt')) {
                    $table->dropColumn('excerpt');
                }
            });
        }
    }
};

