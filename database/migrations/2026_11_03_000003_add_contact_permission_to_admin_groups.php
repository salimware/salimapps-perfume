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
        $group = DB::table('user_groups')->where('user_group_id', 1)->first();
        if ($group) {
            $perms = json_decode($group->permissions, true) ?: [];
            if (!in_array('menu-contact', $perms)) {
                $perms[] = 'menu-contact';
                DB::table('user_groups')->where('user_group_id', 1)->update([
                    'permissions' => json_encode($perms)
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $group = DB::table('user_groups')->where('user_group_id', 1)->first();
        if ($group) {
            $perms = json_decode($group->permissions, true) ?: [];
            $perms = array_values(array_diff($perms, ['menu-contact']));
            DB::table('user_groups')->where('user_group_id', 1)->update([
                'permissions' => json_encode($perms)
            ]);
        }
    }
};

