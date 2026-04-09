-- ============================================================================
-- DATABASE MIGRATION: TAMBAH KOLOM AVATAR UNTUK FOTO KARYAWAN
-- ============================================================================
-- File: database_add_avatar_field.sql
-- Tanggal: 2026-02-23
-- Deskripsi: Menambahkan kolom avatar ke tb_karyawan untuk menyimpan 
--            nama file foto/gambar karyawan
-- ============================================================================

USE payrol_ryancatering;

-- ==============================================
-- CEK APAKAH KOLOM AVATAR SUDAH ADA
-- ==============================================
SELECT 
    CASE 
        WHEN COUNT(*) > 0 THEN '⚠ Kolom avatar SUDAH ADA di tb_karyawan'
        ELSE '✓ Kolom avatar BELUM ADA, akan ditambahkan'
    END as status_cek
FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = 'payrol_ryancatering'
  AND TABLE_NAME = 'tb_karyawan'
  AND COLUMN_NAME = 'avatar';

-- ==============================================
-- TAMBAH KOLOM AVATAR
-- ==============================================
-- Kolom ini akan menyimpan nama file foto karyawan
-- Format: VARCHAR(255) - cukup untuk nama file
-- Default: NULL - karyawan bisa tidak punya foto
-- Posisi: Setelah kolom email (atau di akhir jika email tidak ada)

ALTER TABLE tb_karyawan 
ADD COLUMN IF NOT EXISTS avatar VARCHAR(255) DEFAULT NULL 
COMMENT 'Nama file foto/avatar karyawan (misal: foto_john.jpg)';

-- Jika MySQL versi lama tidak support IF NOT EXISTS, gunakan query ini:
-- ALTER TABLE tb_karyawan ADD COLUMN avatar VARCHAR(255) DEFAULT NULL;

-- ==============================================
-- VERIFIKASI PERUBAHAN
-- ==============================================
SELECT 
    'Struktur kolom avatar:' as info;

SELECT 
    COLUMN_NAME as nama_kolom,
    COLUMN_TYPE as tipe_data,
    IS_NULLABLE as boleh_null,
    COLUMN_DEFAULT as nilai_default,
    COLUMN_COMMENT as komentar
FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = 'payrol_ryancatering'
  AND TABLE_NAME = 'tb_karyawan'
  AND COLUMN_NAME = 'avatar';

-- ==============================================
-- CEK STRUKTUR LENGKAP TABEL KARYAWAN
-- ==============================================
SELECT 
    '=== Struktur lengkap tb_karyawan ===' as info;

DESCRIBE tb_karyawan;

-- ==============================================
-- CONTOH UPDATE DATA (OPSIONAL)
-- ==============================================
-- Jika sudah ada file foto di folder uploads/avatar/, 
-- update data karyawan dengan nama file fotonya:

-- UPDATE tb_karyawan 
-- SET avatar = 'foto_karyawan_1.jpg' 
-- WHERE id = 1;

-- UPDATE tb_karyawan 
-- SET avatar = 'foto_karyawan_2.jpg' 
-- WHERE id = 2;

-- ==============================================
-- CATATAN PENTING
-- ==============================================
-- 1. Kolom avatar menyimpan NAMA FILE saja, bukan path lengkap
--    Contoh yang benar: 'john_doe.jpg'
--    Contoh yang salah: '/uploads/avatar/john_doe.jpg'
--
-- 2. File foto fisik harus disimpan di folder:
--    c:\laragon\www\payrol_ryanctr\uploads\avatar\
--
-- 3. Buat folder uploads/avatar/ jika belum ada:
--    - Buka File Explorer
--    - Buka folder: c:\laragon\www\payrol_ryanctr\uploads\
--    - Buat folder baru: avatar
--    - Set permission: read & write
--
-- 4. Format file yang didukung:
--    - JPG/JPEG (.jpg, .jpeg)
--    - PNG (.png)
--    - GIF (.gif)
--
-- 5. Rekomendasi ukuran foto:
--    - Minimal: 100x100 pixel
--    - Maksimal: 800x800 pixel
--    - Ukuran file: maksimal 2MB
--
-- 6. Form upload foto akan ditambahkan di:
--    application/views/back/karyawan/V_Karyawan_form.php
--
-- 7. Controller upload akan ditambahkan di:
--    application/controllers/Back_Karyawan.php
-- ==============================================

-- Selesai!
SELECT 
    '========================================' as '',
    'MIGRATION SELESAI!' as status,
    'Kolom avatar berhasil ditambahkan' as detail,
    '========================================' as ' ';
