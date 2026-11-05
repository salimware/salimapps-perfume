<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Permissions
{
    public function handle(Request $request, Closure $next, $permission)
    {
        $groupId = session('user.user_group.user_group_id') ?? session('user.user_group_id');
        if ($groupId == 1) {
            return $next($request);
        }

        $access = session('user.user_group.permissions');
        $userPermissions = json_decode($access, true);

        if (!is_array($userPermissions)) {
            return redirect()->route('error.denied');
        }

        $perms = explode('|', $permission);
        $hasPerm = false;
        foreach ($perms as $p) {
            if (in_array(trim($p), $userPermissions)) {
                $hasPerm = true;
                break;
            }
        }

        if (!$hasPerm) {
            return redirect()->route('error.denied');
        }

        return $next($request);
    }
}
