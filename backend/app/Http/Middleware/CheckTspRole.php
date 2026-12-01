<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTspRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! isset($user->role_tsp)) {
            abort(403, 'Akses ditolak. Akun tidak memiliki peran internal TSP.');
        }

        if (! empty($roles) && ! in_array($user->role_tsp, $roles, true)) {
            abort(403, 'Akses ditolak untuk peran Anda.');
        }

        return $next($request);
    }
}
