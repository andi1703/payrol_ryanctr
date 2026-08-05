<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_Penggajian_Bulanan extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->helper(['url', 'form']);
    $this->load->library(['session']);
    $this->load->database();
    $this->load->model('M_Penggajian_Bulanan', 'mGaji');
    $this->load->model('M_WaApiSetting', 'mWaApiSetting');
  }

  // ── Halaman Utama ──────────────────────────────────────────────────────

  public function index()
  {
    $jabatan_list = $this->mGaji->get_jabatan_list();
    $data = [
      'title'        => 'Penggajian Bulanan',
      'jabatan_list' => $jabatan_list,
    ];
    $this->load->view('back/penggajian/V_Penggajian_Bulanan', $data);
    $this->load->view('back/penggajian/V_Penggajian_Bulanan_js', $data);
  }

  // ── API: Cek apakah periode sudah memiliki data tersimpan ──────────────

  public function api_check_periode()
  {
    header('Content-Type: application/json');
    $periode = $this->input->get('periode');
    if (!$periode || !preg_match('/^\d{4}-\d{2}$/', $periode)) {
      echo json_encode(['status' => 'error', 'message' => 'Format periode tidak valid.']);
      return;
    }
    $count = $this->mGaji->count_saved_periode($periode);
    echo json_encode(['status' => 'success', 'count' => (int) $count]);
  }

  // ── API: Generate & Get Data Periode ──────────────────────────────────

  public function api_get_data()
  {
    header('Content-Type: application/json');
    $periode = $this->input->get('periode'); // YYYY-MM
    $jabatan = $this->input->get('jabatan');

    if (!$periode || !preg_match('/^\d{4}-\d{2}$/', $periode)) {
      echo json_encode(['status' => 'error', 'message' => 'Format periode tidak valid. Gunakan YYYY-MM']);
      return;
    }

    $list    = $this->mGaji->generate_data_periode($periode, $jabatan);
    $summary = $this->mGaji->get_summary($periode);

    echo json_encode([
      'status'  => 'success',
      'periode' => $periode,
      'data'    => $list,
      'summary' => $summary,
    ]);
  }

  // ── API: Simpan Semua (Generate + Save) ───────────────────────────────

  public function api_save_all()
  {
    header('Content-Type: application/json');
    if ($this->input->method() !== 'post') {
      echo json_encode(['status' => 'error', 'message' => 'Method tidak valid']);
      return;
    }

    $raw     = file_get_contents('php://input');
    $payload = json_decode($raw, true);
    $periode = $payload['periode'] ?? '';
    $rows    = $payload['rows'] ?? [];

    if (!$periode || !preg_match('/^\d{4}-\d{2}$/', $periode)) {
      echo json_encode(['status' => 'error', 'message' => 'Periode tidak valid']);
      return;
    }

    if (empty($rows)) {
      echo json_encode(['status' => 'error', 'message' => 'Tidak ada data untuk disimpan']);
      return;
    }

    $saved  = 0;
    $errors = [];
    $created_by = $this->session->userdata('user_id') ?: null;

    foreach ($rows as $row) {
      $kid = intval($row['karyawan_id'] ?? 0);
      if (!$kid) continue;

      $data = [
        'gaji_pokok'          => (float)($row['gaji_pokok'] ?? 0),
        'lembur'              => (float)($row['lembur'] ?? 0),
        'thr'                 => (float)($row['thr'] ?? 0),
        'pendapatan_lain'     => (float)($row['pendapatan_lain'] ?? 0),
        'potongan_bpjs'       => (float)($row['potongan_bpjs'] ?? 0),
        'potongan_poin'       => (float)($row['potongan_poin'] ?? 0),
        'potongan_kasbon'     => (float)($row['potongan_kasbon'] ?? 0),
        'potongan_ijin_sakit' => (float)($row['potongan_ijin_sakit'] ?? 0),
        'potongan_lain'       => (float)($row['potongan_lain'] ?? 0),
        'catatan'             => $this->input->get_post('catatan') ?? ($row['catatan'] ?? ''),
        'status'              => 'draft',
        'created_by'          => $created_by,
      ];

      try {
        $this->mGaji->save_or_update($kid, $periode, $data);
        $saved++;
      } catch (Exception $e) {
        $errors[] = "Karyawan ID {$kid}: " . $e->getMessage();
      }
    }

    echo json_encode([
      'status'  => 'success',
      'message' => "Berhasil menyimpan {$saved} data penggajian.",
      'saved'   => $saved,
      'errors'  => $errors,
    ]);
  }

  // ── API: Get Single Record (untuk modal detail inline) ─────────────────

  public function api_get_by_id($id)
  {
    header('Content-Type: application/json');
    $item = $this->mGaji->get_by_id($id);
    if (!$item) {
      echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
      return;
    }

    // Hitung total_pendapatan & total_potongan & gaji_bersih di server
    $tot_pdp = (float)$item['gaji_pokok']
      + (float)$item['lembur']
      + (float)$item['thr']
      + (float)$item['pendapatan_lain'];
    $tot_pot = (float)$item['potongan_bpjs']
      + (float)$item['potongan_poin']
      + (float)$item['potongan_kasbon']
      + (float)$item['potongan_ijin_sakit']
      + (float)$item['potongan_lain'];

    $item['total_pendapatan'] = $tot_pdp;
    $item['total_potongan']   = $tot_pot;
    $item['gaji_bersih']      = $tot_pdp - $tot_pot;

    echo json_encode(['status' => 'success', 'data' => $item]);
  }

  // ── API: Update Inline (dari modal detail) ─────────────────────────────

  public function api_update_inline($id)
  {
    header('Content-Type: application/json');
    $item = $this->mGaji->get_by_id($id);
    if (!$item) {
      echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
      return;
    }

    $fields = [
      'gaji_pokok', 'lembur', 'thr', 'pendapatan_lain',
      'potongan_bpjs', 'potongan_poin', 'potongan_kasbon',
      'potongan_ijin_sakit', 'potongan_lain', 'catatan', 'status'
    ];
    $data = [];
    foreach ($fields as $f) {
      $val = $this->input->post($f);
      if ($val === null) continue;
      $data[$f] = in_array($f, ['catatan', 'status']) ? $val : (float)str_replace('.', '', $val);
    }

    $tot_pdp = ($data['gaji_pokok'] ?? (float)$item['gaji_pokok'])
      + ($data['lembur'] ?? (float)$item['lembur'])
      + ($data['thr'] ?? (float)$item['thr'])
      + ($data['pendapatan_lain'] ?? (float)$item['pendapatan_lain']);
    $tot_pot = ($data['potongan_bpjs'] ?? (float)$item['potongan_bpjs'])
      + ($data['potongan_poin'] ?? (float)$item['potongan_poin'])
      + ($data['potongan_kasbon'] ?? (float)$item['potongan_kasbon'])
      + ($data['potongan_ijin_sakit'] ?? (float)$item['potongan_ijin_sakit'])
      + ($data['potongan_lain'] ?? (float)$item['potongan_lain']);

    $data['total_pendapatan'] = $tot_pdp;
    $data['total_potongan']   = $tot_pot;
    $data['gaji_bersih']      = $tot_pdp - $tot_pot;

    $this->mGaji->update($id, $data);
    $updated = $this->mGaji->get_by_id($id);

    echo json_encode([
      'status'  => 'success',
      'message' => 'Data penggajian berhasil diperbarui.',
      'data'    => $updated,
    ]);
  }

  // ── Halaman Detail Slip ────────────────────────────────────────────────

  public function detail($id)
  {
    $item = $this->mGaji->get_by_id($id);
    if (!$item) {
      redirect('Back_Penggajian_Bulanan');
    }
    $data = [
      'title' => 'Detail Slip Gaji - ' . $item['nama'],
      'item'  => $item,
    ];
    $this->load->view('back/penggajian/V_Penggajian_Bulanan_detail', $data);
  }

  // ── Halaman Form Edit ──────────────────────────────────────────────────

  public function edit($id)
  {
    $item = $this->mGaji->get_by_id($id);
    if (!$item) {
      redirect('Back_Penggajian_Bulanan');
    }
    $data = [
      'title' => 'Edit Penggajian - ' . $item['nama'],
      'item'  => $item,
    ];
    $this->load->view('back/penggajian/V_Penggajian_Bulanan_Form_Edit', $data);
  }

  // ── API: Update Satu Record ────────────────────────────────────────────

  public function api_update($id)
  {
    header('Content-Type: application/json');
    if ($this->input->method() !== 'post') {
      echo json_encode(['status' => 'error', 'message' => 'Method tidak valid']);
      return;
    }

    $item = $this->mGaji->get_by_id($id);
    if (!$item) {
      echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
      return;
    }

    $data = [
      'gaji_pokok'          => (float)($this->input->post('gaji_pokok') ?? 0),
      'lembur'              => (float)($this->input->post('lembur') ?? 0),
      'thr'                 => (float)($this->input->post('thr') ?? 0),
      'pendapatan_lain'     => (float)($this->input->post('pendapatan_lain') ?? 0),
      'potongan_bpjs'       => (float)($this->input->post('potongan_bpjs') ?? 0),
      'potongan_poin'       => (float)($this->input->post('potongan_poin') ?? 0),
      'potongan_kasbon'     => (float)($this->input->post('potongan_kasbon') ?? 0),
      'potongan_ijin_sakit' => (float)($this->input->post('potongan_ijin_sakit') ?? 0),
      'potongan_lain'       => (float)($this->input->post('potongan_lain') ?? 0),
      'catatan'             => $this->input->post('catatan') ?? '',
      'status'              => $this->input->post('status') ?? 'draft',
    ];

    $this->mGaji->update($id, $data);

    echo json_encode([
      'status'  => 'success',
      'message' => 'Data penggajian berhasil diperbarui.',
      'redirect' => base_url('Back_Penggajian_Bulanan/detail/' . $id),
    ]);
  }

  // ── API: Hapus Record ─────────────────────────────────────────────────

  public function api_delete($id)
  {
    header('Content-Type: application/json');
    $item = $this->mGaji->get_by_id($id);
    if (!$item) {
      echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
      return;
    }
    $this->mGaji->delete($id);
    echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus.']);
  }

  // ── Print Slip Gaji (HTML) ─────────────────────────────────────────────

  public function print_slip($id)
  {
    $item = $this->mGaji->get_by_id($id);
    if (!$item) {
      show_404();
    }
    $data = ['item' => $item];
    $this->load->view('back/penggajian/V_Penggajian_Bulanan_detail', array_merge($data, ['print_mode' => true]));
  }

  // ── Export Excel ──────────────────────────────────────────────────────

  public function export_excel($periode = '')
  {
    if (!$periode || !preg_match('/^\d{4}-\d{2}$/', $periode)) {
      show_404();
    }

    $list = $this->mGaji->get_by_periode($periode);
    if (empty($list)) {
      redirect('Back_Penggajian_Bulanan');
    }

    // Gunakan PhpSpreadsheet
    $autoload = FCPATH . 'vendor/autoload.php';
    if (!file_exists($autoload)) {
      show_error('Composer autoload tidak ditemukan.');
    }
    require_once $autoload;

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet       = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Penggajian ' . $periode);

    // Format bulan Indonesia
    $bln_id = [
      '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    list($y, $m) = explode('-', $periode);
    $label_bulan = $bln_id[(int)$m] . ' ' . $y;

    // Header Perusahaan
    $sheet->mergeCells('A1:L1');
    $sheet->setCellValue('A1', 'PT. RYAN CATERING');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

    $sheet->mergeCells('A2:L2');
    $sheet->setCellValue('A2', 'Rekap Penggajian Bulanan - ' . $label_bulan);
    $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11);

    // Header Kolom
    $headers = [
      'No', 'NIP', 'Nama Karyawan', 'Jabatan',
      'Gaji Pokok', 'Lembur', 'THR', 'Total Pendapatan',
      'Pot. BPJS', 'Pot. Poin', 'Pot. Kasbon', 'Total Potongan', 'Gaji Bersih'
    ];
    $col = 'A';
    $row = 4;
    foreach ($headers as $h) {
      $sheet->setCellValue($col . $row, $h);
      $sheet->getStyle($col . $row)->getFont()->setBold(true);
      $sheet->getStyle($col . $row)->getFill()
        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
        ->getStartColor()->setRGB('4a6cf7');
      $sheet->getStyle($col . $row)->getFont()->getColor()->setRGB('FFFFFF');
      $col++;
    }

    // Format kode rupiah Indonesia
    $rupiahFmt = '_("Rp"* #,##0_);_("Rp"* -#,##0_);_("Rp"* "-"_);_(@_)';
    $colsCurrency = ['E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M'];

    // Terapkan format currency pada seluruh kolom uang (termasuk header row agar lebar kolom sesuai)
    foreach ($colsCurrency as $c) {
      $sheet->getStyle($c . '5:' . $c . '10000')->getNumberFormat()->setFormatCode($rupiahFmt);
    }

    // Data
    $no = 1;
    $row = 5;
    $borderThin = [
      'borders' => [
        'allBorders' => [
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color'       => ['argb' => 'FFD1D5DB'],
        ],
      ],
    ];
    foreach ($list as $item) {
      $isEven = ($no % 2 === 0);
      $sheet->setCellValue('A' . $row, $no++);
      $sheet->setCellValue('B' . $row, $item['nip']);
      $sheet->setCellValue('C' . $row, $item['nama']);
      $sheet->setCellValue('D' . $row, $item['jabatan']);
      $sheet->setCellValue('E' . $row, (float)$item['gaji_pokok']);
      $sheet->setCellValue('F' . $row, (float)$item['lembur']);
      $sheet->setCellValue('G' . $row, (float)$item['thr']);
      $sheet->setCellValue('H' . $row, (float)$item['total_pendapatan']);
      $sheet->setCellValue('I' . $row, (float)$item['potongan_bpjs']);
      $sheet->setCellValue('J' . $row, (float)$item['potongan_poin']);
      $sheet->setCellValue('K' . $row, (float)$item['potongan_kasbon']);
      $sheet->setCellValue('L' . $row, (float)$item['total_potongan']);
      $sheet->setCellValue('M' . $row, (float)$item['gaji_bersih']);

      // Zebra & border per baris
      $rowStyle = ['A' . $row . ':M' . $row];
      $sheet->getStyle('A' . $row . ':M' . $row)->applyFromArray($borderThin);
      if ($isEven) {
        $sheet->getStyle('A' . $row . ':M' . $row)->getFill()
          ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
          ->getStartColor()->setRGB('F3F4F6');
      }
      // Align center untuk No, NIP, Jabatan; kanan untuk angka
      $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
      $sheet->getStyle('E' . $row . ':M' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);

      $row++;
    }

    // Baris total / footer
    $lastRow = $row;
    $sheet->setCellValue('D' . $lastRow, 'TOTAL');
    $sheet->getStyle('D' . $lastRow)->getFont()->setBold(true);
    foreach ($colsCurrency as $idx => $c) {
      $colLetter = $c;
      $sheet->setCellValue($colLetter . $lastRow, "=SUM({$colLetter}5:{$colLetter}" . ($lastRow - 1) . ")");
      $sheet->getStyle($colLetter . $lastRow)->getFont()->setBold(true);
      $sheet->getStyle($colLetter . $lastRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
    }
    $sheet->getStyle('A' . $lastRow . ':M' . $lastRow)->getFill()
      ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
      ->getStartColor()->setRGB('FEF3C7');
    $sheet->getStyle('A' . $lastRow . ':M' . $lastRow)->applyFromArray($borderThin);

    // Freeze header
    $sheet->freezePane('A5');

    // Auto size
    foreach (range('A', 'M') as $c) {
      $sheet->getColumnDimension($c)->setAutoSize(true);
    }
    // Min width untuk kolom uang
    foreach ($colsCurrency as $c) {
      $sheet->getColumnDimension($c)->setAutoSize(false);
      $sheet->getColumnDimension($c)->setWidth(20);
    }

    $filename = 'Penggajian_Bulanan_' . $periode . '.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
  }

  // ── API: Data untuk WA ────────────────────────────────────────────────

  public function api_wa_message($id)
  {
    header('Content-Type: application/json');
    $item = $this->mGaji->get_by_id($id);
    if (!$item) {
      echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
      return;
    }

    $bln_id = [
      '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    list($y, $m) = explode('-', $item['periode']);
    $label = $bln_id[(int)$m] . ' ' . $y;

    $rp = fn ($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');

    $msg  = "🧾 *SLIP GAJI - PT. RYAN CATERING*\n";
    $msg .= "Periode: *{$label}*\n\n";
    $msg .= "Nama    : *{$item['nama']}*\n";
    $msg .= "NIP     : {$item['nip']}\n";
    $msg .= "Jabatan : {$item['jabatan']}\n";
    $msg .= "─────────────────────────\n";
    $msg .= "📥 *PENDAPATAN*\n";
    $msg .= "  Gaji Pokok : {$rp($item['gaji_pokok'])}\n";
    if ($item['lembur'] > 0)          $msg .= "  Lembur     : {$rp($item['lembur'])}\n";
    if ($item['thr'] > 0)             $msg .= "  THR        : {$rp($item['thr'])}\n";
    if ($item['pendapatan_lain'] > 0) $msg .= "  Lain-lain  : {$rp($item['pendapatan_lain'])}\n";
    $msg .= "*Total Pendapatan : {$rp($item['total_pendapatan'])}*\n";
    $msg .= "─────────────────────────\n";
    $msg .= "📤 *POTONGAN*\n";
    if ($item['potongan_bpjs'] > 0)       $msg .= "  BPJS TK          : {$rp($item['potongan_bpjs'])}\n";
    if ($item['potongan_ijin_sakit'] > 0) $msg .= "  Ijin/Sakit/Telat : {$rp($item['potongan_ijin_sakit'])}\n";
    if ($item['potongan_kasbon'] > 0)     $msg .= "  Kasbon           : {$rp($item['potongan_kasbon'])}\n";
    if ($item['potongan_poin'] > 0) {
      $msg .= "  Potongan Poin    : {$rp($item['potongan_poin'])}\n";
    }
    if ($item['potongan_lain'] > 0) $msg .= "  Lain-lain        : {$rp($item['potongan_lain'])}\n";
    $msg .= "*Total Potongan : {$rp($item['total_potongan'])}*\n";
    $msg .= "─────────────────────────\n";
    $msg .= "💰 *GAJI BERSIH : {$rp($item['gaji_bersih'])}*\n";
    $msg .= "─────────────────────────\n";
    $slip_url = base_url('Back_Penggajian_Bulanan/print_slip/' . $id);
    $msg .= "📄 *Slip Gaji PDF:*\n";
    $msg .= "{$slip_url}\n\n";
    $msg .= "_Terima kasih sudah bekerja keras!_\n";
    $msg .= "_- Management PT. Ryan Catering_";

    $wa_number = preg_replace('/^0/', '62', preg_replace('/\D/', '', $item['whatsapp'] ?? ''));

    echo json_encode([
      'status'    => 'success',
      'message'   => $msg,
      'wa_number' => $wa_number,
      'wa_url'    => 'https://wa.me/' . $wa_number . '?text=' . urlencode($msg),
    ]);
  }

  // ── WA Setup Page ─────────────────────────────────────────────────────

  public function wa_setup()
  {
    $data = ['title' => 'Setup WhatsApp Auto-Send'];
    $this->load->view('back/penggajian/V_WA_Setup', $data);
  }

  // ── API: Test Send (dari halaman setup) ───────────────────────────────

  public function api_send_wa_auto_test()
  {
    header('Content-Type: application/json');
    $raw  = file_get_contents('php://input');
    $body = json_decode($raw, true);
    $phone   = trim($body['phone']   ?? '');
    $message = trim($body['message'] ?? '');

    if (!$phone || !$message) {
      echo json_encode(['success' => false, 'error' => 'phone dan message wajib']);
      return;
    }

    $payload = json_encode(['phone' => $phone, 'message' => $message]);
    $ch = curl_init('http://127.0.0.1:3001/send');
    curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POST           => true,
      CURLOPT_POSTFIELDS     => $payload,
      CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
      CURLOPT_TIMEOUT        => 15,
      CURLOPT_CONNECTTIMEOUT => 5,
    ]);
    $resp = curl_exec($ch);
    $curlErr = curl_error($ch);
    curl_close($ch);
    if ($resp === false) {
      echo json_encode(['success' => false, 'error' => 'WA Service tidak berjalan. ' . $curlErr]);
      return;
    }
    echo $resp; // forward langsung dari WA service
  }

  // ── API: Status WA Service ────────────────────────────────────────────

  public function api_wa_service_status()
  {
    header('Content-Type: application/json');
    $ch = curl_init('http://127.0.0.1:3001/status');
    curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_TIMEOUT        => 3,
      CURLOPT_CONNECTTIMEOUT => 2,
    ]);
    $resp = curl_exec($ch);
    curl_close($ch);
    if ($resp === false) {
      echo json_encode(['status' => 'offline', 'is_ready' => false]);
      return;
    }
    $data = json_decode($resp, true);
    echo json_encode($data ?: ['status' => 'error', 'is_ready' => false]);
  }

  // ── API: Ambil mode channel kirim WA ───────────────────────────────────

  public function api_wa_channel_config()
  {
    header('Content-Type: application/json');
    $cfg = $this->mWaApiSetting->get_setting();

    $mode = $cfg['mode'] ?? 'wa_service';
    $apiReady = ($mode === 'wa_api_token' && !empty(trim((string)($cfg['api_token'] ?? ''))));

    echo json_encode([
      'status' => 'success',
      'mode' => $mode,
      'is_ready' => ($mode === 'wa_service') ? true : $apiReady,
      'needs_token' => ($mode === 'wa_api_token' && !$apiReady),
    ]);
  }

  // ── API: Generate PDF Slip (simpan ke temp folder) ────────────────────

  public function api_generate_slip_pdf($id)
  {
    header('Content-Type: application/json');
    $item = $this->mGaji->get_by_id($id);
    if (!$item) {
      echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
      return;
    }

    $autoload = FCPATH . 'vendor/autoload.php';
    if (!file_exists($autoload)) {
      echo json_encode(['status' => 'error', 'message' => 'Composer autoload tidak ditemukan']);
      return;
    }
    require_once $autoload;

    // Ambil HTML slip gaji
    ob_start();
    $data = ['item' => $item, 'print_mode' => true];
    $this->load->view('back/penggajian/V_Penggajian_Bulanan_detail', $data);
    $html = ob_get_clean();

    // Buat PDF dengan Dompdf
    $dompdf = new \Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Simpan ke folder temp
    $dir = FCPATH . 'sw-content/slip-pdf/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $filename = 'SG-' . $item['periode'] . '-' . ($item['nip'] ?? $id) . '.pdf';
    $filepath = $dir . $filename;
    file_put_contents($filepath, $dompdf->output());

    echo json_encode([
      'status'   => 'success',
      'filepath' => $filepath,
      'filename' => $filename,
      'url'      => base_url('sw-content/slip-pdf/' . $filename),
    ]);
  }

  // ── API: Kirim WA Otomatis (1 karyawan) ──────────────────────────────

  public function api_send_wa_auto($id)
  {
    header('Content-Type: application/json');
    set_time_limit(60); // maks 60 detik per karyawan
    $item = $this->mGaji->get_by_id($id);
    if (!$item) {
      echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
      return;
    }

    $no_wa = trim($item['whatsapp'] ?? '');
    if (!$no_wa) {
      echo json_encode(['status' => 'error', 'message' => 'Nomor WA tidak tersedia untuk ' . $item['nama']]);
      return;
    }

    // 1. Generate PDF
    try {
      $autoload = FCPATH . 'vendor/autoload.php';
      if (!file_exists($autoload)) {
        echo json_encode(['status' => 'error', 'message' => 'Composer autoload tidak ditemukan di: ' . $autoload]);
        return;
      }
      require_once $autoload;

      if (!class_exists('\Dompdf\Dompdf')) {
        echo json_encode(['status' => 'error', 'message' => 'Class Dompdf tidak ditemukan. Jalankan: composer require dompdf/dompdf']);
        return;
      }

      ob_start();
      $this->load->view('back/penggajian/V_Slip_PDF', ['item' => $item]);
      $html = ob_get_clean();

      $dompdf = new \Dompdf\Dompdf();
      $dompdf->loadHtml($html, 'UTF-8');
      $dompdf->setPaper('A4', 'portrait');
      $dompdf->render();

      $dir = FCPATH . 'sw-content/slip-pdf/';
      if (!is_dir($dir)) mkdir($dir, 0755, true);

      $filename = 'SG-' . $item['periode'] . '-' . ($item['nip'] ?? $id) . '.pdf';
      $filepath = $dir . $filename;
      file_put_contents($filepath, $dompdf->output());
    } catch (\Throwable $e) {
      echo json_encode(['status' => 'error', 'message' => 'Error generate PDF: ' . $e->getMessage()]);
      return;
    }

    // 2. Buat pesan teks (breakdown lengkap)
    $bln_id = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    list($y, $m) = explode('-', $item['periode']);
    $label = $bln_id[(int)$m] . ' ' . $y;
    $rp = fn ($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');

    $msg  = "🧾 *SLIP GAJI - PT. RYAN CATERING*\n";
    $msg .= "Periode: *{$label}*\n\n";
    $msg .= "Nama    : *{$item['nama']}*\n";
    $msg .= "NIP     : {$item['nip']}\n";
    $msg .= "Jabatan : {$item['jabatan']}\n";
    $msg .= "─────────────────────────\n";
    $msg .= "📥 *PENDAPATAN*\n";
    $msg .= "  Gaji Pokok : {$rp($item['gaji_pokok'])}\n";
    if ((float)$item['lembur'] > 0)          $msg .= "  Lembur     : {$rp($item['lembur'])}\n";
    if ((float)$item['thr'] > 0)             $msg .= "  THR        : {$rp($item['thr'])}\n";
    if ((float)($item['pendapatan_lain'] ?? 0) > 0) $msg .= "  Lain-lain  : {$rp($item['pendapatan_lain'])}\n";
    $msg .= "*Total Pendapatan : {$rp($item['total_pendapatan'])}*\n";
    $msg .= "─────────────────────────\n";
    $msg .= "📤 *POTONGAN*\n";
    if ((float)$item['potongan_bpjs'] > 0)       $msg .= "  BPJS TK          : {$rp($item['potongan_bpjs'])}\n";
    if ((float)$item['potongan_ijin_sakit'] > 0) $msg .= "  Ijin/Sakit/Telat : {$rp($item['potongan_ijin_sakit'])}\n";
    if ((float)$item['potongan_kasbon'] > 0)     $msg .= "  Kasbon           : {$rp($item['potongan_kasbon'])}\n";
    if ((float)$item['potongan_poin'] > 0)       $msg .= "  Potongan Poin    : {$rp($item['potongan_poin'])}\n";
    if ((float)($item['potongan_lain'] ?? 0) > 0) $msg .= "  Lain-lain        : {$rp($item['potongan_lain'])}\n";
    $msg .= "*Total Potongan : {$rp($item['total_potongan'])}*\n";
    $msg .= "─────────────────────────\n";
    $msg .= "💰 *GAJI BERSIH : {$rp($item['gaji_bersih'])}*\n\n";
    $msg .= "_Terima kasih sudah bekerja keras!_\n";
    $msg .= "_- Management PT. Ryan Catering_";

    // 3. Kirim berdasarkan mode channel
    $cfg = $this->mWaApiSetting->get_setting();
    $mode = $cfg['mode'] ?? 'wa_service';

    if ($mode === 'wa_api_token') {
      $pdfPublicUrl = base_url('sw-content/slip-pdf/' . rawurlencode($filename));
      $send = $this->send_via_wa_api_token($cfg, $no_wa, $msg, $pdfPublicUrl);
    } else {
      $send = $this->send_via_wa_service($no_wa, $msg, $filepath);
    }

    if ($send['status'] === 'success') {
      echo json_encode(['status' => 'success', 'message' => 'Slip gaji berhasil dikirim ke ' . $item['nama']]);
      return;
    }

    echo json_encode(['status' => 'error', 'message' => $send['message']]);
  }

  private function normalize_wa_number($phone)
  {
    $digits = preg_replace('/\D+/', '', (string) $phone);
    if ($digits === '') {
      return '';
    }

    if (strpos($digits, '0') === 0) {
      $digits = '62' . substr($digits, 1);
    }

    if (strpos($digits, '62') !== 0) {
      $digits = '62' . ltrim($digits, '0');
    }

    return $digits;
  }

  private function send_via_wa_service($no_wa, $msg, $filepath)
  {
    $payload = json_encode([
      'phone'    => $no_wa,
      'message'  => $msg,
      'pdf_path' => $filepath,
    ]);

    $ch = curl_init('http://127.0.0.1:3001/send');
    curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POST           => true,
      CURLOPT_POSTFIELDS     => $payload,
      CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
      CURLOPT_TIMEOUT        => 30,
      CURLOPT_CONNECTTIMEOUT => 5,
    ]);
    $resp     = curl_exec($ch);
    $curlErr  = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($resp === false || $httpCode === 0) {
      return ['status' => 'error', 'message' => 'WA Service tidak berjalan. (' . $curlErr . ')'];
    }

    $result = json_decode($resp, true);
    if ($result === null) {
      return ['status' => 'error', 'message' => 'Response WA Service tidak valid: ' . substr($resp, 0, 200)];
    }

    if (!empty($result['success'])) {
      return ['status' => 'success'];
    }

    return ['status' => 'error', 'message' => $result['error'] ?? 'WA Service error (no message)'];
  }

  private function send_via_wa_api_token($cfg, $no_wa, $msg, $pdfPublicUrl)
  {
    $apiUrl = trim((string)($cfg['api_url'] ?? ''));
    $apiToken = trim((string)($cfg['api_token'] ?? ''));

    if ($apiUrl === '' || $apiToken === '') {
      return ['status' => 'error', 'message' => 'Mode Token WA API aktif, tetapi API URL / token belum disetting.'];
    }

    $target = $this->normalize_wa_number($no_wa);
    if ($target === '') {
      return ['status' => 'error', 'message' => 'Nomor WA tidak valid.'];
    }

    $finalMessage = $msg . "\n\n📄 Link Slip PDF:\n" . $pdfPublicUrl;

    // Format payload kompatibel dengan provider WA API berbasis token (contoh Fonnte).
    $postFields = [
      'target' => $target,
      'message' => $finalMessage,
      'url' => $pdfPublicUrl,
      'filename' => 'slip-gaji.pdf',
      'countryCode' => '62',
    ];

    $ch = curl_init($apiUrl);
    curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POST => true,
      CURLOPT_POSTFIELDS => http_build_query($postFields),
      CURLOPT_HTTPHEADER => [
        'Authorization: ' . $apiToken,
        'Content-Type: application/x-www-form-urlencoded',
      ],
      CURLOPT_TIMEOUT => 30,
      CURLOPT_CONNECTTIMEOUT => 5,
    ]);

    $resp = curl_exec($ch);
    $curlErr = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($resp === false || $httpCode === 0) {
      return ['status' => 'error', 'message' => 'WA API tidak dapat dijangkau. (' . $curlErr . ')'];
    }

    if ($httpCode >= 400) {
      return ['status' => 'error', 'message' => 'WA API mengembalikan HTTP ' . $httpCode . '.'];
    }

    $result = json_decode($resp, true);
    if ($result !== null) {
      if (
        (!empty($result['status']) && in_array(strtolower((string)$result['status']), ['true', 'success', 'sent'], true)) ||
        (!empty($result['success']))
      ) {
        return ['status' => 'success'];
      }

      if (!empty($result['message']) && stripos((string)$result['message'], 'success') !== false) {
        return ['status' => 'success'];
      }

      return ['status' => 'error', 'message' => (string)($result['reason'] ?? $result['message'] ?? 'WA API mengembalikan response gagal.')];
    }

    return ['status' => 'success'];
  }

  // ── API: Kirim WA Bulk Otomatis ────────────────────────────────────────

  public function api_send_wa_bulk()
  {
    header('Content-Type: application/json');
    $raw  = file_get_contents('php://input');
    $body = json_decode($raw, true);
    $ids  = $body['ids'] ?? [];

    if (empty($ids)) {
      echo json_encode(['status' => 'error', 'message' => 'Tidak ada ID yang dikirim']);
      return;
    }

    $autoload = FCPATH . 'vendor/autoload.php';
    require_once $autoload;

    $bln_id = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $dir    = FCPATH . 'sw-content/slip-pdf/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $items = [];
    $skipped = [];

    foreach ($ids as $id) {
      $item = $this->mGaji->get_by_id($id);
      if (!$item || !trim($item['whatsapp'] ?? '')) {
        $skipped[] = ['id' => $id, 'reason' => 'No WA kosong'];
        continue;
      }

      // Generate PDF
      ob_start();
      $this->load->view('back/penggajian/V_Penggajian_Bulanan_detail', ['item' => $item, 'print_mode' => true]);
      $html = ob_get_clean();

      $dompdf = new \Dompdf\Dompdf();
      $dompdf->loadHtml($html);
      $dompdf->setPaper('A4', 'portrait');
      $dompdf->render();

      $filename = 'SG-' . $item['periode'] . '-' . ($item['nip'] ?? $id) . '.pdf';
      $filepath = $dir . $filename;
      file_put_contents($filepath, $dompdf->output());

      list($y, $m) = explode('-', $item['periode']);
      $label = $bln_id[(int)$m] . ' ' . $y;
      $rp = fn ($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');

      $msg  = "🧾 *SLIP GAJI - PT. RYAN CATERING*\n";
      $msg .= "Periode: *{$label}*\n\n";
      $msg .= "Nama    : *{$item['nama']}*\n";
      $msg .= "NIP     : {$item['nip']}\n";
      $msg .= "Jabatan : {$item['jabatan']}\n";
      $msg .= "─────────────────────────\n";
      $msg .= "💰 *GAJI BERSIH : {$rp($item['gaji_bersih'])}*\n";
      $msg .= "_Terima kasih sudah bekerja keras!_\n";
      $msg .= "_- Management PT. Ryan Catering_";

      $items[] = [
        'phone'    => $item['whatsapp'],
        'message'  => $msg,
        'pdf_path' => $filepath,
        'nama'     => $item['nama'],
      ];
    }

    if (empty($items)) {
      echo json_encode(['status' => 'error', 'message' => 'Semua karyawan tidak memiliki nomor WA', 'skipped' => $skipped]);
      return;
    }

    // Kirim ke WA Service
    $payload = json_encode(['items' => $items]);
    $ctx = stream_context_create([
      'http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\nContent-Length: " . strlen($payload),
        'content' => $payload,
        'timeout' => 120,
      ]
    ]);
    $resp = @file_get_contents('http://127.0.0.1:3001/send-bulk', false, $ctx);
    if ($resp === false) {
      echo json_encode(['status' => 'error', 'message' => 'WA Service tidak berjalan.']);
      return;
    }
    $result = json_decode($resp, true);
    echo json_encode([
      'status'  => 'success',
      'message' => 'Selesai kirim ' . count($items) . ' pesan.',
      'results' => $result['results'] ?? [],
      'skipped' => $skipped,
    ]);
  }
}
