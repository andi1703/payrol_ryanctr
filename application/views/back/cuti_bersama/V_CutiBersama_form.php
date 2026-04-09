<div class="modal fade" id="form-modal-cuti-bersama-form" tabindex="-1" aria-hidden="true">
  <style>
    #form-modal-cuti-bersama-form .form-control {
      height: calc(2.25rem + 2px);
      padding: .375rem .75rem;
      border-radius: .375rem;
    }
  </style>
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formCutiBersama">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Data Cuti Bersama</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="stat" value="add">
          <input type="hidden" name="id" value="">

          <div class="row">
            <div class="col-12 mb-3">
              <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
              <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" required>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
              <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control" required>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Nama Cuti Bersama <span class="text-danger">*</span></label>
              <input type="text" name="nama_cuti" id="nama_cuti" class="form-control" placeholder="Contoh: Cuti Bersama Lebaran" required>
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