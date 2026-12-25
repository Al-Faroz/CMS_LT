<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title>Pengaturan Sistem · CMS LT</title>
<style>
:root{font-family:Inter,ui-sans-serif,system-ui,sans-serif;color:#172033;background:#f3f6f8}*{box-sizing:border-box}body{margin:0;padding:28px}main{max-width:900px;margin:30px auto;background:#fff;border:1px solid #dce6e2;border-radius:18px;padding:28px;box-shadow:0 18px 50px #163b2b0d}.head{display:flex;justify-content:space-between;gap:14px;align-items:center;flex-wrap:wrap}h1{margin:0}.muted{color:#64748b;line-height:1.6}.panel{border:1px solid #e2e8e5;border-radius:12px;padding:20px;margin-top:22px}label{display:block;font-weight:650;margin:16px 0 8px}input[type=password]{width:100%;max-width:620px;padding:12px;border:1px solid #cbd5d1;border-radius:8px;font:inherit}button,a{display:inline-block;text-decoration:none;border:1px solid #cbd5d1;border-radius:9px;padding:10px 14px;color:#183b2d;background:#fff;font:inherit;cursor:pointer}.primary{background:#176b4a;color:#fff;border-color:#176b4a}.notice{padding:12px 14px;border-radius:9px;background:#edf8f1;margin:16px 0}.error{background:#fff0f0;color:#9b2525}.status{font-weight:700;color:#176b4a}.status.off{color:#9b5a16}.hint{font-size:.9rem;color:#64748b;max-width:720px}input[type=checkbox]{margin-right:8px}
</style></head><body><main>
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
</main></body></html>
