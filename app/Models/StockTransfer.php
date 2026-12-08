<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockTransfer extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_IN_TRANSIT = 'in_transit';
    public const STATUS_RECEIVED = 'received';
    public const STATUS_CANCELLED = 'cancelled';

    protected $table = 'stock_transfers';

    protected $fillable = [
        'transfer_no',
        'internal_sale_id',
        'from_location_id',
        'to_location_id',
        'request_date',
        'approved_date',
        'shipped_date',
        'received_date',
        'status',
        'total_value',
        'notes',
        'requested_by',
        'approved_by',
        'received_by',
    ];

    protected function casts(): array
    {
        return [
            'internal_sale_id' => 'integer',
            'from_location_id' => 'integer',
            'to_location_id' => 'integer',
            'request_date' => 'date',
            'approved_date' => 'date',
            'shipped_date' => 'date',
            'received_date' => 'date',
            'total_value' => 'float',
            'requested_by' => 'integer',
            'approved_by' => 'integer',
            'received_by' => 'integer',
        ];
    }

    public function internalSale(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class, 'internal_sale_id');
    }

    public function fromLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'from_location_id');
    }

    public function toLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'to_location_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockTransferItem::class, 'stock_transfer_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by', 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'user_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by', 'user_id');
    }

    public function isEditable(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_SUBMITTED], true);
    }
}
