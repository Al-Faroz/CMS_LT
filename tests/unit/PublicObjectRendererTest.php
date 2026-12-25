<?php

use App\Libraries\Pages\PublicObjectRenderer;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class PublicObjectRendererTest extends CIUnitTestCase
{
    private PublicObjectRenderer $renderer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->renderer = new PublicObjectRenderer();
    }

    public function testRendersAllFourteenRegisteredObjectTypes(): void
    {
        $types = [
            'cta_button', 'datatable', 'chart', 'statistic', 'calendar',
            'google_drive_album', 'internal_embed', 'html_embed', 'faq',
            'document_library', 'video_gallery', 'announcement', 'testimonial',
            'card_collection',
        ];

        foreach ($types as $type) {
            $html = $this->renderer->render([
                'type_code' => $type,
                'name' => 'Nama Object',
                'config_json' => json_encode(['title' => 'Judul Object']),
            ]);
            $this->assertStringContainsString('public-object-' . $type, $html, $type);
            $this->assertStringContainsString('Judul Object', $html, $type);
        }
    }

    public function testDatatableAndChartRenderAccessibleTabularData(): void
    {
        $table = $this->renderer->render([
            'type_code' => 'datatable',
            'config_json' => json_encode([
                'columns' => [['key' => 'name', 'label' => 'Nama'], ['key' => 'count', 'label' => 'Jumlah']],
                'rows' => [['name' => 'Kelas VII', 'count' => 32]],
            ]),
        ]);
        $this->assertStringContainsString('<th scope="col">Nama</th>', $table);
        $this->assertStringContainsString('<td>32</td>', $table);

        $chart = $this->renderer->render([
            'type_code' => 'chart',
            'config_json' => json_encode([
                'labels' => ['Januari'],
                'series' => [['name' => 'Pengunjung', 'data' => [125]]],
            ]),
        ]);
        $this->assertStringContainsString('Pengunjung', $chart);
        $this->assertStringContainsString('<td>125</td>', $chart);
    }

    public function testEscapesTextAndRejectsUnsafeUrls(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'cta_button',
            'config_json' => json_encode([
                'title' => '<script>alert(1)</script>',
                'label' => 'Klik',
                'url' => 'javascript:alert(1)',
            ]),
        ]);

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringNotContainsString('class="object-cta"', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    public function testHtmlEmbedUsesRichTextSanitizerAllowlist(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'html_embed',
            'config_json' => json_encode([
                'html' => '<p>Aman</p><script>alert(1)</script><iframe src="https://evil.test"></iframe>',
            ]),
        ]);

        $this->assertStringContainsString('<p>Aman</p>', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('<iframe', $html);
    }

    public function testRejectsInvalidConfigAndUnknownTypes(): void
    {
        $this->assertSame('', $this->renderer->render(['type_code' => 'faq', 'config_json' => '{']));
        $this->assertSame('', $this->renderer->render([
            'type_code' => 'unknown',
            'config_json' => json_encode(['title' => 'Tidak dirender']),
        ]));
    }
}
