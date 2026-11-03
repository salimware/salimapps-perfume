<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Contact extends Model
{
    use HasFactory;

    protected $table = 'contacts';
    protected $primaryKey = 'contact_id';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
        'ip_address'
    ];

    public static function getDataTable(array $params): array
    {
        $filterStatus = $params['filter_status'] ?? null;
        $search = trim((string) ($params['search'] ?? ''));
        $start = max(0, (int) ($params['start'] ?? 0));
        $length = max(1, min(100, (int) ($params['length'] ?? 10)));
        $orderColumnIndex = is_numeric($params['orderColumnIndex'] ?? null) ? (int) $params['orderColumnIndex'] : 0;
        $orderDirection = strtolower((string) ($params['orderDirection'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $columns = [
            'contact_id',
            'created_at',
            'name',
            'email',
            'subject',
            'status',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? $columns[0];

        $query = DB::table('contacts');

        if ($filterStatus !== null && $filterStatus !== '') {
            $query->where('status', (int) $filterStatus);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $totalFiltered = $query->count();

        $data = $query->orderBy($orderColumn, $orderDirection)
            ->skip($start)
            ->take($length)
            ->get();

        $totalRecords = DB::table('contacts')->count();

        return [
            'total'          => $totalRecords,
            'total_filtered' => $totalFiltered,
            'data'           => $data,
        ];
    }
}

