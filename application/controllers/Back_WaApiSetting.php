<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_WaApiSetting extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->helper(['url', 'form']);
    $this->load->library('session');
    $this->load->database();
    $this->load->model('M_WaApiSetting', 'mWaApiSetting');

    if (!$this->session->userdata('logged_in')) {
      redirect('login');
    }

    $id_role = (int) $this->session->userdata('id_role');
    $allowed_menus = $this->session->userdata('allowed_menus') ?: [];
    if ($id_role !== 1 && !in_array('setting_wa_api', $allowed_menus)) {
      show_error('Akses Ditolak! Anda tidak memiliki izin ke menu ini.', 403, 'Akses Terbatas');
    }
  }

  public function index()
  {
    $setting = $this->mWaApiSetting->get_setting();

    $token = (string) ($setting['api_token'] ?? '');
    $tokenMasked = $token === ''
      ? ''
      : str_repeat('*', max(8, strlen($token) - 4)) . substr($token, -4);

    $data = [
      'title' => 'Setting Token WA API',
      'setting' => $setting,
      'token_masked' => $tokenMasked,
      'has_token' => $token !== '',
    ];

    $this->load->view('back/penggajian/V_WA_API_Setting', $data);
  }

  public function api_get()
  {
    header('Content-Type: application/json');
    $setting = $this->mWaApiSetting->get_setting();
    $setting['api_token_masked'] = empty($setting['api_token']) ? '' : str_repeat('*', max(8, strlen($setting['api_token']) - 4)) . substr($setting['api_token'], -4);
    unset($setting['api_token']);

    echo json_encode([
      'status' => 'success',
      'data' => $setting,
    ]);
  }

  public function api_save()
  {
    header('Content-Type: application/json');

    if ($this->input->method() !== 'post') {
      echo json_encode(['status' => 'error', 'message' => 'Method tidak valid']);
      return;
    }

    $mode = trim((string) $this->input->post('mode', true));
    $api_url = trim((string) $this->input->post('api_url', true));
    $api_token = trim((string) $this->input->post('api_token'));

    if (!in_array($mode, ['wa_service', 'wa_api_token'], true)) {
      echo json_encode(['status' => 'error', 'message' => 'Mode WA tidak valid.']);
      return;
    }

    if ($mode === 'wa_api_token') {
      if ($api_url === '' || !filter_var($api_url, FILTER_VALIDATE_URL)) {
        echo json_encode(['status' => 'error', 'message' => 'API URL wajib dan harus valid untuk mode Token WA API.']);
        return;
      }

      if ($api_token === '') {
        $current = $this->mWaApiSetting->get_setting();
        if (empty($current['api_token'])) {
          echo json_encode(['status' => 'error', 'message' => 'Token WA API wajib diisi untuk mode Token WA API.']);
          return;
        }
        $api_token = (string) $current['api_token'];
      }
    } else {
      if ($api_url === '') {
        $api_url = 'https://api.fonnte.com/send';
      }
      if ($api_token === '') {
        $current = $this->mWaApiSetting->get_setting();
        $api_token = (string) ($current['api_token'] ?? '');
      }
    }

    $saved = $this->mWaApiSetting->save_setting($mode, $api_url, $api_token);
    if (!$saved) {
      echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan setting WA API.']);
      return;
    }

    $latest = $this->mWaApiSetting->get_setting();
    $latestToken = (string) ($latest['api_token'] ?? '');
    $masked = $latestToken === ''
      ? ''
      : str_repeat('*', max(8, strlen($latestToken) - 4)) . substr($latestToken, -4);

    echo json_encode([
      'status' => 'success',
      'message' => 'Setting WA API berhasil disimpan.',
      'has_token' => $latestToken !== '',
      'token_masked' => $masked,
      'updated_at' => $latest['updated_at'] ?? null,
    ]);
  }
}
