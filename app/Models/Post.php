<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Post extends Model
{
    use HasFactory;

    protected $table = 'posts';
    protected $primaryKey = 'post_id';

    protected $fillable = [
        'title',
        'slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'content',
        'image',
        'post_category_id',
        'user_id',
        'status'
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
            'posts.post_id',
            'posts.image',
            'posts.created_at',
            'posts.title',
            'users.full_name',
            'posts.status',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? $columns[0];

        $query = DB::table('posts')
            ->join('users', 'users.user_id', '=', 'posts.user_id')
            ->select('posts.*', 'users.full_name');

        if ($filter > 0) {
            $query->where('posts.status', $filter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('users.full_name', 'like', "%{$search}%")
                  ->orWhere('posts.title', 'like', "%{$search}%")
                  ->orWhere('posts.created_at', 'like', "%{$search}%")
                  ->orWhere('posts.status', 'like', "%{$search}%");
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

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function categories()
    {
        return $this->belongsToMany(
            PostCategory::class,
            'post_tags',
            'post_id',
            'post_category_id'
        );
    }
}