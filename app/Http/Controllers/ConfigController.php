<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Models\Config;
use App\Models\ActivityLog;

class ConfigController extends Controller
{
    public function index()
    {   
        $breadcrumbs[] = array(
            'text'      => __('config.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home',
            'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
        );

        $breadcrumbs[] = array(
            'text'  => __('config.text_config'),
            'icon'  => '',
            'href'  => route('config')
        );

        $data = array();

        if (!empty(Config::getConfig('config_company'))) {
            $data['config_company'] = Config::getConfig('config_company');
        } else {
            $data['config_company'] = '';
        }

        if (!empty(Config::getConfig('config_phone'))) {
            $data['config_phone'] = Config::getConfig('config_phone');
        } else {
            $data['config_phone'] = '';
        }

        if (!empty(Config::getConfig('config_email'))) {
            $data['config_email'] = Config::getConfig('config_email');
        } else {
            $data['config_email'] = '';
        }

        if (!empty(Config::getConfig('config_address'))) {
            $data['config_address'] = Config::getConfig('config_address');
        } else {
            $data['config_address'] = '';
        }

        if (!empty(Config::getConfig('config_description'))) {
            $data['config_description'] = Config::getConfig('config_description');
        } else {
            $data['config_description'] = '';
        }

        $placeholder = Storage::url('uploads/images/no-image.png');
        $config_image = Config::getConfig('config_image');
        $config_navbar_logo = Config::getConfig('config_navbar_logo');
        $config_favicon = Config::getConfig('config_favicon');

        $resolveUrl = function ($val) use ($placeholder) {
            if (empty($val) || str_contains($val, 'no-image.png')) {
                return $placeholder;
            }
            if (str_starts_with($val, 'http://') || str_starts_with($val, 'https://') || str_starts_with($val, '/storage/')) {
                return $val;
            }
            if (str_starts_with($val, 'storage/')) {
                return '/' . $val;
            }
            return Storage::url($val);
        };

        if (!empty($config_image)) {
            $data['config_image'] = $config_image;
            $data['thumb'] = $resolveUrl($config_image);
        } else {
            $data['config_image'] = "";
            $data['thumb'] = $placeholder;
        }

        if (!empty($config_navbar_logo)) {
            $data['config_navbar_logo'] = $config_navbar_logo;
            $data['thumb_navbar_logo'] = $resolveUrl($config_navbar_logo);
        } else {
            $data['config_navbar_logo'] = "";
            $data['thumb_navbar_logo'] = $placeholder;
        }

        if (!empty($config_favicon)) {
            $data['config_favicon'] = $config_favicon;
            $data['favicon'] = $resolveUrl($config_favicon);
        } else {
            $data['config_favicon'] = "";
            $data['favicon'] = $placeholder;
        }

        $data['placeholder'] = $placeholder;

        if (!empty(Config::getConfig('config_email_engine'))) {
            $data['config_email_engine'] = Config::getConfig('config_email_engine');
        } else {
            $data['config_email_engine'] = '';
        }

        if (!empty(Config::getConfig('config_email_host'))) {
            $data['config_email_host'] = Config::getConfig('config_email_host');
        } else {
            $data['config_email_host'] = '';
        }

        if (!empty(Config::getConfig('config_email_port'))) {
            $data['config_email_port'] = Config::getConfig('config_email_port');
        } else {
            $data['config_email_port'] = '';
        }

        if (!empty(Config::getConfig('config_email_username'))) {
            $data['config_email_username'] = Config::getConfig('config_email_username');
        } else {
            $data['config_email_username'] = '';
        }

        if (!empty(Config::getConfig('config_email_password'))) {
            $data['config_email_password'] = Config::getConfig('config_email_password');
        } else {
            $data['config_email_password'] = '';
        }

        if (!empty(Config::getConfig('config_email_encryption'))) {
            $data['config_email_encryption'] = Config::getConfig('config_email_encryption');
        } else {
            $data['config_email_encryption'] = '';
        }

        if (!empty(Config::getConfig('config_email_address'))) {
            $data['config_email_address'] = Config::getConfig('config_email_address');
        } else {
            $data['config_email_address'] = '';
        }

        if (!empty(Config::getConfig('config_email_sender'))) {
            $data['config_email_sender'] = Config::getConfig('config_email_sender');
        } else {
            $data['config_email_sender'] = '';
        }

        // Cloudflare Turnstile Captcha
        $turnstile_status = Config::getConfig('config_turnstile_status');
        $data['config_turnstile_status'] = ($turnstile_status !== null && $turnstile_status !== '') ? $turnstile_status : '0';
        $data['config_turnstile_site_key'] = Config::getConfig('config_turnstile_site_key') ?? '';
        $data['config_turnstile_secret_key'] = Config::getConfig('config_turnstile_secret_key') ?? '';

        // Analytics & Custom Scripts
        $data['config_ga_id'] = Config::getConfig('config_ga_id') ?? '';
        $data['config_custom_head'] = Config::getConfig('config_custom_head') ?? '';
        $data['config_custom_body'] = Config::getConfig('config_custom_body') ?? '';

        // WhatsApp Floating Popup Widget
        $whatsapp_status = Config::getConfig('config_whatsapp_status');
        $data['config_whatsapp_status'] = ($whatsapp_status !== null && $whatsapp_status !== '') ? $whatsapp_status : '0';
        $data['config_whatsapp_phone'] = Config::getConfig('config_whatsapp_phone') ?? '';
        $data['config_whatsapp_title'] = Config::getConfig('config_whatsapp_title') ?? 'Customer Support';
        $data['config_whatsapp_description'] = Config::getConfig('config_whatsapp_description') ?? 'Halo! Ada yang bisa kami bantu?';
        $data['config_whatsapp_message'] = Config::getConfig('config_whatsapp_message') ?? 'Halo Admin, saya tertarik dengan informasi di website.';
        $data['config_whatsapp_position'] = Config::getConfig('config_whatsapp_position') ?? 'right';

        // Announcement Bar
        $announcement_status = Config::getConfig('config_announcement_status');
        $data['config_announcement_status'] = ($announcement_status !== null && $announcement_status !== '') ? $announcement_status : '0';
        $data['config_announcement_text'] = Config::getConfig('config_announcement_text') ?? '';
        $data['config_announcement_link'] = Config::getConfig('config_announcement_link') ?? '';
        $data['config_announcement_link_text'] = Config::getConfig('config_announcement_link_text') ?? 'Pelajari Selengkapnya';
        $data['config_announcement_bg'] = Config::getConfig('config_announcement_bg') ?? '#0d6efd';
        $data['config_announcement_color'] = Config::getConfig('config_announcement_color') ?? '#ffffff';

        // Cookie Consent GDPR
        $cookie_status = Config::getConfig('config_cookie_consent_status');
        $data['config_cookie_consent_status'] = ($cookie_status !== null && $cookie_status !== '') ? $cookie_status : '0';
        $data['config_cookie_consent_text'] = Config::getConfig('config_cookie_consent_text') ?? 'Kami menggunakan cookie untuk memastikan Anda mendapatkan pengalaman terbaik di situs web kami.';
        $data['config_cookie_consent_btn'] = Config::getConfig('config_cookie_consent_btn') ?? 'Saya Setuju';
        $data['config_cookie_consent_policy_url'] = Config::getConfig('config_cookie_consent_policy_url') ?? '';
        $data['config_cookie_consent_policy_text'] = Config::getConfig('config_cookie_consent_policy_text') ?? 'Kebijakan Privasi';

        return view('backend.setting.config', 
            [
                'title'         => __('config.text_setting'),
                'subtitle'      => __('config.text_config'),
                'breadcrumbs'   => $breadcrumbs,
                'data'          => $data
            ]
        );
    }

    protected function cleanImagePath(?string $image): string
    {
        if (empty($image)) {
            return '';
        }
        $clean = preg_replace('#^https?://[^/]+/#', '', $image);
        $clean = ltrim(preg_replace('#^/?storage/#', '', $clean), '/');
        return $clean;
    }

    public function save(Request $request)
    {
        $json = array();

        if (empty($request->input('config_company'))) {
            $json['error']['company'] = __('config.error_company');
        }

        if (!$json) {
            $allowedKeys = [
                'config_company',
                'config_phone',
                'config_email',
                'config_address',
                'config_description',
                'config_image',
                'config_navbar_logo',
                'config_favicon',
                'config_email_engine',
                'config_email_host',
                'config_email_port',
                'config_email_username',
                'config_email_password',
                'config_email_encryption',
                'config_email_address',
                'config_email_sender',
                'config_turnstile_status',
                'config_turnstile_site_key',
                'config_turnstile_secret_key',
                'config_ga_id',
                'config_custom_head',
                'config_custom_body',
                'config_whatsapp_status',
                'config_whatsapp_phone',
                'config_whatsapp_title',
                'config_whatsapp_description',
                'config_whatsapp_message',
                'config_whatsapp_position',
                'config_announcement_status',
                'config_announcement_text',
                'config_announcement_link',
                'config_announcement_link_text',
                'config_announcement_bg',
                'config_announcement_color',
                'config_cookie_consent_status',
                'config_cookie_consent_text',
                'config_cookie_consent_btn',
                'config_cookie_consent_policy_url',
                'config_cookie_consent_policy_text',
            ];

            $configData = collect($request->all())->filter(function ($value, $key) use ($allowedKeys) {
                return in_array($key, $allowedKeys, true);
            })->map(function ($value, $key) {
                if (in_array($key, ['config_image', 'config_navbar_logo', 'config_favicon'], true)) {
                    return $this->cleanImagePath($value);
                }
                return $value ?? '';
            })->toArray();

            Config::saveConfig('config', $configData);

            ActivityLog::record('config_change', 'config', 'Memperbarui konfigurasi sistem website.');

            $json['status'] = 'success';
            $json['message'] = __('config.text_success');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('config.error_warning');
        }

        return response()->json($json, 200);
    }

    public function sendmail(Request $request)
    {
        $json = array();

        if (empty($request->input('receiver'))) {
            $json['error']['receiver'] = __('config.error_receiver');
        }

        if (empty($request->input('message'))) {
            $json['error']['message'] = __('config.error_message');
        }

        if (!$json) {
            try {
                $email = $request->input('receiver');
                $subject = $request->input('subject', 'Default Subject');
                $messageBody = $request->input('message', 'Fill default email');

                Mail::raw($messageBody, function ($message) use ($email, $subject) {
                    $message->to($email)->subject($subject);
                });

                $json['status'] = 'success';
                $json['message'] = __('config.text_success_send');
            } catch (\Exception $e) {
                $json['status'] = 'error';
                $json['message'] = __('config.error_send') . $e->getMessage();
            }
        } else {
            $json['status'] = 'error';
            $json['message'] = __('config.error_warning');
        }

        return response()->json($json, 200);
    }
}
