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
            $data = is_array($payload) ? $payload : [];
            if ($row['block_type'] === 'objectReference' && $db->tableExists('page_block_object_refs')) {
                $reference = $db->table('page_block_object_refs')->where('page_block_id', $row['id'])->get()->getRowArray();
                $data['objectInstanceId'] = (int) ($reference['object_instance_id'] ?? 0);
            }
            $blocks[] = ['id' => $row['block_key'], 'type' => $row['block_type'], 'data' => $data];
        }
        $objectInstances = [];
        if ($db->tableExists('object_instances') && $db->tableExists('object_types')) {
            $objectInstances = $db->table('object_instances oi')
                ->select('oi.id, oi.name, ot.name AS type_name')
                ->join('object_types ot', 'ot.id = oi.object_type_id')
                ->where('oi.status', 'active')->where('oi.deleted_at', null)
                ->where('ot.is_enabled', 1)->orderBy('ot.name')->orderBy('oi.name')
                ->get()->getResultArray();
        }

        return view('pages/editor', [
            'page' => $page,
            'document' => ['time' => time() * 1000, 'blocks' => $blocks, 'version' => '2.31.0'],
            'schemaReady' => true,
            'ckeditorLicenseKey' => $ckeditorLicenseKey,
            'settingsReady' => $settingsReady,
            'objectInstances' => $objectInstances,
        ]);
    }

    /**
     * Return a safe server-rendered preview for one active reusable Object.
     * This endpoint is read-only and uses the same renderer as the public page.
     */
    public function objectPreview(int $objectId)
    {
        $db = db_connect();
        if (! $db->tableExists('object_instances') || ! $db->tableExists('object_types')) {
            return $this->response->setStatusCode(503)->setJSON([
                'status' => 'error',
                'message' => 'Schema Object Library belum tersedia.',
            ]);
        }

        $instance = $db->table('object_instances oi')
            ->select('oi.id, oi.name, oi.config_json, ot.code AS type_code')
            ->join('object_types ot', 'ot.id = oi.object_type_id')
            ->where('oi.id', $objectId)
            ->where('oi.status', 'active')
            ->where('oi.deleted_at', null)
            ->where('ot.is_enabled', 1)
            ->get()->getRowArray();

        if (! $instance) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Object tidak tersedia, tidak Aktif, atau telah dihapus.',
            ]);
        }

        $html = (new \App\Libraries\Pages\PublicObjectRenderer())->render($instance);

        return $this->response->setJSON([
            'status' => 'ok',
            'html' => $html,
            'empty' => $html === '',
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

        if (! $db->tableExists('page_block_object_refs') || ! $db->tableExists('object_instances')) {
            return redirect()->back()->with('error', 'Schema Object Library/Placement belum lengkap. Pastikan SQL 007 dan SQL 008 sudah dijalankan pada database cms_lt.');
        }
        $sanitizer = new RichTextSanitizer();
        $prepared = [];
        $totalLength = 0;
        $seenBlockKeys = [];
        foreach ($document['blocks'] as $block) {
            if (! is_array($block) || ! in_array(($block['type'] ?? ''), ['richText', 'objectReference'], true) || ! is_array($block['data'] ?? null)) {
                return redirect()->back()->with('error', 'Jenis blok tidak dikenali.');
            }
            $type = $block['type'];
            if ($type === 'richText') {
                $html = (string) ($block['data']['html'] ?? '');
                if (strlen($html) > 200_000) return redirect()->back()->with('error', 'Satu blok Rich Text melebihi batas 200 KB.');
                $cleanHtml = $sanitizer->sanitize($html);
                $totalLength += strlen($cleanHtml);
                if ($totalLength > 1_000_000) return redirect()->back()->with('error', 'Total konten melebihi batas 1 MB.');
                $payload = ['html' => $cleanHtml];
            } else {
                $instanceId = (int) ($block['data']['objectInstanceId'] ?? 0);
                $instance = $db->table('object_instances oi')->select('oi.id')
                    ->join('object_types ot', 'ot.id = oi.object_type_id')
                    ->where('oi.id', $instanceId)->where('oi.status', 'active')
                    ->where('oi.deleted_at', null)->where('ot.is_enabled', 1)->get()->getRowArray();
                if (! $instance) return redirect()->back()->with('error', 'Object harus merupakan instance Aktif yang belum dihapus.');
                $payload = [];
            }
            $blockKey = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($block['id'] ?? ''));
            if ($blockKey === '' || strlen($blockKey) > 64 || isset($seenBlockKeys[$blockKey])) $blockKey = bin2hex(random_bytes(16));
            $seenBlockKeys[$blockKey] = true;
            $prepared[] = [
                'page_id' => $pageId, 'block_key' => $blockKey, 'block_type' => $type,
                'position' => count($prepared) + 1,
                'payload_json' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'object_instance_id' => $type === 'objectReference' ? $instanceId : null,
                'created_by' => (int) session()->get('auth_user_id'),
                'updated_by' => (int) session()->get('auth_user_id'),
            ];
        }

        if (! $db->transBegin()) {
            return redirect()->back()->with('error', 'Transaksi penyimpanan konten tidak dapat dimulai.');
        }

        try {
            // Recheck and lock every referenced Object inside this transaction.
            // This closes the race where an Object could become inactive or trashed
            // after the preflight validation but before the placement rows are saved.
            $objectIdsToLock = [];
            foreach ($prepared as $blockData) {
                $instanceId = $blockData['object_instance_id'];
                if ($instanceId !== null) {
                    $objectIdsToLock[$instanceId] = $instanceId;
                }
            }
            ksort($objectIdsToLock, SORT_NUMERIC);

            foreach ($objectIdsToLock as $instanceId) {
                $activeInstance = $db->query(
                    'SELECT oi.id
                     FROM object_instances oi
                     INNER JOIN object_types ot ON ot.id = oi.object_type_id
                     WHERE oi.id = ?
                       AND oi.status = ?
                       AND oi.deleted_at IS NULL
                       AND ot.is_enabled = 1
                     FOR UPDATE',
                    [$instanceId, 'active']
                )->getRowArray();

                if (! $activeInstance) {
                    throw new \RuntimeException('Object placement target is no longer active.');
                }
            }

            $db->table('page_blocks')->where('page_id', $pageId)->delete();
            foreach ($prepared as $blockData) {
                $instanceId = $blockData['object_instance_id'];
                unset($blockData['object_instance_id']);
                $db->table('page_blocks')->insert($blockData);
                if ($instanceId !== null) {
                    $db->table('page_block_object_refs')->insert([
                        'page_block_id' => (int) $db->insertID(),
                        'object_instance_id' => $instanceId,
                    ]);
                }
            }
            $db->table('pages')->where('id', $pageId)->update([
                'updated_by' => (int) session()->get('auth_user_id'),
            ]);

            (new AuditLogger())->record('page.content_saved', 'page', $pageId, 'Konten halaman disimpan.', [
                'block_count' => count($prepared),
                'object_placement_count' => count(array_filter($prepared, static fn ($block): bool => $block['block_type'] === 'objectReference')),
                'content_bytes' => $totalLength,
            ], throwOnFailure: true, connection: $db);

            if (! $db->transStatus()) {
                throw new \RuntimeException('Page Editor save transaction failed.');
            }
            if (! $db->transCommit()) {
                throw new \RuntimeException('Page Editor save commit failed.');
            }
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Page Editor save failed for page {pageId}: {message}', [
                'pageId' => $pageId,
                'message' => $exception->getMessage(),
            ]);
            return redirect()->back()->with('error', 'Konten gagal disimpan. Konten sebelumnya dipertahankan.');
        }

        return redirect()->to(site_url('admin/pages/' . $pageId . '/editor'))->with('success', 'Konten halaman berhasil disimpan.');
    }
}
