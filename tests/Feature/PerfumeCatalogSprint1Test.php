<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\PerfumeBrand;
use App\Models\FragranceProfile;
use App\Models\Product;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class PerfumeCatalogSprint1Test extends TestCase
{
    private function getAdminSession(): array
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        return [
            'user' => $user,
            'session' => ['user' => $user->toArray()],
        ];
    }

    public function test_unauthenticated_user_cannot_access_perfume_catalog(): void
    {
        $this->get('/admin/products')->assertRedirect('/login');
        $this->get('/admin/brands')->assertRedirect('/login');
        $this->get('/admin/fragrance-profiles')->assertRedirect('/login');
        $this->get('/admin/units')->assertRedirect('/login');
    }

    public function test_admin_can_access_products_view(): void
    {
        $auth = $this->getAdminSession();
        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get('/admin/products')
            ->assertStatus(200);
    }

    public function test_admin_can_access_brands_view(): void
    {
        $auth = $this->getAdminSession();
        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get('/admin/brands')
            ->assertStatus(200);
    }

    public function test_admin_can_access_fragrance_profiles_view(): void
    {
        $auth = $this->getAdminSession();
        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get('/admin/fragrance-profiles')
            ->assertStatus(200);
    }

    public function test_admin_can_access_units_view(): void
    {
        $auth = $this->getAdminSession();
        $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->get('/admin/units')
            ->assertStatus(200);
    }

    public function test_perfume_datatables_endpoints_return_valid_data(): void
    {
        $auth = $this->getAdminSession();
        $dtParams = [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => ''],
            'order' => [['column' => 0, 'dir' => 'asc']],
        ];

        // Products DataTables
        $response = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson('/admin/products/datatables?' . http_build_query($dtParams));
        $response->assertStatus(200)
            ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);
        $this->assertGreaterThan(0, $response->json('recordsTotal'));

        // Brands DataTables
        $response = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson('/admin/brands/datatables?' . http_build_query($dtParams));
        $response->assertStatus(200)
            ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);
        $this->assertGreaterThan(0, $response->json('recordsTotal'));

        // Fragrance Profiles DataTables
        $response = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson('/admin/fragrance-profiles/datatables?' . http_build_query($dtParams));
        $response->assertStatus(200)
            ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);
        $this->assertGreaterThan(0, $response->json('recordsTotal'));

        // Units DataTables
        $response = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson('/admin/units/datatables?' . http_build_query($dtParams));
        $response->assertStatus(200)
            ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);
        $this->assertGreaterThan(0, $response->json('recordsTotal'));
    }

    public function test_can_create_update_toggle_and_delete_brand(): void
    {
        $auth = $this->getAdminSession();

        // 1. Save new brand
        $saveResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/brands/save', [
                'name' => 'Symrise Test Fragrance',
                'type' => 'manufacturer',
                'country' => 'Jerman',
                'description' => 'Test brand producer description',
                'is_active' => 1,
            ]);

        $saveResponse->assertStatus(200)
            ->assertJson(['success' => __('perfume.success_save')]);

        $brand = PerfumeBrand::where('name', 'Symrise Test Fragrance')->first();
        $this->assertNotNull($brand);
        $this->assertEquals('manufacturer', $brand->type);
        $this->assertEquals('symrise-test-fragrance', $brand->slug);

        $primaryKey = Crypt::encryptString((string) $brand->id);

        // 2. Toggle status
        $toggleResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/brands/toggle-status', [
                'primary_key' => $primaryKey,
            ]);

        $toggleResponse->assertStatus(200)
            ->assertJson(['success' => __('perfume.success_status')]);
        $brand->refresh();
        $this->assertFalse((bool) $brand->is_active);

        // 3. Delete brand
        $deleteResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/brands/delete', [
                'selected' => [$primaryKey],
            ]);

        $deleteResponse->assertStatus(200);
        $this->assertNull(PerfumeBrand::find($brand->id));
    }

    public function test_can_create_update_toggle_and_delete_unit(): void
    {
        $auth = $this->getAdminSession();

        // 1. Create Unit
        $saveResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/units/save', [
                'name' => 'Drum Besi',
                'symbol' => 'drm_test',
                'type' => 'package',
                'is_active' => 1,
            ]);

        $saveResponse->assertStatus(200)
            ->assertJson(['success' => __('perfume.success_save')]);

        $unit = Unit::where('symbol', 'drm_test')->first();
        $this->assertNotNull($unit);
        $this->assertEquals('package', $unit->type);

        $primaryKey = Crypt::encryptString((string) $unit->id);

        // 2. Toggle Status
        $toggleResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/units/toggle-status', [
                'primary_key' => $primaryKey,
            ]);

        $toggleResponse->assertStatus(200);
        $unit->refresh();
        $this->assertFalse((bool) $unit->is_active);

        // 3. Delete Unit
        $deleteResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/units/delete', [
                'selected' => [$primaryKey],
            ]);

        $deleteResponse->assertStatus(200);
        $this->assertNull(Unit::find($unit->id));
    }

    public function test_can_create_perfume_product_with_multi_units_and_tiered_prices(): void
    {
        $auth = $this->getAdminSession();

        $baseUnit = Unit::where('symbol', 'gr')->first();
        $secondaryUnit = Unit::where('symbol', 'klg')->first();
        $brand = PerfumeBrand::where('name', 'Luzi')->first();
        $profile = FragranceProfile::first();

        // 1. Create Product
        $postData = [
            'product_code' => 'TEST-ROUGE-01',
            'name' => 'Test Fragrance Oil Premium',
            'type' => 'fragrance_oil',
            'brand_id' => $brand?->id,
            'fragrance_profile_id' => $profile?->id,
            'gender' => 'unisex',
            'top_notes' => 'Red Berries, Bergamot',
            'middle_notes' => 'Rose Damask, Jasmine',
            'base_notes' => 'Amber, Oakmoss, Vanilla',
            'base_unit_id' => $baseUnit?->id,
            'cost_price' => 1200.00,
            'retail_price' => 2500.00,
            'stock_quantity' => 5000.00,
            'min_stock_alert' => 500.00,
            'description' => 'Test perfume product description',
            'is_active' => 1,
            'product_units' => [
                [
                    'unit_id' => $secondaryUnit?->id,
                    'multiplier' => 1000.00,
                    'barcode' => 'KLG-TEST-01',
                    'cost_price' => 1100000.00,
                    'retail_price' => 2200000.00,
                ],
            ],
            'tier_prices' => [
                [
                    'unit_id' => $baseUnit?->id,
                    'customer_type' => 'all',
                    'min_quantity' => 100.00,
                    'max_quantity' => 499.00,
                    'price' => 2300.00,
                ],
                [
                    'unit_id' => $baseUnit?->id,
                    'customer_type' => 'all',
                    'min_quantity' => 500.00,
                    'max_quantity' => null,
                    'price' => 2100.00,
                ],
            ],
        ];

        $saveResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/products/save', $postData);

        $saveResponse->assertStatus(200)
            ->assertJson(['success' => __('perfume.success_save')]);

        $product = Product::with(['productUnits', 'tierPrices'])->where('product_code', 'TEST-ROUGE-01')->first();
        $this->assertNotNull($product);
        $this->assertEquals('Test Fragrance Oil Premium', $product->name);
        $this->assertCount(1, $product->productUnits);
        $this->assertCount(2, $product->tierPrices);

        // 2. Test Quick Search API
        $searchResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->getJson('/admin/products/quick-search?q=TEST-ROUGE-01');

        $searchResponse->assertStatus(200)
            ->assertJsonFragment(['product_code' => 'TEST-ROUGE-01']);

        $primaryKey = Crypt::encryptString((string) $product->id);

        // 3. Toggle Status
        $toggleResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/products/toggle-status', [
                'primary_key' => $primaryKey,
            ]);

        $toggleResponse->assertStatus(200);
        $product->refresh();
        $this->assertFalse((bool) $product->is_active);

        // 4. Delete Product
        $deleteResponse = $this->actingAs($auth['user'])
            ->withSession($auth['session'])
            ->postJson('/admin/products/delete', [
                'selected' => [$primaryKey],
            ]);

        $deleteResponse->assertStatus(200);
        $this->assertNull(Product::find($product->id));
    }
}
