<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * P5 — Pisahkan permission master multi-entitas dari `menu-multi-entity`.
 *
 * Sebelumnya route master lokasi/segmen/price list dan penjualan internal memakai
 * `permission:menu-xxx|menu-multi-entity`. Karena operator `|` bersifat OR dan
 * grup "Kepala Outlet" memiliki `menu-multi-entity`, staf outlet dapat menembus
 * master data lintas entitas. Route kini hanya memakai permission spesifik.
 *
 * Migrasi ini memberikan permission baru kepada grup yang memang bertugas di
 * gudang (ditandai dengan `menu-purchasing`), sehingga akses tidak hilang setelah
 * deploy. Grup outlet sengaja tidak diberi permission tersebut.
 */
return new class extends Migration
{
    private const WAREHOUSE_PERMISSIONS = [
        'menu-locations',
        'menu-customer-segments',
        'menu-price-lists',
        'menu-internal-sales',
    ];

    public function up(): void
    {
        $this->apply(function (array $permissions): array {
            foreach (self::WAREHOUSE_PERMISSIONS as $permission) {
                if (!in_array($permission, $permissions, true)) {
                    $permissions[] = $permission;
                }
            }

            return $permissions;
        });
    }

    public function down(): void
    {
        $this->apply(function (array $permissions): array {
            return array_values(array_filter(
                $permissions,
                fn ($permission) => !in_array($permission, self::WAREHOUSE_PERMISSIONS, true)
            ));
        });
    }

    /**
     * @param  callable(list<string>): list<string>  $mutator
     */
    private function apply(callable $mutator): void
    {
        DB::table('user_groups')->orderBy('user_group_id')->each(function ($group) use ($mutator): void {
            $permissions = json_decode((string) $group->permissions, true);

            if (!is_array($permissions)) {
                return;
            }

            // Hanya grup bergudang (memiliki menu-purchasing) yang berhak atas master.
            if (!in_array('menu-purchasing', $permissions, true)) {
                return;
            }

            $updated = array_values(array_unique($mutator($permissions)));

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
