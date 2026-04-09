<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    .preview-table th {
      background: #f1f5f9;
      font-size: 12px;
    }

    .preview-table td {
      font-size: 13px;
    }

    #wrap-preview {
      display: none;
    }

    /* Select2 sejajar dengan form-control Bootstrap */
    .select2-container .select2-selection--single {
      height: 38px !important;
      border: 1px solid #ced4da;
      border-radius: 4px;
    }

    .select2-container .select2-selection--single .select2-selection__rendered {
      line-height: 36px !important;
      padding-left: 12px;
    }

    .select2-container .select2-selection--single .select2-selection__arrow {
      height: 36px !important;
    }

    /* Sembunyikan search box untuk dropdown pilihan tetap (jenis cicilan) */
    .select2-container--default .select2-search--dropdown {
      display: block;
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

          <div class="row">
            <div class="col-md-7">
              <div class="card">
                <div class="card-header">
                  <h5 class="card-title mb-0"><i class="bx bx-money me-1"></i>Form Kasbon</h5>
                </div>
                <div class="card-body">
                  <form id="form-kasbon">
                    <input type="hidden" id="inp-stat" value="<?php echo isset($kasbon) && $kasbon ? 'edit' : 'add'; ?>">
                    <input type="hidden" id="inp-id" value="<?php echo isset($kasbon) && $kasbon ? $kasbon['id'] : ''; ?>">

                    <div class="mb-3">
                      <label class="form-label fw-bold">Karyawan <span class="text-danger">*</span></label>
                      <select id="inp-karyawan" class="form-select" required>
                        <option value="">-- Pilih Karyawan --</option>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label class="form-label fw-bold">Jenis Cicilan <span class="text-danger">*</span></label>
                      <select id="inp-jenis-cicilan" class="form-select" required>
                        <option value="bulanan">Bulanan (Karyawan Tetap/Gaji Bulanan)</option>
                        <option value="mingguan">Mingguan (Karyawan Harian/Gaji Mingguan)</option>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label class="form-label fw-bold">Tanggal Pinjam <span class="text-danger">*</span></label>
                      <input type="date" id="inp-tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="mb-3">
                      <label class="form-label fw-bold">Total Pinjaman (Rp) <span class="text-danger">*</span></label>
                      <input type="hidden" id="inp-jumlah" name="jumlah">
                      <input type="text" id="inp-jumlah-display" class="form-control" placeholder="Rp 0" autocomplete="off" required>
                      <small class="text-muted" id="lbl-jumlah"></small>
                    </div>

                    <div class="mb-3">
                      <label class="form-label fw-bold" id="lbl-tenor">Tenor (Bulan) <span class="text-danger">*</span></label>
                      <input type="number" id="inp-tenor" class="form-control" placeholder="Contoh: 6" min="1" max="260" required>
                      <small class="text-muted" id="hint-tenor">Jumlah bulan cicilan</small>
                    </div>

                    <!-- Mode Cicilan -->
                    <div class="mb-3" id="wrap-mode-cicilan">
                      <label class="form-label fw-bold">Mode Cicilan</label>
                      <div class="d-flex gap-4">
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="mode_cicilan" id="mode-auto" value="auto" checked>
                          <label class="form-check-label" for="mode-auto">
                            <i class="bx bx-calculator me-1 text-primary"></i>Auto (rata setiap periode)
                          </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="mode_cicilan" id="mode-manual" value="manual">
                          <label class="form-check-label" for="mode-manual">
                            <i class="bx bx-edit-alt me-1 text-success"></i>Manual (nominal beda tiap periode)
                          </label>
                        </div>
                      </div>
                    </div>

                    <!-- Auto: tampilkan cicilan rata -->
                    <div class="mb-3" id="wrap-cicilan-auto">
                      <label class="form-label fw-bold" id="lbl-cicilan">Cicilan/Bulan (auto)</label>
                      <input type="text" id="inp-cicilan" class="form-control bg-light" readonly placeholder="Terisi otomatis">
                    </div>

                    <!-- Manual: tabel input nominal tiap cicilan -->
                    <div class="mb-3" id="wrap-cicilan-manual" style="display:none">
                      <label class="form-label fw-bold">Atur Nominal Cicilan per Periode</label>
                      <input type="hidden" id="inp-cicilan-detail">
                      <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-1" id="tbl-cicilan-manual">
                          <thead class="table-light">
                            <tr>
                              <th style="width:50px">Ke-</th>
                              <th style="width:170px">Tanggal Jatuh Tempo</th>
                              <th>Nominal</th>
                            </tr>
                          </thead>
                          <tbody id="tbody-manual"></tbody>
                          <tfoot>
                            <tr>
                              <td colspan="2" class="text-end fw-bold small">Total:</td>
                              <td>
                                <span id="lbl-total-manual" class="fw-bold">Rp 0</span>
                                <br><small class="text-muted">Target: <span id="lbl-target-manual">Rp 0</span></small>
                                <div id="alert-manual-mismatch" class="text-danger small d-none mt-1">
                                  <i class="bx bx-error-circle"></i> Total belum sesuai!
                                </div>
                              </td>
                            </tr>
                          </tfoot>
                        </table>
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label fw-bold">Keterangan</label>
                      <textarea id="inp-keterangan" class="form-control" rows="2" placeholder="Opsional..."></textarea>
                    </div>

                    <div class="d-flex gap-2">
                      <button type="button" class="btn btn-primary" onclick="simpan_kasbon()">
                        <i class="bx bx-save me-1"></i>Simpan
                      </button>
                      <a href="<?php echo base_url('Back_Kasbon'); ?>" class="btn btn-secondary">
                        <i class="bx bx-arrow-back me-1"></i>Batal
                      </a>
                    </div>
                  </form>
                </div>
              </div>
            </div>

            <!-- Preview Jadwal Cicilan -->
            <div class="col-md-5">
              <div id="wrap-preview">
                <div class="card">
                  <div class="card-header">
                    <h5 class="card-title mb-0"><i class="bx bx-calendar me-1"></i>Preview Jadwal Cicilan</h5>
                  </div>
                  <div class="card-body p-2">
                    <table class="table table-sm table-bordered preview-table mb-0" id="tbl-preview">
                      <thead>
                        <tr>
                          <th>Cicilan Ke-</th>
                          <th>Periode</th>
                          <th>Nominal</th>
                          <th>Sisa</th>
                        </tr>
                      </thead>
                      <tbody id="tbody-preview"></tbody>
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

  <?php if (isset($kasbon) && $kasbon) : ?>
    <script>
      // Pre-fill form untuk edit
      $(document).ready(function() {
        var d = <?php echo json_encode($kasbon); ?>;
        load_karyawan_options(function() {
          $('#inp-karyawan').val(d.id_karyawan).trigger('change');
        });
        $('#inp-jenis-cicilan').val(d.jenis_cicilan || 'bulanan').trigger('change');
        $('#inp-tanggal').val(d.tanggal);
        // Pre-fill jumlah dengan format
        var rawJumlah = parseFloat(d.jumlah) || 0;
        $('#inp-jumlah').val(rawJumlah);
        $('#inp-jumlah-display').val(rawJumlah > 0 ? 'Rp ' + rawJumlah.toLocaleString('id-ID') : '').trigger('input');
        $('#inp-tenor').val(d.tenor).trigger('input');
        // Pre-fill mode cicilan
        var mode = d.mode_cicilan || 'auto';
        if (mode === 'manual' && d.cicilan_detail) {
          try {
            var parsedDetail = JSON.parse(d.cicilan_detail);
            if (Array.isArray(parsedDetail) && parsedDetail.length > 0) {
              _cicilanManual = [];
              _cicilanManualDates = [];
              parsedDetail.forEach(function(item) {
                if (item !== null && typeof item === 'object') {
                  _cicilanManual.push(parseInt(item.nominal) || 0);
                  _cicilanManualDates.push(item.tanggal || '');
                } else {
                  // backward compat: format lama berupa angka saja
                  _cicilanManual.push(parseInt(item) || 0);
                  _cicilanManualDates.push('');
                }
              });
            }
          } catch (e) {
            _cicilanManual = [];
            _cicilanManualDates = [];
          }
          $('#inp-cicilan-detail').val(d.cicilan_detail);
        }
        $('input[name="mode_cicilan"][value="' + mode + '"]').prop('checked', true).trigger('change');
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