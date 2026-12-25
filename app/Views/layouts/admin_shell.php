<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title><?= esc($pageTitle) ?> · CMS LT</title>
<style>
:root{font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;color:#172033;background:#f3f6f8;font-synthesis:none;text-rendering:optimizeLegibility}
*{box-sizing:border-box}body{margin:0!important;padding:0!important;min-height:100vh;background:#f3f6f8!important}.app{min-height:100vh}.sidebar{position:fixed;inset:0 auto 0 0;width:252px;background:#123c30;color:#e8f3ee;padding:22px 15px;display:flex;flex-direction:column;z-index:30;transition:transform .2s ease,width .2s ease}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 25px;color:#fff;text-decoration:none}.brand-mark{width:36px;height:36px;border-radius:11px;background:#d9eee3;color:#14583f;display:grid;place-items:center;font-weight:800;letter-spacing:-.04em}.brand strong{display:block;font-size:1rem}.brand small{display:block;color:#a9c8ba;margin-top:2px;font-size:.76rem}.nav-label{padding:10px 11px 8px;color:#9db9ab;font-size:.68rem;text-transform:uppercase;letter-spacing:.12em;font-weight:700}.nav{display:grid;gap:5px}.nav a{display:flex;align-items:center;gap:11px;padding:11px 12px;border-radius:9px;color:#c7ddd2;text-decoration:none;font-size:.91rem;min-height:42px}.nav a:hover{background:#ffffff12;color:#fff}.nav a.active{background:#e1f1e8;color:#14583f;font-weight:700}.nav-icon{width:19px;text-align:center;font-size:1rem}.sidebar-foot{margin-top:auto;padding:14px 10px 4px;border-top:1px solid #ffffff20;color:#a9c8ba;font-size:.76rem;line-height:1.55}.workspace{margin-left:252px;min-height:100vh;transition:margin-left .2s ease}.app.sidebar-collapsed .sidebar{width:76px;padding-left:10px;padding-right:10px}.app.sidebar-collapsed .workspace{margin-left:76px}.app.sidebar-collapsed .brand{justify-content:center;padding-left:0;padding-right:0}.app.sidebar-collapsed .brand>span:last-child,.app.sidebar-collapsed .nav-label,.app.sidebar-collapsed .nav a>span:not(.nav-icon),.app.sidebar-collapsed .sidebar-foot{display:none}.app.sidebar-collapsed .nav a{justify-content:center;padding-left:8px;padding-right:8px}.app.sidebar-collapsed .nav-icon{font-size:1.1rem}.topbar{height:72px;position:sticky;top:0;z-index:20;background:#ffffffed;backdrop-filter:blur(12px);border-bottom:1px solid #e1e8e4;display:flex;align-items:center;justify-content:space-between;padding:0 30px;gap:16px}.top-left,.top-right{display:flex;align-items:center;gap:14px}.crumb{font-size:.9rem;color:#64748b}.crumb strong{color:#172033;font-weight:650}.account{font-size:.87rem;color:#425348}.role{display:block;color:#87958d;font-size:.73rem;margin-top:2px}.logout{border:1px solid #d5dfd9;background:#fff;color:#385447;border-radius:8px;padding:8px 12px;font:inherit;cursor:pointer}.menu-toggle{display:inline-block;border:1px solid #d5dfd9;border-radius:8px;background:#fff;color:#234b3b;padding:8px 11px;font:inherit}.main{max-width:1440px;margin:0 auto;padding:30px}.page-content{min-width:0}.page-content>main{max-width:none!important;margin:0!important;padding:0!important;border:0!important;border-radius:0!important;box-shadow:none!important;background:transparent!important}.page-content>main>.head:first-child{margin-bottom:20px}.page-content h1{letter-spacing:-.035em}.page-content .muted{color:#6b7b72}.page-content .notice{border-radius:10px}.page-content table{background:#fff;border-radius:10px;overflow:hidden}.page-content a:focus-visible,.page-content button:focus-visible,.nav a:focus-visible,.logout:focus-visible,.menu-toggle:focus-visible{outline:3px solid #8ac5a5;outline-offset:2px}
@media(max-width:900px){.app.sidebar-collapsed .sidebar{width:252px;padding:22px 15px}.app.sidebar-collapsed .workspace{margin-left:0}.app.sidebar-collapsed .brand{justify-content:flex-start;padding:3px 9px 25px}.app.sidebar-collapsed .brand>span:last-child,.app.sidebar-collapsed .nav-label,.app.sidebar-collapsed .nav a>span:not(.nav-icon),.app.sidebar-collapsed .sidebar-foot{display:initial}.app.sidebar-collapsed .nav a{justify-content:flex-start;padding:11px 12px}.sidebar{transform:translateX(-100%);box-shadow:12px 0 40px #0b241b22}.app.nav-open .sidebar{transform:translateX(0)}.workspace{margin-left:0}.menu-toggle{display:inline-block}.topbar{padding:0 18px}.main{padding:22px 18px}}
@media(max-width:560px){.topbar{height:62px}.crumb{font-size:.82rem}.account{display:none}.main{padding:17px 12px}.sidebar{width:min(84vw,280px)}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{transition:none!important;scroll-behavior:auto!important}}
</style>
</head>
<body>
<div class="app" id="cms-app">
<aside class="sidebar" id="cms-sidebar" aria-label="Navigasi utama">
<a class="brand" href="<?= site_url('admin') ?>"><span class="brand-mark">LT</span><span><strong>LematTeles</strong><small>Content Management</small></span></a>
<div class="nav-label">Workspace</div>
<nav class="nav">
<?php foreach ($navigationItems as $item): ?>
<a href="<?= site_url($item['url']) ?>" class="<?= $activeNavigation === $item['key'] ? 'active' : '' ?>" <?= $activeNavigation === $item['key'] ? 'aria-current="page"' : '' ?>>
<span class="nav-icon" aria-hidden="true"><?= ['dashboard'=>'⌂','pages'=>'▤','users'=>'♙','roles'=>'⚿','audit'=>'◷','settings'=>'⚙'][$item['key']] ?? '•' ?></span><span><?= esc($item['label']) ?></span>
</a>
<?php endforeach; ?>
</nav>
<div class="sidebar-foot">CMS LT · LematTeles<br>Area Pengelola</div>
</aside>
<div class="workspace">
<header class="topbar">
<div class="top-left"><button class="menu-toggle" id="menu-toggle" type="button" aria-controls="cms-sidebar" aria-expanded="false">Menu</button><div class="crumb">CMS LT <span aria-hidden="true">/</span> <strong><?= esc($pageTitle) ?></strong></div></div>
<div class="top-right"><div class="account"><?= esc($displayName) ?><span class="role"><?= $roleCode === 'administrator_sistem' ? 'Administrator Sistem' : 'Pengelola Konten' ?></span></div><form method="post" action="<?= site_url('logout') ?>"><?= csrf_field() ?><button class="logout" type="submit">Keluar</button></form></div>
</header>
<div class="main"><div class="page-content"><?= $content ?></div></div>
</div>
</div>
<script>
(() => {
 const app=document.getElementById('cms-app'),button=document.getElementById('menu-toggle');
 if(!button)return;
 button.addEventListener('click',()=>{if(window.matchMedia('(max-width: 900px)').matches){const open=app.classList.toggle('nav-open');button.setAttribute('aria-expanded',open?'true':'false');}else{app.classList.toggle('sidebar-collapsed');}});
 document.addEventListener('click',(event)=>{if(!app.classList.contains('nav-open'))return;if(event.target.closest('#cms-sidebar')||event.target.closest('#menu-toggle'))return;app.classList.remove('nav-open');button.setAttribute('aria-expanded','false');});
})();
</script>
</body></html>
