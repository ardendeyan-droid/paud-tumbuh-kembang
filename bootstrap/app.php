<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckRole;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Mendaftarkan alias middleware 'role' & pastikan dijalankan setelah session/auth
        $middleware->alias([
            'role' => CheckRole::class,
        ]);

        $middleware->appendToPriorityList(
            AuthenticatesRequests::class,
            CheckRole::class
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();