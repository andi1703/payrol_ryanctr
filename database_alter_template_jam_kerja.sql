-- ===================================================================
-- ALTER TABLE: Tambah Kolom jam_kerja_master_id ke tb_karyawan
-- Tanggal: 13 Februari 2026
-- Purpose: Support template-based schedule system
-- ===================================================================

-- 1. Tambah kolom jam_kerja_master_id ke tb_karyawan
ALTER TABLE tb_karyawan 
ADD COLUMN jam_kerja_master_id INT(11) NULL DEFAULT NULL AFTER departemen_id;

-- 2. Tambah foreign key constraint (opsional, untuk data integrity)
ALTER TABLE tb_karyawan
ADD CONSTRAINT fk_karyawan_jam_kerja_master
FOREIGN KEY (jam_kerja_master_id) 
REFERENCES tb_jam_kerja_master(jam_kerja_master_id)
ON DELETE SET NULL
ON UPDATE CASCADE;

-- 3. Tambah index untuk performa query
ALTER TABLE tb_karyawan
ADD INDEX idx_jam_kerja_master_id (jam_kerja_master_id);

-- ===================================================================
-- VERIFICATION QUERIES (Jalankan setelah ALTER TABLE)
-- ===================================================================

-- Cek structure tabel tb_karyawan
DESCRIBE tb_karyawan;

-- Cek apakah kolom sudah ada
SHOW COLUMNS FROM tb_karyawan LIKE 'jam_kerja_master_id';

-- Test query yang error sebelumnya
SELECT k.nama, jkm.nama AS template, jk.hari, jk.jam_masuk
FROM tb_karyawan k
LEFT JOIN tb_jam_kerja_master jkm ON jkm.jam_kerja_master_id = k.jam_kerja_master_id
LEFT JOIN tb_jam_kerja jk ON jk.jam_kerja_master_id = k.jam_kerja_master_id AND jk.hari = 'Senin'
WHERE k.nama LIKE '%Aura%'
LIMIT 5;

-- ===================================================================
-- CATATAN:
-- - Kolom jam_kerja_master_id bertipe INT(11) NULL
-- - NULL artinya karyawan belum di-assign template (bisa diisi nanti)
-- - Foreign key memastikan jam_kerja_master_id valid (harus ada di tb_jam_kerja_master)
-- - ON DELETE SET NULL: Jika template dihapus, kolom jadi NULL (tidak error)
-- ===================================================================
