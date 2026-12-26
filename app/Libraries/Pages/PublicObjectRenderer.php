<?php

namespace App\Libraries\Pages;

/**
 * Server-side renderer for reusable Object instances.
 *
 * The renderer deliberately consumes a small, documented configuration
 * vocabulary. Provider-backed features remain links/status text until their
 * integrations are implemented; no external content is fetched while rendering.
 */
class PublicObjectRenderer
{
    private const ITEM_TYPES = [
        'calendar', 'google_drive_album', 'document_library', 'video_gallery',
        'announcement', 'testimonial', 'card_collection',
    ];

    public function render(array $instance): string
    {
        $config = json_decode($this->scalarString($instance['config_json'] ?? ''), true);
        if (! is_array($config) || array_is_list($config) && $config !== []) {
            return '';
        }

        $type = $this->scalarString($instance['type_code'] ?? '');
        $allowed = [
            'cta_button', 'datatable', 'chart', 'statistic', 'calendar',
            'google_drive_album', 'internal_embed', 'html_embed', 'faq',
            'document_library', 'video_gallery', 'announcement', 'testimonial',
            'card_collection',
        ];
        if (! in_array($type, $allowed, true)) {
            return '';
        }

        $title = trim($this->scalarString($config['title'] ?? $instance['name'] ?? ''));
        $description = trim($this->scalarString($config['description'] ?? ''));
        $html = '<section class="public-object public-object-' . esc($type) . '">';
        if ($title !== '') $html .= '<h2>' . esc($title) . '</h2>';
        if ($description !== '') $html .= '<p>' . esc($description) . '</p>';

        $items = is_array($config['items'] ?? null) ? $config['items'] : [];
        $contentStart = strlen($html);
        switch ($type) {
            case 'cta_button':
                $url = $this->safeUrl($this->scalarString($config['url'] ?? ''));
                if ($url !== '') {
                    $html .= '<p><a class="object-cta" href="' . esc($url) . '" rel="noopener noreferrer">' .
                        esc($this->scalarString($config['label'] ?? 'Selengkapnya')) . '</a></p>';
                }
                break;

            case 'statistic':
                foreach ($items as $item) {
                    if (! is_array($item)) continue;
                    $unit = trim($this->scalarString($item['unit'] ?? ''));
                    $source = trim($this->scalarString($item['source'] ?? ''));
                    $rawValue = trim($this->scalarString($item['value'] ?? ''));
                    $valueMarkup = esc($rawValue);
                    if (
                        $rawValue !== ''
                        && preg_match('/^-?(?:0|[1-9][0-9]*)(?:\\.[0-9]+)?$/D', $rawValue) === 1
                        && is_finite((float) $rawValue)
                        && abs((float) $rawValue) <= 9007199254740991
                    ) {
                        $decimalPosition = strpos($rawValue, '.');
                        $decimalPlaces = $decimalPosition === false ? 0 : strlen($rawValue) - $decimalPosition - 1;
                        $valueMarkup = '<span class="object-stat-value" data-countup-value="' . esc($rawValue) .
                            '" data-countup-decimals="' . $decimalPlaces . '">' . esc($rawValue) . '</span>';
                    }
                    $html .= '<div class="object-stat"><strong>' . $valueMarkup .
                        ($unit !== '' ? ' ' . esc($unit) : '') .
                        '</strong><span>' . esc($this->scalarString($item['label'] ?? '')) . '</span>' .
                        ($source !== '' ? '<small>' . esc($source) . '</small>' : '') . '</div>';
                }
                break;

            case 'faq':
                $hasFaq = false;
                foreach ($items as $item) {
                    if (! is_array($item)) continue;
                    $question = trim($this->scalarString($item['question'] ?? ''));
                    $answer = trim($this->scalarString($item['answer'] ?? ''));
                    if ($question === '' && $answer === '') continue;
                    $hasFaq = true;
                    $html .= '<details><summary>' . esc($question) . '</summary><p>' . esc($answer) . '</p></details>';
                }
                if (! $hasFaq) {
                    $html .= '<p class="object-empty">Belum ada pertanyaan.</p>';
                }
                break;

            case 'datatable':
                $columns = is_array($config['columns'] ?? null)
                    ? array_values(array_filter($config['columns'], static function ($column): bool {
                        if (is_scalar($column)) return trim((string) $column) !== '';
                        if (! is_array($column)) return false;
                        $key = $column['key'] ?? $column['name'] ?? '';
                        $label = $column['label'] ?? $column['name'] ?? '';
                        return is_scalar($key) && trim((string) $key) !== ''
                            && is_scalar($label) && trim((string) $label) !== '';
                    }))
                    : [];
                $rows = is_array($config['rows'] ?? null) ? $config['rows'] : $items;
                $rows = array_values(array_filter($rows, 'is_array'));
                if ($columns !== [] && $rows === []) {
                    $html .= '<p class="object-empty">Belum ada data untuk ditampilkan.</p>';
                } elseif ($columns !== [] && $rows !== []) {
                    $html .= '<div class="object-table-wrap"><table><caption>' . esc($title !== '' ? 'Data tabel: ' . $title : 'Data tabel') . '</caption><thead><tr>';
                    foreach ($columns as $column) {
                        $label = is_array($column) ? ($column['label'] ?? $column['name'] ?? '') : $column;
                        $html .= '<th scope="col">' . esc($this->scalarString($label)) . '</th>';
                    }
                    $html .= '</tr></thead><tbody>';
                    foreach ($rows as $row) {
                        if (! is_array($row)) continue;
                        $html .= '<tr>';
                        foreach ($columns as $column) {
                            $key = is_array($column) ? $this->scalarString($column['key'] ?? $column['name'] ?? '') : $this->scalarString($column);
                            $value = $row[$key] ?? '';
                            $columnType = is_array($column) ? $this->scalarString($column['type'] ?? 'text') : 'text';
                            if ($columnType === 'boolean') {
                                if (is_bool($value)) {
                                    $displayValue = $value ? 'true' : 'false';
                                } else {
                                    $normalizedBoolean = strtolower(trim($this->scalarString($value)));
                                    $displayValue = match ($normalizedBoolean) {
                                        '1', 'true' => 'true',
                                        '0', 'false' => 'false',
                                        default => '',
                                    };
                                }
                            } else {
                                $displayValue = is_scalar($value) ? (string) $value : '';
                            }
                            $html .= '<td>' . esc($displayValue) . '</td>';
                        }
                        $html .= '</tr>';
                    }
                    $html .= '</tbody></table></div>';
                }
                break;

            case 'chart':
                // Accessible data fallback; an interactive chart library is not bundled here.
                $labels = is_array($config['labels'] ?? null)
                    ? array_filter($config['labels'], static fn ($label): bool => is_scalar($label) && trim((string) $label) !== '')
                    : [];
                $series = is_array($config['series'] ?? null)
                    ? array_values(array_filter($config['series'], static function ($entry): bool {
                        if (! is_array($entry)) return false;
                        $name = $entry['name'] ?? null;
                        return is_scalar($name) && trim((string) $name) !== ''
                            && is_array($entry['data'] ?? null)
                            && array_is_list($entry['data']);
                    }))
                    : [];
                if ($labels !== [] && $series !== []) {
                    $chartType = strtolower($this->scalarString($config['chart_type'] ?? 'bar'));
                    if (! in_array($chartType, ['bar', 'line', 'pie', 'doughnut'], true)) $chartType = 'bar';
                    $chartLabels = ['bar' => 'Bar / Column', 'line' => 'Line', 'pie' => 'Pie', 'doughnut' => 'Doughnut'];
                    $chartTitle = $title !== '' ? $title : 'Grafik data';
                    $html .= '<div class="object-chart-data" data-chart-type="' . esc($chartType) . '"><p class="object-chart-fallback">Visualisasi ' . esc($chartLabels[$chartType]) . ' tersedia ketika asset grafik lokal dimuat. Data tetap tersedia dalam tabel aksesibel.</p><div class="object-chart-visual"><canvas role="img" aria-label="' . esc('Grafik: ' . $chartTitle) . '"></canvas></div><table><caption>' . esc('Data grafik: ' . $chartTitle) . '</caption><thead><tr><th scope="col">Kategori</th>';
                    foreach ($series as $entry) {
                        if (! is_array($entry)) continue;
                        $html .= '<th scope="col">' . esc($this->scalarString($entry['name'] ?? 'Seri')) . '</th>';
                    }
                    $html .= '</tr></thead><tbody>';
                    foreach ($labels as $index => $label) {
                        $html .= '<tr><th scope="row">' . esc($this->scalarString($label)) . '</th>';
                        foreach ($series as $entry) {
                            if (! is_array($entry)) continue;
                            $values = is_array($entry['data'] ?? null) ? $entry['data'] : [];
                            $value = $values[$index] ?? '';
                            $displayValue = is_numeric($value) && is_finite((float) $value) ? (string) $value : '';
                            $html .= '<td>' . esc($displayValue) . '</td>';
                        }
                        $html .= '</tr>';
                    }
                    $html .= '</tbody></table></div>';
                }
                break;

            case 'calendar':
                $timezoneName = trim($this->scalarString($config['timezone'] ?? ''));
                $dateFormat = trim($this->scalarString($config['date_format'] ?? ''));
                try {
                    $calendarTimezone = new \DateTimeZone($timezoneName !== '' ? $timezoneName : 'UTC');
                } catch (\Throwable) {
                    $calendarTimezone = new \DateTimeZone('UTC');
                }
                foreach ($items as $item) {
                    if (! is_array($item)) continue;
                    $date = trim($this->scalarString($item['date'] ?? $item['start'] ?? ''));
                    $end = trim($this->scalarString($item['end'] ?? ''));
                    $label = trim($this->scalarString($item['title'] ?? $item['label'] ?? ''));
                    $body = trim($this->scalarString($item['description'] ?? ''));
                    if ($date === '' && $end === '' && $label === '' && $body === '') continue;
                    $displayDate = $date;
                    $displayEnd = $end;
                    if ($dateFormat !== '') {
                        if ($date !== '') {
                            try {
                                $displayDate = (new \DateTimeImmutable($date, $calendarTimezone))->setTimezone($calendarTimezone)->format($dateFormat);
                            } catch (\Throwable) {
                                $displayDate = $date;
                            }
                        }
                        if ($end !== '') {
                            try {
                                $displayEnd = (new \DateTimeImmutable($end, $calendarTimezone))->setTimezone($calendarTimezone)->format($dateFormat);
                            } catch (\Throwable) {
                                $displayEnd = $end;
                            }
                        }
                    }
                    $html .= '<article class="object-event">';
                    if ($date !== '') $html .= '<time datetime="' . esc($date) . '">' . esc($displayDate) . '</time>';
                    if ($end !== '') $html .= '<time class="object-event-end" datetime="' . esc($end) . '">' . esc($displayEnd) . '</time>';
                    if ($label !== '') $html .= '<h3>' . esc($label) . '</h3>';
                    if ($body !== '') $html .= '<p>' . esc($body) . '</p>';
                    $html .= '</article>';
                }
                break;

            case 'google_drive_album':
                $folderUrl = $this->googleDriveUrl($this->scalarString($config['folder_url'] ?? $config['url'] ?? ''));
                if ($folderUrl !== '') {
                    $html .= '<p><a href="' . esc($folderUrl) . '" rel="noopener noreferrer">Lihat album foto di Google Drive</a></p>';
                }
                $html .= '<div class="object-photo-grid">';
                foreach ($items as $item) {
                    if (! is_array($item)) continue;
                    $image = $this->safeUrl($this->scalarString($item['image_url'] ?? ''));
                    $caption = trim($this->scalarString($item['caption'] ?? $item['title'] ?? ''));
                    if ($image === '') continue;
                    $viewerUrl = $this->googleDriveUrl($this->scalarString($item['viewer_url'] ?? ''));
                    if ($viewerUrl === '') $viewerUrl = $image;
                    $html .= '<figure><a href="' . esc($viewerUrl) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc($caption !== '' ? 'Buka foto: ' . $caption : 'Buka foto di tab baru') . '"><img loading="lazy" src="' . esc($image) . '" alt="' . esc($caption) . '"></a>';
                    if ($caption !== '') $html .= '<figcaption>' . esc($caption) . '</figcaption>';
                    $html .= '</figure>';
                }
                $html .= '</div>';
                break;

            case 'internal_embed':
                $url = $this->safeUrl($this->scalarString($config['url'] ?? ''));
                if ($url !== '') {
                    $linkAriaLabel = $title !== '' ? 'Buka konten terkait: ' . $title : 'Buka konten terkait';
                    $html .= '<p><a href="' . esc($url) . '" aria-label="' . esc($linkAriaLabel) . '" rel="noopener noreferrer">Buka konten terkait</a></p>';
                }
                break;

            case 'html_embed':
                // Only the existing RichTextSanitizer allowlist is permitted here.
                $html .= (new RichTextSanitizer())->sanitize($this->scalarString($config['html'] ?? ''));
                break;

            case 'announcement':
                foreach ($items as $item) {
                    if (! is_array($item)) continue;
                    $label = trim($this->scalarString($item['title'] ?? ''));
                    $body = trim($this->scalarString($item['description'] ?? ''));
                    $date = trim($this->scalarString($item['date'] ?? ''));
                    $url = $this->safeUrl($this->scalarString($item['url'] ?? ''));
                    if ($label === '' && $body === '' && $date === '' && $url === '') continue;
                    $html .= '<article class="object-announcement">';
                    if ($date !== '') $html .= '<time datetime="' . esc($date) . '">' . esc($date) . '</time>';
                    if ($label !== '') $html .= '<h3>' . esc($label) . '</h3>';
                    if ($body !== '') $html .= '<p>' . esc($body) . '</p>';
                    if ($url !== '') {
                        $linkLabel = $label !== ''
                            ? 'Baca selengkapnya: ' . $label
                            : ($date !== '' ? 'Baca pengumuman tanggal ' . $date : 'Baca pengumuman');
                        $html .= '<p><a href="' . esc($url) . '" aria-label="' . esc($linkLabel) . '" rel="noopener noreferrer">Baca selengkapnya</a></p>';
                    }
                    $html .= '</article>';
                }
                break;

            case 'document_library':
            case 'video_gallery':
            case 'testimonial':
            case 'card_collection':
                if ($type === 'card_collection') {
                    $html .= '<div class="object-card-grid">';
                } elseif ($type === 'testimonial') {
                    $html .= '<div class="object-testimonial-track" role="region" aria-label="Daftar testimoni" tabindex="0">';
                }
                foreach ($items as $item) {
                    if (! is_array($item)) continue;
                    if ($type === 'testimonial') {
                        $visibilityValue = $item['visibility'] ?? 'visible';
                        $visibility = is_string($visibilityValue) ? strtolower(trim($visibilityValue)) : 'hidden';
                        if ($visibility !== 'visible') continue;
                    }
                    $label = trim($this->scalarString($item['title'] ?? $item['label'] ?? $item['name'] ?? ''));
                    $body = trim($this->scalarString($item['description'] ?? $item['text'] ?? $item['content'] ?? ''));
                    $rawUrl = $this->scalarString($item['url'] ?? $item['video_url'] ?? '');
                    $providerValue = $item['provider'] ?? 'external';
                    $provider = is_string($providerValue) ? strtolower(trim($providerValue)) : '';
                    $url = $type === 'video_gallery'
                        ? $this->videoGalleryUrl($rawUrl, $provider)
                        : $this->safeUrl($rawUrl);
                    $image = $this->safeUrl($this->scalarString($item['image_url'] ?? ''));
                    if ($label === '' && $body === '' && $url === '' && $image === '') continue;
                    $html .= '<article class="object-item">';
                    if ($image !== '') {
                        $imageMarkup = '<img loading="lazy" src="' . esc($image) . '" alt="' . esc($label) . '">';
                        if ($type === 'card_collection' && $url !== '') {
                            $imageMarkup = '<a href="' . esc($url) . '" aria-label="' . esc($label !== '' ? 'Buka kartu: ' . $label : 'Buka kartu') . '">' . $imageMarkup . '</a>';
                        }
                        $html .= $imageMarkup;
                    }
                    if ($label !== '') $html .= '<h3>' . esc($label) . '</h3>';
                    if ($body !== '') $html .= '<p>' . esc($body) . '</p>';
                    if ($type === 'video_gallery') {
                        $embedUrl = $this->videoGalleryEmbedUrl($rawUrl, $provider);
                        if ($embedUrl !== '') {
                            $frameTitle = $label !== '' ? 'Pemutar video: ' . $label : 'Pemutar video';
                            $html .= '<div class="object-video-embed"><iframe src="' . esc($embedUrl) . '" title="' .
                                esc($frameTitle) . '" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" ' .
                                'allow="encrypted-media; picture-in-picture" allowfullscreen></iframe></div>';
                        }
                    }
                    if ($url !== '') {
                        $linkLabel = $type === 'video_gallery'
                            ? match ($provider) {
                                'youtube' => 'Buka video YouTube',
                                'google_drive' => 'Buka video di Google Drive',
                                default => 'Buka video',
                            }
                            : ($type === 'document_library' ? 'Buka dokumen' : 'Buka');
                        $linkAriaLabel = match ($type) {
                            'document_library' => $label !== '' ? 'Buka dokumen: ' . $label : $linkLabel,
                            'video_gallery' => $label !== '' ? $linkLabel . ': ' . $label : $linkLabel,
                            'card_collection' => $label !== '' ? 'Buka kartu: ' . $label : 'Buka kartu',
                            default => $linkLabel,
                        };
                        $ariaAttribute = in_array($type, ['document_library', 'video_gallery', 'card_collection'], true)
                            ? ' aria-label="' . esc($linkAriaLabel) . '"'
                            : '';
                        $html .= '<p><a href="' . esc($url) . '"' . $ariaAttribute . ' rel="noopener noreferrer">' . esc($linkLabel) . '</a></p>';
                    }
                    $html .= '</article>';
                }
                if ($type === 'card_collection' || $type === 'testimonial') {
                    $html .= '</div>';
                }
                break;
        }

        if (
            strlen($html) === $contentStart
            || ($type === 'card_collection' && substr($html, $contentStart) === '<div class="object-card-grid"></div>')
            || ($type === 'testimonial' && substr($html, $contentStart) === '<div class="object-testimonial-track" role="region" aria-label="Daftar testimoni" tabindex="0"></div>')
            || ($type === 'google_drive_album' && substr($html, $contentStart) === '<div class="object-photo-grid"></div>')
        ) {
            $emptyMessages = [
                'cta_button' => 'Tombol belum dikonfigurasi.',
                'datatable' => 'Belum ada data tabel untuk ditampilkan.',
                'chart' => 'Belum ada data grafik untuk ditampilkan.',
                'statistic' => 'Belum ada data statistik.',
                'calendar' => 'Belum ada agenda.',
                'google_drive_album' => 'Belum ada foto dalam album.',
                'internal_embed' => 'Konten terkait belum tersedia.',
                'html_embed' => 'Belum ada konten untuk ditampilkan.',
                'faq' => 'Belum ada pertanyaan.',
                'document_library' => 'Belum ada dokumen.',
                'video_gallery' => 'Belum ada video.',
                'announcement' => 'Belum ada pengumuman.',
                'testimonial' => 'Belum ada testimoni.',
                'card_collection' => 'Belum ada kartu konten.',
            ];
            $message = $emptyMessages[$type] ?? '';
            if ($message !== '') {
                $html .= '<p class="object-empty">' . esc($message) . '</p>';
            }
        }

        $html .= '</section>';
        return $html;
    }

