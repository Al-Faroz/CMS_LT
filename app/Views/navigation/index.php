<?php $csrf = csrf_field(); ?>
<section class="admin-module navigation-module">
<div class="head"><div><h1>Navigation Manager</h1></div><div class="actions"><a href="<?= site_url('admin/navigation/trash') ?>">Trash</a><a href="<?= site_url('admin/navigation/new/menu') ?>" class="primary">Tambah Menu</a><a href="<?= site_url('admin/navigation/new/submenu') ?>">Tambah Submenu</a></div></div>
<?php if ($message = session()->getFlashdata('success')): ?><p class="notice"><?= esc($message) ?></p><?php endif; ?>
<?php if ($message = session()->getFlashdata('error')): ?><p class="notice error"><?= esc($message) ?></p><?php endif; ?>
<style>
.navigation-module .tree{display:grid;gap:12px}.navigation-module .menu-card{border:1px solid #e1e9e4;border-radius:12px;background:#fff;overflow:hidden}.navigation-module .menu-line,.navigation-module .submenu-line{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:13px 15px}.navigation-module .menu-line{background:#f8faf9}.navigation-module .submenu-list{display:grid;padding:0 0 0 28px;min-height:8px}.navigation-module .submenu-line{border-top:1px solid #edf1ee}.navigation-module .item-title{font-weight:700}.navigation-module .item-meta{font-size:.8rem;color:#7b8a81;margin-top:3px}.navigation-module .item-actions{display:flex;align-items:center;gap:6px;flex-wrap:wrap}.navigation-module .item-actions form{display:inline-flex;margin:0}.navigation-module .item-actions button,.navigation-module .item-actions a{min-height:34px;padding:6px 9px;font-size:.82rem}.navigation-module .state{font-size:.75rem;font-weight:700}.navigation-module .state.inactive{color:#a13d3d}.navigation-module .drag-handle{min-width:34px;width:34px;padding:5px;cursor:grab;touch-action:none}.navigation-module .drag-handle:active{cursor:grabbing}.navigation-module .sortable-ghost{opacity:.35;background:#e8f5ed}.navigation-module .sortable-chosen{box-shadow:0 8px 24px #173d2b20}.navigation-module .tree-toolbar{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin:0 0 14px}.navigation-module .tree-status{font-size:.82rem;color:#64756b}
@media(max-width:700px){.navigation-module .menu-line,.navigation-module .submenu-line{align-items:flex-start;flex-direction:column}.navigation-module .submenu-list{padding-left:14px}.navigation-module .tree-toolbar{align-items:flex-start;flex-direction:column}}
</style>
<?php if ($menus === []): ?><div class="empty">Belum ada Menu navigasi.</div><?php else: ?>
<form id="navigation-tree-form" method="post" action="<?= site_url('admin/navigation/tree') ?>">
<?= $csrf ?><input type="hidden" name="tree_payload" id="tree-payload">
<div class="tree-toolbar"><button class="primary" type="submit" id="save-tree">Simpan Susunan</button><span class="tree-status" id="tree-status" role="status" aria-live="polite">Gunakan pegangan untuk menggeser Menu atau Submenu. Tombol naik/turun tetap tersedia.</span></div>
</form>
<div class="tree" id="navigation-tree">
<?php foreach ($menus as $menu): ?>
<article class="menu-card" data-menu-id="<?= (int) $menu['id'] ?>">
<div class="menu-line"><div><div class="item-title"><button class="drag-handle menu-drag-handle" type="button" aria-label="Pegangan geser menu <?= esc($menu['label']) ?>" title="Geser menu">⠿</button> <?= esc($menu['label']) ?> <span class="state <?= $menu['status'] === 'active' ? 'active' : 'inactive' ?>"><?= $menu['status'] === 'active' ? 'Aktif' : 'Nonaktif' ?></span></div><div class="item-meta"><?= esc($menu['target_type'] === 'none' ? 'Menu induk tanpa tautan' : ($menu['target_type'] === 'page' ? 'Halaman #' . $menu['page_id'] : $menu['target_url'])) ?></div></div>
<div class="item-actions"><a href="<?= site_url('admin/navigation/menu/' . $menu['id'] . '/edit') ?>">Ubah</a><form method="post" action="<?= site_url('admin/navigation/menu/' . $menu['id'] . '/reorder/up') ?>"><?= csrf_field() ?><button type="submit" aria-label="Naikkan menu">↑</button></form><form method="post" action="<?= site_url('admin/navigation/menu/' . $menu['id'] . '/reorder/down') ?>"><?= csrf_field() ?><button type="submit" aria-label="Turunkan menu">↓</button></form><form method="post" action="<?= site_url('admin/navigation/menu/' . $menu['id'] . '/status') ?>"><?= csrf_field() ?><button type="submit"><?= $menu['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?></button></form><form method="post" action="<?= site_url('admin/navigation/menu/' . $menu['id'] . '/delete') ?>" onsubmit="return confirm('Pindahkan menu ke Trash? Pastikan submenu sudah dipindahkan atau dihapus.')"><?= csrf_field() ?><button type="submit">Trash</button></form></div></div>
<div class="submenu-list" data-menu-id="<?= (int) $menu['id'] ?>">
<?php foreach ($menu['submenus'] as $submenu): ?><div class="submenu-item" data-submenu-id="<?= (int) $submenu['id'] ?>"><div class="submenu-line"><div><div class="item-title"><button class="drag-handle submenu-drag-handle" type="button" aria-label="Pegangan geser submenu <?= esc($submenu['label']) ?>" title="Geser submenu">⠿</button> ↳ <?= esc($submenu['label']) ?> <span class="state <?= $submenu['status'] === 'active' ? 'active' : 'inactive' ?>"><?= $submenu['status'] === 'active' ? 'Aktif' : 'Nonaktif' ?></span></div><div class="item-meta"><?= esc($submenu['target_type'] === 'page' ? 'Halaman #' . $submenu['page_id'] : $submenu['target_url']) ?></div></div><div class="item-actions"><a href="<?= site_url('admin/navigation/submenu/' . $submenu['id'] . '/edit') ?>">Ubah</a><form method="post" action="<?= site_url('admin/navigation/submenu/' . $submenu['id'] . '/reorder/up') ?>"><?= csrf_field() ?><button type="submit" aria-label="Naikkan submenu">↑</button></form><form method="post" action="<?= site_url('admin/navigation/submenu/' . $submenu['id'] . '/reorder/down') ?>"><?= csrf_field() ?><button type="submit" aria-label="Turunkan submenu">↓</button></form><form method="post" action="<?= site_url('admin/navigation/submenu/' . $submenu['id'] . '/status') ?>"><?= csrf_field() ?><button type="submit"><?= $submenu['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?></button></form><form method="post" action="<?= site_url('admin/navigation/submenu/' . $submenu['id'] . '/delete') ?>" onsubmit="return confirm('Pindahkan submenu ke Trash?')"><?= csrf_field() ?><button type="submit">Trash</button></form></div></div></div><?php endforeach; ?>
</div></article>
<?php endforeach; ?></div>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script>
(() => {
 const tree=document.getElementById('navigation-tree'),form=document.getElementById('navigation-tree-form'),payload=document.getElementById('tree-payload'),save=document.getElementById('save-tree'),status=document.getElementById('tree-status');
 if(!tree||!form||!save)return;
 if(typeof window.Sortable!=='function'){status.textContent='Drag-and-drop tidak dapat dimuat. Tombol simpan tetap tersedia untuk mengirim susunan saat ini; gunakan tombol naik/turun atau Ubah untuk memindahkan submenu.';}
 const markChanged=()=>{status.textContent='Susunan berubah. Klik “Simpan Susunan” untuk menerapkan perubahan.';};
 if(typeof window.Sortable==='function'){
  new Sortable(tree,{animation:150,handle:'.menu-drag-handle',draggable:'.menu-card',ghostClass:'sortable-ghost',chosenClass:'sortable-chosen',onEnd:markChanged});
  tree.querySelectorAll('.submenu-list').forEach(list=>new Sortable(list,{group:{name:'navigation-submenus',pull:true,put:true},animation:150,handle:'.submenu-drag-handle',draggable:'.submenu-item',ghostClass:'sortable-ghost',chosenClass:'sortable-chosen',onEnd:markChanged}));
 }
 form.addEventListener('submit',event=>{
  const nodes=[...tree.querySelectorAll(':scope > .menu-card')].map(menu=>({id:Number(menu.dataset.menuId),submenus:[...menu.querySelectorAll(':scope > .submenu-list > .submenu-item')].map(item=>Number(item.dataset.submenuId))}));
  if(nodes.some(node=>!Number.isInteger(node.id)||node.submenus.some(id=>!Number.isInteger(id)))){event.preventDefault();status.textContent='Susunan tidak valid. Muat ulang halaman sebelum mencoba kembali.';return;}
  payload.value=JSON.stringify(nodes);save.disabled=true;status.textContent='Menyimpan susunan…';
 });
})();
</script>
<?php endif; ?>
</section>