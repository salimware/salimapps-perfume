<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!DB::table('configs')->where('key', 'config_navbar_logo')->exists()) {
            DB::table('configs')->insert([
                'code'       => 'config',
                'key'        => 'config_navbar_logo',
                'value'      => '',
                'serialized' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('configs')->where('key', 'config_navbar_logo')->delete();
    }
};
