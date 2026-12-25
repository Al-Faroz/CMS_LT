<?php

namespace App\Controllers;

use App\Libraries\Pages\RichTextSanitizer;
use CodeIgniter\Exceptions\PageNotFoundException;

class PublicPages extends BaseController
{
    public function home(): string
    {
        $db = db_connect();
        if (! $db->tableExists('pages')) {
            return view('public/page', $this->publicData(null, [], 'Schema halaman belum tersedia.'));
        }
        $page = $db->table('pages')->where('slug', 'beranda')->where('status', 'published')
            ->where('deleted_at', null)->get()->getRowArray();
        return view('public/page', $this->publicData($page, $page ? $this->blocks((int) $page['id']) : [], null));
    }

    public function show(string $slug): string
    {
        $db = db_connect();
        if (! $db->tableExists('pages')) {
            throw PageNotFoundException::forPageNotFound();
        }
        $page = $db->table('pages')->where('slug', $slug)->where('status', 'published')
            ->where('deleted_at', null)->get()->getRowArray();
        if (! $page) {
            throw PageNotFoundException::forPageNotFound();
        }
        return view('public/page', $this->publicData($page, $this->blocks((int) $page['id']), null));
    }

    private function publicData(?array $page, array $blocks, ?string $notice): array
    {
        $db = db_connect();
        $navigation = [];
        if ($db->tableExists('navigation_menus') && $db->tableExists('navigation_submenus') && $db->tableExists('pages')) {
            $menus = $db->table('navigation_menus')->where('status', 'active')->where('deleted_at', null)
                ->orderBy('sort_order')->orderBy('id')->get()->getResultArray();
            foreach ($menus as $menu) {
                $menu['href'] = $this->targetUrl($menu);
                $menu['submenus'] = [];
                $submenus = $db->table('navigation_submenus')->where('menu_id', $menu['id'])
                    ->where('status', 'active')->where('deleted_at', null)
                    ->orderBy('sort_order')->orderBy('id')->get()->getResultArray();
                foreach ($submenus as $submenu) {
                    $submenu['href'] = $this->targetUrl($submenu);
                    if ($submenu['href'] !== null) {
                        $menu['submenus'][] = $submenu;
                    }
                }
                if ($menu['href'] !== null || $menu['submenus'] !== []) {
                    $navigation[] = $menu;
                }
            }
        }
        return [
            'page' => $page, 'blocks' => $blocks, 'navigation' => $navigation, 'notice' => $notice,
            'pageTitle' => (($page['seo_title'] ?? '') ?: ($page['title'] ?? 'LematTeles')),
            'metaDescription' => $page ? (($page['meta_description'] ?? '') ?: ($page['summary'] ?? '')) : '',
        ];
    }

    private function targetUrl(array $item): ?string
    {
        $type = $item['target_type'] ?? 'none';
        if ($type === 'none') return null;
        if ($type === 'internal') {
            $path = ltrim((string) ($item['target_url'] ?? ''), '/');
            return $path === '' ? base_url() : base_url($path);
        }
        if ($type === 'external') return (string) ($item['target_url'] ?? '');
        if ($type === 'page') {
            $page = db_connect()->table('pages')->select('slug')->where('id', (int) ($item['page_id'] ?? 0))
                ->where('status', 'published')->where('deleted_at', null)->get()->getRowArray();
            if (! $page) return null;
            return $page['slug'] === 'beranda' ? base_url() : site_url($page['slug']);
        }
        return null;
    }

    private function blocks(int $pageId): array
    {
        $db = db_connect();
        if (! $db->tableExists('page_blocks')) return [];
        if (! $db->tableExists('page_block_object_refs') || ! $db->tableExists('object_instances') || ! $db->tableExists('object_types')) {
            $legacyRows = $db->table('page_blocks')->where('page_id', $pageId)->orderBy('position', 'ASC')->get()->getResultArray();
            $sanitizer = new RichTextSanitizer();
            $legacyBlocks = [];
            foreach ($legacyRows as $row) {
                if ($row['block_type'] !== 'richText') continue;
                $payload = json_decode($row['payload_json'], true);
                if (is_array($payload)) $legacyBlocks[] = ['type' => 'richText', 'html' => $sanitizer->sanitize((string) ($payload['html'] ?? ''))];
            }
            return $legacyBlocks;
        }
        $rows = $db->table('page_blocks b')
            ->select('b.id,b.block_type,b.payload_json,r.object_instance_id,oi.name AS object_name,oi.config_json,oi.status AS object_status,ot.code AS type_code,ot.is_enabled')
            ->join('page_block_object_refs r', 'r.page_block_id = b.id', 'left')
            ->join('object_instances oi', 'oi.id = r.object_instance_id', 'left')
            ->join('object_types ot', 'ot.id = oi.object_type_id', 'left')
            ->where('b.page_id', $pageId)->orderBy('b.position', 'ASC')->get()->getResultArray();
        $sanitizer = new RichTextSanitizer();
        $objectRenderer = new \App\Libraries\Pages\PublicObjectRenderer();
        $blocks = [];
        foreach ($rows as $row) {
            if ($row['block_type'] === 'richText') {
                $payload = json_decode($row['payload_json'], true);
                if (is_array($payload)) $blocks[] = ['type' => 'richText', 'html' => $sanitizer->sanitize((string) ($payload['html'] ?? ''))];
                continue;
            }
            if ($row['block_type'] === 'objectReference'
                && $row['object_status'] === 'active'
                && (int) $row['is_enabled'] === 1
                && $row['config_json'] !== null) {
                $html = $objectRenderer->render([
                    'name' => $row['object_name'],
                    'config_json' => $row['config_json'],
                    'type_code' => $row['type_code'],
                ]);
                if ($html !== '') $blocks[] = ['type' => 'object', 'html' => $html];
            }
        }
        return $blocks;
    }
}
