<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class StockAdjustment extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    /** @deprecated Status lama sebelum alur approval; kini dipetakan ke approved. */
    public const STATUS_POSTED = 'posted';

    protected $table = 'stock_adjustments';

    protected $fillable = [
        'adjustment_no',
        'location_id',
        'type',
        'adjustment_date',
        'notes',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
        'approval_notes',
    ];

    protected function casts(): array
    {
        return [
            'location_id' => 'integer',
            'adjustment_date' => 'date',
            'created_by' => 'integer',
            'approved_by' => 'integer',
            'approved_at' => 'datetime',
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockAdjustmentItem::class, 'adjustment_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'user_id');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return in_array($this->status, [self::STATUS_APPROVED, self::STATUS_POSTED], true);
    }


    public static function getDataTable(array $params): array
    {
        $search = trim((string) ($params['search'] ?? ''));
        $type = trim((string) ($params['type'] ?? ''));
        $status = trim((string) ($params['status'] ?? ''));
        $locationType = trim((string) ($params['location_type'] ?? ''));
        $locationType = in_array($locationType, [Location::TYPE_WAREHOUSE, Location::TYPE_OUTLET], true)
            ? $locationType
            : null;
        $locationId = isset($params['location_id']) && (int) $params['location_id'] > 0
            ? (int) $params['location_id']
            : null;
        $locationIds = isset($params['location_ids']) && is_array($params['location_ids'])
            ? array_map('intval', $params['location_ids'])
            : null;
        $start = max(0, (int) ($params['start'] ?? 0));
        $length = max(1, min(100, (int) ($params['length'] ?? 10)));
        $orderColumnIndex = is_numeric($params['orderColumnIndex'] ?? null) ? (int) $params['orderColumnIndex'] : 0;
        $orderDirection = strtolower((string) ($params['orderDirection'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $columns = [
            'stock_adjustments.id',
            'stock_adjustments.adjustment_no',
            'stock_adjustments.type',
            'stock_adjustments.adjustment_date',
            'locations.name',
            'stock_adjustments.created_at',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? 'stock_adjustments.id';

        $base = DB::table('stock_adjustments')
            ->leftJoin('locations', 'locations.id', '=', 'stock_adjustments.location_id')
            ->when($locationId !== null, fn ($q) => $q->where('stock_adjustments.location_id', $locationId))
            ->when(
                $locationId === null && $locationIds !== null,
                fn ($q) => $q->whereIn('stock_adjustments.location_id', $locationIds)
            )
            ->when($locationType !== null, fn ($q) => $q->where('locations.type', $locationType));

        $totalRecords = (clone $base)->count();

        $query = (clone $base)
            ->leftJoin('users as u', 'u.user_id', '=', 'stock_adjustments.created_by')
            ->leftJoin('users as a', 'a.user_id', '=', 'stock_adjustments.approved_by')
            ->select(
                'stock_adjustments.id',
                'stock_adjustments.adjustment_no',
                'stock_adjustments.type',
                'stock_adjustments.adjustment_date',
                'stock_adjustments.notes',
                'stock_adjustments.status',
                'stock_adjustments.approved_at',
                'stock_adjustments.approval_notes',
                'stock_adjustments.created_at',
                'locations.name as location_name',
                'u.user_name as user_name',
                'a.user_name as approver_name'
            );

        if ($type !== '' && $type !== 'all') {
            $query->where('stock_adjustments.type', $type);
        }

        if ($status !== '' && $status !== 'all') {
            $query->where('stock_adjustments.status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('stock_adjustments.adjustment_no', 'like', "%{$search}%")
                  ->orWhere('stock_adjustments.notes', 'like', "%{$search}%");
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
