<?php

namespace App\Providers;

use App\Services\GreetingService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // The "Request Injection" mistake from the Octane docs:
        // a singleton that keeps a copy of the request.
        $this->app->singleton(GreetingService::class, function ($app) {
            return new GreetingService($app['request']);
        });
    }

    public function boot(): void
    {
        //
    }
}
