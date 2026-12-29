<?php

use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', api: __DIR__.'/../routes/api.php', apiPrefix: '', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {
        // Behind HTTPS on a server. Empty means that no proxy is trusted.
        $middleware->trustProxies(at: env('TRUSTED_PROXIES', []));
        $middleware->web(prepend: [SetLocale::class, SecurityHeaders::class]);
        $middleware->api(prepend: [SecurityHeaders::class]);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.articles.index'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash(['current_password', 'password', 'password_confirmation', 'submission_token']);
        $exceptions->respond(fn ($response) => SecurityHeaders::decorate($response, request()));
    })->create();
