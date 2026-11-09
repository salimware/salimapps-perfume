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
     * Test login page is accessible and renders config_image logo dynamically.
     */
    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('login-left-logo');
        $response->assertSee('brand-logo-right');

        // Test with custom config_image
        \Illuminate\Support\Facades\DB::table('configs')->where('code', 'config')->where('key', 'config_image')->update([
            'value' => 'uploads/images/default/general/sws-logo.png'
        ]);

        $customResponse = $this->get('/login');
        $customResponse->assertStatus(200);
        $customResponse->assertSee('/storage/uploads/images/default/general/sws-logo.png');

        // Custom config_image was tested; TestCase::tearDown() restores original config_image automatically.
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
        $response->assertStatus(200)->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data' => [
                '*' => ['post_id', 'image', 'date_added', 'title', 'status', 'full_name', 'edit', 'view', 'encrypt_id', 'categories', 'views', 'views_formatted']
            ]
        ]);

        // Posts index page contains image column header
        $postPageResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/posts');
        $postPageResponse->assertStatus(200);
        $this->assertTrue(
            str_contains($postPageResponse->getContent(), __('post.column_image')),
            'Posts page must render the image column header.'
        );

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

    /**
     * Test file manager directory traversal protection, creation, and Flysystem v3 deletion.
     */
    public function test_filemanager_operations_and_traversal_protection(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        $sessionData = [
            'user' => $user->toArray(),
        ];

        \Illuminate\Support\Facades\Storage::fake('public');

        // Test path traversal attempt is neutralized
        $response = $this->actingAs($user)
            ->withSession($sessionData)
            ->get('/filemanager?directory=../../etc/passwd');
        $response->assertStatus(200);

        // Test create folder
        $createResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/filemanager/folder', [
                'folder' => 'test-gallery',
            ]);
        $createResponse->assertStatus(200)->assertJson(['status' => 'success']);

        // Verify folder exists
        $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('public')->directoryExists('uploads/images/default/test-gallery'));

        // Put a dummy file in the folder
        \Illuminate\Support\Facades\Storage::disk('public')->put('uploads/images/default/test-gallery/dummy.jpg', 'fake-image-bytes');
        $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('public')->fileExists('uploads/images/default/test-gallery/dummy.jpg'));

        // Delete file and folder via remove endpoint (Flysystem v3 compatible)
        $deleteResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/filemanager/remove', [
                'path' => [
                    'uploads/images/default/test-gallery/dummy.jpg',
                    'uploads/images/default/test-gallery',
                ],
            ]);

        $deleteResponse->assertStatus(200)->assertJson(['status' => 'success']);
        $this->assertFalse(\Illuminate\Support\Facades\Storage::disk('public')->fileExists('uploads/images/default/test-gallery/dummy.jpg'));
        $this->assertFalse(\Illuminate\Support\Facades\Storage::disk('public')->directoryExists('uploads/images/default/test-gallery'));

        // Attempting to delete root or traversal path must be blocked
        $blockedResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/filemanager/remove', [
                'path' => [
                    'uploads/images/default',
                    '../../outside.php',
                ],
            ]);
        $blockedResponse->assertStatus(200)->assertJson(['status' => 'partial']);
    }

    /**
     * Test mail template save, delete, and broadcast submit validation.
     */
    public function test_mail_template_lifecycle_and_delete(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        $sessionData = [
            'user' => $user->toArray(),
        ];

        // 1. Save mail template
        $saveResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/mailtemplate/save', [
                'template_name' => 'Newsletter Test 2026',
                'content' => '<p>Hello {customer_name}, welcome!</p>',
                'primary_key' => '',
            ]);

        $saveResponse->assertStatus(200)->assertJson(['status' => 'success']);

        $template = \App\Models\Email::where('template_name', 'Newsletter Test 2026')->first();
        $this->assertNotNull($template);

        // 2. Broadcast submit with nonexistent template returns 404
        $broadcastResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/mail/submit', [
                'template_id' => 999999,
                'customer_id' => [1],
            ]);
        $broadcastResponse->assertStatus(404);

        // 3. Delete mail template via template.delete
        $deleteResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/mailtemplate/delete', [
                'selected' => [$template->template_id],
            ]);

        $deleteResponse->assertStatus(200)->assertJson(['status' => 'success']);

        // Verify template was deleted from mail_template table
        $checkTemplate = \App\Models\Email::where('template_id', $template->template_id)->first();
        $this->assertNull($checkTemplate);
    }

    /**
     * Test page save cleans HTML and duplicate functions properly.
     */
    public function test_page_save_sanitizes_html_and_duplicate_works(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        $sessionData = [
            'user' => $user->toArray(),
        ];

        // 1. Create page with XSS
        $saveResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/pages/save', [
                'title' => 'Security Audit Page',
                'content' => '<h1>Valid Title</h1><script>alert("hack")</script><img src="x" onerror="evil()"><p>Safe description</p>',
                'primary_key' => '',
            ]);

        $saveResponse->assertStatus(200)->assertJson(['status' => 'success']);

        $page = \App\Models\Page::where('title', 'Security Audit Page')->first();
        $this->assertNotNull($page);
        $this->assertStringNotContainsString('<script', $page->content);
        $this->assertStringNotContainsString('onerror', $page->content);
        $this->assertStringContainsString('Safe description', $page->content);

        // 2. Duplicate page
        $dupResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/pages/duplicate', [
                'primary_key' => \Illuminate\Support\Facades\Crypt::encryptString($page->page_id),
            ]);

        $dupResponse->assertStatus(200)->assertJson(['status' => 'success']);

        // Clean up test pages
        \App\Models\Page::where('title', 'Security Audit Page')->delete();
    }

    /**
     * Test post save cleans HTML and delete handles array without query error.
     */
    public function test_post_save_sanitizes_html_and_delete_array_succeeds(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        $sessionData = [
            'user' => $user->toArray(),
        ];

        // Ensure at least one category exists
        $catId = \Illuminate\Support\Facades\DB::table('post_category')->value('post_category_id');
        if (!$catId) {
            $catId = \Illuminate\Support\Facades\DB::table('post_category')->insertGetId([
                'post_category_title' => 'Tech News',
                'slug' => 'tech-news',
                'user_id' => $user->user_id,
                'created_at' => now(),
            ]);
        }

        // 1. Save post with XSS and category
        $saveResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/posts/save', [
                'title' => 'Blog Security Review',
                'content' => '<p>Good content</p><script>alert("stored xss")</script><iframe src="javascript:alert(1)"></iframe>',
                'category_id' => [$catId],
                'primary_key' => '',
            ]);

        $saveResponse->assertStatus(200)->assertJson(['status' => 'success']);

        $post = \App\Models\Post::where('title', 'Blog Security Review')->first();
        $this->assertNotNull($post);
        $this->assertStringNotContainsString('<script', $post->content);
        $this->assertStringNotContainsString('javascript:', $post->content);
        $this->assertStringContainsString('Good content', $post->content);

        // Verify post_tags was populated
        $tagCount = \Illuminate\Support\Facades\DB::table('post_tags')->where('post_id', $post->post_id)->count();
        $this->assertGreaterThan(0, $tagCount);

        // 2. Delete post using array of selected IDs (testing the whereIn bug fix)
        $deleteResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/posts/delete', [
                'selected' => [$post->post_id],
            ]);

        $deleteResponse->assertStatus(200)->assertJson(['status' => 'success']);

        // Verify post and tags deleted
        $this->assertNull(\App\Models\Post::where('post_id', $post->post_id)->first());
        $this->assertEquals(0, \Illuminate\Support\Facades\DB::table('post_tags')->where('post_id', $post->post_id)->count());
    }

    /**
     * Test asynchronous image uploads for Pages, Posts, and Mail Templates (preventing Base64).
     */
    public function test_pages_posts_and_mail_image_upload_endpoints(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        $sessionData = [
            'user' => $user->toArray(),
        ];

        \Illuminate\Support\Facades\Storage::fake('public');

        // 1. Pages upload
        $pageImage = \Illuminate\Http\UploadedFile::fake()->image('page_banner.png', 640, 480);
        $pageResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/pages/upload-image', ['image' => $pageImage]);

        $pageResponse->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonStructure(['status', 'url', 'message']);

        // 2. Posts upload
        $postImage = \Illuminate\Http\UploadedFile::fake()->image('post_featured.jpg', 800, 600);
        $postResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/posts/upload-image', ['image' => $postImage]);

        $postResponse->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonStructure(['status', 'url', 'message']);

        // 3. Mail template upload
        $mailImage = \Illuminate\Http\UploadedFile::fake()->image('mail_header.webp', 600, 300);
        $mailResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/mailtemplate/upload-image', ['image' => $mailImage]);

        $mailResponse->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonStructure(['status', 'url', 'message']);
    }

    /**
     * Test saving WhatsApp configuration in admin themes design.
     */
    public function test_whatsapp_config_can_be_saved_and_rendered_in_admin(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        $sessionData = [
            'user' => $user->toArray(),
        ];

        $saveResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/config/save', [
                'config_company'              => 'SalimApps',
                'config_whatsapp_status'      => '1',
                'config_whatsapp_phone'       => '6281234567890',
                'config_whatsapp_title'       => 'CS SalimApps',
                'config_whatsapp_description' => 'Ada yang bisa kami bantu?',
                'config_whatsapp_message'     => 'Halo admin SalimApps',
                'config_whatsapp_position'    => 'right',
            ]);

        $saveResponse->assertStatus(200)
            ->assertJson(['status' => 'success']);

        $configPage = $this->actingAs($user)
            ->withSession($sessionData)
            ->get('/admin/config');

        $configPage->assertStatus(200)
            ->assertSee('pills-whatsapp-tab')
            ->assertSee('toggle-whatsapp-status')
            ->assertSee('input-whatsapp-status')
            ->assertSee('6281234567890')
            ->assertSee('CS SalimApps');

        $designPage = $this->actingAs($user)
            ->withSession($sessionData)
            ->get('/admin/design');

        $designPage->assertStatus(200)
            ->assertDontSee('id="pills-whatsapp-tab"', false);
    }

    /**
     * Test frontend renders WhatsApp popup widget dynamically based on configuration.
     */
    public function test_frontend_renders_whatsapp_popup_widget(): void
    {
        // 1. When enabled
        \App\Models\Config::saveConfig('config', [
            'config_whatsapp_status'      => '1',
            'config_whatsapp_phone'       => '628999888777',
            'config_whatsapp_title'       => 'Support Bot',
            'config_whatsapp_description' => 'Halo pengunjung!',
            'config_whatsapp_message'     => 'Tanya produk',
            'config_whatsapp_position'    => 'right',
        ]);

        $response = $this->get('/');
        $response->assertStatus(200)
            ->assertSee('whatsapp-popup-widget')
            ->assertSee('628999888777')
            ->assertSee('Support Bot')
            ->assertSee('Halo pengunjung!');

        // 2. When disabled
        \App\Models\Config::saveConfig('config', [
            'config_whatsapp_status' => '0',
        ]);

        $responseDisabled = $this->get('/');
        $responseDisabled->assertStatus(200)
            ->assertDontSee('id="whatsapp-popup-widget"', false);
    }

    /**
     * Test hybrid component builder for sections (CRUD, getsection API, and frontend rendering).
     */
    public function test_section_hybrid_component_builder_crud_and_rendering(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        $sessionData = [
            'user' => $user->toArray(),
        ];

        // 1. Save CTA section
        $ctaResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/design/savesection', [
            'design_section_title' => 'Promo Spesial SalimApps',
            'design_section_type'  => 'cta',
            'cta_subtitle'         => 'Diskon 50% untuk langganan pertama Anda!',
            'cta_button_text'      => 'Klaim Promo',
            'cta_button_url'       => 'https://salimapps.com/promo',
            'cta_bg_color'         => 'success',
        ]);
        $ctaResponse->assertStatus(200)->assertJson(['status' => 'success']);

        $ctaSection = \Illuminate\Support\Facades\DB::table('sections')
            ->where('section_name', 'Promo Spesial SalimApps')
            ->first();
        $this->assertNotNull($ctaSection);
        $this->assertEquals('cta', $ctaSection->section_type);

        // 2. Save Features section
        $featResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/design/savesection', [
            'design_section_title' => 'Fitur Unggulan SalimApps',
            'design_section_type'  => 'features',
            'features_subtitle'    => 'Solusi cerdas untuk semua kebutuhan digital',
            'features'             => [
                [
                    'icon'        => 'fa-solid fa-bolt',
                    'title'       => 'Akselerasi Kilat',
                    'description' => 'Kecepatan pemrosesan data luar biasa cepat.',
                ],
                [
                    'icon'        => 'fa-solid fa-shield-halved',
                    'title'       => 'Privasi & Proteksi',
                    'description' => 'Standar perlindungan data enterprise.',
                ],
            ],
        ]);
        $featResponse->assertStatus(200)->assertJson(['status' => 'success']);

        $featSection = \Illuminate\Support\Facades\DB::table('sections')
            ->where('section_name', 'Fitur Unggulan SalimApps')
            ->first();
        $this->assertNotNull($featSection);
        $this->assertEquals('features', $featSection->section_type);

        // 3. Save Latest Posts section
        $postsResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/design/savesection', [
            'design_section_title' => 'Wawasan Terkini',
            'design_section_type'  => 'latest_posts',
            'posts_subtitle'       => 'Artikel inspiratif seputar teknologi',
            'posts_count'          => 3,
        ]);
        $postsResponse->assertStatus(200)->assertJson(['status' => 'success']);

        $latestSection = \Illuminate\Support\Facades\DB::table('sections')
            ->where('section_name', 'Wawasan Terkini')
            ->first();
        $this->assertNotNull($latestSection);
        $this->assertEquals('latest_posts', $latestSection->section_type);

        // 4. Test getsection API endpoint
        $getSectionResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/design/getsection', [
            'section_id' => $ctaSection->section_id,
        ]);
        $getSectionResponse->assertStatus(200)
            ->assertJson([
                'title' => 'Promo Spesial SalimApps',
                'type'  => 'cta',
                'data'  => [
                    'subtitle'    => 'Diskon 50% untuk langganan pertama Anda!',
                    'button_text' => 'Klaim Promo',
                    'button_url'  => 'https://salimapps.com/promo',
                    'bg_color'    => 'success',
                ],
            ]);

        // 5. Test admin design page displays badges
        $designPage = $this->actingAs($user)->withSession($sessionData)->get('/admin/design');
        $designPage->assertStatus(200)
            ->assertSee('Promo Spesial SalimApps')
            ->assertSee('Fitur Unggulan SalimApps')
            ->assertSee('Wawasan Terkini')
            ->assertSee('CTA')
            ->assertSee('Fitur')
            ->assertSee('Blog');

        // 6. Test frontend homepage renders all components seamlessly
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200)
            // CTA section
            ->assertSee('section-cta')
            ->assertSee('Promo Spesial SalimApps')
            ->assertSee('Diskon 50% untuk langganan pertama Anda!')
            ->assertSee('Klaim Promo')
            ->assertSee('https://salimapps.com/promo')
            // Features section
            ->assertSee('section-features')
            ->assertSee('Fitur Unggulan SalimApps')
            ->assertSee('Solusi cerdas untuk semua kebutuhan digital')
            ->assertSee('Akselerasi Kilat')
            ->assertSee('Privasi & Proteksi')
            // Latest posts section
            ->assertSee('section-latest-posts')
            ->assertSee('Wawasan Terkini')
            ->assertSee('Artikel inspiratif seputar teknologi');

        // Cleanup test sections
        \Illuminate\Support\Facades\DB::table('sections')->whereIn('section_id', [
            $ctaSection->section_id,
            $featSection->section_id,
            $latestSection->section_id,
        ])->delete();
    }

    /**
     * Test multiple language switcher and UI localization across frontend and backend.
     */
    public function test_locale_switch_and_ui_translations(): void
    {
        // 1. Test switching to Indonesian
        $responseId = $this->get('/lang/id');
        $responseId->assertStatus(302);
        $responseId->assertSessionHas('locale', 'id');

        // 2. Test switching to English
        $responseEn = $this->get('/lang/en');
        $responseEn->assertStatus(302);
        $responseEn->assertSessionHas('locale', 'en');

        // 3. Test invalid locale is ignored safely
        $responseInvalid = $this->get('/lang/invalid_lang');
        $responseInvalid->assertStatus(302);

        // 4. Test frontend UI reflects Indonesian locale
        $homeId = $this->withSession(['locale' => 'id'])->get('/');
        $homeId->assertStatus(200)
            ->assertSee('lang="id"', false)
            ->assertSee('Pesan Sekarang')
            ->assertSee('Layanan Kami')
            ->assertSee('Menu Navigasi');

        // 5. Test frontend UI reflects English locale
        $homeEn = $this->withSession(['locale' => 'en'])->get('/');
        $homeEn->assertStatus(200)
            ->assertSee('lang="en"', false)
            ->assertSee('Order Now')
            ->assertSee('Our Service')
            ->assertSee('Footer Menu');

        // 6. Test backend admin UI reflects locale
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if ($user) {
            $adminSessionId = [
                'user'   => $user->toArray(),
                'locale' => 'id',
            ];

            $adminId = $this->actingAs($user)->withSession($adminSessionId)->get('/admin/dashboard');
            $adminId->assertStatus(200)
                ->assertSee('lang="id"', false)
                ->assertSee('dropdown-language')
                ->assertSee('Dasbor')
                ->assertSee('Informasi');

            $adminSessionEn = [
                'user'   => $user->toArray(),
                'locale' => 'en',
            ];

            $adminEn = $this->actingAs($user)->withSession($adminSessionEn)->get('/admin/dashboard');
            $adminEn->assertStatus(200)
                ->assertSee('lang="en"', false)
                ->assertSee('dropdown-language')
                ->assertSee('Dashboard')
                ->assertSee('Information');
        }
    }

    /**
     * Test announcement bar and cookie consent config saving and frontend rendering.
     */
    public function test_announcement_and_cookie_consent_config_and_rendering(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found.');
        }

        $sessionData = ['user' => $user->toArray()];

        // 1. Save announcement and cookie configs via system configuration
        $saveResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/config/save', [
                'config_company'                => 'SalimApps',
                'config_announcement_status'    => '1',
                'config_announcement_text'      => 'Diskon Spesial 50% Khusus Hari Ini',
                'config_announcement_link'      => '/contact',
                'config_announcement_link_text' => 'Klaim Sekarang',
                'config_cookie_consent_status'  => '1',
                'config_cookie_consent_text'    => 'Situs ini menggunakan cookie untuk pengalaman optimal.',
                'config_cookie_consent_btn'     => 'Saya Setuju',
            ]);

        $saveResponse->assertStatus(200)->assertJson(['status' => 'success']);

        // Verify tabs rendered in /admin/config
        $configPage = $this->actingAs($user)
            ->withSession($sessionData)
            ->get('/admin/config');
        $configPage->assertStatus(200)
            ->assertSee('pills-announcement-tab')
            ->assertSee('pills-cookie-tab');

        // Verify duplicate tabs removed from /admin/design
        $designPage = $this->actingAs($user)
            ->withSession($sessionData)
            ->get('/admin/design');
        $designPage->assertStatus(200)
            ->assertDontSee('id="pills-announcement-tab"', false)
            ->assertDontSee('id="pills-cookie-tab"', false);

        // 2. Verify rendering on frontend
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200)
            ->assertSee('id="site-announcement-bar"', false)
            ->assertSee('Diskon Spesial 50% Khusus Hari Ini')
            ->assertSee('Klaim Sekarang')
            ->assertSee('id="cookie-consent-banner"', false)
            ->assertSee('Situs ini menggunakan cookie untuk pengalaman optimal.')
            ->assertSee('Saya Setuju');
    }

    /**
     * Test SEO Meta tags customization for Pages and Posts.
     */
    public function test_seo_meta_per_page_and_post(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found.');
        }

        $sessionData = ['user' => $user->toArray()];

        // 1. Create a page with custom SEO meta
        $pageResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/pages/save', [
                'title'            => 'Tentang Kami SEO Test',
                'meta_title'       => 'Tentang Kami - SalimApps Digital Leader',
                'meta_description' => 'Pelajari profil perusahaan kami yang berpengalaman di bidang IT.',
                'meta_keywords'    => 'tentang kami, salimapps, software',
                'content'          => '<p>Halaman tentang kami resmi.</p>',
                'primary_key'      => '',
            ]);

        $pageResponse->assertStatus(200)->assertJson(['status' => 'success']);

        $page = \App\Models\Page::where('title', 'Tentang Kami SEO Test')->first();
        $this->assertNotNull($page);
        $this->assertEquals('Tentang Kami - SalimApps Digital Leader', $page->meta_title);

        // 2. View page on frontend and verify SEO tags
        $viewPageResponse = $this->get('/page/' . $page->slug);
        $viewPageResponse->assertStatus(200)
            ->assertSee('Tentang Kami - SalimApps Digital Leader')
            ->assertSee('Pelajari profil perusahaan kami yang berpengalaman di bidang IT.')
            ->assertSee('tentang kami, salimapps, software');

        // 3. Create a post with custom SEO meta
        $postResponse = $this->actingAs($user)
            ->withSession($sessionData)
            ->postJson('/admin/posts/save', [
                'title'            => 'Artikel SEO Modern 2026',
                'meta_title'       => 'Artikel SEO Modern Terbaik 2026',
                'meta_description' => 'Panduan lengkap optimasi website dengan teknik SEO terkini.',
                'meta_keywords'    => 'seo, panduan, tutorial',
                'content'          => '<p>Isi artikel mendalam tentang SEO.</p>',
                'primary_key'      => '',
            ]);

        $postResponse->assertStatus(200)->assertJson(['status' => 'success']);

        $post = \App\Models\Post::where('title', 'Artikel SEO Modern 2026')->first();
        $this->assertNotNull($post);
        $this->assertEquals('Artikel SEO Modern Terbaik 2026', $post->meta_title);

        // 4. View post on frontend and verify SEO tags
        $viewPostResponse = $this->get('/post/' . $post->slug);
        $viewPostResponse->assertStatus(200)
            ->assertSee('Artikel SEO Modern Terbaik 2026')
            ->assertSee('Panduan lengkap optimasi website dengan teknik SEO terkini.')
            ->assertSee('seo, panduan, tutorial');
        $this->assertEquals(1, $post->fresh()->views);
        $viewPostResponse->assertSee('bi-eye', false);

        // Cleanup
        $page->delete();
        $post->delete();
    }

    /**
     * Test contact form frontend submission and admin inbox operations.
     */
    public function test_contact_form_submission_and_admin_inbox(): void
    {
        // Ensure Turnstile is disabled for basic contact test
        \App\Models\Config::saveConfig('config', [
            'config_turnstile_status' => '0',
        ]);

        // 1. Frontend contact page is accessible
        $contactPage = $this->withSession(['locale' => 'id'])->get('/contact');
        $contactPage->assertStatus(200)->assertSee('Hubungi Kami');

        // 2. Honeypot traps bots
        $botResponse = $this->postJson('/contact/send', [
            'name'        => 'Spam Bot',
            'email'       => 'bot@spam.com',
            'subject'     => 'Spam Subject',
            'message'     => 'Buy crypto here',
            'website_url' => 'http://spam-link.com',
        ]);
        $botResponse->assertStatus(200)->assertJson(['status' => 'success']);
        $this->assertNull(\App\Models\Contact::where('email', 'bot@spam.com')->first());

        // 3. Validation failure
        $failResponse = $this->postJson('/contact/send', [
            'name' => '',
        ]);
        $failResponse->assertStatus(422)->assertJson(['status' => 'error']);

        // 4. Successful submission
        $sendResponse = $this->postJson('/contact/send', [
            'name'    => 'Ahmad Salim',
            'email'   => 'ahmad@example.com',
            'phone'   => '08123456789',
            'subject' => 'Tanya Layanan Custom CMS',
            'message' => 'Halo, saya ingin bertanya mengenai kustomisasi fitur starterkit ini.',
        ]);
        $sendResponse->assertStatus(200)->assertJson(['status' => 'success']);

        $contact = \App\Models\Contact::where('email', 'ahmad@example.com')->first();
        $this->assertNotNull($contact);
        $this->assertEquals(0, $contact->status); // Unread

        // 5. Admin can view contact in Datatables
        $user = User::with('userGroup')->where('role', 'admin')->first();
        if ($user) {
            $sessionData = ['user' => $user->toArray()];

            $adminPage = $this->actingAs($user)->withSession(array_merge($sessionData, ['locale' => 'id']))->get('/admin/contacts');
            $adminPage->assertStatus(200)->assertSee('Pesan Masuk (Kontak)');

            $dtResponse = $this->actingAs($user)->withSession($sessionData)->getJson('/admin/contacts/datatables');
            $dtResponse->assertStatus(200)->assertJsonStructure(['data', 'recordsTotal']);

            // 6. Admin views detail -> marks as read (status = 1)
            $detailResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/contacts/detail', [
                'contact_id' => $contact->contact_id,
            ]);
            $detailResponse->assertStatus(200)->assertJson(['status' => 'success']);
            $this->assertEquals(1, $contact->fresh()->status);

            // 7. Admin updates status to replied (status = 2)
            $statusResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/contacts/status', [
                'contact_id' => $contact->contact_id,
                'status'     => 2,
            ]);
            $statusResponse->assertStatus(200)->assertJson(['status' => 'success']);
            $this->assertEquals(2, $contact->fresh()->status);

            // 8. Admin deletes contact
            $deleteResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/contacts/delete', [
                'selected' => [$contact->contact_id],
            ]);
            $deleteResponse->assertStatus(200)->assertJson(['status' => 'success']);
            $this->assertNull(\App\Models\Contact::find($contact->contact_id));
        }
    }

    /**
     * Test Cloudflare Turnstile Captcha integration on Contact form and Admin Config.
     */
    public function test_cloudflare_turnstile_captcha_and_contact_validation(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();
        $sessionData = $user ? ['user' => $user->toArray(), 'locale' => 'id'] : ['locale' => 'id'];

        // 1. Admin config page displays Turnstile Captcha tab
        if ($user) {
            $configPage = $this->actingAs($user)->withSession($sessionData)->get('/admin/config');
            $configPage->assertStatus(200)
                       ->assertSee('Cloudflare Turnstile')
                       ->assertSee('config_turnstile_site_key')
                       ->assertSee('config_turnstile_secret_key');

            // Save Turnstile configs via admin
            $saveResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/config/save', [
                'config_company'              => 'SalimApps Corp',
                'config_turnstile_status'     => '1',
                'config_turnstile_site_key'   => '0x4AAAAAAtestkey123',
                'config_turnstile_secret_key' => '1x0000000000000000000000000000000AA',
            ]);
            $saveResponse->assertStatus(200)->assertJson(['status' => 'success']);
        } else {
            \App\Models\Config::saveConfig('config', [
                'config_turnstile_status'     => '1',
                'config_turnstile_site_key'   => '0x4AAAAAAtestkey123',
                'config_turnstile_secret_key' => '1x0000000000000000000000000000000AA',
            ]);
        }

        // 2. Frontend contact page renders the Turnstile widget
        $contactPage = $this->get('/contact');
        $contactPage->assertStatus(200)
                    ->assertSee('challenges.cloudflare.com/turnstile/v0/api.js')
                    ->assertSee('0x4AAAAAAtestkey123')
                    ->assertSee('cf-turnstile');

        // 3. Submission fails if Turnstile token is missing
        $failMissingToken = $this->postJson('/contact/send', [
            'name'    => 'Budi Test',
            'email'   => 'budi@example.com',
            'subject' => 'Tes Pertanyaan',
            'message' => 'Pesan tanpa captcha token',
        ]);
        $failMissingToken->assertStatus(422)
                         ->assertJsonValidationErrors(['cf-turnstile-response']);

        // 4. Submission fails if Turnstile verification fails
        \App\Models\Config::saveConfig('config', [
            'config_turnstile_status'     => '1',
            'config_turnstile_site_key'   => '0x4AAAAAAtestkey123',
            'config_turnstile_secret_key' => 'secret_fail_key',
        ]);
        \Illuminate\Support\Facades\Http::fake([
            'https://challenges.cloudflare.com/*' => function ($request) {
                if ($request['secret'] === 'secret_fail_key') {
                    return \Illuminate\Support\Facades\Http::response(['success' => false], 200);
                }
                return \Illuminate\Support\Facades\Http::response(['success' => true], 200);
            },
        ]);

        $failVerify = $this->postJson('/contact/send', [
            'name'                  => 'Budi Test',
            'email'                 => 'budi@example.com',
            'subject'               => 'Tes Pertanyaan',
            'message'               => 'Pesan dengan token tidak valid',
            'cf-turnstile-response' => 'invalid-token-here',
        ]);
        $failVerify->assertStatus(422)
                   ->assertJsonValidationErrors(['cf-turnstile-response']);

        // 5. Submission succeeds with valid token (Cloudflare verification passes)
        \App\Models\Config::saveConfig('config', [
            'config_turnstile_status'     => '1',
            'config_turnstile_site_key'   => '0x4AAAAAAtestkey123',
            'config_turnstile_secret_key' => 'secret_valid_key',
        ]);

        $successResponse = $this->postJson('/contact/send', [
            'name'                  => 'Siti Rahma',
            'email'                 => 'siti@example.com',
            'phone'                 => '081299887766',
            'subject'               => 'Pertanyaan Layanan',
            'message'               => 'Halo admin, pesan ini terverifikasi captcha.',
            'cf-turnstile-response' => 'valid-turnstile-token',
        ]);
        $successResponse->assertStatus(200)
                        ->assertJson(['status' => 'success']);

        $savedContact = \App\Models\Contact::where('email', 'siti@example.com')->first();
        $this->assertNotNull($savedContact);
        $this->assertEquals('Pertanyaan Layanan', $savedContact->subject);

        // Turnstile configs tested; TestCase::tearDown() restores original configs automatically.
    }

    /**
     * Test FAQ and Testimonials dynamic section types in Component Builder.
     */
    public function test_section_faq_and_testimonials_component_builder_crud_and_rendering(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();
        $sessionData = $user ? ['user' => $user->toArray(), 'locale' => 'id'] : ['locale' => 'id'];

        if ($user) {
            // 1. Save FAQ Section
            $faqResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/design/savesection', [
                'design_section_title' => 'Pertanyaan yang Sering Diajukan',
                'design_section_type'  => 'faq',
                'faq_subtitle'         => 'Jawaban cepat seputar layanan kami',
                'faq'                  => [
                    [
                        'question' => 'Apakah ada garansi layanan?',
                        'answer'   => 'Ya, kami memberikan garansi pemeliharaan 3 bulan.',
                    ],
                    [
                        'question' => 'Bagaimana skema pembayaran?',
                        'answer'   => 'Pembayaran bertahap sesuai milestone proyek.',
                    ],
                ],
            ]);
            $faqResponse->assertStatus(200)->assertJson(['status' => 'success']);

            $faqSection = \Illuminate\Support\Facades\DB::table('sections')->where('section_name', 'Pertanyaan yang Sering Diajukan')->first();
            $this->assertNotNull($faqSection);
            $this->assertEquals('faq', $faqSection->section_type);

            // 2. Get FAQ Section JSON
            $getFaq = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/design/getsection', [
                'section_id' => $faqSection->section_id,
            ]);
            $getFaq->assertStatus(200)
                   ->assertJson([
                       'title' => 'Pertanyaan yang Sering Diajukan',
                       'type'  => 'faq',
                       'data'  => [
                           'subtitle' => 'Jawaban cepat seputar layanan kami',
                       ],
                   ]);

            // 3. Save Testimonials Section
            $testiResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/design/savesection', [
                'design_section_title'  => 'Ulasan Klien Kami',
                'design_section_type'   => 'testimonials',
                'testimonials_subtitle' => 'Kesan dan pengalaman bersama tim kami',
                'testimonials'          => [
                    [
                        'name'   => 'Budi Hartono',
                        'role'   => 'CTO PT Maju Sejahtera',
                        'rating' => 5,
                        'quote'  => 'Solusi yang sangat cepat, handal, dan profesional.',
                    ],
                    [
                        'name'   => 'Lestari Putri',
                        'role'   => 'Product Lead FinTech',
                        'rating' => 5,
                        'quote'  => 'Desain modern dan performa website luar biasa.',
                    ],
                ],
            ]);
            $testiResponse->assertStatus(200)->assertJson(['status' => 'success']);

            $testiSection = \Illuminate\Support\Facades\DB::table('sections')->where('section_name', 'Ulasan Klien Kami')->first();
            $this->assertNotNull($testiSection);
            $this->assertEquals('testimonials', $testiSection->section_type);

            // 4. Get Testimonials Section JSON
            $getTesti = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/design/getsection', [
                'section_id' => $testiSection->section_id,
            ]);
            $getTesti->assertStatus(200)
                     ->assertJson([
                         'title' => 'Ulasan Klien Kami',
                         'type'  => 'testimonials',
                         'data'  => [
                             'subtitle' => 'Kesan dan pengalaman bersama tim kami',
                         ],
                     ]);

            // 5. Frontend Homepage renders both sections
            $homeResponse = $this->get('/');
            $homeResponse->assertStatus(200)
                         ->assertSee('Pertanyaan yang Sering Diajukan')
                         ->assertSee('Apakah ada garansi layanan?')
                         ->assertSee('Ya, kami memberikan garansi pemeliharaan 3 bulan.')
                         ->assertSee('Ulasan Klien Kami')
                         ->assertSee('Budi Hartono')
                         ->assertSee('Solusi yang sangat cepat, handal, dan profesional.')
                         ->assertSee('testimonials-slider');

            // Cleanup test sections
            \Illuminate\Support\Facades\DB::table('sections')->whereIn('section_id', [$faqSection->section_id, $testiSection->section_id])->delete();
        }
    }

    /**
     * Test Section component builder for Clients + Logos (CRUD & frontend rendering).
     */
    public function test_section_clients_component_builder_crud_and_rendering(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();
        $sessionData = $user ? ['user' => $user->toArray(), 'locale' => 'id'] : ['locale' => 'id'];

        if ($user) {
            // 1. Save Clients Section
            $clientResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/design/savesection', [
                'design_section_title' => 'Klien & Partner Unggulan',
                'design_section_type'  => 'clients',
                'clients_subtitle'     => 'Dipercaya oleh berbagai institusi dan industri teknologi',
                'clients'              => [
                    [
                        'name'  => 'PT Solusi Teknologi Terpadu',
                        'image' => 'uploads/images/sections/client_test.png',
                        'url'   => 'https://example.com/client-1',
                    ],
                    [
                        'name'  => 'Bank Digital Nusantara',
                        'image' => '',
                        'url'   => 'https://example.com/client-2',
                    ],
                ],
            ]);
            $clientResponse->assertStatus(200)->assertJson(['status' => 'success']);

            $clientSection = \Illuminate\Support\Facades\DB::table('sections')->where('section_name', 'Klien & Partner Unggulan')->first();
            $this->assertNotNull($clientSection);
            $this->assertEquals('clients', $clientSection->section_type);

            // 2. Get Clients Section JSON
            $getClient = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/design/getsection', [
                'section_id' => $clientSection->section_id,
            ]);
            $getClient->assertStatus(200)
                      ->assertJson([
                          'title' => 'Klien & Partner Unggulan',
                          'type'  => 'clients',
                          'data'  => [
                              'subtitle' => 'Dipercaya oleh berbagai institusi dan industri teknologi',
                          ],
                      ]);

            // 3. Frontend Homepage renders client section (carousel)
            $homeResponse = $this->get('/');
            $homeResponse->assertStatus(200)
                         ->assertSee('Klien & Partner Unggulan')
                         ->assertSee('PT Solusi Teknologi Terpadu')
                         ->assertSee('Bank Digital Nusantara')
                         ->assertSee('clients-slider')
                         ->assertSee('swiper-slide');

            // 4. Admin design page includes Clients option
            $adminDesignResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/design');
            $adminDesignResponse->assertStatus(200)
                                ->assertSee('Logo Klien &amp; Partner', false)
                                ->assertSee('pane-section-clients', false);

            // Cleanup test section
            \Illuminate\Support\Facades\DB::table('sections')->where('section_id', $clientSection->section_id)->delete();
        }
    }

    /**
     * Test Section component builder for Portfolio (CRUD & frontend rendering).
     */
    public function test_section_portfolio_component_builder_crud_and_rendering(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();
        $sessionData = $user ? ['user' => $user->toArray(), 'locale' => 'id'] : ['locale' => 'id'];

        if ($user) {
            // 1. Save Portfolio Section
            $portfolioResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/design/savesection', [
                'design_section_title' => 'Portofolio Hasil Karya',
                'design_section_type'  => 'portfolio',
                'portfolio_subtitle'   => 'Beberapa proyek terbaik yang pernah kami kerjakan',
                'portfolio'            => [
                    [
                        'title'       => 'Aplikasi Point of Sale Kasir',
                        'category'    => 'Aplikasi Web',
                        'description' => 'Sistem kasir multi cabang dengan laporan penjualan real-time.',
                        'image'       => 'uploads/images/sections/portfolio_test.png',
                        'url'         => 'https://example.com/portfolio-1',
                    ],
                    [
                        'title'       => 'Desain Company Profile',
                        'category'    => 'Website',
                        'description' => '',
                        'image'       => '',
                        'url'         => '',
                    ],
                ],
            ]);
            $portfolioResponse->assertStatus(200)->assertJson(['status' => 'success']);

            $portfolioSection = \Illuminate\Support\Facades\DB::table('sections')->where('section_name', 'Portofolio Hasil Karya')->first();
            $this->assertNotNull($portfolioSection);
            $this->assertEquals('portfolio', $portfolioSection->section_type);

            // 2. Get Portfolio Section JSON
            $getPortfolio = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/design/getsection', [
                'section_id' => $portfolioSection->section_id,
            ]);
            $getPortfolio->assertStatus(200)
                         ->assertJson([
                             'title' => 'Portofolio Hasil Karya',
                             'type'  => 'portfolio',
                             'data'  => [
                                 'subtitle' => 'Beberapa proyek terbaik yang pernah kami kerjakan',
                             ],
                         ]);

            // 3. Frontend Homepage renders portfolio section (grid + filter)
            $homeResponse = $this->get('/');
            $homeResponse->assertStatus(200)
                         ->assertSee('Portofolio Hasil Karya')
                         ->assertSee('Aplikasi Point of Sale Kasir')
                         ->assertSee('Desain Company Profile')
                         ->assertSee('section-portfolio')
                         ->assertSee('pf-filter-bar')
                         ->assertSee('pf-filter-wrapper')
                         ->assertSee('pf-card')
                         ->assertSee('pf-thumb')
                         ->assertSee('loading="lazy"', false)
                         ->assertSee('decoding="async"', false)
                         ->assertSee('pf-item');

            // 4. Admin design page includes Portfolio option
            $adminDesignResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/design');
            $adminDesignResponse->assertStatus(200)
                                ->assertSee('Portofolio &amp; Hasil Karya', false)
                                ->assertSee('pane-section-portfolio', false);

            // Cleanup test section
            \Illuminate\Support\Facades\DB::table('sections')->where('section_id', $portfolioSection->section_id)->delete();
        }
    }

    /**
     * Test XML Sitemap generation endpoint (/sitemap.xml).
     */
    public function test_xml_sitemap_generation(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200)
                 ->assertHeader('Content-Type', 'text/xml; charset=utf-8');

        $content = $response->getContent();
        $this->assertStringContainsString('<?xml version="1.0" encoding="UTF-8"?>', $content);
        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $content);
        $this->assertStringContainsString('<loc>' . url('/') . '</loc>', $content);
        $this->assertStringContainsString('<loc>' . route('contact') . '</loc>', $content);
        $this->assertStringContainsString('<priority>1.0</priority>', $content);
        $this->assertStringContainsString('<priority>0.8</priority>', $content);
    }

    /**
     * Test Google Analytics (GA4) and Custom Tracking Scripts configuration and frontend injection.
     */
    public function test_google_analytics_and_custom_scripts_config_and_frontend_injection(): void
    {
        $user = User::first();
        if ($user) {
            $sessionData = ['user' => $user->toArray()];

            // 1. Save GA4 and custom script configuration
            $saveResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/config/save', [
                'config_company'     => 'SalimApps Priority 3 Corp',
                'config_ga_id'       => 'G-TRACK999TEST',
                'config_custom_head' => '<meta name="test-verification-header" content="verified-12345">',
                'config_custom_body' => '<div id="test-custom-body-beacon">Custom Script Beacon</div>',
            ]);

            $saveResponse->assertStatus(200)->assertJson(['status' => 'success']);

            // 2. Verify stored in database
            $this->assertEquals('G-TRACK999TEST', \App\Models\Config::getConfig('config_ga_id'));
            $this->assertEquals('<meta name="test-verification-header" content="verified-12345">', \App\Models\Config::getConfig('config_custom_head'));
            $this->assertEquals('<div id="test-custom-body-beacon">Custom Script Beacon</div>', \App\Models\Config::getConfig('config_custom_body'));

            // 3. Frontend Homepage renders GA4 and custom scripts
            $homeResponse = $this->get('/');
            $homeResponse->assertStatus(200)
                         ->assertSee('googletagmanager.com/gtag/js?id=G-TRACK999TEST', false)
                         ->assertSee("gtag('config', 'G-TRACK999TEST')", false)
                         ->assertSee('<meta name="test-verification-header" content="verified-12345">', false)
                         ->assertSee('<div id="test-custom-body-beacon">Custom Script Beacon</div>', false);

            // Config was tested; TestCase::tearDown() restores original configs automatically.
        }
    }

    /**
     * Test Activity Log audit trail CRUD, DataTables endpoint, filtering, and authorization.
     */
    public function test_activity_log_audit_trail_crud_filtering_and_security(): void
    {
        // 1. Unauthenticated user cannot access activity log
        $unauth = $this->get('/admin/activity-log');
        $unauth->assertRedirect('/login');

        $user = User::first();
        if ($user) {
            $sessionData = ['user' => $user->toArray()];

            // 2. Record manual test log entry
            $createdLog = \App\Models\ActivityLog::record(
                'update',
                'test_module',
                'Pengujian pencatatan log aktivitas otomatis',
                ['param1' => 'value1'],
                ['param1' => 'old_value']
            );
            $this->assertNotNull($createdLog);
            $this->assertEquals('test_module', $createdLog->module);
            $this->assertEquals('update', $createdLog->action);

            // 3. Authenticated admin can view activity log page
            $pageResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/activity-log');
            $pageResponse->assertStatus(200)
                         ->assertSee('Log Aktivitas')
                         ->assertSee('table-activity-logs');

            // 4. DataTables endpoint returns JSON with formatted records
            $dtResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/activity-log/data', [
                'draw'          => 1,
                'start'         => 0,
                'length'        => 10,
                'filter_module' => 'test_module',
                'filter_action' => 'update',
            ]);

            $dtResponse->assertStatus(200)
                       ->assertJsonStructure([
                           'draw',
                           'recordsTotal',
                           'recordsFiltered',
                           'data',
                       ]);

            $jsonContent = $dtResponse->json();
            $this->assertGreaterThanOrEqual(1, $jsonContent['recordsFiltered']);

            // 5. Show detail endpoint returns log metadata and payload
            $detailResponse = $this->actingAs($user)->withSession($sessionData)->getJson('/admin/activity-log/' . $createdLog->log_id);
            $detailResponse->assertStatus(200)
                           ->assertJson([
                               'status' => 'success',
                               'data'   => [
                                   'log_id'      => $createdLog->log_id,
                                   'module'      => 'test_module',
                                   'action'      => 'update',
                                   'description' => 'Pengujian pencatatan log aktivitas otomatis',
                               ],
                           ]);

            // 6. Delete selected log endpoint
            $delResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/activity-log/delete', [
                'selected' => [$createdLog->log_id],
            ]);
            $delResponse->assertStatus(200)
                        ->assertJson(['status' => 'success']);

            $this->assertNull(\App\Models\ActivityLog::find($createdLog->log_id));
        }
    }

    /**
     * Test Header Notification Dropdown and Mark All Contacts As Read endpoint.
     */
    public function test_header_notification_dropdown_and_mark_all_read(): void
    {
        $user = User::first();
        if ($user) {
            $sessionData = ['user' => $user->toArray()];

            // 1. Create a dummy unread contact
            $contact = \App\Models\Contact::create([
                'name'       => 'Notif Tester',
                'email'      => 'notiftester@example.com',
                'phone'      => '081234567890',
                'subject'    => 'Pesan Uji Notifikasi Header',
                'message'    => 'Ini adalah pesan uji untuk notifikasi dropdown pada header.',
                'status'     => 0,
                'ip_address' => '127.0.0.1',
            ]);

            // 2. Admin visits dashboard, header should render notification bell with unread badge and sender name
            $dashResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin');
            $dashResponse->assertStatus(200)
                         ->assertSee('dropdown-notification')
                         ->assertSee('Notif Tester')
                         ->assertSee('Pesan Uji Notifikasi Header');

            // 3. Mark all contacts as read via AJAX
            $markResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/contacts/mark-all-read');
            $markResponse->assertStatus(200)
                         ->assertJson(['status' => 'success']);

            // 4. Verify contact status in DB is now read (1)
            $this->assertEquals(1, $contact->fresh()->status);

            // Cleanup
            $contact->delete();
        }
    }

    /**
     * Test admin footer renders on admin pages and not on login page.
     */
    public function test_admin_footer_renders_on_admin_pages_and_not_on_login(): void
    {
        // 1. Login page should not render page-footer
        $loginResponse = $this->get('/login');
        $loginResponse->assertStatus(200);
        $loginResponse->assertDontSee('class="page-footer"', false);

        // 2. Admin dashboard should render page-footer and back-to-top button
        $user = User::with('userGroup')->where('role', 'admin')->first();
        if ($user) {
            $sessionData = [
                'user' => [
                    'user_id'    => $user->user_id,
                    'username'   => $user->username,
                    'full_name'  => $user->full_name,
                    'role'       => $user->role,
                    'email'      => $user->email,
                    'user_group' => [
                        'user_group_id' => $user->userGroup ? $user->userGroup->user_group_id : 1,
                        'name'          => $user->userGroup ? $user->userGroup->name : 'Administrator',
                        'permissions'   => $user->userGroup ? $user->userGroup->permissions : '[]',
                    ],
                ],
            ];

            $response = $this->actingAs($user)->withSession($sessionData)->get('/admin');
            $response->assertStatus(200)
                     ->assertSee('class="page-footer"', false)
                     ->assertSee('to-top', false)
                     ->assertSee('All rights reserved', false)
                     ->assertSee('Lihat Website', false);
        }
    }

    /**
     * Test user login history logging, datatables, and management.
     */
    public function test_user_login_history_lifecycle_and_security(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();
        if (!$user) {
            $this->markTestSkipped('Admin user not found.');
        }

        $sessionData = [
            'user' => [
                'user_id'    => $user->user_id,
                'user_name'  => $user->user_name,
                'username'   => $user->username ?? $user->user_name,
                'full_name'  => $user->full_name,
                'role'       => $user->role,
                'email'      => $user->email,
                'user_group' => [
                    'user_group_id' => $user->userGroup ? $user->userGroup->user_group_id : 1,
                    'name'          => $user->userGroup ? $user->userGroup->name : 'Administrator',
                    'permissions'   => $user->userGroup ? $user->userGroup->permissions : '[]',
                ],
            ],
        ];

        // 1. Test failed login attempt logs a 'failed' record
        $failedResponse = $this->postJson('/login', [
            'username' => 'nonexistent_tester@example.com',
            'password' => 'wrongpassword123',
        ]);
        $failedResponse->assertStatus(200)->assertJson(['status' => 'error']);

        $failedLog = \App\Models\LoginLog::where('username', 'nonexistent_tester@example.com')
            ->where('status', 'failed')
            ->latest('log_id')
            ->first();
        $this->assertNotNull($failedLog);

        // 2. Test successful login creates a 'success' record
        $successLog = \App\Models\LoginLog::record('success', $user->user_name ?? $user->email, $user->user_id, 'Login berhasil');
        $this->assertNotNull($successLog);
        $this->assertEquals('success', $successLog->status);

        // 3. Test admin can access /admin/login-history page
        $pageResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/login-history');
        $pageResponse->assertStatus(200)
                     ->assertSee('table-login-history')
                     ->assertSee('modal-login-detail');

        // 4. Test DataTables endpoint returns JSON with formatted rows
        $dtResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/login-history/datatables', [
            'draw'   => 1,
            'start'  => 0,
            'length' => 10,
        ]);
        $dtResponse->assertStatus(200)
                   ->assertJsonStructure([
                       'draw',
                       'recordsTotal',
                       'recordsFiltered',
                       'data',
                   ]);

        // 5. Test detail endpoint returns JSON with status success
        $detailResponse = $this->actingAs($user)->withSession($sessionData)->getJson('/admin/login-history/' . $successLog->log_id);
        $detailResponse->assertStatus(200)
                       ->assertJson([
                           'status' => 'success',
                           'data'   => [
                               'log_id' => $successLog->log_id,
                               'status' => 'success',
                           ],
                       ]);

        // 6. Test delete endpoint
        $delResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/login-history/delete', [
            'selected' => [$failedLog->log_id, $successLog->log_id],
        ]);
        $delResponse->assertStatus(200)->assertJson(['status' => 'success']);

        $this->assertDatabaseMissing('login_logs', ['log_id' => $failedLog->log_id]);
        $this->assertDatabaseMissing('login_logs', ['log_id' => $successLog->log_id]);
    }

    /**
     * Test admin sidebar navbar logo can be configured and rendered in header.
     */
    public function test_admin_sidebar_navbar_logo_can_be_configured_and_rendered(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if ($user) {
            $sessionData = [
                'user' => [
                    'user_id'    => $user->user_id,
                    'user_name'  => $user->user_name,
                    'full_name'  => $user->full_name,
                    'email'      => $user->email,
                    'image'      => $user->image,
                    'user_group' => [
                        'user_group_id'   => $user->userGroup ? $user->userGroup->user_group_id : 1,
                        'user_group_name' => $user->userGroup ? $user->userGroup->user_group_name : 'Administrator',
                        'permission'      => $user->userGroup && is_array($user->userGroup->permission) ? $user->userGroup->permission : []
                    ]
                ]
            ];

            // 1. Check field exists on admin/config page
            $configPage = $this->actingAs($user)->withSession($sessionData)->get('/admin/config');
            $configPage->assertStatus(200);
            $configPage->assertSee('input-navbar-logo');
            $configPage->assertSee('thumb-navbar-logo');

            // 2. Save config_navbar_logo via admin config save endpoint
            $saveResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/config/save', [
                'config_company'     => 'SalimApps Priority 3 Corp',
                'config_navbar_logo' => 'uploads/images/default/general/sws-logo.png',
            ]);
            $saveResponse->assertStatus(200)->assertJson(['status' => 'success']);

            // 3. Verify in database
            $this->assertEquals('uploads/images/default/general/sws-logo.png', \App\Models\Config::getConfig('config_navbar_logo'));

            // 4. Verify admin layout header page-brand renders the configured navbar logo
            $dashResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/dashboard');
            $dashResponse->assertStatus(200);
            $dashResponse->assertSee('/storage/uploads/images/default/general/sws-logo.png');

            // Config was tested; TestCase::tearDown() restores original configs automatically.
        }
    }

    /**
     * Test parent menu Logs and its submenus (log login, log activity).
     */
    public function test_parent_menu_logs_structure_and_submenus(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if ($user) {
            $sessionData = [
                'user' => [
                    'user_id'    => $user->user_id,
                    'user_name'  => $user->user_name,
                    'full_name'  => $user->full_name,
                    'email'      => $user->email,
                    'image'      => $user->image,
                    'user_group' => [
                        'user_group_id'   => $user->userGroup ? $user->userGroup->user_group_id : 1,
                        'user_group_name' => $user->userGroup ? $user->userGroup->user_group_name : 'Administrator',
                        'permissions'     => $user->userGroup && is_array($user->userGroup->permission) ? json_encode($user->userGroup->permission) : json_encode(['menu-dashboard', 'menu-logs', 'menu-login-history', 'menu-activity-log'])
                    ]
                ]
            ];

            // 1. Verify menu structure via Menu helper
            $allMenus = \App\Helpers\Menu::getListMenu();
            $menuLogs = collect($allMenus)->firstWhere('id', 'menu-logs');

            $this->assertNotNull($menuLogs, 'Parent menu-logs must exist in menu list');
            $childIds = collect($menuLogs['children'] ?? [])->pluck('id')->toArray();
            $this->assertContains('menu-login-history', $childIds);
            $this->assertContains('menu-activity-log', $childIds);

            // Management must not contain login-history
            $menuManagement = collect($allMenus)->firstWhere('id', 'menu-management');
            $mgmtChildIds = collect($menuManagement['children'] ?? [])->pluck('id')->toArray();
            $this->assertNotContains('menu-login-history', $mgmtChildIds);

            // Setting must not contain activity-log
            $menuSetting = collect($allMenus)->firstWhere('id', 'menu-setting');
            $settingChildIds = collect($menuSetting['children'] ?? [])->pluck('id')->toArray();
            $this->assertNotContains('menu-activity-log', $settingChildIds);

            // 2. Verify dashboard renders menu-logs in sidebar
            $dashResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/dashboard');
            $dashResponse->assertStatus(200);
            $dashResponse->assertSee('id="menu-logs"', false);
            $dashResponse->assertSee('id="menu-login-history"', false);
            $dashResponse->assertSee('id="menu-activity-log"', false);
        }
    }

    /**
     * Test frontend all articles route, active menu links, and view-all buttons.
     */
    public function test_frontend_all_posts_route_and_active_links(): void
    {
        // 1. Ensure at least one published post exists
        $user = User::where('role', 'admin')->first();
        if ($user) {
            \App\Models\Post::updateOrCreate(
                ['slug' => 'artikel-uji-coba-publikasi'],
                [
                    'title'     => 'Artikel Uji Coba Publikasi',
                    'content'   => '<p>Konten artikel untuk pengujian tautan semua artikel di frontend.</p>',
                    'status'    => 1,
                    'user_id'   => $user->user_id,
                ]
            );
        }

        // 2. Test /posts endpoint
        $response = $this->get('/posts');
        $response->assertStatus(200);
        $response->assertSee(__('post.text_all_posts') ?: 'Semua Artikel');
        $response->assertSee('Artikel Uji Coba Publikasi');
        $response->assertSee('post-excerpt', false);
        $response->assertSee('Konten artikel untuk pengujian', false);
        $response->assertDontSee('sidebar-item search-form', false);
        $response->assertDontSee('id="button-search"', false);
        $response->assertSee('pagination-2', false);

        // 3. Test /post fallback endpoint
        $responsePost = $this->get('/post');
        $responsePost->assertStatus(200);

        // 4. Test homepage renders active link to all articles
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $this->assertTrue(
            str_contains($homeResponse->getContent(), '/posts'),
            'Homepage must contain active link to /posts in menu and/or section.'
        );

        // 5. Test sitemap includes /posts
        $sitemapResponse = $this->get('/sitemap.xml');
        $sitemapResponse->assertStatus(200);
        $sitemapResponse->assertSee(url('/posts'), false);
    }

    /**
     * Test admin posts index table features: metric summary cards, category & author filters, views counter, and status toggle.
     */
    public function test_posts_admin_table_features_filters_metrics_and_status_toggle(): void
    {
        $user = User::where('role', 'admin')->first();
        $sessionData = [
            'user' => [
                'user_id' => $user->user_id,
                'username' => $user->username,
                'email' => $user->email,
                'full_name' => $user->full_name,
                'role' => $user->role,
                'user_group_id' => $user->user_group_id,
            ]
        ];

        // Ensure category and post exist
        $category = \Illuminate\Support\Facades\DB::table('post_category')->first();
        if (!$category) {
            $catId = \Illuminate\Support\Facades\DB::table('post_category')->insertGetId([
                'post_category_title' => 'Teknologi Informasi',
                'slug' => 'teknologi-informasi',
                'user_id' => $user->user_id,
                'created_at' => now(),
            ]);
        } else {
            $catId = $category->post_category_id;
        }

        $post = \App\Models\Post::where('title', 'Artikel Uji Coba Publikasi')->first();
        if (!$post) {
            $post = \App\Models\Post::create([
                'title' => 'Artikel Uji Coba Publikasi',
                'slug' => 'artikel-uji-coba-publikasi',
                'content' => '<p>Konten artikel untuk pengujian.</p>',
                'user_id' => $user->user_id,
                'status' => 1,
                'views' => 42,
            ]);
        }

        // Ensure post tag exists
        \Illuminate\Support\Facades\DB::table('post_tags')->updateOrInsert(
            ['post_id' => $post->post_id, 'post_category_id' => $catId],
            ['post_id' => $post->post_id, 'post_category_id' => $catId]
        );

        // 1. Test Admin Posts index page renders Metric Cards and Filters
        $pageResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/posts');
        $pageResponse->assertStatus(200);
        $pageResponse->assertSee('id="metric-total"', false);
        $pageResponse->assertSee('id="metric-published"', false);
        $pageResponse->assertSee('id="metric-draft"', false);
        $pageResponse->assertSee('id="metric-views"', false);
        $pageResponse->assertSee('id="input-filter"', false);
        $pageResponse->assertSee('id="input-category-filter"', false);
        $pageResponse->assertSee('id="input-user-filter"', false);
        $pageResponse->assertSee('id="button-reset-filter"', false);
        $pageResponse->assertSee(__('post.column_categories'));
        $pageResponse->assertSee(__('post.column_views'));

        // 2. Test DataTables endpoint returns category badges and views
        $dtResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/posts/datatables?' . http_build_query([
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'category_id' => $catId,
            'user_id' => $user->user_id,
        ]));

        $dtResponse->assertStatus(200);
        $json = $dtResponse->json();
        $this->assertNotEmpty($json['data']);
        $firstItem = collect($json['data'])->firstWhere('post_id', $post->post_id);
        $this->assertNotNull($firstItem);
        $this->assertIsArray($firstItem['categories']);
        $this->assertArrayHasKey('views', $firstItem);
        $this->assertArrayHasKey('views_formatted', $firstItem);
        $this->assertEquals(url('/post/' . $post->slug), $firstItem['view']);

        // 3. Test quick status toggle endpoint
        $originalStatus = $post->status;
        $toggleResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/posts/toggle-status', [
            'primary_key' => \Illuminate\Support\Facades\Crypt::encryptString($post->post_id),
        ]);

        $toggleResponse->assertStatus(200);
        $toggleJson = $toggleResponse->json();
        $this->assertEquals('success', $toggleJson['status']);
        $this->assertArrayHasKey('metrics', $toggleJson);
        $this->assertEquals($originalStatus == 1 ? 2 : 1, $toggleJson['new_status']);

        // Verify status in DB
        $updatedPost = \App\Models\Post::find($post->post_id);
        $this->assertEquals($toggleJson['new_status'], $updatedPost->status);

        // Toggle back to original status
        $this->actingAs($user)->withSession($sessionData)->postJson('/admin/posts/toggle-status', [
            'primary_key' => \Illuminate\Support\Facades\Crypt::encryptString($post->post_id),
            'status' => $originalStatus,
        ]);
    }

    /**
     * Test post form editorial enhancements: custom slug, excerpt, reading time indicator, and featured flag.
     */
    public function test_post_form_custom_slug_excerpt_reading_time_and_featured_flag(): void
    {
        $user = User::where('role', 'admin')->first();
        $sessionData = [
            'user' => [
                'user_id' => $user->user_id,
                'username' => $user->username,
                'email' => $user->email,
                'full_name' => $user->full_name,
                'role' => $user->role,
                'user_group_id' => $user->user_group_id,
            ]
        ];

        // 1. Test add form renders new editorial elements
        $formResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/posts/add');
        $formResponse->assertStatus(200);
        $formResponse->assertSee('id="input-slug"', false);
        $formResponse->assertSee('id="button-generate-slug"', false);
        $formResponse->assertSee('id="slug-preview"', false);
        $formResponse->assertSee('id="reading-time-indicator"', false);
        $formResponse->assertSee('id="input-excerpt"', false);
        $formResponse->assertSee('id="input-is-featured"', false);
        $formResponse->assertSee('id="button-preview"', false);
        $formResponse->assertSee('id="button-preview-head"', false);
        $formResponse->assertSee('id="slug-preview-link"', false);

        // 2. Save a post with custom slug, excerpt, and is_featured = 1
        $testSlug = 'panduan-arsitektur-modern-' . time();
        $testExcerpt = 'Panduan kurasi ringkas untuk efisiensi sistem modern.';

        $saveResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/posts/save', [
            'title'       => 'Panduan Arsitektur Modern',
            'slug'        => $testSlug,
            'excerpt'     => $testExcerpt,
            'is_featured' => 1,
            'content'     => '<p>Isi artikel teknis mendalam tentang integrasi Laravel dan modern web design.</p>',
            'primary_key' => '',
        ]);

        $saveResponse->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonStructure(['status', 'message', 'primary_key', 'slug']);
        $this->assertEquals($testSlug, $saveResponse->json('slug'));

        $savedPost = \App\Models\Post::where('slug', $testSlug)->first();
        $this->assertNotNull($savedPost);
        $this->assertEquals($testExcerpt, $savedPost->excerpt);
        $this->assertEquals(1, $savedPost->is_featured);

        // 3. Test edit form loads the custom slug, excerpt, and featured switch
        $editResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/posts/edit?primary_key=' . \Illuminate\Support\Facades\Crypt::encryptString($savedPost->post_id));
        $editResponse->assertStatus(200);
        $editResponse->assertSee($testSlug, false);
        $editResponse->assertSee($testExcerpt, false);
        $editResponse->assertSee('checked', false);
        $editResponse->assertSee('id="button-preview"', false);
        $editResponse->assertSee('id="button-preview-head"', false);
        $editResponse->assertSee('id="slug-preview-link"', false);

        // 4. Test duplicate preserves excerpt and featured flag
        $dupResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/posts/duplicate', [
            'primary_key' => \Illuminate\Support\Facades\Crypt::encryptString($savedPost->post_id),
        ]);
        $dupResponse->assertStatus(200)->assertJson(['status' => 'success']);

        $dupPost = \App\Models\Post::where('title', 'Panduan Arsitektur Modern')->where('post_id', '<>', $savedPost->post_id)->first();
        $this->assertNotNull($dupPost);
        $this->assertEquals($testExcerpt, $dupPost->excerpt);
        $this->assertEquals(1, $dupPost->is_featured);

        // 5. Cleanup test posts
        \App\Models\Post::whereIn('post_id', [$savedPost->post_id, $dupPost->post_id])->delete();
    }

    /**
     * Test page admin modern features: metric cards, quick status toggle, custom slug, reading time indicator, preview buttons, and in-place save.
     */
    public function test_page_admin_features_metrics_quick_toggle_custom_slug_and_preview(): void
    {
        $user = User::where('role', 'admin')->first();
        $sessionData = [
            'user' => [
                'user_id' => $user->user_id,
                'username' => $user->username,
                'email' => $user->email,
                'full_name' => $user->full_name,
                'role' => $user->role,
                'user_group_id' => $user->user_group_id,
            ]
        ];

        // 1. Test Admin Pages index page renders Metric Cards
        $indexResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/pages');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('id="metric-total"', false);
        $indexResponse->assertSee('id="metric-published"', false);
        $indexResponse->assertSee('id="metric-draft"', false);
        $indexResponse->assertSee('id="metric-trash"', false);

        // 2. Test add page form renders custom slug, reading time, and preview buttons
        $addResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/pages/add');
        $addResponse->assertStatus(200);
        $addResponse->assertSee('id="input-slug"', false);
        $addResponse->assertSee('id="button-generate-slug"', false);
        $addResponse->assertSee('id="slug-preview"', false);
        $addResponse->assertSee('id="slug-preview-link"', false);
        $addResponse->assertSee('id="reading-time-indicator"', false);
        $addResponse->assertSee('id="button-preview"', false);
        $addResponse->assertSee('id="button-preview-head"', false);

        // 3. Save a page with custom slug
        $testSlug = 'kebijakan-privasi-modern-' . time();
        $saveResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/pages/save', [
            'title'       => 'Kebijakan Privasi Modern',
            'slug'        => $testSlug,
            'status'      => 1,
            'category_id' => 1,
            'content'     => '<p>Halaman statis kebijakan privasi sistem arsitektur modern.</p>',
            'primary_key' => '',
        ]);

        $saveResponse->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonStructure(['status', 'message', 'primary_key', 'slug']);
        $this->assertEquals($testSlug, $saveResponse->json('slug'));

        $savedPage = \App\Models\Page::where('slug', $testSlug)->first();
        $this->assertNotNull($savedPage);
        $this->assertEquals(1, $savedPage->status);

        // 4. Test quick status toggle endpoint
        $toggleResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/pages/toggle-status', [
            'primary_key' => \Illuminate\Support\Facades\Crypt::encryptString($savedPage->page_id),
        ]);
        $toggleResponse->assertStatus(200)
            ->assertJson(['status' => 'success', 'new_status' => 2]);
        $this->assertEquals(2, $savedPage->fresh()->status);

        // Toggle back to published
        $toggleBackResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/pages/toggle-status', [
            'primary_key' => \Illuminate\Support\Facades\Crypt::encryptString($savedPage->page_id),
        ]);
        $toggleBackResponse->assertStatus(200)
            ->assertJson(['status' => 'success', 'new_status' => 1]);
        $this->assertEquals(1, $savedPage->fresh()->status);

        // 5. Test edit page form renders custom slug and preview buttons
        $editResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/pages/edit?primary_key=' . \Illuminate\Support\Facades\Crypt::encryptString($savedPage->page_id));
        $editResponse->assertStatus(200);
        $editResponse->assertSee($testSlug, false);
        $editResponse->assertSee('id="button-preview"', false);
        $editResponse->assertSee('id="button-preview-head"', false);

        // 6. Test DataTables endpoint returns absolute URL for view
        $dtResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/pages/datatables');
        $dtResponse->assertStatus(200);
        $json = $dtResponse->json();
        $item = collect($json['data'])->firstWhere('page_id', $savedPage->page_id);
        $this->assertNotNull($item);
        $this->assertEquals(url('/page/' . $savedPage->slug), $item['view']);

        // 7. Cleanup test page
        $savedPage->delete();
    }

    /**
     * Test Post Category Management: CRUD, Metrics, Deletion Guard for In-use Categories, and Frontend Route.
     */
    public function test_post_category_management_crud_metrics_prevention_and_frontend(): void
    {
        $user = \App\Models\User::first();
        $this->assertNotNull($user);

        $sessionData = ['user' => $user->toArray()];

        // 1. Admin categories index renders page, metrics and modal
        $indexResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/categories');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('id="metric-total"', false);
        $indexResponse->assertSee('id="metric-active"', false);
        $indexResponse->assertSee('id="metric-empty"', false);
        $indexResponse->assertSee('id="modal-category"', false);
        $indexResponse->assertSee('id="button-add"', false);

        // 2. Metrics endpoint returns accurate counts
        $metricsResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/categories/metrics');
        $metricsResponse->assertStatus(200)
            ->assertJsonStructure(['total', 'active', 'empty']);
        $this->assertGreaterThan(0, $metricsResponse->json('total'));

        // 3. DataTables endpoint returns structured json with posts_count
        $dtResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/categories/datatables');
        $dtResponse->assertStatus(200);
        $dtResponse->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data' => [
                '*' => ['post_category_id', 'primary_key', 'post_category_title', 'slug', 'posts_count', 'created_at', 'view_url', 'can_delete']
            ]
        ]);

        // 4. Create new category with custom slug
        $newTitle = 'Cyber Security & Privacy';
        $customSlug = 'cyber-sec-priv';
        $createResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/categories/save', [
            'post_category_title' => $newTitle,
            'slug'                => $customSlug,
            'primary_key'         => '',
        ]);

        $createResponse->assertStatus(200)
            ->assertJson(['message' => __('category.text_success_add'), 'slug' => $customSlug]);

        $createdCategory = \App\Models\PostCategory::where('slug', $customSlug)->first();
        $this->assertNotNull($createdCategory);
        $this->assertEquals($newTitle, $createdCategory->post_category_title);

        // 5. Category detail endpoint returns category info
        $detailResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/categories/detail', [
            'primary_key' => \Illuminate\Support\Facades\Crypt::encryptString($createdCategory->post_category_id),
        ]);
        $detailResponse->assertStatus(200)
            ->assertJson([
                'post_category_id'    => $createdCategory->post_category_id,
                'post_category_title' => $newTitle,
                'slug'                => $customSlug,
                'posts_count'         => 0,
            ]);

        // 6. Update existing category
        $updatedTitle = 'Cyber Security Modern';
        $updateResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/categories/save', [
            'primary_key'         => \Illuminate\Support\Facades\Crypt::encryptString($createdCategory->post_category_id),
            'post_category_title' => $updatedTitle,
            'slug'                => $customSlug,
        ]);
        $updateResponse->assertStatus(200)
            ->assertJson(['message' => __('category.text_success_edit')]);
        $this->assertEquals($updatedTitle, $createdCategory->fresh()->post_category_title);

        // 7. Test deletion prevention for category that is in-use
        $inUseCat = \App\Models\PostCategory::withCount('posts')->having('posts_count', '>', 0)->first();
        if ($inUseCat) {
            $inUseKey = \Illuminate\Support\Facades\Crypt::encryptString($inUseCat->post_category_id);
            $deleteBlockedResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/categories/delete', [
                'selected' => [$inUseKey],
            ]);
            $deleteBlockedResponse->assertStatus(200);
            $this->assertTrue($deleteBlockedResponse->json('blocked'));
            $this->assertNotNull(\App\Models\PostCategory::find($inUseCat->post_category_id));
        }

        // 8. Test safe deletion for empty category
        $createdKey = \Illuminate\Support\Facades\Crypt::encryptString($createdCategory->post_category_id);
        $deleteSafeResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/categories/delete', [
            'selected' => [$createdKey],
        ]);
        $deleteSafeResponse->assertStatus(200)
            ->assertJson(['message' => __('category.text_success_delete')]);
        $this->assertNull(\App\Models\PostCategory::find($createdCategory->post_category_id));

        // 9. Test public frontend category route
        $programmingCat = \App\Models\PostCategory::first();
        if ($programmingCat) {
            $frontResponse = $this->get('/post/category/' . $programmingCat->slug);
            $frontResponse->assertStatus(200);
            $frontResponse->assertSee($programmingCat->post_category_title);
        }
    }

    /**
     * Test Contact Admin Enhancements: Metrics, WhatsApp Quick Reply Link, and CSV Stream Export.
     */
    public function test_contact_admin_metrics_whatsapp_reply_and_csv_export(): void
    {
        $user = \App\Models\User::first();
        $this->assertNotNull($user);
        $sessionData = ['user' => $user->toArray()];

        // 1. Create a dummy contact with phone
        $contact = \App\Models\Contact::create([
            'name'       => 'Budi WhatsApp Tester',
            'email'      => 'budi.wa@example.com',
            'phone'      => '081298765432',
            'subject'    => 'Pertanyaan Integrasi WhatsApp',
            'message'    => 'Mohon info mengenai estimasi waktu dan biaya integrasi.',
            'status'     => 0,
            'ip_address' => '127.0.0.1',
        ]);

        // 2. Admin index page renders metric cards and action buttons
        $indexResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/contacts');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('id="metric-total"', false);
        $indexResponse->assertSee('id="metric-unread"', false);
        $indexResponse->assertSee('id="metric-read"', false);
        $indexResponse->assertSee('id="metric-replied"', false);
        $indexResponse->assertSee('id="btn-export-csv"', false);
        $indexResponse->assertSee('id="btn-mark-all-read"', false);

        // 3. Metrics endpoint returns accurate counts
        $metricsResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/contacts/metrics');
        $metricsResponse->assertStatus(200)
            ->assertJsonStructure(['total', 'unread', 'read', 'replied']);
        $this->assertGreaterThan(0, $metricsResponse->json('total'));

        // 4. Detail endpoint returns WhatsApp link with 62 international prefix
        $detailResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/contacts/detail', [
            'contact_id' => $contact->contact_id,
        ]);
        $detailResponse->assertStatus(200)
            ->assertJson(['status' => 'success']);
        
        $contactData = $detailResponse->json('contact');
        $this->assertNotNull($contactData['wa_url']);
        $this->assertStringContainsString('https://wa.me/6281298765432', $contactData['wa_url']);
        $this->assertStringContainsString('mailto:budi.wa@example.com', $contactData['reply_url']);

        // 5. Export endpoint returns streamed CSV with UTF-8 BOM
        $exportResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/contacts/export');
        $exportResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', $exportResponse->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment; filename=', $exportResponse->headers->get('Content-Disposition'));

        ob_start();
        $exportResponse->sendContent();
        $csvContent = ob_get_clean();

        $this->assertStringContainsString('Budi WhatsApp Tester', $csvContent);
        $this->assertStringContainsString('081298765432', $csvContent);

        // 6. Filtered export
        $filteredExport = $this->actingAs($user)->withSession($sessionData)->get('/admin/contacts/export?filter_status=1');
        $filteredExport->assertStatus(200);

        // Cleanup
        $contact->delete();
    }

    /**
     * Test Admin Dashboard Modern Executive Widgets, Statistics, Top Articles, and Quick Actions.
     */
    public function test_admin_dashboard_modern_executive_widgets_and_data(): void
    {
        $user = \App\Models\User::first();
        $this->assertNotNull($user);
        $sessionData = ['user' => $user->toArray()];

        // 1. Indonesian locale dashboard
        $responseId = $this->actingAs($user)->withSession(array_merge($sessionData, ['locale' => 'id']))->get('/admin/dashboard');
        $responseId->assertStatus(200);
        $responseId->assertSee('Dasbor Utama');
        $responseId->assertSee('Ringkasan & Metrik Sistem');
        $responseId->assertSee('Artikel Paling Banyak Dibaca');
        $responseId->assertSee('Pintasan Aksi Cepat');
        $responseId->assertSee('Informasi Sistem');
        $responseId->assertSee('Pesan Kontak Terbaru');
        $responseId->assertSee('Log Aktivitas Terkini');

        // 2. English locale dashboard
        $responseEn = $this->actingAs($user)->withSession(array_merge($sessionData, ['locale' => 'en']))->get('/admin/dashboard');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Main Dashboard');
        $responseEn->assertSee('Most Viewed Articles');
        $responseEn->assertSee('Quick Actions');
        $responseEn->assertSee('System Information');

        // 3. Verify top viewed post appears if posts exist
        $topPost = \App\Models\Post::orderBy('views', 'desc')->first();
        if ($topPost) {
            $responseId->assertSee(e($topPost->title));
        }

        // 4. Verify system environment tags
        $responseId->assertSee('Laravel ' . app()->version());

        // 5. Verify file manager button and standalone vs AJAX rendering
        $responseId->assertSee('id="btn-open-filemanager"', false);

        // Standalone GET returns full layout page
        $fmPage = $this->actingAs($user)->withSession($sessionData)->get('/filemanager');
        $fmPage->assertStatus(200);
        $fmPage->assertSee('content-wrapper');
        $fmPage->assertSee('File Manager');

        // AJAX GET returns modal dialog fragment
        $fmAjax = $this->actingAs($user)->withSession($sessionData)->get('/filemanager', ['X-Requested-With' => 'XMLHttpRequest']);
        $fmAjax->assertStatus(200);
        $fmAjax->assertSee('class="modal-dialog', false);
    }

    /**
     * Test Customer Management Module: Metrics, Toggle Status, Form 2-Column, and CSV Export.
     */
    public function test_customer_admin_metrics_toggle_status_and_csv_export(): void
    {
        $user = \App\Models\User::first();
        $this->assertNotNull($user);
        $sessionData = ['user' => $user->toArray()];

        // 1. Visit customer list view
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/customers');
        $response->assertStatus(200);
        $response->assertSee('id="metric-total"', false);
        $response->assertSee('id="metric-active"', false);
        $response->assertSee('id="metric-inactive"', false);
        $response->assertSee('id="button-export"', false);
        $response->assertSee('id="table-customers"', false);

        // 2. Test metrics JSON endpoint
        $metricsRes = $this->actingAs($user)->withSession($sessionData)->get('/admin/customers/metrics');
        $metricsRes->assertStatus(200);
        $metricsRes->assertJsonStructure([
            'status',
            'metrics' => ['total', 'active', 'inactive'],
        ]);

        // 3. Create test customer
        $testCustomer = \App\Models\Customer::create([
            'customer_name' => 'Budi Santoso Test',
            'email'         => 'buditest@example.com',
            'phone'         => '081298765432',
            'address'       => 'Jl. Sudirman No. 123, Jakarta',
            'status'        => 1,
            'user_id'       => $user->user_id,
        ]);
        $this->assertNotNull($testCustomer->customer_id);
        $encId = \Illuminate\Support\Facades\Crypt::encryptString((string) $testCustomer->customer_id);

        // 4. Test toggle status endpoint
        $toggleRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/customers/toggle-status', [
            'primary_key' => $encId,
        ]);
        $toggleRes->assertStatus(200);
        $toggleRes->assertJson(['status' => 'success', 'new_status' => 0]);
        $this->assertEquals(0, $testCustomer->fresh()->status);

        // Toggle back to active
        $toggleBackRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/customers/toggle-status', [
            'primary_key' => $encId,
        ]);
        $toggleBackRes->assertStatus(200);
        $toggleBackRes->assertJson(['status' => 'success', 'new_status' => 1]);
        $this->assertEquals(1, $testCustomer->fresh()->status);

        // 5. Test Add Customer Form (GET)
        $addForm = $this->actingAs($user)->withSession($sessionData)->get('/admin/customers/add');
        $addForm->assertStatus(200);
        $addForm->assertSee('id="form-customer"', false);
        $addForm->assertSee('id="input-name"', false);
        $addForm->assertSee('id="button-save"', false);

        // 6. Test Edit Customer Form (GET)
        $editForm = $this->actingAs($user)->withSession($sessionData)->get('/admin/customers/edit?primary_key=' . urlencode($encId));
        $editForm->assertStatus(200);
        $editForm->assertSee('Budi Santoso Test');
        $editForm->assertSee('buditest@example.com');

        // 7. Test In-place AJAX save validation error
        $valError = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/customers/save', [
            'customer_name' => '',
        ]);
        $valError->assertStatus(200);
        $valError->assertJson(['status' => 'error']);

        // 8. Test In-place AJAX save update
        $updateRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/customers/save', [
            'primary_key'   => $encId,
            'customer_name' => 'Budi Santoso Updated',
            'email'         => 'budiupdated@example.com',
            'phone'         => '081298765432',
            'address'       => 'Jl. Thamrin No. 45, Jakarta',
            'status'        => '1',
        ]);
        $updateRes->assertStatus(200);
        $updateRes->assertJson(['status' => 'success']);
        $this->assertEquals('Budi Santoso Updated', $testCustomer->fresh()->customer_name);

        // 9. Test Streamed CSV Export
        $exportRes = $this->actingAs($user)->withSession($sessionData)->get('/admin/customers/export');
        $exportRes->assertStatus(200);
        $this->assertTrue(str_contains($exportRes->headers->get('content-type') ?? '', 'text/csv'));

        // Filtered export (status=1)
        $filterExportRes = $this->actingAs($user)->withSession($sessionData)->get('/admin/customers/export?filter=1');
        $filterExportRes->assertStatus(200);

        // 10. Test Delete customer
        $deleteRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/customers/delete', [
            'selected' => [$encId],
        ]);
        $deleteRes->assertStatus(200);
        $this->assertNull(\App\Models\Customer::find($testCustomer->customer_id));
    }

    /**
     * Test User and User Group Management: Metrics, Toggle Status, Self Protections, 2-Column Form, and CSV Export.
     */
    public function test_user_and_usergroup_admin_metrics_toggle_status_and_protections(): void
    {
        $user = \App\Models\User::first();
        $this->assertNotNull($user);
        $sessionData = ['user' => $user->toArray()];

        // 1. Visit User List view
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/users');
        $response->assertStatus(200);
        $response->assertSee('id="metric-total"', false);
        $response->assertSee('id="metric-active"', false);
        $response->assertSee('id="metric-inactive"', false);
        $response->assertSee('id="button-export"', false);
        $response->assertSee('id="table-users"', false);
        $response->assertSee('id="table-users-length-wrapper"', false);
        $response->assertSee('id="input-search"', false);

        // 2. Test User Metrics endpoint
        $metricsRes = $this->actingAs($user)->withSession($sessionData)->get('/admin/users/metrics');
        $metricsRes->assertStatus(200);
        $metricsRes->assertJsonStructure([
            'status',
            'metrics' => ['total', 'active', 'inactive'],
        ]);

        // 3. Create a test user via in-place save
        $saveUserRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/users/save', [
            'user_name'     => 'testoperator2026',
            'full_name'     => 'Operator Unit Test',
            'email'         => 'operator2026@example.com',
            'phone'         => '081234567890',
            'user_group_id' => 1,
            'password'      => 'secret123',
            'confirm'       => 'secret123',
            'status'        => '1',
        ]);
        $saveUserRes->assertStatus(200);
        $saveUserRes->assertJson(['status' => 'success']);
        $newEncId = $saveUserRes->json('primary_key');
        $this->assertNotEmpty($newEncId);

        $createdUser = \App\Models\User::where('user_name', 'testoperator2026')->first();
        $this->assertNotNull($createdUser);

        // 4. Test Toggle Status on created user
        $toggleRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/users/toggle-status', [
            'primary_key' => $newEncId,
        ]);
        $toggleRes->assertStatus(200);
        $toggleRes->assertJson(['status' => 'success', 'new_status' => 0]);
        $this->assertEquals(0, $createdUser->fresh()->status);

        // Toggle back to active
        $toggleBackRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/users/toggle-status', [
            'primary_key' => $newEncId,
        ]);
        $toggleBackRes->assertStatus(200);
        $toggleBackRes->assertJson(['status' => 'success', 'new_status' => 1]);
        $this->assertEquals(1, $createdUser->fresh()->status);

        // 5. Test Self-Deactivation Protection (cannot deactivate self)
        $selfEncId = \Illuminate\Support\Facades\Crypt::encryptString((string) $user->user_id);
        $selfToggle = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/users/toggle-status', [
            'primary_key' => $selfEncId,
        ]);
        $selfToggle->assertStatus(403);
        $selfToggle->assertJson(['status' => 'error']);

        // 6. Test User Form (GET add and edit)
        $addForm = $this->actingAs($user)->withSession($sessionData)->get('/admin/users/add');
        $addForm->assertStatus(200);
        $addForm->assertSee('id="form-user"', false);
        $addForm->assertSee('id="input-username"', false);
        $addForm->assertSee('id="button-save"', false);
        $addForm->assertSee('id="avatar-container"', false);
        $addForm->assertSee('id="password-strength-bar"', false);
        $addForm->assertSee('id="password-match-text"', false);
        $addForm->assertSee('id="button-header-save"', false);

        $editForm = $this->actingAs($user)->withSession($sessionData)->get('/admin/users/edit?primary_key=' . urlencode($newEncId));
        $editForm->assertStatus(200);
        $editForm->assertSee('testoperator2026');
        $editForm->assertSee('operator2026@example.com');

        // 7. Test Streamed CSV Export
        $exportRes = $this->actingAs($user)->withSession($sessionData)->get('/admin/users/export');
        $exportRes->assertStatus(200);
        $this->assertTrue(str_contains($exportRes->headers->get('content-type') ?? '', 'text/csv'));

        // 8. Test Self-Deletion Protection (cannot delete logged-in admin or ID 1)
        $deleteSelfRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/users/delete', [
            'selected' => [$selfEncId],
        ]);
        $deleteSelfRes->assertStatus(200);
        $deleteSelfRes->assertJson(['status' => 'error']);
        $this->assertNotNull(\App\Models\User::find($user->user_id));

        // 9. Delete created test user
        $deleteUserRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/users/delete', [
            'selected' => [$newEncId],
        ]);
        $deleteUserRes->assertStatus(200);
        $this->assertNull(\App\Models\User::find($createdUser->user_id));

        // --- USER GROUPS ---
        // 10. Visit User Group List view
        $groupResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/usergroup');
        $groupResponse->assertStatus(200);
        $groupResponse->assertSee('id="metric-total-groups"', false);
        $groupResponse->assertSee('id="metric-total-members"', false);
        $groupResponse->assertSee('id="table-usergroups"', false);
        $groupResponse->assertSee('id="table-usergroups-length-wrapper"', false);
        $groupResponse->assertSee('id="input-search"', false);

        // 11. Test User Group Metrics endpoint
        $groupMetrics = $this->actingAs($user)->withSession($sessionData)->get('/admin/usergroup/metrics');
        $groupMetrics->assertStatus(200);
        $groupMetrics->assertJsonStructure([
            'status',
            'metrics' => ['total_groups', 'total_members'],
        ]);

        // 12. Create test user group
        $addGroupForm = $this->actingAs($user)->withSession($sessionData)->get('/admin/usergroup/add');
        $addGroupForm->assertStatus(200);
        $addGroupForm->assertSee('id="form-usergroup"', false);
        $addGroupForm->assertSee('id="input-name"', false);
        $addGroupForm->assertSee('id="input-filter-permissions"', false);
        $addGroupForm->assertSee('id="badge-permission-count"', false);
        $addGroupForm->assertSee('id="button-header-save"', false);
        $addGroupForm->assertSee('id="btn-expand-all"', false);
        $addGroupForm->assertSee('id="btn-collapse-all"', false);

        $saveGroupRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/usergroup/save', [
            'user_group_name' => 'Tester Group 2026',
            'permissions'     => ['menu-dashboard', 'menu-info'],
        ]);
        $saveGroupRes->assertStatus(200);
        $saveGroupRes->assertJson(['status' => 'success']);
        $groupEncId = $saveGroupRes->json('primary_key');
        $this->assertNotEmpty($groupEncId);

        $createdGroup = \App\Models\UserGroup::where('user_group_name', 'Tester Group 2026')->first();
        $this->assertNotNull($createdGroup);

        // 13. Test Administrator group protection (cannot delete group ID 1)
        $adminGroupEnc = \Illuminate\Support\Facades\Crypt::encryptString('1');
        $deleteAdminGroup = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/usergroup/delete', [
            'selected' => [$adminGroupEnc],
        ]);
        $deleteAdminGroup->assertStatus(200);
        $deleteAdminGroup->assertJson(['status' => 'error']);
        $this->assertNotNull(\App\Models\UserGroup::find(1));

        // 14. Delete created test user group
        $deleteGroupRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/usergroup/delete', [
            'selected' => [$groupEncId],
        ]);
        $deleteGroupRes->assertStatus(200);
        $this->assertNull(\App\Models\UserGroup::find($createdGroup->user_group_id));
    }

    /**
     * Test Email Templates and Mail Broadcast: Metrics, Merge Tags, Live Preview, and Queue Submission.
     */
    public function test_email_template_and_broadcast_features_metrics_preview_and_queue(): void
    {
        $user = \App\Models\User::first();
        $this->assertNotNull($user);
        $sessionData = ['user' => $user->toArray()];

        // 1. Visit Email Template List view
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/email');
        $response->assertStatus(200);
        $response->assertSee('id="metric-total"', false);
        $response->assertSee('id="metric-recipients"', false);
        $response->assertSee('id="metric-broadcasts"', false);
        $response->assertSee('id="table-template"', false);
        $response->assertSee('id="button-broadcast-page"', false);

        // 2. Test Email Template Metrics endpoint
        $metricsRes = $this->actingAs($user)->withSession($sessionData)->get('/admin/mailtemplate/metrics');
        $metricsRes->assertStatus(200);
        $metricsRes->assertJsonStructure([
            'status',
            'metrics' => ['total', 'recipients', 'broadcasts'],
        ]);

        // 3. Create a test email template with merge tags via in-place save
        $saveTemplateRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/mailtemplate/save', [
            'template_name' => 'Newsletter Diskon 2026',
            'content'       => '<p>Halo {customer_name}, selamat datang di {app_name}! Email: {email}, Tanggal: {date}</p>',
        ]);
        $saveTemplateRes->assertStatus(200);
        $saveTemplateRes->assertJson(['status' => 'success']);
        $newEncId = $saveTemplateRes->json('primary_key');
        $this->assertNotEmpty($newEncId);

        $createdTemplate = \App\Models\Email::where('template_name', 'Newsletter Diskon 2026')->first();
        $this->assertNotNull($createdTemplate);

        // 4. Test Preview Endpoint
        $previewRes = $this->actingAs($user)->withSession($sessionData)->get('/admin/mailtemplate/preview/' . $createdTemplate->template_id);
        $previewRes->assertStatus(200);
        $previewRes->assertJsonStructure(['status', 'template_name', 'rendered_html', 'raw_content']);
        $previewRes->assertSee('Budi Santoso');
        $previewRes->assertSee('budisantoso@example.com');

        // 5. Test Add & Edit Form (GET)
        $addForm = $this->actingAs($user)->withSession($sessionData)->get('/admin/mailtemplate/add');
        $addForm->assertStatus(200);
        $addForm->assertSee('id="form-template"', false);
        $addForm->assertSee('id="input-name"', false);
        $addForm->assertSee('id="button-save"', false);

        $editForm = $this->actingAs($user)->withSession($sessionData)->get('/admin/mailtemplate/edit?primary_key=' . urlencode($newEncId));
        $editForm->assertStatus(200);
        $editForm->assertSee('Newsletter Diskon 2026');

        // 6. Test Broadcast View
        $broadcastView = $this->actingAs($user)->withSession($sessionData)->get('/admin/mail/broadcast');
        $broadcastView->assertStatus(200);
        $broadcastView->assertSee('id="form-broadcast"', false);
        $broadcastView->assertSee('id="input-template"', false);
        $broadcastView->assertSee('id="input-customer"', false);
        $broadcastView->assertSee('id="live-preview-body"', false);

        // 7. Test Broadcast Mail Dispatch
        \Illuminate\Support\Facades\Mail::fake();

        // Create a test customer with valid email
        $testCustomer = \App\Models\Customer::create([
            'customer_name' => 'Klien Broadcast Test',
            'email'         => 'klienbroadcast@example.com',
            'phone'         => '081234567899',
            'status'        => 1,
            'user_id'       => $user->user_id,
        ]);
        $this->assertNotNull($testCustomer->customer_id);

        $broadcastSubmit = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/mail/submit', [
            'template_id' => $createdTemplate->template_id,
            'customer_id' => [$testCustomer->customer_id],
        ]);
        $broadcastSubmit->assertStatus(200);
        $broadcastSubmit->assertJson(['status' => 'success', 'sent_count' => 1]);

        \Illuminate\Support\Facades\Mail::assertQueued(\App\Mail\BroadcastMail::class, function ($mail) use ($testCustomer) {
            return $mail->hasTo('klienbroadcast@example.com');
        });

        // 8. Test Delete Template
        $deleteTemplateRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/mailtemplate/delete', [
            'selected' => [$createdTemplate->template_id],
        ]);
        $deleteTemplateRes->assertStatus(200);
        $this->assertNull(\App\Models\Email::find($createdTemplate->template_id));

        // Cleanup test customer
        $testCustomer->delete();
    }

    public function test_user_profile_management_view_update_and_security(): void
    {
        $user = \App\Models\User::first();
        $this->assertNotNull($user);
        $sessionData = ['user' => $user->toArray()];

        // 1. Visit Profile page
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/profile');
        $response->assertStatus(200);
        $response->assertSee('id="display-fullname"', false);
        $response->assertSee('id="display-username"', false);
        $response->assertSee('id="password-strength-bar"', false);
        $response->assertSee('id="button-save"', false);
        $response->assertSee('id="avatar-container"', false);

        $encId = \Illuminate\Support\Facades\Crypt::encryptString((string) $user->user_id);

        // 2. Test password mismatch validation
        $mismatchRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/profile/save', [
            'primary_key' => $encId,
            'full_name'   => $user->full_name,
            'email'       => $user->email,
            'password'    => 'NewSecret2026!',
            'confirm'     => 'MismatchSecret',
        ]);
        $mismatchRes->assertStatus(200);
        $mismatchRes->assertJson(['status' => 'error']);
        $this->assertArrayHasKey('confirm', $mismatchRes->json('error'));

        // 3. Test successful profile update without user_group_id or status, and normalize image path
        $origName  = $user->full_name;
        $origPhone = $user->phone;
        $origImage = $user->image;

        $saveRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/profile/save', [
            'primary_key' => $encId,
            'full_name'   => 'Admin Profile Test Updated',
            'email'       => $user->email,
            'phone'       => '089988776655',
            'image'       => 'http://127.0.0.1:8001/storage/uploads/images/default/general/wa.png',
            'password'    => '',
            'confirm'     => '',
        ]);
        $saveRes->assertStatus(200);
        $saveRes->assertJson(['status' => 'success']);

        $fresh = \App\Models\User::find($user->user_id);
        $this->assertEquals('Admin Profile Test Updated', $fresh->full_name);
        $this->assertEquals('089988776655', $fresh->phone);
        $this->assertEquals('uploads/images/default/general/wa.png', $fresh->image);
        $this->assertEquals($user->user_group_id, $fresh->user_group_id);
        $this->assertEquals($user->status, $fresh->status);

        // 4. Verify profile page renders the saved image thumbnail cleanly
        $freshResponse = $this->actingAs($fresh)->withSession(['user' => $fresh->toArray()])->get('/admin/profile');
        $freshResponse->assertStatus(200);
        $freshResponse->assertSee('uploads/images/default/general/wa.png');

        // Restore original data
        $fresh->update([
            'full_name' => $origName,
            'phone'     => $origPhone,
            'image'     => $origImage,
        ]);
    }

    /**
     * Test modern integrated system configuration view, multi-tab updates, and strict 46-row DB constraint.
     */
    public function test_integrated_system_configuration_view_update_and_row_count(): void
    {
        $user = User::where('role', 'admin')->first();
        if (!$user) {
            $user = User::factory()->create(['role' => 'admin', 'status' => 1]);
        }

        $sessionData = [
            'user' => [
                'user_id'    => $user->user_id,
                'user_name'  => $user->user_name,
                'full_name'  => $user->full_name,
                'email'      => $user->email,
                'image'      => $user->image,
                'user_group' => [
                    'user_group_id'   => $user->userGroup ? $user->userGroup->user_group_id : 1,
                    'user_group_name' => $user->userGroup ? $user->userGroup->user_group_name : 'Administrator',
                    'permissions'     => json_encode(['menu-dashboard', 'menu-setting', 'menu-config'])
                ]
            ]
        ];

        // 1. Initial configs count check
        $this->assertEquals(46, \Illuminate\Support\Facades\DB::table('configs')->count(), 'Configs table must start with exactly 46 rows');

        // 2. Access /admin/config and verify modern tabbed interface elements
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/config');
        $response->assertStatus(200);

        // Verify all 7 modern tabs exist
        $response->assertSee('id="pills-general-tab"', false);
        $response->assertSee('id="pills-mail-tab"', false);
        $response->assertSee('id="pills-whatsapp-tab"', false);
        $response->assertSee('id="pills-announcement-tab"', false);
        $response->assertSee('id="pills-cookie-tab"', false);
        $response->assertSee('id="pills-captcha-tab"', false);
        $response->assertSee('id="pills-analytics-tab"', false);

        // Verify key inputs and action buttons
        $response->assertSee('id="input-company"', false);
        $response->assertSee('id="thumb-image"', false);
        $response->assertSee('id="thumb-navbar-logo"', false);
        $response->assertSee('id="thumb-favicon"', false);
        $response->assertSee('id="button-save"', false);
        $response->assertSee('id="button-header-save"', false);
        $response->assertSee('id="button-cancel"', false);
        $response->assertSee('id="button-send"', false);

        // 3. Test validation error when company name is empty
        $valResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/config/save', [
            'config_company' => '',
        ]);
        $valResponse->assertStatus(200);
        $valResponse->assertJson(['status' => 'error']);
        $this->assertArrayHasKey('company', $valResponse->json('error'));

        // 4. Test comprehensive save with image normalization across all tabs
        $savePayload = [
            'config_company'                    => 'SalimApps Executive Modernized',
            'config_phone'                      => '081234567890',
            'config_email'                      => 'exec@salimapps.test',
            'config_address'                    => 'Jl. Sudirman No. 46, Jakarta Pusat',
            'config_description'                => 'SalimApps Enterprise Starterkit Platform',
            'config_image'                      => 'http://127.0.0.1:8001/storage/uploads/images/default/general/sws-logo.png',
            'config_navbar_logo'                => '/storage/uploads/images/default/general/sws-logo.png',
            'config_favicon'                    => 'uploads/images/default/general/sws-logo.png',
            'config_email_engine'               => 'smtp',
            'config_email_host'                 => 'smtp.mailtrap.io',
            'config_email_port'                 => '2525',
            'config_email_username'             => 'testuser',
            'config_email_password'             => 'testpass',
            'config_email_encryption'           => 'tls',
            'config_email_address'              => 'noreply@salimapps.test',
            'config_email_sender'               => 'SalimApps Automated',
            'config_whatsapp_status'            => '1',
            'config_whatsapp_phone'             => '628999111222',
            'config_whatsapp_title'             => 'Executive Helpdesk',
            'config_whatsapp_description'       => 'Ada yang perlu kami bantu hari ini?',
            'config_whatsapp_message'           => 'Halo saya ingin konsultasi produk.',
            'config_whatsapp_position'          => 'right',
            'config_announcement_status'        => '1',
            'config_announcement_text'          => 'Super Flash Sale 80% Spesial Bulan Ini',
            'config_announcement_link'          => '/special-deal',
            'config_announcement_link_text'     => 'Dapatkan Promo',
            'config_announcement_bg'            => '#1e293b',
            'config_announcement_color'         => '#38bdf8',
            'config_cookie_consent_status'      => '1',
            'config_cookie_consent_text'        => 'Privasi Anda penting bagi kami. Kami menggunakan cookie yang esensial.',
            'config_cookie_consent_btn'         => 'Mengerti & Setuju',
            'config_cookie_consent_policy_url'  => '/kebijakan-privasi',
            'config_cookie_consent_policy_text' => 'Kebijakan Privasi Lengkap',
            'config_turnstile_status'           => '1',
            'config_turnstile_site_key'         => '0x4AAAAAAexecsite999',
            'config_turnstile_secret_key'       => '0x4AAAAAAexecsecret999',
            'config_ga_id'                      => 'G-EXEC999MODERN',
            'config_custom_head'                => '<meta name="executive-config" content="verified">',
            'config_custom_body'                => '<!-- executive beacon -->',
        ];

        $saveResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/config/save', $savePayload);
        $saveResponse->assertStatus(200);
        $saveResponse->assertJson(['status' => 'success']);

        // Verify database values and image path sanitization
        $this->assertEquals('SalimApps Executive Modernized', \App\Models\Config::getConfig('config_company'));
        $this->assertEquals('uploads/images/default/general/sws-logo.png', \App\Models\Config::getConfig('config_image'));
        $this->assertEquals('uploads/images/default/general/sws-logo.png', \App\Models\Config::getConfig('config_navbar_logo'));
        $this->assertEquals('uploads/images/default/general/sws-logo.png', \App\Models\Config::getConfig('config_favicon'));
        $this->assertEquals('1', \App\Models\Config::getConfig('config_whatsapp_status'));
        $this->assertEquals('628999111222', \App\Models\Config::getConfig('config_whatsapp_phone'));
        $this->assertEquals('Executive Helpdesk', \App\Models\Config::getConfig('config_whatsapp_title'));
        $this->assertEquals('Super Flash Sale 80% Spesial Bulan Ini', \App\Models\Config::getConfig('config_announcement_text'));
        $this->assertEquals('Mengerti & Setuju', \App\Models\Config::getConfig('config_cookie_consent_btn'));
        $this->assertEquals('0x4AAAAAAexecsite999', \App\Models\Config::getConfig('config_turnstile_site_key'));
        $this->assertEquals('G-EXEC999MODERN', \App\Models\Config::getConfig('config_ga_id'));

        // 5. Verify strict row count preservation (strictly 46 rows total, 39 config + 7 design)
        $totalConfigs = \Illuminate\Support\Facades\DB::table('configs')->count();
        $this->assertEquals(46, $totalConfigs, "Configs table count must remain strictly 46 rows after updates");
        $this->assertEquals(39, \Illuminate\Support\Facades\DB::table('configs')->where('code', 'config')->count());
        $this->assertEquals(7, \Illuminate\Support\Facades\DB::table('configs')->where('code', 'design')->count());

        // 6. Test instant email testing validation
        $emailValResponse = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/send-email', [
            'receiver' => '',
            'message'  => '',
        ]);
        $emailValResponse->assertStatus(200);
        $emailValResponse->assertJson(['status' => 'error']);
        $this->assertArrayHasKey('receiver', $emailValResponse->json('error'));
        $this->assertArrayHasKey('message', $emailValResponse->json('error'));
    }

    /**
     * Test modern system update diagnostics dashboard and error views (403 and 404).
     */
    public function test_system_update_diagnostics_and_error_pages(): void
    {
        $user = User::where('role', 'admin')->first();
        if (!$user) {
            $user = User::factory()->create(['role' => 'admin', 'status' => 1]);
        }

        $sessionData = [
            'user' => [
                'user_id'    => $user->user_id,
                'user_name'  => $user->user_name,
                'full_name'  => $user->full_name,
                'email'      => $user->email,
                'image'      => $user->image,
                'user_group' => [
                    'user_group_id'   => $user->userGroup ? $user->userGroup->user_group_id : 1,
                    'user_group_name' => $user->userGroup ? $user->userGroup->user_group_name : 'Administrator',
                    'permissions'     => json_encode(['menu-dashboard', 'menu-setting', 'menu-update'])
                ]
            ]
        ];

        // 1. Test /admin/update diagnostics page rendering
        $updateResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/update');
        $updateResponse->assertStatus(200);
        $updateResponse->assertSee('PHP ' . PHP_VERSION);
        $updateResponse->assertSee('Laravel Framework');
        $updateResponse->assertSee('id="dropzone-area"', false);
        $updateResponse->assertSee('id="button-upload"', false);
        $updateResponse->assertSee('id="progress-bar"', false);
        $updateResponse->assertSee('id="terminal-console"', false);

        // 2. Test /admin/update/upload file validation
        $uploadVal = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/update/upload', []);
        $uploadVal->assertStatus(422);
        $uploadVal->assertJsonValidationErrors(['file']);

        // 3. Test /admin/denied view (403 Forbidden)
        $deniedResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/denied');
        $deniedResponse->assertStatus(403);
        $deniedResponse->assertSee('HTTP 403');
        $deniedResponse->assertSee('Akses Ditolak');
        $deniedResponse->assertSee(route('dashboard.index'));

        // 4. Test /admin/not-found view (404 Not Found)
        $notFoundResponse = $this->actingAs($user)->withSession($sessionData)->get('/admin/not-found');
        $notFoundResponse->assertStatus(404);
        $notFoundResponse->assertSee('HTTP 404');
        $notFoundResponse->assertSee('Halaman Tidak Ditemukan');
        $notFoundResponse->assertSee(route('dashboard.index'));
    }

    /**
     * Test modern theme design view, slider normalization, and strict 46-row DB constraint.
     */
    public function test_modern_theme_design_view_slider_and_strict_row_count(): void
    {
        $user = User::where('role', 'admin')->first();
        if (!$user) {
            $user = User::factory()->create(['role' => 'admin', 'status' => 1]);
        }

        $sessionData = [
            'user' => [
                'user_id'    => $user->user_id,
                'user_name'  => $user->user_name,
                'full_name'  => $user->full_name,
                'email'      => $user->email,
                'image'      => $user->image,
                'user_group' => [
                    'user_group_id'   => $user->userGroup ? $user->userGroup->user_group_id : 1,
                    'user_group_name' => $user->userGroup ? $user->userGroup->user_group_name : 'Administrator',
                    'permissions'     => json_encode(['menu-dashboard', 'menu-setting', 'menu-design'])
                ]
            ]
        ];

        // 1. Initial count check
        $this->assertEquals(46, \Illuminate\Support\Facades\DB::table('configs')->count());

        // 2. Access /admin/design and verify modern tabbed layout
        $response = $this->actingAs($user)->withSession($sessionData)->get('/admin/design');
        $response->assertStatus(200);

        // Verify tabs exist
        $response->assertSee('id="pills-slider-tab"', false);
        $response->assertSee('id="pills-menu-tab"', false);
        $response->assertSee('id="pills-section-tab"', false);
        $response->assertSee('id="pills-footer-tab"', false);
        $response->assertDontSee('id="pills-whatsapp-tab"', false);
        $response->assertDontSee('id="pills-announcement-tab"', false);
        $response->assertDontSee('id="pills-cookie-tab"', false);

        // Verify action buttons
        $response->assertSee('id="button-save"', false);
        $response->assertSee('id="button-header-save"', false);
        $response->assertSee('id="button-cancel"', false);
        $response->assertSee('id="button-add-section"', false);

        // 3. Test saving design sliders with path normalization across ports
        $savePayload = [
            'design_interval' => '4500',
            'design_slider'   => [
                [
                    'image'       => 'http://127.0.0.1:8001/storage/uploads/images/default/general/sws-logo.png',
                    'title'       => 'Slide Modern 1',
                    'description' => 'Solusi Digital Terbaik',
                    'url'         => '/promo-modern-1'
                ],
                [
                    'image'       => '/storage/uploads/images/default/general/sws-logo.png',
                    'title'       => 'Slide Modern 2',
                    'description' => 'Transformasi Cepat',
                    'url'         => '/promo-modern-2'
                ]
            ],
            'design_client'   => '1',
            'design_share'    => '1',
        ];

        $saveRes = $this->actingAs($user)->withSession($sessionData)->postJson('/admin/design/save', $savePayload);
        $saveRes->assertStatus(200);
        $saveRes->assertJson(['status' => 'success']);

        // Verify sliders stored in DB with normalized relative path
        $sliders = \App\Models\Config::getConfig('design_slider');
        $this->assertIsArray($sliders);
        $this->assertCount(2, $sliders);
        $this->assertEquals('uploads/images/default/general/sws-logo.png', $sliders[0]['image']);
        $this->assertEquals('uploads/images/default/general/sws-logo.png', $sliders[1]['image']);
        $this->assertEquals('Slide Modern 1', $sliders[0]['title']);

        // 4. Verify DB row count remains strictly 46 rows (39 config + 7 design)
        $totalConfigs = \Illuminate\Support\Facades\DB::table('configs')->count();
        $this->assertEquals(46, $totalConfigs, "Configs table count must remain strictly 46 rows");
        $this->assertEquals(7, \Illuminate\Support\Facades\DB::table('configs')->where('code', 'design')->count());
        $this->assertEquals(39, \Illuminate\Support\Facades\DB::table('configs')->where('code', 'config')->count());
    }

    /**
     * Test Modernized File Manager: Standalone Page, Modal Mode, Toolbar, and Strict DB Row Count.
     */
    public function test_modern_filemanager_views_standalone_page_and_modal_mode(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        $sessionData = [
            'user' => [
                'user_id'    => $user->user_id,
                'user_name'  => $user->user_name,
                'full_name'  => $user->full_name,
                'email'      => $user->email,
                'image'      => $user->image,
                'user_group' => [
                    'user_group_id'   => $user->userGroup ? $user->userGroup->user_group_id : 1,
                    'user_group_name' => $user->userGroup ? $user->userGroup->user_group_name : 'Administrator',
                    'permission'      => $user->userGroup && is_array($user->userGroup->permission) ? $user->userGroup->permission : []
                ]
            ]
        ];

        // 1. Standalone Page Mode GET /filemanager
        $pageResponse = $this->actingAs($user)->withSession($sessionData)->get('/filemanager');
        $pageResponse->assertStatus(200);

        // Verify page layout & executive headers
        $pageResponse->assertSee('File Manager');
        $pageResponse->assertSee('filemanager-standalone-mode');
        $pageResponse->assertSee('fm-stat-card');
        $pageResponse->assertSee('Total Item');
        $pageResponse->assertSee('Direktori');
        $pageResponse->assertSee('Berkas Gambar');

        // Verify interactive toolbar and dual view controls
        $pageResponse->assertSee('id="button-parent"', false);
        $pageResponse->assertSee('id="button-refresh"', false);
        $pageResponse->assertSee('id="button-upload"', false);
        $pageResponse->assertSee('id="button-folder"', false);
        $pageResponse->assertSee('id="button-delete"', false);
        $pageResponse->assertSee('id="button-search"', false);
        $pageResponse->assertSee('id="btn-view-grid"', false);
        $pageResponse->assertSee('id="btn-view-list"', false);
        $pageResponse->assertSee('id="fm-drag-overlay"', false);
        $pageResponse->assertSee('id="modal-fm-preview"', false);
        $pageResponse->assertSee('id="check-all-items"', false);

        // 2. Modal Mode GET /filemanager?target=input-image&thumb=thumb-image (AJAX or with target)
        $modalResponse = $this->actingAs($user)->withSession($sessionData)
            ->getJson('/filemanager?target=input-image&thumb=thumb-image');
        $modalResponse->assertStatus(200);

        $content = $modalResponse->getContent();
        $this->assertStringContainsString('id="filemanager"', $content);
        $this->assertStringContainsString('id="body-panel"', $content);
        $this->assertStringContainsString('target=input-image', $content);
        $this->assertStringContainsString('thumb=thumb-image', $content);
        $this->assertStringContainsString('data-bs-dismiss="modal"', $content);

        // 3. Search filter in directory
        $searchResponse = $this->actingAs($user)->withSession($sessionData)
            ->get('/filemanager?filter_name=logo');
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('value="logo"', false);

        // 4. Strict DB Row Count Verification: table configs must strictly remain 46 rows
        $totalConfigs = \Illuminate\Support\Facades\DB::table('configs')->count();
        $this->assertEquals(46, $totalConfigs, "Configs table count must remain strictly 46 rows");
    }

    /**
     * Test Modernized Content Management: Posts, Pages, Categories, SERP Preview, and Strict DB Row Count.
     */
    public function test_modern_content_management_posts_pages_categories_and_strict_db_count(): void
    {
        $user = User::with('userGroup')->where('role', 'admin')->first();

        if (!$user) {
            $this->markTestSkipped('No admin user found in database.');
        }

        $sessionData = [
            'user' => [
                'user_id'    => $user->user_id,
                'user_name'  => $user->user_name,
                'full_name'  => $user->full_name,
                'email'      => $user->email,
                'image'      => $user->image,
                'user_group' => [
                    'user_group_id'   => $user->userGroup ? $user->userGroup->user_group_id : 1,
                    'user_group_name' => $user->userGroup ? $user->userGroup->user_group_name : 'Administrator',
                    'permission'      => $user->userGroup && is_array($user->userGroup->permission) ? $user->userGroup->permission : []
                ]
            ]
        ];

        // 1. Posts Index View
        $postsIndex = $this->actingAs($user)->withSession($sessionData)->get('/admin/posts');
        $postsIndex->assertStatus(200);
        $postsIndex->assertSee('id="metric-total"', false);
        $postsIndex->assertSee('id="metric-published"', false);
        $postsIndex->assertSee('id="metric-draft"', false);
        $postsIndex->assertSee('id="metric-views"', false);
        $postsIndex->assertSee('id="table-posts"', false);
        $postsIndex->assertSee('id="input-filter"', false);
        $postsIndex->assertSee('id="input-category-filter"', false);
        $postsIndex->assertSee('id="input-user-filter"', false);
        $postsIndex->assertSee('id="button-reset-filter"', false);

        // 2. Posts Add Form View
        $postsAdd = $this->actingAs($user)->withSession($sessionData)->get('/admin/posts/add');
        $postsAdd->assertStatus(200);
        $postsAdd->assertSee('id="input-title"', false);
        $postsAdd->assertSee('id="input-slug"', false);
        $postsAdd->assertSee('id="button-generate-slug"', false);
        $postsAdd->assertSee('id="slug-preview"', false);
        $postsAdd->assertSee('id="reading-time-indicator"', false);
        $postsAdd->assertSee('id="input-content"', false);
        $postsAdd->assertSee('id="input-excerpt"', false);
        $postsAdd->assertSee('id="input-is-featured"', false);
        $postsAdd->assertSee('id="thumb-image"', false);
        $postsAdd->assertSee('id="input-image"', false);
        $postsAdd->assertSee('id="serp-preview-title"', false);
        $postsAdd->assertSee('id="input-meta-title"', false);
        $postsAdd->assertSee('id="input-meta-desc"', false);
        $postsAdd->assertSee('id="button-save"', false);
        $postsAdd->assertSee('id="button-preview"', false);
        $postsAdd->assertSee('id="button-preview-head"', false);
        $postsAdd->assertSee('id="button-header-save"', false);

        // 3. Pages Index View
        $pagesIndex = $this->actingAs($user)->withSession($sessionData)->get('/admin/pages');
        $pagesIndex->assertStatus(200);
        $pagesIndex->assertSee('id="metric-total"', false);
        $pagesIndex->assertSee('id="metric-published"', false);
        $pagesIndex->assertSee('id="metric-draft"', false);
        $pagesIndex->assertSee('id="metric-trash"', false);
        $pagesIndex->assertSee('id="table-pages"', false);
        $pagesIndex->assertSee('id="input-filter"', false);

        // 4. Pages Add Form View
        $pagesAdd = $this->actingAs($user)->withSession($sessionData)->get('/admin/pages/add');
        $pagesAdd->assertStatus(200);
        $pagesAdd->assertSee('id="input-title"', false);
        $pagesAdd->assertSee('id="input-slug"', false);
        $pagesAdd->assertSee('id="button-generate-slug"', false);
        $pagesAdd->assertSee('id="reading-time-indicator"', false);
        $pagesAdd->assertSee('id="input-content"', false);
        $pagesAdd->assertSee('id="thumb-image"', false);
        $pagesAdd->assertSee('id="input-image"', false);
        $pagesAdd->assertSee('id="serp-preview-title"', false);
        $pagesAdd->assertSee('id="button-save"', false);
        $pagesAdd->assertSee('id="button-header-save"', false);

        // 5. Categories Index View
        $catIndex = $this->actingAs($user)->withSession($sessionData)->get('/admin/categories');
        $catIndex->assertStatus(200);
        $catIndex->assertSee('id="metric-total"', false);
        $catIndex->assertSee('id="metric-active"', false);
        $catIndex->assertSee('id="metric-empty"', false);
        $catIndex->assertSee('id="datatable"', false);
        $catIndex->assertSee('id="modal-category"', false);
        $catIndex->assertSee('id="button-add"', false);
        $catIndex->assertSee('id="button-refresh"', false);

        // 6. Strict DB Row Count Verification: table configs must strictly remain 46 rows
        $totalConfigs = \Illuminate\Support\Facades\DB::table('configs')->count();
        $this->assertEquals(46, $totalConfigs, "Configs table count must remain strictly 46 rows");
    }
}
