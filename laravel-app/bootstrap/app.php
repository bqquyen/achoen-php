<?php

use App\Http\Middleware\EnsureAccountEligible;
use App\Rules\WholeVnd;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php')
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['account.eligible' => EnsureAccountEligible::class]);
        $middleware->trimStrings(except: WholeVnd::FIELDS);
        $middleware->redirectUsersTo(fn () => route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {})
    ->create();
