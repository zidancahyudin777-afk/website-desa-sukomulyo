<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            SecurityHeaders::class,
        ]);

        $middleware->alias([
            'admin' => AdminMiddleware::class,
        ]);

        $middleware->redirectGuestsTo(fn (Request $request) => ($request->is('warga') || $request->is('warga/*'))
            ? route('warga.login')
            : route('admin.login'));

        $middleware->redirectUsersTo(fn (Request $request) => ($request->is('warga') || $request->is('warga/*'))
            ? route('warga.riwayat')
            : route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            $pesan = 'Total ukuran seluruh berkas yang diunggah terlalu besar untuk diproses server. Mohon perkecil ukuran berkas (maksimal 2 MB per berkas, total maksimal 6 MB) lalu unggah kembali.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $pesan], 413);
            }

            $tujuan = url()->previous() ?: route('esurat.index');

            return redirect($tujuan)->withErrors(['berkas_total' => $pesan]);
        });
    })->create();
