<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class RefreshSessionMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user_id = Auth::user()->user_id;
            
            $user = User::with('userGroup')->where('user_id', $user_id)->first();

            session(['user' => $user->toArray()]);
        }

        return $next($request);
    }
}