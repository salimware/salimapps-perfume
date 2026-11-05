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

    public static function getDataTable($params): array
    {
        $search = trim((string) ($params['search'] ?? ''));
        $start = max(0, (int) ($params['start'] ?? 0));
        $length = max(1, min(100, (int) ($params['length'] ?? 10)));
        $orderColumnIndex = is_numeric($params['orderColumnIndex'] ?? null) ? (int) $params['orderColumnIndex'] : 0;
        $orderDirection = strtolower((string) ($params['orderDirection'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $columns = ['user_group_id', 'user_group_name', 'users_count', 'user_group_id'];
        $orderColumn = $columns[$orderColumnIndex] ?? $columns[0];

        $query = self::query()->withCount('users');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('user_group_name', 'like', "%{$search}%");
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
        if ((int) $primary_key === 1) {
            return __('usergroup.cant_delete_admin');
        }

        $data = DB::table('users')
            ->join('user_groups', 'users.user_group_id', '=', 'user_groups.user_group_id')
            ->select('user_groups.user_group_name')
            ->where('users.user_group_id', $primary_key)
            ->first();

        return $data ? $data->user_group_name : null;
    }

    public function users()
    {
        return $this->hasMany(User::class, 'user_group_id', 'user_group_id');
    }
}
