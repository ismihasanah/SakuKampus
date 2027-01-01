CREATE DATABASE IF NOT EXISTS `sakukampus` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sakukampus`;

SET FOREIGN_KEY_CHECKS = 0;
-- tabel versi lama yang sudah tidak dipakai (dihapus sesuai revisi)
DROP TABLE IF EXISTS `app_data`, `user`, `wallet`, `budget_settings`, `goal`, `saving_log`, `recurring`, `trash`, `security`;
DROP TABLE IF EXISTS `dompet`, `anggaran`, `pengaturan_anggaran`, `target_tabungan`, `riwayat_tabungan`,
  `transaksi_rutin`, `tempat_sampah`, `preferensi`, `notifikasi`, `keamanan`;
-- tabel utama
DROP TABLE IF EXISTS `transaksi`, `kategori`, `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- 1. users — data akun
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `id_user`    INT          NOT NULL AUTO_INCREMENT,
  `nama`       VARCHAR(100) NOT NULL,
  `username`   VARCHAR(50)  NOT NULL,
  `password`   VARCHAR(255) NOT NULL,            -- disimpan sebagai hash (password_hash)
  `email`      VARCHAR(120) NOT NULL,
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `unik_username` (`username`),
  UNIQUE KEY `unik_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 2. kategori — kategori pemasukan & pengeluaran milik tiap user
-- ------------------------------------------------------------
CREATE TABLE `kategori` (
  `id_kategori`   INT         NOT NULL AUTO_INCREMENT,
  `id_user`       INT         NOT NULL,
  `nama_kategori` VARCHAR(50) NOT NULL,
  `jenis`         ENUM('Pemasukan','Pengeluaran') NOT NULL,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `unik_user_jenis_nama` (`id_user`, `jenis`, `nama_kategori`),
  CONSTRAINT `fk_kategori_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 3. transaksi — catatan pemasukan & pengeluaran
--    Jenis transaksi mengikuti jenis kategorinya.
--    ON DELETE RESTRICT: kategori yang masih dipakai tidak bisa dihapus.
-- ------------------------------------------------------------
CREATE TABLE `transaksi` (
  `id_transaksi` INT           NOT NULL AUTO_INCREMENT,
  `id_user`      INT           NOT NULL,
  `id_kategori`  INT           NOT NULL,
  `tanggal`      DATE          NOT NULL,
  `nominal`      DECIMAL(12,2) NOT NULL,
  `keterangan`   VARCHAR(200)  NOT NULL,
  `created_at`   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_transaksi`),
  KEY `idx_user_tanggal` (`id_user`, `tanggal`),
  KEY `idx_kategori` (`id_kategori`),
  CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_transaksi_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Data awal: akun demo + kategori
-- Kata sandi demo: Demo1234 (disimpan sebagai hash bcrypt)
-- Transaksi contoh dibuat oleh install.php
-- ------------------------------------------------------------
INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `email`) VALUES
  (1, 'Ismi Hasanah', 'ismi', '$2y$10$TU7sDiDlvbLJmxQ.q1XA6elGo/AdxD/wkBVajkixVNuXDCnCt4Ddi', 'ismi@kampus.ac.id');

INSERT INTO `kategori` (`id_user`, `nama_kategori`, `jenis`) VALUES
  (1, 'Uang saku', 'Pemasukan'),
  (1, 'Beasiswa', 'Pemasukan'),
  (1, 'Kerja paruh waktu', 'Pemasukan'),
  (1, 'Makan dan minum', 'Pengeluaran'),
  (1, 'Kos dan tagihan', 'Pengeluaran'),
  (1, 'Transport', 'Pengeluaran'),
  (1, 'Pendidikan', 'Pengeluaran');

