<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $data['breadcrumbs'] = array();
        
        $breadcrumbs[] = array(
            'text'      => __('post.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home',
            'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
        );

        $breadcrumbs[] = array(
            'text'  => __('post.text_post_list'),
            'icon'  => '',
            'href'  => route('posts')
        );

        return view('backend.info.post', 
            [
                'title'         => __('post.text_post'),
                'subtitle'      => __('post.text_post_list'),
                'breadcrumbs'   => $breadcrumbs
            ]
        );
    }

    public function getPosts(Request $request)
    {
        $params = [
            'filter' => $request->input('filter'),
            'search' => $request->input('search.value'),
            'start' => $request->input('start'),
            'length' => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection' => $request->input('order.0.dir'),
        ];

        $result = Post::getDataTable($params);

        $formattedData = $result['data']->map(function ($post) {
            return [
                'post_id'           => $post->post_id,
                'date_added'        => date('d-m-Y', strtotime($post->created_at)),
                'title'             => $post->title,
                'status'            => $post->status,
                'full_name'         => $post->full_name,
                'edit'              => 'posts/edit?primary_key=' . Crypt::encryptString($post->post_id),
                'view'              => '/post/' . $post->slug,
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
        $data = array();

        if (!empty($request->query('primary_key'))) {
            $primary_key = Crypt::decryptString($request->query('primary_key'));
            $post = Post::where('post_id', $primary_key)->first();
            $data['primary_key'] = $request->query('primary_key');
            $subtitle = __('post.text_edit');
        } else {
            $data['primary_key'] = "";
            $subtitle = __('post.text_add');
            $primary_key = 0;
        }

        $breadcrumbs[] = array(
            'text'      => __('post.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home'
        );

        $breadcrumbs[] = array(
            'text'  => __('post.text_post_list'),
            'icon'  => '',
            'href'  => route('posts')
        );

        $breadcrumbs[] = array(
            'text'  => $subtitle,
            'icon'  => '',
            'href'  => ''
        );

        $placeholder = Storage::url('uploads/images/no-image.png');

        if (!empty($post)) {
            $data['title'] = $post['title'];
        } else {
            $data['title'] = "";
        }

        if (!empty($post)) {
            $data['content'] = $post['content'];
        } else {
            $data['content'] = "";
        }

        if (!empty($post)) {
            $data['image'] = $post['image'];
            $data['thumb'] = !empty($post['image']) ? Storage::url($post['image']) : $placeholder;
        } else {
            $data['image'] = "";
            $data['thumb'] = $placeholder;
        }

        $data['placeholder'] = $placeholder;
        $data['categories'] = DB::table('post_category')->get();
        $data['tags'] = DB::table('post_tags')->where('post_id', $primary_key)->get();

        return view('backend.info.post_form', 
            [
                'title'         => __('post.text_post'),
                'subtitle'      => $subtitle,
                'breadcrumbs'   => $breadcrumbs,
                'data'          => $data
            ]
        );
    }

    public function save(Request $request)
    {
        date_default_timezone_set("Asia/Jakarta");

        $json = array();

        if (empty($request->input('title'))) {
            $json['error']['title'] = __('post.error_title');
        }

        if (!$json) {
            $primary_key = 0;
            $categories = $request->input('category_id', []);

            
            if (empty($request->input('primary_key'))) {
                $post = Post::create([
                    'title'         => $request->input('title'),
                    'slug'          => $this->generateUniqueSlug($request->input('title'), 0),
                    'content'       => $request->input('content'),
                    'image'         => $request->input('image'),
                    'created_at'    => date('Y-m-d H:i:s'),
                    'updated_at'    => date('Y-m-d H:i:s'),
                    'user_id'       => session('user')['user_id']
                ]);

                $primary_key = $post->post_id;
            } else {
                $primary_key = Crypt::decryptString($request->input('primary_key'));

                Post::where('post_id', $primary_key)->update([
                    'title'         => $request->input('title'),
                    'slug'          => $this->generateUniqueSlug($request->input('title'), $primary_key),
                    'content'       => $request->input('content'),
                    'image'         => $request->input('image'),
                    'updated_at'    => date('Y-m-d H:i:s'),
                    'user_id'       => session('user')['user_id']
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
            
            $json['status'] = 'success';
            $json['message'] = __('post.text_success');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('post.error_warning');
        }

        return response()->json($json, 200);
    }

    public function duplicate(Request $request)
    {
        date_default_timezone_set("Asia/Jakarta");

        $json = array();

        if (empty($request->input('primary_key'))) {
            $json['error']['warning'] = __('post.error_primary');
        }

        if (!$json) {
            $primary_key = Crypt::decryptString($request->input('primary_key'), 0);
            $data = Post::findOrFail($primary_key);
            $slug = $this->generateUniqueSlug($data->title);
            $post = $data->replicate();
            $post->slug = $slug;
            $post->created_at = now();
            $post->updated_at = now();
            $post->user_id = session('user')['user_id'];
            $post->status = 2;
            $post->save();

            DB::table('post_tags')->insertUsing(['post_id', 'post_category_id'],
                DB::table('post_tags')
                    ->select(DB::raw($post->post_id . ' AS post_id'), 'post_category_id')
                    ->where('post_id', $primary_key)
            );

            $json['status'] = 'success';
            $json['message'] = __('post.text_duplicated');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('post.error_warning');
        }

        return response()->json($json, 200);
    }

    public function trash(Request $request)
    {
        $json = array();

        if (empty($request->input('primary_key'))) {
            $json['error']['warning'] = __('post.error_primary');
        }

        if (!$json) {
            Post::where('post_id', Crypt::decryptString($request->input('primary_key')))->update([
                'status'        => 3,
                'updated_at'    => date('Y-m-d H:i:s'),
                'user_id'       => session('user')['user_id']
            ]);

            $json['status'] = 'success';
            $json['message'] = __('post.text_trashed');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('post.error_warning');
        }

        return response()->json($json, 200);
    }

    public function delete(Request $request)
    {
        $json = array();

        if (empty($request->input('selected'))) {
            $json['error']['warning'] = __('post.error_selected');
        }

        if (!$json) {
            $selectedIds = $request->input('selected');

            Post::whereIn('post_id', $selectedIds)->delete();
            DB::table('post_tags')->where('post_id', $selectedIds)->delete();

            $json['status'] = 'success';
            $json['message'] = __('post.text_deleted');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('post.error_warning');
        }

        return response()->json($json, 200);
    }

    public function bulk(Request $request)
    {
        $json = array();

        if (empty($request->input('selected'))) {
            $json['error']['warning'] = __('post.error_selected');
        }

        if (empty($request->input('bulk'))) {
            $json['error']['warning'] = __('post.error_bulk');
        }

        if (!$json) {
            $selectedIds = $request->input('selected');
            $bulk = $request->input('bulk');

            Post::whereIn('post_id', $selectedIds)->update([
                'status'        => $bulk,
                'updated_at'    => date('Y-m-d H:i:s'),
                'user_id'       => session('user')['user_id']
            ]);

            $json['status'] = 'success';
            $json['message'] = __('post.text_bulked');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('post.error_warning');
        }

        return response()->json($json, 200);
    }

    public function category(Request $request)
    {
        date_default_timezone_set("Asia/Jakarta");

        $json = array();

        if (empty($request->input('category_name'))) {
            $json['error']['catname'] = __('post.error_category');
        }

        if (!$json) {
            DB::table('post_category')->insert([
                'post_category_title'   => $request->input('category_name'),
                'slug'                  => $this->slugCategory($request->input('category_name')),
                'user_id'               => session('user')['user_id'],
                'created_at'            => date('Y-m-d H:i:s')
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

        if ($post_id > 0) {
            $count = Post::where('slug', 'like', "$slug%")->Where('post_id', '<>', $post_id)->count();
        } else {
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
}