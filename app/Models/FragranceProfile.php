<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class FragranceProfile extends Model
{
    use HasFactory;

    protected $table = 'fragrance_profiles';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'color_badge',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'fragrance_profile_id');
    }

    public static function getDataTable(array $params): array
    {
        $search = trim((string) ($params['search'] ?? ''));
        $status = $params['status'] ?? '';
        $start = max(0, (int) ($params['start'] ?? 0));
        $length = max(1, min(100, (int) ($params['length'] ?? 10)));
        $orderColumnIndex = is_numeric($params['orderColumnIndex'] ?? null) ? (int) $params['orderColumnIndex'] : 0;
        $orderDirection = strtolower((string) ($params['orderDirection'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $columns = [
            'sort_order',
            'name',
            'color_badge',
            'is_active',
            'created_at',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? 'sort_order';

        $totalRecords = DB::table('fragrance_profiles')->count();

        $query = DB::table('fragrance_profiles')
            ->select('id', 'name', 'slug', 'description', 'color_badge', 'icon', 'sort_order', 'is_active', 'created_at');

        if ($status !== '' && $status !== 'all') {
            $query->where('is_active', (int) $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $filteredRecords = $query->count();

        $records = $query->orderBy($orderColumn, $orderDirection)
            ->offset($start)
            ->limit($length)
            ->get();

        return [
            'totalRecords' => $totalRecords,
            'filteredRecords' => $filteredRecords,
            'records' => $records,
        ];
    }
}
