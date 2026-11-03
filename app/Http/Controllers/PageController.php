<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use App\Models\Page;
use App\Models\ActivityLog;
use App\Helpers\HtmlSanitizer;

class PageController extends Controller
{
    public function index()
    {
        $breadcrumbs = [];
        
        $breadcrumbs[] = [
            'text'      => __('page.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home',
            'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
        ];

        $breadcrumbs[] = [
            'text'  => __('page.text_page_list'),
            'icon'  => '',
            'href'  => route('pages')
        ];

        return view('backend.info.page', [
            'title'         => __('page.text_page'),
            'subtitle'      => __('page.text_page_list'),
            'breadcrumbs'   => $breadcrumbs
        ]);
    }

    public function getPages(Request $request)
    {
        $params = [
            'filter' => $request->input('filter'),
            'search' => $request->input('search.value'),
            'start' => $request->input('start'),
            'length' => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection' => $request->input('order.0.dir'),
        ];

        $result = Page::getDataTable($params);

        $formattedData = $result['data']->map(function ($page) {
            return [
                'page_id'           => $page->page_id,
                'date_added'        => date('d-m-Y', strtotime($page->created_at)),
                'title'             => $page->title,
                'status'            => $page->status,
                'full_name'         => $page->full_name,
                'edit'              => 'pages/edit?primary_key=' . Crypt::encryptString($page->page_id),
                'view'              => '/page/' . $page->slug,
                'encrypt_id'        => Crypt::encryptString($page->page_id)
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
                $page = Page::where('page_id', $primary_key)->first();
            } catch (\Throwable $e) {
                $page = null;
            }
            $data['primary_key'] = $request->query('primary_key');
            $subtitle = __('page.text_edit');
        } else {
            $data['primary_key'] = "";
            $subtitle = __('page.text_add');
            $page = null;
        }

        $breadcrumbs[] = [
            'text'      => __('page.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home'
        ];

        $breadcrumbs[] = [
            'text'  => __('page.text_page_list'),
            'icon'  => '',
            'href'  => route('pages')
        ];

        $breadcrumbs[] = [
            'text'  => $subtitle,
            'icon'  => '',
            'href'  => ''
        ];

        $placeholder = Storage::url('uploads/images/no-image.png');

        $data['title'] = $page ? $page->title : '';
        $data['content'] = $page ? $page->content : '';
        $data['is_page'] = $page ? ($page->is_page ?? 1) : 1;
        $data['meta_title'] = $page ? ($page->meta_title ?? '') : '';
        $data['meta_description'] = $page ? ($page->meta_description ?? '') : '';
        $data['meta_keywords'] = $page ? ($page->meta_keywords ?? '') : '';
        $data['og_image'] = $page ? ($page->og_image ?? '') : '';
        $data['thumb_og'] = ($page && !empty($page->og_image)) ? Storage::url($page->og_image) : $placeholder;

        if ($page && !empty($page->image)) {
            $data['image'] = $page->image;
            $data['thumb'] = Storage::url($page->image);
        } else {
            $data['image'] = "";
            $data['thumb'] = $placeholder;
        }

        $data['placeholder'] = $placeholder;

        return view('backend.info.page_form', [
            'title'         => __('page.text_page'),
            'subtitle'      => $subtitle,
            'breadcrumbs'   => $breadcrumbs,
            'data'          => $data
        ]);
    }

    public function save(Request $request)
    {
        $json = [];

        if (empty($request->input('title'))) {
            $json['error']['title'] = __('page.error_title');
        }

        if (!$json) {
            $userId = auth()->id() ?? session('user.user_id') ?? 1;
            $cleanContent = HtmlSanitizer::clean($request->input('content'));

            if (empty($request->input('primary_key'))) {
                $page = Page::create([
                    'title'            => $request->input('title'),
                    'slug'             => $this->generateUniqueSlug($request->input('title'), 0),
                    'meta_title'       => $request->input('meta_title'),
                    'meta_description' => $request->input('meta_description'),
                    'meta_keywords'    => $request->input('meta_keywords'),
                    'og_image'         => $request->input('og_image'),
                    'content'          => $cleanContent,
                    'image'            => $request->input('image'),
                    'created_at'       => now(),
                    'updated_at'       => now(),
                    'user_id'          => $userId
                ]);

                ActivityLog::record('create', 'page', 'Membuat halaman baru "' . $request->input('title') . '"', ['title' => $request->input('title'), 'id' => $page->page_id]);
            } else {
                $primary_key = Crypt::decryptString($request->input('primary_key'));

                Page::where('page_id', $primary_key)->update([
                    'title'            => $request->input('title'),
                    'slug'             => $this->generateUniqueSlug($request->input('title'), $primary_key),
                    'meta_title'       => $request->input('meta_title'),
                    'meta_description' => $request->input('meta_description'),
                    'meta_keywords'    => $request->input('meta_keywords'),
                    'og_image'         => $request->input('og_image'),
                    'content'          => $cleanContent,
                    'image'            => $request->input('image'),
                    'updated_at'       => now(),
                    'user_id'          => $userId
                ]);

                ActivityLog::record('update', 'page', 'Memperbarui halaman "' . $request->input('title') . '"', ['title' => $request->input('title'), 'id' => $primary_key]);
            }
            
            $json['status'] = 'success';
            $json['message'] = __('page.text_success');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('page.error_warning');
        }

        return response()->json($json, 200);
    }

    public function duplicate(Request $request)
    {
        $json = [];

        if (empty($request->input('primary_key'))) {
            $json['error']['warning'] = __('page.error_primary');
        }

        if (!$json) {
            try {
                $primary_key = Crypt::decryptString($request->input('primary_key'));
                $data = Page::findOrFail($primary_key);
                $slug = $this->generateUniqueSlug($data->title);
                $page = $data->replicate();
                $page->slug = $slug;
                $page->created_at = now();
                $page->updated_at = now();
                $page->user_id = auth()->id() ?? session('user.user_id') ?? 1;
                $page->status = 2;
                $page->save();
                
                $json['status'] = 'success';
                $json['message'] = __('page.text_duplicated');
            } catch (\Throwable $e) {
                $json['status'] = 'error';
                $json['message'] = __('page.error_warning');
            }
        } else {
            $json['status'] = 'error';
            $json['message'] = __('page.error_warning');
        }

        return response()->json($json, 200);
    }

    public function trash(Request $request)
    {
        $json = [];

        if (empty($request->input('primary_key'))) {
            $json['error']['warning'] = __('page.error_primary');
        }

        if (!$json) {
            try {
                $primary_key = Crypt::decryptString($request->input('primary_key'));
                Page::where('page_id', $primary_key)->update([
                    'status'        => 3,
                    'updated_at'    => now(),
                    'user_id'       => auth()->id() ?? session('user.user_id') ?? 1
                ]);

                $json['status'] = 'success';
                $json['message'] = __('page.text_trashed');
            } catch (\Throwable $e) {
                $json['status'] = 'error';
                $json['message'] = __('page.error_warning');
            }
        } else {
            $json['status'] = 'error';
            $json['message'] = __('page.error_warning');
        }

        return response()->json($json, 200);
    }

    public function delete(Request $request)
    {
        $json = [];

        if (empty($request->input('selected'))) {
            $json['error']['warning'] = __('page.error_selected');
        }

        if (!$json) {
            $selectedIds = (array) $request->input('selected');

            Page::whereIn('page_id', $selectedIds)->delete();

            ActivityLog::record('delete', 'page', 'Menghapus permanen halaman ID: ' . implode(', ', $selectedIds));

            $json['status'] = 'success';
            $json['message'] = __('page.text_deleted');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('page.error_warning');
        }

        return response()->json($json, 200);
    }

    public function bulk(Request $request)
    {
        $json = [];

        if (empty($request->input('selected'))) {
            $json['error']['warning'] = __('page.error_selected');
        }

        if (empty($request->input('bulk'))) {
            $json['error']['warning'] = __('page.error_bulk');
        }

        if (!$json) {
            $selectedIds = (array) $request->input('selected');
            $bulk = (int) $request->input('bulk');

            Page::whereIn('page_id', $selectedIds)->update([
                'status'        => $bulk,
                'updated_at'    => now(),
                'user_id'       => auth()->id() ?? session('user.user_id') ?? 1
            ]);

            $json['status'] = 'success';
            $json['message'] = __('page.text_bulked');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('page.error_warning');
        }

        return response()->json($json, 200);
    }

    protected function generateUniqueSlug($title, $page_id = 0) 
    {
        $slug = Str::slug($title, '-');

        if ($page_id > 0) {
            $count = Page::where('slug', 'like', "$slug%")->where('page_id', '<>', $page_id)->count();
        } else {
            $count = Page::where('slug', 'like', "$slug%")->count();
        }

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
            $path = $file->storeAs('uploads/images/pages', $filename, 'public');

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
