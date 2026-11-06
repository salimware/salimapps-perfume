<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use App\Models\Post;
use App\Models\ActivityLog;
use App\Helpers\HtmlSanitizer;

class PostController extends Controller
{
    public function index()
    {
        $breadcrumbs = [];
        
        $breadcrumbs[] = [
            'text'      => __('post.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home',
            'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
        ];

        $breadcrumbs[] = [
            'text'  => __('post.text_post_list'),
            'icon'  => '',
            'href'  => route('posts')
        ];

        $categories = DB::table('post_category')
            ->orderBy('post_category_title', 'asc')
            ->get();

        $authors = DB::table('users')
            ->select('user_id', 'full_name')
            ->orderBy('full_name', 'asc')
            ->get();

        $metrics = $this->getMetrics();

        return view('backend.info.post', [
            'title'         => __('post.text_post'),
            'subtitle'      => __('post.text_post_list'),
            'breadcrumbs'   => $breadcrumbs,
            'categories'    => $categories,
            'authors'       => $authors,
            'metrics'       => $metrics
        ]);
    }

    public function getPosts(Request $request)
    {
        $searchValue = $request->input('search.value');
        if (is_null($searchValue)) {
            $rawSearch = $request->input('search');
            $searchValue = is_array($rawSearch) ? ($rawSearch['value'] ?? '') : $rawSearch;
        }

        $params = [
            'filter' => $request->input('filter'),
            'category_id' => $request->input('category_id'),
            'user_id' => $request->input('user_id'),
            'search' => $searchValue,
            'start' => $request->input('start'),
            'length' => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection' => $request->input('order.0.dir'),
        ];

        $result = Post::getDataTable($params);
        $placeholder = Storage::url('uploads/images/no-image.png');

        $postIds = $result['data']->pluck('post_id')->filter()->toArray();
        $tagsGrouped = collect();
        if (!empty($postIds)) {
            $tagsGrouped = DB::table('post_tags')
                ->join('post_category', 'post_category.post_category_id', '=', 'post_tags.post_category_id')
                ->whereIn('post_tags.post_id', $postIds)
                ->select('post_tags.post_id', 'post_category.post_category_id', 'post_category.post_category_title')
                ->get()
                ->groupBy('post_id');
        }

        $formattedData = $result['data']->map(function ($post) use ($placeholder, $tagsGrouped) {
            if (!empty($post->image)) {
                if (Str::startsWith($post->image, ['http://', 'https://'])) {
                    $image = $post->image;
                } elseif (Storage::disk('public')->exists($post->image)) {
                    $image = Storage::url($post->image);
                } else {
                    $image = $placeholder;
                }
            } else {
                $image = $placeholder;
            }

            $tags = $tagsGrouped->get($post->post_id, collect())->map(function ($tag) {
                return [
                    'id'    => $tag->post_category_id,
                    'title' => $tag->post_category_title,
                ];
            })->values();

            return [
                'post_id'           => $post->post_id,
                'image'             => $image,
                'date_added'        => date('d-m-Y', strtotime($post->created_at)),
                'title'             => $post->title,
                'categories'        => $tags,
                'views'             => (int) ($post->views ?? 0),
                'views_formatted'   => number_format((int) ($post->views ?? 0)),
                'status'            => (int) $post->status,
                'is_featured'       => (int) ($post->is_featured ?? 0),
                'full_name'         => $post->full_name,
                'edit'              => 'posts/edit?primary_key=' . Crypt::encryptString($post->post_id),
                'view'              => url('/post/' . $post->slug),
                'encrypt_id'        => Crypt::encryptString($post->post_id)
            ];
        });

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $result['total'],
            'recordsFiltered' => $result['total'],
            'data' => $formattedData,
        ]);
    }

    public function showForm(Request $request)
    {
        $data = [];

        if (!empty($request->query('primary_key'))) {
            try {
                $primary_key = Crypt::decryptString($request->query('primary_key'));
                $post = Post::where('post_id', $primary_key)->first();
            } catch (\Throwable $e) {
                $post = null;
                $primary_key = 0;
            }
            $data['primary_key'] = $request->query('primary_key');
            $subtitle = __('post.text_edit');
        } else {
            $data['primary_key'] = "";
            $subtitle = __('post.text_add');
            $primary_key = 0;
            $post = null;
        }

        $breadcrumbs[] = [
            'text'      => __('post.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home'
        ];

        $breadcrumbs[] = [
            'text'  => __('post.text_post_list'),
            'icon'  => '',
            'href'  => route('posts')
        ];

        $breadcrumbs[] = [
            'text'  => $subtitle,
            'icon'  => '',
            'href'  => ''
        ];

        $placeholder = Storage::url('uploads/images/no-image.png');

        $data['title'] = $post ? $post->title : '';
        $data['slug'] = $post ? ($post->slug ?? '') : '';
        $data['excerpt'] = $post ? ($post->excerpt ?? '') : '';
        $data['is_featured'] = $post ? (int) ($post->is_featured ?? 0) : 0;
        $data['content'] = $post ? $post->content : '';
        $data['meta_title'] = $post ? ($post->meta_title ?? '') : '';
        $data['meta_description'] = $post ? ($post->meta_description ?? '') : '';
        $data['meta_keywords'] = $post ? ($post->meta_keywords ?? '') : '';
        $data['og_image'] = $post ? ($post->og_image ?? '') : '';
        $data['thumb_og'] = ($post && !empty($post->og_image)) ? Storage::url($post->og_image) : $placeholder;

        if ($post && !empty($post->image)) {
            $data['image'] = $post->image;
            $data['thumb'] = Storage::url($post->image);
        } else {
            $data['image'] = "";
            $data['thumb'] = $placeholder;
        }

        $data['placeholder'] = $placeholder;
        $data['categories'] = DB::table('post_category')->get();
        $data['tags'] = $primary_key > 0 ? DB::table('post_tags')->where('post_id', $primary_key)->get() : collect();

        return view('backend.info.post_form', [
            'title'         => __('post.text_post'),
            'subtitle'      => $subtitle,
            'breadcrumbs'   => $breadcrumbs,
            'data'          => $data
        ]);
    }

    /**
     * Clean and normalize image path to prevent port mismatch or absolute URL issues.
     */
    protected function cleanImagePath(?string $image): string
    {
        if (empty($image)) {
            return '';
        }

        $image = preg_replace('#^https?://[^/]+#i', '', trim($image));
        $image = preg_replace('#^/storage/#i', '', $image);
        $image = ltrim($image, '/');

        return $image;
    }

    public function save(Request $request)
    {
        $json = [];

        if (empty($request->input('title'))) {
            $json['error']['title'] = __('post.error_title');
        }

        if (!$json) {
            $userId = auth()->id() ?? session('user.user_id') ?? 1;
            $categories = (array) $request->input('category_id', []);
            $cleanContent = HtmlSanitizer::clean($request->input('content'));
            $excerpt = $request->input('excerpt') ? trim(strip_tags($request->input('excerpt'))) : null;
            $isFeatured = $request->has('is_featured') ? 1 : 0;
            $rawSlug = trim((string) $request->input('slug', ''));
            $slugBase = ($rawSlug !== '') ? $rawSlug : $request->input('title');
            $coverImage = $this->cleanImagePath($request->input('image'));
            $ogImage = $this->cleanImagePath($request->input('og_image'));

            if (empty($request->input('primary_key'))) {
                $slug = $this->generateUniqueSlug($slugBase, 0);
                $post = Post::create([
                    'title'            => $request->input('title'),
                    'slug'             => $slug,
                    'excerpt'          => $excerpt,
                    'is_featured'      => $isFeatured,
                    'meta_title'       => $request->input('meta_title'),
                    'meta_description' => $request->input('meta_description'),
                    'meta_keywords'    => $request->input('meta_keywords'),
                    'og_image'         => $ogImage,
                    'content'          => $cleanContent,
                    'image'            => $coverImage,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                    'user_id'          => $userId
                ]);

                $primary_key = $post->post_id;
            } else {
                $primary_key = Crypt::decryptString($request->input('primary_key'));
                $slug = $this->generateUniqueSlug($slugBase, $primary_key);

                Post::where('post_id', $primary_key)->update([
                    'title'            => $request->input('title'),
                    'slug'             => $slug,
                    'excerpt'          => $excerpt,
                    'is_featured'      => $isFeatured,
                    'meta_title'       => $request->input('meta_title'),
                    'meta_description' => $request->input('meta_description'),
                    'meta_keywords'    => $request->input('meta_keywords'),
                    'og_image'         => $ogImage,
                    'content'          => $cleanContent,
                    'image'            => $coverImage,
                    'updated_at'       => now(),
                    'user_id'          => $userId
                ]);
            }

            DB::table('post_tags')->where('post_id', $primary_key)->delete();

            if (!empty($categories)) {
                foreach ($categories as $value) {
                    DB::table('post_tags')->insert([
                        'post_id'           => $primary_key,
                        'post_category_id'  => $value
                    ]);
                }    
            }

            if (empty($request->input('primary_key'))) {
                ActivityLog::record('create', 'post', 'Membuat artikel baru "' . $request->input('title') . '"', ['title' => $request->input('title'), 'id' => $primary_key]);
            } else {
                ActivityLog::record('update', 'post', 'Memperbarui artikel "' . $request->input('title') . '"', ['title' => $request->input('title'), 'id' => $primary_key]);
            }
            
            $json['status'] = 'success';
            $json['message'] = __('post.text_success');
            $json['primary_key'] = Crypt::encryptString((string) $primary_key);
            $json['slug'] = $slug;
        } else {
            $json['status'] = 'error';
            $json['message'] = __('post.error_warning');
        }

        return response()->json($json, 200);
    }

    public function duplicate(Request $request)
    {
        $json = [];

        if (empty($request->input('primary_key'))) {
            $json['error']['warning'] = __('post.error_primary');
        }

        if (!$json) {
            try {
                $primary_key = Crypt::decryptString($request->input('primary_key'));
                $data = Post::findOrFail($primary_key);
                $slug = $this->generateUniqueSlug($data->title);
                $post = $data->replicate();
                $post->slug = $slug;
                $post->excerpt = $data->excerpt;
                $post->is_featured = $data->is_featured ?? 0;
                $post->created_at = now();
                $post->updated_at = now();
                $post->user_id = auth()->id() ?? session('user.user_id') ?? 1;
                $post->status = 2;
                $post->save();

                $existingTags = DB::table('post_tags')->where('post_id', $primary_key)->pluck('post_category_id');
                foreach ($existingTags as $catId) {
                    DB::table('post_tags')->insert([
                        'post_id'          => $post->post_id,
                        'post_category_id' => $catId,
                    ]);
                }

                $json['status'] = 'success';
                $json['message'] = __('post.text_duplicated');
                $json['metrics'] = $this->getMetrics();
            } catch (\Throwable $e) {
                $json['status'] = 'error';
                $json['message'] = __('post.error_warning');
            }
        } else {
            $json['status'] = 'error';
            $json['message'] = __('post.error_warning');
        }

        return response()->json($json, 200);
    }

    public function trash(Request $request)
    {
        $json = [];

        if (empty($request->input('primary_key'))) {
            $json['error']['warning'] = __('post.error_primary');
        }

        if (!$json) {
            try {
                $primary_key = Crypt::decryptString($request->input('primary_key'));
                Post::where('post_id', $primary_key)->update([
                    'status'        => 3,
                    'updated_at'    => now(),
                    'user_id'       => auth()->id() ?? session('user.user_id') ?? 1
                ]);

                $json['status'] = 'success';
                $json['message'] = __('post.text_trashed');
                $json['metrics'] = $this->getMetrics();
            } catch (\Throwable $e) {
                $json['status'] = 'error';
                $json['message'] = __('post.error_warning');
            }
        } else {
            $json['status'] = 'error';
            $json['message'] = __('post.error_warning');
        }

        return response()->json($json, 200);
    }

    public function delete(Request $request)
    {
        $json = [];

        if (empty($request->input('selected'))) {
            $json['error']['warning'] = __('post.error_selected');
        }

        if (!$json) {
            $selectedIds = (array) $request->input('selected');

            Post::whereIn('post_id', $selectedIds)->delete();
            DB::table('post_tags')->whereIn('post_id', $selectedIds)->delete();

            ActivityLog::record('delete', 'post', 'Menghapus permanen artikel ID: ' . implode(', ', $selectedIds));

            $json['status'] = 'success';
            $json['message'] = __('post.text_deleted');
            $json['metrics'] = $this->getMetrics();
        } else {
            $json['status'] = 'error';
            $json['message'] = __('post.error_warning');
        }

        return response()->json($json, 200);
    }

    public function bulk(Request $request)
    {
        $json = [];

        if (empty($request->input('selected'))) {
            $json['error']['warning'] = __('post.error_selected');
        }

        if (empty($request->input('bulk'))) {
            $json['error']['warning'] = __('post.error_bulk');
        }

        if (!$json) {
            $selectedIds = (array) $request->input('selected');
            $bulk = (int) $request->input('bulk');

            Post::whereIn('post_id', $selectedIds)->update([
                'status'        => $bulk,
                'updated_at'    => now(),
                'user_id'       => auth()->id() ?? session('user.user_id') ?? 1
            ]);

            $json['status'] = 'success';
            $json['message'] = __('post.text_bulked');
            $json['metrics'] = $this->getMetrics();
        } else {
            $json['status'] = 'error';
            $json['message'] = __('post.error_warning');
        }

        return response()->json($json, 200);
    }

    public function toggleStatus(Request $request)
    {
        $rawKey = $request->input('primary_key');
        if (empty($rawKey)) {
            return response()->json([
                'status' => 'error',
                'message' => __('post.error_warning')
            ], 422);
        }

        try {
            try {
                $postId = Crypt::decryptString($rawKey);
            } catch (\Throwable $e) {
                $postId = is_numeric($rawKey) ? (int) $rawKey : null;
            }

            if (!$postId) {
                return response()->json([
                    'status' => 'error',
                    'message' => __('post.error_warning')
                ], 404);
            }

            $post = Post::findOrFail($postId);

            if ($request->has('status') && in_array((int) $request->input('status'), [1, 2, 3])) {
                $newStatus = (int) $request->input('status');
            } else {
                $newStatus = ($post->status == 1) ? 2 : 1;
            }

            $post->status = $newStatus;
            $post->updated_at = now();
            $post->save();

            $statusName = ($newStatus == 1) ? __('post.text_published') : (($newStatus == 2) ? __('post.text_draft') : __('post.text_trash'));
            ActivityLog::record('update', 'post', 'Mengubah status artikel "' . $post->title . '" menjadi ' . $statusName, ['post_id' => $post->post_id, 'status' => $newStatus]);

            return response()->json([
                'status'     => 'success',
                'message'    => __('post.text_status_updated'),
                'new_status' => $newStatus,
                'metrics'    => $this->getMetrics()
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getMetrics(): array
    {
        return [
            'total'     => DB::table('posts')->count(),
            'published' => DB::table('posts')->where('status', 1)->count(),
            'draft'     => DB::table('posts')->where('status', 2)->count(),
            'trash'     => DB::table('posts')->where('status', 3)->count(),
            'views'     => (int) DB::table('posts')->sum('views'),
        ];
    }

    public function category(Request $request)
    {
        $json = [];

        if (empty($request->input('category_name'))) {
            $json['error']['catname'] = __('post.error_category');
        }

        if (!$json) {
            DB::table('post_category')->insert([
                'post_category_title'   => $request->input('category_name'),
                'slug'                  => $this->slugCategory($request->input('category_name')),
                'user_id'               => auth()->id() ?? session('user.user_id') ?? 1,
                'created_at'            => now()
            ]);

            $json['categories'] = DB::table('post_category')->get();
            $json['status'] = 'success';
            $json['message'] = __('post.text_success');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('post.error_warning');
        }

        return response()->json($json, 200);
    }

    protected function generateUniqueSlug($title, $post_id = 0) 
    {
        $slug = Str::slug($title, '-');
        if (empty($slug)) {
            $slug = 'post-' . time();
        }

        if ($post_id > 0) {
            $exists = Post::where('slug', $slug)->where('post_id', '<>', $post_id)->exists();
            if (!$exists) {
                return $slug;
            }
            $count = Post::where('slug', 'like', "$slug%")->where('post_id', '<>', $post_id)->count();
        } else {
            $exists = Post::where('slug', $slug)->exists();
            if (!$exists) {
                return $slug;
            }
            $count = Post::where('slug', 'like', "$slug%")->count();
        }

        return $count ? "{$slug}_{$count}" : $slug;
    }

    protected function slugCategory($title) 
    {
        $slug = Str::slug($title, '-');

        $count = DB::table('post_category')->where('slug', 'like', "$slug%")->count();

        return $count ? "{$slug}_{$count}" : $slug;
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
            $path = $file->storeAs('uploads/images/posts', $filename, 'public');

            return response()->json([
                'status'  => 'success',
                'url'     => Storage::url($path),
                'message' => 'Image uploaded successfully',
            ]);
        }

        return response()->json([
            'status'  => 'error',
            'message' => 'No image uploaded',
        ], 400);
    }
}
