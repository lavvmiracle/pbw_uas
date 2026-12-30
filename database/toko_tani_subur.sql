-- Database: toko_tani_subur
-- Proyek UAS Pemrograman Web - Toko Tani Subur
-- Catatan: Akun admin tidak disimpan dengan password plaintext di file SQL ini.
-- Buat akun admin menggunakan prosedur aman pada README.md (skrip sementara atau PHP CLI password_hash).

CREATE DATABASE IF NOT EXISTS `toko_tani_subur`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `toko_tani_subur`;

CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `barang` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(150) NOT NULL,
  `jenis` VARCHAR(100) NOT NULL,
  `harga` DECIMAL(12,2) NOT NULL,
  `stok` INT NOT NULL,
  `batas_stok` INT NOT NULL,
  `tanggal_kedaluwarsa` DATE NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_barang_jenis` (`jenis`),
  KEY `idx_barang_kedaluwarsa` (`tanggal_kedaluwarsa`),
  CONSTRAINT `chk_barang_harga` CHECK (`harga` >= 1000),
  CONSTRAINT `chk_barang_stok` CHECK (`stok` >= 0),
  CONSTRAINT `chk_barang_batas_stok` CHECK (`batas_stok` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data contoh fiktif (13 barang) mencakup kondisi:
-- 1) Normal (belum kedaluwarsa, stok > batas_stok)
-- 2) Menipis (belum kedaluwarsa, 0 < stok <= batas_stok)
-- 3) Stok nol (belum kedaluwarsa, stok = 0)
-- 4) Kedaluwarsa (tanggal_kedaluwarsa < CURDATE())
INSERT INTO `barang` (`nama`, `jenis`, `harga`, `stok`, `batas_stok`, `tanggal_kedaluwarsa`) VALUES
  ('Benih Padi Unggul Ciherang 5kg', 'Benih', 65000.00, 32, 10, DATE_ADD(CURDATE(), INTERVAL 180 DAY)),
  ('Benih Jagung Hibrida Nusantara 1kg', 'Benih', 88000.00, 20, 8, DATE_ADD(CURDATE(), INTERVAL 150 DAY)),
  ('Pupuk Urea Bersubsidi 50kg', 'Pupuk', 115000.00, 45, 15, DATE_ADD(CURDATE(), INTERVAL 240 DAY)),
  ('Pupuk NPK Mutiara 16-16-16 1kg', 'Pupuk', 18500.00, 50, 15, DATE_ADD(CURDATE(), INTERVAL 200 DAY)),
  ('Pupuk Organik Kompos Subur 25kg', 'Pupuk', 42000.00, 18, 5, DATE_ADD(CURDATE(), INTERVAL 120 DAY)),
  ('Insektisida Hayati Neem Oil 500ml', 'Pestisida', 54000.00, 14, 5, DATE_ADD(CURDATE(), INTERVAL 90 DAY)),
  -- Kondisi Menipis (stok <= batas_stok, belum kedaluwarsa)
  ('Fungisida Organik Trichoderma 500g', 'Pestisida', 47500.00, 4, 5, DATE_ADD(CURDATE(), INTERVAL 60 DAY)),
  ('Benih Cabai Rawit Merah 10g', 'Benih', 35000.00, 6, 6, DATE_ADD(CURDATE(), INTERVAL 75 DAY)),
  ('Pupuk Cair Daun Hijau 1L', 'Pupuk', 32000.00, 3, 10, CURDATE()),
  -- Kondisi Stok Nol (belum kedaluwarsa, stok = 0)
  ('Herbisida Selektif Padi 500ml', 'Pestisida', 62000.00, 0, 5, DATE_ADD(CURDATE(), INTERVAL 110 DAY)),
  ('Benih Tomat Hibrida F1 5g', 'Benih', 29000.00, 0, 4, DATE_ADD(CURDATE(), INTERVAL 45 DAY)),
  -- Kondisi Kedaluwarsa (tanggal_kedaluwarsa < CURDATE())
  ('Vitamin Akar Tanaman 250ml', 'Nutrisi', 27000.00, 7, 5, DATE_SUB(CURDATE(), INTERVAL 12 DAY)),
  ('Benih Sawi Manis Kemasan Lama 25g', 'Benih', 15000.00, 0, 5, DATE_SUB(CURDATE(), INTERVAL 30 DAY));
