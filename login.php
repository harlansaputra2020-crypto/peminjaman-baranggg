<?php
require 'config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $u = q("SELECT id_user,nama_lengkap,role FROM users WHERE username=? AND password=SHA2(?,256) AND status='aktif'",
         [$_POST['username'], $_POST['password']])->fetch();
  if ($u) { session_regenerate_id(true); $_SESSION['u'] = $u;
    q("INSERT INTO log_aktivitas (id_user,aktivitas,keterangan) VALUES (?,?,?)", [$u['id_user'], 'LOGIN', 'Login berhasil (' . $u['role'] . ') dari IP ' . $_SERVER['REMOTE_ADDR']]);
    header('Location: index.php'); exit; }
  try { q("INSERT INTO log_aktivitas (id_user,aktivitas,keterangan) VALUES (NULL,?,?)", ['LOGIN GAGAL', 'Username "' . substr($_POST['username'], 0, 40) . '" dari IP ' . $_SERVER['REMOTE_ADDR']]); } catch (PDOException $x) {}
  $err = 'Username atau password salah';
}
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Masuk · Peminjaman RPL</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap">
<style>
*{box-sizing:border-box}
body{margin:0;min-height:100vh;display:grid;place-items:center;padding:20px;font:15px/1.55 'IBM Plex Sans','Segoe UI',system-ui,sans-serif;color:#0f1b2d;background:#eef1f4}
h1,h2{font-family:'Bricolage Grotesque','Segoe UI',sans-serif}
.b{display:none}
@keyframes rise{from{opacity:0;transform:translateY(16px)}}
.wrap{display:grid;grid-template-columns:1.05fr 1fr;max-width:920px;width:100%;border-radius:16px;overflow:hidden;background:#fff;border:1px solid #dde3ea;box-shadow:0 30px 60px -34px #0f1b2d99;animation:rise .6s both}
.l{position:relative;overflow:hidden;padding:46px 40px;color:#fff;background:linear-gradient(120deg,#0f1b2d 45%,#0e5560);display:flex;flex-direction:column;gap:16px;justify-content:center}
.l::after{content:"";position:absolute;inset:auto 0 0 0;height:46%;background:repeating-linear-gradient(90deg,rgba(255,255,255,.09) 0 3px,transparent 3px 7px,rgba(255,255,255,.09) 7px 8px,transparent 8px 13px,rgba(255,255,255,.09) 13px 17px,transparent 17px 20px);-webkit-mask-image:linear-gradient(0deg,#000,transparent);mask-image:linear-gradient(0deg,#000,transparent)}
.l>*{position:relative;z-index:1}
.l .em{width:54px;height:54px;border-radius:12px;display:grid;place-items:center;font-size:27px;background:#2dd4bf;box-shadow:0 0 0 5px #2dd4bf26}
.l h1{margin:6px 0 0;font-size:35px;line-height:1.1;letter-spacing:-1.2px}.l p{margin:0;color:#c3d0dd}
.pill{width:fit-content;padding:6px 0;color:#dbe6ef;font-size:14px}
form{padding:46px 40px;display:grid;gap:15px;align-content:center}
h2{margin:0;font-size:26px;letter-spacing:-.7px}.mu{color:#5d6b7e;font-size:13.5px}
label{display:grid;gap:6px;font-weight:600;font-size:13px}
input{padding:12px 14px;font:inherit;color:#0f1b2d;background:#fff;border:1px solid #cfd8e1;border-radius:10px;outline:0;transition:border-color .2s,box-shadow .2s}
input:focus{border-color:#0e7c86;box-shadow:0 0 0 3px #0e7c8638}
.go{padding:13px;font:inherit;font-weight:600;border:0;border-radius:10px;color:#fff;cursor:pointer;background:#0e7c86;transition:background .2s}.go:hover{background:#0a6670}
.go:focus-visible,.d button:focus-visible{outline:2px solid #e8a33d;outline-offset:2px}
.e{background:#fdecef;border:1px solid #f4b8c1;color:#a3202f;padding:10px 14px;border-radius:10px;font-weight:500}
.d{display:flex;gap:7px;flex-wrap:wrap;margin-top:6px}
.d button{border:1px solid #cfd8e1;background:#f1f4f7;color:#0f1b2d;border-radius:8px;padding:5px 12px;cursor:pointer;font:inherit;font-size:12.5px}.d button:hover{background:#e4eaf0}
@media(prefers-reduced-motion:reduce){*{animation:none!important}}
@media(max-width:780px){.wrap{grid-template-columns:1fr}.l{display:none}form{padding:34px 24px}}
</style></head><body><div class="b b1"></div><div class="b b2"></div><div class="b b3"></div>
<div class="wrap"><div class="l"><div class="em">📦</div><h1>Pinjam alat lab,<br>tanpa ribet.</h1>
<p>Peminjaman alat dan barang Lab RPL SMK PGRI 2 Ponorogo.</p>
<div class="pill">✅ Pengajuan &amp; persetujuan online</div><div class="pill">⏱️ Denda keterlambatan otomatis</div><div class="pill">📋 Riwayat &amp; laporan lengkap</div></div>
<form method="post"><div><h2>Selamat datang 👋</h2><span class="mu">Masuk untuk melanjutkan</span></div>
<?php if ($err) echo "<div class='e'>⚠️ $err</div>"; ?>
<label>Username<input name="username" id="u" placeholder="mis. siswa1" required autofocus></label>
<label>Password<input name="password" id="p" type="password" placeholder="••••••••" required></label>
<button class="go">Masuk →</button>
<div><span class="mu">Akun demo, klik untuk mengisi otomatis:</span><div class="d">
<?php foreach (['admin' => 'admin123', 'petugas1' => 'petugas123', 'siswa1' => 'siswa123'] as $a => $b) echo "<button type='button' onclick=\"u.value='$a';p.value='$b'\">$a</button>"; ?></div></div>
</form></div></body></html>