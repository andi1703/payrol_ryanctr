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
      $jabatan_val = $this->input->get('jabatan_nama');

      if ($karyawan_id) {
        $filters['karyawan_id'] = $karyawan_id;
      }

      if ($jabatan_val) {
        // Support multiple jabatan names (comma-separated)
        $names = array_values(array_filter(array_map('trim', explode(',', $jabatan_val))));
        if (count($names) === 1) {
          $filters['jabatan_nama'] = $names[0];
        } else if (count($names) > 1) {
          $filters['jabatan_nama_list'] = $names;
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
   * Format: Pivot table – satu baris per karyawan, kolom per tanggal (REGULAR/BACKUP/OT)
   * Sesuai format Image 1: jam masuk berwarna merah bila TELAT
   */
  public function export_laporan()
  {
    try {
      $filter_type   = $this->input->get('filter_type');
      $karyawan_id   = $this->input->get('karyawan_id');
      $filters       = [];
      $tanggal_mulai = '';
      $tanggal_selesai = '';

      // ── Parse date filters ───────────────────────────────
      if ($filter_type === 'harian') {
        $tanggal           = $this->input->get('tanggal') ?: date('Y-m-d');
        $filters['tanggal'] = $tanggal;
        $tanggal_mulai     = $tanggal;
        $tanggal_selesai   = $tanggal;
        $filename          = 'Laporan_Absensi_' . $tanggal . '.xlsx';
      } elseif ($filter_type === 'bulanan') {
        $bulan             = $this->input->get('bulan') ?: date('m');
        $tahun             = $this->input->get('tahun') ?: date('Y');
        $tanggal_mulai     = $tahun . '-' . $bulan . '-01';
        $tanggal_selesai   = date('Y-m-t', strtotime($tanggal_mulai));
        $filters['tanggal_mulai']   = $tanggal_mulai;
        $filters['tanggal_selesai'] = $tanggal_selesai;
        $filename = 'Laporan_Absensi_' . $tahun . '_' . $bulan . '.xlsx';
      } else {
        // periode (default)
        $tanggal_mulai   = $this->input->get('tanggal_mulai')   ?: date('Y-m-01');
        $tanggal_selesai = $this->input->get('tanggal_selesai') ?: date('Y-m-d');
        $filters['tanggal_mulai']   = $tanggal_mulai;
        $filters['tanggal_selesai'] = $tanggal_selesai;
        $filename = 'Laporan_Absensi_' . $tanggal_mulai . '_sd_' . $tanggal_selesai . '.xlsx';
      }

      // ── Parse jabatan / karyawan filters ────────────────
      if ($karyawan_id) {
        $filters['karyawan_id'] = $karyawan_id;
      }
      $jabatan_val = $this->input->get('jabatan_nama');
      if ($jabatan_val) {
        $names = array_values(array_filter(array_map('trim', explode(',', $jabatan_val))));
        if (count($names) === 1) {
          $filters['jabatan_nama'] = $names[0];
        } else if (count($names) > 1) {
          $filters['jabatan_nama_list'] = $names;
        }
      }

      // ── Fetch & merge data ───────────────────────────────
      $data      = $this->M_Absen->get_absensi($filters);
      $cuti_data = $this->M_Cuti->get_approved_cuti_for_attendance($filters);

      $attendance_index = [];
      foreach ($data as $rec) {
        $attendance_index[$rec['karyawan_id'] . '_' . $rec['tanggal']] = true;
      }
      foreach ($cuti_data as $rec) {
        if (!isset($attendance_index[$rec['karyawan_id'] . '_' . $rec['tanggal']])) {
          $data[] = $rec;
        }
      }

      // ── Generate full date range ─────────────────────────
      $dates   = [];
      $cursor  = strtotime($tanggal_mulai);
      $end_ts  = strtotime($tanggal_selesai);
      while ($cursor <= $end_ts) {
        $dates[] = date('Y-m-d', $cursor);
        $cursor  = strtotime('+1 day', $cursor);
      }

      // ── Group data by employee → date → kategori ────────
      $grouped = [];
      foreach ($data as $row) {
        $key = $row['karyawan_id'] ?? $row['nama_karyawan'];
        if (!isset($grouped[$key])) {
          $grouped[$key] = [
            'karyawan_id'     => $row['karyawan_id'],
            'nik'             => $row['nik'] ?? '-',
            'nama'            => $row['nama_karyawan'] ?? '-',
            'jabatan'         => $row['nama_jabatan'] ?? '-',
            'status_karyawan' => $row['status_karyawan'] ?? 'Y',
            'records'         => [],
          ];
        }

        $tgl = $row['tanggal'] ?? null;
        if ($tgl) {
          if (!isset($grouped[$key]['records'][$tgl])) {
            $grouped[$key]['records'][$tgl] = ['regular' => null, 'backup' => null, 'ot' => null];
          }
          $kat = strtolower($row['kategori_absen'] ?? 'normal');
          if ($kat === 'backup') {
            $grouped[$key]['records'][$tgl]['backup'] = $row;
          } elseif ($kat === 'lembur' || $kat === 'overtime') {
            $grouped[$key]['records'][$tgl]['ot'] = $row;
          } else {
            $grouped[$key]['records'][$tgl]['regular'] = $row;
          }
        }
      }

      // Sort by employee name
      uasort($grouped, function ($a, $b) {
        return strcmp($a['nama'], $b['nama']);
      });

      // ── Build Spreadsheet ────────────────────────────────
      require_once APPPATH . '../vendor/autoload.php';

      $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
      $sheet       = $spreadsheet->getActiveSheet();
      $sheet->setTitle('Laporan Absensi');

      $Fill       = \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID;
      $HCenter    = \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER;
      $VCenter    = \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER;
      $HLeft      = \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT;
      $Border     = \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN;
      $Coord      = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::class;

      // Column layout: 1=No, 2=Nama, 3=Jabatan, then 3 cols per date, then 4 summary cols
      $dateCount    = count($dates);
      $dateStartCol = 4;
      $summaryCol   = $dateStartCol + ($dateCount * 3);  // first of REGULAR/TELAT/BACKUP/OT
      $lastCol      = $summaryCol + 3;
      $lastColLtr   = $Coord::stringFromColumnIndex($lastCol);

      // Row positions
      $hRow1       = 5;  // date group headers + TOTAL
      $hRow2       = 6;  // REGULAR/BACKUP/OT + summary sub-headers
      $dataStartRow = 7;

      // ── Info block (rows 1-3) ────────────────────────────
      $firstDate  = new DateTime($tanggal_mulai);
      $weekNum    = (int) ceil((int) $firstDate->format('j') / 7);
      $periodText = date('d/m/Y', strtotime($tanggal_mulai))
        . ' - '
        . date('d/m/Y', strtotime($tanggal_selesai));

      $sheet->setCellValue('A1', 'LAPORAN ABSEN KARYAWAN PT RYAN CATERING');
      $sheet->mergeCells('A1:' . $lastColLtr . '1');
      $sheet->getStyle('A1')->applyFromArray([
        'font'      => ['bold' => true, 'size' => 13],
        'alignment' => ['horizontal' => $HCenter],
      ]);

      $sheet->setCellValue('A2', 'WEEK');
      $sheet->setCellValue('B2', $weekNum);
      $sheet->getStyle('A2')->getFont()->setBold(true);
      $sheet->getStyle('B2')->getFont()
        ->setBold(true)
        ->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0070C0'));

      $sheet->setCellValue('A3', 'PERIODE TANGGAL');
      $sheet->setCellValue('B3', $periodText);
      $sheet->getStyle('A3')->getFont()->setBold(true);
      $sheet->getStyle('B3')->getFont()
        ->setBold(true)
        ->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0070C0'));

      // ── Header row 1 ─────────────────────────────────────
      // Fixed columns (merge 2 rows)
      $sheet->setCellValueByColumnAndRow(1, $hRow1, 'No');
      $sheet->mergeCellsByColumnAndRow(1, $hRow1, 1, $hRow2);

      $sheet->setCellValueByColumnAndRow(2, $hRow1, 'Nama Karyawan');
      $sheet->mergeCellsByColumnAndRow(2, $hRow1, 2, $hRow2);

      $sheet->setCellValueByColumnAndRow(3, $hRow1, 'Jabatan');
      $sheet->mergeCellsByColumnAndRow(3, $hRow1, 3, $hRow2);

      // Day names in Indonesian
      $dayNamesId = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

      foreach ($dates as $idx => $date) {
        $col         = $dateStartCol + ($idx * 3);
        $dow         = (int) date('w', strtotime($date));
        $dayName     = $dayNamesId[$dow];
        $dateFmt     = date('d/m/Y', strtotime($date));
        $isWeekend   = ($dow === 0 || $dow === 6);

        $sheet->setCellValueByColumnAndRow($col, $hRow1, $dayName . ', ' . $dateFmt);
        $sheet->mergeCellsByColumnAndRow($col, $hRow1, $col + 2, $hRow1);

        // Sub-headers row 2
        $sheet->setCellValueByColumnAndRow($col,     $hRow2, 'REGULAR');
        $sheet->setCellValueByColumnAndRow($col + 1, $hRow2, 'BACKUP');
        $sheet->setCellValueByColumnAndRow($col + 2, $hRow2, 'OT');

        // Weekend date header: light pink; workday: light blue
        $dateBg = $isWeekend ? 'FFB3BA' : 'A8C5DD';
        $sheet->getStyleByColumnAndRow($col, $hRow1)->getFill()
          ->setFillType($Fill)->getStartColor()->setRGB($dateBg);
        $sheet->getStyleByColumnAndRow($col + 1, $hRow1)->getFill()
          ->setFillType($Fill)->getStartColor()->setRGB($dateBg);
        $sheet->getStyleByColumnAndRow($col + 2, $hRow1)->getFill()
          ->setFillType($Fill)->getStartColor()->setRGB($dateBg);

        // Sub-header colours
        $sheet->getStyleByColumnAndRow($col,     $hRow2)->getFill()->setFillType($Fill)->getStartColor()->setRGB('D9EAD3');
        $sheet->getStyleByColumnAndRow($col + 1, $hRow2)->getFill()->setFillType($Fill)->getStartColor()->setRGB('FFF2CC');
        $sheet->getStyleByColumnAndRow($col + 2, $hRow2)->getFill()->setFillType($Fill)->getStartColor()->setRGB('D0E4F5');
      }

      // TOTAL group header
      $sheet->setCellValueByColumnAndRow($summaryCol, $hRow1, 'TOTAL');
      $sheet->mergeCellsByColumnAndRow($summaryCol, $hRow1, $lastCol, $hRow1);

      $sheet->setCellValueByColumnAndRow($summaryCol,     $hRow2, 'REGULAR');
      $sheet->setCellValueByColumnAndRow($summaryCol + 1, $hRow2, 'TELAT');
      $sheet->setCellValueByColumnAndRow($summaryCol + 2, $hRow2, 'BACKUP');
      $sheet->setCellValueByColumnAndRow($summaryCol + 3, $hRow2, 'OVERTIME');

      // Style all header cells
      $borderDef = ['borderStyle' => $Border, 'color' => ['rgb' => '000000']];
      $sheet->getStyle('A' . $hRow1 . ':' . $lastColLtr . $hRow2)->applyFromArray([
        'font'      => ['bold' => true],
        'alignment' => ['horizontal' => $HCenter, 'vertical' => $VCenter, 'wrapText' => true],
        'borders'   => ['allBorders' => $borderDef],
      ]);

      // Fixed column header backgrounds
      $fixedHdrBg = ['fillType' => $Fill, 'startColor' => ['rgb' => '5A6C7D']];
      $fixedFontColor = ['color' => ['rgb' => 'FFFFFF']];
      for ($c = 1; $c <= 3; $c++) {
        $ltr = $Coord::stringFromColumnIndex($c);
        $sheet->getStyle($ltr . $hRow1 . ':' . $ltr . $hRow2)->applyFromArray([
          'fill' => $fixedHdrBg,
          'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        ]);
      }

      // TOTAL header background
      $summaryStartLtr = $Coord::stringFromColumnIndex($summaryCol);
      $sheet->getStyle($summaryStartLtr . $hRow1 . ':' . $lastColLtr . $hRow1)->getFill()
        ->setFillType($Fill)->getStartColor()->setRGB('8E9AAF');
      $sheet->getStyle($summaryStartLtr . $hRow1 . ':' . $lastColLtr . $hRow1)->getFont()
        ->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFFFF'));
      $sheet->getStyle($summaryStartLtr . $hRow2 . ':' . $lastColLtr . $hRow2)->getFill()
        ->setFillType($Fill)->getStartColor()->setRGB('8E9AAF');
      $sheet->getStyle($summaryStartLtr . $hRow2 . ':' . $lastColLtr . $hRow2)->getFont()
        ->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFFFF'));

      // ── Data rows ────────────────────────────────────────
      $redColor  = new \PhpOffice\PhpSpreadsheet\Style\Color('FFFF0000');
      $dataRow   = $dataStartRow;
      $no        = 1;

      foreach ($grouped as $karyawan) {
        $totalRegular = 0;
        $totalTelat   = 0;
        $totalBackup  = 0;
        $totalOT      = 0;

        $sheet->setCellValueByColumnAndRow(1, $dataRow, $no++);
        $sheet->setCellValueByColumnAndRow(2, $dataRow, $karyawan['nama']);
        $sheet->setCellValueByColumnAndRow(3, $dataRow, $karyawan['jabatan']);

        foreach ($dates as $idx => $date) {
          $col     = $dateStartCol + ($idx * 3);
          $dayRecs = $karyawan['records'][$date] ?? ['regular' => null, 'backup' => null, 'ot' => null];

          // REGULAR
          if ($dayRecs['regular']) {
            $rec     = $dayRecs['regular'];
            $jamMsk  = $this->format_time_for_excel($rec['jam_scan_masuk'] ?? null);
            $status  = strtolower($rec['status_kehadiran'] ?? '');
            $isTelat = ($status === 'telat');
            $cellRef = $Coord::stringFromColumnIndex($col) . $dataRow;
            $sheet->setCellValue($cellRef, $jamMsk);
            if ($isTelat) {
              $sheet->getStyle($cellRef)->getFont()->setColor($redColor)->setBold(true);
              $totalTelat++;
            }
            if ($status === 'hadir' || $status === 'telat') {
              $totalRegular++;
            }
          }

          // BACKUP
          if ($dayRecs['backup']) {
            $rec     = $dayRecs['backup'];
            $jamMsk  = $this->format_time_for_excel($rec['jam_scan_masuk'] ?? null);
            $cellRef = $Coord::stringFromColumnIndex($col + 1) . $dataRow;
            $sheet->setCellValue($cellRef, $jamMsk);
            $totalBackup++;
          }

          // OT
          if ($dayRecs['ot']) {
            $rec     = $dayRecs['ot'];
            $jamMsk  = $this->format_time_for_excel($rec['jam_scan_masuk'] ?? null);
            $cellRef = $Coord::stringFromColumnIndex($col + 2) . $dataRow;
            $sheet->setCellValue($cellRef, $jamMsk);
            $totalOT++;
          }
        }

        // Summary values
        $sheet->setCellValueByColumnAndRow($summaryCol,     $dataRow, $totalRegular ?: '');
        $sheet->setCellValueByColumnAndRow($summaryCol + 1, $dataRow, $totalTelat   ?: '');
        $sheet->setCellValueByColumnAndRow($summaryCol + 2, $dataRow, $totalBackup  ?: '');
        $sheet->setCellValueByColumnAndRow($summaryCol + 3, $dataRow, $totalOT      ?: '');

        // Row border + alignment
        $sheet->getStyle('A' . $dataRow . ':' . $lastColLtr . $dataRow)->applyFromArray([
          'borders'   => ['allBorders' => $borderDef],
          'alignment' => ['horizontal' => $HCenter, 'vertical' => $VCenter],
        ]);
        // Left-align name & jabatan
        $sheet->getStyle('B' . $dataRow . ':C' . $dataRow)
          ->getAlignment()->setHorizontal($HLeft);

        // Alternating row colour
        if ($no % 2 === 0) {
          $sheet->getStyle('A' . $dataRow . ':' . $lastColLtr . $dataRow)->getFill()
            ->setFillType($Fill)->getStartColor()->setRGB('F5F7FA');
        }

        $dataRow++;
      }

      // ── Column dimensions ────────────────────────────────
      $sheet->getColumnDimension('A')->setWidth(5);
      $sheet->getColumnDimension('B')->setWidth(24);
      $sheet->getColumnDimension('C')->setWidth(22);

      foreach ($dates as $idx => $date) {
        $col = $dateStartCol + ($idx * 3);
        $sheet->getColumnDimensionByColumn($col)->setWidth(10);
        $sheet->getColumnDimensionByColumn($col + 1)->setWidth(9);
        $sheet->getColumnDimensionByColumn($col + 2)->setWidth(7);
      }

      $sheet->getColumnDimensionByColumn($summaryCol)->setWidth(9);
      $sheet->getColumnDimensionByColumn($summaryCol + 1)->setWidth(7);
      $sheet->getColumnDimensionByColumn($summaryCol + 2)->setWidth(9);
      $sheet->getColumnDimensionByColumn($summaryCol + 3)->setWidth(10);

      // Row heights
      $sheet->getRowDimension($hRow1)->setRowHeight(30);
      $sheet->getRowDimension($hRow2)->setRowHeight(20);

      // Freeze first 3 columns + header rows
      $sheet->freezePane($Coord::stringFromColumnIndex($dateStartCol) . $dataStartRow);

      // ── Output ───────────────────────────────────────────
      header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
      header('Content-Disposition: attachment; filename="' . $filename . '"');
      header('Cache-Control: max-age=0');

      $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
      $writer->save('php://output');
      exit;
    } catch (Exception $e) {
      log_message('error', 'export_laporan error: ' . $e->getMessage());
      echo 'Error generating export: ' . $e->getMessage();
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

        $menit_telat = 0;
        if ($status_label === 'telat' && !empty($rec['durasi_keterlambatan'])) {
          $menit_telat = (int) $rec['durasi_keterlambatan'];
        }
        $entry = [
          'karyawan_id' => $kid,
          'nama'        => $karyawan['nama'],
          'nip'         => $karyawan['nip'],
          'jabatan'     => $jabatan,
          'jam_masuk'   => $jam_masuk,
          'jam_pulang'  => $jam_pulang,
          'status'      => $status_label,
          'menit_telat' => $menit_telat,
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
        'karyawan_id'        => $rec['karyawan_id'],
        'nama'               => $rec['nama_karyawan'],
        'nip'                => $rec['nik'],
        'jabatan'            => $jabatan,
        'jam_masuk'          => $jam_masuk,
        'jam_pulang'         => $jam_pulang,
        'durasi_kerja'       => (int)($rec['durasi_kerja'] ?? 0),
        'status'             => $status_label,
        'kategori'           => $kat,
        'menit_telat'        => $menit_telat,
        'keterangan'         => $rec['keterangan_lengkap'] ?? ($rec['keterangan'] ?? ''),
        'alasan_backup'      => $rec['alasan_backup'] ?? '',
        'shift'              => $rec['shift'] ?? '',
        'jam_jadwal_masuk'   => !empty($rec['jam_masuk'])  ? substr($rec['jam_masuk'],  0, 5) : '',
        'jam_jadwal_pulang'  => !empty($rec['jam_pulang']) ? substr($rec['jam_pulang'], 0, 5) : '',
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
   * API Pivot Laporan Absensi – untuk tampilan web matrix (mirip format Excel)
   * Returns data grouped by jabatan → karyawan → per-date records
   */
  public function api_laporan_pivot()
  {
    header('Content-Type: application/json');

    $dari    = $this->input->get('dari')    ?: date('Y-m-d', strtotime('monday this week'));
    $sampai  = $this->input->get('sampai')  ?: date('Y-m-d', strtotime('sunday this week'));

    // Clamp range to max 62 days to protect performance
    $dayDiff = (int) round((strtotime($sampai) - strtotime($dari)) / 86400);
    if ($dayDiff > 62) {
      $sampai = date('Y-m-d', strtotime($dari . ' +62 days'));
    }

    $filters = [
      'tanggal_mulai'   => $dari,
      'tanggal_selesai' => $sampai,
    ];

    // Fetch absensi + cuti
    $data      = $this->M_Absen->get_absensi($filters);
    $cuti_data = $this->M_Cuti->get_approved_cuti_for_attendance($filters);

    $attendance_index = [];
    foreach ($data as $rec) {
      $attendance_index[$rec['karyawan_id'] . '_' . $rec['tanggal']] = true;
    }
    foreach ($cuti_data as $rec) {
      if (!isset($attendance_index[$rec['karyawan_id'] . '_' . $rec['tanggal']])) {
        $data[] = $rec;
      }
    }

    // Build date range array
    $dates  = [];
    $cursor = strtotime($dari);
    $end_ts = strtotime($sampai);
    while ($cursor <= $end_ts) {
      $dates[] = date('Y-m-d', $cursor);
      $cursor  = strtotime('+1 day', $cursor);
    }

    // Group by employee → date → kategori
    $grouped = [];
    foreach ($data as $row) {
      $kid = $row['karyawan_id'] ?? $row['nama_karyawan'];
      if (!isset($grouped[$kid])) {
        $grouped[$kid] = [
          'karyawan_id' => $row['karyawan_id'] ?? null,
          'nama'        => $row['nama_karyawan'] ?? '-',
          'nip'         => $row['nik'] ?? '-',
          'jabatan'     => $row['nama_jabatan'] ?? '-',
          'records'     => [],
        ];
      }

      $tgl = $row['tanggal'] ?? null;
      if (!$tgl) continue;

      if (!isset($grouped[$kid]['records'][$tgl])) {
        $grouped[$kid]['records'][$tgl] = ['regular' => null, 'backup' => null, 'ot' => null];
      }

      $kat        = strtolower($row['kategori_absen'] ?? 'normal');
      $status_keh = strtolower($row['status_kehadiran'] ?? 'hadir');

      // Normalize status
      if ($kat === 'cuti')       $status = 'cuti';
      elseif ($kat === 'ijin')   $status = 'ijin';
      elseif ($kat === 'sakit')  $status = 'sakit';
      elseif ($status_keh === 'telat') $status = 'telat';
      else                       $status = 'hadir';

      $jam_masuk  = !empty($row['jam_scan_masuk'])  ? date('H:i', strtotime($row['jam_scan_masuk']))  : '-';
      $jam_pulang = !empty($row['jam_scan_pulang']) ? date('H:i', strtotime($row['jam_scan_pulang'])) : '-';

      $entry = [
        'jam_masuk'    => $jam_masuk,
        'jam_pulang'   => $jam_pulang,
        'status'       => $status,
        'menit_telat'  => (int) ($row['durasi_keterlambatan'] ?? 0),
        'durasi_kerja' => (int) ($row['durasi_kerja'] ?? 0),
        'keterangan'   => $row['keterangan_lengkap'] ?? $row['keterangan'] ?? '',
        'nama_diganti' => $row['nama_karyawan_diganti'] ?? '',
        'alasan_backup' => $row['alasan_backup'] ?? '',
      ];

      if ($kat === 'backup') {
        $grouped[$kid]['records'][$tgl]['backup'] = $entry;
      } elseif (in_array($kat, ['lembur', 'overtime'])) {
        $grouped[$kid]['records'][$tgl]['ot'] = $entry;
      } else {
        $grouped[$kid]['records'][$tgl]['regular'] = $entry;
      }
    }

    // Sort by jabatan A-Z then nama A-Z
    uasort($grouped, function ($a, $b) {
      $j = strcmp($a['jabatan'], $b['jabatan']);
      return $j !== 0 ? $j : strcmp($a['nama'], $b['nama']);
    });

    // Compute per-employee totals & group by jabatan
    $by_jabatan = [];
    foreach ($grouped as $emp) {
      $total = ['regular' => 0, 'telat' => 0, 'backup' => 0, 'ot' => 0];
      foreach ($dates as $d) {
        $recs = $emp['records'][$d] ?? [];
        if (!empty($recs['regular'])) {
          $total['regular']++;
          if (($recs['regular']['status'] ?? '') === 'telat') $total['telat']++;
        }
        if (!empty($recs['backup'])) $total['backup']++;
        if (!empty($recs['ot']))     $total['ot']++;
      }
      $emp['total'] = $total;

      $jab = $emp['jabatan'];
      if (!isset($by_jabatan[$jab])) {
        $by_jabatan[$jab] = ['jabatan' => $jab, 'karyawan' => []];
      }
      $by_jabatan[$jab]['karyawan'][] = $emp;
    }

    // Week number (week of month for first date)
    $firstDate = new DateTime($dari);
    $weekNum   = (int) ceil((int) $firstDate->format('j') / 7);

    echo json_encode([
      'status'   => 'success',
      'week_num' => $weekNum,
      'dari'     => $dari,
      'sampai'   => $sampai,
      'dates'    => $dates,
      'data'     => array_values($by_jabatan),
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
   * Helper: Format time for display (H:i)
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

  /**
   * Helper: Format time for Excel cell (HH.MM with dot separator, e.g. 08.30)
   */
  private function format_time_for_excel($timeString)
  {
    if (!$timeString) return '';

    if (strlen($timeString) > 8) {
      // datetime: 2026-02-16 08:30:00
      $h = substr($timeString, 11, 2);
      $m = substr($timeString, 14, 2);
    } else {
      // time only: 08:30:00
      $h = substr($timeString, 0, 2);
      $m = substr($timeString, 3, 2);
    }

    return $h . '.' . $m;
  }
}
