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
        // Nécessaire pour fermer les autres sessions après un changement de mot de passe
        $middleware->authenticateSessions();
        $middleware->web(append: [\App\Http\Middleware\DeconnecterCompteInactif::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
