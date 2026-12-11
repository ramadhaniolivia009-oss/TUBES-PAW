<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInternalAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || $user->role !== 'admin' || (int)$user->is_active !== 1) {
            abort(403, 'Akses ditolak: customer tidak diizinkan mengakses web internal admin.');
        }

        return $next($request);
    }
}