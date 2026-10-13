<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: glob(base_path('routes/web/*.php')),
        api: glob(base_path('routes/api/*.php')),
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\SyncSessionAuth::class,
            // \Solveit\ProOptimization\Middleware\ElideAttributes::class,
            // \Solveit\ProOptimization\Middleware\RemoveComments::class,
            // \Solveit\ProOptimization\Middleware\CollapseWhitespace::class,
            // \Solveit\ProOptimization\Middleware\InsertDNSPrefetch::class,
        ]);

        $middleware->alias([
            'AuthCheck' => \App\Http\Middleware\AuthCheck::class,
            'LoginCheck' => \App\Http\Middleware\LoginCheck::class,
            'CheckPermission' => \App\Http\Middleware\CheckPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
