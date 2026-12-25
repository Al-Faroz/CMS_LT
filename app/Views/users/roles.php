<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Hak Akses · CMS LT</title>
<style>
:root{font-family:Inter,ui-sans-serif,system-ui,sans-serif;color:#172033;background:#f3f6f8}*{box-sizing:border-box}body{margin:0;padding:24px}main{max-width:1100px;margin:25px auto;background:#fff;border:1px solid #dce6e2;border-radius:18px;padding:28px;box-shadow:0 18px 50px #163b2b0d}.head{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap}h1{margin:0}p{color:#64748b;line-height:1.6}.actions{display:flex;gap:9px}a,button{padding:9px 13px;border:1px solid #cbd5d1;border-radius:9px;background:white;color:#183b2d;text-decoration:none;font:inherit}.notice{padding:12px;border-radius:8px;background:#edf8f1}.error{background:#fff0f0;color:#9b2525}.role{border:1px solid #e1e9e4;border-radius:12px;padding:18px;margin-top:18px}.role h2{margin:0}.muted{color:#64748b}.matrix{display:grid;grid-template-columns:repeat(3,minmax(180px,1fr));gap:9px;margin:16px 0}.permission{display:flex;gap:8px;align-items:flex-start;padding:9px;border:1px solid #e5ebe7;border-radius:8px;font-size:.9rem}.permission input{margin-top:3px}.locked{background:#f7f9f8;padding:12px;border-radius:8px}.primary{background:#176b4a;color:white;border-color:#176b4a}@media(max-width:700px){body{padding:10px}main{padding:16px}.matrix{grid-template-columns:1fr 1fr}}@media(max-width:450px){.matrix{grid-template-columns:1fr}}
</style></head><body><main>
<div class="head"><div><p>LematTeles · CMS LT / Area Pengelola</p><h1>Hak Akses</h1><p>Permission diterapkan di server pada setiap request, bukan hanya dengan menyembunyikan menu.</p></div><div class="actions"><a href="<?= site_url('admin') ?>">Dashboard</a><a href="<?= site_url('admin/users') ?>">Pengguna</a></div></div>
<?php if ($message = session()->getFlashdata('success')): ?><p class="notice"><?= esc($message) ?></p><?php endif; ?><?php if ($message = session()->getFlashdata('error')): ?><p class="notice error"><?= esc($message) ?></p><?php endif; ?>
<?php foreach ($roles as $role): ?><section class="role"><h2><?= esc($role['name']) ?></h2><p class="muted"><?= esc($role['description'] ?? '') ?></p>
<?php if ($role['code'] === 'administrator_sistem'): ?><div class="locked">Seluruh permission Administrator Sistem dikunci aktif untuk mencegah administrator kehilangan akses administratif.</div>
<?php else: ?><form method="post" action="<?= site_url('admin/roles/' . $role['id'] . '/permissions') ?>"><?= csrf_field() ?><div class="matrix"><?php
$editableCodes = [
    'dashboard.view',
    'pages.view', 'pages.create', 'pages.update', 'pages.delete', 'pages.restore', 'pages.preview', 'pages.publish',
    'navigation.view', 'navigation.create', 'navigation.update', 'navigation.delete', 'navigation.restore', 'navigation.reorder',
    'page_blocks.view', 'page_blocks.create', 'page_blocks.update', 'page_blocks.delete', 'page_blocks.reorder',
    'objects.view', 'objects.create', 'objects.update', 'objects.delete', 'objects.restore', 'objects.preview',
    'media.view', 'media.create', 'media.update', 'media.delete', 'media.restore',
];
?>
<?php foreach ($permissions as $permission): $editable = in_array($permission['code'], $editableCodes, true); ?><label class="permission"><input type="checkbox" name="permissions[]" value="<?= (int) $permission['id'] ?>" <?= isset($matrix[(int) $role['id']][(int) $permission['id']]) ? 'checked' : '' ?> <?= $editable ? '' : 'disabled' ?>><span><strong><?= esc($permission['code']) ?></strong><br><span class="muted"><?= esc($permission['description'] ?? '') ?><?= $editable ? '' : ' · Dibatasi untuk Administrator Sistem' ?></span></span></label><?php endforeach; ?></div><button class="primary" type="submit">Simpan Hak Akses</button></form><?php endif; ?>
</section><?php endforeach; ?>
</main></body></html>
