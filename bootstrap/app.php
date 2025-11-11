<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php', // PASTIKAN INI ADA
        commands: __DIR__.'/../routes/console.php',
        // health: '/up', // Di Laravel 12 mungkin sudah berbeda
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Untuk CORS, biasanya sudah handled otomatis
        // Tapi kita bisa tambahkan custom jika perlu

        $middleware->api(prepend: [
            // \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        $middleware->alias([
            // 'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,
        ]);

        // Global middleware untuk CORS
        $middleware->append(\Illuminate\Http\Middleware\HandleCors::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
