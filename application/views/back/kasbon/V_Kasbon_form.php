<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    .form-section-title {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .8px;
      color: #94a3b8;
      margin-bottom: 14px;
      padding-bottom: 6px;
      border-bottom: 1px solid #f1f5f9;
    }

    .form-label {
      font-size: 13px;
      font-weight: 600;
      color: #374151;
      margin-bottom: 5px;
    }

    .form-control,
    .form-select {
      font-size: 13px;
      border-color: #e2e8f0;
      border-radius: 6px;
    }

    .form-control:focus,
    .form-select:focus {
      border-color: #6366f1;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, .08);
    }

    .inp-readonly-result {
      background: #f8fafc;
      color: #4f46e5;
      font-weight: 700;
      cursor: default;
    }

    /* Select2 */
    .select2-container .select2-selection--single {
      height: 38px !important;
      border: 1px solid #e2e8f0 !important;
      border-radius: 6px !important;
    }

    .select2-container .select2-selection--single .select2-selection__rendered {
      line-height: 36px !important;
      font-size: 13px;
      padding-left: 12px;
    }

    .select2-container .select2-selection--single .select2-selection__arrow {
      height: 36px !important;
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
      border-color: #6366f1 !important;
    }

    /* Mode toggle pills */
    .mode-toggle {
      display: flex;
      gap: 10px;
    }

    .mode-toggle label {
      flex: 1;
      text-align: center;
      border: 2px solid #e2e8f0;
      border-radius: 8px;
      padding: 10px 8px;
      cursor: pointer;
      font-size: 13px;
      font-weight: 500;
      color: #64748b;
      transition: all .15s;
      margin: 0;
    }

    .mode-toggle input[type="radio"] {
      display: none;
    }

    .mode-toggle input[type="radio"]:checked+label {
      border-color: #6366f1;
      background: #eef2ff;
      color: #4338ca;
      font-weight: 700;
    }

    /* Preview table */
    .preview-table th {
      background: #f8fafc;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .4px;
      color: #64748b;
    }

    .preview-table td {
      font-size: 12px;
    }

    #wrap-preview {
      display: none;
    }

    .card-form {
      border: none;
      box-shadow: 0 1px 8px rgba(0, 0, 0, .07);
      border-radius: 12px;
    }

    .card-form .card-header {
      background: #fff;
      border-bottom: 1px solid #f1f5f9;
      border-radius: 12px 12px 0 0 !important;
      padding: 16px 20px;
    }

    .card-form .card-body {
      padding: 20px;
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
                  <h4 class="mb-0 font-size-18"><?php echo isset($kasbon) && $kasbon ? 'Edit Kasbon' : 'Tambah Kasbon'; ?></h4>
                  <p class="mb-0 text-muted">Input data pinjaman karyawan</p>
                </div>
                <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                  <li class="breadcrumb-item"><a href="<?php echo base_url('Back_Kasbon'); ?>">Kasbon</a></li>
                  <li class="breadcrumb-item active"><?php echo isset($kasbon) && $kasbon ? 'Edit' : 'Tambah'; ?></li>
                </ol>
              </div>
            </div>
          </div>

          <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
              <div class="card card-form">
                <div class="card-header d-flex align-items-center gap-2">
                  <div style="width:32px;height:32px;background:#eef2ff;border-radius:8px;display:flex;align-items:center;justify-content:center">
                    <i class="bx bx-money" style="color:#4f46e5;font-size:18px"></i>
                  </div>
                  <div>
                    <div class="fw-bold" style="font-size:14px">Form Kasbon</div>
                    <div class="text-muted" style="font-size:11px">Isi data pinjaman karyawan</div>
                  </div>
                </div>
                <div class="card-body">
                  <form id="form-kasbon" autocomplete="off">
                    <input type="hidden" id="inp-stat" value="<?php echo isset($kasbon) && $kasbon ? 'edit' : 'add'; ?>">
                    <input type="hidden" id="inp-id" value="<?php echo isset($kasbon) && $kasbon ? $kasbon['id'] : ''; ?>">
                    <!-- Defaults yang tidak perlu diisi user -->
                    <input type="hidden" id="inp-jenis-cicilan" value="bulanan">
                    <input type="hidden" id="inp-tenor" value="999">
                    <input type="hidden" name="mode_cicilan" value="auto">
                    <input type="hidden" id="inp-cicilan-detail" value="">

                    <div class="mb-3">
                      <label class="form-label">Karyawan <span class="text-danger">*</span></label>
                      <select id="inp-karyawan" class="form-select" required>
                        <option value="">-- Pilih Karyawan --</option>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Tanggal Pengajuan <span class="text-danger">*</span></label>
                      <input type="date" id="inp-tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Total Kasbon (Rp) <span class="text-danger">*</span></label>
                      <input type="hidden" id="inp-jumlah" name="jumlah">
                      <input type="text" id="inp-jumlah-display" class="form-control" placeholder="Rp 0" required>
                      <small class="text-muted" id="lbl-jumlah"></small>
                    </div>

                    <div class="mb-4">
                      <label class="form-label">Keterangan <small class="text-muted fw-normal">(opsional)</small></label>
                      <textarea id="inp-keterangan" class="form-control" rows="2" placeholder="Misal: untuk biaya pengobatan..."></textarea>
                    </div>

                    <div class="d-flex gap-2">
                      <button type="button" class="btn btn-primary px-4" onclick="simpan_kasbon()">
                        <i class="bx bx-save me-1"></i>Simpan
                      </button>
                      <a href="<?php echo base_url('Back_Kasbon'); ?>" class="btn btn-outline-secondary px-4">
                        <i class="bx bx-arrow-back me-1"></i>Batal
                      </a>
                    </div>
                  </form>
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

  <?php if (isset($kasbon) && $kasbon) : ?>
    <script>
      $(document).ready(function() {
        var d = <?php echo json_encode($kasbon); ?>;
        load_karyawan_options(function() {
          $('#inp-karyawan').val(d.id_karyawan).trigger('change');
        });
        $('#inp-tanggal').val(d.tanggal ? d.tanggal.slice(0, 10) : '');
        var rawJumlah = parseFloat(d.jumlah) || 0;
        $('#inp-jumlah').val(rawJumlah);
        $('#inp-jumlah-display').val(rawJumlah > 0 ? 'Rp ' + rawJumlah.toLocaleString('id-ID') : '');
        $('#inp-keterangan').val(d.keterangan);
      });
    </script>
  <?php else : ?>
    <script>
      $(document).ready(function() {
        load_karyawan_options();
      });
    </script>
  <?php endif; ?>
</body>

</html>