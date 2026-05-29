-- ===================================================================
-- DATABASE SCHEMA: JAM KERJA PER JABATAN
-- Tanggal: 13 Februari 2026
-- Purpose: Assign multiple jam kerja ke jabatan (bukan per karyawan)
-- ===================================================================

-- 1️⃣ BUAT TABEL PIVOT: jabatan_jam_kerja
-- Relasi many-to-many antara jabatan dan jam_kerja_master
CREATE TABLE IF NOT EXISTS tb_jabatan_jam_kerja (
  jabatan_jam_kerja_id INT(11) AUTO_INCREMENT PRIMARY KEY,
  jabatan VARCHAR(100) NOT NULL COMMENT 'Nama jabatan (misal: Staff Admin, Security, Driver)',
  jam_kerja_master_id INT(11) NOT NULL COMMENT 'FK ke tb_jam_kerja_master',
  active ENUM('Y','N') DEFAULT 'Y' COMMENT 'Toggle aktif/nonaktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  -- Index untuk performa
  INDEX idx_jabatan (jabatan),
  INDEX idx_jam_kerja_master_id (jam_kerja_master_id),
  INDEX idx_active (active),
  
  -- Foreign key constraint
  CONSTRAINT fk_jabatan_jam_kerja_master
    FOREIGN KEY (jam_kerja_master_id) 
    REFERENCES tb_jam_kerja_master(jam_kerja_master_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  
  -- Unique constraint: 1 jabatan tidak boleh punya jam kerja sama 2x
  UNIQUE KEY unique_jabatan_jam_kerja (jabatan, jam_kerja_master_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Relasi many-to-many: jabatan dapat memiliki multiple jam kerja';

-- ===================================================================

-- 2️⃣ SAMPLE DATA: Contoh Scenario
-- Staff Admin punya 2 jam kerja: "member service" (aktif) dan "Security baru" (nonaktif)

-- Cek dulu jabatan apa saja yang ada
SELECT DISTINCT jabatan 
FROM tb_karyawan 
WHERE jabatan IS NOT NULL AND jabatan != '' 
ORDER BY jabatan;

-- Insert sample (sesuaikan dengan jabatan yang ada di database)
-- Uncomment dan jalankan setelah cek jabatan di atas

-- INSERT INTO tb_jabatan_jam_kerja (jabatan, jam_kerja_master_id, active) VALUES
-- ('Staff Admin', 2, 'Y'),      -- member service aktif
-- ('Staff Admin', 1, 'N'),      -- Security baru nonaktif
-- ('Security', 1, 'Y'),         -- Security baru aktif
-- ('Driver', 1, 'Y');           -- Security baru aktif

-- ===================================================================

-- 3️⃣ VERIFICATION QUERIES

-- Lihat semua jam kerja per jabatan
SELECT 
    jjk.jabatan AS 'Jabatan',
    jkm.nama AS 'Template Jam Kerja',
    jjk.active AS 'Status',
    CASE 
        WHEN jjk.active = 'Y' THEN '✅ Aktif'
        ELSE '❌ Nonaktif'
    END AS 'Keterangan'
FROM tb_jabatan_jam_kerja jjk
INNER JOIN tb_jam_kerja_master jkm ON jkm.jam_kerja_master_id = jjk.jam_kerja_master_id
ORDER BY jjk.jabatan, jjk.active DESC, jkm.nama;

-- Lihat jam kerja aktif per jabatan
SELECT 
    jjk.jabatan,
    GROUP_CONCAT(jkm.nama ORDER BY jkm.nama SEPARATOR ', ') AS 'Jam Kerja Aktif'
FROM tb_jabatan_jam_kerja jjk
INNER JOIN tb_jam_kerja_master jkm ON jkm.jam_kerja_master_id = jjk.jam_kerja_master_id
WHERE jjk.active = 'Y'
GROUP BY jjk.jabatan
ORDER BY jjk.jabatan;

-- Lihat karyawan dengan jam kerja berdasarkan jabatan
SELECT 
    k.nip,
    k.nama AS 'Karyawan',
    k.jabatan,
    GROUP_CONCAT(jkm.nama ORDER BY jkm.nama SEPARATOR ', ') AS 'Jam Kerja Tersedia'
FROM tb_karyawan k
LEFT JOIN tb_jabatan_jam_kerja jjk ON jjk.jabatan = k.jabatan AND jjk.active = 'Y'
LEFT JOIN tb_jam_kerja_master jkm ON jkm.jam_kerja_master_id = jjk.jam_kerja_master_id
WHERE k.status = 'Aktif'
GROUP BY k.id, k.nip, k.nama, k.jabatan
ORDER BY k.jabatan, k.nama
LIMIT 20;

-- ===================================================================

-- 4️⃣ DROP TABLE (Jika perlu reset)
-- DROP TABLE IF EXISTS tb_jabatan_jam_kerja;

-- ===================================================================
-- LOGIC FLOW BARU:
-- 
-- Saat karyawan scan absen:
-- 1. Cek jadwal spesifik tanggal (tb_jadwal_karyawan) → Prioritas 1
-- 2. Cek jam kerja berdasarkan JABATAN (tb_jabatan_jam_kerja) → Prioritas 2
-- 3. Cek jam kerja karyawan individual (tb_karyawan.jam_kerja_master_id) → Prioritas 3
-- 
-- Keuntungan sistem ini:
-- ✅ Assign 1x untuk 1 jabatan, semua karyawan jabatan itu langsung dapat
-- ✅ Toggle aktif/nonaktif tanpa hapus data
-- ✅ 1 jabatan bisa punya multiple jam kerja (shift pagi/siang/malam)
-- ✅ Lebih mudah maintenance
-- ===================================================================
