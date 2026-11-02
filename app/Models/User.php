<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'user_name',
        'full_name',
        'email',
        'phone',
        'password',
        'user_group_id',
        'status',
        'role',
        'image'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    public static function getDataTable($params): array
    {
        $search = trim((string) ($params['search'] ?? ''));
        $start = max(0, (int) ($params['start'] ?? 0));
        $length = max(1, min(100, (int) ($params['length'] ?? 10)));
        $orderColumnIndex = is_numeric($params['orderColumnIndex'] ?? null) ? (int) $params['orderColumnIndex'] : 0;
        $orderDirection = strtolower((string) ($params['orderDirection'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $columns = [
            'users.user_id',
            'users.user_name',
            'users.email',
            'users.phone',
            'user_groups.user_group_name',
            'users.image',
            'users.status',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? $columns[0];

        $query = DB::table('users')
            ->join('user_groups', 'users.user_group_id', '=', 'user_groups.user_group_id')
            ->select('users.*', 'user_groups.user_group_name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('users.user_name', 'like', "%{$search}%")
                  ->orWhere('users.full_name', 'like', "%{$search}%")
                  ->orWhere('users.email', 'like', "%{$search}%")
                  ->orWhere('users.phone', 'like', "%{$search}%")
                  ->orWhere('user_groups.user_group_name', 'like', "%{$search}%");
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

    public static function getDataUsed($primary_key)
    {
        return null;
    }

    public function userGroup()
    {
        return $this->belongsTo(UserGroup::class, 'user_group_id', 'user_group_id');
    }
}
