<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    .tbl-laporan th {
      background: #f1f5f9;
      font-size: 12px;
    }

    .tbl-laporan td {
      font-size: 13px;
      vertical-align: middle;
    }

    .tbl-laporan tfoot td {
      background: #e2e8f0;
      font-weight: 700;
    }

    @media print {
      .no-print {
        display: none !important;
      }

      .card {
        border: none !important;
        box-shadow: none !important;
      }

      @page {
        size: A4 landscape;
        margin: 8mm;
      }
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
          <div class="row no-print">
            <div class="col-12">
              <div class="page-title-box d-flex align-items-center justify-content-between">
                <div>
                  <h4 class="mb-0 font-size-18">Laporan Kasbon</h4>
                  <p class="mb-0 text-muted">Rekap potongan gaji per periode</p>
                </div>
                <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                  <li class="breadcrumb-item"><a href="<?php echo base_url('Back_Kasbon'); ?>">Kasbon</a></li>
                  <li class="breadcrumb-item active">Laporan</li>
                </ol>
              </div>
            </div>
          </div>

          <!-- Filter -->
          <div class="row no-print">
            <div class="col-12">
              <div class="card">
                <div class="card-body py-3">
                  <div class="row g-2 align-items-end">
                    <div class="col-sm-2 col-6">
                      <label class="form-label mb-1 small fw-bold">Dari Periode</label>
                      <input type="month" id="fPeriodeAwal" class="form-control form-control-sm" value="<?php echo date('Y-m'); ?>">
                    </div>
                    <div class="col-sm-2 col-6">
                      <label class="form-label mb-1 small fw-bold">Sampai Periode</label>
                      <input type="month" id="fPeriodeAkhir" class="form-control form-control-sm" value="<?php echo date('Y-m'); ?>">
                    </div>
                    <div class="col-sm-4">
                      <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-primary btn-sm" onclick="load_laporan()">
                          <i class="bx bx-refresh me-1"></i>Tampilkan
                        </button>
                        <button class="btn btn-secondary btn-sm" onclick="window.print()">
                          <i class="bx bx-printer me-1"></i>Cetak
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Tabel Laporan -->
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h5 class="card-title mb-0">
                    Laporan Potongan Kasbon Periode
                    <span id="lbl-periode" class="text-primary ms-1"><?php echo date('M Y'); ?></span>
                  </h5>
                </div>
                <div class="card-body p-2">
                  <div id="laporan-spinner" class="text-center py-5 no-print d-none">
                    <div class="spinner-border text-primary"></div>
                    <div class="mt-2 text-muted">Memuat data...</div>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-bordered tbl-laporan" id="tbl-laporan">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Nama Karyawan</th>
                          <th>Jabatan</th>
                          <th>Periode</th>
                          <th>Cicilan Ke-</th>
                          <th>Nominal Potong</th>
                          <th>Sisa Setelah</th>
                        </tr>
                      </thead>
                      <tbody id="tbody-laporan">
                        <tr>
                          <td colspan="7" class="text-center text-muted py-4">Pilih periode lalu klik Tampilkan</td>
                        </tr>
                      </tbody>
                      <tfoot>
                        <tr>
                          <td colspan="5" class="text-end">TOTAL</td>
                          <td id="tfoot-nominal">Rp 0</td>
                          <td></td>
                        </tr>
                      </tfoot>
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