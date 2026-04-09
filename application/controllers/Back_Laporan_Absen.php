<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Laporan Absensi
 * Mengelola semua laporan terkait absensi karyawan
 */
class Back_Laporan_Absen extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('M_Absen');
    $this->load->model('M_Karyawan');
    $this->load->model('M_Cuti'); // Load model cuti untuk integrasi
    $this->load->helper(['url', 'form']);
    $this->load->library(['form_validation', 'session']);
    $this->load->database();
  }

  /**
   * Halaman Utama Laporan Absensi
   * Menampilkan laporan dengan filter (harian, periode, bulanan)
   */
  public function index()
  {
    $data = [
      'title' => 'Laporan Absensi'
    ];
    $this->load->view('back/laporan_absen/V_Laporan_Absen', $data);
  }

  /**
   * Get Laporan Absensi (AJAX)
   * Mengambil data absensi berdasarkan filter
   */
  public function get_laporan_absensi()
  {
    header('Content-Type: application/json');

    try {
      $filter_type = $this->input->get('filter_type');
      $filters = [];

      if ($filter_type === 'harian') {
        $tanggal = $this->input->get('tanggal');
        if (!$tanggal) {
          echo json_encode(['status' => 'error', 'message' => 'Tanggal tidak valid']);
          return;
        }
        $filters['tanggal'] = $tanggal;
      } elseif ($filter_type === 'periode') {
        $tanggal_mulai = $this->input->get('tanggal_mulai');
        $tanggal_selesai = $this->input->get('tanggal_selesai');

        if (!$tanggal_mulai || !$tanggal_selesai) {
          echo json_encode(['status' => 'error', 'message' => 'Periode tidak valid']);
          return;
        }

        $filters['tanggal_mulai'] = $tanggal_mulai;
        $filters['tanggal_selesai'] = $tanggal_selesai;
      } elseif ($filter_type === 'bulanan') {
        $bulan = $this->input->get('bulan');
        $tahun = $this->input->get('tahun');

        if (!$bulan || !$tahun) {
          echo json_encode(['status' => 'error', 'message' => 'Bulan/Tahun tidak valid']);
          return;
        }

        // Set tanggal mulai dan selesai berdasarkan bulan
        $filters['tanggal_mulai'] = $tahun . '-' . $bulan . '-01';
        $filters['tanggal_selesai'] = date('Y-m-t', strtotime($filters['tanggal_mulai']));
      }

      // Filter karyawan dan jabatan
      $karyawan_id = $this->input->get('karyawan_id');
      $jabatan_id = $this->input->get('jabatan_id');

      if ($karyawan_id) {
        $filters['karyawan_id'] = $karyawan_id;
      }

      if ($jabatan_id) {
        // Support multiple jabatan IDs (comma-separated)
        $this->load->model('M_Jabatan');
        $ids = array_filter(array_map('trim', explode(',', $jabatan_id)));
        if (count($ids) === 1) {
          // Single jabatan — existing behaviour
          $jabatan_data = $this->M_Jabatan->get_by_id($ids[0]);
          if ($jabatan_data && isset($jabatan_data['jabatan'])) {
            $filters['jabatan_nama'] = $jabatan_data['jabatan'];
          }
        } else {
          // Multiple jabatan — collect names for where_in
          $jabatan_names = [];
          foreach ($ids as $id) {
            $jabatan_data = $this->M_Jabatan->get_by_id($id);
            if ($jabatan_data && isset($jabatan_data['jabatan'])) {
              $jabatan_names[] = $jabatan_data['jabatan'];
            }
          }
          if (!empty($jabatan_names)) {
            $filters['jabatan_nama_list'] = $jabatan_names;
          }
        }
      }

      // Load model dan ambil data
      $data = $this->M_Absen->get_absensi($filters);

      // ===== INTEGRASI DATA CUTI =====
      // Ambil data cuti yang sudah approved untuk date range yang sama
      $cuti_data = $this->M_Cuti->get_approved_cuti_for_attendance($filters);

      // Merge absensi data dengan cuti data
      // Strategi: Hanya tambahkan cuti jika tidak ada record absensi untuk hari itu
      $merged_data = $data;

      // Create index of existing attendance records by karyawan_id and tanggal
      $attendance_index = [];
      foreach ($data as $record) {
        $key = $record['karyawan_id'] . '_' . $record['tanggal'];
        $attendance_index[$key] = true;
      }

      // Add cuti records only if no attendance record exists for that employee-date combination
      foreach ($cuti_data as $cuti_record) {
        $key = $cuti_record['karyawan_id'] . '_' . $cuti_record['tanggal'];

        // Only add if no attendance record exists
        if (!isset($attendance_index[$key])) {
          $merged_data[] = $cuti_record;
        }
      }

      // Sort merged data by tanggal and nama_karyawan
      usort($merged_data, function ($a, $b) {
        $date_compare = strcmp($b['tanggal'], $a['tanggal']); // DESC by date
        if ($date_compare !== 0) {
          return $date_compare;
        }
        return strcmp($a['nama_karyawan'], $b['nama_karyawan']); // ASC by name
      });

      echo json_encode([
        'status' => 'success',
        'data' => $merged_data,
        'filter' => $filters,
        'debug' => [
          'attendance_count' => count($data),
          'cuti_count' => count($cuti_data),
          'merged_count' => count($merged_data)
        ]
      ]);
    } catch (Exception $e) {
      log_message('error', 'Error get_laporan_absensi: ' . $e->getMessage());
      echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * Export Laporan ke Excel
   * Format: HTML Table (compatible dengan Excel)
   */
  public function export_laporan()
  {
    try {
      $filter_type = $this->input->get('filter_type');
      $filters = [];

      // Parse filters (sama seperti get_laporan_absensi)
      if ($filter_type === 'harian') {
        $tanggal = $this->input->get('tanggal');
        $filters['tanggal'] = $tanggal;
        $filename = 'Laporan_Absensi_' . $tanggal . '.xls';
      } elseif ($filter_type === 'periode') {
        $tanggal_mulai = $this->input->get('tanggal_mulai');
        $tanggal_selesai = $this->input->get('tanggal_selesai');
        $filters['tanggal_mulai'] = $tanggal_mulai;
        $filters['tanggal_selesai'] = $tanggal_selesai;
        $filename = 'Laporan_Absensi_' . $tanggal_mulai . '_sd_' . $tanggal_selesai . '.xls';
      } elseif ($filter_type === 'bulanan') {
        $bulan = $this->input->get('bulan');
        $tahun = $this->input->get('tahun');
        $filters['tanggal_mulai'] = $tahun . '-' . $bulan . '-01';
        $filters['tanggal_selesai'] = date('Y-m-t', strtotime($filters['tanggal_mulai']));
        $filename = 'Laporan_Absensi_' . $tahun . '_' . $bulan . '.xls';
      }

      // Get data
      $data = $this->M_Absen->get_absensi($filters);

      // ===== INTEGRASI DATA CUTI (sama seperti di get_laporan_absensi) =====
      $cuti_data = $this->M_Cuti->get_approved_cuti_for_attendance($filters);

      // Merge data
      $merged_data = $data;
      $attendance_index = [];
      foreach ($data as $record) {
        $key = $record['karyawan_id'] . '_' . $record['tanggal'];
        $attendance_index[$key] = true;
      }

      foreach ($cuti_data as $cuti_record) {
        $key = $cuti_record['karyawan_id'] . '_' . $cuti_record['tanggal'];
        if (!isset($attendance_index[$key])) {
          $merged_data[] = $cuti_record;
        }
      }

      // Sort by date and name
      usort($merged_data, function ($a, $b) {
        $date_compare = strcmp($a['tanggal'], $b['tanggal']); // ASC for export
        if ($date_compare !== 0) {
          return $date_compare;
        }
        return strcmp($a['nama_karyawan'], $b['nama_karyawan']);
      });

      // Use merged data for export
      $data = $merged_data;

      // Generate Excel using HTML table
      header("Content-Type: application/vnd.ms-excel");
      header("Content-Disposition: attachment; filename=\"$filename\"");
      header("Pragma: no-cache");
      header("Expires: 0");

      echo '<html>';
      echo '<head>';
      echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
      echo '<style>';
      echo 'table { border-collapse: collapse; width: 100%; }';
      echo 'th, td { border: 1px solid black; padding: 8px; text-align: left; }';
      echo 'th { background-color: #4472C4; color: white; font-weight: bold; }';
      echo '</style>';
      echo '</head>';
      echo '<body>';

      echo '<h2>LAPORAN ABSENSI KARYAWAN</h2>';
      echo '<h3>Ryan Catering</h3>';
      echo '<p><strong>Periode:</strong> ';
      if ($filter_type === 'harian') {
        echo date('d F Y', strtotime($filters['tanggal']));
      } else {
        echo date('d F Y', strtotime($filters['tanggal_mulai'])) . ' s/d ' . date('d F Y', strtotime($filters['tanggal_selesai']));
      }
      echo '</p>';
      echo '<p><strong>Dicetak:</strong> ' . date('d F Y H:i:s') . '</p>';
      echo '<br>';

      echo '<table>';
      echo '<thead>';
      echo '<tr>';
      echo '<th>No</th>';
      echo '<th>NIP</th>';
      echo '<th>Nama Karyawan</th>';
      echo '<th>Jabatan</th>';
      echo '<th>Tanggal</th>';
      echo '<th>Shift</th>';
      echo '<th>Jam Masuk</th>';
      echo '<th>Jam Pulang</th>';
      echo '<th>Durasi Kerja (menit)</th>';
      echo '<th>Telat (menit)</th>';
      echo '<th>Status</th>';
      echo '<th>Keterangan</th>';
      echo '</tr>';
      echo '</thead>';
      echo '<tbody>';

      if (!empty($data)) {
        $no = 1;
        foreach ($data as $row) {
          echo '<tr>';
          echo '<td>' . $no++ . '</td>';
          echo '<td>' . ($row['nik'] ?? '-') . '</td>';
          echo '<td>' . ($row['nama_karyawan'] ?? '-') . '</td>';
          echo '<td>' . ($row['nama_jabatan'] ?? '-') . '</td>';
          echo '<td>' . ($row['tanggal'] ?? '-') . '</td>';
          echo '<td>' . (isset($row['shift']) ? strtoupper($row['shift']) : '-') . '</td>';
          echo '<td>' . $this->format_time_display($row['jam_scan_masuk'] ?? null) . '</td>';
          echo '<td>' . $this->format_time_display($row['jam_scan_pulang'] ?? null) . '</td>';
          echo '<td>' . ($row['durasi_kerja'] ?? '0') . '</td>';
          echo '<td>' . ($row['durasi_keterlambatan'] ?? '0') . '</td>';
          echo '<td>' . strtoupper($row['status_kehadiran'] ?? '-') . '</td>';
          echo '<td>' . ($row['keterangan_lengkap'] ?? $row['keterangan'] ?? '-') . '</td>';
          echo '</tr>';
        }

        // Summary row
        $total_hadir = 0;
        $total_telat = 0;
        $total_izin = 0;
        $total_alpha = 0;

        foreach ($data as $row) {
          $status = strtolower($row['status_kehadiran'] ?? '');
          if ($status === 'hadir') $total_hadir++;
          else if ($status === 'telat') $total_telat++;
          else if ($status === 'izin' || $status === 'sakit') $total_izin++;
          else if ($status === 'alpha') $total_alpha++;
        }

        echo '<tr style="background-color: #E7E6E6; font-weight: bold;">';
        echo '<td colspan="10">RINGKASAN</td>';
        echo '<td colspan="3">';
        echo 'Hadir: ' . $total_hadir . ' | ';
        echo 'Telat: ' . $total_telat . ' | ';
        echo 'Izin: ' . $total_izin . ' | ';
        echo 'Alpha: ' . $total_alpha;
        echo '</td>';
        echo '</tr>';
      } else {
        echo '<tr><td colspan="13" style="text-align:center;">Tidak ada data</td></tr>';
      }

      echo '</tbody>';
      echo '</table>';
      echo '</body>';
      echo '</html>';
    } catch (Exception $e) {
      echo 'Error: ' . $e->getMessage();
    }
  }

  /**
   * Laporan Harian (AJAX) - Untuk kompatibilitas dengan dashboard
   */
  public function laporan_harian()
  {
    header('Content-Type: application/json');

    $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
    $data = $this->M_Absen->laporan_harian($tanggal);

    echo json_encode(['status' => 'success', 'data' => $data]);
  }

  /**
   * API Log Kehadiran Harian per Jabatan
   * Menampilkan semua karyawan aktif + status: hadir/telat/ijin/sakit/cuti/alfa
   * Dikelompokkan berdasarkan jabatan
   */
  public function api_log_harian_jabatan()
  {
    header('Content-Type: application/json');

    $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');

    // 1. Get today's absensi records
    $absensi_hari_ini = $this->M_Absen->laporan_harian($tanggal);

    // 2. Get all active karyawan
    $semua_karyawan = $this->db->query("
      SELECT id AS karyawan_id, nama, nip, COALESCE(jabatan, '-') AS jabatan
      FROM tb_karyawan
      WHERE active = 1
      ORDER BY jabatan ASC, nama ASC
    ")->result_array();

    // 3. Map absensi by karyawan_id (take latest record per karyawan)
    $map_absensi = [];
    foreach ($absensi_hari_ini as $row) {
      $kid = $row['karyawan_id'];
      // Prioritize: regular > ijin/sakit/cuti > backup
      if (!isset($map_absensi[$kid])) {
        $map_absensi[$kid] = $row;
      } elseif ($row['kategori_absen'] === 'regular') {
        $map_absensi[$kid] = $row;
      }
    }

    // 4. Build result grouped by jabatan
    $by_jabatan = [];
    foreach ($semua_karyawan as $karyawan) {
      $jabatan = $karyawan['jabatan'] ?: '-';
      $kid     = $karyawan['karyawan_id'];

      if (isset($map_absensi[$kid])) {
        $rec    = $map_absensi[$kid];
        $kat    = $rec['kategori_absen'];
        $status = $rec['status_kehadiran'] ?? 'hadir';

        // Determine display status
        if ($kat === 'ijin')   $status_label = 'ijin';
        elseif ($kat === 'sakit') $status_label = 'sakit';
        elseif ($kat === 'cuti')  $status_label = 'cuti';
        elseif ($status === 'telat') $status_label = 'telat';
        else $status_label = 'hadir';

        // Format jam masuk
        $jam_masuk = '-';
        if (!empty($rec['jam_scan_masuk'])) {
          $jam_masuk = date('H:i', strtotime($rec['jam_scan_masuk']));
        }
        $jam_pulang = '-';
        if (!empty($rec['jam_scan_pulang'])) {
          $jam_pulang = date('H:i', strtotime($rec['jam_scan_pulang']));
        }

        $entry = [
          'karyawan_id' => $kid,
          'nama'        => $karyawan['nama'],
          'nip'         => $karyawan['nip'],
          'jabatan'     => $jabatan,
          'jam_masuk'   => $jam_masuk,
          'jam_pulang'  => $jam_pulang,
          'status'      => $status_label,
          'kategori'    => $kat,
          'keterangan'  => $rec['keterangan'] ?? '',
        ];
      } else {
        // Alfa - no record today
        $entry = [
          'karyawan_id' => $kid,
          'nama'        => $karyawan['nama'],
          'nip'         => $karyawan['nip'],
          'jabatan'     => $jabatan,
          'jam_masuk'   => '-',
          'jam_pulang'  => '-',
          'status'      => 'alfa',
          'kategori'    => '-',
          'keterangan'  => '',
        ];
      }

      if (!isset($by_jabatan[$jabatan])) {
        $by_jabatan[$jabatan] = ['jabatan' => $jabatan, 'karyawan' => []];
      }
      $by_jabatan[$jabatan]['karyawan'][] = $entry;
    }

    // 5. Sort jabatan alphabetically, reindex
    ksort($by_jabatan);
    $result = array_values($by_jabatan);

    echo json_encode([
      'status'  => 'success',
      'tanggal' => $tanggal,
      'data'    => $result,
    ]);
  }

  /**
   * API: Log Absen Harian - hanya karyawan yang sudah scan
   * GET ?tanggal=YYYY-MM-DD
   */
  public function api_scan_harian()
  {
    header('Content-Type: application/json');

    $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');

    // Ambil record absensi hari ini (hanya yang ada record = sudah scan)
    $absensi = $this->M_Absen->laporan_harian($tanggal);

    if (empty($absensi)) {
      echo json_encode(['status' => 'success', 'tanggal' => $tanggal, 'total' => 0, 'data' => []]);
      return;
    }

    // De-duplicate per karyawan: prioritaskan regular/normal
    $map = [];
    foreach ($absensi as $rec) {
      $kid = $rec['karyawan_id'];
      $kat = $rec['kategori_absen'] ?? '';
      if (!isset($map[$kid])) {
        $map[$kid] = $rec;
      } elseif (in_array($kat, ['regular', 'normal'])) {
        $map[$kid] = $rec;
      }
    }

    // Build output grouped by jabatan
    $by_jabatan = [];
    foreach ($map as $rec) {
      $jabatan    = $rec['nama_jabatan'] ?? '-';
      $kat        = $rec['kategori_absen'] ?? '-';
      $status_keh = $rec['status_kehadiran'] ?? 'hadir';

      if ($kat === 'ijin')        $status_label = 'ijin';
      elseif ($kat === 'sakit')   $status_label = 'sakit';
      elseif ($kat === 'cuti')    $status_label = 'cuti';
      elseif ($status_keh === 'telat') $status_label = 'telat';
      else                         $status_label = 'hadir';

      $jam_masuk  = '-';
      if (!empty($rec['jam_scan_masuk'])) {
        $jam_masuk = date('H:i', strtotime($rec['jam_scan_masuk']));
      }
      $jam_pulang = '-';
      if (!empty($rec['jam_scan_pulang'])) {
        $jam_pulang = date('H:i', strtotime($rec['jam_scan_pulang']));
      }

      // Hitung menit telat
      $menit_telat = 0;
      if ($status_label === 'telat' && !empty($rec['durasi_keterlambatan'])) {
        $menit_telat = (int) $rec['durasi_keterlambatan'];
      }

      $entry = [
        'karyawan_id' => $rec['karyawan_id'],
        'nama'        => $rec['nama_karyawan'],
        'nip'         => $rec['nik'],
        'jabatan'     => $jabatan,
        'jam_masuk'   => $jam_masuk,
        'jam_pulang'  => $jam_pulang,
        'status'      => $status_label,
        'kategori'    => $kat,
        'menit_telat' => $menit_telat,
      ];

      if (!isset($by_jabatan[$jabatan])) {
        $by_jabatan[$jabatan] = ['jabatan' => $jabatan, 'karyawan' => []];
      }
      $by_jabatan[$jabatan]['karyawan'][] = $entry;
    }

    // Urutkan jabatan A-Z, karyawan A-Z
    ksort($by_jabatan);
    foreach ($by_jabatan as &$jab) {
      usort($jab['karyawan'], function ($a, $b) {
        return strcmp($a['nama'], $b['nama']);
      });
    }

    $result = array_values($by_jabatan);

    echo json_encode([
      'status'  => 'success',
      'tanggal' => $tanggal,
      'total'   => count($map),
      'data'    => $result,
    ]);
  }

  /**
   * Laporan Keterlambatan
   */
  public function laporan_keterlambatan()
  {
    header('Content-Type: application/json');

    $bulan = $this->input->get('bulan') ?: date('m');
    $tahun = $this->input->get('tahun') ?: date('Y');

    $data = $this->M_Absen->laporan_keterlambatan($bulan, $tahun);

    echo json_encode(['status' => 'success', 'data' => $data]);
  }

  /**
   * Laporan Lembur
   */
  public function laporan_lembur()
  {
    header('Content-Type: application/json');

    $bulan = $this->input->get('bulan') ?: date('m');
    $tahun = $this->input->get('tahun') ?: date('Y');

    $data = $this->M_Absen->laporan_lembur($bulan, $tahun);

    echo json_encode(['status' => 'success', 'data' => $data]);
  }

  /**
   * Helper: Format time for display
   */
  private function format_time_display($timeString)
  {
    if (!$timeString) return '-';

    // If datetime format (2026-02-16 08:30:00)
    if (strlen($timeString) > 8) {
      return substr($timeString, 11, 5);
    }
    // If time only (08:30:00)
    return substr($timeString, 0, 5);
  }
}
