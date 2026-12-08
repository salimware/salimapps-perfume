<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pembayaran / kliring piutang antar-entitas pada penjualan internal
 * gudang -> outlet yang settlement_status-nya "unpaid".
 */
class InterEntityPayment extends Model
{
    use HasFactory;

    public const METHOD_CLEARING = 'clearing';
    public const METHOD_TRANSFER = 'transfer';
    public const METHOD_CASH = 'cash';
    public const METHOD_GIRO = 'giro';
    public const METHOD_QRIS = 'qris';
    public const METHOD_OTHER = 'other';

    public const METHODS = [
        self::METHOD_CLEARING => 'Kliring Internal',
        self::METHOD_TRANSFER => 'Transfer Bank',
        self::METHOD_CASH => 'Tunai / Kas',
        self::METHOD_GIRO => 'Cek / Bilyet Giro',
        self::METHOD_QRIS => 'QRIS',
        self::METHOD_OTHER => 'Lainnya',
    ];

    protected $table = 'inter_entity_payments';

    protected $fillable = [
        'payment_no',
        'sales_order_id',
        'receiver_location_id',
        'payer_location_id',
        'payment_date',
        'amount',
        'payment_method',
        'reference_no',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'sales_order_id' => 'integer',
            'receiver_location_id' => 'integer',
            'payer_location_id' => 'integer',
            'payment_date' => 'date',
            'amount' => 'float',
            'created_by' => 'integer',
        ];
    }

    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'receiver_location_id');
    }

    public function payer(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'payer_location_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
}
