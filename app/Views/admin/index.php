<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Pengelola — CMS LT</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #172033; background: #f4f6fa; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; padding: 28px; }
        main { width: min(100%, 920px); margin: 8vh auto; padding: clamp(24px, 5vw, 44px); border: 1px solid #e2e7ef; border-radius: 18px; background: #fff; box-shadow: 0 18px 60px rgb(23 32 51 / 8%); }
        h1 { margin: 0; font-size: clamp(1.8rem, 5vw, 2.6rem); letter-spacing: -.04em; }
        p { color: #65738a; line-height: 1.7; }
        .top { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
        button { padding: 10px 14px; border: 1px solid #ccd5e1; border-radius: 8px; background: #fff; color: #172033; font: inherit; cursor: pointer; }
    </style>
</head>
<body>
<main>
    <div class="top">
        <div>
            <p>LematTeles · CMS LT</p>
            <h1>Area Pengelola</h1>
        </div>
        <form method="post" action="<?= site_url('logout') ?>">
            <?= csrf_field() ?>
            <button type="submit">Keluar</button>
        </form>
    </div>
    <p>Selamat datang, <?= esc($displayName) ?>.</p>
    <p>Autentikasi dan pembatasan akses dasar aktif.</p>
    <p><a href="<?= site_url('admin/pages') ?>">Manajemen Halaman</a></p>
    <?php if ((string) session()->get('auth_role_code') === 'administrator_sistem'): ?>
        <p><a href="<?= site_url('admin/users') ?>">Manajemen Pengguna</a> · <a href="<?= site_url('admin/roles') ?>">Hak Akses</a> · <a href="<?= site_url('admin/audit') ?>">Audit Log</a> · <a href="<?= site_url('admin/settings') ?>">Pengaturan Sistem</a></p>
    <?php endif; ?>
    <p>Modul pengelolaan konten akan ditambahkan pada tahap berikutnya.</p>
</main>
</body>
</html>
