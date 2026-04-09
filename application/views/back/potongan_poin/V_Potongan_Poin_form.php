<div class="modal fade" id="modal-kategori-pelanggaran" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="formKategoriPelanggaran">

        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="modalKategoriTitle">Tambah Kategori Pelanggaran</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="stat" id="kpStat" value="tambah">
          <input type="hidden" name="id" id="kpId" value="">

          <!-- Nama Kategori -->
          <div class="mb-3">
            <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
            <input type="text" name="nama_kategori" id="kpNama" class="form-control" placeholder="Contoh: Telat, Temuan Fatal, dll" required maxlength="100">
          </div>

          <!-- Custom Nominal Toggle -->
          <div class="mb-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="kpIsCustom" name="is_custom" value="1" onchange="toggleNominalCustom()">
              <label class="form-check-label" for="kpIsCustom">
                Nominal custom (diisi saat input pelanggaran)
              </label>
            </div>
          </div>

          <!-- Nominal -->
          <div class="mb-3" id="rowNominal">
            <label class="form-label">Nominal Potongan (Rp) <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text">Rp</span>
              <input type="number" name="nominal" id="kpNominal" class="form-control" min="0" step="1000" value="0" placeholder="0">
            </div>
            <div class="form-text">Nominal potongan tetap untuk kategori ini.</div>
          </div>

          <!-- Nilai Poin + Warna dalam satu row -->
          <div class="row">
            <!-- Nilai Poin -->
            <div class="col-6 mb-3">
              <label class="form-label">Nilai Poin</label>
              <div class="input-group">
                <input type="number" name="nilai_poin" id="kpNilaiPoin" class="form-control" min="0" max="9999" step="1" value="0" placeholder="0">
                <span class="input-group-text">poin</span>
              </div>
              <div class="form-text">Contoh: Telat = 10 poin</div>
            </div>
            <!-- Warna -->
            <div class="col-6 mb-3">
              <label class="form-label">Warna Sel Kalender</label>
              <div class="d-flex align-items-center gap-2">
                <input type="color" name="warna" id="kpWarna" class="form-control form-control-color" value="#fef9c3" style="height:38px; width:60px;">
                <input type="text" id="kpWarnaHex" class="form-control form-control-sm" maxlength="7" placeholder="#fef9c3" style="width:90px;" oninput="syncColorFromText(this.value)">
              </div>
            </div>
          </div>
          <!-- urutan tetap dikirim sebagai hidden agar tidak error di DB -->
          <input type="hidden" name="urutan" id="kpUrutan" value="0">

          <!-- Preview -->
          <div class="mb-1">
            <label class="form-label d-block mb-1">Preview</label>
            <span id="kpPreview" class="badge fs-6 px-3 py-2" style="background:#fef9c3; color:#333; border:1px solid #dee2e6;">
              Nama Kategori
            </span>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary" id="btnKpSimpan">
            <i class="bx bx-save me-1"></i>Simpan
          </button>
        </div>

      </form>
    </div>
  </div>
</div>