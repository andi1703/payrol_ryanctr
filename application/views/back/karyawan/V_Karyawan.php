<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    /* ── Card ───────────────────────────────── */
    .karyawan-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 4px 16px rgba(0, 0, 0, .06);
    }

    .karyawan-card .card-header {
      background: #fff;
      border-bottom: 2px solid #f1f5f9;
      border-radius: 12px 12px 0 0;
      padding: 14px 20px;
    }

    .karyawan-card .card-header h4 {
      font-size: 15px;
      font-weight: 700;
      color: #1e293b;
      margin: 0;
      letter-spacing: -.2px;
    }

    /* ── Action buttons ─────────────────────── */
    .btn-qr {
      background: #0891b2;
      color: #fff;
      border: none;
    }

    .btn-qr:hover {
      background: #0e7490;
      color: #fff;
    }

    .btn-import {
      background: #16a34a;
      color: #fff;
      border: none;
    }

    .btn-import:hover {
      background: #15803d;
      color: #fff;
    }

    .btn-export {
      background: #d97706;
      color: #fff;
      border: none;
    }

    .btn-export:hover {
      background: #b45309;
      color: #fff;
    }

    .btn-tambah {
      background: #4f46e5;
      color: #fff;
      border: none;
    }

    .btn-tambah:hover {
      background: #4338ca;
      color: #fff;
    }

    .btn-qr,
    .btn-import,
    .btn-export,
    .btn-tambah {
      font-size: 12px;
      font-weight: 600;
      padding: 7px 14px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: background .15s, transform .1s;
    }

    .btn-qr:active,
    .btn-import:active,
    .btn-export:active,
    .btn-tambah:active {
      transform: scale(.97);
    }

    .hdr-actions {
      display: flex;
      gap: 6px;
      flex-wrap: wrap;
    }

    /* ── Table ──────────────────────────────── */
    #datatable thead tr th {
      background: #1e293b;
      color: #cbd5e1;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .6px;
      border: none;
      padding: 10px 12px;
    }

    #datatable thead tr th:first-child {
      border-radius: 8px 0 0 0;
    }

    #datatable thead tr th:last-child {
      border-radius: 0 8px 0 0;
    }

    #datatable tbody tr {
      transition: background .1s;
    }

    #datatable tbody tr:hover td {
      background: #f8faff;
    }

    #datatable tbody td {
      vertical-align: middle;
      border-color: #f1f5f9;
      padding: 10px 12px;
      font-size: 13px;
      color: #374151;
    }

    /* ── Avatar ─────────────────────────────── */
    .avatar-karyawan {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #e2e8f0;
      box-shadow: 0 1px 4px rgba(0, 0, 0, .1);
    }

    /* ── Name cell ───────────────────────────── */
    .nama-karyawan {
      font-weight: 700;
      font-size: 13px;
      color: #111827;
      line-height: 1.3;
    }

    .jabatan-karyawan {
      font-size: 11px;
      color: #6b7280;
      margin-top: 1px;
    }

    /* ── Badge tipe gaji ─────────────────────── */
    .badge-bulanan {
      background: #ede9fe;
      color: #5b21b6;
      font-size: 10px;
      font-weight: 700;
      padding: 3px 9px;
      border-radius: 6px;
      letter-spacing: .3px;
    }

    .badge-harian {
      background: #dcfce7;
      color: #166534;
      font-size: 10px;
      font-weight: 700;
      padding: 3px 9px;
      border-radius: 6px;
      letter-spacing: .3px;
    }

    /* ── Action icon buttons ─────────────────── */
    .aksi-btn {
      width: 30px;
      height: 30px;
      border-radius: 7px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: none;
      font-size: 14px;
      transition: all .15s;
      cursor: pointer;
    }

    .aksi-detail {
      background: #e0f2fe;
      color: #0284c7;
    }

    .aksi-edit {
      background: #fef9c3;
      color: #a16207;
    }

    .aksi-idcard {
      background: #f3e8ff;
      color: #7c3aed;
    }

    .aksi-hapus {
      background: #fee2e2;
      color: #dc2626;
    }

    .aksi-btn:hover {
      filter: brightness(.9);
      transform: scale(1.1);
    }

    .aksi-grup {
      display: flex;
      gap: 4px;
      justify-content: center;
    }

    /* ── Status toggle ───────────────────── */
    .toggle-status {
      position: relative;
      display: inline-block;
      width: 46px;
      height: 24px;
    }

    .toggle-status input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .toggle-slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #f87171;
      border-radius: 24px;
      transition: .3s;
    }

    .toggle-slider:before {
      position: absolute;
      content: "";
      height: 18px;
      width: 18px;
      left: 3px;
      bottom: 3px;
      background-color: #fff;
      border-radius: 50%;
      transition: .3s;
    }

    .toggle-status input:checked+.toggle-slider {
      background-color: #22c55e;
    }

    .toggle-status input:checked+.toggle-slider:before {
      transform: translateX(22px);
    }

    /* ── Resign row ──────────────────────── */
    tr.row-resign td {
      opacity: .55;
    }

    .badge-resign {
      background: #fee2e2;
      color: #b91c1c;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 5px;
      letter-spacing: .3px;
    }

    /* ── Filter tabs ─────────────────────── */
    .filter-tabs {
      display: flex;
      gap: 6px;
      margin-bottom: 12px;
    }

    .filter-tab {
      padding: 5px 14px;
      border-radius: 20px;
      border: 1.5px solid #e2e8f0;
      background: #fff;
      font-size: 12px;
      font-weight: 600;
      color: #64748b;
      cursor: pointer;
      transition: all .15s;
    }

    .filter-tab.active {
      background: #1e293b;
      border-color: #1e293b;
      color: #fff;
    }

    .filter-tab:hover:not(.active) {
      background: #f1f5f9;
      border-color: #94a3b8;
    }
  </style>
