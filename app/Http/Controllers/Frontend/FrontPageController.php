<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Config;
use App\Models\Page;

class FrontPageController extends Controller
{
	public function index($slug) {
		$page = Page::where('slug', $slug)->first();

		if ($page) {
			return view('frontend.info.page', [
				'title'   	=> $page->title,
				'content' 	=> $page->content,
				'url' 		=> '/page/' . $page->slug
			]);
		}

		abort(404);
	}
}