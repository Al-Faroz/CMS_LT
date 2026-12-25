<?php

namespace App\Controllers;

use App\Libraries\Identity\AuditLogger;
use CodeIgniter\HTTP\RedirectResponse;

class Pages extends BaseController
{
    public function index(): string
    {
        $pages = db_connect()->table('pages')
            ->select('id, title, slug, status, updated_at, published_at')
            ->where('deleted_at', null)
            ->orderBy('updated_at', 'DESC')
            ->get()->getResultArray();

        return $this->renderAdmin('pages/index', ['pages' => $pages, 'trash' => false], 'Manajemen Halaman', 'pages');
    }

    public function trash(): string
    {
        $pages = db_connect()->table('pages')
            ->select('id, title, slug, status, updated_at, deleted_at')
            ->where('deleted_at IS NOT NULL', null, false)
            ->orderBy('deleted_at', 'DESC')
            ->get()->getResultArray();

        return $this->renderAdmin('pages/index', ['pages' => $pages, 'trash' => true], 'Trash Halaman', 'pages');
    }

    public function createForm(): string
    {
        return $this->renderAdmin('pages/form', ['page' => null], 'Tambah Halaman', 'pages');
    }

    public function create(): RedirectResponse
    {
        $data = $this->validatedInput();
        if (isset($data['error'])) {
            return redirect()->back()->withInput()->with('error', $data['error']);
        }

        $db = db_connect();
        if ($db->table('pages')->where('slug', $data['slug'])->countAllResults() > 0) {
            return redirect()->back()->withInput()->with('error', 'Slug sudah digunakan.');
        }

        $userId = (int) session()->get('auth_user_id');
        $db->table('pages')->insert([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'summary' => $data['summary'] !== '' ? $data['summary'] : null,
            'status' => 'draft',
            'seo_title' => $data['seo_title'] !== '' ? $data['seo_title'] : null,
            'meta_description' => $data['meta_description'] !== '' ? $data['meta_description'] : null,
            'created_by' => $userId,
            'updated_by' => $userId,
        ]);
        $pageId = (int) $db->insertID();

        (new AuditLogger())->record('page.created', 'page', $pageId, 'Halaman Draft dibuat.', [
            'title' => $data['title'], 'slug' => $data['slug'],
        ]);

        return redirect()->to(site_url('admin/pages'))->with('success', 'Halaman Draft berhasil dibuat.');
    }

    public function edit(int $id): RedirectResponse|string
    {
        $page = db_connect()->table('pages')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $page) {
            return redirect()->to(site_url('admin/pages'))->with('error', 'Halaman tidak ditemukan.');
        }

