<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Pesanan yang tidak dibayar dalam 5 menit dibatalkan otomatis
        $middleware->web(append: [
            \App\Http\Middleware\BatalkanPesananLewatBatas::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Link verifikasi email rusak/kedaluwarsa: arahkan ke halaman kirim ulang, bukan 403 mentah.
        $exceptions->render(function (InvalidSignatureException $e, Request $request) {
            if ($request->routeIs('verification.verify')) {
                return redirect()->route('verifikasi-email.info')
                    ->with('error', 'Link verifikasi tidak valid atau sudah kedaluwarsa. Kirim ulang email verifikasi.');
            }
        });
    })->create();
