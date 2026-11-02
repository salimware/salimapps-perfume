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
        'address',
        'phone',
        'email',
        'image',
        'user_id'
    ];

    public static function getDataTable($params): array
    {
        $filter = (int) ($params['filter'] ?? 0);
        $search = trim((string) ($params['search'] ?? ''));
        $start = max(0, (int) ($params['start'] ?? 0));
        $length = max(1, min(100, (int) ($params['length'] ?? 10)));
        $orderColumnIndex = is_numeric($params['orderColumnIndex'] ?? null) ? (int) $params['orderColumnIndex'] : 0;
        $orderDirection = strtolower((string) ($params['orderDirection'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $columns = [
            'customers.customer_id',
            'customers.customer_name',
            'customers.address',
            'customers.status',
            'customers.phone',
            'customers.email',
            'users.full_name',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? $columns[0];

        $query = DB::table('customers')
            ->join('users', 'users.user_id', '=', 'customers.user_id')
            ->select('customers.*', 'users.full_name');

        if ($filter > 0) {
            $query->where('customers.status', $filter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('users.full_name', 'like', "%{$search}%")
                  ->orWhere('customers.customer_name', 'like', "%{$search}%")
                  ->orWhere('customers.phone', 'like', "%{$search}%")
                  ->orWhere('customers.email', 'like', "%{$search}%")
                  ->orWhere('customers.created_at', 'like', "%{$search}%")
                  ->orWhere('customers.status', 'like', "%{$search}%");
            });
        }

        $totalData = $query->count();

        $query->orderBy($orderColumn, $orderDirection)
              ->offset($start)
              ->limit($length);

        $data = $query->get();

        return [
            'data' => $data,
            'total' => $totalData,
        ];
    }
}
