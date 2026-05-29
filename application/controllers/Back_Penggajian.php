<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Laporan Penggajian Harian
 * Pivot table: per karyawan × tanggal × (Regular | Backup | OT)
 */
class Back_Penggajian extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->helper(['url', 'form']);
    $this->load->library(['session']);
    $this->load->database();
  }

  /**
   * Halaman utama laporan penggajian harian
   */
  public function index()
  {
    $jabatan_list = $this->db
      ->query("SELECT DISTINCT jabatan FROM tb_karyawan WHERE tipe_gaji = 'Harian' AND active = 1 AND jabatan IS NOT NULL AND jabatan != '' ORDER BY jabatan")
      ->result_array();

    $data = [
      'title'        => 'Laporan Penggajian Harian',
      'jabatan_list' => $jabatan_list,
    ];
    $this->load->view('back/penggajian/V_Penggajian', $data);
  }

  /**
   * API: ambil data pivot penggajian (AJAX/JSON)
   * Params GET: bulan (YYYY-MM), jabatan (optional), karyawan_id (optional)
   */
  public function get_data()
  {
    header('Content-Type: application/json');

    try {
      $tgl_mulai = $this->input->get('tgl_mulai');
      $tgl_akhir = $this->input->get('tgl_selesai');

      if (!$tgl_mulai || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_mulai)) {
        echo json_encode(['status' => 'error', 'message' => 'Format tanggal mulai tidak valid. Gunakan YYYY-MM-DD']);
        return;
      }
      if (!$tgl_akhir || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_akhir)) {
        echo json_encode(['status' => 'error', 'message' => 'Format tanggal selesai tidak valid. Gunakan YYYY-MM-DD']);
        return;
      }
      if ($tgl_mulai > $tgl_akhir) {
        echo json_encode(['status' => 'error', 'message' => 'Tanggal mulai tidak boleh lebih besar dari tanggal selesai']);
        return;
      }

      $jabatan     = $this->input->get('jabatan');
      $karyawan_id = $this->input->get('karyawan_id');

      // Hanya ambil absensi yang menghasilkan gaji (hadir/telat, bukan cuti/sakit/izin/alfa)
      $sql = "
        SELECT
          a.karyawan_id,
          k.nama          AS nama_karyawan,
          k.jabatan,
          k.gaji_pokok,
          a.tanggal,
          a.kategori_absen,
          COALESCE(a.durasi_lembur, 0) AS durasi_lembur,
          ROUND(
            TIME_TO_SEC(TIMEDIFF(jk.jam_pulang, jk.jam_masuk)) / 3600.0,
            4
          ) AS jam_kerja_wajib
        FROM tb_absensi a
        LEFT JOIN tb_karyawan k ON k.id = a.karyawan_id
        LEFT JOIN tb_jadwal_karyawan jk ON jk.jadwal_id = a.jadwal_id
        WHERE k.tipe_gaji = 'Harian'
          AND a.tanggal BETWEEN ? AND ?
          AND a.kategori_absen IN ('normal', 'backup', 'lembur')
          AND a.status_kehadiran IN ('hadir', 'telat')
      ";

      $params = [$tgl_mulai, $tgl_akhir];

      if ($jabatan) {
        $sql    .= " AND k.jabatan = ?";
        $params[] = $jabatan;
      }
      if ($karyawan_id) {
        $sql    .= " AND a.karyawan_id = ?";
        $params[] = intval($karyawan_id);
      }

      $sql .= " ORDER BY k.nama, a.tanggal";

      $rows = $this->db->query($sql, $params)->result_array();

      // ── Buat daftar tanggal dalam bulan ──────────────────────────────────
      $dates = [];
      $cur   = strtotime($tgl_mulai);
      $end   = strtotime($tgl_akhir);
      while ($cur <= $end) {
        $dates[] = date('Y-m-d', $cur);
        $cur      = strtotime('+1 day', $cur);
      }

      // ── Bangun pivot per karyawan ─────────────────────────────────────────
      $karyawan_map = [];
      foreach ($rows as $row) {
        $kid = $row['karyawan_id'];
        if (!isset($karyawan_map[$kid])) {
          $karyawan_map[$kid] = [
            'karyawan_id' => $kid,
            'nama'        => $row['nama_karyawan'],
            'jabatan'     => $row['jabatan'],
            'gaji_pokok'  => floatval($row['gaji_pokok']),
            'hari'        => [],
          ];
        }

        $gaji_pokok    = floatval($row['gaji_pokok']);
        $durasi_lembur = intval($row['durasi_lembur']);
        $jam_wajib     = floatval($row['jam_kerja_wajib']);
        $kategori      = $row['kategori_absen'];
        $tanggal       = $row['tanggal'];

        $regular = 0;
        $backup  = 0;
        $ot      = 0;

        if ($kategori === 'normal' || $kategori === 'lembur') {
          $regular = $gaji_pokok;
        } elseif ($kategori === 'backup') {
          $backup = $gaji_pokok;
        }

        if ($durasi_lembur > 0 && $jam_wajib > 0) {
          $tarif_per_jam = $gaji_pokok / $jam_wajib;
          $ot            = round($tarif_per_jam * ($durasi_lembur / 60));
        }

        $karyawan_map[$kid]['hari'][$tanggal] = [
          'regular' => $regular,
          'backup'  => $backup,
          'ot'      => $ot,
        ];
      }

      // ── Hitung total dan grand total ─────────────────────────────────────
      $karyawan_list  = [];
      $grand_total    = ['regular' => 0, 'backup' => 0, 'ot' => 0, 'total' => 0];
      $grand_per_date = [];

      foreach ($karyawan_map as $kid => $k) {
        $total_regular = 0;
        $total_backup  = 0;
        $total_ot      = 0;
        $hari_norm     = [];

        foreach ($dates as $d) {
          if (isset($k['hari'][$d])) {
            $h              = $k['hari'][$d];
            $hari_norm[$d]  = $h;
            $total_regular += $h['regular'];
            $total_backup  += $h['backup'];
            $total_ot      += $h['ot'];

            if (!isset($grand_per_date[$d])) {
              $grand_per_date[$d] = ['regular' => 0, 'backup' => 0, 'ot' => 0];
            }
            $grand_per_date[$d]['regular'] += $h['regular'];
            $grand_per_date[$d]['backup']  += $h['backup'];
            $grand_per_date[$d]['ot']      += $h['ot'];
          } else {
            $hari_norm[$d] = null;
          }
        }

        $total = $total_regular + $total_backup + $total_ot;

        $karyawan_list[] = [
          'karyawan_id'   => $kid,
          'nama'          => $k['nama'],
          'jabatan'       => $k['jabatan'],
          'gaji_pokok'    => $k['gaji_pokok'],
          'hari'          => $hari_norm,
          'total_regular' => $total_regular,
          'total_backup'  => $total_backup,
          'total_ot'      => $total_ot,
          'total'         => $total,
        ];

        $grand_total['regular'] += $total_regular;
        $grand_total['backup']  += $total_backup;
        $grand_total['ot']      += $total_ot;
        $grand_total['total']   += $total;
      }

      echo json_encode([
        'status'         => 'success',
        'tgl_mulai'      => $tgl_mulai,
        'tgl_akhir'      => $tgl_akhir,
        'tanggal_list'   => $dates,
        'data'           => $karyawan_list,
        'grand_total'    => $grand_total,
        'grand_per_date' => $grand_per_date,
      ]);
    } catch (Exception $e) {
      echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
  }
}
