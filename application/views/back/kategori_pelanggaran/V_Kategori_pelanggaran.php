<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    .table-responsive {
      width: 100%;
      overflow-x: auto;
    }

    #datatable {
      width: 100% !important;
    }

    .color-preview {
      display: inline-block;
      width: 28px;
      height: 28px;
      border-radius: 5px;
      border: 1px solid #dee2e6;
      vertical-align: middle;
    }

    .badge-custom {
      font-size: 11px;
    }

    .poin-badge {
      display: inline-block;
      background: #eef2ff;
      color: #4f46e5;
      border: 1px solid #c7d2fe;
      border-radius: 20px;
      padding: 2px 10px;
      font-weight: 600;
      font-size: 12px;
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
                  <h4 class="mb-0 font-size-18">Kategori Pelanggaran</h4>
                  <p class="mb-0 text-muted">Kelola kategori, nilai poin, dan nominal potongan</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo base_url('Back_Pelanggaran'); ?>">Pelanggaran</a></li>
                    <li class="breadcrumb-item active">Kategori Pelanggaran</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <!-- Main Card -->
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h4 class="card-title mb-0">Daftar Kategori Pelanggaran</h4>
                  <div class="d-flex gap-2">
                    <a href="<?php echo base_url('Back_Pelanggaran'); ?>" class="btn btn-outline-secondary waves-effect">
                      <i class="bx bx-arrow-back me-1"></i>Kembali
                    </a>
                    <button class="btn btn-primary waves-effect" onclick="tambah_data()">
                      <i class="ri-add-circle-line me-1"></i>Tambah Kategori
                    </button>
                  </div>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-hover align-middle w-100">
                      <thead class="table-dark">
                        <tr>
                          <th class="text-center" style="width:50px;">No</th>
                          <th>Nama Kategori</th>
                          <th class="text-center" style="width:70px;">Warna</th>
                          <th class="text-center" style="width:100px;">Nilai Poin</th>
                          <th class="text-end" style="width:150px;">Nominal Potongan</th>
                          <th class="text-center" style="width:80px;">Custom</th>
                          <th class="text-center" style="width:80px;">Status</th>
                          <th class="text-center" style="width:110px;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="show_data_kategori"></tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <?php $this->load->view('back/kategori_pelanggaran/V_Kategori_pelanggaran_form'); ?>

        </div>
      </div>
      <?php $this->load->view('back_partial/footer'); ?>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>
  <script src="<?php echo base_url('assets_back/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
  <?php $this->load->view('back/kategori_pelanggaran/V_Kategori_pelanggaran_js'); ?>
</body>

</html>