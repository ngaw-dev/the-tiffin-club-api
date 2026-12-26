<?php

use App\Http\Middleware\ClerkAuthentication;
use App\Http\Middleware\SimulatedTime;
use App\Http\Middleware\StaffEmailMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Edge nginx terminates TLS and proxies to 127.0.0.1:${APP_PORT}; trust it so
        // generated URLs/cookies see the original https scheme/host.
        $middleware->trustProxies(at: '*');
        $middleware->api(prepend: [SimulatedTime::class]);
        $middleware->throttleApi();
        $middleware->alias([
            'clerk.auth' => ClerkAuthentication::class,
            'staff.email' => StaffEmailMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
