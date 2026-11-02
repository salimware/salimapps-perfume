<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Helpers\Menu;
use App\Models\Config;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            try {
                $view->with('config_company', Config::getConfig('config_company'));
                $view->with('config_email', Config::getConfig('config_email'));
                $view->with('config_phone', Config::getConfig('config_phone'));
                $view->with('config_address', Config::getConfig('config_address'));
                $view->with('frontmenus', json_decode(Config::getConfig('design_menu') ?? '', true) ?: []);

                $placeholder = Storage::url('uploads/images/no-image.png');
                $config_image = Config::getConfig('config_image');
                $image = !empty($config_image) ? Storage::url($config_image) : $placeholder;
                $view->with('config_image', $image);

                $config_favicon = Config::getConfig('config_favicon');
                $favicon = !empty($config_favicon) ? Storage::url($config_favicon) : $placeholder;
                $view->with('config_favicon', $favicon);

                // WhatsApp popup config
                $view->with('config_whatsapp_status', Config::getConfig('config_whatsapp_status') ?? '0');
                $view->with('config_whatsapp_phone', Config::getConfig('config_whatsapp_phone') ?? '');
                $view->with('config_whatsapp_title', Config::getConfig('config_whatsapp_title') ?? 'Customer Support');
                $view->with('config_whatsapp_description', Config::getConfig('config_whatsapp_description') ?? 'Halo! Ada yang bisa kami bantu?');
                $view->with('config_whatsapp_message', Config::getConfig('config_whatsapp_message') ?? 'Halo Admin, saya tertarik dengan informasi di website.');
                $view->with('config_whatsapp_position', Config::getConfig('config_whatsapp_position') ?? 'right');

                $footers = Config::getConfig('design_footer');
                $apps = [];

                if (!empty($footers) && is_array($footers)) {
                    foreach ($footers as $footer) {
                        if (isset($footer['page_id'])) {
                            $result = DB::table('pages')->select('page_id', 'title', 'slug')->where('page_id', $footer['page_id'])->first();
                            if ($result) {
                                $apps[] = [
                                    'page_id' => $footer['page_id'],
                                    'title'   => $result->title,
                                    'url'     => '/page/' . $result->slug,
                                ];
                            }
                        }
                    }
                }

                $view->with('service_menu', $apps);
            } catch (\Throwable $e) {
                // Fallbacks if table/connection not available during initial commands
                $view->with([
                    'config_company' => '',
                    'config_email'   => '',
                    'config_phone'   => '',
                    'config_address' => '',
                    'frontmenus'     => [],
                    'config_image'   => Storage::url('uploads/images/no-image.png'),
                    'config_favicon' => Storage::url('uploads/images/no-image.png'),
                    'service_menu'   => [],
                    'config_whatsapp_status'      => '0',
                    'config_whatsapp_phone'       => '',
                    'config_whatsapp_title'       => 'Customer Support',
                    'config_whatsapp_description' => 'Halo! Ada yang bisa kami bantu?',
                    'config_whatsapp_message'     => 'Halo Admin, saya tertarik dengan informasi di website.',
                    'config_whatsapp_position'    => 'right',
                ]);
            }

            if (Session::has('user')) {
                $view->with('user', Session::get('user'));
            }
        });

        // Share menu data with sidebar view
        View::composer('backend.common.sidebar_left', function ($view) {
            $accessJson = session('user.user_group.permissions');
            $access = json_decode($accessJson ?? '', true) ?: [];
            $permissions = Menu::getFilteredMenu($access);
            $view->with('menus', $permissions);
        });
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
}
