<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Grup pengguna operasional outlet dengan hak akses terbatas.
 *
 * - Kepala Outlet: POS, stok outlet, permintaan/transfer barang, laporan outlet.
 * - Kasir Outlet: hanya POS (retail).
 *
 * Grup dibuat idempoten berdasarkan nama sehingga aman dijalankan berulang.
 */
class MultiEntityRoleSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $groups = [
            'Kepala Outlet' => [
                'menu-dashboard',
                'menu-pos',
                'menu-inventory',
                'menu-stock-ledger',
                'menu-stock-adjustment',
                'menu-multi-entity',
                'menu-stock-transfers',
                'menu-reports',
                'menu-report-profit-loss',
                'menu-report-best-sellers',
                'menu-report-stock-audit',
            ],
            'Kasir Outlet' => [
                'menu-dashboard',
                'menu-pos',
            ],
        ];

        foreach ($groups as $name => $permissions) {
            $existing = DB::table('user_groups')->where('user_group_name', $name)->first();

            if ($existing) {
                DB::table('user_groups')->where('user_group_id', $existing->user_group_id)->update([
                    'permissions' => json_encode(array_values(array_unique($permissions))),
                    'updated_at' => $now,
                ]);

                continue;
            }

            DB::table('user_groups')->insert([
                'user_group_name' => $name,
                'permissions' => json_encode(array_values(array_unique($permissions))),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
