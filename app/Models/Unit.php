<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Unit extends Model
{
    use HasFactory;

    protected $table = 'units';

    protected $fillable = [
        'name',
        'symbol',
        'type',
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
        return $this->hasMany(Product::class, 'base_unit_id');
    }

    public function productUnits(): HasMany
    {
        return $this->hasMany(ProductUnit::class, 'unit_id');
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
            'symbol',
            'type',
            'is_active',
            'created_at',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? 'id';

        $totalRecords = DB::table('units')->count();

        $query = DB::table('units')
            ->select('id', 'name', 'symbol', 'type', 'is_active', 'created_at');

        if ($type !== '') {
            $query->where('type', $type);
        }

        if ($status !== '' && $status !== 'all') {
            $query->where('is_active', (int) $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('symbol', 'like', "%{$search}%")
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
