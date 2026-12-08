<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\StockLedgerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Kartu stok abadi (immutable stock ledger) untuk setiap pergerakan persediaan.
 *
 * @property int $id
 * @property int $product_id
 * @property string $reference_type
 * @property int|null $reference_id
 * @property float $qty_in
 * @property float $qty_out
 * @property float $balance_after
 * @property float $unit_cost
 * @property string|null $notes
 * @property int|null $created_by
 */
class StockLedger extends Model
{
    /** @use HasFactory<StockLedgerFactory> */
    use HasFactory;

    protected $table = 'stock_ledgers';

    protected $fillable = [
        'product_id',
        'location_id',
        'reference_type',
        'reference_id',
        'qty_in',
        'qty_out',
        'balance_after',
        'unit_cost',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'product_id' => 'integer',
            'location_id' => 'integer',
            'reference_id' => 'integer',
            'qty_in' => 'decimal:4',
            'qty_out' => 'decimal:4',
            'balance_after' => 'decimal:4',
            'unit_cost' => 'decimal:4',
            'created_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }

    /**
     * Alias relasi user untuk pemakaian laporan (eager load "creator").
     */
    public function creator(): BelongsTo
    {
        return $this->user();
    }
}
