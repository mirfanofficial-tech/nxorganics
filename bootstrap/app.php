<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Self-heal: package caches built on a development machine list dev-only providers (laravel/pail, sail,
// collision) that a production install (composer install --no-dev) does not contain, which crashes the
// site with 'Class "...PailServiceProvider" not found'. If such a stale cache is found, delete it so
// Laravel rebuilds it from the packages that are really installed.
(function () {
    $dev = [
        'Laravel\\\\Pail\\\\' => 'Laravel\\Pail\\PailServiceProvider',
        'Laravel\\\\Sail\\\\' => 'Laravel\\Sail\\SailServiceProvider',
        'NunoMaduro\\\\Collision\\\\' => 'NunoMaduro\\Collision\\Adapters\\Laravel\\CollisionServiceProvider',
    ];
    foreach (['packages.php', 'services.php'] as $file) {
        $path = __DIR__.'/cache/'.$file;
        $text = is_file($path) ? @file_get_contents($path) : false;
        if ($text === false) continue;
        foreach ($dev as $needle => $class) {
            if (str_contains($text, $needle) && !class_exists($class)) {
                @unlink(__DIR__.'/cache/packages.php');
                @unlink(__DIR__.'/cache/services.php');
                return;
            }
        }
    }
})();

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Setup routes must work before the DB/session tables exist, so they skip the web group.
            \Illuminate\Support\Facades\Route::middleware([])->group(base_path('routes/setup.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Behind cPanel / Cloudflare / load balancers the app must trust X-Forwarded-Proto, otherwise an
        // https site builds http:// image and asset links that browsers block as mixed content.
        $middleware->trustProxies(at: '*');
        // Payment gateways POST the customer back from another site, so no CSRF token / session cookie can be present.
        // The response is verified by its signature instead.
        $middleware->validateCsrfTokens(except: ['payment/*/return']);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
