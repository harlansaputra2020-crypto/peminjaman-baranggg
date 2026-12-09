<?php
session_start();
$pdo = new PDO('mysql:host=localhost;dbname=db_peminjaman_barang;charset=utf8mb4', 'root', '', [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function q($sql, $p = []) { global $pdo; $s = $pdo->prepare($sql); $s->execute($p); return $s; }
function need(...$roles) {
  if (empty($_SESSION['u'])) { header('Location: login.php'); exit; }
  if ($roles && !in_array($_SESSION['u']['role'], $roles)) exit('Akses ditolak');
}
function flash($m = null, $t = 'ok') {
  if ($m) { $_SESSION['f'] = [$m, $t]; return; }
  $f = $_SESSION['f'] ?? null; unset($_SESSION['f']); return $f;
}
// jalankan query/procedure; tampilkan hasil atau pesan SIGNAL dari database
function run($sql, $p = []) {
  try { $s = q($sql, $p); $r = $s->columnCount() ? $s->fetch() : null; $s->closeCursor();
        if (!$r) flash('Berhasil disimpan');
        elseif (isset($r['id_peminjaman'])) flash('Pengajuan terkirim (No. ' . $r['id_peminjaman'] . '), menunggu persetujuan petugas');
        elseif (isset($r['denda'])) flash('Pengembalian dicatat. Terlambat ' . (int)$r['hari_terlambat'] . ' hari, denda ' . rp($r['denda']));
        else { $m = implode(' | ', $r); flash($m, stripos($m, 'GAGAL') === 0 ? 'err' : 'ok'); } }
  catch (PDOException $x) { flash(preg_replace('/^.*?: \d{4} /', '', $x->getMessage()), 'err'); }
}
function back() { header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?')); exit; }
function rp($n) { return 'Rp' . number_format($n, 0, ',', '.'); }
