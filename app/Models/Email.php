<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Email extends Model
{
    use HasFactory;

    protected $table = 'mail_template';
    protected $primaryKey = 'template_id';

    protected $fillable = [
        'template_name',
        'content',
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

        $columns = ['mail_template.template_id', 'mail_template.created_at', 'mail_template.template_name', 'users.full_name'];
        $orderColumn = $columns[$orderColumnIndex];

        $query = DB::table('mail_template')
            ->join('users', 'users.user_id', '=', 'mail_template.user_id')
            ->select('mail_template.*', 'users.full_name');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('users.full_name', 'like', "%$search%")
                  ->orWhere('mail_template.template_name', 'like', "%$search%")
                  ->orWhere('mail_template.created_at', 'like', "%$search%");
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

    public static function getMailTemplates() 
    {
        return DB::table('mail_template')->orderBy('template_name', 'asc')->get();
    }

    public static function getCustomers() 
    {
        return DB::table('customers')
            ->select('customer_id', 'customer_name', 'email')
            ->orderBy('customer_name', 'asc')
            ->get();
    }
}
