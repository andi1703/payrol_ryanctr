-- ================================================
-- FIX JAM TELAT ISSUE
-- Memperbaiki jadwal yang jam_telat = jam_pulang
-- ================================================

-- Tanggal: 2026-02-13
-- Issue: Beberapa jadwal punya jam_telat yang sama dengan jam_pulang
-- Root Cause: Kemungkinan data master tb_jam_kerja dulunya salah
-- Solution: Update jadwal dengan matching ke tb_jam_kerja yang sudah benar

-- ================================================
-- 1. VERIFIKASI MASALAH
-- ================================================

-- Cek berapa jadwal yang jam_telat = jam_pulang
SELECT 
  COUNT(*) as total_jadwal_salah,
  MIN(tanggal) as tanggal_pertama,
  MAX(tanggal) as tanggal_terakhir
FROM tb_jadwal_karyawan
WHERE jam_telat = jam_pulang;

-- Lihat detail jadwal yang bermasalah
SELECT 
  jk.jadwal_id,
  k.nama as karyawan,
  jk.tanggal,
  DAYNAME(jk.tanggal) as hari_inggris,
  jk.jam_masuk,
  jk.jam_telat,
  jk.jam_pulang,
  jkm.nama as template_nama
FROM tb_jadwal_karyawan jk
LEFT JOIN tb_karyawan k ON k.id = jk.karyawan_id
LEFT JOIN tb_jam_kerja_master jkm ON jkm.jam_kerja_master_id = jk.jam_kerja_master_id
WHERE jk.jam_telat = jk.jam_pulang
ORDER BY jk.tanggal DESC
LIMIT 20;

-- ================================================
-- 2. FIX JADWAL DENGAN MATCHING KE TB_JAM_KERJA
-- ================================================

-- Update jam_telat dengan match berdasarkan:
-- - jam_kerja_master_id yang sama
-- - hari yang sesuai dengan tanggal jadwal

UPDATE tb_jadwal_karyawan jk
INNER JOIN tb_jam_kerja tj 
  ON jk.jam_kerja_master_id = tj.jam_kerja_master_id
  AND DAYNAME(jk.tanggal) = CASE tj.hari 
    WHEN 'Senin' THEN 'Monday'
    WHEN 'Selasa' THEN 'Tuesday'
    WHEN 'Rabu' THEN 'Wednesday'
    WHEN 'Kamis' THEN 'Thursday'
    WHEN 'Jumat' THEN 'Friday'
    WHEN 'Sabtu' THEN 'Saturday'
    WHEN 'Minggu' THEN 'Sunday'
  END
SET jk.jam_telat = tj.jam_telat
WHERE jk.jam_telat = jk.jam_pulang;

-- ================================================
-- 3. UPDATE RECORD ABSENSI YANG TERDAMPAK
-- ================================================

-- Update status_kehadiran dan durasi_keterlambatan untuk record absensi
-- yang seharusnya telat tapi statusnya hadir karena jam_telat salah

-- Update untuk absensi yang scan setelah jam_telat (sekarang sudah diperbaiki)
UPDATE tb_absensi a
INNER JOIN tb_jadwal_karyawan jk 
  ON a.jadwal_id = jk.jadwal_id
SET 
  a.status_kehadiran = 'telat',
  a.durasi_keterlambatan = TIMESTAMPDIFF(MINUTE, 
    CONCAT(a.tanggal, ' ', jk.jam_masuk), 
    a.jam_scan_masuk)
WHERE a.status_kehadiran = 'hadir'
  AND a.jam_scan_masuk > CONCAT(a.tanggal, ' ', jk.jam_telat)
  AND a.durasi_keterlambatan = 0;

-- ================================================
-- 4. VERIFIKASI HASIL PERBAIKAN
-- ================================================

-- Cek apakah masih ada jadwal yang jam_telat = jam_pulang
SELECT COUNT(*) as sisa_jadwal_salah
FROM tb_jadwal_karyawan
WHERE jam_telat = jam_pulang;

-- Cek absensi yang telat hari ini
SELECT 
  a.absensi_id,
  k.nama,
  a.tanggal,
  a.jam_scan_masuk,
  jk.jam_masuk as jam_masuk_seharusnya,
  jk.jam_telat as batas_telat,
  a.status_kehadiran,
  a.durasi_keterlambatan
