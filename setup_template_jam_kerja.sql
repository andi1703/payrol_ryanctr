-- ===================================================================
-- VERIFIKASI & SETUP TEMPLATE JAM KERJA
-- Jalankan query ini satu per satu untuk cek dan setup
-- ===================================================================

-- 1️⃣ CEK DETAIL JAM KERJA (per hari)
-- Apakah template "Security baru" dan "member service" sudah punya detail 7 hari?
SELECT 
    jkm.jam_kerja_master_id,
    jkm.nama AS 'Template',
    jk.jam_kerja_id,
    jk.hari AS 'Hari',
    jk.jam_masuk,
    jk.jam_telat,
    jk.jam_pulang,
    jk.active
FROM tb_jam_kerja_master jkm
LEFT JOIN tb_jam_kerja jk ON jk.jam_kerja_master_id = jkm.jam_kerja_master_id
ORDER BY jkm.jam_kerja_master_id, 
         FIELD(jk.hari, 'Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu');

-- ❓ Hasil: Jika kolom jam_kerja_id, hari, jam_masuk = NULL → Belum ada detail, perlu insert

-- ===================================================================

-- 2️⃣ CEK KOLOM jam_kerja_master_id DI tb_karyawan
-- Apakah kolom sudah ada?
SHOW COLUMNS FROM tb_karyawan LIKE 'jam_kerja_master_id';

-- ❓ Hasil: Jika "Empty result" → Kolom belum ada, perlu ALTER TABLE

-- ===================================================================

-- 3️⃣ JIKA DETAIL BELUM ADA: INSERT DETAIL JAM KERJA
-- Jalankan HANYA JIKA query #1 hasilnya NULL (belum ada detail)

-- Detail untuk "Security baru" (ID 1)
INSERT INTO tb_jam_kerja (jam_kerja_master_id, hari, jam_masuk, jam_telat, jam_pulang, active) VALUES 
(1, 'Minggu', '07:30:00', '07:45:00', '16:15:00', 'Y'),
(1, 'Senin', '07:30:00', '07:45:00', '16:15:00', 'Y'),
(1, 'Selasa', '07:30:00', '07:45:00', '16:15:00', 'Y'),
(1, 'Rabu', '07:30:00', '07:45:00', '16:15:00', 'Y'),
(1, 'Kamis', '07:30:00', '07:45:00', '16:15:00', 'Y'),
(1, 'Jumat', '07:30:00', '07:45:00', '16:15:00', 'Y'),
(1, 'Sabtu', '07:30:00', '07:45:00', '16:15:00', 'Y');

-- Detail untuk "member service" (ID 2)
INSERT INTO tb_jam_kerja (jam_kerja_master_id, hari, jam_masuk, jam_telat, jam_pulang, active) VALUES 
(2, 'Minggu', '08:00:00', '08:15:00', '17:00:00', 'N'), -- Libur
(2, 'Senin', '08:00:00', '08:15:00', '17:00:00', 'Y'),
(2, 'Selasa', '08:00:00', '08:15:00', '17:00:00', 'Y'),
(2, 'Rabu', '08:00:00', '08:15:00', '17:00:00', 'Y'),
(2, 'Kamis', '08:00:00', '08:15:00', '17:00:00', 'Y'),
(2, 'Jumat', '08:00:00', '08:15:00', '17:00:00', 'Y'),
(2, 'Sabtu', '08:00:00', '08:15:00', '17:00:00', 'N'); -- Libur

-- ===================================================================

-- 4️⃣ JIKA KOLOM BELUM ADA: TAMBAH KOLOM jam_kerja_master_id
-- Jalankan HANYA JIKA query #2 hasilnya "Empty result"

ALTER TABLE tb_karyawan 
ADD COLUMN jam_kerja_master_id INT(11) NULL DEFAULT NULL AFTER departemen_id;

ALTER TABLE tb_karyawan
ADD INDEX idx_jam_kerja_master_id (jam_kerja_master_id);

-- ===================================================================

-- 5️⃣ VERIFIKASI FINAL (Jalankan setelah semua query di atas)

-- Cek detail jam kerja sudah lengkap
SELECT 
    jkm.nama AS 'Template',
    COUNT(jk.jam_kerja_id) AS 'Jumlah Hari'
FROM tb_jam_kerja_master jkm
LEFT JOIN tb_jam_kerja jk ON jk.jam_kerja_master_id = jkm.jam_kerja_master_id
GROUP BY jkm.jam_kerja_master_id, jkm.nama;

-- ✅ Expected: Security baru = 7, member service = 7

-- Cek kolom sudah ada di tb_karyawan
DESCRIBE tb_karyawan;

-- ✅ Expected: Ada kolom "jam_kerja_master_id" dengan type INT(11)

-- ===================================================================
-- SELESAI! Sistem template siap digunakan
-- ===================================================================
