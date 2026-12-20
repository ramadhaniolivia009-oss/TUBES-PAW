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
        $internalRoles = (array) config('moods_user.internal_roles', ['admin', 'kasir']);

        if (!$user || !in_array($user->role, $internalRoles, true) || (int) $user->is_active !== 1) {
            abort(403, 'Akses ditolak: akun Anda tidak diizinkan mengakses web internal admin.');
        }

        return $next($request);
    }
}