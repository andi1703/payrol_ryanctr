<!-- Modal Form: Tambah / Edit Admin User -->
<div class="modal fade" id="modalUserForm" tabindex="-1" aria-hidden="true">
  <style>
    #modalUserForm .modal-header {
      background: #1e293b;
      color: #fff;
      border-radius: 10px 10px 0 0;
      padding: 14px 20px;
    }

    #modalUserForm .modal-title {
      font-size: 14px;
      font-weight: 700;
    }

    #modalUserForm .btn-close {
      filter: invert(1);
    }

    #modalUserForm .form-label {
      font-size: 12px;
      font-weight: 700;
      color: #374151;
      margin-bottom: 4px;
    }

    #modalUserForm .form-control,
    #modalUserForm .form-select {
      font-size: 13px;
      border-radius: 7px;
    }

    #modalUserForm .form-text {
      font-size: 11px;
      color: #94a3b8;
    }

    #modalUserForm .badge-role {
      font-size: 11px;
      font-weight: 700;
      padding: 3px 8px;
      border-radius: 5px;
    }

    #modalUserForm .role-1 {
      background: #fee2e2;
      color: #991b1b;
    }

    #modalUserForm .role-2 {
      background: #e0f2fe;
      color: #0369a1;
    }

    #modalUserForm .role-3 {
      background: #dcfce7;
      color: #166534;
    }

    #modalUserForm .btn-simpan {
      background: #4f46e5;
      color: #fff;
      border: none;
      font-size: 13px;
      font-weight: 600;
      border-radius: 7px;
      padding: 8px 22px;
      transition: background .15s;
    }

    #modalUserForm .btn-simpan:hover {
      background: #4338ca;
    }
  </style>
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:10px; border:none;">
      <form id="formUser" autocomplete="off">
        <div class="modal-header">
          <h5 class="modal-title" id="modalUserTitle">Tambah Akses Admin</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <!-- Hidden fields -->
          <input type="hidden" id="user_mode" name="mode" value="tambah">
          <input type="hidden" id="user_id_user" name="id_user" value="">

          <!-- Karyawan dropdown (hanya tampil saat tambah) -->
          <div id="row_karyawan" class="mb-3">
            <label class="form-label">Karyawan <span class="text-danger">*</span></label>
            <select name="id_karyawan" id="user_id_karyawan" class="form-control form-select" required>
              <option value="">— Pilih Karyawan —</option>
            </select>
            <small class="form-text">Hanya karyawan aktif yang belum memiliki akun yang ditampilkan.</small>
          </div>

          <!-- Nama (readonly, tampil saat edit) -->
          <div id="row_nama_edit" class="mb-3" style="display:none;">
            <label class="form-label">Karyawan</label>
            <input type="text" id="user_nama_edit" class="form-control" readonly>
          </div>

          <!-- Username -->
          <div class="mb-3">
            <label class="form-label">Username <span class="text-danger">*</span></label>
            <input type="text" name="username" id="user_username" class="form-control" placeholder="Contoh: admin.payroll" required>
          </div>

          <!-- Password -->
          <div class="mb-3">
            <label class="form-label" id="lbl_password">
              Password <span class="text-danger">*</span>
            </label>
            <div class="input-group">
              <input type="password" name="password" id="user_password" class="form-control" placeholder="Min. 6 karakter">
              <button type="button" class="btn btn-outline-secondary btn-sm px-3" id="btn_toggle_pass" tabindex="-1" title="Tampilkan/Sembunyikan">
                <i class="ri-eye-line" id="ico_pass"></i>
              </button>
            </div>
            <small class="form-text" id="hint_password">Minimal 6 karakter.</small>
          </div>

          <!-- Role -->
          <div class="mb-3">
            <label class="form-label">Tingkatan Role <span class="text-danger">*</span></label>
            <select name="id_role" id="user_id_role" class="form-control form-select" required>
              <option value="">— Pilih Role —</option>
            </select>
          </div>

          <!-- Status Aktif (hanya tampil saat edit) -->
          <div id="row_status" class="mb-1" style="display:none;">
            <label class="form-label">Status Akun</label>
            <select name="is_active" id="user_is_active" class="form-control form-select">
              <option value="1">Aktif</option>
              <option value="0">Nonaktif</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn-simpan" id="btn_simpan_user">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>