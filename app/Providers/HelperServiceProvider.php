<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Helpers\Menu;

class HelperServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('Menu', function ($app) {
            return new Menu();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