FROM tb_absensi a
LEFT JOIN tb_karyawan k ON k.id = a.karyawan_id
LEFT JOIN tb_jadwal_karyawan jk ON jk.jadwal_id = a.jadwal_id
WHERE a.tanggal = CURDATE()
  AND a.status_kehadiran = 'telat'
ORDER BY a.jam_scan_masuk;

-- Cek detail untuk Achmed Affandi hari ini
SELECT 
  k.nama,
  k.jabatan,
  a.tanggal,
  a.jam_scan_masuk,
  jk.jam_masuk,
  jk.jam_telat,
  jk.jam_pulang,
  a.status_kehadiran,
  a.durasi_keterlambatan,
  CONCAT(FLOOR(a.durasi_keterlambatan / 60), ' jam ', 
    MOD(a.durasi_keterlambatan, 60), ' menit') as durasi_text
FROM tb_absensi a
LEFT JOIN tb_karyawan k ON k.id = a.karyawan_id
LEFT JOIN tb_jadwal_karyawan jk ON jk.jadwal_id = a.jadwal_id
WHERE a.karyawan_id = 1
  AND a.tanggal = CURDATE();

-- ================================================
-- 5. PREVENTIVE - CEK DATA MASTER JAM KERJA
-- ================================================

-- Pastikan tidak ada template jam kerja yang jam_telat > jam_pulang
-- atau jam_telat < jam_masuk (data tidak logis)

SELECT 
  jk.jam_kerja_id,
  jkm.nama as template_nama,
  jk.hari,
  jk.jam_masuk,
  jk.jam_telat,
  jk.jam_pulang,
  CASE 
    WHEN jk.jam_telat < jk.jam_masuk THEN 'ERROR: jam_telat lebih awal dari jam_masuk'
    WHEN jk.jam_telat > jk.jam_pulang THEN 'ERROR: jam_telat lebih lambat dari jam_pulang'
    WHEN jk.jam_telat = jk.jam_pulang THEN 'WARNING: jam_telat sama dengan jam_pulang'
    WHEN jk.jam_telat = jk.jam_masuk THEN 'WARNING: jam_telat sama dengan jam_masuk (tidak ada toleransi)'
    ELSE 'OK'
  END as validation_status
FROM tb_jam_kerja jk
LEFT JOIN tb_jam_kerja_master jkm ON jkm.jam_kerja_master_id = jk.jam_kerja_master_id
WHERE jk.active = 'Y'
ORDER BY validation_status DESC, jkm.nama, jk.hari;

-- ================================================
-- 6. SUMMARY REPORT
-- ================================================

-- Ringkasan keterlambatan hari ini per jabatan
SELECT 
  k.jabatan,
  COUNT(*) as total_karyawan_telat,
  AVG(a.durasi_keterlambatan) as rata_rata_telat_menit,
  MAX(a.durasi_keterlambatan) as telat_terlama_menit,
  MIN(a.jam_scan_masuk) as scan_pertama,
  MAX(a.jam_scan_masuk) as scan_terakhir
FROM tb_absensi a
INNER JOIN tb_karyawan k ON k.id = a.karyawan_id
WHERE a.tanggal = CURDATE()
  AND a.status_kehadiran = 'telat'
GROUP BY k.jabatan
ORDER BY total_karyawan_telat DESC;

-- ================================================
-- CATATAN PENTING:
-- ================================================
-- 1. Bug ini terjadi karena jam_telat di jadwal tidak match dengan template
-- 2. Root cause kemungkinan:
--    - Data master tb_jam_kerja dulunya salah (sudah diperbaiki)
--    - Bug di generate jadwal (belum ditemukan evidence)
-- 3. Fix sudah dilakukan untuk:
--    - tb_jadwal_karyawan (jam_telat sudah benar)
--    - tb_absensi (status_kehadiran sudah benar)
-- 4. Prevention:
--    - Validasi data master jam kerja secara berkala
--    - Monitor jadwal yang baru dibuat
--    - Cek ulang logika di Back_Jadwal.php saat generate
-- ================================================
