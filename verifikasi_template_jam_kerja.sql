-- ===================================================================
-- SQL VERIFICATION: SISTEM TEMPLATE JAM KERJA
-- Tanggal: 13 Februari 2026
-- ===================================================================

-- 1. CEK TEMPLATE YANG ADA
-- Melihat semua template jam kerja yang sudah dibuat
SELECT 
    jam_kerja_master_id,
    nama AS 'Nama Template',
    (SELECT COUNT(*) 
     FROM tb_jam_kerja jk 
     WHERE jk.jam_kerja_master_id = jkm.jam_kerja_master_id 
       AND jk.active = 'Y') AS 'Jumlah Hari Aktif'
FROM tb_jam_kerja_master jkm
ORDER BY nama;

-- 2. CEK DETAIL TEMPLATE (Contoh: Template ID 1)
-- Melihat detail jam kerja per hari dari template tertentu
SELECT 
    hari AS 'Hari',
    jam_masuk AS 'Jam Masuk',
    jam_telat AS 'Batas Telat',
    jam_pulang AS 'Jam Pulang',
    active AS 'Status'
FROM tb_jam_kerja
WHERE jam_kerja_master_id = 1
ORDER BY FIELD(hari, 'Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu');

-- 3. CEK KARYAWAN DENGAN TEMPLATE
-- Melihat karyawan yang sudah di-assign template
SELECT 
    k.nip AS 'NIP',
    k.nama AS 'Nama Karyawan',
    k.jabatan AS 'Jabatan',
    d.nama AS 'Departemen',
    jkm.nama AS 'Template Jam Kerja'
FROM tb_karyawan k
LEFT JOIN tb_departemen d ON d.departemen_id = k.departemen_id
LEFT JOIN tb_jam_kerja_master jkm ON jkm.jam_kerja_master_id = k.jam_kerja_master_id
WHERE k.status = 'Aktif'
ORDER BY 
    CASE WHEN jkm.nama IS NULL THEN 1 ELSE 0 END, -- yang belum punya template di atas
    d.nama, 
    k.nama;

-- 4. CEK KARYAWAN BELUM PUNYA TEMPLATE
-- Melihat karyawan yang belum di-assign template
SELECT 
    k.nip AS 'NIP',
    k.nama AS 'Nama Karyawan',
    k.jabatan AS 'Jabatan',
    d.nama AS 'Departemen'
FROM tb_karyawan k
LEFT JOIN tb_departemen d ON d.departemen_id = k.departemen_id
WHERE k.status = 'Aktif'
  AND (k.jam_kerja_master_id IS NULL OR k.jam_kerja_master_id = 0)
ORDER BY d.nama, k.nama;

-- 5. CEK JAM KERJA KARYAWAN HARI INI (Senin)
-- Melihat jam kerja karyawan untuk hari tertentu (ganti 'Senin' sesuai hari)
SELECT 
    k.nip AS 'NIP',
    k.nama AS 'Nama Karyawan',
    jkm.nama AS 'Template',
    jk.hari AS 'Hari',
    jk.jam_masuk AS 'Jam Masuk',
    jk.jam_telat AS 'Batas Telat',
    jk.jam_pulang AS 'Jam Pulang'
FROM tb_karyawan k
INNER JOIN tb_jam_kerja jk ON jk.jam_kerja_master_id = k.jam_kerja_master_id
LEFT JOIN tb_jam_kerja_master jkm ON jkm.jam_kerja_master_id = k.jam_kerja_master_id
WHERE k.status = 'Aktif'
  AND jk.hari = 'Senin'  -- Ganti sesuai hari (Minggu, Senin, ..., Sabtu)
  AND jk.active = 'Y'
ORDER BY k.nama;

-- 6. CEK TEMPLATE TERTENTU DIPAKAI BERAPA KARYAWAN
-- Melihat berapa karyawan yang pakai template tertentu
SELECT 
    jkm.jam_kerja_master_id,
    jkm.nama AS 'Template',
    COUNT(k.id) AS 'Jumlah Karyawan'
FROM tb_jam_kerja_master jkm
LEFT JOIN tb_karyawan k ON k.jam_kerja_master_id = jkm.jam_kerja_master_id
                        AND k.status = 'Aktif'
GROUP BY jkm.jam_kerja_master_id, jkm.nama
ORDER BY COUNT(k.id) DESC;

