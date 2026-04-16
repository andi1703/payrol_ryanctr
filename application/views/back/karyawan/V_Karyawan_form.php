<div class="modal fade" id="form-modal-karyawan-form" tabindex="-1" aria-hidden="true">
  <style>
    /* Make select elements in the modal match input styling */
    #form-modal-karyawan-form .form-select,
    #form-modal-karyawan-form .form-control {
      height: calc(2.25rem + 2px);
      padding: .375rem .75rem;
      border-radius: .375rem;
    }

    #form-modal-karyawan-form .form-select {
      appearance: none;
      -webkit-appearance: none;
    }
  </style>
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="formKaryawan" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Data Pegawai/User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="stat" value="add">
          <input type="hidden" name="id" value="">

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">NIP <span class="text-danger">*</span></label>
              <input type="text" name="nip" id="nip" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" name="nama" id="nama" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Email <span class="text-danger">*</span></label>
              <input type="email" name="email" id="email" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Password <small class="text-muted" id="passwordHint">(default: 123456)</small></label>
              <div class="input-group">
                <input type="password" name="password" id="password" class="form-control" placeholder="Kosongkan jika tidak diubah" value="123456">
                <button class="btn btn-outline-secondary" type="button" id="togglePassword"><i class="fa fa-eye"></i></button>
              </div>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Tempat Lahir</label>
              <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Lahir</label>
              <input type="text" name="tanggal_lahir" id="tanggal_lahir" class="form-control" placeholder="dd/mm/yyyy" autocomplete="off">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Masuk Kerja <span class="text-danger">*</span></label>
              <input type="text" name="tanggal_masuk" id="tanggal_masuk" class="form-control" placeholder="dd/mm/yyyy" autocomplete="off" required>
            </div>

            <!-- <div class="col-md-6 mb-3">
              <label class="form-label">Penempatan</label>
              <select name="lokasi_id" id="lokasi_id" class="form-select form-control">
                <option value="" disabled selected>-- Pilih Lokasi Kankor --</option>
              </select>
            </div> -->

            <div class="col-md-6 mb-3">
              <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
              <select name="jenis_kelamin" id="jenis_kelamin" class="form-select form-control" required>
                <option value="" disabled selected>-- Pilih Jenis Kelamin --</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Jabatan <span class="text-danger">*</span></label>
              <select name="jabatan" id="jabatan" class="form-select form-control" required>
                <option value="" disabled selected>-- Pilih Jabatan --</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Tipe Gaji <span class="text-danger">*</span></label>
              <select name="tipe_gaji" id="tipe_gaji" class="form-select form-control" required>
                <option value="" disabled selected>-- Pilih Tipe Gaji --</option>
                <option value="harian">Harian</option>
                <option value="bulanan">Bulanan</option>
              </select>
            </div>

            <!-- 
            <div class="col-12 mb-3">
              <div class="card border-info mb-0" style="background:#eaf6ff;">
                <div class="card-body py-2 px-3">
                  <p class="mb-1 fw-semibold text-info"><i class="ri-shield-check-line me-1"></i>Rincian Iuran BPJS (Otomatis)</p>
                  <div class="row align-items-center">
                    <div class="col-md-4 text-center border-end">
                      <small class="text-muted d-block fw-semibold">Total Iuran BPJS</small>
                      <small class="text-muted d-block" style="font-size:0.75em;">Gaji Pokok &times; 10%</small>
                      <div id="bpjs_total_display" class="fw-bold text-dark mt-1">Rp 0</div>
                    </div>
                    <div class="col-md-4 text-center border-end">
                      <small class="text-muted d-block fw-semibold">Ditanggung PT Ryan Catering</small>
                      <small class="text-muted d-block" style="font-size:0.75em;">7 dari 10% &rarr; <span class="text-success fw-semibold">7/10 bagian</span></small>
                      <div id="bpjs_pt_display" class="fw-bold text-success mt-1">Rp 0</div>
                    </div>
                    <div class="col-md-4 text-center">
                      <small class="text-muted d-block fw-semibold">Potongan Karyawan</small>
                      <small class="text-muted d-block" style="font-size:0.75em;">3 dari 10% &rarr; <span class="text-danger fw-semibold">3/10 bagian</span></small>
                      <div id="bpjs_kary_display" class="fw-bold text-danger mt-1">Rp 0</div>
                    </div>
                  </div>
                  <div class="mt-2 pt-2 border-top text-center">
                    <small class="text-muted" style="font-size:0.8em;"><i class="ri-information-line"></i> Total BPJS = Gaji Pokok &times; 10% &nbsp;|&nbsp; Perusahaan menanggung 7% &nbsp;+&nbsp; Karyawan membayar 3% &nbsp;=&nbsp; 10%</small>
                  </div>
                </div>
              </div>
            </div> -->

            <div class="col-md-6 mb-3">
              <label class="form-label">No. Telp/WhatsApp <span class="text-danger">*</span></label>
              <input type="text" name="whatsapp" id="whatsapp" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Gaji Pokok <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="text" id="gaji_pokok_display" class="form-control" placeholder="0">
              </div>
              <input type="hidden" name="gaji_pokok" id="gaji_pokok" value="0">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Alamat Lengkap</label>
              <textarea name="alamat" id="alamat" class="form-control" rows="3"></textarea>
            </div>

            <!-- BPJS Manual Input -->
            <div class="col-md-6 mb-3">
              <label class="form-label">Potongan BPJS <span class="badge bg-danger" style="font-size:0.78em;">Karyawan 3%</span></label>
              <input type="text" id="bpjs_karyawan_display" class="form-control" placeholder="Rp 0" style="font-weight:600; color:#e83e8c;">
              <small class="text-muted">Isi manual nominal potongan karyawan</small>
              <input type="hidden" name="potongan_bpjs" id="potongan_bpjs" value="0">
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Foto Profil</label>
              <input type="file" name="avatar" id="avatar" class="form-control" accept="image/*">
              <div id="avatar-preview" style="display:none; margin-top:10px;">
                <img id="preview-avatar" src="" alt="Preview" style="max-width:120px; border-radius:50%; border:3px solid #e3e6f0;">
                <div class="mt-2">
                  <button type="button" class="btn btn-sm btn-danger" onclick="removeAvatarPreview()"><i class="fas fa-times"></i> Hapus Preview</button>
                </div>
              </div>
            </div>

          </div>
        </div>
        <div class="modal-footer d-flex justify-content-between align-items-center">
          <small class="text-danger"><span class="text-danger">*</span> Wajib diisi</small>
          <div>
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Kembali</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>