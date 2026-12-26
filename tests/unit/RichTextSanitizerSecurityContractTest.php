<?php

use App\Libraries\Pages\RichTextSanitizer;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class RichTextSanitizerSecurityContractTest extends CIUnitTestCase
{
    private RichTextSanitizer $sanitizer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sanitizer = new RichTextSanitizer();
    }

    public function testDropsActiveAndEmbeddedElementsWithTheirContents(): void
    {
        $html = '<p>Aman</p><script>alert(1)</script><style>body{display:none}</style>'
            . '<iframe src="https://evil.test">frame payload</iframe>'
            . '<object>object payload</object><embed src="https://evil.test/embed">'
            . '<svg><script>alert(2)</script></svg><math><mi>x</mi></math>';

        $clean = $this->sanitizer->sanitize($html);

        $this->assertStringContainsString('<p>Aman</p>', $clean);
        foreach (['<script', 'alert(1)', '<style', '<iframe', 'frame payload', '<object', 'object payload', '<embed', 'embed payload', '<svg', 'alert(2)', '<math'] as $needle) {
            $this->assertStringNotContainsString($needle, $clean, $needle);
        }
    }

    public function testRemovesEventHandlersStylesAndUnapprovedAttributes(): void
    {
        $clean = $this->sanitizer->sanitize(
            '<p onclick="alert(1)" style="position:fixed" class="x" data-x="1">Teks</p>'
            . '<strong onmouseover="alert(2)">Tebal</strong>'
        );

        $this->assertStringContainsString('<p>Teks</p>', $clean);
        $this->assertStringContainsString('<strong>Tebal</strong>', $clean);
        foreach (['onclick', 'onmouseover', 'style=', 'class=', 'data-x'] as $needle) {
            $this->assertStringNotContainsString($needle, $clean, $needle);
        }
    }

    public function testRejectsUnsafeAnchorSchemesIncludingEntityObfuscation(): void
    {
        foreach ([
            'javascript:alert(1)',
            'data:text/html,alert(1)',
            'vbscript:msgbox(1)',
            'java&#x73;cript:alert(1)',
        ] as $href) {
            $clean = $this->sanitizer->sanitize('<a href="' . $href . '">Tautan</a>');
            $this->assertStringNotContainsString('href=', $clean, $href);
            $this->assertStringContainsString('Tautan', $clean, $href);
        }
    }

    public function testRetainsApprovedLinksAndStripsUnapprovedAnchorAttributes(): void
    {
        $clean = $this->sanitizer->sanitize(
            '<a href="/layanan" target="_blank" rel="opener" onclick="alert(1)" title="Layanan">Internal</a>'
            . '<a href="https://example.test/info" style="color:red">Eksternal</a>'
            . '<a href="mailto:info@example.test">Email</a>'
        );

        $this->assertStringContainsString('href="/layanan"', $clean);
        $this->assertStringContainsString('href="https://example.test/info"', $clean);
        $this->assertStringContainsString('href="mailto:info@example.test"', $clean);
        $this->assertStringContainsString('title="Layanan"', $clean);
        foreach (['target=', 'rel=', 'onclick=', 'style='] as $needle) {
            $this->assertStringNotContainsString($needle, $clean, $needle);
        }
    }
}
