<style>
.dashboard-module .dashboard-intro{margin-bottom:22px}.dashboard-module .dashboard-intro h1{font-size:1.85rem;margin:0;letter-spacing:-.035em}.dashboard-module .dashboard-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:22px}.dashboard-module .metric{background:#fff;border:1px solid #e1e9e4;border-radius:13px;padding:18px 19px;min-width:0}.dashboard-module .metric-label{font-size:.83rem;color:#6c7c73}.dashboard-module .metric-value{font-size:2rem;line-height:1.2;font-weight:750;letter-spacing:-.05em;margin:9px 0 5px;color:#173c2e}.dashboard-module .dashboard-columns{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(320px,.85fr);align-items:start;gap:16px}.dashboard-module .dashboard-columns>.panel:last-child{grid-column:1/-1}.dashboard-module .dashboard-columns>.panel:nth-child(2){align-self:start}.dashboard-module .activity-list{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));column-gap:22px}.dashboard-module .activity-list .data-row{min-width:0;padding:14px 0}.dashboard-module .activity-list .activity-summary{font-weight:600;color:#30453a}.dashboard-module .activity-list .data-row small{overflow-wrap:anywhere}.dashboard-module .panel{background:#fff;border:1px solid #e1e9e4;border-radius:13px;padding:19px;min-width:0}.dashboard-module .panel-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px}.dashboard-module .panel h2{font-size:1.05rem;margin:0}.dashboard-module .panel-link{font-size:.84rem;color:#176b4a;text-decoration:none;font-weight:650}.dashboard-module .quick-links{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.dashboard-module .quick-link{display:flex;align-items:center;gap:11px;border:1px solid #e4ebe6;border-radius:10px;padding:13px;text-decoration:none;color:#1b3428;min-height:62px}.dashboard-module .quick-link:hover{border-color:#9bc8ae;background:#f7fbf8}.dashboard-module .quick-icon{width:34px;height:34px;border-radius:9px;background:#eaf5ee;color:#176b4a;display:grid;place-items:center;font-weight:750}.dashboard-module .quick-link strong{display:block;font-size:.87rem}.dashboard-module .data-list{display:grid}.dashboard-module .data-row{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #edf1ee}.dashboard-module .data-row:last-child{border-bottom:0}.dashboard-module .recent-page-meta{overflow-wrap:anywhere}.dashboard-module .data-row strong{display:block;font-size:.88rem;overflow-wrap:anywhere}.dashboard-module .data-row small{display:block;color:#839087;font-size:.76rem;margin-top:4px}.dashboard-module .pill{font-size:.72rem;font-weight:700;border-radius:30px;padding:5px 9px;white-space:nowrap;background:#f0f3f1;color:#627168}.dashboard-module .pill.published{background:#eaf6ee;color:#176b4a}.dashboard-module .empty-state{padding:23px 12px;text-align:center;color:#78877e;font-size:.88rem;line-height:1.6}.dashboard-module .setup-note{border:1px solid #ead7a8;background:#fff9ec;color:#73551e;padding:13px 15px;border-radius:10px;margin:0 0 18px;font-size:.87rem;line-height:1.55}.dashboard-module .activity-summary{font-size:.83rem;color:#46584d;line-height:1.45}.dashboard-module .activity-time{font-size:.73rem;color:#8a968f;margin-top:4px}.dashboard-footer{margin-top:18px;color:#8a968f;font-size:.76rem}
@media(max-width:1050px){.dashboard-module .dashboard-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.dashboard-module .dashboard-columns{grid-template-columns:1fr}.dashboard-module .dashboard-columns>.panel:last-child{grid-column:auto}.dashboard-module .activity-list{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.dashboard-module .activity-list{grid-template-columns:1fr}.dashboard-module .dashboard-grid{gap:9px}.dashboard-module .metric{padding:14px}.dashboard-module .metric-value{font-size:1.65rem}.dashboard-module .quick-links{grid-template-columns:1fr}.dashboard-module .panel{padding:15px}.dashboard-module .dashboard-intro h1{font-size:1.55rem}}
</style>
<section class="admin-module dashboard-module">
<div class="dashboard-intro"><h1>Dashboard</h1></div>
<?php if ($canViewPages && ! $pagesTableReady): ?>
<div class="setup-note">Tabel halaman belum tersedia. Jalankan <code>database/sql/003_pages_schema.sql</code> pada database CMS LT untuk mengaktifkan ringkasan halaman.</div>
<?php endif; ?>
<div class="dashboard-grid">
<?php if ($canViewPages): ?>
<div class="metric"><div class="metric-label">Total Halaman</div><div class="metric-value"><?= $stats['pages_total'] === null ? '—' : number_format((int) $stats['pages_total']) ?></div></div>
<div class="metric"><div class="metric-label">Draft</div><div class="metric-value"><?= $stats['pages_draft'] === null ? '—' : number_format((int) $stats['pages_draft']) ?></div></div>
<div class="metric"><div class="metric-label">Terbit</div><div class="metric-value"><?= $stats['pages_published'] === null ? '—' : number_format((int) $stats['pages_published']) ?></div></div>
<?php endif; ?>
<?php if ($canViewUsers): ?><div class="metric"><div class="metric-label">Pengguna Aktif</div><div class="metric-value"><?= $stats['users_active'] === null ? '—' : number_format((int) $stats['users_active']) ?></div></div><?php endif; ?>
</div>
<div class="dashboard-columns">
<section class="panel">
<div class="panel-head"><h2>Akses Cepat</h2></div>
<div class="quick-links">
<?php if (in_array('pages.create', $permissionCodes ?? [], true)): ?><a class="quick-link" href="<?= site_url('admin/pages/new') ?>"><span class="quick-icon" aria-hidden="true">＋</span><span><strong>Buat Halaman</strong></span></a><?php endif; ?>
<?php if ($canViewPages): ?><a class="quick-link" href="<?= site_url('admin/pages') ?>"><span class="quick-icon" aria-hidden="true">▤</span><span><strong>Manajemen Halaman</strong></span></a><?php endif; ?>
<?php if (in_array('navigation.view', $permissionCodes ?? [], true)): ?><a class="quick-link" href="<?= site_url('admin/navigation') ?>"><span class="quick-icon" aria-hidden="true">☷</span><span><strong>Navigation Manager</strong></span></a><?php endif; ?>
<?php if (in_array('objects.view', $permissionCodes ?? [], true)): ?><a class="quick-link" href="<?= site_url('admin/objects') ?>"><span class="quick-icon" aria-hidden="true">▦</span><span><strong>Object Library</strong></span></a><?php endif; ?>
<?php if ($canViewUsers): ?><a class="quick-link" href="<?= site_url('admin/users') ?>"><span class="quick-icon" aria-hidden="true">♙</span><span><strong>Manajemen Pengguna</strong></span></a><?php endif; ?>
<?php if (in_array('roles.manage', $permissionCodes ?? [], true)): ?><a class="quick-link" href="<?= site_url('admin/roles') ?>"><span class="quick-icon" aria-hidden="true">⚿</span><span><strong>Hak Akses</strong></span></a><?php endif; ?>
<?php if ($canViewAudit): ?><a class="quick-link" href="<?= site_url('admin/audit') ?>"><span class="quick-icon" aria-hidden="true">◷</span><span><strong>Audit Log</strong></span></a><?php endif; ?>
<?php if (in_array('settings.manage', $permissionCodes ?? [], true)): ?><a class="quick-link" href="<?= site_url('admin/settings') ?>"><span class="quick-icon" aria-hidden="true">⚙</span><span><strong>Pengaturan Sistem</strong></span></a><?php endif; ?>
</div>
<?php if (count(array_intersect(['pages.view', 'navigation.view', 'objects.view', 'accounts.view', 'roles.manage', 'audit.view', 'settings.manage'], $permissionCodes ?? [])) === 0): ?><div class="empty-state">Belum ada modul yang dapat ditampilkan untuk akun ini.</div><?php endif; ?>
</section>
<section class="panel">
<div class="panel-head"><h2>Halaman Terakhir Diperbarui</h2><?php if ($canViewPages): ?><a class="panel-link" href="<?= site_url('admin/pages') ?>">Semua halaman</a><?php endif; ?></div>
<?php if (! $canViewPages): ?><div class="empty-state">Akses daftar halaman tidak tersedia untuk akun ini.</div>
<?php elseif (! $pagesTableReady): ?><div class="empty-state">Data halaman belum dapat ditampilkan karena tabel belum tersedia.</div>
<?php elseif ($recentPages === []): ?><div class="empty-state">Belum ada halaman. Halaman yang dibuat akan muncul di sini.</div>
<?php else: ?><div class="data-list"><?php foreach ($recentPages as $page): ?><div class="data-row"><div><strong><?= esc($page['title']) ?></strong><small class="recent-page-meta">/<?= esc($page['slug']) ?> · <?= esc(date('d-m-Y H:i', strtotime($page['updated_at']))) ?></small></div><span class="pill <?= $page['status'] === 'published' ? 'published' : '' ?>"><?= $page['status'] === 'published' ? 'Terbit' : 'Draft' ?></span></div><?php endforeach; ?></div><?php endif; ?>
</section>
<section class="panel">
<div class="panel-head"><h2>Aktivitas Terbaru</h2><?php if ($canViewAudit): ?><a class="panel-link" href="<?= site_url('admin/audit') ?>">Audit Log</a><?php endif; ?></div>
<?php if (! $canViewAudit): ?><div class="empty-state">Riwayat administratif hanya tersedia bagi akun dengan permission Audit Log.</div>
<?php elseif (! $auditTableReady): ?><div class="empty-state">Tabel Audit Log belum tersedia.</div>
<?php elseif ($recentActivity === []): ?><div class="empty-state">Belum ada aktivitas yang tercatat.</div>
<?php else: ?><div class="data-list activity-list"><?php foreach ($recentActivity as $activity): ?><div class="data-row"><div><div class="activity-summary"><?= esc($activity['summary']) ?></div><small><?= esc($activity['actor_username']) ?> · <?= esc($activity['event_code']) ?></small><div class="activity-time"><?= esc($activity['created_at']) ?> UTC</div></div></div><?php endforeach; ?></div><?php endif; ?>
</section>
</div>
</section>
