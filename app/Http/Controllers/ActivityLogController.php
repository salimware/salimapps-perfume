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
            // Action badge
            $badgeClass = match ($log->action) {
                'login'         => 'badge-info',
                'logout'        => 'badge-secondary',
                'create'        => 'badge-success',
                'update'        => 'badge-warning',
                'delete'        => 'badge-danger',
                'config_change' => 'badge-primary',
                'status_change' => 'badge-info',
                default         => 'badge-dark',
            };

            $actionBadge = '<span class="badge ' . $badgeClass . '">' . e(ucfirst($log->action)) . '</span>';
            $moduleBadge = '<span class="badge badge-light border text-uppercase" style="font-size:11px;">' . e($log->module) . '</span>';
            $checkbox = '<input type="checkbox" name="selected[]" class="checkbox-row" value="' . $log->log_id . '">';
            $actionBtn = '<button type="button" class="btn btn-outline-info btn-xs btn-detail" data-id="' . $log->log_id . '"><i class="fa fa-eye"></i> ' . __('activity_log.btn_detail') . '</button>';

            $formattedData[] = [
                'checkbox'    => $checkbox,
                'log_id'      => $log->log_id,
                'created_at'  => $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '-',
                'username'    => '<i class="fa fa-user-circle text-muted"></i> <strong>' . e($log->username) . '</strong>',
                'module'      => $moduleBadge,
                'action'      => $actionBadge,
                'description' => '<span title="' . e($log->description) . '">' . e(\Illuminate\Support\Str::limit($log->description, 70)) . '</span>',
                'ip_address'  => '<code class="text-muted">' . e($log->ip_address ?? '-') . '</code>',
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
                'log_id'      => $log->log_id,
                'created_at'  => $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '-',
                'username'    => $log->username,
                'module'      => $log->module,
                'action'      => $log->action,
                'description' => $log->description,
                'ip_address'  => $log->ip_address,
                'user_agent'  => $log->user_agent,
                'old_values'  => $log->old_values,
                'new_values'  => $log->new_values,
            ]
        ]);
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
