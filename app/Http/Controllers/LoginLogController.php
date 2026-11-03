<?php

namespace App\Http\Controllers;

use App\Models\LoginLog;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LoginLogController extends Controller
{
    public function index()
    {
        $breadcrumbs = [
            [
                'text'      => __('config.text_home'),
                'href'      => route('dashboard.index'),
                'icon'      => 'fa-home',
            ],
            [
                'text'      => __('sidebar.text_management'),
                'href'      => '#',
                'icon'      => 'fa-users',
            ],
            [
                'text'      => __('login_history.text_title'),
                'href'      => route('login-history'),
                'icon'      => '',
            ],
        ];

        // Summary metrics
        $totalAttempts = LoginLog::count();
        $successfulLogins = LoginLog::where('status', 'success')->count();
        $failedLogins = LoginLog::where('status', 'failed')->count();
        $loginsToday = LoginLog::whereDate('created_at', today())->count();

        return view('backend.users.login_history', [
            'title'            => __('login_history.text_title'),
            'subtitle'         => __('login_history.text_subtitle'),
            'breadcrumbs'      => $breadcrumbs,
            'totalAttempts'    => $totalAttempts,
            'successfulLogins' => $successfulLogins,
            'failedLogins'     => $failedLogins,
            'loginsToday'      => $loginsToday,
        ]);
    }

    public function getDataTable(Request $request): JsonResponse
    {
        $result = LoginLog::getDataTable($request);

        $formattedData = [];
        foreach ($result['data'] as $log) {
            $statusBadge = $this->renderStatusBadge($log->status);
            $deviceBadge = $this->renderDeviceBadge($log->platform, $log->browser, $log->device);

            // User cell with avatar and details
            $displayName = e($log->username);
            $subText = '';
            if ($log->user) {
                $subText = '<div class="text-muted text-truncate" style="font-size: 11px; max-width: 140px;">' . e($log->user->email) . '</div>';
            }

            $userCell = '<div class="d-inline-flex align-items-center" style="white-space: nowrap;">'
                . '<span class="avatar-icon mr-2 me-2 text-primary" style="font-size: 20px; line-height: 1; display: inline-flex; align-items: center;">'
                . '<i class="fa fa-user-circle"></i>'
                . '</span>'
                . '<div>'
                . '<div class="font-bold text-dark" style="font-weight: 600; font-size: 13px;">' . $displayName . '</div>'
                . $subText
                . '</div>'
                . '</div>';

            $dateCell = '<span class="text-nowrap text-secondary" style="font-size: 12.5px;"><i class="fa fa-clock-o text-muted mr-1 me-1"></i>' . ($log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '-') . '</span>';
            $ipCell = '<span class="badge badge-light border text-monospace text-dark px-2 py-1" style="font-size: 11.5px; font-family: monospace;">' . e($log->ip_address ?? '-') . '</span>';
            $checkbox = '<input type="checkbox" name="selected[]" class="checkbox-row form-check-input" value="' . $log->log_id . '">';
            $actionBtn = '<div class="btn-group btn-group-sm">'
                . '<button type="button" class="btn btn-outline-info btn-xs btn-detail" data-id="' . $log->log_id . '" title="' . __('login_history.btn_detail') . '"><i class="fa fa-eye"></i></button>'
                . '<button type="button" class="btn btn-outline-danger btn-xs btn-delete-single" data-id="' . $log->log_id . '" title="' . __('login_history.btn_delete') . '"><i class="fa fa-trash"></i></button>'
                . '</div>';

            $formattedData[] = [
                'checkbox'       => $checkbox,
                'log_id'         => '<span class="badge badge-light border font-monospace text-muted">#' . $log->log_id . '</span>',
                'created_at'     => $dateCell,
                'username'       => $userCell,
                'status'         => $statusBadge,
                'device_browser' => $deviceBadge,
                'ip_address'     => $ipCell,
                'message'        => '<span title="' . e($log->message) . '" style="line-height: 1.4; display: inline-block;">' . e(\Illuminate\Support\Str::limit($log->message ?: '-', 60)) . '</span>',
                'actions'        => $actionBtn,
            ];
        }

        return response()->json([
            'draw'            => $result['draw'],
            'recordsTotal'    => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data'            => $formattedData,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $log = LoginLog::with('user')->find($id);

        if (!$log) {
            return response()->json(['status' => 'error', 'message' => __('login_history.error_not_found')], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => [
                'log_id'         => $log->log_id,
                'created_at'     => $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '-',
                'username'       => $log->username,
                'user_fullname'  => $log->user?->full_name ?? '-',
                'user_email'     => $log->user?->email ?? '-',
                'status'         => $log->status,
                'status_badge'   => $this->renderStatusBadge($log->status),
                'ip_address'     => $log->ip_address,
                'platform'       => $log->platform,
                'browser'        => $log->browser,
                'device'         => $log->device,
                'device_badge'   => $this->renderDeviceBadge($log->platform, $log->browser, $log->device),
                'message'        => $log->message,
                'user_agent'     => $log->user_agent,
            ]
        ]);
    }

    /**
     * Render status badge with icon.
     */
    protected function renderStatusBadge(string $status): string
    {
        return match ($status) {
            'success' => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #16a34a; font-size: 11px; font-weight: 600;"><i class="fa fa-check-circle mr-1 me-1"></i> ' . __('login_history.status_success') . '</span>',
            'failed'  => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #dc2626; font-size: 11px; font-weight: 600;"><i class="fa fa-times-circle mr-1 me-1"></i> ' . __('login_history.status_failed') . '</span>',
            'logout'  => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #64748b; font-size: 11px; font-weight: 600;"><i class="fa fa-sign-out mr-1 me-1"></i> ' . __('login_history.status_logout') . '</span>',
            default   => '<span class="badge badge-secondary px-2 py-1 shadow-sm" style="font-size: 11px;">' . e(ucfirst($status)) . '</span>',
        };
    }

    /**
     * Render platform, browser, and device pill tags.
     */
    protected function renderDeviceBadge(?string $platform, ?string $browser, ?string $device): string
    {
        $platformIcon = match (true) {
            str_contains(strtolower($platform ?? ''), 'windows') => 'fa-brands fa-windows text-info',
            str_contains(strtolower($platform ?? ''), 'mac') || str_contains(strtolower($platform ?? ''), 'ios') => 'fa-brands fa-apple text-dark',
            str_contains(strtolower($platform ?? ''), 'android') => 'fa-brands fa-android text-success',
            str_contains(strtolower($platform ?? ''), 'linux') => 'fa-brands fa-linux text-warning',
            default => 'fa fa-laptop text-secondary',
        };

        $browserIcon = match (true) {
            str_contains(strtolower($browser ?? ''), 'chrome') => 'fa-brands fa-chrome text-danger',
            str_contains(strtolower($browser ?? ''), 'firefox') => 'fa-brands fa-firefox text-warning',
            str_contains(strtolower($browser ?? ''), 'edge') => 'fa-brands fa-edge text-primary',
            str_contains(strtolower($browser ?? ''), 'safari') => 'fa-brands fa-safari text-info',
            str_contains(strtolower($browser ?? ''), 'opera') => 'fa-brands fa-opera text-danger',
            default => 'fa fa-globe text-secondary',
        };

        $deviceIcon = match (strtolower($device ?? '')) {
            'mobile' => 'fa fa-mobile-alt fa fa-mobile text-primary',
            'tablet' => 'fa fa-tablet-alt fa fa-tablet text-info',
            default  => 'fa fa-desktop text-secondary',
        };

        $html = '<div class="d-flex align-items-center flex-wrap" style="gap: 4px;">';
        if ($platform && $platform !== 'Unknown') {
            $html .= '<span class="badge badge-light border text-dark px-2 py-1" style="font-size: 11px;"><i class="' . $platformIcon . ' mr-1 me-1"></i>' . e($platform) . '</span>';
        }
        if ($browser && $browser !== 'Unknown') {
            $html .= '<span class="badge badge-light border text-dark px-2 py-1" style="font-size: 11px;"><i class="' . $browserIcon . ' mr-1 me-1"></i>' . e($browser) . '</span>';
        }
        if ($device && $device !== 'Unknown') {
            $html .= '<span class="badge badge-light border text-muted px-2 py-1" style="font-size: 10.5px;"><i class="' . $deviceIcon . ' mr-1 me-1"></i>' . e($device) . '</span>';
        }
        if (empty($html)) {
            $html = '<span class="text-muted">-</span>';
        } else {
            $html .= '</div>';
        }

        return $html;
    }

    public function delete(Request $request): JsonResponse
    {
        $selected = $request->input('selected', []);

        if (empty($selected) || !is_array($selected)) {
            return response()->json([
                'status'  => 'error',
                'message' => __('login_history.error_no_selection')
            ], 422);
        }

        $count = LoginLog::whereIn('log_id', $selected)->delete();

        return response()->json([
            'status'  => 'success',
            'message' => sprintf(__('login_history.text_deleted_count'), $count)
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        $groupId = session('user.user_group.user_group_id') ?? session('user.user_group_id');
        if ($groupId != 1 && !auth()->user()?->isSuperAdmin()) {
            return response()->json([
                'status'  => 'error',
                'message' => __('login_history.error_unauthorized')
            ], 403);
        }

        LoginLog::truncate();

        // Audit clearing action
        ActivityLog::record('delete', 'auth', 'Membersihkan seluruh histori log login user.');

        return response()->json([
            'status'  => 'success',
            'message' => __('login_history.text_cleared_success')
        ]);
    }
}

