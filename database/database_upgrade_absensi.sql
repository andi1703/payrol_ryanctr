-- ============================================================
-- UPGRADE DATABASE ABSENSI
-- Dari versi sederhana ke versi lengkap dengan deteksi keterlambatan
-- ============================================================

-- STEP 1: Backup data existing (jika ada)
-- Jalankan ini terlebih dahulu untuk backup data lama
CREATE TABLE `tb_absensi_backup` AS SELECT * FROM `tb_absensi`;

-- STEP 2: Drop table lama
DROP TABLE IF EXISTS `tb_absensi`;

-- STEP 3: Buat table baru dengan struktur lengkap
CREATE TABLE `tb_absensi` (
	`absensi_id` INT(10) NOT NULL AUTO_INCREMENT,
	`karyawan_id` INT(10) NOT NULL,
	`jadwal_id` INT(10) NULL DEFAULT NULL COMMENT 'Reference ke tb_jadwal_karyawan, NULL jika absen lembur tanpa jadwal',
	`tanggal` DATE NOT NULL COMMENT 'Tanggal absen',
	`kategori_absen` ENUM('normal','backup','lembur') NOT NULL DEFAULT 'normal' COMMENT 'Tipe absensi',
	
	-- Scan Masuk
	`jam_scan_masuk` DATETIME NULL DEFAULT NULL COMMENT 'Waktu scan masuk (timestamp lengkap)',
	`foto_masuk` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Path foto saat scan masuk',
	`lokasi_masuk` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Koordinat GPS saat scan masuk',
	`device_masuk` VARCHAR(100) NULL DEFAULT NULL COMMENT 'Info device yang scan masuk',
	
	-- Scan Pulang
	`jam_scan_pulang` DATETIME NULL DEFAULT NULL COMMENT 'Waktu scan pulang (timestamp lengkap)',
	`foto_pulang` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Path foto saat scan pulang',
	`lokasi_pulang` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Koordinat GPS saat scan pulang',
	`device_pulang` VARCHAR(100) NULL DEFAULT NULL COMMENT 'Info device yang scan pulang',
	
	-- Status & Keterangan
	`status_kehadiran` VARCHAR(20) NOT NULL DEFAULT 'hadir' COMMENT 'hadir, telat, izin, sakit, alpha',
	`durasi_keterlambatan` INT(10) NULL DEFAULT NULL COMMENT 'Durasi terlambat dalam menit',
	`durasi_kerja` INT(10) NULL DEFAULT NULL COMMENT 'Durasi kerja dalam menit',
	`durasi_lembur` INT(10) NULL DEFAULT NULL COMMENT 'Durasi lembur dalam menit (jika ada)',
	`keterangan` TEXT NULL DEFAULT NULL COMMENT 'Catatan tambahan / keterangan lembur',
	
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
	INDEX `idx_backup_untuk` (`karyawan_backup_untuk`) USING BTREE,
	INDEX `idx_status` (`status_kehadiran`) USING BTREE
)
COLLATE='utf8mb4_0900_ai_ci'
ENGINE=InnoDB
COMMENT='Rekaman absensi karyawan dengan scan QR/Barcode dan deteksi keterlambatan'
;

-- STEP 4: Pastikan table tb_jadwal_karyawan sudah ada
-- Table ini diperlukan untuk mengetahui jam masuk seharusnya
CREATE TABLE IF NOT EXISTS `tb_jadwal_karyawan` (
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
	INDEX `idx_jadwal_tanggal` (`tanggal`) USING BTREE
)
COLLATE='utf8mb4_0900_ai_ci'
ENGINE=InnoDB
COMMENT='Jadwal kerja karyawan per hari, bisa multiple shift'
;

-- STEP 5: Contoh data jadwal untuk testing
-- Insert jadwal untuk karyawan ID 1 dan 2 (sesuaikan dengan ID karyawan Anda)
INSERT INTO `tb_jadwal_karyawan` 
(`karyawan_id`, `jam_kerja_master_id`, `tanggal`, `shift`, `jam_masuk`, `jam_telat`, `jam_pulang`, `status`) 
VALUES
-- Karyawan 1: Office hour hari ini
(1, 1, CURDATE(), 'pagi', '08:00:00', '08:15:00', '17:00:00', 'aktif'),
-- Karyawan 2: Shift pagi hari ini
(2, 2, CURDATE(), 'pagi', '06:00:00', '06:15:00', '14:00:00', 'aktif'),
-- Jadwal untuk besok (opsional untuk testing)
(1, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'pagi', '08:00:00', '08:15:00', '17:00:00', 'aktif'),
(2, 2, DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'pagi', '06:00:00', '06:15:00', '14:00:00', 'aktif')
ON DUPLICATE KEY UPDATE `status` = 'aktif';

-- ============================================================
-- PENJELASAN FIELD PENTING:
-- ============================================================
-- 1. jadwal_id: Link ke tb_jadwal_karyawan untuk tahu jam masuk/pulang seharusnya
-- 2. jam_scan_masuk: DATETIME (bukan TIME) untuk rekam kapan EXACTLY dia scan
-- 3. status_kehadiran: 'hadir' atau 'telat' (dihitung otomatis oleh sistem)
-- 4. durasi_keterlambatan: Berapa menit telat (misal: 15 menit)
-- 5. karyawan_backup_untuk: ID karyawan yang digantikan (untuk backup)
-- 6. alasan_backup: Alasan kenapa backup (sakit, izin, dll)
-- 7. keterangan: Keterangan lembur atau catatan lain

-- ============================================================
-- CARA MENDETEKSI KETERLAMBATAN:
-- ============================================================
-- Ketika karyawan scan masuk:
-- 1. Ambil data jadwal dari tb_jadwal_karyawan berdasarkan karyawan_id dan tanggal hari ini
-- 2. Bandingkan TIME(jam_scan_masuk) dengan jam_telat dari jadwal
-- 3. Jika TIME(jam_scan_masuk) > jam_telat → status_kehadiran = 'telat'
-- 4. Hitung durasi_keterlambatan = TIMESTAMPDIFF(MINUTE, jam_masuk_jadwal, jam_scan_masuk)

-- Contoh Query Deteksi Telat:
/*
SELECT 
    a.*,
    j.jam_masuk as jam_masuk_seharusnya,
    j.jam_telat as batas_telat,
    CASE 
        WHEN TIME(a.jam_scan_masuk) > j.jam_telat THEN 'telat'
        ELSE 'hadir'
    END as status_kehadiran_calculated,
    TIMESTAMPDIFF(MINUTE, 
        CONCAT(a.tanggal, ' ', j.jam_masuk), 
        a.jam_scan_masuk
    ) as menit_keterlambatan
FROM tb_absensi a
LEFT JOIN tb_jadwal_karyawan j ON j.karyawan_id = a.karyawan_id AND j.tanggal = a.tanggal
WHERE a.tanggal = CURDATE();
*/
