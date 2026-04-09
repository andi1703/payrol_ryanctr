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
      border-color: #667eea;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }

    .select2-dropdown {
      border: 1px solid #ced4da;
      border-radius: .375rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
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
      background-color: #667eea !important;
    }

    .select2-container {
      width: 100% !important;
    }

    .table-responsive {
      width: 100%;
      overflow-x: auto
    }

    #datatable {
      width: 100% !important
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
              <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h4 class="card-title mb-0">Daftar Hak Cuti per Jabatan</h4>
                  <button class="btn btn-primary" onclick="tambah_data()"><i class="ri-add-circle-line me-2"></i>Tambah Hak Cuti</button>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-hover align-middle w-100">
                      <thead class="table-dark">
                        <tr>
                          <th class="text-center" style="width: 60px;">No</th>
                          <th>Jabatan</th>
                          <th class="text-center" style="width: 160px;">Jenis Cuti</th>
                          <th class="text-center" style="width: 150px;">Jumlah Cuti/Tahun</th>
                          <th>Keterangan</th>
                          <th class="text-center" style="width: 130px;">Aksi</th>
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