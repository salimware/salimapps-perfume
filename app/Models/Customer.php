<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customers';
    protected $primaryKey = 'customer_id';

    protected $fillable = [
        'customer_name',
        'customer_type',
        'segment_id',
        'location_id',
        'credit_limit',
        'payment_terms_days',
        'address',
        'phone',
        'email',
        'image',
        'status',
        'user_id'
    ];

    protected function casts(): array
    {
        return [
            'segment_id' => 'integer',
            'location_id' => 'integer',
            'credit_limit' => 'float',
            'payment_terms_days' => 'integer',
            'status' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function salesOrders()
    {
        return $this->hasMany(SalesOrder::class, 'customer_id', 'customer_id');
    }

    public function segment()
    {
        return $this->belongsTo(CustomerSegment::class, 'segment_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function receivablePayments()
    {
        return $this->hasMany(ReceivablePayment::class, 'customer_id', 'customer_id');
    }

    /**
     * Hitung total saldo piutang berjalan yang belum lunas.
     */
    public function getTotalReceivable(): float
    {
        return (float) $this->salesOrders()
            ->where('status', '!=', SalesOrder::STATUS_VOID)
            ->where('payment_status', '!=', SalesOrder::PAYMENT_PAID)
            ->selectRaw('COALESCE(SUM(grand_total - paid_amount), 0) as total_debt')
            ->value('total_debt');
    }

    /**
     * Sisa plafon kredit yang masih dapat digunakan.
     */
    public function getRemainingCredit(): float
    {
        $limit = (float) $this->credit_limit;
        if ($limit <= 0) {
            return 0.0;
        }

        return max(0.0, round($limit - $this->getTotalReceivable(), 2));
    }

    /**
     * Cek apakah pelanggan memiliki tagihan yang sudah melewati jatuh tempo.
     */
    public function hasOverdueBills(): bool
    {
        return $this->salesOrders()
            ->where('status', '!=', SalesOrder::STATUS_VOID)
            ->where('payment_status', '!=', SalesOrder::PAYMENT_PAID)
            ->whereNotNull('due_date')
            ->where('due_date', '<', now()->toDateString())
            ->exists();
    }

    /**
     * Hitung total nominal tagihan yang telah melewati jatuh tempo.
     */
    public function getOverdueAmount(): float
    {
        return (float) $this->salesOrders()
            ->where('status', '!=', SalesOrder::STATUS_VOID)
            ->where('payment_status', '!=', SalesOrder::PAYMENT_PAID)
            ->whereNotNull('due_date')
            ->where('due_date', '<', now()->toDateString())
            ->selectRaw('COALESCE(SUM(grand_total - paid_amount), 0) as overdue')
            ->value('overdue');
    }

    public static function getDataTable($params): array
    {
        $filter = isset($params['filter']) ? (int) $params['filter'] : 0;
        $search = trim((string) ($params['search'] ?? ''));
        $start = max(0, (int) ($params['start'] ?? 0));
        $length = max(1, min(100, (int) ($params['length'] ?? 10)));
        $orderColumnIndex = is_numeric($params['orderColumnIndex'] ?? null) ? (int) $params['orderColumnIndex'] : 0;
        $orderDirection = strtolower((string) ($params['orderDirection'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $columns = [
            'customers.customer_id',
            'customers.customer_id',
            'customers.customer_name',
            'customers.email',
            'customers.phone',
            'customer_segments.name',
            'customers.status',
            'customers.created_at',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? 'customers.customer_id';

        $totalRecords = DB::table('customers')->count();

        $query = DB::table('customers')
            ->leftJoin('users', 'users.user_id', '=', 'customers.user_id')
            ->leftJoin('customer_segments', 'customer_segments.id', '=', 'customers.segment_id')
            ->select('customers.*', 'users.full_name as author_name', 'customer_segments.name as segment_name');

        if ($filter === 1) {
            $query->where('customers.status', 1);
        } elseif ($filter === 2) {
            $query->where('customers.status', 0);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('customers.customer_name', 'like', "%{$search}%")
                  ->orWhere('customers.phone', 'like', "%{$search}%")
                  ->orWhere('customers.email', 'like', "%{$search}%")
                  ->orWhere('customers.address', 'like', "%{$search}%")
                  ->orWhere('customer_segments.name', 'like', "%{$search}%")
                  ->orWhere('users.full_name', 'like', "%{$search}%");
            });
        }

        $filteredCount = (clone $query)->count();

        $query->orderBy($orderColumn, $orderDirection)
              ->offset($start)
              ->limit($length);

        $data = $query->get();

        return [
            'data'           => $data,
            'total'          => $totalRecords,
            'total_filtered' => $filteredCount,
        ];
    }
}
