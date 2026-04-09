<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    .template-card {
      transition: all 0.3s ease;
      border: 2px solid #e3e6f0;
    }

    .template-card.active {
      border-color: #28a745;
      background-color: #f0fff4;
    }

    .template-card.inactive {
      border-color: #dc3545;
      background-color: #fff5f5;
      opacity: 0.7;
    }

    .toggle-switch {
      position: relative;
      width: 60px;
      height: 30px;
    }

    .toggle-switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .toggle-slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      transition: .4s;
      border-radius: 30px;
    }

    .toggle-slider:before {
      position: absolute;
      content: "";
      height: 22px;
      width: 22px;
      left: 4px;
      bottom: 4px;
      background-color: white;
      transition: .4s;
      border-radius: 50%;
    }

    .toggle-switch input:checked+.toggle-slider {
      background-color: #28a745;
    }

    .toggle-switch input:checked+.toggle-slider:before {
      transform: translateX(30px);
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
                  <h4 class="mb-0 font-size-18">Atur Jam Kerja: <?= htmlspecialchars($jabatan) ?></h4>
                  <p class="mb-0 text-muted">Pilih template jam kerja dan toggle aktif/nonaktif</p>
                </div>
                <div class="page-title-right">
                  <a href="<?= base_url('Back_JabatanJamKerja') ?>" class="btn btn-secondary">
                    <i class="ri-arrow-left-line"></i> Kembali
                  </a>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h4 class="card-title mb-0">Template Jam Kerja Tersedia</h4>
                </div>
                <div class="card-body">
                  <div class="alert alert-success">
                    <i class="ri-check-line me-2"></i>
                    <strong>Petunjuk:</strong>
                    <ul class="mb-0 mt-2">
                      <li>✅ <strong>Toggle HIJAU (Aktif)</strong>: Jam kerja ini sedang digunakan</li>
                      <li>❌ <strong>Toggle ABU (Nonaktif)</strong>: Jam kerja tidak dipakai saat ini</li>
                      <li>Klik <strong>Tambah Jam Kerja</strong> untuk menambah template baru</li>
                      <li>Klik <strong>Hapus</strong> untuk menghapus assignment (tidak menghapus template)</li>
                    </ul>
                  </div>

                  <!-- Button Tambah -->
                  <div class="mb-3">
                    <button type="button" class="btn btn-primary" id="btn_tambah">
                      <i class="ri-add-circle-line"></i> Tambah Jam Kerja
                    </button>
                  </div>

                  <!-- List Jam Kerja yang Sudah Di-Assign -->
                  <div id="assigned_templates_container">
                    <?php if (!empty($assigned_templates)) : ?>
                      <div class="row">
                        <?php foreach ($assigned_templates as $template) : ?>
                          <div class="col-md-6 mb-3">
                            <div class="card template-card <?= $template['active'] == 'Y' ? 'active' : 'inactive' ?>">
                              <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                  <div>
                                    <h5 class="card-title mb-1"><?= htmlspecialchars($template['template_nama']) ?></h5>
                                    <p class="text-muted mb-0">
                                      <small>
                                        <i class="ri-time-line"></i>
                                        <a href="#" class="view-detail" data-id="<?= $template['jam_kerja_master_id'] ?>">
                                          Lihat Detail Jam Kerja
                                        </a>
                                      </small>
                                    </p>
                                  </div>
                                  <div class="d-flex align-items-center gap-2">
                                    <!-- Toggle Switch -->
                                    <label class="toggle-switch">
                                      <input type="checkbox" class="toggle-status" data-id="<?= $template['jabatan_jam_kerja_id'] ?>" <?= $template['active'] == 'Y' ? 'checked' : '' ?>>
                                      <span class="toggle-slider"></span>
                                    </label>
                                    <!-- Delete Button -->
                                    <button class="btn btn-sm btn-danger btn-delete" data-id="<?= $template['jabatan_jam_kerja_id'] ?>" data-nama="<?= htmlspecialchars($template['template_nama']) ?>">
                                      <i class="ri-delete-bin-line"></i>
                                    </button>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    <?php else : ?>
                      <div class="alert alert-warning">
                        <i class="ri-alert-line"></i> Belum ada jam kerja yang di-assign ke jabatan ini.
                        Klik <strong>Tambah Jam Kerja</strong> untuk mulai.
                      </div>
                    <?php endif; ?>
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

  <!-- Modal Tambah Jam Kerja -->
  <div class="modal fade" id="modal_tambah" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Jam Kerja untuk: <?= htmlspecialchars($jabatan) ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="form_tambah">
            <input type="hidden" name="jabatan" value="<?= htmlspecialchars($jabatan) ?>">

            <div class="mb-3">
              <label class="form-label">Pilih Template Jam Kerja <span class="text-danger">*</span></label>
              <select name="jam_kerja_ids[]" class="form-control" id="select_template" multiple required>
                <?php foreach ($template_list as $temp) : ?>
                  <option value="<?= $temp['jam_kerja_master_id'] ?>">
                    <?= htmlspecialchars($temp['nama']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <small class="text-muted">Pilih satu atau lebih template (klik pada pilihan untuk menambahkan)</small>
            </div>

            <div class="alert alert-info">
              <i class="ri-information-line"></i> Template yang dipilih akan otomatis diset <strong>AKTIF</strong>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary" id="btn_save">Simpan</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Detail Jam Kerja -->
  <div class="modal fade" id="modal_detail" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="detail_title">Detail Jam Kerja</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="detail_content">
          <div class="text-center">
            <div class="spinner-border" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>

  <script src="<?php echo base_url('assets_back/libs/select2/js/select2.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.all.min.js'); ?>"></script>

  <?php $this->load->view('back/jabatan_jam_kerja/V_Assign_js'); ?>
</body>

</html>