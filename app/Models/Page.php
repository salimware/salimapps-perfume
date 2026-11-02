<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Page extends Model
{
    use HasFactory;

    protected $table = 'pages';
    protected $primaryKey = 'page_id';

    protected $fillable = [
        'title',
        'slug',
        'content',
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

        $columns = ['pages.page_id', 'pages.created_at', 'pages.title', 'pages.status', 'pages.slug', 'users.full_name'];
        $orderColumn = $columns[$orderColumnIndex];

        $query = DB::table('pages')
            ->join('users', 'users.user_id', '=', 'pages.user_id')
            ->select('pages.*', 'users.full_name');

        if ($filter > 0) {
            $query->where('pages.status', $filter);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('users.full_name', 'like', "%$search%")
                  ->orWhere('pages.title', 'like', "%$search%")
                  ->orWhere('pages.created_at', 'like', "%$search%")
                  ->orWhere('pages.status', 'like', "%$search%");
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