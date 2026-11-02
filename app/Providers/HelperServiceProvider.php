<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Helpers\Menu;

class HelperServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('Menu', function ($app) {
            return new Menu();
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
