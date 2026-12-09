<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Pusat approval dokumen lintas modul.
 *
 * Satu baris `document_approvals` mewakili satu dokumen yang diajukan untuk
 * disetujui. Tabel ini menjadi sumber data menu "Approval Dokumen" sehingga
 * penyesuaian stok, GRN, surat jalan, transfer stok, dan purchase order dapat
 * ditampilkan dalam satu inbox dengan filter jenis dokumen.
 */
return new class extends Migration
{
    private const TYPE_ADJUSTMENT = 'stock_adjustment';
    private const TYPE_GRN = 'goods_receipt';
    private const TYPE_DO = 'delivery_order';
    private const TYPE_TRANSFER = 'stock_transfer';
    private const TYPE_PO = 'purchase_order';

    public function up(): void
    {
        if (!Schema::hasTable('document_approvals')) {
            Schema::create('document_approvals', function (Blueprint $table): void {
                $table->id();
                $table->string('document_type', 40);
                $table->unsignedBigInteger('document_id');
                $table->string('document_no', 80);
                $table->unsignedBigInteger('location_id')->nullable();
                $table->date('document_date')->nullable();
                $table->decimal('total_amount', 18, 2)->default(0);
                $table->decimal('total_qty', 18, 4)->default(0);
                $table->string('status', 20)->default('pending');
                $table->unsignedBigInteger('requested_by')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->text('approval_notes')->nullable();
                $table->json('meta')->nullable();
                $table->timestamps();

                $table->unique(['document_type', 'document_id'], 'document_approvals_unique_document');
                $table->index(['status', 'document_type'], 'document_approvals_status_type');
                $table->index('location_id', 'document_approvals_location');
            });
        }

        // Kolom pendukung agar pembayaran awal GRN dapat ditunda sampai approval.
        if (Schema::hasTable('goods_receipts')) {
            if (!Schema::hasColumn('goods_receipts', 'payment_method')) {
                Schema::table('goods_receipts', function (Blueprint $table): void {
                    $table->string('payment_method', 40)->nullable()->after('paid_amount');
                });
            }

            if (!Schema::hasColumn('goods_receipts', 'payment_reference')) {
                Schema::table('goods_receipts', function (Blueprint $table): void {
                    $table->string('payment_reference', 120)->nullable()->after('payment_method');
                });
            }
        }

        $this->backfill();
    }

    public function down(): void
    {
        if (Schema::hasTable('goods_receipts')) {
            foreach (['payment_reference', 'payment_method'] as $column) {
                if (Schema::hasColumn('goods_receipts', $column)) {
                    Schema::table('goods_receipts', function (Blueprint $table) use ($column): void {
                        $table->dropColumn($column);
                    });
                }
            }
        }

        Schema::dropIfExists('document_approvals');
    }

    private function backfill(): void
    {
        $now = now();

        // 1. Penyesuaian stok (sudah memiliki status approval sendiri).
        if (Schema::hasTable('stock_adjustments')) {
            foreach (DB::table('stock_adjustments')->orderBy('id')->get() as $row) {
                $status = match ((string) $row->status) {
                    'rejected' => 'rejected',
                    'pending', 'draft' => 'pending',
                    default => 'approved',
                };

                $totalQty = (float) DB::table('stock_adjustment_items')
                    ->where('adjustment_id', $row->id)
                    ->sum(DB::raw('ABS(diff_qty)'));

                $this->insertApproval([
                    'document_type' => self::TYPE_ADJUSTMENT,
                    'document_id' => (int) $row->id,
                    'document_no' => (string) $row->adjustment_no,
                    'location_id' => $row->location_id !== null ? (int) $row->location_id : null,
                    'document_date' => $row->adjustment_date,
                    'total_qty' => $totalQty,
                    'status' => $status,
                    'requested_by' => $row->created_by !== null ? (int) $row->created_by : null,
                    'approved_by' => $row->approved_by !== null ? (int) $row->approved_by : null,
                    'approved_at' => $row->approved_at,
                    'approval_notes' => $row->approval_notes,
                    'created_at' => $row->created_at ?? $now,
                    'updated_at' => $row->updated_at ?? $now,
                ]);
            }
        }

        // 2. GRN historis (yang sudah diterima dianggap approved).
        if (Schema::hasTable('goods_receipts')) {
            foreach (DB::table('goods_receipts')->orderBy('id')->get() as $row) {
                $status = match ((string) $row->status) {
                    'cancelled' => 'rejected',
                    'pending' => 'pending',
                    default => 'approved',
                };

                $totalQty = (float) DB::table('goods_receipt_items')
                    ->where('goods_receipt_id', $row->id)
                    ->sum('base_quantity');

                $this->insertApproval([
                    'document_type' => self::TYPE_GRN,
                    'document_id' => (int) $row->id,
                    'document_no' => (string) $row->grn_no,
                    'location_id' => $row->location_id !== null ? (int) $row->location_id : null,
                    'document_date' => $row->receipt_date,
                    'total_amount' => (float) $row->invoice_amount,
                    'total_qty' => $totalQty,
                    'status' => $status,
                    'requested_by' => $row->received_by !== null ? (int) $row->received_by : null,
                    'created_at' => $row->created_at ?? $now,
                    'updated_at' => $row->updated_at ?? $now,
                ]);
            }
        }

        // 3. Surat jalan historis.
        if (Schema::hasTable('delivery_orders')) {
            foreach (DB::table('delivery_orders')->orderBy('id')->get() as $row) {
                $status = match ((string) $row->status) {
                    'cancelled' => 'rejected',
                    'draft', 'pending' => 'pending',
                    default => 'approved',
                };

                $totalQty = (float) DB::table('delivery_order_items')
                    ->where('delivery_order_id', $row->id)
                    ->sum('quantity');

                $this->insertApproval([
                    'document_type' => self::TYPE_DO,
                    'document_id' => (int) $row->id,
                    'document_no' => (string) $row->do_no,
                    'location_id' => $row->location_id !== null ? (int) $row->location_id : null,
                    'document_date' => $row->delivery_date,
                    'total_qty' => $totalQty,
                    'status' => $status,
                    'requested_by' => $row->created_by !== null ? (int) $row->created_by : null,
                    'created_at' => $row->created_at ?? $now,
                    'updated_at' => $row->updated_at ?? $now,
                ]);
            }
        }

        // 4. Transfer stok: yang masih submitted masuk inbox pending.
        if (Schema::hasTable('stock_transfers')) {
            foreach (DB::table('stock_transfers')->orderBy('id')->get() as $row) {
                $status = match ((string) $row->status) {
                    'cancelled' => 'rejected',
                    'submitted' => 'pending',
                    'draft' => null,
                    default => 'approved',
                };

                if ($status === null) {
                    continue;
                }

                $totalQty = (float) DB::table('stock_transfer_items')
                    ->where('stock_transfer_id', $row->id)
                    ->sum('qty_requested');

                $this->insertApproval([
                    'document_type' => self::TYPE_TRANSFER,
                    'document_id' => (int) $row->id,
                    'document_no' => (string) $row->transfer_no,
                    'location_id' => $row->to_location_id !== null ? (int) $row->to_location_id : null,
                    'document_date' => $row->request_date,
                    'total_amount' => (float) $row->total_value,
                    'total_qty' => $totalQty,
                    'status' => $status,
                    'requested_by' => $row->requested_by !== null ? (int) $row->requested_by : null,
                    'approved_by' => $row->approved_by !== null ? (int) $row->approved_by : null,
                    'approved_at' => $row->approved_date,
                    'created_at' => $row->created_at ?? $now,
                    'updated_at' => $row->updated_at ?? $now,
                ]);
            }
        }

        // 5. Purchase order: draft/cancelled tidak masuk inbox.
        if (Schema::hasTable('purchase_orders')) {
            foreach (DB::table('purchase_orders')->orderBy('id')->get() as $row) {
                if (in_array((string) $row->status, ['draft', 'cancelled'], true)) {
                    continue;
                }

                $totalQty = (float) DB::table('purchase_order_items')
                    ->where('purchase_order_id', $row->id)
                    ->sum('quantity');

                $this->insertApproval([
                    'document_type' => self::TYPE_PO,
                    'document_id' => (int) $row->id,
                    'document_no' => (string) $row->po_no,
                    'location_id' => $row->location_id !== null ? (int) $row->location_id : null,
                    'document_date' => $row->po_date,
                    'total_amount' => (float) $row->grand_total,
                    'total_qty' => $totalQty,
                    'status' => 'approved',
                    'requested_by' => $row->created_by !== null ? (int) $row->created_by : null,
                    'approved_by' => $row->approved_by !== null ? (int) $row->approved_by : null,
                    'created_at' => $row->created_at ?? $now,
                    'updated_at' => $row->updated_at ?? $now,
                ]);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function insertApproval(array $attributes): void
    {
        DB::table('document_approvals')->insertOrIgnore($attributes);
    }
};
