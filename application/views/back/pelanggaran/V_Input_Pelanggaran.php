<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    .color-badge {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 12px;
      font-size: 12px;
      font-weight: 500;
    }

    .table-responsive {
      width: 100%;
      overflow-x: auto;
    }

    #datatable {
      width: 100% !important;
    }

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
              <div class="card">
                <div class="card-body py-3">
                  <div class="row g-2 align-items-end">
                    <div class="col-sm-2 col-6">
                      <label class="form-label mb-1 small">Dari Tanggal</label>
                      <input type="date" id="fTglAwal" class="form-control form-control-sm" value="<?php echo date('Y-m-01'); ?>">
                    </div>
                    <div class="col-sm-2 col-6">
                      <label class="form-label mb-1 small">Sampai Tanggal</label>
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
                      <label class="form-label mb-1 small">Karyawan</label>
                      <select id="fKaryawan" class="form-control form-control-sm">
                        <option value="">Semua Karyawan</option>
                      </select>
                    </div>
                    <div class="col-sm-2 col-12 d-flex gap-1">
                      <button class="btn btn-primary btn-sm flex-fill" onclick="load_data()">
                        <i class="bx bx-search me-1"></i>Tampilkan
                      </button>
                      <button class="btn btn-outline-secondary btn-sm" onclick="reset_filter()" title="Reset Filter">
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
              <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h4 class="card-title mb-0">Data Pelanggaran Karyawan</h4>
                  <div class="d-flex gap-2 flex-wrap">
                    <a href="<?php echo base_url('Back_Pelanggaran'); ?>" class="btn btn-outline-secondary btn-sm waves-effect">
                      <i class="bx bx-bar-chart-alt-2 me-1"></i>Laporan Bulanan
                    </a>
                    <button class="btn btn-warning btn-sm waves-effect" onclick="sync_telat()" id="btnSyncTelat" title="Import keterlambatan dari laporan absensi bulan ini">
                      <i class="bx bx-sync me-1"></i>Sync Telat dari Absensi
                    </button>
                    <button class="btn btn-primary btn-sm waves-effect" onclick="tambah_data()">
                      <i class="ri-add-circle-line me-1"></i>Tambah
                    </button>
                  </div>
                </div>
                <div class="card-body">
                  <!-- Summary row -->
                  <div id="summaryRow" class="row mb-3 d-none">
                    <div class="col-sm-4 col-6 mb-2">
                      <div class="border rounded p-2 text-center">
                        <div class="text-muted small">Total Pelanggaran</div>
                        <div class="fw-bold fs-5" id="sumTotal">0</div>
                      </div>
                    </div>
                    <div class="col-sm-4 col-6 mb-2">
                      <div class="border rounded p-2 text-center">
                        <div class="text-muted small">Total Potongan</div>
                        <div class="fw-bold fs-5 text-danger" id="sumNominal">Rp 0</div>
                      </div>
                    </div>
                  </div>
                  <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-hover align-middle w-100">
                      <thead class="table-dark">
                        <tr>
                          <th class="text-center" style="width:45px;">No</th>
                          <th>Karyawan</th>
                          <th style="width:100px;">Tanggal</th>
                          <th>Kategori</th>
                          <th>Keterangan</th>
                          <th class="text-end" style="width:130px;">Nominal</th>
                          <th class="text-center" style="width:90px;">Aksi</th>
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