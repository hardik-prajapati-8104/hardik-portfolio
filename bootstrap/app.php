<?php

use App\Http\Middleware\EnsureAdminIsActive;
use App\Http\Middleware\HandleRedirects;
use App\Http\Middleware\LogCrawlerHits;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__.'/../routes/web.php',
            __DIR__.'/../routes/admin.php',
        ],
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'active' => EnsureAdminIsActive::class,
        ]);

        // records visits by search / AI crawlers for Admin → LLMO Management → Crawler monitoring
        $middleware->appendToGroup('web', LogCrawlerHits::class);

        // Admin → Redirect Management: applies redirects to public GET/HEAD requests and logs hits and 404s
        $middleware->appendToGroup('web', HandleRedirects::class);

        // Guests hitting an admin page are sent to the admin sign-in form...
        $middleware->redirectGuestsTo(fn (Request $request) => route('login'));

        // ...and an already signed-in admin who opens /admin/login (or forgot/reset password)
        // goes to the admin panel instead of the public home page ("/").
        $middleware->redirectUsersTo(fn (Request $request) => $request->user()?->can('dashboard.view')
            ? route('admin.dashboard')
            : route('admin.profile.show'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
