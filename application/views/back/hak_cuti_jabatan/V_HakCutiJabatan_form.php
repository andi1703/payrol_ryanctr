<div class="modal fade" id="form-modal-hak-cuti-form" tabindex="-1" aria-hidden="true">
  <style>
    #form-modal-hak-cuti-form .form-control {
      height: calc(2.25rem + 2px);
      padding: .375rem .75rem;
      border-radius: .375rem;
    }
  </style>
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formHakCuti">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Hak Cuti Jabatan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="stat" value="add">
          <input type="hidden" name="id" value="">

          <div class="row">
            <div class="col-12 mb-3">
              <label class="form-label">Jabatan <span class="text-danger">*</span></label>
              <select name="jabatan_id" id="jabatan_id" class="form-select" required>
                <option value="">-- Pilih Jabatan --</option>
              </select>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Jenis Cuti <span class="text-danger">*</span></label>
              <select name="jenis_cuti" id="jenis_cuti" class="form-select" required>
                <option value="">-- Pilih Jenis Cuti --</option>
                <option value="tahunan">Cuti Tahunan</option>
                <option value="sakit">Cuti Sakit</option>
                <option value="izin">Cuti Izin</option>
                <option value="lainnya">Lainnya</option>
              </select>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Jumlah Cuti per Tahun <span class="text-danger">*</span></label>
              <input type="number" name="jumlah_cuti_tahunan" id="jumlah_cuti_tahunan" class="form-control" placeholder="Contoh: 12" min="0" required>
              <small class="text-muted">Jumlah hari cuti tahunan yang berhak diterima</small>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Keterangan</label>
              <textarea name="keterangan" id="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan (opsional)"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>