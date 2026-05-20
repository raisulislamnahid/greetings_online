<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;

class LanguageSwitcher
{
    public function handle(Request $request, Closure $next)
    {
        $locale = session('locale', 'en'); // Default to 'en' if no locale is set
        App::setLocale($locale);
        
        return $next($request);
    }
}
