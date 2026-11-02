<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use App\Models\Page;

class PageController extends Controller
{
    public function index()
    {
        $data['breadcrumbs'] = array();
        
        $breadcrumbs[] = array(
            'text'      => __('page.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home',
            'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
        );

        $breadcrumbs[] = array(
            'text'  => __('page.text_page_list'),
            'icon'  => '',
            'href'  => route('pages')
        );

        return view('backend.info.page', 
            [
                'title'         => __('page.text_page'),
                'subtitle'      => __('page.text_page_list'),
                'breadcrumbs'   => $breadcrumbs
            ]
        );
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
        $data = array();

        if (!empty($request->query('primary_key'))) {
            $primary_key = Crypt::decryptString($request->query('primary_key'));
            $page = Page::where('page_id', $primary_key)->first();
            $data['primary_key'] = $request->query('primary_key');
            $subtitle = __('page.text_edit');
        } else {
            $data['primary_key'] = "";
            $subtitle = __('page.text_add');
        }

        $breadcrumbs[] = array(
            'text'      => __('page.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home'
        );

        $breadcrumbs[] = array(
            'text'  => __('page.text_page_list'),
            'icon'  => '',
            'href'  => route('pages')
        );

        $breadcrumbs[] = array(
            'text'  => $subtitle,
            'icon'  => '',
            'href'  => ''
        );

        $placeholder = Storage::url('uploads/images/no-image.png');

        if (!empty($page)) {
            $data['title'] = $page['title'];
        } else {
            $data['title'] = "";
        }

        if (!empty($page)) {
            $data['content'] = $page['content'];
        } else {
            $data['content'] = "";
        }

        if (!empty($page)) {
            $data['is_page'] = $page['is_page'];
        } else {
            $data['is_page'] = 1;
        }

        if (!empty($page)) {
            $data['image'] = $page['image'];
            $data['thumb'] = !empty($page['image']) ? Storage::url($page['image']) : $placeholder;
        } else {
            $data['image'] = "";
            $data['thumb'] = $placeholder;
        }

        $data['placeholder'] = $placeholder;

        return view('backend.info.page_form', 
            [
                'title'         => __('page.text_page'),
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
            $json['error']['title'] = __('page.error_title');
        }

        if (!$json) {
            if (empty($request->input('primary_key'))) {
                Page::create([
                    'title'         => $request->input('title'),
                    'slug'          => $this->generateUniqueSlug($request->input('title'), 0),
                    'content'       => $request->input('content'),
                    'image'         => $request->input('image'),
                    'created_at'    => date('Y-m-d H:i:s'),
                    'updated_at'    => date('Y-m-d H:i:s'),
                    'user_id'       => session('user')['user_id']
                ]);    
            } else {
                $primary_key = Crypt::decryptString($request->input('primary_key'));

                Page::where('page_id', $primary_key)->update([
                    'title'         => $request->input('title'),
                    'slug'          => $this->generateUniqueSlug($request->input('title'), $primary_key),
                    'content'       => $request->input('content'),
                    'image'         => $request->input('image'),
                    'updated_at'    => date('Y-m-d H:i:s'),
                    'user_id'       => session('user')['user_id']
                ]);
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
        date_default_timezone_set("Asia/Jakarta");

        $json = array();

        if (empty($request->input('primary_key'))) {
            $json['error']['warning'] = __('page.error_primary');
        }

        if (!$json) {
            $primary_key = Crypt::decryptString($request->input('primary_key'), 0);
            $data = Page::findOrFail($primary_key);
            $slug = $this->generateUniqueSlug($data->title);
            $page = $data->replicate();
            $page->slug = $slug;
            $page->created_at = now();
            $page->updated_at = now();
            $page->user_id = session('user')['user_id'];
            $page->status = 2;
            $page->save();
            
            $json['status'] = 'success';
            $json['message'] = __('page.text_duplicated');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('page.error_warning');
        }

        return response()->json($json, 200);
    }

    public function trash(Request $request)
    {
        $json = array();

        if (empty($request->input('primary_key'))) {
            $json['error']['warning'] = __('page.error_primary');
        }

        if (!$json) {
            Page::where('page_id', Crypt::decryptString($request->input('primary_key')))->update([
                'status'        => 3,
                'updated_at'    => date('Y-m-d H:i:s'),
                'user_id'       => session('user')['user_id']
            ]);

            $json['status'] = 'success';
            $json['message'] = __('page.text_trashed');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('page.error_warning');
        }

        return response()->json($json, 200);
    }

    public function delete(Request $request)
    {
        $json = array();

        if (empty($request->input('selected'))) {
            $json['error']['warning'] = __('page.error_selected');
        }

        if (!$json) {
            $selectedIds = $request->input('selected');

            Page::whereIn('page_id', $selectedIds)->delete();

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
        $json = array();

        if (empty($request->input('selected'))) {
            $json['error']['warning'] = __('page.error_selected');
        }

        if (empty($request->input('bulk'))) {
            $json['error']['warning'] = __('page.error_bulk');
        }

        if (!$json) {
            $selectedIds = $request->input('selected');
            $bulk = $request->input('bulk');

            Page::whereIn('page_id', $selectedIds)->update([
                'status'        => $bulk,
                'updated_at'    => date('Y-m-d H:i:s'),
                'user_id'       => session('user')['user_id']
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
            $count = Page::where('slug', 'like', "$slug%")->Where('page_id', '<>', $page_id)->count();
        } else {
            $count = Page::where('slug', 'like', "$slug%")->count();
        }

        return $count ? "{$slug}_{$count}" : $slug;
    }
}