<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_CutiBersama extends CI_Model
{
  private $table = 'tb_cuti_bersama';

  public function get_all()
  {
    $this->db->order_by('tanggal_mulai', 'DESC');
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

  public function check_overlap($tanggal_mulai, $tanggal_selesai, $exclude_id = null)
  {
    $this->db->where('((tanggal_mulai BETWEEN "' . $tanggal_mulai . '" AND "' . $tanggal_selesai . '") OR (tanggal_selesai BETWEEN "' . $tanggal_mulai . '" AND "' . $tanggal_selesai . '"))');
    if ($exclude_id) {
      $this->db->where('id !=', $exclude_id);
    }
    return $this->db->get($this->table)->num_rows() > 0;
  }

  public function get_by_year($year)
  {
    $this->db->where('YEAR(tanggal_mulai)', $year);
    $this->db->or_where('YEAR(tanggal_selesai)', $year);
    $this->db->order_by('tanggal_mulai', 'ASC');
    return $this->db->get($this->table)->result_array();
  }

  public function is_date_in_cuti_bersama($date)
  {
    $this->db->where('tanggal_mulai <=', $date);
    $this->db->where('tanggal_selesai >=', $date);
    return $this->db->get($this->table)->row_array();
  }
}
