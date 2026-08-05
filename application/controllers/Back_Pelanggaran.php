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

    // Validasi: "Telat" dan "Telat > 30 Menit" tidak boleh double di hari yang sama
    $exclude_id = ($this->input->post('stat') === 'edit') ? $this->input->post('id') : null;
    $konflik = $this->M_Pelanggaran->get_konflik_telat(
      $this->input->post('karyawan_id'),
      $this->input->post('tanggal'),
      $this->input->post('kategori_id'),
      $exclude_id
    );
    if ($konflik) {
      echo json_encode([
        'status'  => 'error',
        'message' => 'Karyawan sudah memiliki catatan "' . $konflik['nama_kategori'] . '" pada tanggal tersebut. Kategori Telat tidak boleh dobel dalam satu hari.'
      ]);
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

    // Ambil absensi telat sesi REGULAR (normal) saja.
    // Sesi lembur, backup, dll tidak dihitung poin keterlambatan.
    // GROUP BY karyawan_id+tanggal + MAX durasi untuk antisipasi scan ganda di sesi yang sama.
    $absen_raw = $this->db
      ->select('karyawan_id, tanggal, MAX(durasi_keterlambatan) AS durasi_keterlambatan')
      ->where('status_kehadiran', 'telat')
      ->where('kategori_absen',   'normal')
      ->where('durasi_keterlambatan >', 0)
      ->where('MONTH(tanggal)', $bulan)
      ->where('YEAR(tanggal)',  $tahun)
      ->group_by('karyawan_id, tanggal')
      ->get('tb_absensi')->result_array();

    if (empty($absen_raw)) {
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

    foreach ($absen_raw as $ab) {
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
      $existing[$key] = true; // tandai sudah diproses agar tidak insert ganda dalam satu run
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
    $this->db->db_debug = FALSE;
    if (ob_get_length()) ob_clean();
    error_reporting(0);

    $tgl_awal    = $this->input->get('tgl_awal')  ?: date('Y-m-01');
    $tgl_akhir   = $this->input->get('tgl_akhir') ?: date('Y-m-t');
    $bulan       = (int)date('m', strtotime($tgl_awal));
    $tahun       = (int)date('Y', strtotime($tgl_awal));
    $jabatan_raw = $this->input->get('jabatan') ?: '';
    $jabatan_arr = $jabatan_raw !== '' ? array_filter(array_map('trim', explode(',', $jabatan_raw))) : [];
    $jabatan     = $jabatan_raw;

    $hari_mulai  = (int)date('j', strtotime($tgl_awal));
    $hari_akhir  = (int)date('j', strtotime($tgl_akhir));
    $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
    if ($hari_mulai < 1)            $hari_mulai = 1;
    if ($hari_akhir > $jumlah_hari) $hari_akhir = $jumlah_hari;
    $numCols     = $hari_akhir - $hari_mulai + 1;

    $result  = $this->M_Pelanggaran->get_laporan_bulanan($tgl_awal, $tgl_akhir, $jabatan_arr);
    $lookup  = $result['lookup'];

    // Hari libur
    $libur_rows = $this->db
      ->select('DAY(tanggal_libur) as hari, nama_libur')
      ->where('MONTH(tanggal_libur)', $bulan)
      ->where('YEAR(tanggal_libur)',  $tahun)
      ->get('tb_hari_libur')->result_array();
    $hari_libur = [];
    foreach ($libur_rows as $lr) {
      $hari_libur[(int)$lr['hari']] = $lr['nama_libur'];
    }

    $nama_bulan = [
      '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $dow_abbr = ['M', 'S', 'S', 'R', 'K', 'J', 'S'];

    require_once APPPATH . '../vendor/autoload.php';

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet       = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Pelanggaran');

    $Fill    = \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID;
    $HCenter = \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER;
    $VCenter = \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER;
    $Coord   = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::class;

    // ── Column layout ─────────────────────────────────────
    // Col 1=NO, 2=NAMA, 3..3+numCols-1=days, totPoinCol, nomPoinCol, totPotCol
    $dCol        = 3;                         // first day column index (1-based)
    $totPoinCol  = $dCol + $numCols;          // TOTAL POIN
    $nomPoinCol  = $totPoinCol + 1;           // NOMINAL/POIN
    $totPotCol   = $nomPoinCol + 1;           // TOTAL POTONGAN
    $lastColLtr  = $Coord::stringFromColumnIndex($totPotCol);

    // ── Title block ───────────────────────────────────────
    $sheet->setCellValue('A1', 'POINT TEMUAN TEAM RYAN KATERING');
    $sheet->mergeCells('A1:' . $lastColLtr . '1');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
    $sheet->getStyle('A1')->getAlignment()->setHorizontal($HCenter);

    $fmtTgl = function ($tgl) use ($nama_bulan) {
      $p = explode('-', $tgl);
      return (int)$p[2] . ' ' . ($nama_bulan[(int)$p[1]] ?? '') . ' ' . $p[0];
    };
    $sheet->setCellValue('A2', 'PERIODE');
    $sheet->setCellValue('B2', $fmtTgl($tgl_awal) . ' s/d ' . $fmtTgl($tgl_akhir));
    $sheet->setCellValue('A3', 'JABATAN');
    $sheet->setCellValue('B3', $jabatan ? implode(', ', $jabatan_arr) : 'Semua Jabatan');
    $sheet->getStyle('A2:A3')->getFont()->setBold(true);

    // ── Column headers row 5 ──────────────────────────────
    $hRow = 5;

    $sheet->setCellValueByColumnAndRow(1, $hRow, 'NO');
    $sheet->setCellValueByColumnAndRow(2, $hRow, 'NAMA');

    for ($d = $hari_mulai; $d <= $hari_akhir; $d++) {
      $col = $dCol + ($d - $hari_mulai);
      $dow = (int)date('w', mktime(0, 0, 0, $bulan, $d, $tahun));
      $isRed = ($dow === 0 || $dow === 6) || isset($hari_libur[$d]);

      $sheet->setCellValueByColumnAndRow($col, $hRow,     $d);
      $sheet->setCellValueByColumnAndRow($col, $hRow + 1, $dow_abbr[$dow]);
      $sheet->getColumnDimensionByColumn($col)->setWidth(5);

      // Red background for weekend/holiday, dark otherwise
      $bgHex = $isRed ? 'DC2626' : '1A1A2E';
      $sheet->getStyleByColumnAndRow($col, $hRow)->applyFromArray([
        'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill'      => ['fillType' => $Fill, 'startColor' => ['rgb' => $bgHex]],
        'alignment' => ['horizontal' => $HCenter],
      ]);
      $sheet->getStyleByColumnAndRow($col, $hRow + 1)->applyFromArray([
        'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill'      => ['fillType' => $Fill, 'startColor' => ['rgb' => $bgHex]],
        'alignment' => ['horizontal' => $HCenter],
      ]);
    }

    $sheet->setCellValueByColumnAndRow($totPoinCol, $hRow, 'TOTAL' . "\n" . 'POIN');
    $sheet->setCellValueByColumnAndRow($nomPoinCol, $hRow, 'NOMINAL' . "\n" . '/POIN');
    $sheet->setCellValueByColumnAndRow($totPotCol,  $hRow, 'TOTAL' . "\n" . 'POTONGAN');

    // Merge 2-row header for NO, NAMA, TOTAL POIN, NOMINAL/POIN, TOTAL POTONGAN
    $sheet->mergeCells('A' . $hRow . ':A' . ($hRow + 1));
    $sheet->mergeCells('B' . $hRow . ':B' . ($hRow + 1));
    $tPL = $Coord::stringFromColumnIndex($totPoinCol);
    $nPL = $Coord::stringFromColumnIndex($nomPoinCol);
    $tPO = $Coord::stringFromColumnIndex($totPotCol);
    $sheet->mergeCells("{$tPL}{$hRow}:{$tPL}" . ($hRow + 1));
    $sheet->mergeCells("{$nPL}{$hRow}:{$nPL}" . ($hRow + 1));
    $sheet->mergeCells("{$tPO}{$hRow}:{$tPO}" . ($hRow + 1));

    $fixedHeaderStyle = [
      'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
      'fill'      => ['fillType' => $Fill, 'startColor' => ['rgb' => '1A1A2E']],
      'alignment' => ['horizontal' => $HCenter, 'vertical' => $VCenter, 'wrapText' => true],
    ];
    $sheet->getStyle('A' . $hRow . ':B' . ($hRow + 1))->applyFromArray($fixedHeaderStyle);
    $sheet->getStyleByColumnAndRow($totPoinCol, $hRow)->applyFromArray($fixedHeaderStyle);
    $sheet->getStyleByColumnAndRow($nomPoinCol, $hRow)->applyFromArray($fixedHeaderStyle);
    $sheet->getStyleByColumnAndRow($totPotCol,  $hRow)->applyFromArray($fixedHeaderStyle);

    // ── Column letter shortcuts ───────────────────────────
    $totPoinLtr = $Coord::stringFromColumnIndex($totPoinCol);
    $nomPoinLtr = $Coord::stringFromColumnIndex($nomPoinCol);
    $totPotLtr  = $Coord::stringFromColumnIndex($totPotCol);
    $rpFormat   = '_("Rp"* #,##0_);_("Rp"* (#,##0);_("Rp"* "-"_);_(@_)'; // Indonesian Rp format

    // ── Data rows ─────────────────────────────────────────
    $dataRow       = $hRow + 2;
    $subtotalRows  = []; // collect subtotal row numbers for grand total SUM

    // Group karyawan by jabatan (same as JS)
    $groups = [];
    foreach ($result['karyawan'] as $k) {
      $jab = $k['jabatan'] ?: 'Lainnya';
      if (!isset($groups[$jab])) $groups[$jab] = [];
      $groups[$jab][] = $k;
    }

    foreach ($groups as $jabGroup => $members) {
      // Pre-calculate rows for this group (skip zero-poin employees)
      $groupRows = [];

      foreach ($members as $k) {
        $kid      = (int)$k['id'];
        $rowPoin  = 0;
        $dayCells = [];

        for ($d = $hari_mulai; $d <= $hari_akhir; $d++) {
          if (!empty($lookup[$kid][$d])) {
            $rowPoin += $lookup[$kid][$d]['poin'];
            $dayCells[$d] = $lookup[$kid][$d];
          }
        }

        if ($rowPoin === 0) continue; // skip no-violation employees (same as JS)

        $groupRows[] = ['k' => $k, 'poin' => $rowPoin, 'cells' => $dayCells];
      }

      if (empty($groupRows)) continue; // skip groups with no violations

      // Group header row (jabatan)
      $sheet->setCellValueByColumnAndRow(1, $dataRow, strtoupper($jabGroup));
      $sheet->mergeCellsByColumnAndRow(1, $dataRow, $totPotCol, $dataRow);
      $sheet->getStyleByColumnAndRow(1, $dataRow)->applyFromArray([
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill' => ['fillType' => $Fill, 'startColor' => ['rgb' => '667EEA']],
      ]);
      $dataRow++;

      $grpDataStart = $dataRow; // first data row of this group

      $no = 0;
      foreach ($groupRows as $gr) {
        $no++;
        $k        = $gr['k'];
        $dayCells = $gr['cells'];

        $sheet->setCellValueByColumnAndRow(1, $dataRow, $no);
        $sheet->setCellValueByColumnAndRow(2, $dataRow, $k['nama']);

        for ($d = $hari_mulai; $d <= $hari_akhir; $d++) {
          $col = $dCol + ($d - $hari_mulai);
          if (!empty($dayCells[$d])) {
            $poin = $dayCells[$d]['poin'];
            $hex  = strtoupper(ltrim($dayCells[$d]['warna'], '#'));
            $sheet->setCellValueByColumnAndRow($col, $dataRow, $poin);
            $sheet->getStyleByColumnAndRow($col, $dataRow)->applyFromArray([
              'alignment' => ['horizontal' => $HCenter],
              'font'      => ['bold' => true],
            ]);
            if (strlen($hex) === 6) {
              $sheet->getStyleByColumnAndRow($col, $dataRow)->getFill()
                ->setFillType($Fill)->getStartColor()->setRGB($hex);
            }
            // Tooltip via comment
            if (!empty($dayCells[$d]['detail'])) {
              $ltr     = $Coord::stringFromColumnIndex($col);
              $comment = $sheet->getComment("{$ltr}{$dataRow}");
              $comment->getText()->createTextRun($dayCells[$d]['detail']);
            }
          }
        }

        // TOTAL POIN: SUM day columns for this row
        $dayStart = $Coord::stringFromColumnIndex($dCol);
        $dayEnd   = $Coord::stringFromColumnIndex($dCol + $numCols - 1);
        $sheet->setCellValueByColumnAndRow(
          $totPoinCol,
          $dataRow,
          "=SUM({$dayStart}{$dataRow}:{$dayEnd}{$dataRow})"
        );

        // NOMINAL/POIN: numeric 1000 with Rp currency format
        $sheet->setCellValueByColumnAndRow($nomPoinCol, $dataRow, 1000);
        $sheet->getStyleByColumnAndRow($nomPoinCol, $dataRow)->applyFromArray([
          'numberFormat' => ['formatCode' => $rpFormat],
          'font'         => ['color' => ['rgb' => '555555']],
          'alignment'    => ['horizontal' => $HCenter],
        ]);

        // TOTAL POTONGAN: formula = TOTAL_POIN * NOMINAL_POIN
        $sheet->setCellValueByColumnAndRow(
          $totPotCol,
          $dataRow,
          "={$totPoinLtr}{$dataRow}*{$nomPoinLtr}{$dataRow}"
        );
        $sheet->getStyleByColumnAndRow($totPotCol, $dataRow)->applyFromArray([
          'font'         => ['bold' => true, 'color' => ['rgb' => 'DC2626']],
          'numberFormat' => ['formatCode' => $rpFormat],
        ]);

        $sheet->getStyleByColumnAndRow($totPoinCol, $dataRow)->applyFromArray([
          'font'      => ['bold' => true],
          'alignment' => ['horizontal' => $HCenter],
        ]);
        $dataRow++;
      }

      $grpDataEnd = $dataRow - 1; // last data row of this group

      // Subtotal row
      $sheet->setCellValueByColumnAndRow(1, $dataRow, 'Subtotal ' . $jabGroup);
      $sheet->mergeCellsByColumnAndRow(1, $dataRow, $dCol + $numCols - 1, $dataRow);

      // SUM formulas for subtotal
      $sheet->setCellValueByColumnAndRow(
        $totPoinCol,
        $dataRow,
        "=SUM({$totPoinLtr}{$grpDataStart}:{$totPoinLtr}{$grpDataEnd})"
      );
      $sheet->setCellValueByColumnAndRow($nomPoinCol, $dataRow, '');
      $sheet->setCellValueByColumnAndRow(
        $totPotCol,
        $dataRow,
        "=SUM({$totPotLtr}{$grpDataStart}:{$totPotLtr}{$grpDataEnd})"
      );

      $sheet->getStyle('A' . $dataRow . ':' . $lastColLtr . $dataRow)->applyFromArray([
        'font' => ['bold' => true],
        'fill' => ['fillType' => $Fill, 'startColor' => ['rgb' => 'E8EAF6']],
      ]);
      $sheet->getStyleByColumnAndRow($totPotCol, $dataRow)->applyFromArray([
        'font'         => ['bold' => true, 'color' => ['rgb' => 'DC2626']],
        'numberFormat' => ['formatCode' => $rpFormat],
      ]);
      $sheet->getStyleByColumnAndRow($totPoinCol, $dataRow)->applyFromArray([
        'font'      => ['bold' => true],
        'alignment' => ['horizontal' => $HCenter],
      ]);

      $subtotalRows[] = $dataRow;
      $dataRow++;
    }

    // ── Grand total row ───────────────────────────────────
    $sheet->setCellValueByColumnAndRow(1, $dataRow, 'GRAND TOTAL');
    $sheet->mergeCellsByColumnAndRow(1, $dataRow, $dCol + $numCols - 1, $dataRow);

    // SUM of all subtotal rows
    $sumPoinParts = array_map(fn ($r) => "{$totPoinLtr}{$r}", $subtotalRows);
    $sumPotParts  = array_map(fn ($r) => "{$totPotLtr}{$r}",  $subtotalRows);
    $sheet->setCellValueByColumnAndRow(
      $totPoinCol,
      $dataRow,
      '=' . implode('+', $sumPoinParts ?: ['0'])
    );
    $sheet->setCellValueByColumnAndRow($nomPoinCol, $dataRow, '');
    $sheet->setCellValueByColumnAndRow(
      $totPotCol,
      $dataRow,
      '=' . implode('+', $sumPotParts ?: ['0'])
    );

    $sheet->getStyle('A' . $dataRow . ':' . $lastColLtr . $dataRow)->applyFromArray([
      'font' => ['bold' => true, 'size' => 11],
      'fill' => ['fillType' => $Fill, 'startColor' => ['rgb' => 'F0FDF4']],
    ]);
    $sheet->getStyleByColumnAndRow($totPotCol, $dataRow)->applyFromArray([
      'font'         => ['bold' => true, 'color' => ['rgb' => 'DC2626']],
      'numberFormat' => ['formatCode' => $rpFormat],
    ]);
    $sheet->getStyleByColumnAndRow($totPoinCol, $dataRow)->applyFromArray([
      'font'      => ['bold' => true],
      'alignment' => ['horizontal' => $HCenter],
    ]);
    $dataRow++;

    // ── Legend (one per row, stacked vertically under NAMA column) ───────────
    $dataRow++;
    foreach ($this->M_Pelanggaran->get_all_kategori(true) as $kat) {
      $label = $kat['nama_kategori'] . ($kat['nilai_poin'] > 0 ? ' (' . $kat['nilai_poin'] . ' poin)' : '');
      $sheet->setCellValueByColumnAndRow(1, $dataRow, $label);
      $sheet->mergeCellsByColumnAndRow(1, $dataRow, 2, $dataRow);
      $hex = strtoupper(ltrim($kat['warna'], '#'));
      if (strlen($hex) === 6) {
        $sheet->getStyleByColumnAndRow(1, $dataRow)->getFill()
          ->setFillType($Fill)->getStartColor()->setRGB($hex);
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        $brightness = (0.299 * $r + 0.587 * $g + 0.114 * $b);
        $txtClr = $brightness > 145 ? '111111' : 'FFFFFF';
        $sheet->getStyleByColumnAndRow(1, $dataRow)->getFont()->getColor()->setRGB($txtClr);
      }
      $sheet->getStyleByColumnAndRow(1, $dataRow)->applyFromArray([
        'font'      => ['size' => 9, 'bold' => false],
        'alignment' => [
          'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
          'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
        ],
      ]);
      $sheet->getRowDimension($dataRow)->setRowHeight(15);
      $dataRow++;
    }

    // ── Column widths ─────────────────────────────────────
    $sheet->getColumnDimension('A')->setWidth(6);
    $sheet->getColumnDimension('B')->setWidth(24);
    $sheet->getColumnDimensionByColumn($totPoinCol)->setWidth(10);
    $sheet->getColumnDimensionByColumn($nomPoinCol)->setWidth(12);
    $sheet->getColumnDimensionByColumn($totPotCol)->setWidth(16);

    // Row heights for header
    $sheet->getRowDimension($hRow)->setRowHeight(20);
    $sheet->getRowDimension($hRow + 1)->setRowHeight(16);

    $filename = 'Pelanggaran_' . $nama_bulan[$bulan] . '_' . $tahun . '.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
  }
}
