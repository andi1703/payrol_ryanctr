<!-- Modal Detail Karyawan -->
<div class="modal fade" id="modal-detail-karyawan" tabindex="-1" role="dialog" aria-labelledby="modalDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="modalDetailLabel">
          <i class="ri-user-line me-2"></i>Detail Karyawan
        </h5>
        <button type="button" class="btn-close btn-close-white" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <!-- Foto/Avatar -->
          <div class="col-md-4 text-center mb-3">
            <img id="detail_foto" src="<?php echo base_url('assets_back/images/users/avatar-1.jpg'); ?>" class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;" alt="Foto Karyawan">
            <div class="mt-3">
              <div id="detail_qr" class="d-inline-block"></div>
            </div>
          </div>

          <!-- Data Karyawan -->
          <div class="col-md-8">
            <table class="table table-borderless">
              <tbody>
                <tr>
                  <th width="35%">Nama Lengkap</th>
                  <td width="5%">:</td>
                  <td id="detail_nama">-</td>
                </tr>
                <tr>
                  <th>NIP</th>
                  <td>:</td>
                  <td id="detail_nip">-</td>
                </tr>
                <tr>
                  <th>Email</th>
                  <td>:</td>
                  <td id="detail_email">-</td>
                </tr>
                <tr>
                  <th>Tempat, Tanggal Lahir</th>
                  <td>:</td>
                  <td id="detail_ttl">-</td>
                </tr>
                <tr>
                  <th>Jenis Kelamin</th>
                  <td>:</td>
                  <td id="detail_jenis_kelamin">-</td>
                </tr>
                <tr>
                  <th>Jabatan</th>
                  <td>:</td>
                  <td><span id="detail_jabatan">-</span></td>
                </tr>
                <tr>
                  <th>No. WhatsApp</th>
                  <td>:</td>
                  <td id="detail_whatsapp">-</td>
                </tr>
                <tr>
                  <th>Alamat</th>
                  <td>:</td>
                  <td id="detail_alamat">-</td>
                </tr>
                <tr>
                  <th>Tanggal Masuk</th>
                  <td>:</td>
                  <td id="detail_tanggal_masuk">-</td>
                </tr>
                <tr>
                  <th>Masa Kerja</th>
                  <td>:</td>
                  <td id="detail_masa_kerja" class="fw-semibold text-primary">-</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <hr class="my-4">

        <!-- Informasi Gaji -->
        <h6 class="mb-3"><i class="ri-money-dollar-circle-line me-2"></i>Informasi Gaji</h6>
        <div class="row">
          <div class="col-md-4 mb-2">
            <div class="card bg-light h-100">
              <div class="card-body py-2">
                <p class="text-muted mb-1 small">Tipe Gaji</p>
                <h6 id="detail_tipe_gaji" class="mb-0">-</h6>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-2">
            <div class="card bg-light h-100">
              <div class="card-body py-2">
                <p class="text-muted mb-1 small">Gaji Pokok</p>
                <h6 id="detail_gaji_pokok" class="mb-0 text-success">-</h6>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-2">
            <div class="card bg-light h-100">
              <div class="card-body py-2">
                <p class="text-muted mb-1 small">Potongan BPJS (3%)</p>
                <h6 id="detail_potongan_bpjs" class="mb-0 text-danger">-</h6>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        <button type="button" class="btn btn-warning" onclick="closeDetailAndEdit()">
          <i class="ri-edit-line me-1"></i>Edit Data
        </button>
      </div>
    </div>
  </div>
</div>