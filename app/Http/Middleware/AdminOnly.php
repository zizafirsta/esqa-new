<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** NFR-05: halaman admin hanya untuk sesi yang sudah login admin. */
class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('is_admin')) {
            return redirect()->route('admin.login')->with('error', 'Silakan masuk sebagai admin terlebih dahulu.');
        }

        return $next($request);
    }
}
