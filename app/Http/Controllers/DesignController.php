<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Config;
use App\Models\ActivityLog;
use App\Helpers\HtmlSanitizer;

class DesignController extends Controller
{
    public function index()
    {   
        $breadcrumbs[] = array(
            'text'      => __('design.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home',
            'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
        );

        $breadcrumbs[] = array(
            'text'  => __('design.text_design'),
            'icon'  => '',
            'href'  => route('design')
        );

        $data = array();
        $placeholder = Storage::url('uploads/images/no-image.png');

        $sliders = Config::getConfig('design_slider');

        if (!empty($sliders)) {
            foreach ($sliders as $slider) {
                $rawImg = $slider['image'] ?? '';
                $clean = $this->cleanImagePath($rawImg);
                if (!empty($clean) && Storage::disk('public')->exists($clean)) {
                    $image = $clean;
                    $thumb = Storage::url($clean);
                } elseif (!empty($clean)) {
                    $image = $clean;
                    $thumb = str_starts_with($clean, 'http') ? $clean : Storage::url($clean);
                } else {
                    $image = '';
                    $thumb = $placeholder;
                }

                $data['sliders'][] = array(
                    'image'         => $image,
                    'thumb'         => $thumb,
                    'title'         => $slider['title'] ?? '',
                    'description'   => $slider['description'] ?? '',
                    'url'           => $slider['url'] ?? ''
                );
            }
        } else {
            $data['sliders'] = array();
        }

        $socmeds = Config::getConfig('design_socmed');

        if (!empty($socmeds)) {
            foreach ($socmeds as $socmed) {
                $data['socmeds'][] = array(
                    'title'         => $socmed['title'],
                    'icon'          => $socmed['icon'],
                    'url'           => $socmed['url']
                );
            }
        } else {
            $data['socmeds'] = array();
        }

        $footers = Config::getConfig('design_footer');

        if (!empty($footers)) {
            foreach ($footers as $footer) {
                $data['footers'][] = array(
                    'page_id'       => $footer['page_id']
                );
            }
        } else {
            $data['footers'] = array();
        }

        $data['sections'] = Config::getSections();
        $data['menus'] = Config::getConfig('design_menu');
        $data['placeholder'] = $placeholder;

        if (!empty(Config::getConfig('design_interval'))) {
            $data['design_interval'] = Config::getConfig('design_interval');
        } else {
            $data['design_interval'] = '1000';
        }

        if (!empty(Config::getConfig('design_about_title'))) {
            $data['design_about_title'] = Config::getConfig('design_about_title');
        } else {
            $data['design_about_title'] = '';
        }

        if (!empty(Config::getConfig('design_about_content'))) {
            $data['design_about_content'] = Config::getConfig('design_about_content');
        } else {
            $data['design_about_content'] = '';
        }

        if (!empty(Config::getConfig('design_client'))) {
            $data['design_client'] = Config::getConfig('design_client');
        } else {
            $data['design_client'] = '0';
        }

        if (!empty(Config::getConfig('design_share'))) {
            $data['design_share'] = Config::getConfig('design_share');
        } else {
            $data['design_share'] = '0';
        }

        // WhatsApp Popup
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

        $data['pages'] = DB::table('pages')->select('page_id', 'title', 'slug')->where('status', '1')->get();
        
        return view('backend.setting.design', 
            [
                'title'         => __('design.text_setting'),
                'subtitle'      => __('design.text_design'),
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

        if (!$json) {
            $allowedDesignKeys = [
                'design_client',
                'design_footer',
                'design_interval',
                'design_menu',
                'design_share',
                'design_slider',
                'design_socmed',
            ];

            $designData = collect($request->all())->filter(function ($value, $key) use ($allowedDesignKeys) {
                return in_array($key, $allowedDesignKeys, true);
            })->toArray();

            if (isset($designData['design_slider']) && is_array($designData['design_slider'])) {
                foreach ($designData['design_slider'] as &$sl) {
                    if (isset($sl['image'])) {
                        $sl['image'] = $this->cleanImagePath($sl['image']);
                    }
                }
            }

            Config::saveConfig('design', $designData);

            $allowedConfigKeys = [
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

            $frontendConfigData = collect($request->all())->filter(function ($value, $key) use ($allowedConfigKeys) {
                return in_array($key, $allowedConfigKeys, true);
            })->map(function ($value) {
                return $value ?? '';
            })->toArray();

            if (!empty($frontendConfigData)) {
                Config::saveConfig('config', $frontendConfigData);
            }

            if (!empty($request->input('sections'))) {
                Config::orderSection($request->input('sections'));
            }

            ActivityLog::record('update', 'design', 'Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).');

            $json['status'] = 'success';
            $json['message'] = __('design.text_success');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('design.error_warning');
        }

        return response()->json($json, 200);
    }

    public function savesection(Request $request)
    {
        $json = array();
        $type = $request->input('design_section_type', 'html');

        if (empty($request->input('design_section_title'))) {
            $json['error']['section_title'] = __('design.error_about_title');
        }

        if ($type === 'html') {
            if (empty($request->input('design_section_content'))) {
                $json['error']['section_content'] = __('design.error_about_content');
            }
        } elseif ($type === 'cta') {
            if (empty($request->input('cta_button_text'))) {
                $json['error']['cta_button_text'] = 'Teks tombol tidak boleh kosong';
            }
            if (empty($request->input('cta_button_url'))) {
                $json['error']['cta_button_url'] = 'Link tombol tidak boleh kosong';
            }
        } elseif ($type === 'features') {
            $features = $request->input('features', []);
            if (empty($features) || !is_array($features)) {
                $json['error']['features'] = 'Minimal tambahkan 1 item fitur';
            }
        } elseif ($type === 'faq') {
            $faqItems = $request->input('faq', []);
            if (empty($faqItems) || !is_array($faqItems)) {
                $json['error']['faq'] = 'Minimal tambahkan 1 item pertanyaan & jawaban';
            }
        } elseif ($type === 'testimonials') {
            $testimonials = $request->input('testimonials', []);
            if (empty($testimonials) || !is_array($testimonials)) {
                $json['error']['testimonials'] = 'Minimal tambahkan 1 item testimoni';
            }
        } elseif ($type === 'clients') {
            $clients = $request->input('clients', []);
            if (empty($clients) || !is_array($clients)) {
                $json['error']['clients'] = 'Minimal tambahkan 1 item klien / logo';
            }
        }

        if (!$json) {
            $data = $request->all();
            $data['design_section_type'] = $type;

            if ($type === 'html') {
                $data['design_section_content'] = HtmlSanitizer::clean($request->input('design_section_content', ''));
            } elseif ($type === 'cta') {
                $data['design_section_content'] = json_encode([
                    'subtitle'    => $request->input('cta_subtitle', ''),
                    'button_text' => $request->input('cta_button_text', 'Mulai Sekarang'),
                    'button_url'  => $request->input('cta_button_url', '#'),
                    'bg_color'    => $request->input('cta_bg_color', 'primary'),
                ]);
            } elseif ($type === 'features') {
                $cleanItems = [];
                $rawFeatures = $request->input('features', []);
                if (is_array($rawFeatures)) {
                    foreach ($rawFeatures as $f) {
                        if (!empty($f['title'])) {
                            $cleanItems[] = [
                                'icon'        => !empty($f['icon']) ? strip_tags($f['icon']) : 'fa-solid fa-star',
                                'title'       => strip_tags($f['title']),
                                'description' => !empty($f['description']) ? strip_tags($f['description']) : '',
                            ];
                        }
                    }
                }
                $data['design_section_content'] = json_encode([
                    'subtitle' => $request->input('features_subtitle', ''),
                    'items'    => $cleanItems,
                ]);
            } elseif ($type === 'latest_posts') {
                $data['design_section_content'] = json_encode([
                    'subtitle'   => $request->input('posts_subtitle', ''),
                    'post_count' => (int) $request->input('posts_count', 3),
                ]);
            } elseif ($type === 'faq') {
                $cleanFaq = [];
                $rawFaq = $request->input('faq', []);
                if (is_array($rawFaq)) {
                    foreach ($rawFaq as $f) {
                        if (!empty($f['question']) && !empty($f['answer'])) {
                            $cleanFaq[] = [
                                'question' => strip_tags($f['question']),
                                'answer'   => strip_tags($f['answer']),
                            ];
                        }
                    }
                }
                $data['design_section_content'] = json_encode([
                    'subtitle' => $request->input('faq_subtitle', ''),
                    'items'    => $cleanFaq,
                ]);
            } elseif ($type === 'testimonials') {
                $cleanTestimonials = [];
                $rawTestimonials = $request->input('testimonials', []);
                if (is_array($rawTestimonials)) {
                    foreach ($rawTestimonials as $t) {
                        if (!empty($t['name']) && !empty($t['quote'])) {
                            $cleanTestimonials[] = [
                                'name'   => strip_tags($t['name']),
                                'role'   => !empty($t['role']) ? strip_tags($t['role']) : '',
                                'rating' => isset($t['rating']) ? max(1, min(5, (int) $t['rating'])) : 5,
                                'quote'  => strip_tags($t['quote']),
                            ];
                        }
                    }
                }
                $data['design_section_content'] = json_encode([
                    'subtitle' => $request->input('testimonials_subtitle', ''),
                    'items'    => $cleanTestimonials,
                ]);
            } elseif ($type === 'clients') {
                $cleanClients = [];
                $rawClients = $request->input('clients', []);
                if (is_array($rawClients)) {
                    foreach ($rawClients as $c) {
                        if (!empty($c['name']) || !empty($c['image'])) {
                            $cleanClients[] = [
                                'name'  => !empty($c['name']) ? strip_tags($c['name']) : '',
                                'image' => !empty($c['image']) ? $this->cleanImagePath(strip_tags($c['image'])) : '',
                                'url'   => !empty($c['url']) ? strip_tags($c['url']) : '#',
                            ];
                        }
                    }
                }
                $data['design_section_content'] = json_encode([
                    'subtitle' => $request->input('clients_subtitle', ''),
                    'items'    => $cleanClients,
                ]);
            }

            $sectionTitle = $request->input('design_section_title', 'Section');

            if ($request->input('section_id') == "") {
                Config::addSection($data);
                ActivityLog::record('create', 'section', 'Membuat section beranda baru "' . $sectionTitle . '" (Tipe: ' . $type . ')');
            } else {
                Config::editSection($data);
                ActivityLog::record('update', 'section', 'Memperbarui section beranda "' . $sectionTitle . '" (ID: ' . $request->input('section_id') . ', Tipe: ' . $type . ')');
            }

            $json['status'] = 'success';
            $json['message'] = __('design.text_success');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('design.error_warning');
        }

        return response()->json($json, 200);
    }

    public function getsection(Request $request)
    {
        $json = array();

        if (!empty($request->input('section_id'))) {
            $section_id = $request->input('section_id');
        } else {
            $section_id = 0;
        }

        $result = Config::getSection($section_id);

        if ($result) {
            $json['title'] = $result->section_name;
            $json['type'] = $result->section_type ?? 'html';
            $json['content'] = $result->content;
            if (in_array($json['type'], ['cta', 'features', 'latest_posts', 'faq', 'testimonials', 'clients'])) {
                $json['data'] = json_decode($result->content, true) ?: [];
            } else {
                $json['data'] = null;
            }
        } else {
            $json['title'] = '';
            $json['type'] = 'html';
            $json['content'] = '';
            $json['data'] = null;
        }

        return response()->json($json, 200);
    }

    public function deletesection(Request $request)
    {
        $json = array();

        if (!empty($request->input('section_id'))) {
            $section_id = $request->input('section_id');
        } else {
            $section_id = 0;
        }

        $result = Config::deleteSection($section_id);

        ActivityLog::record('delete', 'section', 'Menghapus section beranda ID: ' . $section_id);

        $json['status'] = 'success';
        $json['message'] = __('design.text_success');

        return response()->json($json, 200);
    }

    /**
     * Upload an image from Summernote editor to public storage instead of embedding Base64.
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('uploads/images/sections', $filename, 'public');

            return response()->json([
                'status'  => 'success',
                'url'     => Storage::url($path),
                'path'    => $path,
                'message' => 'Image uploaded successfully',
            ]);
        }

        return response()->json([
            'status'  => 'error',
            'message' => 'No image uploaded',
        ], 400);
    }
}
