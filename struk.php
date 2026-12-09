<?php
// Struk peminjaman (?jenis=pinjam) dan pengembalian (?jenis=kembali): struk.php?id=NO&jenis=pinjam|kembali[&auto=1]
require 'config.php'; require 'barcode.php'; need();
$me = $_SESSION['u']; $id = (int)($_GET['id'] ?? 0); $jenis = ($_GET['jenis'] ?? 'pinjam') == 'kembali' ? 'kembali' : 'pinjam';
$d = q("SELECT p.*,u.nama_lengkap peminjam,u.username,b.nama_barang,b.kode_barang,k.nama_kategori,t.nama_lengkap petugas_setuju,
  r.tgl_kembali,r.denda_lunas,r.kondisi_kembali,r.hari_terlambat,r.denda,r.id_pengembalian,tk.nama_lengkap petugas_kembali
  FROM peminjaman p JOIN users u ON u.id_user=p.id_user JOIN barang b ON b.id_barang=p.id_barang JOIN kategori k ON k.id_kategori=b.id_kategori
  LEFT JOIN users t ON t.id_user=p.id_petugas LEFT JOIN pengembalian r ON r.id_peminjaman=p.id_peminjaman LEFT JOIN users tk ON tk.id_user=r.id_petugas
  WHERE p.id_peminjaman=?", [$id])->fetch();
if (!$d || ($me['role'] == 'peminjam' && $d['id_user'] != $me['id_user'])) exit('Akses ditolak atau data tidak ditemukan');
if ($d['status'] == 'dikembalikan') $jenis = 'kembali';   // sudah dikembalikan: hanya 1 struk gabungan
$ok = $jenis == 'pinjam' ? in_array($d['status'], ['disetujui', 'dikembalikan']) : $d['status'] == 'dikembalikan';
$tgl = fn($s) => $s ? date('d-m-Y', strtotime($s)) : '-';
$no = 'PJM-' . str_pad($d['id_peminjaman'], 4, '0', STR_PAD_LEFT);
$pet = $jenis == 'pinjam' ? $d['petugas_setuju'] : $d['petugas_kembali'];
$tampil = fn($a, $b) => "<div class='r'><span>$a</span><b>" . e($b) . "</b></div>";
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Struk <?= $jenis == 'pinjam' ? 'Peminjaman' : 'Peminjaman dan Pengembalian' ?> <?= e($no) ?></title><style>
@page{size:80mm auto;margin:0}
*{box-sizing:border-box}
body{margin:0;padding:22px 12px;background:#e7ebef;font:12.5px/1.5 'IBM Plex Mono',ui-monospace,Consolas,'Courier New',monospace;color:#111;display:flex;flex-direction:column;align-items:center;gap:14px}
.bar{display:flex;gap:8px;flex-wrap:wrap;justify-content:center;font-family:'Segoe UI',Arial,sans-serif}
.bar a,.bar button{padding:9px 16px;border:0;border-radius:8px;background:#0e7c86;color:#fff;font:600 13px 'Segoe UI',Arial,sans-serif;cursor:pointer;text-decoration:none}.bar a{background:#64748b}
.k{width:302px;max-width:100%;background:#fff;padding:18px 16px 22px;box-shadow:0 14px 30px -18px #0f1b2d88;
 -webkit-mask:radial-gradient(7px at 50% 100%,#0000 98%,#000) bottom/14px 51% repeat-x,linear-gradient(#000 0 0) top/100% 52% no-repeat;mask:radial-gradient(7px at 50% 100%,#0000 98%,#000) bottom/14px 51% repeat-x,linear-gradient(#000 0 0) top/100% 52% no-repeat}
.c{text-align:center}.h{font:700 15px 'Segoe UI',Arial,sans-serif;letter-spacing:.3px}.sm{font-size:11px;color:#444}
.t{margin:8px 0;padding:5px 0;border-top:1px dashed #111;border-bottom:1px dashed #111;text-align:center;font-weight:700;letter-spacing:1px}
.dv{border-top:1px dashed #777;margin:8px 0}
.r{display:flex;justify-content:space-between;gap:10px}.r span{color:#444;white-space:nowrap}.r b{font-weight:600;text-align:right;overflow-wrap:anywhere}
.tot{font-size:14px}.tot b{font-weight:700}
.bad{color:#b3202f}.good{color:#0b7a50}
.ttd{display:flex;justify-content:space-between;margin-top:14px;text-align:center;font-size:11px}.ttd div{width:46%}.ttd i{display:block;height:34px;border-bottom:1px solid #111}
.bc{margin:10px auto 2px;width:200px}
@media print{body{background:#fff;padding:0;display:block}.bar{display:none}.k{width:80mm;box-shadow:none;-webkit-mask:none;mask:none;padding:4mm 4mm 8mm;margin:0}}
</style></head><body>
<div class="bar"><button onclick="print()">🖨️ Cetak struk</button><a href="pinjam.php">← Kembali</a></div>
<div class="k">
<?php if (!$ok): ?>
  <div class="c"><div class="h">Struk belum tersedia</div><p><?= $jenis == 'pinjam' ? 'Struk peminjaman terbit setelah pengajuan disetujui.' : 'Struk pengembalian terbit setelah barang dikembalikan.' ?><br>Status saat ini: <b><?= e($d['status']) ?></b></p></div>
<?php else: ?>
  <div class="c"><div class="h">SMK PGRI 2 PONOROGO</div><div class="sm">Lab RPL · Peminjaman Alat</div></div>
  <div class="t">STRUK <?= $jenis == 'pinjam' ? 'PEMINJAMAN' : 'PEMINJAMAN &amp; PENGEMBALIAN' ?></div>
  <?= $tampil('No. struk', $no) ?>
  <?= $tampil('Dicetak', date('d-m-Y H:i')) ?>
  <div class="dv"></div>
  <?= $tampil('Peminjam', $d['peminjam']) ?>
  <?= $tampil('Barang', $d['nama_barang']) ?>
  <?= $tampil('Kode', $d['kode_barang'] . ' · ' . $d['nama_kategori']) ?>
  <?= $tampil('Jumlah', $d['jumlah'] . ' unit') ?>
  <div class="dv"></div>
  <?= $tampil('Tgl pinjam', $tgl($d['tgl_pinjam'])) ?>
  <?= $tampil('Wajib kembali', $tgl($d['tgl_kembali_rencana'])) ?>
  <?php if ($jenis == 'kembali'): ?>
    <?= $tampil('Tgl kembali', $tgl($d['tgl_kembali'])) ?>
    <?= $tampil('Kondisi', $d['kondisi_kembali']) ?>
    <?= $tampil('Terlambat', $d['hari_terlambat'] . ' hari') ?>
    <div class="dv"></div>
    <div class="r tot"><span>DENDA</span><b class="<?= $d['denda'] > 0 ? 'bad' : 'good' ?>"><?= rp($d['denda']) ?></b></div>
    <div class="sm c" style="margin-top:6px"><?= $d['denda'] > 0 ? rp(2000) . ' x ' . $d['hari_terlambat'] . ' hari x ' . $d['jumlah'] . ' unit' : 'Tepat waktu, tidak ada denda' ?></div>
    <?php if ($d['denda'] > 0) echo $tampil('Status denda', $d['denda_lunas'] ? 'LUNAS' : 'BELUM LUNAS'); ?>
  <?php else: ?>
    <div class="dv"></div>
    <div class="sm">Ketentuan: kembalikan barang paling lambat tanggal di atas. Denda keterlambatan <?= rp(2000) ?> per hari per unit.</div>
  <?php endif; ?>
  <div class="dv"></div>
  <?php if ($jenis == 'kembali') { echo $tampil('Petugas setuju', $d['petugas_setuju'] ?: '-') . $tampil('Petugas terima', $d['petugas_kembali'] ?: '-'); } else echo $tampil('Petugas', $pet ?: '-'); ?>
  <div class="ttd"><div><i></i>Peminjam</div><div><i></i>Petugas</div></div>
  <div class="bc"><?= code128($no, 40, 2) ?></div>
  <div class="c sm"><?= e($no) ?><br>Simpan struk ini sebagai bukti.</div>
<?php endif; ?>
</div>
<?php if (!empty($_GET['auto']) && $ok) echo '<script>addEventListener("load",()=>print())</script>'; ?>
</body></html>