    private function scalarString(mixed $value): string
    {
        return is_scalar($value) ? (string) $value : '';
    }

    private function videoGalleryEmbedUrl(string $url, string $provider): string
    {
        $safeUrl = $provider === 'google_drive'
            ? $this->googleDriveUrl($url)
            : $this->videoGalleryUrl($url, $provider);
        if ($safeUrl === '' || str_starts_with($safeUrl, '/')) return '';

        $parts = parse_url($safeUrl);
        if (! is_array($parts)) return '';
        $host = strtolower((string) ($parts['host'] ?? ''));
        $path = (string) ($parts['path'] ?? '');

        if ($provider === 'youtube') {
            $videoId = '';
            if ($host === 'youtu.be') {
                $videoId = trim($path, '/');
            } elseif (in_array($host, [
                'youtube.com', 'www.youtube.com', 'm.youtube.com',
                'youtube-nocookie.com', 'www.youtube-nocookie.com',
            ], true)) {
                parse_str((string) ($parts['query'] ?? ''), $query);
                if (is_string($query['v'] ?? null)) {
                    $videoId = $query['v'];
                } elseif (preg_match('~^/(?:embed|shorts|live)/([A-Za-z0-9_-]{11})/?$~', $path, $matches)) {
                    $videoId = $matches[1];
                }
            }

            return preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId)
                ? 'https://www.youtube-nocookie.com/embed/' . $videoId
                : '';
        }

