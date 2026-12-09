<?php
require 'config.php'; need('admin');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $p = $_POST;
  if (isset($p['toggle'])) run("UPDATE users SET status=IF(status='aktif','nonaktif','aktif') WHERE id_user=? AND id_user<>?", [$p['toggle'], $_SESSION['u']['id_user']]);
  else run("INSERT INTO users (nama_lengkap,username,password,role,no_telp) VALUES (?,?,SHA2(?,256),?,?)", [$p['nama'], $p['username'], $p['password'], $p['role'], $p['telp']]);
  back();
}
require 'header.php'; $rows = q("SELECT * FROM users ORDER BY id_user")->fetchAll(); ?>
<div class="card"><b>Tambah pengguna</b><form method="post" class="i" style="margin-top:8px">
<input name="nama" placeholder="Nama lengkap" required><input name="username" placeholder="Username" required><input name="password" placeholder="Password" required>
<select name="role"><option>peminjam</option><option>petugas</option><option>admin</option></select><input name="telp" placeholder="No. telp"><button>Tambah</button></form></div>
<div class="card"><table><tr><th>ID</th><th>Nama</th><th>Username</th><th>Role</th><th>Telp</th><th>Status</th><th></th></tr>
<?php foreach ($rows as $u): ?><tr><td><?= $u['id_user'] ?></td><td><?= e($u['nama_lengkap']) ?></td><td><?= e($u['username']) ?></td><td><?= $u['role'] ?></td><td><?= e($u['no_telp']) ?></td><td><?= $u['status'] ?></td>
<td><form method="post"><button name="toggle" value="<?= $u['id_user'] ?>"><?= $u['status'] == 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?></button></form></td></tr><?php endforeach; ?></table></div>
<?php require 'footer.php';
