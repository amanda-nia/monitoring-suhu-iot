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
        // PERBAIKAN: Format penulisan pengecualian CSRF token yang benar untuk Laravel
        $middleware->validateCsrfTokens(except: [
            'api/kirim-data-iot'
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();