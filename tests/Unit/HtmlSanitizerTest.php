<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Helpers\HtmlSanitizer;

class HtmlSanitizerTest extends TestCase
{
    /**
     * Test script tags are completely stripped.
     */
    public function test_strips_script_tags(): void
    {
        $dirty = '<p>Halo Dunia</p><script>alert("XSS")</script><b>Aman</b>';
        $clean = HtmlSanitizer::clean($dirty);

        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('alert("XSS")', $clean);
        $this->assertStringContainsString('<p>Halo Dunia</p>', $clean);
        $this->assertStringContainsString('<b>Aman</b>', $clean);
    }

    /**
     * Test dangerous on* event attributes are removed.
     */
    public function test_strips_event_handlers(): void
    {
        $dirty = '<img src="/valid.jpg" onerror="alert(1)" onload="evil()" alt="Test">';
        $clean = HtmlSanitizer::clean($dirty);

        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('onload', $clean);
        $this->assertStringContainsString('src="/valid.jpg"', $clean);
        $this->assertStringContainsString('alt="Test"', $clean);
    }

    /**
     * Test javascript: URI in href is stripped.
     */
    public function test_strips_javascript_links(): void
    {
        $dirty = '<a href="javascript:alert(1)">Klik Di Sini</a><a href="https://example.com">Website Resmi</a>';
        $clean = HtmlSanitizer::clean($dirty);

        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('href="https://example.com"', $clean);
    }

    /**
     * Test safe YouTube iframe is preserved while malicious iframe is removed.
     */
    public function test_allows_safe_iframes_and_blocks_malicious(): void
    {
        $safe = '<iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" width="560" height="315"></iframe>';
        $malicious = '<iframe src="https://evil-phishing-site.com/login"></iframe>';

        $cleanSafe = HtmlSanitizer::clean($safe);
        $cleanMalicious = HtmlSanitizer::clean($malicious);

        $this->assertStringContainsString('youtube.com/embed/dQw4w9WgXcQ', $cleanSafe);
        $this->assertStringNotContainsString('evil-phishing-site.com', $cleanMalicious);
    }

    /**
     * Test unclosed HTML tags are safely auto-closed.
     */
    public function test_auto_closes_unclosed_tags(): void
    {
        $broken = '<div class="custom-card"><p>Paragraf tanpa penutup';
        $clean = HtmlSanitizer::clean($broken);

        $this->assertStringContainsString('</p>', $clean);
        $this->assertStringContainsString('</div>', $clean);
    }
}

