-- ============================================================
--  SISTEM MANAJEMEN PERPUSTAKAAN — SMKN 1 Cimahi
--  Database Schema + Sample Data
--  Dibuat: 2025
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+07:00";

CREATE DATABASE IF NOT EXISTS `perpustakaan`
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE `perpustakaan`;

-- =====================
--  TABLE: tb_petugas
-- =====================
DROP TABLE IF EXISTS `tb_petugas`;
CREATE TABLE `tb_petugas` (
  `id_petugas`   VARCHAR(10)  NOT NULL,
  `username`     VARCHAR(50)  NOT NULL UNIQUE,
  `nama_petugas` VARCHAR(100) NOT NULL,
  `password`     VARCHAR(255) NOT NULL,
  `no_hp`        VARCHAR(20)  DEFAULT NULL,
  PRIMARY KEY (`id_petugas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
--  TABLE: tb_kategori
-- =====================
DROP TABLE IF EXISTS `tb_kategori`;
CREATE TABLE `tb_kategori` (
  `id_kategori`   VARCHAR(10)  NOT NULL,
  `nama_kategori` VARCHAR(100) NOT NULL,
  `keterangan`    TEXT         DEFAULT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
--  TABLE: tb_buku
-- =====================
DROP TABLE IF EXISTS `tb_buku`;
CREATE TABLE `tb_buku` (
  `id_buku`      VARCHAR(15)  NOT NULL,
  `judul_buku`   VARCHAR(200) NOT NULL,
  `penulis`      VARCHAR(150) DEFAULT NULL,
  `penerbit`     VARCHAR(150) DEFAULT NULL,
  `tahun_terbit` YEAR         DEFAULT NULL,
  `stok`         INT          NOT NULL DEFAULT 1,
  `id_kategori`  VARCHAR(10)  DEFAULT NULL,
  PRIMARY KEY (`id_buku`),
  KEY `fk_kategori` (`id_kategori`),
  CONSTRAINT `fk_buku_kategori` FOREIGN KEY (`id_kategori`)
    REFERENCES `tb_kategori` (`id_kategori`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
--  TABLE: tb_anggota
-- =====================
DROP TABLE IF EXISTS `tb_anggota`;
CREATE TABLE `tb_anggota` (
  `id_anggota`   VARCHAR(10)  NOT NULL,
  `nis`          VARCHAR(20)  NOT NULL,
  `nama_anggota` VARCHAR(150) NOT NULL,
  `kelas`        VARCHAR(20)  DEFAULT NULL,
  `no_hp`        VARCHAR(20)  DEFAULT NULL,
  `alamat`       TEXT         DEFAULT NULL,
  PRIMARY KEY (`id_anggota`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================
--  TABLE: tb_peminjaman
-- ========================
DROP TABLE IF EXISTS `tb_peminjaman`;
CREATE TABLE `tb_peminjaman` (
  `id_pinjam`       VARCHAR(10) NOT NULL,
  `id_anggota`      VARCHAR(10) NOT NULL,
  `id_buku`         VARCHAR(15) NOT NULL,
  `tgl_pinjam`      DATE        NOT NULL,
  `tgl_harus_kembali` DATE      NOT NULL,
  `tgl_kembali`     DATE        DEFAULT NULL,
  `denda`           INT         NOT NULL DEFAULT 0,
  `denda_dibayar`   TINYINT(1)  NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_pinjam`),
  KEY `fk_anggota` (`id_anggota`),
  KEY `fk_buku`    (`id_buku`),
  CONSTRAINT `fk_pinjam_anggota` FOREIGN KEY (`id_anggota`)
    REFERENCES `tb_anggota` (`id_anggota`) ON DELETE CASCADE,
  CONSTRAINT `fk_pinjam_buku` FOREIGN KEY (`id_buku`)
    REFERENCES `tb_buku` (`id_buku`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
--  SAMPLE DATA
-- =====================

-- Petugas (password: admin123)
INSERT INTO `tb_petugas` VALUES
('P001','admin','Administrator','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','08111000001'),
('P002','petugas1','Budi Santoso','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','08111000002');

-- Kategori
INSERT INTO `tb_kategori` VALUES
('KAT001','Fiksi','Novel, cerpen, dan karya fiksi lainnya'),
('KAT002','Non-Fiksi','Biografi, sejarah, dan buku pengetahuan umum'),
('KAT003','Sains & Teknologi','Buku ilmu pengetahuan alam dan teknologi'),
('KAT004','Pemrograman','Buku tentang pemrograman dan pengembangan software'),
('KAT005','Bahasa','Kamus, tata bahasa, dan buku bahasa'),
('KAT006','Matematika','Buku matematika dan statistika'),
('KAT007','Sosial & Budaya','Buku ilmu sosial, budaya, dan kemasyarakatan'),
('KAT008','Agama','Buku agama dan spiritualitas');

-- Buku
INSERT INTO `tb_buku` VALUES
('BK001','Laskar Pelangi','Andrea Hirata','Bentang Pustaka',2005,3,'KAT001'),
('BK002','Bumi Manusia','Pramoedya Ananta Toer','Hasta Mitra',1980,2,'KAT001'),
('BK003','Sang Pemimpi','Andrea Hirata','Bentang Pustaka',2006,4,'KAT001'),
('BK004','Negeri 5 Menara','Ahmad Fuadi','Gramedia',2009,3,'KAT001'),
('BK005','Habis Gelap Terbitlah Terang','R.A. Kartini','Balai Pustaka',1911,2,'KAT002'),
('BK006','Soekarno: An Autobiography','Soekarno','Gunung Agung',1965,1,'KAT002'),
('BK007','Fisika Dasar','Halliday & Resnick','Erlangga',2014,5,'KAT003'),
('BK008','Kimia Organik','Clayden et al','UI Press',2012,3,'KAT003'),
('BK009','Belajar Python','Mahir Coding','Informatika',2022,6,'KAT004'),
('BK010','JavaScript Modern','Dicoding Academy','Self-Published',2023,4,'KAT004'),
('BK011','Kamus Besar Bahasa Indonesia','Tim Redaksi','Balai Pustaka',2019,5,'KAT005'),
('BK012','English Grammar in Use','Raymond Murphy','Cambridge',2019,3,'KAT005'),
('BK013','Matematika SMA Kelas X','Kemendikbud','Kemdikbud',2022,8,'KAT006'),
('BK014','Statistika Terapan','Singgih Santoso','Gramedia',2015,3,'KAT006'),
('BK015','Sosiologi Pendidikan','Paulo Freire','Gramedia',1999,2,'KAT007');

-- Anggota
INSERT INTO `tb_anggota` VALUES
('A001','2021001','Ahmad Rizki Pratama','XII TKJ 1','081234567801','Jl. Merdeka No. 1, Cimahi'),
('A002','2021002','Siti Nur Aisyah','XII RPL 1','081234567802','Jl. Pahlawan No. 5, Cimahi'),
('A003','2021003','Budi Setiawan','XI TKJ 2','081234567803','Jl. Sudirman No. 12, Bandung'),
('A004','2021004','Dewi Rahayu','XII AKL 1','081234567804','Jl. Diponegoro No. 8, Cimahi'),
('A005','2021005','Eko Prasetyo','XI RPL 2','081234567805','Jl. Gatot Subroto No. 3, Cimahi'),
('A006','2021006','Fitri Handayani','X TKJ 1','081234567806','Jl. Ahmad Yani No. 15, Bandung'),
('A007','2021007','Gilang Ramadhan','XI AKL 1','081234567807','Jl. Cibabat No. 22, Cimahi'),
('A008','2021008','Hesti Wulandari','X RPL 1','081234567808','Jl. Setiabudhi No. 44, Bandung'),
('A009','2021009','Irfan Maulana','XII TKJ 2','081234567809','Jl. Pasteur No. 7, Bandung'),
('A010','2021010','Joko Susilo','XI TKJ 1','081234567810','Jl. Sukajadi No. 19, Bandung');

-- Peminjaman (mix: aktif, terlambat, sudah kembali)
INSERT INTO `tb_peminjaman` VALUES
('PM001','A001','BK001',CURDATE() - INTERVAL 14 DAY, CURDATE() - INTERVAL 7 DAY, CURDATE() - INTERVAL 5 DAY, 2000, 1),
('PM002','A002','BK009',CURDATE() - INTERVAL 10 DAY, CURDATE() - INTERVAL 3 DAY, NULL, 0, 0),
('PM003','A003','BK007',CURDATE() - INTERVAL 20 DAY, CURDATE() - INTERVAL 13 DAY, CURDATE() - INTERVAL 10 DAY, 3000, 0),
('PM004','A004','BK013',CURDATE() - INTERVAL 5 DAY, CURDATE() + INTERVAL 2 DAY, NULL, 0, 0),
('PM005','A005','BK002',CURDATE() - INTERVAL 3 DAY, CURDATE() + INTERVAL 4 DAY, NULL, 0, 0),
('PM006','A006','BK010',CURDATE() - INTERVAL 15 DAY, CURDATE() - INTERVAL 8 DAY, NULL, 0, 0),
('PM007','A007','BK004',CURDATE() - INTERVAL 7 DAY, CURDATE(), NULL, 0, 0),
('PM008','A008','BK011',CURDATE() - INTERVAL 2 DAY, CURDATE() + INTERVAL 5 DAY, NULL, 0, 0),
('PM009','A001','BK003',CURDATE() - INTERVAL 30 DAY, CURDATE() - INTERVAL 23 DAY, CURDATE() - INTERVAL 22 DAY, 0, 0),
('PM010','A009','BK005',CURDATE() - INTERVAL 12 DAY, CURDATE() - INTERVAL 5 DAY, NULL, 0, 0);

-- Update stok buku (kurangi yang sedang dipinjam)
UPDATE tb_buku SET stok = stok - 1 WHERE id_buku IN ('BK009','BK007','BK013','BK002','BK010','BK004','BK011','BK005');

COMMIT;
