-- ============================================================
-- Migrasi: Modul Pelanggaran
-- Jalankan sekali di phpMyAdmin / MySQL CLI
-- ============================================================

-- 1. Tabel Kategori Pelanggaran
CREATE TABLE IF NOT EXISTS `tb_kategori_pelanggaran` (
    `id`            INT NOT NULL AUTO_INCREMENT,
    `nama_kategori` VARCHAR(100) NOT NULL,
    `nominal`       DECIMAL(15,2) NOT NULL DEFAULT 0,
    `nilai_poin`    INT           NOT NULL DEFAULT 0,
    `is_custom`     TINYINT(1)   NOT NULL DEFAULT 0,
    `warna`         VARCHAR(10)  NOT NULL DEFAULT '#ffffff',
    `aktif`         CHAR(1)      NOT NULL DEFAULT 'Y',
    `urutan`        TINYINT      NOT NULL DEFAULT 0,
    `created_at`    DATETIME     DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Jika tabel sudah ada, tambah kolom nilai_poin (jalankan sekali):
-- ALTER TABLE `tb_kategori_pelanggaran` ADD COLUMN `nilai_poin` INT NOT NULL DEFAULT 0 AFTER `nominal`;

-- 2. Data Awal Kategori
INSERT INTO `tb_kategori_pelanggaran`
    (`nama_kategori`, `nominal`, `nilai_poin`, `is_custom`, `warna`, `aktif`, `urutan`)
VALUES
    ('Telat',                10000,  10, 0, '#fef9c3', 'Y', 1),
    ('Telat > 30 Menit',    50000,  25, 0, '#fbbf24', 'Y', 2),
    ('Tidak Sholat Jumat',  50000,  25, 0, '#fde68a', 'Y', 3),
    ('Tidak Sholat',        10000,  10, 0, '#fde68a', 'Y', 4),
    ('Temuan Fatal',       100000, 100, 0, '#fecaca', 'Y', 5),
    ('Temuan Biasa',        50000,  50, 0, '#fed7aa', 'Y', 6),
    ('Custom',                  0,   0, 1, '#e0e7ff', 'Y', 7);

-- 3. Tabel Data Pelanggaran
CREATE TABLE IF NOT EXISTS `tb_pelanggaran_karyawan` (
    `id`          INT NOT NULL AUTO_INCREMENT,
    `karyawan_id` INT NOT NULL,
    `tanggal`     DATE NOT NULL,
    `kategori_id` INT NOT NULL,
    `nominal`     DECIMAL(15,2) NOT NULL DEFAULT 0,
    `keterangan`  VARCHAR(255)  NULL DEFAULT NULL,
    `created_by`  INT           NULL DEFAULT NULL,
    `created_at`  DATETIME      DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_karyawan` (`karyawan_id`),
    INDEX `idx_tanggal`  (`tanggal`),
    INDEX `idx_kategori` (`kategori_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