</head>

<body data-sidebar="dark" data-layout="vertical">
  <div id="layout-wrapper">
    <?php $this->load->view('back_partial/topbar');
    $this->load->view('back_partial/sidebar'); ?>
    <div class="main-content">
      <div class="page-content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-12">
              <div class="page-title-box d-flex align-items-center justify-content-between">
                <div>
                  <h4 class="mb-0 font-size-18">Karyawan Management</h4>
                  <p class="mb-0 text-muted">Kelola data karyawan</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Karyawan</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="card karyawan-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h4 class="card-title mb-0">Daftar Karyawan</h4>
                  <div class="hdr-actions">
                    <a href="<?php echo base_url('Back_Karyawan/print_qr_codes'); ?>" target="_blank" class="btn-qr"><i class="ri-qr-code-line"></i>Print QR</a>
                    <button class="btn-import" onclick="openImportModal()"><i class="ri-file-excel-line"></i>Import</button>
                    <a href="<?php echo base_url('Back_Karyawan/export_excel'); ?>" class="btn-export"><i class="ri-download-2-line"></i>Download</a>
                    <button class="btn-tambah" onclick="tambah_data()"><i class="ri-add-circle-line"></i>Tambah</button>
                  </div>
                </div>
                <div class="card-body">
                  <!-- Filter tabs -->
                  <div class="filter-tabs">
                    <button class="filter-tab active" onclick="filterKaryawan('semua', this)">Semua</button>
                    <button class="filter-tab" onclick="filterKaryawan('aktif', this)">Aktif</button>
                    <button class="filter-tab" onclick="filterKaryawan('nonaktif', this)">Nonaktif / Resign</button>
                  </div>
                  <div class="table-responsive">
                    <table id="datatable" class="table table-hover align-middle w-100">
                      <thead>
                        <tr>
                          <th class="text-center align-middle" style="width: 50px;">No</th>
                          <th class="text-center align-middle" style="width: 80px;">Gambar</th>
                          <th class="text-center align-middle" style="width: 120px;">NIP</th>
                          <th class="align-middle">Nama</th>
                          <th class="text-center align-middle" style="width: 120px;">Jenis Kelamin</th>
                          <th class="text-center align-middle" style="width: 120px;">Masa Kerja</th>
                          <th class="text-center align-middle" style="width: 140px;">No Whatsapp</th>
                          <th class="text-center align-middle" style="width: 100px;">Tipe Gaji</th>
                          <th class="text-center align-middle" style="width: 80px;">QR</th>
                          <th class="text-center align-middle" style="width: 90px;">Status</th>
                          <th class="text-center align-middle" style="width: 150px;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="show_data_karyawan">
                        <?php if (!empty($karyawans)) : ?>
                          <?php foreach ($karyawans as $index => $row) : ?>
                            <?php $isResign = ($row['active'] ?? 'Y') == 'N'; ?>
                            <tr data-status="<?php echo $isResign ? 'nonaktif' : 'aktif'; ?>" class="<?php echo $isResign ? 'row-resign' : ''; ?>">
                              <td class="text-center align-middle"><?php echo $index + 1; ?></td>
                              <td class="text-center align-middle">
                                <?php
                                $avatar = (!empty($row['avatar']) && file_exists('./uploads/avatar/' . $row['avatar']))
                                  ? base_url('uploads/avatar/' . $row['avatar'])
                                  : base_url('assets_back/images/users/avatar-1.jpg');
                                ?>
                                <img src="<?php echo $avatar; ?>" class="avatar-karyawan" alt="Foto">
                              </td>
                              <td class="text-center align-middle"><?php echo htmlspecialchars($row['nip'] ?? '-'); ?></td>
                              <td class="align-middle">
                                <div class="nama-karyawan"><?php echo htmlspecialchars($row['nama'] ?? '-'); ?></div>
                                <div class="jabatan-karyawan"><?php echo htmlspecialchars($row['jabatan'] ?? '-'); ?></div>
                                <?php if ($isResign) : ?>
                                  <span class="badge-resign">RESIGN</span>
                                <?php endif; ?>
                              </td>
                              <td class="text-center align-middle"><?php echo htmlspecialchars($row['jenis_kelamin'] ?? '-'); ?></td>
                              <td class="text-center align-middle">
                                <?php
                                $masa_kerja = '-';
                                $tgl_masuk_fmt = '-';
                                if (!empty($row['tanggal_masuk']) && $row['tanggal_masuk'] !== '0000-00-00') {
                                  $masuk = new DateTime($row['tanggal_masuk']);
                                  $now   = new DateTime();
                                  $diff  = $masuk->diff($now);
                                  $mk = '';
                                  if ($diff->y > 0) $mk .= $diff->y . ' thn ';
                                  if ($diff->m > 0) $mk .= $diff->m . ' bln';
                                  $masa_kerja = trim($mk) ?: '< 1 bln';
                                  $bulan_indo = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                                  $tgl_masuk_fmt = $masuk->format('j') . ' ' . $bulan_indo[(int)$masuk->format('n')] . ' ' . $masuk->format('Y');
                                }
                                ?>
                                <div style="font-size:11px;color:#6b7280;line-height:1.3;"><?php echo htmlspecialchars($tgl_masuk_fmt); ?></div>
                                <div style="font-size:12px;font-weight:700;color:#111827;"><?php echo htmlspecialchars($masa_kerja); ?></div>
                              </td>
                              <td class="text-center align-middle"><?php echo htmlspecialchars($row['whatsapp'] ?? '-'); ?></td>
                              <td class="text-center align-middle">
                                <span class="<?php echo ($row['tipe_gaji'] ?? '') == 'bulanan' ? 'badge-bulanan' : 'badge-harian'; ?>">
                                  <?php echo strtoupper($row['tipe_gaji'] ?? '-'); ?>
                                </span>
                              </td>
                              <td class="text-center align-middle">
                                <?php if (!empty($row['qr_code']) && $row['qr_code'] != '-') : ?>
                                  <img src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&data=<?php echo urlencode($row['qr_code']); ?>" class="img-thumbnail" style="max-width:60px">
                                <?php else : ?>
                                  -
                                <?php endif; ?>
                              </td>
                              <!-- Toggle status aktif / nonaktif -->
                              <td class="text-center align-middle">
                                <label class="toggle-status" title="<?php echo $isResign ? 'Klik untuk aktifkan kembali' : 'Klik untuk nonaktifkan (Resign)'; ?>">
                                  <input type="checkbox" <?php echo !$isResign ? 'checked' : ''; ?> onchange="toggleStatus(<?php echo $row['id']; ?>, this)">
                                  <span class="toggle-slider"></span>
                                </label>
                              </td>
                              <td class="text-center align-middle">
                                <div class="aksi-grup">
                                  <?php
                                  $card_data = [
                                    'nama' => $row['nama'] ?? '-',
                                    'jabatan' => $row['jabatan'] ?? '-',
                                    'nip' => $row['nip'] ?? '-',
                                    'qr' => !empty($row['qr_code']) && $row['qr_code'] != '-' ? $row['qr_code'] : ($row['nip'] ?? '')
                                  ];
                                  ?>
                                  <button class="aksi-btn aksi-detail" onclick="detail_data(<?php echo $row['id']; ?>)" title="Detail">
                                    <i class="ri-eye-line"></i>
                                  </button>
                                  <button class="aksi-btn aksi-edit" onclick="edit_data(<?php echo $row['id']; ?>)" title="Edit">
                                    <i class="ri-edit-line"></i>
                                  </button>
                                  <button class="aksi-btn aksi-idcard" data-card='<?php echo htmlspecialchars(json_encode($card_data), ENT_QUOTES, 'UTF-8'); ?>' onclick="openIdCardFromBtn(this)" title="Download ID Card">
                                    <i class="ri-download-line"></i>
                                  </button>
                                  <button class="aksi-btn aksi-hapus" onclick="hapus_data(<?php echo $row['id']; ?>)" title="Hapus">
                                    <i class="ri-delete-bin-line"></i>
                                  </button>
                                </div>
                              </td>
                            </tr>
                          <?php endforeach; ?>
                        <?php else : ?>
                          <tr>
                            <td colspan="11" class="text-center text-muted">Tidak ada data</td>
                          </tr>
                        <?php endif; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <?php $this->load->view('back/karyawan/V_Karyawan_form'); ?>
          <?php $this->load->view('back/karyawan/V_Karyawan_modal_detail'); ?>
          <?php $this->load->view('back/karyawan/V_Karyawan_modal_import'); ?>

        </div>
      </div>
      <?php $this->load->view('back_partial/footer'); ?>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>

  <script src="<?php echo base_url('assets_back/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>

  <script>
    function openIdCardFromBtn(btn) {
      try {
        var data = JSON.parse(btn.getAttribute('data-card'));
      } catch (e) {
        alert('Data kartu tidak valid');
        return;
      }
      var params = new URLSearchParams();
      if (data.nama) params.set('nama', data.nama);
      if (data.nip) params.set('nip', data.nip);
      if (data.jabatan) params.set('jabatan', data.jabatan);
      if (data.qr) params.set('qr', data.qr);
      var url = '<?php echo base_url('Back_Karyawan/idcard'); ?>' + '?' + params.toString();
      window.open(url, '_blank');
    }
  </script>

  <?php $this->load->view('back/karyawan/V_Karyawan_js'); ?>
</body>

</html>