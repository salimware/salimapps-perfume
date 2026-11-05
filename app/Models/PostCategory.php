<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PostCategory extends Model
{
    use HasFactory;

    protected $table = 'post_category';
    protected $primaryKey = 'post_category_id';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'post_category_title',
        'slug',
        'user_id',
    ];

    public function posts()
    {
        return $this->belongsToMany(
            Post::class,
            'post_tags',
            'post_category_id',
            'post_id'
        );
    }

    public static function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $baseSlug = Str::slug($title);
        if (empty($baseSlug)) {
            $baseSlug = 'category';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (true) {
            $query = static::where('slug', $slug);
            if ($excludeId) {
                $query->where('post_category_id', '!=', $excludeId);
            }
            if (!$query->exists()) {
                return $slug;
            }
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }
    }

    public static function getDataTable(array $params): array
    {
        $query = static::query()->withCount('posts');

        if (!empty($params['search'])) {
            $search = $params['search'];
            $query->where(function ($q) use ($search) {
                $q->where('post_category_title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $totalFiltered = (clone $query)->count();

        $columns = [
            0 => 'post_category_id',
            1 => 'post_category_title',
            2 => 'slug',
            3 => 'posts_count',
            4 => 'created_at',
        ];

        $orderColIndex = $params['orderColumnIndex'] ?? 1;
        $orderDirection = strtolower($params['orderDirection'] ?? 'asc');
        if (!in_array($orderDirection, ['asc', 'desc'])) {
            $orderDirection = 'asc';
        }

        $orderCol = $columns[$orderColIndex] ?? 'post_category_title';

        $records = $query->orderBy($orderCol, $orderDirection)
            ->skip($params['start'] ?? 0)
            ->take($params['length'] ?? 10)
            ->get();

        $total = static::count();

        return [
            'total' => $total,
            'filtered' => $totalFiltered,
            'data' => $records,
        ];
    }
}
