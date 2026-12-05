<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware untuk memastikan user memiliki role penghuni.
 * Redirect ke dashboard jika bukan penghuni.
 */
class PenghuniMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isPenghuni()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk penghuni.');
        }

        return $next($request);
    }
}

