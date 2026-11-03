<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLog extends Model
{
    use HasFactory;

    protected $table = 'activity_logs';
    protected $primaryKey = 'log_id';

    protected $fillable = [
        'user_id',
        'username',
        'action',
        'module',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Record an activity log entry.
     */
    public static function record(string $action, string $module, string $description, ?array $newValues = null, ?array $oldValues = null): self
    {
        $userId = auth()->id() ?? session('user.user_id');
        $username = null;

        if (auth()->check()) {
            $username = auth()->user()->username ?? auth()->user()->email;
        } elseif (session()->has('user.username')) {
            $username = session('user.username');
        }

        $ip = request()->ip();
        $userAgent = request()->userAgent();

        return self::create([
            'user_id'     => $userId,
            'username'    => $username ?? 'System',
            'action'      => $action,
            'module'      => $module,
            'description' => $description,
            'new_values'  => $newValues,
            'old_values'  => $oldValues,
            'ip_address'  => $ip,
            'user_agent'  => $userAgent ? substr($userAgent, 0, 500) : null,
        ]);
    }

    /**
     * DataTables query with security hardening.
     */
    public static function getDataTable(Request $request): array
    {
        $columns = ['log_id', 'created_at', 'username', 'module', 'action', 'description', 'ip_address'];

        $totalData = self::count();
        $query = self::query();

        // Filter module
        if ($request->filled('filter_module')) {
            $query->where('module', $request->input('filter_module'));
        }

        // Filter action
        if ($request->filled('filter_action')) {
            $query->where('action', $request->input('filter_action'));
        }

        // Search
        if ($request->filled('search.value')) {
            $search = $request->input('search.value');
            $query->where(function ($q) use ($search) {
                $q->where('username', 'LIKE', "%{$search}%")
                  ->orWhere('module', 'LIKE', "%{$search}%")
                  ->orWhere('action', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('ip_address', 'LIKE', "%{$search}%");
            });
        }

        $totalFiltered = (clone $query)->count();

        // Order
        $orderColIdx = (int) $request->input('order.0.column', 0);
        $orderDir = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $orderBy = $columns[$orderColIdx] ?? 'log_id';

        $limit = max(1, min((int) $request->input('length', 10), 100));
        $start = max(0, (int) $request->input('start', 0));

        $data = $query->orderBy($orderBy, $orderDir)
            ->offset($start)
            ->limit($limit)
            ->get();

        return [
            'draw'            => (int) $request->input('draw', 1),
            'recordsTotal'    => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data'            => $data,
        ];
    }
}

