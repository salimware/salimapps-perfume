<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tambah alur persetujuan (approval) pada dokumen penyesuaian stok.
 *
 * Dokumen baru berstatus `pending` dan BELUM mengubah stok. Stok baru
 * disesuaikan saat dokumen disetujui oleh pihak berwenang. Dokumen lama yang
 * sudah berstatus `posted` (sudah memotong/menambah stok) dinormalisasi menjadi
 * `approved` agar konsisten dengan alur baru.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_adjustments', function (Blueprint $table): void {
            if (!Schema::hasColumn('stock_adjustments', 'approved_by')) {
                $table->unsignedBigInteger('approved_by')->nullable()->after('created_by');
            }
            if (!Schema::hasColumn('stock_adjustments', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            }
            if (!Schema::hasColumn('stock_adjustments', 'approval_notes')) {
                $table->text('approval_notes')->nullable()->after('approved_at');
            }
        });

        DB::table('stock_adjustments')
            ->where('status', 'posted')
            ->update(['status' => 'approved']);
    }

    public function down(): void
    {
        DB::table('stock_adjustments')
            ->where('status', 'approved')
            ->update(['status' => 'posted']);

        Schema::table('stock_adjustments', function (Blueprint $table): void {
            foreach (['approval_notes', 'approved_at', 'approved_by'] as $column) {
                if (Schema::hasColumn('stock_adjustments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
