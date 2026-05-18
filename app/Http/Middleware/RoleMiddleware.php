<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $roles = explode('/', $role);

        if (!auth()->check()) {
            abort(401);
        }

        if (!auth()->user()->roles()->whereIn('name', $roles)->exists()) {
            abort(403);
        }
        return $next($request);
    }
}
