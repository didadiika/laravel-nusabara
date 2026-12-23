<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // CodeIgniter tidak mengubah isi form (tidak memotong spasi, tidak mengubah "" menjadi null)
        $middleware->remove([
            \Illuminate\Foundation\Http\Middleware\TrimStrings::class,
            \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Token kedaluwarsa (halaman terbuka terlalu lama): kembali ke login, bukan halaman "419 Page Expired"
        $exceptions->respond(function ($response, $e, Request $request) {
            if ($response->getStatusCode() === 419 && ! $request->ajax()) {
                return redirect('login')->with('message', 'Sesi sudah berakhir, silakan ulangi.');
            }

            return $response;
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api', 'api/*') || $request->expectsJson(),
        );
    })->create();
