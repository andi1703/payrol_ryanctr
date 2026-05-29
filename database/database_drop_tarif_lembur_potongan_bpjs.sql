-- ============================================================================
-- DATABASE MIGRATION: HAPUS KOLOM TARIF_LEMBUR DAN POTONGAN_BPJS
-- ============================================================================
-- File: database_drop_tarif_lembur_potongan_bpjs.sql
-- Tanggal: 2026-02-23
-- Deskripsi: Menghapus kolom tarif_lembur dan potongan_bpjs dari tb_karyawan
--            karena field ini tidak digunakan lagi dalam sistem
-- ============================================================================

USE payrol_ryancatering;

-- Backup data sebelum menghapus kolom (opsional - untuk jaga-jaga)
-- Buat tabel backup
CREATE TABLE IF NOT EXISTS tb_karyawan_backup_tarif_lembur AS
SELECT 
    id,
    nama,
    tarif_lembur,
    potongan_bpjs,
    NOW() as backup_date
FROM tb_karyawan
WHERE tarif_lembur IS NOT NULL 
   OR potongan_bpjs IS NOT NULL;

-- Tampilkan data yang akan di-backup
SELECT 
    'Data yang di-backup:' as info,
    COUNT(*) as jumlah_record
FROM tb_karyawan
WHERE tarif_lembur IS NOT NULL 
   OR potongan_bpjs IS NOT NULL;

-- ==============================================
-- HAPUS KOLOM TARIF_LEMBUR
-- ==============================================
ALTER TABLE tb_karyawan 
DROP COLUMN IF EXISTS tarif_lembur;

-- ==============================================
-- HAPUS KOLOM POTONGAN_BPJS
-- ==============================================
ALTER TABLE tb_karyawan 
DROP COLUMN IF EXISTS potongan_bpjs;

-- ==============================================
-- VERIFIKASI PERUBAHAN
-- ==============================================
SELECT 
    'Struktur tabel tb_karyawan setelah perubahan:' as info;

DESCRIBE tb_karyawan;

-- Cek apakah kolom sudah terhapus
SELECT 
    CASE 
        WHEN COUNT(*) = 0 THEN '✓ Kolom tarif_lembur BERHASIL dihapus'
        ELSE '✗ Kolom tarif_lembur MASIH ADA'
    END as status_tarif_lembur
FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = 'payrol_ryancatering'
  AND TABLE_NAME = 'tb_karyawan'
  AND COLUMN_NAME = 'tarif_lembur';

SELECT 
    CASE 
        WHEN COUNT(*) = 0 THEN '✓ Kolom potongan_bpjs BERHASIL dihapus'
        ELSE '✗ Kolom potongan_bpjs MASIH ADA'
    END as status_potongan_bpjs
FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = 'payrol_ryancatering'
  AND TABLE_NAME = 'tb_karyawan'
  AND COLUMN_NAME = 'potongan_bpjs';

-- ==============================================
-- INFORMASI BACKUP
-- ==============================================
SELECT 
    'Tabel backup tersimpan di: tb_karyawan_backup_tarif_lembur' as info,
    COUNT(*) as jumlah_record_backup
FROM tb_karyawan_backup_tarif_lembur;

-- ==============================================
-- CATATAN PENTING
-- ==============================================
-- 1. Data backup tersimpan di tabel: tb_karyawan_backup_tarif_lembur
-- 2. Jika ingin restore data, dapat menggunakan JOIN dengan tabel backup
-- 3. Untuk menghapus tabel backup setelah yakin:
--    DROP TABLE IF EXISTS tb_karyawan_backup_tarif_lembur;
-- 
-- 4. ROLLBACK (jika diperlukan):
--    Jika ingin restore kolom yang sudah dihapus:
--    
--    ALTER TABLE tb_karyawan 
--    ADD COLUMN tarif_lembur DECIMAL(15,2) DEFAULT 0 AFTER gaji_pokok;
--    
--    ALTER TABLE tb_karyawan 
--    ADD COLUMN potongan_bpjs DECIMAL(15,2) DEFAULT 0 AFTER tarif_lembur;
--    
--    UPDATE tb_karyawan k
--    JOIN tb_karyawan_backup_tarif_lembur b ON k.id = b.id
--    SET k.tarif_lembur = b.tarif_lembur,
--        k.potongan_bpjs = b.potongan_bpjs;
-- ==============================================

-- Selesai!
SELECT 
    '========================================' as '',
    'MIGRATION SELESAI!' as status,
    '========================================' as ' ';
