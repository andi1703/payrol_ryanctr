-- ============================================================
-- Quick Migration: Night Shift Fields
-- Run this in HeidiSQL or phpMyAdmin
-- ============================================================

-- Change to your database
USE payrol_ryancatering;

-- 1. Add field to tb_jam_kerja
ALTER TABLE tb_jam_kerja 
ADD COLUMN is_night_shift TINYINT(1) NOT NULL DEFAULT 0 
AFTER jam_pulang;

-- 2. Add day_break_time to tb_jam_kerja_master
ALTER TABLE tb_jam_kerja_master 
ADD COLUMN day_break_time TIME NOT NULL DEFAULT '12:00:00' 
AFTER nama;

-- 3. Add max_work_duration_hours to tb_jam_kerja_master
ALTER TABLE tb_jam_kerja_master 
ADD COLUMN max_work_duration_hours INT NOT NULL DEFAULT 16 
AFTER day_break_time;

-- 4. Add field to tb_jadwal_karyawan
ALTER TABLE tb_jadwal_karyawan 
ADD COLUMN is_night_shift TINYINT(1) NOT NULL DEFAULT 0 
AFTER jam_pulang;

-- 5. Auto-detect existing night shifts
UPDATE tb_jam_kerja 
SET is_night_shift = 1 
WHERE TIME_TO_SEC(jam_pulang) < TIME_TO_SEC(jam_masuk);

-- Done! Check below for verification
SELECT 'Migration Complete' AS status, COUNT(*) AS night_shifts_detected 
FROM tb_jam_kerja 
WHERE is_night_shift = 1;
