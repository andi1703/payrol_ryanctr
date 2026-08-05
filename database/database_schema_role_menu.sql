-- ============================================================
-- Schema: tb_role_menu (Izin Menu per Role)
-- Jalankan di database: payrol_ryancatering
-- ============================================================

CREATE TABLE IF NOT EXISTS `tb_role_menu` (
  `id`        INT(11) NOT NULL AUTO_INCREMENT,
  `id_role`   INT(11) NOT NULL,
  `menu_key`  VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_role_menu` (`id_role`, `menu_key`),
  CONSTRAINT `fk_rm_role` FOREIGN KEY (`id_role`) REFERENCES `tb_role` (`id_role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Super Admin: akses semua menu ──────────────────────────
INSERT IGNORE INTO `tb_role_menu` (`id_role`, `menu_key`) VALUES
(1,'dashboard'),(1,'scan_absen'),(1,'laporan_absen'),(1,'cuti_karyawan'),
(1,'master_data'),(1,'karyawan'),(1,'jabatan'),(1,'jam_kerja'),
(1,'hari_libur'),(1,'cuti_bersama'),(1,'hak_cuti_jabatan'),
(1,'potongan_poin'),(1,'kasbon'),(1,'laporan_gaji'),(1,'penggajian_bulanan'),
(1,'kelola_admin'),(1,'kelola_menu'),(1,'setting_wa_api');

-- ── Admin Payroll: fokus penggajian ───────────────────────
INSERT IGNORE INTO `tb_role_menu` (`id_role`, `menu_key`) VALUES
(2,'dashboard'),(2,'karyawan'),(2,'jabatan'),
(2,'potongan_poin'),(2,'kasbon'),(2,'laporan_gaji'),(2,'penggajian_bulanan'),(2,'setting_wa_api');

-- ── Admin Presensi: fokus absensi ─────────────────────────
INSERT IGNORE INTO `tb_role_menu` (`id_role`, `menu_key`) VALUES
(3,'dashboard'),(3,'scan_absen'),(3,'laporan_absen'),(3,'cuti_karyawan'),
(3,'master_data'),(3,'karyawan'),(3,'jabatan'),(3,'jam_kerja'),
(3,'hari_libur'),(3,'cuti_bersama'),(3,'hak_cuti_jabatan');
