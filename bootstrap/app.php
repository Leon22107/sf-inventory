<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->redirectGuestsTo('/');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
        // 1. Jika user sudah login tapi mengakses halaman yang tidak ada
        $exceptions->render(function (NotFoundHttpException $e, $request) {
            if (auth()) {
                // Simpan halaman sebelumnya
                $previous = url()->previous();

                // Tampilkan halaman custom yang auto-redirect
                return response()->view('errors.custom-404', [
                    'previous' => $previous,
                ], 404);
            }
        });

        // 2. Jika belum login dan mengakses halaman apa pun (termasuk yang tidak ada)
        $exceptions->render(function (NotFoundHttpException $e, $request) {
            if (!auth()) {
                return redirect('/')
                    ->with('error', 'Please Login First.');
            }
        });
    })->create();
