<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    /* ── Jabatan Multiselect ───────────────────── */
    .jabatan-multiselect-wrapper {
      position: relative;
    }

    .jabatan-multiselect-trigger {
      border: 1px solid #ced4da;
      border-radius: 6px;
      padding: 5px 10px;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #fff;
      font-size: 14px;
      min-height: 31px;
      user-select: none;
    }

    .jabatan-multiselect-trigger.active {
      border-color: #0891b2;
      box-shadow: 0 0 0 0.15rem rgba(8, 145, 178, .2);
    }

    .jabatan-trigger-count {
      display: inline-block;
      background: #0891b2;
      color: #fff;
      border-radius: 10px;
      font-size: 11px;
      padding: 1px 7px;
      margin-left: 5px;
    }

    .jabatan-multiselect-panel {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      background: #fff;
      border: 1px solid #ced4da;
      border-radius: 6px;
      z-index: 1000;
      max-height: 220px;
      overflow-y: auto;
      box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
    }

    .jabatan-multiselect-panel.open {
      display: block;
    }

    .jabatan-multiselect-actions {
      padding: 7px 12px;
      border-bottom: 1px solid #e9ecef;
      position: sticky;
      top: 0;
      background: #f8f9fa;
    }

    .jabatan-multiselect-actions a {
      color: #0891b2;
      font-size: 12px;
      text-decoration: none;
    }

    .jabatan-multiselect-actions a:hover {
      text-decoration: underline;
    }

    .jabatan-checkbox-item {
      padding: 7px 12px;
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      margin: 0;
      font-weight: 400;
      font-size: 13px;
    }

    .jabatan-checkbox-item:hover {
      background: #f8f9fa;
    }

    .jabatan-checkbox-item input[type="checkbox"] {
      cursor: pointer;
    }

    /* ── Filter Card ───────────────────────────── */
    .filter-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
    }

    .btn-tampilkan {
      background: #1a1a2e;
      color: #fff;
      border: none;
      border-radius: 7px;
      font-size: 13px;
      font-weight: 600;
      padding: 5px 14px;
      transition: background .15s;
    }

    .btn-tampilkan:hover {
      background: #2d2d4e;
      color: #fff;
    }

    .btn-reset-filter {
      background: #f1f3f5;
      color: #495057;
      border: none;
      border-radius: 7px;
      font-size: 13px;
      padding: 5px 10px;
      transition: background .15s;
    }

    .btn-reset-filter:hover {
      background: #e2e6ea;
    }

    /* ── Main Card ─────────────────────────────── */
    .ip-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, .07);
    }

    .ip-card .card-header {
      background: #fff;
      border-bottom: 2px solid #f1f3f5;
      border-radius: 12px 12px 0 0;
      padding: 14px 20px;
    }

    .ip-card .card-title {
      font-size: 15px;
      font-weight: 700;
      color: #1e293b;
    }

    .btn-laporan {
      background: #f1f5f9;
      color: #334155;
      border: 1px solid #e2e8f0;
      border-radius: 7px;
      font-size: 12px;
      font-weight: 600;
      padding: 5px 12px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      text-decoration: none;
      transition: background .15s;
    }

    .btn-laporan:hover {
      background: #e2e8f0;
      color: #1e293b;
      text-decoration: none;
    }

    .btn-sync {
      background: #fef3c7;
      color: #92400e;
      border: 1px solid #fde68a;
      border-radius: 7px;
      font-size: 12px;
      font-weight: 600;
      padding: 5px 12px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: background .15s;
    }

    .btn-sync:hover {
      background: #fde68a;
    }

    .btn-add-ip {
      background: #1a1a2e;
      color: #fff;
      border: none;
      border-radius: 7px;
      font-size: 12px;
      font-weight: 600;
      padding: 5px 14px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: background .15s;
    }

    .btn-add-ip:hover {
      background: #2d2d4e;
    }

    /* ── Summary Chips ─────────────────────────── */
    .summary-chip {
      border-radius: 10px;
      padding: 10px 16px;
      text-align: center;
    }

    .summary-chip .chip-label {
      font-size: 11px;
      color: #64748b;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .4px;
    }

    .summary-chip .chip-val {
      font-size: 20px;
      font-weight: 700;
      color: #1e293b;
      margin-top: 2px;
    }

    .chip-total {
      background: #f0f9ff;
      border-left: 4px solid #0891b2;
    }

    .chip-potongan {
      background: #fff5f5;
      border-left: 4px solid #dc2626;
    }

    .chip-potongan .chip-val {
      color: #dc2626;
    }

    /* ── Table ─────────────────────────────────── */
    #datatable thead tr th {
      background: #1a1a2e;
      color: rgba(255, 255, 255, .85);
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .6px;
      border: none;
      padding: 11px 14px;
      white-space: nowrap;
    }

    #datatable tbody tr:nth-child(even) td {
      background: #fafaf8;
    }

    #datatable tbody tr:hover td {
      background: #fff5f5;
    }

    #datatable tbody td {
      font-size: 13px;
      color: #1e293b;
      padding: 9px 14px;
      border-bottom: 1px solid #f1f3f5;
      vertical-align: middle;
    }

    .td-nama {
      font-weight: 700;
      color: #1e293b;
      font-size: 13px;
    }

    .td-sub {
      color: #64748b;
      font-size: 11px;
    }

    .td-nominal {
      font-weight: 700;
      color: #dc2626;
    }

    .color-badge {
      display: inline-block;
      padding: 3px 11px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
    }

    .aksi-grup {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
    }

    .aksi-btn {
      width: 30px;
      height: 30px;
      border: none;
      border-radius: 7px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      cursor: pointer;
      transition: opacity .15s, transform .1s;
    }

    .aksi-btn:hover {
      opacity: .82;
      transform: scale(1.08);
    }

    .aksi-edit {
      background: #fef3c7;
      color: #b45309;
    }

    .aksi-hapus {
      background: #fee2e2;
      color: #b91c1c;
    }

    .table-responsive {
      width: 100%;
      overflow-x: auto;
    }

    #datatable {
      width: 100% !important;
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

          <!-- Page Title -->
          <div class="row">
            <div class="col-12">
              <div class="page-title-box d-flex align-items-center justify-content-between">
                <div>
                  <h4 class="mb-0 font-size-18">Input Potongan Poin</h4>
                  <p class="mb-0 text-muted">Catat pelanggaran dan potongan poin karyawan</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo base_url('Back_Pelanggaran'); ?>">Pelanggaran</a></li>
                    <li class="breadcrumb-item active">Input Potongan Poin</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <!-- Filter -->
          <div class="row">
            <div class="col-12">
              <div class="card filter-card">
                <div class="card-body py-3">
                  <div class="row g-2 align-items-end">
                    <div class="col-sm-2 col-6">
                      <label class="form-label mb-1 small fw-semibold">Dari Tanggal</label>
                      <input type="date" id="fTglAwal" class="form-control form-control-sm" value="<?php echo date('Y-m-01'); ?>">
                    </div>
                    <div class="col-sm-2 col-6">
                      <label class="form-label mb-1 small fw-semibold">Sampai Tanggal</label>
                      <input type="date" id="fTglAkhir" class="form-control form-control-sm" value="<?php echo date('Y-m-t'); ?>">
                    </div>
                    <div class="col-sm-3 col-12">
                      <label class="form-label mb-1 small">Jabatan</label>
                      <div class="jabatan-multiselect-wrapper" id="jabatanMultiselectWrapper">
                        <div class="jabatan-multiselect-trigger" id="jabatanMultiselectTrigger">
                          <span id="jabatanTriggerLabel">- Semua Jabatan -</span>
                          <i class="bx bx-chevron-down" id="jabatanChevron"></i>
                        </div>
                        <div class="jabatan-multiselect-panel" id="jabatanMultiselectPanel">
                          <div class="jabatan-multiselect-actions">
                            <a href="#" id="jabatanSelectAll">Pilih Semua</a> |
                            <a href="#" id="jabatanClearAll">Hapus Semua</a>
                          </div>
                          <div id="jabatanCheckboxList">
                            <div class="p-2 text-muted small">Memuat...</div>
                          </div>
                        </div>
                      </div>
                      <input type="hidden" id="filterJabatan" value="">
                    </div>
                    <div class="col-sm-3 col-12">
                      <label class="form-label mb-1 small fw-semibold">Karyawan</label>
                      <select id="fKaryawan" class="form-control form-control-sm">
                        <option value="">Semua Karyawan</option>
                      </select>
                    </div>
                    <div class="col-sm-2 col-12 d-flex gap-1">
                      <button class="btn-tampilkan flex-fill" onclick="load_data()">
                        <i class="bx bx-search"></i> Tampilkan
                      </button>
                      <button class="btn-reset-filter" onclick="reset_filter()" title="Reset Filter">
                        <i class="bx bx-refresh"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Main Card -->
          <div class="row">
            <div class="col-12">
              <div class="card ip-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h4 class="card-title mb-0">Data Pelanggaran Karyawan</h4>
                  <div class="d-flex gap-2 flex-wrap">
                    <a href="<?php echo base_url('Back_Pelanggaran'); ?>" class="btn-laporan">
                      <i class="bx bx-bar-chart-alt-2"></i>Laporan Bulanan
                    </a>
                    <button class="btn-sync" onclick="sync_telat()" id="btnSyncTelat" title="Import keterlambatan dari laporan absensi bulan ini">
                      <i class="bx bx-sync"></i>Sync Telat dari Absensi
                    </button>
                    <button class="btn-add-ip" onclick="tambah_data()">
                      <i class="ri-add-circle-line"></i>Tambah
                    </button>
                  </div>
                </div>
                <div class="card-body">
                  <!-- Summary row -->
                  <div id="summaryRow" class="row mb-3 d-none">
                    <div class="col-sm-4 col-6 mb-2">
                      <div class="summary-chip chip-total">
                        <div class="chip-label">Total Pelanggaran</div>
                        <div class="chip-val" id="sumTotal">0</div>
                      </div>
                    </div>
                    <div class="col-sm-4 col-6 mb-2">
                      <div class="summary-chip chip-potongan">
                        <div class="chip-label">Total Potongan</div>
                        <div class="chip-val" id="sumNominal">Rp 0</div>
                      </div>
                    </div>
                  </div>
                  <div class="table-responsive">
                    <table id="datatable" class="table align-middle w-100">
                      <thead>
                        <tr>
                          <th class="text-center" style="width:45px;">No</th>
                          <th>Karyawan</th>
                          <th style="width:130px;">Jabatan</th>
                          <th class="text-center" style="width:130px;">Pelanggaran</th>
                          <th class="text-end" style="width:150px;">Total Potongan</th>
                          <th class="text-center" style="width:100px;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="show_data_pelanggaran"></tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <?php $this->load->view('back/pelanggaran/V_Input_Pelanggaran_form'); ?>

          <!-- Modal Detail Pelanggaran Per Karyawan -->
          <div class="modal fade" id="modal-detail-pelanggaran" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
              <div class="modal-content">
                <div class="modal-header" style="background:#1a1a2e;">
                  <div>
                    <h5 class="modal-title text-white mb-0" id="detailKaryawanNama">Detail Pelanggaran</h5>
                    <small class="text-white-50" id="detailKaryawanInfo"></small>
                  </div>
                  <button type="button" class="close text-white" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body p-0">
                  <div class="px-3 py-2 bg-light border-bottom d-flex align-items-center justify-content-between">
                    <span class="text-muted small">Log pelanggaran karyawan pada periode yang dipilih</span>
                    <button class="btn btn-sm btn-danger" id="btnTambahDariDetail" onclick="tambah_dari_detail()">
                      <i class="ri-add-line me-1"></i>Tambah Pelanggaran
                    </button>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-hover mb-0" style="font-size:13px;">
                      <thead>
                        <tr>
                          <th class="text-center" style="background:#f8faff;color:#374151;font-size:11px;font-weight:700;text-transform:uppercase;padding:9px 12px;width:40px;border-bottom:2px solid #e5e7eb;border-top:none;">No</th>
                          <th style="background:#f8faff;color:#374151;font-size:11px;font-weight:700;text-transform:uppercase;padding:9px 12px;width:110px;border-bottom:2px solid #e5e7eb;border-top:none;">Tanggal</th>
                          <th style="background:#f8faff;color:#374151;font-size:11px;font-weight:700;text-transform:uppercase;padding:9px 12px;border-bottom:2px solid #e5e7eb;border-top:none;">Kategori</th>
                          <th style="background:#f8faff;color:#374151;font-size:11px;font-weight:700;text-transform:uppercase;padding:9px 12px;border-bottom:2px solid #e5e7eb;border-top:none;">Keterangan</th>
                          <th class="text-end" style="background:#f8faff;color:#374151;font-size:11px;font-weight:700;text-transform:uppercase;padding:9px 12px;width:120px;border-bottom:2px solid #e5e7eb;border-top:none;">Nominal</th>
                          <th class="text-center" style="background:#f8faff;color:#374151;font-size:11px;font-weight:700;text-transform:uppercase;padding:9px 12px;width:80px;border-bottom:2px solid #e5e7eb;border-top:none;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="tbodyDetail"></tbody>
                    </table>
                  </div>
                </div>
                <div class="modal-footer bg-light d-flex justify-content-between">
                  <span class="text-muted small">
                    Total: <strong id="detailTotal">0</strong> pelanggaran &nbsp;&middot;&nbsp;
                    Potongan: <strong class="text-danger" id="detailNominalTotal">Rp 0</strong>
                  </span>
                  <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
      <?php $this->load->view('back_partial/footer'); ?>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>
  <script src="<?php echo base_url('assets_back/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>

  <?php $this->load->view('back/pelanggaran/V_Input_Pelanggaran_js'); ?>
</body>

</html>