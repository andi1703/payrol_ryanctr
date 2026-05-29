<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta'); ?>
  <?php $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <!-- Select2 for Searchable Dropdown -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
  <style>
    /* ── Filter inline (inside table-container) ──────────── */
    #filterSection {
      background: #f8fafc;
      border-radius: 8px;
      border: 1px solid #e8ecf0;
      padding: 12px 16px;
      margin-bottom: 16px;
    }

    #filterSection .form-label {
      font-size: 11px;
      font-weight: 700;
      color: #374151;
      margin-bottom: 3px;
      display: block;
      text-transform: uppercase;
      letter-spacing: .4px;
    }

    #filterSection .form-label i {
      color: #0891b2;
    }

    #filterSection .form-control,
    #filterSection .form-select,
    #filterSection .input-group-text {
      border: 1.5px solid #e2e8f0;
      border-radius: 6px;
      font-size: 13px;
      background: #fff;
      color: #1e293b;
      height: 34px;
      padding: 4px 10px;
    }

    #filterSection .form-control:focus,
    #filterSection .form-select:focus {
      border-color: #0891b2;
      box-shadow: 0 0 0 2px rgba(8, 145, 178, .15);
      outline: none;
    }

    #filterSection .input-group .form-control {
      border-right: none;
      border-radius: 6px 0 0 6px;
    }

    #filterSection .input-group-text {
      border-left: none;
      border-radius: 0 6px 6px 0;
      background: #f1f5f9;
      color: #64748b;
      padding: 4px 9px;
    }

    /* ── Select2 ────────────────────────────────── */
    .select2-container--default .select2-selection--single {
      border: 1.5px solid #e2e8f0;
      border-radius: 6px;
      height: 34px;
      padding: 2px 10px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
      line-height: 28px;
      color: #1e293b;
      font-size: 13px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 32px;
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
      border-color: #0891b2;
      box-shadow: 0 0 0 2px rgba(8, 145, 178, .15);
    }

    .select2-dropdown {
      border: 1.5px solid #e2e8f0;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
    }

    .select2-search--dropdown .select2-search__field {
      border: 1.5px solid #e2e8f0;
      border-radius: 5px;
      padding: 6px 10px;
      font-size: 13px;
    }

    .select2-results__option {
      padding: 8px 12px;
      font-size: 13px;
    }

    .select2-results__option--highlighted {
      background-color: #0891b2 !important;
    }

    .select2-container {
      width: 100% !important;
    }

    /* ── Jabatan multiselect ───────────────────────── */
    .jabatan-multiselect-wrapper {
      position: relative;
    }

    .jabatan-multiselect-trigger {
      cursor: pointer;
      border: 1.5px solid #e2e8f0;
      border-radius: 6px;
      padding: 4px 10px;
      font-size: 13px;
      background: #fff;
      user-select: none;
      display: flex;
      justify-content: space-between;
      align-items: center;
      min-height: 34px;
      color: #1e293b;
      transition: border-color .15s;
    }

    .jabatan-multiselect-trigger:hover,
    .jabatan-multiselect-trigger.active {
      border-color: #0891b2;
      box-shadow: 0 0 0 2px rgba(8, 145, 178, .15);
    }

    .jabatan-multiselect-panel {
      display: none;
      position: absolute;
      z-index: 9999;
      top: calc(100% + 2px);
      left: 0;
      right: 0;
      background: #fff;
      border: 1.5px solid #e2e8f0;
      border-radius: 8px;
      box-shadow: 0 6px 16px rgba(0, 0, 0, .12);
      max-height: 220px;
      overflow-y: auto;
    }

    .jabatan-multiselect-panel.open {
      display: block;
    }

    .jabatan-multiselect-actions {
      padding: 6px 12px;
      border-bottom: 1px solid #f1f5f9;
      background: #f8fafc;
      font-size: 12px;
      position: sticky;
      top: 0;
      z-index: 1;
    }

    .jabatan-multiselect-actions a {
      color: #0891b2;
      text-decoration: none;
      font-weight: 700;
    }

    .jabatan-multiselect-actions a:hover {
      text-decoration: underline;
    }

    .jabatan-checkbox-item {
      padding: 6px 12px;
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      font-size: 13px;
      transition: background .1s;
    }

    .jabatan-checkbox-item:hover {
      background: #f0fdfb;
    }

    .jabatan-checkbox-item input[type="checkbox"] {
      cursor: pointer;
      accent-color: #0891b2;
      width: 14px;
      height: 14px;
      flex-shrink: 0;
    }

    .jabatan-trigger-text {
      flex: 1;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .jabatan-trigger-count {
      background: #0891b2;
      color: #fff;
      border-radius: 10px;
      padding: 1px 6px;
      font-size: 11px;
      font-weight: 700;
      margin-left: 5px;
      flex-shrink: 0;
    }

    /* ── Filter tombol aksi ─────────────────────────── */
    .btn-filter-tampilkan {
      background: #1a1a2e;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 12px;
      font-weight: 700;
      padding: 5px 16px;
      height: 34px;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      cursor: pointer;
      white-space: nowrap;
      transition: background .15s;
    }

    .btn-filter-tampilkan:hover {
      background: #2d2d4e;
    }

    .btn-filter-reset {
      background: #64748b;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 12px;
      font-weight: 700;
      padding: 5px 14px;
      height: 34px;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      cursor: pointer;
      white-space: nowrap;
      transition: background .15s;
    }

    .btn-filter-reset:hover {
      background: #475569;
    }

    .btn-filter-excel {
      background: #059669;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 12px;
      font-weight: 700;
      padding: 5px 14px;
      height: 34px;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      cursor: pointer;
      white-space: nowrap;
      transition: background .15s;
    }

    .btn-filter-excel:hover {
      background: #047857;
    }

    /* ── Nav Tabs ────────────────────────────────── */
    .nav-tabs {
      border-bottom: 2px solid #e2e8f0;
      margin-bottom: 16px;
    }

    .nav-tabs .nav-link {
      cursor: pointer;
      border: none;
      border-bottom: 3px solid transparent;
      border-radius: 0;
      padding: 8px 18px;
      font-size: 13px;
      font-weight: 600;
      color: #64748b;
      background: none;
      transition: all .15s;
    }

    .nav-tabs .nav-link:hover {
      color: #0891b2;
      background: none;
      border-bottom-color: #bae6fd;
    }

    .nav-tabs .nav-link.active {
      color: #0891b2;
      background: none;
      border-bottom: 3px solid #0891b2;
      font-weight: 700;
    }

    .nav-tabs .nav-link .badge {
      font-size: 10px;
      padding: 2px 6px;
      vertical-align: middle;
    }

    .tab-content>.tab-pane {
      display: none;
    }

    .tab-content>.active {
      display: block;
    }

    /* ── Table container ───────────────────────────── */
    .table-container {
      background: #fff;
      border-radius: 12px;
      padding: 20px 22px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, .07);
      border: none;
      position: relative;
    }

    .table-container:fullscreen,
    .table-container:-webkit-full-screen,
    .table-container:-moz-full-screen {
      background: #fff;
      border-radius: 0;
      padding: 16px 20px;
      overflow-y: auto;
      box-shadow: none;
    }

    .table-container:fullscreen .table-responsive,
    .table-container:-webkit-full-screen .table-responsive,
    .table-container:-moz-full-screen .table-responsive {
      max-height: calc(100vh - 260px);
    }

    /* ── Pivot Table ──────────────────────────────── */
    #tableAbsensiHarian,
    #tableAbsensiBulanan {
      font-size: 11px;
      border: 2px solid #dee2e6 !important;
    }

    #tableAbsensiHarian thead th,
    #tableAbsensiBulanan thead th {
      font-size: 10px;
      padding: 8px 6px;
      vertical-align: middle;
      text-align: center;
      white-space: nowrap;
      border: 1px solid #dee2e6 !important;
      font-weight: 700;
    }

    #tableAbsensiHarian tbody td,
    #tableAbsensiBulanan tbody td {
      padding: 7px 6px;
      border: 1px solid #dee2e6 !important;
    }

    .table-responsive {
      overflow-x: auto;
      overflow-y: auto;
      max-height: 70vh;
      -webkit-overflow-scrolling: touch;
    }

    #tableAbsensiHarian thead th,
    #tableAbsensiBulanan thead th {
      position: sticky;
      top: 0;
      z-index: 4;
      background: #1a1a2e;
      /* fallback sebelum JS */
    }

    /* Pastikan sticky th selalu punya background agar data di bawahnya tertutup */
    #tableAbsensiHarian thead th[style],
    #tableAbsensiBulanan thead th[style] {
      background: inherit;
    }

    #tableAbsensiHarian thead th[style*="left:0"],
    #tableAbsensiHarian thead th[style*="left:34px"],
    #tableAbsensiBulanan thead th[style*="left:0"],
    #tableAbsensiBulanan thead th[style*="left:34px"] {
      z-index: 20 !important;
    }

    #tableAbsensiHarian thead th[style*="position: sticky"],
    #tableAbsensiBulanan thead th[style*="position: sticky"],
    #tableAbsensiHarian tbody td[style*="position: sticky"],
    #tableAbsensiBulanan tbody td[style*="position: sticky"] {
      box-shadow: 2px 0 4px rgba(0, 0, 0, .08);
    }

    /* Kolom sticky kiri di tbody harus punya background agar tidak transparan */
    #tableAbsensiHarian tbody td[style*="position: sticky"],
    #tableAbsensiBulanan tbody td[style*="position: sticky"] {
      background: #fff;
    }

    #tableAbsensiHarian tbody tr:nth-child(even) td[style*="position: sticky"],
    #tableAbsensiBulanan tbody tr:nth-child(even) td[style*="position: sticky"] {
      background: #f8f9fa;
    }

    #tableAbsensiHarian tbody tr:hover td[style*="position: sticky"],
    #tableAbsensiBulanan tbody tr:hover td[style*="position: sticky"] {
      background: #f0fdfb;
    }

    #tableAbsensiHarian tbody tr:nth-child(even) td,
    #tableAbsensiBulanan tbody tr:nth-child(even) td {
      background-color: #f8f9fa;
    }

    #tableAbsensiHarian tbody tr:hover td,
    #tableAbsensiBulanan tbody tr:hover td {
      background-color: #f0fdfb;
    }

    .bg-info {
      background-color: #0891b2 !important;
      color: #fff !important;
    }

    .bg-secondary {
      background-color: #475569 !important;
      color: #fff !important;
    }

    .bg-success {
      background-color: #059669 !important;
      color: #fff !important;
    }

    .bg-warning {
      background-color: #d97706 !important;
      color: #fff !important;
    }

    .bg-danger {
      background-color: #dc2626 !important;
      color: #fff !important;
    }

    .bg-primary {
      background-color: #1a1a2e !important;
      color: #fff !important;
    }

    .cell-regular {
      background-color: #d1fae5 !important;
    }

    .cell-backup {
      background-color: #fef3c7 !important;
    }

    .cell-ot {
      background-color: #dbeafe !important;
    }

    .table-dark {
      background-color: #1a1a2e !important;
      color: #fff !important;
    }

    /* ── Summary cards ────────────────────────────── */
    .summary-floating {
      margin-top: 0;
      position: relative;
      z-index: 20;
      padding-left: 18px;
      padding-right: 18px;
    }

    .summary-floating .summary-card {
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(34, 41, 47, .07);
      transition: transform .15s, box-shadow .15s;
    }

    .summary-floating .summary-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 18px rgba(34, 41, 47, .11);
    }

    /* ── Row checked ──────────────────────────────── */
    tr.row-checked td {
      background: #f0fdf4 !important;
      outline: 1px solid #bbf7d0;
      outline-offset: -1px;
    }

    tr.row-checked td[style*="position: sticky"] {
      background: #dcfce7 !important;
    }

    .cb-row,
    .cb-select-all {
      cursor: pointer;
      accent-color: #059669;
      width: 13px;
      height: 13px;
    }

    /* ── Misc ─────────────────────────────────────── */
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, .07);
    }

    .card-body {
      position: relative;
      z-index: 1;
    }

    .page-title-box h4 {
      color: #1f2937;
      font-weight: 700;
    }
  </style>
