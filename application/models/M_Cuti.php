<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Cuti extends CI_Model
{
  /**
   * Get all cuti karyawan with filters
   */
  public function get_all($filters = [])
  {
    // Check if karyawan_pengganti_id column exists
    $column_exists = $this->db->field_exists('karyawan_pengganti_id', 'tb_cuti_karyawan');

    if ($column_exists) {
      $this->db->select('
        ck.*,
        k.nama AS nama_karyawan,
        k.nip,
        k.jabatan,
        k.avatar,
        j.jabatan AS nama_jabatan,
        kp.nama AS nama_karyawan_pengganti,
        kp.nip AS nip_karyawan_pengganti,
        kp.jabatan AS jabatan_karyawan_pengganti,
        ka.nama AS nama_approver,
        ka.nip AS nip_approver,
        ka.jabatan AS jabatan_approver
      ');
      $this->db->from('tb_cuti_karyawan ck');
      $this->db->join('tb_karyawan k', 'ck.karyawan_id = k.id', 'left');
      $this->db->join('tb_jabatan j', 'k.jabatan COLLATE utf8mb4_general_ci = j.jabatan COLLATE utf8mb4_general_ci', 'left', FALSE);
      $this->db->join('tb_karyawan kp', 'ck.karyawan_pengganti_id = kp.id', 'left'); // Join untuk karyawan pengganti
      $this->db->join('tb_karyawan ka', 'ck.approved_by = ka.id', 'left'); // Join untuk approver
    } else {
      // Fallback if column doesn't exist yet
      $this->db->select('
        ck.*,
        k.nama AS nama_karyawan,
        k.nip,
        k.jabatan,
        k.avatar,
        j.jabatan AS nama_jabatan,
        NULL AS nama_karyawan_pengganti,
        NULL AS nip_karyawan_pengganti,
        NULL AS jabatan_karyawan_pengganti,
        NULL AS nama_approver,
        NULL AS nip_approver,
        NULL AS jabatan_approver
      ');
      $this->db->from('tb_cuti_karyawan ck');
      $this->db->join('tb_karyawan k', 'ck.karyawan_id = k.id', 'left');
      $this->db->join('tb_jabatan j', 'k.jabatan COLLATE utf8mb4_general_ci = j.jabatan COLLATE utf8mb4_general_ci', 'left', FALSE);
      $this->db->join('tb_karyawan ka', 'ck.approved_by = ka.id', 'left');
    }

    // Apply filters
    if (!empty($filters['karyawan_id'])) {
      $this->db->where('ck.karyawan_id', $filters['karyawan_id']);
    }
    if (!empty($filters['status_approval'])) {
      $this->db->where('ck.status_approval', $filters['status_approval']);
    }
    if (!empty($filters['tahun'])) {
      $this->db->where('YEAR(ck.tanggal_mulai)', $filters['tahun']);
    }
    if (!empty($filters['bulan'])) {
      $this->db->where('MONTH(ck.tanggal_mulai)', $filters['bulan']);
    }
    if (!empty($filters['jenis_cuti'])) {
      $this->db->where('ck.jenis_cuti', $filters['jenis_cuti']);
    }

    $this->db->order_by('ck.tanggal_mulai', 'DESC');
    $query = $this->db->get();
    return $query->result_array();
  }

  /**
   * Get cuti by ID
   */
  public function get_by_id($cuti_id)
  {
    // Check if karyawan_pengganti_id column exists
    $column_exists = $this->db->field_exists('karyawan_pengganti_id', 'tb_cuti_karyawan');

    if ($column_exists) {
      $this->db->select('
        ck.*,
        k.nama AS nama_karyawan,
        k.nip,
        k.jabatan,
        k.avatar,
        j.jabatan AS nama_jabatan,
        kp.nama AS nama_karyawan_pengganti,
        kp.nip AS nip_karyawan_pengganti,
        kp.jabatan AS jabatan_karyawan_pengganti,
        ka.nama AS nama_approver,
        ka.nip AS nip_approver,
        ka.jabatan AS jabatan_approver
      ');
      $this->db->from('tb_cuti_karyawan ck');
      $this->db->join('tb_karyawan k', 'ck.karyawan_id = k.id', 'left');
      $this->db->join('tb_jabatan j', 'k.jabatan COLLATE utf8mb4_general_ci = j.jabatan COLLATE utf8mb4_general_ci', 'left', FALSE);
      $this->db->join('tb_karyawan kp', 'ck.karyawan_pengganti_id = kp.id', 'left');
      $this->db->join('tb_karyawan ka', 'ck.approved_by = ka.id', 'left'); // Join untuk approver
    } else {
      // Fallback if column doesn't exist yet
      $this->db->select('
        ck.*,
        k.nama AS nama_karyawan,
        k.nip,
        k.jabatan,
        k.avatar,
        j.jabatan AS nama_jabatan,
        NULL AS nama_karyawan_pengganti,
        NULL AS nip_karyawan_pengganti,
        NULL AS jabatan_karyawan_pengganti,
        NULL AS nama_approver,
        NULL AS nip_approver,
        NULL AS jabatan_approver
      ');
      $this->db->from('tb_cuti_karyawan ck');
      $this->db->join('tb_karyawan k', 'ck.karyawan_id = k.id', 'left');
      $this->db->join('tb_jabatan j', 'k.jabatan COLLATE utf8mb4_general_ci = j.jabatan COLLATE utf8mb4_general_ci', 'left', FALSE);
      $this->db->join('tb_karyawan ka', 'ck.approved_by = ka.id', 'left');
    }

    $this->db->where('ck.cuti_id', $cuti_id);
    $query = $this->db->get();
    return $query->row_array();
  }

  /**
   * Insert cuti karyawan
   */
  public function insert($data)
  {
    // Calculate jumlah_hari including both start and end dates
    $start = new DateTime($data['tanggal_mulai']);
    $end = new DateTime($data['tanggal_selesai']);
    $interval = $start->diff($end);
    $data['jumlah_hari'] = $interval->days + 1; // +1 to include end date

    $this->db->insert('tb_cuti_karyawan', $data);
    return $this->db->insert_id();
  }

  /**
   * Update cuti karyawan
   */
  public function update($cuti_id, $data)
  {
    // Recalculate jumlah_hari if dates are updated
    if (isset($data['tanggal_mulai']) && isset($data['tanggal_selesai'])) {
      $start = new DateTime($data['tanggal_mulai']);
      $end = new DateTime($data['tanggal_selesai']);
      $interval = $start->diff($end);
      $data['jumlah_hari'] = $interval->days + 1;
    }

    $this->db->where('cuti_id', $cuti_id);
    return $this->db->update('tb_cuti_karyawan', $data);
  }

  /**
   * Delete cuti karyawan
   */
  public function delete($cuti_id)
  {
    $this->db->where('cuti_id', $cuti_id);
    return $this->db->delete('tb_cuti_karyawan');
  }

  /**
   * Get sisa hak cuti karyawan untuk tahun tertentu
   * Menghitung: hak_cuti - cuti_bersama - cuti_terpakai
   * 
   * @param int $karyawan_id
   * @param int $tahun (optional, default current year)
   * @return array
   */
  public function get_sisa_hak_cuti($karyawan_id, $tahun = null)
  {
    try {
      if (!$tahun) {
        $tahun = date('Y');
      }

      // Get employee data with jabatan
      $this->db->select('k.id, k.nama, k.nip, k.jabatan, j.id AS jabatan_id, j.jabatan AS nama_jabatan');
      $this->db->from('tb_karyawan k');
      $this->db->join('tb_jabatan j', 'k.jabatan COLLATE utf8mb4_general_ci = j.jabatan COLLATE utf8mb4_general_ci', 'left', FALSE);
      $this->db->where('k.id', $karyawan_id);
      $karyawan = $this->db->get()->row_array();

      if (!$karyawan) {
        return [
          'status' => 'error',
          'message' => 'Karyawan tidak ditemukan'
        ];
      }

      // Get hak cuti tahunan from jabatan (default 12 if not set)
      $hak_cuti_tahunan = 12; // default
      // Default hak cuti sakit per tahun
      $hak_cuti_sakit = 5; // default
      // Default hak cuti izin per tahun
      $hak_cuti_izin = 6; // default
      if ($karyawan['jabatan_id']) {
        // Check if table exists first
        if ($this->db->table_exists('tb_hak_cuti_jabatan')) {
          $this->db->select('jumlah_cuti_tahunan');
          // If column jumlah_cuti_sakit exists, select it too
          if ($this->db->field_exists('jumlah_cuti_sakit', 'tb_hak_cuti_jabatan')) {
            $this->db->select('jumlah_cuti_sakit');
          }
          if ($this->db->field_exists('jumlah_cuti_izin', 'tb_hak_cuti_jabatan')) {
            $this->db->select('jumlah_cuti_izin');
          }
          $this->db->from('tb_hak_cuti_jabatan');
          $this->db->where('jabatan_id', $karyawan['jabatan_id']);
          $hak_cuti = $this->db->get()->row_array();
          if ($hak_cuti) {
            $hak_cuti_tahunan = isset($hak_cuti['jumlah_cuti_tahunan']) ? (int)$hak_cuti['jumlah_cuti_tahunan'] : $hak_cuti_tahunan;
            if (isset($hak_cuti['jumlah_cuti_sakit'])) {
              $hak_cuti_sakit = (int)$hak_cuti['jumlah_cuti_sakit'];
            }
            if (isset($hak_cuti['jumlah_cuti_izin'])) {
              $hak_cuti_izin = (int)$hak_cuti['jumlah_cuti_izin'];
            }
          }
        }
      }

      // Calculate total cuti bersama days for this year
      $total_cuti_bersama = 0;
      if ($this->db->table_exists('tb_cuti_bersama')) {
        $total_cuti_bersama = $this->get_total_cuti_bersama_days($tahun);
      }

      // Get total used cuti (approved only) for this year (tahunan)
      $cuti_terpakai = 0;
      $cuti_pending = 0;
      if ($this->db->table_exists('tb_cuti_karyawan')) {
        // Approved tahunan
        $this->db->select('SUM(jumlah_hari) as total_used');
        $this->db->from('tb_cuti_karyawan');
        $this->db->where('karyawan_id', $karyawan_id);
        $this->db->where('status_approval', 'approved');
        $this->db->where('jenis_cuti', 'tahunan');
        $this->db->where('YEAR(tanggal_mulai)', $tahun);
        $used_query = $this->db->get()->row_array();
        $cuti_terpakai = $used_query['total_used'] ? (int)$used_query['total_used'] : 0;

        // Pending tahunan
        $this->db->select('SUM(jumlah_hari) as total_pending');
        $this->db->from('tb_cuti_karyawan');
        $this->db->where('karyawan_id', $karyawan_id);
        $this->db->where('status_approval', 'pending');
        $this->db->where('jenis_cuti', 'tahunan');
        $this->db->where('YEAR(tanggal_mulai)', $tahun);
        $pending_query = $this->db->get()->row_array();
        $cuti_pending = $pending_query['total_pending'] ? (int)$pending_query['total_pending'] : 0;

        // Approved sakit
        $this->db->select('SUM(jumlah_hari) as total_used_sakit');
        $this->db->from('tb_cuti_karyawan');
        $this->db->where('karyawan_id', $karyawan_id);
        $this->db->where('status_approval', 'approved');
        $this->db->where('jenis_cuti', 'sakit');
        $this->db->where('YEAR(tanggal_mulai)', $tahun);
        $used_sakit_query = $this->db->get()->row_array();
        $cuti_sakit_terpakai = $used_sakit_query['total_used_sakit'] ? (int)$used_sakit_query['total_used_sakit'] : 0;

        // Pending sakit
        $this->db->select('SUM(jumlah_hari) as total_pending_sakit');
        $this->db->from('tb_cuti_karyawan');
        $this->db->where('karyawan_id', $karyawan_id);
        $this->db->where('status_approval', 'pending');
        $this->db->where('jenis_cuti', 'sakit');
        $this->db->where('YEAR(tanggal_mulai)', $tahun);
        $pending_sakit_query = $this->db->get()->row_array();
        $cuti_pending_sakit = $pending_sakit_query['total_pending_sakit'] ? (int)$pending_sakit_query['total_pending_sakit'] : 0;

        // Approved izin
        $this->db->select('SUM(jumlah_hari) as total_used_izin');
        $this->db->from('tb_cuti_karyawan');
        $this->db->where('karyawan_id', $karyawan_id);
        $this->db->where('status_approval', 'approved');
        $this->db->where('jenis_cuti', 'izin');
        $this->db->where('YEAR(tanggal_mulai)', $tahun);
        $used_izin_query = $this->db->get()->row_array();
        $cuti_izin_terpakai = $used_izin_query['total_used_izin'] ? (int)$used_izin_query['total_used_izin'] : 0;

        // Pending izin
        $this->db->select('SUM(jumlah_hari) as total_pending_izin');
        $this->db->from('tb_cuti_karyawan');
        $this->db->where('karyawan_id', $karyawan_id);
        $this->db->where('status_approval', 'pending');
        $this->db->where('jenis_cuti', 'izin');
        $this->db->where('YEAR(tanggal_mulai)', $tahun);
        $pending_izin_query = $this->db->get()->row_array();
        $cuti_pending_izin = $pending_izin_query['total_pending_izin'] ? (int)$pending_izin_query['total_pending_izin'] : 0;

        // Approved lainnya
        $this->db->select('SUM(jumlah_hari) as total_used_lainnya');
        $this->db->from('tb_cuti_karyawan');
        $this->db->where('karyawan_id', $karyawan_id);
        $this->db->where('status_approval', 'approved');
        $this->db->where('jenis_cuti', 'lainnya');
        $this->db->where('YEAR(tanggal_mulai)', $tahun);
        $used_lainnya_query = $this->db->get()->row_array();
        $cuti_lainnya_terpakai = $used_lainnya_query['total_used_lainnya'] ? (int)$used_lainnya_query['total_used_lainnya'] : 0;

        // Pending lainnya
        $this->db->select('SUM(jumlah_hari) as total_pending_lainnya');
        $this->db->from('tb_cuti_karyawan');
        $this->db->where('karyawan_id', $karyawan_id);
        $this->db->where('status_approval', 'pending');
        $this->db->where('jenis_cuti', 'lainnya');
        $this->db->where('YEAR(tanggal_mulai)', $tahun);
        $pending_lainnya_query = $this->db->get()->row_array();
        $cuti_pending_lainnya = $pending_lainnya_query['total_pending_lainnya'] ? (int)$pending_lainnya_query['total_pending_lainnya'] : 0;
      } else {
        $cuti_sakit_terpakai = 0;
        $cuti_pending_sakit  = 0;
        $cuti_izin_terpakai  = 0;
        $cuti_pending_izin   = 0;
        $cuti_lainnya_terpakai  = 0;
        $cuti_pending_lainnya   = 0;
      }

      // Calculate sisa cuti (tahunan)
      $sisa_cuti = $hak_cuti_tahunan - $total_cuti_bersama - $cuti_terpakai;

      // Calculate sisa cuti sakit
      $sisa_cuti_sakit = $hak_cuti_sakit - $cuti_sakit_terpakai;

      // Calculate sisa cuti izin
      $sisa_cuti_izin = $hak_cuti_izin - $cuti_izin_terpakai;

      return [
        'status' => 'success',
        'data' => [
          'karyawan_id'      => $karyawan_id,
          'nama_karyawan'    => $karyawan['nama'],
          'nip'              => isset($karyawan['nip']) ? $karyawan['nip'] : null,
          'jabatan'          => isset($karyawan['nama_jabatan']) ? $karyawan['nama_jabatan'] : $karyawan['jabatan'],
          'tahun'            => $tahun,

          // Tahunan
          'hak_cuti_tahunan'          => $hak_cuti_tahunan,
          'total_cuti_bersama'        => $total_cuti_bersama,
          'cuti_terpakai'             => $cuti_terpakai,
          'cuti_pending'              => $cuti_pending,
          'sisa_cuti'                 => $sisa_cuti,
          'sisa_setelah_pending'      => $sisa_cuti - $cuti_pending,

          // Sakit
          'hak_cuti_sakit'                    => $hak_cuti_sakit,
          'cuti_sakit_terpakai'               => isset($cuti_sakit_terpakai) ? $cuti_sakit_terpakai : 0,
          'cuti_pending_sakit'                => isset($cuti_pending_sakit) ? $cuti_pending_sakit : 0,
          'sisa_cuti_sakit'                   => $sisa_cuti_sakit,
          'sisa_cuti_sakit_setelah_pending'   => $sisa_cuti_sakit - (isset($cuti_pending_sakit) ? $cuti_pending_sakit : 0),

          // Izin
          'hak_cuti_izin'             => $hak_cuti_izin,
          'cuti_izin_terpakai'        => $cuti_izin_terpakai,
          'cuti_pending_izin'         => $cuti_pending_izin,
          'sisa_cuti_izin'            => $sisa_cuti_izin,

          // Lainnya (tidak ada batas hak)
          'cuti_lainnya_terpakai'     => $cuti_lainnya_terpakai,
          'cuti_pending_lainnya'      => $cuti_pending_lainnya,
        ]
      ];
    } catch (Exception $e) {
      return [
        'status' => 'error',
        'message' => 'Error calculating sisa cuti: ' . $e->getMessage(),
        'debug' => [
          'karyawan_id' => $karyawan_id,
          'tahun' => $tahun
        ]
      ];
    }
  }

  /**
   * Get total hari cuti bersama untuk tahun tertentu
   * 
   * @param int $tahun
   * @return int Total days
   */
  public function get_total_cuti_bersama_days($tahun)
  {
    try {
      if (!$this->db->table_exists('tb_cuti_bersama')) {
        return 0;
      }

      $this->db->select('tanggal_mulai, tanggal_selesai');
      $this->db->from('tb_cuti_bersama');
      $this->db->group_start();
      $this->db->where('YEAR(tanggal_mulai)', $tahun);
      $this->db->or_where('YEAR(tanggal_selesai)', $tahun);
      $this->db->group_end();
      $query = $this->db->get();
      $cuti_bersama_list = $query->result_array();

      $total_days = 0;
      foreach ($cuti_bersama_list as $cuti) {
        $start = new DateTime($cuti['tanggal_mulai']);
        $end = new DateTime($cuti['tanggal_selesai']);
        $interval = $start->diff($end);
        $total_days += ($interval->days + 1);
      }

      return $total_days;
    } catch (Exception $e) {
      return 0;
    }
  }

  /**
   * Check if employee has enough leave days
   * 
   * @param int $karyawan_id
   * @param int $jumlah_hari_diminta
   * @param int $tahun (optional)
   * @return array
   */
  public function check_leave_availability($karyawan_id, $jumlah_hari_diminta, $tahun = null, $jenis = 'tahunan')
  {
    $sisa_result = $this->get_sisa_hak_cuti($karyawan_id, $tahun);

    if ($sisa_result['status'] !== 'success') {
      return $sisa_result;
    }
    // Choose sisa based on jenis (tahunan or sakit)
    if ($jenis === 'sakit') {
      $sisa_cuti = isset($sisa_result['data']['sisa_cuti_sakit']) ? (int)$sisa_result['data']['sisa_cuti_sakit'] : 0;
      $sisa_after_pending = isset($sisa_result['data']['sisa_cuti_sakit_setelah_pending']) ? (int)$sisa_result['data']['sisa_cuti_sakit_setelah_pending'] : $sisa_cuti;
    } else {
      $sisa_cuti = isset($sisa_result['data']['sisa_cuti']) ? (int)$sisa_result['data']['sisa_cuti'] : 0;
      $sisa_after_pending = isset($sisa_result['data']['sisa_setelah_pending']) ? (int)$sisa_result['data']['sisa_setelah_pending'] : $sisa_cuti;
    }

    $is_available = $sisa_after_pending >= $jumlah_hari_diminta;

    return [
      'status' => 'success',
      'is_available' => $is_available,
      'sisa_cuti' => $sisa_cuti,
      'sisa_after_pending' => $sisa_after_pending,
      'diminta' => $jumlah_hari_diminta,
      'message' => $is_available
        ? "Cuti tersedia. Sisa: {$sisa_after_pending} hari"
        : "Cuti tidak mencukupi. Sisa: {$sisa_after_pending} hari, Diminta: {$jumlah_hari_diminta} hari"
    ];
  }

  /**
   * Check if date range overlaps with existing approved/pending cuti
   * 
   * @param int $karyawan_id
   * @param string $tanggal_mulai
   * @param string $tanggal_selesai
   * @param int $exclude_cuti_id (optional, for update)
   * @return bool
   */
  public function check_date_overlap($karyawan_id, $tanggal_mulai, $tanggal_selesai, $exclude_cuti_id = null)
  {
    $this->db->from('tb_cuti_karyawan');
    $this->db->where('karyawan_id', $karyawan_id);
    $this->db->where('status_approval !=', 'rejected');

    // Check overlap: (start1 <= end2) AND (end1 >= start2)
    $this->db->group_start();
    $this->db->where("tanggal_mulai <= '$tanggal_selesai'");
    $this->db->where("tanggal_selesai >= '$tanggal_mulai'");
    $this->db->group_end();

    if ($exclude_cuti_id) {
      $this->db->where('cuti_id !=', $exclude_cuti_id);
    }

    $count = $this->db->count_all_results();
    return $count > 0;
  }

  /**
   * Approve cuti
   */
  public function approve_cuti($cuti_id, $approved_by, $notes = null)
  {
    try {
      $data = [
        'status_approval' => 'approved',
        'approved_by' => $approved_by,
        'approved_at' => date('Y-m-d H:i:s')
      ];

      if ($notes) {
        $data['approval_notes'] = $notes;
      }

      $this->db->where('cuti_id', $cuti_id);
      $result = $this->db->update('tb_cuti_karyawan', $data);

      if ($result) {
        return [
          'status' => 'success',
          'message' => 'Cuti berhasil disetujui'
        ];
      } else {
        return [
          'status' => 'error',
          'message' => 'Gagal menyetujui cuti'
        ];
      }
    } catch (Exception $e) {
      return [
        'status' => 'error',
        'message' => 'Error: ' . $e->getMessage()
      ];
    }
  }

  /**
   * Reject cuti
   */
  public function reject_cuti($cuti_id, $approved_by, $reason = null)
  {
    try {
      if (!$reason) {
        return [
          'status' => 'error',
          'message' => 'Alasan penolakan harus diisi'
        ];
      }

      $data = [
        'status_approval' => 'rejected',
        'approved_by' => $approved_by,
        'approved_at' => date('Y-m-d H:i:s'),
        'rejection_reason' => $reason
      ];

      $this->db->where('cuti_id', $cuti_id);
      $result = $this->db->update('tb_cuti_karyawan', $data);

      if ($result) {
        return [
          'status' => 'success',
          'message' => 'Cuti berhasil ditolak'
        ];
      } else {
        return [
          'status' => 'error',
          'message' => 'Gagal menolak cuti'
        ];
      }
    } catch (Exception $e) {
      return [
        'status' => 'error',
        'message' => 'Error: ' . $e->getMessage()
      ];
    }
  }

  /**
   * Get approved cuti for date range (untuk integrasi dengan laporan absensi)
   * Menghasilkan array cuti yang sudah disetujui dalam format yang kompatibel dengan absensi
   * 
   * @param array $filters - ['tanggal_mulai', 'tanggal_selesai', 'karyawan_id' (optional)]
   * @return array - Array of cuti records untuk setiap hari
   */
  public function get_approved_cuti_for_attendance($filters = [])
  {
    try {
      // Get approved cuti dalam date range
      $this->db->select('
        ck.*,
        k.id as karyawan_id,
        k.nip as nik,
        k.nama as nama_karyawan,
        k.jabatan as nama_jabatan,
        k.tipe_gaji,
        k.gaji_pokok,
        k.active as status_karyawan
      ');
      $this->db->from('tb_cuti_karyawan ck');
      $this->db->join('tb_karyawan k', 'ck.karyawan_id = k.id', 'left');
      $this->db->where('ck.status_approval', 'approved');

      // Filter by karyawan if specified
      if (!empty($filters['karyawan_id'])) {
        $this->db->where('ck.karyawan_id', $filters['karyawan_id']);
      }

      // Filter by jabatan if specified
      if (!empty($filters['jabatan_nama'])) {
        $this->db->where('k.jabatan', $filters['jabatan_nama']);
      }

      if (!empty($filters['jabatan_nama_list']) && is_array($filters['jabatan_nama_list'])) {
        $this->db->where_in('k.jabatan', $filters['jabatan_nama_list']);
      }

      // Filter by date range
      if (!empty($filters['tanggal_mulai']) && !empty($filters['tanggal_selesai'])) {
        // Cuti overlaps with the date range if:
        // (cuti_start <= range_end) AND (cuti_end >= range_start)
        $this->db->where("ck.tanggal_mulai <= '" . $filters['tanggal_selesai'] . "'");
        $this->db->where("ck.tanggal_selesai >= '" . $filters['tanggal_mulai'] . "'");
      }

      $cuti_records = $this->db->get()->result_array();

      // Expand cuti records into individual days
      $expanded_records = [];

      foreach ($cuti_records as $cuti) {
        $start_date = new DateTime($cuti['tanggal_mulai']);
        $end_date = new DateTime($cuti['tanggal_selesai']);
        $interval = new DateInterval('P1D');
        $date_range = new DatePeriod($start_date, $interval, $end_date->modify('+1 day'));

        foreach ($date_range as $date) {
          $tanggal = $date->format('Y-m-d');

          // Skip if date is outside the requested filter range
          if (!empty($filters['tanggal_mulai']) && $tanggal < $filters['tanggal_mulai']) {
            continue;
          }
          if (!empty($filters['tanggal_selesai']) && $tanggal > $filters['tanggal_selesai']) {
            continue;
          }

          // Create attendance-like record for each day of leave
          $expanded_records[] = [
            'absensi_id' => null, // No actual absensi record
            'karyawan_id' => $cuti['karyawan_id'],
            'nik' => $cuti['nik'],
            'nama_karyawan' => $cuti['nama_karyawan'],
            'nama_jabatan' => $cuti['nama_jabatan'],
            'tipe_gaji' => $cuti['tipe_gaji'],
            'gaji_pokok' => $cuti['gaji_pokok'],
            'status_karyawan' => $cuti['status_karyawan'],
            'tanggal' => $tanggal,
            'jam_scan_masuk' => null,
            'jam_scan_pulang' => null,
            'durasi_kerja' => 0,
            'durasi_keterlambatan' => 0,
            'status_kehadiran' => 'cuti', // Mark as cuti
            'kategori_absen' => 'cuti',
            'keterangan' => $this->get_cuti_label($cuti['jenis_cuti']) . ($cuti['keterangan'] ? ': ' . $cuti['keterangan'] : ''),
            'keterangan_lengkap' => $this->get_cuti_label($cuti['jenis_cuti']) . ($cuti['keterangan'] ? ': ' . $cuti['keterangan'] : ''),
            'shift' => null,
            'jam_masuk' => null,
            'jam_pulang' => null,
            'jadwal_id' => null,
            'karyawan_backup_untuk' => null,
            // Original cuti info
            'cuti_id' => $cuti['cuti_id'],
            'jenis_cuti' => $cuti['jenis_cuti'],
            'cuti_tanggal_mulai' => $cuti['tanggal_mulai'],
            'cuti_tanggal_selesai' => $cuti['tanggal_selesai']
          ];
        }
      }

      return $expanded_records;
    } catch (Exception $e) {
      log_message('error', 'Error in get_approved_cuti_for_attendance: ' . $e->getMessage());
      return [];
    }
  }

  /**
   * Get label for jenis cuti
   */
  private function get_cuti_label($jenis_cuti)
  {
    $labels = [
      'tahunan' => 'Cuti Tahunan',
      'sakit' => 'Sakit',
      'izin' => 'Izin',
      'lainnya' => 'Cuti Lainnya'
    ];

    return isset($labels[$jenis_cuti]) ? $labels[$jenis_cuti] : ucfirst($jenis_cuti);
  }

  /**
   * Get sisa cuti (simple wrapper for get_sisa_hak_cuti)
   * Returns only the numeric value
   */
  public function get_sisa_cuti($karyawan_id, $tahun = null)
  {
    $result = $this->get_sisa_hak_cuti($karyawan_id, $tahun);

    if ($result['status'] === 'success') {
      return $result['data']['sisa_cuti'];
    }

    return 0;
  }
}
