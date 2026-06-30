<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DebugAdminDashboardMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $has = session()->has('admin_id');

        Log::warning('DebugAdminDashboardMiddleware: session admin_id present? '.($has ? 'yes' : 'no'), [
            'path' => $request->path(),
            'session_admin_id' => session()->get('admin_id'),
        ]);

        return $next($request);
    }
}

