<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Config;
use App\Models\Post;
use App\Models\PostCategory;
use SEO;

class FrontPostController extends Controller
{
	public function index($slug) {
		$post = Post::leftJoin('users', 'users.user_id', '=', 'posts.user_id')
		->where('posts.slug', $slug)
		->select('posts.*', 'users.full_name')
		->first();

		if ($post) {
			// Increment view counter with anti-spam session check
			$sessionKey = 'viewed_post_' . $post->post_id;
			if (!session()->has($sessionKey)) {
				DB::table('posts')->where('post_id', $post->post_id)->increment('views');
				session()->put($sessionKey, now()->timestamp);
				$post->views = (int) $post->views + 1;
			}

			$results = DB::table('post_tags')
			->join('post_category', 'post_category.post_category_id', '=', 'post_tags.post_category_id')
			->select('post_category.*')
			->where('post_tags.post_id', $post->post_id)->get();

			$tags = array();

			$seoTitle = !empty($post->meta_title) ? $post->meta_title : $post->title;
			$seoDesc = !empty($post->meta_description) ? $post->meta_description : substr(strip_tags($post->content), 0, 160);
			$seoImage = !empty($post->og_image) ? Storage::url($post->og_image) : (!empty($post->image) ? asset('storage/' . $post->image) : asset('storage/' . Config::getConfig('config_image')));

			SEO::setTitle($seoTitle);
			SEO::setDescription($seoDesc);
			SEO::opengraph()->setUrl(url('/post/' . $post->slug));
			SEO::addImages($seoImage);

			if (!empty($post->meta_keywords)) {
				$keywords = array_map('trim', explode(',', $post->meta_keywords));
				SEO::metatags()->addKeyword($keywords);
			}

			foreach ($results as $result) {
				$tags[] = array(
					'title'	=> $result->post_category_title,
					'url'	=> !empty($result->slug) ? url('/post/category/' . $result->slug) : url('/post/search?query=' . urlencode($result->post_category_title))
				);
			}

			return view('frontend.info.post', [
				'title'   	=> $post->title,
				'content' 	=> $post->content,
				'author' 	=> $post->full_name ?: 'Admin',
				'date' 		=> date('d-m-Y', strtotime($post->created_at)),
				'url' 		=> url('/post/' . $post->slug),
				'tags'		=> $tags,
				'views'		=> (int) ($post->views ?? 0),
				'share' 	=> Config::getConfig('design_share')
			]);
		}

		abort(404);
	}

