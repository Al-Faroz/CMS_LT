<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk — CMS LT</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #172033; background: #f3f6f8; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 24px; }
        main { width: min(100%, 420px); padding: 36px; border: 1px solid #dce6e2; border-radius: 18px; background: #fff; box-shadow: 0 18px 60px rgb(22 59 43 / 5%); }
        h1 { margin: 0; font-size: 1.8rem; letter-spacing: -.04em; }
        .muted { color: #65738a; line-height: 1.6; }
        label { display: block; margin: 18px 0 7px; font-size: .9rem; font-weight: 650; }
        input { width: 100%; padding: 12px 13px; border: 1px solid #ccd5e1; border-radius: 9px; font: inherit; }
        input:focus { outline: 3px solid rgb(54 105 190 / 15%); border-color: #3669be; }
        button { width: 100%; margin-top: 22px; padding: 12px; border: 0; border-radius: 9px; background: #176b4a; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
        .error { margin: 18px 0 0; padding: 11px 13px; border-radius: 8px; background: #fff0f0; color: #9b2525; font-size: .9rem; }
        .eyebrow { margin: 0 0 9px; color: #52627a; font-size: .76rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    </style>
</head>
<body>
<main>
    <p class="eyebrow">LematTeles · CMS LT</p>
    <h1>Masuk ke Pengelola</h1>
    <?php if (! empty($error)): ?>
        <p class="error" role="alert"><?= esc($error) ?></p>
    <?php endif; ?>
    <form method="post" action="<?= site_url('login') ?>" autocomplete="on">
        <?= csrf_field() ?>
        <label for="identity">Username atau email</label>
        <input id="identity" name="identity" type="text" maxlength="190" autocomplete="username" required autofocus>
        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <button type="submit">Masuk</button>
    </form>
</main>
</body>
</html>
