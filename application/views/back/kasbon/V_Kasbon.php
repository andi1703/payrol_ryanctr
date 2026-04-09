<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    .badge-aktif {
      background: #22c55e;
    }

    .badge-lunas {
      background: #64748b;
    }

    .card-summary {
      border-left: 4px solid;
      border-radius: 8px;
    }

    .card-summary.piutang {
      border-color: #ef4444;
    }

    .card-summary.aktif {
      border-color: #f59e0b;
    }

    .card-summary.lunas {
      border-color: #22c55e;
    }

    .table-kasbon th {
      background: #f1f5f9;
      font-size: 12px;
    }

    .table-kasbon td {
      font-size: 13px;
      vertical-align: middle;
    }

    .progress-cicilan {
      height: 6px;
      border-radius: 4px;
    }

    /* Select2 agar sesuai ukuran form-select-sm */
    .select2-container .select2-selection--single {
      height: 31px !important;
      border: 1px solid #ced4da;
      border-radius: 4px;
    }

    .select2-container .select2-selection--single .select2-selection__rendered {
      line-height: 29px !important;
      font-size: 13px;
      padding-left: 8px;
    }

    .select2-container .select2-selection--single .select2-selection__arrow {
      height: 29px !important;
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

          <!-- Breadcrumb -->
          <div class="row">
            <div class="col-12">
              <div class="page-title-box d-flex align-items-center justify-content-between">
                <div>
                  <h4 class="mb-0 font-size-18">Kasbon Karyawan</h4>
                  <p class="mb-0 text-muted">Kelola pinjaman & cicilan karyawan</p>
                </div>
                <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                  <li class="breadcrumb-item active">Kasbon</li>
                </ol>
              </div>
            </div>
          </div>

          <!-- Summary Cards -->
          <div class="row mb-3" id="wrap-summary">
            <div class="col-md-4 col-6 mb-2">
              <div class="card card-summary piutang mb-0 p-3">
                <div class="text-muted small">Total Piutang Aktif</div>
                <div class="fw-bold fs-5 text-danger" id="val-piutang">—</div>
              </div>
            </div>
            <div class="col-md-4 col-6 mb-2">
              <div class="card card-summary aktif mb-0 p-3">
                <div class="text-muted small">Kasbon Aktif</div>
                <div class="fw-bold fs-5 text-warning" id="val-aktif">—</div>
              </div>
            </div>
            <div class="col-md-4 col-6 mb-2">
              <div class="card card-summary lunas mb-0 p-3">
                <div class="text-muted small">Kasbon Lunas</div>
                <div class="fw-bold fs-5 text-success" id="val-lunas">—</div>
              </div>
            </div>
          </div>

          <!-- Filter & Toolbar -->
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-body py-3">
                  <div class="row g-2 align-items-end">
                    <div class="col-sm-3 col-6">
                      <label class="form-label mb-1 small fw-bold">Status</label>
                      <select id="filterStatus" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="lunas">Lunas</option>
                      </select>
                    </div>
                    <div class="col-sm-3 col-6">
                      <label class="form-label mb-1 small fw-bold">Karyawan</label>
                      <select id="filterKaryawan" class="form-select form-select-sm">
                        <option value="">Semua Karyawan</option>
                      </select>
                    </div>
                    <div class="col-sm-6">
                      <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-primary btn-sm" onclick="load_data()">
                          <i class="bx bx-refresh me-1"></i>Tampilkan
                        </button>
                        <button class="btn btn-success btn-sm" onclick="tambah_kasbon()">
                          <i class="bx bx-plus me-1"></i>Tambah Kasbon
                        </button>
                        <a href="<?php echo base_url('Back_Kasbon/laporan'); ?>" class="btn btn-outline-secondary btn-sm">
                          <i class="bx bx-bar-chart-alt-2 me-1"></i>Laporan
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Tabel -->
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-bordered table-hover table-kasbon" id="tbl-kasbon">
                      <thead>
                        <tr>
                          <th width="40">No</th>
                          <th>Nama Karyawan</th>
                          <th>Tgl Pinjam</th>
                          <th>Total Pinjaman</th>
                          <th>Tenor</th>
                          <th>Cicilan/Bln</th>
                          <th>Sisa</th>
                          <th>Progress</th>
                          <th>Status</th>
                          <th width="120">Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="tbody-kasbon">
                        <tr>
                          <td colspan="10" class="text-center text-muted py-4">Klik Tampilkan untuk memuat data</td>
                        </tr>
                      </tbody>
                    </table>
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
  <?php $this->load->view('back/kasbon/V_Kasbon_js'); ?>
</body>

</html>