	public function allPosts(Request $request)
	{
	    $title = __('post.text_all_posts') ?: 'Semua Artikel';

	    SEO::setTitle($title);
	    SEO::setDescription(substr(strip_tags(Config::getConfig('config_company')), 0, 150));
	    SEO::opengraph()->setUrl(url('/posts'));
	    SEO::addImages(asset('storage/' . Config::getConfig('config_image')));

	    $results = Post::with(['user', 'categories'])
	        ->where('status', 1)
	        ->orderBy('created_at', 'desc')
	        ->paginate(6);

	    $placeholder = Storage::url('uploads/images/no-image.png');

	    $mapped = $results->getCollection()->map(function ($post) use ($placeholder) {
	        if (!empty($post->image)) {
	            if (\Illuminate\Support\Str::startsWith($post->image, ['http://', 'https://'])) {
	                $image = $post->image;
	            } elseif (Storage::disk('public')->exists($post->image)) {
	                $image = Storage::url($post->image);
	            } else {
	                $image = $placeholder;
	            }
	        } else {
	            $image = $placeholder;
	        }

	        $photo = !empty($post->user?->image) && Storage::disk('public')->exists($post->user->image)
	            ? Storage::url($post->user->image)
	            : $placeholder;
	        $category = $post->categories->first();

	        return [
	            'title'        => $post->title,
	            'category'     => $category ? $category->post_category_title : 'Artikel',
	            'category_url' => $category && !empty($category->slug) ? url('/post/category/' . $category->slug) : null,
	            'author'       => $post->user->full_name ?? 'Admin',
	            'url'      => url('/post/' . $post->slug),
	            'date'     => $post->created_at ? $post->created_at->format('M d, Y') : date('M d, Y'),
	            'image'    => $image,
	            'photo'    => $photo,
	            'views'    => (int) ($post->views ?? 0),
	            'excerpt'  => !empty($post->excerpt) ? $post->excerpt : \Illuminate\Support\Str::words(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($post->content ?? '')))), 20, '...'),
	        ];
	    });

	    $results->setCollection($mapped);

	    return view('frontend.info.posts', [
	        'title'     => $title,
	        'posts'     => $results,
	        'url'       => '/posts',
	    ]);
	}

	public function search(Request $request)
	{
	    $query = $request->input('query');

	    SEO::setTitle(__('post.text_query'));
	    SEO::setDescription(substr(strip_tags(Config::getConfig('config_company')), 0, 150));
	    SEO::opengraph()->setUrl(url('/post/search'));
	    SEO::addImages(asset('storage/' . Config::getConfig('config_image')));

	    $results = Post::with(['user', 'categories'])
	    ->where('status', 1)
	    ->where(function ($q) use ($query) {
	        $q->where('slug', 'like', "%{$query}%")
	          ->orWhere('content', 'like', "%{$query}%")
	          ->orWhereHas('categories', function ($q2) use ($query) {
	              $q2->where('post_category_title', 'like', "%{$query}%");
	          });
	    })
	    ->distinct()
	    ->paginate(6)
	    ->appends(['query' => $query]);

	    $placeholder = Storage::url('uploads/images/no-image.png');

	    $mapped = $results->getCollection()->map(function ($post) use ($placeholder) {
	        $image = $post->image ? Storage::url($post->image) : $placeholder;
	        $photo = $post->user->image ? Storage::url($post->user->image) : $placeholder;
	        $category = $post->categories->first();

	        return [
	            'title'    => $post->title,
	            'category' => $category ? $category->post_category_title : 'Uncategorized',
	            'author'   => $post->user->full_name ?? 'Anonymous',
	            'url'      => url('/post/' . $post->slug),
	            'date'     => $post->created_at->format('d-m-Y'),
	            'image'    => $image,
	            'photo'    => $photo,
	            'views'    => (int) ($post->views ?? 0),
	            'excerpt'  => !empty($post->excerpt) ? $post->excerpt : \Illuminate\Support\Str::words(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($post->content ?? '')))), 20, '...'),
	        ];
	    });

	    $results->setCollection($mapped);

	    return view('frontend.info.post_category', [
	        'title'     => __('post.text_query'),
	        'result'    => sprintf('Result for : %s', $query),
	        'posts'     => $results,
	        'url'       => '/post/search?query=' . $query,
	        'tags'      => [],
	    ]);
	}

	public function category($slug)
	{
	    $category = PostCategory::where('slug', $slug)->firstOrFail();

	    $seoTitle = $category->post_category_title . ' - ' . Config::getConfig('config_name');
	    $seoDesc = 'Daftar artikel dan postingan dengan kategori ' . $category->post_category_title;
	    SEO::setTitle($seoTitle);
	    SEO::setDescription($seoDesc);
	    SEO::opengraph()->setUrl(url('/post/category/' . $category->slug));

	    $results = Post::where('status', 1)
	        ->whereHas('categories', function ($q) use ($category) {
	            $q->where('post_category.post_category_id', $category->post_category_id);
	        })
	        ->latest('created_at')
	        ->paginate(6);

	    $placeholder = asset('storage/' . Config::getConfig('config_image'));

	    $mapped = $results->getCollection()->map(function ($post) use ($category, $placeholder) {
	        $image = !empty($post->image) && file_exists(public_path('storage/' . $post->image))
	            ? asset('storage/' . $post->image)
	            : $placeholder;
	        $photo = (!empty($post->user) && !empty($post->user->image)) ? Storage::url($post->user->image) : $placeholder;

	        return [
	            'title'    => $post->title,
	            'category' => $category->post_category_title,
	            'author'   => $post->user->full_name ?? 'Admin',
	            'url'      => url('/post/' . $post->slug),
	            'date'     => $post->created_at->format('d-m-Y'),
	            'image'    => $image,
	            'photo'    => $photo,
	            'views'    => (int) ($post->views ?? 0),
	            'excerpt'  => !empty($post->excerpt) ? $post->excerpt : \Illuminate\Support\Str::words(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($post->content ?? '')))), 20, '...'),
	        ];
	    });

	    $results->setCollection($mapped);

	    $allCategories = PostCategory::where('slug', '!=', '')->orderBy('post_category_title', 'asc')->get();
	    $tags = [];
	    foreach ($allCategories as $cat) {
	        $tags[] = [
	            'title' => $cat->post_category_title,
	            'url'   => url('/post/category/' . $cat->slug),
	        ];
	    }

	    return view('frontend.info.post_category', [
	        'title'     => $category->post_category_title,
	        'result'    => __('category.text_category') . ': ' . $category->post_category_title,
	        'posts'     => $results,
	        'url'       => url('/post/category/' . $category->slug),
	        'tags'      => $tags,
	    ]);
	}
}
