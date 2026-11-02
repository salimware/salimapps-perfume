<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Menu;
use App\Models\Config;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */

    public function boot()
    {
        View::composer('*', function ($view) {
            $view->with('config_company', Config::getConfig('config_company'));
            $view->with('config_email', Config::getConfig('config_email'));
            $view->with('config_phone', Config::getConfig('config_phone'));
            $view->with('config_address', Config::getConfig('config_address'));
            $view->with('frontmenus', json_decode(Config::getConfig('design_menu'), true));

            $placeholder = Storage::url('uploads/images/no-image.png');
            $config_image = Config::getConfig('config_image');
            $image = !empty($config_image) ? Storage::url($config_image) : $placeholder;
            $view->with('config_image', $image);

            $config_favicon = Config::getConfig('config_favicon');
            $favicon = !empty($config_favicon) ? Storage::url($config_favicon) : $placeholder;
            $view->with('config_favicon', $favicon);

            $footers = Config::getConfig('design_footer');

            if (!empty($footers)) {
                foreach ($footers as $footer) {
                    $result = DB::table('pages')->select('page_id', 'title', 'slug')->where('page_id', $footer['page_id'])->first();
                    $apps[] = array(
                        'page_id'       => $footer['page_id'],
                        'title'         => $result->title,
                        'url'           => '/page/' . $result->slug
                    );
                }
            } else {
                $apps = array();
            }

            $view->with('service_menu', $apps);
        });

        if (Session::has('user')) {
            View::composer('*', function ($view) {
                $view->with('user', Session::get('user'));
            });
        }

        // Share menu data with sidebar view
        View::composer('backend.common.sidebar_left', function ($view) {
            $accessJson = session('user.user_group.permissions');
            $access = json_decode($accessJson, true);
            $permissions = Menu::getFilteredMenu($access);
            $view->with('menus', $permissions);
        });
    }

    /**
     * Register any application services.
     */
    public function register()
    {
        //
    }
}