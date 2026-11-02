<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LocalizationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $supportedLocales = ['id', 'en'];

        if ($request->hasSession() && session()->has('locale')) {
            $locale = session('locale');
            if (in_array($locale, $supportedLocales, true)) {
                App::setLocale($locale);
            }
        }

        return $next($request);
    }
}

