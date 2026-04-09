<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_CutiBersama extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('M_CutiBersama');
    $this->load->helper('url');
    $this->load->library('form_validation');
    $this->load->database();
  }

  public function index()
  {
    $data = ['title' => 'Cuti Bersama'];
    $this->load->view('back/cuti_bersama/V_CutiBersama', $data);
  }

  public function get_data_cuti_bersama()
  {
    $data = $this->M_CutiBersama->get_all();
    header('Content-Type: application/json');
    echo json_encode(['show_data' => $data]);
  }

  public function get_cuti_bersama_by_id()
  {
    $id = $this->input->post('id');
    $data = $this->M_CutiBersama->get_by_id($id);
    header('Content-Type: application/json');
    if ($data) {
      echo json_encode(['status' => 'success', 'data' => $data]);
    } else {
      echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
    }
  }

  public function save_data()
  {
    $this->db->db_debug = FALSE;

    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    log_message('debug', 'POST Data Cuti Bersama: ' . print_r($this->input->post(), true));

    $this->form_validation->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required|trim');
    $this->form_validation->set_rules('tanggal_selesai', 'Tanggal Selesai', 'required|trim');
    $this->form_validation->set_rules('nama_cuti', 'Nama Cuti', 'required|trim');

    if ($this->form_validation->run() == FALSE) {
      echo json_encode(['status' => 'error', 'message' => validation_errors()]);
      return;
    }

    $data = [
      'tanggal_mulai' => $this->input->post('tanggal_mulai'),
      'tanggal_selesai' => $this->input->post('tanggal_selesai'),
      'nama_cuti' => $this->input->post('nama_cuti'),
      'keterangan' => $this->input->post('keterangan')
    ];

    $stat = $this->input->post('stat');
    $success = false;
    $action = '';

    if ($stat == 'edit') {
      $action = 'update';
      $id = $this->input->post('id');

      if (!empty($id)) {
        $success = $this->M_CutiBersama->update($id, $data);
      } else {
        echo json_encode(['status' => 'error', 'message' => 'ID tidak valid untuk update']);
        return;
      }
    } else {
      $action = 'simpan';
      $success = $this->M_CutiBersama->insert($data);
    }

    if ($success) {
      echo json_encode(['status' => 'success', 'message' => "Data berhasil di-$action"]);
    } else {
      $dberr = $this->db->error();
      $msg = isset($dberr['message']) && !empty($dberr['message']) ? $dberr['message'] : 'Terjadi kesalahan database yang tidak diketahui.';

      log_message('error', "DB Error saat $action cuti bersama: " . $msg);

      echo json_encode([
        'status' => 'error',
        'message' => "Gagal $action data. Pesan Error DB: " . $msg,
        'db_error_code' => $dberr['code']
      ]);
    }
  }

  public function delete_data()
  {
    $this->db->db_debug = FALSE;

    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    $id = $this->input->post('id');

    log_message('debug', 'Delete Cuti Bersama - POST data: ' . print_r($_POST, true));
    log_message('debug', 'Delete Cuti Bersama - ID received: ' . $id);

    if (empty($id)) {
      echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan', 'received_id' => $id]);
      return;
    }

    $ok = $this->M_CutiBersama->delete($id);
    if ($ok) {
      echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    } else {
      $dberr = $this->db->error();
      $msg = isset($dberr['message']) && !empty($dberr['message']) ? $dberr['message'] : 'Gagal menghapus data';
      echo json_encode(['status' => 'error', 'message' => $msg]);
    }
  }

  /**
   * Get All Cuti Bersama (untuk dropdown/filter)
   * Returns plain JSON array
   */
  public function get_all()
  {
    header('Content-Type: application/json');
    $data = $this->M_CutiBersama->get_all();
    echo json_encode($data);
  }

  /**
   * Get Cuti Bersama by Year (untuk laporan absensi)
   * Format response kompatibel untuk frontend
   */
  public function get_by_year()
  {
    header('Content-Type: application/json');

    $year = $this->input->get('year') ?: date('Y');

    $data = $this->M_CutiBersama->get_by_year($year);

    // Format response untuk frontend
    $cutiBersama = [];
    foreach ($data as $row) {
      $cutiBersama[] = [
        'tanggal_mulai' => $row['tanggal_mulai'],
        'tanggal_selesai' => $row['tanggal_selesai'],
        'nama_cuti' => $row['nama_cuti'],
        'keterangan' => $row['keterangan']
      ];
    }

    echo json_encode([
      'status' => 'success',
      'source' => 'database',
      'year' => $year,
      'data' => $cutiBersama
    ]);
  }
}
