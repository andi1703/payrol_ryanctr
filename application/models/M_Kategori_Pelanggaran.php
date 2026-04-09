<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Kategori_Pelanggaran extends CI_Model
{
  private $tbl = 'tb_kategori_pelanggaran';
  private $tPel = 'tb_pelanggaran_karyawan';

  public function get_all($aktif_only = false)
  {
    if ($aktif_only) $this->db->where('aktif', 'Y');
    $this->db->order_by('urutan', 'ASC');
    return $this->db->get($this->tbl)->result_array();
  }

  public function get_by_id($id)
  {
    return $this->db->get_where($this->tbl, ['id' => $id])->row_array();
  }

  public function insert($data)
  {
    return $this->db->insert($this->tbl, $data);
  }

  public function update($id, $data)
  {
    $this->db->where('id', $id);
    return $this->db->update($this->tbl, $data);
  }

  public function delete($id)
  {
    $used = $this->db->where('kategori_id', $id)->count_all_results($this->tPel);
    if ($used > 0) return false;
    return $this->db->delete($this->tbl, ['id' => $id]);
  }
}
