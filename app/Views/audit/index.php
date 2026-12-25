<section class="admin-module">
<div class="head"><div><p>LematTeles · CMS LT / Area Pengelola</p><h1>Audit Log</h1><p>Riwayat aktivitas administratif dan perubahan hak akses. Data ditampilkan terbaru, maksimal 200 catatan.</p></div><a href="<?= site_url('admin') ?>">Dashboard</a></div>
<?php if (! $tableReady): ?>
<div style="padding:16px;border:1px solid #e7c98a;background:#fff8e8;border-radius:10px;margin:20px 0">
<strong>Tabel Audit Log belum tersedia.</strong>
<p>Jalankan file <code>database/sql/002_audit_log.sql</code> melalui phpMyAdmin pada database <code>cms_lt</code>. Setelah tabel berhasil dibuat, muat ulang halaman ini.</p>
</div>
<?php else: ?>
<form class="filters" method="get" action="<?= site_url('admin/audit') ?>"><input name="event" value="<?= esc($event) ?>" placeholder="Kode aktivitas"><input name="actor" value="<?= esc($actor) ?>" placeholder="Username pelaku"><button class="primary" type="submit">Filter</button><a href="<?= site_url('admin/audit') ?>">Reset</a></form>
<table><thead><tr><th>Waktu (UTC)</th><th>Pelaku</th><th>Aktivitas</th><th>Objek</th><th>Ringkasan</th><th>Metadata</th><th>IP</th></tr></thead><tbody>
<?php foreach ($logs as $log): ?><tr><td><?= esc($log['created_at']) ?></td><td><?= esc($log['actor_username']) ?></td><td><?= esc($log['event_code']) ?></td><td><?= esc($log['subject_type']) ?><?= $log['subject_id'] ? ' #' . (int) $log['subject_id'] : '' ?></td><td class="summary"><?= esc($log['summary']) ?></td><td class="meta"><?= esc($log['metadata_json'] ?? '—') ?></td><td><?= esc($log['ip_address'] ?? '—') ?></td></tr><?php endforeach; ?>
<?php if ($logs === []): ?><tr><td colspan="7" class="empty">Belum ada catatan audit yang cocok.</td></tr><?php endif; ?>
</tbody></table>
<?php endif; ?>
</section>