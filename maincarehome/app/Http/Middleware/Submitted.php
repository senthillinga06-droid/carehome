<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class Submitted
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Cookie::get('submitted') !== null) {
            return redirect('/submited');
        }

        return $next($request);
    }
}
