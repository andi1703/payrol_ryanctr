<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_WaApiSetting extends CI_Model
{
  private $table = 'tb_wa_api_setting';

  private function ensure_table()
  {
    $sql = "CREATE TABLE IF NOT EXISTS `{$this->table}` (
      `id` TINYINT(1) NOT NULL,
      `mode` VARCHAR(30) NOT NULL DEFAULT 'wa_service',
      `api_url` VARCHAR(255) NOT NULL DEFAULT 'https://api.fonnte.com/send',
      `api_token` TEXT NULL,
      `updated_at` DATETIME NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    $this->db->query($sql);
  }

  public function get_setting()
  {
    $this->ensure_table();

    $row = $this->db->get_where($this->table, ['id' => 1])->row_array();
    if (!$row) {
      $row = [
        'id' => 1,
        'mode' => 'wa_service',
        'api_url' => 'https://api.fonnte.com/send',
        'api_token' => '',
        'updated_at' => null,
      ];
      $this->db->insert($this->table, [
        'id' => 1,
        'mode' => $row['mode'],
        'api_url' => $row['api_url'],
        'api_token' => '',
        'updated_at' => date('Y-m-d H:i:s'),
      ]);
    }

    return $row;
  }

  public function save_setting($mode, $api_url, $api_token)
  {
    $this->ensure_table();

    $data = [
      'mode' => $mode,
      'api_url' => $api_url,
      'api_token' => $api_token,
      'updated_at' => date('Y-m-d H:i:s'),
    ];

    $exists = $this->db->get_where($this->table, ['id' => 1])->row_array();
    if ($exists) {
      $this->db->where('id', 1)->update($this->table, $data);
    } else {
      $data['id'] = 1;
      $this->db->insert($this->table, $data);
    }

    return $this->db->affected_rows() >= 0;
  }
}
