<?php

namespace App\Controllers;

use App\Libraries\Identity\AuditLogger;
use CodeIgniter\HTTP\RedirectResponse;

class Settings extends BaseController
{
    public function index(): string
    {
        $db = db_connect();
        $schemaReady = $db->tableExists('system_settings');
        $configured = false;

        if ($schemaReady) {
            $row = $db->table('system_settings')
                ->select('setting_value')
                ->where('setting_key', 'ckeditor_license_key')
                ->get()->getRowArray();
            $configured = is_array($row) && trim((string) ($row['setting_value'] ?? '')) !== '';
        }

        return $this->renderAdmin('settings/index', [
            'schemaReady' => $schemaReady,
            'configured' => $configured,
        ], 'Pengaturan Sistem', 'settings');
    }

    public function save(): RedirectResponse
    {
        $db = db_connect();
        if (! $db->tableExists('system_settings')) {
            return redirect()->to(site_url('admin/settings'))
                ->with('error', 'Tabel pengaturan belum tersedia. Jalankan SQL 005 terlebih dahulu.');
        }

        $key = trim((string) $this->request->getPost('ckeditor_license_key'));
        $clear = $this->request->getPost('clear_ckeditor_license_key') === '1';

        if (! $clear && $key === '') {
            return redirect()->to(site_url('admin/settings'))
                ->with('error', 'Masukkan license key baru atau pilih hapus key yang tersimpan.');
        }
        if (strlen($key) > 4000) {
            return redirect()->to(site_url('admin/settings'))
                ->with('error', 'License key melebihi batas panjang yang diizinkan.');
        }

        $existing = $db->table('system_settings')
            ->where('setting_key', 'ckeditor_license_key')->get()->getRowArray();
        $wasConfigured = is_array($existing) && trim((string) ($existing['setting_value'] ?? '')) !== '';

        $value = $clear ? null : $key;
        $db->table('system_settings')->replace([
            'setting_key' => 'ckeditor_license_key',
            'setting_value' => $value,
            'updated_by' => (int) session()->get('auth_user_id'),
        ]);

        $isConfigured = ! $clear && $key !== '';
        (new AuditLogger())->record(
            'settings.ckeditor_license_key_changed',
            'system_setting',
            null,
            $isConfigured ? 'CKEditor license key diperbarui.' : 'CKEditor license key dihapus.',
            ['was_configured' => $wasConfigured, 'is_configured' => $isConfigured]
        );

        return redirect()->to(site_url('admin/settings'))
            ->with('success', $isConfigured ? 'CKEditor license key berhasil diperbarui.' : 'CKEditor license key berhasil dihapus.');
    }
}
