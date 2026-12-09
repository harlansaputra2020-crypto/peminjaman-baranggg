<?php
require 'config.php'; require 'barcode.php'; need('admin', 'petugas');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  run("UPDATE unit_barang SET no_seri=?,status=? WHERE id_unit=?", [trim($_POST['seri']) ?: null, $_POST['status'], $_POST['id']]);
  header('Location: ' . $_SERVER['REQUEST_URI']); exit;   // tetap di filter yang sama
}
sinkron(); require 'header.php';
$cari = trim($_GET['cari'] ?? ''); $b = (int)($_GET['barang'] ?? 0); $w = []; $p = [];
if ($cari !== '') { $w[] = "(u.kode_unit LIKE ? OR u.no_seri LIKE ?)"; $p[] = "%$cari%"; $p[] = "%$cari%"; }
if ($b) { $w[] = "u.id_barang=?"; $p[] = $b; }
$rows = q("SELECT u.*,b.nama_barang,k.nama_kategori FROM unit_barang u JOIN barang b ON b.id_barang=u.id_barang
  JOIN kategori k ON k.id_kategori=b.id_kategori " . ($w ? 'WHERE ' . implode(' AND ', $w) : '') . " ORDER BY u.kode_unit LIMIT 500", $p)->fetchAll();
$bl = q("SELECT b.id_barang,b.nama_barang,COUNT(u.id_unit) n FROM barang b LEFT JOIN unit_barang u ON u.id_barang=b.id_barang GROUP BY b.id_barang,b.nama_barang ORDER BY b.nama_barang")->fetchAll();
$kls = ['tersedia' => 'dikembalikan', 'dipinjam' => 'disetujui', 'rusak' => '', 'hilang' => 'ditolak'];
?>
<div class="card"><form class="i">
<input name="cari" placeholder="🔎 Scan / ketik kode unit atau no. seri" value="<?= e($cari) ?>" style="flex:1;min-width:230px" autofocus>
<select name="barang"><option value="0">Semua barang</option><?php foreach ($bl as $x) echo "<option value='{$x['id_barang']}'" . ($b == $x['id_barang'] ? ' selected' : '') . ">" . e($x['nama_barang']) . " ({$x['n']} unit)</option>"; ?></select>
<button>Cari</button><a class="btn" style="background:var(--hv);color:var(--pr2)" target="_blank" href="label.php<?= $b ? "?barang=$b" : '' ?>">🖨️ Cetak label<?= $b ? ' barang ini' : ' semua' ?></a></form></div>
<?php if (count($rows) == 1 && strcasecmp($rows[0]['kode_unit'], $cari) == 0): $x = $rows[0]; ?>
<div class="hero" style="background:linear-gradient(120deg,#059669,#06b6d4)"><div><div class="mu">Unit ditemukan</div><h2><?= e($x['nama_barang']) ?></h2>
<p><?= e($x['kode_unit']) ?> · <?= e($x['nama_kategori']) ?> · status <b><?= e($x['status']) ?></b><?= $x['no_seri'] ? ' · S/N ' . e($x['no_seri']) : '' ?></p></div><div style="width:260px;max-width:100%"><?= code128($x['kode_unit'], 70, 2) ?></div></div>
<?php endif; ?>
<div class="card"><table><tr><th>Barcode</th><th>Kode unit</th><th>Barang</th><th>No. seri</th><th>Status</th><th></th></tr>
<?php foreach ($rows as $x): $f = 'f' . $x['id_unit']; ?><tr>
<td style="width:230px"><?= code128($x['kode_unit'], 36, 1) ?></td>
<td><b><?= e($x['kode_unit']) ?></b></td><td><?= e($x['nama_barang']) ?></td>
<td><input form="<?= $f ?>" name="seri" value="<?= e($x['no_seri']) ?>" placeholder="isi no. seri" style="width:150px"></td>
<td><select form="<?= $f ?>" name="status"><?php foreach ($kls as $k => $_) echo "<option" . ($x['status'] == $k ? ' selected' : '') . ">$k</option>"; ?></select></td>
<td><form id="<?= $f ?>" method="post" style="display:inline"><input type="hidden" name="id" value="<?= $x['id_unit'] ?>"><button style="padding:7px 13px">Simpan</button></form>
<a href="label.php?unit=<?= $x['id_unit'] ?>" target="_blank" title="Cetak label unit ini">🖨️</a></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="6" class="mu">Unit tidak ditemukan.</td></tr>'; ?></table></div>
<?php require 'footer.php';