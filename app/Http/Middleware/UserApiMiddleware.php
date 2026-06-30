<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserApiMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Accept both Authorization and authorization headers.
        $auth = $request->header('Authorization') ?? $request->header('authorization');
        if (!is_string($auth)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $auth = trim($auth);

        // Expect: Bearer <token>
        if (!preg_match('/^Bearer\s+/i', $auth)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $token = trim(preg_replace('/^Bearer\s+/i', '', $auth));

        // In this project, user token is stored as remember_token = sha256($token)
        $user = User::where('remember_token', hash('sha256', $token))->first();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $request->attributes->set('user', $user);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}

