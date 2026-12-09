<?php
require 'config.php'; need(); require 'header.php';
$syarat = [
  ['👤', 'Akun aktif', 'Peminjam harus punya akun aktif di aplikasi ini (siswa/guru Lab RPL SMK PGRI 2 Ponorogo). Akun nonaktif tidak bisa masuk.'],
  ['📝', 'Ajukan lewat aplikasi', 'Setiap peminjaman wajib diajukan online di menu Peminjaman. Barang baru boleh dibawa setelah status <b>disetujui</b> oleh petugas.'],
  ['🔢', 'Boleh lebih dari 3 barang', 'Tidak ada batas jumlah peminjaman aktif. Ajukan satu per satu untuk tiap barang, selama stok masih tersedia dan semuanya bisa dikembalikan tepat waktu.'],
  ['📦', 'Sesuai stok tersedia', 'Jumlah yang diajukan tidak boleh melebihi stok tersedia. Barang dengan stok 0 tidak muncul di daftar pengajuan.'],
  ['📅', 'Tanggal kembali jelas', 'Tentukan tanggal pinjam dan tanggal rencana kembali saat mengajukan. Tanggal kembali tidak boleh sebelum tanggal pinjam.'],
  ['🧾', 'Simpan struk', 'Struk peminjaman dicetak setelah disetujui. Tunjukkan struk saat mengambil dan mengembalikan barang.'],
  ['🔧', 'Jaga kondisi barang', 'Barang dikembalikan dalam kondisi seperti saat dipinjam. Kondisi saat kembali (baik / rusak ringan / rusak berat) dicatat petugas.'],
  ['💸', 'Denda keterlambatan', 'Denda ' . rp(2000) . ' per hari per unit sejak tanggal rencana kembali. Denda dicatat saat barang dikembalikan dan harus dibayar ke petugas.'],
];
$tips = [
  ['⏰', 'Ajukan lebih awal', 'Ajukan minimal sehari sebelum dipakai agar petugas sempat memeriksa dan menyetujui.'],
  ['🗓️', 'Beri jarak waktu kembali', 'Pilih tanggal kembali yang realistis. Lebih baik memperkirakan sedikit lebih lama daripada terlambat dan kena denda.'],
  ['🔍', 'Cek barang saat diambil', 'Periksa kelengkapan (kabel, charger, adaptor) dan kondisi fisik bersama petugas sebelum dibawa.'],
  ['🏷️', 'Catat kode unit', 'Setiap unit punya barcode sendiri (contoh BRG-001-003). Ingat atau foto labelnya agar tidak tertukar saat dikembalikan.'],
  ['🔒', 'Simpan dengan aman', 'Jangan meminjamkan lagi ke orang lain. Bawa dalam tas/wadah yang aman dan jauhkan dari air serta panas.'],
  ['⚠️', 'Lapor jika bermasalah', 'Kalau rusak, hilang, atau tidak bisa mengembalikan tepat waktu, segera lapor ke petugas, jangan menunggu.'],
  ['🔁', 'Kembalikan di jam kerja', 'Kembalikan saat petugas ada supaya pengembalian langsung dicatat dan struk pengembalian bisa dicetak.'],
  ['💡', 'Pantau di Beranda', 'Peminjaman aktif dan denda yang belum dibayar selalu tampil di Beranda dan menu Peminjaman.'],
];
$alur = ['Ajukan', 'Menunggu', 'Disetujui', 'Ambil barang', 'Kembalikan', 'Bayar denda (jika ada)'];
?>
<div class="hero"><div><div class="mu">Panduan Lab RPL</div><h2>Syarat &amp; Tips Peminjaman</h2>
<p>Baca ketentuan ini sebelum mengajukan peminjaman supaya prosesnya lancar dan bebas denda.</p>
<a class="btn" href="pinjam.php">Ke halaman peminjaman →</a></div><div class="orb">📋</div></div>

<div class="card"><b style="font-size:17px">Alur peminjaman</b>
<div class="row" style="margin-top:14px;flex-wrap:wrap;justify-content:flex-start;gap:10px">
<?php foreach ($alur as $i => $a) echo '<span class="s disetujui">' . ($i + 1) . '. ' . e($a) . '</span>' . ($i < count($alur) - 1 ? '<span class="mu">→</span>' : ''); ?>
</div>
<div class="mu" style="margin-top:12px">Jika pengajuan ditolak, petugas mencantumkan alasannya di kolom Catatan.</div></div>

<h2 style="margin:26px 0 14px;font-size:22px">📜 Syarat peminjaman</h2>
<div class="pg"><?php foreach ($syarat as $i => $x): ?>
<div class="pc" style="animation:rise .5s both;animation-delay:<?= $i * .05 ?>s">
  <div class="row"><div class="em"><?= $x[0] ?></div><span class="mono">Syarat <?= $i + 1 ?></span></div>
  <div><h3><?= e($x[1]) ?></h3><div class="mu" style="margin-top:6px"><?= $x[2] ?></div></div>
</div><?php endforeach; ?></div>

<h2 style="margin:30px 0 14px;font-size:22px">💡 Tips peminjaman</h2>
<div class="pg"><?php foreach ($tips as $i => $x): ?>
<div class="pc low" style="animation:rise .5s both;animation-delay:<?= $i * .05 ?>s">
  <div class="row"><div class="em"><?= $x[0] ?></div><span class="mono">Tips <?= $i + 1 ?></span></div>
  <div><h3><?= e($x[1]) ?></h3><div class="mu" style="margin-top:6px"><?= e($x[2]) ?></div></div>
</div><?php endforeach; ?></div>

<div class="card" style="margin-top:22px"><b>Contoh hitungan denda</b>
<div class="mu" style="margin-top:6px">Meminjam 2 unit, terlambat 3 hari: <?= rp(2000) ?> × 3 hari × 2 unit = <b style="color:var(--tx)"><?= rp(2000 * 3 * 2) ?></b>.</div></div>
<?php require 'footer.php';