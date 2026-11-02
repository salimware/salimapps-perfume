<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class UserGroup extends Model
{
    use HasFactory;

    protected $table = 'user_groups';
    protected $primaryKey = 'user_group_id';

    protected $fillable = [
        'user_group_name',
        'permissions',
    ];

    public static function getDataTable($params)
    {
        $search = $params['search'];
        $start = $params['start'];
        $length = $params['length'];
        $orderColumnIndex = $params['orderColumnIndex'];
        $orderDirection = $params['orderDirection'];

        $columns = ['user_group_id', 'user_group_name'];
        $orderColumn = $columns[$orderColumnIndex];

        $query = self::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('user_group_name', 'like', "%$search%");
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

    public static function getGroupUsed($primary_key)
    {
        $data = DB::table('users')
            ->join('user_groups', 'users.user_group_id', '=', 'user_groups.user_group_id')
            ->select('user_groups.user_group_name')
            ->where('users.user_group_id', $primary_key)
            ->first();

        return $data ? $data->user_group_name : null;
    }
}
