<?php

use App\Http\Middleware\AdminAccess;
use App\Http\Middleware\PartnerAccess;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\ResolveCurrency;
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
        // Redirigir invitados a /acceso cuando intenten acceder a rutas protegidas
        $middleware->redirectGuestsTo('/acceso');

        $middleware->web(append: [
            ResolveCurrency::class,
        ]);

        // Exclude external payment callbacks from CSRF verification
        $middleware->validateCsrfTokens(except: [
            'webhooks/*',
            'payment/izipay/callback',
        ]);

        // Usar nuestro middleware personalizado para redirección por roles
        $middleware->alias([
            'guest' => RedirectIfAuthenticated::class,
            'admin.access' => AdminAccess::class,
            'partner.access' => PartnerAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
