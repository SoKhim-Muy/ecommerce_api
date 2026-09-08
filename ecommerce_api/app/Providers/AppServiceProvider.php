<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register API request logging middleware in the 'api' group if router is available
        if ($this->app->has('router')) {
            $router = $this->app->get('router');
            $router->pushMiddlewareToGroup('api', \App\Http\Middleware\LogApiRequests::class);
        }
    }
}
