<?php
$u = $_SESSION['u']; $r = $u['role']; $f = flash(); $cur = basename($_SERVER['SCRIPT_NAME']);
$menu = [['index.php', '🏠', 'Beranda'], ['barang.php', '📦', 'Barang'], ['pinjam.php', '🔁', 'Peminjaman'], ['ketentuan.php', '📋', 'Syarat & Tips']];
if ($r != 'peminjam') { $menu[] = ['unit.php', '🏷️', 'Unit & Barcode']; $menu[] = ['laporan.php', '📊', 'Laporan']; }
if ($r == 'admin') $menu[] = ['users.php', '👥', 'Pengguna'];
$judul = 'Beranda'; foreach ($menu as $m) if ($m[0] == $cur) $judul = $m[2];
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1"><title><?= $judul ?> · Peminjaman RPL</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap">
<script>document.documentElement.dataset.theme=localStorage.t||'light'</script>
<style>
:root{--bg:#eef1f4;--surf:#fff;--glass:#fff;--bd:#dde3ea;--tx:#0f1b2d;--mu:#5d6b7e;--hv:#f1f4f7;--sel:#fff;--sh:0 1px 2px rgba(15,27,45,.06);--pr:#0e7c86;--pr2:#0a6670;--pr3:#e8a33d;--ink:#0f1b2d;color-scheme:light}
[data-theme=dark]{--bg:#0b1015;--surf:#131a21;--glass:#131a21;--bd:#243039;--tx:#e8eef3;--mu:#8fa0af;--hv:#1a232c;--sel:#1a232c;--sh:none;--pr:#2dd4bf;--pr2:#5eead4;--pr3:#f5b94a;--ink:#0a0f14;color-scheme:dark}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;min-height:100vh;display:flex;font:14.5px/1.6 'IBM Plex Sans','Segoe UI',system-ui,sans-serif;color:var(--tx);background:var(--bg);overflow-x:hidden}
h1,h2,h3,.num,.brand{font-family:'Bricolage Grotesque','Segoe UI',system-ui,sans-serif}
@keyframes rise{from{opacity:0;transform:translateY(14px)}}
aside{width:236px;flex:none;position:sticky;top:0;height:100vh;padding:22px 14px;display:flex;flex-direction:column;gap:4px;background:var(--ink);color:#9fb0c3;border-right:1px solid #ffffff10}
.brand{display:flex;align-items:center;gap:12px;color:#fff;font-weight:700;font-size:17px;line-height:1.15;margin:0 8px 26px}
.brand .mu{color:#7f93a8;font-family:'IBM Plex Sans',sans-serif;font-weight:400}
.logo{width:40px;height:40px;border-radius:10px;display:grid;place-items:center;font-size:20px;background:#2dd4bf;box-shadow:0 0 0 4px #2dd4bf26}
.nv{position:relative;display:flex;align-items:center;gap:13px;padding:11px 14px;border-radius:10px;color:#9fb0c3;text-decoration:none;font-weight:500;transition:background .2s,color .2s}
.nv i{font-style:normal;font-size:18px;width:24px;text-align:center;filter:grayscale(.35)}
.nv:hover{background:#ffffff0d;color:#fff}
.nv.on{color:#fff;background:#2dd4bf1c}.nv.on::before{content:"";position:absolute;left:-14px;top:9px;bottom:9px;width:4px;border-radius:0 4px 4px 0;background:#2dd4bf}.nv.on i{filter:none}
.me{margin-top:auto;display:flex;gap:11px;align-items:center;padding:11px;border-radius:12px;background:#ffffff0a;border:1px solid #ffffff12}
.av{width:38px;height:38px;border-radius:10px;display:grid;place-items:center;font-weight:700;color:#0f1b2d;background:#f5b94a}
.me b{display:block;color:#fff;max-width:106px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-weight:600}.me small{color:#7f93a8;text-transform:capitalize}
.me a{margin-left:auto;text-decoration:none;font-size:18px;color:#7f93a8}.me a:hover{color:#fff}
.wrap{flex:1;min-width:0;padding:28px 36px 48px}
.top{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px}
.top h1{margin:0;font-size:30px;font-weight:700;letter-spacing:-.8px}
.tg{width:42px;height:42px;border-radius:10px;border:1px solid var(--bd);background:var(--surf);color:var(--tx);font-size:17px;cursor:pointer;box-shadow:none;padding:0}.tg:hover{background:var(--hv);transform:none;filter:none}
.card{background:var(--surf);border:1px solid var(--bd);border-radius:14px;padding:22px;margin-bottom:18px;box-shadow:var(--sh);overflow-x:auto}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(215px,1fr));gap:16px;margin-bottom:18px}
.grid .card{margin:0;display:flex;gap:15px;align-items:center;border-left:4px solid var(--c);border-radius:6px 14px 14px 6px}
.ic{width:50px;height:50px;border-radius:12px;display:grid;place-items:center;font-size:23px;background:var(--hv)}
.num{font-size:30px;font-weight:700;letter-spacing:-1px;line-height:1.1}.mu{color:var(--mu);font-size:13px}
.hero{position:relative;overflow:hidden;display:flex;justify-content:space-between;align-items:center;gap:20px;padding:34px 36px;border-radius:14px;margin-bottom:18px;color:#fff;background:linear-gradient(115deg,#0f1b2d 40%,#0e5560);animation:rise .6s both}
.hero::after{content:"";position:absolute;inset:0 0 0 45%;background:repeating-linear-gradient(90deg,rgba(255,255,255,.09) 0 3px,transparent 3px 7px,rgba(255,255,255,.09) 7px 8px,transparent 8px 13px,rgba(255,255,255,.09) 13px 17px,transparent 17px 20px);-webkit-mask-image:linear-gradient(90deg,transparent,#000 85%);mask-image:linear-gradient(90deg,transparent,#000 85%);pointer-events:none}
.hero>*{position:relative;z-index:1}
.hero h2{margin:4px 0 8px;font-size:34px;font-weight:700;letter-spacing:-1px}.hero p{margin:0 0 20px;color:#c3d0dd;max-width:480px}.hero .mu{color:#8fb3bd}
.orb{font-size:64px;opacity:.95}
.btn{display:inline-block;padding:11px 20px;border-radius:10px;background:#2dd4bf;color:#0a1a1c;font-weight:600;text-decoration:none;transition:background .2s}.btn:hover{background:#5eead4}
table{width:100%;border-collapse:collapse}
th{font-size:12.5px;font-weight:600;color:var(--mu);text-align:left;padding:8px 14px;border-bottom:1px solid var(--bd)}
td{padding:13px 14px;white-space:nowrap;border-bottom:1px solid var(--bd)}tr:last-child td{border-bottom:0}tr:hover td{background:var(--hv)}
input,select{padding:10px 13px;font:inherit;color:var(--tx);background:var(--surf);border:1px solid var(--bd);border-radius:10px;outline:0;transition:border-color .2s,box-shadow .2s}
option{background:var(--sel);color:var(--tx)}input::placeholder{color:var(--mu)}
input:focus,select:focus{border-color:var(--pr);box-shadow:0 0 0 3px color-mix(in srgb,var(--pr) 22%,transparent)}
button{padding:10px 18px;font:inherit;font-weight:600;border:0;border-radius:10px;color:#fff;cursor:pointer;background:var(--pr);transition:background .2s,transform .15s}
[data-theme=dark] button{color:#06201d}
button:hover{filter:brightness(1.1)}button:active{transform:translateY(1px)}
button.g{background:#0f8a5f;color:#fff}button.r{background:#d1344a;color:#fff}
button:focus-visible,a:focus-visible,.nv:focus-visible{outline:2px solid var(--pr3);outline-offset:2px}
form.i{display:flex;gap:10px;flex-wrap:wrap;align-items:center}a{color:var(--pr2);font-weight:600}
.s{--c:#b7791f;display:inline-flex;align-items:center;gap:6px;padding:3px 10px;border-radius:6px;font-size:12px;font-weight:600;color:var(--c);background:color-mix(in srgb,var(--c) 13%,transparent)}
.s::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
.s.disetujui{--c:#2563eb}.s.dikembalikan{--c:#0f8a5f}.s.ditolak{--c:#d1344a}
[data-theme=dark] .s{--c:#f5b94a}[data-theme=dark] .s.disetujui{--c:#7db1ff}[data-theme=dark] .s.dikembalikan{--c:#4ade9c}[data-theme=dark] .s.ditolak{--c:#ff8294}
.pg{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(250px,100%),1fr));gap:16px}
.pc{background:var(--surf);border:1px solid var(--bd);border-radius:14px;padding:18px;display:flex;flex-direction:column;gap:12px;transition:border-color .2s,box-shadow .2s}
.pc:hover{border-color:var(--pr);box-shadow:0 10px 28px -18px var(--pr)}
.pc .em{width:48px;height:48px;border-radius:12px;display:grid;place-items:center;font-size:24px;background:var(--hv)}
.pc h3{margin:0;font-size:17px;letter-spacing:-.3px}.mono{font-family:'IBM Plex Mono',ui-monospace,Consolas,monospace;font-size:12px;color:var(--mu)}
.bar{height:6px;border-radius:6px;background:var(--hv);overflow:hidden}.bar i{display:block;height:100%;border-radius:6px;background:var(--pr)}
.low{border-top:3px solid var(--pr3)}.low .bar i{background:var(--pr3)}
.row{display:flex;justify-content:space-between;align-items:center;gap:8px}
details summary{cursor:pointer;font-weight:600;list-style:none}details summary::-webkit-details-marker{display:none}
.toast{position:fixed;top:20px;right:20px;z-index:99;max-width:380px;padding:14px 18px;border-radius:12px;font-weight:500;color:#fff;box-shadow:0 18px 40px -12px #0007;animation:rise .35s}
.toast.ok{background:#0f8a5f}.toast.err{background:#c42f45}
.pt{display:none}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
.lo{display:none;place-items:center;text-decoration:none}
@media(max-width:820px){
 aside{position:fixed;z-index:50;top:auto;bottom:0;left:0;right:0;width:auto;height:auto;flex-direction:row;justify-content:space-around;gap:0;padding:6px 6px calc(6px + env(safe-area-inset-bottom));border-right:0;border-top:1px solid #ffffff18;overflow-x:auto}
 .brand,.me,.nv span{display:none}
 .nv{flex:1 0 auto;justify-content:center;padding:11px 12px}.nv i{width:auto}.nv.on::before{display:none}.nv.on{background:#2dd4bf30}
 .wrap{padding:18px 12px calc(88px + env(safe-area-inset-bottom))}
 .top{margin-bottom:16px}.top h1{font-size:24px}.lo{display:grid}
 .card{padding:16px}
 .grid{grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px}
 .grid .card{padding:14px;gap:10px}.ic{width:42px;height:42px;font-size:20px}.num{font-size:22px}
 .hero{flex-direction:column;text-align:center;padding:24px 18px}.hero h2{font-size:26px}.hero p{margin-left:auto;margin-right:auto}.orb{font-size:48px}
 th,td{padding:9px 10px}
 form.i>input,form.i>select{flex:1 1 140px;min-width:0;max-width:100%}
 .toast{left:12px;right:12px;top:12px;max-width:none}}
@media(max-width:380px){.grid{grid-template-columns:1fr}.top h1{font-size:21px}}
@media print{aside,.tg,button,.np,.toast{display:none!important}
 [data-theme]{--tx:#000;--mu:#333;--hv:#fff;--bd:#ccc;--surf:#fff}
 .wrap{padding:0}body{display:block;background:#fff;color:#000;font-size:12px}
 .card{box-shadow:none;border:0;padding:0;overflow:visible}.pt{display:block;margin-bottom:10px}.pt h2{margin:0;font-size:18px}
 th{color:#000;border-bottom:2px solid #000}td{white-space:normal;padding:5px 6px;font-size:11px}tr{break-inside:avoid}
 .s{background:none;color:#000;padding:0}.s::before{display:none}}
@page{margin:12mm}
</style></head><body>
<aside><div class="brand"><div class="logo">📦</div><div>Peminjaman<br><small class="mu">Lab RPL</small></div></div>
<?php foreach ($menu as $m) echo "<a class='nv" . ($cur == $m[0] ? ' on' : '') . "' href='$m[0]' title='" . e($m[2]) . "'><i>$m[1]</i><span>$m[2]</span></a>"; ?>
<div class="me"><div class="av"><?= e(strtoupper(substr($u['nama_lengkap'], 0, 1))) ?></div><div><b><?= e($u['nama_lengkap']) ?></b><small><?= $r ?></small></div><a href="logout.php" title="Keluar">⎋</a></div></aside>
<div class="wrap"><div class="top"><h1><?= $judul ?></h1>
<div class="row" style="gap:8px"><a class="tg lo" href="logout.php" title="Keluar">⎋</a><button class="tg" title="Ganti tema" onclick="t=document.documentElement;t.dataset.theme=localStorage.t=t.dataset.theme=='dark'?'light':'dark'">🌓</button></div></div>
<?php if ($f) echo '<div class="toast ' . $f[1] . '" onclick="this.remove()">' . ($f[1] == 'ok' ? '✅ ' : '⚠️ ') . e($f[0]) . '</div><script>setTimeout(()=>document.querySelector(".toast")?.remove(),5500)</script>'; ?>