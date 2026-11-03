<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Config;
use App\Models\ActivityLog;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard.index');
        }

        return view('backend.common.login', 
            [
                'title'     => 'Login',
                'powered'   => sprintf(__('login.text_powered'), Config::getConfig('config_company'), date('Y', time()))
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
            $user = User::with('userGroup')->where('email', $request->input('username'))->first();

            if ($user && Hash::check($request->input('password'), $user->password)) {
                Auth::login($user, true);

                // Session::save();
                session(['user' => $user->toArray()]);

                ActivityLog::record('login', 'auth', 'Pengguna "' . $user->username . '" berhasil login.');
                
                $json['status'] = 'success';
                $json['message'] = __('login.text_success');
                $json['session'] = session()->all();
                $json['redirect'] = route('dashboard.index');
            } else {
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
        if (auth()->check()) {
            ActivityLog::record('logout', 'auth', 'Pengguna "' . (auth()->user()->username ?? auth()->user()->email) . '" melakukan logout.');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

}