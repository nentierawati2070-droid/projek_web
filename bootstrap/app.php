<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\PreventBackHistory;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'prevent-back-history' => PreventBackHistory::class,
            'json-redirect' => \App\Http\Middleware\JsonifyRedirects::class,
        ]);

        // Tamu -> halaman login admin; yang sudah login -> dashboard admin
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Sesi/CSRF kedaluwarsa di panel admin -> langsung ke halaman login dengan pesan jelas
        $exceptions->render(function (TokenMismatchException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Sesi berakhir. Silakan masuk kembali.', 'login' => route('admin.login')], 419);
            }

            if ($request->is('admin', 'admin/*')) {
                return redirect()->route('admin.login')->with('status', 'Sesi Anda telah berakhir. Silakan masuk kembali.');
            }
        });
    })->create();
