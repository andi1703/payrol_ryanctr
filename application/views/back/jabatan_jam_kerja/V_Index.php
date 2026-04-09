<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
</head>

<body data-sidebar="dark" data-layout="vertical">
  <div id="layout-wrapper">
    <?php $this->load->view('back_partial/topbar');
    $this->load->view('back_partial/sidebar'); ?>
    <div class="main-content">
      <div class="page-content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-12">
              <div class="page-title-box d-flex align-items-center justify-content-between">
                <div>
                  <h4 class="mb-0 font-size-18">Jam Kerja per Jabatan</h4>
                  <p class="mb-0 text-muted">Atur jam kerja berdasarkan jabatan (lebih efisien)</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Jam Kerja per Jabatan</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h4 class="card-title mb-0">Daftar Jabatan</h4>
                </div>
                <div class="card-body">
                  <div class="alert alert-info">
                    <i class="ri-information-line me-2"></i>
                    <strong>Cara Kerja:</strong>
                    <ul class="mb-0 mt-2">
                      <li>Pilih jabatan, lalu pilih jam kerja yang tersedia</li>
                      <li>1 jabatan bisa punya multiple jam kerja (contoh: shift pagi, siang, malam)</li>
                      <li>Toggle aktif/nonaktif untuk mengatur jam kerja mana yang sedang dipakai</li>
                      <li>Semua karyawan dengan jabatan yang sama otomatis menggunakan jam kerja yang sama</li>
                    </ul>
                  </div>

                  <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-hover align-middle">
                      <thead class="table-dark">
                        <tr>
                          <th style="width: 50px;">#</th>
                          <th>Nama Jabatan</th>
                          <th class="text-center" style="width: 150px;">Jumlah Karyawan</th>
                          <th class="text-center" style="width: 150px;">Jam Kerja</th>
                          <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if (!empty($jabatan_list)) : ?>
                          <?php $no = 1;
                          foreach ($jabatan_list as $item) : ?>
                            <tr>
                              <td class="text-center"><?= $no++ ?></td>
                              <td>
                                <strong><?= htmlspecialchars($item['jabatan']) ?></strong>
                              </td>
                              <td class="text-center">
                                <span class="badge bg-primary text-white"><?= $item['jumlah_karyawan'] ?> orang</span>
                              </td>
                              <td class="text-center">
                                <?php if ($item['jam_kerja_count'] > 0) : ?>
                                  <span class="badge bg-success text-white"><?= $item['jam_kerja_active_count'] ?> aktif</span>
                                  <span class="badge bg-secondary text-white"><?= $item['jam_kerja_count'] - $item['jam_kerja_active_count'] ?> nonaktif</span>
                                <?php else : ?>
                                  <span class="badge bg-warning text-dark">Belum diatur</span>
                                <?php endif; ?>
                              </td>
                              <td class="text-center">
                                <a href="<?= base_url('Back_JabatanJamKerja/assign?jabatan=' . urlencode($item['jabatan'])) ?>" class="btn btn-sm btn-success" title="Atur Jam Kerja">
                                  <i class="ri-settings-3-line"></i> Atur
                                </a>
                              </td>
                            </tr>
                          <?php endforeach; ?>
                        <?php else : ?>
                          <tr>
                            <td colspan="5" class="text-center">Tidak ada data jabatan</td>
                          </tr>
                        <?php endif; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
      <?php $this->load->view('back_partial/footer'); ?>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>

  <script src="<?php echo base_url('assets_back/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.all.min.js'); ?>"></script>

  <script>
    $(document).ready(function() {
      $('#datatable').DataTable({
        order: [
          [1, 'asc']
        ],
        pageLength: 25,
        language: {
          search: "Cari:",
          lengthMenu: "Tampilkan _MENU_ data",
          info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
          infoEmpty: "Tidak ada data",
          zeroRecords: "Tidak ada data yang cocok",
          paginate: {
            first: "Pertama",
            last: "Terakhir",
            next: "Selanjutnya",
            previous: "Sebelumnya"
          }
        }
      });
    });
  </script>
</body>

</html>