<?php

use App\Libraries\Objects\ObjectConfigValidator;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ObjectConfigValidatorTest extends CIUnitTestCase
{
    private ObjectConfigValidator $validator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->validator = new ObjectConfigValidator();
    }

    public function testAllFourteenRegisteredTypesAcceptAnEmptyDraftConfiguration(): void
    {
        foreach (ObjectConfigValidator::TYPES as $type) {
            $result = $this->validator->validate($type, []);
            $this->assertTrue($result['valid'], $type . ': ' . json_encode($result['errors']));
            $this->assertSame([], $result['errors'], $type);
        }
    }

    public function testUnknownTypeIsRejected(): void
    {
        $result = $this->validator->validate('unknown_type', []);
        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('type', $result['errors']);
    }

    public function testActivationRequiresCompleteConfigurationForSingleStepTypes(): void
    {
        foreach (['cta_button', 'internal_embed', 'html_embed'] as $type) {
            $result = $this->validator->validate($type, [], true);
            $this->assertFalse($result['valid'], $type);
        }

        $this->assertTrue($this->validator->validate('cta_button', [
            'label' => 'Buka layanan',
            'url' => '/layanan',
        ], true)['valid']);

        $this->assertTrue($this->validator->validate('internal_embed', [
            'url' => '/layanan',
        ], true)['valid']);

        $this->assertTrue($this->validator->validate('html_embed', [
            'html' => '<p>Informasi</p>',
        ], true)['valid']);
    }

    public function testRejectsUnsafeSchemesAndExternalProtocolRelativeUrls(): void
    {
        $unsafe = [
            'cta_button' => ['label' => 'Klik', 'url' => 'javascript:alert(1)'],
            'internal_embed' => ['url' => '//evil.example/path'],
            'google_drive_album' => ['folder_url' => 'https://evil.example/folder'],
        ];

        foreach ($unsafe as $type => $config) {
            $result = $this->validator->validate($type, $config);
            $this->assertFalse($result['valid'], $type);
        }

        $this->assertTrue($this->validator->validate('cta_button', [
            'label' => 'Buka',
            'url' => 'https://example.test/layanan',
        ])['valid']);
    }

    public function testDatatableLegacyColumnNamesAndPositionalRowsAreNormalizedWithoutLosingValues(): void
    {
        $result = $this->validator->validate('datatable', [
            'columns' => [
                ['name' => 'Nama Siswa'],
                ['name' => 'Jumlah'],
            ],
            'rows' => [
                ['Nara', 32],
            ],
        ]);

        $this->assertTrue($result['valid'], json_encode($result['errors']));
        $this->assertSame('nama_siswa', $result['config']['columns'][0]['key']);
        $this->assertSame('Nama Siswa', $result['config']['columns'][0]['label']);
        $this->assertSame(['nama_siswa' => 'Nara', 'jumlah' => 32], $result['config']['rows'][0]);
    }

    public function testDatatableRejectsDuplicateOrMalformedColumnKeysAndUnknownRowKeys(): void
    {
        $result = $this->validator->validate('datatable', [
            'columns' => [
                ['key' => 'name', 'label' => 'Nama'],
                ['key' => 'name', 'label' => 'Nama lain'],
            ],
            'rows' => [
                ['name' => 'A', 'unexpected' => 'B'],
            ],
        ]);

        $this->assertFalse($result['valid']);
        $this->assertNotEmpty($result['errors']);
    }

    public function testDatatableNormalizationRejectsMalformedLegacyColumnScalarsWithoutStringConversionWarnings(): void
    {
        $result = $this->validator->validate('datatable', [
            'columns' => [[
                'key' => ['nama'],
                'label' => ['Nama'],
                'type' => ['integer'],
            ]],
            'rows' => [],
        ]);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('columns.0.label', $result['errors']);
        $this->assertArrayHasKey('columns.0.type', $result['errors']);
        $this->assertMatchesRegularExpression('/^column_1$/', $result['config']['columns'][0]['key']);
    }

    public function testDatatableNormalizesMissingOrMalformedKeysAndRemapsExistingRowValues(): void
    {
        $result = $this->validator->validate('datatable', [
            'columns' => [
                ['label' => 'Nama Dokumen'],
                ['key' => 'Link Dokumen', 'label' => 'Link Dokumen'],
            ],
            'rows' => [
                ['Nama Dokumen' => 'SK Personil', 'Link Dokumen' => 'https://example.test/sk.pdf'],
            ],
        ]);

        $this->assertTrue($result['valid'], json_encode($result['errors']));
        $this->assertSame('nama_dokumen', $result['config']['columns'][0]['key']);
        $this->assertSame('link_dokumen', $result['config']['columns'][1]['key']);
        $this->assertSame([
            'nama_dokumen' => 'SK Personil',
            'link_dokumen' => 'https://example.test/sk.pdf',
        ], $result['config']['rows'][0]);
    }

    public function testDatatableNormalizationMakesDuplicateLegacyKeysUniqueWithoutDroppingValues(): void
    {
        $result = $this->validator->validate('datatable', [
            'columns' => [
                ['key' => 'NAMA', 'label' => 'Nama'],
                ['key' => 'Nama ', 'label' => 'Nama Kedua'],
            ],
            'rows' => [
                ['NAMA' => 'Nilai pertama', 'Nama ' => 'Nilai kedua'],
            ],
        ]);

        $this->assertTrue($result['valid'], json_encode($result['errors']));
        $this->assertSame('nama', $result['config']['columns'][0]['key']);
        $this->assertSame('nama_kedua', $result['config']['columns'][1]['key']);
        $this->assertSame(['nama' => 'Nilai pertama', 'nama_kedua' => 'Nilai kedua'], $result['config']['rows'][0]);
    }

    public function testDatatableValidatesAllElevenColumnTypes(): void
    {
        $config = [
            'columns' => [
                ['key' => 'short_text', 'label' => 'Text', 'type' => 'text'],
                ['key' => 'long_text', 'label' => 'Long Text', 'type' => 'long_text'],
                ['key' => 'whole', 'label' => 'Integer', 'type' => 'integer'],
                ['key' => 'decimal_value', 'label' => 'Decimal', 'type' => 'decimal'],
                ['key' => 'currency_value', 'label' => 'Currency', 'type' => 'currency'],
                ['key' => 'date_value', 'label' => 'Date', 'type' => 'date'],
                ['key' => 'datetime_value', 'label' => 'DateTime', 'type' => 'datetime'],
                ['key' => 'enabled', 'label' => 'Boolean', 'type' => 'boolean'],
                ['key' => 'email_value', 'label' => 'Email', 'type' => 'email'],
                ['key' => 'url_value', 'label' => 'URL', 'type' => 'url'],
                ['key' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Aktif', 'Nonaktif']],
            ],
            'rows' => [[
                'short_text' => 'Contoh',
                'long_text' => str_repeat('A', 1500),
                'whole' => '-12',
                'decimal_value' => '12.50',
                'currency_value' => '150000.00',
                'date_value' => '2026-12-26',
                'datetime_value' => '2026-12-26T10:30',
                'enabled' => 'true',
                'email_value' => 'admin@example.test',
                'url_value' => 'https://example.test/file',
                'status' => 'Aktif',
            ]],
        ];

        $result = $this->validator->validate('datatable', $config, true);
        $this->assertTrue($result['valid'], json_encode($result['errors']));
        $this->assertSame('text', $result['config']['columns'][0]['type']);
        $this->assertSame('long_text', $result['config']['columns'][1]['type']);
    }

    public function testDatatableRejectsInvalidTypedValuesAndSelectOptions(): void
    {
        $result = $this->validator->validate('datatable', [
            'columns' => [
                ['key' => 'whole', 'label' => 'Integer', 'type' => 'integer'],
                ['key' => 'day', 'label' => 'Date', 'type' => 'date'],
                ['key' => 'mail', 'label' => 'Email', 'type' => 'email'],
                ['key' => 'link', 'label' => 'URL', 'type' => 'url'],
                ['key' => 'choice', 'label' => 'Choice', 'type' => 'select', 'options' => ['A', 'B']],
                ['key' => 'flag', 'label' => 'Flag', 'type' => 'boolean'],
            ],
            'rows' => [[
                'whole' => '1.5',
                'day' => '2026-02-30',
                'mail' => 'not-an-email',
                'link' => 'javascript:alert(1)',
                'choice' => 'C',
                'flag' => 'perhaps',
            ]],
        ]);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('rows.0.whole', $result['errors']);
        $this->assertArrayHasKey('rows.0.day', $result['errors']);
        $this->assertArrayHasKey('rows.0.mail', $result['errors']);
        $this->assertArrayHasKey('rows.0.link', $result['errors']);
        $this->assertArrayHasKey('rows.0.choice', $result['errors']);
        $this->assertArrayHasKey('rows.0.flag', $result['errors']);
    }

    public function testDatatableActivationRequiresSelectOptionsButDraftCanRemainPartial(): void
    {
        $draft = $this->validator->validate('datatable', [
            'columns' => [['key' => 'status', 'label' => 'Status', 'type' => 'select']],
        ]);
        $this->assertTrue($draft['valid'], json_encode($draft['errors']));

        $activation = $this->validator->validate('datatable', [
            'columns' => [['key' => 'status', 'label' => 'Status', 'type' => 'select']],
        ], true);
        $this->assertFalse($activation['valid']);
        $this->assertArrayHasKey('columns.0.options', $activation['errors']);
    }

    public function testChartRequiresNumericSeriesMatchingCategoryCount(): void
    {
        $result = $this->validator->validate('chart', [
            'labels' => ['Januari', 'Februari'],
            'series' => [
                ['name' => 'Pengunjung', 'data' => [10, 'bukan angka']],
            ],
        ]);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('series.0.data.1', $result['errors']);
    }

    public function testChartRejectsNonFiniteNumericValues(): void
    {
        foreach ([INF, -INF, NAN, '1e9999'] as $value) {
            $result = $this->validator->validate('chart', [
                'labels' => ['A'],
                'series' => [['name' => 'Seri', 'data' => [$value]]],
            ]);
            $this->assertFalse($result['valid']);
            $this->assertArrayHasKey('series.0.data.0', $result['errors']);
        }
    }

    public function testChartAndAnnouncementRejectMalformedLegacyScalarFields(): void
    {
        $chart = $this->validator->validate('chart', [
            'chart_type' => ['pie'],
            'labels' => ['Kategori A'],
            'series' => [[
                'name' => ['Jumlah'],
                'data' => [10],
            ]],
        ]);
        $this->assertFalse($chart['valid']);
        $this->assertArrayHasKey('chart_type', $chart['errors']);
        $this->assertArrayHasKey('series.0.name', $chart['errors']);

        $announcement = $this->validator->validate('announcement', [
            'items' => [[
                'title' => 'Info',
                'description' => 'Pengumuman',
                'date' => ['2026-12-26'],
            ]],
        ]);
        $this->assertFalse($announcement['valid']);
        $this->assertArrayHasKey('items.0.date', $announcement['errors']);
    }

    public function testChartAcceptsOnlyApprovedVisualizationTypesAndDefaultsLegacyToBar(): void
    {
        foreach (['bar', 'line', 'pie', 'doughnut'] as $type) {
            $result = $this->validator->validate('chart', [
                'chart_type' => $type,
                'labels' => ['A'],
                'series' => [['name' => 'Seri', 'data' => [1]]],
            ]);
            $this->assertTrue($result['valid'], $type . ': ' . json_encode($result['errors']));
            $this->assertSame($type, $result['config']['chart_type']);
        }

        $legacy = $this->validator->validate('chart', [
            'labels' => ['A'],
            'series' => [['name' => 'Seri', 'data' => [1]]],
        ]);
        $this->assertTrue($legacy['valid']);
        $this->assertSame('bar', $legacy['config']['chart_type']);

        $invalid = $this->validator->validate('chart', [
            'chart_type' => 'radar',
            'labels' => ['A'],
            'series' => [['name' => 'Seri', 'data' => [1]]],
        ]);
        $this->assertFalse($invalid['valid']);
        $this->assertArrayHasKey('chart_type', $invalid['errors']);
    }

    public function testStatisticValidatesNumberFormatUnitAndMetricSource(): void
    {
        $valid = $this->validator->validate('statistic', [
            'number_format' => 'decimal',
            'items' => [[
                'label' => 'Jumlah siswa',
                'value' => 120,
                'unit' => 'orang',
                'source' => 'Rekapitulasi data siswa',
            ]],
        ], true);

        $this->assertTrue($valid['valid'], json_encode($valid['errors']));
        $invalid = $this->validator->validate('statistic', [
            'number_format' => ['not', 'text'],
        ]);
        $this->assertFalse($invalid['valid']);
        $this->assertArrayHasKey('number_format', $invalid['errors']);
    }

    public function testStatisticActivationRequiresMetricSourceDefinition(): void
    {
        $result = $this->validator->validate('statistic', [
            'items' => [['label' => 'Jumlah siswa', 'value' => 120, 'unit' => 'orang']],
        ], true);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('items.0.source', $result['errors']);

        $draft = $this->validator->validate('statistic', [
            'items' => [['label' => 'Jumlah siswa', 'value' => 120, 'unit' => 'orang']],
        ]);
        $this->assertTrue($draft['valid'], json_encode($draft['errors']));
    }

    public function testCalendarValidatesTimezoneAndOptionalEndDate(): void
    {
        $valid = $this->validator->validate('calendar', [
            'timezone' => 'Asia/Jakarta',
            'date_format' => 'd-m-Y',
            'items' => [[
                'date' => '2026-12-25T09:00:00+07:00',
                'end' => '2026-12-25T10:00:00+07:00',
                'title' => 'Rapat',
            ]],
        ], true);
        $this->assertTrue($valid['valid'], json_encode($valid['errors']));

        $invalid = $this->validator->validate('calendar', ['timezone' => 'Mars/Olympus']);
        $this->assertFalse($invalid['valid']);
        $this->assertArrayHasKey('timezone', $invalid['errors']);
    }

    public function testCalendarRejectsMalformedLegacyScalarFieldsWithoutStringConversionWarnings(): void
    {
        $result = $this->validator->validate('calendar', [
            'timezone' => ['Asia/Jakarta'],
            'items' => [[
                'date' => ['2026-12-25'],
                'end' => ['2026-12-25T10:00:00+07:00'],
                'title' => ['Agenda'],
            ]],
        ]);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('timezone', $result['errors']);
        $this->assertArrayHasKey('items.0.date', $result['errors']);
        $this->assertArrayHasKey('items.0.end', $result['errors']);
        $this->assertArrayHasKey('items.0.title', $result['errors']);
    }

    public function testCalendarRejectsInvalidClockAndTimezoneOffsetValues(): void
    {
        foreach ([
            '2026-12-25T25:00:00+07:00',
            '2026-12-25T10:60:00+07:00',
            '2026-12-25T10:00:61+07:00',
            '2026-12-25T10:00:00+15:00',
            '2026-12-25T10:00:00+14:30',
        ] as $date) {
            $result = $this->validator->validate('calendar', [
                'items' => [['date' => $date, 'title' => 'Agenda']],
            ]);
            $this->assertFalse($result['valid'], $date);
            $this->assertArrayHasKey('items.0.date', $result['errors'], $date);
        }

        $valid = $this->validator->validate('calendar', [
            'items' => [['date' => '2026-12-25T10:30:45.123+07:00', 'title' => 'Agenda']],
        ]);
        $this->assertTrue($valid['valid'], json_encode($valid['errors']));
    }

    public function testCalendarRejectsEndBeforeStartAndAcceptsEqualOrLaterEnd(): void
    {
        $base = ['items' => [['date' => '2026-12-25T10:00:00+07:00', 'title' => 'Agenda']]];
        $earlier = $base;
        $earlier['items'][0]['end'] = '2026-12-25T09:59:00+07:00';
        $invalid = $this->validator->validate('calendar', $earlier);
        $this->assertFalse($invalid['valid']);
        $this->assertArrayHasKey('items.0.end', $invalid['errors']);

        $equal = $base;
        $equal['items'][0]['end'] = '2026-12-25T10:00:00+07:00';
        $this->assertTrue($this->validator->validate('calendar', $equal)['valid']);

        $later = $base;
        $later['items'][0]['end'] = '2026-12-25T11:00:00+07:00';
        $this->assertTrue($this->validator->validate('calendar', $later)['valid']);
    }

    public function testGoogleDriveAlbumValidatesOptionalViewerUrlHost(): void
    {
        $valid = $this->validator->validate('google_drive_album', [
            'items' => [[
                'image_url' => 'https://cdn.example.test/foto.jpg',
                'viewer_url' => 'https://drive.google.com/file/d/abc123/view',
                'caption' => 'Kegiatan',
            ]],
        ], true);
        $this->assertTrue($valid['valid'], json_encode($valid['errors']));

        $invalid = $this->validator->validate('google_drive_album', [
            'items' => [[
                'image_url' => 'https://cdn.example.test/foto.jpg',
                'viewer_url' => 'https://evil.example.test/view/abc123',
            ]],
        ], true);
        $this->assertFalse($invalid['valid']);
        $this->assertArrayHasKey('items.0.viewer_url', $invalid['errors']);
    }

    public function testCardCollectionValidatesOptionalSafeImageAndDestinationUrls(): void
    {
        $valid = $this->validator->validate('card_collection', [
            'items' => [[
                'title' => 'Layanan',
                'image_url' => 'https://cdn.example.test/layanan.jpg',
                'url' => '/layanan',
            ]],
        ], true);

        $this->assertTrue($valid['valid'], json_encode($valid['errors']));

        $invalidImage = $this->validator->validate('card_collection', [
            'items' => [[
                'title' => 'Layanan',
                'image_url' => 'javascript:alert(1)',
            ]],
        ]);

        $this->assertFalse($invalidImage['valid']);
        $this->assertArrayHasKey('items.0.image_url', $invalidImage['errors']);

        $invalidDestination = $this->validator->validate('card_collection', [
            'items' => [[
                'title' => 'Layanan',
                'url' => 'javascript:alert(1)',
            ]],
        ]);

        $this->assertFalse($invalidDestination['valid']);
        $this->assertArrayHasKey('items.0.url', $invalidDestination['errors']);
    }

    public function testTestimonialValidatesOptionalSafePhotoUrl(): void
    {
        $valid = $this->validator->validate('testimonial', [
            'items' => [[
                'title' => 'Atribusi opsional',
                'description' => 'Isi testimoni',
                'image_url' => 'https://cdn.example.test/testimonial.jpg',
            ]],
        ], true);

        $this->assertTrue($valid['valid'], json_encode($valid['errors']));

        $invalid = $this->validator->validate('testimonial', [
            'items' => [[
                'description' => 'Isi testimoni',
                'image_url' => 'javascript:alert(1)',
            ]],
        ]);

        $this->assertFalse($invalid['valid']);
        $this->assertArrayHasKey('items.0.image_url', $invalid['errors']);
    }

    public function testTestimonialValidatesVisibilityAndDefaultsLegacyItemsToVisible(): void
    {
        $legacy = $this->validator->validate('testimonial', [
            'items' => [['title' => 'Atribusi', 'description' => 'Isi testimoni']],
        ], true);
        $this->assertTrue($legacy['valid'], json_encode($legacy['errors']));
        $this->assertSame('visible', $legacy['config']['items'][0]['visibility']);

        $hidden = $this->validator->validate('testimonial', [
            'items' => [['title' => 'Atribusi', 'description' => 'Isi testimoni', 'visibility' => 'hidden']],
        ], true);
        $this->assertTrue($hidden['valid'], json_encode($hidden['errors']));
        $this->assertSame('hidden', $hidden['config']['items'][0]['visibility']);

        $invalid = $this->validator->validate('testimonial', [
            'items' => [['description' => 'Isi testimoni', 'visibility' => 'pending']],
        ]);
        $this->assertFalse($invalid['valid']);
        $this->assertArrayHasKey('items.0.visibility', $invalid['errors']);
    }

    public function testHtmlEmbedRejectsMalformedNonScalarContentWithoutStringConversionWarning(): void
    {
        $result = $this->validator->validate('html_embed', [
            'html' => ['<p>Konten</p>'],
        ], true);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('html', $result['errors']);
    }

    public function testInternalEmbedRejectsMalformedNonScalarUrlWithoutStringConversionWarning(): void
    {
        $result = $this->validator->validate('internal_embed', [
            'url' => ['/layanan'],
        ], true);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('url', $result['errors']);
    }

    public function testGoogleDriveAlbumRejectsMalformedLegacyFolderAndViewerUrls(): void
    {
        $result = $this->validator->validate('google_drive_album', [
            'folder_url' => ['https://drive.google.com/drive/folders/abc123'],
            'items' => [[
                'image_url' => 'https://cdn.example.test/foto.jpg',
                'viewer_url' => ['https://drive.google.com/file/d/abc123/view'],
                'caption' => 'Foto',
            ]],
        ], true);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('folder_url', $result['errors']);
        $this->assertArrayHasKey('items.0.viewer_url', $result['errors']);
    }

    public function testVideoGalleryValidatesOptionalThumbnailUrl(): void
    {
        $valid = $this->validator->validate('video_gallery', [
            'items' => [[
                'title' => 'Video profil',
                'provider' => 'youtube',
                'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
                'image_url' => 'https://cdn.example.test/video-thumbnail.jpg',
            ]],
        ], true);

        $this->assertTrue($valid['valid'], json_encode($valid['errors']));

        $invalid = $this->validator->validate('video_gallery', [
            'items' => [[
                'title' => 'Video profil',
                'provider' => 'youtube',
                'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
                'image_url' => 'javascript:alert(1)',
            ]],
        ], true);

        $this->assertFalse($invalid['valid']);
        $this->assertArrayHasKey('items.0.image_url', $invalid['errors']);
    }

    public function testVideoGalleryValidatesProviderAllowlistAndProviderHosts(): void
    {
        foreach ([
            ['youtube', 'https://youtu.be/abc123'],
            ['google_drive', 'https://drive.google.com/file/d/abc123/view'],
            ['external', 'https://video.example.test/watch/1'],
        ] as [$provider, $url]) {
            $result = $this->validator->validate('video_gallery', [
                'items' => [['title' => 'Video', 'provider' => $provider, 'video_url' => $url]],
            ], true);
            $this->assertTrue($result['valid'], $provider . ': ' . json_encode($result['errors']));
            $this->assertSame($provider, $result['config']['items'][0]['provider']);
        }

        $legacy = $this->validator->validate('video_gallery', [
            'items' => [['title' => 'Legacy video', 'video_url' => 'https://video.example.test/watch/legacy']],
        ], true);
        $this->assertTrue($legacy['valid'], json_encode($legacy['errors']));
        $this->assertSame('external', $legacy['config']['items'][0]['provider']);

        $wrongHost = $this->validator->validate('video_gallery', [
            'items' => [['title' => 'Video', 'provider' => 'youtube', 'video_url' => 'https://video.example.test/watch/1']],
        ], true);
        $this->assertFalse($wrongHost['valid']);
        $this->assertArrayHasKey('items.0.video_url', $wrongHost['errors']);

        $unknown = $this->validator->validate('video_gallery', [
            'items' => [['title' => 'Video', 'provider' => 'unknown', 'video_url' => 'https://video.example.test/watch/1']],
        ]);
        $this->assertFalse($unknown['valid']);
        $this->assertArrayHasKey('items.0.provider', $unknown['errors']);

        $malformedVideoUrl = $this->validator->validate('video_gallery', [
            'items' => [['title' => 'Video', 'provider' => 'youtube', 'video_url' => ['https://youtu.be/abc123']]],
        ]);
        $this->assertFalse($malformedVideoUrl['valid']);
        $this->assertArrayHasKey('items.0.video_url', $malformedVideoUrl['errors']);

        $malformed = $this->validator->validate('video_gallery', [
            'items' => [['title' => 'Video', 'provider' => ['youtube'], 'video_url' => 'https://youtu.be/abc123']],
        ]);
        $this->assertFalse($malformed['valid']);
        $this->assertArrayHasKey('items.0.provider', $malformed['errors']);
    }

    public function testAnnouncementAcceptsOptionalValidDateAndRejectsImpossibleDate(): void
    {
        $valid = $this->validator->validate('announcement', [
            'items' => [['title' => 'Pemberitahuan', 'description' => 'Informasi', 'date' => '2026-12-25']],
        ], true);
        $this->assertTrue($valid['valid'], json_encode($valid['errors']));

        $invalid = $this->validator->validate('announcement', [
            'items' => [['title' => 'Pemberitahuan', 'description' => 'Informasi', 'date' => '2026-02-31']],
        ]);
        $this->assertFalse($invalid['valid']);
        $this->assertArrayHasKey('items.0.date', $invalid['errors']);
    }

    public function testActivationRejectsIncompleteCollectionItems(): void
    {
        $result = $this->validator->validate('faq', [
            'items' => [
                ['question' => 'Jam layanan?'],
            ],
        ], true);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('items.0.answer', $result['errors']);
    }

    public function testCalendarRejectsImpossibleDates(): void
    {
        $result = $this->validator->validate('calendar', [
            'items' => [
                ['date' => '2026-02-31', 'title' => 'Agenda'],
            ],
        ]);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('items.0.date', $result['errors']);
    }


    public function testLegacyScalarDatatableColumnsAreConvertedToStableKeyDefinitions(): void
    {
        $result = $this->validator->validate('datatable', [
            'columns' => ['Nama Siswa', 'Jumlah'],
            'rows' => [['Nara', 32]],
        ]);

        $this->assertTrue($result['valid'], json_encode($result['errors']));
        $this->assertSame('nama_siswa', $result['config']['columns'][0]['key']);
        $this->assertSame('Nama Siswa', $result['config']['columns'][0]['label']);
        $this->assertSame(['nama_siswa' => 'Nara', 'jumlah' => 32], $result['config']['rows'][0]);
    }

    public function testActivationRequiresCompleteDatatableRows(): void
    {
        $result = $this->validator->validate('datatable', [
            'columns' => [
                ['key' => 'name', 'label' => 'Nama'],
                ['key' => 'count', 'label' => 'Jumlah'],
            ],
            'rows' => [
                ['name' => 'Kelas VII'],
            ],
        ], true);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('rows.0', $result['errors']);
    }

    public function testActivationRequiresCalendarDateAndTitle(): void
    {
        $result = $this->validator->validate('calendar', [
            'items' => [['title' => 'Rapat']],
        ], true);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('items.0.date', $result['errors']);
    }

    public function testLegacyGoogleDriveUrlIsRetainedAsFolderUrl(): void
    {
        $result = $this->validator->validate('google_drive_album', [
            'url' => 'https://drive.google.com/drive/folders/abc123',
        ]);

        $this->assertTrue($result['valid'], json_encode($result['errors']));
        $this->assertSame('https://drive.google.com/drive/folders/abc123', $result['config']['folder_url']);
    }

    public function testCollectionLimitsAreEnforced(): void
    {
        $items = array_fill(0, 501, ['question' => 'Q', 'answer' => 'A']);
        $result = $this->validator->validate('faq', ['items' => $items]);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('items', $result['errors']);
    }

    public function testRejectsMalformedHttpsHostsAcrossObjectUrlFields(): void
    {
        $cases = [
            'cta_button' => [
                'label' => 'Buka',
                'url' => 'https://bad host.example/path',
            ],
            'internal_embed' => [
                'url' => 'https://bad host.example/path',
            ],
            'document_library' => [
                'items' => [[
                    'title' => 'Dokumen',
                    'url' => 'https://bad host.example/file.pdf',
                ]],
            ],
            'video_gallery' => [
                'items' => [[
                    'title' => 'Video',
                    'video_url' => 'https://bad host.example/video',
                ]],
            ],
        ];

        foreach ($cases as $type => $config) {
            $result = $this->validator->validate($type, $config);
            $this->assertFalse($result['valid'], $type . ' must reject malformed HTTPS hosts.');
        }
    }
}
