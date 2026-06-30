<?php

namespace App\Providers;

use App\Http\Middleware\AdminApiMiddleware;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        parent::boot();
    }

    public function register(): void
    {
        parent::register();

        // no-op
    }
}

