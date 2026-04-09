-- ============================================================
-- SISTEM JAM KERJA & ABSENSI KARYAWAN
-- ============================================================
-- Database schema untuk sistem absensi dengan fitur:
-- 1. Scan QR/Barcode untuk jam masuk & pulang
-- 2. 3 Kategori absen: Normal, Backup (ganti shift), Lembur
-- 3. Multiple shift per hari (1 shift atau 2 shift)
-- 4. Rolling shift per karyawan
-- ============================================================

-- Tabel 1: Master Jam Kerja (Template jadwal)
-- Digunakan untuk mendefinisikan pola jam kerja yang bisa diterapkan ke berbagai karyawan/departemen
CREATE TABLE `tb_jam_kerja_master` (
	`jam_kerja_master_id` INT(10) NOT NULL AUTO_INCREMENT,
	`user_id` INT(10) NOT NULL COMMENT 'User yang membuat template',
	`nama` VARCHAR(60) NOT NULL COMMENT 'Nama template (contoh: Shift Pagi, Shift Malam, Office Hour)',
	`active` CHAR(1) NOT NULL DEFAULT 'Y',
	`created_at` DATETIME NULL DEFAULT NULL,
	`updated_at` DATETIME NULL DEFAULT NULL,
	PRIMARY KEY (`jam_kerja_master_id`) USING BTREE
)
COLLATE='utf8mb4_0900_ai_ci'
ENGINE=InnoDB
COMMENT='Master template jam kerja yang bisa digunakan berulang'
;

