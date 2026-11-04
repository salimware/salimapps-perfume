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

                $placeholder = Storage::url('uploads/images/navbar-logo.png');
                $rawConfigImage = Config::getConfig('config_image');
                if (!empty($rawConfigImage) && !str_contains($rawConfigImage, 'no-image.png')) {
                    if (str_starts_with($rawConfigImage, 'http://') || str_starts_with($rawConfigImage, 'https://') || str_starts_with($rawConfigImage, '/storage/')) {
                        $image = $rawConfigImage;
                    } elseif (str_starts_with($rawConfigImage, 'storage/')) {
                        $image = '/' . $rawConfigImage;
                    } else {
                        $image = Storage::url($rawConfigImage);
                    }
                } else {
                    $image = $placeholder;
                }
                $view->with('config_image', $image);

                $rawConfigNavbarLogo = Config::getConfig('config_navbar_logo');
                if (!empty($rawConfigNavbarLogo) && !str_contains($rawConfigNavbarLogo, 'no-image.png')) {
                    if (str_starts_with($rawConfigNavbarLogo, 'http://') || str_starts_with($rawConfigNavbarLogo, 'https://') || str_starts_with($rawConfigNavbarLogo, '/storage/')) {
                        $navbarLogo = $rawConfigNavbarLogo;
                    } elseif (str_starts_with($rawConfigNavbarLogo, 'storage/')) {
                        $navbarLogo = '/' . $rawConfigNavbarLogo;
                    } else {
                        $navbarLogo = Storage::url($rawConfigNavbarLogo);
                    }
                } else {
                    $navbarLogo = $image;
                }
                $view->with('config_navbar_logo', $navbarLogo);

                $rawConfigFavicon = Config::getConfig('config_favicon');
                if (!empty($rawConfigFavicon) && !str_contains($rawConfigFavicon, 'no-image.png')) {
                    if (str_starts_with($rawConfigFavicon, 'http://') || str_starts_with($rawConfigFavicon, 'https://') || str_starts_with($rawConfigFavicon, '/storage/')) {
                        $favicon = $rawConfigFavicon;
                    } elseif (str_starts_with($rawConfigFavicon, 'storage/')) {
                        $favicon = '/' . $rawConfigFavicon;
                    } else {
                        $favicon = Storage::url($rawConfigFavicon);
                    }
                } else {
                    $favicon = $placeholder;
                }
                $view->with('config_favicon', $favicon);

                // WhatsApp popup config
                $view->with('config_whatsapp_status', Config::getConfig('config_whatsapp_status') ?? '0');
                $view->with('config_whatsapp_phone', Config::getConfig('config_whatsapp_phone') ?? '');
                $view->with('config_whatsapp_title', Config::getConfig('config_whatsapp_title') ?? 'Customer Support');
                $view->with('config_whatsapp_description', Config::getConfig('config_whatsapp_description') ?? 'Halo! Ada yang bisa kami bantu?');
                $view->with('config_whatsapp_message', Config::getConfig('config_whatsapp_message') ?? 'Halo Admin, saya tertarik dengan informasi di website.');
                $view->with('config_whatsapp_position', Config::getConfig('config_whatsapp_position') ?? 'right');

                // Announcement bar config
                $view->with('config_announcement_status', Config::getConfig('config_announcement_status') ?? '0');
                $view->with('config_announcement_text', Config::getConfig('config_announcement_text') ?? '');
                $view->with('config_announcement_link', Config::getConfig('config_announcement_link') ?? '');
                $view->with('config_announcement_link_text', Config::getConfig('config_announcement_link_text') ?? 'Pelajari Selengkapnya');
                $view->with('config_announcement_bg', Config::getConfig('config_announcement_bg') ?? '#0d6efd');
                $view->with('config_announcement_color', Config::getConfig('config_announcement_color') ?? '#ffffff');

                // Cookie consent config
                $view->with('config_cookie_consent_status', Config::getConfig('config_cookie_consent_status') ?? '0');
                $view->with('config_cookie_consent_text', Config::getConfig('config_cookie_consent_text') ?? 'Kami menggunakan cookie untuk memastikan Anda mendapatkan pengalaman terbaik di situs web kami.');
                $view->with('config_cookie_consent_btn', Config::getConfig('config_cookie_consent_btn') ?? 'Saya Setuju');
                $view->with('config_cookie_consent_policy_url', Config::getConfig('config_cookie_consent_policy_url') ?? '');
                $view->with('config_cookie_consent_policy_text', Config::getConfig('config_cookie_consent_policy_text') ?? 'Kebijakan Privasi');

                // Cloudflare Turnstile config
                $view->with('config_turnstile_status', Config::getConfig('config_turnstile_status') ?? '0');
                $view->with('config_turnstile_site_key', Config::getConfig('config_turnstile_site_key') ?? '');

                // Analytics & Custom Scripts
                $view->with('config_ga_id', Config::getConfig('config_ga_id') ?? '');
                $view->with('config_custom_head', Config::getConfig('config_custom_head') ?? '');
                $view->with('config_custom_body', Config::getConfig('config_custom_body') ?? '');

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
                    'config_image'   => Storage::url('uploads/images/navbar-logo.png'),
                    'config_favicon' => Storage::url('uploads/images/no-image.png'),
                    'service_menu'   => [],
                    'config_whatsapp_status'      => '0',
                    'config_whatsapp_phone'       => '',
                    'config_whatsapp_title'       => 'Customer Support',
                    'config_whatsapp_description' => 'Halo! Ada yang bisa kami bantu?',
                    'config_whatsapp_message'     => 'Halo Admin, saya tertarik dengan informasi di website.',
                    'config_whatsapp_position'    => 'right',
                    'config_announcement_status'  => '0',
                    'config_announcement_text'    => '',
                    'config_announcement_link'    => '',
                    'config_announcement_link_text' => 'Pelajari Selengkapnya',
                    'config_announcement_bg'      => '#0d6efd',
                    'config_announcement_color'   => '#ffffff',
                    'config_cookie_consent_status' => '0',
                    'config_cookie_consent_text'  => 'Kami menggunakan cookie untuk memastikan Anda mendapatkan pengalaman terbaik di situs web kami.',
                    'config_cookie_consent_btn'   => 'Saya Setuju',
                    'config_cookie_consent_policy_url' => '',
                    'config_cookie_consent_policy_text' => 'Kebijakan Privasi',
                    'config_turnstile_status'   => '0',
                    'config_turnstile_site_key' => '',
                    'config_ga_id'              => '',
                    'config_custom_head'        => '',
                    'config_custom_body'        => '',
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

        // Share notification data with admin header
        View::composer('backend.common.header', function ($view) {
            try {
                $unreadContactsCount = \App\Models\Contact::where('status', 0)->count();
                $recentContacts = \App\Models\Contact::where('status', 0)->latest('contact_id')->take(5)->get();
                $recentLogs = \App\Models\ActivityLog::latest('log_id')->take(5)->get();

                $view->with('header_unread_contacts_count', $unreadContactsCount);
                $view->with('header_recent_contacts', $recentContacts);
                $view->with('header_recent_logs', $recentLogs);
            } catch (\Throwable $e) {
                $view->with('header_unread_contacts_count', 0);
                $view->with('header_recent_contacts', collect());
                $view->with('header_recent_logs', collect());
            }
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
