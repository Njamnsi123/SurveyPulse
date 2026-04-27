<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Not logged in
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        $userRole = Auth::user()->role ?? 'user';

        // Role is allowed — continue
        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        // Role not allowed
        if ($request->expectsJson()) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        // Admin hitting a user-only page — send to admin dashboard
        if ($userRole === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Anything else — hard 403
        abort(403, 'Unauthorized access.');
    }
}