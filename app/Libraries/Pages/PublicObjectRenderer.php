<?php

namespace App\Libraries\Pages;

class PublicObjectRenderer
{
    public function render(array $instance): string
    {
        $config = json_decode((string) ($instance['config_json'] ?? ''), true);
        if (! is_array($config)) return '';
        $type = (string) ($instance['type_code'] ?? '');
        $title = trim((string) ($config['title'] ?? $instance['name'] ?? ''));
        $description = trim((string) ($config['description'] ?? ''));
        $html = '<section class="public-object public-object-' . esc($type) . '">';
        if ($title !== '') $html .= '<h2>' . esc($title) . '</h2>';
        if ($description !== '') $html .= '<p>' . esc($description) . '</p>';
        $items = is_array($config['items'] ?? null) ? $config['items'] : [];
        if ($type === 'cta_button') {
            $url = $this->safeUrl((string) ($config['url'] ?? ''));
            if ($url !== '') $html .= '<p><a class="object-cta" href="' . esc($url) . '">' . esc((string) ($config['label'] ?? 'Selengkapnya')) . '</a></p>';
        } elseif ($type === 'faq') {
            foreach ($items as $item) if (is_array($item)) $html .= '<details><summary>' . esc((string) ($item['question'] ?? '')) . '</summary><p>' . esc((string) ($item['answer'] ?? '')) . '</p></details>';
        } elseif ($type === 'statistic') {
            foreach ($items as $item) if (is_array($item)) $html .= '<div class="object-stat"><strong>' . esc((string) ($item['value'] ?? '')) . '</strong><span>' . esc((string) ($item['label'] ?? '')) . '</span></div>';
        } elseif (in_array($type, ['datatable', 'chart', 'calendar', 'google_drive_album', 'internal_embed', 'html_embed', 'document_library', 'video_gallery', 'announcement', 'testimonial', 'card_collection'], true)) {
            foreach ($items as $item) {
                if (! is_array($item)) continue;
                $label = (string) ($item['title'] ?? $item['label'] ?? $item['name'] ?? '');
                $body = (string) ($item['description'] ?? $item['text'] ?? $item['content'] ?? '');
                $url = $this->safeUrl((string) ($item['url'] ?? ''));
                $html .= '<article class="object-item"><h3>' . esc($label) . '</h3>';
                if ($body !== '') $html .= '<p>' . esc($body) . '</p>';
                if ($url !== '') $html .= '<p><a href="' . esc($url) . '">Buka</a></p>';
                $html .= '</article>';
            }
        }
        $html .= '</section>';
        return $html === '<section class="public-object public-object-' . esc($type) . '"></section>' ? '' : $html;
    }

    private function safeUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '' || preg_match('/[\x00-\x20]/', $url)) return '';
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) return $url;
        return $scheme === 'https' ? $url : '';
    }
}
