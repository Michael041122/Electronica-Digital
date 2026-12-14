<?php

use App\Http\Middleware\PreventBackHistory;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Encabezados de Seguridad para Producción
        $middleware->web(append: [
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        // Alias de Middleware Anti-Caché para Sesión de Administrador
        $middleware->alias([
            'no-cache' => PreventBackHistory::class,
            'role' => RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->withRouting(function () {
        Route::get('/test', function () {
            return 'OK';
        });
    })
    ->create();
