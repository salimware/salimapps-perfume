<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GoodsReceipt extends Model
{
    use HasFactory;

    protected $table = 'goods_receipts';

    public const PAYMENT_UNPAID = 'unpaid';
    public const PAYMENT_PARTIAL = 'partial';
    public const PAYMENT_PAID = 'paid';

    public const STATUS_PENDING = 'pending';
    public const STATUS_RECEIVED = 'received';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'grn_no',
        'purchase_order_id',
        'supplier_id',
        'location_id',
        'receipt_date',
        'supplier_delivery_note',
        'supplier_invoice_no',
        'invoice_amount',
        'paid_amount',
        'payment_method',
        'payment_reference',
        'payment_status',
        'due_date',
        'status',
        'notes',
        'received_by',
    ];

    protected function casts(): array
    {
        return [
            'purchase_order_id' => 'integer',
            'supplier_id' => 'integer',
            'location_id' => 'integer',
            'receipt_date' => 'date',
            'due_date' => 'date',
            'invoice_amount' => 'float',
            'paid_amount' => 'float',
            'received_by' => 'integer',
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(GoodsReceiptItem::class, 'goods_receipt_id');
    }

    public function payablePayments(): HasMany
    {
        return $this->hasMany(PayablePayment::class, 'goods_receipt_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by', 'user_id');
    }

    public function getRemainingDebtAttribute(): float
    {
        return max(0.0, (float) $this->invoice_amount - (float) $this->paid_amount);
    }

    public function isOverdue(): bool
    {
        if ($this->payment_status === self::PAYMENT_PAID || !$this->due_date) {
            return false;
        }

        return $this->due_date->isPast();
    }

    public function getDaysOverdue(): int
    {
        if (!$this->isOverdue()) {
            return 0;
        }

        return (int) $this->due_date->diffInDays(Carbon::today());
    }
}