-- 7. CEK ABSENSI DENGAN INFO TEMPLATE
-- Melihat absensi hari ini dengan info template yang digunakan
SELECT 
    a.tanggal AS 'Tanggal',
    k.nama AS 'Nama Karyawan',
    jkm.nama AS 'Template',
    TIME(a.jam_scan_masuk) AS 'Jam Scan',
    a.status_kehadiran AS 'Status',
    a.durasi_keterlambatan AS 'Telat (mnt)',
    CASE 
        WHEN a.jadwal_id IS NOT NULL THEN 'Jadwal Spesifik'
        WHEN k.jam_kerja_master_id IS NOT NULL THEN 'Template Mingguan'
        ELSE 'Tidak Ada Jam Kerja'
    END AS 'Sumber'
FROM tb_absensi a
INNER JOIN tb_karyawan k ON k.id = a.karyawan_id
LEFT JOIN tb_jam_kerja_master jkm ON jkm.jam_kerja_master_id = k.jam_kerja_master_id
WHERE a.tanggal = CURDATE() -- Hari ini
ORDER BY a.jam_scan_masuk DESC;

-- 8. SIMULASI: Get Jam Kerja Karyawan Tertentu di Hari Tertentu
-- Digunakan untuk testing logic deteksi keterlambatan
SELECT 
    k.id AS 'Karyawan ID',
    k.nama AS 'Nama Karyawan',
    jk.hari AS 'Hari',
    jk.jam_masuk AS 'Jam Masuk',
    jk.jam_telat AS 'Batas Telat',
    jk.jam_pulang AS 'Jam Pulang'
FROM tb_karyawan k
INNER JOIN tb_jam_kerja jk ON jk.jam_kerja_master_id = k.jam_kerja_master_id
WHERE k.id = 1  -- Ganti dengan ID karyawan yang mau di-test
  AND jk.hari = 'Senin'  -- Ganti dengan hari yang mau di-test
  AND jk.active = 'Y';

-- 9. CEK CONFLICT: Template vs Jadwal Spesifik
-- Melihat karyawan yang punya BOTH template DAN jadwal spesifik hari ini
SELECT 
    k.nip,
    k.nama AS 'Karyawan',
    jkm.nama AS 'Template',
    jdw.tanggal AS 'Tanggal Jadwal',
    jdw.shift AS 'Shift',
    jdw.jam_masuk AS 'Jam Masuk Jadwal',
    jk.jam_masuk AS 'Jam Masuk Template'
FROM tb_karyawan k
INNER JOIN tb_jadwal_karyawan jdw ON jdw.karyawan_id = k.id
INNER JOIN tb_jam_kerja jk ON jk.jam_kerja_master_id = k.jam_kerja_master_id
LEFT JOIN tb_jam_kerja_master jkm ON jkm.jam_kerja_master_id = k.jam_kerja_master_id
WHERE jdw.tanggal = CURDATE()
  AND jdw.status = 'aktif'
  AND jk.active = 'Y'
  AND jk.hari = CASE DAYOFWEEK(CURDATE())
                    WHEN 1 THEN 'Minggu'
                    WHEN 2 THEN 'Senin'
                    WHEN 3 THEN 'Selasa'
                    WHEN 4 THEN 'Rabu'
                    WHEN 5 THEN 'Kamis'
                    WHEN 6 THEN 'Jumat'
                    WHEN 7 THEN 'Sabtu'
                END;

-- 10. SAMPLE DATA: Insert Template Contoh
-- Jalankan jika belum punya template untuk testing
INSERT INTO tb_jam_kerja_master (nama) VALUES 
('Staff Admin'),
('Security Pagi'),
('Security Malam'),
('Driver');

-- Detail untuk "Staff Admin" (ID 1)
INSERT INTO tb_jam_kerja (jam_kerja_master_id, hari, jam_masuk, jam_telat, jam_pulang, active) VALUES 
(1, 'Minggu', '08:00:00', '08:15:00', '17:00:00', 'N'), -- Libur
(1, 'Senin', '07:30:00', '07:45:00', '16:15:00', 'Y'),
(1, 'Selasa', '07:30:00', '07:45:00', '16:15:00', 'Y'),
(1, 'Rabu', '07:30:00', '07:45:00', '16:15:00', 'Y'),
(1, 'Kamis', '07:30:00', '07:45:00', '16:15:00', 'Y'),
(1, 'Jumat', '07:30:00', '07:45:00', '16:15:00', 'Y'),
(1, 'Sabtu', '08:00:00', '08:15:00', '12:00:00', 'N'); -- Libur

-- ===================================================================
-- CATATAN:
-- - Query #1-6: Untuk verifikasi data template dan assignment
-- - Query #7-8: Untuk testing logic deteksi keterlambatan
-- - Query #9: Untuk cek conflict antara jadwal dan template
-- - Query #10: Sample data untuk testing (opsional)
-- ===================================================================
