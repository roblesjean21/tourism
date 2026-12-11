<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Enforce that the authenticated user has one of the allowed roles.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed  ...$roles
     * @return mixed
     */
    public function handle($request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please sign in to access that workspace.');
        }

        $user = Auth::user();

        if (!in_array($user->role, $roles, true)) {
            return redirect($user->dashboardRoute())
                ->with('error', 'You do not have permission to access the requested module.');
        }

        return $next($request);
    }
}
