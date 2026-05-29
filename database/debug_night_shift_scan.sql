-- ============================================================
-- DEBUG QUERY: Night Shift Detection Issue
-- ============================================================
-- Purpose: Find out why scan at 04:16:47 was treated as new scan masuk
-- Run these queries to debug the issue
-- ============================================================

-- 1. Check if there's any uncompleted shift (belum pulang)
-- Replace 41 with actual karyawan_id
SELECT 
    absensi_id,
    karyawan_id,
    tanggal,
    kategori_absen,
    jam_scan_masuk,
    jam_scan_pulang,
    TIMESTAMPDIFF(HOUR, jam_scan_masuk, NOW()) AS hours_since_masuk,
    CASE 
        WHEN jam_scan_pulang IS NULL THEN 'BELUM PULANG ⚠️'
        ELSE 'SUDAH PULANG'
    END AS status
FROM tb_absensi
WHERE karyawan_id = 41  -- Ganti dengan karyawan_id yang scan
  AND jam_scan_masuk >= DATE_SUB(NOW(), INTERVAL 48 HOUR)
ORDER BY jam_scan_masuk DESC
LIMIT 10;

-- ============================================================

-- 2. Check today's scan for this karyawan
SELECT 
    absensi_id,
    tanggal,
    kategori_absen,
    jam_scan_masuk,
    jam_scan_pulang,
    TIME_TO_SEC(TIMEDIFF(IF(jam_scan_pulang IS NULL, NOW(), jam_scan_pulang), jam_scan_masuk)) / 3600 AS duration_hours
FROM tb_absensi
WHERE karyawan_id = 41
  AND tanggal = CURDATE()
ORDER BY jam_scan_masuk DESC;

-- ============================================================

-- 3. Check if there's category mismatch
-- This shows all categories for last 48 hours
SELECT 
    absensi_id,
    tanggal,
    kategori_absen,
    DATE_FORMAT(jam_scan_masuk, '%Y-%m-%d %H:%i') AS scan_masuk,
    DATE_FORMAT(jam_scan_pulang, '%Y-%m-%d %H:%i') AS scan_pulang,
    CASE 
        WHEN jam_scan_pulang IS NULL THEN '❌ BELUM PULANG'
        WHEN DATE(jam_scan_pulang) > tanggal THEN '🌙 NIGHT SHIFT'
        ELSE '✅ NORMAL'
    END AS status
FROM tb_absensi
WHERE karyawan_id = 41
  AND jam_scan_masuk >= DATE_SUB(NOW(), INTERVAL 48 HOUR)
ORDER BY jam_scan_masuk DESC;

-- ============================================================

-- 4. Simulation: What cek_absen_belum_pulang() should find
-- This mimics the function logic
SELECT 
    absensi_id,
    karyawan_id,
    tanggal,
    kategori_absen,
    jam_scan_masuk,
    jam_scan_pulang,
    TIMESTAMPDIFF(MINUTE, jam_scan_masuk, NOW()) AS minutes_since_masuk,
    TIMESTAMPDIFF(HOUR, jam_scan_masuk, NOW()) AS hours_since_masuk
FROM tb_absensi
WHERE karyawan_id = 41
  AND jam_scan_masuk IS NOT NULL
  AND jam_scan_pulang IS NULL
  AND jam_scan_masuk >= DATE_SUB(NOW(), INTERVAL 48 HOUR)
  -- AND kategori_absen = 'backup'  -- Uncomment if testing specific category
ORDER BY jam_scan_masuk DESC
LIMIT 1;

-- ============================================================

-- 5. Check validation range (1-18 hours)
-- Shows if duration is within valid range
SELECT 
    absensi_id,
    kategori_absen,
    jam_scan_masuk,
    TIMESTAMPDIFF(HOUR, jam_scan_masuk, NOW()) AS hours_elapsed,
    CASE 
        WHEN TIMESTAMPDIFF(HOUR, jam_scan_masuk, NOW()) < 1 THEN '❌ TOO SHORT (< 1 hour)'
        WHEN TIMESTAMPDIFF(HOUR, jam_scan_masuk, NOW()) > 18 THEN '❌ TOO LONG (> 18 hours)'
        ELSE '✅ VALID for auto-redirect'
    END AS validation_status
FROM tb_absensi
WHERE karyawan_id = 41
  AND jam_scan_pulang IS NULL
  AND jam_scan_masuk >= DATE_SUB(NOW(), INTERVAL 48 HOUR)
ORDER BY jam_scan_masuk DESC
LIMIT 1;

-- ============================================================
-- SOLUTION HINTS
-- ============================================================

/* 
POSSIBLE ISSUES:

1. KATEGORI MISMATCH
   - Scan masuk pakai kategori 'backup'
   - Scan pulang pakai kategori 'normal'
   → Solution: Scan dengan kategori yang sama

2. DURATION OUT OF RANGE
   - Scan masuk lebih dari 18 jam yang lalu
   - Scan masuk kurang dari 1 jam yang lalu
   → Solution: Check timestamps

3. ALREADY COMPLETED
   - Record sudah ada jam_scan_pulang
   → Solution: Tidak perlu fix, sudah complete

4. BEYOND 48 HOURS
   - Scan masuk lebih dari 48 jam lalu
   → Solution: Manual input atau ignore

TO FIX:
- Make sure kategori_absen sama saat scan masuk dan pulang
- Or: Modify code to ignore kategori (search any uncompleted shift)
- Or: Extend time range beyond 48 hours
*/
