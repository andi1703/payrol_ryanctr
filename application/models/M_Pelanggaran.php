<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Pelanggaran extends CI_Model
{
  private $tKat = 'tb_kategori_pelanggaran';
  private $tPel = 'tb_pelanggaran_karyawan';

  // ── Kategori ──────────────────────────────────────────────
  public function get_all_kategori($aktif_only = false)
  {
    if ($aktif_only) $this->db->where('aktif', 'Y');
    $this->db->order_by('urutan', 'ASC');
    return $this->db->get($this->tKat)->result_array();
  }

  public function get_kategori_by_id($id)
  {
    return $this->db->get_where($this->tKat, ['id' => $id])->row_array();
  }

  public function insert_kategori($data)
  {
    return $this->db->insert($this->tKat, $data);
  }

  public function update_kategori($id, $data)
  {
    $this->db->where('id', $id);
    return $this->db->update($this->tKat, $data);
  }

  public function delete_kategori($id)
  {
    $used = $this->db->where('kategori_id', $id)->count_all_results($this->tPel);
    if ($used > 0) return false;
    return $this->db->delete($this->tKat, ['id' => $id]);
  }

  // ── Pelanggaran CRUD ───────────────────────────────────────
  public function get_pelanggaran($filter = [])
  {
    $this->db->select('p.*, k.nama as nama_karyawan, k.nip, k.jabatan, kp.nama_kategori, kp.warna, kp.is_custom');
    $this->db->from($this->tPel . ' p');
    $this->db->join('tb_karyawan k',           'p.karyawan_id = k.id',  'left');
    $this->db->join($this->tKat . ' kp',       'p.kategori_id = kp.id', 'left');
    if (!empty($filter['tgl_awal']))    $this->db->where('p.tanggal >=',  $filter['tgl_awal']);
    if (!empty($filter['tgl_akhir']))   $this->db->where('p.tanggal <=',  $filter['tgl_akhir']);
    if (!empty($filter['karyawan_id'])) $this->db->where('p.karyawan_id', $filter['karyawan_id']);
    if (!empty($filter['jabatan']))     $this->db->where_in('k.jabatan',   (array)$filter['jabatan']);
    $this->db->order_by('p.tanggal', 'DESC');
    $this->db->order_by('k.nama',    'ASC');
    return $this->db->get()->result_array();
  }

  public function get_pelanggaran_by_id($id)
  {
    $this->db->select('p.*, k.nama as nama_karyawan, kp.nama_kategori, kp.is_custom, kp.nominal as kat_nominal');
    $this->db->from($this->tPel . ' p');
    $this->db->join('tb_karyawan k',     'p.karyawan_id = k.id',  'left');
    $this->db->join($this->tKat . ' kp', 'p.kategori_id = kp.id', 'left');
    $this->db->where('p.id', $id);
    return $this->db->get()->row_array();
  }

  public function insert_pelanggaran($data)
  {
    return $this->db->insert($this->tPel, $data);
  }

  public function update_pelanggaran($id, $data)
  {
    $this->db->where('id', $id);
    return $this->db->update($this->tPel, $data);
  }

  public function delete_pelanggaran($id)
  {
    return $this->db->delete($this->tPel, ['id' => $id]);
  }

  /**
   * Cek apakah karyawan sudah punya pelanggaran kategori "Telat%" pada tanggal yg sama.
   * Digunakan untuk mencegah "Telat" + "Telat > 30 Menit" double input di hari yg sama.
   *
   * @param int    $karyawan_id
   * @param string $tanggal       format Y-m-d
   * @param int    $kategori_id   ID kategori yang akan disimpan
   * @param int    $exclude_id    ID pelanggaran yang sedang diedit (null = tambah baru)
   * @return array|false  data pelanggaran konflik, atau false jika tidak ada
   */
  public function get_konflik_telat($karyawan_id, $tanggal, $kategori_id, $exclude_id = null)
  {
    // Ambil semua kategori yang termasuk grup "Telat" (nama diawali 'Telat')
    $telat_ids = $this->db
      ->select('id')
      ->like('nama_kategori', 'Telat', 'after')
      ->get($this->tKat)
      ->result_array();

    if (empty($telat_ids)) return false;

    $ids = array_column($telat_ids, 'id');

    // Kategori yang akan disimpan harus termasuk grup Telat
    if (!in_array((int)$kategori_id, array_map('intval', $ids))) return false;

    // Cari pelanggaran Telat lain pada hari + karyawan yang sama
    $this->db->select('p.id, kp.nama_kategori')
      ->from($this->tPel . ' p')
      ->join($this->tKat . ' kp', 'p.kategori_id = kp.id', 'left')
      ->where('p.karyawan_id', (int)$karyawan_id)
      ->where('p.tanggal',     $tanggal)
      ->where_in('p.kategori_id', $ids)
      ->where('p.kategori_id !=', (int)$kategori_id);

    if ($exclude_id) $this->db->where('p.id !=', (int)$exclude_id);

    return $this->db->get()->row_array() ?: false;
  }

  // ── Laporan Bulanan (Pivot per hari) ──────────────────────
  public function get_laporan_bulanan($tgl_awal, $tgl_akhir, $jabatan = [])
  {
    $this->db->select('k.id, k.nama, k.jabatan, k.nip');
    $this->db->from('tb_karyawan k');
    $this->db->where('k.active', 'Y');
    if (!empty($jabatan)) $this->db->where_in('k.jabatan', (array)$jabatan);
    $this->db->order_by('k.jabatan', 'ASC');
    $this->db->order_by('k.nama',    'ASC');
    $karyawans = $this->db->get()->result_array();

    $sql = "
            SELECT
                p.karyawan_id,
                DAY(p.tanggal)   AS hari,
                SUM(p.nominal)   AS total_nominal,
                SUM(kp.nilai_poin) AS total_poin,
                GROUP_CONCAT(
                    CONCAT(kp.nama_kategori,
                        IF(p.keterangan IS NOT NULL AND p.keterangan <> '',
                           CONCAT(' (', p.keterangan, ')'), '')
                    )
                    ORDER BY kp.nilai_poin DESC SEPARATOR ', '
                ) AS detail,
                SUBSTRING_INDEX(
                    GROUP_CONCAT(kp.warna ORDER BY kp.nilai_poin DESC SEPARATOR '|'),
                    '|', 1
                ) AS warna
            FROM {$this->tPel} p
            JOIN {$this->tKat} kp ON p.kategori_id = kp.id
            WHERE p.tanggal >= ? AND p.tanggal <= ?
            GROUP BY p.karyawan_id, DAY(p.tanggal)
        ";
    $rows = $this->db->query($sql, [$tgl_awal, $tgl_akhir])->result_array();

    $lookup = [];
    foreach ($rows as $r) {
      $lookup[(int)$r['karyawan_id']][(int)$r['hari']] = [
        'nominal' => (float)$r['total_nominal'],
        'poin'    => (int)$r['total_poin'],
        'detail'  => $r['detail'],
        'warna'   => $r['warna'] ?: '#ffffff',
      ];
    }

    return ['karyawan' => $karyawans, 'lookup' => $lookup];
  }

  public function get_jabatan_list()
  {
    return $this->db->select('DISTINCT jabatan')
      ->where('active', 'Y')
      ->order_by('jabatan', 'ASC')
      ->get('tb_karyawan')->result_array();
  }
}
