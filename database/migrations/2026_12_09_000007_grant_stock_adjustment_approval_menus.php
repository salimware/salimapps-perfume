<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Beri hak akses menu approval penyesuaian stok kepada grup yang sudah
 * memiliki menu entry-nya:
 * - Pemilik `menu-stock-adjustment-warehouse` mendapat approval gudang.
 * - Pemilik `menu-stock-adjustment-store` mendapat approval toko.
 * - Admin (group 1) mendapat keduanya.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->apply(function (int $groupId, array $permissions): array {
            $isAdmin = $groupId === 1;
            $pairs = [
                'menu-stock-adjustment-warehouse' => 'menu-stock-adjustment-approval-warehouse',
                'menu-stock-adjustment-store' => 'menu-stock-adjustment-approval-store',
            ];

            foreach ($pairs as $entryMenu => $approvalMenu) {
                if ($isAdmin || in_array($entryMenu, $permissions, true)) {
                    if (!in_array($approvalMenu, $permissions, true)) {
                        $permissions[] = $approvalMenu;
                    }
                }
            }

            return array_values(array_unique($permissions));
        });
    }

    public function down(): void
    {
        $this->apply(fn (int $groupId, array $permissions): array => array_values(array_filter(
            $permissions,
            fn ($permission) => !in_array($permission, [
                'menu-stock-adjustment-approval-warehouse',
                'menu-stock-adjustment-approval-store',
            ], true)
        )));
    }

    /**
     * @param  callable(int, list<string>): list<string>  $mutator
     */
    private function apply(callable $mutator): void
    {
        DB::table('user_groups')->orderBy('user_group_id')->each(function ($group) use ($mutator): void {
            $permissions = json_decode((string) $group->permissions, true);

            if (!is_array($permissions)) {
                return;
            }

            $updated = $mutator((int) $group->user_group_id, $permissions);

            if ($updated === $permissions) {
                return;
            }

            DB::table('user_groups')
                ->where('user_group_id', $group->user_group_id)
                ->update([
                    'permissions' => json_encode($updated),
                    'updated_at' => now(),
                ]);
        });
    }
};
