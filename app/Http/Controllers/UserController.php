<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserGroup;
use App\Helpers\Cryptography;

class UserController extends Controller
{
    public function index()
    {
        $data['breadcrumbs'] = array();
        
        $breadcrumbs[] = array(
            'text'      => __('user.home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home',
            'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
        );

        $breadcrumbs[] = array(
            'text'  => __('user.user_list'),
            'icon'  => '',
            'href'  => route('users')
        );

        return view('backend.users.user', 
            [
                'title'         => __('user.users'),
                'subtitle'      => __('user.user_list'),
                'breadcrumbs'   => $breadcrumbs
            ]
        );
    }

    public function getUsers(Request $request)
    {
        $params = [
            'search' => $request->input('search.value'),
            'start' => $request->input('start'),
            'length' => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection' => $request->input('order.0.dir'),
        ];

        $result = User::getDataTable($params);

        $formattedData = $result['data']->map(function ($user) {
            if (!empty($user->image)) {
                $image = Storage::url($user->image);
            } else {
                $image = Storage::url('uploads/images/no-image.png');
            }

            return [
                'user_id'           => $user->user_id,
                'image'             => $image,
                'user_name'         => $user->user_name,
                'email'             => $user->email,
                'phone'             => $user->phone,
                'user_group_name'   => $user->user_group_name,
                'status'            => $user->status,
                'edit'              => 'users/edit?primary_key=' . Crypt::encryptString($user->user_id)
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

        if (!empty($request->query('primary_key'))) {
            $primary_key = Crypt::decryptString($request->query('primary_key'));
            $user = User::where('user_id', $primary_key)->first();
            $data['primary_key'] = $request->query('primary_key');
            $subtitle = __('user.text_edit');
        } else {
            $data['primary_key'] = "";
            $subtitle = __('user.text_add');
        }

        $breadcrumbs[] = array(
            'text'      => __('user.home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home'
        );

        $breadcrumbs[] = array(
            'text'  => __('user.user_list'),
            'icon'  => '',
            'href'  => route('users')
        );

        $breadcrumbs[] = array(
            'text'  => $subtitle,
            'icon'  => '',
            'href'  => ''
        );

        $placeholder = Storage::url('uploads/images/no-image.png');

        if (!empty($user)) {
            $data['user_name'] = $user['user_name'];
        } else {
            $data['user_name'] = "";
        }

        if (!empty($user)) {
            $data['full_name'] = $user['full_name'];
        } else {
            $data['full_name'] = "";
        }

        if (!empty($user)) {
            $data['email'] = $user['email'];
        } else {
            $data['email'] = "";
        }

        if (!empty($user)) {
            $data['phone'] = $user['phone'];
        } else {
            $data['phone'] = "";
        }

        if (!empty($user)) {
            $data['user_group_id'] = $user['user_group_id'];
        } else {
            $data['user_group_id'] = "0";
        }

        if (!empty($user)) {
            $data['status'] = $user['status'];
        } else {
            $data['status'] = 1;
        }

        if (!empty($user)) {
            $data['image'] = $user['image'];
            $data['thumb'] = !empty($user['image']) ? Storage::url($user['image']) : $placeholder;
        } else {
            $data['image'] = "";
            $data['thumb'] = $placeholder;
        }

        $data['usergroups'] = UserGroup::all();
        $data['placeholder'] = $placeholder;

        return view('backend.users.user_form', 
            [
                'title'         => __('user.user_list'),
                'subtitle'      => $subtitle,
                'breadcrumbs'   => $breadcrumbs,
                'data'          => $data
            ]
        );
    }

    public function save(Request $request)
    {
        $json = array();

        if (!empty($request->input('primary_key'))) {
            $user_id = Crypt::decryptString($request->input('primary_key'));
        } else {
            $user_id = 0;
        }

        if (empty($request->input('user_name'))) {
            $json['error']['username'] = __('user.error_username');
        }   elseif (preg_match('/\s/', $request->input('user_name'))) {
            $json['error']['username'] = __('user.error_username_space');
        } else {
            if ($user_id > 0) {
                if (User::where('user_name', $request->input('user_name'))->where('user_id', '!=', $user_id)->exists()) {
                    $json['error']['username'] = __('user.error_username_used');
                }
            } else {
                if (User::where('user_name', $request->input('user_name'))->exists()) {
                    $json['error']['username'] = __('user.error_username_used');
                }
            }
        }

        if (empty($request->input('full_name'))) {
            $json['error']['fullname'] = __('user.error_fullname');
        }

        if (empty($request->input('email'))) {
            $json['error']['email'] = __('user.error_email_required');
        } elseif (!filter_var($request->input('email'), FILTER_VALIDATE_EMAIL)) {
            $json['error']['email'] = __('user.error_email_invalid');
        } else {
            if ($user_id > 0) {
                if (User::where('email', $request->input('email'))->where('user_id', '!=', $user_id)->exists()) {
                    $json['error']['email'] = __('user.error_email_used');
                }
            } else {
                if (User::where('email', $request->input('email'))->exists()) {
                    $json['error']['email'] = __('user.error_email_used');
                }
            }
        }

        if (!empty($request->input('password'))) {
            if ($request->input('confirm') != $request->input('password')) {
                $json['error']['confirm'] = __('user.error_confirm');
            }
        }

        if (null !== $request->input('user_group_id')) {
            if ($request->input('user_group_id') == 0) {
                $json['error']['usergroup'] = __('user.select_group');
            }

            $user_group_id = $request->input('user_group_id');
        } else {
            $user_group_id = session('user')['user_group_id'];
        }

        if (null !== $request->input('status')) {
            $status = $request->input('status');
        } else {
            $status = session('user')['status'];
        }

        if (!$json) {
            if (empty($request->input('primary_key'))) {
                if (empty($request->input('password'))) {
                    $password = "1234567890";
                } else {
                    $password = $request->input('password');
                }

                User::create([
                    'user_name'     => $request->input('user_name'),
                    'full_name'     => $request->input('full_name'),
                    'email'         => $request->input('email'),
                    'phone'         => $request->input('phone'),
                    'user_group_id' => $user_group_id,
                    'status'        => $status,
                    'role'          => 'admin',
                    'image'         => $request->input('image'),
                    'password'      => Hash::make($password)
                ]);    
            } else {
                if (empty($request->input('password'))) {
                    User::where('user_id', Crypt::decryptString($request->input('primary_key')))->update([
                        'full_name'     => $request->input('full_name'),
                        'email'         => $request->input('email'),
                        'phone'         => $request->input('phone'),
                        'user_group_id' => $user_group_id,
                        'status'        => $status,
                        'image'         => $request->input('image')
                    ]);
                } else {
                    User::where('user_id', Crypt::decryptString($request->input('primary_key')))->update([
                        'full_name'     => $request->input('full_name'),
                        'email'         => $request->input('email'),
                        'phone'         => $request->input('phone'),
                        'user_group_id' => $user_group_id,
                        'status'        => $status,
                        'image'         => $request->input('image'),
                        'password'      => Hash::make($request->input('password'))
                    ]);
                }
            }
            
            $json['status'] = 'success';
            $json['message'] = __('user.success_save');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('user.msg_warning');
        }

        return response()->json($json, 200);
    }

    public function delete(Request $request)
    {
        $json = array();
        $message = "<h5>" . __('user.cant_delete') . "</h5>";
        $message .= "<ul>";
        $used = "";

        if (null == $request->input('selected')) {
            $json['warning'] = __('user.delete_choice');
        }

        if (!$json) {
            foreach ($request->input('selected') as $value) {
                $user = User::getDataUsed($value);

                if ($user) $used .= "<li>" . $user . "</li>";
                else User::where('user_id', $value)->delete();
            }
            
            $message .= "</ul>";

            if (!empty($used)) {
                $json['status'] = 'error';
                $json['message'] = $message;
            } else {
                $json['status'] = 'success';
                $json['message'] = __('user.success_save');
            }
        } else {
            $json['status'] = 'error';
            $json['message'] = __('user.msg_warning');
        }

        return response()->json($json, 200);
    }

    public function profile(Request $request)
    {
        $data = array();

        $user = User::where('user_id', session('user')['user_id'])->first();

        $breadcrumbs[] = array(
            'text'      => __('user.home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home'
        );

        $breadcrumbs[] = array(
            'text'  => __('user.user_profile'),
            'icon'  => '',
            'href'  => route('profile')
        );

        $breadcrumbs[] = array(
            'text'  => __('user.detail_profile'),
            'icon'  => '',
            'href'  => ''
        );

        $placeholder = Storage::url('uploads/images/no-image.png');

        $data['primary_key'] = Crypt::encryptString(session('user')['user_id']);

        if (!empty($user)) {
            $data['user_name'] = $user['user_name'];
        } else {
            $data['user_name'] = "";
        }

        if (!empty($user)) {
            $data['full_name'] = $user['full_name'];
        } else {
            $data['full_name'] = "";
        }

        if (!empty($user)) {
            $data['email'] = $user['email'];
        } else {
            $data['email'] = "";
        }

        if (!empty($user)) {
            $data['phone'] = $user['phone'];
        } else {
            $data['phone'] = "";
        }

        if (!empty($user)) {
            $data['image'] = $user['image'];
            $data['thumb'] = !empty($user['image']) ? Storage::url($user['image']) : $placeholder;
        } else {
            $data['image'] = "";
            $data['thumb'] = $placeholder;
        }

        $data['placeholder'] = $placeholder;

        return view('backend.users.profile', 
            [
                'title'         => __('user.user_profile'),
                'subtitle'      => __('user.detail_profile'),
                'breadcrumbs'   => $breadcrumbs,
                'data'          => $data
            ]
        );
    }
}