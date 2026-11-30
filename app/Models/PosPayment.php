<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PosPayment extends Model
{
    use HasFactory;

    public const METHOD_CASH = 'cash';
    public const METHOD_QRIS = 'qris';
    public const METHOD_TRANSFER = 'transfer';
    public const METHOD_CARD = 'card';
    public const METHOD_CREDIT = 'credit';

    public const METHODS = [
        self::METHOD_CASH,
        self::METHOD_QRIS,
        self::METHOD_TRANSFER,
        self::METHOD_CARD,
        self::METHOD_CREDIT,
    ];

    protected $table = 'pos_payments';

    protected $fillable = [
        'sales_order_id',
        'method',
        'amount',
        'reference_no',
    ];

    protected function casts(): array
    {
        return [
            'sales_order_id' => 'integer',
            'amount' => 'float',
        ];
    }

    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id');
    }
}
