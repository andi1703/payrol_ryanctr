<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_JabatanJamKerja extends CI_Model
{

  private $table = 'tb_jabatan_jam_kerja';

  /**
   * Get semua jabatan yang ada di tb_karyawan
   */
  public function get_all_jabatan()
  {
    $this->db->select('k.jabatan, COUNT(k.id) as jumlah_karyawan');
    $this->db->from('tb_karyawan k');
    $this->db->where('k.jabatan IS NOT NULL');
    $this->db->where('k.jabatan !=', '');
    $this->db->group_by('k.jabatan');
    $this->db->order_by('k.jabatan', 'ASC');

    $result = $this->db->get()->result_array();

    // Tambahkan info jam kerja yang sudah di-assign
    foreach ($result as &$row) {
      $row['jam_kerja_count'] = $this->count_jam_kerja_by_jabatan($row['jabatan']);
      $row['jam_kerja_active_count'] = $this->count_jam_kerja_by_jabatan($row['jabatan'], 'Y');
    }

    return $result;
  }

  /**
   * Get jam kerja yang di-assign ke jabatan tertentu
   */
  public function get_by_jabatan($jabatan, $active_only = false)
  {
    $this->db->select('jjk.*, jkm.nama as template_nama');
    $this->db->from($this->table . ' jjk');
    $this->db->join('tb_jam_kerja_master jkm', 'jkm.jam_kerja_master_id = jjk.jam_kerja_master_id', 'left');
    $this->db->where('jjk.jabatan', $jabatan);

    if ($active_only) {
      $this->db->where('jjk.active', 'Y');
    }

    $this->db->order_by('jkm.nama', 'ASC');

    return $this->db->get()->result_array();
  }

  /**
   * Get all jabatan dengan template jam kerja
   */
  public function get_all_with_templates()
  {
    $this->db->select('jjk.jabatan, jjk.active, jkm.nama as template_nama');
    $this->db->from($this->table . ' jjk');
    $this->db->join('tb_jam_kerja_master jkm', 'jkm.jam_kerja_master_id = jjk.jam_kerja_master_id', 'left');
    $this->db->order_by('jjk.jabatan, jkm.nama', 'ASC');

    return $this->db->get()->result_array();
  }

  /**
   * Count jam kerja untuk jabatan tertentu
   */
  public function count_jam_kerja_by_jabatan($jabatan, $active = null)
  {
    $this->db->where('jabatan', $jabatan);

    if ($active) {
      $this->db->where('active', $active);
    }

    return $this->db->count_all_results($this->table);
  }

  /**
   * Insert assignment baru
   */
  public function insert($data)
  {
    return $this->db->insert($this->table, $data);
  }

  /**
   * Update assignment
   */
  public function update($jabatan_jam_kerja_id, $data)
  {
    $this->db->where('jabatan_jam_kerja_id', $jabatan_jam_kerja_id);
    return $this->db->update($this->table, $data);
  }

  /**
   * Delete assignment by ID
   */
  public function delete($jabatan_jam_kerja_id)
  {
    $this->db->where('jabatan_jam_kerja_id', $jabatan_jam_kerja_id);
    return $this->db->delete($this->table);
  }

  /**
   * Delete all assignments untuk jabatan tertentu
   */
  public function delete_by_jabatan($jabatan)
  {
    $this->db->where('jabatan', $jabatan);
    return $this->db->delete($this->table);
  }

  /**
   * Get jam kerja karyawan berdasarkan jabatan dan hari
   * Digunakan untuk deteksi keterlambatan
   *
   * Jika jabatan memiliki lebih dari satu jadwal pada hari yang sama (mis. shift pagi + shift malam),
   * fungsi ini menggunakan algoritma midpoint untuk memilih shift yang paling sesuai
   * berdasarkan jam scan saat ini.
   *
   * Contoh: shift pagi 07:30, shift malam 19:00 → midpoint 13:15
   *   - Scan sebelum 13:15 → pakai shift pagi (07:30)
   *   - Scan setelah/pada 13:15 → pakai shift malam (19:00)
   *
   * @param string $jabatan   Nama jabatan
   * @param string $hari      Nama hari (Senin, Selasa, dst.)
   * @param string|null $jam_sekarang  Jam scan dalam format H:i:s (default: jam saat ini)
   */
  public function get_jam_kerja_by_jabatan_hari($jabatan, $hari, $jam_sekarang = null)
  {
    $this->db->select('jk.jam_masuk, jk.jam_telat, jk.jam_pulang, jkm.nama as template_nama');
    $this->db->from($this->table . ' jjk');
    $this->db->join('tb_jam_kerja jk', 'jk.jam_kerja_master_id = jjk.jam_kerja_master_id', 'inner');
    $this->db->join('tb_jam_kerja_master jkm', 'jkm.jam_kerja_master_id = jjk.jam_kerja_master_id', 'left');
    $this->db->where('jjk.jabatan', $jabatan);
    $this->db->where('jjk.active', 'Y');
    $this->db->where('jk.hari', $hari);
    $this->db->where('jk.active', 'Y');
    $this->db->order_by('jk.jam_masuk', 'ASC'); // urutkan dari paling pagi

    $all_shifts = $this->db->get()->result_array();

    if (empty($all_shifts)) {
      return null;
    }

    // Hanya satu jadwal → langsung kembalikan
    if (count($all_shifts) === 1) {
      return $all_shifts[0];
    }

    // Lebih dari satu jadwal (multi-shift): pilih shift yang paling sesuai
    // berdasarkan jam scan menggunakan algoritma midpoint antar shift
    if ($jam_sekarang === null) {
      $jam_sekarang = date('H:i:s');
    }

    // Helper: konversi "HH:MM:SS" ke menit sejak tengah malam
    $to_minutes = function ($time) {
      $parts = explode(':', $time);
      return (int)$parts[0] * 60 + (int)$parts[1];
    };

    $scan_minutes  = $to_minutes($jam_sekarang);
    $shift_count   = count($all_shifts);

    // Bangun batas bawah tiap shift:
    //   - shift pertama → batas bawah = 0 (tengah malam)
    //   - shift ke-i    → batas bawah = midpoint antara jam_masuk shift (i-1) dan shift (i)
    $boundaries = [];
    for ($i = 0; $i < $shift_count; $i++) {
      if ($i === 0) {
        $boundaries[0] = 0;
      } else {
        $prev_min        = $to_minutes($all_shifts[$i - 1]['jam_masuk']);
        $curr_min        = $to_minutes($all_shifts[$i]['jam_masuk']);
        $boundaries[$i]  = (int)(($prev_min + $curr_min) / 2);
      }
    }

    // Pilih shift berdasarkan zona waktu scan (dari shift terakhir ke pertama)
    $best_shift = $all_shifts[0]; // default: shift pertama
    for ($i = $shift_count - 1; $i >= 0; $i--) {
      if ($scan_minutes >= $boundaries[$i]) {
        $best_shift = $all_shifts[$i];
        break;
      }
    }

    log_message('debug', "🕐 Multi-shift detection [{$jabatan} / {$hari}]: scan={$jam_sekarang}, dipilih shift {$best_shift['template_nama']} (masuk={$best_shift['jam_masuk']}, batas telat={$best_shift['jam_telat']})");

    return $best_shift;
  }

  /**
   * Get karyawan yang jabatannya punya jam kerja tertentu
   */
  public function get_karyawan_by_jabatan_jam_kerja($jam_kerja_master_id)
  {
    $this->db->select('k.nama, k.jabatan');
    $this->db->from('tb_karyawan k');
    $this->db->join($this->table . ' jjk', 'jjk.jabatan = k.jabatan', 'inner');
    $this->db->where('jjk.jam_kerja_master_id', $jam_kerja_master_id);
    $this->db->where('jjk.active', 'Y');
    $this->db->where('k.status', 'Aktif');
    $this->db->order_by('k.jabatan, k.nama', 'ASC');

    return $this->db->get()->result_array();
  }
}
