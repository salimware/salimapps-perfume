<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * P5 (lanjutan) — Pisahkan route penjualan internal: baca vs tulis.
 *
 * Route baca (`internal-sales`, `internal-sales.datatables`, `internal-sales.metrics`,
 * `internal-sales.invoice`) kini dapat diakses lewat `menu-internal-sale-invoices`
 * (read-only, khusus outlet). Route tulis (`add`, `prices`, `save`, `pay`, `void`)
 * tetap hanya `menu-internal-sales` (gudang/owner).
 *
 * Migrasi ini memberikan permission baca tersebut kepada grup outlet yang sudah ada
 * (ditandai dengan `menu-pos` dan TIDAK memiliki `menu-purchasing`), sehingga outlet
 * dapat melihat dan mencetak faktur tagihannya tanpa bisa menerbitkan dokumen baru.
 */
return new class extends Migration
{
    private const READ_PERMISSION = 'menu-internal-sale-invoices';

    public function up(): void
    {
        $this->apply(true);
    }

    public function down(): void
    {
        $this->apply(false);
    }

    private function apply(bool $grant): void
    {
        DB::table('user_groups')->orderBy('user_group_id')->each(function ($group) use ($grant): void {
            $permissions = json_decode((string) $group->permissions, true);

            if (!is_array($permissions)) {
                return;
            }

            $isOutletGroup = in_array('menu-pos', $permissions, true)
                && !in_array('menu-purchasing', $permissions, true);

            if (!$isOutletGroup) {
                return;
            }

            $has = in_array(self::READ_PERMISSION, $permissions, true);

            if ($grant === $has) {
                return;
            }

            $updated = $grant
                ? array_values(array_unique([...$permissions, self::READ_PERMISSION]))
                : array_values(array_filter($permissions, fn ($p) => $p !== self::READ_PERMISSION));

            DB::table('user_groups')
                ->where('user_group_id', $group->user_group_id)
                ->update([
                    'permissions' => json_encode($updated),
                    'updated_at' => now(),
                ]);
        });
    }
};