-- Tabel 2: Detail Jam Kerja per Hari (Template mingguan)
-- Mendefinisikan jam kerja untuk setiap hari dalam seminggu
CREATE TABLE `tb_jam_kerja` (
	`jam_kerja_id` INT(10) NOT NULL AUTO_INCREMENT,
	`jam_kerja_master_id` INT(10) NOT NULL,
	`hari` VARCHAR(10) NOT NULL COMMENT 'Senin, Selasa, Rabu, Kamis, Jumat, Sabtu, Minggu',
	`jam_masuk` TIME NOT NULL COMMENT 'Jam masuk normal',
	`jam_telat` TIME NOT NULL COMMENT 'Batas maksimal telat',
	`jam_pulang` TIME NOT NULL COMMENT 'Jam pulang normal',
	`active` CHAR(1) NOT NULL DEFAULT 'Y',
	PRIMARY KEY (`jam_kerja_id`) USING BTREE,
	INDEX `idx_jkm_master` (`jam_kerja_master_id`) USING BTREE,
	CONSTRAINT `fk_jam_kerja_master` FOREIGN KEY (`jam_kerja_master_id`) 
		REFERENCES `tb_jam_kerja_master` (`jam_kerja_master_id`) 
		ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf8mb4_0900_ai_ci'
ENGINE=InnoDB
COMMENT='Detail jam kerja per hari dalam template master'
;

-- Tabel 3: Jadwal Karyawan (Assign template ke karyawan untuk tanggal tertentu)
-- Tabel ini meng-assign jam kerja spesifik ke karyawan untuk tanggal tertentu
CREATE TABLE `tb_jadwal_karyawan` (
	`jadwal_id` INT(10) NOT NULL AUTO_INCREMENT,
	`karyawan_id` INT(10) NOT NULL,
	`jam_kerja_master_id` INT(10) NOT NULL COMMENT 'Reference ke template jam kerja',
	`tanggal` DATE NOT NULL COMMENT 'Tanggal jadwal',
	`shift` VARCHAR(10) NOT NULL COMMENT 'pagi, siang, malam, atau custom',
	`jam_masuk` TIME NOT NULL COMMENT 'Jam masuk sesuai shift',
	`jam_telat` TIME NOT NULL COMMENT 'Batas telat untuk hari ini',
	`jam_pulang` TIME NOT NULL COMMENT 'Jam pulang sesuai shift',
	`status` VARCHAR(10) NOT NULL DEFAULT 'aktif' COMMENT 'aktif, libur, cuti',
	PRIMARY KEY (`jadwal_id`) USING BTREE,
	UNIQUE INDEX `uk_jadwal` (`karyawan_id`, `tanggal`, `shift`) USING BTREE,
	INDEX `idx_jadwal_master` (`jam_kerja_master_id`) USING BTREE,
	INDEX `idx_jadwal_tanggal` (`tanggal`) USING BTREE,
	CONSTRAINT `fk_jadwal_master` FOREIGN KEY (`jam_kerja_master_id`) 
		REFERENCES `tb_jam_kerja_master` (`jam_kerja_master_id`) 
		ON UPDATE NO ACTION ON DELETE RESTRICT
)
COLLATE='utf8mb4_0900_ai_ci'
ENGINE=InnoDB
COMMENT='Jadwal kerja karyawan per hari, bisa multiple shift'
;

-- Tabel 4: ABSENSI (Scan masuk & pulang)
-- Mencatat setiap scan karyawan (masuk/pulang) dengan kategori absen
CREATE TABLE `tb_absensi` (
	`absensi_id` INT(10) NOT NULL AUTO_INCREMENT,
	`karyawan_id` INT(10) NOT NULL,
	`jadwal_id` INT(10) NULL DEFAULT NULL COMMENT 'Reference ke jadwal, NULL jika absen lembur tanpa jadwal',
	`tanggal` DATE NOT NULL COMMENT 'Tanggal absen',
	`kategori_absen` ENUM('normal','backup','lembur') NOT NULL DEFAULT 'normal' COMMENT 'Tipe absensi',
	
	-- Scan Masuk
	`jam_scan_masuk` DATETIME NULL DEFAULT NULL COMMENT 'Waktu scan masuk (dari HP admin)',
	`foto_masuk` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Path foto saat scan masuk',
	`lokasi_masuk` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Koordinat GPS saat scan masuk',
	`device_masuk` VARCHAR(100) NULL DEFAULT NULL COMMENT 'Info device yang scan masuk',
	
	-- Scan Pulang
	`jam_scan_pulang` DATETIME NULL DEFAULT NULL COMMENT 'Waktu scan pulang (dari HP admin)',
	`foto_pulang` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Path foto saat scan pulang',
	`lokasi_pulang` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Koordinat GPS saat scan pulang',
	`device_pulang` VARCHAR(100) NULL DEFAULT NULL COMMENT 'Info device yang scan pulang',
	
	-- Status & Keterangan
	`status_kehadiran` VARCHAR(20) NOT NULL DEFAULT 'hadir' COMMENT 'hadir, telat, izin, sakit, alpha',
	`durasi_kerja` INT(10) NULL DEFAULT NULL COMMENT 'Durasi kerja dalam menit',
	`durasi_lembur` INT(10) NULL DEFAULT NULL COMMENT 'Durasi lembur dalam menit (jika ada)',
	`keterangan` TEXT NULL DEFAULT NULL COMMENT 'Catatan tambahan',
	
	-- Untuk kategori backup
	`karyawan_backup_untuk` INT(10) NULL DEFAULT NULL COMMENT 'ID karyawan yang digantikan (kategori backup)',
	`alasan_backup` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Alasan backup shift',
	
	-- Approval
	`approved_by` INT(10) NULL DEFAULT NULL COMMENT 'User yang approve (untuk lembur/backup)',
	`approved_at` DATETIME NULL DEFAULT NULL,
	
	`created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
	`updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	
	PRIMARY KEY (`absensi_id`) USING BTREE,
	INDEX `idx_karyawan` (`karyawan_id`) USING BTREE,
	INDEX `idx_tanggal` (`tanggal`) USING BTREE,
	INDEX `idx_kategori` (`kategori_absen`) USING BTREE,
	INDEX `idx_jadwal` (`jadwal_id`) USING BTREE,
	INDEX `idx_backup_untuk` (`karyawan_backup_untuk`) USING BTREE
)
COLLATE='utf8mb4_0900_ai_ci'
ENGINE=InnoDB
COMMENT='Rekaman absensi karyawan dengan scan QR/Barcode'
;

-- Tabel 5: Log Scan (Opsional - untuk audit trail)
-- Menyimpan semua aktivitas scan termasuk yang gagal/invalid
CREATE TABLE `tb_scan_log` (
	`scan_log_id` INT(10) NOT NULL AUTO_INCREMENT,
	`karyawan_id` INT(10) NULL DEFAULT NULL,
	`scan_time` DATETIME NOT NULL,
	`scan_type` ENUM('masuk','pulang') NOT NULL,
	`qr_code` VARCHAR(255) NULL DEFAULT NULL COMMENT 'QR/Barcode yang di-scan',
	`device_info` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Info device HP admin',
	`location` VARCHAR(255) NULL DEFAULT NULL COMMENT 'GPS coordinates',
	`foto_scan` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Path foto saat scan',
	`status` ENUM('success','failed','invalid') NOT NULL DEFAULT 'success',
	`error_message` VARCHAR(255) NULL DEFAULT NULL,
	`created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`scan_log_id`) USING BTREE,
	INDEX `idx_scan_time` (`scan_time`) USING BTREE,
	INDEX `idx_karyawan` (`karyawan_id`) USING BTREE
)
COLLATE='utf8mb4_0900_ai_ci'
ENGINE=InnoDB
COMMENT='Log semua aktivitas scan untuk audit'
;

-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- Sample Master Jam Kerja
INSERT INTO `tb_jam_kerja_master` (`jam_kerja_master_id`, `user_id`, `nama`, `active`, `created_at`) VALUES
(1, 1, 'Office Hour (Senin-Jumat)', 'Y', NOW()),
(2, 1, 'Shift Pagi', 'Y', NOW()),
(3, 1, 'Shift Siang', 'Y', NOW()),
(4, 1, 'Shift Malam', 'Y', NOW());

-- Sample Detail Jam Kerja untuk Office Hour
INSERT INTO `tb_jam_kerja` (`jam_kerja_master_id`, `hari`, `jam_masuk`, `jam_telat`, `jam_pulang`, `active`) VALUES
(1, 'Senin', '08:00:00', '08:15:00', '17:00:00', 'Y'),
(1, 'Selasa', '08:00:00', '08:15:00', '17:00:00', 'Y'),
(1, 'Rabu', '08:00:00', '08:15:00', '17:00:00', 'Y'),
(1, 'Kamis', '08:00:00', '08:15:00', '17:00:00', 'Y'),
(1, 'Jumat', '08:00:00', '08:15:00', '17:00:00', 'Y'),
(1, 'Sabtu', '08:00:00', '08:15:00', '12:00:00', 'Y');

-- Sample Detail Jam Kerja untuk Shift Pagi
INSERT INTO `tb_jam_kerja` (`jam_kerja_master_id`, `hari`, `jam_masuk`, `jam_telat`, `jam_pulang`, `active`) VALUES
(2, 'Senin', '06:00:00', '06:15:00', '14:00:00', 'Y'),
(2, 'Selasa', '06:00:00', '06:15:00', '14:00:00', 'Y'),
(2, 'Rabu', '06:00:00', '06:15:00', '14:00:00', 'Y'),
(2, 'Kamis', '06:00:00', '06:15:00', '14:00:00', 'Y'),
(2, 'Jumat', '06:00:00', '06:15:00', '14:00:00', 'Y'),
(2, 'Sabtu', '06:00:00', '06:15:00', '14:00:00', 'Y'),
(2, 'Minggu', '06:00:00', '06:15:00', '14:00:00', 'Y');

-- Sample Detail Jam Kerja untuk Shift Siang
INSERT INTO `tb_jam_kerja` (`jam_kerja_master_id`, `hari`, `jam_masuk`, `jam_telat`, `jam_pulang`, `active`) VALUES
(3, 'Senin', '14:00:00', '14:15:00', '22:00:00', 'Y'),
(3, 'Selasa', '14:00:00', '14:15:00', '22:00:00', 'Y'),
(3, 'Rabu', '14:00:00', '14:15:00', '22:00:00', 'Y'),
(3, 'Kamis', '14:00:00', '14:15:00', '22:00:00', 'Y'),
(3, 'Jumat', '14:00:00', '14:15:00', '22:00:00', 'Y'),
(3, 'Sabtu', '14:00:00', '14:15:00', '22:00:00', 'Y'),
(3, 'Minggu', '14:00:00', '14:15:00', '22:00:00', 'Y');

-- Sample Detail Jam Kerja untuk Shift Malam
INSERT INTO `tb_jam_kerja` (`jam_kerja_master_id`, `hari`, `jam_masuk`, `jam_telat`, `jam_pulang`, `active`) VALUES
(4, 'Senin', '22:00:00', '22:15:00', '06:00:00', 'Y'),
(4, 'Selasa', '22:00:00', '22:15:00', '06:00:00', 'Y'),
(4, 'Rabu', '22:00:00', '22:15:00', '06:00:00', 'Y'),
(4, 'Kamis', '22:00:00', '22:15:00', '06:00:00', 'Y'),
(4, 'Jumat', '22:00:00', '22:15:00', '06:00:00', 'Y'),
(4, 'Sabtu', '22:00:00', '22:15:00', '06:00:00', 'Y'),
(4, 'Minggu', '22:00:00', '22:15:00', '06:00:00', 'Y');
