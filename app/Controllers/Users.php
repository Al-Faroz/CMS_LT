<?php

namespace App\Controllers;

use App\Libraries\Identity\AuditLogger;
use App\Libraries\Identity\PermissionService;
use CodeIgniter\HTTP\RedirectResponse;

class Users extends BaseController
{
    public function index(): string
    {
        $users = db_connect()->table('users u')
            ->select('u.id, u.username, u.email, u.display_name, u.is_active, u.last_login_at, r.code AS role_code, r.name AS role_name')
            ->join('user_roles ur', 'ur.user_id = u.id', 'left')
            ->join('roles r', 'r.id = ur.role_id', 'left')
            ->orderBy('u.display_name', 'ASC')
            ->get()->getResultArray();

        return $this->renderAdmin('users/index', ['users' => $users], 'Manajemen Pengguna', 'users');
    }

    public function createForm(): string
    {
        return $this->renderAdmin('users/form', ['user' => null, 'roles' => $this->availableRoles()], 'Tambah Pengguna', 'users');
    }

    public function create(): RedirectResponse
    {
        $data = $this->validatedInput(true);
        if (isset($data['error'])) {
            return redirect()->back()->withInput()->with('error', $data['error']);
        }

        $db = db_connect();
        $duplicate = $db->table('users')->where('username', $data['username'])->countAllResults() > 0;
        if (! $duplicate && $data['email'] !== '') {
            $duplicate = $db->table('users')->where('email', $data['email'])->countAllResults() > 0;
        }
        if ($duplicate) {
            return redirect()->back()->withInput()->with('error', 'Username atau email sudah digunakan.');
        }
        $db->transStart();
        $db->table('users')->insert([
            'username' => $data['username'],
            'email' => $data['email'] !== '' ? $data['email'] : null,
            'display_name' => $data['display_name'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'is_active' => $data['is_active'],
        ]);
        $userId = (int) $db->insertID();
        $role = $db->table('roles')->select('id')->where('code', $data['role_code'])->get()->getRowArray();
        if (! $role) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Role tidak valid.');
        }
        $db->table('user_roles')->insert([
            'user_id' => $userId,
            'role_id' => (int) $role['id'],
            'assigned_by' => (int) session()->get('auth_user_id'),
        ]);
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Akun gagal disimpan. Periksa username/email agar tidak duplikat.');
        }

        (new AuditLogger())->record('account.created', 'user', $userId, 'Akun baru dibuat.', [
            'username' => $data['username'],
            'role_code' => $data['role_code'],
            'is_active' => $data['is_active'],
        ]);

