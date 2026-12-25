<section class="admin-module">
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
</section>