        return $this->renderAdmin('pages/form', ['page' => $page], 'Ubah Halaman', 'pages');
    }

    public function update(int $id): RedirectResponse
    {
        $db = db_connect();
        $page = $db->table('pages')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $page) {
            return redirect()->to(site_url('admin/pages'))->with('error', 'Halaman tidak ditemukan.');
        }

        $data = $this->validatedInput();
        if (isset($data['error'])) {
            return redirect()->back()->withInput()->with('error', $data['error']);
        }
        if ($db->table('pages')->where('slug', $data['slug'])->where('id !=', $id)->countAllResults() > 0) {
            return redirect()->back()->withInput()->with('error', 'Slug sudah digunakan.');
        }

        $db->table('pages')->where('id', $id)->update([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'summary' => $data['summary'] !== '' ? $data['summary'] : null,
            'seo_title' => $data['seo_title'] !== '' ? $data['seo_title'] : null,
            'meta_description' => $data['meta_description'] !== '' ? $data['meta_description'] : null,
            'updated_by' => (int) session()->get('auth_user_id'),
        ]);

        (new AuditLogger())->record('page.updated', 'page', $id, 'Metadata halaman diperbarui.', [
            'title_changed' => $page['title'] !== $data['title'],
            'slug_before' => $page['slug'], 'slug_after' => $data['slug'],
        ]);

        return redirect()->to(site_url('admin/pages'))->with('success', 'Metadata halaman berhasil diperbarui.');
    }

    public function publish(int $id): RedirectResponse
    {
        $db = db_connect();
        $page = $db->table('pages')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $page) {
            return redirect()->to(site_url('admin/pages'))->with('error', 'Halaman tidak ditemukan.');
        }
        if ($page['status'] === 'published') {
            $db->table('pages')->where('id', $id)->update([
                'status' => 'draft', 'published_at' => null, 'updated_by' => (int) session()->get('auth_user_id'),
            ]);
            (new AuditLogger())->record('page.unpublished', 'page', $id, 'Halaman ditarik menjadi Draft.', ['slug' => $page['slug']]);
            return redirect()->to(site_url('admin/pages'))->with('success', 'Halaman ditarik menjadi Draft.');
        }

        $db->table('pages')->where('id', $id)->update([
            'status' => 'published', 'published_at' => gmdate('Y-m-d H:i:s'), 'updated_by' => (int) session()->get('auth_user_id'),
        ]);
        (new AuditLogger())->record('page.published', 'page', $id, 'Halaman diterbitkan.', ['slug' => $page['slug']]);

        return redirect()->to(site_url('admin/pages'))->with('success', 'Halaman berhasil diterbitkan.');
    }

    public function delete(int $id): RedirectResponse
    {
        $db = db_connect();
        $page = $db->table('pages')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $page) {
            return redirect()->to(site_url('admin/pages'))->with('error', 'Halaman tidak ditemukan.');
        }
        if ($page['status'] === 'published') {
            return redirect()->to(site_url('admin/pages'))->with('error', 'Tarik halaman menjadi Draft sebelum memindahkannya ke Trash.');
        }

        $db->table('pages')->where('id', $id)->update([
            'deleted_at' => gmdate('Y-m-d H:i:s'), 'updated_by' => (int) session()->get('auth_user_id'),
        ]);
        (new AuditLogger())->record('page.trashed', 'page', $id, 'Halaman dipindahkan ke Trash.', ['slug' => $page['slug']]);

        return redirect()->to(site_url('admin/pages'))->with('success', 'Halaman dipindahkan ke Trash.');
    }

    public function restore(int $id): RedirectResponse
    {
        $db = db_connect();
        $page = $db->table('pages')->where('id', $id)->where('deleted_at IS NOT NULL', null, false)->get()->getRowArray();
        if (! $page) {
            return redirect()->to(site_url('admin/pages/trash'))->with('error', 'Halaman Trash tidak ditemukan.');
        }

        $db->table('pages')->where('id', $id)->update([
            'deleted_at' => null, 'updated_by' => (int) session()->get('auth_user_id'),
        ]);
        (new AuditLogger())->record('page.restored', 'page', $id, 'Halaman dipulihkan dari Trash.', ['slug' => $page['slug']]);

        return redirect()->to(site_url('admin/pages/trash'))->with('success', 'Halaman berhasil dipulihkan.');
    }

    private function validatedInput(): array
    {
        $title = trim((string) $this->request->getPost('title'));
        $slugInput = trim((string) $this->request->getPost('slug'));
        $slug = $slugInput !== '' ? $slugInput : url_title($title, '-', true);
        $summary = trim((string) $this->request->getPost('summary'));
        $seoTitle = trim((string) $this->request->getPost('seo_title'));
        $metaDescription = trim((string) $this->request->getPost('meta_description'));

        if ($title === '' || mb_strlen($title) > 180) {
            return ['error' => 'Judul wajib diisi dan maksimal 180 karakter.'];
        }
        if (! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug) || mb_strlen($slug) > 190 || in_array($slug, ['admin', 'login', 'logout', 'health', 'pages', 'assets', 'uploads', 'api'], true)) {
            return ['error' => 'Slug tidak valid atau menggunakan alamat yang dicadangkan. Gunakan huruf kecil, angka, dan tanda hubung.'];
        }
        if (mb_strlen($seoTitle) > 70 || mb_strlen($metaDescription) > 320) {
            return ['error' => 'SEO Title maksimal 70 karakter dan Meta Description maksimal 320 karakter.'];
        }

        return [
            'title' => $title, 'slug' => $slug, 'summary' => $summary,
            'seo_title' => $seoTitle, 'meta_description' => $metaDescription,
        ];
    }
}
