<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserSession
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('user')) {

            Auth::logout();

            session()->flush();

            return redirect()->route('login')->with('error', 'Session expired, please login again.');
        }

        return $next($request);
    }
}