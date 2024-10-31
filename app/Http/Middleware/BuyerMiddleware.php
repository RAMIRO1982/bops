<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BuyerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (\auth()->check() && \auth()->user()->isBuyer()) {
            return $next($request);
        }

        return redirect('/login');
    }
}
