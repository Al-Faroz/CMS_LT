<section class="admin-module">
<div class="head"><div><p class="muted">LematTeles · CMS LT / Area Pengelola</p><h1>Manajemen Pengguna</h1><p class="muted">Kelola akun internal dan penetapan satu role untuk setiap akun.</p></div><div class="actions"><a href="<?= site_url('admin') ?>">Dashboard</a><a href="<?= site_url('admin/roles') ?>">Hak Akses</a><a class="primary" href="<?= site_url('admin/users/new') ?>">Tambah Pengguna</a></div></div>
<?php if ($message = session()->getFlashdata('success')): ?><p class="notice"><?= esc($message) ?></p><?php endif; ?>
<?php if ($message = session()->getFlashdata('error')): ?><p class="notice error"><?= esc($message) ?></p><?php endif; ?>
<table><thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Login terakhir (UTC)</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($users as $user): ?><tr><td><strong><?= esc($user['display_name']) ?></strong></td><td><?= esc($user['username']) ?></td><td><?= esc($user['email'] ?? '—') ?></td><td><?= esc($user['role_name'] ?? 'Belum ada role') ?></td><td class="status <?= (int) $user['is_active'] === 1 ? 'active' : 'inactive' ?>"><?= (int) $user['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?></td><td class="small"><?= esc($user['last_login_at'] ?? 'Belum pernah') ?></td><td><a href="<?= site_url('admin/users/' . $user['id'] . '/edit') ?>">Ubah</a></td></tr><?php endforeach; ?>
<?php if ($users === []): ?><tr><td colspan="7" class="muted">Belum ada akun.</td></tr><?php endif; ?>
</tbody></table>
<p class="muted small">Akun yang dinonaktifkan tidak dapat login. Akun tidak dihapus permanen dari modul ini.</p>
</section>