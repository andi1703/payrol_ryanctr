-- ============================================================
-- DATABASE SCHEMA: Tracking Cuti Karyawan (Employee Leave Usage)
-- ============================================================
-- Purpose: Track employee leave usage and automatically deduct with cuti bersama
-- Date: 2026-02-24
-- ============================================================

-- Table untuk menyimpan penggunaan cuti karyawan
CREATE TABLE IF NOT EXISTS `tb_cuti_karyawan` (
  `cuti_id` INT(11) NOT NULL AUTO_INCREMENT,
  `karyawan_id` INT(11) NOT NULL COMMENT 'Reference ke tb_karyawan',
  `tanggal_mulai` DATE NOT NULL COMMENT 'Tanggal mulai cuti',
  `tanggal_selesai` DATE NOT NULL COMMENT 'Tanggal selesai cuti',
  `jumlah_hari` INT(11) NOT NULL COMMENT 'Jumlah hari cuti yang digunakan',
  `jenis_cuti` ENUM('tahunan', 'sakit', 'izin', 'lainnya') NOT NULL DEFAULT 'tahunan' COMMENT 'Jenis cuti',
  `keterangan` TEXT NULL DEFAULT NULL COMMENT 'Alasan/keterangan cuti',
  `status_approval` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending' COMMENT 'Status persetujuan',
  `approved_by` INT(11) NULL DEFAULT NULL COMMENT 'ID user yang approve',
  `approved_at` DATETIME NULL DEFAULT NULL COMMENT 'Waktu approval',
  `rejection_reason` TEXT NULL DEFAULT NULL COMMENT 'Alasan penolakan jika rejected',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`cuti_id`),
  INDEX `idx_karyawan` (`karyawan_id`),
  INDEX `idx_tanggal` (`tanggal_mulai`, `tanggal_selesai`),
  INDEX `idx_status` (`status_approval`),
  CONSTRAINT `fk_cuti_karyawan` FOREIGN KEY (`karyawan_id`) REFERENCES `tb_karyawan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Tabel untuk tracking penggunaan cuti karyawan';

-- ============================================================
-- VIEW: Sisa Hak Cuti Karyawan per Tahun
-- ============================================================
-- View ini menghitung sisa hak cuti karyawan dengan formula:
-- sisa_cuti = hak_cuti_tahunan - cuti_terpakai - hari_cuti_bersama
-- ============================================================

CREATE OR REPLACE VIEW `v_sisa_hak_cuti` AS
SELECT 
    k.id AS karyawan_id,
    k.nama AS nama_karyawan,
    k.jabatan,
    j.id AS jabatan_id,
    j.jabatan AS nama_jabatan,
    YEAR(CURDATE()) AS tahun,
    
    -- Hak cuti tahunan berdasarkan jabatan (default 12 jika tidak ada setting)
    COALESCE(hcj.jumlah_cuti_tahunan, 12) AS hak_cuti_tahunan,
    
    -- Total hari cuti bersama untuk tahun ini
    COALESCE((
        SELECT SUM(DATEDIFF(tanggal_selesai, tanggal_mulai) + 1)
        FROM tb_cuti_bersama
        WHERE YEAR(tanggal_mulai) = YEAR(CURDATE()) 
           OR YEAR(tanggal_selesai) = YEAR(CURDATE())
    ), 0) AS total_cuti_bersama,
    
    -- Total cuti yang sudah digunakan karyawan (approved only, tahun ini)
    COALESCE((
        SELECT SUM(jumlah_hari)
        FROM tb_cuti_karyawan
        WHERE karyawan_id = k.id
          AND status_approval = 'approved'
          AND jenis_cuti = 'tahunan'
          AND YEAR(tanggal_mulai) = YEAR(CURDATE())
    ), 0) AS cuti_terpakai,
    
    -- Cuti pending (belum approved)
    COALESCE((
        SELECT SUM(jumlah_hari)
        FROM tb_cuti_karyawan
        WHERE karyawan_id = k.id
          AND status_approval = 'pending'
          AND jenis_cuti = 'tahunan'
          AND YEAR(tanggal_mulai) = YEAR(CURDATE())
    ), 0) AS cuti_pending,
    
    -- Hitung sisa hak cuti
    (
        COALESCE(hcj.jumlah_cuti_tahunan, 12) 
        - COALESCE((
            SELECT SUM(DATEDIFF(tanggal_selesai, tanggal_mulai) + 1)
            FROM tb_cuti_bersama
            WHERE YEAR(tanggal_mulai) = YEAR(CURDATE()) 
               OR YEAR(tanggal_selesai) = YEAR(CURDATE())
        ), 0)
        - COALESCE((
            SELECT SUM(jumlah_hari)
            FROM tb_cuti_karyawan
            WHERE karyawan_id = k.id
              AND status_approval = 'approved'
              AND jenis_cuti = 'tahunan'
              AND YEAR(tanggal_mulai) = YEAR(CURDATE())
        ), 0)
    ) AS sisa_cuti

FROM tb_karyawan k
LEFT JOIN tb_jabatan j ON k.jabatan COLLATE utf8mb4_general_ci = j.jabatan COLLATE utf8mb4_general_ci
LEFT JOIN tb_hak_cuti_jabatan hcj ON j.id = hcj.jabatan_id
WHERE k.active = 'Y';

-- ============================================================
-- SAMPLE DATA untuk Testing
-- ============================================================
-- Contoh data cuti karyawan untuk testing
-- Sesuaikan karyawan_id dengan data yang ada di database Anda

-- INSERT INTO `tb_cuti_karyawan` 
-- (`karyawan_id`, `tanggal_mulai`, `tanggal_selesai`, `jumlah_hari`, `jenis_cuti`, `keterangan`, `status_approval`, `approved_by`, `approved_at`) 
-- VALUES
-- -- Karyawan ID 1: sudah pakai 3 hari cuti
-- (1, '2026-01-15', '2026-01-17', 3, 'tahunan', 'Liburan keluarga', 'approved', 1, '2026-01-10 10:00:00'),
-- -- Karyawan ID 1: pending 2 hari
-- (1, '2026-03-10', '2026-03-11', 2, 'tahunan', 'Keperluan pribadi', 'pending', NULL, NULL),
-- -- Karyawan ID 2: sudah pakai 5 hari cuti
-- (2, '2026-02-01', '2026-02-05', 5, 'tahunan', 'Liburan', 'approved', 1, '2026-01-25 14:30:00');

-- ============================================================
-- QUERY TESTING
-- ============================================================

-- 1. Lihat sisa hak cuti semua karyawan aktif
-- SELECT * FROM v_sisa_hak_cuti ORDER BY karyawan_id;

-- 2. Cek sisa cuti untuk karyawan tertentu
-- SELECT * FROM v_sisa_hak_cuti WHERE karyawan_id = 1;

-- 3. Karyawan yang hampir habis hak cutinya (< 3 hari sisa)
-- SELECT * FROM v_sisa_hak_cuti WHERE sisa_cuti < 3 ORDER BY sisa_cuti ASC;

-- 4. Total penggunaan cuti per karyawan tahun ini
-- SELECT 
--     k.nama,
--     COUNT(ck.cuti_id) AS jumlah_pengajuan,
--     SUM(ck.jumlah_hari) AS total_hari_cuti,
--     SUM(CASE WHEN ck.status_approval = 'approved' THEN ck.jumlah_hari ELSE 0 END) AS approved_days,
--     SUM(CASE WHEN ck.status_approval = 'pending' THEN ck.jumlah_hari ELSE 0 END) AS pending_days
-- FROM tb_karyawan k
-- LEFT JOIN tb_cuti_karyawan ck ON k.id = ck.karyawan_id 
--     AND YEAR(ck.tanggal_mulai) = YEAR(CURDATE())
-- WHERE k.status = 'aktif'
-- GROUP BY k.id, k.nama
-- ORDER BY total_hari_cuti DESC;

-- ============================================================
-- DOKUMENTASI
-- ============================================================
/*
FORMULA PERHITUNGAN SISA CUTI:
================================

sisa_cuti = hak_cuti_tahunan - total_cuti_bersama - cuti_terpakai

Contoh:
- Hak cuti tahunan: 14 hari (dari tb_hak_cuti_jabatan)
- Cuti bersama 2026: 5 hari (dari tb_cuti_bersama)
- Cuti terpakai: 3 hari (dari tb_cuti_karyawan dengan status approved)
- Sisa cuti = 14 - 5 - 3 = 6 hari

Catatan Penting:
1. Cuti bersama otomatis mengurangi hak cuti semua karyawan
2. Hanya cuti dengan status 'approved' yang mengurangi sisa
3. Cuti 'pending' tidak mengurangi sisa, tapi ditampilkan untuk informasi
4. Per tahun kalender (YEAR(CURDATE()))
5. Jika jabatan tidak ada setting hak cuti, default 12 hari

Status Approval:
- pending: Menunggu persetujuan atasan
- approved: Disetujui, mengurangi sisa hak cuti
- rejected: Ditolak, tidak mengurangi sisa hak cuti

Jenis Cuti:
- tahunan: Cuti tahunan (dipotong dari hak cuti)
- sakit: Cuti sakit (bisa diatur apakah dipotong atau tidak)
- izin: Izin (biasanya tidak dipotong hak cuti)
- lainnya: Jenis cuti lainnya
*/
