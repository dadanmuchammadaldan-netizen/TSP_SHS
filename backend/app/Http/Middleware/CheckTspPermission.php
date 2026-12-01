<?php

namespace App\Http\Middleware;

use App\Models\User\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTspPermission
{
    public function handle(Request $request, Closure $next, string $module, string $action = 'view'): Response
    {
        $user = $request->user();

        if (! ($user instanceof User) || ! $user->hasPermission($module, $action)) {
            abort(403, "Anda tidak memiliki izin '{$action}' untuk modul '{$module}'.");
        }

        return $next($request);
    }
}
