<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SellerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (\auth()->check() && \auth()->user()->isSeller()) {
            return $next($request);
        }

        return redirect('/login');
    }
}
