<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (!$user || !$user->active) {
            abort(403);
        }

        if ($user->role === User::ROLE_ADMIN) {
            return $next($request);
        }

        if (!$roles || $user->hasRole($roles)) {
            return $next($request);
        }

        abort(403);
    }
}
