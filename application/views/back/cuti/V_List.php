<!DOCTYPE html>
<html lang="en">

<head>
  <?php
  $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css');
  ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <!-- Select2 for Searchable Dropdown -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
  <style>
    body {
      background: #f5f7fb;
    }

    /* ── Filter (inside card) ──────────────────────────── */
    .filter-section {
      background: #f8fafc;
      padding: 14px 18px;
      border-radius: 0;
      margin-bottom: 0;
      box-shadow: none;
      border: none;
      border-bottom: 1.5px solid #f1f3f5;
      position: relative;
    }

    .filter-section::before {
      display: none;
    }

    .filter-section .form-label {
      color: #374151;
      font-size: 12px;
      font-weight: 600;
      margin-bottom: 4px;
      display: block;
      width: 100%;
    }

    .filter-section .form-label i {
      color: #0891b2;
      margin-right: 3px;
    }

    .filter-section .form-control,
    .filter-section .form-select {
      border-radius: 7px;
      border: 1.5px solid #e5e7eb;
      padding: 6px 12px;
      font-size: 13px;
      background: #fff;
      width: 100%;
      transition: border-color .2s;
    }

    .filter-section .form-control:focus,
    .filter-section .form-select:focus {
      border-color: #0891b2;
      box-shadow: 0 0 0 3px rgba(8, 145, 178, .1);
      outline: none;
    }

    .filter-actions {
      margin-top: 10px;
      padding-top: 0;
      border-top: none;
    }

    /* ── Select2 ─────────────────────────────────────── */
    .select2-container--default .select2-selection--single {
      border: 1.5px solid #e5e7eb;
      border-radius: 8px;
      height: 40px;
      padding: 3px 12px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
      line-height: 32px;
      color: #374151;
      font-size: 14px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 38px;
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
      border-color: #0891b2;
      box-shadow: 0 0 0 3px rgba(8, 145, 178, .1);
    }

    .select2-dropdown {
      border: 1.5px solid #e5e7eb;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
    }

    .select2-search--dropdown .select2-search__field {
      border: 1.5px solid #e5e7eb;
      border-radius: 6px;
      padding: 8px 12px;
      font-size: 14px;
    }

    .select2-results__option {
      padding: 9px 12px;
      font-size: 14px;
    }

    .select2-results__option--highlighted {
      background-color: #0891b2 !important;
    }

    .select2-container {
      width: 100% !important;
    }

    /* ── Buttons ─────────────────────────────────────── */
    .btn {
      border-radius: 8px;
      font-weight: 600;
      transition: all .2s ease;
    }

    .btn-primary {
      background: #1a1a2e;
      border: none;
      color: #fff;
    }

    .btn-primary:hover {
      background: #2d2d4e;
      color: #fff;
    }

    .btn-secondary {
      background: #f1f5f9;
      border: 1px solid #e2e8f0;
      color: #334155;
    }

    .btn-secondary:hover {
      background: #e2e8f0;
      color: #1e293b;
    }

    .btn-success {
      background: #059669;
      border: none;
      color: #fff;
    }

    .btn-success:hover {
      background: #047857;
    }

    .btn-warning {
      background: #d97706;
      border: none;
      color: #fff;
    }

    .btn-warning:hover {
      background: #b45309;
      color: #fff;
    }

    .btn-danger {
      background: #dc2626;
      border: none;
      color: #fff;
    }

    .btn-danger:hover {
      background: #b91c1c;
    }

    .btn-info {
      background: #0891b2;
      border: none;
      color: #fff;
    }

    .btn-info:hover {
      background: #0e7490;
    }

    .btn-sm {
      padding: 5px 13px;
      font-size: 13px;
    }

    .btn-group .btn {
      border-radius: 0;
    }

    .btn-group .btn:first-child {
      border-radius: 7px 0 0 7px;
    }

    .btn-group .btn:last-child {
      border-radius: 0 7px 7px 0;
    }

    /* ── Summary Cards ───────────────────────────────── */
    .summary-card {
      border: none;
      border-radius: 12px;
      overflow: hidden;
      position: relative;
      box-shadow: 0 2px 10px rgba(0, 0, 0, .07);
    }

    .summary-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
    }

    .summary-card.card-green::before {
      background: #059669;
    }

    .summary-card.card-yellow::before {
      background: #d97706;
    }

    .summary-card.card-blue::before {
      background: #0891b2;
    }

    .summary-card.card-red::before {
      background: #dc2626;
    }

    .summary-card.card-green {
      background: #f0fdf4;
    }

    .summary-card.card-yellow {
      background: #fffbeb;
    }

    .summary-card.card-blue {
      background: #f0f9ff;
    }

    .summary-card.card-red {
      background: #fff5f5;
    }

    .summary-card .summary-icon {
      font-size: 44px;
      opacity: .12;
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
    }

    .summary-card h3 {
      font-size: 34px;
      font-weight: 800;
      margin-bottom: 0;
    }

    .summary-card p {
      font-size: 13px;
      color: #475569;
      margin-bottom: 4px;
      font-weight: 700;
    }

    .summary-card small {
      font-size: 12px;
      color: #94a3b8;
      font-weight: 500;
    }

    .card-green h3 {
      color: #059669;
    }

    .card-yellow h3 {
      color: #d97706;
    }

    .card-blue h3 {
      color: #0891b2;
    }

    .card-red h3 {
      color: #dc2626;
    }

    /* ── Data Table Card ─────────────────────────────── */
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, .07);
    }

    .data-header {
      background: #1a1a2e;
      color: #fff;
      padding: 16px 22px;
      border-radius: 12px 12px 0 0;
      margin: -1px -1px 0 -1px;
    }

    .data-header h5 {
      margin: 0;
      font-weight: 700;
      font-size: 16px;
      display: flex;
      align-items: center;
      color: #fff;
    }

    .btn-kelola-cb {
      background: #d97706;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 700;
      padding: 6px 16px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: background .15s;
    }

    .btn-kelola-cb:hover {
      background: #b45309;
      color: #fff;
    }

    /* ── Table ───────────────────────────────────────── */
    .table-responsive {
      width: 100%;
      overflow-x: auto;
    }

    #tableCuti {
      border-collapse: separate;
      border-spacing: 0;
    }

    #tableCuti thead th {
      background: #1a1a2e;
      color: rgba(255, 255, 255, .85);
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .6px;
      border: none;
      padding: 11px 12px;
      white-space: nowrap;
    }

    #tableCuti tbody td {
      padding: 11px 12px;
      vertical-align: middle;
      font-size: 13px;
      border-bottom: 1px solid #f1f3f5;
      background: #fff;
    }

    #tableCuti tbody tr:nth-child(even) td {
      background: #fafaf8;
    }

    #tableCuti tbody tr:hover td {
      background: #f0fdfb;
    }

    /* ── Badges ──────────────────────────────────────── */
    .badge {
      padding: 5px 12px;
      font-weight: 700;
      font-size: 12px;
      border-radius: 20px;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      color: #fff !important;
    }

    .badge i {
      color: #fff !important;
    }

    .badge.bg-primary {
      background: #4f46e5 !important;
    }

    .badge.bg-success {
      background: #059669 !important;
    }

    .badge.bg-warning {
      background: #d97706 !important;
    }

    .badge.bg-danger {
      background: #dc2626 !important;
    }

    .badge.bg-info {
      background: #0891b2 !important;
    }

    .badge.bg-secondary {
      background: #64748b !important;
    }

    .badge.bg-dark {
      background: #1e293b !important;
    }

    /* ── Misc ────────────────────────────────────────── */
    .page-title-box h4 {
      font-weight: 700;
      color: #1f2937;
      font-size: 22px;
    }

    #circleLoader {
      margin: 20px auto;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    @keyframes pulse {

      0%,
      100% {
        opacity: 1
      }

      50% {
        opacity: .5
      }
    }

    .loading-pulse {
      animation: pulse 2s cubic-bezier(.4, 0, .6, 1) infinite;
    }

    @media (max-width: 576px) {
      .summary-card h3 {
        font-size: 26px;
      }

      .summary-card .summary-icon {
        font-size: 34px;
      }

      #tableCuti thead th {
        padding: 9px 8px;
        font-size: 10px;
      }

      #tableCuti tbody td {
        padding: 9px 8px;
        font-size: 12px;
      }

      .badge {
        font-size: 11px !important;
        padding: 4px 9px !important;
      }
    }
  </style>
