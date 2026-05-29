<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_User extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->library('session');
    $this->load->helper('url');
    $this->load->library('form_validation');
    $this->load->model('M_user');

    // Hanya Super Admin (id_role = 1) yang boleh akses
    if (!$this->session->userdata('logged_in')) {
      redirect('login');
    }
    if ($this->session->userdata('id_role') != 1) {
      show_error('Akses Ditolak! Halaman ini hanya untuk Super Admin.', 403, 'Akses Terbatas');
    }
  }

  // ────────────────────────────────────────────────
  //  Halaman List Management User
  // ────────────────────────────────────────────────
  public function index()
  {
    $data['title']          = 'Kelola Admin & Hak Akses';
    $data['users']          = $this->M_user->get_all_users();
    $data['roles']          = $this->M_user->get_all_roles();
    $data['karyawan_opsi']  = $this->M_user->get_karyawan_tanpa_user();
    $this->load->view('back/user/V_User', $data);
  }

  // ────────────────────────────────────────────────
  //  AJAX: ambil detail user untuk mode Edit
  // ────────────────────────────────────────────────
  public function get_detail_ajax($id_user)
  {
    $user = $this->M_user->get_user_by_id($id_user);
    header('Content-Type: application/json');
    echo json_encode($user ?: []);
  }

  // ────────────────────────────────────────────────
  //  Proses Tambah Admin Baru
  // ────────────────────────────────────────────────
  public function tambah_proses()
  {
    $this->db->db_debug = FALSE;
    header('Content-Type: application/json');

    $this->form_validation->set_rules('id_karyawan', 'Karyawan', 'required');
    $this->form_validation->set_rules('username',    'Username',  'required|trim|is_unique[tb_user.username]');
    $this->form_validation->set_rules('password',    'Password',  'required|min_length[6]');
    $this->form_validation->set_rules('id_role',     'Role',      'required');

    if ($this->form_validation->run() == FALSE) {
      echo json_encode(['status' => 'error', 'message' => validation_errors()]);
      return;
    }

    $data = [
      'id_karyawan' => $this->input->post('id_karyawan'),
      'username'    => $this->input->post('username', TRUE),
      'password'    => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
      'id_role'     => $this->input->post('id_role'),
      'is_active'   => 1,
    ];

    $this->M_user->insert_user($data);
    echo json_encode(['status' => 'success', 'message' => 'Akun Administrator berhasil didaftarkan!']);
  }

  // ────────────────────────────────────────────────
  //  Proses Edit / Update Hak Akses & Password
  // ────────────────────────────────────────────────
  public function edit_proses()
  {
    $this->db->db_debug = FALSE;
    header('Content-Type: application/json');

    $id_user      = $this->input->post('id_user');
    $current_user = $this->M_user->get_user_by_id($id_user);

    // Validasi unique username hanya jika username berubah
    $unique_check = ($this->input->post('username') != $current_user['username'])
      ? '|is_unique[tb_user.username]'
      : '';

    $this->form_validation->set_rules('username', 'Username', 'required|trim' . $unique_check);
    $this->form_validation->set_rules('id_role',  'Role',     'required');

    if ($this->form_validation->run() == FALSE) {
      echo json_encode(['status' => 'error', 'message' => validation_errors()]);
      return;
    }

    $data = [
      'username'  => $this->input->post('username', TRUE),
      'id_role'   => $this->input->post('id_role'),
      'is_active' => $this->input->post('is_active'),
    ];

    // Update password hanya jika field password diisi
    if (!empty($this->input->post('password'))) {
      $data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
    }

    $this->M_user->update_user($id_user, $data);
    echo json_encode(['status' => 'success', 'message' => 'Data akun admin berhasil diperbarui!']);
  }

  // ────────────────────────────────────────────────
  //  Proses Hapus Akun Admin
  // ────────────────────────────────────────────────
  public function hapus_proses($id_user)
  {
    header('Content-Type: application/json');

    // Cegah hapus akun sendiri (jika sudah ada session)
    $session_user = $this->session->userdata('user_id');
    if ($session_user && $id_user == $session_user) {
      echo json_encode(['status' => 'error', 'message' => 'Anda tidak bisa menghapus akun yang sedang digunakan!']);
      return;
    }

    $this->M_user->delete_user($id_user);
    echo json_encode(['status' => 'success', 'message' => 'Akun Administrator berhasil dihapus.']);
  }
}
