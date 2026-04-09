<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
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
                  <h4 class="mb-0 font-size-18">Cuti Bersama</h4>
                  <p class="mb-0 text-muted">Kelola data cuti bersama</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Cuti Bersama</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h4 class="card-title mb-0">Daftar Cuti Bersama</h4>
                  <button class="btn btn-primary" onclick="tambah_data()"><i class="ri-add-circle-line me-2"></i>Tambah Cuti Bersama</button>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-hover align-middle w-100">
                      <thead class="table-dark">
                        <tr>
                          <th class="text-center" style="width: 80px;">No</th>
                          <th style="width: 150px;">Tanggal Mulai</th>
                          <th style="width: 150px;">Tanggal Selesai</th>
                          <th>Nama Cuti</th>
                          <th>Keterangan</th>
                          <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="show_data_cuti_bersama"></tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <?php $this->load->view('back/cuti_bersama/V_CutiBersama_form'); ?>

        </div>
      </div>
      <?php $this->load->view('back_partial/footer'); ?>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>

  <script src="<?php echo base_url('assets_back/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>

  <?php $this->load->view('back/cuti_bersama/V_CutiBersama_js'); ?>
</body>

</html>