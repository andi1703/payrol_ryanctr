<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_Kasbon extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('M_Kasbon');
    $this->load->helper('url');
    $this->load->library(['form_validation', 'session']);
    $this->load->database();
  }

  // ── Views ──────────────────────────────────────────────────
  public function index()
  {
    $this->load->view('back/kasbon/V_Kasbon', ['title' => 'Kasbon Karyawan']);
  }

  public function form()
  {
    $id   = $this->input->get('id');
    $data = ['title' => 'Form Kasbon', 'kasbon' => null];
    if ($id) {
      $data['kasbon'] = $this->M_Kasbon->get_by_id($id);
    }
    $this->load->view('back/kasbon/V_Kasbon_form', $data);
  }

  public function detail($id = null)
  {
    if (!$id) redirect('Back_Kasbon');
    $kasbon = $this->M_Kasbon->get_by_id($id);
    if (!$kasbon) redirect('Back_Kasbon');
    $log = $this->M_Kasbon->get_log($id);
    $this->load->view('back/kasbon/V_Kasbon_detail', [
      'title'  => 'Detail Kasbon',
      'kasbon' => $kasbon,
      'log'    => $log,
    ]);
  }

  // ── Print Kasbon ─────────────────────────────────────────
  public function print_kasbon()
  {
    $filter = [
      'status'      => $this->input->get('status'),
      'id_karyawan' => $this->input->get('id_karyawan'),
      'jabatan'     => $this->input->get('jabatan'),
    ];
    $rows = $this->M_Kasbon->get_all($filter);

    // Buat teks info filter
    $info = [];
    if (!empty($filter['jabatan']))     $info[] = 'Jabatan: ' . $filter['jabatan'];
    if (!empty($filter['id_karyawan'])) {
      $kar = $this->db->get_where('tb_karyawan', ['id' => $filter['id_karyawan']])->row_array();
      if ($kar) $info[] = 'Karyawan: ' . $kar['nama'];
    }
    if (!empty($filter['status']))      $info[] = 'Status: ' . ucfirst($filter['status']);
    $filter_info = !empty($info) ? implode(' | ', $info) : '';

    $this->load->view('back/kasbon/V_Kasbon_Print', [
      'rows'        => $rows,
      'filter_info' => $filter_info,
    ]);
  }

  // ── API: List ──────────────────────────────────────────────
  public function get_data()
  {
    header('Content-Type: application/json');
    $filter = [
      'status'      => $this->input->get('status'),
      'id_karyawan' => $this->input->get('id_karyawan'),
      'jabatan'     => $this->input->get('jabatan'),
    ];
    $rows = $this->M_Kasbon->get_all($filter);
    echo json_encode($rows);
  }

  // ── API: Single ────────────────────────────────────────────
  public function get_by_id()
  {
    header('Content-Type: application/json');
    $id   = (int)$this->input->post('id');
    $data = $this->M_Kasbon->get_by_id($id);
    echo $data
      ? json_encode(['status' => 'success', 'data' => $data])
      : json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
  }

  // ── API: Save (Insert / Update) ────────────────────────────
  public function save()
  {
    $this->db->db_debug = FALSE;
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    $this->form_validation->set_rules('id_karyawan', 'Karyawan', 'required|integer');
    $this->form_validation->set_rules('tanggal',     'Tanggal',  'required');
    $this->form_validation->set_rules('jumlah',      'Jumlah',   'required');

    if ($this->form_validation->run() == FALSE) {
      echo json_encode(['status' => 'error', 'message' => validation_errors()]);
      return;
    }

    $id_karyawan = (int)$this->input->post('id_karyawan');
    $stat        = $this->input->post('stat');

    $jumlah = (float)str_replace(['.', ','], ['', '.'], $this->input->post('jumlah'));

    $mode_cicilan  = $this->input->post('mode_cicilan') === 'manual' ? 'manual' : 'auto';
    $cicilan_detail = null;
    if ($mode_cicilan === 'manual') {
      $raw_detail = $this->input->post('cicilan_detail');
      $arr = json_decode($raw_detail, true);
      // Validasi: harus array dan tidak kosong
      if (!is_array($arr) || empty($arr)) {
        echo json_encode(['status' => 'error', 'message' => 'Data cicilan manual tidak valid']);
        return;
      }
      // Hitung total dari format baru {tanggal, nominal} maupun format lama (int)
      $total_detail = 0;
      foreach ($arr as $item) {
        $total_detail += is_array($item) ? (float)($item['nominal'] ?? 0) : (float)$item;
      }
      if (abs($total_detail - $jumlah) > 1) {
        echo json_encode(['status' => 'error', 'message' => 'Total cicilan manual tidak sesuai total pinjaman']);
        return;
      }
      // Sanitize & normalize ke format {tanggal, nominal}
      $clean = [];
      foreach ($arr as $item) {
        if (is_array($item)) {
          $clean[] = [
            'tanggal' => preg_replace('/[^0-9\-]/', '', (string)($item['tanggal'] ?? '')),
            'nominal' => (int)($item['nominal'] ?? 0),
          ];
        } else {
          $clean[] = ['tanggal' => '', 'nominal' => (int)$item];
        }
      }
      $cicilan_detail = json_encode($clean);
    }

    $data = [
      'id_karyawan'    => $id_karyawan,
      'tanggal'        => $this->input->post('tanggal'),
      'jumlah'         => $jumlah,
      'tenor'          => 999,
      'jenis_cicilan'  => 'bulanan',
      'mode_cicilan'   => 'auto',
      'cicilan_detail' => null,
      'keterangan'     => $this->input->post('keterangan'),
      'created_by'     => $this->session->userdata('id') ?: null,
    ];

    if ($stat === 'edit') {
      $id = (int)$this->input->post('id');
      $ok = $this->M_Kasbon->update($id, $data);
    } else {
      // Cek apakah karyawan sudah punya kasbon aktif — jika ada, tambahkan nominalnya
      $existing = $this->M_Kasbon->get_aktif_by_karyawan($id_karyawan);
      if ($existing) {
        $new_sisa = $existing['sisa'] + $jumlah;
        $ok = $this->M_Kasbon->update($existing['id'], [
          'jumlah' => $existing['jumlah'] + $jumlah,
          'sisa'   => $new_sisa,
        ]);
        if ($ok) {
          // Catat tambah kasbon sebagai log entry agar muncul di timeline
          $log_count = $this->db->where('id_kasbon', $existing['id'])->count_all_results('tb_kasbon_log');
          $tanggal   = $this->input->post('tanggal') ?: date('Y-m-d');
          $periode   = date('Y-m', strtotime($tanggal));
          $this->db->insert('tb_kasbon_log', [
            'id_kasbon'   => $existing['id'],
            'tipe'        => 'tambah',
            'id_karyawan' => $id_karyawan,
            'periode'     => $periode,
            'cicilan_ke'  => $log_count + 1,
            'nominal'     => $jumlah,
            'sisa_setelah' => $new_sisa,
            'keterangan'  => $this->input->post('keterangan'),
            'created_by'  => $this->session->userdata('id') ?: null,
            'created_at'  => date('Y-m-d H:i:s', strtotime($tanggal)),
          ]);
        }
      } else {
        $ok = $this->M_Kasbon->insert($data);
      }
    }

    echo $ok
      ? json_encode(['status' => 'success', 'message' => 'Kasbon berhasil disimpan'])
      : json_encode(['status' => 'error',   'message' => 'Gagal menyimpan kasbon']);
  }

  // ── API: Delete ────────────────────────────────────────────
  public function delete()
  {
    $this->db->db_debug = FALSE;
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    $id   = (int)$this->input->post('id');
    $data = $this->M_Kasbon->get_by_id($id);

    if (!$data) {
      echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
      return;
    }

    $ok = $this->M_Kasbon->delete($id);
    echo $ok
      ? json_encode(['status' => 'success', 'message' => 'Kasbon berhasil dihapus'])
      : json_encode(['status' => 'error',   'message' => 'Gagal menghapus kasbon']);
  }

  // ── API: Bayar Cicilan Manual ──────────────────────────────
  public function bayar_cicilan()
  {
    $this->db->db_debug = FALSE;
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    $id_kasbon   = (int)$this->input->post('id_kasbon');
    $id_karyawan = (int)$this->input->post('id_karyawan');
    $periode     = $this->input->post('periode');
    $nominal_override = (float)str_replace(['.', ','], ['', '.'], $this->input->post('nominal') ?: 0);
    $created_by  = $this->session->userdata('id') ?: null;

    if (!$id_kasbon || !$id_karyawan || !$periode) {
      echo json_encode(['status' => 'error', 'message' => 'Parameter tidak lengkap']);
      return;
    }

    // Validasi periode: hanya angka, strip & dash
    if (!preg_match('/^\d{4}-\d{2}(-\d{2})?$/', $periode)) {
      echo json_encode(['status' => 'error', 'message' => 'Format periode tidak valid']);
      return;
    }

    $kasbon = $this->M_Kasbon->get_by_id($id_kasbon);
    if (!$kasbon || $kasbon['status'] !== 'aktif') {
      echo json_encode(['status' => 'error', 'message' => 'Kasbon tidak ditemukan atau sudah lunas']);
      return;
    }

    $nominal = $this->M_Kasbon->proses_cicilan($id_karyawan, $periode, $created_by, $nominal_override > 0 ? $nominal_override : null);

    if ($nominal === false) {
      echo json_encode(['status' => 'error', 'message' => 'Gagal memproses cicilan']);
      return;
    }

    echo json_encode([
      'status'  => 'success',
      'message' => 'Cicilan Rp ' . number_format($nominal, 0, ',', '.') . ' berhasil diproses',
      'nominal' => $nominal,
    ]);
  }

  // ── API: Proses Cicilan (dipanggil saat Generate Gaji) ─────
  public function proses_cicilan()
  {
    $this->db->db_debug = FALSE;
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    $id_karyawan = (int)$this->input->post('id_karyawan');
    $periode     = $this->input->post('periode'); // format: YYYY-MM
    $created_by  = $this->session->userdata('id') ?: null;

    if (!$id_karyawan || !$periode) {
      echo json_encode(['status' => 'error', 'message' => 'Parameter tidak lengkap']);
      return;
    }

    $nominal = $this->M_Kasbon->proses_cicilan($id_karyawan, $periode, $created_by);

    if ($nominal === false) {
      echo json_encode(['status' => 'skip', 'message' => 'Tidak ada kasbon aktif', 'nominal' => 0]);
      return;
    }

    echo json_encode(['status' => 'success', 'message' => 'Cicilan berhasil diproses', 'nominal' => $nominal]);
  }

  // ── API: Get Log ───────────────────────────────────────────
  public function get_log()
  {
    header('Content-Type: application/json');
    $id_kasbon = (int)$this->input->get('id_kasbon');
    echo json_encode($this->M_Kasbon->get_log($id_kasbon));
  }

  // ── API: Summary cards ─────────────────────────────────────
  public function get_summary()
  {
    header('Content-Type: application/json');
    echo json_encode([
      'total_piutang' => $this->M_Kasbon->get_total_piutang(),
      'jumlah_aktif'  => $this->M_Kasbon->count_by_status('aktif'),
      'jumlah_lunas'  => $this->M_Kasbon->count_by_status('lunas'),
    ]);
  }
}
