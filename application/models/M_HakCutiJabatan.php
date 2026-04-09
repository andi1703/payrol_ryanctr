<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_HakCutiJabatan extends CI_Model
{
  private $table = 'tb_hak_cuti_jabatan';

  public function get_all()
  {
    $this->db->order_by('jabatan_id', 'ASC');
    return $this->db->get($this->table)->result_array();
  }

  public function get_all_with_jabatan()
  {
    $this->db->select('tb_hak_cuti_jabatan.*, tb_jabatan.jabatan as nama_jabatan');
    $this->db->from($this->table);
    $this->db->join('tb_jabatan', 'tb_jabatan.id = tb_hak_cuti_jabatan.jabatan_id', 'left');
    $this->db->order_by('tb_jabatan.jabatan', 'ASC');
    return $this->db->get()->result_array();
  }

  public function get_by_id($id)
  {
    return $this->db->get_where($this->table, ['id' => $id])->row_array();
  }

  public function get_by_jabatan($jabatan_id)
  {
    return $this->db->get_where($this->table, ['jabatan_id' => $jabatan_id])->row_array();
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

  public function check_jabatan_exists($jabatan_id, $exclude_id = null)
  {
    $this->db->where('jabatan_id', $jabatan_id);
    if ($exclude_id) {
      $this->db->where('id !=', $exclude_id);
    }
    return $this->db->get($this->table)->num_rows() > 0;
  }
}
