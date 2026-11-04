<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Config;
use App\Models\ActivityLog;
use App\Models\LoginLog;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard.index');
        }

        $rawImage = Config::getConfig('config_image');
        $fallback = Storage::url('uploads/images/navbar-logo.png');

        if (!empty($rawImage) && !str_contains($rawImage, 'no-image.png')) {
            if (str_starts_with($rawImage, 'http://') || str_starts_with($rawImage, 'https://') || str_starts_with($rawImage, '/storage/')) {
                $config_image = $rawImage;
            } elseif (str_starts_with($rawImage, 'storage/')) {
                $config_image = '/' . $rawImage;
            } else {
                $config_image = Storage::url($rawImage);
            }
        } else {
            $config_image = $fallback;
        }

        return view('backend.common.login', 
            [
                'title'         => __('login.text_login'),
                'config_image'  => $config_image,
                'powered'       => sprintf(__('login.text_powered'), Config::getConfig('config_company') ?: 'SalimApps', date('Y', time()))
            ]
        );
    }

    public function login(Request $request)
    {
        $json = array();

        if (empty($request->input('username'))) {
            $json['error']['username'] = __('login.error_username');
        }

        if (empty($request->input('password'))) {
            $json['error']['password'] = __('login.error_password');
        }

        if (!$json) {
            $inputUser = $request->input('username');
            $user = User::with('userGroup')
                ->where('email', $inputUser)
                ->orWhere('user_name', $inputUser)
                ->first();

            if ($user && Hash::check($request->input('password'), $user->password)) {
                Auth::login($user, true);

                session(['user' => $user->toArray()]);

                LoginLog::record('success', $user->user_name ?? $user->email, $user->user_id, __('login_history.msg_login_success'), $request);
                
                $json['status'] = 'success';
                $json['message'] = __('login.text_success');
                $json['session'] = session()->all();
                $json['redirect'] = route('dashboard.index');
            } else {
                $reason = $user ? __('login_history.msg_invalid_password') : __('login_history.msg_user_not_found');
                LoginLog::record('failed', $inputUser, $user?->user_id, $reason, $request);

                $json['status'] = 'error';
                $json['message'] = __('login.error_login');
            }
        } else {
            $json['status'] = 'error';
            $json['message'] = __('login.error_warning');
        }

        return response()->json($json, 200);
    }

    public function logout(Request $request)
    {
        $username = auth()->user()->user_name ?? auth()->user()->email ?? session('user.user_name') ?? session('user.username') ?? 'Unknown';
        $userId = auth()->id() ?? session('user.user_id');

        LoginLog::record('logout', $username, $userId, __('login_history.msg_logout'), $request);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

}
