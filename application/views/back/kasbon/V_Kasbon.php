<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    /* ── Card ──────────────────────────────────── */
    .kasbon-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 4px 16px rgba(0, 0, 0, .06);
    }

    .kasbon-card .card-header {
      background: #fff;
      border-bottom: 2px solid #f1f5f9;
      border-radius: 12px 12px 0 0;
      padding: 14px 20px;
    }

    .kasbon-card .card-header h4 {
      font-size: 15px;
      font-weight: 700;
      color: #1e293b;
      margin: 0;
    }

    /* ── Header action buttons ──────────────────── */
    .btn-kas {
      font-size: 12px;
      font-weight: 600;
      padding: 7px 14px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: background .15s, transform .1s;
      text-decoration: none;
      border: none;
      cursor: pointer;
    }

    .btn-kas:active {
      transform: scale(.97);
    }

    .btn-kas-refresh {
      background: #4f46e5;
      color: #fff;
    }

    .btn-kas-refresh:hover {
      background: #4338ca;
      color: #fff;
    }

    .btn-kas-tambah {
      background: #16a34a;
      color: #fff;
    }

    .btn-kas-tambah:hover {
      background: #15803d;
      color: #fff;
    }

    .btn-kas-laporan {
      background: #d97706;
      color: #fff;
    }

    .btn-kas-laporan:hover {
      background: #b45309;
      color: #fff;
    }

    .btn-kas-print {
      background: #0f172a;
      color: #fff;
    }

    .btn-kas-print:hover {
      background: #334155;
      color: #fff;
    }

    .hdr-actions {
      display: flex;
      gap: 6px;
      flex-wrap: wrap;
    }

    /* ── Table ──────────────────────────────────── */
    #tbl-kasbon thead tr th {
      background: #1e293b;
      color: #cbd5e1;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .6px;
      border: none;
      padding: 10px 12px;
      white-space: nowrap;
    }

    #tbl-kasbon thead tr th:first-child {
      border-radius: 8px 0 0 0;
    }

    #tbl-kasbon thead tr th:last-child {
      border-radius: 0 8px 0 0;
    }

    #tbl-kasbon tbody tr {
      transition: background .1s;
    }

    #tbl-kasbon tbody tr:hover td {
      background: #f8faff;
    }

    #tbl-kasbon tbody td {
      vertical-align: middle;
      border-color: #f1f5f9;
      padding: 10px 12px;
      font-size: 13px;
      color: #374151;
    }

    /* ── Name cell ──────────────────────────────── */
    .nama-kasbon {
      font-weight: 700;
      font-size: 13px;
      color: #111827;
      line-height: 1.3;
    }

    .jabatan-kasbon {
      font-size: 11px;
      color: #6b7280;
      margin-top: 1px;
    }

    /* ── Status badges ──────────────────────────── */
    .badge-aktif-soft {
      background: #e0f2fe;
      color: #0277bd;
      font-size: 10px;
      font-weight: 700;
      padding: 3px 9px;
      border-radius: 6px;
    }

    .badge-final-soft {
      background: #dcfce7;
      color: #166534;
      font-size: 10px;
      font-weight: 700;
      padding: 3px 9px;
      border-radius: 6px;
    }

    /* ── Action icon buttons ────────────────────── */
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

    .aksi-btn:hover {
      filter: brightness(.9);
      transform: scale(1.1);
    }

    .aksi-tambah {
      background: #e0e7ff;
      color: #4338ca;
    }

    .aksi-bayar {
      background: #dcfce7;
      color: #16a34a;
    }

    .aksi-detail {
      background: #e0f2fe;
      color: #0284c7;
    }

    .aksi-hapus {
      background: #fee2e2;
      color: #dc2626;
    }

    .aksi-grup {
      display: flex;
      gap: 4px;
      justify-content: center;
    }

    /* ── Jabatan multiselect ────────────────────── */
    .jabatan-multiselect-wrapper {
      position: relative;
    }

    /* Paksa select2 di filter kasbon respek lebar container */
    #filterKaryawan+.select2-container,
    .select2-container--default {
      max-width: 210px;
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
      font-size: 13px;
      min-height: 31px;
      user-select: none;
    }

    .jabatan-multiselect-trigger.active {
      border-color: #667eea;
      box-shadow: 0 0 0 .15rem rgba(102, 126, 234, .2);
    }

    .jabatan-trigger-count {
      display: inline-block;
      background: #667eea;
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
      z-index: 1050;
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
      color: #667eea;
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

    /* ── Filter tabs ────────────────────────────── */
    .filter-tabs {
      display: flex;
      gap: 6px;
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

    /* ── Summary cards ──────────────────────────── */
    .card-summary {
      border-left: 4px solid;
      border-radius: 8px;
    }

    .card-summary.piutang {
      border-color: #ef4444;
    }

    .card-summary.aktif {
      border-color: #f59e0b;
    }

    .card-summary.lunas {
      border-color: #22c55e;
    }

    /* ── Cicilan badge ──────────────────────────── */
    .cicilan-badge {
      background: #fff9c4;
      color: #f57f17;
      border: 1px solid #fff176;
      border-radius: 4px;
      font-size: 10px;
      padding: 1px 6px;
      font-weight: 700;
    }

    /* Modal Detail Kasbon */
    .detail-timeline-item {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      padding: 14px 0;
      border-bottom: 1px solid #f1f5f9;
    }

    .detail-timeline-item:last-child {
      border-bottom: none;
    }

    .detail-icon {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      font-size: 17px;
    }

    .detail-icon.income {
      background: #dcfce7;
      color: #16a34a;
    }

    .detail-icon.outcome {
      background: #ede9fe;
      color: #7c3aed;
    }

    .detail-info {
      flex: 1;
      min-width: 0;
    }

    .detail-info .title {
      font-size: 14px;
      font-weight: 600;
      color: #1e293b;
    }

    .detail-info .sub {
      font-size: 12px;
      color: #64748b;
      margin-top: 1px;
    }

    .detail-info .date {
      font-size: 11px;
      color: #94a3b8;
      margin-top: 5px;
      display: flex;
      align-items: center;
      gap: 4px;
    }

    .detail-amount {
      font-size: 15px;
      font-weight: 700;
      white-space: nowrap;
    }

    .detail-amount.plus {
      color: #16a34a;
    }

    .detail-amount.minus {
      color: #ef4444;
    }

    /* Select2 agar sesuai ukuran form-select-sm */
    .select2-container .select2-selection--single {
      height: 31px !important;
      border: 1px solid #ced4da;
      border-radius: 4px;
    }

    .select2-container .select2-selection--single .select2-selection__rendered {
      line-height: 29px !important;
      font-size: 13px;
      padding-left: 8px;
    }

    .select2-container .select2-selection--single .select2-selection__arrow {
      height: 29px !important;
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

          <!-- Breadcrumb -->
          <div class="row">
            <div class="col-12">
              <div class="page-title-box d-flex align-items-center justify-content-between">
                <div>
                  <h4 class="mb-0 font-size-18">Kasbon Karyawan</h4>
                  <p class="mb-0 text-muted">Kelola pinjaman & cicilan karyawan</p>
                </div>
                <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                  <li class="breadcrumb-item active">Kasbon</li>
                </ol>
              </div>
            </div>
          </div>

          <!-- Summary Cards -->
          <div class="row mb-3" id="wrap-summary">
            <div class="col-md-4 col-6 mb-2">
              <div class="card card-summary piutang mb-0 p-3">
                <div class="text-muted small">Total Piutang Aktif</div>
                <div class="fw-bold fs-5 text-danger" id="val-piutang">—</div>
              </div>
            </div>
            <div class="col-md-4 col-6 mb-2">
              <div class="card card-summary aktif mb-0 p-3">
                <div class="text-muted small">Kasbon Aktif</div>
                <div class="fw-bold fs-5 text-warning" id="val-aktif">—</div>
              </div>
            </div>
            <div class="col-md-4 col-6 mb-2">
              <div class="card card-summary lunas mb-0 p-3">
                <div class="text-muted small">Kasbon Lunas</div>
                <div class="fw-bold fs-5 text-success" id="val-lunas">—</div>
              </div>
            </div>
          </div>

          <!-- Kasbon Card -->
          <div class="row">
            <div class="col-12">
              <div class="card kasbon-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h4>Daftar Kasbon Karyawan</h4>
                  <div class="hdr-actions">
                    <button class="btn-kas btn-kas-refresh" onclick="load_data()"><i class="bx bx-refresh"></i>Refresh</button>
                    <button class="btn-kas btn-kas-tambah" onclick="tambah_kasbon()"><i class="bx bx-plus-circle"></i>Tambah Kasbon</button>
                    <button class="btn-kas btn-kas-print" onclick="cetak_kasbon()"><i class="bx bx-printer"></i>Print PDF</button>
                  </div>
                </div>
                <div class="card-body">
                  <!-- Hidden status filter (diupdate oleh filter tabs) -->
                  <input type="hidden" id="filterStatus" value="">

                  <!-- Filter row: tabs kiri, filter kanan -->
                  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div class="filter-tabs">
                      <button class="filter-tab active" onclick="setKasbonFilter('', this)">Semua</button>
                      <button class="filter-tab" onclick="setKasbonFilter('aktif', this)">Aktif</button>
                      <button class="filter-tab" onclick="setKasbonFilter('lunas', this)">Lunas</button>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                      <!-- Filter Jabatan -->
                      <div style="width:190px;flex-shrink:0">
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
                      <!-- Filter Karyawan -->
                      <div style="width:210px;flex-shrink:0">
                        <select id="filterKaryawan" class="form-select form-select-sm" style="width:210px!important">
                          <option value="">-- Semua Karyawan --</option>
                        </select>
                      </div>
                      <!-- Tombol -->
                      <button class="btn btn-primary btn-sm px-3" onclick="load_data()" style="height:31px;font-size:13px;font-weight:600;white-space:nowrap;flex-shrink:0">
                        <i class="bx bx-search me-1"></i>Cari
                      </button>
                      <button class="btn btn-outline-secondary btn-sm px-2" onclick="resetFilter()" style="height:31px;font-size:13px;flex-shrink:0" title="Reset">
                        <i class="bx bx-reset"></i>
                      </button>
                    </div>
                  </div>

                  <div class="table-responsive">
                    <table class="table table-hover align-middle" id="tbl-kasbon">
                      <thead>
                        <tr>
                          <th width="36" class="text-center">
                            <input type="checkbox" id="chk-all" title="Pilih Semua">
                          </th>
                          <th width="40" class="text-center">No</th>
                          <th>Nama Karyawan</th>
                          <th>Tgl Pengajuan</th>
                          <th>Total Kasbon</th>
                          <th>Total Pembayaran</th>
                          <th>Sisa Kasbon</th>
                          <th class="text-center">Status</th>
                          <th class="text-center" width="140">Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="tbody-kasbon">
                        <tr>
                          <td colspan="9" class="text-center text-muted py-4">Memuat data...</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php $this->load->view('back_partial/footer'); ?>
    </div>
  </div>

  <!-- Modal Detail Kasbon -->
  <div class="modal fade" id="modalDetailKasbon" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:480px">
      <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 12px 40px rgba(0,0,0,.18)">
        <!-- Header -->
        <div style="padding:20px 22px 0">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="fw-bold" id="mdNama" style="font-size:18px;color:#111827">—</div>
              <div id="mdJabatan" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#0891b2;margin-top:2px"></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" style="margin-top:2px"></button>
          </div>

          <!-- Stats row -->
          <div class="d-flex border rounded-3 overflow-hidden mt-3 mb-3" style="font-size:12px">
            <div class="flex-fill text-center py-3 px-2" style="border-right:1px solid #e2e8f0">
              <div style="color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.5px;font-size:10px">Total Kasbon</div>
              <div class="fw-bold mt-1" id="mdTotalKasbon" style="color:#16a34a;font-size:14px">Rp 0</div>
            </div>
            <div class="flex-fill text-center py-3 px-2" style="border-right:1px solid #e2e8f0">
              <div style="color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.5px;font-size:10px">Total Bayar</div>
              <div class="fw-bold mt-1" id="mdTotalBayar" style="color:#ef4444;font-size:14px">Rp 0</div>
            </div>
            <div class="flex-fill text-center py-3 px-2">
              <div style="color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.5px;font-size:10px">Sisa Kasbon</div>
              <div class="fw-bold mt-1" id="mdSisa" style="color:#0891b2;font-size:14px">Rp 0</div>
            </div>
          </div>
        </div>

        <!-- Timeline (scrollable) -->
        <div id="mdTimeline" style="padding:0 22px;max-height:320px;overflow-y:auto;overflow-x:hidden">
          <div class="text-center text-muted py-5"><i class="bx bx-loader bx-spin" style="font-size:28px"></i></div>
        </div>

        <!-- Footer -->
        <div style="padding:14px 22px;border-top:1px solid #f1f5f9">
          <button type="button" class="btn w-100 fw-bold" data-bs-dismiss="modal" style="background:#1e293b;color:#fff;border-radius:8px;font-size:13px;padding:9px">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Tambah Kasbon -->
  <div class="modal fade" id="modalTambahKasbon" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
      <div class="modal-content" style="border-radius:12px;overflow:hidden;border:none">
        <div class="modal-header" style="background:#4f46e5;color:#fff;padding:16px 20px">
          <div class="d-flex align-items-center gap-2">
            <div style="width:28px;height:28px;background:rgba(255,255,255,.2);border-radius:6px;display:flex;align-items:center;justify-content:center">
              <i class="bx bx-plus-circle" style="font-size:16px"></i>
            </div>
            <h6 class="modal-title mb-0 fw-bold" id="modalTambahLabel">Tambah Kasbon</h6>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" style="padding:20px">
          <input type="hidden" id="tk-id-karyawan">

          <div class="mb-3">
            <label class="form-label" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:#64748b">Tanggal Kasbon <span class="text-danger">*</span></label>
            <input type="date" id="tk-tanggal" class="form-control" style="border-color:#e2e8f0;border-radius:8px">
          </div>

          <div class="mb-3">
            <label class="form-label" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:#64748b">Nominal (Rp) <span class="text-danger">*</span></label>
            <input type="text" id="tk-nominal-display" class="form-control form-control-lg" placeholder="Rp 0" autocomplete="off" style="font-size:20px;font-weight:700;border-color:#e2e8f0;border-radius:8px">
            <input type="hidden" id="tk-nominal">
          </div>

          <div class="mb-1">
            <label class="form-label" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:#64748b">Keterangan</label>
            <textarea id="tk-keterangan" class="form-control" rows="2" placeholder="Contoh: Keperluan biaya berobat" style="border-color:#e2e8f0;border-radius:8px;font-size:13px"></textarea>
          </div>
        </div>
        <div class="modal-footer" style="padding:14px 20px;gap:10px;border-top:1px solid #f1f5f9">
          <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal" style="border-radius:8px">Batal</button>
          <button type="button" class="btn fw-bold flex-fill" onclick="simpan_kasbon_modal()" style="background:#4f46e5;color:#fff;border-color:#4f46e5;border-radius:8px">Simpan Kasbon</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Bayar Kasbon -->
  <div class="modal fade" id="modalBayarKasbon" tabindex="-1" aria-labelledby="modalBayarLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
      <div class="modal-content" style="border-radius:12px;overflow:hidden;border:none">
        <div class="modal-header" style="background:#16a34a;color:#fff;padding:16px 20px">
          <div class="d-flex align-items-center gap-2">
            <div style="width:28px;height:28px;background:rgba(255,255,255,.2);border-radius:6px;display:flex;align-items:center;justify-content:center">
              <i class="bx bx-dollar-circle" style="font-size:16px"></i>
            </div>
            <h6 class="modal-title mb-0 fw-bold" id="modalBayarLabel">Cicilan ke-?</h6>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" style="padding:20px">
          <input type="hidden" id="mb-id-kasbon">
          <input type="hidden" id="mb-id-karyawan">

          <div class="mb-3">
            <label class="form-label" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:#64748b">Nominal (Rp)</label>
            <input type="text" id="mb-nominal" class="form-control form-control-lg" placeholder="0" style="font-size:20px;font-weight:700;border-color:#e2e8f0;border-radius:8px">
          </div>

          <div class="mb-1">
            <label class="form-label" style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:#64748b">Keterangan / Catatan</label>
            <textarea id="mb-catatan" class="form-control" rows="3" placeholder="Contoh: Bayar via transfer BCA" style="border-color:#e2e8f0;border-radius:8px;font-size:13px"></textarea>
          </div>
        </div>
        <div class="modal-footer" style="padding:14px 20px;gap:10px;border-top:1px solid #f1f5f9">
          <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal" style="border-radius:8px">Batal</button>
          <button type="button" class="btn btn-success flex-fill fw-bold" onclick="proses_bayar_modal()" style="background:#16a34a;border-color:#16a34a;border-radius:8px">Simpan Pembayaran</button>
        </div>
      </div>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>
  <?php $this->load->view('back/kasbon/V_Kasbon_js'); ?>
</body>

</html>