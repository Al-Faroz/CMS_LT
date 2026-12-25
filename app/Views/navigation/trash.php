<section class="admin-module">
<div class="head"><div><h1>Trash Navigasi</h1></div><div class="actions"><a href="<?= site_url('admin/navigation') ?>">Kembali</a></div></div>
<?php if ($message = session()->getFlashdata('success')): ?><p class="notice"><?= esc($message) ?></p><?php endif; ?><?php if ($message = session()->getFlashdata('error')): ?><p class="notice error"><?= esc($message) ?></p><?php endif; ?>
<table><thead><tr><th>Jenis</th><th>Nama</th><th>Menu Induk</th><th>Dihapus</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($menus as $item): ?><tr><td>Menu</td><td><?= esc($item['label']) ?></td><td>—</td><td><?= esc($item['deleted_at']) ?></td><td><form method="post" action="<?= site_url('admin/navigation/menu/' . $item['id'] . '/restore') ?>"><?= csrf_field() ?><button type="submit">Pulihkan</button></form></td></tr><?php endforeach; ?>
<?php foreach ($submenus as $item): ?><tr><td>Submenu</td><td><?= esc($item['label']) ?></td><td>#<?= (int) $item['menu_id'] ?></td><td><?= esc($item['deleted_at']) ?></td><td><form method="post" action="<?= site_url('admin/navigation/submenu/' . $item['id'] . '/restore') ?>"><?= csrf_field() ?><button type="submit">Pulihkan</button></form></td></tr><?php endforeach; ?>
<?php if ($menus === [] && $submenus === []): ?><tr><td colspan="5" class="empty">Trash navigasi kosong.</td></tr><?php endif; ?>
</tbody></table></section>