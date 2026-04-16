<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            abort(401, 'Authentication required.');
        }

        $isAdmin = $user->roles()->where('name', 'admin')->exists();
        if (! $isAdmin) {
            abort(403, 'Admin access only.');
        }

        return $next($request);
    }
}
