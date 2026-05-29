<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    .jk-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, .07);
    }

    .jk-card .card-header {
      background: #fff;
      border-bottom: 2px solid #f1f3f5;
      border-radius: 12px 12px 0 0;
      padding: 14px 20px;
    }

    .jk-card .card-title {
      font-size: 15px;
      font-weight: 700;
      color: #1e293b;
      letter-spacing: .3px;
    }

    .btn-add-jk {
      background: #1a1a2e;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 7px 18px;
      font-size: 13px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: background .15s;
    }

    .btn-add-jk:hover {
      background: #2d2d4e;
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

    .badge-jamkerja {
      display: inline-block;
      background: #0891b2;
      color: #fff;
      font-size: 11px;
      font-weight: 600;
      padding: 4px 12px;
      border-radius: 20px;
      letter-spacing: .3px;
      cursor: pointer;
      transition: background .15s;
    }

    .badge-jamkerja:hover {
      background: #0e7490;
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
      text-decoration: none;
    }

    .aksi-btn:hover {
      opacity: .82;
      transform: scale(1.08);
    }

    .aksi-detail {
      background: #dbeafe;
      color: #1d4ed8;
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
                  <h4 class="mb-0 font-size-18">Jam Kerja</h4>
                  <p class="mb-0 text-muted">Kelola master jam kerja mingguan</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Jam Kerja</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="card jk-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h4 class="card-title mb-0">Jam Kerja</h4>
                  <a class="btn-add-jk" href="<?php echo base_url('Back_JamKerja/add'); ?>">
                    <i class="ri-add-circle-line"></i> Tambah
                  </a>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="datatable" class="table align-middle w-100">
                      <thead>
                        <tr>
                          <th class="text-center" style="width: 70px;">No</th>
                          <th>Nama</th>
                          <th class="text-center" style="width: 140px;">Hari Kerja</th>
                          <th class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="show_data_jam_kerja"></tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <?php $this->load->view('back/jam_kerja/V_JamKerja_detail'); ?>

        </div>
      </div>
      <?php $this->load->view('back_partial/footer'); ?>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>

  <script src="<?php echo base_url('assets_back/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>

  <?php $this->load->view('back/jam_kerja/V_JamKerja_js'); ?>
</body>

</html>