<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'suppliers';

    protected $fillable = [
        'supplier_code',
        'name',
        'category',
        'contact_person',
        'phone',
        'email',
        'address',
        'payment_terms_days',
        'bank_name',
        'bank_account_no',
        'bank_account_holder',
        'current_debt',
        'notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'payment_terms_days' => 'integer',
            'current_debt' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'supplier_id');
    }

    public function goodsReceipts(): HasMany
    {
        return $this->hasMany(GoodsReceipt::class, 'supplier_id');
    }

    public function payablePayments(): HasMany
    {
        return $this->hasMany(PayablePayment::class, 'supplier_id');
    }

    public function getActiveDebtAttribute(): float
    {
        return (float) $this->goodsReceipts()
            ->where('status', '!=', 'cancelled')
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->selectRaw('SUM(invoice_amount - paid_amount) as total')
            ->value('total') ?? 0.0;
    }

    public static function getDataTable(array $params): array
    {
        $search = trim((string) ($params['search'] ?? ''));
        $category = trim((string) ($params['category'] ?? ''));
        $status = $params['status'] ?? '';
        $start = max(0, (int) ($params['start'] ?? 0));
        $length = max(1, min(100, (int) ($params['length'] ?? 10)));
        $orderColumnIndex = is_numeric($params['orderColumnIndex'] ?? null) ? (int) $params['orderColumnIndex'] : 0;
        $orderDirection = strtolower((string) ($params['orderDirection'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $columns = [
            'suppliers.id',
            'suppliers.supplier_code',
            'suppliers.name',
            'suppliers.category',
            'suppliers.phone',
            'suppliers.payment_terms_days',
            'suppliers.current_debt',
            'suppliers.is_active',
            'suppliers.created_at',
        ];

        $orderColumn = $columns[$orderColumnIndex] ?? 'suppliers.id';

        $baseQuery = self::query();

        if ($category !== '' && $category !== 'all') {
            $baseQuery->where('suppliers.category', $category);
        }

        if ($status !== '' && $status !== 'all') {
            $baseQuery->where('suppliers.is_active', (bool) (int) $status);
        }

        $recordsTotal = (clone $baseQuery)->count();

        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('suppliers.supplier_code', 'like', "%{$search}%")
                    ->orWhere('suppliers.name', 'like', "%{$search}%")
                    ->orWhere('suppliers.contact_person', 'like', "%{$search}%")
                    ->orWhere('suppliers.phone', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $baseQuery)->count();

        $data = $baseQuery->orderBy($orderColumn, $orderDirection)
            ->skip($start)
            ->take($length)
            ->get();

        return [
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ];
    }
}
