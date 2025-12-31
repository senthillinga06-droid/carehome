<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'submited' => \App\Http\Middleware\Submitted::class,
            'pass' => \App\Http\Middleware\Pass::class,
            'is_login' => \App\Http\Middleware\Login::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
