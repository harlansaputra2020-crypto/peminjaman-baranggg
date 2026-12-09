-- =====================================================================
-- TAMBAHAN: barcode per unit barang
-- Jalankan SEKALI di phpMyAdmin (tab SQL) pada database db_peminjaman_barang
-- Aman dijalankan ulang.
-- =====================================================================
USE `db_peminjaman_barang`;

CREATE TABLE IF NOT EXISTS `unit_barang` (
  `id_unit`   int(11) NOT NULL AUTO_INCREMENT,
  `id_barang` int(11) NOT NULL,
  `kode_unit` varchar(30) NOT NULL,
  `no_seri`   varchar(60) DEFAULT NULL,
  `status`    enum('tersedia','dipinjam','rusak','hilang') NOT NULL DEFAULT 'tersedia',
  PRIMARY KEY (`id_unit`),
  UNIQUE KEY `uq_unit_kode` (`kode_unit`),
  UNIQUE KEY `uq_unit_seri` (`no_seri`),
  KEY `fk_unit_barang` (`id_barang`),
  CONSTRAINT `fk_unit_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP PROCEDURE IF EXISTS `sp_sinkron_unit`;
DELIMITER ;;
CREATE PROCEDURE `sp_sinkron_unit`(IN p_id_barang INT)
BEGIN
  DECLARE v_kode VARCHAR(20) DEFAULT NULL;
  DECLARE v_total, v_ada, v_next INT DEFAULT 0;

  SELECT kode_barang INTO v_kode FROM barang WHERE id_barang = p_id_barang;

  IF v_kode IS NOT NULL THEN
    -- jumlah unit seharusnya = stok tersedia + yang sedang dipinjam
    SELECT b.stok + COALESCE((SELECT SUM(p.jumlah) FROM peminjaman p
             WHERE p.id_barang = b.id_barang AND p.status = 'disetujui'), 0)
      INTO v_total FROM barang b WHERE b.id_barang = p_id_barang;

    SELECT COUNT(*), COALESCE(MAX(CAST(SUBSTRING_INDEX(kode_unit, '-', -1) AS UNSIGNED)), 0)
      INTO v_ada, v_next FROM unit_barang WHERE id_barang = p_id_barang;

    WHILE v_ada < v_total DO
      SET v_next = v_next + 1;
      SET v_ada  = v_ada + 1;
      INSERT INTO unit_barang (id_barang, kode_unit)
      VALUES (p_id_barang, CONCAT(v_kode, '-', LPAD(v_next, 3, '0')));
    END WHILE;
  END IF;
END ;;
DELIMITER ;
