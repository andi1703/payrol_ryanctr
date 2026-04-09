<!-- Modal Edit Cuti -->
<div class="modal fade" id="modalEditCuti" tabindex="-1" aria-labelledby="modalEditCutiLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalEditCutiLabel">
          <i class="bx bx-edit"></i> Edit Data Cuti
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close" onclick="$('#modalEditCuti').modal('hide')"></button>
      </div>
      <div class="modal-body">
        <form id="formEditCuti">
          <input type="hidden" id="editCutiId" name="cuti_id">

          <!-- Karyawan Info (Read Only) -->
          <div class="alert alert-info mb-4">
            <h6 class="mb-2"><i class="bx bx-user"></i> Informasi Karyawan</h6>
            <div class="row">
              <div class="col-md-6">
                <strong>Nama:</strong> <span id="editNamaKaryawan">-</span><br>
                <strong>NIP:</strong> <span id="editNipKaryawan">-</span>
              </div>
              <div class="col-md-6">
                <strong>Jabatan:</strong> <span id="editJabatanKaryawan">-</span><br>
                <strong>Status:</strong> <span id="editStatusBadge"></span>
              </div>
            </div>
          </div>

          <!-- Approved By (Management) -->
          <div class="mb-3">
            <label class="form-label" style="font-weight:700; color:#374151;">
              <i class="bx bx-user-check me-1" style="color:#6366f1;"></i>
              Disetujui Oleh
              <small class="text-muted fw-normal">(Management/Admin)</small>
            </label>
            <select class="form-select" id="editApprovedBy" name="approved_by">
              <option value="">-- Belum Ditentukan --</option>
            </select>
            <small class="text-muted">Karyawan Admin yang menyetujui / memproses cuti ini</small>
          </div>

          <div class="row">
            <!-- Tanggal Mulai -->
            <div class="col-md-6 mb-3">
              <label for="editTanggalMulai" class="form-label">
                <i class="bx bx-calendar"></i> Tanggal Mulai <span class="text-danger">*</span>
              </label>
              <input type="date" class="form-control" id="editTanggalMulai" name="tanggal_mulai" required>
            </div>

            <!-- Tanggal Selesai -->
            <div class="col-md-6 mb-3">
              <label for="editTanggalSelesai" class="form-label">
                <i class="bx bx-calendar-check"></i> Tanggal Selesai <span class="text-danger">*</span>
              </label>
              <input type="date" class="form-control" id="editTanggalSelesai" name="tanggal_selesai" required>
            </div>
          </div>

          <!-- Jumlah Hari (Auto Calculate) -->
          <div class="mb-3">
            <div class="alert alert-primary" id="editJumlahHariInfo" style="display: none;">
              <i class="bx bx-calendar-week"></i> Jumlah Hari: <strong id="editJumlahHariText">0</strong> hari
            </div>
          </div>

          <!-- Jenis Cuti -->
          <div class="mb-3">
            <label for="editJenisCuti" class="form-label">
              <i class="bx bx-category"></i> Jenis Cuti <span class="text-danger">*</span>
            </label>
            <select class="form-select" id="editJenisCuti" name="jenis_cuti" required>
              <option value="">-- Pilih Jenis Cuti --</option>
              <option data-color="#0d6efd" data-icon="bx-calendar-check"> Tahunan</option>
              <option data-color="#dc3545" data-icon="bx-plus-medical"> Sakit</option>
              <option data-color="#fd7e14" data-icon="bx-time"> Izin</option>
              <option data-color="#6c757d" data-icon="bx-dots-horizontal-rounded"> Lainnya</option>
            </select>
            <div class="invalid-feedback">Jenis cuti wajib dipilih.</div>
          </div>

          <!-- Karyawan Pengganti -->
          <div class="mb-3">
            <label for="editKaryawanPengganti" class="form-label">
              <i class="bx bx-user-plus"></i> Karyawan Pengganti <small class="text-muted">(Opsional)</small>
            </label>
            <select class="form-select" id="editKaryawanPengganti" name="karyawan_pengganti_id">
              <option value="">-- Pilih Karyawan Pengganti --</option>
              <!-- Will be populated dynamically -->
            </select>
            <small class="text-muted">Pilih karyawan yang akan menggantikan selama cuti</small>
          </div>

          <!-- Keterangan -->
          <div class="mb-3">
            <label for="editKeterangan" class="form-label">
              <i class="bx bx-message-square-detail"></i> Keterangan/Alasan Cuti <span class="text-danger">*</span>
            </label>
            <textarea class="form-control" id="editKeterangan" name="keterangan" rows="4" placeholder="Masukkan alasan/keterangan cuti..." required></textarea>
          </div>

          <!-- Sisa Hak Cuti Info -->
          <div class="alert alert-warning" id="editSisaCutiInfo" style="display: none;">
            <i class="bx bx-info-circle"></i> <strong>Sisa Hak Cuti:</strong> <span id="editSisaCutiText">-</span> hari
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-dismiss="modal" onclick="$('#modalEditCuti').modal('hide')">
          <i class="bx bx-x"></i> Batal
        </button>
        <button type="button" class="btn btn-primary" id="btnSaveEdit" onclick="updateCuti()">
          <i class="bx bx-save"></i> Simpan Perubahan
        </button>
      </div>
    </div>
  </div>
</div>