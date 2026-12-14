<?php

namespace Tests\Unit;

use App\Support\HtmlSanitizer;
use PHPUnit\Framework\TestCase;

class HtmlSanitizerTest extends TestCase
{
    public function test_it_preserves_safe_semantic_wysiwyg_markup(): void
    {
        $html = '<h2>Architecture Notes</h2><p>Built with <strong>Laravel</strong> and <em>PostgreSQL</em>.</p>'
            .'<ul><li>Idempotent webhooks</li><li><code>Redis</code> queues</li></ul>'
            .'<blockquote><p>Zero downtime deploys.</p></blockquote>'
            .'<p><a href="https://loftide.com" target="_blank">Loftide</a></p>';

        $clean = HtmlSanitizer::clean($html);

        $this->assertNotNull($clean);
        $this->assertStringContainsString('<h2>Architecture Notes</h2>', $clean);
        $this->assertStringContainsString('<strong>Laravel</strong>', $clean);
        $this->assertStringContainsString('<code>Redis</code>', $clean);
        $this->assertStringContainsString('<blockquote><p>Zero downtime deploys.</p></blockquote>', $clean);
        $this->assertStringContainsString('href="https://loftide.com"', $clean);
        $this->assertStringContainsString('rel="noopener noreferrer"', $clean);
    }

    public function test_it_strips_scripts_event_handlers_and_javascript_urls(): void
    {
        $dirty = '<p onclick="alert(1)">Safe text</p>'
            .'<script>alert("xss")</script>'
            .'<iframe src="https://evil.test"></iframe>'
            .'<a href="javascript:alert(1)" style="color:red">Bad link</a>';

        $clean = HtmlSanitizer::clean($dirty);

        $this->assertNotNull($clean);
        $this->assertStringContainsString('<p>Safe text</p>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('alert(', $clean);
        $this->assertStringNotContainsString('<iframe', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('style=', $clean);
    }

    public function test_it_returns_null_for_empty_markup(): void
    {
        $this->assertNull(HtmlSanitizer::clean(''));
        $this->assertNull(HtmlSanitizer::clean('   '));
        $this->assertNull(HtmlSanitizer::clean('<p><br></p>'));
    }
}
