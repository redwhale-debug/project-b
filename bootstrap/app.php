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
        // 未登入者導向登入頁面
        $middleware->redirectGuestsTo('/login');

        // 已登入者導向會員頁面
        $middleware->redirectUsersTo('/member');

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
