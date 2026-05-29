<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    /* ── Card ─────────────────────────── */
    .jab-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, .07), 0 4px 16px rgba(0, 0, 0, .05);
    }

    .jab-card .card-header {
      background: #fff;
      border-bottom: 2px solid #f1f0ec;
      border-radius: 12px 12px 0 0;
      padding: 14px 20px;
    }

    .jab-card .card-header h4 {
      font-size: 15px;
      font-weight: 800;
      color: #1a1a2e;
      margin: 0;
      letter-spacing: -.3px;
    }

    /* ── Add button ─────────────────────── */
    .btn-add-jab {
      background: #1a1a2e;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 8px 16px;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      letter-spacing: .2px;
      transition: background .15s, transform .1s;
    }

    .btn-add-jab:hover {
      background: #2e2e4e;
    }

    .btn-add-jab:active {
      transform: scale(.97);
    }

    /* ── Table ─────────────────────────── */
    #datatable thead tr th {
      background: #1a1a2e;
      color: rgba(255, 255, 255, .55);
      font-size: 10px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .8px;
      border: none;
      padding: 10px 14px;
    }

    #datatable tbody tr {
      transition: background .1s;
    }

    #datatable tbody tr:nth-child(even) td {
      background: #fafaf8;
    }

    #datatable tbody tr:hover td {
      background: #f0fdfb !important;
    }

    #datatable tbody td {
      vertical-align: middle;
      border-color: #f2f2f0;
      padding: 11px 14px;
      font-size: 13px;
      font-weight: 600;
      color: #1a1a2e;
    }

    /* ── Action icon buttons ─────────────── */
    .aksi-btn {
      width: 30px;
      height: 30px;
      border-radius: 7px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: none;
      font-size: 14px;
      transition: all .15s;
      cursor: pointer;
    }

    .aksi-edit {
      background: #fef9c3;
      color: #a16207;
    }

    .aksi-hapus {
      background: #fee2e2;
      color: #dc2626;
    }

    .aksi-btn:hover {
      filter: brightness(.88);
      transform: scale(1.1);
    }

    .aksi-grup {
      display: flex;
      gap: 5px;
      justify-content: center;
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
                  <h4 class="mb-0 font-size-18">Jabatan Management</h4>
                  <p class="mb-0 text-muted">Kelola data jabatan</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Jabatan</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="card jab-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h4 class="card-title mb-0">Daftar Jabatan</h4>
                  <button class="btn-add-jab" onclick="tambah_data()"><i class="ri-add-circle-line"></i>Tambah Jabatan</button>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="datatable" class="table table-hover align-middle w-100">
                      <thead>
                        <tr>
                          <th class="text-center" style="width: 80px;">No</th>
                          <th>Jabatan</th>
                          <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="show_data_jabatan"></tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <?php $this->load->view('back/jabatan/V_Jabatan_form'); ?>

        </div>
      </div>
      <?php $this->load->view('back_partial/footer'); ?>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>

  <script src="<?php echo base_url('assets_back/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>

  <?php $this->load->view('back/jabatan/V_Jabatan_js'); ?>
</body>

</html>