<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesOrder extends Model
{
    use HasFactory;

    public const TYPE_RETAIL_POS = 'retail_pos';
    public const TYPE_WHOLESALE = 'wholesale_b2b';

    public const STATUS_COMPLETED = 'completed';
    public const STATUS_VOID = 'void';

    public const PAYMENT_PAID = 'paid';
    public const PAYMENT_PARTIAL = 'partial';
    public const PAYMENT_UNPAID = 'unpaid';

    protected $table = 'sales_orders';

    protected $fillable = [
        'order_no',
        'order_type',
        'customer_id',
        'customer_name',
        'shift_id',
        'user_id',
        'order_date',
        'subtotal',
        'discount_amount',
        'tax_amount',
        'grand_total',
        'paid_amount',
        'change_amount',
        'payment_status',
        'status',
        'notes',
        'voided_by',
        'voided_at',
        'void_reason',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'shift_id' => 'integer',
            'user_id' => 'integer',
            'voided_by' => 'integer',
            'order_date' => 'date',
            'subtotal' => 'float',
            'discount_amount' => 'float',
            'tax_amount' => 'float',
            'grand_total' => 'float',
            'paid_amount' => 'float',
            'change_amount' => 'float',
            'voided_at' => 'datetime',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(SalesOrderItem::class, 'sales_order_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(PosPayment::class, 'sales_order_id');
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(PosShift::class, 'shift_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
