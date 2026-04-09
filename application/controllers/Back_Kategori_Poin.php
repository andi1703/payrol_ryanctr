<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_Kategori_Poin extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('M_Kategori_Pelanggaran');
    $this->load->helper('url');
    $this->load->library('form_validation');
    $this->load->database();
  }

  public function index()
  {
    $this->load->view('back/kategori_pelanggaran/V_Kategori_pelanggaran', ['title' => 'Kategori Pelanggaran']);
  }

  // ── Get All ───────────────────────────────────────────────
  public function get_kategori()
  {
    header('Content-Type: application/json');
    $aktif = $this->input->get('aktif') == '1';
    echo json_encode($this->M_Kategori_Pelanggaran->get_all($aktif));
  }

  // ── Get By ID ─────────────────────────────────────────────
  public function get_kategori_by_id()
  {
    header('Content-Type: application/json');
    $id   = $this->input->post('id');
    $data = $this->M_Kategori_Pelanggaran->get_by_id($id);
    echo $data
      ? json_encode(['status' => 'success', 'data' => $data])
      : json_encode(['status' => 'error',   'message' => 'Data tidak ditemukan']);
  }

  // ── Save (Insert/Update) ──────────────────────────────────
  public function save_kategori()
  {
    $this->db->db_debug = FALSE;
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required|trim|max_length[100]');
    if ($this->form_validation->run() == FALSE) {
      echo json_encode(['status' => 'error', 'message' => validation_errors()]);
      return;
    }

    $is_custom = (int)$this->input->post('is_custom');
    $nominal   = $is_custom ? 0 : (float)str_replace('.', '', $this->input->post('nominal') ?: '0');

    $data = [
      'nama_kategori' => $this->input->post('nama_kategori'),
      'nominal'       => $nominal,
      'nilai_poin'    => (int)$this->input->post('nilai_poin'),
      'is_custom'     => $is_custom,
      'warna'         => $this->input->post('warna') ?: '#ffffff',
      'aktif'         => 'Y',
      'urutan'        => (int)$this->input->post('urutan'),
    ];

    $stat = $this->input->post('stat');
    $ok   = ($stat === 'edit')
      ? $this->M_Kategori_Pelanggaran->update($this->input->post('id'), $data)
      : $this->M_Kategori_Pelanggaran->insert($data);

    echo $ok
      ? json_encode(['status' => 'success', 'message' => 'Kategori berhasil disimpan'])
      : json_encode(['status' => 'error',   'message' => 'Gagal menyimpan kategori']);
  }

  // ── Delete ────────────────────────────────────────────────
  public function delete_kategori()
  {
    $this->db->db_debug = FALSE;
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');
    $ok = $this->M_Kategori_Pelanggaran->delete($this->input->post('id'));
    echo $ok
      ? json_encode(['status' => 'success', 'message' => 'Kategori berhasil dihapus'])
      : json_encode(['status' => 'error',   'message' => 'Gagal hapus. Kategori sudah digunakan dalam data pelanggaran.']);
  }
}
