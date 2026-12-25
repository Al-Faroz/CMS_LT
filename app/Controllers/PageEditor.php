<?php

namespace App\Controllers;

use App\Libraries\Identity\AuditLogger;
use App\Libraries\Pages\RichTextSanitizer;
use CodeIgniter\HTTP\RedirectResponse;

class PageEditor extends BaseController
{
    public function index(int $pageId): string|RedirectResponse
    {
        $db = db_connect();
        $page = $db->table('pages')->where('id', $pageId)->where('deleted_at', null)->get()->getRowArray();
        if (! $page) {
            return redirect()->to(site_url('admin/pages'))->with('error', 'Halaman tidak ditemukan.');
        }

        $settingsReady = $db->tableExists('system_settings');
        $ckeditorLicenseKey = '';
        if ($settingsReady) {
            $setting = $db->table('system_settings')->select('setting_value')
                ->where('setting_key', 'ckeditor_license_key')->get()->getRowArray();
            $ckeditorLicenseKey = trim((string) ($setting['setting_value'] ?? ''));
        }

        if (! $db->tableExists('page_blocks')) {
            return view('pages/editor', [
                'page' => $page,
                'document' => ['time' => time() * 1000, 'blocks' => [], 'version' => '2.31.0'],
                'schemaReady' => false,
                'ckeditorLicenseKey' => $ckeditorLicenseKey,
                'settingsReady' => $settingsReady,
            ]);
        }

        $rows = $db->table('page_blocks')->where('page_id', $pageId)->orderBy('position', 'ASC')->get()->getResultArray();
        $blocks = [];
        foreach ($rows as $row) {
            $payload = json_decode($row['payload_json'], true);
            $blocks[] = [
                'id' => $row['block_key'],
                'type' => $row['block_type'],
                'data' => is_array($payload) ? $payload : ['html' => ''],
            ];
        }

        return view('pages/editor', [
            'page' => $page,
            'document' => ['time' => time() * 1000, 'blocks' => $blocks, 'version' => '2.31.0'],
            'schemaReady' => true,
            'ckeditorLicenseKey' => $ckeditorLicenseKey,
            'settingsReady' => $settingsReady,
        ]);
    }

    public function save(int $pageId): RedirectResponse
    {
        $db = db_connect();
        $page = $db->table('pages')->where('id', $pageId)->where('deleted_at', null)->get()->getRowArray();
        if (! $page) {
            return redirect()->to(site_url('admin/pages'))->with('error', 'Halaman tidak ditemukan.');
        }
        if (! $db->tableExists('page_blocks')) {
            return redirect()->to(site_url('admin/pages/' . $pageId . '/editor'))->with('error', 'Schema Page Blocks belum tersedia. Jalankan SQL 004 terlebih dahulu.');
        }

        $raw = (string) $this->request->getPost('document_json');
        if ($raw === '' || strlen($raw) > 1_500_000) {
            return redirect()->back()->with('error', 'Dokumen kosong atau melebihi batas ukuran 1,5 MB.');
        }

        $document = json_decode($raw, true);
        if (! is_array($document) || ! isset($document['blocks']) || ! is_array($document['blocks']) || count($document['blocks']) > 100) {
            return redirect()->back()->with('error', 'Format dokumen Editor.js tidak valid atau melebihi 100 blok.');
        }

        $sanitizer = new RichTextSanitizer();
        $prepared = [];
        $totalLength = 0;
        $seenBlockKeys = [];
        foreach ($document['blocks'] as $index => $block) {
            if (! is_array($block) || ($block['type'] ?? '') !== 'richText' || ! is_array($block['data'] ?? null)) {
                return redirect()->back()->with('error', 'Jenis blok tidak dikenali. V1 hanya menerima blok Teks Kaya.');
            }
            $html = (string) ($block['data']['html'] ?? '');
            if (strlen($html) > 200_000) {
                return redirect()->back()->with('error', 'Satu blok Teks Kaya melebihi batas 200 KB.');
            }
            $cleanHtml = $sanitizer->sanitize($html);
            $totalLength += strlen($cleanHtml);
            if ($totalLength > 1_000_000) {
                return redirect()->back()->with('error', 'Total konten melebihi batas 1 MB.');
            }

            $blockKey = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($block['id'] ?? ''));
            if ($blockKey === '' || strlen($blockKey) > 64 || isset($seenBlockKeys[$blockKey])) {
                $blockKey = bin2hex(random_bytes(16));
            }
            $seenBlockKeys[$blockKey] = true;

            $prepared[] = [
                'page_id' => $pageId,
                'block_key' => $blockKey,
                'block_type' => 'richText',
                'position' => count($prepared) + 1,
                'payload_json' => json_encode(['html' => $cleanHtml], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'created_by' => (int) session()->get('auth_user_id'),
                'updated_by' => (int) session()->get('auth_user_id'),
            ];
        }

        $db->transBegin();
        try {
            $db->table('page_blocks')->where('page_id', $pageId)->delete();
            if ($prepared !== []) {
                $db->table('page_blocks')->insertBatch($prepared);
            }
            $db->table('pages')->where('id', $pageId)->update([
                'updated_by' => (int) session()->get('auth_user_id'),
            ]);
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Page Editor save failed for page {pageId}: {message}', [
                'pageId' => $pageId,
                'message' => $exception->getMessage(),
            ]);
            return redirect()->back()->with('error', 'Konten gagal disimpan. Konten sebelumnya dipertahankan.');
        }

        (new AuditLogger())->record('page.content_saved', 'page', $pageId, 'Konten halaman disimpan.', [
            'block_count' => count($prepared),
            'content_bytes' => $totalLength,
        ]);

        return redirect()->to(site_url('admin/pages/' . $pageId . '/editor'))->with('success', 'Konten halaman berhasil disimpan.');
    }
}
