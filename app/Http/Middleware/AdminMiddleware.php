<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('web');

        if (! $user) {
            return redirect()->route('admin.login');
        }

        if (! $user->is_admin) {
            abort(403, 'Akses ditolak. Hanya administrator resmi yang diizinkan.');
        }

        return $next($request);
    }
}
