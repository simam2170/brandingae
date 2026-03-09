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

    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'mitra' => \App\Http\Middleware\MitraMiddleware::class,
        ]);

        // Redirect authenticated users to their dashboard ONLY if they're trying to access
        // their own guard's login/register pages
        $middleware->redirectUsersTo(function ($request) {
            // DEBUG: Disable auto-redirect to see if this fixes the loop
    
            // If accessing admin routes and authenticated as admin
            if ($request->is('admin/*') && \Illuminate\Support\Facades\Auth::guard('admin')->check()) {
                return route('admin.dashboard');
            }

            // If accessing mitra routes and authenticated as mitra
            if ($request->is('mitra/*') && \Illuminate\Support\Facades\Auth::guard('mitra')->check()) {
                return route('mitra.dashboard');
            }

            // If accessing user routes and authenticated as user
            if ($request->is('user/*') && \Illuminate\Support\Facades\Auth::guard('web')->check()) {
                return route('user.dashboard');
            }

            // Default: redirect to home page
            return '/';
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
