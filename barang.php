<?php
require 'config.php'; require 'barcode.php'; need();
$adm = in_array($_SESSION['u']['role'], ['admin', 'petugas']);
if ($adm && $_SERVER['REQUEST_METHOD'] == 'POST') {
  $p = $_POST;
  if (isset($p['hapus'])) run("DELETE FROM barang WHERE id_barang=?", [$p['hapus']]);
  elseif (!empty($p['id'])) run("UPDATE barang SET id_kategori=?,kode_barang=?,nama_barang=?,stok=?,kondisi=?,keterangan=? WHERE id_barang=?",
      [$p['kat'], $p['kode'], $p['nama'], $p['stok'], $p['kondisi'], $p['ket'], $p['id']]);
  else run("INSERT INTO barang (id_kategori,kode_barang,nama_barang,stok,kondisi,keterangan) VALUES (?,?,?,?,?,?)",
      [$p['kat'], $p['kode'], $p['nama'], $p['stok'], $p['kondisi'], $p['ket']]);
  sinkron();   // buat barcode unit sesuai stok
  back();
}
require 'header.php';
$kat = q("SELECT * FROM kategori")->fetchAll();
$ed = $adm && isset($_GET['edit']) ? q("SELECT * FROM barang WHERE id_barang=?", [$_GET['edit']])->fetch() : null;
$ico = ['Komputer' => '💻', 'Jaringan' => '🌐', 'Elektronika' => '🔌', 'Presentasi' => '📽️'];
$kon = ['baik' => 'dikembalikan', 'rusak ringan' => '', 'rusak berat' => 'ditolak'];
if ($adm): ?>
<div class="card"><details <?= $ed ? 'open' : '' ?>><summary><?= $ed ? '✏️ Ubah barang' : '＋ Tambah barang baru' ?></summary>
<form method="post" class="i" style="margin-top:16px"><input type="hidden" name="id" value="<?= e($ed['id_barang'] ?? '') ?>">
<select name="kat"><?php foreach ($kat as $k) echo "<option value='{$k['id_kategori']}'" . (($ed['id_kategori'] ?? 0) == $k['id_kategori'] ? ' selected' : '') . ">" . e($k['nama_kategori']) . "</option>"; ?></select>
<input name="kode" placeholder="Kode (BRG-010)" value="<?= e($ed['kode_barang'] ?? '') ?>" required>
<input name="nama" placeholder="Nama barang" value="<?= e($ed['nama_barang'] ?? '') ?>" required>
<input name="stok" type="number" min="0" value="<?= e($ed['stok'] ?? 0) ?>" style="width:90px" title="Stok">
<select name="kondisi"><?php foreach (['baik', 'rusak ringan', 'rusak berat'] as $o) echo "<option" . (($ed['kondisi'] ?? '') == $o ? ' selected' : '') . ">$o</option>"; ?></select>
<input name="ket" placeholder="Keterangan" value="<?= e($ed['keterangan'] ?? '') ?>"><button>Simpan</button>
<?php if ($ed) echo '<a href="barang.php">Batal</a>'; ?></form></details></div>
<?php endif;
$s = '%' . ($_GET['cari'] ?? '') . '%';
$rows = q("SELECT * FROM v_inventaris_barang WHERE nama_barang LIKE ? OR kode_barang LIKE ? OR barcode LIKE ? ORDER BY nama_kategori,nama_barang", [$s, $s, $s])->fetchAll();
?>
<form class="i" style="margin-bottom:20px"><input name="cari" placeholder="🔍 Cari nama, kode, atau barcode…" value="<?= e($_GET['cari'] ?? '') ?>" style="flex:1;min-width:220px"><button>Cari</button></form>
<div class="pg"><?php foreach ($rows as $i => $b):
  $pct = round($b['stok_tersedia'] / max(1, $b['total_aset']) * 100); $low = $b['stok_tersedia'] <= 2 ? ' low' : ''; ?>
<div class="pc<?= $low ?>" style="animation-delay:<?= min($i, 10) * .05 ?>s">
  <div class="row"><div class="em"><?= $ico[$b['nama_kategori']] ?? '📦' ?></div><span class="s <?= $kon[$b['kondisi']] ?>"><?= e($b['kondisi']) ?></span></div>
  <div><h3><?= e($b['nama_barang']) ?></h3><div class="mono"><?= e($b['kode_barang']) ?> · <?= e($b['nama_kategori']) ?></div></div>
  <div><div class="row mu"><span>Tersedia <b style="color:var(--tx)"><?= $b['stok_tersedia'] ?></b> dari <?= $b['total_aset'] ?></span><span><?= $b['sedang_dipinjam'] ?> dipinjam</span></div>
  <div class="bar" style="margin-top:8px"><i style="width:<?= $pct ?>%"></i></div></div>
  <?php if ($adm): ?><div class="row"><a href="?edit=<?= $b['id_barang'] ?>">✏️ Ubah</a><a href="unit.php?barang=<?= $b['id_barang'] ?>">🏷️ Barcode</a>
  <form method="post" onsubmit="return confirm('Hapus barang ini?')"><button class="r" name="hapus" value="<?= $b['id_barang'] ?>" style="padding:7px 13px">Hapus</button></form></div><?php endif; ?>
</div><?php endforeach; if (!$rows) echo '<div class="card mu">Barang tidak ditemukan.</div>'; ?></div>
<?php require 'footer.php';