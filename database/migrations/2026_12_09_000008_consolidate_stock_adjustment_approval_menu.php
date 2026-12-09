<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Gabungkan dua menu approval penyesuaian stok (gudang & toko) menjadi satu
 * menu `menu-stock-adjustment-approval` di grup Manajemen. Pemisahan gudang
 * vs toko kini dilakukan lewat filter di dalam halaman, bukan menu terpisah.
 */
return new class extends Migration
{
    private const LEGACY_MENUS = [
        'menu-stock-adjustment-approval-warehouse',
        'menu-stock-adjustment-approval-store',
    ];

    public function up(): void
    {
        $this->apply(function (int $groupId, array $permissions): array {
            $isAdmin = $groupId === 1;
            $hadApproval = $isAdmin
                || count(array_intersect(self::LEGACY_MENUS, $permissions)) > 0
                || in_array('menu-stock-adjustment-warehouse', $permissions, true)
                || in_array('menu-stock-adjustment-store', $permissions, true);

            $permissions = array_values(array_filter(
                $permissions,
                fn ($permission) => !in_array($permission, self::LEGACY_MENUS, true)
            ));

            if ($hadApproval && !in_array('menu-stock-adjustment-approval', $permissions, true)) {
                $permissions[] = 'menu-stock-adjustment-approval';
            }

            return array_values(array_unique($permissions));
        });
    }

    public function down(): void
    {
        $this->apply(function (int $groupId, array $permissions): array {
            $permissions = array_values(array_filter(
                $permissions,
                fn ($permission) => $permission !== 'menu-stock-adjustment-approval'
            ));

            if ($groupId === 1 || in_array('menu-stock-adjustment-warehouse', $permissions, true)) {
                $permissions[] = 'menu-stock-adjustment-approval-warehouse';
            }

            if ($groupId === 1 || in_array('menu-stock-adjustment-store', $permissions, true)) {
                $permissions[] = 'menu-stock-adjustment-approval-store';
            }

            return array_values(array_unique($permissions));
        });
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
