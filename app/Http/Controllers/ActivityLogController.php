<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ActivityLogController extends Controller
{
    public function index()
    {
        $breadcrumbs = [
            [
                'text'      => __('config.text_home'),
                'href'      => route('dashboard.index'),
                'icon'      => 'fa-home',
                'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
            ],
            [
                'text'      => __('activity_log.text_title'),
                'icon'      => '',
                'href'      => route('activity-log')
            ]
        ];

        $modules = ActivityLog::distinct()->pluck('module')->filter()->values();
        $actions = ActivityLog::distinct()->pluck('action')->filter()->values();

        return view('backend.setting.activity_log', [
            'title'       => __('activity_log.text_title'),
            'subtitle'    => __('activity_log.text_subtitle'),
            'breadcrumbs' => $breadcrumbs,
            'modules'     => $modules,
            'actions'     => $actions,
        ]);
    }

    public function getDataTable(Request $request): JsonResponse
    {
        $result = ActivityLog::getDataTable($request);

        $formattedData = [];
        foreach ($result['data'] as $log) {
            $actionBadge = $this->renderActionBadge($log->action);
            $moduleBadge = $this->renderModuleBadge($log->module);

            // Perfectly aligned user row
            $userCell = '<div class="d-inline-flex align-items-center" style="white-space: nowrap;">'
                . '<span class="avatar-icon mr-2 me-2 text-primary" style="font-size: 16px; line-height: 1; display: inline-flex; align-items: center;">'
                . '<i class="fa fa-user-circle"></i>'
                . '</span>'
                . '<span class="font-bold text-dark" style="font-weight: 600; font-size: 13px;">' . e($log->username) . '</span>'
                . '</div>';

            $dateCell = '<span class="text-nowrap text-secondary" style="font-size: 12.5px;"><i class="fa fa-clock-o text-muted mr-1 me-1"></i>' . ($log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '-') . '</span>';
            $ipCell = '<span class="badge badge-light border text-monospace text-dark px-2 py-1" style="font-size: 11.5px; font-family: monospace;">' . e($log->ip_address ?? '-') . '</span>';
            $checkbox = '<input type="checkbox" name="selected[]" class="checkbox-row form-check-input" value="' . $log->log_id . '">';
            $actionBtn = '<button type="button" class="btn btn-outline-info btn-xs btn-detail" data-id="' . $log->log_id . '"><i class="fa fa-eye"></i> ' . __('activity_log.btn_detail') . '</button>';

            $formattedData[] = [
                'checkbox'    => $checkbox,
                'log_id'      => '<span class="badge badge-light border font-monospace text-muted">#' . $log->log_id . '</span>',
                'created_at'  => $dateCell,
                'username'    => $userCell,
                'module'      => $moduleBadge,
                'action'      => $actionBadge,
                'description' => '<span title="' . e($log->description) . '" style="line-height: 1.4; display: inline-block;">' . e(\Illuminate\Support\Str::limit($log->description, 70)) . '</span>',
                'ip_address'  => $ipCell,
                'actions'     => $actionBtn,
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
        $log = ActivityLog::find($id);

        if (!$log) {
            return response()->json(['status' => 'error', 'message' => __('activity_log.error_not_found')], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => [
                'log_id'       => $log->log_id,
                'created_at'   => $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '-',
                'username'     => $log->username,
                'module'       => $log->module,
                'module_badge' => $this->renderModuleBadge($log->module),
                'action'       => $log->action,
                'action_badge' => $this->renderActionBadge($log->action),
                'description'  => $log->description,
                'ip_address'   => $log->ip_address,
                'user_agent'   => $log->user_agent,
                'old_values'   => $log->old_values,
                'new_values'   => $log->new_values,
            ]
        ]);
    }

    /**
     * Render vibrant, high-contrast module badges with icons.
     */
    protected function renderModuleBadge(string $module): string
    {
        return match ($module) {
            'auth'         => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #4f46e5; font-size: 11px; font-weight: 600; letter-spacing: 0.5px;"><i class="fa fa-shield mr-1 me-1"></i> AUTH</span>',
            'config'       => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #0284c7; font-size: 11px; font-weight: 600; letter-spacing: 0.5px;"><i class="fa fa-cog mr-1 me-1"></i> CONFIG</span>',
            'page'         => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #059669; font-size: 11px; font-weight: 600; letter-spacing: 0.5px;"><i class="fa fa-file-text mr-1 me-1"></i> PAGE</span>',
            'post'         => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #d97706; font-size: 11px; font-weight: 600; letter-spacing: 0.5px;"><i class="fa fa-newspaper mr-1 me-1"></i> POST</span>',
            'section'      => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #7c3aed; font-size: 11px; font-weight: 600; letter-spacing: 0.5px;"><i class="fa fa-th-large mr-1 me-1"></i> SECTION</span>',
            'contact'      => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #0d9488; font-size: 11px; font-weight: 600; letter-spacing: 0.5px;"><i class="fa fa-envelope mr-1 me-1"></i> CONTACT</span>',
            'activity_log' => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #475569; font-size: 11px; font-weight: 600; letter-spacing: 0.5px;"><i class="fa fa-history mr-1 me-1"></i> LOG</span>',
            default        => '<span class="badge text-white bg-dark px-2 py-1 shadow-sm" style="font-size: 11px; font-weight: 600;">' . e(strtoupper($module)) . '</span>',
        };
    }

    /**
     * Render vibrant, high-contrast action badges with icons.
     */
    protected function renderActionBadge(string $action): string
    {
        return match ($action) {
            'login'         => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #2563eb; font-size: 11px;"><i class="fa fa-sign-in mr-1 me-1"></i> Login</span>',
            'logout'        => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #64748b; font-size: 11px;"><i class="fa fa-sign-out mr-1 me-1"></i> Logout</span>',
            'create'        => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #16a34a; font-size: 11px;"><i class="fa fa-plus-circle mr-1 me-1"></i> Create</span>',
            'update'        => '<span class="badge text-dark px-2 py-1 shadow-sm" style="background-color: #facc15; font-size: 11px;"><i class="fa fa-pencil mr-1 me-1"></i> Update</span>',
            'delete'        => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #dc2626; font-size: 11px;"><i class="fa fa-trash mr-1 me-1"></i> Delete</span>',
            'config_change' => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #0891b2; font-size: 11px;"><i class="fa fa-sliders mr-1 me-1"></i> Config</span>',
            'status_change' => '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #0284c7; font-size: 11px;"><i class="fa fa-refresh mr-1 me-1"></i> Status</span>',
            default         => '<span class="badge badge-secondary px-2 py-1 shadow-sm" style="font-size: 11px;">' . e(ucfirst($action)) . '</span>',
        };
    }

    public function delete(Request $request): JsonResponse
    {
        $selected = $request->input('selected', []);

        if (empty($selected) || !is_array($selected)) {
            return response()->json([
                'status'  => 'error',
                'message' => __('activity_log.error_no_selection')
            ], 422);
        }

        $count = ActivityLog::whereIn('log_id', $selected)->delete();

        return response()->json([
            'status'  => 'success',
            'message' => sprintf(__('activity_log.text_deleted_count'), $count)
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        $groupId = session('user.user_group.user_group_id') ?? session('user.user_group_id');
        if ($groupId != 1 && !auth()->user()?->isSuperAdmin()) {
            return response()->json([
                'status'  => 'error',
                'message' => __('activity_log.error_unauthorized')
            ], 403);
        }

        ActivityLog::truncate();

        // Log this action itself
        ActivityLog::record('delete', 'activity_log', 'Membersihkan seluruh log aktivitas.');

        return response()->json([
            'status'  => 'success',
            'message' => __('activity_log.text_cleared_success')
        ]);
    }
}

