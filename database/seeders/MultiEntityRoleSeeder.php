<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Grup pengguna operasional gudang & outlet dengan hak akses terbatas.
 *
 * - Manajer Gudang Pusat: pengadaan, master multi-entitas, penjualan internal, transfer.
 * - Kepala Outlet: POS, stok outlet, permintaan/transfer barang, laporan outlet, dan
 *   pembacaan faktur penjualan internal miliknya (read-only).
 * - Kasir Outlet: hanya POS (retail).
 *
 * Grup dibuat idempoten berdasarkan nama sehingga aman dijalankan berulang.
 *
 * Catatan keamanan (P5): master lokasi/segmen/price list dan penjualan internal
 * TIDAK lagi dapat diakses lewat `menu-multi-entity`. Setiap modul memakai
 * permission-nya sendiri agar id menu induk tidak menjadi jalan masuk universal.
 * Outlet memakai `menu-internal-sale-invoices` (baca saja) dan tidak memiliki
 * `menu-internal-sales` (terbit/pelunasan/batal).
 */
class MultiEntityRoleSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $groups = [
            'Manajer Gudang Pusat' => [
                'menu-dashboard',
                'menu-inventory',
                'menu-stock-ledger',
                'menu-warehouse',
                'menu-stock-adjustment-warehouse',
                'menu-stock-adjustment-approval',
                'menu-document-approval',
                'menu-purchasing',
                'menu-multi-entity',
                'menu-locations',
                'menu-customer-segments',
                'menu-price-lists',
                'menu-internal-sales',
                'menu-stock-transfers',
                'menu-wholesale',
                'menu-reports',
                'menu-report-profit-loss',
                'menu-report-best-sellers',
                'menu-report-cash-flow',
                'menu-report-stock-audit',
            ],
            'Kepala Outlet' => [
                'menu-dashboard',
                'menu-pos',
                'menu-inventory',
                'menu-stock-ledger',
                'menu-stock-adjustment-store',
                'menu-stock-adjustment-approval',
                'menu-document-approval',
                'menu-stock-transfers',
                // Baca faktur penjualan internal milik outlet sendiri (read-only).
                'menu-internal-sale-invoices',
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
