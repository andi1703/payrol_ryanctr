<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Jabatan extends CI_Model
{
  private $table = 'tb_jabatan';

  public function get_all()
  {
    $this->db->select('id as jabatan_id, id, jabatan as nama_jabatan, jabatan');
    $this->db->order_by('jabatan', 'ASC');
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

  public function check_jabatan_exists($jabatan, $exclude_id = null)
  {
    $this->db->where('jabatan', $jabatan);
    if ($exclude_id) {
      $this->db->where('id !=', $exclude_id);
    }
    return $this->db->get($this->table)->num_rows() > 0;
  }
}
