<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    protected $addHttpCookie = true;

    protected $except = [
        // Add API routes exempted from CSRF as needed.
        // For now keep all admin forms protected with CSRF.
    ];
}
