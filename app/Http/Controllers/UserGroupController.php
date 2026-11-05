<?php

namespace App\Http\Controllers;

use App\Models\UserGroup;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Menu;

class UserGroupController extends Controller
{
    public function index()
    {
        $breadcrumbs = [
            [
                'text' => __('usergroup.home'),
                'href' => route('dashboard.index'),
                'icon' => 'fa-home',
            ],
            [
                'text' => __('usergroup.text_group'),
                'icon' => '',
                'href' => route('usergroup'),
            ],
        ];

        $metrics = $this->calculateMetrics();

        return view('backend.users.user_group', [
            'title'       => __('usergroup.text_group'),
            'subtitle'    => __('usergroup.text_group'),
            'breadcrumbs' => $breadcrumbs,
            'metrics'     => $metrics,
        ]);
    }

    public function getUserGroups(Request $request): JsonResponse
    {
        $params = [
            'search'           => $request->input('search.value'),
            'start'            => $request->input('start'),
            'length'           => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection'   => $request->input('order.0.dir'),
        ];

        $result = UserGroup::getDataTable($params);

        $formattedData = $result['data']->map(function ($group) {
            $encId = Crypt::encryptString((string) $group->user_group_id);

            return [
                'user_group_id'   => $group->user_group_id,
                'primary_key'     => $encId,
                'user_group_name' => $group->user_group_name,
                'users_count'     => (int) ($group->users_count ?? 0),
                'edit'            => route('usergroup.edit') . '?primary_key=' . urlencode($encId),
            ];
        });

        return response()->json([
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => $result['total'],
            'recordsFiltered' => $result['total'],
            'data'            => $formattedData,
        ]);
    }

    public function showForm(Request $request)
    {
        $data = [];
        $subtitle = __('usergroup.text_add');
        $userGroup = null;

        if (!empty($request->query('primary_key'))) {
            try {
                $primaryKey = Crypt::decryptString($request->query('primary_key'));
                $userGroup = UserGroup::where('user_group_id', $primaryKey)->first();
                $data['primary_key'] = $request->query('primary_key');
                $subtitle = __('usergroup.text_edit');
            } catch (\Throwable $e) {
                return redirect()->route('usergroup')->with('error', 'ID grup tidak valid.');
            }
        } else {
            $data['primary_key'] = "";
        }

        $breadcrumbs = [
            [
                'text' => __('usergroup.home'),
                'href' => route('dashboard.index'),
                'icon' => 'fa-home',
            ],
            [
                'text' => __('usergroup.text_group'),
                'icon' => '',
                'href' => route('usergroup'),
            ],
            [
                'text' => $subtitle,
                'icon' => '',
                'href' => '',
            ],
        ];

        if (!empty($userGroup)) {
            $data['user_group_name'] = $userGroup->user_group_name;
            $access = json_decode($userGroup->permissions, true) ?: [];
        } else {
            $data['user_group_name'] = "";
            $access = [];
        }

        $permissions = Menu::getListMenuWithAccess($access);

        return view('backend.users.user_group_form', [
            'title'       => __('usergroup.text_group'),
            'subtitle'    => $subtitle,
            'breadcrumbs' => $breadcrumbs,
            'data'        => $data,
            'permissions' => $permissions,
        ]);
    }

    public function permission(Request $request): JsonResponse
    {
        $userGroup = null;
        if (!empty($request->input('primary_key'))) {
            try {
                $primaryKey = Crypt::decryptString($request->input('primary_key'));
                $userGroup = UserGroup::where('user_group_id', $primaryKey)->first();
            } catch (\Throwable $e) {
                // Ignore decryption failure
            }
        }

        $access = !empty($userGroup) ? (json_decode($userGroup->permissions, true) ?: []) : [];
        $permissions = Menu::getListMenuWithAccess($access);

        return response()->json(['permissions' => $permissions], 200);
    }

