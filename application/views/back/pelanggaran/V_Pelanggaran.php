<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    /* ── Calendar table ─────────────────────────────── */
    #wrap-laporan {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      position: relative;
    }

    #tb-laporan {
      /* separate required for position:sticky to work correctly */
      border-collapse: separate;
      border-spacing: 0;
      width: max-content;
      min-width: 100%;
      font-size: 11px;
      table-layout: fixed;
    }

    /* Simulate collapse borders with separate mode */
    #tb-laporan th,
    #tb-laporan td {
      border-right: 1px solid #ccc;
      border-bottom: 1px solid #ccc;
      padding: 3px 2px;
      text-align: center;
      white-space: nowrap;
      font-weight: 900;
      font-style: normal;
      color: black;
    }

    #tb-laporan th:first-child,
    #tb-laporan td:first-child {
      border-left: 1px solid #ccc;
    }

    #tb-laporan thead tr:first-child th {
      border-top: 1px solid #ccc;
    }

    /* ── Sticky first 3 columns ─────────────────────── */
    #tb-laporan .col-no {
      width: 30px;
      min-width: 30px;
      position: sticky;
      left: 0;
      z-index: 2;
    }

    #tb-laporan .col-nama {
      width: 150px;
      min-width: 150px;
      max-width: 150px;
      text-align: left !important;
      padding-left: 5px !important;
      position: sticky;
      left: 30px;
      z-index: 2;
      overflow: hidden;
      text-overflow: ellipsis;
      /* scroll-shadow on last sticky column right edge */
      box-shadow: 3px 0 5px -2px rgba(0, 0, 0, 0.18);
      clip-path: inset(0 -8px 0 0);
    }

    /* Explicit backgrounds for sticky cells (must be opaque) */
    #tb-laporan thead tr.th-main th.col-no,
    #tb-laporan thead tr.th-main th.col-nama {
      background: #c2cbcd;
      z-index: 4;
    }

    #tb-laporan thead tr.th-dow th.col-no,
    #tb-laporan thead tr.th-dow th.col-nama {
      background: #c2cbcd;
      z-index: 4;
    }

    #tb-laporan tbody td.col-no,
    #tb-laporan tbody td.col-nama {
      background: #fff;
    }

    /* ── Other columns ──────────────────────────────── */
    #tb-laporan .col-day {
      width: 26px;
      min-width: 26px;
    }

    #tb-laporan .col-totpoin {
      width: 54px;
    }

    #tb-laporan .col-nilaipoin {
      width: 64px;
    }

    #tb-laporan .col-nominal {
      width: 90px;
      text-align: right !important;
      padding-right: 4px !important;
    }

    .th-main {
      background: #c2cbcd;
      color: #fff;
      font-weight: bold;
      font-size: 11px;
    }

    .th-dow {
      background: #aab2b4;
      color: #dce8f8;
      font-size: 10px;
    }

    .row-group {
      background: #aab2b4;
      color: #fff;
      font-weight: bold;
      font-size: 11px;
      text-align: left !important;
      padding-left: 6px !important;
    }

    .row-grand {
      background: #f0fdf4;
      font-weight: bold;
      font-size: 12px;
      text-align: left !important;
    }

    .row-group-sub {
      background: #e8eef8;
      font-weight: bold;
      font-size: 11px;
      text-align: right !important;
    }

    .day-cell {
      cursor: default;
      font-weight: 600;
    }

    .day-cell:hover {
      opacity: 0.85;
    }

    .day-cell.is-jum {
      border-bottom: 2px solid #ef4444;
    }

    /* ── Report title block ─────────────────────────── */
    #laporan-header-block {
      margin-bottom: 6px;
      font-family: 'Calibri', sans-serif;
    }

    #laporan-header-block .lh-title {
      font-size: 16px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    #laporan-header-block table td {
      padding: 1px 6px 1px 0;
      font-size: 12px;
      vertical-align: top;
    }

    /* ── Notes & Legend ─────────────────────────────── */
    #section-notes {
      font-size: 11px;
      margin-top: 10px;
    }

    #section-notes .note-item {
      margin: 1px 0;
      line-height: 1.4;
    }

    .notes-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 11px;
    }

    .notes-table td {
      padding: 2px 6px;
      vertical-align: top;
      border-bottom: 1px solid #f0f0f0;
    }

    .notes-td-day {
      white-space: nowrap;
      font-weight: 700;
      color: #1a3a5c;
      width: 70px;
      border-right: 2px solid #d0d8e8;
    }

    .notes-td-nama {
      white-space: nowrap;
      width: 160px;
      color: #333;
    }

    .notes-td-detail {
      color: #555;
    }

    .legend-box {
      display: inline-block;
      width: 14px;
      height: 14px;
      border-radius: 3px;
      border: 1px solid #aaa;
      vertical-align: middle;
      margin-right: 4px;
      flex-shrink: 0;
    }

    #legend-list {
      display: flex;
      flex-wrap: wrap;
      gap: 6px 16px;
      align-items: center;
    }

    .legend-item {
      display: inline-flex;
      align-items: center;
      white-space: nowrap;
    }

    /* ── Jabatan Multiselect ─────────────────────────── */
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
      font-size: 13px;
      min-height: 31px;
      user-select: none;
    }

    .jabatan-multiselect-trigger.active {
      border-color: #667eea;
      box-shadow: 0 0 0 0.15rem rgba(102, 126, 234, .2);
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

    /* ── Fullscreen mode ──────────────────────────────── */
    #laporan-card.is-fullscreen {
      position: fixed;
      inset: 0;
      z-index: 9999;
      margin: 0;
      border-radius: 0;
      overflow-y: auto;
      background: #fff;
    }

    #laporan-card.is-fullscreen #laporan-area {
      min-height: 100vh;
    }

    #laporan-card.is-fullscreen #wrap-laporan {
      max-height: none;
    }

    /* Hide the rest of the page when fullscreen */
    body.laporan-fullscreen>#layout-wrapper>.main-content>.page-content>.container-fluid>.row:not(:last-child),
    body.laporan-fullscreen>#layout-wrapper>#layout-wrapper,
    body.laporan-fullscreen .topbar-delight,
    body.laporan-fullscreen #layout-wrapper>.vertical-menu {
      display: none !important;
    }

    #btnFullscreen {
      position: absolute;
      top: 10px;
      right: 12px;
      z-index: 10;
    }

    #laporan-card {
      position: relative;
    }

    /* ── Print ──────────────────────────────────────── */
    @media print {
      .no-print {
        display: none !important;
      }

      .main-content {
        margin: 0 !important;
      }

      .page-content {
        padding: 0 !important;
      }

      .card {
        border: none !important;
        box-shadow: none !important;
      }

      #tb-laporan {
        font-size: 9px;
        /* reset sticky for print — print renders full table */
        width: 100%;
      }

      #tb-laporan .col-no,
      #tb-laporan .col-nama {
        position: static !important;
        box-shadow: none !important;
        clip-path: none !important;
      }

      #tb-laporan .col-nama {
        width: 110px;
        min-width: 110px;
        max-width: 110px;
      }

      body {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }

      @page {
        size: A3 landscape;
        margin: 8mm;
      }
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
          <div class="row no-print">
            <div class="col-12">
              <div class="page-title-box d-flex align-items-center justify-content-between">
                <div>
                  <h4 class="mb-0 font-size-18">Laporan Bulanan Poin Temuan</h4>
                  <p class="mb-0 text-muted">Rekap pelanggaran & potongan poin per karyawan</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Laporan Pelanggaran</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <!-- Filter Bar -->
          <div class="row no-print">
            <div class="col-12">
              <div class="card">
                <div class="card-body py-3">
                  <div class="row g-2 align-items-end">
                    <div class="col-sm-2 col-6">
                      <label class="form-label mb-1 small fw-bold">Dari Tanggal</label>
                      <input type="date" id="fTglAwal" class="form-control form-control-sm" value="<?php echo date('Y-m-01'); ?>">
                    </div>
                    <div class="col-sm-2 col-6">
                      <label class="form-label mb-1 small fw-bold">Sampai Tanggal</label>
                      <input type="date" id="fTglAkhir" class="form-control form-control-sm" value="<?php echo date('Y-m-t'); ?>">
                    </div>
                    <div class="col-sm-3 col-12">
                      <label class="form-label mb-1 small fw-bold">Jabatan</label>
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
                    <div class="col-sm-5">
                      <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-primary btn-sm" onclick="load_laporan()">
                          <i class="bx bx-refresh me-1"></i>Tampilkan
                        </button>
                        <button class="btn btn-warning btn-sm" id="btnSyncLaporan" onclick="sync_telat_laporan()" title="Import keterlambatan dari absensi ke data pelanggaran">
                          <i class="bx bx-sync me-1"></i>Sync Telat
                        </button>
                        <button class="btn btn-success btn-sm" id="btnExport" onclick="exportExcel()">
                          <i class="bx bx-spreadsheet me-1"></i>Export Excel
                        </button>
                        <button class="btn btn-secondary btn-sm" onclick="cetakLaporan()">
                          <i class="bx bx-printer me-1"></i>Cetak
                        </button>
                        <a href="<?php echo base_url('Back_Pelanggaran/input'); ?>" class="btn btn-outline-danger btn-sm">
                          <i class="bx bx-edit me-1"></i>Input Data
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Report Card -->
          <div class="row">
            <div class="col-12">
              <div class="card" id="laporan-card">
                <!-- Fullscreen toggle -->
                <button id="btnFullscreen" class="btn btn-sm btn-outline-secondary no-print" onclick="toggleFullscreen()" title="Layar Penuh">
                  <i class="bx bx-fullscreen" id="iconFullscreen"></i> Layar Penuh
                </button>
                <div class="card-body" id="laporan-area">

                  <!-- Header Block (printed) -->
                  <div id="laporan-header-block">
                    <div class="row">
                      <div class="col-md-7">
                        <div class="lh-title" id="lhTitle">POINT TEMUAN TEAM RYAN KATERING</div>
                        <table class="mt-1">
                          <tr>
                            <td><strong>PERIODE</strong></td>
                            <td>: <span id="lhBulan">—</span></td>
                            <!-- <td style="padding-left:20px;"><strong>JAM KERJA</strong></td>
                            <td>:</td> -->
                          </tr>
                          <tr>
                            <td><strong>JABATAN</strong></td>
                            <td>: <span id="lhLokasi">—</span></td>
                            <!-- <td style="padding-left:20px;"><strong>PAGI</strong></td>
                            <td>: FOOD SAFETY STANDAR</td> -->
                          </tr>
                          <!-- <tr>
                            <td></td>
                            <td></td>
                            <td style="padding-left:20px;"><strong>MLM</strong></td>
                            <td>: ACCURACY ORDER & ON TIME PREPARATION</td>
                          </tr> -->
                        </table>
                      </div>
                    </div>
                  </div>

                  <!-- Spinner -->
                  <div id="laporan-spinner" class="text-center py-5 no-print d-none">
                    <div class="spinner-border text-primary" style="width:3rem;height:3rem;"></div>
                    <div class="mt-2 text-muted">Memuat data...</div>
                  </div>

                  <!-- Table -->
                  <div id="wrap-laporan">
                    <table id="tb-laporan" class="w-100">
                      <thead id="thead-laporan"></thead>
                      <tbody id="tbody-laporan">
                        <tr>
                          <td colspan="40" class="text-center text-muted py-4">
                            Pilih periode lalu klik <strong>Tampilkan</strong>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <!-- Notes + Legend -->
                  <div id="section-notes" class="row mt-3">
                    <div class="col-md-6">
                      <div class="fw-bold mb-1" style="font-size:11px;">RINCIAN PELANGGARAN:</div>
                      <div id="notes-list" class="text-muted small">—</div>
                    </div>
                    <div class="col-md-6">
                      <div class="fw-bold mb-1" style="font-size:11px;">NOTE:</div>
                      <div id="legend-list"></div>
                    </div>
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

  <?php $this->load->view('back_partial/vendor-scripts'); ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />

  <?php $this->load->view('back/pelanggaran/V_Pelanggaran_js'); ?>
</body>

</html>