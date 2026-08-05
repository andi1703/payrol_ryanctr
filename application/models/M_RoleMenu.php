<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_RoleMenu extends CI_Model
{
  private $table = 'tb_role_menu';

  // Semua definisi menu yang tersedia di sistem
  public function get_menu_definitions()
  {
    return [
      'ABSENSI' => [
        'scan_absen'    => 'Scan Absensi',
        'laporan_absen' => 'Laporan Absensi',
        'cuti_karyawan' => 'Kelola Cuti Karyawan',
      ],
      'MASTER DATA ABSENSI' => [
        'master_data'      => 'Master Data (menu induk)',
        'karyawan'         => 'Karyawan',
        'jabatan'          => 'Jabatan',
        'jam_kerja'        => 'Template & Setting Jam Kerja',
        'hari_libur'       => 'Hari Libur Nasional',
        'cuti_bersama'     => 'Cuti Bersama',
        'hak_cuti_jabatan' => 'Hak Cuti Jabatan',
      ],
      'PENGGAJIAN' => [
        'potongan_poin'      => 'Potongan Poin',
        'kasbon'             => 'Kasbon Karyawan',
        'laporan_gaji'       => 'Laporan Penggajian Harian',
        'penggajian_bulanan' => 'Penggajian Bulanan',
      ],
      'PENGATURAN SISTEM' => [
        'kelola_admin' => 'Kelola Admin & Hak Akses',
        'kelola_menu'  => 'Kelola Menu Role',
        'setting_wa_api' => 'Setting Token WA API',
      ],
    ];
  }

  // Ambil array menu_key yang diizinkan untuk satu role
  public function get_menu_keys_by_role($id_role)
  {
    $result = $this->db
      ->select('menu_key')
      ->where('id_role', $id_role)
      ->get($this->table)
      ->result_array();
    return array_column($result, 'menu_key');
  }

  // Ambil semua data per role (untuk halaman kelola)
  public function get_all_by_role($id_role)
  {
    return $this->db
      ->where('id_role', $id_role)
      ->get($this->table)
      ->result_array();
  }

  // Toggle: aktifkan atau nonaktifkan sebuah menu untuk role
  public function toggle($id_role, $menu_key)
  {
    $exists = $this->db->get_where($this->table, [
      'id_role'  => $id_role,
      'menu_key' => $menu_key,
    ])->row_array();

    if ($exists) {
      $this->db->where(['id_role' => $id_role, 'menu_key' => $menu_key]);
      $this->db->delete($this->table);
      return 'disabled';
    } else {
      $this->db->insert($this->table, ['id_role' => $id_role, 'menu_key' => $menu_key]);
      return 'enabled';
    }
  }

  // Set semua menu sekaligus (batch save per role)
  public function set_menus($id_role, array $menu_keys)
  {
    $this->db->where('id_role', $id_role)->delete($this->table);
    if (!empty($menu_keys)) {
      $rows = array_map(fn ($k) => ['id_role' => $id_role, 'menu_key' => $k], $menu_keys);
      $this->db->insert_batch($this->table, $rows);
    }
    return TRUE;
  }
}
