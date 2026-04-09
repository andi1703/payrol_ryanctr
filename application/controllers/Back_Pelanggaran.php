<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_Pelanggaran extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('M_Pelanggaran');
    $this->load->helper('url');
    $this->load->library(['form_validation', 'session']);
    $this->load->database();
  }

  public function index()
  {
    $this->load->view('back/pelanggaran/V_Pelanggaran', ['title' => 'Laporan Pelanggaran']);
  }

  public function input()
  {
    $this->load->view('back/pelanggaran/V_Input_Pelanggaran', ['title' => 'Input Potongan Poin']);
  }

  public function kategori()
  {
    $this->load->view('back/kategori_pelanggaran/V_Kategori_pelanggaran', ['title' => 'Kategori Pelanggaran']);
  }

  // ── Kategori API ───────────────────────────────────────────
  public function get_kategori()
  {
    header('Content-Type: application/json');
    $aktif = $this->input->get('aktif') == '1';
    echo json_encode($this->M_Pelanggaran->get_all_kategori($aktif));
  }

  public function get_kategori_by_id()
  {
    header('Content-Type: application/json');
    $id   = $this->input->post('id');
    $data = $this->M_Pelanggaran->get_kategori_by_id($id);
    echo $data
      ? json_encode(['status' => 'success', 'data' => $data])
      : json_encode(['status' => 'error',   'message' => 'Data tidak ditemukan']);
  }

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
      'is_custom'     => $is_custom,
      'nilai_poin'    => (int)$this->input->post('nilai_poin'),
      'warna'         => $this->input->post('warna') ?: '#ffffff',
      'aktif'         => 'Y',
      'urutan'        => (int)$this->input->post('urutan'),
    ];

    $stat = $this->input->post('stat');
    $ok   = ($stat === 'edit')
      ? $this->M_Pelanggaran->update_kategori($this->input->post('id'), $data)
      : $this->M_Pelanggaran->insert_kategori($data);

    echo $ok
      ? json_encode(['status' => 'success', 'message' => 'Kategori berhasil disimpan'])
      : json_encode(['status' => 'error',   'message' => 'Gagal menyimpan kategori']);
  }

  public function delete_kategori()
  {
    $this->db->db_debug = FALSE;
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');
    $ok = $this->M_Pelanggaran->delete_kategori($this->input->post('id'));
    echo $ok
      ? json_encode(['status' => 'success', 'message' => 'Kategori berhasil dihapus'])
      : json_encode(['status' => 'error',   'message' => 'Gagal hapus. Kategori sudah digunakan dalam data pelanggaran.']);
  }

  // ── Pelanggaran API ────────────────────────────────────────
  public function get_data()
  {
    header('Content-Type: application/json');
    $jabatan_raw = $this->input->get('jabatan') ?: '';
    $jabatan_arr = $jabatan_raw !== '' ? array_filter(array_map('trim', explode(',', $jabatan_raw))) : [];
    $filter = [
      'tgl_awal'    => $this->input->get('tgl_awal')    ?: date('Y-m-01'),
      'tgl_akhir'   => $this->input->get('tgl_akhir')   ?: date('Y-m-t'),
      'karyawan_id' => $this->input->get('karyawan_id') ?: '',
      'jabatan'     => $jabatan_arr,
    ];
    $data  = $this->M_Pelanggaran->get_pelanggaran($filter);
    $total = array_sum(array_column($data, 'nominal'));
    echo json_encode(['status' => 'success', 'data' => $data, 'total_nominal' => $total]);
  }

  public function get_by_id()
  {
    header('Content-Type: application/json');
    $data = $this->M_Pelanggaran->get_pelanggaran_by_id($this->input->post('id'));
    echo $data
      ? json_encode(['status' => 'success', 'data' => $data])
      : json_encode(['status' => 'error',   'message' => 'Data tidak ditemukan']);
  }

  public function save_data()
  {
    $this->db->db_debug = FALSE;
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    $this->form_validation->set_rules('karyawan_id', 'Karyawan', 'required|numeric');
    $this->form_validation->set_rules('tanggal',     'Tanggal',  'required|trim');
    $this->form_validation->set_rules('kategori_id', 'Kategori', 'required|numeric');
    if ($this->form_validation->run() == FALSE) {
      echo json_encode(['status' => 'error', 'message' => validation_errors()]);
      return;
    }

    $kat = $this->M_Pelanggaran->get_kategori_by_id($this->input->post('kategori_id'));
    if (!$kat) {
      echo json_encode(['status' => 'error', 'message' => 'Kategori tidak valid']);
      return;
    }

    $nominal = $kat['is_custom']
      ? (float)str_replace('.', '', $this->input->post('nominal') ?: '0')
      : (float)$kat['nominal'];

    $data = [
      'karyawan_id' => $this->input->post('karyawan_id'),
      'tanggal'     => $this->input->post('tanggal'),
      'kategori_id' => $this->input->post('kategori_id'),
      'nominal'     => $nominal,
      'keterangan'  => $this->input->post('keterangan'),
      'created_by'  => $this->session->userdata('user_id') ?: null,
    ];

    $stat = $this->input->post('stat');
    $ok   = ($stat === 'edit')
      ? $this->M_Pelanggaran->update_pelanggaran($this->input->post('id'), $data)
      : $this->M_Pelanggaran->insert_pelanggaran($data);

    if ($ok) {
      echo json_encode(['status' => 'success', 'message' => 'Data pelanggaran berhasil dicatat']);
    } else {
      $err = $this->db->error();
      echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan: ' . ($err['message'] ?? 'Unknown error')]);
    }
  }

  public function delete_data()
  {
    $this->db->db_debug = FALSE;
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');
    $id = $this->input->post('id');
    if (!$id) {
      echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
      return;
    }
    echo $this->M_Pelanggaran->delete_pelanggaran($id)
      ? json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus'])
      : json_encode(['status' => 'error',   'message' => 'Gagal menghapus data']);
  }

  public function api_laporan_bulanan()
  {
    $this->db->db_debug = FALSE;
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    $tgl_awal    = $this->input->get('tgl_awal')  ?: date('Y-m-01');
    $tgl_akhir   = $this->input->get('tgl_akhir') ?: date('Y-m-t');
    $bulan       = (int)date('m', strtotime($tgl_awal));
    $tahun       = (int)date('Y', strtotime($tgl_awal));
    $jabatan_raw = $this->input->get('jabatan') ?: '';
    $jabatan_arr = $jabatan_raw !== '' ? array_filter(array_map('trim', explode(',', $jabatan_raw))) : [];

    $result      = $this->M_Pelanggaran->get_laporan_bulanan($tgl_awal, $tgl_akhir, $jabatan_arr);
    $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
    $hari_mulai  = (int)date('j', strtotime($tgl_awal));
    $hari_akhir  = (int)date('j', strtotime($tgl_akhir));
    if ($hari_mulai < 1)            $hari_mulai = 1;
    if ($hari_akhir > $jumlah_hari) $hari_akhir = $jumlah_hari;
    $libur_rows = $this->db
      ->select('DAY(tanggal_libur) as hari, nama_libur')
      ->where('MONTH(tanggal_libur)', $bulan)
      ->where('YEAR(tanggal_libur)',  $tahun)
      ->get('tb_hari_libur')->result_array();
    $hari_libur = [];
    foreach ($libur_rows as $lr) {
      $hari_libur[(int)$lr['hari']] = $lr['nama_libur'];
    }

    echo json_encode([
      'status'      => 'success',
      'bulan'       => $bulan,
      'tahun'       => $tahun,
      'jumlah_hari' => $jumlah_hari,
      'hari_mulai'  => $hari_mulai,
      'hari_akhir'  => $hari_akhir,
      'karyawan'    => $result['karyawan'],
      'lookup'      => $result['lookup'],
      'hari_libur'  => $hari_libur,
    ]);
  }

  // ── Sync Telat dari Absensi ────────────────────────────────
  public function sync_telat()
  {
    $this->db->db_debug = FALSE;
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    $bulan  = (int)$this->input->post('bulan');
    $tahun  = (int)$this->input->post('tahun');
    if (!$bulan || !$tahun) {
      echo json_encode(['status' => 'error', 'message' => 'Bulan / tahun tidak valid']);
      return;
    }

    // Ambil ID kategori telat dari tb_kategori_pelanggaran
    $kat_telat    = $this->db->get_where(
      'tb_kategori_pelanggaran',
      ['nama_kategori' => 'Telat']
    )->row_array();
    $kat_telat30  = $this->db->get_where(
      'tb_kategori_pelanggaran',
      ['nama_kategori' => 'Telat > 30 Menit']
    )->row_array();

    if (!$kat_telat || !$kat_telat30) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Kategori "Telat" atau "Telat > 30 Menit" tidak ditemukan di master data'
      ]);
      return;
    }

    // Ambil semua record absensi yang telat pada bulan ini
    $absen_rows = $this->db
      ->select('karyawan_id, tanggal, durasi_keterlambatan')
      ->where('status_kehadiran', 'telat')
      ->where('durasi_keterlambatan >', 0)
      ->where('MONTH(tanggal)', $bulan)
      ->where('YEAR(tanggal)',  $tahun)
      ->get('tb_absensi')->result_array();

    if (empty($absen_rows)) {
      echo json_encode([
        'status' => 'success', 'inserted' => 0,
        'message' => 'Tidak ada data keterlambatan pada periode ini'
      ]);
      return;
    }

    // Ambil data pelanggaran telat yang sudah ada (hindari duplikat)
    $existing_raw = $this->db
      ->select('karyawan_id, tanggal')
      ->where_in('kategori_id', [$kat_telat['id'], $kat_telat30['id']])
      ->where('MONTH(tanggal)', $bulan)
      ->where('YEAR(tanggal)',  $tahun)
      ->get('tb_pelanggaran_karyawan')->result_array();

    $existing = [];
    foreach ($existing_raw as $ex) {
      $existing[$ex['karyawan_id'] . '_' . $ex['tanggal']] = true;
    }

    $inserted = 0;
    $user_id  = $this->session->userdata('user_id') ?: null;

    foreach ($absen_rows as $ab) {
      $key = $ab['karyawan_id'] . '_' . $ab['tanggal'];
      if (isset($existing[$key])) continue; // sudah ada, skip

      $menit       = (int)$ab['durasi_keterlambatan'];
      $kat         = $menit > 30 ? $kat_telat30 : $kat_telat;
      $keterangan  = 'Telat ' . $menit . ' menit (sync dari absensi)';

      $this->db->insert('tb_pelanggaran_karyawan', [
        'karyawan_id' => $ab['karyawan_id'],
        'tanggal'     => $ab['tanggal'],
        'kategori_id' => $kat['id'],
        'nominal'     => $kat['nominal'],
        'keterangan'  => $keterangan,
        'created_by'  => $user_id,
      ]);
      $inserted++;
    }

    echo json_encode([
      'status'   => 'success',
      'inserted' => $inserted,
      'message'  => $inserted > 0
        ? $inserted . ' data keterlambatan berhasil diimport'
        : 'Semua data keterlambatan sudah ada, tidak ada yang baru',
    ]);
  }

  public function get_karyawan_list()
  {
    header('Content-Type: application/json');
    $data = $this->db->select('id, nip, nama, jabatan')
      ->where('active', 'Y')
      ->order_by('jabatan ASC, nama ASC')
      ->get('tb_karyawan')->result_array();
    echo json_encode($data);
  }

  public function get_jabatan_list()
  {
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');
    echo json_encode($this->M_Pelanggaran->get_jabatan_list());
  }

  // ── Export Excel ───────────────────────────────────────────
  public function export_excel()
  {
    $tgl_awal    = $this->input->get('tgl_awal')  ?: date('Y-m-01');
    $tgl_akhir   = $this->input->get('tgl_akhir') ?: date('Y-m-t');
    $bulan       = (int)date('m', strtotime($tgl_awal));
    $tahun       = (int)date('Y', strtotime($tgl_awal));
    $jabatan_raw = $this->input->get('jabatan') ?: '';
    $jabatan_arr = $jabatan_raw !== '' ? array_filter(array_map('trim', explode(',', $jabatan_raw))) : [];

    $result      = $this->M_Pelanggaran->get_laporan_bulanan($tgl_awal, $tgl_akhir, $jabatan_arr);
    $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
    $lookup      = $result['lookup'];

    $nama_bulan = [
      '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    require_once APPPATH . '../vendor/autoload.php';

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet       = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Pelanggaran');

    $Fill    = \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID;
    $HCenter = \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER;
    $Coord   = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::class;

    // ── Title block ───────────────────────────────────────
    $sheet->setCellValue('A1', 'POINT TEMUAN TEAM RYAN KATERING');
    $sheet->mergeCells('A1:F1');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

    $sheet->setCellValue('A2', 'BULAN');
    $sheet->setCellValue('B2', $nama_bulan[$bulan] . '-' . substr($tahun, 2));
    $sheet->setCellValue('A3', 'LOKASI');
    $sheet->setCellValue('B3', $jabatan ?: 'Semua Jabatan');
    $sheet->getStyle('A2:A3')->getFont()->setBold(true);

    // ── Column headers row 5 ──────────────────────────────
    $hRow = 5;
    $dCol = 4; // D column = day 1

    $sheet->setCellValueByColumnAndRow(1, $hRow, 'NO');
    $sheet->setCellValueByColumnAndRow(2, $hRow, 'NAMA');
    $sheet->setCellValueByColumnAndRow(3, $hRow, 'JABATAN');

    $dowAbbr = ['M', 'S', 'S', 'R', 'K', 'J', 'S'];
    for ($d = 1; $d <= $jumlah_hari; $d++) {
      $col = $dCol + $d - 1;
      $dow = (int)date('w', mktime(0, 0, 0, $bulan, $d, $tahun));
      $sheet->setCellValueByColumnAndRow($col, $hRow,     $d);
      $sheet->setCellValueByColumnAndRow($col, $hRow + 1, $dowAbbr[$dow]);
      $sheet->getColumnDimensionByColumn($col)->setWidth(5.5);
    }

    $totalCol   = $dCol + $jumlah_hari;
    $nominalCol = $totalCol + 1;
    $lastColLtr = $Coord::stringFromColumnIndex($nominalCol);

    $sheet->setCellValueByColumnAndRow($totalCol,   $hRow, 'TOTAL');
    $sheet->setCellValueByColumnAndRow($nominalCol, $hRow, 'NOMINAL');

    // Merge multi-row header cells
    for ($c = 1; $c <= 3; $c++) {
      $l = $Coord::stringFromColumnIndex($c);
      $sheet->mergeCells("{$l}{$hRow}:{$l}" . ($hRow + 1));
    }
    $tL = $Coord::stringFromColumnIndex($totalCol);
    $nL = $Coord::stringFromColumnIndex($nominalCol);
    $sheet->mergeCells("{$tL}{$hRow}:{$tL}" . ($hRow + 1));
    $sheet->mergeCells("{$nL}{$hRow}:{$nL}" . ($hRow + 1));

    $headerStyle = [
      'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
      'fill'      => ['fillType' => $Fill, 'startColor' => ['rgb' => '1A1A2E']],
      'alignment' => ['horizontal' => $HCenter, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
    ];
    $sheet->getStyle("A{$hRow}:{$lastColLtr}" . ($hRow + 1))->applyFromArray($headerStyle);

    // ── Data rows ─────────────────────────────────────────
    $dataRow    = $hRow + 2;
    $prevJab    = null;
    $no         = 0;
    $grandTotal = 0;

    foreach ($result['karyawan'] as $k) {
      $kid = (int)$k['id'];

      // Jabatan group header
      if ($k['jabatan'] !== $prevJab) {
        $prevJab = $k['jabatan'];
        $no      = 0;
        $sheet->setCellValueByColumnAndRow(1, $dataRow, strtoupper($k['jabatan']));
        $sheet->mergeCellsByColumnAndRow(1, $dataRow, $nominalCol, $dataRow);
        $sheet->getStyleByColumnAndRow(1, $dataRow)->applyFromArray([
          'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
          'fill' => ['fillType' => $Fill, 'startColor' => ['rgb' => '667EEA']],
        ]);
        $dataRow++;
      }

      $no++;
      $rowTotal = 0;
      $sheet->setCellValueByColumnAndRow(1, $dataRow, $no);
      $sheet->setCellValueByColumnAndRow(2, $dataRow, $k['nama']);
      $sheet->setCellValueByColumnAndRow(3, $dataRow, $k['jabatan']);

      for ($d = 1; $d <= $jumlah_hari; $d++) {
        if (!empty($lookup[$kid][$d])) {
          $nom       = $lookup[$kid][$d]['nominal'];
          $rowTotal += $nom;
          $col       = $dCol + $d - 1;
          $ltr       = $Coord::stringFromColumnIndex($col);
          $sheet->setCellValueByColumnAndRow($col, $dataRow, $nom);
          $sheet->getStyleByColumnAndRow($col, $dataRow)->getNumberFormat()->setFormatCode('#,##0');
          $hex = strtoupper(ltrim($lookup[$kid][$d]['warna'], '#'));
          if (strlen($hex) === 6) {
            $sheet->getStyle("{$ltr}{$dataRow}")->getFill()
              ->setFillType($Fill)->getStartColor()->setRGB($hex);
          }
          // Tooltip via comment
          if (!empty($lookup[$kid][$d]['detail'])) {
            $comment = $sheet->getComment("{$ltr}{$dataRow}");
            $comment->getText()->createTextRun($lookup[$kid][$d]['detail']);
          }
        }
      }

      $grandTotal += $rowTotal;
      $sheet->setCellValueByColumnAndRow($totalCol,   $dataRow, $rowTotal);
      $sheet->setCellValueByColumnAndRow($nominalCol, $dataRow, $rowTotal);
      $sheet->getStyleByColumnAndRow($nominalCol, $dataRow)->getNumberFormat()->setFormatCode('"Rp "#,##0');
      $sheet->getStyleByColumnAndRow($totalCol,   $dataRow)->getFont()->setBold(true);
      $sheet->getStyleByColumnAndRow($nominalCol, $dataRow)->getFont()->setBold(true);
      $dataRow++;
    }

    // Grand total
    $sheet->setCellValueByColumnAndRow(1,           $dataRow, 'GRAND TOTAL');
    $sheet->mergeCellsByColumnAndRow(1, $dataRow, $totalCol, $dataRow);
    $sheet->setCellValueByColumnAndRow($nominalCol, $dataRow, $grandTotal);
    $sheet->getStyle("A{$dataRow}:{$lastColLtr}{$dataRow}")->applyFromArray([
      'font' => ['bold' => true, 'size' => 12],
      'fill' => ['fillType' => $Fill, 'startColor' => ['rgb' => 'F0FDF4']],
    ]);
    $sheet->getStyleByColumnAndRow($nominalCol, $dataRow)->getNumberFormat()->setFormatCode('"Rp "#,##0');

    // Legend
    $dataRow += 2;
    $sheet->setCellValueByColumnAndRow(1, $dataRow, 'KETERANGAN WARNA:');
    $sheet->getStyleByColumnAndRow(1, $dataRow)->getFont()->setBold(true);
    $dataRow++;
    foreach ($this->M_Pelanggaran->get_all_kategori(true) as $kat) {
      $sheet->setCellValueByColumnAndRow(1, $dataRow, $kat['nama_kategori']);
      $sheet->setCellValueByColumnAndRow(
        2,
        $dataRow,
        $kat['is_custom'] ? 'Custom' : 'Rp ' . number_format($kat['nominal'], 0, ',', '.')
      );
      $hex = strtoupper(ltrim($kat['warna'], '#'));
      if (strlen($hex) === 6) {
        $sheet->getStyleByColumnAndRow(1, $dataRow)->getFill()
          ->setFillType($Fill)->getStartColor()->setRGB($hex);
      }
      $dataRow++;
    }

    // Auto-width fixed columns
    $sheet->getColumnDimension('A')->setWidth(5);
    $sheet->getColumnDimension('B')->setWidth(22);
    $sheet->getColumnDimension('C')->setWidth(18);
    $sheet->getColumnDimensionByColumn($totalCol)->setWidth(10);
    $sheet->getColumnDimensionByColumn($nominalCol)->setWidth(16);

    $filename = 'Pelanggaran_' . $nama_bulan[$bulan] . '_' . $tahun . '.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
  }
}
