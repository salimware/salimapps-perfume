<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Config;
use App\Models\FragranceProfile;
use App\Models\PerfumeBrand;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerfumeCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $brandId = !empty($request->input('brand')) ? (int) $request->input('brand') : null;
        $profileId = !empty($request->input('profile')) ? (int) $request->input('profile') : null;
        $gender = trim((string) $request->input('gender', ''));
        $type = trim((string) $request->input('type', ''));

        $query = Product::query()
            ->with(['brand', 'inspirationBrand', 'fragranceProfile', 'baseUnit', 'productUnits.unit'])
            ->where('is_active', true);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('product_code', 'like', "%{$search}%")
                    ->orWhere('top_notes', 'like', "%{$search}%")
                    ->orWhere('middle_notes', 'like', "%{$search}%")
                    ->orWhere('base_notes', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($brandId) {
            $query->where(function ($q) use ($brandId) {
                $q->where('brand_id', $brandId)
                    ->orWhere('inspiration_brand_id', $brandId);
            });
        }

        if ($profileId) {
            $query->where('fragrance_profile_id', $profileId);
        }

        if ($gender !== '' && $gender !== 'all') {
            $query->where('gender', $gender);
        }

        if ($type !== '' && $type !== 'all') {
            $query->where('type', $type);
        } else {
            // Default: show fragrance oils and finished perfumes
            $query->whereIn('type', ['fragrance_oil', 'finished_perfume']);
        }

        $products = $query->orderBy('name', 'asc')->paginate(12)->withQueryString();

        $brands = PerfumeBrand::query()->where('is_active', true)->orderBy('name')->get();
        $profiles = FragranceProfile::query()->where('is_active', true)->orderBy('name')->get();

        $waPhone = Config::getConfig('whatsapp_phone') ?: Config::getConfig('phone') ?: '628123456789';
        $waPhoneClean = preg_replace('/[^0-9]/', '', (string) $waPhone);
        if (str_starts_with($waPhoneClean, '0')) {
            $waPhoneClean = '62' . substr($waPhoneClean, 1);
        }

        return view('frontend.perfume.catalog', [
            'title' => 'Katalog Aroma & Parfum Eksklusif - ' . (Config::getConfig('web_name') ?: 'Salim Perfume'),
            'products' => $products,
            'brands' => $brands,
            'profiles' => $profiles,
            'search' => $search,
            'selectedBrand' => $brandId,
            'selectedProfile' => $profileId,
            'selectedGender' => $gender,
            'selectedType' => $type,
            'waPhone' => $waPhoneClean,
        ]);
    }

    public function show(string $slug): View
    {
        $product = Product::query()
            ->with(['brand', 'inspirationBrand', 'fragranceProfile', 'baseUnit', 'productUnits.unit', 'tierPrices'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Related fragrances from the same olfactory family
        $relatedProducts = Product::query()
            ->with(['brand', 'fragranceProfile'])
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where('fragrance_profile_id', $product->fragrance_profile_id)
            ->take(4)
            ->get();

        $waPhone = Config::getConfig('whatsapp_phone') ?: Config::getConfig('phone') ?: '628123456789';
        $waPhoneClean = preg_replace('/[^0-9]/', '', (string) $waPhone);
        if (str_starts_with($waPhoneClean, '0')) {
            $waPhoneClean = '62' . substr($waPhoneClean, 1);
        }

        $orderText = urlencode(
            "Halo Admin Salim Perfume,\n\n" .
            "Saya tertarik dan ingin memesan parfum:\n" .
            "- Nama Aroma: {$product->name}\n" .
            "- Kode: {$product->product_code}\n" .
            "- Kategori: " . ($product->type === 'fragrance_oil' ? 'Bibit Parfum Murni' : 'Eau de Parfum Siap Pakai') . "\n" .
            "- Harga Acuan: Rp " . number_format((float) $product->retail_price, 0, ',', '.') . "\n\n" .
            "Mohon info ketersediaan stok & opsi botol racikannya. Terima kasih!"
        );

        $waUrl = "https://api.whatsapp.com/send?phone={$waPhoneClean}&text={$orderText}";

        return view('frontend.perfume.show', [
            'title' => "{$product->name} - Parfum & Aroma",
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'waUrl' => $waUrl,
            'waPhone' => $waPhoneClean,
        ]);
    }

    public function apiSearch(Request $request): JsonResponse
    {
        $query = trim((string) $request->input('term', ''));
        if (strlen($query) < 2) {
            return response()->json(['results' => []]);
        }

        $products = Product::query()
            ->with('fragranceProfile')
            ->where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('product_code', 'like', "%{$query}%");
            })
            ->take(10)
            ->get();

        $results = [];
        foreach ($products as $p) {
            $results[] = [
                'id' => $p->id,
                'name' => $p->name,
                'code' => $p->product_code,
                'url' => route('catalog.perfume.show', ['slug' => $p->slug]),
                'price' => 'Rp ' . number_format((float) $p->retail_price, 0, ',', '.'),
                'profile' => $p->fragranceProfile?->name ?? 'Parfum',
            ];
        }

        return response()->json(['results' => $results]);
    }
}
