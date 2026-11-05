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
        'excerpt',
        'is_featured',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'content',
        'image',
        'post_category_id',
        'user_id',
        'status',
        'views'
    ];

    public static function getDataTable($params): array
    {
        $filter = (int) ($params['filter'] ?? 0);
        $categoryId = (int) ($params['category_id'] ?? 0);
        $userId = (int) ($params['user_id'] ?? 0);
        $rawSearch = $params['search'] ?? '';
        $search = is_array($rawSearch) ? trim((string) ($rawSearch['value'] ?? '')) : trim((string) $rawSearch);
        $start = max(0, (int) ($params['start'] ?? 0));
        $length = max(1, min(100, (int) ($params['length'] ?? 10)));
        $orderColumnIndex = is_numeric($params['orderColumnIndex'] ?? null) ? (int) $params['orderColumnIndex'] : 2;
        $orderDirection = strtolower((string) ($params['orderDirection'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $columns = [
            0 => 'posts.post_id',
            1 => 'posts.image',
            2 => 'posts.created_at',
            3 => 'posts.title',
            4 => 'posts.post_id',
            5 => 'users.full_name',
            6 => 'posts.views',
            7 => 'posts.status',
            8 => 'posts.post_id',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? $columns[2];

        $query = DB::table('posts')
            ->join('users', 'users.user_id', '=', 'posts.user_id')
            ->select('posts.*', 'users.full_name');

        if ($filter > 0) {
            $query->where('posts.status', $filter);
        }

        if ($categoryId > 0) {
            $query->whereExists(function ($sub) use ($categoryId) {
                $sub->select(DB::raw(1))
                    ->from('post_tags')
                    ->whereColumn('post_tags.post_id', 'posts.post_id')
                    ->where('post_tags.post_category_id', $categoryId);
            });
        }

        if ($userId > 0) {
            $query->where('posts.user_id', $userId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('users.full_name', 'like', "%{$search}%")
                  ->orWhere('posts.title', 'like', "%{$search}%")
                  ->orWhere('posts.created_at', 'like', "%{$search}%")
                  ->orWhereExists(function ($sub) use ($search) {
                      $sub->select(DB::raw(1))
                          ->from('post_tags')
                          ->join('post_category', 'post_category.post_category_id', '=', 'post_tags.post_category_id')
                          ->whereColumn('post_tags.post_id', 'posts.post_id')
                          ->where('post_category.post_category_title', 'like', "%{$search}%");
                  });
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