<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Config;
use App\Models\Page;
use SEO;

class FrontPageController extends Controller
{
	public function index($slug) {
		$page = Page::where('slug', $slug)->first();

		if ($page) {
			$seoTitle = !empty($page->meta_title) ? $page->meta_title : $page->title;
			$seoDesc = !empty($page->meta_description) ? $page->meta_description : substr(strip_tags($page->content), 0, 160);
			$seoImage = !empty($page->og_image) ? Storage::url($page->og_image) : (!empty($page->image) ? Storage::url($page->image) : asset('storage/' . Config::getConfig('config_image')));

			SEO::setTitle($seoTitle);
			SEO::setDescription($seoDesc);
			SEO::opengraph()->setUrl(url('/page/' . $page->slug));
			SEO::addImages($seoImage);

			if (!empty($page->meta_keywords)) {
				$keywords = array_map('trim', explode(',', $page->meta_keywords));
				SEO::metatags()->addKeyword($keywords);
			}

			return view('frontend.info.page', [
				'title'   	=> $page->title,
				'content' 	=> $page->content,
				'url' 		=> '/page/' . $page->slug
			]);
		}

		abort(404);
	}
}
