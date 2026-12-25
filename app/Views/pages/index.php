<section class="admin-module">
<div class="head"><div><p class="muted">LematTeles · CMS LT / Area Pengelola</p><h1><?= $trash ? 'Trash Halaman' : 'Manajemen Halaman' ?></h1><p class="muted">Kelola metadata halaman secara terpisah dari Navigation Manager.</p></div><div class="actions"><a href="<?= site_url('admin') ?>">Dashboard</a><?php if (! $trash): ?><a href="<?= site_url('admin/pages/trash') ?>">Trash</a><a class="primary" href="<?= site_url('admin/pages/new') ?>">Tambah Halaman</a><?php else: ?><a href="<?= site_url('admin/pages') ?>">Kembali ke Halaman</a><?php endif; ?></div></div>
<?php if ($message = session()->getFlashdata('success')): ?><p class="notice"><?= esc($message) ?></p><?php endif; ?>
<?php if ($message = session()->getFlashdata('error')): ?><p class="notice error"><?= esc($message) ?></p><?php endif; ?>
<table><thead><tr><th>Judul</th><th>Slug</th><th>Status</th><th><?= $trash ? 'Dihapus' : 'Diperbarui' ?></th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($pages as $page): ?><tr><td><strong><?= esc($page['title']) ?></strong></td><td><code><?= esc($page['slug']) ?></code></td><td class="status <?= esc($page['status']) ?>"><?= $page['status'] === 'published' ? 'Terbit' : 'Draft' ?></td><td class="small"><?= esc($trash ? $page['deleted_at'] : $page['updated_at']) ?></td><td><div class="row-actions">
<?php if ($trash): ?><form class="inline" method="post" action="<?= site_url('admin/pages/' . $page['id'] . '/restore') ?>"><?= csrf_field() ?><button type="submit">Pulihkan</button></form>
<?php else: ?><a href="<?= site_url('admin/pages/' . $page['id'] . '/editor') ?>">Editor</a><a href="<?= site_url('admin/pages/' . $page['id'] . '/edit') ?>">Ubah</a>
<form class="inline" method="post" action="<?= site_url('admin/pages/' . $page['id'] . '/publish') ?>"><?= csrf_field() ?><button type="submit"><?= $page['status'] === 'published' ? 'Tarik' : 'Terbitkan' ?></button></form>
<?php if ($page['status'] === 'draft'): ?><form class="inline" method="post" action="<?= site_url('admin/pages/' . $page['id'] . '/delete') ?>"><?= csrf_field() ?><button type="submit">Trash</button></form><?php endif; ?><?php endif; ?>
</div></td></tr><?php endforeach; ?>
<?php if ($pages === []): ?><tr><td colspan="5" class="muted" style="text-align:center;padding:32px"><?= $trash ? 'Trash kosong.' : 'Belum ada halaman. Buat halaman pertama untuk memulai.' ?></td></tr><?php endif; ?>
</tbody></table>
</section>