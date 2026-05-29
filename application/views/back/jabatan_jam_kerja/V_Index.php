<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    .jjk-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, .07);
    }

    .jjk-card .card-header {
      background: #fff;
      border-bottom: 2px solid #f1f3f5;
      border-radius: 12px 12px 0 0;
      padding: 14px 20px;
    }

    .jjk-card .card-title {
      font-size: 15px;
      font-weight: 700;
      color: #1e293b;
    }

    .info-cara-kerja {
      background: #f0f9ff;
      border-left: 4px solid #0891b2;
      border-radius: 0 8px 8px 0;
      padding: 12px 16px;
      margin-bottom: 18px;
      font-size: 12.5px;
      color: #0c4a6e;
    }

    .info-cara-kerja strong {
      color: #0e7490;
    }

    .info-cara-kerja ul {
      margin: 6px 0 0 0;
      padding-left: 18px;
    }

    .info-cara-kerja li {
      margin-bottom: 3px;
    }

    #datatable thead tr th {
      background: #1a1a2e;
      color: rgba(255, 255, 255, .85);
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .6px;
      border: none;
      padding: 11px 14px;
      white-space: nowrap;
    }

    #datatable tbody tr:nth-child(even) td {
      background: #fafaf8;
    }

    #datatable tbody tr:hover td {
      background: #f0fdfb;
    }

    #datatable tbody td {
      font-size: 13px;
      color: #1e293b;
      padding: 9px 14px;
      border-bottom: 1px solid #f1f3f5;
      vertical-align: middle;
    }

    .nama-jabatan {
      font-weight: 600;
      color: #1e293b;
      font-size: 13px;
    }

    .badge-jumlah {
      display: inline-block;
      background: #4f46e5;
      color: #fff;
      font-size: 11px;
      font-weight: 600;
      padding: 3px 11px;
      border-radius: 20px;
    }

    .badge-aktif {
      display: inline-block;
      background: #059669;
      color: #fff;
      font-size: 11px;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 20px;
      margin-right: 3px;
    }

    .badge-nonaktif {
      display: inline-block;
      background: #64748b;
      color: #fff;
      font-size: 11px;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 20px;
    }

    .badge-belum {
      display: inline-block;
      background: #f59e0b;
      color: #fff;
      font-size: 11px;
      font-weight: 600;
      padding: 3px 11px;
      border-radius: 20px;
    }

    .btn-atur {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background: #1a1a2e;
      color: #fff;
      border: none;
      border-radius: 7px;
      padding: 5px 14px;
      font-size: 12px;
      font-weight: 600;
      text-decoration: none;
      transition: background .15s;
    }

    .btn-atur:hover {
      background: #2d2d4e;
      color: #fff;
      text-decoration: none;
    }
  </style>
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
              <div class="card jjk-card">
                <div class="card-header">
                  <h4 class="card-title mb-0">Daftar Jabatan</h4>
                </div>
                <div class="card-body">
                  <div class="info-cara-kerja">
                    <i class="ri-information-line"></i> <strong>Cara Kerja:</strong>
                    <ul>
                      <li>Pilih jabatan, lalu pilih jam kerja yang tersedia</li>
                      <li>1 jabatan bisa punya multiple jam kerja (contoh: shift pagi, siang, malam)</li>
                      <li>Toggle aktif/nonaktif untuk mengatur jam kerja mana yang sedang dipakai</li>
                      <li>Semua karyawan dengan jabatan yang sama otomatis menggunakan jam kerja yang sama</li>
                    </ul>
                  </div>

                  <div class="table-responsive">
                    <table id="datatable" class="table align-middle w-100">
                      <thead>
                        <tr>
                          <th style="width: 50px;">#</th>
                          <th>Nama Jabatan</th>
                          <th class="text-center" style="width: 160px;">Jumlah Karyawan</th>
                          <th class="text-center" style="width: 170px;">Jam Kerja</th>
                          <th class="text-center" style="width: 120px;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if (!empty($jabatan_list)) : ?>
                          <?php $no = 1;
                          foreach ($jabatan_list as $item) : ?>
                            <tr>
                              <td class="text-center"><?= $no++ ?></td>
                              <td>
                                <span class="nama-jabatan"><?= htmlspecialchars($item['jabatan']) ?></span>
                              </td>
                              <td class="text-center">
                                <span class="badge-jumlah"><?= $item['jumlah_karyawan'] ?> orang</span>
                              </td>
                              <td class="text-center">
                                <?php if ($item['jam_kerja_count'] > 0) : ?>
                                  <span class="badge-aktif"><?= $item['jam_kerja_active_count'] ?> aktif</span>
                                  <span class="badge-nonaktif"><?= $item['jam_kerja_count'] - $item['jam_kerja_active_count'] ?> nonaktif</span>
                                <?php else : ?>
                                  <span class="badge-belum">Belum diatur</span>
                                <?php endif; ?>
                              </td>
                              <td class="text-center">
                                <a href="<?= base_url('Back_JabatanJamKerja/assign?jabatan=' . urlencode($item['jabatan'])) ?>" class="btn-atur" title="Atur Jam Kerja">
                                  <i class="ri-settings-3-line"></i> Atur
                                </a>
                              </td>
                            </tr>
                          <?php endforeach; ?>
                        <?php else : ?>
                          <tr>
                            <td colspan="5" class="text-center text-muted py-3">Tidak ada data jabatan</td>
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