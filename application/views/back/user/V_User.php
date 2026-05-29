<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    /* ── Card ────────────────────────────────────── */
    .admin-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 4px 16px rgba(0, 0, 0, .06);
    }

    .admin-card .card-header {
      background: #fff;
      border-bottom: 2px solid #f1f5f9;
      border-radius: 12px 12px 0 0;
      padding: 14px 20px;
    }

    .admin-card .card-header h4 {
      font-size: 15px;
      font-weight: 700;
      color: #1e293b;
      margin: 0;
    }

    /* ── Add Button ──────────────────────────────── */
    .btn-tambah {
      background: #4f46e5;
      color: #fff;
      border: none;
      font-size: 12px;
      font-weight: 600;
      padding: 7px 14px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: background .15s, transform .1s;
      cursor: pointer;
    }

    .btn-tambah:hover {
      background: #4338ca;
      color: #fff;
    }

    .btn-tambah:active {
      transform: scale(.97);
    }

    /* ── Table ───────────────────────────────────── */
    #datatable thead tr th {
      background: #1e293b;
      color: #cbd5e1;
      font-size: 10px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .7px;
      border: none;
      padding: 10px 12px;
    }

    #datatable tbody td {
      vertical-align: middle;
      font-size: 13px;
      font-weight: 500;
      color: #1e293b;
      padding: 10px 12px;
      border-color: #f1f5f9;
    }

    #datatable tbody tr:hover td {
      background: #f8f7ff !important;
    }

    /* ── Role Badge ──────────────────────────────── */
    .badge-role {
      font-size: 11px;
      font-weight: 700;
      padding: 4px 10px;
      border-radius: 6px;
      display: inline-block;
    }

    .role-1 {
      background: #fee2e2;
      color: #991b1b;
    }

    .role-2 {
      background: #e0f2fe;
      color: #0369a1;
    }

    .role-3 {
      background: #dcfce7;
      color: #166534;
    }

    /* ── Status Badge ────────────────────────────── */
    .badge-status-aktif {
      background: #dcfce7;
      color: #166534;
      font-size: 11px;
      font-weight: 700;
      padding: 3px 9px;
      border-radius: 5px;
    }

    .badge-status-nonaktif {
      background: #fee2e2;
      color: #991b1b;
      font-size: 11px;
      font-weight: 700;
      padding: 3px 9px;
      border-radius: 5px;
    }

    /* ── Action Icon Buttons ─────────────────────── */
    .aksi-btn {
      width: 30px;
      height: 30px;
      border-radius: 7px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: none;
      font-size: 14px;
      cursor: pointer;
      transition: all .15s;
    }

    .aksi-edit {
      background: #fef9c3;
      color: #a16207;
    }

    .aksi-hapus {
      background: #fee2e2;
      color: #dc2626;
    }

    .aksi-btn:hover {
      filter: brightness(.88);
      transform: scale(1.1);
    }

    .aksi-grup {
      display: flex;
      gap: 5px;
      justify-content: center;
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
              <div class="page-title-box d-flex align-items-center justify-content-between">
                <div>
                  <h4 class="mb-0 font-size-18">Kelola Admin &amp; Hak Akses</h4>
                  <p class="mb-0 text-muted">Manajemen akun administrator sistem payroll &amp; presensi</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Kelola Admin</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <!-- Table Card -->
          <div class="row">
            <div class="col-12">
              <div class="card admin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h4 class="card-title mb-0">Daftar Akun Administrator</h4>
                  <button class="btn-tambah" onclick="tambah_user_modal()">
                    <i class="ri-add-circle-line"></i> Tambah Akses Admin
                  </button>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="datatable" class="table table-hover align-middle w-100">
                      <thead>
                        <tr>
                          <th class="text-center" style="width:55px;">No</th>
                          <th style="width:120px;">NIP</th>
                          <th>Nama Pegawai</th>
                          <th>Username</th>
                          <th class="text-center" style="width:170px;">Role</th>
                          <th class="text-center" style="width:100px;">Status</th>
                          <th class="text-center" style="width:110px;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($users as $i => $row) : ?>
                          <tr>
                            <td class="text-center"><?php echo $i + 1; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['nip']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['nama']); ?></td>
                            <td><code><?php echo htmlspecialchars($row['username']); ?></code></td>
                            <td class="text-center">
                              <span class="badge-role role-<?php echo $row['id_role']; ?>">
                                <?php echo strtoupper(htmlspecialchars($row['nama_role'])); ?>
                              </span>
                            </td>
                            <td class="text-center">
                              <?php if ($row['is_active'] == 1) : ?>
                                <span class="badge-status-aktif">Aktif</span>
                              <?php else : ?>
                                <span class="badge-status-nonaktif">Nonaktif</span>
                              <?php endif; ?>
                            </td>
                            <td class="text-center">
                              <div class="aksi-grup">
                                <button class="aksi-btn aksi-edit" onclick="edit_user_modal(<?php echo $row['id_user']; ?>)" title="Ubah Hak Akses / Password">
                                  <i class="ri-edit-line"></i>
                                </button>
                                <button class="aksi-btn aksi-hapus" onclick="hapus_user_proses(<?php echo $row['id_user']; ?>)" title="Cabut Akses Admin">
                                  <i class="ri-delete-bin-line"></i>
                                </button>
                              </div>
                            </td>
                          </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Modal Form -->
          <?php $this->load->view('back/user/V_User_form'); ?>

        </div>
      </div>
      <?php $this->load->view('back_partial/footer'); ?>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>
  <script src="<?php echo base_url('assets_back/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>

  <?php $this->load->view('back/user/V_User_js', ['roles' => $roles, 'karyawan_opsi' => $karyawan_opsi]); ?>
</body>

</html>