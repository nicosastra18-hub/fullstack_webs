-- =========================================================
-- Database: si_pintar_posyandu
-- Sistem Informasi Posyandu - SI PINTAR
-- Import file ini lewat phpMyAdmin atau:
--   mysql -u root -p < si_pintar_posyandu.sql
-- =========================================================

CREATE DATABASE IF NOT EXISTS `si_pintar_posyandu`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `si_pintar_posyandu`;

-- ---------------------------------------------------------
-- Tabel: users (login petugas/admin)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('Admin','Kader') NOT NULL DEFAULT 'Kader',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Password default: admin123 (sudah di-hash bcrypt via password_hash PHP)
INSERT INTO `users` (`nama`, `username`, `password`, `role`) VALUES
('Administrator', 'admin', '$2y$10$QnaJ1KI9ATfSppKkDR3QX.D/..4KXfM3grAqVjEUcnVdUaEczhf46', 'Admin');

-- ---------------------------------------------------------
-- Tabel: balita
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `balita` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `usia_bulan` INT UNSIGNED NOT NULL,
  `nama_ortu` VARCHAR(100) NOT NULL,
  `status_gizi` ENUM('Gizi Baik','Gizi Kurang','Gizi Buruk','Belum Diperiksa') NOT NULL DEFAULT 'Belum Diperiksa',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `balita` (`nama`, `usia_bulan`, `nama_ortu`, `status_gizi`) VALUES
('Ahmad Rayhan', 24, 'Bpk. Hendra', 'Gizi Baik'),
('Siti Aisyah', 18, 'Bpk. Rudi', 'Gizi Kurang'),
('Budi Santoso', 12, 'Bpk. Agus', 'Gizi Buruk'),
('Muhammad Fajar', 30, 'Bpk. Wawan', 'Gizi Baik'),
('Nurul Hidayah', 9, 'Bpk. Iwan', 'Gizi Baik');

-- ---------------------------------------------------------
-- Tabel: ibu_hamil
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ibu_hamil` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `usia_kehamilan` VARCHAR(30) NOT NULL,
  `alamat` VARCHAR(150) NOT NULL,
  `status_risiko` ENUM('Normal','Risiko Tinggi') NOT NULL DEFAULT 'Normal',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `ibu_hamil` (`nama`, `usia_kehamilan`, `alamat`, `status_risiko`) VALUES
('Ibu Nurhaliza', '5 Bulan', 'Desa Sukamaju No. 12', 'Normal'),
('Ibu Dewi Lestari', '8 Bulan', 'Desa Murni No. 04', 'Risiko Tinggi');

-- ---------------------------------------------------------
-- Tabel: petugas
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `petugas` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `jabatan` VARCHAR(80) NOT NULL,
  `telepon` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `petugas` (`nama`, `jabatan`, `telepon`) VALUES
('Siti Rahma, Amd.Keb', 'Kader Utama', '0812-3456-7890'),
('Rina Melati', 'Petugas Pencatatan', '0857-1122-3344');
