<?php

namespace App\Controllers;

use App\Libraries\Identity\AuditLogger;
use CodeIgniter\HTTP\RedirectResponse;

class Navigation extends BaseController
{
    public function index(): string
    {
        $db = db_connect();
        $menus = $db->table('navigation_menus')->where('deleted_at', null)->orderBy('sort_order')->orderBy('id')->get()->getResultArray();
        foreach ($menus as &$menu) {
            $menu['submenus'] = $db->table('navigation_submenus')
                ->where('menu_id', $menu['id'])->where('deleted_at', null)
                ->orderBy('sort_order')->orderBy('id')->get()->getResultArray();
        }
        unset($menu);

        $pages = $db->table('pages')->select('id,title,slug,status')->where('deleted_at', null)->orderBy('title')->get()->getResultArray();
        return $this->renderAdmin('navigation/index', ['menus' => $menus, 'pages' => $pages], 'Navigation Manager', 'navigation');
    }

    public function trash(): string
    {
        $db = db_connect();
        $menus = $db->table('navigation_menus')->where('deleted_at IS NOT NULL', null, false)->orderBy('deleted_at', 'DESC')->get()->getResultArray();
        $submenus = $db->table('navigation_submenus')->where('deleted_at IS NOT NULL', null, false)->orderBy('deleted_at', 'DESC')->get()->getResultArray();
        return $this->renderAdmin('navigation/trash', ['menus' => $menus, 'submenus' => $submenus], 'Trash Navigasi', 'navigation');
    }

    public function form(?string $type = null, ?int $id = null): RedirectResponse|string
    {
        $type = $type ?? (string) $this->request->getGet('type');
        if (! in_array($type, ['menu', 'submenu'], true)) {
            return redirect()->to(site_url('admin/navigation'))->with('error', 'Jenis navigasi tidak valid.');
        }
        $db = db_connect();
        $item = null;
        if ($id !== null) {
            $table = $type === 'menu' ? 'navigation_menus' : 'navigation_submenus';
            $item = $db->table($table)->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
            if (! $item) {
                return redirect()->to(site_url('admin/navigation'))->with('error', 'Item navigasi tidak ditemukan.');
            }
        }
        $menus = $db->table('navigation_menus')->where('deleted_at', null)->orderBy('sort_order')->get()->getResultArray();
        $pages = $db->table('pages')->select('id,title,slug,status')->where('deleted_at', null)->orderBy('title')->get()->getResultArray();
        return $this->renderAdmin('navigation/form', ['type' => $type, 'item' => $item, 'menus' => $menus, 'pages' => $pages], $item ? 'Ubah Navigasi' : 'Tambah Navigasi', 'navigation');
    }

    public function saveMenu(?int $id = null): RedirectResponse
    {
        $db = db_connect();
        $data = $this->validatedTarget(true);
        if (isset($data['error'])) {
            return redirect()->back()->withInput()->with('error', $data['error']);
        }
        $label = trim((string) $this->request->getPost('label'));
        if ($label === '' || mb_strlen($label) > 120) {
            return redirect()->back()->withInput()->with('error', 'Nama menu wajib diisi, maksimal 120 karakter.');
        }
        $current = $id ? $db->table('navigation_menus')->where('id', $id)->where('deleted_at', null)->get()->getRowArray() : null;
        if ($id && ! $current) {
            return redirect()->to(site_url('admin/navigation'))->with('error', 'Menu tidak ditemukan.');
        }
        $payload = $data + ['label' => $label, 'status' => $this->statusInput(), 'updated_by' => (int) session()->get('auth_user_id')];
        if ($id) {
            $db->table('navigation_menus')->where('id', $id)->update($payload);
        } else {
            $payload['created_by'] = (int) session()->get('auth_user_id');
            $payload['sort_order'] = (int) $db->table('navigation_menus')->where('deleted_at', null)->countAllResults();
            $db->table('navigation_menus')->insert($payload);
            $id = (int) $db->insertID();
        }
        (new AuditLogger())->record($current ? 'navigation.menu_updated' : 'navigation.menu_created', 'navigation_menu', $id, $current ? 'Menu navigasi diperbarui.' : 'Menu navigasi dibuat.', ['label' => $label]);
        return redirect()->to(site_url('admin/navigation'))->with('success', 'Menu berhasil disimpan.');
    }

