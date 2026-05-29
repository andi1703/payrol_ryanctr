-- Update ENUM kategori_absen untuk menambahkan ijin, sakit, cuti
-- Sebelumnya: ENUM('normal','backup','lembur')
-- Sesudahnya: ENUM('normal','backup','lembur','ijin','sakit','cuti')

ALTER TABLE `tb_absensi` 
MODIFY COLUMN `kategori_absen` ENUM('normal','backup','lembur','ijin','sakit','cuti') NOT NULL DEFAULT 'normal' COMMENT 'Tipe absensi';
