<?php
require 'config.php'; require 'barcode.php'; need('admin', 'petugas'); sinkron();
$w = '1'; $p = []; $judul = 'Semua unit (massal)';
if (!empty($_GET['barang'])) { $w = 'u.id_barang=?'; $p[] = (int)$_GET['barang']; $judul = 'Per barang'; }
if (!empty($_GET['unit']))   { $w = 'u.id_unit=?'; $p = [(int)$_GET['unit']]; $judul = 'Satuan'; }
$rows = q("SELECT u.kode_unit,b.nama_barang,k.nama_kategori FROM unit_barang u JOIN barang b ON b.id_barang=u.id_barang
  JOIN kategori k ON k.id_kategori=b.id_kategori WHERE $w ORDER BY u.kode_unit", $p)->fetchAll();
$satuan = count($rows) == 1;
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Label Barcode</title><style>
@page{size:A4;margin:8mm}
*{box-sizing:border-box}
body{margin:0;padding:16px;font:12px 'Segoe UI',Arial,sans-serif;background:#eee;color:#000}
.bar{display:flex;gap:10px;align-items:center;margin-bottom:14px;flex-wrap:wrap}
button,.bk{padding:9px 16px;border:0;border-radius:8px;background:#4f46e5;color:#fff;font:700 13px inherit;cursor:pointer;text-decoration:none}
.bk{background:#64748b}
.g{display:grid;grid-template-columns:repeat(<?= $satuan ? 1 : 3 ?>,1fr);gap:8px;<?= $satuan ? 'max-width:260px' : '' ?>}
.l{background:#fff;border:1px dashed #999;border-radius:6px;padding:7px 9px;text-align:center;break-inside:avoid;page-break-inside:avoid}
.l small{display:block;font-size:9px;letter-spacing:.6px;font-weight:700;color:#444}
.l svg{margin:3px 0}
.l b{display:block;font-size:15px;letter-spacing:1.5px;margin-top:2px}.l span{font-size:10.5px;color:#333}
@media screen and (max-width:640px){.g{grid-template-columns:repeat(<?= $satuan ? 1 : 2 ?>,1fr)}}
@media print{body{background:#fff;padding:0}.bar{display:none}.l{border-color:#bbb}}
</style></head><body><div class="bar"><button onclick="print()">🖨️ Cetak</button><a class="bk" href="unit.php">← Kembali</a>
<span>Mode: <b><?= $judul ?></b> · <?= count($rows) ?> label · Code 128 · cetak dengan skala 100%</span></div>
<div class="g"><?php foreach ($rows as $x) echo "<div class='l'><small>SMK PGRI 2 PONOROGO · LAB RPL</small>" . code128($x['kode_unit'], 44, 2) . "<b>" . e($x['kode_unit']) . "</b><span>" . e($x['nama_barang']) . " · " . e($x['nama_kategori']) . "</span></div>"; ?></div>
<?php if (!$rows) echo '<p>Tidak ada unit.</p>'; ?></body></html>