    public function saveSubmenu(?int $id = null): RedirectResponse
    {
        $db = db_connect();
        $data = $this->validatedTarget(false);
        if (isset($data['error'])) {
            return redirect()->back()->withInput()->with('error', $data['error']);
        }
        $label = trim((string) $this->request->getPost('label'));
        $menuId = (int) $this->request->getPost('menu_id');
        if ($label === '' || mb_strlen($label) > 120) {
            return redirect()->back()->withInput()->with('error', 'Nama submenu wajib diisi, maksimal 120 karakter.');
        }
        if (! $db->table('navigation_menus')->where('id', $menuId)->where('deleted_at', null)->countAllResults()) {
            return redirect()->back()->withInput()->with('error', 'Menu induk tidak valid.');
        }
        $current = $id ? $db->table('navigation_submenus')->where('id', $id)->where('deleted_at', null)->get()->getRowArray() : null;
        if ($id && ! $current) {
            return redirect()->to(site_url('admin/navigation'))->with('error', 'Submenu tidak ditemukan.');
        }
        $payload = $data + ['menu_id' => $menuId, 'label' => $label, 'status' => $this->statusInput(), 'updated_by' => (int) session()->get('auth_user_id')];
        if ($id) {
            $db->table('navigation_submenus')->where('id', $id)->update($payload);
        } else {
            $payload['created_by'] = (int) session()->get('auth_user_id');
            $payload['sort_order'] = (int) $db->table('navigation_submenus')->where('menu_id', $menuId)->where('deleted_at', null)->countAllResults();
            $db->table('navigation_submenus')->insert($payload);
            $id = (int) $db->insertID();
        }
        (new AuditLogger())->record($current ? 'navigation.submenu_updated' : 'navigation.submenu_created', 'navigation_submenu', $id, $current ? 'Submenu diperbarui.' : 'Submenu dibuat.', ['label' => $label, 'menu_id' => $menuId]);
        return redirect()->to(site_url('admin/navigation'))->with('success', 'Submenu berhasil disimpan.');
    }

    public function saveTree(): RedirectResponse
    {
        $raw = (string) $this->request->getPost('tree_payload');
        $tree = json_decode($raw, true);
        if (! is_array($tree) || $tree === []) {
            return redirect()->to(site_url('admin/navigation'))->with('error', 'Susunan navigasi tidak valid atau kosong.');
        }

        $db = db_connect();
        $menus = $db->table('navigation_menus')->select('id')->where('deleted_at', null)->get()->getResultArray();
        $submenus = $db->table('navigation_submenus')->select('id,menu_id')->where('deleted_at', null)->get()->getResultArray();
        $expectedMenus = array_map('intval', array_column($menus, 'id'));
        $expectedSubmenus = [];
        foreach ($submenus as $row) $expectedSubmenus[(int) $row['id']] = (int) $row['menu_id'];

        $seenMenus = [];
        $seenSubmenus = [];
        foreach ($tree as $menuIndex => $node) {
            if (! is_array($node) || ! isset($node['id']) || ! is_array($node['submenus'] ?? null)) {
                return redirect()->to(site_url('admin/navigation'))->with('error', 'Struktur tree tidak lengkap.');
            }
            $menuId = filter_var($node['id'], FILTER_VALIDATE_INT);
            if (! $menuId || ! in_array((int) $menuId, $expectedMenus, true) || isset($seenMenus[(int) $menuId])) {
                return redirect()->to(site_url('admin/navigation'))->with('error', 'Menu duplikat atau tidak dikenal pada susunan baru.');
            }
            $seenMenus[(int) $menuId] = true;
            foreach ($node['submenus'] as $submenuIndex => $submenuId) {
                $validId = filter_var($submenuId, FILTER_VALIDATE_INT);
                if (! $validId || ! isset($expectedSubmenus[(int) $validId]) || $expectedSubmenus[(int) $validId] !== (int) $menuId || isset($seenSubmenus[(int) $validId])) {
                    return redirect()->to(site_url('admin/navigation'))->with('error', 'Submenu tidak valid atau ditempatkan pada induk yang salah.');
                }
                $seenSubmenus[(int) $validId] = true;
            }
        }

        if (count($seenMenus) !== count($expectedMenus) || count($seenSubmenus) !== count($expectedSubmenus)) {
            return redirect()->to(site_url('admin/navigation'))->with('error', 'Semua Menu dan Submenu aktif harus tetap ada dalam susunan baru.');
        }

        $db->transStart();
        foreach ($tree as $menuIndex => $node) {
            $menuId = (int) $node['id'];
            $db->table('navigation_menus')->where('id', $menuId)->update([
                'sort_order' => $menuIndex,
                'updated_by' => (int) session()->get('auth_user_id'),
            ]);
            foreach ($node['submenus'] as $submenuIndex => $submenuId) {
                $db->table('navigation_submenus')->where('id', (int) $submenuId)->update([
                    'menu_id' => $menuId,
                    'sort_order' => $submenuIndex,
                    'updated_by' => (int) session()->get('auth_user_id'),
                ]);
            }
        }
        $db->transComplete();
        if ($db->transStatus() === false) {
            return redirect()->to(site_url('admin/navigation'))->with('error', 'Susunan navigasi gagal disimpan. Data sebelumnya dipertahankan.');
        }

        (new AuditLogger())->record('navigation.tree_reordered', 'navigation_tree', null, 'Susunan Menu dan Submenu diperbarui.', [
            'menu_count' => count($seenMenus), 'submenu_count' => count($seenSubmenus),
        ]);
        return redirect()->to(site_url('admin/navigation'))->with('success', 'Susunan Menu dan Submenu berhasil disimpan.');
    }

