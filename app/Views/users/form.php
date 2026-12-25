<section class="admin-module">
<h1><?= $user ? 'Ubah Pengguna' : 'Tambah Pengguna' ?></h1><p><?= $user ? 'Kosongkan kata sandi jika tidak ingin menggantinya.' : 'Buat akun pengelola baru. Kata sandi awal wajib diisi.' ?></p>
<?php if ($message = session()->getFlashdata('error')): ?><p class="error"><?= esc($message) ?></p><?php endif; ?>
<form method="post" action="<?= $user ? site_url('admin/users/' . $user['id']) : site_url('admin/users') ?>"><?= csrf_field() ?>
<div class="grid"><div><label for="display_name">Nama tampilan</label><input id="display_name" name="display_name" maxlength="160" required value="<?= esc(old('display_name', $user['display_name'] ?? '')) ?>"></div><div><label for="username">Username</label><input id="username" name="username" maxlength="80" required pattern="[A-Za-z0-9._-]{3,80}" value="<?= esc(old('username', $user['username'] ?? '')) ?>"></div></div>
<label for="email">Email (opsional)</label><input id="email" name="email" type="email" maxlength="190" value="<?= esc(old('email', $user['email'] ?? '')) ?>">
<label for="password"><?= $user ? 'Kata sandi baru (opsional)' : 'Kata sandi awal' ?></label><input id="password" name="password" type="password" minlength="12" autocomplete="new-password" <?= $user ? '' : 'required' ?>><small>Minimal 12 karakter. Kata sandi tidak ditampilkan kembali.</small>
<label for="role_code">Role</label><select id="role_code" name="role_code" required><?php foreach ($roles as $role): ?><option value="<?= esc($role['code']) ?>" <?= old('role_code', $user['role_code'] ?? 'pengelola_konten') === $role['code'] ? 'selected' : '' ?>><?= esc($role['name']) ?></option><?php endforeach; ?></select>
<label class="check"><input type="checkbox" name="is_active" value="1" <?= (int) old('is_active', $user['is_active'] ?? 1) === 1 ? 'checked' : '' ?>> Akun aktif</label>
<div class="buttons"><button class="primary" type="submit">Simpan</button><a href="<?= site_url('admin/users') ?>">Batal</a></div></form>
</section>