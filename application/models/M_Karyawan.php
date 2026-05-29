<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Karyawan extends CI_Model
{
  private $table = 'tb_karyawan';

  public function get_all()
  {
    try {
      // Simple query without joins - jabatan is stored directly in tb_karyawan
      // Alias primary id to karyawan_id for compatibility with views/controllers
      $this->db->select('k.id as karyawan_id, k.*');
      $this->db->from($this->table . ' k');

      // Join with tb_lokasi if exists
      if ($this->db->table_exists('tb_lokasi')) {
        $this->db->select('l.nama_lokasi', false);
        $this->db->join('tb_lokasi l', 'k.lokasi_id = l.lokasi_id', 'left');
      }

      // Filter only active employees
      $this->db->where('k.active', 'Y');
      $this->db->order_by('k.nama', 'ASC');

      $query = $this->db->get();
      return $query->result_array();
    } catch (Exception $e) {
      log_message('error', 'M_Karyawan get_all error: ' . $e->getMessage());
      return [];
    }
  }

  public function get_with_hak_cuti()
  {
    try {
      $sql = "SELECT k.id as karyawan_id, k.*
              FROM tb_karyawan k
              INNER JOIN tb_jabatan j ON k.jabatan = j.jabatan COLLATE utf8mb4_general_ci
              INNER JOIN tb_hak_cuti_jabatan hcj ON j.id = hcj.jabatan_id
              WHERE k.active = 'Y'
              ORDER BY k.nama ASC";
      return $this->db->query($sql)->result_array();
    } catch (Exception $e) {
      log_message('error', 'M_Karyawan get_with_hak_cuti error: ' . $e->getMessage());
      return [];
    }
  }

  public function get_by_id($id)
  {
    return $this->db->get_where($this->table, ['id' => $id])->row_array();
  }

  /**
   * Get karyawan by QR Code
   */
  public function get_by_qr_code($qr_code)
  {
    try {
      // Cari by qr_code field
      $result = $this->db->get_where($this->table, ['qr_code' => $qr_code, 'active' => 'Y'])->row_array();
      return $result ? $result : null;
    } catch (Exception $e) {
      log_message('error', 'get_by_qr_code error: ' . $e->getMessage());
      return null;
    }
  }

  /**
   * Get karyawan by QR Code or ID (auto detect)
   */
  public function get_by_qr_or_id($identifier)
  {
    try {
      // Jika ada prefix QR-, cari by qr_code
      if (strpos($identifier, 'QR-') === 0) {
        $karyawan = $this->get_by_qr_code($identifier);
      } else {
        // Coba cari by qr_code dengan prefix
        $karyawan = $this->get_by_qr_code('QR-' . $identifier);
      }

      // Jika tidak ketemu, coba by ID
      if (!$karyawan) {
        $karyawan = $this->get_by_id($identifier);
      }

      // Jika masih tidak ketemu, coba by NIP
      if (!$karyawan) {
        $karyawan = $this->get_by_nip($identifier);
      }

      return $karyawan;
    } catch (Exception $e) {
      log_message('error', 'get_by_qr_or_id error: ' . $e->getMessage());
      return null;
    }
  }

  /**
   * Get karyawan by NIP
   */
  public function get_by_nip($nip)
  {
    try {
      $result = $this->db->get_where($this->table, ['nip' => $nip, 'active' => 'Y'])->row_array();
      return $result ? $result : null;
    } catch (Exception $e) {
      log_message('error', 'get_by_nip error: ' . $e->getMessage());
      return null;
    }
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
    // Soft delete
    return $this->db->update($this->table, ['active' => 'N'], ['id' => $id]);
  }

  public function hard_delete($id)
  {
    // Hard delete (jika benar-benar perlu)
    return $this->db->delete($this->table, ['id' => $id]);
  }

  public function generate_qr_code()
  {
    $qr = 'KRY' . date('ymd') . rand(1000, 9999);

    $check = $this->db->get_where($this->table, ['qr_code' => $qr])->num_rows();
    if ($check > 0) {
      return $this->generate_qr_code();
    }
    return $qr;
  }

  public function get_lokasi()
  {
    $this->db->where('active', 'Y');
    return $this->db->get('tb_lokasi')->result_array();
  }

  public function check_email_exists($email, $exclude_id = null)
  {
    $this->db->where('email', $email);
    if ($exclude_id) {
      $this->db->where('id !=', $exclude_id);
    }
    return $this->db->get($this->table)->num_rows() > 0;
  }

  public function check_nip_exists($nip, $exclude_id = null)
  {
    $this->db->where('nip', $nip);
    if ($exclude_id) {
      $this->db->where('id !=', $exclude_id);
    }
    return $this->db->get($this->table)->num_rows() > 0;
  }

  // Alias methods for controller compatibility
  public function getAllKaryawan()
  {
    return $this->get_all();
  }

  /**
   * Get ALL karyawan including inactive (for management page)
   */
  public function getAllKaryawanWithStatus()
  {
    try {
      $this->db->select('k.id as karyawan_id, k.*');
      $this->db->from($this->table . ' k');

      if ($this->db->table_exists('tb_lokasi')) {
        $this->db->select('l.nama_lokasi', false);
        $this->db->join('tb_lokasi l', 'k.lokasi_id = l.lokasi_id', 'left');
      }

      // No active filter — show all including resign
      $this->db->order_by('k.active', 'DESC'); // Active first
      $this->db->order_by('k.nama', 'ASC');

      return $this->db->get()->result_array();
    } catch (Exception $e) {
      log_message('error', 'M_Karyawan getAllKaryawanWithStatus error: ' . $e->getMessage());
      return [];
    }
  }

  /**
   * Get karyawan by id regardless of active status
   */
  public function get_by_id_any($id)
  {
    return $this->db->get_where($this->table, ['id' => $id])->row_array();
  }

  /**
   * Toggle active status Y <-> N
   */
  public function toggleStatus($id)
  {
    try {
      $current = $this->get_by_id_any($id);
      if (!$current) return false;
      $new_status = ($current['active'] == 'Y') ? 'N' : 'Y';
      return $this->db->update($this->table, ['active' => $new_status], ['id' => $id]);
    } catch (Exception $e) {
      log_message('error', 'M_Karyawan toggleStatus error: ' . $e->getMessage());
      return false;
    }
  }

  public function getKaryawanById($id)
  {
    return $this->get_by_id($id);
  }

  public function addKaryawan($data)
  {
    return $this->insert($data);
  }

  public function updateKaryawan($id, $data)
  {
    return $this->update($id, $data);
  }

  public function deleteKaryawan($id)
  {
    return $this->delete($id);
  }
}
