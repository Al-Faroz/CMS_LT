<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title><?= esc($pageTitle) ?> · CMS LT</title>
<style>
:root{font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;color:#172033;background:#f3f6f8;font-synthesis:none;text-rendering:optimizeLegibility}
*{box-sizing:border-box}body{margin:0!important;padding:0!important;min-height:100vh;background:#f3f6f8!important}.app{min-height:100vh}.sidebar{position:fixed;inset:0 auto 0 0;width:252px;background:#123c30;color:#e8f3ee;padding:22px 15px;display:flex;flex-direction:column;z-index:30;transition:transform .2s ease,width .2s ease}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 25px;color:#fff;text-decoration:none}.brand-mark{width:36px;height:36px;border-radius:11px;background:#d9eee3;color:#14583f;display:grid;place-items:center;font-weight:800;letter-spacing:-.04em}.brand strong{display:block;font-size:1rem}.brand small{display:block;color:#a9c8ba;margin-top:2px;font-size:.76rem}.nav-label{padding:10px 11px 8px;color:#9db9ab;font-size:.68rem;text-transform:uppercase;letter-spacing:.12em;font-weight:700}.nav{display:grid;gap:5px}.nav a{display:flex;align-items:center;gap:11px;padding:11px 12px;border-radius:9px;color:#c7ddd2;text-decoration:none;font-size:.91rem;min-height:42px}.nav a:hover{background:#ffffff12;color:#fff}.nav a.active{background:#e1f1e8;color:#14583f;font-weight:700}.nav-icon{width:19px;text-align:center;font-size:1rem}.sidebar-foot{margin-top:auto;padding:14px 10px 4px;border-top:1px solid #ffffff20;color:#a9c8ba;font-size:.76rem;line-height:1.55}.workspace{margin-left:252px;min-height:100vh;transition:margin-left .2s ease}.app.sidebar-collapsed .sidebar{width:76px;padding-left:10px;padding-right:10px}.app.sidebar-collapsed .workspace{margin-left:76px}.app.sidebar-collapsed .brand{justify-content:center;padding-left:0;padding-right:0}.app.sidebar-collapsed .brand>span:last-child,.app.sidebar-collapsed .nav-label,.app.sidebar-collapsed .nav a>span:not(.nav-icon),.app.sidebar-collapsed .sidebar-foot{display:none}.app.sidebar-collapsed .nav a{justify-content:center;padding-left:8px;padding-right:8px}.app.sidebar-collapsed .nav-icon{font-size:1.1rem}.topbar{height:72px;position:sticky;top:0;z-index:20;background:#ffffffed;backdrop-filter:blur(12px);border-bottom:1px solid #e1e8e4;display:flex;align-items:center;justify-content:space-between;padding:0 30px;gap:16px}.top-left,.top-right{display:flex;align-items:center;gap:14px}.crumb{font-size:.9rem;color:#64748b}.crumb strong{color:#172033;font-weight:650}.account{font-size:.87rem;color:#425348}.role{display:block;color:#87958d;font-size:.73rem;margin-top:2px}.logout{border:1px solid #d5dfd9;background:#fff;color:#385447;border-radius:8px;padding:8px 12px;font:inherit;cursor:pointer}.menu-toggle{display:inline-block;border:1px solid #d5dfd9;border-radius:8px;background:#fff;color:#234b3b;padding:8px 11px;font:inherit}.main{max-width:1440px;margin:0 auto;padding:30px}.page-content{min-width:0}.page-content>main{max-width:none!important;margin:0!important;padding:0!important;border:0!important;border-radius:0!important;box-shadow:none!important;background:transparent!important}.page-content>main>.head:first-child{margin-bottom:20px}.page-content h1{letter-spacing:-.035em}.page-content .muted{color:#6b7b72}.page-content .notice{border-radius:10px}.page-content table{background:#fff;border-radius:10px;overflow:hidden}
/* Shared module primitives: module views must never style body, shell links, or global form elements. */
.admin-module{width:100%;min-width:0;color:#172033}
.admin-module .head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin:0 0 22px}
.admin-module .head h1,.admin-module>h1{margin:0;font-size:1.85rem;line-height:1.2;letter-spacing:-.035em}
.admin-module .head p,.admin-module>p{line-height:1.55}
.admin-module .muted{color:#6b7b72}
.admin-module .small,.admin-module small,.admin-module .hint{font-size:.82rem;color:#7b8a81}
.admin-module .actions,.admin-module .buttons{display:flex;align-items:center;gap:9px;flex-wrap:wrap}
.admin-module a,.admin-module button{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:40px;padding:9px 13px;border:1px solid #d5dfd9;border-radius:9px;background:#fff;color:#234b3b;text-decoration:none;font:inherit;cursor:pointer}
.admin-module a:hover,.admin-module button:hover{border-color:#9bc8ae;background:#f7fbf8}
.admin-module .primary{background:#176b4a;color:#fff;border-color:#176b4a}
.admin-module .primary:hover{background:#12583d;border-color:#12583d}
.admin-module button:disabled{opacity:.55;cursor:not-allowed}
.admin-module table{width:100%;border-collapse:separate;border-spacing:0;margin:0;background:#fff;border:1px solid #e1e9e4;border-radius:12px;overflow:hidden}
.admin-module th,.admin-module td{padding:13px 12px;text-align:left;vertical-align:middle;border-bottom:1px solid #edf1ee}
.admin-module th{font-size:.78rem;font-weight:700;color:#64756b;background:#f8faf9;white-space:nowrap}
.admin-module tr:last-child td{border-bottom:0}
.admin-module .row-actions{display:flex;gap:7px;flex-wrap:wrap}
.admin-module .inline{display:inline-flex}
.admin-module .notice,.admin-module .error,.admin-module .warning{padding:12px 14px;border:1px solid #d7e9dc;border-radius:10px;background:#edf8f1;color:#285b40;line-height:1.5;margin:14px 0}
.admin-module .error{background:#fff1f0;border-color:#f1d1ce;color:#9b2525}
.admin-module .warning{background:#fff8e8;border-color:#ead7a8;color:#73551e}
.admin-module .field{margin:18px 0}
.admin-module label{display:block;margin:15px 0 7px;font-weight:650;color:#30453a}
.admin-module input:not([type=checkbox]):not([type=radio]):not([type=hidden]),.admin-module select,.admin-module textarea{width:100%;max-width:100%;padding:11px 12px;border:1px solid #cbd8d0;border-radius:9px;background:#fff;color:#172033;font:inherit}
.admin-module .field input,.admin-module .field textarea,.admin-module .grid input,.admin-module .grid select,.admin-module>form input:not([type=checkbox]),.admin-module>form select,.admin-module>form textarea{width:100%}
.admin-module textarea{min-height:100px;resize:vertical}
.admin-module input:focus,.admin-module select:focus,.admin-module textarea:focus{outline:3px solid #d5ecdf;border-color:#5e9d79}
.admin-module .hint{margin-top:6px;line-height:1.5}
.admin-module .grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.admin-module .check{display:flex;align-items:center;gap:9px}
.admin-module .check input,.admin-module input[type=checkbox]{width:auto;margin:0}
.admin-module .panel,.admin-module .role{padding:19px;background:#fff;border:1px solid #e1e9e4;border-radius:12px;margin:16px 0}
.admin-module .role h2{margin:0;font-size:1.1rem}
.admin-module .matrix{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px;margin:16px 0}
.admin-module .permission{display:flex;align-items:flex-start;gap:9px;padding:11px;border:1px solid #e5ebe7;border-radius:9px;font-size:.86rem;font-weight:400}
.admin-module .permission input{margin-top:3px}
.admin-module .locked{padding:13px;border-radius:9px;background:#f4f7f5;color:#52645a}
.admin-module .filters{display:flex;gap:8px;flex-wrap:wrap;margin:18px 0}
.admin-module .filters input{min-width:180px}
.admin-module .empty{text-align:center;padding:32px;color:#78877e}
.admin-module .status{font-weight:700}
.admin-module .active,.admin-module .published{color:#176b4a}
.admin-module .inactive{color:#a13d3d}
.admin-module .draft{color:#64748b}
.admin-module code{overflow-wrap:anywhere}
@media(max-width:900px){.admin-module .matrix{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:700px){.admin-module .head h1,.admin-module>h1{font-size:1.55rem}.admin-module .grid,.admin-module .matrix{grid-template-columns:1fr}.admin-module{overflow-wrap:anywhere}.admin-module table{min-width:760px}.admin-module{overflow-x:auto}.admin-module .panel,.admin-module .role{padding:15px}}

.page-content a:focus-visible,.page-content button:focus-visible,.nav a:focus-visible,.logout:focus-visible,.menu-toggle:focus-visible{outline:3px solid #8ac5a5;outline-offset:2px}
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
<span class="nav-icon" aria-hidden="true"><?= ['dashboard'=>'⌂','pages'=>'▤','navigation'=>'☷','users'=>'♙','roles'=>'⚿','audit'=>'◷','settings'=>'⚙'][$item['key']] ?? '•' ?></span><span><?= esc($item['label']) ?></span>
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
