<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Allows the request through only for admin users.
 *
 * Admins are users with users.is_superuser = 1 (the same column the
 * former EasyPanel admin used).
 */
class AllowOnlyAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->is_superuser) {
            return $next($request);
        }

        abort(403);
    }
}
