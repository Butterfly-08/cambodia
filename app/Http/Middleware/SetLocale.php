<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('temple.locales', ['en', 'ta', 'km']);
        $locale = $request->session()->get('locale');

        if (! in_array($locale, $supported, true) && $request->user()) {
            $locale = $request->user()->preferred_locale;
        }

        if (! in_array($locale, $supported, true)) {
            $locale = config('app.locale', 'en');
        }

        app()->setLocale($locale);

        return $next($request);
    }
}

