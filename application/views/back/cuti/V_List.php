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
    /* Modern Page Styling */
    body {
      background: #f5f7fb;
    }

    /* Filter Section - Modern Design */
    .filter-section {
      background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
      padding: 30px;
      border-radius: 15px;
      margin-bottom: 30px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
      border: none;
      position: relative;
      overflow: hidden;
    }

    .filter-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }

    .filter-section .form-label {
      color: #374151;
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 10px;
      display: block;
      width: 100%;
    }

    .filter-section .form-control,
    .filter-section .form-select {
      border-radius: 10px;
      border: 2px solid #e5e7eb;
      padding: 12px 18px;
      font-size: 14px;
      transition: all 0.3s;
      background: #ffffff;
      display: block;
      width: 100%;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .filter-section .form-control:focus,
    .filter-section .form-select:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
      background: #ffffff;
      outline: none;
    }

    .filter-actions {
      margin-top: 25px;
      padding-top: 25px;
      border-top: 2px solid #f3f4f6;
    }

    .filter-actions .btn {
      padding: 12px 30px;
      font-weight: 600;
      border-radius: 10px;
      transition: all 0.3s;
      font-size: 14px;
      border: none;
    }

    .filter-actions .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .filter-row {
      margin-bottom: 15px;
    }

    /* Icon styling in labels */
    .filter-section .form-label i {
      opacity: 0.7;
      color: #667eea;
      margin-right: 2px;
    }

    /* Select2 Custom Styling */
    .select2-container--default .select2-selection--single {
      border: 2px solid #e5e7eb;
      border-radius: 10px;
      height: 48px;
      padding: 5px 15px;
      transition: all 0.3s;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
      line-height: 36px;
      color: #374151;
      font-size: 14px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 46px;
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
      border-color: #667eea;
      box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .select2-dropdown {
      border: 2px solid #e5e7eb;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .select2-search--dropdown .select2-search__field {
      border: 2px solid #e5e7eb;
      border-radius: 8px;
      padding: 10px 15px;
      font-size: 14px;
    }

    .select2-search--dropdown .select2-search__field:focus {
      border-color: #667eea;
      outline: none;
    }

    .select2-results__option {
      padding: 12px 15px;
      font-size: 14px;
    }

    .select2-results__option--highlighted {
      background-color: #667eea !important;
      color: white;
    }

    .select2-container {
      width: 100% !important;
    }

    /* Card Improvements */
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
    }

    .card:hover {
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
    }

    /* Button Improvements */
    .btn {
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-sm {
      padding: 6px 14px;
      font-size: 13px;
    }

    .btn-group .btn {
      border-radius: 0;
    }

    .btn-group .btn:first-child {
      border-radius: 8px 0 0 8px;
    }

    .btn-group .btn:last-child {
      border-radius: 0 8px 8px 0;
    }

    .btn-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
    }

    .btn-success {
      background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
      border: none;
    }

    .btn-warning {
      background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
      border: none;
      color: white;
    }

    .btn-danger {
      background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
      border: none;
    }

    .btn-info {
      background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
      border: none;
    }

    /* Page Title */
    .page-title-box h4 {
      font-weight: 700;
      color: #1f2937;
      font-size: 24px;
    }

    /* Better spacing for form elements */
    .filter-section .mb-3 {
      margin-bottom: 1rem !important;
    }

    @media (min-width: 992px) {
      .filter-section .mb-3 {
        margin-bottom: 0 !important;
      }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .filter-section {
        padding: 20px 15px;
      }

      .filter-actions .btn {
        width: 100%;
        margin: 5px 0 !important;
      }

      .filter-section .form-label {
        font-size: 12px;
      }
    }

    /* Modern Summary Cards */
    .summary-card {
      border: none;
      border-radius: 15px;
      transition: all 0.3s ease;
      overflow: hidden;
      position: relative;
    }

    .summary-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, var(--card-color-start), var(--card-color-end));
    }

    .summary-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .summary-card.card-green {
      --card-color-start: #10b981;
      --card-color-end: #34d399;
      background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
    }

    .summary-card.card-yellow {
      --card-color-start: #f59e0b;
      --card-color-end: #fbbf24;
      background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    }

    .summary-card.card-blue {
      --card-color-start: #3b82f6;
      --card-color-end: #60a5fa;
      background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    }

    .summary-card.card-red {
      --card-color-start: #ef4444;
      --card-color-end: #f87171;
      background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    }

    .summary-card .summary-icon {
      font-size: 48px;
      opacity: 0.15;
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
    }

    .summary-card h3 {
      font-size: 36px;
      font-weight: 800;
      margin-bottom: 0;
      letter-spacing: -0.5px;
    }

    .summary-card p {
      font-size: 14px;
      color: #6b7280;
      margin-bottom: 5px;
      font-weight: 600;
    }

    .summary-card small {
      font-size: 12px;
      color: #9ca3af;
      font-weight: 500;
    }

    /* Modern Data Section Header */
    .data-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 20px 25px;
      border-radius: 15px 15px 0 0;
      margin: -1px -1px 0 -1px;
      box-shadow: 0 2px 10px rgba(102, 126, 234, 0.3);
    }

    .data-header h5 {
      margin: 0;
      font-weight: 700;
      font-size: 18px;
      display: flex;
      align-items: center;
    }

    .data-header h5 i {
      font-size: 24px;
      margin-right: 10px;
    }

    .data-tabs {
      display: inline-flex;
      gap: 10px;
      margin-left: 20px;
    }

    .data-tab {
      background: rgba(255, 255, 255, 0.15);
      padding: 8px 20px;
      border-radius: 8px;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.3s;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .data-tab.active {
      background: white;
      color: #667eea;
      font-weight: 700;
      border-color: white;
    }

    /* Modern Table Styling */
    .table-responsive {
      width: 100%;
      overflow-x: auto;
    }

    #tableCuti {
      border-collapse: separate;
      border-spacing: 0;
    }

    #tableCuti thead th {
      background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
      color: #374151;
      font-weight: 700;
      font-size: 13px;
      border-bottom: 3px solid #667eea;
      padding: 16px 12px;
      text-align: center;
      white-space: nowrap;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    #tableCuti tbody td {
      padding: 16px 12px;
      vertical-align: middle;
      font-size: 14px;
      border-bottom: 1px solid #f3f4f6;
      background: white;
    }

    #tableCuti tbody tr {
      transition: all 0.2s ease;
    }

    #tableCuti tbody tr:hover {
      background: linear-gradient(135deg, #fefefe 0%, #f9fafb 100%);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      transform: scale(1.01);
    }

    /* Improved Badge Styling with Larger Fonts */
    .badge {
      padding: 8px 16px;
      font-weight: 600;
      font-size: 13px;
      border-radius: 8px;
      letter-spacing: 0.3px;
      display: inline-block;
      line-height: 1.4;
      color: #ffffff !important;
    }

    .badge i {
      color: #ffffff !important;
      opacity: 0.95;
    }

    /* Ensure all badge variants have white text */
    .badge,
    .badge * {
      color: #ffffff !important;
    }

    .badge.bg-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
      box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
      color: #ffffff !important;
    }

    .badge.bg-success {
      background: linear-gradient(135deg, #10b981 0%, #34d399 100%) !important;
      box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
      color: #ffffff !important;
    }

    .badge.bg-warning {
      background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%) !important;
      box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
      color: #ffffff !important;
    }

    .badge.bg-danger {
      background: linear-gradient(135deg, #ef4444 0%, #f87171 100%) !important;
      box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
      color: #ffffff !important;
    }

    .badge.bg-info {
      background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%) !important;
      box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
      color: #ffffff !important;
    }

    .badge.bg-secondary {
      background: linear-gradient(135deg, #6b7280 0%, #9ca3af 100%) !important;
      box-shadow: 0 2px 8px rgba(107, 114, 128, 0.3);
      color: #ffffff !important;
    }

    .badge.bg-dark {
      background: linear-gradient(135deg, #374151 0%, #4b5563 100%) !important;
      box-shadow: 0 2px 8px rgba(55, 65, 81, 0.3);
      color: #ffffff !important;
    }

    /* Additional Responsive Improvements for Mobile */
    @media (max-width: 576px) {
      .summary-card {
        margin-bottom: 15px;
      }

      .summary-card h3 {
        font-size: 28px;
      }

      .summary-card .summary-icon {
        font-size: 36px;
      }

      .data-header h5 {
        font-size: 15px;
      }

      .data-header h5 i {
        font-size: 20px;
      }

      .data-tabs {
        display: none;
      }

      #tableCuti {
        font-size: 12px;
      }

      #tableCuti thead th {
        padding: 12px 8px;
        font-size: 11px;
      }

      #tableCuti tbody td {
        padding: 10px 8px;
        font-size: 12px;
      }

      .badge {
        font-size: 11px !important;
        padding: 6px 12px !important;
        color: #ffffff !important;
      }

      .badge i {
        color: #ffffff !important;
      }

      .btn-sm {
        padding: 5px 10px;
        font-size: 11px;
      }

      .btn-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
      }

      .btn-group .btn {
        border-radius: 8px !important;
      }
    }

    /* Circle Loader Styling */
    #circleLoader {
      margin: 20px auto;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    #loadingRow td {
      background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    }

    /* Loading Animation */
    @keyframes pulse {

      0%,
      100% {
        opacity: 1;
      }

      50% {
        opacity: 0.5;
      }
    }

    .loading-pulse {
      animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    /* Smooth transitions */
    * {
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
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
                    <i class="bx bx-calendar-check me-2" style="color: #667eea;"></i>Kelola Cuti Karyawan
                  </h4>
                  <p class="text-muted mb-0 mt-1" style="font-size: 14px;">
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

          <!-- Filter Row -->
          <div class="row">
            <div class="col-12">
              <div class="filter-section">
                <div class="d-flex align-items-center justify-content-between mb-4">
                  <h6 class="mb-0" style="color: #374151; font-weight: 700; font-size: 16px;">
                    <i class="bx bx-filter-alt me-2" style="color: #667eea; font-size: 20px;"></i>
                    Filter Laporan Pengajuan Cuti
                  </h6>
                  <small class="text-muted">
                    <i class="bx bx-calendar me-1"></i>Berdasarkan periode
                  </small>
                </div>
                <div class="row filter-row">
                  <div class="col-lg-3 col-md-6 mb-3">
                    <label class="form-label">
                      <i class="bx bx-check-circle me-1"></i> Status Approval
                    </label>
                    <select class="form-select" id="filterStatus">
                      <option value="">Semua Status</option>
                      <option value="pending">Pending</option>
                      <option value="approved">Approved</option>
                      <option value="rejected">Rejected</option>
                    </select>
                  </div>

                  <div class="col-lg-3 col-md-6 mb-3">
                    <label class="form-label">
                      <i class="bx bx-calendar me-1"></i> Tahun
                    </label>
                    <select class="form-select" id="filterTahun">
                      <option value="">Semua Tahun</option>
                      <?php for ($y = date('Y'); $y >= date('Y') - 2; $y--) : ?>
                        <option value="<?php echo $y; ?>" <?php echo ($y == date('Y')) ? 'selected' : ''; ?>><?php echo $y; ?></option>
                      <?php endfor; ?>
                    </select>
                  </div>

                  <div class="col-lg-3 col-md-6 mb-3">
                    <label class="form-label">
                      <i class="bx bx-calendar-event me-1"></i> Bulan
                    </label>
                    <select class="form-select" id="filterBulan">
                      <option value="">Semua Bulan</option>
                      <option value="01">Januari</option>
                      <option value="02">Februari</option>
                      <option value="03">Maret</option>
                      <option value="04">April</option>
                      <option value="05">Mei</option>
                      <option value="06">Juni</option>
                      <option value="07">Juli</option>
                      <option value="08">Agustus</option>
                      <option value="09">September</option>
                      <option value="10">Oktober</option>
                      <option value="11">November</option>
                      <option value="12">Desember</option>
                    </select>
                  </div>
                </div>

                <!-- Action Buttons -->
                <div class="row filter-actions">
                  <div class="col-12">
                    <button type="button" class="btn btn-primary btn-sm" id="btnFilter">
                      <i class="bx bx-search-alt me-1"></i> Tampilkan Data
                    </button>

                    <button type="button" class="btn btn-secondary btn-sm" id="btnResetFilter">
                      <i class="bx bx me-1"></i> Reset Filter
                    </button>
                  </div>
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

          <!-- Table -->
          <div class="row">
            <div class="col-12">
              <div class="card border-0 shadow-sm">
                <div class="data-header d-flex align-items-center justify-content-between">
                  <h5 style="color: #ffffff;"><i class="bx bx-list-ul me-2"></i> Data Pengajuan Cuti</h5>
                  <button type="button" class="btn btn-warning btn-sm fw-bold" onclick="showModalCutiBersama()" style="border-radius:10px;color:#1e293b;">
                    <i class="bx bx-group me-1"></i> Kelola Cuti Bersama
                  </button>
                </div>
                <div class="card-body">
                  <!-- Per Page + Search Info Bar -->
                  <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                      <label class="mb-0 text-muted" style="font-size:14px;white-space:nowrap;">Tampilkan</label>
                      <select id="perPageSelect" class="form-select form-select-sm" style="width:75px;border-radius:8px;font-size:14px;">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                      </select>
                      <label class="mb-0 text-muted" style="font-size:14px;white-space:nowrap;">entri</label>
                    </div>
                    <div id="tableInfoText" class="text-muted" style="font-size:13px;"></div>
                  </div>

                  <div class="table-responsive">
                    <table class="table align-middle table-hover mb-0" id="tableCuti">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Nama Karyawan</th>
                          <th>Status</th>
                          <th style="min-width: 150px;">Tanggal Mulai</th>
                          <th style="min-width: 150px;">Tanggal Selesai</th>
                          <th>Jumlah Hari</th>
                          <th>Jenis</th>
                          <th style="min-width: 200px;">Karyawan Pengganti</th>
                          <th style="min-width: 200px;">Keterangan</th>
                          <th>Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="cutiTableBody">
                        <tr id="loadingRow">
                          <td colspan="10" class="text-center py-5">
                            <div id="circleLoader"></div>
                            <p class="mt-3 text-muted" style="font-size: 14px; font-weight: 500;">Memuat data cuti...</p>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <!-- Pagination Controls -->
                  <div class="d-flex align-items-center justify-content-between mt-3 flex-wrap gap-2">
                    <div id="paginationInfoBottom" class="text-muted" style="font-size:13px;"></div>
                    <nav>
                      <ul class="pagination pagination-sm mb-0" id="paginationControls" style="gap:4px;"></ul>
                    </nav>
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
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalDetailCutiLabel">
            <i class="bx bx-info-circle"></i> Detail Pengajuan Cuti
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close" onclick="$('#modalDetailCuti').modal('hide')"></button>
        </div>
        <div class="modal-body" id="modalDetailBody">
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
        <div class="modal-header text-white" style="background:linear-gradient(135deg,#f59e0b,#d97706);">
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