        if ($provider === 'google_drive') {
            $fileId = '';
            if (preg_match('~^/file/d/([A-Za-z0-9_-]{6,200})(?:/(?:view|edit|preview))?/?$~', $path, $matches)) {
                $fileId = $matches[1];
            } else {
                parse_str((string) ($parts['query'] ?? ''), $query);
                if (is_string($query['id'] ?? null)
                    && preg_match('/^[A-Za-z0-9_-]{6,200}$/', $query['id'])) {
                    $fileId = $query['id'];
                }
            }

            return $fileId !== '' ? 'https://drive.google.com/file/d/' . $fileId . '/preview' : '';
        }

        return '';
    }

    private function videoGalleryUrl(string $url, string $provider): string
    {
        if ($provider === 'google_drive') return $this->googleDriveUrl($url);

        $safeUrl = $this->safeUrl($url);
        if ($safeUrl === '' || $provider === 'external') return $safeUrl;
        if ($provider !== 'youtube' || str_starts_with($safeUrl, '/')) return '';

        $host = strtolower((string) parse_url($safeUrl, PHP_URL_HOST));
        return in_array($host, [
            'youtube.com', 'www.youtube.com', 'm.youtube.com',
            'youtu.be', 'youtube-nocookie.com', 'www.youtube-nocookie.com',
        ], true) ? $safeUrl : '';
    }

    private function googleDriveUrl(string $url): string
    {
        $safeUrl = $this->safeUrl($url);
        if ($safeUrl === '' || str_starts_with($safeUrl, '/')) return '';

        $host = strtolower((string) parse_url($safeUrl, PHP_URL_HOST));
        return in_array($host, ['drive.google.com', 'docs.google.com'], true) ? $safeUrl : '';
    }

    private function safeUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '' || preg_match('/[\\x00-\\x20\\\\\\\\]/', $url)) return '';
        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) return $url;

        $parts = parse_url($url);
        if (! is_array($parts)
            || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || empty($parts['host'])
            || isset($parts['user'])
            || isset($parts['pass'])) {
            return '';
        }

        $host = (string) $parts['host'];
        if (filter_var($host, FILTER_VALIDATE_IP) !== false) return $url;

        return preg_match('/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\\.)*[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/i', $host)
            ? $url : '';
    }
}
