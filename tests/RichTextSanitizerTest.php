<?php

namespace Tests\App;

use App\Libraries\Pages\RichTextSanitizer;
use App\Controllers\PageEditor;
use App\Controllers\Settings;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class RichTextSanitizerTest extends CIUnitTestCase
{
    public function testPageEditorControllerClassLoads(): void
    {
        $this->assertTrue(class_exists(PageEditor::class));
        $this->assertTrue(class_exists(Settings::class));
    }

    public function testKeepsAllowedFormattingAndRemovesExecutableMarkup(): void
    {
        $html = '<p onclick="alert(1)">Halo <strong>CMS</strong><script>alert(1)</script></p>'
            . '<a href="javascript:alert(1)" style="color:red">tautan</a>'
            . '<iframe src="https://evil.example"></iframe>';

        $clean = (new RichTextSanitizer())->sanitize($html);

        $this->assertStringContainsString('<strong>CMS</strong>', $clean);
        $this->assertStringContainsString('tautan', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('<iframe', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('style=', $clean);
    }

    public function testAllowsSafeHttpsLink(): void
    {
        $clean = (new RichTextSanitizer())->sanitize('<p><a href="https://example.com/page" title="Sumber">Buka</a></p>');

        $this->assertStringContainsString('href="https://example.com/page"', $clean);
        $this->assertStringContainsString('title="Sumber"', $clean);
    }
}
