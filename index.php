<?php
require 'config.php'; need(); require 'header.php';
$id = $_SESSION['u']['id_user']; $staff = $r != 'peminjam';
$c = q("SELECT (SELECT COUNT(*) FROM barang) brg,(SELECT COALESCE(SUM(stok),0) FROM barang) stok,
 (SELECT COUNT(*) FROM peminjaman WHERE status='menunggu') mnt,(SELECT COUNT(*) FROM peminjaman WHERE status='disetujui') pjm,
 fn_pinjam_aktif(?) aktif,
 (SELECT COUNT(*) FROM peminjaman WHERE status='disetujui' AND tgl_kembali_rencana<CURDATE()) telat,
 (SELECT COALESCE(SUM(denda),0) FROM pengembalian WHERE denda_lunas=0) tunggak,
 (SELECT COUNT(*) FROM peminjaman WHERE id_user=? AND status='disetujui' AND tgl_kembali_rencana<CURDATE()) telat_saya,
 (SELECT COALESCE(SUM(r.denda),0) FROM pengembalian r JOIN peminjaman p ON p.id_peminjaman=r.id_peminjaman WHERE p.id_user=? AND r.denda_lunas=0) denda_saya", [$id, $id, $id])->fetch();
$cards = $staff
  ? [['📦', 'Jenis barang', $c['brg'], '#6366f1'], ['🧰', 'Stok tersedia', $c['stok'], '#06b6d4'], ['⏳', 'Menunggu persetujuan', $c['mnt'], '#f59e0b'], ['🤝', 'Sedang dipinjam', $c['pjm'], '#ec4899'], ['⏰', 'Terlambat dikembalikan', $c['telat'], '#d1344a'], ['💸', 'Denda belum dibayar', rp($c['tunggak']), '#d1344a']]
  : [['🤝', 'Peminjaman aktif saya', $c['aktif'], '#ec4899'], ['⏰', 'Terlambat dikembalikan', $c['telat_saya'], '#d1344a'], ['💸', 'Denda belum dibayar', rp($c['denda_saya']), '#d1344a'], ['🧰', 'Stok tersedia', $c['stok'], '#06b6d4']];
$rows = q("SELECT p.id_peminjaman,b.nama_barang,u.nama_lengkap,p.jumlah,p.tgl_kembali_rencana,p.status FROM peminjaman p
  JOIN barang b ON b.id_barang=p.id_barang JOIN users u ON u.id_user=p.id_user " . ($staff ? '' : 'WHERE p.id_user=' . (int)$id) . " ORDER BY p.id_peminjaman DESC LIMIT 6")->fetchAll();
?>
<div class="hero"><div><div class="mu"><?= date('d M Y') ?></div><h2>Halo, <?= e(strtok($_SESSION['u']['nama_lengkap'], ' ')) ?> 👋</h2>
<p><?= $staff ? 'Pantau pengajuan, setujui peminjaman, dan catat pengembalian dalam satu tempat.' : 'Pinjam alat praktik dengan mudah. Boleh meminjam lebih dari satu barang sekaligus, selama stok tersedia.' ?></p>
<a class="btn" href="pinjam.php"><?= $staff ? 'Kelola peminjaman →' : 'Ajukan peminjaman →' ?></a></div><div class="orb">📦</div></div>
<div class="grid"><?php foreach ($cards as $k) echo "<div class='card' style='--c:$k[3]'><div class='ic'>$k[0]</div><div><div class='mu'>" . e($k[1]) . "</div><div class='num'>" . e($k[2]) . "</div></div></div>"; ?></div>
<div class="card"><div class="row" style="margin-bottom:8px"><b style="font-size:17px">Peminjaman terbaru</b><a href="pinjam.php">Lihat semua →</a></div>
<table><tr><th>#</th><?= $staff ? '<th>Peminjam</th>' : '' ?><th>Barang</th><th>Jml</th><th>Rencana kembali</th><th>Status</th></tr>
<?php foreach ($rows as $x) echo "<tr><td>{$x['id_peminjaman']}</td>" . ($staff ? '<td>' . e($x['nama_lengkap']) . '</td>' : '') . "<td>" . e($x['nama_barang']) . "</td><td>{$x['jumlah']}</td><td>{$x['tgl_kembali_rencana']}</td><td><span class='s {$x['status']}'>{$x['status']}</span></td></tr>";
if (!$rows) echo '<tr><td colspan="6" class="mu">Belum ada peminjaman.</td></tr>'; ?></table></div>
<div class="card mu">Alur: menunggu → disetujui → dikembalikan (atau ditolak). Denda Rp2.000 per hari per unit sejak tanggal rencana kembali. Denda dicatat saat barang dikembalikan, lalu ditandai lunas oleh petugas setelah dibayar.</div>
<?php require 'footer.php';