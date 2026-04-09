<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_JabatanJamKerja extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('M_JabatanJamKerja');
    $this->load->model('M_JamKerja');
    $this->load->library('session');
    $this->load->helper('url');
    $this->load->database();
  }

  /**
   * Halaman utama: Kelola Jam Kerja per Jabatan
   */
  public function index()
  {
    $data['title'] = 'Jam Kerja per Jabatan';

    // Get list jabatan yang ada
    $data['jabatan_list'] = $this->M_JabatanJamKerja->get_all_jabatan();

    $this->load->view('back/jabatan_jam_kerja/V_Index', $data);
  }

  /**
   * Halaman form: Atur jam kerja untuk jabatan tertentu
   */
  public function assign()
  {
    $jabatan = $this->input->get('jabatan');

    if (!$jabatan) {
      $this->session->set_flashdata('error', 'Jabatan tidak valid');
      redirect('Back_JabatanJamKerja');
      return;
    }

    $data['title'] = 'Atur Jam Kerja: ' . $jabatan;
    $data['jabatan'] = $jabatan;

    // Get all template jam kerja
    $data['template_list'] = $this->M_JamKerja->get_all_templates();

    // Get jam kerja yang sudah di-assign ke jabatan ini
    $data['assigned_templates'] = $this->M_JabatanJamKerja->get_by_jabatan($jabatan);

    $this->load->view('back/jabatan_jam_kerja/V_Assign', $data);
  }

  /**
   * Get data jam kerja per jabatan (AJAX)
   */
  public function get_data()
  {
    header('Content-Type: application/json');

    $jabatan = $this->input->get('jabatan');

    if ($jabatan) {
      $data = $this->M_JabatanJamKerja->get_by_jabatan($jabatan);
    } else {
      $data = $this->M_JabatanJamKerja->get_all_with_templates();
    }

    echo json_encode(['status' => 'success', 'data' => $data]);
  }

  /**
   * Save/Update assignment jam kerja ke jabatan
   */
  public function save()
  {
    header('Content-Type: application/json');

    $jabatan = $this->input->post('jabatan');
    $jam_kerja_ids = $this->input->post('jam_kerja_ids'); // Array of selected IDs

    if (empty($jabatan)) {
      echo json_encode(['status' => 'error', 'message' => 'Jabatan wajib diisi']);
      return;
    }

    if (empty($jam_kerja_ids) || !is_array($jam_kerja_ids)) {
      echo json_encode(['status' => 'error', 'message' => 'Pilih minimal 1 template jam kerja']);
      return;
    }

    $this->db->trans_start();

    // Delete existing assignments untuk jabatan ini
    $this->M_JabatanJamKerja->delete_by_jabatan($jabatan);

    // Insert new assignments
    foreach ($jam_kerja_ids as $jam_kerja_master_id) {
      $this->M_JabatanJamKerja->insert([
        'jabatan' => $jabatan,
        'jam_kerja_master_id' => $jam_kerja_master_id,
        'active' => 'Y' // Default aktif
      ]);
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data']);
    } else {
      $count = count($jam_kerja_ids);
      echo json_encode([
        'status' => 'success',
        'message' => "Berhasil assign {$count} jam kerja ke jabatan {$jabatan}"
      ]);
    }
  }

  /**
   * Toggle active status (AJAX)
   */
  public function toggle()
  {
    header('Content-Type: application/json');

    $jabatan_jam_kerja_id = $this->input->post('jabatan_jam_kerja_id');
    $active = $this->input->post('active'); // 'Y' or 'N'

    if (!$jabatan_jam_kerja_id) {
      echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
      return;
    }

    $result = $this->M_JabatanJamKerja->update($jabatan_jam_kerja_id, [
      'active' => $active
    ]);

    if ($result) {
      $status_text = ($active == 'Y') ? 'diaktifkan' : 'dinonaktifkan';
      echo json_encode([
        'status' => 'success',
        'message' => "Jam kerja berhasil {$status_text}"
      ]);
    } else {
      echo json_encode(['status' => 'error', 'message' => 'Gagal update status']);
    }
  }

  /**
   * Delete assignment
   */
  public function delete()
  {
    header('Content-Type: application/json');

    $jabatan_jam_kerja_id = $this->input->post('jabatan_jam_kerja_id');

    if (!$jabatan_jam_kerja_id) {
      echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
      return;
    }

    $result = $this->M_JabatanJamKerja->delete($jabatan_jam_kerja_id);

    if ($result) {
      echo json_encode(['status' => 'success', 'message' => 'Jam kerja berhasil dihapus']);
    } else {
      echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data']);
    }
  }

  /**
   * Get jam kerja detail (untuk preview)
   */
  public function get_detail()
  {
    header('Content-Type: application/json');

    $jam_kerja_master_id = $this->input->get('jam_kerja_master_id');

    if (!$jam_kerja_master_id) {
      echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
      return;
    }

    $details = $this->M_JamKerja->get_template_details($jam_kerja_master_id);

    echo json_encode(['status' => 'success', 'data' => $details]);
  }
}
