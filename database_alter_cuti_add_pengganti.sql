-- ============================================================
-- DATABASE ALTER: Tambah Field Karyawan Pengganti untuk Cuti
-- ============================================================
-- Purpose: Menambahkan field untuk mencatat karyawan pengganti saat ada yang cuti
-- Date: 2026-02-28
-- ============================================================

-- Cek dan tambah kolom karyawan_pengganti_id jika belum ada (tb_cuti_karyawan)
SET @dbname = DATABASE();
SET @tablename = 'tb_cuti_karyawan';
SET @columnname = 'karyawan_pengganti_id';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 1", -- Column already exists, do nothing
  CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN ", @columnname, " INT(11) NULL DEFAULT NULL COMMENT 'ID karyawan yang menggantikan saat cuti' AFTER `keterangan`")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah index jika belum ada (tb_cuti_karyawan)
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (index_name = 'idx_pengganti')
  ) > 0,
  "SELECT 1", -- Index already exists, do nothing
  CONCAT("ALTER TABLE ", @tablename, " ADD INDEX `idx_pengganti` (`", @columnname, "`)")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- ============================================================
-- Untuk sistem absen_selfie (jika menggunakan tabel cuti)
-- ============================================================

-- Cek dan tambah kolom karyawan_pengganti_id jika belum ada (cuti)
SET @tablename = 'cuti';
SET @columnname = 'karyawan_pengganti_id';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 1", -- Column already exists, do nothing
  CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN ", @columnname, " INT(11) NULL DEFAULT NULL COMMENT 'ID user yang menggantikan saat cuti' AFTER `keterangan`")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah index jika belum ada (cuti)
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (index_name = 'idx_pengganti')
  ) > 0,
  "SELECT 1", -- Index already exists, do nothing
  CONCAT("ALTER TABLE ", @tablename, " ADD INDEX `idx_pengganti` (`", @columnname, "`)")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- ============================================================
-- VERIFICATION QUERY
-- ============================================================
-- Jalankan query ini untuk verifikasi perubahan berhasil:
-- SHOW COLUMNS FROM tb_cuti_karyawan WHERE Field = 'karyawan_pengganti_id';
-- SHOW COLUMNS FROM cuti WHERE Field = 'karyawan_pengganti_id';

-- ============================================================
-- ROLLBACK (Jika perlu dibatalkan)
-- ============================================================
-- ALTER TABLE `tb_cuti_karyawan` DROP COLUMN `karyawan_pengganti_id`;
-- ALTER TABLE `cuti` DROP COLUMN `karyawan_pengganti_id`;
