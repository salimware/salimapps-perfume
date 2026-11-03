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
        if (Schema::hasTable('pages')) {
            Schema::table('pages', function (Blueprint $table) {
                if (!Schema::hasColumn('pages', 'meta_title')) {
                    $table->string('meta_title', 255)->nullable()->after('slug');
                }
                if (!Schema::hasColumn('pages', 'meta_description')) {
                    $table->text('meta_description')->nullable()->after('meta_title');
                }
                if (!Schema::hasColumn('pages', 'meta_keywords')) {
                    $table->text('meta_keywords')->nullable()->after('meta_description');
                }
                if (!Schema::hasColumn('pages', 'og_image')) {
                    $table->text('og_image')->nullable()->after('meta_keywords');
                }
            });
        }

        if (Schema::hasTable('posts')) {
            Schema::table('posts', function (Blueprint $table) {
                if (!Schema::hasColumn('posts', 'meta_title')) {
                    $table->string('meta_title', 255)->nullable()->after('slug');
                }
                if (!Schema::hasColumn('posts', 'meta_description')) {
                    $table->text('meta_description')->nullable()->after('meta_title');
                }
                if (!Schema::hasColumn('posts', 'meta_keywords')) {
                    $table->text('meta_keywords')->nullable()->after('meta_description');
                }
                if (!Schema::hasColumn('posts', 'og_image')) {
                    $table->text('og_image')->nullable()->after('meta_keywords');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('pages')) {
            Schema::table('pages', function (Blueprint $table) {
                $columns = ['meta_title', 'meta_description', 'meta_keywords', 'og_image'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('pages', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('posts')) {
            Schema::table('posts', function (Blueprint $table) {
                $columns = ['meta_title', 'meta_description', 'meta_keywords', 'og_image'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('posts', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};

