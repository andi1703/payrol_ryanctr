-- Tambah izin menu baru: setting_wa_api
-- Jalankan sekali pada database existing.

INSERT IGNORE INTO `tb_role_menu` (`id_role`, `menu_key`) VALUES
(1, 'setting_wa_api'),
(2, 'setting_wa_api');
