-- ============================================================
-- Tabel Penggajian Bulanan
-- Jalankan query ini di database payrol_ryancatering
-- ============================================================

CREATE TABLE IF NOT EXISTS `tb_penggajian_bulanan` (
  `id`                  INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `karyawan_id`         INT NOT NULL,
  `periode`             VARCHAR(7) NOT NULL COMMENT 'Format: YYYY-MM',
  -- PENDAPATAN
  `gaji_pokok`          DECIMAL(15,2) NOT NULL DEFAULT 0,
  `lembur`              DECIMAL(15,2) NOT NULL DEFAULT 0,
  `thr`                 DECIMAL(15,2) NOT NULL DEFAULT 0,
  `pendapatan_lain`     DECIMAL(15,2) NOT NULL DEFAULT 0,
  `total_pendapatan`    DECIMAL(15,2) NOT NULL DEFAULT 0,
  -- POTONGAN
  `potongan_bpjs`       DECIMAL(15,2) NOT NULL DEFAULT 0,
  `potongan_poin`       DECIMAL(15,2) NOT NULL DEFAULT 0,
  `potongan_kasbon`     DECIMAL(15,2) NOT NULL DEFAULT 0,
  `potongan_ijin_sakit` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `potongan_lain`       DECIMAL(15,2) NOT NULL DEFAULT 0,
  `total_potongan`      DECIMAL(15,2) NOT NULL DEFAULT 0,
  -- HASIL
  `gaji_bersih`         DECIMAL(15,2) NOT NULL DEFAULT 0,
  `catatan`             TEXT NULL,
  `status`              ENUM('draft','final') NOT NULL DEFAULT 'draft',
  `created_by`          INT NULL,
  `created_at`          DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at`          DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_kar_periode` (`karyawan_id`, `periode`),
  INDEX `idx_periode`   (`periode`),
  INDEX `idx_karyawan`  (`karyawan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