        return redirect()->to(site_url('admin/users'))->with('success', 'Akun berhasil dibuat.');
    }

    public function edit(int $id): RedirectResponse|string
    {
        $user = db_connect()->table('users u')
            ->select('u.id, u.username, u.email, u.display_name, u.is_active, r.code AS role_code')
            ->join('user_roles ur', 'ur.user_id = u.id')
            ->join('roles r', 'r.id = ur.role_id')
            ->where('u.id', $id)->get()->getRowArray();

        if (! $user) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Akun tidak ditemukan.');
        }

        return $this->renderAdmin('users/form', ['user' => $user, 'roles' => $this->availableRoles()], 'Ubah Pengguna', 'users');
    }

    public function update(int $id): RedirectResponse
    {
        $data = $this->validatedInput(false);
        if (isset($data['error'])) {
            return redirect()->back()->withInput()->with('error', $data['error']);
        }

        $db = db_connect();
        $current = $db->table('users u')
            ->select('u.id, u.username, u.email, u.display_name, u.is_active, r.code AS role_code')
            ->join('user_roles ur', 'ur.user_id = u.id')
            ->join('roles r', 'r.id = ur.role_id')
            ->where('u.id', $id)->get()->getRowArray();

        if (! $current) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Akun tidak ditemukan.');
        }

        $self = $id === (int) session()->get('auth_user_id');
        if ($data['is_active'] !== (int) $current['is_active']
            && ! (new PermissionService())->allows((int) session()->get('auth_user_id'), 'accounts.disable')) {
            return redirect()->back()->withInput()->with('error', 'Anda tidak memiliki permission untuk mengubah status akun.');
        }
        if ($self && ($data['role_code'] !== $current['role_code'] || $data['is_active'] !== 1)) {
            return redirect()->back()->withInput()->with('error', 'Role dan status akun yang sedang digunakan tidak dapat diubah dari halaman ini.');
        }

        if ($current['role_code'] === 'administrator_sistem' && ($data['role_code'] !== 'administrator_sistem' || $data['is_active'] !== 1)) {
            $admins = $db->table('users u')
                ->join('user_roles ur', 'ur.user_id = u.id')
                ->join('roles r', 'r.id = ur.role_id')
                ->where('r.code', 'administrator_sistem')->where('u.is_active', 1)->countAllResults();
            if ($admins <= 1) {
                return redirect()->back()->withInput()->with('error', 'Administrator Sistem aktif terakhir tidak boleh dinonaktifkan atau diturunkan rolenya.');
            }
        }

        $duplicate = $db->table('users')->where('username', $data['username'])->where('id !=', $id)->countAllResults() > 0;
        if (! $duplicate && $data['email'] !== '') {
            $duplicate = $db->table('users')->where('email', $data['email'])->where('id !=', $id)->countAllResults() > 0;
        }
        if ($duplicate) {
            return redirect()->back()->withInput()->with('error', 'Username atau email sudah digunakan akun lain.');
        }

        $passwordChanged = $data['password'] !== '';
        $db->transStart();
        $update = [
            'username' => $data['username'],
            'email' => $data['email'] !== '' ? $data['email'] : null,
            'display_name' => $data['display_name'],
            'is_active' => $data['is_active'],
        ];
        if ($data['password'] !== '') {
            $update['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $db->table('users')->where('id', $id)->update($update);

        $role = $db->table('roles')->select('id')->where('code', $data['role_code'])->get()->getRowArray();
        if (! $role) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Role tidak valid.');
        }
        $db->table('user_roles')->where('user_id', $id)->delete();
        $db->table('user_roles')->insert([
            'user_id' => $id,
            'role_id' => (int) $role['id'],
            'assigned_by' => (int) session()->get('auth_user_id'),
        ]);
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Perubahan akun gagal disimpan. Periksa username/email agar tidak duplikat.');
        }

        $changes = [
            'username_changed' => $current['username'] !== $data['username'],
            'email_changed' => (string) ($current['email'] ?? '') !== $data['email'],
            'display_name_changed' => $current['display_name'] !== $data['display_name'],
            'role_before' => $current['role_code'],
            'role_after' => $data['role_code'],
            'status_before' => (int) $current['is_active'],
            'status_after' => $data['is_active'],
            'password_changed' => $passwordChanged,
        ];
        (new AuditLogger())->record('account.updated', 'user', $id, 'Data akun diperbarui.', $changes);

        if ((int) $current['is_active'] !== $data['is_active']) {
            (new AuditLogger())->record($data['is_active'] === 1 ? 'account.activated' : 'account.deactivated', 'user', $id,
                $data['is_active'] === 1 ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.', ['username' => $data['username']]);
        }
        if ($current['role_code'] !== $data['role_code']) {
            (new AuditLogger())->record('account.role_changed', 'user', $id, 'Role akun diubah.', [
                'role_before' => $current['role_code'], 'role_after' => $data['role_code'],
            ]);
        }

        return redirect()->to(site_url('admin/users'))->with('success', 'Akun berhasil diperbarui.');
    }

    public function roles(): string
    {
        $db = db_connect();
        $roles = $db->table('roles')->orderBy('id')->get()->getResultArray();
        $permissions = $db->table('permissions')->orderBy('resource')->orderBy('action')->get()->getResultArray();
        $assigned = $db->table('role_permissions')->get()->getResultArray();
        $matrix = [];
        foreach ($assigned as $item) {
            $matrix[(int) $item['role_id']][(int) $item['permission_id']] = true;
        }

        return $this->renderAdmin('users/roles', [
            'roles' => $roles,
            'permissions' => $permissions,
            'matrix' => $matrix,
        ], 'Hak Akses', 'roles');
    }

    public function saveRolePermissions(int $roleId): RedirectResponse
    {
        $db = db_connect();
        $role = $db->table('roles')->where('id', $roleId)->get()->getRowArray();
        if (! $role) {
            return redirect()->to(site_url('admin/roles'))->with('error', 'Role tidak ditemukan.');
        }
        if ($role['code'] === 'administrator_sistem') {
            return redirect()->to(site_url('admin/roles'))->with('error', 'Hak Administrator Sistem dikunci agar akses administratif tidak terkunci.');
        }

        $submitted = $this->request->getPost('permissions');
        $submitted = is_array($submitted) ? array_values(array_unique(array_map('intval', $submitted))) : [];
        $allowedCodes = [
            'dashboard.view',
            'pages.view', 'pages.create', 'pages.update', 'pages.delete', 'pages.restore', 'pages.preview', 'pages.publish',
            'navigation.view', 'navigation.create', 'navigation.update', 'navigation.delete', 'navigation.restore', 'navigation.reorder',
            'page_blocks.view', 'page_blocks.create', 'page_blocks.update', 'page_blocks.delete', 'page_blocks.reorder',
            'objects.view', 'objects.create', 'objects.update', 'objects.delete', 'objects.restore', 'objects.preview',
            'media.view', 'media.create', 'media.update', 'media.delete', 'media.restore',
        ];
        $valid = $db->table('permissions')->select('id')->whereIn('code', $allowedCodes)->get()->getResultArray();
        $validIds = array_map(static fn ($row) => (int) $row['id'], $valid);
        foreach ($submitted as $permissionId) {
            if (! in_array($permissionId, $validIds, true)) {
                return redirect()->back()->with('error', 'Permission tersebut tidak dapat diberikan kepada Pengelola Konten.');
            }
        }

        $beforeIds = $db->table('role_permissions')->select('permission_id')->where('role_id', $roleId)->get()->getResultArray();
        $beforeIds = array_map(static fn ($row) => (int) $row['permission_id'], $beforeIds);
        $db->transStart();
        $db->table('role_permissions')->where('role_id', $roleId)->delete();
        foreach ($submitted as $permissionId) {
            $db->table('role_permissions')->insert(['role_id' => $roleId, 'permission_id' => $permissionId]);
        }
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Hak akses gagal disimpan.');
        }

        (new AuditLogger())->record('role.permissions_updated', 'role', $roleId, 'Daftar permission role diperbarui.', [
            'permission_ids_before' => $beforeIds,
            'permission_ids_after' => $submitted,
        ]);

        return redirect()->to(site_url('admin/roles'))->with('success', 'Hak akses role berhasil diperbarui.');
    }

    private function availableRoles(): array
    {
        return db_connect()->table('roles')->select('code, name')->orderBy('id')->get()->getResultArray();
    }

    private function validatedInput(bool $passwordRequired): array
    {
        $username = trim((string) $this->request->getPost('username'));
        $email = trim((string) $this->request->getPost('email'));
        $displayName = trim((string) $this->request->getPost('display_name'));
        $password = (string) $this->request->getPost('password');
        $roleCode = (string) $this->request->getPost('role_code');
        $isActive = $this->request->getPost('is_active') === '1' ? 1 : 0;

        if (! preg_match('/^[A-Za-z0-9._-]{3,80}$/', $username)) {
            return ['error' => 'Username harus 3–80 karakter: huruf, angka, titik, garis bawah, atau tanda hubung.'];
        }
        if ($displayName === '' || mb_strlen($displayName) > 160) {
            return ['error' => 'Nama tampilan wajib diisi dan maksimal 160 karakter.'];
        }
        if ($email !== '' && (! filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190)) {
            return ['error' => 'Format email tidak valid.'];
        }
        if (($passwordRequired && mb_strlen($password) < 12) || (! $passwordRequired && $password !== '' && mb_strlen($password) < 12)) {
            return ['error' => 'Kata sandi minimal 12 karakter.'];
        }
        if (! in_array($roleCode, ['administrator_sistem', 'pengelola_konten'], true)) {
            return ['error' => 'Role tidak valid.'];
        }

        return compact('username', 'email', 'displayName', 'password', 'roleCode', 'isActive') + [
            'display_name' => $displayName,
            'role_code' => $roleCode,
            'is_active' => $isActive,
        ];
    }
}
