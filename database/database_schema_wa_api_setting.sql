-- ============================================================
-- Schema: tb_wa_api_setting (Konfigurasi mode kirim WA otomatis)
-- Jalankan di database: payrol_ryancatering
-- ============================================================

CREATE TABLE IF NOT EXISTS `tb_wa_api_setting` (
  `id` TINYINT(1) NOT NULL,
  `mode` VARCHAR(30) NOT NULL DEFAULT 'wa_service',
  `api_url` VARCHAR(255) NOT NULL DEFAULT 'https://api.fonnte.com/send',
  `api_token` TEXT NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tb_wa_api_setting` (`id`, `mode`, `api_url`, `api_token`, `updated_at`)
VALUES (1, 'wa_service', 'https://api.fonnte.com/send', '', NOW())
ON DUPLICATE KEY UPDATE
`mode` = VALUES(`mode`),
`api_url` = VALUES(`api_url`);
