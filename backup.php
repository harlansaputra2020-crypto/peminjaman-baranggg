<?php
// Unduh backup database (.sql): struktur, data, view, function, procedure, trigger. Hanya admin.
require 'config.php'; need('admin');
$db = $pdo->query('SELECT DATABASE()')->fetchColumn();
$nama = $db . '_' . date('Ymd_His') . '.sql';
try { q("INSERT INTO log_aktivitas (id_user,aktivitas,keterangan) VALUES (?,?,?)", [$_SESSION['u']['id_user'], 'BACKUP', 'Unduh backup ' . $nama . ' dari IP ' . $_SERVER['REMOTE_ADDR']]); } catch (PDOException $x) {}
header('Content-Type: application/sql; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $nama . '"');
$def = fn($s) => preg_replace('/DEFINER\s*=\s*`[^`]*`@`[^`]*`\s*/i', '', $s);
echo "-- Backup database `$db`\n-- Dibuat: " . date('Y-m-d H:i:s') . "\n\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\nCREATE DATABASE IF NOT EXISTS `$db` DEFAULT CHARACTER SET utf8mb4;\nUSE `$db`;\n\n";
$tabel = $pdo->query("SHOW FULL TABLES WHERE Table_type='BASE TABLE'")->fetchAll(PDO::FETCH_NUM);
foreach ($tabel as [$t]) {
  $c = $pdo->query("SHOW CREATE TABLE `$t`")->fetch(PDO::FETCH_NUM)[1];
  echo "-- Tabel `$t`\nDROP TABLE IF EXISTS `$t`;\n$c;\n\n";
  $st = $pdo->query("SELECT * FROM `$t`"); $buf = []; $kol = null;
  while ($r = $st->fetch(PDO::FETCH_ASSOC)) {
    $kol = $kol ?? '(`' . implode('`,`', array_keys($r)) . '`)';
    $buf[] = '(' . implode(',', array_map(fn($v) => $v === null ? 'NULL' : $pdo->quote($v), $r)) . ')';
    if (count($buf) == 100) { echo "INSERT INTO `$t` $kol VALUES\n" . implode(",\n", $buf) . ";\n"; $buf = []; }
  }
  if ($buf) echo "INSERT INTO `$t` $kol VALUES\n" . implode(",\n", $buf) . ";\n";
  echo "\n";
}
foreach ($pdo->query("SHOW FULL TABLES WHERE Table_type='VIEW'")->fetchAll(PDO::FETCH_NUM) as [$v])
  echo "-- View `$v`\nDROP VIEW IF EXISTS `$v`;\n" . $def($pdo->query("SHOW CREATE VIEW `$v`")->fetch(PDO::FETCH_NUM)[1]) . ";\n\n";
echo "DELIMITER ;;\n";
foreach (['FUNCTION', 'PROCEDURE'] as $jenis)
  foreach ($pdo->query("SHOW $jenis STATUS WHERE Db=" . $pdo->quote($db))->fetchAll() as $r)
    echo "DROP $jenis IF EXISTS `{$r['Name']}`;;\n" . $def($pdo->query("SHOW CREATE $jenis `{$r['Name']}`")->fetch(PDO::FETCH_NUM)[2]) . ";;\n\n";
foreach ($pdo->query("SHOW TRIGGERS")->fetchAll() as $r)
  echo "DROP TRIGGER IF EXISTS `{$r['Trigger']}`;;\n" . $def($pdo->query("SHOW CREATE TRIGGER `{$r['Trigger']}`")->fetch(PDO::FETCH_NUM)[2]) . ";;\n\n";
echo "DELIMITER ;\nSET FOREIGN_KEY_CHECKS=1;\n-- Selesai\n";