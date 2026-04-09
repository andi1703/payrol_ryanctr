<!-- Modal Import Excel -->
<div class="modal fade" id="modal-import-karyawan" tabindex="-1" role="dialog" aria-labelledby="modalImportLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-import" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalImportLabel">
          <i class="ri-file-excel-line me-2"></i>Import Data Karyawan dari Excel
        </h5>
        <button type="button" class="btn-close btn-close-white" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <!-- Upload Section -->
        <div id="upload-section">
          <!-- Panduan -->
          <div class="card border-info mb-4">
            <div class="card-body">
              <h6 class="card-title mb-3">
                <i class="ri-information-line text-info me-2"></i>
                <strong>Panduan Import Data Karyawan</strong>
              </h6>
              <ol class="mb-0 ps-3">
                <li class="mb-2">Download template Excel dengan klik tombol di bawah</li>
                <li class="mb-2">Isi data karyawan sesuai kolom yang tersedia di template</li>
                <li class="mb-2">Upload kembali file yang sudah diisi</li>
              </ol>

              <div class="alert alert-light border mt-3 mb-0">
                <small>
                  <strong>Ketentuan:</strong><br>
                  • Format file: <strong>.xlsx, .xls, atau .csv</strong><br>
                  • Ukuran maksimal: <strong>2MB</strong><br>
                  • Jenis Kelamin: <strong>L</strong> (Laki-laki) atau <strong>P</strong> (Perempuan)<br>
                  • Tipe Gaji: <strong>bulanan</strong> atau <strong>harian</strong>
                </small>
              </div>
            </div>
          </div>

          <div class="row g-2">
            <!-- Download Template (compact) -->
            <div class="col-md-5">
              <div class="card border-success h-100">
                <div class="card-body text-center py-3">
                  <i class="ri-file-excel-2-line text-success" style="font-size: 28px;"></i>
                  <h6 class="mt-2 mb-2">Template Excel</h6>
                  <a href="<?php echo base_url('Back_Karyawan/download_template'); ?>" class="btn btn-success btn-sm">
                    <i class="ri-download-cloud-line me-1"></i>Download
                  </a>
                  <p class="text-muted mt-2 mb-0 small">Format sesuai template</p>
                </div>
              </div>
            </div>

            <!-- Upload Form -->
            <div class="col-md-7">
              <div class="card border-primary h-100">
                <div class="card-body">
                  <h6 class="card-title mb-2">
                    <i class="ri-upload-cloud-line text-primary me-2"></i>
                    <strong>Upload File</strong>
                  </h6>
                  <form id="formUploadExcel" enctype="multipart/form-data">
                    <div class="mb-2">
                      <label class="form-label">Pilih File Excel/CSV <span class="text-danger">*</span></label>
                      <input type="file" class="form-control" id="file_excel" name="file_excel" accept=".xlsx,.xls,.csv" required>
                      <small class="text-muted">
                        Format: .xlsx/.xls/.csv (Max: 2MB)
                      </small>
                    </div>
                    <div class="d-grid">
                      <button type="submit" class="btn btn-primary btn-sm">
                        <i class="ri-search-eye-line me-1"></i>Upload & Preview
                      </button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Preview Section -->
        <div id="preview-section" style="display: none;">
          <div class="card border-success mb-3">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h6 class="mb-1">
                    <i class="ri-checkbox-circle-line text-success me-2"></i>
                    File Berhasil Dibaca
                  </h6>
                  <p class="mb-0 text-muted">Total <strong id="total-rows" class="text-success">0</strong> baris data ditemukan</p>
                </div>
                <button type="button" class="btn btn-outline-secondary" onclick="resetImport()">
                  <i class="ri-arrow-left-line me-1"></i> Upload Ulang
                </button>
              </div>
            </div>
          </div>

          <!-- Preview Table -->
          <div class="card">
            <div class="card-header bg-light">
              <h6 class="mb-0">
                <i class="ri-table-line me-2"></i>Preview Data Import
              </h6>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                <table class="table table-sm table-hover mb-0" id="preview-table">
                  <thead class="table-dark sticky-top">
                    <tr class="text-nowrap">
                      <th width="40" class="text-center">No</th>
                      <th>Nama</th>
                      <th>NIP</th>
                      <th>Email</th>
                      <th>Tempat Lahir</th>
                      <th>Tgl Lahir</th>
                      <th>Tgl Masuk</th>
                      <th width="40">JK</th>
                      <th>Jabatan</th>
                      <th>WhatsApp</th>
                      <th>Alamat</th>
                      <th>Tipe Gaji</th>
                      <th class="text-end">Gaji Pokok</th>
                      <th width="70" class="text-center">Status</th>
                    </tr>
                  </thead>
                  <tbody id="preview-tbody">
                    <!-- Data will be inserted here -->
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Warning Section -->
          <div class="card border-warning mt-3" id="warning-section" style="display: none;">
            <div class="card-body">
              <h6 class="text-warning mb-3">
                <i class="ri-error-warning-line me-2"></i>Peringatan Validasi Data
              </h6>
              <ul class="mb-0 ps-3" id="warning-list"></ul>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-success" id="btn-import" onclick="processImport()" style="display: none;">
          <i class="ri-download-line me-2"></i>Proses Import
        </button>
      </div>
    </div>
  </div>
</div>

<style>
  .sticky-top {
    position: sticky;
    top: 0;
    z-index: 10;
  }

  /* Compact import modal styling */
  .modal-dialog.modal-import {
    max-width: 560px;
    /* compact dialog width */
    margin: 1rem auto;
    /* add breathing space top/bottom */
  }

  .modal-import .modal-content {
    border-radius: 8px;
    overflow: hidden;
  }

  .modal-import .modal-header {
    padding: .55rem .75rem;
  }

  .modal-import .modal-body {
    padding: .75rem .9rem;
    /* more compact padding */
  }

  .modal-import .card {
    margin-bottom: .6rem;
    /* tighter card spacing */
  }

  .modal-import .ri-file-excel-2-line {
    font-size: 32px;
    /* smaller icon */
  }

  .modal-import .btn-lg {
    padding: .45rem .75rem;
    font-size: .875rem;
  }

  /* Preview table: keep compact and avoid huge horizontal space */
  .modal-import #preview-table th,
  .modal-import #preview-table td {
    vertical-align: middle;
    white-space: nowrap;
    padding: .45rem .6rem;
    font-size: .875rem;
  }

  #preview-table tbody tr.row-error {
    background-color: #fff3cd;
  }

  #preview-table tbody tr.row-warning {
    background-color: #fff9e6;
  }

  #preview-table tbody tr.row-success {
    background-color: #d4edda;
  }
</style>