<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LocaleController extends Controller
{
    /**
     * Switch application locale stored in session.
     *
     * @param string $locale
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function switch(string $locale, Request $request)
    {
        $supportedLocales = ['id', 'en'];

        if (in_array($locale, $supportedLocales, true)) {
            session(['locale' => $locale]);
            App::setLocale($locale);
        }

        return redirect()->back();
    }
}

