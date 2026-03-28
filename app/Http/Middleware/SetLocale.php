<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        } else {
            // Set default locale from browser or fallback to 'ar'
            $locale = $request->getPreferredLanguage(['ar', 'en']) ?? 'ar';
            App::setLocale($locale);
            Session::put('locale', $locale);
        }
        
        return $next($request);
    }
}
