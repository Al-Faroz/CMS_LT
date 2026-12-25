<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title>Manajemen Pengguna · CMS LT</title>
<style>
:root{font-family:Inter,ui-sans-serif,system-ui,sans-serif;color:#172033;background:#f3f6f8}*{box-sizing:border-box}body{margin:0;padding:28px}main{max-width:1120px;margin:30px auto;background:#fff;border:1px solid #dce6e2;border-radius:18px;padding:28px;box-shadow:0 18px 50px #163b2b0d}.head{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}h1{margin:0;font-size:1.8rem}.muted{color:#64748b}.actions{display:flex;gap:10px;flex-wrap:wrap}a,.btn{display:inline-block;text-decoration:none;border:1px solid #cbd5d1;border-radius:9px;padding:9px 13px;color:#183b2d;background:#fff;font:inherit}.primary{background:#176b4a;color:white;border-color:#176b4a}.notice{padding:12px 14px;border-radius:9px;background:#edf8f1;margin:16px 0}.error{background:#fff0f0;color:#9b2525}table{width:100%;border-collapse:collapse;margin-top:20px}th,td{text-align:left;padding:13px 10px;border-bottom:1px solid #e7ece9}th{font-size:.8rem;color:#64748b}.status{font-weight:650}.active{color:#176b4a}.inactive{color:#a13d3d}.small{font-size:.88rem}@media(max-width:700px){body{padding:10px}main{padding:17px;margin:10px auto;overflow-x:auto}table{min-width:700px}}
</style></head><body><main>
<div class="head"><div><p class="muted">LematTeles · CMS LT / Area Pengelola</p><h1>Manajemen Pengguna</h1><p class="muted">Kelola akun internal dan penetapan satu role untuk setiap akun.</p></div><div class="actions"><a href="<?= site_url('admin') ?>">Dashboard</a><a href="<?= site_url('admin/roles') ?>">Hak Akses</a><a class="primary" href="<?= site_url('admin/users/new') ?>">Tambah Pengguna</a></div></div>
<?php if ($message = session()->getFlashdata('success')): ?><p class="notice"><?= esc($message) ?></p><?php endif; ?>
<?php if ($message = session()->getFlashdata('error')): ?><p class="notice error"><?= esc($message) ?></p><?php endif; ?>
<table><thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Login terakhir (UTC)</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($users as $user): ?><tr><td><strong><?= esc($user['display_name']) ?></strong></td><td><?= esc($user['username']) ?></td><td><?= esc($user['email'] ?? '—') ?></td><td><?= esc($user['role_name'] ?? 'Belum ada role') ?></td><td class="status <?= (int) $user['is_active'] === 1 ? 'active' : 'inactive' ?>"><?= (int) $user['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?></td><td class="small"><?= esc($user['last_login_at'] ?? 'Belum pernah') ?></td><td><a href="<?= site_url('admin/users/' . $user['id'] . '/edit') ?>">Ubah</a></td></tr><?php endforeach; ?>
<?php if ($users === []): ?><tr><td colspan="7" class="muted">Belum ada akun.</td></tr><?php endif; ?>
</tbody></table>
<p class="muted small">Akun yang dinonaktifkan tidak dapat login. Akun tidak dihapus permanen dari modul ini.</p>
</main></body></html>
