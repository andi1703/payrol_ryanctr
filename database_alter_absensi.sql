-- ============================================================
-- ALTER TABLE tb_absensi
-- Menambahkan field untuk deteksi keterlambatan
-- ============================================================
-- Script ini akan menambahkan field baru tanpa menghapus data existing

-- 1. Tambah kolom jadwal_id (untuk link ke tb_jadwal_karyawan)
ALTER TABLE `tb_absensi` 
ADD COLUMN `jadwal_id` INT(10) NULL DEFAULT NULL COMMENT 'Reference ke tb_jadwal_karyawan' AFTER `karyawan_id`;

-- 2. Ubah jam_masuk menjadi jam_scan_masuk dengan tipe DATETIME
ALTER TABLE `tb_absensi` 
CHANGE COLUMN `jam_masuk` `jam_scan_masuk` DATETIME NULL DEFAULT NULL COMMENT 'Waktu scan masuk (timestamp lengkap)';

-- 3. Ubah jam_pulang menjadi jam_scan_pulang dengan tipe DATETIME
ALTER TABLE `tb_absensi` 
CHANGE COLUMN `jam_pulang` `jam_scan_pulang` DATETIME NULL DEFAULT NULL COMMENT 'Waktu scan pulang (timestamp lengkap)';

-- 4. Ubah tipe_absen menjadi kategori_absen
ALTER TABLE `tb_absensi` 
CHANGE COLUMN `tipe_absen` `kategori_absen` ENUM('normal','backup','lembur') NOT NULL DEFAULT 'normal' COLLATE 'utf8mb4_0900_ai_ci' COMMENT 'Kategori absensi';

-- 5. Ubah status menjadi status_kehadiran dengan nilai yang lebih spesifik
ALTER TABLE `tb_absensi` 
CHANGE COLUMN `status` `status_kehadiran` VARCHAR(20) NOT NULL DEFAULT 'hadir' COMMENT 'hadir, telat, izin, sakit, alpha';

-- 6. Tambah field durasi_keterlambatan
ALTER TABLE `tb_absensi` 
ADD COLUMN `durasi_keterlambatan` INT(10) NULL DEFAULT NULL COMMENT 'Durasi terlambat dalam menit' AFTER `status_kehadiran`;

-- 7. Tambah field durasi_kerja
ALTER TABLE `tb_absensi` 
ADD COLUMN `durasi_kerja` INT(10) NULL DEFAULT NULL COMMENT 'Durasi kerja dalam menit' AFTER `durasi_keterlambatan`;

-- 8. Tambah field durasi_lembur
ALTER TABLE `tb_absensi` 
ADD COLUMN `durasi_lembur` INT(10) NULL DEFAULT NULL COMMENT 'Durasi lembur dalam menit' AFTER `durasi_kerja`;

-- 9. Tambah field keterangan
ALTER TABLE `tb_absensi` 
ADD COLUMN `keterangan` TEXT NULL DEFAULT NULL COMMENT 'Catatan tambahan / keterangan lembur' AFTER `durasi_lembur`;

-- 10. Tambah field untuk kategori backup
ALTER TABLE `tb_absensi` 
ADD COLUMN `karyawan_backup_untuk` INT(10) NULL DEFAULT NULL COMMENT 'ID karyawan yang digantikan (kategori backup)' AFTER `keterangan`,
ADD COLUMN `alasan_backup` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Alasan backup shift' AFTER `karyawan_backup_untuk`;

-- 11. Tambah field foto dan lokasi
ALTER TABLE `tb_absensi` 
ADD COLUMN `foto_masuk` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Path foto saat scan masuk' AFTER `jam_scan_masuk`,
ADD COLUMN `lokasi_masuk` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Koordinat GPS saat scan masuk' AFTER `foto_masuk`,
ADD COLUMN `device_masuk` VARCHAR(100) NULL DEFAULT NULL COMMENT 'Info device yang scan masuk' AFTER `lokasi_masuk`,
ADD COLUMN `foto_pulang` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Path foto saat scan pulang' AFTER `jam_scan_pulang`,
ADD COLUMN `lokasi_pulang` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Koordinat GPS saat scan pulang' AFTER `foto_pulang`,
ADD COLUMN `device_pulang` VARCHAR(100) NULL DEFAULT NULL COMMENT 'Info device yang scan pulang' AFTER `lokasi_pulang`;

-- 12. Tambah field approval (opsional)
ALTER TABLE `tb_absensi` 
ADD COLUMN `approved_by` INT(10) NULL DEFAULT NULL COMMENT 'User yang approve (untuk lembur/backup)' AFTER `alasan_backup`,
ADD COLUMN `approved_at` DATETIME NULL DEFAULT NULL AFTER `approved_by`;

-- 13. Tambah field timestamps
ALTER TABLE `tb_absensi` 
ADD COLUMN `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP AFTER `approved_at`,
ADD COLUMN `updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;

-- 14. Tambah index untuk performa query
ALTER TABLE `tb_absensi` 
ADD INDEX `idx_karyawan` (`karyawan_id`),
ADD INDEX `idx_tanggal` (`tanggal`),
ADD INDEX `idx_kategori` (`kategori_absen`),
ADD INDEX `idx_jadwal` (`jadwal_id`),
ADD INDEX `idx_backup_untuk` (`karyawan_backup_untuk`),
ADD INDEX `idx_status` (`status_kehadiran`);

-- ============================================================
-- SELESAI!
-- Database tb_absensi sudah siap untuk deteksi keterlambatan
-- ============================================================

-- CARA PENGGUNAAN:
-- 1. Backup database dulu sebelum menjalankan script ini
-- 2. Jalankan script di phpMyAdmin atau MySQL client
-- 3. Jika ada error "Duplicate column name", skip command yang error (artinya kolom sudah ada)
-- 4. Test dengan scan QR code karyawan

-- CATATAN:
-- - Data existing tidak akan hilang
-- - Hanya menambah kolom baru dan mengubah nama kolom existing
-- - Jika sudah ada data di jam_masuk (TIME), akan otomatis dikonversi ke DATETIME dengan tanggal hari ini
