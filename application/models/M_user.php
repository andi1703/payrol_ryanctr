<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_user extends CI_Model
{
  private $table = 'tb_user';

  public function get_all_users()
  {
    $this->db->select('tb_user.id_user, tb_user.username, tb_user.id_role, tb_user.is_active,
                           tb_role.nama_role, tb_karyawan.nama, tb_karyawan.nip');
    $this->db->from('tb_user');
    $this->db->join('tb_role',     'tb_user.id_role     = tb_role.id_role');
    $this->db->join('tb_karyawan', 'tb_user.id_karyawan = tb_karyawan.id');
    $this->db->order_by('tb_karyawan.nama', 'ASC');
    return $this->db->get()->result_array();
  }

  public function get_user_by_id($id_user)
  {
    $this->db->select('tb_user.*, tb_karyawan.nama, tb_karyawan.nip');
    $this->db->from('tb_user');
    $this->db->join('tb_karyawan', 'tb_user.id_karyawan = tb_karyawan.id');
    $this->db->where('tb_user.id_user', $id_user);
    return $this->db->get()->row_array();
  }

  public function get_all_roles()
  {
    return $this->db->get('tb_role')->result_array();
  }

  public function get_karyawan_tanpa_user()
  {
    $query = "SELECT id, nip, nama FROM tb_karyawan
                  WHERE id NOT IN (SELECT id_karyawan FROM tb_user)
                  AND active = 'Y'
                  AND (jabatan = 'Admin' OR jabatan LIKE 'Nutritionist%')
                  ORDER BY nama ASC";
    return $this->db->query($query)->result_array();
  }

  public function insert_user($data)
  {
    return $this->db->insert($this->table, $data);
  }

  public function update_user($id_user, $data)
  {
    $this->db->where('id_user', $id_user);
    return $this->db->update($this->table, $data);
  }

  public function delete_user($id_user)
  {
    $this->db->where('id_user', $id_user);
    return $this->db->delete($this->table);
  }
}