</head>

<body data-sidebar="dark" data-layout="vertical">
  <div id="layout-wrapper">
    <?php $this->load->view('back_partial/topbar'); ?>
    <?php $this->load->view('back_partial/sidebar'); ?>

    <div class="main-content">
      <div class="page-content">
        <div class="container-fluid">

          <!-- Page Title -->
          <div class="row">
            <div class="col-12">
              <div class="page-title-box d-flex align-items-center justify-content-between">
                <div>
                  <h4 class="mb-0 font-size-18"><i></i>Laporan Absensi Karyawan</h4>
                  <p class="text-muted mb-0 mt-1">Filter laporan kehadiran karyawan berdasarkan periode</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Laporan Absensi</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <!-- Summary Statistics -->
          <div class="row summary-floating" id="summarySection">
            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
              <div class="p-2 summary-card" style="background: #f8fafb; border-left: 4px solid #28a745;">
                <div class="d-flex align-items-center">
                  <div class="flex-grow-1">
                    <h6 class="mb-2" style="color: #5a6c7d;"><i class="bx bx-check-circle"></i> Total Hadir</h6>
                    <h3 class="mb-0" style="color: #28a745; font-size:20px;" id="statHadir">0</h3>
                    <small style="color: #5a6c7d;">Orang</small>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
              <div class="p-2 summary-card" style="background: #f8fafb; border-left: 4px solid #ffc107;">
                <div class="d-flex align-items-center">
                  <div class="flex-grow-1">
                    <h6 class="mb-2" style="color: #5a6c7d;"><i class="bx bx-time"></i> Total Telat</h6>
                    <h3 class="mb-0" style="color: #ffc107; font-size:20px;" id="statTelat">0</h3>
                    <small style="color: #5a6c7d;">Orang</small>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
              <div class="p-2 summary-card" style="background: #f8fafb; border-left: 4px solid #17a2b8;">
                <div class="d-flex align-items-center">
                  <div class="flex-grow-1">
                    <h6 class="mb-2" style="color: #5a6c7d;"><i class="bx bx-file"></i> Izin/Sakit</h6>
                    <h3 class="mb-0" style="color: #17a2b8; font-size:20px;" id="statIzin">0</h3>
                    <small style="color: #5a6c7d;">Orang</small>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
              <div class="p-2 summary-card" style="background: #f8fafb; border-left: 4px solid #dc3545;">
                <div class="d-flex align-items-center">
                  <div class="flex-grow-1">
                    <h6 class="mb-2" style="color: #5a6c7d;"><i class="bx bx-x-circle"></i> Alfa</h6>
                    <h3 class="mb-0" style="color: #dc3545; font-size:20px;" id="statAlfa">0</h3>
                    <small style="color: #5a6c7d;">Orang</small>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
              <div class="p-2 summary-card" style="background: #f8fafb; border-left: 4px solid #6f42c1;">
                <div class="d-flex align-items-center">
                  <div class="flex-grow-1">
                    <h6 class="mb-2" style="color: #5a6c7d;"><i></i> Total OT</h6>
                    <h3 class="mb-0" style="color: #6f42c1; font-size:20px;" id="statOT">0</h3>
                    <small style="color: #5a6c7d;">Orang</small>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
              <div class="p-2 summary-card" style="background: #f8fafb; border-left: 4px solid #c17142;">
                <div class="d-flex align-items-center">
                  <div class="flex-grow-1">
                    <h6 class="mb-2" style="color: #5a6c7d;"><i class="bx bx-up-arrow"></i> Cuti</h6>
                    <h3 class="mb-0" style="color: #c17142; font-size:20px;" id="statCuti">0</h3>
                    <small style="color: #5a6c7d;">Orang</small>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Data Table -->
          <div class="row">
            <div class="col-12">
              <div class="table-container">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2" style="border-bottom:1px solid #e9ecef;">
                  <h5 class="mb-0"><i class="bx bx-table"></i> Data Absensi</h5>
                  <button id="btnFullscreen" onclick="toggleTableFullscreen()" title="Layar Penuh" style="background:#1a1a2e;color:#fff;border:none;border-radius:8px;padding:6px 14px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:background .15s;">
                    <i class="bx bx-fullscreen" id="iconFullscreen"></i> <span id="labelFullscreen">Fullscreen</span>
                  </button>
                </div>

                <!-- Filter (inline) -->
                <div id="filterSection" class="mb-3" style="display:flex;flex-wrap:wrap;align-items:flex-end;gap:8px;">
                  <div style="min-width:140px;flex:1 1 140px;">
                    <label class="form-label mb-1" style="font-size:11px;font-weight:600;color:#495057;"><i class="bx bx-calendar me-1"></i>Dari Tanggal</label>
                    <div class="input-group input-group-sm date" id="dpTanggalMulai">
                      <input type="text" class="form-control form-control-sm" id="tanggalMulai" placeholder="dd/mm/yyyy" autocomplete="off">
                      <span class="input-group-append"><span class="input-group-text" style="cursor:pointer;"><i class="bx bx-calendar"></i></span></span>
                    </div>
                  </div>
                  <div style="min-width:140px;flex:1 1 140px;">
                    <label class="form-label mb-1" style="font-size:11px;font-weight:600;color:#495057;"><i class="bx bx-calendar-check me-1"></i>Sampai Tanggal</label>
                    <div class="input-group input-group-sm date" id="dpTanggalSelesai">
                      <input type="text" class="form-control form-control-sm" id="tanggalSelesai" placeholder="dd/mm/yyyy" autocomplete="off">
                      <span class="input-group-append"><span class="input-group-text" style="cursor:pointer;"><i class="bx bx-calendar-check"></i></span></span>
                    </div>
                  </div>
                  <div style="min-width:160px;flex:2 1 160px;">
                    <label class="form-label mb-1" style="font-size:11px;font-weight:600;color:#495057;"><i class="bx bx-user me-1"></i>Karyawan</label>
                    <select class="form-select form-select-sm" id="filterKaryawan">
                      <option value="">Semua Karyawan</option>
                    </select>
                  </div>
                  <div style="min-width:160px;flex:2 1 160px;">
                    <label class="form-label mb-1" style="font-size:11px;font-weight:600;color:#495057;"><i class="bx bx-briefcase me-1"></i>Jabatan</label>
                    <div class="jabatan-multiselect-wrapper" id="jabatanMultiselectWrapper">
                      <div class="jabatan-multiselect-trigger" id="jabatanMultiselectTrigger" style="min-height:34px;padding:5px 10px;font-size:13px;">
                        <span class="jabatan-trigger-text" id="jabatanTriggerLabel">- Semua Jabatan -</span>
                        <i class="bx bx-chevron-down ms-1" id="jabatanChevron"></i>
                      </div>
                      <div class="jabatan-multiselect-panel" id="jabatanMultiselectPanel">
                        <div class="jabatan-multiselect-actions">
                          <a href="#" id="jabatanSelectAll">Pilih Semua</a>
                          &nbsp;|&nbsp;
                          <a href="#" id="jabatanClearAll">Hapus Semua</a>
                        </div>
                        <div id="jabatanCheckboxList"></div>
                      </div>
                    </div>
                    <input type="hidden" id="filterJabatan" value="">
                  </div>
                  <div style="min-width:120px;flex:1 1 120px;">
                    <label class="form-label mb-1" style="font-size:11px;font-weight:600;color:#495057;"><i class="bx bx-money me-1"></i>Tipe Gaji</label>
                    <select class="form-select form-select-sm" id="filterTipeGaji">
                      <option value="">Semua Tipe</option>
                      <option value="harian">Gaji Harian</option>
                      <option value="bulanan">Gaji Bulanan</option>
                    </select>
                  </div>
                  <div style="display:flex;align-items:flex-end;gap:6px;flex-shrink:0;">
                    <button type="button" class="btn-filter-tampilkan" id="btnTampilkan">
                      <i class="bx bx-search-alt"></i>Tampilkan
                    </button>
                    <button type="button" class="btn-filter-reset" id="btnReset">
                      <i class="bx bx-reset"></i>Reset
                    </button>
                    <button type="button" class="btn-filter-excel" id="btnExportExcel" style="display:none;">
                      <i class="bx bx-download"></i>Excel
                    </button>
                  </div>
                </div>

                <!-- Tabs untuk Gaji Harian dan Bulanan -->
                <ul class="nav nav-tabs mb-3" id="gajiTabs" role="tablist">
                  <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="tab-harian" data-toggle="tab" href="#content-harian" role="tab" aria-controls="content-harian" aria-selected="true">
                      <i class="bx bx-calendar-check"></i> Gaji Harian
                    </a>
                  </li>
                  <li class="nav-item" role="presentation">
                    <a class="nav-link" id="tab-bulanan" data-toggle="tab" href="#content-bulanan" role="tab" aria-controls="content-bulanan" aria-selected="false">
                      <i class="bx bx-calendar-week"></i> Gaji Bulanan
                    </a>
                  </li>
                </ul>

                <div class="tab-content" id="gajiTabsContent">
                  <!-- Tab Gaji Harian -->
                  <div class="tab-pane fade show active" id="content-harian" role="tabpanel">
                    <div class="table-responsive">
                      <table id="tableAbsensiHarian" class="table table-striped table-bordered table-hover align-middle nowrap" style="width:100%; font-size: 11px;">
                        <thead class="table-dark" id="tableHeaderHarian">
                          <!-- Header will be generated dynamically -->
                        </thead>
                        <tbody id="tableBodyHarian">
                          <tr>
                            <td colspan="100" class="text-center text-muted py-3">
                              <i class="bx bx-info-circle font-size-24"></i><br>
                              Pilih filter dan klik "Tampilkan Data" untuk memuat laporan
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <!-- Tab Gaji Bulanan -->
                  <div class="tab-pane fade" id="content-bulanan" role="tabpanel">
                    <div class="table-responsive">
                      <table id="tableAbsensiBulanan" class="table table-striped table-bordered table-hover align-middle nowrap" style="width:100%; font-size: 11px;">
                        <thead class="table-dark" id="tableHeaderBulanan">
                          <!-- Header will be generated dynamically -->
                        </thead>
                        <tbody id="tableBodyBulanan">
                          <tr>
                            <td colspan="100" class="text-center text-muted py-3">
                              <i class="bx bx-info-circle font-size-24"></i><br>
                              Pilih filter dan klik "Tampilkan Data" untuk memuat laporan
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>

                <!-- Legend -->
                <div class="mt-3 px-2 py-2" style="background:#f8fafb;border-radius:6px;border-left:3px solid #7c9cbf;display:flex;flex-wrap:wrap;align-items:center;gap:6px;font-size:11px;">
                  <span style="font-weight:700;color:#5a6c7d;white-space:nowrap;"><i class="bx bx-info-circle"></i> KET :</span>
                  <span class="badge" style="background:#a8dabc;color:#1e5631;">HADIR</span>
                  <span class="badge" style="background:#ffd89b;color:#7d4f01;">TELAT</span>
                  <span class="badge" style="background:#ffb3ba;color:#8b1e2b;">ALFA</span>
                  <span style="color:#cbd5e1;">|</span>
                  <span class="badge" style="background:#e8f4f0;color:#2d6a4f;border:1px solid #d4e9e2;">REGULAR</span>
                  <span class="badge" style="background:#fff9e6;color:#7d6608;border:1px solid #f5ebc7;">BACKUP</span>
                  <span class="badge" style="background:#a8c5dd;color:#1e4d6b;">OT</span>
                  <span style="color:#cbd5e1;">|</span>
                  <span class="badge" style="background:#a8d8ea;color:#1e5f7a;">CUTI</span>
                  <span class="badge" style="background:#b8c5d6;color:#3a4a5c;">IZIN</span>
                  <span style="color:#cbd5e1;">|</span>
                  <span class="badge" style="background:#ffb3ba;color:#8b1e2b;">Weekend 🏖️</span>
                  <span class="badge" style="background:#ff9199;color:#8b1e2b;">Libur Nasional 🇮🇩</span>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

      <?php $this->load->view('back_partial/footer'); ?>
    </div>
  </div>

  <div id="richTip" style="position:fixed;z-index:99999;background:#1e293b;color:#f1f5f9;padding:10px 14px 12px;border-radius:12px;font-size:12px;line-height:1.6;min-width:200px;max-width:310px;box-shadow:0 8px 28px rgba(0,0,0,.45);pointer-events:none;display:none;">
    <div id="richTipContent"></div>
  </div>
  <style>
    #richTip .tth {
      font-size: 11px;
      font-weight: 700;
      color: #93c5fd;
      margin-bottom: 5px;
      padding-bottom: 4px;
      border-bottom: 1px solid #334155;
    }

    #richTip .ttr {
      display: flex;
      margin-bottom: 2px;
    }

    #richTip .ttl {
      color: #94a3b8;
      min-width: 100px;
      flex-shrink: 0;
      font-size: 11px;
    }

    #richTip .ttv {
      color: #f1f5f9;
      font-weight: 600;
      font-size: 11px;
    }

    #richTip .ttbadge {
      display: inline-block;
      padding: 1px 6px;
      border-radius: 4px;
      font-size: 10px;
      font-weight: 700;
      margin-top: 3px;
    }
  </style>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>
  <script>
    function toggleTableFullscreen() {
      var el = document.querySelector('.table-container');
      var btn = document.getElementById('btnFullscreen');
      var icon = document.getElementById('iconFullscreen');
      var label = document.getElementById('labelFullscreen');

      if (!document.fullscreenElement) {
        el.requestFullscreen().then(function() {
          icon.className = 'bx bx-exit-fullscreen';
          label.textContent = 'Keluar';
          btn.style.background = '#dc2626';
        }).catch(function(err) {
          alert('Fullscreen tidak tersedia: ' + err.message);
        });
      } else {
        document.exitFullscreen();
      }
    }

    document.addEventListener('fullscreenchange', function() {
      var icon = document.getElementById('iconFullscreen');
      var label = document.getElementById('labelFullscreen');
      var btn = document.getElementById('btnFullscreen');
      var tip = document.getElementById('richTip');
      var container = document.querySelector('.table-container');
      if (!document.fullscreenElement) {
        icon.className = 'bx bx-fullscreen';
        label.textContent = 'Fullscreen';
        btn.style.background = '#1a1a2e';
        // Kembalikan richTip ke body agar tidak mengganggu layout
        if (tip && tip.parentElement !== document.body) {
          document.body.appendChild(tip);
        }
      } else {
        // Pindahkan richTip ke dalam elemen fullscreen supaya tetap terlihat
        if (tip && container && tip.parentElement !== container) {
          container.appendChild(tip);
        }
      }
    });
  </script>
  <script src="<?php echo base_url('assets_back/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
  <!-- Select2 for Searchable Dropdown -->
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <?php $this->load->view('back/laporan_absen/V_Laporan_Absen_js'); ?>

</body>

</html>