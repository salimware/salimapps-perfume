<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle($request, Closure $next)
	{
	    if (!Auth::check()) {
	        return redirect('/login')->with('error', 'Anda belum login.');
	    }

	    if (Auth::user()->role !== 'admin') {
	        return redirect('/')->with('error', 'Anda tidak memiliki akses admin.');
	    }

	    return $next($request);
	}
}