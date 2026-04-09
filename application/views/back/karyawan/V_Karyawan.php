<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    .table-responsive {
      width: 100%;
      overflow-x: auto
    }

    #datatable {
      width: 100% !important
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
                  <h4 class="mb-0 font-size-18">Karyawan Management</h4>
                  <p class="mb-0 text-muted">Kelola data karyawan</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Karyawan</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h4 class="card-title mb-0">Daftar Karyawan</h4>
                  <div class="btn-group">
                    <a href="<?php echo base_url('Back_Karyawan/print_qr_codes'); ?>" target="_blank" class="btn btn-info"><i class="ri-qr-code-line me-2"></i>Print QR Codes</a>
                    <button class="btn btn-success" onclick="openImportModal()"><i class="ri-file-excel-line me-2"></i>Import Excel</button>
                    <a href="<?php echo base_url('Back_Karyawan/export_excel'); ?>" class="btn btn-warning"><i class="ri-download-2-line me-2"></i>Download Data</a>
                    <button class="btn btn-primary" onclick="tambah_data()"><i class="ri-add-circle-line me-2"></i>Tambah Karyawan</button>
                  </div>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-hover align-middle w-100">
                      <thead class="table-dark">
                        <tr>
                          <th class="text-center align-middle" style="width: 50px;">No</th>
                          <th class="text-center align-middle" style="width: 80px;">Gambar</th>
                          <th class="text-center align-middle" style="width: 120px;">NIP</th>
                          <th class="align-middle">Nama</th>
                          <th class="text-center align-middle" style="width: 120px;">Jenis Kelamin</th>
                          <th class="text-center align-middle" style="width: 120px;">Masa Kerja</th>
                          <th class="text-center align-middle" style="width: 140px;">No Whatsapp</th>
                          <th class="text-center align-middle" style="width: 100px;">Tipe Gaji</th>
                          <th class="text-center align-middle" style="width: 80px;">QR</th>
                          <th class="text-center align-middle" style="width: 150px;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="show_data_karyawan">
                        <?php if (!empty($karyawans)) : ?>
                          <?php foreach ($karyawans as $index => $row) : ?>
                            <tr>
                              <td class="text-center align-middle"><?php echo $index + 1; ?></td>
                              <td class="text-center align-middle">
                                <?php
                                $avatar = (!empty($row['avatar']) && file_exists('./uploads/avatar/' . $row['avatar']))
                                  ? base_url('uploads/avatar/' . $row['avatar'])
                                  : base_url('assets_back/images/users/avatar-1.jpg');
                                ?>
                                <img src="<?php echo $avatar; ?>" class="rounded-circle img-thumbnail" style="width:50px; height:50px; object-fit:cover;" alt="Foto">
                              </td>
                              <td class="text-center align-middle"><?php echo htmlspecialchars($row['nip'] ?? '-'); ?></td>
                              <td class="align-middle">
                                <strong><?php echo htmlspecialchars($row['nama'] ?? '-'); ?></strong><br>
                                <small class="text-muted" style="font-size:11px;"><?php echo htmlspecialchars($row['jabatan'] ?? '-'); ?></small>
                              </td>
                              <td class="text-center align-middle"><?php echo htmlspecialchars($row['jenis_kelamin'] ?? '-'); ?></td>
                              <td class="text-center align-middle">
                                <?php
                                $masa_kerja = '-';
                                if (!empty($row['tanggal_masuk']) && $row['tanggal_masuk'] !== '0000-00-00') {
                                  $masuk = new DateTime($row['tanggal_masuk']);
                                  $now   = new DateTime();
                                  $diff  = $masuk->diff($now);
                                  $mk = '';
                                  if ($diff->y > 0) $mk .= $diff->y . ' thn ';
                                  if ($diff->m > 0) $mk .= $diff->m . ' bln';
                                  $masa_kerja = trim($mk) ?: '< 1 bln';
                                }
                                echo htmlspecialchars($masa_kerja);
                                ?>
                              </td>
                              <td class="text-center align-middle"><?php echo htmlspecialchars($row['whatsapp'] ?? '-'); ?></td>
                              <td class="text-center align-middle">
                                <span class="badge <?php echo ($row['tipe_gaji'] ?? '') == 'bulanan' ? 'bg-primary text-white' : 'bg-success text-white'; ?>">
                                  <?php echo strtoupper($row['tipe_gaji'] ?? '-'); ?>
                                </span>
                              </td>
                              <td class="text-center align-middle">
                                <?php if (!empty($row['qr_code']) && $row['qr_code'] != '-') : ?>
                                  <img src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&data=<?php echo urlencode($row['qr_code']); ?>" class="img-thumbnail" style="max-width:60px">
                                <?php else : ?>
                                  -
                                <?php endif; ?>
                              </td>
                              <td class="text-center align-middle">
                                <div class="btn-group">
                                  <?php
                                  $card_data = [
                                    'nama' => $row['nama'] ?? '-',
                                    'jabatan' => $row['jabatan'] ?? '-',
                                    'nip' => $row['nip'] ?? '-',
                                    'qr' => !empty($row['qr_code']) && $row['qr_code'] != '-' ? $row['qr_code'] : ($row['nip'] ?? '')
                                  ];
                                  ?>
                                  <button class="btn btn-sm btn-info" onclick="detail_data(<?php echo $row['id']; ?>)" title="Detail">
                                    <i class="ri-eye-line"></i>
                                  </button>
                                  <button class="btn btn-sm btn-warning" onclick="edit_data(<?php echo $row['id']; ?>)" title="Edit">
                                    <i class="ri-edit-line"></i>
                                  </button>
                                  <button class="btn btn-sm btn-secondary" data-card='<?php echo htmlspecialchars(json_encode($card_data), ENT_QUOTES, 'UTF-8'); ?>' onclick="openIdCardFromBtn(this)" title="Download ID Card">
                                    <i class="ri-download-line"></i>
                                  </button>
                                  <button class="btn btn-sm btn-danger" onclick="hapus_data(<?php echo $row['id']; ?>)" title="Hapus">
                                    <i class="ri-delete-bin-line"></i>
                                  </button>
                                </div>
                              </td>
                            </tr>
                          <?php endforeach; ?>
                        <?php else : ?>
                          <tr>
                            <td colspan="10" class="text-center text-muted">Tidak ada data</td>
                          </tr>
                        <?php endif; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <?php $this->load->view('back/karyawan/V_Karyawan_form'); ?>
          <?php $this->load->view('back/karyawan/V_Karyawan_modal_detail'); ?>
          <?php $this->load->view('back/karyawan/V_Karyawan_modal_import'); ?>

        </div>
      </div>
      <?php $this->load->view('back_partial/footer'); ?>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>

  <script src="<?php echo base_url('assets_back/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>

  <script>
    function openIdCardFromBtn(btn) {
      try {
        var data = JSON.parse(btn.getAttribute('data-card'));
      } catch (e) {
        alert('Data kartu tidak valid');
        return;
      }
      var params = new URLSearchParams();
      if (data.nama) params.set('nama', data.nama);
      if (data.nip) params.set('nip', data.nip);
      if (data.jabatan) params.set('jabatan', data.jabatan);
      if (data.qr) params.set('qr', data.qr);
      var url = '<?php echo base_url('Back_Karyawan/idcard'); ?>' + '?' + params.toString();
      window.open(url, '_blank');
    }
  </script>

  <?php $this->load->view('back/karyawan/V_Karyawan_js'); ?>
</body>

</html>