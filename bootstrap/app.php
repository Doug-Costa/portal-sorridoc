<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->statefulApi();
        
        $middleware->alias([
            'cors' => \App\Http\Middleware\CorsMiddleware::class,
            'auth.api' => \App\Http\Middleware\ApiAuthMiddleware::class,
            'auth.admin' => \App\Http\Middleware\AdminAuthMiddleware::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            '/login',
            '/empresa/login',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
