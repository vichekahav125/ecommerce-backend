<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DebugAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $has = session()->has('admin_id');
        Log::warning('DebugAdminMiddleware: admin_id present? '.($has ? 'yes' : 'no'), [
            'path' => $request->path(),
            'session_admin_id' => session()->get('admin_id'),
        ]);

        return $next($request);
    }
}

