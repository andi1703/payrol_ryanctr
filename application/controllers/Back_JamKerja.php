<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_JamKerja extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('M_JamKerja');
    $this->load->helper('url');
    $this->load->library('form_validation');
    $this->load->library('session');
    $this->load->database();
  }

  public function index()
  {
    $data = ['title' => 'Jam Kerja Management'];
    $this->load->view('back/jam_kerja/V_JamKerja', $data);
  }

  public function add()
  {
    $data = [
      'title' => 'Tambah Jam Kerja',
      'form_title' => 'Tambah Jam kerja',
      'stat' => 'add',
      'master' => null,
      'details' => $this->get_default_details()
    ];
    $this->load->view('back/jam_kerja/V_JamKerja_form', $data);
  }

  public function edit($id)
  {
    $master = $this->M_JamKerja->get_master_by_id($id);
    if (!$master) {
      redirect('Back_JamKerja');
      return;
    }

    $details = $this->M_JamKerja->get_detail_by_master($id);
    $detail_map = $this->map_details_by_day($details);

    $data = [
      'title' => 'Edit Jam Kerja',
      'form_title' => 'Edit Jam kerja',
      'stat' => 'edit',
      'master' => $master,
      'details' => $detail_map
    ];

    $this->load->view('back/jam_kerja/V_JamKerja_form', $data);
  }

  public function get_data()
  {
    header('Content-Type: application/json');
    $data = $this->M_JamKerja->get_master_all();
    echo json_encode(['show_data' => $data]);
  }

  public function get_detail()
  {
    header('Content-Type: application/json');
    $id = $this->input->post('id');
    if (empty($id)) {
      echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
      return;
    }

    $master = $this->M_JamKerja->get_master_by_id($id);
    $details = $this->M_JamKerja->get_detail_by_master($id);

    if (!$master) {
      echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
      return;
    }

    echo json_encode([
      'status' => 'success',
      'master' => $master,
      'details' => $details
    ]);
  }

  public function save()
  {
    $this->form_validation->set_rules('nama', 'Nama', 'required|trim');

    if ($this->form_validation->run() == FALSE) {
      $msg = strip_tags(validation_errors());
      redirect('Back_JamKerja?status=error&message=' . urlencode($msg));
      return;
    }

    $stat = $this->input->post('stat');
    $id = $this->input->post('jam_kerja_master_id');

    $master_data = [
      'nama' => $this->input->post('nama'),
      'active' => $this->input->post('active') ? 'Y' : 'Y',
      'updated_at' => date('Y-m-d H:i:s')
    ];

    if ($stat !== 'edit') {
      $user_id = $this->session->userdata('user_id');
      $master_data['user_id'] = !empty($user_id) ? $user_id : 0;
      $master_data['created_at'] = date('Y-m-d H:i:s');
    }

    $details = $this->build_details_from_post();
    if ($details === false) {
      redirect('Back_JamKerja?status=error&message=' . urlencode('Jam kerja belum lengkap untuk semua hari'));
      return;
    }

    $this->db->trans_start();

    if ($stat === 'edit' && !empty($id)) {
      $this->M_JamKerja->update_master($id, $master_data);
      $this->M_JamKerja->replace_details($id, $details);
    } else {
      $new_id = $this->M_JamKerja->insert_master($master_data);
      $this->M_JamKerja->replace_details($new_id, $details);
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      redirect('Back_JamKerja?status=error&message=' . urlencode('Gagal menyimpan data'));
      return;
    }

    redirect('Back_JamKerja?status=success&message=' . urlencode('Data berhasil disimpan'));
  }

  public function delete_data()
  {
    header('Content-Type: application/json');
    $id = $this->input->post('id');

    if (empty($id)) {
      echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
      return;
    }

    $ok = $this->M_JamKerja->delete_master($id);
    if ($ok) {
      echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    } else {
      echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data']);
    }
  }

  private function get_days()
  {
    return ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  }

  private function get_default_details()
  {
    $defaults = [];
    foreach ($this->get_days() as $day) {
      $defaults[$day] = [
        'hari' => $day,
        'jam_masuk' => '07:30',
        'jam_telat' => '16:15',
        'jam_pulang' => '16:15',
        'active' => 'Y'
      ];
    }
    return $defaults;
  }

  private function map_details_by_day($details)
  {
    $map = $this->get_default_details();
    foreach ($details as $row) {
      $day = $row['hari'];
      $map[$day] = $row;
    }
    return $map;
  }

  private function build_details_from_post()
  {
    $jam_masuk = $this->input->post('jam_masuk');
    $jam_telat = $this->input->post('jam_telat');
    $jam_pulang = $this->input->post('jam_pulang');
    $active = $this->input->post('active');

    $details = [];
    foreach ($this->get_days() as $day) {
      $jm = isset($jam_masuk[$day]) ? $jam_masuk[$day] : '';
      $jt = isset($jam_telat[$day]) ? $jam_telat[$day] : '';
      $jp = isset($jam_pulang[$day]) ? $jam_pulang[$day] : '';
      $ac = isset($active[$day]) ? $active[$day] : 'Y';

      if ($jm === '' || $jt === '' || $jp === '') {
        return false;
      }

      $details[] = [
        'hari' => $day,
        'jam_masuk' => $jm,
        'jam_telat' => $jt,
        'jam_pulang' => $jp,
        'active' => $ac
      ];
    }

    return $details;
  }
}
