-- =========================================================
-- migration_petugas_v2.sql
-- HANYA jalankan file ini kalau kamu SUDAH PERNAH import database
-- sebelumnya (jadi tabel petugas sudah ada tapi belum punya kolom
-- email/dusun/desa). Kalau baru install pertama kali, TIDAK PERLU
-- jalankan file ini — cukup import desa_temu_posyandu.sql saja.
-- =========================================================

USE `desa_temu_posyandu`;

ALTER TABLE `petugas`
  ADD COLUMN IF NOT EXISTS `email` VARCHAR(100) NULL AFTER `telepon`,
  ADD COLUMN IF NOT EXISTS `dusun` VARCHAR(80) NULL AFTER `email`,
  ADD COLUMN IF NOT EXISTS `desa` VARCHAR(80) NULL DEFAULT 'Temu' AFTER `dusun`;
