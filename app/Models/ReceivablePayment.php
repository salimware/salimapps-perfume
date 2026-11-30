<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReceivablePayment extends Model
{
    use HasFactory;

    public const METHOD_TRANSFER = 'transfer';
    public const METHOD_CASH = 'cash';
    public const METHOD_GIRO = 'giro';
    public const METHOD_QRIS = 'qris';
    public const METHOD_OTHER = 'other';

    public const METHODS = [
        self::METHOD_TRANSFER => 'Transfer Bank',
        self::METHOD_CASH => 'Tunai / Cash',
        self::METHOD_GIRO => 'Cek / Bilyet Giro',
        self::METHOD_QRIS => 'QRIS',
        self::METHOD_OTHER => 'Lainnya',
    ];

    protected $table = 'receivable_payments';

    protected $fillable = [
        'payment_no',
        'sales_order_id',
        'customer_id',
        'payment_date',
        'amount',
        'payment_method',
        'reference_no',
        'destination_account',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'sales_order_id' => 'integer',
            'customer_id' => 'integer',
            'created_by' => 'integer',
            'payment_date' => 'date',
            'amount' => 'float',
        ];
    }

    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
}
