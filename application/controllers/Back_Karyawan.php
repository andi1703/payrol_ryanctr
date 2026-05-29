<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_Karyawan extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('M_Karyawan');
    $this->load->model('M_Jabatan');
    $this->load->helper('url');
    $this->load->library('form_validation');
    // Pastikan database diload
    $this->load->database();
  }

  public function index()
  {
    try {
      // Load ALL karyawan (active + nonaktif/resign) for management view
      $karyawans = $this->M_Karyawan->getAllKaryawanWithStatus();
    } catch (Exception $e) {
      $karyawans = [];
      log_message('error', 'Error loading karyawan: ' . $e->getMessage());
    }

    $data = [
      'title' => 'Karyawan Management',
      'karyawans' => $karyawans
    ];

    $this->load->view('back/karyawan/V_Karyawan', $data);
  }

  public function toggle_status()
  {
    $this->db->db_debug = FALSE;
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    $id = $this->input->post('id');
    if (empty($id)) {
      echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan']);
      return;
    }

    // Get current status before toggle so we can return new status
    $karyawan = $this->M_Karyawan->get_by_id_any($id);
    if (!$karyawan) {
      echo json_encode(['status' => 'error', 'message' => 'Data karyawan tidak ditemukan']);
      return;
    }

    $ok = $this->M_Karyawan->toggleStatus($id);
    if ($ok) {
      $new_status = ($karyawan['active'] == 'Y') ? 'N' : 'Y';
      $label = ($new_status == 'Y') ? 'Aktif' : 'Nonaktif (Resign)';
      echo json_encode(['status' => 'success', 'new_status' => $new_status, 'message' => 'Status karyawan diubah menjadi ' . $label]);
    } else {
      echo json_encode(['status' => 'error', 'message' => 'Gagal mengubah status karyawan']);
    }
  }

  public function get_all_json()
  {
    header('Content-Type: application/json');
    $rows = $this->db->select('id, nama, nip, jabatan')->where('active', 'Y')->order_by('nama', 'ASC')->get('tb_karyawan')->result_array();
    echo json_encode($rows);
  }

  public function get_data_karyawan()
  {
    $this->db->db_debug = FALSE;

    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    try {
      $data = $this->M_Karyawan->getAllKaryawan();
      echo json_encode(['show_data' => $data]);
    } catch (Exception $e) {
      log_message('error', 'Error get_data_karyawan: ' . $e->getMessage());
      echo json_encode([
        'show_data' => [],
        'error' => $e->getMessage()
      ]);
    }
  }

  public function get_karyawan_by_id()
  {
    $id = $this->input->post('id');
    $data = $this->M_Karyawan->getKaryawanById($id);
    header('Content-Type: application/json');
    if ($data) echo json_encode(['status' => 'success', 'data' => $data]);
    else echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
  }

  public function save_data()
  {
    // 1. Matikan db_debug agar error SQL tidak merusak format JSON
    $this->db->db_debug = FALSE;

    // 2. Bersihkan buffer output sebelumnya
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    // Log data yang masuk untuk debugging (Cek di application/logs/)
    log_message('debug', 'POST Data Karyawan: ' . print_r($this->input->post(), true));

    $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
    $this->form_validation->set_rules('whatsapp', 'No. Whatsapp', 'required|trim');
    $this->form_validation->set_rules('email', 'Email', 'trim|valid_email');

    // Validate email uniqueness
    $email = $this->input->post('email');
    $stat = $this->input->post('stat');
    $id = $this->input->post('id');

    if (!empty($email)) {
      if ($stat == 'edit') {
        // Check if email exists for other karyawan
        if ($this->M_Karyawan->check_email_exists($email, $id)) {
          echo json_encode(['status' => 'error', 'message' => 'Email sudah terdaftar untuk karyawan lain']);
          return;
        }
      } else {
        // Check if email exists for new karyawan
        if ($this->M_Karyawan->check_email_exists($email)) {
          echo json_encode(['status' => 'error', 'message' => 'Email sudah terdaftar. Gunakan email yang berbeda.']);
          return;
        }
      }
    }

    if ($this->form_validation->run() == FALSE) {
      echo json_encode(['status' => 'error', 'message' => strip_tags(validation_errors())]);
      return;
    }

    // Generate QR Code otomatis jika kosong
    $qr_code_input = $this->input->post('qr_code');
    if (empty($qr_code_input)) {
      $nip = $this->input->post('nip');
      $qr_code_input = 'QR-' . ($nip ?: time());
    }

    // Data Array - Pastikan nama key SAMA PERSIS dengan kolom tabel tb_karyawan
    $data = [
      'nama'          => $this->input->post('nama'),
      'nip'           => $this->input->post('nip'),
      'email'         => $this->input->post('email'),
      'tempat_lahir'  => $this->input->post('tempat_lahir'),
      'tanggal_lahir' => $this->input->post('tanggal_lahir'),
      'tanggal_masuk' => $this->input->post('tanggal_masuk') ?: null,
      'jenis_kelamin' => $this->input->post('jenis_kelamin'),
      'jabatan'       => $this->input->post('jabatan'), // Save jabatan name directly
      'whatsapp'      => $this->input->post('whatsapp'),
      'alamat'        => $this->input->post('alamat'),
      'tipe_gaji'     => $this->input->post('tipe_gaji'),
      'gaji_pokok'    => $this->input->post('gaji_pokok') ?: 0,
      'tarif_lembur'  => $this->input->post('tarif_lembur') ?: 0,
      'potongan_bpjs' => $this->input->post('potongan_bpjs') ?: 0,
      'qr_code'       => $qr_code_input
    ];

    // Handle password if provided
    $password = $this->input->post('password');
    if (!empty($password)) {
      $data['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    // Handle avatar upload
    if (!empty($_FILES['avatar']['name'])) {
      $config['upload_path']   = './uploads/avatar/';
      $config['allowed_types'] = 'gif|jpg|jpeg|png';
      $config['max_size']      = 2048; // 2MB
      $config['encrypt_name']  = TRUE; // Generate unique filename

      $this->load->library('upload', $config);

      if ($this->upload->do_upload('avatar')) {
        $upload_data = $this->upload->data();
        $data['avatar'] = $upload_data['file_name'];

        // Delete old avatar if editing
        if ($this->input->post('stat') == 'edit') {
          $id = $this->input->post('id');
          $old_data = $this->M_Karyawan->getKaryawanById($id);
          if ($old_data && !empty($old_data['avatar']) && file_exists('./uploads/avatar/' . $old_data['avatar'])) {
            @unlink('./uploads/avatar/' . $old_data['avatar']);
          }
        }
      } else {
        // Upload failed - log error but continue
        $upload_error = $this->upload->display_errors('', '');
        log_message('error', 'Avatar upload failed: ' . $upload_error);
      }
    }

    $stat = $this->input->post('stat');
    $success = false;
    $action = '';

    // Eksekusi Database
    if ($stat == 'edit') {
      $action = 'update';
      $id = $this->input->post('id');

      if (!empty($id)) {
        $success = $this->M_Karyawan->updateKaryawan($id, $data);
      } else {
        echo json_encode(['status' => 'error', 'message' => 'ID tidak valid untuk update']);
        return;
      }
    } else {
      $action = 'simpan';
      $success = $this->M_Karyawan->addKaryawan($data);
    }

    // Cek Hasil
    if ($success) {
      echo json_encode(['status' => 'success', 'message' => "Data berhasil di-$action"]);
    } else {
      // Tangkap error database spesifik
      $dberr = $this->db->error();
      $msg = isset($dberr['message']) && !empty($dberr['message']) ? $dberr['message'] : 'Terjadi kesalahan database yang tidak diketahui.';

      // Make error message more user-friendly
      if (strpos($msg, 'Duplicate entry') !== false) {
        if (strpos($msg, 'email') !== false) {
          $msg = 'Email sudah terdaftar. Gunakan email yang berbeda.';
        } elseif (strpos($msg, 'qr_code') !== false) {
          $msg = 'QR Code sudah digunakan. Sistem akan generate otomatis.';
        } else {
          $msg = 'Data sudah ada dalam sistem.';
        }
      }

      log_message('error', "DB Error saat $action karyawan: " . $dberr['message']);

      echo json_encode([
        'status' => 'error',
        'message' => $msg
      ]);
    }
  }

  public function delete_data()
  {
    $id = $this->input->post('id');
    header('Content-Type: application/json');

    if (empty($id)) {
      echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan']);
      return;
    }

    $ok = $this->M_Karyawan->deleteKaryawan($id);
    if ($ok) echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    else echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data']);
  }

  public function get_jabatan()
  {
    header('Content-Type: application/json');
    $data = $this->M_Jabatan->get_all();
    echo json_encode($data);
  }

  public function get_next_nip()
  {
    header('Content-Type: application/json');
    $row = $this->db->select_max('nip')->get('tb_karyawan')->row_array();
    $last_nip = $row['nip'] ?? '';
    // Extract numeric suffix, e.g. "RC007" -> 7
    $num = 1;
    if (preg_match('/(\d+)$/', $last_nip, $m)) {
      $num = (int)$m[1] + 1;
    }
    $next = 'RC' . str_pad($num, 3, '0', STR_PAD_LEFT);
    echo json_encode(['status' => 'success', 'nip' => $next]);
  }

  // ==================== IMPORT EXCEL METHODS ====================

  public function export_excel()
  {
    require_once APPPATH . '../vendor/autoload.php';

    $rows = $this->db
      ->select('nip, nama, jabatan, jenis_kelamin, tanggal_lahir, tempat_lahir, tanggal_masuk, whatsapp, email, alamat, tipe_gaji')
      ->order_by('nama', 'ASC')
      ->get('tb_karyawan')
      ->result_array();

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Data Karyawan');

    // Header style
    $headerStyle = [
      'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
      'fill'      => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1e3a5f']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'borders'   => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
    ];

    $headers = ['No', 'NIP', 'Nama', 'Jabatan', 'Jenis Kelamin', 'Tanggal Lahir', 'Tempat Lahir', 'Tanggal Masuk', 'No WhatsApp', 'Email', 'Alamat', 'Tipe Gaji'];
    $sheet->fromArray($headers, null, 'A1');
    $sheet->getStyle('A1:L1')->applyFromArray($headerStyle);

    // Data rows
    $no = 1;
    foreach ($rows as $row) {
      $rowIndex = $no + 1;
      $sheet->fromArray([
        $no,
        $row['nip'],
        $row['nama'],
        $row['jabatan'],
        $row['jenis_kelamin'],
        $row['tanggal_lahir'],
        $row['tempat_lahir'],
        $row['tanggal_masuk'],
        $row['whatsapp'],
        $row['email'],
        $row['alamat'],
        $row['tipe_gaji'],
      ], null, 'A' . $rowIndex);
      $sheet->getCell('I' . $rowIndex)->setValueExplicit($row['whatsapp'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
      $no++;
    }

    // Auto width
    foreach (range('A', 'L') as $col) {
      $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Zebra stripe
    for ($i = 2; $i <= count($rows) + 1; $i++) {
      if ($i % 2 === 0) {
        $sheet->getStyle('A' . $i . ':L' . $i)->getFill()
          ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
          ->getStartColor()->setARGB('FFf0f4f8');
      }
    }

    $filename = 'Data_Karyawan_' . date('Ymd_His') . '.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
    $writer->save('php://output');
    exit;
  }

  public function download_template()
  {
    require_once APPPATH . '../vendor/autoload.php';

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set header
    $sheet->setCellValue('A1', 'Nama');
    $sheet->setCellValue('B1', 'NIP');
    $sheet->setCellValue('C1', 'Email');
    $sheet->setCellValue('D1', 'Tempat Lahir');
    $sheet->setCellValue('E1', 'Tanggal Lahir');
    $sheet->setCellValue('F1', 'Tanggal Masuk');
    $sheet->setCellValue('G1', 'Jenis Kelamin');
    $sheet->setCellValue('H1', 'Jabatan');
    $sheet->setCellValue('I1', 'WhatsApp');
    $sheet->setCellValue('J1', 'Alamat');
    $sheet->setCellValue('K1', 'Tipe Gaji');
    $sheet->setCellValue('L1', 'Gaji Pokok');
    $sheet->setCellValue('M1', 'Potongan BPJS');

    // Styling header
    $headerStyle = [
      'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
    ];
    $sheet->getStyle('A1:M1')->applyFromArray($headerStyle);

    // Set example data
    $sheet->setCellValue('A2', 'Budi Santoso');
    $sheet->setCellValue('B2', 'NIP001');
    $sheet->setCellValue('C2', 'budi@example.com');
    $sheet->setCellValue('D2', 'Jakarta');
    $sheet->setCellValue('E2', '1990-01-15');
    $sheet->setCellValue('F2', '2020-01-01');
    $sheet->setCellValue('G2', 'L');
    $sheet->setCellValue('H2', 'Manager');
    $sheet->setCellValue('I2', '081234567890');
    $sheet->setCellValue('J2', 'Jl. Contoh No. 123');
    $sheet->setCellValue('K2', 'bulanan');
    $sheet->setCellValue('L2', '5000000');
    $sheet->setCellValue('M2', '150000');

    // Auto width
    foreach (range('A', 'M') as $col) {
      $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Add notes
    $sheet->setCellValue('A14', 'CATATAN:');
    $sheet->setCellValue('A15', '- Jenis Kelamin: L (Laki-laki) atau P (Perempuan)');
    $sheet->setCellValue('A16', '- Tipe Gaji: bulanan atau harian');
    $sheet->setCellValue('A17', '- Tanggal Lahir & Tanggal Masuk format: YYYY-MM-DD (contoh: 1990-01-15)');
    $sheet->setCellValue('A18', '- Gaji dalam angka saja tanpa titik/koma (contoh: 5000000)');
    $sheet->setCellValue('A19', '- Potongan BPJS = Gaji Pokok x 3% (karyawan), otomatis jika dikosongkan');

    $sheet->getStyle('A14:A19')->getFont()->setItalic(true)->setSize(9);

    // Download
    $filename = 'Template_Import_Karyawan_' . date('Ymd_His') . '.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
  }

  public function preview_import()
  {
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    try {
      if (!isset($_FILES['file_excel']) || $_FILES['file_excel']['error'] != 0) {
        echo json_encode(['status' => 'error', 'message' => 'File tidak ditemukan atau error upload']);
        return;
      }

      $file = $_FILES['file_excel']['tmp_name'];
      $ext = pathinfo($_FILES['file_excel']['name'], PATHINFO_EXTENSION);

      if (!in_array($ext, ['xlsx', 'xls', 'csv'])) {
        echo json_encode(['status' => 'error', 'message' => 'Format file harus .xlsx, .xls, atau .csv']);
        return;
      }

      // Check if vendor autoload exists
      $autoload_path = APPPATH . '../vendor/autoload.php';
      if (!file_exists($autoload_path)) {
        echo json_encode(['status' => 'error', 'message' => 'PhpSpreadsheet library tidak ditemukan. Jalankan: composer require phpoffice/phpspreadsheet']);
        return;
      }

      require_once $autoload_path;

      $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
      $sheet = $spreadsheet->getActiveSheet();
      $rows = $sheet->toArray();

      // Skip header (row 0)
      $data = [];
      for ($i = 1; $i < count($rows); $i++) {
        $row = $rows[$i];

        // Skip empty rows
        if (empty($row[0]) && empty($row[1])) continue;

        // Normalize jenis_kelamin
        $jenis_kelamin = strtolower(trim($row[6] ?? ''));
        if ($jenis_kelamin === 'l' || $jenis_kelamin === 'laki-laki' || $jenis_kelamin === 'male') {
          $jenis_kelamin = 'Laki-laki';
        } elseif ($jenis_kelamin === 'p' || $jenis_kelamin === 'perempuan' || $jenis_kelamin === 'female') {
          $jenis_kelamin = 'Perempuan';
        } else {
          $jenis_kelamin = '';
        }

        // Normalize tipe_gaji
        $tipe_gaji = strtolower(trim($row[10] ?? ''));
        if (!in_array($tipe_gaji, ['harian', 'bulanan'])) {
          $tipe_gaji = 'harian';
        }

        $data[] = [
          'nama' => trim($row[0] ?? ''),
          'nip' => trim($row[1] ?? ''),
          'email' => trim($row[2] ?? ''),
          'tempat_lahir' => trim($row[3] ?? ''),
          'tanggal_lahir' => $this->formatDate($row[4] ?? ''),
          'tanggal_masuk' => $this->formatDate($row[5] ?? ''),
          'jenis_kelamin' => $jenis_kelamin,
          'jabatan' => trim($row[7] ?? ''),
          'whatsapp' => trim($row[8] ?? ''),
          'alamat' => trim($row[9] ?? ''),
          'tipe_gaji' => $tipe_gaji,
          'gaji_pokok' => $this->cleanNumber($row[11] ?? 0),
          'potongan_bpjs' => $this->cleanNumber($row[12] ?? 0)
        ];
      }

      echo json_encode(['status' => 'success', 'data' => $data]);
    } catch (Exception $e) {
      log_message('error', 'Error preview import: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
      echo json_encode(['status' => 'error', 'message' => 'Gagal membaca file: ' . $e->getMessage()]);
    }
  }

  public function process_import()
  {
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    try {
      $json = file_get_contents('php://input');
      $input = json_decode($json, true);

      if (!isset($input['data']) || !is_array($input['data'])) {
        echo json_encode(['status' => 'error', 'message' => 'Data tidak valid']);
        return;
      }

      $data = $input['data'];
      $imported = 0;
      $failed = 0;
      $errors = [];

      foreach ($data as $index => $row) {
        // Validasi required
        if (empty($row['nama']) || empty($row['whatsapp'])) {
          $failed++;
          $errors[] = "Baris " . ($index + 1) . ": Nama dan WhatsApp wajib diisi";
          continue;
        }

        // Normalize jenis_kelamin
        $jenis_kelamin = strtolower(trim($row['jenis_kelamin']));
        if ($jenis_kelamin === 'l' || $jenis_kelamin === 'laki-laki' || $jenis_kelamin === 'male') {
          $jenis_kelamin = 'Laki-laki';
        } elseif ($jenis_kelamin === 'p' || $jenis_kelamin === 'perempuan' || $jenis_kelamin === 'female') {
          $jenis_kelamin = 'Perempuan';
        } else {
          $jenis_kelamin = null;
        }

        // Check duplicate email
        if (!empty($row['email'])) {
          $existing = $this->db->get_where('tb_karyawan', ['email' => $row['email']])->row_array();
          if ($existing) {
            $failed++;
            $errors[] = "Baris " . ($index + 1) . ": Email {$row['email']} sudah terdaftar";
            continue;
          }
        }

        // Prepare data
        $nip = $row['nip'] ?: time(); // Use NIP or generate unique number
        $karyawanData = [
          'nama' => $row['nama'],
          'nip' => $row['nip'] ?: null,
          'email' => $row['email'] ?: null,
          'tempat_lahir' => $row['tempat_lahir'] ?: null,
          'tanggal_lahir' => $row['tanggal_lahir'] ?: null,
          'tanggal_masuk' => $row['tanggal_masuk'] ?: null,
          'jenis_kelamin' => $jenis_kelamin,
          'jabatan' => $row['jabatan'] ?: null,
          'whatsapp' => $row['whatsapp'],
          'alamat' => $row['alamat'] ?: null,
          'tipe_gaji' => in_array($row['tipe_gaji'], ['harian', 'bulanan']) ? $row['tipe_gaji'] : 'harian',
          'gaji_pokok' => floatval($row['gaji_pokok']) ?: 0,
          'tarif_lembur' => 20000,
          'potongan_bpjs' => floatval($row['potongan_bpjs']) ?: 0,
          'qr_code' => 'QR-' . $nip,
          'password' => password_hash('12345678', PASSWORD_DEFAULT),
          'active' => 'Y'
        ];

        // Insert ke database
        try {
          $result = $this->M_Karyawan->addKaryawan($karyawanData);
          if ($result) {
            $imported++;
          } else {
            $failed++;
            $errors[] = "Baris " . ($index + 1) . ": Gagal menyimpan ke database";
          }
        } catch (Exception $e) {
          $failed++;
          $errorMsg = $e->getMessage();

          // Parse error untuk message yang lebih user-friendly
          if (strpos($errorMsg, 'Duplicate entry') !== false) {
            if (strpos($errorMsg, 'email') !== false) {
              $errorMsg = "Email sudah terdaftar";
            } elseif (strpos($errorMsg, 'nip') !== false) {
              $errorMsg = "NIP sudah terdaftar";
            } else {
              $errorMsg = "Data duplikat";
            }
          }

          $errors[] = "Baris " . ($index + 1) . ": " . $errorMsg;
          log_message('error', 'Import error row ' . ($index + 1) . ': ' . $e->getMessage());
        }
      }

      echo json_encode([
        'status' => 'success',
        'message' => 'Import selesai',
        'imported' => $imported,
        'failed' => $failed,
        'errors' => $errors
      ]);
    } catch (Exception $e) {
      log_message('error', 'Error process_import: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
      echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
    }
  }

  /**
   * Render ID Card view (standalone) using GET params.
   * Accessible via /Back_Karyawan/idcard?nama=...&nip=...&jabatan=...&qr=...
   */
  public function idcard()
  {
    $nama = $this->input->get('nama', true);
    $nip = $this->input->get('nip', true);
    $jabatan = $this->input->get('jabatan', true);
    $qr = $this->input->get('qr', true) ?: $nip;

    $data = [
      'nama' => $nama,
      'nip' => $nip,
      'jabatan' => $jabatan,
      'qr' => $qr
    ];

    // load the view which will render the ID card and provide download/print
    $this->load->view('back/karyawan/V_IdCard', $data);
  }

  // Helper functions
  private function formatDate($value)
  {
    if (empty($value)) return null;

    // If already in YYYY-MM-DD format
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
      return $value;
    }

    // Try to parse Excel date
    if (is_numeric($value)) {
      $unix_date = ($value - 25569) * 86400;
      return date('Y-m-d', $unix_date);
    }

    return $value;
  }

  private function cleanNumber($value)
  {
    if (empty($value)) return 0;
    // Remove non-numeric characters except dot and minus
    $cleaned = preg_replace('/[^0-9.-]/', '', $value);
    return floatval($cleaned);
  }

  /**
   * DEBUG: Test database connection
   */
  public function test_db()
  {
    header('Content-Type: application/json');

    try {
      // Test 1: Select all karyawan
      $query = $this->db->query("SELECT * FROM tb_karyawan LIMIT 5");
      $result = $query->result_array();

      echo json_encode([
        'status' => 'success',
        'count' => count($result),
        'data' => $result,
        'fields' => $this->db->list_fields('tb_karyawan')
      ]);
    } catch (Exception $e) {
      echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ]);
    }
  }

  /**
   * API: Get karyawan by ID or QR Code
   * Method: GET
   * URL: Back_Karyawan/get_by_id/8371 atau /QR-8371
   */
  public function get_by_id($karyawan_id = null)
  {
    header('Content-Type: application/json');

    try {
      if (!$karyawan_id) {
        echo json_encode(['status' => 'error', 'message' => 'ID/QR Code tidak valid']);
        return;
      }

      // Auto detect: cari by QR Code atau ID
      $karyawan = $this->M_Karyawan->get_by_qr_or_id($karyawan_id);

      if ($karyawan) {
        // Add karyawan_id alias for consistency
        $karyawan['karyawan_id'] = isset($karyawan['id']) ? $karyawan['id'] : null;
        $karyawan['jabatan_nama'] = isset($karyawan['jabatan']) ? $karyawan['jabatan'] : '-';

        echo json_encode($karyawan);
      } else {
        echo json_encode(['status' => 'error', 'message' => 'Karyawan dengan QR/ID ' . $karyawan_id . ' tidak ditemukan atau tidak aktif']);
      }
    } catch (Exception $e) {
      echo json_encode(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
    }
  }

  /**
   * API: Get all karyawan
   * Method: GET
   */
  public function get_all()
  {
    header('Content-Type: application/json');

    $karyawans = $this->M_Karyawan->get_all();

    // Add karyawan_id alias for each record
    foreach ($karyawans as &$karyawan) {
      $karyawan['karyawan_id'] = $karyawan['id'];
    }

    echo json_encode($karyawans);
  }

  /**
   * API: Get karyawan yang jabatannya terdaftar di hak cuti jabatan
   * Method: GET
   */
  public function get_karyawan_with_hak_cuti()
  {
    header('Content-Type: application/json');

    $karyawans = $this->M_Karyawan->get_with_hak_cuti();

    foreach ($karyawans as &$karyawan) {
      $karyawan['karyawan_id'] = $karyawan['id'];
    }

    echo json_encode($karyawans);
  }

  /**
   * Print QR Codes untuk semua karyawan
   */
  public function print_qr_codes()
  {
    $data['karyawans'] = $this->M_Karyawan->get_all();
    $this->load->view('back/karyawan/V_Print_QR', $data);
  }
}
