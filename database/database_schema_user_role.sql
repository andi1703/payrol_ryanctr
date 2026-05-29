-- ============================================================
-- Schema: tb_role & tb_user (Manajemen Admin & Hak Akses)
-- Jalankan di database: payrol_ryancatering
-- ============================================================

CREATE TABLE IF NOT EXISTS `tb_role` (
  `id_role` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_role` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id_role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tb_role` (`id_role`, `nama_role`) VALUES
(1, 'Super Admin'),
(2, 'Admin Payroll'),
(3, 'Admin Presensi')
ON DUPLICATE KEY UPDATE `nama_role` = VALUES(`nama_role`);


CREATE TABLE IF NOT EXISTS `tb_user` (
  `id_user`     INT(11) NOT NULL AUTO_INCREMENT,
  `id_karyawan` INT(11) NOT NULL,
  `username`    VARCHAR(100) NOT NULL,
  `password`    VARCHAR(255) NOT NULL,
  `id_role`     INT(11) NOT NULL DEFAULT 1,
  `is_active`   TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uq_username` (`username`),
  KEY `fk_user_karyawan` (`id_karyawan`),
  KEY `fk_user_role` (`id_role`),
  CONSTRAINT `fk_user_karyawan` FOREIGN KEY (`id_karyawan`) REFERENCES `tb_karyawan` (`id`),
  CONSTRAINT `fk_user_role`     FOREIGN KEY (`id_role`)     REFERENCES `tb_role` (`id_role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
