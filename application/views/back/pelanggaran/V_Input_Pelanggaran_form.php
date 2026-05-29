<div class="modal fade" id="modal-input-pelanggaran" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="formInputPelanggaran">

        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="modalInputTitle">Tambah Pelanggaran</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="stat" id="ipStat" value="tambah">
          <input type="hidden" name="id" id="ipId" value="">

          <!-- Karyawan -->
          <div class="mb-3">
            <label class="form-label">Karyawan <span class="text-danger">*</span></label>
            <select name="karyawan_id" id="ipKaryawanId" class="form-control" required>
              <option value="">— Pilih Karyawan —</option>
            </select>
          </div>

          <!-- Tanggal -->
          <div class="mb-3">
            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
            <input type="date" name="tanggal" id="ipTanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
          </div>

          <!-- Kategori -->
          <div class="mb-3">
            <label class="form-label">Kategori Pelanggaran <span class="text-danger">*</span></label>
            <select name="kategori_id" id="ipKategoriId" class="form-control" required onchange="onKategoriChange(this)">
              <option value="">— Pilih Kategori —</option>
            </select>
            <div class="form-text" id="ipKategoriInfo"></div>
          </div>

          <!-- Nominal (only for is_custom) -->
          <div class="mb-3 d-none" id="rowNominalInput">
            <label class="form-label">Nominal Potongan <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text">Rp</span>
              <input type="number" name="nominal" id="ipNominal" class="form-control" min="0" step="1000" value="0" placeholder="0">
            </div>
            <div class="form-text">Isi nominal potongan untuk kategori ini.</div>
          </div>

          <!-- Keterangan -->
          <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" id="ipKeterangan" class="form-control" rows="3" placeholder="Deskripsi singkat pelanggaran..." maxlength="500"></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger" id="btnIpSimpan">
            <i class="bx bx-save me-1"></i>Simpan
          </button>
        </div>

      </form>
    </div>
  </div>
</div>