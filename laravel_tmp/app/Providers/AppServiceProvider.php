<?php

namespace App\Providers;

use App\Console\Commands\LegacyRouteListCommand;
use App\Console\Commands\SafeDbShowCommand;
use Illuminate\Database\Console\ShowCommand as BaseShowCommand;
use Illuminate\Foundation\Console\RouteListCommand as BaseRouteListCommand;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(BaseShowCommand::class, function () {
            return new SafeDbShowCommand();
        });

        $this->app->singleton(BaseRouteListCommand::class, function ($app) {
            return new LegacyRouteListCommand($app['router']);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
