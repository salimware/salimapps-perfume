<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Pisahkan menu Penyesuaian Stok menjadi dua dokumen terpisah:
 * - `menu-warehouse` + `menu-stock-adjustment-warehouse` untuk gudang.
 * - `menu-stock-adjustment-store` untuk toko/outlet.
 *
 * ID lama `menu-stock-adjustment` (satu menu generik di Katalog) dihapus.
 * Grup yang sebelumnya memiliki menu generik dipindahkan sesuai tipenya:
 * grup bergudang (punya `menu-purchasing`) mendapat menu gudang, grup lain
 * (mis. Kepala Outlet) mendapat menu toko. Admin (group id 1) mendapat keduanya.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->apply(function (int $groupId, array $permissions): array {
            $isAdmin = $groupId === 1;
            $hadLegacy = in_array('menu-stock-adjustment', $permissions, true);
            $isWarehouse = in_array('menu-purchasing', $permissions, true);

            $permissions = array_values(array_filter(
                $permissions,
                fn ($permission) => $permission !== 'menu-stock-adjustment'
            ));

            if ($isAdmin || ($hadLegacy && $isWarehouse)) {
                foreach (['menu-warehouse', 'menu-stock-adjustment-warehouse'] as $permission) {
                    if (!in_array($permission, $permissions, true)) {
                        $permissions[] = $permission;
                    }
                }
            }

            if ($isAdmin || ($hadLegacy && !$isWarehouse)) {
                if (!in_array('menu-stock-adjustment-store', $permissions, true)) {
                    $permissions[] = 'menu-stock-adjustment-store';
                }
            }

            return array_values(array_unique($permissions));
        });
    }

    public function down(): void
    {
        $this->apply(function (int $groupId, array $permissions): array {
            $hadSplit = in_array('menu-stock-adjustment-warehouse', $permissions, true)
                || in_array('menu-stock-adjustment-store', $permissions, true);

            $permissions = array_values(array_filter(
                $permissions,
                fn ($permission) => !in_array($permission, [
                    'menu-warehouse',
                    'menu-stock-adjustment-warehouse',
                    'menu-stock-adjustment-store',
                ], true)
            ));

            if ($hadSplit && !in_array('menu-stock-adjustment', $permissions, true)) {
                $permissions[] = 'menu-stock-adjustment';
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
