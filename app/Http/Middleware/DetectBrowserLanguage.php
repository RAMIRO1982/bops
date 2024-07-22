<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;

class DetectBrowserLanguage
{
    public function handle(Request $request, $next)
    {
        $lang = auth()->check() ? auth()->user()->locale : config('app.locale');
        $preferredLanguage = substr($lang, 0, 2);
        app()->setLocale($preferredLanguage);

        return $next($request);
    }
}
