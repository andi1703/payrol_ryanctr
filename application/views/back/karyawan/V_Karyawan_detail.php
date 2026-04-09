<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <style>
    .profile-card {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 15px;
      padding: 30px;
      color: white;
      position: relative;
      overflow: hidden;
    }

    .profile-card::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -10%;
      width: 300px;
      height: 300px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
    }

    .profile-avatar {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      border: 5px solid white;
      object-fit: cover;
      margin: 0 auto;
      display: block;
      background: #f0f0f0;
    }

    .badge-status {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 12px;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
    }

    .badge-online {
      background: #10b981;
      color: white;
    }

    .badge-offline {
      background: #6b7280;
      color: white;
    }

    .info-row {
      padding: 15px 0;
      border-bottom: 1px solid #e5e7eb;
    }

    .info-row:last-child {
      border-bottom: none;
    }

    .info-label {
      font-weight: 600;
      color: #6b7280;
      margin-bottom: 5px;
      font-size: 13px;
    }

    .info-value {
      color: #1f2937;
      font-size: 15px;
    }

    .section-title {
      font-size: 12px;
      font-weight: 700;
      color: #9ca3af;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 15px;
      margin-top: 25px;
    }

    .section-title:first-child {
      margin-top: 0;
    }

    .profile-id {
      color: #667eea;
      font-weight: 600;
      font-size: 14px;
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

          <!-- Page Title -->
          <div class="row">
            <div class="col-12">
              <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Profil Karyawan</h4>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('karyawan') ?>">Karyawan</a></li>
                    <li class="breadcrumb-item active">Profil</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <!-- Left Column - Information -->
            <div class="col-lg-8">
              <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Profil</h5>
                  <a href="<?= base_url('karyawan') ?>" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                  </a>
                </div>
                <div class="card-body">

                  <!-- INFORMASI PROFIL -->
                  <div class="section-title">INFORMASI PROFIL</div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="info-row">
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value"><?= htmlspecialchars($karyawan['nama'] ?? '-') ?></div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="info-row">
                        <div class="info-label">Tempat Lahir</div>
                        <div class="info-value"><?= htmlspecialchars($karyawan['tempat_lahir'] ?? '-') ?></div>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="info-row">
                        <div class="info-label">Tanggal Lahir</div>
                        <div class="info-value">
                          <?php
                          if (!empty($karyawan['tanggal_lahir'])) {
                            echo date('d-m-Y', strtotime($karyawan['tanggal_lahir']));
                          } else {
                            echo '-';
                          }
                          ?>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="info-row">
                        <div class="info-label">Jenis Kelamin</div>
                        <div class="info-value"><?= htmlspecialchars($karyawan['jenis_kelamin'] ?? '-') ?></div>
                      </div>
                    </div>
                  </div>

                  <!-- KONTAK -->
                  <div class="section-title">KONTAK</div>

                  <div class="row">
                    <div class="col-12">
                      <div class="info-row">
                        <div class="info-label">Alamat rumah</div>
                        <div class="info-value"><?= htmlspecialchars($karyawan['alamat'] ?? '-') ?></div>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="info-row">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?= htmlspecialchars($karyawan['email'] ?? '-') ?></div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="info-row">
                        <div class="info-label">No. WhatsApp</div>
                        <div class="info-value"><?= htmlspecialchars($karyawan['whatsapp'] ?? '-') ?></div>
                      </div>
                    </div>
                  </div>

                  <!-- PEKERJAAN -->
                  <div class="section-title">PEKERJAAN</div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="info-row">
                        <div class="info-label">Penempatan</div>
                        <div class="info-value"><?= htmlspecialchars($karyawan['penempatan'] ?? 'Ryan Catering') ?></div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="info-row">
                        <div class="info-label">Posisi/Jabatan</div>
                        <div class="info-value"><?= htmlspecialchars($karyawan['posisi'] ?? '-') ?></div>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="info-row">
                        <div class="info-label">Gaji Pokok</div>
                        <div class="info-value">
                          <?php
                          if (isset($karyawan['gaji_pokok'])) {
                            $g = (float) $karyawan['gaji_pokok'];
                            echo 'Rp ' . number_format($g, 0, ',', '.');
                          } else {
                            echo '-';
                          }
                          ?>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="info-row">
                        <div class="info-label">Tipe Gaji</div>
                        <div class="info-value">
                          <?php
                          $t = $karyawan['tipe_gaji'] ?? '';
                          if ($t === 'harian') echo 'Per Hari';
                          elseif ($t === 'bulanan') echo 'Per Bulan';
                          else echo '-';
                          ?>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="info-row">
                        <div class="info-label">NIP</div>
                        <div class="info-value"><?= htmlspecialchars($karyawan['nip'] ?? '-') ?></div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="info-row">
                        <div class="info-label">Status Karyawan</div>
                        <div class="info-value">
                          <?php
                          $status = $karyawan['status'] ?? '';
                          $is_active = ($status == 'Y' || strtolower($status) === 'yes' || strtolower($status) === 'aktif');
                          echo $is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>';
                          ?>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>

            <!-- Right Column - Profile Card -->
            <div class="col-lg-4">
              <div class="card">
                <div class="card-body p-0">
                  <div class="profile-card">
                    <?php
                    $foto = $karyawan['foto'] ?? '';
                    $foto_url = !empty($foto) ? base_url('file/karyawan/' . $foto) : base_url('assets_back/images/users/avatar-1.jpg');
                    ?>
                    <img src="<?= $foto_url ?>" alt="Profile" class="profile-avatar mb-3" onerror="this.src='<?= base_url('assets_back/images/users/avatar-1.jpg') ?>'">

                    <h5 class="text-center mb-2 mt-3"><?= htmlspecialchars($karyawan['nama'] ?? '-') ?></h5>
                    <p class="text-center profile-id mb-3" style="color: rgba(255,255,255,0.9);">
                      #<?= htmlspecialchars($karyawan['nip'] ?? 'N/A') ?>
                    </p>

                    <div class="text-center mb-3">
                      <?php
                      $is_online = false;
                      if (isset($karyawan['online'])) {
                        $is_online = (bool) $karyawan['online'];
                      } elseif (isset($karyawan['status'])) {
                        $is_online = (strtolower($karyawan['status']) === 'online');
                      }
                      ?>
                      <span class="badge-status <?= $is_online ? 'badge-online' : 'badge-offline' ?>">
                        <?= $is_online ? 'ONLINE' : 'OFFLINE' ?>
                      </span>
                    </div>
                  </div>

                  <div class="p-4">
                    <div class="mb-3">
                      <small class="text-muted d-block mb-1">User Sejak</small>
                      <strong>
                        <?php
                        if (!empty($karyawan['created_at'])) {
                          echo date('d F Y', strtotime($karyawan['created_at']));
                        } else {
                          echo '-';
                        }
                        ?>
                      </strong>
                    </div>

                    <div class="mb-3">
                      <small class="text-muted d-block mb-1">Terakhir Login</small>
                      <strong>
                        <?php
                        if (!empty($karyawan['last_login'])) {
                          echo date('d F Y H:i', strtotime($karyawan['last_login']));
                        } else {
                          echo '-';
                        }
                        ?>
                      </strong>
                    </div>

                    <div class="mb-3">
                      <small class="text-muted d-block mb-1">IP</small>
                      <strong><?= htmlspecialchars($karyawan['last_ip'] ?? '-') ?></strong>
                    </div>

                    <div class="mb-0">
                      <small class="text-muted d-block mb-1">Browser</small>
                      <strong><?= htmlspecialchars($karyawan['browser'] ?? '-') ?></strong>
                    </div>
                  </div>

                  <?php if (!empty($karyawan['qr_file'])) : ?>
                    <div class="p-4 pt-0">
                      <div class="text-center">
                        <small class="text-muted d-block mb-2">QR Code</small>
                        <img src="<?= base_url('file/qrcode/' . $karyawan['qr_file']) ?>" alt="QR Code" style="width: 150px; height: 150px;">
                      </div>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    <?php $this->load->view('back_partial/footer'); ?>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>
</body>

</html>