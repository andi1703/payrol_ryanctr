<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta'); ?>
  <?php $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    /* ── Filter Section ─────────────────────────────────── */
    .filter-section {
      background: #ffffff;
      padding: 22px 25px;
      border-radius: 12px;
      margin-bottom: 22px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
      border: 1px solid #e1e4e8;
    }

    .filter-section .form-label {
      color: #495057;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 6px;
    }

    .filter-section .form-control,
    .filter-section .form-select {
      border-radius: 6px;
      border: 1px solid #ced4da;
      padding: 9px 14px;
      font-size: 14px;
      background: #fff;
    }

    .filter-section .form-control:focus,
    .filter-section .form-select:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 .2rem rgba(102, 126, 234, .15);
    }

    /* ── Pivot Table ─────────────────────────────────────── */
    .table-wrapper {
      overflow-x: auto;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
      border: 1px solid #e1e4e8;
      background: #fff;
    }

    #tblPenggajian {
      border-collapse: collapse;
      min-width: 600px;
      font-size: 12.5px;
      white-space: nowrap;
    }

    /* Freeze left columns */
    #tblPenggajian thead tr:first-child th.col-no,
    #tblPenggajian thead tr:first-child th.col-nama,
    #tblPenggajian thead tr:last-child th.col-no,
    #tblPenggajian thead tr:last-child th.col-nama,
    #tblPenggajian tbody tr td.col-no,
    #tblPenggajian tbody tr td.col-nama,
    #tblPenggajian tfoot tr td.col-no,
    #tblPenggajian tfoot tr td.col-nama {
      position: sticky;
      background: inherit;
      z-index: 2;
    }

    #tblPenggajian thead tr:first-child th.col-no,
    #tblPenggajian thead tr:last-child th.col-no,
    #tblPenggajian tbody tr td.col-no,
    #tblPenggajian tfoot tr td.col-no {
      left: 0;
      min-width: 40px;
    }

    #tblPenggajian thead tr:first-child th.col-nama,
    #tblPenggajian thead tr:last-child th.col-nama,
    #tblPenggajian tbody tr td.col-nama,
    #tblPenggajian tfoot tr td.col-nama {
      left: 40px;
      min-width: 160px;
    }

    #tblPenggajian thead {
      background: #4a6cf7;
      color: #fff;
    }

    #tblPenggajian thead th {
      padding: 8px 6px;
      text-align: center;
      border: 1px solid rgba(255, 255, 255, .3);
      font-weight: 600;
      font-size: 12px;
    }

    #tblPenggajian thead tr:first-child th.col-no,
    #tblPenggajian thead tr:first-child th.col-nama {
      background: #3a5bd9;
      z-index: 3;
    }

    #tblPenggajian thead tr:last-child th.col-no,
    #tblPenggajian thead tr:last-child th.col-nama {
      background: #3a5bd9;
      z-index: 3;
    }

    #tblPenggajian tbody tr td {
      padding: 6px 8px;
      border: 1px solid #e9ecef;
      text-align: right;
      vertical-align: middle;
    }

    #tblPenggajian tbody tr td.col-no {
      text-align: center;
      font-weight: 600;
      color: #495057;
      background: #fff;
    }

    #tblPenggajian tbody tr td.col-nama {
      text-align: left;
      background: #fff;
    }

    #tblPenggajian tbody tr:nth-child(even) td {
      background: #f8f9fc;
    }

    #tblPenggajian tbody tr:nth-child(even) td.col-no,
    #tblPenggajian tbody tr:nth-child(even) td.col-nama {
      background: #f8f9fc;
    }

    #tblPenggajian tbody tr:hover td {
      background: #eef2ff;
    }

    #tblPenggajian tbody tr:hover td.col-no,
    #tblPenggajian tbody tr:hover td.col-nama {
      background: #eef2ff;
    }

    /* Sub-cells: Regular (green), Backup (blue), OT (orange) */
    .cell-regular {
      color: #1a7a3a;
      font-weight: 500;
    }

    .cell-backup {
      color: #1565c0;
      font-weight: 500;
    }

    .cell-ot {
      color: #e65100;
      font-weight: 500;
    }

    .cell-empty {
      color: #bbb;
    }

    /* Totals column */
    td.col-total,
    th.col-total {
      background: #fafafa;
    }

    td.col-grand-total {
      font-weight: 700;
      color: #2e3a8c;
    }

    /* Footer row */
    #tblPenggajian tfoot tr td {
      background: #eef2ff;
      font-weight: 700;
      font-size: 12px;
      border: 1px solid #c7d2fe;
      padding: 7px 8px;
      text-align: right;
    }

    #tblPenggajian tfoot tr td.col-no,
    #tblPenggajian tfoot tr td.col-nama {
      text-align: left;
      color: #3a5bd9;
    }

    /* Sub-header row colors */
    .sub-header-r {
      background: #e8f5e9 !important;
      color: #2e7d32 !important;
    }

    .sub-header-b {
      background: #e3f2fd !important;
      color: #1565c0 !important;
    }

    .sub-header-o {
      background: #fff3e0 !important;
      color: #e65100 !important;
    }

    /* ── Empty / Loading ─────────────────────────────────── */
    #emptyState,
    #loadingState {
      text-align: center;
      padding: 60px 20px;
      color: #9099a6;
    }

    #loadingState .spinner-border {
      width: 2.5rem;
      height: 2.5rem;
    }

    /* ── Summary cards ───────────────────────────────────── */
    .summary-card {
      border-radius: 10px;
      padding: 18px 20px;
      color: #fff;
      margin-bottom: 16px;
    }

    .summary-card .label {
      font-size: 12px;
      opacity: .85;
    }

    .summary-card .value {
      font-size: 20px;
      font-weight: 700;
      margin-top: 4px;
    }

    .card-regular {
      background: linear-gradient(135deg, #43a047, #66bb6a);
    }

    .card-backup {
      background: linear-gradient(135deg, #1565c0, #42a5f5);
    }

    .card-ot {
      background: linear-gradient(135deg, #e65100, #ff8a65);
    }

    .card-total {
      background: linear-gradient(135deg, #4a6cf7, #7c4dff);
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
                  <h4 class="mb-0 font-size-18">Laporan Penggajian Harian</h4>
                  <p class="text-muted mb-0 mt-1">Rekapitulasi gaji karyawan harian per tanggal (Regular · Backup · Overtime)</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Penggajian Harian</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <!-- Filter Section -->
          <div class="row">
            <div class="col-12">
              <div class="filter-section">
                <div class="row align-items-end g-3">

                  <div class="col-lg-2 col-md-6">
                    <label class="form-label"><i class="bx bx-calendar me-1"></i>Dari Tanggal</label>
                    <input type="date" id="inputTglMulai" class="form-control" value="<?php echo date('Y-m-01'); ?>" max="<?php echo date('Y-m-d'); ?>">
                  </div>

                  <div class="col-lg-2 col-md-6">
                    <label class="form-label"><i class="bx bx-calendar-check me-1"></i>Sampai Tanggal</label>
                    <input type="date" id="inputTglSelesai" class="form-control" value="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d'); ?>">
                  </div>

                  <div class="col-lg-3 col-md-6">
                    <label class="form-label"><i class="bx bx-briefcase me-1"></i>Jabatan</label>
                    <select id="selectJabatan" class="form-select">
                      <option value="">-- Semua Jabatan --</option>
                      <?php foreach ($jabatan_list as $j) : ?>
                        <option value="<?php echo htmlspecialchars($j['jabatan']); ?>">
                          <?php echo htmlspecialchars($j['jabatan']); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="col-lg-3 col-md-6 d-flex gap-2">
                    <button id="btnTampilkan" class="btn btn-primary w-100" type="button">
                      <i class="bx bx-search me-1"></i> Tampilkan
                    </button>
                    <button id="btnPrint" class="btn btn-outline-secondary" type="button" title="Cetak" style="min-width:42px;">
                      <i class="bx bx-printer"></i>
                    </button>
                  </div>

                </div>
              </div>
            </div>
          </div>

          <!-- Summary Cards -->
          <div class="row" id="summaryCards" style="display:none!important;">
            <div class="col-6 col-md-3">
              <div class="summary-card card-regular">
                <div class="label">Total Regular</div>
                <div class="value" id="sumRegular">Rp 0</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="summary-card card-backup">
                <div class="label">Total Backup</div>
                <div class="value" id="sumBackup">Rp 0</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="summary-card card-ot">
                <div class="label">Total Overtime</div>
                <div class="value" id="sumOT">Rp 0</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="summary-card card-total">
                <div class="label">Grand Total</div>
                <div class="value" id="sumTotal">Rp 0</div>
              </div>
            </div>
          </div>

          <!-- Table Area -->
          <div class="row">
            <div class="col-12">

              <!-- Loading -->
              <div id="loadingState" style="display:none;">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-3">Memuat data penggajian...</p>
              </div>

              <!-- Empty -->
              <div id="emptyState">
                <i class="bx bx-table" style="font-size:3rem;opacity:.3;"></i>
                <p class="mt-2">Pilih bulan lalu klik <strong>Tampilkan</strong></p>
              </div>

              <!-- Table -->
              <div id="tableArea" style="display:none;">
                <div class="table-wrapper">
                  <table id="tblPenggajian">
                    <thead id="tblHead"></thead>
                    <tbody id="tblBody"></tbody>
                    <tfoot id="tblFoot"></tfoot>
                  </table>
                </div>
                <p class="text-muted mt-2" style="font-size:11px;">
                  <span class="me-3"><span style="color:#1a7a3a;font-weight:600;">R</span> = Regular (gaji pokok harian hadir)</span>
                  <span class="me-3"><span style="color:#1565c0;font-weight:600;">B</span> = Backup (menggantikan karyawan lain)</span>
                  <span><span style="color:#e65100;font-weight:600;">OT</span> = Overtime (lembur)</span>
                </p>
              </div>

            </div>
          </div><!-- /row table -->

        </div><!-- /container-fluid -->
      </div><!-- /page-content -->

      <?php $this->load->view('back_partial/footer'); ?>
    </div><!-- /main-content -->
  </div><!-- /layout-wrapper -->

  <?php $this->load->view('back_partial/vendor-scripts'); ?>
  <?php $this->load->view('back/penggajian/V_Penggajian_js'); ?>
</body>

</html>