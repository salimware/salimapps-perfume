<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class PerfumeBrand extends Model
{
    use HasFactory;

    protected $table = 'perfume_brands';

    protected $fillable = [
        'name',
        'slug',
        'type',
        'country',
        'description',
        'logo',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'brand_id');
    }

    public function inspiredProducts(): HasMany
    {
        return $this->hasMany(Product::class, 'inspiration_brand_id');
    }

    public static function getDataTable(array $params): array
    {
        $search = trim((string) ($params['search'] ?? ''));
        $type = trim((string) ($params['type'] ?? ''));
        $status = $params['status'] ?? '';
        $start = max(0, (int) ($params['start'] ?? 0));
        $length = max(1, min(100, (int) ($params['length'] ?? 10)));
        $orderColumnIndex = is_numeric($params['orderColumnIndex'] ?? null) ? (int) $params['orderColumnIndex'] : 0;
        $orderDirection = strtolower((string) ($params['orderDirection'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $columns = [
            'id',
            'name',
            'type',
            'country',
            'is_active',
            'created_at',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? 'id';

        $totalRecords = DB::table('perfume_brands')->count();

        $query = DB::table('perfume_brands')
            ->select('id', 'name', 'slug', 'type', 'country', 'logo', 'is_active', 'created_at');

        if ($type !== '') {
            $query->where('type', $type);
        }

        if ($status !== '' && $status !== 'all') {
            $query->where('is_active', (int) $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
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
