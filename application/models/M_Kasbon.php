<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Kasbon extends CI_Model
{
  private $tKasbon = 'tb_kasbon';
  private $tLog    = 'tb_kasbon_log';

  // ── Master Kasbon ──────────────────────────────────────────
  public function get_all($filter = [])
  {
    $this->db->select('k.*, kar.nama as nama_karyawan, kar.nip, kar.jabatan');
    $this->db->from($this->tKasbon . ' k');
    $this->db->join('tb_karyawan kar', 'k.id_karyawan = kar.id', 'left');
    if (!empty($filter['status']))      $this->db->where('k.status', $filter['status']);
    if (!empty($filter['id_karyawan'])) $this->db->where('k.id_karyawan', $filter['id_karyawan']);
    if (!empty($filter['jabatan'])) {
      $jabatanArr = array_filter(array_map('trim', explode(',', $filter['jabatan'])));
      if (!empty($jabatanArr)) $this->db->where_in('kar.jabatan', $jabatanArr);
    }
    if (!empty($filter['periode']))     $this->db->where("DATE_FORMAT(k.tanggal,'%Y-%m')", $filter['periode']);
    $this->db->order_by('k.id', 'DESC');
    return $this->db->get()->result_array();
  }

  public function get_by_id($id)
  {
    $this->db->select('k.*, kar.nama as nama_karyawan, kar.nip, kar.jabatan');
    $this->db->from($this->tKasbon . ' k');
    $this->db->join('tb_karyawan kar', 'k.id_karyawan = kar.id', 'left');
    $this->db->where('k.id', $id);
    return $this->db->get()->row_array();
  }

  public function insert($data)
  {
    $jumlah = (float)$data['jumlah'];
    $tenor  = (int)$data['tenor'];
    $mode   = isset($data['mode_cicilan']) ? $data['mode_cicilan'] : 'auto';

    if ($mode === 'manual' && !empty($data['cicilan_detail'])) {
      // Cicilan pertama sebagai referensi (bisa 0, proses_cicilan pakai detail)
      $arr = json_decode($data['cicilan_detail'], true);
      if (is_array($arr) && count($arr) > 0) {
        $first = $arr[0];
        $data['cicilan'] = is_array($first) ? (int)($first['nominal'] ?? 0) : (int)$first;
      } else {
        $data['cicilan'] = 0;
      }
    } elseif ($tenor >= 999 || $tenor <= 0) {
      // Open-ended: cicilan bebas, dibayar via modal bayar
      $data['cicilan'] = 0;
    } else {
      $data['cicilan'] = round($jumlah / $tenor);
    }

    $data['sisa']        = $jumlah;
    $data['sisa_termin'] = $tenor;
    $data['status']      = 'aktif';

    if (!isset($data['jenis_cicilan']))  $data['jenis_cicilan']  = 'bulanan';
    if (!isset($data['mode_cicilan']))   $data['mode_cicilan']   = 'auto';
    if (!isset($data['cicilan_detail'])) $data['cicilan_detail'] = null;

    return $this->db->insert($this->tKasbon, $data);
  }

  public function update($id, $data)
  {
    $this->db->where('id', $id);
    return $this->db->update($this->tKasbon, $data);
  }

  public function delete($id)
  {
    // Hapus log dulu
    $this->db->delete($this->tLog, ['id_kasbon' => $id]);
    return $this->db->delete($this->tKasbon, ['id' => $id]);
  }

  public function get_aktif_by_karyawan($id_karyawan)
  {
    return $this->db->get_where($this->tKasbon, [
      'id_karyawan' => $id_karyawan,
      'status'      => 'aktif'
    ])->row_array();
  }

  // ── Log / Riwayat Cicilan ──────────────────────────────────
  public function get_log($id_kasbon)
  {
    $this->db->select('l.*, kar.nama as nama_karyawan');
    $this->db->from($this->tLog . ' l');
    $this->db->join('tb_karyawan kar', 'l.id_karyawan = kar.id', 'left');
    $this->db->where('l.id_kasbon', $id_kasbon);
    $this->db->order_by('l.cicilan_ke', 'ASC');
    return $this->db->get()->result_array();
  }

  // ── Proses Cicilan (saat Generate Gaji) ───────────────────
  // $periode: YYYY-MM untuk bulanan, YYYY-MM-DD (Senin) untuk mingguan
  public function proses_cicilan($id_karyawan, $periode, $created_by = null, $nominal_override = null)
  {
    $kasbon = $this->get_aktif_by_karyawan($id_karyawan);
    if (!$kasbon) return false;

    // Hitung cicilan_ke dari jumlah log yang sudah ada (open-ended friendly)
    $log_count = $this->db->where('id_kasbon', $kasbon['id'])->count_all_results($this->tLog);
    $cicilan_ke = $log_count + 1;

    // Tentukan nominal: override (dari modal bayar) > manual detail > auto rata
    if ($nominal_override !== null && $nominal_override > 0) {
      $nominal = (float)$nominal_override;
    } elseif (!empty($kasbon['mode_cicilan']) && $kasbon['mode_cicilan'] === 'manual' && !empty($kasbon['cicilan_detail'])) {
      $detail = json_decode($kasbon['cicilan_detail'], true);
      $idx    = $cicilan_ke - 1;
      if (is_array($detail) && isset($detail[$idx])) {
        $item    = $detail[$idx];
        $nominal = is_array($item) ? (float)($item['nominal'] ?? (float)$kasbon['cicilan']) : (float)$item;
      } else {
        $nominal = (float)$kasbon['cicilan'];
      }
    } else {
      $nominal = (float)$kasbon['cicilan'];
    }

    // Jangan melebihi sisa
    $nominal = min($nominal, (float)$kasbon['sisa']);
    if ($nominal <= 0) return false;

    $sisa_setelah = max($kasbon['sisa'] - $nominal, 0);

    // Log
    $this->db->insert($this->tLog, [
      'id_kasbon'    => $kasbon['id'],
      'id_karyawan'  => $id_karyawan,
      'periode'      => $periode,
      'cicilan_ke'   => $cicilan_ke,
      'nominal'      => $nominal,
      'sisa_setelah' => $sisa_setelah,
      'created_by'   => $created_by,
    ]);

    // Update master — lunas saat sisa = 0 (open-ended) atau sisa_termin = 0 (tenor fixed)
    $new_sisa_termin = max($kasbon['sisa_termin'] - 1, 0);
    $is_lunas = ($sisa_setelah <= 0) || ($kasbon['tenor'] < 999 && $new_sisa_termin <= 0);
    $this->db->where('id', $kasbon['id']);
    $this->db->update($this->tKasbon, [
      'sisa'        => $sisa_setelah,
      'sisa_termin' => $new_sisa_termin,
      'status'      => $is_lunas ? 'lunas' : 'aktif',
      'updated_at'  => date('Y-m-d H:i:s'),
    ]);

    return $nominal;
  }

  // ── Ringkasan ──────────────────────────────────────────────
  public function get_total_piutang()
  {
    return (float)$this->db->select_sum('sisa')
      ->where('status', 'aktif')
      ->get($this->tKasbon)->row()->sisa;
  }

  public function count_by_status($status)
  {
    return $this->db->where('status', $status)->count_all_results($this->tKasbon);
  }

  // ── Laporan per Periode ────────────────────────────────────
  public function get_laporan($periode_awal, $periode_akhir)
  {
    $sql = "
            SELECT l.*, k.jumlah AS jumlah_pinjaman, k.tenor, k.cicilan AS cicilan_per_bulan,
                   kar.nama AS nama_karyawan, kar.nip, kar.jabatan
            FROM {$this->tLog} l
            JOIN {$this->tKasbon} k   ON l.id_kasbon = k.id
            JOIN tb_karyawan kar ON l.id_karyawan = kar.id
            WHERE l.periode >= ? AND l.periode <= ?
            ORDER BY l.periode ASC, kar.nama ASC
        ";
    return $this->db->query($sql, [$periode_awal, $periode_akhir])->result_array();
  }
}
