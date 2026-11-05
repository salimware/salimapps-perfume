<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\PostCategory;
use App\Models\ActivityLog;

class CategoryController extends Controller
{
    public function index()
    {
        $breadcrumbs = [
            [
                'text'      => __('category.text_home'),
                'href'      => route('dashboard.index'),
                'icon'      => 'fa-home',
                'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
            ],
            [
                'text'      => __('category.text_info'),
                'icon'      => '',
                'href'      => 'javascript:;'
            ],
            [
                'text'      => __('category.text_category_list'),
                'icon'      => '',
                'href'      => route('categories')
            ]
        ];

        $metrics = $this->calculateMetrics();

        return view('backend.info.category', [
            'title'       => __('category.text_category'),
            'subtitle'    => __('category.text_category_list'),
            'breadcrumbs' => $breadcrumbs,
            'metrics'     => $metrics,
        ]);
    }

    public function getCategories(Request $request): JsonResponse
    {
        $params = [
            'search'           => $request->input('search.value'),
            'start'            => (int) $request->input('start', 0),
            'length'           => (int) $request->input('length', 10),
            'orderColumnIndex' => (int) $request->input('order.0.column', 1),
            'orderDirection'   => $request->input('order.0.dir', 'asc'),
        ];

        $result = PostCategory::getDataTable($params);

        $formattedData = $result['data']->map(function ($cat) {
            $viewUrl = url('/post/category/' . $cat->slug);

            return [
                'post_category_id'    => $cat->post_category_id,
                'primary_key'         => Crypt::encryptString((string) $cat->post_category_id),
                'post_category_title' => $cat->post_category_title,
                'slug'                => $cat->slug,
                'posts_count'         => (int) ($cat->posts_count ?? 0),
                'created_at'          => $cat->created_at ? $cat->created_at->format('d M Y, H:i') : '-',
                'view_url'            => $viewUrl,
                'can_delete'          => ((int) ($cat->posts_count ?? 0)) === 0,
            ];
        });

        return response()->json([
            'draw'            => (int) $request->input('draw'),
            'recordsTotal'    => $result['total'],
            'recordsFiltered' => $result['filtered'],
            'data'            => $formattedData,
        ]);
    }

    public function detail(Request $request): JsonResponse
    {
        $id = $this->resolveId($request->input('primary_key') ?? $request->input('id'));
        if (!$id) {
            return response()->json(['error' => 'ID kategori tidak valid'], 400);
        }

        $category = PostCategory::withCount('posts')->find($id);
        if (!$category) {
            return response()->json(['error' => 'Kategori tidak ditemukan'], 404);
        }

        return response()->json([
            'post_category_id'    => $category->post_category_id,
            'primary_key'         => Crypt::encryptString((string) $category->post_category_id),
            'post_category_title' => $category->post_category_title,
            'slug'                => $category->slug,
            'posts_count'         => (int) ($category->posts_count ?? 0),
            'view_url'            => url('/post/category/' . $category->slug),
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $json = ['error' => []];

        $name = trim($request->input('post_category_title', ''));
        if (empty($name)) {
            $json['error']['post_category_title'] = __('category.error_name_required');
        } elseif (mb_strlen($name) > 100) {
            $json['error']['post_category_title'] = __('category.error_name_max');
        }

        $primaryKeyInput = $request->input('primary_key');
        $id = $this->resolveId($primaryKeyInput);

        $customSlug = trim($request->input('slug', ''));
        $slug = PostCategory::generateUniqueSlug(!empty($customSlug) ? $customSlug : $name, $id);

        if (!empty($json['error'])) {
            return response()->json($json);
        }

        if ($id) {
            $category = PostCategory::find($id);
            if (!$category) {
                return response()->json(['error' => ['general' => 'Kategori tidak ditemukan']], 404);
            }

            $category->update([
                'post_category_title' => $name,
                'slug'                => $slug,
            ]);

            ActivityLog::record('update', 'category', 'Memperbarui kategori artikel "' . $name . '"', [
                'id'   => $id,
                'slug' => $slug,
            ]);

            $json['message'] = __('category.text_success_edit');
            $json['primary_key'] = Crypt::encryptString((string) $id);
            $json['slug'] = $slug;
        } else {
            $category = PostCategory::create([
                'post_category_title' => $name,
                'slug'                => $slug,
                'user_id'             => Auth::id() ?? 1,
            ]);

            ActivityLog::record('create', 'category', 'Membuat kategori artikel baru "' . $name . '"', [
                'id'   => $category->post_category_id,
                'slug' => $slug,
            ]);

            $json['message'] = __('category.text_success_add');
            $json['primary_key'] = Crypt::encryptString((string) $category->post_category_id);
            $json['slug'] = $slug;
        }

        $json['metrics'] = $this->calculateMetrics();

        return response()->json($json);
    }

    public function delete(Request $request): JsonResponse
    {
        $selected = $request->input('selected', []);
        if (empty($selected) && $request->filled('id')) {
            $selected = [$request->input('id')];
        }

        if (empty($selected)) {
            return response()->json(['warning' => __('category.select_min_one')]);
        }

        $resolvedIds = [];
        foreach ($selected as $item) {
            $id = $this->resolveId($item);
            if ($id) {
                $resolvedIds[] = $id;
            }
        }

        if (empty($resolvedIds)) {
            return response()->json(['warning' => __('category.select_min_one')]);
        }

        $categories = PostCategory::withCount('posts')->whereIn('post_category_id', $resolvedIds)->get();

        $blocked = [];
        $deletableIds = [];

        foreach ($categories as $cat) {
            if ($cat->posts_count > 0) {
                $blocked[] = __('category.warning_in_use', [
                    'name'  => $cat->post_category_title,
                    'count' => $cat->posts_count,
                ]);
            } else {
                $deletableIds[] = $cat->post_category_id;
            }
        }

        if (!empty($blocked)) {
            return response()->json([
                'warning' => implode('<br>', $blocked),
                'blocked' => true,
            ]);
        }

        if (!empty($deletableIds)) {
            PostCategory::whereIn('post_category_id', $deletableIds)->delete();

            ActivityLog::record('delete', 'category', 'Menghapus kategori artikel ID: ' . implode(', ', $deletableIds));
        }

        return response()->json([
            'message' => __('category.text_success_delete'),
            'metrics' => $this->calculateMetrics(),
        ]);
    }

    public function getMetrics(): JsonResponse
    {
        return response()->json($this->calculateMetrics());
    }

    private function calculateMetrics(): array
    {
        $total = PostCategory::count();
        $inUse = DB::table('post_tags')->distinct()->count('post_category_id');
        $empty = max(0, $total - $inUse);

        return [
            'total'  => $total,
            'active' => $inUse,
            'empty'  => $empty,
        ];
    }

    private function resolveId($key): ?int
    {
        if (empty($key)) {
            return null;
        }

        if (is_numeric($key)) {
            return (int) $key;
        }

        try {
            return (int) Crypt::decryptString($key);
        } catch (\Throwable $e) {
            return null;
        }
    }
}

