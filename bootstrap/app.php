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
    ->withMiddleware(function (Middleware $middleware): void {
        //
        //Global middleware
        $middleware->append([
            \App\Http\Middleware\PromotionMW::class
        ]);
        
        //Group middleware
        $middleware->group('Group',[
            \App\Http\Middleware\Middleware1::class,
            \App\Http\Middleware\Middleware2::class
        ]);

        //Route middleware
        $middleware->alias([
            'maintenance' => \App\Http\Middleware\DownForMaintenanceMW::class,
            'sessionUserAccount' => \App\Http\Middleware\SessionUserMW::class,
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
