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

    public static function getDataTable($params)
    {
        $filter = $params['filter'];
        $search = $params['search'];
        $start = $params['start'];
        $length = $params['length'];
        $orderColumnIndex = $params['orderColumnIndex'];
        $orderDirection = $params['orderDirection'];

        $columns = ['customers.customer_id', 'customers.customer_name', 'customers.address', 'customers.status', 'customers.phone', 'customers.email', 'users.full_name'];
        $orderColumn = $columns[$orderColumnIndex];

        $query = DB::table('customers')
            ->join('users', 'users.user_id', '=', 'customers.user_id')
            ->select('customers.*', 'users.full_name');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('users.full_name', 'like', "%$search%")
                  ->orWhere('customers.customer_name', 'like', "%$search%")
                  ->orWhere('customers.phone', 'like', "%$search%")
                  ->orWhere('customers.email', 'like', "%$search%")
                  ->orWhere('customers.created_at', 'like', "%$search%")
                  ->orWhere('customers.status', 'like', "%$search%");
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
