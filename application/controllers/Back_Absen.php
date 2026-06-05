<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_Absen extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('M_Absen');
    $this->load->model('M_Karyawan');
    $this->load->model('M_Cuti');
    $this->load->helper(['url', 'form']);
    $this->load->library(['form_validation', 'session']);
    $this->load->database();
  }

  /**
   * Dashboard Absen
   */
  public function index()
  {
    $data = [
      'title' => 'Dashboard Absen'
    ];
    $this->load->view('dashboard/V_Dashboard_Absen', $data);
  }

  /**
   * Get summary data (AJAX)
   */
  public function ajax_summary()
  {
    $res = $this->M_Absen->get_summary();
    header('Content-Type: application/json');
    echo json_encode($res);
  }

  /**
   * Get chart data (AJAX)
   */
  public function ajax_chart_data()
  {
    $hari = $this->input->get('hari') ?: 7;
    $res = $this->M_Absen->get_chart_data($hari);
    header('Content-Type: application/json');
    echo json_encode($res);
  }

  /**
   * Halaman scan absensi (untuk HP Admin)
   */
  public function scan()
  {
    $data = [
      'title' => 'Scan Absensi'
    ];
    $this->load->view('back/absen/V_Scan', $data);
  }

  /**
   * Halaman Laporan Absen Harian (dari tombol di scan page)
   */
  public function scan_laporan()
  {
    $data = [
      'title' => 'Log Kehadiran Harian'
    ];
    $this->load->view('back/absen/V_Scan_laporan', $data);
  }

  /**
   * Halaman: Daftar Absensi (hari ini / filter)
   */
  public function daftar()
  {
    $data = [
      'title' => 'Daftar Absensi'
    ];

    $this->load->view('back/absen/V_Daftar', $data);
  }

  /**
   * API: Scan Masuk
   * Method: POST
   * Untuk aplikasi HP Admin
   */
  public function api_scan_masuk()
  {
    header('Content-Type: application/json');

    try {
      // Validasi input
      $karyawan_id = $this->input->post('karyawan_id');
      $kategori_absen = $this->input->post('kategori_absen') ?: 'auto'; // auto, normal, backup, lembur
      $auto_detect_enabled = $this->input->post('auto_detect') !== 'false'; // Default: true

      if (!$karyawan_id) {
        echo json_encode(['status' => 'error', 'message' => 'Karyawan ID tidak valid']);
        return;
      }

      // Validasi karyawan exist
      $karyawan = $this->M_Karyawan->get_by_id($karyawan_id);
      if (!$karyawan) {
        echo json_encode(['status' => 'error', 'message' => 'Karyawan tidak ditemukan']);
        return;
      }

      // Handle foto upload (base64 atau multipart)
      $foto_path = $this->handle_foto_upload('foto_masuk', 'masuk');

      // Handle GPS location
      $gps = $this->input->post('gps');

      // Prepare data
      $data = [
        'karyawan_id' => $karyawan_id,
        'kategori_absen' => $kategori_absen,
        'jadwal_id' => $this->input->post('jadwal_id'),
        'foto_masuk' => $foto_path,
        'lokasi_masuk' => $gps,
        'device_masuk' => $this->input->post('device_info') ?: $this->input->user_agent()
      ];

      // Untuk backup: simpan data karyawan yang digantikan
      if ($kategori_absen === 'backup') {
        $data['karyawan_backup_untuk'] = $this->input->post('backup_untuk_karyawan_id');
        $data['alasan_backup'] = $this->input->post('alasan_backup');
      }

      // Untuk lembur: simpan keterangan
      if ($kategori_absen === 'lembur') {
        $data['keterangan'] = $this->input->post('keterangan');
      }

      // Proses scan masuk dengan auto-detection
      // Jika kategori = 'auto' atau auto_detect_enabled = true, gunakan auto-detection
      if ($auto_detect_enabled && ($kategori_absen === 'auto' || empty($kategori_absen))) {
        $result = $this->M_Absen->proses_scan_masuk_auto($data, true);
      } else {
        $result = $this->M_Absen->proses_scan_masuk($data);
      }

      // Tambah info karyawan ke response (gunakan fallback untuk nama/nik)
      if ($result['status'] == 'success') {
        $nama_karyawan = isset($karyawan['nama']) ? $karyawan['nama'] : (isset($karyawan['nama_karyawan']) ? $karyawan['nama_karyawan'] : '');
        $nik_karyawan = isset($karyawan['nip']) ? $karyawan['nip'] : (isset($karyawan['nik']) ? $karyawan['nik'] : '');

        $result['karyawan'] = [
          'nama' => $nama_karyawan,
          'nik' => $nik_karyawan
        ];
      }

      echo json_encode($result);
    } catch (Exception $e) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * API: Scan Pulang
   * Method: POST
   */
  public function api_scan_pulang()
  {
    header('Content-Type: application/json');

    // Validasi input
    $karyawan_id = $this->input->post('karyawan_id');
    $kategori_absen = $this->input->post('kategori_absen'); // Accept kategori parameter

    if (!$karyawan_id) {
      echo json_encode(['status' => 'error', 'message' => 'Karyawan ID tidak valid']);
      return;
    }

    // Validasi karyawan exist
    $karyawan = $this->M_Karyawan->get_by_id($karyawan_id);
    if (!$karyawan) {
      echo json_encode(['status' => 'error', 'message' => 'Karyawan tidak ditemukan']);
      return;
    }

    // Handle foto upload
    $foto_path = $this->handle_foto_upload('foto_pulang', 'pulang');

    // Handle GPS location
    $gps = $this->input->post('gps');

    // Prepare data
    $data = [
      'karyawan_id' => $karyawan_id,
      'kategori_absen' => $kategori_absen, // Pass kategori to model
      'foto_pulang' => $foto_path,
      'lokasi_pulang' => $gps,
      'device_pulang' => $this->input->post('device_info') ?: $this->input->user_agent()
    ];

    // Proses scan pulang
    $result = $this->M_Absen->proses_scan_pulang($data);

    // Tambah info karyawan ke response (gunakan fallback untuk nama/nik)
    if ($result['status'] == 'success') {
      $nama_karyawan = isset($karyawan['nama']) ? $karyawan['nama'] : (isset($karyawan['nama_karyawan']) ? $karyawan['nama_karyawan'] : '');
      $nik_karyawan = isset($karyawan['nip']) ? $karyawan['nip'] : (isset($karyawan['nik']) ? $karyawan['nik'] : '');

      $result['karyawan'] = [
        'nama' => $nama_karyawan,
        'nik' => $nik_karyawan
      ];
    }

    echo json_encode($result);
  }

  /**
   * API: Check absensi karyawan hari ini
   * UPDATED: Support night shift - cari dalam 48 jam terakhir, bukan hanya hari ini
   */
  public function api_check_absensi_today($karyawan_id)
  {
    header('Content-Type: application/json');

    if (!$karyawan_id) {
      echo json_encode(['status' => 'error', 'message' => 'Karyawan ID tidak valid']);
      return;
    }

    // Cari records dalam 18 jam terakhir (cukup untuk shift malam terpanjang ~9-10 jam + toleransi).
    // Sengaja dikurangi dari 48 jam agar sesi lupa-pulang dari hari-hari sebelumnya
    // tidak ikut muncul sebagai "sesi aktif" sehingga karyawan tidak terjebak di popup
    // multi-session saat ingin absen hari ini.
    $batas_waktu = date('Y-m-d H:i:s', strtotime('-18 hours'));

    $this->db->where('karyawan_id', $karyawan_id);
    $this->db->where('jam_scan_masuk >=', $batas_waktu);
    $this->db->order_by('jam_scan_masuk', 'DESC');
    $records = $this->db->get('tb_absensi')->result_array();

    echo json_encode([
      'status' => 'success',
      'count' => count($records),
      'data' => $records
    ]);
  }

  /**
   * API: Get ringkasan absensi hari ini (Enhanced dengan auto-shift info)
   * Method: GET
   * URL: /Back_Absen/api_attendance_summary/{karyawan_id}
   */
  public function api_attendance_summary($karyawan_id = null)
  {
    header('Content-Type: application/json');

    $karyawan_id = $karyawan_id ?: $this->input->get('karyawan_id');
    $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');

    if (!$karyawan_id) {
      echo json_encode(['status' => 'error', 'message' => 'Karyawan ID harus diisi']);
      return;
    }

    try {
      $summary = $this->M_Absen->get_today_attendance_summary($karyawan_id, $tanggal);

      echo json_encode([
        'status' => 'success',
        'data' => $summary,
        'message' => 'Berhasil mengambil ringkasan absensi'
      ]);
    } catch (Exception $e) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * API: Deteksi apakah scan adalah overtime
   * Method: GET
   * URL: /Back_Absen/api_detect_overtime
   * 
   * Digunakan untuk preview sebelum scan masuk
   */
  public function api_detect_overtime()
  {
    header('Content-Type: application/json');

    $karyawan_id = $this->input->get('karyawan_id');
    $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
    $waktu_scan = $this->input->get('waktu_scan') ?: date('H:i:s');

    if (!$karyawan_id) {
      echo json_encode(['status' => 'error', 'message' => 'Karyawan ID harus diisi']);
      return;
    }

    try {
      $detection = $this->M_Absen->detect_overtime_scan($karyawan_id, $tanggal, $waktu_scan);

      echo json_encode([
        'status' => 'success',
        'data' => $detection,
        'suggested_kategori' => $detection['is_overtime'] ? 'lembur' : 'normal',
        'message' => $detection['is_overtime']
          ? 'Scan ini akan dikategorikan sebagai LEMBUR'
          : 'Scan ini akan dikategorikan sebagai REGULER'
      ]);
    } catch (Exception $e) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * API: Check duplicate scan (validasi sebelum scan)
   * Method: GET
   * URL: /Back_Absen/api_check_duplicate
   */
  public function api_check_duplicate()
  {
    header('Content-Type: application/json');

    $karyawan_id = $this->input->get('karyawan_id');
    $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
    $kategori_absen = $this->input->get('kategori_absen') ?: 'normal';

    if (!$karyawan_id) {
      echo json_encode(['status' => 'error', 'message' => 'Karyawan ID harus diisi']);
      return;
    }

    try {
      $check = $this->M_Absen->check_duplicate_scan($karyawan_id, $tanggal, $kategori_absen);

      if ($check['is_duplicate']) {
        echo json_encode([
          'status' => 'warning',
          'is_duplicate' => true,
          'data' => $check,
          'message' => $check['message']
        ]);
      } else {
        echo json_encode([
          'status' => 'success',
          'is_duplicate' => false,
          'message' => 'Tidak ada duplikasi, aman untuk scan'
        ]);
      }
    } catch (Exception $e) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * API: Preview status check-in (tanpa menyimpan data)
   * Method: GET
   * URL: /Back_Absen/api_precheck_masuk?karyawan_id={id}
   * Digunakan untuk menampilkan popup konfirmasi sebelum check-in
   */
  public function api_precheck_masuk()
  {
    header('Content-Type: application/json');

    $karyawan_id = $this->input->get('karyawan_id');
    if (!$karyawan_id) {
      echo json_encode(['status' => 'error', 'message' => 'Karyawan ID tidak valid']);
      return;
    }

    $karyawan = $this->M_Karyawan->get_by_id($karyawan_id);
    if (!$karyawan) {
      echo json_encode(['status' => 'error', 'message' => 'Karyawan tidak ditemukan']);
      return;
    }

    $tanggal      = date('Y-m-d');
    $jam_sekarang = date('H:i:s');
    $hari_arr     = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $hari_ini     = $hari_arr[(int) date('w')];

    $jam_masuk_seharusnya = null;
    $jam_telat_batas      = null;
    $status_kehadiran     = 'hadir';
    $durasi_keterlambatan = 0;
    $durasi_formatted     = null;

    // Cek jadwal spesifik tanggal
    $this->db->where('karyawan_id', $karyawan_id);
    $this->db->where('tanggal', $tanggal);
    $this->db->where('status', 'aktif');
    $jadwal = $this->db->get('tb_jadwal_karyawan')->row_array();

    if ($jadwal) {
      $jam_masuk_seharusnya = $jadwal['jam_masuk'];
      $jam_telat_batas      = $jadwal['jam_telat'];
    } elseif (!empty($karyawan['jabatan'])) {
      $this->load->model('M_JabatanJamKerja');
      $jam_kerja = $this->M_JabatanJamKerja->get_jam_kerja_by_jabatan_hari(
        $karyawan['jabatan'],
        $hari_ini,
        $jam_sekarang
      );
      if ($jam_kerja) {
        $jam_masuk_seharusnya = $jam_kerja['jam_masuk'];
        $jam_telat_batas      = $jam_kerja['jam_telat'];
      }
    }

    // Hitung keterlambatan
    if ($jam_telat_batas && $jam_sekarang > $jam_telat_batas) {
      $status_kehadiran = 'telat';
      $ts_masuk = strtotime($tanggal . ' ' . $jam_masuk_seharusnya);
      $ts_now   = strtotime($tanggal . ' ' . $jam_sekarang);
      $selisih  = max(0, $ts_now - $ts_masuk);
      $jam_ket  = floor($selisih / 3600);
      $menit_ket = floor(($selisih % 3600) / 60);
      $durasi_keterlambatan = $selisih;

      if ($jam_ket > 0 && $menit_ket > 0) {
        $durasi_formatted = $jam_ket . ' jam ' . $menit_ket . ' menit';
      } elseif ($jam_ket > 0) {
        $durasi_formatted = $jam_ket . ' jam';
      } else {
        $durasi_formatted = $menit_ket . ' menit';
      }
    }

    echo json_encode([
      'status'               => 'success',
      'status_kehadiran'     => $status_kehadiran,
      'durasi_keterlambatan' => $durasi_keterlambatan,
      'durasi_formatted'     => $durasi_formatted,
      'jam_masuk_seharusnya' => $jam_masuk_seharusnya,
      'jam_sekarang'         => substr($jam_sekarang, 0, 5),
    ]);
  }

  /**
   * Handle foto upload (base64 atau multipart)
   */
  private function handle_foto_upload($field_name, $prefix)
  {
    // Check if base64 data exists
    $foto_base64 = $this->input->post($field_name . '_base64');
    if ($foto_base64) {
      return $this->save_base64_image($foto_base64, $prefix);
    }

    // Check for file upload
    if (isset($_FILES[$field_name]) && $_FILES[$field_name]['error'] == 0) {
      $config['upload_path'] = './uploads/absen/';
      $config['allowed_types'] = 'gif|jpg|jpeg|png';
      $config['max_size'] = 2048; // 2MB
      $config['file_name'] = $prefix . '_' . time() . '_' . uniqid();

      $this->load->library('upload', $config);

      if ($this->upload->do_upload($field_name)) {
        $upload_data = $this->upload->data();
        return 'uploads/absen/' . $upload_data['file_name'];
      }
    }

    return null;
  }

  /**
   * Save base64 image
   */
  private function save_base64_image($base64_string, $prefix)
  {
    // Remove base64 prefix if exists
    if (preg_match('/^data:image\/(\w+);base64,/', $base64_string, $type)) {
      $base64_string = substr($base64_string, strpos($base64_string, ',') + 1);
      $type = strtolower($type[1]); // jpg, png, gif
    } else {
      $type = 'jpg';
    }

    $base64_string = str_replace(' ', '+', $base64_string);
    $data = base64_decode($base64_string);

    if ($data === false) {
      return null;
    }

    $upload_path = './uploads/absen/';
    if (!is_dir($upload_path)) {
      mkdir($upload_path, 0777, true);
    }

    $filename = $prefix . '_' . time() . '_' . uniqid() . '.' . $type;
    $filepath = $upload_path . $filename;

    if (file_put_contents($filepath, $data)) {
      return 'uploads/absen/' . $filename;
    }

    return null;
  }

  /**
   * API: Get Sisa Hak Cuti Karyawan
   * Method: GET
   * Params: karyawan_id, tahun (optional)
   */
  public function api_get_sisa_cuti()
  {
    header('Content-Type: application/json');

    try {
      $karyawan_id = $this->input->get('karyawan_id');
      $tahun = $this->input->get('tahun') ?: date('Y');

      if (!$karyawan_id) {
        echo json_encode([
          'status' => 'error',
          'message' => 'Karyawan ID required'
        ]);
        return;
      }

      // Check if M_Cuti model is loaded
      if (!isset($this->M_Cuti)) {
        echo json_encode([
          'status' => 'error',
          'message' => 'Model M_Cuti tidak ter-load'
        ]);
        return;
      }

      $result = $this->M_Cuti->get_sisa_hak_cuti($karyawan_id, $tahun);
      echo json_encode($result);
    } catch (Exception $e) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Error: ' . $e->getMessage(),
        'debug' => [
          'file' => $e->getFile(),
          'line' => $e->getLine()
        ]
      ]);
    }
  }

  /**
   * API: Save Cuti Data
   * Method: POST
   * Untuk form input cuti di halaman scan
   */
  public function api_save_cuti()
  {
    header('Content-Type: application/json');

    try {
      // Get input
      $karyawan_id = $this->input->post('karyawan_id');
      $tanggal_mulai = $this->input->post('tanggal_mulai');
      $tanggal_selesai = $this->input->post('tanggal_selesai');
      $keterangan = $this->input->post('keterangan');
      $jenis_cuti = $this->input->post('jenis_cuti') ?: 'tahunan';
      $karyawan_pengganti_id = $this->input->post('karyawan_pengganti_id'); // Added: Karyawan Pengganti

      // Validation
      if (!$karyawan_id) {
        echo json_encode(['status' => 'error', 'message' => 'Karyawan ID tidak valid']);
        return;
      }
      if (!$tanggal_mulai || !$tanggal_selesai) {
        echo json_encode(['status' => 'error', 'message' => 'Tanggal mulai dan selesai harus diisi']);
        return;
      }
      if (!$keterangan || trim($keterangan) === '') {
        echo json_encode(['status' => 'error', 'message' => 'Keterangan/alasan cuti harus diisi']);
        return;
      }

      // Validate dates
      $start = new DateTime($tanggal_mulai);
      $end = new DateTime($tanggal_selesai);
      if ($end < $start) {
        echo json_encode(['status' => 'error', 'message' => 'Tanggal selesai harus setelah tanggal mulai']);
        return;
      }

      // Calculate days requested
      $interval = $start->diff($end);
      $jumlah_hari = $interval->days + 1;

      // Check for overlapping cuti
      $has_overlap = $this->M_Cuti->check_date_overlap($karyawan_id, $tanggal_mulai, $tanggal_selesai);
      if ($has_overlap) {
        echo json_encode([
          'status' => 'error',
          'message' => 'Tanggal cuti bertumpuk dengan pengajuan cuti yang sudah ada'
        ]);
        return;
      }

      // Check leave availability for jenis_cuti (tahunan or sakit)
      $tahun = date('Y', strtotime($tanggal_mulai));
      if (in_array($jenis_cuti, ['tahunan', 'sakit'])) {
        $availability = $this->M_Cuti->check_leave_availability($karyawan_id, $jumlah_hari, $tahun, $jenis_cuti);

        if (!$availability['is_available']) {
          echo json_encode([
            'status' => 'error',
            'message' => $availability['message'],
            'data' => [
              'sisa_cuti' => $availability['sisa_after_pending'],
              'diminta' => $availability['diminta']
            ]
          ]);
          return;
        }
      }

      // Prepare data
      $data = [
        'karyawan_id' => $karyawan_id,
        'tanggal_mulai' => $tanggal_mulai,
        'tanggal_selesai' => $tanggal_selesai,
        'keterangan' => $keterangan,
        'jenis_cuti' => $jenis_cuti,
        'status_approval' => 'pending' // Default pending, need approval
      ];

      // Add karyawan_pengganti_id if provided
      if ($karyawan_pengganti_id && $karyawan_pengganti_id !== '') {
        $data['karyawan_pengganti_id'] = $karyawan_pengganti_id;
      }

      // Insert
      $insert_id = $this->M_Cuti->insert($data);

      if ($insert_id) {
        echo json_encode([
          'status' => 'success',
          'message' => "Pengajuan cuti berhasil disimpan ({$jumlah_hari} hari). Menunggu persetujuan atasan.",
          'cuti_id' => $insert_id,
          'jumlah_hari' => $jumlah_hari
        ]);
      } else {
        echo json_encode([
          'status' => 'error',
          'message' => 'Gagal menyimpan data cuti'
        ]);
      }
    } catch (Exception $e) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Error: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * API: Check leave availability before submitting
   * Method: POST
   * For real-time validation
   */
  public function api_check_cuti_availability()
  {
    header('Content-Type: application/json');

    $karyawan_id = $this->input->post('karyawan_id');
    $tanggal_mulai = $this->input->post('tanggal_mulai');
    $tanggal_selesai = $this->input->post('tanggal_selesai');

    if (!$karyawan_id || !$tanggal_mulai || !$tanggal_selesai) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Parameter tidak lengkap'
      ]);
      return;
    }

    // Calculate days
    $start = new DateTime($tanggal_mulai);
    $end = new DateTime($tanggal_selesai);
    if ($end < $start) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Tanggal tidak valid'
      ]);
      return;
    }

    $interval = $start->diff($end);
    $jumlah_hari = $interval->days + 1;

    $tahun = date('Y', strtotime($tanggal_mulai));
    $jenis = $this->input->post('jenis_cuti') ?: 'tahunan';
    $result = $this->M_Cuti->check_leave_availability($karyawan_id, $jumlah_hari, $tahun, $jenis);

    echo json_encode($result);
  }

  /**
   * API: Simpan Data Ijin Karyawan
   * Method: POST
   */
  public function api_save_ijin()
  {
    header('Content-Type: application/json');

    try {
      $karyawan_id = $this->input->post('karyawan_id');
      $alasan      = $this->input->post('alasan');

      if (!$karyawan_id) {
        echo json_encode(['status' => 'error', 'message' => 'Karyawan ID tidak valid']);
        return;
      }
      if (!$alasan || trim($alasan) === '') {
        echo json_encode(['status' => 'error', 'message' => 'Alasan ijin harus diisi']);
        return;
      }

      $karyawan = $this->M_Karyawan->get_by_id($karyawan_id);
      if (!$karyawan) {
        echo json_encode(['status' => 'error', 'message' => 'Karyawan tidak ditemukan']);
        return;
      }

      $tanggal = date('Y-m-d');

      // Cek sudah ada record ijin hari ini
      $this->db->where('karyawan_id', $karyawan_id);
      $this->db->where('tanggal', $tanggal);
      $this->db->where('kategori_absen', 'ijin');
      $existing = $this->db->count_all_results('tb_absensi');
      if ($existing > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Data ijin karyawan ini sudah ada untuk hari ini']);
        return;
      }

      $data = [
        'karyawan_id'       => $karyawan_id,
        'tanggal'           => $tanggal,
        'kategori_absen'    => 'ijin',
        'status_kehadiran'  => 'ijin',
        'keterangan'        => $alasan,
        'jam_scan_masuk'    => null,
        'jam_scan_pulang'   => null,
      ];

      $this->db->insert('tb_absensi', $data);
      $insert_id = $this->db->insert_id();

      if ($insert_id) {
        echo json_encode([
          'status'  => 'success',
          'message' => 'Data ijin ' . $karyawan['nama'] . ' berhasil disimpan',
          'id'      => $insert_id
        ]);
      } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data ijin']);
      }
    } catch (Exception $e) {
      echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
  }

  /**
   * API: Simpan Data Sakit Karyawan
   * Method: POST
   */
  public function api_save_sakit()
  {
    header('Content-Type: application/json');

    try {
      $karyawan_id  = $this->input->post('karyawan_id');
      $keterangan   = $this->input->post('keterangan');

      if (!$karyawan_id) {
        echo json_encode(['status' => 'error', 'message' => 'Karyawan ID tidak valid']);
        return;
      }
      if (!$keterangan || trim($keterangan) === '') {
        echo json_encode(['status' => 'error', 'message' => 'Keterangan sakit harus diisi']);
        return;
      }

      $karyawan = $this->M_Karyawan->get_by_id($karyawan_id);
      if (!$karyawan) {
        echo json_encode(['status' => 'error', 'message' => 'Karyawan tidak ditemukan']);
        return;
      }

      $tanggal = date('Y-m-d');

      // Cek sudah ada record sakit hari ini
      $this->db->where('karyawan_id', $karyawan_id);
      $this->db->where('tanggal', $tanggal);
      $this->db->where('kategori_absen', 'sakit');
      $existing = $this->db->count_all_results('tb_absensi');
      if ($existing > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Data sakit karyawan ini sudah ada untuk hari ini']);
        return;
      }

      $data = [
        'karyawan_id'       => $karyawan_id,
        'tanggal'           => $tanggal,
        'kategori_absen'    => 'sakit',
        'status_kehadiran'  => 'sakit',
        'keterangan'        => $keterangan,
        'jam_scan_masuk'    => null,
        'jam_scan_pulang'   => null,
      ];

      $this->db->insert('tb_absensi', $data);
      $insert_id = $this->db->insert_id();

      if ($insert_id) {
        echo json_encode([
          'status'  => 'success',
          'message' => 'Data sakit ' . $karyawan['nama'] . ' berhasil disimpan',
          'id'      => $insert_id
        ]);
      } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data sakit']);
      }
    } catch (Exception $e) {
      echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
  }

  /**
   * API: Karyawan yang belum absen hari ini
   * Method: GET
   */
  public function api_belum_absen()
  {
    header('Content-Type: application/json');

    try {
      $today = date('Y-m-d');

      // Get all active employees
      $this->db->select('k.id as karyawan_id, k.nama, k.nip, k.jabatan');
      $this->db->from('tb_karyawan k');
      $this->db->where('k.active', 'Y');
      $this->db->order_by('k.nama', 'ASC');
      $semua = $this->db->get()->result_array();

      // Get karyawan_id yang sudah absen hari ini (scan masuk ATAU tercatat ijin/sakit/cuti)
      $this->db->select('karyawan_id');
      $this->db->from('tb_absensi');
      $this->db->where('tanggal', $today);
      $sudah_rows = $this->db->get()->result_array();
      $sudah_ids = array_column($sudah_rows, 'karyawan_id');

      // Filter: karyawan aktif yang tidak ada di tb_absensi hari ini
      $belum = array_filter($semua, function ($k) use ($sudah_ids) {
        return !in_array($k['karyawan_id'], $sudah_ids);
      });

      echo json_encode([
        'status' => 'success',
        'total'  => count($belum),
        'data'   => array_values($belum)
      ]);
    } catch (Exception $e) {
      echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
  }
}
