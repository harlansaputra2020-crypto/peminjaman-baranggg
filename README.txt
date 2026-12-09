APLIKASI PEMINJAMAN BARANG (PHP + MySQL/MariaDB)

Pasang di XAMPP:
1. Start Apache dan MySQL di XAMPP Control Panel.
2. Salin folder "peminjaman-app" ke C:\xampp\htdocs\
3. Pastikan database db_peminjaman_barang sudah ada (hasil pengerjaan soal).
   Jika belum: phpMyAdmin > Import > db/db_peminjaman_barang.sql
4. Buka http://localhost/peminjaman-app/login.php
5. Jika MySQL memakai password root, ubah di config.php.

Akun (dari data sampel soal):
  admin / admin123 | petugas1 / petugas123 | siswa1 / siswa123 | siswa2 / siswa123

Hak akses: admin = semua menu; petugas = barang, peminjaman (setujui/tolak/kembalikan), laporan;
peminjam = lihat barang, ajukan dan pantau peminjaman sendiri.
Seluruh aturan bisnis (stok, denda, batas 3 pinjaman, log) dijalankan oleh procedure,
function, dan trigger di database. Aplikasi hanya memanggilnya.

TAMBAHAN BARCODE PER UNIT
- Import db/tambahan_unit.sql (sekali) setelah db_peminjaman_barang.sql.
- Setiap barang otomatis punya unit sebanyak stok + sedang dipinjam, kode berbeda: BRG-001-001, BRG-001-002, dst.
- Menu "Unit & Barcode" (admin/petugas): cari/scan, isi no. seri, ubah status, cetak label.

LEMBAR VERIFIKASI (D)
- Label barcode memakai Code 128; Laporan: tombol Cetak (print rapi) dan, untuk admin, Unduh backup .sql (backup.php).
- File backup berisi tabel, data, view, function, procedure, dan trigger; bisa di-import ulang di phpMyAdmin.
