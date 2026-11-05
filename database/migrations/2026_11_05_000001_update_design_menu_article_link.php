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
        $row = DB::table('configs')->where('key', 'design_menu')->first();
        if ($row && !empty($row->value)) {
            $menus = json_decode($row->value, true);
            if (is_array($menus)) {
                $changed = false;
                foreach ($menus as &$menu) {
                    if (isset($menu['text']) && in_array(strtolower(trim($menu['text'])), ['artikel', 'posts', 'blog'])) {
                        if (empty($menu['href']) || $menu['href'] === '#') {
                            $menu['href'] = '/posts';
                            $changed = true;
                        }
                    }
                }
                if ($changed) {
                    DB::table('configs')->where('key', 'design_menu')->update([
                        'value' => json_encode($menus)
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No rollback required to preserve user state
    }
};

