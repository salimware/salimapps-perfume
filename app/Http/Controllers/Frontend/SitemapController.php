<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $pages = Page::where('status', '1')->orderBy('updated_at', 'desc')->get();
        $posts = Post::where('status', '1')->orderBy('updated_at', 'desc')->get();

        $content = view('frontend.sitemap', [
            'pages' => $pages,
            'posts' => $posts,
        ])->render();

        return response($content, 200)
            ->header('Content-Type', 'text/xml; charset=utf-8');
    }
}

