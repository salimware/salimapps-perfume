<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class GuestMiddleware
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && (Auth::user()->role === 'guest' || Auth::user()->role === 'admin')) {
            return $next($request);
        }

        return redirect('/login')->with('error', 'You do not have guest access.');
    }
}