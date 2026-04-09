<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_Cuti extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('M_Cuti');
    $this->load->model('M_Karyawan');
    $this->load->helper(['url', 'form']);
    $this->load->library(['form_validation', 'session']);
    $this->load->database();
  }

  /**
   * Halaman utama: List semua cuti karyawan
   */
  public function index()
  {
    $data = [
      'title' => 'Kelola Cuti Karyawan'
    ];
    $this->load->view('back/cuti/V_List', $data);
  }

  /**
   * API: Simpan Cuti Bersama (bulk insert untuk grup karyawan)
   * Method: POST
   * Params: nama_event, tanggal_mulai, tanggal_selesai, karyawan_ids[] (JSON array)
   * Catatan: TIDAK mengurangi jatah cuti tahunan
   */
  public function api_cuti_bersama()
  {
    header('Content-Type: application/json');

    try {
      $nama_event    = $this->input->post('nama_event');
      $tanggal_mulai = $this->input->post('tanggal_mulai');
      $tanggal_selesai = $this->input->post('tanggal_selesai');
      $jenis_cuti    = $this->input->post('jenis_cuti') ?: 'cuti_bersama';
      $karyawan_ids_raw = $this->input->post('karyawan_ids'); // JSON string array

      // Validasi input
      if (!$nama_event || !$tanggal_mulai || !$tanggal_selesai) {
        echo json_encode(['status' => 'error', 'message' => 'Nama event, tanggal mulai, dan tanggal selesai wajib diisi']);
        return;
      }

      $allowed_jenis = ['cuti_bersama', 'tahunan', 'sakit', 'izin'];
      if (!in_array($jenis_cuti, $allowed_jenis)) {
        $jenis_cuti = 'cuti_bersama';
      }

      $karyawan_ids = json_decode($karyawan_ids_raw, true);
      if (!is_array($karyawan_ids) || count($karyawan_ids) === 0) {
        echo json_encode(['status' => 'error', 'message' => 'Pilih minimal satu karyawan']);
        return;
      }

      $start = new DateTime($tanggal_mulai);
      $end   = new DateTime($tanggal_selesai);
      if ($end < $start) {
        echo json_encode(['status' => 'error', 'message' => 'Tanggal selesai harus setelah tanggal mulai']);
        return;
      }
      $jumlah_hari = $start->diff($end)->days + 1;

      $approved_by = $this->session->userdata('user_id') ?: 1;
      $now = date('Y-m-d H:i:s');

      $inserted  = 0;
      $skipped   = 0;
      $errors    = [];

      foreach ($karyawan_ids as $kid) {
        $kid = (int)$kid;
        if ($kid <= 0) continue;

        // Cek apakah sudah ada cuti dengan jenis yang sama untuk karyawan ini di rentang tanggal yang sama
        $existing = $this->db->where('karyawan_id', $kid)
          ->where('jenis_cuti', $jenis_cuti)
          ->where('tanggal_mulai', $tanggal_mulai)
          ->where('tanggal_selesai', $tanggal_selesai)
          ->count_all_results('tb_cuti_karyawan');

        if ($existing > 0) {
          $skipped++;
          continue;
        }

        $data = [
          'karyawan_id'    => $kid,
          'tanggal_mulai'  => $tanggal_mulai,
          'tanggal_selesai' => $tanggal_selesai,
          'jumlah_hari'    => $jumlah_hari,
          'jenis_cuti'     => $jenis_cuti,
          'keterangan'     => $nama_event,
          'status_approval' => 'approved',
          'approved_by'    => $approved_by,
          'approved_at'    => $now,
          'created_at'     => $now,
          'updated_at'     => $now,
        ];

        $this->db->insert('tb_cuti_karyawan', $data);
        if ($this->db->affected_rows() > 0) {
          $inserted++;
        }
      }

      echo json_encode([
        'status'   => 'success',
        'message'  => "Cuti bersama berhasil disimpan. {$inserted} karyawan tercatat" . ($skipped > 0 ? ", {$skipped} dilewati (duplikat)" : ""),
        'inserted' => $inserted,
        'skipped'  => $skipped,
      ]);
    } catch (Exception $e) {
      echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
  }

  /**
   * API: Get all cuti data (with filters)
   * Method: GET
   * Filters: status_approval, karyawan_id, tahun, bulan
   */
  public function api_get_all()
  {
    header('Content-Type: application/json');

    try {
      $filters = [];

      // Get query parameters
      if ($this->input->get('status_approval')) {
        $filters['status_approval'] = $this->input->get('status_approval');
      }
      if ($this->input->get('karyawan_id')) {
        $filters['karyawan_id'] = $this->input->get('karyawan_id');
      }
      if ($this->input->get('tahun')) {
        $filters['tahun'] = $this->input->get('tahun');
      }
      if ($this->input->get('bulan')) {
        $filters['bulan'] = $this->input->get('bulan');
      }

      $result = $this->M_Cuti->get_all($filters);

      echo json_encode([
        'status' => 'success',
        'data' => $result
      ]);
    } catch (Exception $e) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Error fetching data: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * API: Approve cuti
   * Method: POST
   * Params: cuti_id
   */
  public function api_approve()
  {
    header('Content-Type: application/json');

    try {
      $cuti_id = $this->input->post('cuti_id');
      $approval_notes = $this->input->post('approval_notes');

      if (!$cuti_id) {
        echo json_encode([
          'status' => 'error',
          'message' => 'Cuti ID required'
        ]);
        return;
      }

      // Gunakan approved_by dari POST (admin yang dipilih) atau fallback ke session
      $approved_by_post = $this->input->post('approved_by');
      $approved_by = ($approved_by_post && intval($approved_by_post) > 0)
        ? intval($approved_by_post)
        : ($this->session->userdata('user_id') ?: 1);

      $result = $this->M_Cuti->approve_cuti($cuti_id, $approved_by, $approval_notes);
      echo json_encode($result);
    } catch (Exception $e) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Error approving cuti: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * API: Reject cuti
   * Method: POST
   * Params: cuti_id, rejection_reason
   */
  public function api_reject()
  {
    header('Content-Type: application/json');

    try {
      $cuti_id = $this->input->post('cuti_id');
      $rejection_reason = $this->input->post('rejection_reason');

      if (!$cuti_id) {
        echo json_encode([
          'status' => 'error',
          'message' => 'Cuti ID required'
        ]);
        return;
      }

      if (!$rejection_reason) {
        echo json_encode([
          'status' => 'error',
          'message' => 'Alasan penolakan harus diisi'
        ]);
        return;
      }

      // Get user ID from session
      $rejected_by = $this->session->userdata('user_id') ?: 1;

      $result = $this->M_Cuti->reject_cuti($cuti_id, $rejected_by, $rejection_reason);
      echo json_encode($result);
    } catch (Exception $e) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Error rejecting cuti: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * API: Delete cuti
   * Method: POST
   * Params: cuti_id
   */
  public function api_delete()
  {
    header('Content-Type: application/json');

    try {
      $cuti_id = $this->input->post('cuti_id');

      if (!$cuti_id) {
        echo json_encode([
          'status' => 'error',
          'message' => 'Cuti ID required'
        ]);
        return;
      }

      $result = $this->M_Cuti->delete($cuti_id);

      if ($result) {
        echo json_encode([
          'status' => 'success',
          'message' => 'Data cuti berhasil dihapus'
        ]);
      } else {
        echo json_encode([
          'status' => 'error',
          'message' => 'Gagal menghapus data cuti'
        ]);
      }
    } catch (Exception $e) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Error deleting cuti: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * API: Update cuti
   * Method: POST
   * Params: cuti_id, tanggal_mulai, tanggal_selesai, karyawan_pengganti_id, keterangan
   */
  public function api_update()
  {
    header('Content-Type: application/json');

    try {
      $cuti_id = $this->input->post('cuti_id');
      $tanggal_mulai = $this->input->post('tanggal_mulai');
      $tanggal_selesai = $this->input->post('tanggal_selesai');
      $jenis_cuti = $this->input->post('jenis_cuti');
      $karyawan_pengganti_id = $this->input->post('karyawan_pengganti_id');
      $keterangan = $this->input->post('keterangan');

      // Validation
      if (!$cuti_id) {
        echo json_encode([
          'status' => 'error',
          'message' => 'Cuti ID tidak valid'
        ]);
        return;
      }

      if (!$tanggal_mulai || !$tanggal_selesai) {
        echo json_encode([
          'status' => 'error',
          'message' => 'Tanggal mulai dan selesai harus diisi'
        ]);
        return;
      }

      if (!$jenis_cuti || !in_array($jenis_cuti, ['tahunan', 'sakit', 'izin', 'lainnya', 'cuti_bersama'])) {
        echo json_encode([
          'status' => 'error',
          'message' => 'Jenis cuti tidak valid atau belum dipilih'
        ]);
        return;
      }

      if (!$keterangan || trim($keterangan) === '') {
        echo json_encode([
          'status' => 'error',
          'message' => 'Keterangan/alasan cuti harus diisi'
        ]);
        return;
      }

      // Validate dates
      $start = new DateTime($tanggal_mulai);
      $end = new DateTime($tanggal_selesai);
      if ($end < $start) {
        echo json_encode([
          'status' => 'error',
          'message' => 'Tanggal selesai harus setelah tanggal mulai'
        ]);
        return;
      }

      // Calculate days
      $interval = $start->diff($end);
      $jumlah_hari = $interval->days + 1;

      // Get current cuti data
      $current_cuti = $this->M_Cuti->get_by_id($cuti_id);
      if (!$current_cuti) {
        echo json_encode([
          'status' => 'error',
          'message' => 'Data cuti tidak ditemukan'
        ]);
        return;
      }

      // Check date overlap (exclude current cuti)
      $has_overlap = $this->M_Cuti->check_date_overlap($current_cuti['karyawan_id'], $tanggal_mulai, $tanggal_selesai, $cuti_id);
      if ($has_overlap) {
        echo json_encode([
          'status' => 'error',
          'message' => 'Tanggal cuti bertumpuk dengan pengajuan cuti yang sudah ada'
        ]);
        return;
      }

      // Prepare update data
      $data = [
        'tanggal_mulai' => $tanggal_mulai,
        'tanggal_selesai' => $tanggal_selesai,
        'jumlah_hari' => $jumlah_hari,
        'jenis_cuti' => $jenis_cuti,
        'keterangan' => $keterangan,
        'updated_at' => date('Y-m-d H:i:s')
      ];

      // Add karyawan_pengganti_id if provided
      if ($karyawan_pengganti_id && $karyawan_pengganti_id !== '') {
        $data['karyawan_pengganti_id'] = $karyawan_pengganti_id;
      } else {
        $data['karyawan_pengganti_id'] = null;
      }

      // Simpan approved_by jika dipilih
      $approved_by_edit = $this->input->post('approved_by');
      if ($approved_by_edit && intval($approved_by_edit) > 0) {
        $data['approved_by'] = intval($approved_by_edit);
      }

      // Update
      $result = $this->M_Cuti->update($cuti_id, $data);

      if ($result) {
        echo json_encode([
          'status' => 'success',
          'message' => 'Data cuti berhasil diupdate'
        ]);
      } else {
        echo json_encode([
          'status' => 'error',
          'message' => 'Gagal mengupdate data cuti'
        ]);
      }
    } catch (Exception $e) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Error updating cuti: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * API: Get daftar karyawan Admin (untuk dropdown Approved By)
   * Method: GET
   */
  public function api_get_admin_karyawan()
  {
    header('Content-Type: application/json');
    try {
      $this->load->model('M_Karyawan');
      $all = $this->M_Karyawan->get_all();
      $admins = array_values(array_filter($all, function ($k) {
        $jabatan = strtolower(trim(isset($k['jabatan']) ? $k['jabatan'] : ''));
        return in_array($jabatan, ['admin', 'manager']);
      }));
      $result = array_map(function ($k) {
        return [
          'id'      => $k['id'],
          'nama'    => $k['nama'],
          'nip'     => isset($k['nip']) ? $k['nip'] : '',
          'jabatan' => isset($k['jabatan']) ? $k['jabatan'] : '',
        ];
      }, $admins);
      echo json_encode(['status' => 'success', 'data' => $result]);
    } catch (Exception $e) {
      echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
  }

  /**
   * API: Get sisa cuti karyawan
   * Method: GET
   * Params: karyawan_id
   */
  public function api_get_sisa_cuti()
  {
    header('Content-Type: application/json');

    try {
      $karyawan_id = $this->input->get('karyawan_id');

      if (!$karyawan_id) {
        echo json_encode([
          'status' => 'error',
          'message' => 'Karyawan ID required'
        ]);
        return;
      }

      // Get sisa cuti detail
      $tahun = date('Y');
      $result = $this->M_Cuti->get_sisa_hak_cuti($karyawan_id, $tahun);

      if ($result['status'] === 'success') {
        echo json_encode($result);
      } else {
        echo json_encode($result);
      }
    } catch (Exception $e) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Error getting sisa cuti: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * API: Get sisa hak cuti for all karyawan (useful for dashboard summary)
   * Method: GET
   */
  public function api_get_sisa_all()
  {
    header('Content-Type: application/json');

    try {
      // Prefer database view v_sisa_hak_cuti if exists
      $data = [];
      $hasView = true;
      try {
        $q = $this->db->query('SELECT * FROM v_sisa_hak_cuti');
        $data = $q->result_array();
        // If view exists but doesn't expose sick-leave fields, fall back to per-employee computation
        if (!empty($data)) {
          $first = $data[0];
          if (!array_key_exists('hak_cuti_sakit', $first) || !array_key_exists('sisa_cuti_sakit', $first)) {
            $hasView = false;
            $data = [];
          }
        }
      } catch (Exception $e) {
        $hasView = false;
      }

      // Fallback: iterate employees and call get_sisa_hak_cuti
      if (!$hasView) {
        $this->load->model('M_Karyawan');
        $karyawans = $this->M_Karyawan->get_all();
        $tahun = date('Y');
        foreach ($karyawans as $k) {
          $res = $this->M_Cuti->get_sisa_hak_cuti($k['id'], $tahun);
          if ($res['status'] === 'success' && isset($res['data'])) {
            $data[] = $res['data'];
          }
        }
      }

      echo json_encode([
        'status' => 'success',
        'data' => $data
      ]);
    } catch (Exception $e) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Error fetching sisa cuti: ' . $e->getMessage()
      ]);
    }
  }
}
