<div class="modal fade" id="form-modal-hari-libur-form" tabindex="-1" aria-hidden="true">
  <style>
    #form-modal-hari-libur-form .form-control {
      height: calc(2.25rem + 2px);
      padding: .375rem .75rem;
      border-radius: .375rem;
    }
  </style>
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formHariLibur">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Data Hari Libur</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="stat" value="add">
          <input type="hidden" name="id" value="">

          <div class="row">
            <div class="col-12 mb-3">
              <label class="form-label">Tanggal Libur <span class="text-danger">*</span></label>
              <div class="input-group date" id="dpTanggalLibur">
                <input type="text" id="tanggal_libur_display" class="form-control" placeholder="dd/mm/yyyy" autocomplete="off">
                <span class="input-group-append">
                  <span class="input-group-text" style="cursor:pointer;"><i class="bx bx-calendar"></i></span>
                </span>
              </div>
              <input type="hidden" name="tanggal_libur" id="tanggal_libur">
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Nama Libur <span class="text-danger">*</span></label>
              <input type="text" name="nama_libur" id="nama_libur" class="form-control" placeholder="Contoh: Hari Kemerdekaan RI" required>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Keterangan</label>
              <textarea name="keterangan" id="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan (opsional)"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" onclick="hideModal('#form-modal-hari-libur-form')">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>