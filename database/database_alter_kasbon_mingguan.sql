-- Tambah kolom jenis_cicilan untuk mendukung kasbon mingguan (karyawan harian)
ALTER TABLE tb_kasbon
  ADD COLUMN jenis_cicilan ENUM('bulanan','mingguan') NOT NULL DEFAULT 'bulanan' AFTER tenor;

-- Tambah kolom mode_cicilan (auto = rata, manual = nominal berbeda per cicilan)
-- dan cicilan_detail untuk menyimpan JSON array nominal tiap cicilan
ALTER TABLE tb_kasbon
  ADD COLUMN mode_cicilan ENUM('auto','manual') NOT NULL DEFAULT 'auto' AFTER jenis_cicilan,
  ADD COLUMN cicilan_detail TEXT NULL COMMENT 'JSON array nominal per cicilan (mode manual)' AFTER cicilan;
