<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class Pass
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('pass')) {
            return redirect('/');
        }

        return $next($request);
    }
}
