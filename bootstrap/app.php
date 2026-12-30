<?php

use App\Http\Middleware\RequireRecentOidcLogin;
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
        // The OIDC provider POSTs a logout_token here server-to-server, so it
        // cannot carry a CSRF token or a Sec-Fetch-Site header.
        $middleware->preventRequestForgery(except: [
            'auth/backchannel-logout',
        ]);

        $middleware->web(append: RequireRecentOidcLogin::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
