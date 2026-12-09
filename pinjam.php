<?php
require 'config.php'; need();
$me = $_SESSION['u']; $staff = $me['role'] != 'peminjam'; $p = $_POST;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $a = $p['act'] ?? '';
  if ($a == 'ajukan' && $me['role'] == 'peminjam')
    run("CALL sp_ajukan_peminjaman(?,?,?,?,?)", [$me['id_user'], $p['barang'], $p['jumlah'], $p['pinjam'], $p['kembali']]);
  elseif ($staff && $a == 'setuju') run("CALL sp_setujui_peminjaman(?,?)", [$p['id'], $me['id_user']]);
  elseif ($staff && $a == 'lunas') { run("UPDATE pengembalian SET denda_lunas=1 WHERE id_peminjaman=? AND denda>0", [$p['id']]);
    q("INSERT INTO log_aktivitas (id_user,aktivitas,keterangan) VALUES (?,?,?)", [$me['id_user'], 'DENDA LUNAS', 'Denda peminjaman ' . (int)$p['id'] . ' dibayar']); }
  elseif ($staff && $a == 'tolak') { run("CALL sp_tolak_peminjaman(?,?,?)", [$p['id'], $me['id_user'], $p['catatan'] ?: 'Ditolak']); }
  elseif ($staff && $a == 'kembali') run("CALL sp_proses_pengembalian(?,?,?,?)", [$p['id'], $me['id_user'], $p['tgl'], $p['kondisi']]);
  back();
}
require 'header.php';
if ($me['role'] == 'peminjam'): $bs = q("SELECT id_barang,nama_barang,stok FROM barang WHERE stok>0 ORDER BY nama_barang")->fetchAll(); ?>
<div class="card"><b>Ajukan peminjaman</b> <small>(boleh mengajukan lebih dari 3 barang)</small>
<form method="post" class="i" style="margin-top:8px"><input type="hidden" name="act" value="ajukan">
<select name="barang"><?php foreach ($bs as $b) echo "<option value='{$b['id_barang']}'>" . e($b['nama_barang']) . " (stok {$b['stok']})</option>"; ?></select>
<input name="jumlah" type="number" min="1" value="1" style="width:70px">
Pinjam <input name="pinjam" type="date" value="<?= date('Y-m-d') ?>" required> Kembali <input name="kembali" type="date" value="<?= date('Y-m-d', strtotime('+3 days')) ?>" required>
<button>Ajukan</button></form></div>
<?php endif;
$rows = q("SELECT p.*,u.nama_lengkap peminjam,b.nama_barang,t.nama_lengkap petugas,
  fn_hitung_denda(p.tgl_kembali_rencana,CURDATE(),p.jumlah) denda_skrg,GREATEST(DATEDIFF(CURDATE(),p.tgl_kembali_rencana),0) telat_skrg,
  r.denda denda_akhir,r.denda_lunas,r.hari_terlambat hari_akhir
  FROM peminjaman p JOIN users u ON u.id_user=p.id_user JOIN barang b ON b.id_barang=p.id_barang
  LEFT JOIN users t ON t.id_user=p.id_petugas LEFT JOIN pengembalian r ON r.id_peminjaman=p.id_peminjaman " . ($staff ? '' : 'WHERE p.id_user=' . (int)$me['id_user']) . " ORDER BY p.id_peminjaman DESC")->fetchAll();
?>
<div class="card"><table><tr><th>#</th><?= $staff ? '<th>Peminjam</th>' : '' ?><th>Barang</th><th>Jml</th><th>Pinjam</th><th>Rencana kembali</th><th>Status</th><th>Petugas</th><th>Catatan</th><th>Struk</th><?= $staff ? '<th>Aksi</th>' : '' ?></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['id_peminjaman'] ?></td><?= $staff ? '<td>' . e($r['peminjam']) . '</td>' : '' ?>
<td><?= e($r['nama_barang']) ?></td><td><?= $r['jumlah'] ?></td><td><?= $r['tgl_pinjam'] ?></td><td><?= $r['tgl_kembali_rencana'] ?></td>
<td><span class="s <?= $r['status'] ?>"><?= $r['status'] ?></span><?php if ($r['status'] == 'disetujui' && $r['telat_skrg'] > 0) echo '<br><small style="color:#d1344a;font-weight:600">⚠ Terlambat ' . $r['telat_skrg'] . ' hari · denda berjalan ' . rp($r['denda_skrg']) . '</small>';
 if ($r['status'] == 'dikembalikan' && $r['denda_akhir'] > 0) echo '<br><small style="color:' . ($r['denda_lunas'] ? '#0f8a5f' : '#d1344a') . ';font-weight:600">Denda ' . rp($r['denda_akhir']) . ' (' . $r['hari_akhir'] . ' hari) · ' . ($r['denda_lunas'] ? 'lunas' : 'belum lunas') . '</small>'; ?></td>
<td><?= e($r['petugas']) ?></td><td><?= e($r['catatan']) ?></td>
<td><?php if ($r['status'] == 'disetujui') echo "<a href='struk.php?id={$r['id_peminjaman']}&jenis=pinjam' target='_blank'>🧾 Struk</a>"; elseif ($r['status'] == 'dikembalikan') echo "<a href='struk.php?id={$r['id_peminjaman']}&jenis=kembali' target='_blank'>🧾 Struk</a>"; ?></td>
<?php if ($staff): ?><td>
<?php if ($r['status'] == 'menunggu'): ?>
<form method="post" class="i"><input type="hidden" name="id" value="<?= $r['id_peminjaman'] ?>">
<button class="g" name="act" value="setuju">Setujui</button><input name="catatan" placeholder="Alasan tolak" style="width:120px"><button class="r" name="act" value="tolak">Tolak</button></form>
<?php elseif ($r['status'] == 'disetujui'): ?>
<form method="post" class="i"><input type="hidden" name="id" value="<?= $r['id_peminjaman'] ?>"><input type="hidden" name="act" value="kembali">
<input type="date" name="tgl" value="<?= date('Y-m-d') ?>" data-r="<?= $r['tgl_kembali_rencana'] ?>" data-j="<?= $r['jumlah'] ?>" oninput="dn(this)"><select name="kondisi"><option>baik</option><option>rusak ringan</option><option>rusak berat</option></select><span class="dn" style="font-weight:600"></span><button>Kembalikan</button></form>
<?php elseif ($r['status'] == 'dikembalikan' && $r['denda_akhir'] > 0 && !$r['denda_lunas']): ?>
<form method="post" onsubmit="return confirm('Denda <?= rp($r['denda_akhir']) ?> sudah dibayar?')"><input type="hidden" name="id" value="<?= $r['id_peminjaman'] ?>"><button class="g" name="act" value="lunas">Tandai lunas</button></form>
<?php endif; ?></td><?php endif; ?></tr><?php endforeach; ?></table></div>
<script>
function dn(el){var d=Math.round((new Date(el.value)-new Date(el.dataset.r))/864e5),s=el.closest('form').querySelector('.dn');
 s.textContent=d>0?'Terlambat '+d+' hari · denda Rp'+(d*el.dataset.j*2000).toLocaleString('id-ID'):'Tepat waktu';s.style.color=d>0?'#d1344a':'#0f8a5f'}
document.querySelectorAll('input[name=tgl]').forEach(dn)
</script>
<?php require 'footer.php';