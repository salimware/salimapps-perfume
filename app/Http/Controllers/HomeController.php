<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Page;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\ActivityLog;
use App\Models\PostCategory;

class HomeController extends Controller
{
    public function index()
    {
        $breadcrumbs = [
            [
                'text'     => __('dashboard.text_home') ?: 'Beranda',
                'href'     => route('dashboard.index'),
                'icon'     => 'fa-home',
                'sparator' => '',
            ],
        ];

        // Summary Statistics
        $stats = [
            'total_posts'      => Post::count(),
            'published_posts'  => Post::where('status', 1)->count(),
            'draft_posts'      => Post::where('status', 2)->count(),
            'total_pages'      => Page::count(),
            'published_pages'  => Page::where('status', 1)->count(),
            'draft_pages'      => Page::where('status', 2)->count(),
            'total_contacts'   => Contact::count(),
            'unread_contacts'  => Contact::where('status', 0)->count(),
            'total_customers'  => Customer::count(),
            'total_categories' => PostCategory::count(),
        ];

        // Top 5 Most Viewed Articles
        $topPosts = Post::with(['user', 'categories'])
            ->orderBy('views', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Recent 5 Inquiries
        $recentContacts = Contact::latest('contact_id')
            ->take(5)
            ->get();

        // Recent 6 Audit Logs
        $recentActivities = ActivityLog::latest('log_id')
            ->take(6)
            ->get();

        // System Environment Info
        $systemInfo = [
            'laravel_version' => app()->version(),
            'php_version'     => PHP_VERSION,
            'app_env'         => config('app.env'),
            'app_debug'       => config('app.debug') ? 'Enabled' : 'Disabled',
        ];

        return view('backend.common.dashboard', [
            'title'             => __('dashboard.text_dashboard') ?: 'Dasbor Utama',
            'subtitle'          => __('dashboard.text_overview') ?: 'Ringkasan & Metrik Sistem',
            'breadcrumbs'       => $breadcrumbs,
            'stats'             => $stats,
            'top_posts'         => $topPosts,
            'recent_contacts'   => $recentContacts,
            'recent_activities' => $recentActivities,
            'system_info'       => $systemInfo,
            'active'            => 'dashboard',
        ]);
    }
}