    public function changeStatus(string $type, int $id): RedirectResponse
    {
        if (! in_array($type, ['menu', 'submenu'], true)) {
            return redirect()->to(site_url('admin/navigation'))->with('error', 'Jenis navigasi tidak valid.');
        }
        $table = $type === 'menu' ? 'navigation_menus' : 'navigation_submenus';
        $db = db_connect();
        $item = $db->table($table)->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $item) {
            return redirect()->to(site_url('admin/navigation'))->with('error', 'Item navigasi tidak ditemukan.');
        }
        $status = $item['status'] === 'active' ? 'inactive' : 'active';
        if ($type === 'menu' && $status === 'inactive') {
            // Children remain stored; public rendering will suppress them while the parent is inactive.
        }
        $db->table($table)->where('id', $id)->update(['status' => $status, 'updated_by' => (int) session()->get('auth_user_id')]);
        (new AuditLogger())->record('navigation.' . $type . '_status_changed', 'navigation_' . $type, $id, 'Status navigasi diubah.', ['status' => $status]);
        return redirect()->to(site_url('admin/navigation'))->with('success', 'Status navigasi diperbarui.');
    }

    public function delete(string $type, int $id): RedirectResponse
    {
        if (! in_array($type, ['menu', 'submenu'], true)) {
            return redirect()->to(site_url('admin/navigation'))->with('error', 'Jenis navigasi tidak valid.');
        }
        $db = db_connect();
        $table = $type === 'menu' ? 'navigation_menus' : 'navigation_submenus';
        $item = $db->table($table)->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $item) {
            return redirect()->to(site_url('admin/navigation'))->with('error', 'Item navigasi tidak ditemukan.');
        }
        if ($type === 'menu' && $db->table('navigation_submenus')->where('menu_id', $id)->where('deleted_at', null)->countAllResults()) {
            return redirect()->to(site_url('admin/navigation'))->with('error', 'Pindahkan atau Trash seluruh submenu sebelum memindahkan menu induk ke Trash.');
        }
        $db->table($table)->where('id', $id)->update(['deleted_at' => gmdate('Y-m-d H:i:s'), 'updated_by' => (int) session()->get('auth_user_id')]);
        (new AuditLogger())->record('navigation.' . $type . '_trashed', 'navigation_' . $type, $id, 'Item navigasi dipindahkan ke Trash.', ['label' => $item['label']]);
        return redirect()->to(site_url('admin/navigation'))->with('success', 'Item navigasi dipindahkan ke Trash.');
    }

    public function restore(string $type, int $id): RedirectResponse
    {
        if (! in_array($type, ['menu', 'submenu'], true)) {
            return redirect()->to(site_url('admin/navigation/trash'))->with('error', 'Jenis navigasi tidak valid.');
        }
        $db = db_connect();
        $table = $type === 'menu' ? 'navigation_menus' : 'navigation_submenus';
        $item = $db->table($table)->where('id', $id)->where('deleted_at IS NOT NULL', null, false)->get()->getRowArray();
        if (! $item) {
            return redirect()->to(site_url('admin/navigation/trash'))->with('error', 'Item Trash tidak ditemukan.');
        }
        if ($type === 'submenu' && ! $db->table('navigation_menus')->where('id', $item['menu_id'])->where('deleted_at', null)->countAllResults()) {
            return redirect()->to(site_url('admin/navigation/trash'))->with('error', 'Pulihkan menu induk sebelum memulihkan submenu.');
        }
        $db->table($table)->where('id', $id)->update(['deleted_at' => null, 'updated_by' => (int) session()->get('auth_user_id')]);
        (new AuditLogger())->record('navigation.' . $type . '_restored', 'navigation_' . $type, $id, 'Item navigasi dipulihkan dari Trash.', ['label' => $item['label']]);
        return redirect()->to(site_url('admin/navigation/trash'))->with('success', 'Item navigasi dipulihkan.');
    }

    public function reorder(string $type, int $id, string $direction): RedirectResponse
    {
        if (! in_array($type, ['menu', 'submenu'], true) || ! in_array($direction, ['up', 'down'], true)) {
            return redirect()->to(site_url('admin/navigation'))->with('error', 'Perintah urutan tidak valid.');
        }
        $db = db_connect();
        $table = $type === 'menu' ? 'navigation_menus' : 'navigation_submenus';
        $item = $db->table($table)->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $item) {
            return redirect()->to(site_url('admin/navigation'))->with('error', 'Item navigasi tidak ditemukan.');
        }
        $builder = $db->table($table)->where('deleted_at', null);
        if ($type === 'submenu') $builder->where('menu_id', $item['menu_id']);
        $siblings = $builder->orderBy('sort_order')->orderBy('id')->get()->getResultArray();
        $index = array_search($id, array_map(static fn ($row) => (int) $row['id'], $siblings), true);
        $target = $direction === 'up' ? $index - 1 : $index + 1;
        if ($index !== false && isset($siblings[$target])) {
            $db->transStart();
            $db->table($table)->where('id', $id)->update(['sort_order' => (int) $siblings[$target]['sort_order']]);
            $db->table($table)->where('id', $siblings[$target]['id'])->update(['sort_order' => (int) $item['sort_order']]);
            $db->transComplete();
        }
        (new AuditLogger())->record('navigation.' . $type . '_reordered', 'navigation_' . $type, $id, 'Urutan navigasi diubah.', ['direction' => $direction]);
        return redirect()->to(site_url('admin/navigation'))->with('success', 'Urutan navigasi diperbarui.');
    }

    private function validatedTarget(bool $allowNone): array
    {
        $type = (string) $this->request->getPost('target_type');
        $pageId = $this->request->getPost('page_id');
        $url = trim((string) $this->request->getPost('target_url'));
        if ($allowNone && $type === 'none') return ['target_type' => 'none', 'page_id' => null, 'target_url' => null];
        if (! in_array($type, $allowNone ? ['page', 'internal', 'external'] : ['page', 'internal', 'external'], true)) {
            return ['error' => 'Jenis tujuan tidak valid.'];
        }
        if ($type === 'page') {
            $page = db_connect()->table('pages')->where('id', (int) $pageId)->where('deleted_at', null)->get()->getRowArray();
            return $page ? ['target_type' => 'page', 'page_id' => (int) $pageId, 'target_url' => null] : ['error' => 'Pilih halaman yang tersedia.'];
        }
        if ($type === 'internal') {
            if ($url === '' || ! str_starts_with($url, '/') || str_starts_with($url, '//') || parse_url($url, PHP_URL_HOST) !== null || preg_match('/[\r\n]/', $url)) return ['error' => 'URL internal harus berupa path relatif origin, diawali satu garis miring.'];
        } elseif ($type === 'external') {
            if (! filter_var($url, FILTER_VALIDATE_URL) || strtolower((string) parse_url($url, PHP_URL_SCHEME)) !== 'https' || ! parse_url($url, PHP_URL_HOST)) return ['error' => 'URL eksternal wajib berupa alamat HTTPS yang valid.'];
        }
        return ['target_type' => $type, 'page_id' => null, 'target_url' => $url];
    }

    private function statusInput(): string
    {
        return $this->request->getPost('status') === 'inactive' ? 'inactive' : 'active';
    }
}
