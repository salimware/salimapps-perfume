<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Satu dokumen yang masuk ke inbox Approval Dokumen.
 */
class DocumentApproval extends Model
{
    use HasFactory;

    public const TYPE_STOCK_ADJUSTMENT = 'stock_adjustment';
    public const TYPE_GOODS_RECEIPT = 'goods_receipt';
    public const TYPE_DELIVERY_ORDER = 'delivery_order';
    public const TYPE_STOCK_TRANSFER = 'stock_transfer';
    public const TYPE_PURCHASE_ORDER = 'purchase_order';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $table = 'document_approvals';

    protected $fillable = [
        'document_type',
        'document_id',
        'document_no',
        'location_id',
        'document_date',
        'total_amount',
        'total_qty',
        'status',
        'requested_by',
        'approved_by',
        'approved_at',
        'approval_notes',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'document_id' => 'integer',
            'location_id' => 'integer',
            'document_date' => 'date',
            'total_amount' => 'float',
            'total_qty' => 'float',
            'requested_by' => 'integer',
            'approved_by' => 'integer',
            'approved_at' => 'datetime',
            'meta' => 'array',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function typeOptions(): array
    {
        return [
            self::TYPE_STOCK_ADJUSTMENT => __('perfume.text_document_type_stock_adjustment'),
            self::TYPE_GOODS_RECEIPT => __('perfume.text_document_type_goods_receipt'),
            self::TYPE_DELIVERY_ORDER => __('perfume.text_document_type_delivery_order'),
            self::TYPE_STOCK_TRANSFER => __('perfume.text_document_type_stock_transfer'),
            self::TYPE_PURCHASE_ORDER => __('perfume.text_document_type_purchase_order'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            self::STATUS_PENDING => __('perfume.status_pending'),
            self::STATUS_APPROVED => __('perfume.status_approved'),
            self::STATUS_REJECTED => __('perfume.status_rejected'),
        ];
    }

    public function typeLabel(): string
    {
        return self::typeOptions()[$this->document_type] ?? $this->document_type;
    }

    public function statusLabel(): string
    {
        return self::statusOptions()[$this->status] ?? $this->status;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by', 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'user_id');
    }
}
