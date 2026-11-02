<?php

namespace App\Http\Controllers;

use App\Models\UserGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Menu;

class UserGroupController extends Controller
{
    public function index()
    {
        $data['breadcrumbs'] = array();
        
        $breadcrumbs[] = array(
            'text'      => __('usergroup.home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home'
        );

        $breadcrumbs[] = array(
            'text'  => __('usergroup.text_group'),
            'icon'  => '',
            'href'  => route('usergroup')
        );

        return view('backend.users.user_group', 
            [
                'title'         => __('usergroup.text_group'),
                'subtitle'      => __('usergroup.text_group'),
                'breadcrumbs'   => $breadcrumbs
            ]
        );
    }

    public function getUserGroups(Request $request)
    {
        $params = [
            'search' => $request->input('search.value'),
            'start' => $request->input('start'),
            'length' => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection' => $request->input('order.0.dir'),
        ];

        $result = UserGroup::getDataTable($params);

        $formattedData = $result['data']->map(function ($user) {
            return [
                'user_group_id' 	=> $user->user_group_id,
                'user_group_name' 	=> $user->user_group_name,
                'edit'              => 'usergroup/edit?primary_key=' . Crypt::encryptString($user->user_group_id)
            ];
        });

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $result['total'],
            'recordsFiltered' => $result['total'],
            'data' => $formattedData,
        ]);
    }

    public function showForm(Request $request)
    {
        $data = array();
        
        $breadcrumbs[] = array(
            'text'      => __('usergroup.home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home'
        );

        $breadcrumbs[] = array(
            'text'  => __('usergroup.text_group'),
            'icon'  => '',
            'href'  => route('usergroup')
        );

        $breadcrumbs[] = array(
            'text'  => __('usergroup.text_edit'),
            'icon'  => '',
            'href'  => ''
        );

        if (!empty($request->query('primary_key'))) {
            $primary_key = Crypt::decryptString($request->query('primary_key'));
            $userGroup = UserGroup::where('user_group_id', $primary_key)->first();
            $data['primary_key'] = $request->query('primary_key');
        } else {
            $data['primary_key'] = "";
        }

        if (!empty($userGroup)) {
            $data['user_group_name'] = $userGroup['user_group_name'];
            $access = json_decode($userGroup['permissions']);
        } else {
            $data['user_group_name'] = "";
            $access = [];
        }

        $permissions = Menu::getListMenuWithAccess($access);

        return view('backend.users.user_group_form', 
            [
                'title'         => __('usergroup.text_group'),
                'subtitle'      => __('usergroup.text_edit'),
                'breadcrumbs'   => $breadcrumbs,
                'data'          => $data,
                'permissions'   => $permissions,
            ]
        );
    }

    public function permission(Request $request)
    {
        if (!empty($request->input('primary_key'))) {
            $primary_key = Crypt::decryptString($request->input('primary_key'));
            $userGroup = UserGroup::where('user_group_id', $primary_key)->first();
        } else {
            $userGroup = [];
        }

        if (!empty($userGroup)) {
            $access = json_decode($userGroup['permissions']);
        } else {
            $access = [];
        }

        $permissions = Menu::getListMenuWithAccess($access);

        return response()->json(array('permissions' => $permissions), 200);
    }

    public function save(Request $request)
    {
        $json = array();

        if (empty($request->input('user_group_name'))) {
            $json['error']['name'] = __('usergroup.error_name');
        }

        if (null == $request->input('permissions')) {
            $json['error']['permissions'] = __('usergroup.error_access');
        }

        if (!$json) {
            if (empty($request->input('primary_key'))) {
                UserGroup::create([
                    'user_group_name'   => $request->input('user_group_name'),
                    'permissions'       => json_encode($request->input('permissions'))
                ]);    
            } else {
                UserGroup::where('user_group_id', Crypt::decryptString($request->input('primary_key')))->update([
                    'user_group_name' => $request->input('user_group_name'),
                    'permissions'     => json_encode($request->input('permissions')),
                ]);
            }
            
            $json['status'] = 'success';
            $json['message'] = __('usergroup.text_success');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('usergroup.error_warning');
        }

        return response()->json($json, 200);
    }

    public function delete(Request $request)
    {
        $json = array();
        $message = "<h5>" . __('usergroup.cant_delete') . "</h5>";
        $message .= "<ul>";
        $used = "";

        if (null == $request->input('selected')) {
            $json['warning'] = __('usergroup.delete_choice');
        }

        if (!$json) {
            foreach ($request->input('selected') as $value) {
                $user = UserGroup::getGroupUsed($value);

                if ($user) $used .= "<li>" . $user . "</li>";
                else UserGroup::where('user_group_id', $value)->delete();
            }
            
            $message .= "</ul>";

            if (!empty($used)) {
                $json['status'] = 'error';
                $json['message'] = $message;
            } else {
                $json['status'] = 'success';
                $json['message'] = __('usergroup.text_deleted');
            }
        } else {
            $json['status'] = 'error';
            $json['message'] = __('usergroup.error_warning');
        }

        return response()->json($json, 200);
    }
}
