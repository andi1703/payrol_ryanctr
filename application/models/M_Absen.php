<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Absen extends CI_Model
{
  private $table = 'tb_absensi';
  private $table_jadwal = 'tb_jadwal_karyawan';
  private $table_karyawan = 'tb_karyawan';

  /**
   * Get absensi dengan filter
   */
  public function get_absensi($filters = [])
  {
    $this->db->select('
      a.*,
      k.id as karyawan_id,
      k.nip as nik,
      k.nama as nama_karyawan,
      k.jabatan as nama_jabatan,
      k.tipe_gaji,
      k.gaji_pokok,
      k.active as status_karyawan,
      jk.shift,
      jk.jam_masuk,
      jk.jam_pulang,
      CASE 
        WHEN a.kategori_absen = "backup" THEN CONCAT("Backup untuk ", COALESCE(k2.nama, "-"))
        ELSE a.keterangan
      END as keterangan_lengkap,
      k2.nama as nama_karyawan_diganti
    ');
    $this->db->from($this->table . ' a');
    $this->db->join($this->table_karyawan . ' k', 'k.id = a.karyawan_id', 'left');
    $this->db->join($this->table_jadwal . ' jk', 'jk.jadwal_id = a.jadwal_id', 'left');
    $this->db->join($this->table_karyawan . ' k2', 'k2.id = a.karyawan_backup_untuk', 'left');

    if (!empty($filters['karyawan_id'])) {
      $this->db->where('a.karyawan_id', $filters['karyawan_id']);
    }

    if (!empty($filters['jabatan_nama'])) {
      // Filter berdasarkan nama jabatan — single value
      $this->db->where('k.jabatan', $filters['jabatan_nama']);
    }

    if (!empty($filters['jabatan_nama_list']) && is_array($filters['jabatan_nama_list'])) {
      // Filter berdasarkan nama jabatan — multiple values (multi-select)
      $this->db->where_in('k.jabatan', $filters['jabatan_nama_list']);
    }

    if (!empty($filters['jabatan'])) {
      $this->db->like('k.jabatan', $filters['jabatan']);
    }

    if (!empty($filters['tanggal'])) {
      $this->db->where('a.tanggal', $filters['tanggal']);
    }

    if (!empty($filters['tanggal_mulai'])) {
      $this->db->where('a.tanggal >=', $filters['tanggal_mulai']);
    }

    if (!empty($filters['tanggal_selesai'])) {
      $this->db->where('a.tanggal <=', $filters['tanggal_selesai']);
    }

    if (!empty($filters['kategori_absen'])) {
      $this->db->where('a.kategori_absen', $filters['kategori_absen']);
    }

    if (!empty($filters['status_kehadiran'])) {
      $this->db->where('a.status_kehadiran', $filters['status_kehadiran']);
    }

    $this->db->order_by('a.tanggal', 'DESC');
    $this->db->order_by('a.jam_scan_masuk', 'DESC');

    return $this->db->get()->result_array();
  }

  /**
   * Get absensi by ID
   */
  public function get_by_id($absensi_id)
  {
    $this->db->select('a.*, k.id as karyawan_id, k.nip as nik, k.nama as nama_karyawan');
    $this->db->from($this->table . ' a');
    $this->db->join($this->table_karyawan . ' k', 'k.id = a.karyawan_id', 'left');
    $this->db->where('a.absensi_id', $absensi_id);
    return $this->db->get()->row_array();
  }

  /**
   * Cek apakah karyawan sudah scan masuk hari ini
   * UPDATED: Hanya cek record yang BELUM check-out (masih aktif)
   * Jika record sudah complete (ada jam_scan_pulang), boleh scan masuk lagi untuk shift berikutnya
   */
  public function cek_sudah_scan_masuk($karyawan_id, $tanggal, $kategori_absen = null)
  {
    $this->db->where('karyawan_id', $karyawan_id);
    $this->db->where('tanggal', $tanggal);
    $this->db->where('jam_scan_masuk IS NOT NULL', null, false);
    $this->db->where('jam_scan_pulang IS NULL', null, false); // ADDED: Hanya cek yang belum check-out

    // If kategori specified, check for that specific kategori
    if ($kategori_absen !== null) {
      $this->db->where('kategori_absen', $kategori_absen);
    }

    return $this->db->count_all_results($this->table) > 0;
  }

  /**
   * Get absensi aktif (sudah scan masuk, belum scan pulang)
   */
  /**
   * Get absensi aktif (sudah scan masuk, belum scan pulang)
   * UPDATED: Support night shift - cari dalam 48 jam terakhir (untuk manual check-out)
   * Note: Fungsi ini digunakan untuk manual check-out, jadi menggunakan range lebih lama (48 jam)
   * Berbeda dengan cek_absen_belum_pulang() yang untuk auto-detect (24 jam)
   */
  public function get_absensi_aktif($karyawan_id, $tanggal, $kategori_absen = null)
  {
    // 18 jam: selaras dengan batas yang digunakan di cek_absen_belum_pulang
    // Cukup untuk shift malam terpanjang, tidak menangkap sesi stale dari hari sebelumnya
    $batas_waktu = date('Y-m-d H:i:s', strtotime('-18 hours'));

    $this->db->where('karyawan_id', $karyawan_id);
    $this->db->where('jam_scan_masuk >=', $batas_waktu);
    $this->db->where('jam_scan_masuk IS NOT NULL', null, false);
    $this->db->where('jam_scan_pulang IS NULL', null, false);

    // If kategori specified, get aktif for that specific kategori
    if ($kategori_absen !== null) {
      $this->db->where('kategori_absen', $kategori_absen);
    }

    $this->db->order_by('jam_scan_masuk', 'DESC'); // Order by jam_scan_masuk untuk ambil yang terbaru
    $this->db->limit(1);
    return $this->db->get($this->table)->row_array();
  }

  /**
   * Get all absensi records by karyawan and tanggal
   * Used for checking today's attendance (multiple categories support)
   */
  public function get_absensi_by_karyawan_tanggal($karyawan_id, $tanggal)
  {
    $this->db->where('karyawan_id', $karyawan_id);
    $this->db->where('tanggal', $tanggal);
    $this->db->order_by('jam_scan_masuk', 'ASC');
    return $this->db->get($this->table)->result_array();
  }

  /**
   * Get day break time dari template jam kerja
   * Day break time adalah batas pergantian hari untuk sistem absensi
   * Default: 12:00 siang
   * 
   * NOTE: Temporary disabled - Uncomment setelah run database_alter_night_shift.sql
   */
  public function get_day_break_time($karyawan_id = null, $jadwal_id = null)
  {
    // TEMPORARY FIX: Return default value
    // Field 'day_break_time' belum ada di database
    // Run database_alter_night_shift.sql dulu, kemudian uncomment code dibawah
    return '12:00:00';

    /* UNCOMMENT AFTER MIGRATION:
    
    // Prioritas 1: Dari jadwal spesifik
    if ($jadwal_id) {
      $this->db->select('jkm.day_break_time');
      $this->db->from('tb_jadwal_karyawan jk');
      $this->db->join('tb_jam_kerja_master jkm', 'jkm.jam_kerja_master_id = jk.jam_kerja_master_id');
      $this->db->where('jk.jadwal_id', $jadwal_id);
      $result = $this->db->get()->row_array();
      
      if ($result && isset($result['day_break_time'])) {
        return $result['day_break_time'];
      }
    }
    
    // Prioritas 2: Dari jabatan karyawan
    if ($karyawan_id) {
      $this->db->select('jkm.day_break_time');
      $this->db->from('tb_karyawan k');
      $this->db->join('tb_jabatan_jam_kerja jjk', 'jjk.jabatan = k.jabatan', 'left');
      $this->db->join('tb_jam_kerja_master jkm', 'jkm.jam_kerja_master_id = jjk.jam_kerja_master_id', 'left');
      $this->db->where('k.id', $karyawan_id);
      $this->db->where('jjk.active', 'Y');
      $this->db->limit(1);
      $result = $this->db->get()->row_array();
      
      if ($result && isset($result['day_break_time'])) {
        return $result['day_break_time'];
      }
    }
    
    // Default: 12:00 siang
    return '12:00:00';
    
    */
  }

  /**
   * Calculate effective date dengan day break time
   * Untuk night shift, tanggal efektif adalah tanggal mulai shift, bukan tanggal scan
   * 
   * @param string $scan_datetime Format: Y-m-d H:i:s
   * @param string $day_break_time Format: H:i:s
   * @return string Effective date (Y-m-d)
   */
  public function calculate_effective_date($scan_datetime, $day_break_time = '12:00:00')
  {
    $scan_date = date('Y-m-d', strtotime($scan_datetime));
    $scan_time = date('H:i:s', strtotime($scan_datetime));

    // Jika scan sebelum day break time, anggap masih hari kemarin
    if (strtotime($scan_time) < strtotime($day_break_time)) {
      return date('Y-m-d', strtotime($scan_date . ' -1 day'));
    }

    return $scan_date;
  }

  /**
   * Validate work duration - cek apakah durasi masuk akal
   * 
   * @param string $jam_masuk Format: Y-m-d H:i:s
   * @param string $jam_pulang Format: Y-m-d H:i:s
   * @param int $max_hours Maximum hours allowed (default: 16)
   * @return array ['valid' => bool, 'duration_hours' => float, 'duration_minutes' => int]
   */
  public function validate_work_duration($jam_masuk, $jam_pulang, $max_hours = 16)
  {
    $masuk_timestamp = strtotime($jam_masuk);
    $pulang_timestamp = strtotime($jam_pulang);

    $duration_seconds = $pulang_timestamp - $masuk_timestamp;
    $duration_hours = $duration_seconds / 3600;
    $duration_minutes = $duration_seconds / 60;

    $valid = ($duration_hours > 0 && $duration_hours <= $max_hours);

    return [
      'valid' => $valid,
      'duration_hours' => round($duration_hours, 2),
      'duration_minutes' => round($duration_minutes, 0),
      'message' => $valid ? 'Valid' : 'Durasi tidak valid (terlalu singkat atau terlalu lama)'
    ];
  }

  /**
   * Cek apakah jadwal/template adalah night shift
   * 
   * @param int $jadwal_id Optional
   * @param string $jam_masuk Optional
   * @param string $jam_pulang Optional
   * @return bool
   * 
   * NOTE: Temporary disabled DB check - Uncomment setelah run database_alter_night_shift.sql
   */
  public function is_night_shift($jadwal_id = null, $jam_masuk = null, $jam_pulang = null)
  {
    /* TEMPORARY DISABLED - UNCOMMENT AFTER MIGRATION:
    
    // Cara 1: Cek dari database flag is_night_shift
    if ($jadwal_id) {
      $this->db->select('is_night_shift');
      $this->db->where('jadwal_id', $jadwal_id);
      $result = $this->db->get('tb_jadwal_karyawan')->row_array();
      
      if ($result && isset($result['is_night_shift'])) {
        return (bool)$result['is_night_shift'];
      }
    }
    
    */

    // Cara 2: Hitung dari jam masuk dan pulang (Always use this for now)
    if ($jam_masuk && $jam_pulang) {
      $masuk_seconds = strtotime('1970-01-01 ' . $jam_masuk);
      $pulang_seconds = strtotime('1970-01-01 ' . $jam_pulang);

      // Jika jam pulang < jam masuk, berarti crossing midnight
      return $pulang_seconds < $masuk_seconds;
    }

    return false;
  }

  /**
   * Enhanced cek_absen_belum_pulang dengan day break time logic
   * Untuk mengatasi kasus shift malam yang scan pulangnya di tanggal berikutnya
   * 
   * UPDATED: Batas pencarian diubah ke 24 jam (bukan 48 jam) untuk menghindari konflik
   * dengan shift malam berikutnya
   */
  public function cek_absen_belum_pulang($karyawan_id, $kategori_absen = null)
  {
    // Get day break time untuk karyawan ini
    $day_break_time = $this->get_day_break_time($karyawan_id);

    // Batas 18 jam: cukup untuk shift malam terpanjang + toleransi lembur,
    // tapi cukup pendek agar sesi lupa-pulang dari hari-hari sebelumnya tidak ikut terdeteksi.
    $max_shift_jam = 18;
    $batas_waktu   = date('Y-m-d H:i:s', strtotime("-{$max_shift_jam} hours"));

    // Auto-close sesi yang lebih tua dari batas_waktu (lupa absen pulang hari sebelumnya)
    $this->db->set('jam_scan_pulang',  "DATE_ADD(jam_scan_masuk, INTERVAL 9 HOUR)", false);
    $this->db->set('durasi_kerja', 540);
    $this->db->set('keterangan', "CONCAT(IFNULL(keterangan,''), IF(keterangan IS NULL OR keterangan = '', '', ' | '), '[Auto-closed: lupa absen pulang]')", false);
    $this->db->where('karyawan_id', $karyawan_id);
    $this->db->where('jam_scan_pulang IS NULL', null, false);
    $this->db->where('jam_scan_masuk IS NOT NULL', null, false);
    $this->db->where('jam_scan_masuk <', $batas_waktu);
    if ($kategori_absen !== null) {
      $this->db->where('kategori_absen', $kategori_absen);
    }
    $this->db->update($this->table);

    // Cari sesi yang benar-benar masih aktif (dalam 18 jam terakhir)
    $this->db->where('karyawan_id', $karyawan_id);
    $this->db->where('jam_scan_masuk IS NOT NULL', null, false);
    $this->db->where('jam_scan_pulang IS NULL', null, false);
    $this->db->where('jam_scan_masuk >=', $batas_waktu);

    if ($kategori_absen !== null) {
      $this->db->where('kategori_absen', $kategori_absen);
    }

    $this->db->order_by('jam_scan_masuk', 'DESC');
    $this->db->limit(1);

    $absen = $this->db->get($this->table)->row_array();

    if ($absen) {
      $absen['day_break_time'] = $day_break_time;
      $absen['effective_date'] = $this->calculate_effective_date($absen['jam_scan_masuk'], $day_break_time);
    }

    return $absen;
  }

  /**
   * Proses scan masuk dengan deteksi keterlambatan
   * UPDATED: Support template-based schedule (absen_selfie style)
   */
  public function proses_scan_masuk($data)
  {
    try {
      $karyawan_id = $data['karyawan_id'];
      $tanggal = date('Y-m-d');
      $waktu_scan = date('Y-m-d H:i:s'); // DATETIME lengkap
      $jam_sekarang = date('H:i:s'); // TIME untuk perbandingan

      $kategori_absen = isset($data['kategori_absen']) ? $data['kategori_absen'] : 'normal';

      // VALIDASI BARU: Cek apakah ada absen yang belum pulang
      // Untuk mengatasi kasus shift malam yang scan pulangnya masuk ke tanggal berikutnya
      $absen_belum_pulang = $this->cek_absen_belum_pulang($karyawan_id, $kategori_absen);

      // DEBUG LOG
      log_message('debug', "🔍 Scan Masuk Detection - Karyawan: {$karyawan_id}, Kategori: {$kategori_absen}, Waktu: {$waktu_scan}");
      if ($absen_belum_pulang) {
        log_message('debug', "⚠️ Found uncompleted shift: ID={$absen_belum_pulang['absensi_id']}, Jam Masuk={$absen_belum_pulang['jam_scan_masuk']}, Kategori={$absen_belum_pulang['kategori_absen']}");
      } else {
        log_message('debug', "✅ No uncompleted shift found. Proceeding as new scan masuk.");
      }

      if ($absen_belum_pulang) {
        // BLOKIR absen masuk jika ada absen sebelumnya yang belum pulang
        $tgl_masuk_lama = date('d/m/Y', strtotime($absen_belum_pulang['jam_scan_masuk']));
        $jam_masuk_lama = date('H:i', strtotime($absen_belum_pulang['jam_scan_masuk']));
        log_message('error', "🚫 Scan masuk diblokir: karyawan {$karyawan_id} belum scan pulang sejak {$absen_belum_pulang['jam_scan_masuk']}");
        return [
          'status'               => 'error',
          'require_checkout'     => true,
          'jam_masuk_lama'       => $absen_belum_pulang['jam_scan_masuk'],
          'kategori_absen_lama'  => $absen_belum_pulang['kategori_absen'],
          'message'              => 'Anda belum absen pulang (masuk: ' . $tgl_masuk_lama . ' ' . $jam_masuk_lama . '). Lakukan absen pulang terlebih dahulu!'
        ];
      }

      // Cek sudah scan masuk hari ini untuk kategori ini (yang belum check-out)
      if ($this->cek_sudah_scan_masuk($karyawan_id, $tanggal, $kategori_absen)) {
        return ['status' => 'error', 'message' => 'Karyawan sudah scan masuk untuk kategori ' . strtoupper($kategori_absen) . ' hari ini dan belum check-out. Silakan check-out terlebih dahulu.'];
      }

      // VALIDASI KHUSUS UNTUK ABSEN BACKUP
      if ($kategori_absen == 'backup') {
        $karyawan_yang_diganti = isset($data['karyawan_backup_untuk']) ? $data['karyawan_backup_untuk'] : null;

        // Cek apakah karyawan yang akan digantikan sudah scan masuk untuk kategori apapun hari ini
        // (karena jika dia sudah masuk, tidak perlu backup)
        if ($karyawan_yang_diganti) {
          if ($this->cek_sudah_scan_masuk($karyawan_yang_diganti, $tanggal)) {
            // Ambil nama karyawan yang diganti untuk pesan error
            $this->db->select('nama');
            $this->db->where('id', $karyawan_yang_diganti);
            $karyawan_diganti_data = $this->db->get('tb_karyawan')->row_array();
            $nama_diganti = !empty($karyawan_diganti_data['nama']) ? $karyawan_diganti_data['nama'] : 'Karyawan';

            return [
              'status' => 'error',
              'message' => 'Tidak dapat melakukan absen backup! ' . $nama_diganti . ' sudah scan masuk hari ini. Absen backup hanya untuk karyawan yang tidak masuk.'
            ];
          }
        }
      }

      // Prioritas 1: Get jadwal spesifik tanggal ini dari tb_jadwal_karyawan
      $this->db->where('karyawan_id', $karyawan_id);
      $this->db->where('tanggal', $tanggal);
      $this->db->where('status', 'aktif');
      $jadwal = $this->db->get($this->table_jadwal)->row_array();

      $status_kehadiran = 'hadir';
      $jadwal_id = null;
      $durasi_keterlambatan = 0;
      $jam_masuk_seharusnya = null;
      $jam_telat_batas = null;
      $jam_pulang_seharusnya = null;
      $shift_info = null;

      // Jika ada jadwal spesifik tanggal
      if ($jadwal) {
        $jadwal_id = $jadwal['jadwal_id'];
        $jam_masuk_seharusnya = $jadwal['jam_masuk'];
        $jam_telat_batas = $jadwal['jam_telat'];
        $jam_pulang_seharusnya = $jadwal['jam_pulang'];
        $shift_info = $jadwal['shift'];
      } else {
        // Prioritas 2: Jam kerja berdasarkan jabatan (lebih efisien)
        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $hari_ini = $hari[date('w', strtotime($tanggal))];

        // Get jabatan karyawan
        $this->db->select('jabatan');
        $this->db->where('id', $karyawan_id);
        $karyawan_detail = $this->db->get('tb_karyawan')->row_array();

        $jabatan_jam_kerja = null;

        if ($karyawan_detail && !empty($karyawan_detail['jabatan'])) {
          // Load model M_JabatanJamKerja
          $this->load->model('M_JabatanJamKerja');

          // Cek jam kerja berdasarkan jabatan untuk hari ini
          // Teruskan jam scan agar deteksi multi-shift bisa memilih shift yang tepat
          $jabatan_jam_kerja = $this->M_JabatanJamKerja->get_jam_kerja_by_jabatan_hari(
            $karyawan_detail['jabatan'],
            $hari_ini,
            $jam_sekarang
          );
        }

        if ($jabatan_jam_kerja) {
          // Gunakan jam kerja dari jabatan
          $jam_masuk_seharusnya = $jabatan_jam_kerja['jam_masuk'];
          $jam_telat_batas = $jabatan_jam_kerja['jam_telat'];
          $jam_pulang_seharusnya = $jabatan_jam_kerja['jam_pulang'];
          $template_terpilih = isset($jabatan_jam_kerja['template_nama']) ? ' [' . $jabatan_jam_kerja['template_nama'] . ']' : '';
          $shift_info = 'Jabatan: ' . $karyawan_detail['jabatan'] . ' - ' . $hari_ini . $template_terpilih;
        } else {
          // Prioritas 3: Fallback ke template jam kerja individual karyawan
          // Load model M_JamKerja
          $this->load->model('M_JamKerja');

          $template_jam_kerja = $this->M_JamKerja->get_jam_kerja_by_karyawan_hari($karyawan_id, $hari_ini);

          if ($template_jam_kerja) {
            $jam_masuk_seharusnya = $template_jam_kerja['jam_masuk'];
            $jam_telat_batas = $template_jam_kerja['jam_telat'];
            $jam_pulang_seharusnya = $template_jam_kerja['jam_pulang'];
            $shift_info = 'Template Individual - ' . $hari_ini;
          }
        }
      }

      // Hitung status kehadiran jika ada jam kerja (dari jadwal atau template)
      if ($jam_telat_batas && $jam_masuk_seharusnya) {
        // Tentukan status kehadiran (telat atau hadir)
        // Bandingkan jam scan dengan jam_telat_batas dari jadwal
        // Jika scan masuk SETELAH batas telat → TELAT
        // Jika scan masuk SEBELUM atau SAMA DENGAN batas telat → HADIR
        if ($jam_sekarang > $jam_telat_batas) {
          $status_kehadiran = 'telat';

          // Hitung durasi keterlambatan dalam menit
          // Dihitung dari BATAS TELAT (bukan jam masuk seharusnya)
          // Contoh: Batas telat 07:45, scan 08:30 → keterlambatan = 45 menit
          $waktu_batas_telat = new DateTime($tanggal . ' ' . $jam_telat_batas);
          $waktu_scan_actual = new DateTime($waktu_scan);
          $durasi_keterlambatan = round(($waktu_scan_actual->getTimestamp() - $waktu_batas_telat->getTimestamp()) / 60);

          // Pastikan tidak negatif
          if ($durasi_keterlambatan < 0) {
            $durasi_keterlambatan = 0;
          }

          // Jika durasi keterlambatan = 0 menit (terlambat < 30 detik setelah pembulatan),
          // kembalikan ke 'hadir' agar konsisten dengan tampilan dashboard
          if ($durasi_keterlambatan == 0) {
            $status_kehadiran = 'hadir';
          }
        } else {
          // Scan masuk sebelum atau tepat pada batas telat → HADIR (tidak telat)
          $status_kehadiran = 'hadir';
          $durasi_keterlambatan = 0;
        }
      }

      // Prepare data absensi
      $absensi_data = [
        'karyawan_id' => $karyawan_id,
        'jadwal_id' => $jadwal_id,
        'tanggal' => $tanggal,
        'kategori_absen' => $kategori_absen,
        'jam_scan_masuk' => $waktu_scan,
        'foto_masuk' => isset($data['foto_masuk']) ? $data['foto_masuk'] : null,
        'lokasi_masuk' => isset($data['lokasi_masuk']) ? $data['lokasi_masuk'] : null,
        'device_masuk' => isset($data['device_masuk']) ? $data['device_masuk'] : null,
        'status_kehadiran' => $status_kehadiran,
        'durasi_keterlambatan' => $durasi_keterlambatan,
        'karyawan_backup_untuk' => isset($data['karyawan_backup_untuk']) ? $data['karyawan_backup_untuk'] : null,
        'alasan_backup' => isset($data['alasan_backup']) ? $data['alasan_backup'] : null,
        'keterangan' => isset($data['keterangan']) ? $data['keterangan'] : null
      ];

      $this->db->insert($this->table, $absensi_data);
      $absensi_id = $this->db->insert_id();

      // Prepare response dengan info lengkap
      $message = 'Scan masuk berhasil';
      if ($status_kehadiran == 'telat') {
        $message = 'Scan masuk berhasil - TERLAMBAT (' . $durasi_keterlambatan . ' menit dari batas telat)';
      } else if ($jam_telat_batas && $jam_sekarang <= $jam_telat_batas) {
        $message = 'Scan masuk berhasil - Tepat Waktu (sebelum batas telat)';
      } else {
        $message = 'Scan masuk berhasil';
      }

      $response = [
        'status' => 'success',
        'message' => $message,
        'absensi_id' => $absensi_id,
        'status_kehadiran' => $status_kehadiran,
        'jam_scan' => date('H:i:s', strtotime($waktu_scan))
      ];

      // Tambah info jadwal/template jika ada
      if ($jam_masuk_seharusnya && $jam_telat_batas) {
        $response['jadwal_info'] = [
          'jam_masuk_seharusnya' => $jam_masuk_seharusnya,
          'jam_telat_batas' => $jam_telat_batas,
          'jam_pulang_seharusnya' => $jam_pulang_seharusnya,
          'shift' => $shift_info,
          'sumber' => $jadwal ? 'Jadwal Spesifik' : 'Template Mingguan'
        ];
      }

      // Tambah info keterlambatan jika telat
      if ($status_kehadiran == 'telat') {
        $response['keterlambatan'] = [
          'durasi_menit' => $durasi_keterlambatan,
          'durasi_formatted' => $this->format_durasi($durasi_keterlambatan)
        ];
      }

      return $response;
    } catch (Exception $e) {
      log_message('error', 'Error proses_scan_masuk: ' . $e->getMessage());
      return [
        'status' => 'error',
        'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
      ];
    }
  }

  /**
   * Format durasi menit ke format jam:menit
   */
  private function format_durasi($menit)
  {
    $jam = floor($menit / 60);
    $sisa_menit = $menit % 60;

    if ($jam > 0) {
      return sprintf('%d jam %d menit', $jam, $sisa_menit);
    } else {
      return sprintf('%d menit', $sisa_menit);
    }
  }

  /**
   * Proses scan pulang
   */
  public function proses_scan_pulang($data)
  {
    $karyawan_id = $data['karyawan_id'];
    $kategori_absen = isset($data['kategori_absen']) ? $data['kategori_absen'] : null;
    $tanggal = date('Y-m-d');

    // Jika ada absensi_id_target (dari redirect otomatis), gunakan itu
    if (isset($data['absensi_id_target'])) {
      $this->db->where('absensi_id', $data['absensi_id_target']);
      $absensi = $this->db->get($this->table)->row_array();

      if (!$absensi) {
        return [
          'status' => 'error',
          'message' => 'Data absensi target tidak ditemukan'
        ];
      }

      // Validasi bahwa absensi ini milik karyawan yang benar dan belum pulang
      if ($absensi['karyawan_id'] != $karyawan_id) {
        return [
          'status' => 'error',
          'message' => 'Data absensi tidak sesuai dengan karyawan'
        ];
      }

      if ($absensi['jam_scan_pulang'] !== null) {
        return [
          'status' => 'error',
          'message' => 'Absensi ini sudah memiliki scan pulang'
        ];
      }
    } else {
      // Cari absensi aktif (sudah masuk, belum pulang) for specific kategori
      // This allows multiple check-ins per day with different categories
      $absensi = $this->get_absensi_aktif($karyawan_id, $tanggal, $kategori_absen);
    }

    if (!$absensi) {
      return [
        'status' => 'error',
        'message' => 'Belum ada scan masuk yang aktif, atau semua sudah check-out'
      ];
    }

    // Hitung durasi kerja
    $jam_scan_masuk = new DateTime($absensi['jam_scan_masuk']);
    $jam_scan_pulang = new DateTime();
    $durasi_kerja = round(($jam_scan_pulang->getTimestamp() - $jam_scan_masuk->getTimestamp()) / 60); // dalam menit

    // Hitung lembur jika ada jadwal
    $durasi_lembur = 0;
    if ($absensi['jadwal_id']) {
      $jadwal = $this->db->get_where($this->table_jadwal, ['jadwal_id' => $absensi['jadwal_id']])->row_array();

      if ($jadwal) {
        $jam_pulang_normal = new DateTime($tanggal . ' ' . $jadwal['jam_pulang']);

        if ($jam_scan_pulang > $jam_pulang_normal) {
          $durasi_lembur = round(($jam_scan_pulang->getTimestamp() - $jam_pulang_normal->getTimestamp()) / 60);
        }
      }
    }

    // Update absensi
    $update_data = [
      'jam_scan_pulang' => $jam_scan_pulang->format('Y-m-d H:i:s'),
      'foto_pulang' => isset($data['foto_pulang']) ? $data['foto_pulang'] : null,
      'lokasi_pulang' => isset($data['lokasi_pulang']) ? $data['lokasi_pulang'] : null,
      'device_pulang' => isset($data['device_pulang']) ? $data['device_pulang'] : null,
      'durasi_kerja' => $durasi_kerja,
      'durasi_lembur' => $durasi_lembur
    ];

    $this->db->where('absensi_id', $absensi['absensi_id']);
    $this->db->update($this->table, $update_data);

    return [
      'status' => 'success',
      'message' => 'Scan pulang berhasil',
      'absensi_id' => $absensi['absensi_id'],
      'jam_scan' => $jam_scan_pulang->format('H:i:s'),
      'durasi_kerja' => $durasi_kerja,
      'durasi_lembur' => $durasi_lembur
    ];
  }

  /**
   * Get laporan absensi harian
   */
  public function laporan_harian($tanggal)
  {
    $sql = "
      SELECT 
        a.*,
        k.nama AS nama_karyawan,
        k.nip AS nik,
        COALESCE(k.jabatan, '-') as nama_jabatan,
        jk.shift,
        jk.jam_masuk,
        jk.jam_pulang,
        CASE 
          WHEN a.kategori_absen = 'backup' THEN CONCAT('Backup untuk ', COALESCE(k2.nama, '-'))
          ELSE a.keterangan
        END as keterangan_lengkap
      FROM {$this->table} a
      JOIN {$this->table_karyawan} k ON a.karyawan_id = k.id
      -- tb_karyawan stores jabatan name in `jabatan` column, no jabatan_id
      LEFT JOIN {$this->table_jadwal} jk ON a.jadwal_id = jk.jadwal_id
      LEFT JOIN {$this->table_karyawan} k2 ON a.karyawan_backup_untuk = k2.id
      WHERE a.tanggal = ?
      ORDER BY a.jam_scan_masuk ASC
    ";

    return $this->db->query($sql, [$tanggal])->result_array();
  }

  /**
   * Get laporan keterlambatan
   */
  public function laporan_keterlambatan($bulan = null, $tahun = null)
  {
    $bulan = $bulan ?: date('m');
    $tahun = $tahun ?: date('Y');

    $sql = "
      SELECT 
        k.karyawan_id,
        k.nama_karyawan,
        k.nik,
        j.nama as nama_jabatan,
        COUNT(*) as total_telat,
        SUM(TIMESTAMPDIFF(MINUTE, 
          CONCAT(a.tanggal, ' ', jk.jam_telat), 
          a.jam_scan_masuk
        )) as total_menit_telat
      FROM {$this->table} a
      JOIN {$this->table_karyawan} k ON a.karyawan_id = k.karyawan_id
      LEFT JOIN tb_jabatan j ON k.jabatan_id = j.jabatan_id
      JOIN {$this->table_jadwal} jk ON a.jadwal_id = jk.jadwal_id
      WHERE a.status_kehadiran = 'telat'
        AND MONTH(a.tanggal) = ?
        AND YEAR(a.tanggal) = ?
      GROUP BY a.karyawan_id
      ORDER BY total_telat DESC
    ";

    return $this->db->query($sql, [$bulan, $tahun])->result_array();
  }

  /**
   * Get laporan lembur
   */
  public function laporan_lembur($bulan = null, $tahun = null)
  {
    $bulan = $bulan ?: date('m');
    $tahun = $tahun ?: date('Y');

    $sql = "
      SELECT 
        k.karyawan_id,
        k.nama_karyawan,
        k.nik,
        j.nama as nama_jabatan,
        SUM(a.durasi_lembur) as total_menit_lembur,
        ROUND(SUM(a.durasi_lembur) / 60, 2) as total_jam_lembur,
        COUNT(DISTINCT a.tanggal) as jumlah_hari_lembur,
        COUNT(CASE WHEN a.kategori_absen = 'lembur' THEN 1 END) as jumlah_lembur_khusus
      FROM {$this->table} a
      JOIN {$this->table_karyawan} k ON a.karyawan_id = k.karyawan_id
      LEFT JOIN tb_jabatan j ON k.jabatan_id = j.jabatan_id
      WHERE (a.durasi_lembur > 0 OR a.kategori_absen = 'lembur')
        AND MONTH(a.tanggal) = ?
        AND YEAR(a.tanggal) = ?
      GROUP BY a.karyawan_id
      ORDER BY total_jam_lembur DESC
    ";

    return $this->db->query($sql, [$bulan, $tahun])->result_array();
  }

  /**
   * Get ringkasan kehadiran karyawan
   */
  public function ringkasan_kehadiran($karyawan_id, $bulan = null, $tahun = null)
  {
    $bulan = $bulan ?: date('m');
    $tahun = $tahun ?: date('Y');

    $sql = "
      SELECT 
        COUNT(*) as total_hari,
        SUM(CASE WHEN status_kehadiran = 'hadir' THEN 1 ELSE 0 END) as total_hadir,
        SUM(CASE WHEN status_kehadiran = 'telat' THEN 1 ELSE 0 END) as total_telat,
        SUM(CASE WHEN status_kehadiran = 'izin' THEN 1 ELSE 0 END) as total_izin,
        SUM(CASE WHEN status_kehadiran = 'sakit' THEN 1 ELSE 0 END) as total_sakit,
        SUM(CASE WHEN status_kehadiran = 'alpha' THEN 1 ELSE 0 END) as total_alpha,
        SUM(CASE WHEN kategori_absen = 'backup' THEN 1 ELSE 0 END) as total_backup,
        SUM(CASE WHEN kategori_absen = 'lembur' THEN 1 ELSE 0 END) as total_lembur,
        SUM(durasi_kerja) as total_menit_kerja,
        SUM(durasi_lembur) as total_menit_lembur
      FROM {$this->table}
      WHERE karyawan_id = ?
        AND MONTH(tanggal) = ?
        AND YEAR(tanggal) = ?
    ";

    return $this->db->query($sql, [$karyawan_id, $bulan, $tahun])->row_array();
  }

  /**
   * Get summary data for Absen dashboard
   */
  public function get_summary()
  {
    $today = date('Y-m-d');

    // Total absen hari ini (semua yang scan masuk)
    $this->db->where('tanggal', $today);
    $this->db->where('jam_scan_masuk IS NOT NULL', null, false);
    $total_today = $this->db->count_all_results($this->table);

    // Absen masuk hari ini
    $this->db->where('tanggal', $today);
    $this->db->where('jam_scan_masuk IS NOT NULL', null, false);
    $masuk_count = $this->db->count_all_results($this->table);

    // Absen pulang hari ini
    $this->db->where('tanggal', $today);
    $this->db->where('jam_scan_pulang IS NOT NULL', null, false);
    $pulang_count = $this->db->count_all_results($this->table);

    // Total karyawan aktif (active='Y')
    $this->db->where('active', 'Y');
    $total_karyawan = $this->db->count_all_results('tb_karyawan');

    // Persentase kehadiran hari ini
    $hadir_persen = ($total_karyawan > 0)
      ? round(($masuk_count / $total_karyawan) * 100, 1)
      : 0;

    // Rata-rata kehadiran 7 hari terakhir
    $avg_kehadiran = $this->get_avg_kehadiran(7);

    return [
      'total'          => $total_today,
      'masuk'          => $masuk_count,
      'pulang'         => $pulang_count,
      'total_karyawan' => $total_karyawan,
      'hadir_persen'   => $hadir_persen,
      'avg_kehadiran'  => $avg_kehadiran
    ];
  }

  /**
   * Get rata-rata kehadiran dalam X hari terakhir
   */
  public function get_avg_kehadiran($hari = 7)
  {
    // Get total karyawan aktif (active='Y')
    $this->db->where('active', 'Y');
    $total_karyawan = $this->db->count_all_results('tb_karyawan');

    if ($total_karyawan == 0) return 0;

    // Get total absensi dalam X hari terakhir
    $date_from = date('Y-m-d', strtotime("-$hari days"));
    $date_to = date('Y-m-d');

    $this->db->where('tanggal >=', $date_from);
    $this->db->where('tanggal <=', $date_to);
    $this->db->where('jam_scan_masuk IS NOT NULL', null, false);
    $total_absensi = $this->db->count_all_results($this->table);

    // Expected total = total karyawan * jumlah hari
    $expected_total = $total_karyawan * $hari;

    // Hitung persentase
    $percentage = $expected_total > 0 ? round(($total_absensi / $expected_total) * 100, 1) : 0;

    return $percentage;
  }

  /**
   * Get data grafik kehadiran untuk X hari terakhir
   */
  public function get_chart_data($hari = 7)
  {
    $data    = [];
    $backup  = [];
    $lembur  = [];
    $alfa    = [];
    $labels  = [];

    // Total karyawan aktif (dihitung sekali, berlaku untuk semua hari)
    $this->db->where('active', 1);
    $total_karyawan = $this->db->count_all_results('tb_karyawan');

    // Coba juga dengan 'Y' jika hasilnya 0 (antisipasi tipe data berbeda)
    if ($total_karyawan == 0) {
      $this->db->where('active', 'Y');
      $total_karyawan = $this->db->count_all_results('tb_karyawan');
    }

    for ($i = $hari - 1; $i >= 0; $i--) {
      $tanggal = date('Y-m-d', strtotime("-$i days"));
      $label   = date('D, d M', strtotime("-$i days"));

      // Total hadir hari itu (yang scan masuk)
      $this->db->where('tanggal', $tanggal);
      $this->db->where('jam_scan_masuk IS NOT NULL', null, false);
      $total = $this->db->count_all_results($this->table);

      // Backup
      $this->db->where('tanggal', $tanggal);
      $this->db->where('jam_scan_masuk IS NOT NULL', null, false);
      $this->db->where('kategori_absen', 'backup');
      $cnt_backup = $this->db->count_all_results($this->table);

      // Lembur
      $this->db->where('tanggal', $tanggal);
      $this->db->where('jam_scan_masuk IS NOT NULL', null, false);
      $this->db->where('kategori_absen', 'lembur');
      $cnt_lembur = $this->db->count_all_results($this->table);

      // Alfa = karyawan aktif - yang hadir hari itu (tidak boleh negatif)
      $cnt_alfa = max(0, $total_karyawan - $total);

      $labels[]  = $label;
      $data[]    = $total;
      $backup[]  = $cnt_backup;
      $lembur[]  = $cnt_lembur;
      $alfa[]    = $cnt_alfa;
    }

    return [
      'labels'          => $labels,
      'data'            => $data,
      'backup'          => $backup,
      'lembur'          => $lembur,
      'alfa'            => $alfa,
      'total_karyawan'  => $total_karyawan,
    ];
  }

  /**
   * Approval absensi
   */
  public function approve($absensi_id, $user_id)
  {
    $this->db->where('absensi_id', $absensi_id);
    return $this->db->update($this->table, [
      'approved_by' => $user_id,
      'approved_at' => date('Y-m-d H:i:s')
    ]);
  }

  /**
   * Update status kehadiran manual (untuk koreksi)
   */
  public function update_status_kehadiran($absensi_id, $status, $keterangan = null)
  {
    $data = ['status_kehadiran' => $status];
    if ($keterangan) {
      $data['keterangan'] = $keterangan;
    }

    $this->db->where('absensi_id', $absensi_id);
    return $this->db->update($this->table, $data);
  }

  /**
   * ========================================================================
   * LOGIKA PEMISAHAN JAM KERJA REGULER DAN LEMBUR (AUTO-SHIFT DETECTION)
   * ========================================================================
   * Implementasi:
   * 1. Nearest Schedule - Mencocokkan scan dengan jadwal terdekat
   * 2. Minimum Gap - Jeda waktu antara shift reguler dan lembur
   * 3. Auto-Pairing - Otomatis pasangkan In/Out reguler dan lembur
   * 4. Overtime Detection - Deteksi otomatis lembur setelah jam kerja
   */

  /**
   * Konstanta untuk konfigurasi shift detection
   */
  const MINIMUM_GAP_MINUTES = 10; // Jeda minimum antara scan pulang dan scan masuk berikutnya (menit)
  const OVERTIME_THRESHOLD_MINUTES = 30; // Toleransi untuk menganggap scan sebagai lembur (menit setelah jam pulang)
  const MAX_WORK_HOURS = 10; // Maksimal jam kerja reguler sebelum dianggap sesi baru

  /**
   * Cek apakah scan ini kemungkinan adalah lembur berdasarkan waktu
   * 
   * @param int $karyawan_id ID Karyawan
   * @param string $tanggal Tanggal scan (Y-m-d)
   * @param string $waktu_scan Waktu scan (H:i:s)
   * @return array ['is_overtime' => bool, 'reason' => string, 'regular_shift' => array]
   */
  public function detect_overtime_scan($karyawan_id, $tanggal, $waktu_scan)
  {
    // Cari absensi reguler (kategori normal) yang sudah ada hari ini
    $this->db->where('karyawan_id', $karyawan_id);
    $this->db->where('tanggal', $tanggal);
    $this->db->where('kategori_absen', 'normal');
    $this->db->where('jam_scan_masuk IS NOT NULL', null, false);
    $this->db->order_by('jam_scan_masuk', 'DESC');
    $this->db->limit(1);
    $regular_shift = $this->db->get($this->table)->row_array();

    if (!$regular_shift) {
      return [
        'is_overtime' => false,
        'reason' => 'Belum ada absensi reguler hari ini',
        'regular_shift' => null
      ];
    }

    // Jika sudah ada scan masuk reguler tapi belum scan pulang
    if (!$regular_shift['jam_scan_pulang']) {
      return [
        'is_overtime' => false,
        'reason' => 'Shift reguler masih aktif (belum scan pulang)',
        'regular_shift' => $regular_shift
      ];
    }

    // Hitung jeda waktu antara scan pulang reguler dan scan masuk ini
    $jam_pulang_reguler = new DateTime($regular_shift['jam_scan_pulang']);
    $jam_scan_sekarang = new DateTime($tanggal . ' ' . $waktu_scan);
    $gap_minutes = round(($jam_scan_sekarang->getTimestamp() - $jam_pulang_reguler->getTimestamp()) / 60);

    // Cek apakah ada jadwal atau jam kerja untuk hari ini
    $jam_pulang_seharusnya = $this->get_jam_pulang_seharusnya($karyawan_id, $tanggal);

    if ($jam_pulang_seharusnya) {
      $jam_pulang_normal = new DateTime($tanggal . ' ' . $jam_pulang_seharusnya);
      $minutes_after_schedule = round(($jam_scan_sekarang->getTimestamp() - $jam_pulang_normal->getTimestamp()) / 60);

      // Jika scan masuk dilakukan setelah jam pulang normal + threshold
      if ($minutes_after_schedule >= self::OVERTIME_THRESHOLD_MINUTES) {
        return [
          'is_overtime' => true,
          'reason' => 'Scan dilakukan ' . $minutes_after_schedule . ' menit setelah jam pulang normal (' . $jam_pulang_seharusnya . ')',
          'regular_shift' => $regular_shift,
          'gap_minutes' => $gap_minutes,
          'jam_pulang_seharusnya' => $jam_pulang_seharusnya
        ];
      }
    }

    // Jika jeda waktu cukup (minimum gap terpenuhi)
    if ($gap_minutes >= self::MINIMUM_GAP_MINUTES) {
      return [
        'is_overtime' => true,
        'reason' => 'Jeda ' . $gap_minutes . ' menit dari scan pulang reguler (minimum: ' . self::MINIMUM_GAP_MINUTES . ' menit)',
        'regular_shift' => $regular_shift,
        'gap_minutes' => $gap_minutes
      ];
    }

    // Tidak memenuhi kriteria lembur
    return [
      'is_overtime' => false,
      'reason' => 'Jeda waktu terlalu singkat (' . $gap_minutes . ' menit), kemungkinan scan ganda',
      'regular_shift' => $regular_shift,
      'gap_minutes' => $gap_minutes
    ];
  }

  /**
   * Get jam pulang seharusnya untuk karyawan pada tanggal tertentu
   * 
   * @param int $karyawan_id
   * @param string $tanggal
   * @return string|null Jam pulang (H:i:s) atau null jika tidak ada jadwal
   */
  private function get_jam_pulang_seharusnya($karyawan_id, $tanggal)
  {
    // Prioritas 1: Jadwal spesifik
    $this->db->select('jam_pulang');
    $this->db->where('karyawan_id', $karyawan_id);
    $this->db->where('tanggal', $tanggal);
    $this->db->where('status', 'aktif');
    $jadwal = $this->db->get($this->table_jadwal)->row_array();

    if ($jadwal && $jadwal['jam_pulang']) {
      return $jadwal['jam_pulang'];
    }

    // Prioritas 2: Jam kerja berdasarkan jabatan
    $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $hari_ini = $hari[date('w', strtotime($tanggal))];

    $this->db->select('jabatan');
    $this->db->where('id', $karyawan_id);
    $karyawan_detail = $this->db->get('tb_karyawan')->row_array();

    if ($karyawan_detail && !empty($karyawan_detail['jabatan'])) {
      $this->load->model('M_JabatanJamKerja');
      $jabatan_jam_kerja = $this->M_JabatanJamKerja->get_jam_kerja_by_jabatan_hari(
        $karyawan_detail['jabatan'],
        $hari_ini
      );

      if ($jabatan_jam_kerja && isset($jabatan_jam_kerja['jam_pulang'])) {
        return $jabatan_jam_kerja['jam_pulang'];
      }
    }

    // Prioritas 3: Template jam kerja individual
    $this->load->model('M_JamKerja');
    $template_jam_kerja = $this->M_JamKerja->get_jam_kerja_by_karyawan_hari($karyawan_id, $hari_ini);

    if ($template_jam_kerja && isset($template_jam_kerja['jam_pulang'])) {
      return $template_jam_kerja['jam_pulang'];
    }

    return null;
  }

  /**
   * Auto-detect kategori absen berdasarkan waktu scan
   * Sistem akan otomatis menentukan apakah scan ini reguler atau lembur
   * 
   * @param int $karyawan_id
   * @param string $tanggal
   * @param string $waktu_scan
   * @return string 'normal' atau 'lembur'
   */
  public function auto_detect_kategori_absen($karyawan_id, $tanggal, $waktu_scan)
  {
    $overtime_detection = $this->detect_overtime_scan($karyawan_id, $tanggal, $waktu_scan);

    if ($overtime_detection['is_overtime']) {
      return 'lembur';
    }

    return 'normal';
  }

  /**
   * Enhanced proses_scan_masuk dengan auto-detection
   * Wrapper untuk proses_scan_masuk yang otomatis mendeteksi overtime
   * 
   * @param array $data Data scan masuk
   * @param bool $auto_detect Aktifkan auto-detection (default: true)
   * @return array Response
   */
  public function proses_scan_masuk_auto($data, $auto_detect = true)
  {
    $karyawan_id = $data['karyawan_id'];
    $tanggal = date('Y-m-d');
    $waktu_scan = date('H:i:s');
    $waktu_scan_lengkap = date('Y-m-d H:i:s');

    // VALIDASI BARU: Cek apakah ada absen yang belum pulang
    // Untuk mengatasi kasus shift malam yang scan pulangnya masuk ke tanggal berikutnya
    $kategori_untuk_cek = isset($data['kategori_absen']) && $data['kategori_absen'] !== 'auto' ? $data['kategori_absen'] : null;
    $absen_belum_pulang = $this->cek_absen_belum_pulang($karyawan_id, $kategori_untuk_cek);

    if ($absen_belum_pulang) {
      // BLOKIR absen masuk jika ada absen sebelumnya yang belum pulang
      $tgl_masuk_lama = date('d/m/Y', strtotime($absen_belum_pulang['jam_scan_masuk']));
      $jam_masuk_lama = date('H:i', strtotime($absen_belum_pulang['jam_scan_masuk']));
      log_message('error', "🚫 Scan masuk diblokir (auto): karyawan {$karyawan_id} belum scan pulang sejak {$absen_belum_pulang['jam_scan_masuk']}");
      return [
        'status'               => 'error',
        'require_checkout'     => true,
        'jam_masuk_lama'       => $absen_belum_pulang['jam_scan_masuk'],
        'kategori_absen_lama'  => $absen_belum_pulang['kategori_absen'],
        'message'              => 'Anda belum absen pulang (masuk: ' . $tgl_masuk_lama . ' ' . $jam_masuk_lama . '). Lakukan absen pulang terlebih dahulu!'
      ];
    }

    // Auto-detect kategori jika belum ditentukan atau auto_detect aktif
    if ($auto_detect && (!isset($data['kategori_absen']) || $data['kategori_absen'] === 'auto')) {
      $detected_kategori = $this->auto_detect_kategori_absen($karyawan_id, $tanggal, $waktu_scan);

      // Log detection untuk debugging
      log_message('info', "Auto-detect kategori untuk karyawan {$karyawan_id}: {$detected_kategori}");

      $data['kategori_absen'] = $detected_kategori;

      // Jika terdeteksi lembur, tambahkan keterangan otomatis
      if ($detected_kategori === 'lembur' && empty($data['keterangan'])) {
        $overtime_info = $this->detect_overtime_scan($karyawan_id, $tanggal, $waktu_scan);
        $data['keterangan'] = 'Lembur otomatis - ' . $overtime_info['reason'];
      }
    }

    // Proses scan masuk normal
    $result = $this->proses_scan_masuk($data);

    // Tambahkan info auto-detection ke response
    if ($auto_detect && $result['status'] === 'success') {
      $result['auto_detected'] = true;
      $result['detected_kategori'] = $data['kategori_absen'];
    }

    return $result;
  }

  /**
   * Validasi scan ganda (prevent double tap dalam waktu singkat)
   * 
   * @param int $karyawan_id
   * @param string $tanggal
   * @param string $kategori_absen
   * @param int $minimum_gap_seconds Minimum jeda dalam detik (default: 60)
   * @return array ['is_duplicate' => bool, 'last_scan' => array]
   */
  public function check_duplicate_scan($karyawan_id, $tanggal, $kategori_absen, $minimum_gap_seconds = 60)
  {
    // Cari scan terakhir untuk kategori ini
    $this->db->where('karyawan_id', $karyawan_id);
    $this->db->where('tanggal', $tanggal);
    $this->db->where('kategori_absen', $kategori_absen);
    $this->db->order_by('absensi_id', 'DESC');
    $this->db->limit(1);
    $last_scan = $this->db->get($this->table)->row_array();

    if (!$last_scan) {
      return ['is_duplicate' => false, 'last_scan' => null];
    }

    // Cek waktu scan terakhir
    $waktu_terakhir = strtotime($last_scan['jam_scan_masuk']);
    $waktu_sekarang = time();
    $gap_seconds = $waktu_sekarang - $waktu_terakhir;

    if ($gap_seconds < $minimum_gap_seconds) {
      return [
        'is_duplicate' => true,
        'last_scan' => $last_scan,
        'gap_seconds' => $gap_seconds,
        'message' => "Scan ganda terdeteksi. Jeda hanya {$gap_seconds} detik (minimum: {$minimum_gap_seconds} detik)"
      ];
    }

    return ['is_duplicate' => false, 'last_scan' => $last_scan];
  }

  /**
   * Get ringkasan absensi hari ini untuk karyawan (semua kategori)
   * Berguna untuk menampilkan status absensi lengkap
   * 
   * @param int $karyawan_id
   * @param string $tanggal
   * @return array
   */
  public function get_today_attendance_summary($karyawan_id, $tanggal = null)
  {
    $tanggal = $tanggal ?: date('Y-m-d');

    $this->db->where('karyawan_id', $karyawan_id);
    $this->db->where('tanggal', $tanggal);
    $this->db->order_by('jam_scan_masuk', 'ASC');
    $records = $this->db->get($this->table)->result_array();

    $summary = [
      'tanggal' => $tanggal,
      'total_records' => count($records),
      'reguler' => null,
      'backup' => null,
      'lembur' => null,
      'has_active_shift' => false,
      'can_scan_overtime' => false
    ];

    foreach ($records as $record) {
      $kategori = $record['kategori_absen'];

      if ($kategori === 'normal') {
        $summary['reguler'] = $record;
        // Jika sudah scan pulang reguler, bisa lembur
        if ($record['jam_scan_pulang']) {
          $summary['can_scan_overtime'] = true;
        } else {
          $summary['has_active_shift'] = true;
        }
      } elseif ($kategori === 'backup') {
        $summary['backup'] = $record;
      } elseif ($kategori === 'lembur') {
        $summary['lembur'] = $record;
        // Jika lembur masih aktif
        if (!$record['jam_scan_pulang']) {
          $summary['has_active_shift'] = true;
        }
      }
    }

    return $summary;
  }
}
