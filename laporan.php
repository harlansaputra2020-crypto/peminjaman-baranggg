<?php
require 'config.php'; need('admin', 'petugas'); require 'header.php';
$dn = q("SELECT COALESCE(SUM(denda),0) tagih, COALESCE(SUM(IF(denda_lunas=1,denda,0)),0) lunas FROM pengembalian")->fetch();
$tot = $dn['lunas']; $ringkas = 'denda ditagih <b>' . rp($dn['tagih']) . '</b> · terkumpul <b>' . rp($dn['lunas']) . '</b> · belum dibayar <b>' . rp($dn['tagih'] - $dn['lunas']) . '</b>';
$lap = q("SELECT * FROM v_laporan_peminjaman ORDER BY id_peminjaman DESC")->fetchAll();
$log = q("SELECT l.*,u.username FROM log_aktivitas l LEFT JOIN users u ON u.id_user=l.id_user ORDER BY id_log DESC LIMIT 50")->fetchAll();
?>
<div class="card"><div class="pt"><h2>Laporan Peminjaman Barang</h2>Lab RPL SMK PGRI 2 Ponorogo · dicetak <?= date('d-m-Y H:i') ?> · <?= $ringkas ?></div>
<div class="row np" style="margin-bottom:8px"><span><b>Laporan peminjaman</b> · <?= $ringkas ?></span><span><button onclick="print()">🖨️ Cetak</button> <?php if ($_SESSION['u']['role'] == 'admin') echo '<a href="backup.php">⬇️ Unduh backup .sql</a>'; ?></span></div>
<table><tr><th>#</th><th>Peminjam</th><th>Barang</th><th>Kategori</th><th>Jml</th><th>Pinjam</th><th>Rencana</th><th>Kembali</th><th>Denda</th><th>Status</th></tr>
<?php foreach ($lap as $r) echo "<tr><td>{$r['id_peminjaman']}</td><td>" . e($r['peminjam']) . "</td><td>" . e($r['nama_barang']) . "</td><td>" . e($r['nama_kategori']) . "</td><td>{$r['jumlah']}</td><td>{$r['tgl_pinjam']}</td><td>{$r['tgl_kembali_rencana']}</td><td>" . e($r['tgl_kembali']) . "</td><td>" . rp($r['denda']) . "</td><td>{$r['status']}</td></tr>"; ?></table></div>
<div class="card np"><b>Log aktivitas (50 terakhir)</b><table><tr><th>Waktu</th><th>User</th><th>Aktivitas</th><th>Keterangan</th></tr>
<?php foreach ($log as $l) echo "<tr><td>{$l['waktu']}</td><td>" . e($l['username']) . "</td><td>" . e($l['aktivitas']) . "</td><td>" . e($l['keterangan']) . "</td></tr>"; ?></table></div>
<?php require 'footer.php';