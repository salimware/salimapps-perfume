<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;

class StarterkitTest extends TestCase
{
    /**
     * Test public homepage is accessible.
     */
    public function test_homepage_is_accessible(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    /**
     * Test login page is accessible.
     */
    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    /**
     * Test login AJAX validation with empty credentials.
     */
    public function test_login_validation_requires_username_and_password(): void
    {
        $response = $this->postJson('/login', [
            'username' => '',
            'password' => '',
        ]);

        $response->assertStatus(200)
                 ->assertJson([
                     'status' => 'error',
                 ]);
    }

    /**
     * Test unauthenticated user is redirected to login.
     */
    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    /**
     * Test authenticated admin user can access dashboard and modules.
     */
    public function test_authenticated_admin_can_access_modules(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        $sessionData = [
            'user' => $user->toArray(),
        ];

        // Access dashboard
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/dashboard');
        $response->assertStatus(200);

        // Access pages
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/pages');
        $response->assertStatus(200);

        // Access posts
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/posts');
        $response->assertStatus(200);

        // Access config
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/config');
        $response->assertStatus(200);

        // Access file manager
        $response = $this->actingAs($user)->withSession($sessionData)->get('/filemanager');
        $response->assertStatus(200);
    }

    /**
     * Test admin DataTables endpoints return valid JSON structures.
     */
    public function test_datatables_endpoints_return_json(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        $sessionData = [
            'user' => $user->toArray(),
        ];

        $dtParams = [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => ''],
            'order' => [
                ['column' => 0, 'dir' => 'desc']
            ],
            'filter' => 0,
        ];

        // Pages datatables
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/pages/datatables?' . http_build_query($dtParams));
        $response->assertStatus(200)->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

        // Posts datatables
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/posts/datatables?' . http_build_query($dtParams));
        $response->assertStatus(200)->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

        // Users datatables
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/users/datatables?' . http_build_query($dtParams));
        $response->assertStatus(200)->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

        // Usergroup datatables
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/usergroup/datatables?' . http_build_query($dtParams));
        $response->assertStatus(200)->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

        // Customers datatables
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/customers/datatables?' . http_build_query($dtParams));
        $response->assertStatus(200)->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

        // Mail template datatables
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/mailtemplate/datatables?' . http_build_query($dtParams));
        $response->assertStatus(200)->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);
    }

    /**
     * Test DataTables handles malicious order parameters and out-of-bound indexes safely.
     */
    public function test_datatables_handles_malformed_order_and_bounds_safely(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        $sessionData = [
            'user' => $user->toArray(),
        ];

        // Intentionally malicious and out-of-bounds parameters
        $maliciousParams = [
            'draw' => 1,
            'start' => -10,
            'length' => 999999,
            'search' => ['value' => "test%' OR '1'='1"],
            'order' => [
                ['column' => 99999, 'dir' => "desc; DROP TABLE users; --"]
            ],
            'filter' => 0,
        ];

        // Should NOT crash or throw 500 error, must handle gracefully and return 200 JSON
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/users/datatables?' . http_build_query($maliciousParams));
        $response->assertStatus(200)->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/pages/datatables?' . http_build_query($maliciousParams));
        $response->assertStatus(200)->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/posts/datatables?' . http_build_query($maliciousParams));
        $response->assertStatus(200)->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);
    }

    /**
     * Test saving dynamic section sanitizes malicious HTML content.
     */
    public function test_section_saves_sanitized_content(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        $sessionData = [
            'user' => $user->toArray(),
        ];

        $payload = [
            'design_section_title' => 'Promo Ramadhan',
            'design_section_content' => '<p>Dapatkan diskon 50%!</p><script>alert("hacked")</script><img src="x" onerror="steal()">',
            'section_id' => '',
        ];

        $response = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/design/savesection', $payload);
        $response->assertStatus(200)->assertJson(['status' => 'success']);

        // Verify content in database is clean of script and onerror
        $section = \Illuminate\Support\Facades\DB::table('sections')->where('section_name', 'Promo Ramadhan')->first();
        $this->assertNotNull($section);
        $this->assertStringNotContainsString('<script', $section->content);
        $this->assertStringNotContainsString('onerror', $section->content);
        $this->assertStringContainsString('Dapatkan diskon 50%!', $section->content);

        // Cleanup test record
        \Illuminate\Support\Facades\DB::table('sections')->where('section_name', 'Promo Ramadhan')->delete();
    }

    /**
     * Test uploading an image for Summernote section returns public storage URL.
     */
    public function test_section_image_upload_endpoint(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        $sessionData = [
            'user' => $user->toArray(),
        ];

        \Illuminate\Support\Facades\Storage::fake('public');

        $file = \Illuminate\Http\UploadedFile::fake()->image('section_banner.jpg', 800, 600);

        $response = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/design/upload-image', [
                'image' => $file,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Image uploaded successfully',
            ])
            ->assertJsonStructure(['status', 'url', 'message']);
    }
}
