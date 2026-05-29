<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    .kp-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, .07);
    }

    .kp-card .card-header {
      background: #fff;
      border-bottom: 2px solid #f1f3f5;
      border-radius: 12px 12px 0 0;
      padding: 14px 20px;
    }

    .kp-card .card-title {
      font-size: 15px;
      font-weight: 700;
      color: #1e293b;
    }

    .btn-kembali {
      background: #f1f5f9;
      color: #334155;
      border: 1px solid #e2e8f0;
      border-radius: 7px;
      font-size: 13px;
      font-weight: 600;
      padding: 6px 14px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      text-decoration: none;
      transition: background .15s;
    }

    .btn-kembali:hover {
      background: #e2e8f0;
      color: #1e293b;
      text-decoration: none;
    }

    .btn-add-kp {
      background: #1a1a2e;
      color: #fff;
      border: none;
      border-radius: 7px;
      font-size: 13px;
      font-weight: 600;
      padding: 6px 16px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      cursor: pointer;
      transition: background .15s;
    }

    .btn-add-kp:hover {
      background: #2d2d4e;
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
      background: #fff5f5;
    }

    #datatable tbody td {
      font-size: 13px;
      color: #1e293b;
      padding: 9px 14px;
      border-bottom: 1px solid #f1f3f5;
      vertical-align: middle;
    }

    .td-nama {
      font-weight: 700;
      color: #1e293b;
    }

    .td-nominal {
      font-weight: 600;
      color: #475569;
    }

    .color-preview {
      display: inline-block;
      width: 28px;
      height: 28px;
      border-radius: 7px;
      border: 2px solid rgba(0, 0, 0, .08);
      vertical-align: middle;
      box-shadow: 0 1px 3px rgba(0, 0, 0, .12);
    }

    .poin-badge {
      display: inline-block;
      background: #eef2ff;
      color: #4f46e5;
      border: 1px solid #c7d2fe;
      border-radius: 20px;
      padding: 3px 11px;
      font-weight: 700;
      font-size: 12px;
    }

    .badge-custom-ya {
      display: inline-block;
      background: #d97706;
      color: #fff;
      font-size: 11px;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 20px;
    }

    .badge-custom-tdk {
      display: inline-block;
      background: #e2e8f0;
      color: #475569;
      font-size: 11px;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 20px;
    }

    .badge-nominal-cust {
      display: inline-block;
      background: #0891b2;
      color: #fff;
      font-size: 11px;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 20px;
    }

    .badge-aktif {
      display: inline-block;
      background: #059669;
      color: #fff;
      font-size: 11px;
      font-weight: 700;
      padding: 3px 11px;
      border-radius: 20px;
    }

    .badge-nonaktif {
      display: inline-block;
      background: #dc2626;
      color: #fff;
      font-size: 11px;
      font-weight: 700;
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
              <div class="card kp-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h4 class="card-title mb-0">Daftar Kategori Pelanggaran</h4>
                  <div class="d-flex gap-2">
                    <a href="<?php echo base_url('Back_Pelanggaran'); ?>" class="btn-kembali">
                      <i class="bx bx-arrow-back"></i>Kembali
                    </a>
                    <button class="btn-add-kp" onclick="tambah_data()">
                      <i class="ri-add-circle-line"></i>Tambah Kategori
                    </button>
                  </div>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="datatable" class="table align-middle w-100">
                      <thead>
                        <tr>
                          <th class="text-center" style="width:50px;">No</th>
                          <th>Nama Kategori</th>
                          <th class="text-center" style="width:70px;">Warna</th>
                          <th class="text-center" style="width:100px;">Nilai Poin</th>
                          <th class="text-end" style="width:150px;">Nominal Potongan</th>
                          <th class="text-center" style="width:80px;">Custom</th>
                          <th class="text-center" style="width:80px;">Status</th>
                          <th class="text-center" style="width:90px;">Aksi</th>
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