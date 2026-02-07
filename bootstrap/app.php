<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //Dang ki middleware duoi dang router toan cuc
        // $middleware->append(App\Http\Middleware\checkOld::class);
        //Damg ki middleware cho router cu the test-age
        // $middleware->alias([
        //     'check.age' => App\Http\Middleware\checkOld::class,
        //     'check.work' => App\Http\Middleware\checkWork::class

        // ]);
        $middleware->alias([
            'admin.auth' => App\Http\Middleware\AdminAuthenticate::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();