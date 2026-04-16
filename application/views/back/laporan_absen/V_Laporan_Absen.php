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
    .filter-section {
      background: #ffffff;
      padding: 25px;
      border-radius: 12px;
      margin-bottom: 25px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
      border: 1px solid #e1e4e8;
    }

    .filter-section .form-label {
      color: #495057;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 8px;
    }

    .filter-section .form-control,
    .filter-section .form-select {
      border-radius: 6px;
      border: 1px solid #ced4da;
      padding: 10px 15px;
      font-size: 14px;
      transition: all 0.3s;
      background: #ffffff;
    }

    /* Select2 Custom Styling */
    .select2-container--default .select2-selection--single {
      border: 1px solid #ced4da;
      border-radius: 6px;
      height: 42px;
      padding: 5px 15px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
      line-height: 30px;
      color: #495057;
      font-size: 14px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 40px;
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
      border-color: #667eea;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }

    .select2-dropdown {
      border: 1px solid #ced4da;
      border-radius: 6px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .select2-search--dropdown .select2-search__field {
      border: 1px solid #ced4da;
      border-radius: 4px;
      padding: 8px 12px;
    }

    .select2-results__option {
      padding: 10px 15px;
      font-size: 14px;
    }

    .select2-results__option--highlighted {
      background-color: #667eea !important;
    }

    .select2-container {
      width: 100% !important;
    }

    .filter-section .form-control:focus,
    .filter-section .form-select:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
      background: #ffffff;
    }

    .filter-actions {
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid #e9ecef;
    }

    .filter-actions .btn {
      padding: 10px 25px;
      font-weight: 600;
      border-radius: 8px;
      transition: all 0.3s;
    }

    .filter-actions .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .filter-row {
      margin-bottom: 15px;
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

    /* Icon styling in labels */
    .filter-section .form-label i {
      opacity: 0.9;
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

    /* Page title styling */
    /* .page-title-box {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 25px;
      border-radius: 15px;
      margin-bottom: 20px;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    } */

    .page-title-box h4 {
      color: #292727;
      font-weight: 700;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .page-title-box p {
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 0;
    }

    .page-title-box .breadcrumb {
      background: rgba(255, 255, 255, 0.15);
      padding: 8px 15px;
      border-radius: 8px;
      margin-bottom: 0;
    }

    .page-title-box .breadcrumb-item,
    .page-title-box .breadcrumb-item a {
      color: #000000;
      font-weight: 500;
    }

    .page-title-box .breadcrumb-item.active {
      color: rgba(0, 0, 0, 0.8);
    }

    .page-title-box .breadcrumb-item+.breadcrumb-item::before {
      color: rgba(0, 0, 0, 0.6);
    }

    .btn-export {
      margin-right: 5px;
    }

    .table-container {
      background: white;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
      border: 1px solid #e1e4e8;
    }

    /* Card styling improvements */
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .card-body {
      position: relative;
      z-index: 1;
    }

    /* Pivot Table Styles */
    #tableAbsensiHarian,
    #tableAbsensiBulanan {
      font-size: 11px;
      border: 2px solid #dee2e6 !important;
    }

    #tableAbsensiHarian thead th,
    #tableAbsensiBulanan thead th {
      font-size: 10px;
      padding: 10px 6px;
      vertical-align: middle;
      text-align: center;
      white-space: nowrap;
      border: 1px solid #dee2e6 !important;
      font-weight: 600;
    }

    #tableAbsensiHarian tbody td,
    #tableAbsensiBulanan tbody td {
      padding: 8px 6px;
      border: 1px solid #dee2e6 !important;
      /* font-size removed to allow inline styles from JS to work */
    }

    /* Header Colors - More Contrast */
    .bg-info {
      background-color: #0d6efd !important;
      color: white !important;
    }

    .bg-secondary {
      background-color: #6c757d !important;
      color: white !important;
    }

    .bg-success {
      background-color: #198754 !important;
      color: white !important;
    }

    .bg-warning {
      background-color: #ffc107 !important;
      color: #000 !important;
    }

    .bg-danger {
      background-color: #dc3545 !important;
      color: white !important;
    }

    .bg-primary {
      background-color: #0d6efd !important;
      color: white !important;
    }

    /* Cell Background Colors */
    .cell-regular {
      background-color: #d1f2eb !important;
    }

    .cell-backup {
      background-color: #fff3cd !important;
    }

    .cell-ot {
      background-color: #cfe2ff !important;
    }

    /* Table Dark Header */
    .table-dark {
      background-color: #212529 !important;
      color: white !important;
    }

    /* Alternating Row Colors */
    #tableAbsensiHarian tbody tr:nth-child(even),
    #tableAbsensiBulanan tbody tr:nth-child(even) {
      background-color: #f8f9fa;
    }

    #tableAbsensiHarian tbody tr:hover,
    #tableAbsensiBulanan tbody tr:hover {
      background-color: #e9ecef;
      transition: all 0.2s;
    }

    /* Sticky Columns for Better Scrolling */
    #tableAbsensiHarian thead th,
    #tableAbsensiBulanan thead th,
    #tableAbsensiHarian tbody td,
    #tableAbsensiBulanan tbody td {
      position: relative;
    }

    /* Add shadow to sticky columns */
    #tableAbsensiHarian thead th[style*="position: sticky"],
    #tableAbsensiBulanan thead th[style*="position: sticky"],
    #tableAbsensiHarian tbody td[style*="position: sticky"],
    #tableAbsensiBulanan tbody td[style*="position: sticky"] {
      box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
    }

    /* Ensure table-responsive allows horizontal scroll */
    .table-responsive {
      overflow-x: auto;
      overflow-y: visible;
      -webkit-overflow-scrolling: touch;
    }

    /* Tab Styles */
    .nav-tabs {
      border-bottom: 3px solid #e9ecef;
      margin-bottom: 20px;
    }

    .nav-tabs .nav-link {
      cursor: pointer;
      border: 2px solid transparent;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
      transition: all 0.3s;
      padding: 12px 24px;
      font-weight: 600;
      color: #6c757d;
    }

    .nav-tabs .nav-link:hover {
      border-color: #e9ecef #e9ecef #dee2e6;
      background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
      color: #495057;
    }

    .nav-tabs .nav-link.active {
      color: #667eea;
      background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
      border-color: #667eea #667eea #fff;
      font-weight: 700;
      box-shadow: 0 -3px 10px rgba(102, 126, 234, 0.15);
    }

    .nav-tabs .nav-link .badge {
      font-size: 11px;
      padding: 3px 7px;
      vertical-align: middle;
    }

    .tab-content>.tab-pane {
      display: none;
    }

    .tab-content>.active {
      display: block;
    }

    /* Floating summary cards (timbul) - tuned to avoid overlapping filter */
    .summary-floating {
      margin-top: 12px;
      /* display below filter */
      position: relative;
      z-index: 20;
      padding-left: 18px;
      padding-right: 18px;
    }

    .summary-floating .summary-card {
      border-radius: 10px;
      box-shadow: 0 10px 24px rgba(34, 41, 47, 0.06);
      transform: translateY(-8px);
      /* subtle lift */
      transition: transform 180ms ease, box-shadow 180ms ease;
      background-clip: padding-box;
    }

    .summary-floating .summary-card:hover {
      transform: translateY(-12px);
      box-shadow: 0 14px 36px rgba(34, 41, 47, 0.10);
    }

    /* Provide extra bottom spacing on filter so floating cards have room */
    .filter-section {
      padding-bottom: 120px;
    }

    /* ===== Multi-Select Dropdown Jabatan ===== */
    .jabatan-multiselect-wrapper {
      position: relative;
    }

    .jabatan-multiselect-trigger {
      cursor: pointer;
      border: 1px solid #ced4da;
      border-radius: 6px;
      padding: 8px 12px;
      font-size: 14px;
      background: #ffffff;
      user-select: none;
      display: flex;
      justify-content: space-between;
      align-items: center;
      min-height: 42px;
      transition: border-color 0.2s, box-shadow 0.2s;
      color: #495057;
    }

    .jabatan-multiselect-trigger:hover,
    .jabatan-multiselect-trigger.active {
      border-color: #80bdff;
      box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.2);
    }

    .jabatan-multiselect-panel {
      display: none;
      position: absolute;
      z-index: 9999;
      top: calc(100% + 2px);
      left: 0;
      right: 0;
      background: #fff;
      border: 1px solid #ced4da;
      border-radius: 6px;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
      max-height: 230px;
      overflow-y: auto;
    }

    .jabatan-multiselect-panel.open {
      display: block;
    }

    .jabatan-multiselect-actions {
      padding: 7px 12px;
      border-bottom: 1px solid #e9ecef;
      background: #f8f9fa;
      font-size: 12px;
      position: sticky;
      top: 0;
      z-index: 1;
    }

    .jabatan-multiselect-actions a {
      color: #007bff;
      text-decoration: none;
      font-weight: 600;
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
      font-size: 13px;
      transition: background 0.12s;
    }

    .jabatan-checkbox-item:hover {
      background: #eef4ff;
    }

    .jabatan-checkbox-item input[type="checkbox"] {
      cursor: pointer;
      accent-color: #007bff;
      width: 15px;
      height: 15px;
      flex-shrink: 0;
    }

    .jabatan-trigger-text {
      flex: 1;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .jabatan-trigger-count {
      background: #007bff;
      color: #fff;
      border-radius: 10px;
      padding: 1px 7px;
      font-size: 11px;
      font-weight: 700;
      margin-left: 6px;
      flex-shrink: 0;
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

          <!-- Filter Section -->
          <div class="row">
            <div class="col-12">
              <div class="filter-section">
                <!-- Baris 1: Tanggal -->
                <div class="row filter-row">
                  <div class="col-lg-3 col-md-6 mb-3">
                    <label class="form-label">
                      <i class="bx bx-calendar me-1"></i> Dari Tanggal
                    </label>
                    <div class="input-group date" id="dpTanggalMulai">
                      <input type="text" class="form-control" id="tanggalMulai" placeholder="dd/mm/yyyy" autocomplete="off">
                      <span class="input-group-append">
                        <span class="input-group-text" style="cursor:pointer;"><i class="bx bx-calendar"></i></span>
                      </span>
                    </div>
                  </div>

                  <div class="col-lg-3 col-md-6 mb-3">
                    <label class="form-label">
                      <i class="bx bx-calendar-check me-1"></i> Sampai Tanggal
                    </label>
                    <div class="input-group date" id="dpTanggalSelesai">
                      <input type="text" class="form-control" id="tanggalSelesai" placeholder="dd/mm/yyyy" autocomplete="off">
                      <span class="input-group-append">
                        <span class="input-group-text" style="cursor:pointer;"><i class="bx bx-calendar-check"></i></span>
                      </span>
                    </div>
                  </div>

                  <div class="col-lg-3 col-md-6 mb-3">
                    <label class="form-label">
                      <i class="bx bx-user me-1"></i> Karyawan
                    </label>
                    <select class="form-select" id="filterKaryawan">
                      <option value="">Semua Karyawan</option>
                    </select>
                  </div>

                  <div class="col-lg-3 col-md-6 mb-3">
                    <label class="form-label">
                      <i class="bx bx-briefcase me-1"></i> Jabatan
                    </label>
                    <div class="jabatan-multiselect-wrapper" id="jabatanMultiselectWrapper">
                      <div class="jabatan-multiselect-trigger" id="jabatanMultiselectTrigger">
                        <span class="jabatan-trigger-text" id="jabatanTriggerLabel">- Semua Jabatan -</span>
                        <i class="bx bx-chevron-down ms-1" id="jabatanChevron"></i>
                      </div>
                      <div class="jabatan-multiselect-panel" id="jabatanMultiselectPanel">
                        <div class="jabatan-multiselect-actions">
                          <a href="#" id="jabatanSelectAll">Pilih Semua</a>
                          &nbsp;|&nbsp;
                          <a href="#" id="jabatanClearAll">Hapus Semua</a>
                        </div>
                        <div id="jabatanCheckboxList">
                          <!-- populated by JS -->
                        </div>
                      </div>
                    </div>
                    <!-- hidden field used by getFilterParams() -->
                    <input type="hidden" id="filterJabatan" value="">
                  </div>
                </div>

                <!-- Action Buttons -->
                <div class="row filter-actions">
                  <div class="col-12">
                    <button type="button" class="btn btn-primary btn-lg" id="btnTampilkan">
                      <i class="bx bx-search-alt me-1"></i> Tampilkan Data
                    </button>
                    <button type="button" class="btn btn-secondary btn-lg ms-2" id="btnReset">
                      <i class="bx bx-reset me-1"></i> Reset Filter
                    </button>
                    <button type="button" class="btn btn-success btn-lg ms-2" id="btnExportExcel" style="display:none;">
                      <i class="bx bx-download me-1"></i> Export Excel
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Summary Statistics -->
          <div class="row summary-floating" id="summarySection" style="display:none;">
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
                <div class="mb-3">
                  <h5 class="mb-0">
                    <i class="bx bx-table"></i> Data Absensi
                  </h5>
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
                <div class="mt-3 p-3" style="background: #f8fafb; border-radius: 8px; border-left: 4px solid #7c9cbf;">
                  <h6 class="mb-2" style="color: #5a6c7d;"><i class="bx bx-info-circle"></i> Keterangan:</h6>
                  <div class="row">
                    <div class="col-md-3">
                      <strong style="color: #5a6c7d;">Status Kehadiran:</strong><br>
                      <span class="badge me-1" style="background: #a8dabc; color: #1e5631;">HADIR</span>
                      <span class="badge me-1" style="background: #ffd89b; color: #7d4f01;">TELAT</span>
                      <span class="badge me-1" style="background: #ffb3ba; color: #8b1e2b;">ALFA</span>
                    </div>
                    <div class="col-md-3">
                      <strong style="color: #5a6c7d;">Kategori Absen:</strong><br>
                      <span class="badge me-1" style="background: #e8f4f0; color: #2d6a4f; border: 1px solid #d4e9e2;">REGULAR</span>
                      <span class="badge me-1" style="background: #fff9e6; color: #7d6608; border: 1px solid #f5ebc7;">BACKUP</span>
                      <span class="badge me-1" style="background: #a8c5dd; color: #1e4d6b;">OT</span>
                    </div>
                    <div class="col-md-2">
                      <strong style="color: #5a6c7d;">Lainnya:</strong><br>
                      <span class="badge me-1" style="background: #a8d8ea; color: #1e5f7a;">CUTI</span>
                      <span class="badge me-1" style="background: #b8c5d6; color: #3a4a5c;">IZIN</span>
                    </div>
                    <div class="col-md-4">
                      <strong style="color: #5a6c7d;">Hari Libur:</strong><br>
                      <span class="badge me-1" style="background: #ffb3ba; color: #8b1e2b;"><i class="bx bx-sun"></i> Weekend 🏖️</span>
                      <span class="badge me-1" style="background: #ff9199; color: #8b1e2b;"><i class="bx bx-party"></i> Libur Nasional 🇮🇩</span>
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
  <script src="<?php echo base_url('assets_back/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
  <!-- Select2 for Searchable Dropdown -->
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <?php $this->load->view('back/laporan_absen/V_Laporan_Absen_js'); ?>

</body>

</html>