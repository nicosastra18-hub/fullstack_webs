-- =========================================================
-- Database: desa_temu_posyandu
-- Sistem Informasi Posyandu - DESA TEMU
-- Import file ini lewat phpMyAdmin atau:
--   mysql -u root -p < desa_temu_posyandu.sql
-- =========================================================

CREATE DATABASE IF NOT EXISTS `desa_temu_posyandu`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `desa_temu_posyandu`;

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
  `email` VARCHAR(100) NULL,
  `dusun` VARCHAR(80) NULL,
  `desa` VARCHAR(80) NULL DEFAULT 'Temu',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `petugas` (`nama`, `jabatan`, `telepon`, `email`, `dusun`, `desa`) VALUES
('Siti Rahma, Amd.Keb', 'Kader Utama', '0812-3456-7890', 'siti.rahma@example.com', 'Dusun Krajan', 'Temu'),
('Rina Melati', 'Petugas Pencatatan', '0857-1122-3344', 'rina.melati@example.com', 'Dusun Simogirang', 'Temu');

-- ---------------------------------------------------------
-- Tabel: jadwal_kegiatan (agenda posyandu bulanan)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jadwal_kegiatan` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nama_kegiatan` VARCHAR(150) NOT NULL,
  `tanggal` DATE NOT NULL,
  `waktu` TIME NOT NULL,
  `lokasi` VARCHAR(150) NOT NULL,
  `keterangan` VARCHAR(255) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `jadwal_kegiatan` (`nama_kegiatan`, `tanggal`, `waktu`, `lokasi`, `keterangan`) VALUES
('Penimbangan Balita & Imunisasi Rutin', DATE_ADD(CURDATE(), INTERVAL 5 DAY), '08:00:00', 'Balai Desa Sukamaju', 'Bawa buku KIA / KMS masing-masing balita'),
('Pemeriksaan Ibu Hamil & Kelas Ibu', DATE_ADD(CURDATE(), INTERVAL 10 DAY), '09:00:00', 'Posyandu Melati RW 05', 'Diprioritaskan untuk ibu hamil risiko tinggi'),
('Pemberian Vitamin A Serentak', DATE_ADD(CURDATE(), INTERVAL 18 DAY), '08:30:00', 'Balai Desa Sukamaju', 'Untuk balita usia 6-59 bulan');

-- ---------------------------------------------------------
-- Tabel: imunisasi (riwayat & jadwal imunisasi per balita)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `imunisasi` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `balita_id` INT UNSIGNED NOT NULL,
  `jenis_imunisasi` VARCHAR(60) NOT NULL,
  `tanggal` DATE NOT NULL,
  `status` ENUM('Sudah','Belum','Ditunda') NOT NULL DEFAULT 'Belum',
  `catatan` VARCHAR(255) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_imunisasi_balita` FOREIGN KEY (`balita_id`) REFERENCES `balita`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO `imunisasi` (`balita_id`, `jenis_imunisasi`, `tanggal`, `status`, `catatan`) VALUES
(1, 'BCG', '2025-08-01', 'Sudah', 'Tidak ada reaksi berarti'),
(1, 'Polio 1', '2025-09-01', 'Sudah', NULL),
(1, 'DPT-HB-Hib 1', DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'Belum', 'Jadwal bulan ini'),
(2, 'Campak/MR', '2025-10-15', 'Sudah', NULL),
(2, 'Polio 2', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'Belum', NULL),
(3, 'BCG', '2025-06-20', 'Sudah', NULL);

-- ---------------------------------------------------------
-- Jaga-jaga untuk yang sudah pernah import versi lama:
-- baris di bawah ini otomatis menambahkan kolom email/dusun/desa
-- ke tabel petugas KALAU belum ada. Kalau sudah ada (install baru),
-- baris ini otomatis dilewati tanpa error. Aman dijalankan berkali-kali.
-- ---------------------------------------------------------
ALTER TABLE `petugas`
  ADD COLUMN IF NOT EXISTS `email` VARCHAR(100) NULL AFTER `telepon`,
  ADD COLUMN IF NOT EXISTS `dusun` VARCHAR(80) NULL AFTER `email`,
  ADD COLUMN IF NOT EXISTS `desa` VARCHAR(80) NULL DEFAULT 'Temu' AFTER `dusun`;
