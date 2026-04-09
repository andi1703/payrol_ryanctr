<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_HakCutiJabatan extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('M_HakCutiJabatan');
    $this->load->helper('url');
    $this->load->library('form_validation');
    $this->load->database();
  }

  public function index()
  {
    $data = ['title' => 'Hak Cuti Jabatan'];
    $this->load->view('back/hak_cuti_jabatan/V_HakCutiJabatan', $data);
  }

  public function get_data_hak_cuti()
  {
    $data = $this->M_HakCutiJabatan->get_all_with_jabatan();
    header('Content-Type: application/json');
    echo json_encode(['show_data' => $data]);
  }

  public function get_hak_cuti_by_id()
  {
    $id = $this->input->post('id');
    $data = $this->M_HakCutiJabatan->get_by_id($id);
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

    log_message('debug', 'POST Data Hak Cuti: ' . print_r($this->input->post(), true));

    $this->form_validation->set_rules('jumlah_cuti_tahunan', 'Jumlah Cuti Tahunan', 'required|trim|numeric');
    $this->form_validation->set_rules('jenis_cuti', 'Jenis Cuti', 'required|trim|in_list[tahunan,sakit,izin,lainnya]');

    if ($this->form_validation->run() == FALSE) {
      echo json_encode(['status' => 'error', 'message' => validation_errors()]);
      return;
    }

    $jenis_cuti        = $this->input->post('jenis_cuti');
    $jumlah_cuti       = $this->input->post('jumlah_cuti_tahunan');
    $keterangan        = $this->input->post('keterangan');
    $stat              = $this->input->post('stat');

    if ($stat == 'edit') {
      $id = $this->input->post('id');
      $jabatan_id = $this->input->post('jabatan_id');

      if (empty($id)) {
        echo json_encode(['status' => 'error', 'message' => 'ID tidak valid untuk update']);
        return;
      }

      $data = [
        'jabatan_id'          => $jabatan_id,
        'jenis_cuti'          => $jenis_cuti,
        'jumlah_cuti_tahunan' => $jumlah_cuti,
        'keterangan'          => $keterangan
      ];

      $success = $this->M_HakCutiJabatan->update($id, $data);

      if ($success) {
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil di-update']);
      } else {
        $dberr = $this->db->error();
        $msg = isset($dberr['message']) && !empty($dberr['message']) ? $dberr['message'] : 'Terjadi kesalahan database.';
        echo json_encode(['status' => 'error', 'message' => 'Gagal update data. Error: ' . $msg]);
      }
    } else {
      // ADD: jabatan_id bisa array (multiple select)
      $jabatan_ids = $this->input->post('jabatan_id');
      if (!is_array($jabatan_ids)) {
        $jabatan_ids = [$jabatan_ids];
      }

      if (empty($jabatan_ids)) {
        echo json_encode(['status' => 'error', 'message' => 'Pilih minimal satu jabatan']);
        return;
      }

      $inserted = 0;
      $skipped  = [];

      foreach ($jabatan_ids as $jabatan_id) {
        if ($this->M_HakCutiJabatan->check_jabatan_exists($jabatan_id)) {
          $jabatan_nama = '';
          foreach ($this->M_HakCutiJabatan->get_all_with_jabatan() as $row) {
            if ($row['jabatan_id'] == $jabatan_id) {
              $jabatan_nama = $row['nama_jabatan'];
              break;
            }
          }
          $skipped[] = $jabatan_nama ?: 'ID ' . $jabatan_id;
          continue;
        }

        $data = [
          'jabatan_id'          => $jabatan_id,
          'jenis_cuti'          => $jenis_cuti,
          'jumlah_cuti_tahunan' => $jumlah_cuti,
          'keterangan'          => $keterangan
        ];

        if ($this->M_HakCutiJabatan->insert($data)) {
          $inserted++;
        }
      }

      if ($inserted > 0 && empty($skipped)) {
        echo json_encode(['status' => 'success', 'message' => "$inserted jabatan berhasil disimpan"]);
      } elseif ($inserted > 0 && !empty($skipped)) {
        echo json_encode(['status' => 'success', 'message' => "$inserted jabatan disimpan. Dilewati (sudah ada): " . implode(', ', $skipped)]);
      } else {
        echo json_encode(['status' => 'error', 'message' => 'Semua jabatan yang dipilih sudah memiliki pengaturan hak cuti: ' . implode(', ', $skipped)]);
      }
    }
  }

  public function delete_data()
  {
    $this->db->db_debug = FALSE;

    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    $id = $this->input->post('id');

    log_message('debug', 'Delete Hak Cuti - POST data: ' . print_r($_POST, true));
    log_message('debug', 'Delete Hak Cuti - ID received: ' . $id);

    if (empty($id)) {
      echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan', 'received_id' => $id]);
      return;
    }

    $ok = $this->M_HakCutiJabatan->delete($id);
    if ($ok) {
      echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    } else {
      $dberr = $this->db->error();
      $msg = isset($dberr['message']) && !empty($dberr['message']) ? $dberr['message'] : 'Gagal menghapus data';
      echo json_encode(['status' => 'error', 'message' => $msg]);
    }
  }

  /**
   * Get hak cuti by jabatan_id
   */
  public function get_by_jabatan($jabatan_id)
  {
    header('Content-Type: application/json');
    $data = $this->M_HakCutiJabatan->get_by_jabatan($jabatan_id);
    if ($data) {
      echo json_encode(['status' => 'success', 'data' => $data]);
    } else {
      echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
    }
  }
}
