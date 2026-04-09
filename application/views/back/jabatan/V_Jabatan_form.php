<div class="modal fade" id="form-modal-jabatan-form" tabindex="-1" aria-hidden="true">
  <style>
    #form-modal-jabatan-form .form-control {
      height: calc(2.25rem + 2px);
      padding: .375rem .75rem;
      border-radius: .375rem;
    }
  </style>
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formJabatan">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Data Jabatan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="stat" value="add">
          <input type="hidden" name="id" value="">

          <div class="row">
            <div class="col-12 mb-3">
              <label class="form-label">Nama Jabatan <span class="text-danger">*</span></label>
              <input type="text" name="jabatan" id="jabatan" class="form-control" placeholder="Contoh: Manager, Supervisor, Staff" required>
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