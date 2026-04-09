<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_JamKerja extends CI_Model
{
  private $table_master = 'tb_jam_kerja_master';
  private $table_detail = 'tb_jam_kerja';

  public function get_master_all()
  {
    $this->db->select('m.*, COUNT(d.jam_kerja_id) AS total_hari');
    $this->db->from($this->table_master . ' m');
    $this->db->join($this->table_detail . ' d', 'd.jam_kerja_master_id = m.jam_kerja_master_id', 'left');
    $this->db->group_by('m.jam_kerja_master_id');
    $this->db->order_by('m.jam_kerja_master_id', 'DESC');
    return $this->db->get()->result_array();
  }

  public function get_master_by_id($id)
  {
    return $this->db->get_where($this->table_master, ['jam_kerja_master_id' => $id])->row_array();
  }

  public function insert_master($data)
  {
    $this->db->insert($this->table_master, $data);
    return $this->db->insert_id();
  }

  public function update_master($id, $data)
  {
    $this->db->where('jam_kerja_master_id', $id);
    return $this->db->update($this->table_master, $data);
  }

  public function delete_master($id)
  {
    $this->db->where('jam_kerja_master_id', $id);
    return $this->db->delete($this->table_master);
  }

  public function get_detail_by_master($master_id)
  {
    $order = "FIELD(hari,'Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')";
    $this->db->where('jam_kerja_master_id', $master_id);
    $this->db->order_by($order, '', false);
    return $this->db->get($this->table_detail)->result_array();
  }

  public function replace_details($master_id, $details)
  {
    $this->db->where('jam_kerja_master_id', $master_id);
    $this->db->delete($this->table_detail);

    foreach ($details as &$row) {
      $row['jam_kerja_master_id'] = $master_id;
    }

    return $this->db->insert_batch($this->table_detail, $details);
  }

  /**
   * Get jam kerja karyawan berdasarkan hari
   * Digunakan untuk deteksi keterlambatan
   */
  public function get_jam_kerja_by_karyawan_hari($karyawan_id, $hari)
  {
    $this->db->select('jk.jam_masuk, jk.jam_telat, jk.jam_pulang');
    $this->db->from('tb_karyawan k');
    $this->db->join('tb_jam_kerja jk', 'jk.jam_kerja_master_id = k.jam_kerja_master_id', 'inner');
    $this->db->where('k.id', $karyawan_id);
    $this->db->where('jk.hari', $hari);
    $this->db->where('jk.active', 'Y');

    return $this->db->get()->row_array();
  }

  /**
   * Count berapa karyawan yang pakai template ini
   */
  public function count_karyawan_using_template($jam_kerja_master_id)
  {
    return $this->db->where('jam_kerja_master_id', $jam_kerja_master_id)
      ->where('status', 'Aktif')
      ->count_all_results('tb_karyawan');
  }

  /**
   * Get template dengan detail hari (for dropdown preview)
   */
  public function get_all_templates()
  {
    return $this->db->select('jam_kerja_master_id, nama')
      ->from($this->table_master)
      ->order_by('nama', 'ASC')
      ->get()
      ->result_array();
  }

  /**
   * Get template details by ID (untuk modal preview)
   */
  public function get_template_details($jam_kerja_master_id)
  {
    $order = "FIELD(hari,'Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')";
    $this->db->where('jam_kerja_master_id', $jam_kerja_master_id);
    $this->db->where('active', 'Y');
    $this->db->order_by($order, '', false);
    return $this->db->get($this->table_detail)->result_array();
  }

  /**
   * Get template by ID (untuk edit)
   */
  public function get_template_by_id($jam_kerja_master_id)
  {
    $master = $this->get_master_by_id($jam_kerja_master_id);
    if (!$master) {
      return null;
    }

    $master['details'] = $this->get_detail_by_master($jam_kerja_master_id);
    return $master;
  }

  /**
   * Insert template baru dengan detail harinya
   */
  public function insert_template($nama, $hari, $jam_masuk, $jam_telat, $jam_pulang, $active)
  {
    // Insert master
    $this->db->insert($this->table_master, ['nama' => $nama]);
    $jam_kerja_master_id = $this->db->insert_id();

    // Insert details
    $details = [];
    foreach ($hari as $index => $h) {
      $details[] = [
        'jam_kerja_master_id' => $jam_kerja_master_id,
        'hari' => $h,
        'jam_masuk' => $jam_masuk[$index],
        'jam_telat' => $jam_telat[$index],
        'jam_pulang' => $jam_pulang[$index],
        'active' => isset($active[$index]) ? $active[$index] : 'N'
      ];
    }

    if (!empty($details)) {
      $this->db->insert_batch($this->table_detail, $details);
    }

    return $jam_kerja_master_id;
  }

  /**
   * Update template existing
   */
  public function update_template($jam_kerja_master_id, $nama, $hari, $jam_masuk, $jam_telat, $jam_pulang, $active)
  {
    // Update master
    $this->db->where('jam_kerja_master_id', $jam_kerja_master_id);
    $this->db->update($this->table_master, ['nama' => $nama]);

    // Delete old details
    $this->db->where('jam_kerja_master_id', $jam_kerja_master_id);
    $this->db->delete($this->table_detail);

    // Insert new details
    $details = [];
    foreach ($hari as $index => $h) {
      $details[] = [
        'jam_kerja_master_id' => $jam_kerja_master_id,
        'hari' => $h,
        'jam_masuk' => $jam_masuk[$index],
        'jam_telat' => $jam_telat[$index],
        'jam_pulang' => $jam_pulang[$index],
        'active' => isset($active[$index]) ? $active[$index] : 'N'
      ];
    }

    if (!empty($details)) {
      $this->db->insert_batch($this->table_detail, $details);
    }

    return true;
  }
}
