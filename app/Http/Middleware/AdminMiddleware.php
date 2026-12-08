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

	    // Panel admin dipakai juga oleh staf outlet (scoped per lokasi) dan gudang.
	    // Pembatasan menu/route tetap dilakukan oleh middleware permission.
	    $allowedRoles = ['admin', 'owner', 'superadmin', 'staff'];

	    if (!in_array((string) Auth::user()->role, $allowedRoles, true)) {
	        return redirect('/')->with('error', 'Anda tidak memiliki akses admin.');
	    }

	    return $next($request);
	}
}