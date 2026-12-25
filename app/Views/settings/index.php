<section class="admin-module">
<div class="head"><div><p class="muted">LematTeles · CMS LT / Pengaturan Sistem</p><h1>Pengaturan Sistem</h1><p class="muted">Konfigurasi integrasi dan license key.</p></div><a href="<?= site_url('admin') ?>">Dashboard</a></div>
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
<input type="password" id="ckeditor_license_key" name="ckeditor_license_key" autocomplete="new-password" placeholder="<?= $configured ? 'Kosongkan jika tidak ingin mengganti key' : 'Tempel CKEditor production license key' ?>">
<p class="hint">Key yang disimpan tidak ditampilkan kembali. Masukkan key baru untuk mengganti key lama. Kosongkan untuk tidak mengubahnya; gunakan opsi hapus jika ingin menonaktifkan CKEditor.</p>
<label><input type="checkbox" name="clear_ckeditor_license_key" value="1"> Hapus license key yang tersimpan</label>
<p class="hint">License key diperlukan oleh browser CKEditor dan akan dikirim ke halaman Page Editor untuk validasi CKEditor. Jangan memasukkan key ini ke repository atau membagikannya.</p>
<button class="primary" type="submit">Simpan Pengaturan</button>
</form>
<?php endif; ?>
</section>
</section>