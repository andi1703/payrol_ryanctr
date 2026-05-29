-- ============================================================
-- ALTER TABLE: Night Shift Support
-- ============================================================
-- Date: 26 Feb 2026
-- Purpose: Add night shift detection fields
-- ============================================================

USE `payrol_ryancatering`;

-- 1. Add is_night_shift to tb_jam_kerja
ALTER TABLE `tb_jam_kerja` 
ADD COLUMN `is_night_shift` TINYINT(1) NOT NULL DEFAULT 0 
COMMENT 'Flag untuk shift malam (0=Normal, 1=Night Shift)' 
AFTER `jam_pulang`;

-- 2. Add day_break_time to tb_jam_kerja_master
ALTER TABLE `tb_jam_kerja_master` 
ADD COLUMN `day_break_time` TIME NOT NULL DEFAULT '12:00:00' 
COMMENT 'Batas pergantian hari (default: 12:00 siang)' 
AFTER `nama`;

-- 3. Add max_work_duration_hours to tb_jam_kerja_master
ALTER TABLE `tb_jam_kerja_master` 
ADD COLUMN `max_work_duration_hours` INT NOT NULL DEFAULT 16 
COMMENT 'Durasi maksimal kerja dalam jam' 
AFTER `day_break_time`;

-- 4. Add is_night_shift to tb_jadwal_karyawan
ALTER TABLE `tb_jadwal_karyawan` 
ADD COLUMN `is_night_shift` TINYINT(1) NOT NULL DEFAULT 0 
COMMENT 'Flag untuk shift malam crossing day' 
AFTER `jam_pulang`;

-- ============================================================
-- Auto-detect existing night shifts
-- ============================================================

-- Mark shifts where jam_pulang < jam_masuk as night shift
UPDATE `tb_jam_kerja` 
SET `is_night_shift` = 1 
WHERE TIME_TO_SEC(`jam_pulang`) < TIME_TO_SEC(`jam_masuk`);

-- ============================================================
-- Verification
-- ============================================================

-- Check new columns exist
SELECT 'tb_jam_kerja.is_night_shift' AS field_check, 
       COUNT(*) AS night_shift_count 
FROM `tb_jam_kerja` 
WHERE `is_night_shift` = 1;

SELECT 'tb_jam_kerja_master fields' AS field_check,
       'day_break_time and max_work_duration_hours added' AS status
FROM `tb_jam_kerja_master` 
LIMIT 1;

-- ============================================================
-- QUERY HELPER: Deteksi Shift Malam Otomatis
-- ============================================================

-- Query untuk otomatis menandai shift malam
-- (Run sekali saja setelah ALTER TABLE)
UPDATE tb_jam_kerja 
SET is_night_shift = 1 
WHERE TIME_TO_SEC(jam_pulang) < TIME_TO_SEC(jam_masuk);

-- Query untuk verifikasi night shift
SELECT 
    jkm.nama as template_nama,
    jk.hari,
    jk.jam_masuk,
    jk.jam_pulang,
    jk.is_night_shift,
    CASE 
        WHEN jk.is_night_shift = 1 THEN 'Night Shift (Crossing Day)'
        ELSE 'Regular Shift'
    END as shift_type
FROM tb_jam_kerja jk
JOIN tb_jam_kerja_master jkm ON jkm.jam_kerja_master_id = jk.jam_kerja_master_id
ORDER BY jkm.nama, jk.hari;

-- ============================================================
-- NOTES & BEST PRACTICES
-- ============================================================

/*
1. NIGHT SHIFT DETECTION LOGIC:
   - Jika jam_masuk > jam_pulang, otomatis night shift
   - Contoh: Masuk 19:00, Pulang 04:00 → is_night_shift = 1

2. DAY BREAK TIME CONCEPT:
   - Default: 12:00 siang
   - Semua absen dari 12:00 hari ini sampai 11:59 besok = satu hari kerja
   - Absen jam 19:00 (Senin) dan 04:00 (Selasa) tercatat di laporan Senin

3. MAX WORK DURATION:
   - Default: 16 jam (untuk validasi range)
   - Jika durasi > 16 jam, sistem akan reject atau warning

4. BACKWARD SCAN LOGIC:
   - Saat Tap Out jam 04:00, sistem cari Tap In dalam 24 jam ke belakang
   - Jika ditemukan Tap In jam 19:00 kemarin → pasangkan otomatis

5. MIGRATION SAFE:
   - ALTER TABLE dengan DEFAULT value aman untuk data existing
   - Field is_night_shift default 0 (normal shift)
   - Run UPDATE query untuk auto-detect shift malam existing
*/

-- ============================================================
-- ROLLBACK (Jika perlu undo perubahan)
-- ============================================================

/*
-- Rollback commands (JALANKAN HANYA JIKA INGIN UNDO SEMUA PERUBAHAN)

ALTER TABLE `tb_jam_kerja` DROP COLUMN `is_night_shift`;
ALTER TABLE `tb_jam_kerja_master` DROP COLUMN `day_break_time`;
ALTER TABLE `tb_jam_kerja_master` DROP COLUMN `max_work_duration_hours`;
ALTER TABLE `tb_jadwal_karyawan` DROP COLUMN `is_night_shift`;
*/
