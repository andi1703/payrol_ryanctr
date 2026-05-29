<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Penggajian_Bulanan extends CI_Model
{
  private $tGaji     = 'tb_penggajian_bulanan';
  private $tKar      = 'tb_karyawan';
  private $tKasbon   = 'tb_kasbon';
  private $tPel      = 'tb_pelanggaran_karyawan';

  // ── CRUD Penggajian ────────────────────────────────────────────────────

  public function get_by_periode($periode, $jabatan = '')
  {
    $this->db->select('g.*, k.nama, k.nip, k.jabatan, k.whatsapp, k.avatar');
    $this->db->from($this->tGaji . ' g');
    $this->db->join($this->tKar . ' k', 'k.id = g.karyawan_id', 'left');
    $this->db->where('g.periode', $periode);
    if ($jabatan) $this->db->where('k.jabatan', $jabatan);
    $this->db->order_by('k.jabatan', 'ASC');
    $this->db->order_by('k.nama', 'ASC');
    return $this->db->get()->result_array();
  }

  public function get_by_id($id)
  {
    $this->db->select('g.*, k.nama, k.nip, k.jabatan, k.whatsapp, k.avatar, k.tipe_gaji');
    $this->db->from($this->tGaji . ' g');
    $this->db->join($this->tKar . ' k', 'k.id = g.karyawan_id', 'left');
    $this->db->where('g.id', $id);
    return $this->db->get()->row_array();
  }

  public function count_saved_periode($periode)
  {
    return $this->db->where('periode', $periode)->count_all_results($this->tGaji);
  }

  public function get_by_karyawan_periode($karyawan_id, $periode)
  {
    return $this->db->get_where($this->tGaji, [
      'karyawan_id' => $karyawan_id,
      'periode'     => $periode,
    ])->row_array();
  }

  public function save_or_update($karyawan_id, $periode, $data)
  {
    $existing = $this->get_by_karyawan_periode($karyawan_id, $periode);
    $data['karyawan_id'] = $karyawan_id;
    $data['periode']     = $periode;

    // Hitung total
    $total_pendapatan = ($data['gaji_pokok'] ?? 0)
      + ($data['lembur'] ?? 0)
      + ($data['thr'] ?? 0)
      + ($data['pendapatan_lain'] ?? 0);

    $total_potongan = ($data['potongan_bpjs'] ?? 0)
      + ($data['potongan_poin'] ?? 0)
      + ($data['potongan_kasbon'] ?? 0)
      + ($data['potongan_ijin_sakit'] ?? 0)
      + ($data['potongan_lain'] ?? 0);

    $data['total_pendapatan'] = $total_pendapatan;
    $data['total_potongan']   = $total_potongan;
    $data['gaji_bersih']      = $total_pendapatan - $total_potongan;

    if ($existing) {
      $this->db->where('id', $existing['id']);
      $this->db->update($this->tGaji, $data);
      return $existing['id'];
    } else {
      $this->db->insert($this->tGaji, $data);
      return $this->db->insert_id();
    }
  }

  public function update($id, $data)
  {
    $total_pendapatan = ($data['gaji_pokok'] ?? 0)
      + ($data['lembur'] ?? 0)
      + ($data['thr'] ?? 0)
      + ($data['pendapatan_lain'] ?? 0);

    $total_potongan = ($data['potongan_bpjs'] ?? 0)
      + ($data['potongan_poin'] ?? 0)
      + ($data['potongan_kasbon'] ?? 0)
      + ($data['potongan_ijin_sakit'] ?? 0)
      + ($data['potongan_lain'] ?? 0);

    $data['total_pendapatan'] = $total_pendapatan;
    $data['total_potongan']   = $total_potongan;
    $data['gaji_bersih']      = $total_pendapatan - $total_potongan;

    $this->db->where('id', $id);
    return $this->db->update($this->tGaji, $data);
  }

  public function delete($id)
  {
    return $this->db->delete($this->tGaji, ['id' => $id]);
  }

  // ── Generate Data Awal (dari sumber data) ─────────────────────────────

  /**
   * Ambil semua karyawan aktif beserta data gaji sinkron untuk periode tertentu.
   * Jika sudah ada data di tb_penggajian_bulanan, pakai data tersebut.
   * Jika belum ada, hitung dari sumber (tb_karyawan, tb_kasbon, tb_pelanggaran_karyawan).
   */
  public function generate_data_periode($periode, $jabatan = '')
  {
    // Ambil semua karyawan aktif
    $this->db->select('k.id, k.nip, k.nama, k.jabatan, k.whatsapp, k.avatar, k.gaji_pokok, k.potongan_bpjs, k.tipe_gaji');
    $this->db->from($this->tKar . ' k');
    $this->db->where('k.active', 'Y');
    $this->db->where('k.tipe_gaji', 'bulanan');
    if ($jabatan) $this->db->where('k.jabatan', $jabatan);
    $this->db->order_by('k.jabatan', 'ASC');
    $this->db->order_by('k.nama', 'ASC');
    $karyawans = $this->db->get()->result_array();

    // Periode range
    $tgl_awal  = $periode . '-01';
    $tgl_akhir = date('Y-m-t', strtotime($tgl_awal));

    // Total potongan poin per karyawan dalam periode
    $poin_rows = $this->db->query(
      "SELECT karyawan_id, COALESCE(SUM(nominal), 0) AS total_poin
             FROM {$this->tPel}
             WHERE tanggal BETWEEN ? AND ?
             GROUP BY karyawan_id",
      [$tgl_awal, $tgl_akhir]
    )->result_array();
    $poin_map = [];
    foreach ($poin_rows as $r) $poin_map[$r['karyawan_id']] = $r['total_poin'];

    // Cicilan kasbon aktif per karyawan
    $kasbon_rows = $this->db->query(
      "SELECT id_karyawan, cicilan, cicilan_detail, mode_cicilan, sisa_termin, tenor
             FROM {$this->tKasbon}
             WHERE status = 'aktif' AND sisa_termin > 0",
    )->result_array();
    $kasbon_map = [];
    foreach ($kasbon_rows as $r) {
      // Tentukan cicilan bulan ini
      $cicilan_bulan = (float) $r['cicilan'];
      if ($r['mode_cicilan'] === 'manual' && $r['cicilan_detail']) {
        $detail = json_decode($r['cicilan_detail'], true);
        if (is_array($detail)) {
          // Cari cicilan ke-n (tenor - sisa_termin + 1)
          $cicilan_ke = (int)$r['tenor'] - (int)$r['sisa_termin']; // 0-based index
          if (isset($detail[$cicilan_ke])) {
            $item = $detail[$cicilan_ke];
            $cicilan_bulan = is_array($item) ? (float)($item['nominal'] ?? 0) : (float)$item;
          }
        }
      }
      $kasbon_map[$r['id_karyawan']] = $cicilan_bulan;
    }

    // Ambil data yang sudah tersimpan di tb_penggajian_bulanan
    $saved_rows = $this->get_by_periode($periode, $jabatan);
    $saved_map  = [];
    foreach ($saved_rows as $r) $saved_map[$r['karyawan_id']] = $r;

    $result = [];
    foreach ($karyawans as $k) {
      $kid = $k['id'];
      if (isset($saved_map[$kid])) {
        // Gunakan data yang sudah tersimpan
        $result[] = $saved_map[$kid];
      } else {
        // Hitung dari sumber
        $gp      = (float) $k['gaji_pokok'];
        $bpjs    = (float) $k['potongan_bpjs'];
        $poin    = (float) ($poin_map[$kid] ?? 0);
        $kasbon  = (float) ($kasbon_map[$kid] ?? 0);
        $lembur  = 0;
        $thr     = 0;
        $pdp_lain = 0;
        $pot_lain = 0;
        $pot_ijin = 0;

        $total_pdp = $gp + $lembur + $thr + $pdp_lain;
        $total_pot = $bpjs + $poin + $kasbon + $pot_ijin + $pot_lain;
        $bersih    = $total_pdp - $total_pot;

        $result[] = [
          'id'                  => null,
          'karyawan_id'         => $kid,
          'nama'                => $k['nama'],
          'nip'                 => $k['nip'],
          'jabatan'             => $k['jabatan'],
          'whatsapp'            => $k['whatsapp'],
          'avatar'              => $k['avatar'],
          'periode'             => $periode,
          'gaji_pokok'          => $gp,
          'lembur'              => $lembur,
          'thr'                 => $thr,
          'pendapatan_lain'     => $pdp_lain,
          'total_pendapatan'    => $total_pdp,
          'potongan_bpjs'       => $bpjs,
          'potongan_poin'       => $poin,
          'potongan_kasbon'     => $kasbon,
          'potongan_ijin_sakit' => $pot_ijin,
          'potongan_lain'       => $pot_lain,
          'total_potongan'      => $total_pot,
          'gaji_bersih'         => $bersih,
          'catatan'             => '',
          'status'              => 'draft',
          'created_at'          => null,
          'updated_at'          => null,
        ];
      }
    }

    return $result;
  }

  // ── Statistik ─────────────────────────────────────────────────────────

  public function get_summary($periode)
  {
    $row = $this->db->query(
      "SELECT COUNT(*) AS total_karyawan,
                    SUM(total_pendapatan) AS total_pendapatan,
                    SUM(total_potongan)   AS total_potongan,
                    SUM(gaji_bersih)      AS total_gaji_bersih
             FROM {$this->tGaji}
             WHERE periode = ?",
      [$periode]
    )->row_array();
    return $row ?: ['total_karyawan' => 0, 'total_pendapatan' => 0, 'total_potongan' => 0, 'total_gaji_bersih' => 0];
  }

  // ── Daftar jabatan aktif ───────────────────────────────────────────────

  public function get_jabatan_list()
  {
    return $this->db->query(
      "SELECT DISTINCT jabatan FROM {$this->tKar}
             WHERE active = 'Y' AND tipe_gaji = 'bulanan' AND jabatan IS NOT NULL AND jabatan != ''
             ORDER BY jabatan"
    )->result_array();
  }

  // ── Detail pelanggaran per karyawan per periode ────────────────────────
  // Mengembalikan per kategori: nama_kategori, nominal_per_item, jumlah, total

  public function get_detail_pelanggaran($karyawan_id, $periode)
  {
    $tgl_awal  = $periode . '-01';
    $tgl_akhir = date('Y-m-t', strtotime($tgl_awal));

    return $this->db->query(
      "SELECT kp.nama_kategori,
              p.nominal                        AS nominal_per_item,
              COUNT(*)                          AS jumlah,
              SUM(p.nominal)                    AS total
       FROM tb_pelanggaran_karyawan p
       JOIN tb_kategori_pelanggaran kp ON kp.id = p.kategori_id
       WHERE p.karyawan_id = ?
         AND p.tanggal BETWEEN ? AND ?
       GROUP BY p.kategori_id, p.nominal
       ORDER BY kp.urutan, p.nominal",
      [$karyawan_id, $tgl_awal, $tgl_akhir]
    )->result_array();
  }
}