    public function save(Request $request): JsonResponse
    {
        $json = ['error' => []];

        $groupName = trim((string) $request->input('user_group_name', ''));
        if (empty($groupName)) {
            $json['error']['name'] = __('usergroup.error_name');
        }

        $permissions = $request->input('permissions');
        if (empty($permissions) || !is_array($permissions)) {
            $json['error']['permissions'] = __('usergroup.error_access');
        }

        if (!empty($json['error'])) {
            $json['status']  = 'error';
            $json['message'] = __('usergroup.error_warning');
            return response()->json($json);
        }

        if (empty($request->input('primary_key'))) {
            $group = UserGroup::create([
                'user_group_name' => $groupName,
                'permissions'     => json_encode(array_values($permissions)),
            ]);

            ActivityLog::record('create', 'user_group', 'Menambahkan grup pengguna baru "' . $groupName . '"', [
                'id' => $group->user_group_id,
            ]);

            $primaryKey = Crypt::encryptString((string) $group->user_group_id);
        } else {
            try {
                $id = (int) Crypt::decryptString($request->input('primary_key'));
            } catch (\Throwable $e) {
                return response()->json(['status' => 'error', 'message' => 'ID grup tidak valid.'], 400);
            }

            UserGroup::where('user_group_id', $id)->update([
                'user_group_name' => $groupName,
                'permissions'     => json_encode(array_values($permissions)),
            ]);

            ActivityLog::record('update', 'user_group', 'Memperbarui grup pengguna "' . $groupName . '"', [
                'id' => $id,
            ]);

            $primaryKey = Crypt::encryptString((string) $id);
        }

        return response()->json([
            'status'      => 'success',
            'message'     => __('usergroup.text_success'),
            'primary_key' => $primaryKey,
            'metrics'     => $this->calculateMetrics(),
        ]);
    }

    public function delete(Request $request): JsonResponse
    {
        $selected = $request->input('selected');
        if (empty($selected) || !is_array($selected)) {
            return response()->json([
                'status'  => 'error',
                'message' => __('usergroup.delete_choice'),
            ], 400);
        }

        $blocked = [];
        $deleted = [];

        foreach ($selected as $val) {
            $id = null;
            if (is_numeric($val)) {
                $id = (int) $val;
            } else {
                try {
                    $id = (int) Crypt::decryptString($val);
                } catch (\Throwable $e) {
                    continue;
                }
            }

            if (!$id) continue;

            $group = UserGroup::find($id);
            if (!$group) continue;

            if ($id === 1) {
                $blocked[] = $group->user_group_name . ' (' . __('usergroup.cant_delete_admin') . ')';
                continue;
            }

            $used = UserGroup::getGroupUsed($id);
            if ($used) {
                $blocked[] = $group->user_group_name . ' (' . __('usergroup.cant_delete') . ')';
                continue;
            }

            $group->delete();
            $deleted[] = $group->user_group_name;
        }

        if (!empty($deleted)) {
            ActivityLog::record('delete', 'user_group', 'Menghapus grup pengguna: ' . implode(', ', $deleted));
        }

        if (!empty($blocked)) {
            $msg = '<strong>' . __('usergroup.cant_delete') . '</strong><ul class="mb-0 mt-1">';
            foreach ($blocked as $b) {
                $msg .= '<li>' . e($b) . '</li>';
            }
            $msg .= '</ul>';

            return response()->json([
                'status'  => empty($deleted) ? 'error' : 'warning',
                'message' => $msg,
                'metrics' => $this->calculateMetrics(),
            ]);
        }

        return response()->json([
            'status'  => 'success',
            'message' => __('usergroup.text_deleted'),
            'metrics' => $this->calculateMetrics(),
        ]);
    }

    public function getMetrics(): JsonResponse
    {
        $metrics = $this->calculateMetrics();

        return response()->json([
            'status'        => 'success',
            'metrics'       => $metrics,
            'total_groups'  => $metrics['total_groups'],
            'total_members' => $metrics['total_members'],
        ]);
    }

    private function calculateMetrics(): array
    {
        $totalGroups  = UserGroup::count();
        $totalMembers = User::count();

        return [
            'total_groups'  => $totalGroups,
            'total_members' => $totalMembers,
        ];
    }
}