</head>

<body data-sidebar="dark" data-layout="vertical">
  <div id="layout-wrapper">
    <?php
    $this->load->view('back_partial/topbar');
    $this->load->view('back_partial/sidebar');
    ?>

    <div class="main-content">
      <div class="page-content">
        <div class="container-fluid">

          <!-- Page Title -->
          <div class="row">
            <div class="col-12">
              <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <div>
                  <h4 class="mb-sm-0 font-size-18">
                    <i class="bx bx-calendar-check me-2" style="color:#0891b2;"></i>Kelola Cuti Karyawan
                  </h4>
                  <p class="text-muted mb-0 mt-1" style="font-size:14px;">
                    <i class="bx bx-info-circle me-1"></i>Kelola dan monitor pengajuan cuti karyawan
                  </p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Kelola Cuti</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <!-- Summary Cards -->
          <div class="row">
            <div class="col-xl-3 col-md-6">
              <div class="card summary-card card-green border-0 shadow-sm">
                <div class="card-body position-relative">
                  <i class="bx bx-check-circle summary-icon text-success"></i>
                  <p class="mb-2">Total Pengajuan</p>
                  <h3 class="text-success" id="totalPengajuan">0</h3>
                  <small>Cuti</small>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-md-6">
              <div class="card summary-card card-yellow border-0 shadow-sm">
                <div class="card-body position-relative">
                  <i class="bx bx-time summary-icon text-warning"></i>
                  <p class="mb-2">Pending</p>
                  <h3 class="text-warning" id="totalPending">0</h3>
                  <small>Cuti</small>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-md-6">
              <div class="card summary-card card-blue border-0 shadow-sm">
                <div class="card-body position-relative">
                  <i class="bx bx-user-check summary-icon text-info"></i>
                  <p class="mb-2">Approved</p>
                  <h3 class="text-info" id="totalApproved">0</h3>
                  <small>Cuti</small>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-md-6">
              <div class="card summary-card card-red border-0 shadow-sm">
                <div class="card-body position-relative">
                  <i class="bx bx-x-circle summary-icon text-danger"></i>
                  <p class="mb-2">Rejected</p>
                  <h3 class="text-danger" id="totalRejected">0</h3>
                  <small>Cuti</small>
                </div>
              </div>
            </div>
          </div>

          <!-- Two-Panel Cuti Layout -->
          <div class="row">
            <div class="col-12">
              <div class="card border-0 shadow-sm" style="border-radius:14px;overflow:hidden;">
                <div class="data-header d-flex align-items-center justify-content-between">
                  <h5><i class="bx bx-list-ul me-2"></i> Data Pengajuan Cuti</h5>
                  <button type="button" class="btn-kelola-cb" onclick="showModalCutiBersama()">
                    <i class="bx bx-group"></i> Kelola Cuti Bersama
                  </button>
                </div>

                <div class="card-body p-0">
                  <div class="d-flex" style="min-height:580px;">

                    <!-- ── LEFT PANEL ── -->
                    <div id="panelKiri" style="flex:1;min-width:0;border-right:1.5px solid #f1f5f9;display:flex;flex-direction:column;">

                      <!-- Search + Filter Controls -->
                      <div style="padding:14px 16px 10px;border-bottom:1px solid #f1f5f9;">
                        <div style="display:flex;align-items:center;background:#fff;border:1.5px solid #e5e7eb;border-radius:10px;overflow:hidden;margin-bottom:10px;">
                          <span style="padding:0 10px;color:#94a3b8;"><i class="bx bx-search" style="font-size:16px;"></i></span>
                          <input type="text" id="searchKaryawan" placeholder="Cari nama atau NIP..." oninput="filterEmployeeList()" style="border:none;outline:none;width:100%;padding:8px 8px 8px 0;font-size:13px;color:#374151;">
                        </div>
                        <!-- Jabatan chips -->
                        <div id="jabatanChips" style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px;"></div>
                        <!-- Year + Status filter + Reload -->
                        <div style="display:flex;gap:8px;align-items:center;">
                          <select id="filterTahun" onchange="loadCutiData()" style="border:1.5px solid #e5e7eb;border-radius:8px;font-size:12px;padding:4px 8px;color:#374151;background:#fff;flex:1;">
                            <?php for ($y = date('Y'); $y >= date('Y') - 2; $y--) : ?>
                              <option value="<?php echo $y; ?>" <?php echo ($y == date('Y')) ? 'selected' : ''; ?>><?php echo $y; ?></option>
                            <?php endfor; ?>
                            <option value="">Semua Tahun</option>
                          </select>
                          <select id="filterStatus" onchange="loadCutiData()" style="border:1.5px solid #e5e7eb;border-radius:8px;font-size:12px;padding:4px 8px;color:#374151;background:#fff;flex:1;">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                          </select>
                          <select id="filterBulan" onchange="loadCutiData()" style="border:1.5px solid #e5e7eb;border-radius:8px;font-size:12px;padding:4px 8px;color:#374151;background:#fff;flex:1;">
                            <option value="">Semua Bulan</option>
                            <option value="01">Jan</option>
                            <option value="02">Feb</option>
                            <option value="03">Mar</option>
                            <option value="04">Apr</option>
                            <option value="05">Mei</option>
                            <option value="06">Jun</option>
                            <option value="07">Jul</option>
                            <option value="08">Agu</option>
                            <option value="09">Sep</option>
                            <option value="10">Okt</option>
                            <option value="11">Nov</option>
                            <option value="12">Des</option>
                          </select>
                        </div>
                      </div>

                      <!-- Column Labels -->
                      <div style="display:flex;align-items:center;padding:7px 16px;background:#f8fafc;border-bottom:1px solid #f1f5f9;">
                        <div style="flex:1;font-size:10px;font-weight:700;color:#94a3b8;letter-spacing:.7px;text-transform:uppercase;">KARYAWAN</div>
                        <div style="width:120px;font-size:10px;font-weight:700;color:#94a3b8;letter-spacing:.7px;text-transform:uppercase;text-align:center;">PENGGUNAAN KUOTA</div>
                        <div style="width:96px;font-size:10px;font-weight:700;color:#94a3b8;letter-spacing:.7px;text-transform:uppercase;">CUTI TERAKHIR</div>
                        <div style="width:24px;"></div>
                      </div>

                      <!-- Employee List -->
                      <div id="employeeListWrap" style="flex:1;overflow-y:auto;">
                        <div id="loadingEmp" class="text-center py-5">
                          <div class="spinner-border spinner-border-sm text-primary"></div>
                          <div class="text-muted mt-2" style="font-size:13px;">Memuat data...</div>
                        </div>
                        <div id="employeeList"></div>
                      </div>
                    </div>

                    <!-- ── RIGHT PANEL ── -->
                    <div id="panelKanan" style="flex:1;overflow-y:auto;min-width:0;border-left:none;">
                      <div id="rightPanelContent" style="padding:24px;min-height:400px;display:flex;align-items:center;justify-content:center;">
                        <div style="text-align:center;color:#cbd5e1;">
                          <i class="bx bx-user-circle" style="font-size:52px;display:block;margin-bottom:10px;"></i>
                          <div style="font-size:14px;font-weight:500;">Pilih karyawan untuk melihat detail</div>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div><!-- End container-fluid -->
      </div><!-- End page-content -->

      <?php $this->load->view('back_partial/footer'); ?>
    </div><!-- End main-content -->

  </div><!-- End layout-wrapper -->

  <!-- Modal Detail Cuti -->
  <div class="modal fade" id="modalDetailCuti" tabindex="-1" aria-labelledby="modalDetailCutiLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width:560px;">
      <div class="modal-content" style="border-radius:16px;border:none;overflow:hidden;">
        <div class="modal-header border-0 pb-2" style="background:#fff;">
          <div class="d-flex align-items-center gap-2">
            <div style="width:4px;height:22px;background:#6366f1;border-radius:2px;"></div>
            <h5 class="modal-title fw-bold mb-0" id="modalDetailCutiLabel" style="font-size:16px;color:#1e293b;">Detail Pengajuan Cuti</h5>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close" onclick="$('#modalDetailCuti').modal('hide')"></button>
        </div>
        <div class="modal-body pt-1" id="modalDetailBody">
          <!-- Content will be loaded dynamically -->
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Edit Cuti -->
  <?php $this->load->view('back/cuti/V_List_Form'); ?>

  <!-- Modal Reject Reason -->
  <div class="modal fade" id="modalReject" tabindex="-1" aria-labelledby="modalRejectLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="modalRejectLabel">
            <i class="bx bx-x-circle"></i> Tolak Pengajuan Cuti
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="rejectCutiId">
          <div class="mb-3">
            <label for="rejectionReason" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
            <textarea class="form-control" id="rejectionReason" rows="4" placeholder="Masukkan alasan penolakan..." required></textarea>
            <small class="text-muted">Alasan ini akan dikirimkan ke karyawan yang bersangkutan.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-danger" id="btnConfirmReject">
            <i class="bx bx-x-circle"></i> Tolak Cuti
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ═══ MODAL CUTI BERSAMA ═══ -->
  <div class="modal fade" id="modalCutiBersama" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header text-white" style="background:#d97706;">
          <h5 class="modal-title fw-bold">
            <i class="bx bx-group me-2"></i>Kelola Cuti Bersama
          </h5>
          <button type="button" class="btn-close btn-close-white" data-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <!-- Info banner -->
          <div class="alert alert-info mb-3" style="border-left:4px solid #3b82f6;border-radius:10px;">
            <i class="bx bx-info-circle me-2"></i>
            <strong>Cuti Bersama</strong> tidak mengurangi jatah cuti tahunan karyawan. Karyawan yang
            <strong>tidak dipilih</strong> akan tetap masuk kerja seperti biasa.
          </div>

          <!-- Form input atas -->
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Nama Event / Keterangan <span class="text-danger">*</span></label>
              <input type="text" id="cbNamaEvent" class="form-control" placeholder="Contoh: Lebaran 2026, Libur Natal, dll" maxlength="100">
            </div>
            <div class="col-md-2">
              <label class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
              <input type="date" id="cbTanggalMulai" class="form-control" onchange="hitungHariCutiBersama()">
            </div>
            <div class="col-md-2">
              <label class="form-label fw-semibold">Tanggal Selesai <span class="text-danger">*</span></label>
              <input type="date" id="cbTanggalSelesai" class="form-control" onchange="hitungHariCutiBersama()">
            </div>
            <div class="col-md-2">
              <label class="form-label fw-semibold">Jenis Cuti <span class="text-danger">*</span></label>
              <select id="cbJenisCuti" class="form-control">
                <option value="cuti_bersama">Cuti Bersama</option>
                <option value="tahunan">Tahunan</option>
                <option value="sakit">Sakit</option>
                <option value="izin">Izin Khusus</option>
              </select>
            </div>
            <div class="col-12">
              <div id="cbInfoHari" class="alert alert-primary py-2 mb-0" style="display:none;border-radius:8px;">
                <i class="bx bx-calendar-week me-1"></i> Jumlah hari: <strong id="cbJumlahHari">0</strong> hari
              </div>
            </div>
          </div>

          <!-- Tabs -->
          <ul class="nav nav-tabs mb-3" id="cbTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active fw-semibold" id="cb-tab-pilih" data-tab="tab-pilih" type="button" role="tab" onclick="cbSwitchTab('tab-pilih')">
                <i class="bx bx-check-square me-1"></i>Pilih Karyawan
                <span id="cbCountBadge" class="badge ms-1" style="background:#f59e0b;color:#1e293b;font-size:11px;">0 dipilih</span>
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link fw-semibold" id="cb-tab-preview" data-tab="tab-preview" type="button" role="tab" onclick="cbSwitchTab('tab-preview')">
                <i class="bx bx-table me-1"></i>Preview Tabel
                <span class="badge ms-1 bg-secondary" id="cbTotalBadge" style="font-size:11px;">0 total</span>
              </button>
            </li>
          </ul>

          <!-- TAB 1: Pilih Karyawan -->
          <div id="tab-pilih" class="cb-tab-pane">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
              <div class="card-header d-flex align-items-center justify-content-between" style="background:#f8fafc;border-radius:12px 12px 0 0;border-bottom:2px solid #e2e8f0;">
                <h6 class="mb-0 fw-bold text-dark">
                  <i class="bx bx-user-check me-2 text-warning"></i>Karyawan yang Mendapat Cuti Bersama
                </h6>
                <div class="d-flex gap-2 align-items-center">
                  <button type="button" class="btn btn-sm btn-outline-success" onclick="cbSelectAll(true)" style="border-radius:8px;">
                    <i class="bx bx-check-square me-1"></i>Pilih Semua
                  </button>
                  <button type="button" class="btn btn-sm btn-outline-secondary" onclick="cbSelectAll(false)" style="border-radius:8px;">
                    <i class="bx bx-square me-1"></i>Hapus Semua
                  </button>
                </div>
              </div>
              <div class="card-body p-3">
                <input type="text" id="cbSearchKaryawan" class="form-control form-control-sm mb-3" placeholder="Cari nama karyawan..." oninput="cbFilterKaryawan(this.value)" style="border-radius:8px;">
                <div id="cbKaryawanList" class="row g-2" style="max-height:360px;overflow-y:auto;">
                  <div class="text-center text-muted py-4">
                    <div class="spinner-border spinner-border-sm text-warning me-2"></div> Memuat daftar karyawan...
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- TAB 2: Preview Tabel -->
          <div id="tab-preview" class="cb-tab-pane" style="display:none;">
            <!-- Summary pills -->
            <div class="d-flex gap-3 mb-3 flex-wrap">
              <div class="px-3 py-2 rounded-3 fw-semibold" style="background:#dcfce7;color:#166534;font-size:13px;border:1px solid #86efac;">
                <i class="bx bx-group me-1"></i> Cuti Bersama: <strong id="cbPreviewCountCuti">0</strong> karyawan
              </div>
              <div class="px-3 py-2 rounded-3 fw-semibold" style="background:#f1f5f9;color:#475569;font-size:13px;border:1px solid #cbd5e1;">
                <i class="bx bx-briefcase-alt me-1"></i> Masuk Kerja: <strong id="cbPreviewCountMasuk">0</strong> karyawan
              </div>
              <div class="px-3 py-2 rounded-3 fw-semibold" style="background:#eff6ff;color:#1d4ed8;font-size:13px;border:1px solid #93c5fd;">
                <i class="bx bx-user me-1"></i> Total: <strong id="cbPreviewCountTotal">0</strong> karyawan
              </div>
            </div>
            <!-- Search preview -->
            <input type="text" id="cbSearchPreview" class="form-control form-control-sm mb-2" placeholder="Cari nama karyawan..." oninput="cbFilterPreview(this.value)" style="border-radius:8px;">
            <!-- Table -->
            <div style="max-height:380px;overflow-y:auto;border-radius:10px;border:1px solid #e2e8f0;">
              <table class="table table-sm mb-0" id="cbPreviewTable" style="font-size:13px;">
                <thead style="position:sticky;top:0;z-index:1;">
                  <tr style="background:#f8fafc;">
                    <th class="text-center" style="width:45px;padding:10px 8px;">No</th>
                    <th style="padding:10px 8px;">Nama Karyawan</th>
                    <th class="text-center" style="padding:10px 8px;width:160px;">Status</th>
                  </tr>
                </thead>
                <tbody id="cbPreviewBody">
                  <tr>
                    <td colspan="3" class="text-center text-muted py-3">Belum ada data</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="alert alert-warning mt-3 mb-0" id="cbAlertBelumPilih" style="display:none;border-radius:8px;">
            <i class="bx bx-error me-2"></i> Pilih minimal satu karyawan terlebih dahulu.
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-outline-primary btn-sm" onclick="cbSwitchTab('tab-preview')" style="border-radius:8px;">
            <i class="bx bx-table me-1"></i> Lihat Preview
          </button>
          <button type="button" class="btn btn-warning fw-bold text-dark" id="btnSimpanCutiBersama" onclick="simpanCutiBersama()">
            <i class="bx bx-save me-1"></i> Simpan Cuti Bersama
          </button>
        </div>
      </div>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>
  <script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/shCircleLoader/jquery.shCircleLoader-min.js'); ?>"></script>
  <!-- Select2 for Searchable Dropdown -->
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <?php $this->load->view('back/cuti/V_List_js'); ?>

</body>

</html>