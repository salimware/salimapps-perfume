<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAdjustmentItem extends Model
{
    use HasFactory;

    protected $table = 'stock_adjustment_items';

    protected $fillable = [
        'adjustment_id',
        'product_id',
        'product_code',
        'product_name',
        'system_qty',
        'physical_qty',
        'diff_qty',
        'unit_cost',
    ];

    protected function casts(): array
    {
        return [
            'adjustment_id' => 'integer',
            'product_id' => 'integer',
            'system_qty' => 'float',
            'physical_qty' => 'float',
            'diff_qty' => 'float',
            'unit_cost' => 'float',
        ];
    }

    public function adjustment(): BelongsTo
    {
        return $this->belongsTo(StockAdjustment::class, 'adjustment_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Label produk untuk dokumen/riwayat.
     *
     * Prioritas: relasi product yang masih ada, lalu snapshot tersimpan, lalu
     * "-". Snapshot menjaga riwayat tetap terbaca walau produk telah dihapus.
     */
    public function productLabel(): string
    {
        $product = $this->relationLoaded('product') ? $this->product : null;

        $code = trim((string) ($product?->product_code ?? $this->product_code ?? ''));
        $name = trim((string) ($product?->name ?? $this->product_name ?? ''));

        if ($code !== '' && $name !== '') {
            return $code . ' - ' . $name;
        }

        return $name !== '' ? $name : ($code !== '' ? $code : '-');
    }
}
