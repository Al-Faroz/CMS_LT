<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Audit Log · CMS LT</title>
<style>
:root{font-family:Inter,ui-sans-serif,system-ui,sans-serif;color:#172033;background:#f3f6f8}*{box-sizing:border-box}body{margin:0;padding:24px}main{max-width:1200px;margin:24px auto;background:#fff;border:1px solid #dce6e2;border-radius:18px;padding:26px;box-shadow:0 18px 50px #163b2b0d}.head{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap}h1{margin:0}p{color:#64748b;line-height:1.6}a,button,input{font:inherit;padding:9px 12px;border:1px solid #cbd5d1;border-radius:8px;background:white;color:#183b2d;text-decoration:none}.primary{background:#176b4a;color:white;border-color:#176b4a}.filters{display:flex;gap:8px;flex-wrap:wrap;margin:20px 0}.filters input{min-width:180px}table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:12px 9px;border-bottom:1px solid #e7ece9;vertical-align:top}th{font-size:.8rem;color:#64748b;white-space:nowrap}.muted{color:#64748b}.summary{min-width:240px}.meta{font-size:.82rem;white-space:pre-wrap;overflow-wrap:anywhere;max-width:300px}.empty{text-align:center;padding:35px;color:#64748b}@media(max-width:750px){body{padding:10px}main{padding:16px;overflow-x:auto}.filters{min-width:600px}table{min-width:1000px}}
</style></head><body><main>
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
</main></body></html>
