<section class="admin-module">
<div class="head"><div><p class="muted">LematTeles · CMS LT / Pengaturan Sistem</p><h1>Pengaturan Sistem</h1></div></div>
<?php if ($message = session()->getFlashdata('success')): ?><p class="notice"><?= esc($message) ?></p><?php endif; ?>
<?php if ($message = session()->getFlashdata('error')): ?><p class="notice error"><?= esc($message) ?></p><?php endif; ?>
<section class="panel">
<h2>CKEditor 5</h2>
<p>Status: <span class="status <?= $configured ? '' : 'off' ?>"><?= $configured ? 'License key tersimpan' : 'Belum dikonfigurasi' ?></span></p>
<?php if (! $schemaReady): ?>
<p class="notice error">Tabel pengaturan belum tersedia. Jalankan <code>database/sql/005_system_settings_schema.sql</code> pada database <code>cms_lt</code>.</p>
<?php else: ?>
<form method="post" action="<?= site_url('admin/settings/ckeditor') ?>">
<?= csrf_field() ?>
<label for="ckeditor_license_key">License key baru</label>
<input type="password" id="ckeditor_license_key" name="ckeditor_license_key" autocomplete="new-password" placeholder="Masukkan license key">
<p class="hint">Masukkan key baru untuk mengganti. Kosongkan untuk mempertahankan key saat ini.</p>
<label><input type="checkbox" name="clear_ckeditor_license_key" value="1"> Hapus license key yang tersimpan</label>

<button class="primary" type="submit">Simpan Pengaturan</button>
</form>
<?php endif; ?>
</section>
</section>