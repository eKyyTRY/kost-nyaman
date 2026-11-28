<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->isPenyewa() || $user->is_active === false) {
            abort(403, 'Halaman ini hanya untuk penyewa kost.');
        }

        if ($user->penghuni === null) {
            abort(403, 'Akun ini belum terhubung ke data penghuni.');
        }

        return $next($request);
    }
}
