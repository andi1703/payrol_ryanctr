<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_HariLibur extends CI_Model
{
  private $table = 'tb_hari_libur';

  public function get_all()
  {
    $this->db->order_by('tanggal_libur', 'DESC');
    return $this->db->get($this->table)->result_array();
  }

  public function get_by_id($id)
  {
    return $this->db->get_where($this->table, ['id' => $id])->row_array();
  }

  public function insert($data)
  {
    return $this->db->insert($this->table, $data);
  }

  public function update($id, $data)
  {
    $this->db->where('id', $id);
    return $this->db->update($this->table, $data);
  }

  public function delete($id)
  {
    return $this->db->delete($this->table, ['id' => $id]);
  }

  public function check_date_exists($tanggal, $exclude_id = null)
  {
    $this->db->where('tanggal_libur', $tanggal);
    if ($exclude_id) {
      $this->db->where('id !=', $exclude_id);
    }
    return $this->db->get($this->table)->num_rows() > 0;
  }

  public function get_by_year($year)
  {
    $this->db->where('YEAR(tanggal_libur)', $year);
    $this->db->order_by('tanggal_libur', 'ASC');
    return $this->db->get($this->table)->result_array();
  }
}
