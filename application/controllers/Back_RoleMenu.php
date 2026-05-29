<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_RoleMenu extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->library('session');
    $this->load->helper('url');
    $this->load->model('M_RoleMenu');

    if (!$this->session->userdata('logged_in')) {
      redirect('login');
    }
    if ($this->session->userdata('id_role') != 1) {
      show_error('Akses Ditolak! Halaman ini hanya untuk Super Admin.', 403, 'Akses Terbatas');
    }
  }

  // ── Halaman Utama ──────────────────────────────────────────────────────
  public function index()
  {
    $this->db->select('id_role, nama_role');
    $roles = $this->db->get('tb_role')->result_array();

    $data['title']            = 'Kelola Menu Role';
    $data['roles']            = $roles;
    $data['menu_definitions'] = $this->M_RoleMenu->get_menu_definitions();
    $data['menus_per_role']   = [];

    foreach ($roles as $r) {
      $data['menus_per_role'][$r['id_role']] =
        $this->M_RoleMenu->get_menu_keys_by_role($r['id_role']);
    }

    $this->load->view('back/role_menu/V_RoleMenu', $data);
  }

  // ── AJAX Toggle satu menu item ─────────────────────────────────────────
  public function toggle()
  {
    header('Content-Type: application/json');

    $id_role  = (int) $this->input->post('id_role');
    $menu_key = $this->input->post('menu_key', TRUE);

    if (!$id_role || empty($menu_key)) {
      echo json_encode(['status' => 'error', 'message' => 'Parameter tidak valid.']);
      return;
    }

    // Super Admin (role 1) tidak boleh dicabut aksesnya
    if ($id_role == 1) {
      echo json_encode(['status' => 'error', 'message' => 'Akses Super Admin tidak bisa diubah.']);
      return;
    }

    $state = $this->M_RoleMenu->toggle($id_role, $menu_key);
    echo json_encode([
      'status'  => 'success',
      'state'   => $state,
      'message' => $state === 'enabled' ? 'Menu diaktifkan.' : 'Menu dinonaktifkan.',
    ]);
  }
}
