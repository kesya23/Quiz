-- =====================================================================
-- QUIZ PBWL - Sistem Informasi Jasa Pengeringan Gabah
-- Soal 1 : Rancangan database MySQL sesuai gambar desain
-- Cara   : Buka file ini di Visual Studio Code, lalu jalankan di
--          phpMyAdmin (tab SQL / Import) dari Windows.
-- =====================================================================

DROP DATABASE IF EXISTS `db_pengeringan_gabah`;
CREATE DATABASE `db_pengeringan_gabah`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_pengeringan_gabah`;

-- ---------------------------------------------------------------------
-- Tabel tb_pelanggan
-- ---------------------------------------------------------------------
CREATE TABLE `tb_pelanggan` (
  `pel_id`     INT(11)      NOT NULL AUTO_INCREMENT,
  `pel_nama`   VARCHAR(100) NOT NULL,
  `pel_alamat` TEXT         NOT NULL,
  `pel_hp`     VARCHAR(30)  NOT NULL,
  PRIMARY KEY (`pel_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel tb_layanan  (jenis layanan pengeringan gabah)
-- ---------------------------------------------------------------------
CREATE TABLE `tb_layanan` (
  `lay_id`    INT(11)      NOT NULL AUTO_INCREMENT,
  `lay_jenis` VARCHAR(100) NOT NULL,
  `lay_harga` INT(11)      NOT NULL,
  PRIMARY KEY (`lay_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel tb_users  (akun login sistem)
-- ---------------------------------------------------------------------
CREATE TABLE `tb_users` (
  `user_id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `user_name`        VARCHAR(50)  NOT NULL,
  `user_password`    VARCHAR(256) NOT NULL,
  `user_namalengkap` VARCHAR(100) NOT NULL,
  `user_aktif`       TINYINT(3)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_user_name` (`user_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel tb_transaksi  (transaksi pengeringan gabah)
--   trans_berat = berat gabah (kg)
--   trans_total = lay_harga x trans_berat
-- ---------------------------------------------------------------------
CREATE TABLE `tb_transaksi` (
  `trans_id`           INT(11) NOT NULL AUTO_INCREMENT,
  `trans_id_pelanggan` INT(11) NOT NULL,
  `trans_id_layanan`   INT(11) NOT NULL,
  `trans_tgl_masuk`    DATE    NOT NULL,
  `trans_tgl_selesai`  DATE    NOT NULL,
  `trans_berat`        INT(11) NOT NULL,
  `trans_total`        INT(11) NOT NULL,
  PRIMARY KEY (`trans_id`),
  KEY `idx_trans_pelanggan` (`trans_id_pelanggan`),
  KEY `idx_trans_layanan` (`trans_id_layanan`),
  CONSTRAINT `fk_trans_pelanggan` FOREIGN KEY (`trans_id_pelanggan`)
    REFERENCES `tb_pelanggan` (`pel_id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_trans_layanan` FOREIGN KEY (`trans_id_layanan`)
    REFERENCES `tb_layanan` (`lay_id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Data awal
-- Akun login: username = admin | password = admin
-- ---------------------------------------------------------------------
INSERT INTO `tb_users` (`user_name`, `user_password`, `user_namalengkap`, `user_aktif`) VALUES
('admin', '$2y$12$NJ63BF/SPCoqG17D3YzB/eceiB4QcnSbdiJPVyj.ED7rwURhNz0gy', 'Administrator', 1);

INSERT INTO `tb_pelanggan` (`pel_nama`, `pel_alamat`, `pel_hp`) VALUES
('Ahmad Fauzi',   'Jl. Williem Iskandar No. 12, Medan', '081234567890'),
('Siti Rahmah',   'Jl. Gatot Subroto No. 45, Medan',    '082198765432'),
('Budi Santoso',  'Jl. Sisingamangaraja No. 8, Medan',  '085277788899');

INSERT INTO `tb_layanan` (`lay_jenis`, `lay_harga`) VALUES
('Penjemuran Lantai Jemur',     150),
('Pengeringan Gabah Lembap',    250),
('Pengeringan Mesin Dryer',     350),
('Pengeringan Gabah Basah Panen', 400);

INSERT INTO `tb_transaksi`
  (`trans_id_pelanggan`, `trans_id_layanan`, `trans_tgl_masuk`, `trans_tgl_selesai`, `trans_berat`, `trans_total`) VALUES
(1, 3, '2026-12-01', '2026-12-02', 1000, 350000),
(2, 1, '2026-12-03', '2026-12-06', 2500, 375000);
