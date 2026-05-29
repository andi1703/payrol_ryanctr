<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <!-- Select2 -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
  <style>
    /* Select2 Custom Styling */
    .select2-container--default .select2-selection--single {
      border: 1px solid #ced4da;
      border-radius: .375rem;
      height: calc(2.25rem + 2px);
      padding: .375rem .75rem;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
      line-height: 1.5;
      color: #495057;
      font-size: 14px;
      padding: 0;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: calc(2.25rem + 2px);
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
      border-color: #0891b2;
      box-shadow: 0 0 0 0.2rem rgba(8, 145, 178, .15);
    }

    .select2-dropdown {
      border: 1px solid #ced4da;
      border-radius: .375rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
    }

    .select2-search--dropdown .select2-search__field {
      border: 1px solid #ced4da;
      border-radius: 4px;
      padding: 8px 12px;
    }

    .select2-results__option {
      padding: 8px 12px;
      font-size: 14px;
    }

    .select2-results__option--highlighted {
      background-color: #0891b2 !important;
    }

    .select2-container {
      width: 100% !important;
    }

    /* Page */
    .hcj-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, .07);
    }

    .hcj-card .card-header {
      background: #fff;
      border-bottom: 2px solid #f1f3f5;
      border-radius: 12px 12px 0 0;
      padding: 14px 20px;
    }

    .hcj-card .card-title {
      font-size: 15px;
      font-weight: 700;
      color: #1e293b;
    }

    .btn-add-hcj {
      background: #0891b2;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 7px 18px;
      font-size: 13px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      cursor: pointer;
      transition: background .15s;
    }

    .btn-add-hcj:hover {
      background: #0e7490;
      color: #fff;
    }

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
      background: #f0fdfb;
    }

    #datatable tbody td {
      font-size: 13px;
      color: #1e293b;
      padding: 9px 14px;
      border-bottom: 1px solid #f1f3f5;
      vertical-align: middle;
    }

    .td-jabatan {
      font-weight: 600;
      color: #1e293b;
    }

    .td-ket {
      color: #64748b;
      font-size: 12px;
    }

    .badge-tahunan {
      display: inline-block;
      background: #059669;
      color: #fff;
      font-size: 11px;
      font-weight: 600;
      padding: 3px 11px;
      border-radius: 20px;
    }

    .badge-sakit {
      display: inline-block;
      background: #dc2626;
      color: #fff;
      font-size: 11px;
      font-weight: 600;
      padding: 3px 11px;
      border-radius: 20px;
    }

    .badge-izin {
      display: inline-block;
      background: #d97706;
      color: #fff;
      font-size: 11px;
      font-weight: 600;
      padding: 3px 11px;
      border-radius: 20px;
    }

    .badge-lainnya {
      display: inline-block;
      background: #64748b;
      color: #fff;
      font-size: 11px;
      font-weight: 600;
      padding: 3px 11px;
      border-radius: 20px;
    }

    .badge-hari {
      display: inline-block;
      background: #4f46e5;
      color: #fff;
      font-size: 11px;
      font-weight: 600;
      padding: 3px 11px;
      border-radius: 20px;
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
          <div class="row">
            <div class="col-12">
              <div class="page-title-box d-flex align-items-center justify-content-between">
                <div>
                  <h4 class="mb-0 font-size-18">Hak Cuti Berdasarkan Jabatan</h4>
                  <p class="mb-0 text-muted">Kelola hak cuti karyawan berdasarkan jabatan</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Hak Cuti Jabatan</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="card hcj-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h4 class="card-title mb-0">Daftar Hak Cuti per Jabatan</h4>
                  <button class="btn-add-hcj" onclick="tambah_data()"><i class="ri-add-circle-line"></i> Tambah Hak Cuti</button>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="datatable" class="table align-middle w-100">
                      <thead>
                        <tr>
                          <th class="text-center" style="width: 60px;">No</th>
                          <th>Jabatan</th>
                          <th class="text-center" style="width: 150px;">Jenis Cuti</th>
                          <th class="text-center" style="width: 160px;">Jumlah Cuti/Tahun</th>
                          <th>Keterangan</th>
                          <th class="text-center" style="width: 100px;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="show_data_hak_cuti"></tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <?php $this->load->view('back/hak_cuti_jabatan/V_HakCutiJabatan_form'); ?>

        </div>
      </div>
      <?php $this->load->view('back_partial/footer'); ?>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>

  <script src="<?php echo base_url('assets_back/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
  <!-- Select2 -->
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <?php $this->load->view('back/hak_cuti_jabatan/V_HakCutiJabatan_js'); ?>
</body>

</html>