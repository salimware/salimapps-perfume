<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Berikan akses menu pusat Approval Dokumen kepada grup yang sebelumnya
 * memegang menu approval penyesuaian stok. Menu lama tetap dipertahankan
 * agar tautan lama masih dapat dibuka, tetapi entri sidebar kini memakai
 * `menu-document-approval`.
 */
return new class extends Migration
{
    private const SOURCE_MENUS = [
        'menu-stock-adjustment-approval',
        'menu-stock-adjustment-approval-warehouse',
        'menu-stock-adjustment-approval-store',
    ];

    public function up(): void
    {
        $this->apply(function (int $groupId, array $permissions): array {
            $allowed = $groupId === 1
                || count(array_intersect(self::SOURCE_MENUS, $permissions)) > 0;

            if ($allowed && !in_array('menu-document-approval', $permissions, true)) {
                $permissions[] = 'menu-document-approval';
            }

            return array_values(array_unique($permissions));
        });
    }

    public function down(): void
    {
        $this->apply(function (int $groupId, array $permissions): array {
            return array_values(array_filter(
                $permissions,
                fn ($permission) => $permission !== 'menu-document-approval'
            ));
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
