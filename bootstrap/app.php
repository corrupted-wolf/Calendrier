<?php

use App\Http\Middleware\PreventSelfAccountManagement;
use App\Http\Middleware\SetLocale;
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
        // La langue de session est appliquée à toutes les routes web.
        $middleware->web(append: [SetLocale::class]);
        $middleware->alias([
            'prevent-self-account-management' => PreventSelfAccountManagement::class,
        ]);
        // Centralise les destinations après connexion ou lorsqu'un visiteur est refusé.
        $middleware->redirectGuestsTo(
            static fn (Request $request): string => route('connexion')
        );
        $middleware->redirectUsersTo(
            static fn (Request $request): string => route('evenements.index')
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
