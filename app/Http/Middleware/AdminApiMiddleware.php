<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminApiMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Accept both `Authorization` and `authorization` headers and tolerate casing/spacing.
        $auth = $request->header('Authorization') ?? $request->header('authorization');
        if (!is_string($auth)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $auth = trim($auth);
        // Expect: Bearer <token> (case-insensitive)
        if (!preg_match('/^Bearer\s+/i', $auth)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $token = trim(preg_replace('/^Bearer\s+/i', '', $auth));


        $hashed = hash('sha256', $token);

        $admin = Admin::where('api_token', $hashed)->first();
        if (!$admin) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Token can be reused; we keep it as-is.


        $request->attributes->set('admin', $admin);

        return $next($request);
    }
}

