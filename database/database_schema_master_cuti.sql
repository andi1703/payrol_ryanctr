-- Database Schema untuk Master Data Hari Libur Nasional, Cuti Bersama, dan Hak Cuti Jabatan
-- Created: 2026-02-24
-- Purpose: Mengelola hari libur nasional, cuti bersama, dan hak cuti berdasarkan jabatan

-- ============================================
-- 1. Tabel Hari Libur Nasional
-- ============================================
CREATE TABLE IF NOT EXISTS `tb_hari_libur` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal_libur` date NOT NULL COMMENT 'Tanggal hari libur nasional',
  `nama_libur` varchar(255) NOT NULL COMMENT 'Nama hari libur (contoh: Hari Kemerdekaan RI)',
  `keterangan` text DEFAULT NULL COMMENT 'Keterangan tambahan tentang hari libur',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_tanggal_libur` (`tanggal_libur`),
  KEY `idx_tanggal_libur` (`tanggal_libur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Tabel untuk menyimpan data hari libur nasional';

-- ============================================
-- 2. Tabel Cuti Bersama
-- ============================================
CREATE TABLE IF NOT EXISTS `tb_cuti_bersama` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal_mulai` date NOT NULL COMMENT 'Tanggal mulai cuti bersama',
  `tanggal_selesai` date NOT NULL COMMENT 'Tanggal selesai cuti bersama',
  `nama_cuti` varchar(255) NOT NULL COMMENT 'Nama cuti bersama (contoh: Cuti Bersama Lebaran)',
  `keterangan` text DEFAULT NULL COMMENT 'Keterangan tambahan tentang cuti bersama',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tanggal_mulai` (`tanggal_mulai`),
  KEY `idx_tanggal_selesai` (`tanggal_selesai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Tabel untuk menyimpan data cuti bersama';

-- ============================================
-- 3. Tabel Hak Cuti Berdasarkan Jabatan
-- ============================================
CREATE TABLE IF NOT EXISTS `tb_hak_cuti_jabatan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `jabatan_id` int(11) NOT NULL COMMENT 'ID jabatan (foreign key ke tb_jabatan)',
  `jumlah_cuti_tahunan` int(11) NOT NULL DEFAULT 12 COMMENT 'Jumlah hari cuti tahunan yang berhak diterima',
  `keterangan` text DEFAULT NULL COMMENT 'Keterangan tambahan tentang hak cuti',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_jabatan_id` (`jabatan_id`),
  KEY `idx_jabatan_id` (`jabatan_id`),
  CONSTRAINT `fk_hak_cuti_jabatan` FOREIGN KEY (`jabatan_id`) REFERENCES `tb_jabatan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Tabel untuk menyimpan hak cuti karyawan berdasarkan jabatan';

-- ============================================
-- 4. Insert Data Sample (Optional)
-- ============================================

-- Sample data untuk Hari Libur Nasional 2026
INSERT INTO `tb_hari_libur` (`tanggal_libur`, `nama_libur`, `keterangan`) VALUES
('2026-01-01', 'Tahun Baru Masehi', 'Libur nasional tahun baru'),
('2026-02-17', 'Tahun Baru Imlek 2577', 'Libur nasional Imlek'),
('2026-03-22', 'Hari Suci Nyepi Tahun Baru Saka 1948', 'Libur nasional Nyepi'),
('2026-03-31', 'Hari Raya Idul Fitri 1447 H', 'Libur nasional Idul Fitri'),
('2026-04-01', 'Hari Raya Idul Fitri 1447 H', 'Libur nasional Idul Fitri'),
('2026-04-18', 'Wafat Isa Al Masih', 'Libur nasional Wafat Isa Al Masih'),
('2026-05-01', 'Hari Buruh Internasional', 'Libur nasional Hari Buruh'),
('2026-05-29', 'Kenaikan Isa Al Masih', 'Libur nasional Kenaikan Isa Al Masih'),
('2026-06-01', 'Hari Lahir Pancasila', 'Libur nasional Hari Pancasila'),
('2026-06-07', 'Hari Raya Idul Adha 1447 H', 'Libur nasional Idul Adha'),
('2026-06-28', 'Tahun Baru Islam 1448 H', 'Libur nasional Tahun Baru Islam'),
('2026-08-17', 'Hari Kemerdekaan Republik Indonesia', 'Libur nasional HUT RI ke-81'),
('2026-09-06', 'Maulid Nabi Muhammad SAW', 'Libur nasional Maulid Nabi'),
('2026-12-25', 'Hari Raya Natal', 'Libur nasional Natal')
ON DUPLICATE KEY UPDATE nama_libur=VALUES(nama_libur), keterangan=VALUES(keterangan);

-- Sample data untuk Cuti Bersama 2026
INSERT INTO `tb_cuti_bersama` (`tanggal_mulai`, `tanggal_selesai`, `nama_cuti`, `keterangan`) VALUES
('2026-03-30', '2026-03-30', 'Cuti Bersama Idul Fitri', 'Cuti bersama menjelang Idul Fitri'),
('2026-04-02', '2026-04-03', 'Cuti Bersama Idul Fitri', 'Cuti bersama setelah Idul Fitri'),
('2026-12-24', '2026-12-24', 'Cuti Bersama Natal', 'Cuti bersama menjelang Natal');

-- Sample data untuk Hak Cuti Jabatan (sesuaikan dengan jabatan yang ada)
-- Uncomment dan sesuaikan dengan ID jabatan di database Anda
/*
INSERT INTO `tb_hak_cuti_jabatan` (`jabatan_id`, `jumlah_cuti_tahunan`, `keterangan`) VALUES
(1, 12, 'Hak cuti tahunan standar'),
(2, 15, 'Hak cuti tahunan untuk level supervisor'),
(3, 18, 'Hak cuti tahunan untuk level manager');
*/

-- ============================================
-- 5. Verification Queries
-- ============================================
-- Uncomment untuk verifikasi setelah insert

-- SELECT * FROM tb_hari_libur ORDER BY tanggal_libur;
-- SELECT * FROM tb_cuti_bersama ORDER BY tanggal_mulai;
-- SELECT 
--     hc.id,
--     j.jabatan,
--     hc.jumlah_cuti_tahunan,
--     hc.keterangan
-- FROM tb_hak_cuti_jabatan hc
-- LEFT JOIN tb_jabatan j ON j.id = hc.jabatan_id
-- ORDER BY j.jabatan;
