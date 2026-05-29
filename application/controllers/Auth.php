<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->helper('url');
    $this->load->library('session');
    $this->load->database();
  }

  // ─── Halaman Login ───────────────────────────────────────────────────────
  public function index()
  {
    if ($this->session->userdata('logged_in')) {
      redirect('dashboard');
    }
    $this->load->view('auth/V_Login');
  }

  // ─── Proses Login (AJAX POST) ────────────────────────────────────────────
  public function proses()
  {
    header('Content-Type: application/json');

    $username = $this->input->post('username', TRUE);
    $password = $this->input->post('password');

    if (empty($username) || empty($password)) {
      echo json_encode(['status' => 'error', 'message' => 'Username dan password harus diisi.']);
      return;
    }

    $this->db->select('tb_user.id_user, tb_user.username, tb_user.password,
                           tb_user.id_role, tb_user.is_active,
                           tb_role.nama_role,
                           tb_karyawan.nama, tb_karyawan.nip');
    $this->db->from('tb_user');
    $this->db->join('tb_role',     'tb_user.id_role     = tb_role.id_role');
    $this->db->join('tb_karyawan', 'tb_user.id_karyawan = tb_karyawan.id');
    $this->db->where('tb_user.username', $username);
    $user = $this->db->get()->row_array();

    if (!$user) {
      echo json_encode(['status' => 'error', 'message' => 'Username tidak ditemukan.']);
      return;
    }

    if ($user['is_active'] != 1) {
      echo json_encode(['status' => 'error', 'message' => 'Akun Anda dinonaktifkan. Hubungi Super Admin.']);
      return;
    }

    if (!password_verify($password, $user['password'])) {
      echo json_encode(['status' => 'error', 'message' => 'Password salah.']);
      return;
    }

    // Ambil daftar menu yang diizinkan untuk role ini
    $this->load->model('M_RoleMenu');
    $allowed_menus = $this->M_RoleMenu->get_menu_keys_by_role($user['id_role']);

    // Simpan session
    $this->session->set_userdata([
      'logged_in'     => TRUE,
      'user_id'       => $user['id_user'],
      'id_role'       => $user['id_role'],
      'username'      => $user['username'],
      'nama'          => $user['nama'],
      'nip'           => $user['nip'],
      'nama_role'     => $user['nama_role'],
      'allowed_menus' => $allowed_menus,
    ]);

    echo json_encode([
      'status'   => 'success',
      'message'  => 'Login berhasil! Mengalihkan...',
      'redirect' => base_url('dashboard'),
    ]);
  }

  // ─── Logout ──────────────────────────────────────────────────────────────
  public function logout()
  {
    $this->session->sess_destroy();
    redirect('login');
  }
}
