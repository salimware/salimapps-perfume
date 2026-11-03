<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class LoginLog extends Model
{
    use HasFactory;

    protected $table = 'login_logs';
    protected $primaryKey = 'log_id';

    protected $fillable = [
        'user_id',
        'username',
        'status',
        'ip_address',
        'user_agent',
        'platform',
        'browser',
        'device',
        'message',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Parse client user-agent string to detect platform, browser, and device.
     */
    public static function parseUserAgent(?string $userAgent): array
    {
        if (empty($userAgent)) {
            return [
                'platform' => 'Unknown',
                'browser'  => 'Unknown',
                'device'   => 'Unknown',
            ];
        }

        // 1. Device detection
        $device = 'Desktop';
        if (preg_match('/(tablet|ipad|playbook)|(android(?!.*(mobi|opera mini)))/i', $userAgent)) {
            $device = 'Tablet';
        } elseif (preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile|mobile)/i', $userAgent)) {
            $device = 'Mobile';
        }

        // 2. Platform / OS detection
        $platform = 'Unknown';
        if (preg_match('/windows nt 10/i', $userAgent)) {
            $platform = 'Windows 10/11';
        } elseif (preg_match('/windows nt 6\.3/i', $userAgent)) {
            $platform = 'Windows 8.1';
        } elseif (preg_match('/windows nt 6\.2/i', $userAgent)) {
            $platform = 'Windows 8';
        } elseif (preg_match('/windows nt 6\.1/i', $userAgent)) {
            $platform = 'Windows 7';
        } elseif (preg_match('/windows/i', $userAgent)) {
            $platform = 'Windows';
        } elseif (preg_match('/macintosh|mac os x/i', $userAgent)) {
            $platform = 'macOS';
        } elseif (preg_match('/iphone/i', $userAgent)) {
            $platform = 'iOS (iPhone)';
        } elseif (preg_match('/ipad/i', $userAgent)) {
            $platform = 'iOS (iPad)';
        } elseif (preg_match('/android/i', $userAgent)) {
            $platform = 'Android';
        } elseif (preg_match('/linux/i', $userAgent)) {
            $platform = 'Linux';
        } elseif (preg_match('/cros/i', $userAgent)) {
            $platform = 'Chrome OS';
        }

        // 3. Browser detection
        $browser = 'Unknown';
        if (preg_match('/edg/i', $userAgent)) {
            $browser = 'Microsoft Edge';
        } elseif (preg_match('/opr|opera/i', $userAgent)) {
            $browser = 'Opera';
        } elseif (preg_match('/chrome|crios/i', $userAgent)) {
            $browser = 'Google Chrome';
        } elseif (preg_match('/firefox|fxios/i', $userAgent)) {
            $browser = 'Mozilla Firefox';
        } elseif (preg_match('/safari/i', $userAgent)) {
            $browser = 'Apple Safari';
        } elseif (preg_match('/trident|msie/i', $userAgent)) {
            $browser = 'Internet Explorer';
        }

        return [
            'platform' => $platform,
            'browser'  => $browser,
            'device'   => $device,
        ];
    }

    /**
     * Record a login attempt entry.
     */
    public static function record(string $status, string $username, ?int $userId = null, ?string $message = null, ?Request $request = null): self
    {
        $req = $request ?? request();
        $ip = $req->ip();
        $userAgent = $req->userAgent();
        $parsed = self::parseUserAgent($userAgent);

        $log = self::create([
            'user_id'    => $userId,
            'username'   => $username ?: 'Guest',
            'status'     => $status, // 'success', 'failed', 'logout'
            'ip_address' => $ip,
            'user_agent' => $userAgent ? substr($userAgent, 0, 500) : null,
            'platform'   => $parsed['platform'],
            'browser'    => $parsed['browser'],
            'device'     => $parsed['device'],
            'message'    => $message,
        ]);

        // Audit via ActivityLog for complete activity trail
        try {
            if ($status === 'success') {
                ActivityLog::record('login', 'auth', 'Pengguna "' . $username . '" berhasil login.');
            } elseif ($status === 'failed') {
                $reason = $message ? " ({$message})" : '';
                ActivityLog::record('login', 'auth', 'Percobaan login gagal untuk akun "' . $username . '"' . $reason . '.');
            } elseif ($status === 'logout') {
                ActivityLog::record('logout', 'auth', 'Pengguna "' . $username . '" melakukan logout.');
            }
        } catch (\Throwable $e) {
            // Activity log failure should not block login log creation
        }

        return $log;
    }

    /**
     * DataTables server-side processing with search, filter, and pagination.
     */
    public static function getDataTable(Request $request): array
    {
        $columns = ['log_id', 'created_at', 'username', 'status', 'ip_address', 'device', 'message'];

        $totalData = self::count();
        $query = self::with('user');

        // Filter status
        if ($request->filled('filter_status')) {
            $query->where('status', $request->input('filter_status'));
        }

        // Filter device
        if ($request->filled('filter_device')) {
            $query->where('device', $request->input('filter_device'));
        }

        // Filter date range
        if ($request->filled('filter_date_start')) {
            $query->whereDate('created_at', '>=', $request->input('filter_date_start'));
        }
        if ($request->filled('filter_date_end')) {
            $query->whereDate('created_at', '<=', $request->input('filter_date_end'));
        }

        // Search
        if ($request->filled('search.value')) {
            $search = $request->input('search.value');
            $query->where(function ($q) use ($search) {
                $q->where('username', 'LIKE', "%{$search}%")
                  ->orWhere('ip_address', 'LIKE', "%{$search}%")
                  ->orWhere('platform', 'LIKE', "%{$search}%")
                  ->orWhere('browser', 'LIKE', "%{$search}%")
                  ->orWhere('device', 'LIKE', "%{$search}%")
                  ->orWhere('message', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('email', 'LIKE', "%{$search}%")
                         ->orWhere('full_name', 'LIKE', "%{$search}%");
                  });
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

