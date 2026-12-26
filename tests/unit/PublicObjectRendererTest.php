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

    public function testChartRendererFiltersMalformedLegacyLabelsAndSeriesWithoutShiftingValues(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'chart',
            'config_json' => json_encode([
                'labels' => ['Januari', ['bad'], 'Maret'],
                'series' => [
                    ['name' => ['bad'], 'data' => [10, 20, 30]],
                    ['name' => 'Tanpa data'],
                    ['name' => 'Data bukan list', 'data' => ['kategori' => 88]],
                    ['name' => 'Pengunjung', 'data' => [12, 99, 34]],
                ],
            ]),
        ]);

        $this->assertStringContainsString('<th scope="row">Januari</th><td>12</td>', $html);
        $this->assertStringContainsString('<th scope="row">Maret</th><td>34</td>', $html);
        $this->assertStringNotContainsString('Kosong', $html);
        $this->assertStringNotContainsString('Tanpa data', $html);
        $this->assertStringNotContainsString('Data bukan list', $html);
        $this->assertStringNotContainsString('>20</td>', $html);
    }

    public function testChartShowsEmptyStateWhenLegacySeriesAreAllMalformed(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'chart',
            'config_json' => json_encode([
                'title' => 'Grafik legacy',
                'labels' => ['Januari'],
                'series' => ['invalid series', null, 42],
            ]),
        ]);

        $this->assertStringContainsString('Belum ada data grafik untuk ditampilkan.', $html);
        $this->assertStringNotContainsString('<table>', $html);
    }

    public function testDatatableShowsEmptyStateWhenLegacyColumnsAreAllMalformed(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'datatable',
            'config_json' => json_encode([
                'columns' => [null, ['key' => ['bad'], 'label' => 'Kolom'], ['key' => 'valid', 'label' => ['bad']]],
                'rows' => [['valid' => 'Nilai']],
            ]),
        ]);

        $this->assertStringContainsString('Belum ada data tabel untuk ditampilkan.', $html);
        $this->assertStringNotContainsString('<table>', $html);
    }

    public function testDatatableShowsEmptyStateWhenLegacyRowsAreAllMalformed(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'datatable',
            'config_json' => json_encode([
                'columns' => [['key' => 'name', 'label' => 'Nama']],
                'rows' => ['invalid row', null, 42],
            ]),
        ]);

        $this->assertStringContainsString('Belum ada data untuk ditampilkan.', $html);
        $this->assertStringNotContainsString('<table>', $html);
    }

    public function testDatatableHasDescriptiveAccessibleCaption(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'datatable',
            'config_json' => json_encode([
                'title' => 'Daftar Peserta',
                'columns' => [['key' => 'name', 'label' => 'Nama']],
                'rows' => [['name' => 'Peserta A']],
            ]),
        ]);

        $this->assertStringContainsString('<caption>Data tabel: Daftar Peserta</caption>', $html);
        $this->assertStringContainsString('<th scope="col">Nama</th>', $html);
    }

    public function testChartFallbackTableHasDescriptiveAccessibleCaption(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'chart',
            'config_json' => json_encode([
                'title' => 'Tren Pengunjung',
                'labels' => ['Januari'],
                'series' => [['name' => 'Pengunjung', 'data' => [125]]],
            ]),
        ]);

        $this->assertStringContainsString('<caption>Data grafik: Tren Pengunjung</caption>', $html);
        $this->assertStringContainsString('<th scope="col">Kategori</th>', $html);
    }

    public function testDatatableDoesNotRenderMalformedLegacyBooleanValuesAsFalse(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'datatable',
            'config_json' => json_encode([
                'columns' => [['key' => 'active', 'label' => 'Aktif', 'type' => 'boolean']],
                'rows' => [
                    ['active' => true],
                    ['active' => false],
                    ['active' => 'true'],
                    ['active' => 'false'],
                    ['active' => 'enabled'],
                    ['active' => ['false']],
                ],
            ]),
        ]);

        $this->assertSame(2, substr_count($html, '<td>true</td>'));
        $this->assertSame(2, substr_count($html, '<td>false</td>'));
        $this->assertSame(2, substr_count($html, '<td></td>'));
    }

    public function testDatatableRendersBooleanCellsWithoutLosingFalseValues(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'datatable',
            'config_json' => json_encode([
                'columns' => [['key' => 'active', 'label' => 'Aktif', 'type' => 'boolean']],
                'rows' => [
                    ['active' => true],
                    ['active' => false],
                    ['active' => 'true'],
                    ['active' => 'false'],
                ],
            ]),
        ]);

        $this->assertSame(2, substr_count($html, '<td>true</td>'));
        $this->assertSame(2, substr_count($html, '<td>false</td>'));
    }

    public function testDatatableRendersHonestEmptyStateWhenNoRowsExist(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'datatable',
            'config_json' => json_encode([
                'columns' => [['key' => 'name', 'label' => 'Nama', 'type' => 'text']],
                'rows' => [],
            ]),
        ]);

        $this->assertStringContainsString('Belum ada data untuk ditampilkan.', $html);
        $this->assertStringNotContainsString('<table>', $html);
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
                'html' => '<p onclick="alert(1)">Aman</p><script>alert(1)</script><iframe src="https://evil.test"></iframe><a href="javascript:alert(1)" onmouseover="alert(1)">Tautan berbahaya</a><a href="https://example.test/aman" target="_blank" onclick="alert(1)">Tautan aman</a>',
            ]),
        ]);

        $this->assertStringContainsString('<p>Aman</p>', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('<iframe', $html);
        $this->assertStringNotContainsString('onclick', $html);
        $this->assertStringNotContainsString('onmouseover', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringContainsString('href="https://example.test/aman"', $html);
        $this->assertStringNotContainsString('target="_blank"', $html);
    }


    public function testRendererCoversStructuredContentForAllCollectionObjectTypes(): void
    {
        $cases = [
            'statistic' => ['items' => [['value' => '120', 'label' => 'Siswa']]],
            'calendar' => ['items' => [['date' => '2026-12-25', 'title' => 'Rapat']]],
            'google_drive_album' => ['items' => [['image_url' => 'https://cdn.example.test/foto.jpg', 'caption' => 'Kegiatan']]],
            'faq' => ['items' => [['question' => 'Kapan?', 'answer' => 'Besok']]],
            'document_library' => ['items' => [['title' => 'Panduan', 'description' => 'Dokumen resmi', 'url' => 'https://example.test/panduan.pdf']]],
            'video_gallery' => ['items' => [['title' => 'Profil', 'description' => 'Video profil', 'video_url' => 'https://video.example.test/watch/1']]],
            'announcement' => ['items' => [['title' => 'Pemberitahuan', 'description' => 'Informasi terbaru']]],
            'testimonial' => ['items' => [['title' => 'Warga', 'description' => 'Pelayanan baik']]],
            'card_collection' => ['items' => [['title' => 'Layanan', 'description' => 'Detail layanan', 'url' => '/layanan']]],
        ];

        foreach ($cases as $type => $config) {
            $html = $this->renderer->render([
                'type_code' => $type,
                'config_json' => json_encode(['title' => 'Judul', ...$config]),
            ]);
            $this->assertStringContainsString('Judul', $html, $type);
            $this->assertStringNotContainsString('undefined', $html, $type);
            $this->assertStringNotContainsString('Array', $html, $type);
        }
    }

    public function testChartRendererOmitsNonFiniteAndMalformedLegacyValues(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'chart',
            'config_json' => '{"labels":["Valid","Infinity","Malformed"],"series":[{"name":"Seri","data":[42,1e9999,"bukan angka"]}]}',
        ]);

        $this->assertStringContainsString('<td>42</td>', $html);
        $this->assertStringContainsString('<th scope="row">Infinity</th><td></td>', $html);
        $this->assertStringContainsString('<th scope="row">Malformed</th><td></td>', $html);
        $this->assertStringNotContainsString('<td>INF</td>', $html);
    }

    public function testChartRendererProvidesAccessibleCanvasAndTableFallback(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'chart',
            'config_json' => json_encode([
                'title' => 'Kunjungan',
                'chart_type' => 'bar',
                'labels' => ['Jan'],
                'series' => [['name' => 'Pengunjung', 'data' => [10]]],
            ]),
        ]);

        $this->assertStringContainsString('<canvas role="img" aria-label="Grafik: Kunjungan"></canvas>', $html);
        $this->assertStringContainsString('<table>', $html);
        $this->assertStringContainsString('<td>10</td>', $html);
    }

    public function testPublicPageLoadsOnlyTheLocalViteManifestEntry(): void
    {
        $view = file_get_contents(APPPATH . 'Views/public/page.php');

        $this->assertStringContainsString("FCPATH . 'assets/build/.vite/manifest.json'", $view);
        $this->assertStringContainsString("str_starts_with(\$frontendFile, 'assets/')", $view);
        $this->assertStringContainsString("base_url('assets/build/' . \$frontendFile)", $view);
        $this->assertStringContainsString('type="module"', $view);
    }

    public function testChartRendererIdentifiesSelectedTypeAndKeepsAccessibleTableFallback(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'chart',
            'config_json' => json_encode([
                'chart_type' => 'line',
                'labels' => ['Jan'],
                'series' => [['name' => 'Pengunjung', 'data' => [10]]],
            ]),
        ]);

        $this->assertStringContainsString('data-chart-type="line"', $html);
        $this->assertStringContainsString('Visualisasi Line tersedia ketika asset grafik lokal dimuat.', $html);
        $this->assertStringContainsString('<table>', $html);
        $this->assertStringContainsString('<td>10</td>', $html);
    }

    public function testVideoGalleryRendererRechecksProviderHostsForLegacyConfig(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'video_gallery',
            'config_json' => json_encode([
                'items' => [
                    ['title' => 'YouTube palsu', 'provider' => 'youtube', 'video_url' => 'https://attacker.example/video'],
                    ['title' => 'Drive palsu', 'provider' => 'google_drive', 'video_url' => 'https://attacker.example/file'],
                    ['title' => 'Provider tidak dikenal', 'provider' => 'other', 'video_url' => 'https://attacker.example/other'],
                    ['title' => 'YouTube valid', 'provider' => 'youtube', 'video_url' => 'https://youtu.be/valid123'],
                    ['title' => 'Tautan eksternal', 'provider' => 'external', 'video_url' => 'https://media.example.test/video.mp4'],
                ],
            ]),
        ]);

        $this->assertStringNotContainsString('attacker.example', $html);
        $this->assertStringContainsString('href="https://youtu.be/valid123"', $html);
        $this->assertStringContainsString('href="https://media.example.test/video.mp4"', $html);
        $this->assertStringContainsString('YouTube valid', $html);
    }

    public function testDocumentLibraryLinksHaveDistinctAccessibleLabels(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'document_library',
            'config_json' => json_encode([
                'items' => [
                    ['title' => 'Panduan Layanan', 'url' => 'https://example.test/panduan.pdf'],
                    ['title' => 'Laporan Tahunan', 'url' => 'https://example.test/laporan.pdf'],
                    ['url' => 'https://example.test/umum.pdf'],
                ],
            ]),
        ]);

        $this->assertStringContainsString('aria-label="Buka dokumen: Panduan Layanan"', $html);
        $this->assertStringContainsString('aria-label="Buka dokumen: Laporan Tahunan"', $html);
        $this->assertStringContainsString('aria-label="Buka dokumen"', $html);
        $this->assertSame(3, substr_count($html, '>Buka dokumen</a>'));
    }

    public function testPublicRendererIgnoresMalformedLegacyScalarFieldsAcrossObjectTypes(): void
    {
        $cases = [
            'statistic' => ['items' => [[
                'label' => ['bad'], 'value' => ['bad'], 'unit' => ['bad'], 'source' => ['bad'],
            ], ['label' => 'Valid', 'value' => 12, 'unit' => 'orang']]],
            'faq' => ['items' => [['question' => ['bad'], 'answer' => ['bad']], ['question' => 'Valid', 'answer' => 'Jawaban']]],
            'calendar' => ['items' => [['date' => ['bad'], 'end' => ['bad'], 'title' => ['bad'], 'description' => ['bad']], ['date' => '2026-12-26', 'title' => 'Agenda valid']]],
            'google_drive_album' => ['folder_url' => ['bad'], 'items' => [['image_url' => ['bad'], 'viewer_url' => ['bad'], 'caption' => ['bad']]]],
            'internal_embed' => ['url' => ['bad']],
            'html_embed' => ['html' => ['bad']],
            'announcement' => ['items' => [['title' => ['bad'], 'description' => ['bad'], 'date' => ['bad'], 'url' => ['bad']]]],
        ];

        foreach ($cases as $type => $config) {
            $html = $this->renderer->render([
                'type_code' => $type,
                'config_json' => json_encode($config),
            ]);
            $this->assertStringNotContainsString('Array', $html, $type);
        }

        $this->assertStringContainsString('Valid', $this->renderer->render([
            'type_code' => 'statistic',
            'config_json' => json_encode($cases['statistic']),
        ]));
    }

    public function testDocumentLibraryRendererIgnoresMalformedLegacyArrayFields(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'document_library',
            'config_json' => json_encode([
                'items' => [
                    [
                        'title' => ['unexpected'],
                        'description' => ['unexpected'],
                        'url' => ['unexpected'],
                        'image_url' => ['unexpected'],
                    ],
                    [
                        'title' => 'Panduan',
                        'description' => 'Dokumen resmi',
                        'url' => 'https://example.test/panduan.pdf',
                    ],
                ],
            ]),
        ]);

        $this->assertStringContainsString('Panduan', $html);
        $this->assertStringContainsString('Dokumen resmi', $html);
        $this->assertStringContainsString('href="https://example.test/panduan.pdf"', $html);
        $this->assertStringNotContainsString('Array', $html);
    }

    public function testGoogleDriveAlbumRendererRejectsNonDriveLegacyFolderAndViewerUrls(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'google_drive_album',
            'config_json' => json_encode([
                'folder_url' => 'https://attacker.example/folder',
                'items' => [[
                    'image_url' => 'https://cdn.example.test/photo.jpg',
                    'viewer_url' => 'https://attacker.example/redirect',
                    'caption' => 'Foto',
                ]],
            ]),
        ]);

        $this->assertStringNotContainsString('attacker.example', $html);
        $this->assertStringContainsString('href="https://cdn.example.test/photo.jpg"', $html);
        $this->assertStringContainsString('src="https://cdn.example.test/photo.jpg"', $html);
    }

    public function testCardCollectionOmitsUnsafeImageAndDestinationUrls(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'card_collection',
            'config_json' => json_encode([
                'items' => [[
                    'title' => 'Kartu aman',
                    'description' => 'Deskripsi tetap terlihat',
                    'image_url' => 'javascript:alert(1)',
                    'url' => 'javascript:alert(2)',
                ]],
            ]),
        ]);

        $this->assertStringContainsString('Kartu aman', $html);
        $this->assertStringContainsString('Deskripsi tetap terlihat', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringNotContainsString('<img', $html);
        $this->assertStringNotContainsString('<a ', $html);
    }

    public function testCardCollectionImageLinksToItsSafeCardDestination(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'card_collection',
            'config_json' => json_encode([
                'items' => [[
                    'title' => 'Layanan',
                    'description' => 'Informasi layanan',
                    'image_url' => 'https://cdn.example.test/layanan.jpg',
                    'url' => '/layanan',
                ]],
            ]),
        ]);

        $this->assertSame(2, substr_count($html, 'aria-label="Buka kartu: Layanan"'));
        $this->assertStringContainsString('src="https://cdn.example.test/layanan.jpg"', $html);
        $this->assertStringContainsString('alt="Layanan"', $html);
        $this->assertStringContainsString('href="/layanan"', $html);
    }

    public function testGoogleDriveAlbumImageOpensConfiguredViewerInNewTab(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'google_drive_album',
            'config_json' => json_encode([
                'items' => [[
                    'image_url' => 'https://cdn.example.test/foto.jpg',
                    'viewer_url' => 'https://drive.google.com/file/d/abc123/view',
                    'caption' => 'Kegiatan',
                ]],
            ]),
        ]);

        $this->assertStringContainsString('href="https://drive.google.com/file/d/abc123/view"', $html);
        $this->assertStringContainsString('target="_blank"', $html);
        $this->assertStringContainsString('rel="noopener noreferrer"', $html);
        $this->assertStringContainsString('src="https://cdn.example.test/foto.jpg"', $html);
    }

    public function testTestimonialRendersOptionalSafePhotoWithAttributionAltText(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'testimonial',
            'config_json' => json_encode([
                'items' => [[
                    'title' => 'Warga',
                    'description' => 'Pelayanan baik',
                    'image_url' => 'https://cdn.example.test/warga.jpg',
                    'visibility' => 'visible',
                ], [
                    'title' => 'Unsafe photo',
                    'description' => 'Teks tetap aman',
                    'image_url' => 'javascript:alert(1)',
                    'visibility' => 'visible',
                ]],
            ]),
        ]);

        $this->assertStringContainsString('<img loading="lazy" src="https://cdn.example.test/warga.jpg" alt="Warga">', $html);
        $this->assertStringNotContainsString('javascript:alert(1)', $html);
        $this->assertStringContainsString('Teks tetap aman', $html);
    }

    public function testTestimonialRendererSuppressesHiddenItemsAndKeepsLegacyVisible(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'testimonial',
            'config_json' => json_encode([
                'items' => [
                    ['title' => 'Legacy', 'description' => 'Testimoni lama'],
                    ['title' => 'Private', 'description' => 'Jangan tampil', 'visibility' => 'hidden'],
                ],
            ]),
        ]);

        $this->assertStringContainsString('Testimoni lama', $html);
        $this->assertStringNotContainsString('Jangan tampil', $html);
    }

    public function testCollectionRenderersRejectUnsafeLegacyLinkSchemes(): void
    {
        $cases = [
            'document_library' => ['items' => [['title' => 'Dokumen', 'url' => 'javascript:alert(1)']]],
            'announcement' => ['items' => [['title' => 'Pengumuman', 'url' => 'data:text/html,alert(1)']]],
            'card_collection' => ['items' => [['title' => 'Kartu', 'url' => 'javascript:alert(1)']]],
            'internal_embed' => ['title' => 'Konten', 'url' => '//attacker.example/path'],
        ];

        foreach ($cases as $type => $config) {
            $html = $this->renderer->render([
                'type_code' => $type,
                'config_json' => json_encode($config),
            ]);
            $this->assertStringNotContainsString('javascript:', $html, $type);
            $this->assertStringNotContainsString('data:text/html', $html, $type);
            $this->assertStringNotContainsString('//attacker.example', $html, $type);
            $this->assertStringNotContainsString('<a ', $html, $type);
        }
    }

    public function testCardCollectionLinksHaveDescriptiveAccessibleLabels(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'card_collection',
            'config_json' => json_encode([
                'items' => [
                    ['title' => 'Profil Sekolah', 'image_url' => 'https://example.test/profil.jpg', 'url' => 'https://example.test/profil'],
                    ['url' => 'https://example.test/umum'],
                ],
            ]),
        ]);

        $this->assertSame(2, substr_count($html, 'aria-label="Buka kartu: Profil Sekolah"'));
        $this->assertStringContainsString('aria-label="Buka kartu"', $html);
        $this->assertSame(3, substr_count($html, 'aria-label='));
    }

    public function testInternalEmbedLinkHasDescriptiveAccessibleLabel(): void
    {
        $named = $this->renderer->render([
            'type_code' => 'internal_embed',
            'config_json' => json_encode([
                'title' => 'Portal Layanan',
                'url' => '/layanan',
            ]),
        ]);
        $fallback = $this->renderer->render([
            'type_code' => 'internal_embed',
            'config_json' => json_encode(['url' => '/layanan']),
        ]);

        $this->assertStringContainsString('aria-label="Buka konten terkait: Portal Layanan"', $named);
        $this->assertStringContainsString('aria-label="Buka konten terkait"', $fallback);
        $this->assertStringContainsString('href="/layanan"', $named);
    }

    public function testAnnouncementLinksHaveDescriptiveAccessibleLabels(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'announcement',
            'config_json' => json_encode([
                'items' => [
                    ['title' => 'Perubahan Jadwal', 'date' => '2026-12-26', 'url' => 'https://example.test/jadwal'],
                    ['date' => '2026-12-27', 'url' => 'https://example.test/pengumuman'],
                    ['url' => 'https://example.test/info'],
                ],
            ]),
        ]);

        $this->assertStringContainsString('aria-label="Baca selengkapnya: Perubahan Jadwal"', $html);
        $this->assertStringContainsString('aria-label="Baca pengumuman tanggal 2026-12-27"', $html);
        $this->assertStringContainsString('aria-label="Baca pengumuman"', $html);
        $this->assertSame(3, substr_count($html, 'Baca selengkapnya</a>'));
    }

    public function testPublicPageProvidesKeyboardAccessibleTestimonialScrollerStyles(): void
    {
        $view = file_get_contents(APPPATH . 'Views/public/page.php');

        $this->assertStringContainsString('.object-testimonial-track{display:flex;gap:16px;overflow-x:auto', $view);
        $this->assertStringContainsString('scroll-snap-type:x mandatory', $view);
        $this->assertStringContainsString('.object-testimonial-track:focus-visible{outline:2px solid #176b4a}', $view);
        $this->assertStringContainsString('@media(prefers-reduced-motion:reduce)', $view);
    }

    public function testPublicPageProvidesResponsiveCardCollectionGridStyles(): void
    {
        $view = file_get_contents(APPPATH . 'Views/public/page.php');

        $this->assertStringContainsString('.object-card-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,240px),1fr))', $view);
        $this->assertStringContainsString('.object-card-grid>.object-item img{width:100%;aspect-ratio:16/9;object-fit:cover}', $view);
    }

    public function testGoogleDriveAlbumUsesResponsivePhotoGridAndKeepsCaptions(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'google_drive_album',
            'config_json' => json_encode([
                'items' => [[
                    'image_url' => 'https://cdn.example.test/foto.jpg',
                    'caption' => 'Dokumentasi kegiatan',
                    'viewer_url' => 'https://drive.google.com/file/d/abc123/view',
                ]],
            ]),
        ]);

        $this->assertStringContainsString('<div class="object-photo-grid">', $html);
        $this->assertStringContainsString('<figcaption>Dokumentasi kegiatan</figcaption>', $html);
        $this->assertStringContainsString('href="https://drive.google.com/file/d/abc123/view"', $html);
        $this->assertStringContainsString('src="https://cdn.example.test/foto.jpg"', $html);
    }

    public function testPublicPageStylesGoogleDriveAlbumFiguresResponsively(): void
    {
        $view = file_get_contents(APPPATH . 'Views/public/page.php');

        $this->assertStringContainsString('.public-object figure{margin:12px 0}', $view);
        $this->assertStringContainsString('.public-object figure img{display:block;max-width:100%;height:auto', $view);
    }

    public function testPublicPageStylesVideoEmbedsAndThumbnailsResponsively(): void
    {
        $view = file_get_contents(APPPATH . 'Views/public/page.php');

        $this->assertStringContainsString('.object-video-embed{position:relative;aspect-ratio:16/9;max-width:100%', $view);
        $this->assertStringContainsString('.object-video-embed iframe{display:block;width:100%;height:100%;border:0}', $view);
        $this->assertStringContainsString('.object-item img{display:block;max-width:100%;height:auto', $view);
    }

    public function testVideoGalleryRendersOptionalSafeThumbnail(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'video_gallery',
            'config_json' => json_encode([
                'items' => [[
                    'title' => 'Video profil',
                    'provider' => 'youtube',
                    'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
                    'image_url' => 'https://cdn.example.test/video-thumbnail.jpg',
                ], [
                    'title' => 'Thumbnail tidak aman',
                    'provider' => 'external',
                    'video_url' => 'https://media.example.test/video.mp4',
                    'image_url' => 'javascript:alert(1)',
                ]],
            ]),
        ]);

        $this->assertStringContainsString('<img loading="lazy" src="https://cdn.example.test/video-thumbnail.jpg" alt="Video profil">', $html);
        $this->assertStringNotContainsString('javascript:alert(1)', $html);
    }

    public function testVideoGalleryEmbedsAllowlistedYoutubeAndGoogleDriveVideos(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'video_gallery',
            'config_json' => json_encode([
                'items' => [
                    ['title' => 'Video YouTube', 'provider' => 'youtube', 'video_url' => 'https://youtu.be/dQw4w9WgXcQ'],
                    ['title' => 'Video Drive', 'provider' => 'google_drive', 'video_url' => 'https://drive.google.com/file/d/1AbCdEfGhIjKlMnOpQrStUvWxYz/view'],
                    ['title' => 'Tautan eksternal', 'provider' => 'external', 'video_url' => 'https://media.example.test/video.mp4'],
                ],
            ]),
        ]);

        $this->assertStringContainsString('src="https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ"', $html);
        $this->assertStringContainsString('src="https://drive.google.com/file/d/1AbCdEfGhIjKlMnOpQrStUvWxYz/preview"', $html);
        $this->assertStringContainsString('title="Pemutar video: Video YouTube"', $html);
        $this->assertStringContainsString('referrerpolicy="strict-origin-when-cross-origin"', $html);
        $this->assertStringContainsString('href="https://media.example.test/video.mp4"', $html);
        $this->assertSame(2, substr_count($html, '<iframe '));
    }

    public function testVideoGalleryIframesGrantOnlyPlaybackCapabilities(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'video_gallery',
            'config_json' => json_encode([
                'items' => [
                    ['title' => 'Video YouTube', 'provider' => 'youtube', 'video_url' => 'https://youtu.be/dQw4w9WgXcQ'],
                    ['title' => 'Video Drive', 'provider' => 'google_drive', 'video_url' => 'https://drive.google.com/file/d/1AbCdEfGhIjKlMnOpQrStUvWxYz/view'],
                ],
            ]),
        ]);

        $this->assertSame(2, substr_count($html, 'loading="lazy" referrerpolicy="strict-origin-when-cross-origin"'));
        $this->assertSame(2, substr_count($html, 'allow="encrypted-media; picture-in-picture"'));
        $this->assertStringNotContainsString('allow="autoplay', $html);
        $this->assertStringNotContainsString('allow="camera', $html);
        $this->assertStringNotContainsString('allow="microphone', $html);
        $this->assertStringNotContainsString('allow="geolocation', $html);
        $this->assertStringNotContainsString('allow="clipboard-read', $html);
    }

    public function testVideoGalleryDoesNotCreatePlayerForMalformedOrUnrecognizedVideoUrls(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'video_gallery',
            'config_json' => json_encode([
                'items' => [
                    ['title' => 'ID YouTube malformed', 'provider' => 'youtube', 'video_url' => 'https://youtu.be/short'],
                    ['title' => 'URL Drive tanpa file ID', 'provider' => 'google_drive', 'video_url' => 'https://drive.google.com/drive/my-drive'],
                    ['title' => 'Host palsu', 'provider' => 'youtube', 'video_url' => 'https://attacker.example/dQw4w9WgXcQ'],
                ],
            ]),
        ]);

        $this->assertStringNotContainsString('<iframe ', $html);
        $this->assertStringNotContainsString('youtube-nocookie.com/embed', $html);
        $this->assertStringNotContainsString('/preview"', $html);
    }

    public function testVideoGalleryLinksHaveDescriptiveAccessibleLabels(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'video_gallery',
            'config_json' => json_encode([
                'items' => [
                    ['title' => 'Profil Organisasi', 'provider' => 'youtube', 'video_url' => 'https://youtu.be/profile123'],
                    ['title' => 'Dokumentasi Kegiatan', 'provider' => 'google_drive', 'video_url' => 'https://drive.google.com/file/d/abc123/view'],
                    ['provider' => 'external', 'video_url' => 'https://media.example.test/video.mp4'],
                ],
            ]),
        ]);

        $this->assertStringContainsString('aria-label="Buka video YouTube: Profil Organisasi"', $html);
        $this->assertStringContainsString('aria-label="Buka video di Google Drive: Dokumentasi Kegiatan"', $html);
        $this->assertStringContainsString('aria-label="Buka video"', $html);
        $this->assertSame(3, substr_count($html, 'aria-label='));
    }

    public function testVideoGalleryRendererUsesProviderSpecificLinkLabel(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'video_gallery',
            'config_json' => json_encode([
                'items' => [[
                    'title' => 'Profil',
                    'provider' => 'youtube',
                    'video_url' => 'https://youtu.be/abc123',
                ]],
            ]),
        ]);

        $this->assertStringContainsString('Buka video YouTube', $html);
        $this->assertStringContainsString('href="https://youtu.be/abc123"', $html);
        $this->assertStringContainsString('rel="noopener noreferrer"', $html);
    }

    public function testPublicRendererShowsHonestEmptyStatesForEmptyObjectTypes(): void
    {
        $messages = [
            'cta_button' => 'Tombol belum dikonfigurasi.',
            'datatable' => 'Belum ada data tabel untuk ditampilkan.',
            'chart' => 'Belum ada data grafik untuk ditampilkan.',
            'statistic' => 'Belum ada data statistik.',
            'calendar' => 'Belum ada agenda.',
            'google_drive_album' => 'Belum ada foto dalam album.',
            'internal_embed' => 'Konten terkait belum tersedia.',
            'html_embed' => 'Belum ada konten untuk ditampilkan.',
            'document_library' => 'Belum ada dokumen.',
            'video_gallery' => 'Belum ada video.',
            'announcement' => 'Belum ada pengumuman.',
            'testimonial' => 'Belum ada testimoni.',
            'card_collection' => 'Belum ada kartu konten.',
        ];

        foreach ($messages as $type => $message) {
            $html = $this->renderer->render([
                'type_code' => $type,
                'config_json' => json_encode(new \stdClass()),
            ]);
            $this->assertStringContainsString('class="object-empty"', $html, $type);
            $this->assertStringContainsString($message, $html, $type);
        }
    }

    public function testFaqRendererShowsHonestEmptyStateWhenNoQuestionsExist(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'faq',
            'config_json' => json_encode(['title' => 'Pertanyaan umum', 'items' => []]),
        ]);

        $this->assertStringContainsString('Belum ada pertanyaan.', $html);
        $this->assertStringNotContainsString('<details>', $html);
    }

    public function testStatisticRendersUnitAndMetricSource(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'statistic',
            'config_json' => json_encode([
                'items' => [[
                    'value' => 120,
                    'unit' => 'orang',
                    'label' => 'Siswa',
                    'source' => 'Rekapitulasi data siswa',
                ]],
            ]),
        ]);

        $this->assertStringContainsString('data-countup-value="120" data-countup-decimals="0">120</span> orang', $html);
        $this->assertStringContainsString('Rekapitulasi data siswa', $html);
    }

    public function testStatisticKeepsPreformattedValuesOutOfNumericAnimation(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'statistic',
            'config_json' => json_encode([
                'items' => [[
                    'value' => '1.200,50',
                    'label' => 'Nilai format lokal',
                ]],
            ]),
        ]);

        $this->assertStringContainsString('>1.200,50</strong>', $html);
        $this->assertStringNotContainsString('data-countup-value', $html);
    }

    public function testCalendarRendersConfiguredDateFormatAndEndTime(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'calendar',
            'config_json' => json_encode([
                'timezone' => 'Asia/Jakarta',
                'date_format' => 'd-m-Y',
                'items' => [[
                    'date' => '2026-12-25T09:00:00+07:00',
                    'end' => '2026-12-25T10:00:00+07:00',
                    'title' => 'Rapat',
                ]],
            ]),
        ]);

        $this->assertStringContainsString('25-12-2026', $html);
        $this->assertStringContainsString('<time class="object-event-end" datetime="2026-12-25T10:00:00+07:00">25-12-2026</time>', $html);
    }

    public function testAnnouncementRendersDateAndRelatedLinkSafely(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'announcement',
            'config_json' => json_encode(['items' => [[
                'title' => 'Pemberitahuan',
                'date' => '2026-12-25',
                'description' => 'Informasi resmi',
                'url' => '/informasi',
            ]]]),
        ]);

        $this->assertStringContainsString('<time datetime="2026-12-25">2026-12-25</time>', $html);
        $this->assertStringContainsString('<h3>Pemberitahuan</h3>', $html);
        $this->assertStringContainsString('href="/informasi"', $html);
        $this->assertStringContainsString('rel="noopener noreferrer"', $html);
    }

    public function testSafeUrlRejectsCredentialsUnsafeSchemesAndMalformedHosts(): void
    {
        $cases = [
            'https://user:pass@example.test/file',
            'javascript:alert(1)',
            '//evil.example/path',
            'https://bad host.example/file',
            'https://example.test\\\\@evil.example/path',
        ];

        foreach ($cases as $url) {
            $html = $this->renderer->render([
                'type_code' => 'cta_button',
                'config_json' => json_encode(['label' => 'Buka', 'url' => $url]),
            ]);
            $this->assertStringNotContainsString('class="object-cta"', $html, $url);
        }

        $local = $this->renderer->render([
            'type_code' => 'cta_button',
            'config_json' => json_encode(['label' => 'Layanan', 'url' => '/layanan']),
        ]);
        $this->assertStringContainsString('href="/layanan"', $local);
    }

    public function testRendererAddsSafeLinkRelationshipToActionLinks(): void
    {
        $html = $this->renderer->render([
            'type_code' => 'cta_button',
            'config_json' => json_encode(['label' => 'Buka', 'url' => 'https://example.test']),
        ]);

        $this->assertStringContainsString('rel="noopener noreferrer"', $html);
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
