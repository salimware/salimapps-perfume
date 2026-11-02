<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Permissions
{
    public function handle(Request $request, Closure $next, $permission)
    {
        $access = session('user.user_group.permissions');
        $userPermissions = json_decode($access, true);

        if (!in_array($permission, $userPermissions)) {
            return redirect()->route('error.denied');
        }

        return $next($request);
    }
}