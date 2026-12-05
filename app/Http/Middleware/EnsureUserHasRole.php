<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if (! $user->is_active) {
            return response()->json([
                'message' => 'Account is inactive. Contact support.',
            ], 403);
        }

        if (! empty($roles) && ! $user->hasRole(...$roles)) {
            return response()->json([
                'message' => 'Forbidden for your role.',
            ], 403);
        }

        return $next($request);
    }
}