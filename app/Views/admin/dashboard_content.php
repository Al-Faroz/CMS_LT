<style>
.dashboard-intro{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:24px}.dashboard-intro h1{font-size:1.85rem;margin:0 0 7px}.dashboard-intro p{margin:0;color:#6b7b72;line-height:1.55}.dashboard-date{font-size:.82rem;color:#7a8a81}.dashboard-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:22px}.metric{background:#fff;border:1px solid #e1e9e4;border-radius:13px;padding:18px 19px;min-width:0}.metric-label{font-size:.83rem;color:#6c7c73}.metric-value{font-size:2rem;line-height:1.2;font-weight:750;letter-spacing:-.05em;margin:9px 0 5px;color:#173c2e}.metric-note{font-size:.77rem;color:#829087}.dashboard-columns{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(300px,.8fr);gap:16px}.panel{background:#fff;border:1px solid #e1e9e4;border-radius:13px;padding:19px;min-width:0}.panel-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px}.panel h2{font-size:1.05rem;margin:0}.panel-link{font-size:.84rem;color:#176b4a;text-decoration:none;font-weight:650}.quick-links{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.quick-link{display:flex;align-items:center;gap:11px;border:1px solid #e4ebe6;border-radius:10px;padding:13px;text-decoration:none;color:#1b3428;min-height:62px}.quick-link:hover{border-color:#9bc8ae;background:#f7fbf8}.quick-icon{width:34px;height:34px;border-radius:9px;background:#eaf5ee;color:#176b4a;display:grid;place-items:center;font-weight:750}.quick-link strong{display:block;font-size:.87rem}.quick-link small{display:block;color:#7b8a81;font-size:.75rem;margin-top:3px}.data-list{display:grid}.data-row{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #edf1ee}.data-row:last-child{border-bottom:0}.data-row strong{display:block;font-size:.88rem;overflow-wrap:anywhere}.data-row small{display:block;color:#839087;font-size:.76rem;margin-top:4px}.pill{font-size:.72rem;font-weight:700;border-radius:30px;padding:5px 9px;white-space:nowrap;background:#f0f3f1;color:#627168}.pill.published{background:#eaf6ee;color:#176b4a}.empty-state{padding:23px 12px;text-align:center;color:#78877e;font-size:.88rem;line-height:1.6}.setup-note{border:1px solid #ead7a8;background:#fff9ec;color:#73551e;padding:13px 15px;border-radius:10px;margin:0 0 18px;font-size:.87rem;line-height:1.55}.activity-summary{font-size:.83rem;color:#46584d;line-height:1.45}.activity-time{font-size:.73rem;color:#8a968f;margin-top:4px}.dashboard-footer{margin-top:18px;color:#8a968f;font-size:.76rem}
@media(max-width:1050px){.dashboard-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.dashboard-columns{grid-template-columns:1fr}}
@media(max-width:560px){.dashboard-grid{gap:9px}.metric{padding:14px}.metric-value{font-size:1.65rem}.quick-links{grid-template-columns:1fr}.panel{padding:15px}.dashboard-intro h1{font-size:1.55rem}}
</style>
<section class="dashboard-intro">
<div><h1>Dashboard</h1><p>Ringkasan aktivitas dan akses cepat pengelolaan website.</p></div>
<div class="dashboard-date">Selamat datang, <?= esc($dashboardDisplayName ?? '') ?>.</div>
</section>
<?php if ($canViewPages && ! $pagesTableReady): ?>
<div class="setup-note">Tabel halaman belum tersedia. Jalankan <code>database/sql/003_pages_schema.sql</code> pada database CMS LT untuk mengaktifkan ringkasan halaman.</div>
<?php endif; ?>
<div class="dashboard-grid">
<?php if ($canViewPages): ?>
<div class="metric"><div class="metric-label">Total Halaman</div><div class="metric-value"><?= $stats['pages_total'] === null ? '—' : number_format((int) $stats['pages_total']) ?></div><div class="metric-note">Halaman aktif, tidak termasuk Trash</div></div>
<div class="metric"><div class="metric-label">Draft</div><div class="metric-value"><?= $stats['pages_draft'] === null ? '—' : number_format((int) $stats['pages_draft']) ?></div><div class="metric-note">Belum diterbitkan</div></div>
<div class="metric"><div class="metric-label">Terbit</div><div class="metric-value"><?= $stats['pages_published'] === null ? '—' : number_format((int) $stats['pages_published']) ?></div><div class="metric-note">Halaman berstatus publikasi</div></div>
<?php endif; ?>
<?php if ($canViewUsers): ?><div class="metric"><div class="metric-label">Pengguna Aktif</div><div class="metric-value"><?= $stats['users_active'] === null ? '—' : number_format((int) $stats['users_active']) ?></div><div class="metric-note">Akun internal aktif</div></div><?php endif; ?>
</div>
<div class="dashboard-columns">
<section class="panel">
<div class="panel-head"><h2>Akses Cepat</h2></div>
<div class="quick-links">
<?php if (in_array('pages.create', $permissionCodes ?? [], true)): ?><a class="quick-link" href="<?= site_url('admin/pages/new') ?>"><span class="quick-icon" aria-hidden="true">＋</span><span><strong>Buat Halaman</strong><small>Mulai halaman baru</small></span></a><?php endif; ?>
<?php if ($canViewPages): ?><a class="quick-link" href="<?= site_url('admin/pages') ?>"><span class="quick-icon" aria-hidden="true">▤</span><span><strong>Manajemen Halaman</strong><small>Buat dan kelola halaman</small></span></a><?php endif; ?>
<?php if ($canViewUsers): ?><a class="quick-link" href="<?= site_url('admin/users') ?>"><span class="quick-icon" aria-hidden="true">♙</span><span><strong>Manajemen Pengguna</strong><small>Kelola akun internal</small></span></a><?php endif; ?>
<?php if (in_array('roles.manage', $permissionCodes ?? [], true)): ?><a class="quick-link" href="<?= site_url('admin/roles') ?>"><span class="quick-icon" aria-hidden="true">⚿</span><span><strong>Hak Akses</strong><small>Atur permission role</small></span></a><?php endif; ?>
<?php if ($canViewAudit): ?><a class="quick-link" href="<?= site_url('admin/audit') ?>"><span class="quick-icon" aria-hidden="true">◷</span><span><strong>Audit Log</strong><small>Lihat riwayat aktivitas</small></span></a><?php endif; ?>
<?php if (in_array('settings.manage', $permissionCodes ?? [], true)): ?><a class="quick-link" href="<?= site_url('admin/settings') ?>"><span class="quick-icon" aria-hidden="true">⚙</span><span><strong>Pengaturan Sistem</strong><small>Konfigurasi CMS</small></span></a><?php endif; ?>
</div>
<?php if (count(array_intersect(['pages.view', 'accounts.view', 'roles.manage', 'audit.view', 'settings.manage'], $permissionCodes ?? [])) === 0): ?><div class="empty-state">Belum ada modul yang dapat ditampilkan untuk akun ini.</div><?php endif; ?>
</section>
<section class="panel">
<div class="panel-head"><h2>Halaman Terakhir Diperbarui</h2><?php if ($canViewPages): ?><a class="panel-link" href="<?= site_url('admin/pages') ?>">Semua halaman</a><?php endif; ?></div>
<?php if (! $canViewPages): ?><div class="empty-state">Akses daftar halaman tidak tersedia untuk akun ini.</div>
<?php elseif (! $pagesTableReady): ?><div class="empty-state">Data halaman belum dapat ditampilkan karena tabel belum tersedia.</div>
<?php elseif ($recentPages === []): ?><div class="empty-state">Belum ada halaman. Halaman yang dibuat akan muncul di sini.</div>
<?php else: ?><div class="data-list"><?php foreach ($recentPages as $page): ?><div class="data-row"><div><strong><?= esc($page['title']) ?></strong><small>/<?= esc($page['slug']) ?> · <?= esc($page['updated_at']) ?></small></div><span class="pill <?= $page['status'] === 'published' ? 'published' : '' ?>"><?= $page['status'] === 'published' ? 'Terbit' : 'Draft' ?></span></div><?php endforeach; ?></div><?php endif; ?>
</section>
<section class="panel">
<div class="panel-head"><h2>Aktivitas Terbaru</h2><?php if ($canViewAudit): ?><a class="panel-link" href="<?= site_url('admin/audit') ?>">Audit Log</a><?php endif; ?></div>
<?php if (! $canViewAudit): ?><div class="empty-state">Riwayat administratif hanya tersedia bagi akun dengan permission Audit Log.</div>
<?php elseif (! $auditTableReady): ?><div class="empty-state">Tabel Audit Log belum tersedia.</div>
<?php elseif ($recentActivity === []): ?><div class="empty-state">Belum ada aktivitas yang tercatat.</div>
<?php else: ?><div class="data-list"><?php foreach ($recentActivity as $activity): ?><div class="data-row"><div><div class="activity-summary"><?= esc($activity['summary']) ?></div><small><?= esc($activity['actor_username']) ?> · <?= esc($activity['event_code']) ?></small><div class="activity-time"><?= esc($activity['created_at']) ?> UTC</div></div></div><?php endforeach; ?></div><?php endif; ?>
</section>
</div>
<p class="dashboard-footer">Ringkasan ditampilkan dari data yang tersimpan di database CMS LT.</p>
