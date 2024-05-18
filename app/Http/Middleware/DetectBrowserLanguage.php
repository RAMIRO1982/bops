<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;

class DetectBrowserLanguage
{
    public function handle(Request $request, $next)
    {
        $lang = $request->server('HTTP_ACCEPT_LANGUAGE') ?? config('app.locale.default');
        $preferredLanguage = substr($lang, 0, 2);
        app()->setLocale($preferredLanguage);

        return $next($request);
    }
}
