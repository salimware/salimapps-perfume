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
        $superAdmin = DB::table('user_groups')->where('user_group_id', 1)->first();

        if ($superAdmin) {
            $permissions = json_decode($superAdmin->permissions, true) ?: [];

            if (!in_array('menu-login-history', $permissions)) {
                $permissions[] = 'menu-login-history';
                DB::table('user_groups')
                    ->where('user_group_id', 1)
                    ->update(['permissions' => json_encode(array_values($permissions))]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $superAdmin = DB::table('user_groups')->where('user_group_id', 1)->first();

        if ($superAdmin) {
            $permissions = json_decode($superAdmin->permissions, true) ?: [];

            $permissions = array_filter($permissions, fn($p) => $p !== 'menu-login-history');

            DB::table('user_groups')
                ->where('user_group_id', 1)
                ->update(['permissions' => json_encode(array_values($permissions))]);
        }
    }
};

