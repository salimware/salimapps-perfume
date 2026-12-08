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
    public const TYPE_RETAIL = 'retail_pos';
    public const TYPE_WHOLESALE = 'wholesale_b2b';
    public const TYPE_INTERNAL_SALE = 'internal_sale';

    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_VOID = 'void';

    public const PAYMENT_PAID = 'paid';
    public const PAYMENT_PARTIAL = 'partial';
    public const PAYMENT_UNPAID = 'unpaid';

    public const SETTLEMENT_PAID = 'paid';
    public const SETTLEMENT_UNPAID = 'unpaid';

    public const TAX_MODE_NON_TAX = 'non_tax';
    public const TAX_MODE_TAX = 'tax';

    protected $table = 'sales_orders';

    protected $fillable = [
        'order_no',
        'reference_no',
        'order_type',
        'customer_id',
        'segment_id',
        'price_list_id',
        'customer_name',
        'shift_id',
        'location_id',
        'buyer_location_id',
        'user_id',
        'order_date',
        'due_date',
        'subtotal',
        'discount_amount',
        'tax_amount',
        'tax_mode',
        'tax_rate',
        'tax_invoice_no',
        'shipping_cost',
        'grand_total',
        'paid_amount',
        'change_amount',
        'payment_status',
        'settlement_status',
        'status',
        'notes',
        'shipping_address',
        'expedition',
        'tracking_no',
        'voided_by',
        'voided_at',
        'void_reason',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'segment_id' => 'integer',
            'price_list_id' => 'integer',
            'shift_id' => 'integer',
            'location_id' => 'integer',
            'buyer_location_id' => 'integer',
            'user_id' => 'integer',
            'voided_by' => 'integer',
            'order_date' => 'date',
            'due_date' => 'date',
            'subtotal' => 'float',
            'discount_amount' => 'float',
            'tax_amount' => 'float',
            'tax_rate' => 'float',
            'shipping_cost' => 'float',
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

    public function deliveryOrders(): HasMany
    {
        return $this->hasMany(DeliveryOrder::class, 'sales_order_id');
    }

    public function receivablePayments(): HasMany
    {
        return $this->hasMany(ReceivablePayment::class, 'sales_order_id');
    }

    public function interEntityPayments(): HasMany
    {
        return $this->hasMany(InterEntityPayment::class, 'sales_order_id');
    }

    public function getRemainingBalanceAttribute(): float
    {
        return max(0.0, round((float) $this->grand_total - (float) $this->paid_amount, 2));
    }

    public function isOverdue(): bool
    {
        if ($this->payment_status === self::PAYMENT_PAID || $this->status === self::STATUS_VOID || !$this->due_date) {
            return false;
        }

        return $this->due_date->isPast();
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(PosShift::class, 'shift_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function buyerLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'buyer_location_id');
    }

    public function segment(): BelongsTo
    {
        return $this->belongsTo(CustomerSegment::class, 'segment_id');
    }

    public function priceList(): BelongsTo
    {
        return $this->belongsTo(PriceList::class, 'price_list_id');
    }

    public function stockTransfer(): HasMany
    {
        return $this->hasMany(StockTransfer::class, 'internal_sale_id');
    }

    public function isInternalSale(): bool
    {
        return $this->order_type === self::TYPE_INTERNAL_SALE;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
