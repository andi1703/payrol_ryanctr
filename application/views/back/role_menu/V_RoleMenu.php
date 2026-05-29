<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    /* ── Card ─────────────────────────────────────────── */
    .rm-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 1px 4px rgba(0, 0, 0, .08), 0 4px 16px rgba(0, 0, 0, .06);
    }

    .rm-card .card-header {
      background: #fff;
      border-bottom: 2px solid #f1f5f9;
      border-radius: 12px 12px 0 0;
      padding: 14px 20px;
    }

    .rm-card .card-header h4 {
      font-size: 15px;
      font-weight: 700;
      color: #1e293b;
      margin: 0;
    }

    /* ── Role Tabs ────────────────────────────────────── */
    .role-tabs {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      margin-bottom: 20px;
    }

    .role-tab-btn {
      padding: 8px 18px;
      border-radius: 8px;
      border: 2px solid transparent;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
      transition: all .15s;
      background: #f1f5f9;
      color: #64748b;
    }

    .role-tab-btn:hover {
      background: #e2e8f0;
    }

    .role-tab-btn.active {
      background: #1e293b;
      color: #fff;
      border-color: #1e293b;
    }

    /* ── Section Header ───────────────────────────────── */
    .menu-section-title {
      font-size: 10px;
      font-weight: 800;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: #94a3b8;
      padding: 12px 0 6px;
      border-bottom: 1px solid #f1f5f9;
      margin-bottom: 4px;
    }

    /* ── Menu Row ─────────────────────────────────────── */
    .menu-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 9px 12px;
      border-radius: 8px;
      transition: background .1s;
    }

    .menu-row:hover {
      background: #f8fafc;
    }

    .menu-row .menu-label {
      font-size: 13px;
      font-weight: 600;
      color: #334155;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .menu-row .menu-label i {
      font-size: 16px;
      color: #94a3b8;
    }

    /* ── Toggle Switch ────────────────────────────────── */
    .toggle-wrap {
      position: relative;
      width: 42px;
      height: 22px;
      flex-shrink: 0;
    }

    .toggle-wrap input {
      opacity: 0;
      width: 0;
      height: 0;
      position: absolute;
    }

    .toggle-track {
      position: absolute;
      inset: 0;
      background: #e2e8f0;
      border-radius: 11px;
      cursor: pointer;
      transition: background .2s;
    }

    .toggle-track::after {
      content: '';
      position: absolute;
      top: 3px;
      left: 3px;
      width: 16px;
      height: 16px;
      background: #fff;
      border-radius: 50%;
      transition: transform .2s;
      box-shadow: 0 1px 3px rgba(0, 0, 0, .2);
    }

    .toggle-wrap input:checked+.toggle-track {
      background: #22c55e;
    }

    .toggle-wrap input:checked+.toggle-track::after {
      transform: translateX(20px);
    }

    .toggle-wrap input:disabled+.toggle-track {
      opacity: .5;
      cursor: not-allowed;
    }

    /* ── Saving indicator ─────────────────────────────── */
    .saving-dot {
      display: inline-block;
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #f59e0b;
      margin-left: 6px;
      opacity: 0;
      transition: opacity .2s;
      vertical-align: middle;
    }

    .saving-dot.show {
      opacity: 1;
    }

    /* ── Super Admin badge ────────────────────────────── */
    .badge-locked {
      font-size: 10px;
      font-weight: 700;
      background: #fee2e2;
      color: #991b1b;
      padding: 2px 8px;
      border-radius: 4px;
    }

    /* ── Info box ─────────────────────────────────────── */
    .info-box {
      background: #f0f9ff;
      border: 1px solid #bae6fd;
      border-radius: 8px;
      padding: 10px 14px;
      font-size: 12px;
      color: #0369a1;
      margin-bottom: 16px;
    }

    .info-box i {
      margin-right: 5px;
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
                  <h4 class="mb-0 font-size-18">Kelola Menu Role</h4>
                  <p class="mb-0 text-muted">Atur menu yang tampil untuk setiap tingkatan role</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Kelola Menu Role</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <!-- Main Card -->
          <div class="row">
            <div class="col-12">
              <div class="card rm-card">
                <div class="card-header">
                  <h4>Pengaturan Visibilitas Menu per Role</h4>
                </div>
                <div class="card-body">

                  <!-- Info -->
                  <div class="info-box">
                    <i class="ri-information-line"></i>
                    Toggle <strong>ON</strong> = menu tampil di sidebar untuk role tersebut. Perubahan langsung aktif untuk login berikutnya.
                    Super Admin selalu memiliki akses ke semua menu dan tidak bisa diubah.
                  </div>

                  <!-- Role Tabs -->
                  <div class="role-tabs" id="roleTabs">
                    <?php foreach ($roles as $i => $role) : ?>
                      <button class="role-tab-btn <?php echo $i === 0 ? 'active' : ''; ?>" onclick="switchTab(<?php echo $role['id_role']; ?>, this)">
                        <?php echo htmlspecialchars($role['nama_role']); ?>
                        <?php if ($role['id_role'] == 1) : ?>
                          <span class="badge-locked ml-1">FULL</span>
                        <?php endif; ?>
                      </button>
                    <?php endforeach; ?>
                  </div>

                  <!-- Tab Panels -->
                  <?php foreach ($roles as $role) : ?>
                    <?php
                    $rid          = $role['id_role'];
                    $isSuperAdmin = ($rid == 1);
                    $roleMenuKeys = $menus_per_role[$rid] ?? [];
                    ?>
                    <div class="role-panel" id="panel_<?php echo $rid; ?>" style="display: <?php echo $rid == $roles[0]['id_role'] ? 'block' : 'none'; ?>">

                      <?php foreach ($menu_definitions as $section => $items) : ?>
                        <div class="menu-section-title"><?php echo $section; ?></div>

                        <?php foreach ($items as $key => $label) : ?>
                          <?php $checked = in_array($key, $roleMenuKeys); ?>
                          <div class="menu-row" id="row_<?php echo $rid; ?>_<?php echo $key; ?>">
                            <div class="menu-label">
                              <i class="<?php echo getMenuIcon($key); ?>"></i>
                              <?php echo htmlspecialchars($label); ?>
                              <span class="saving-dot" id="dot_<?php echo $rid; ?>_<?php echo $key; ?>"></span>
                            </div>
                            <label class="toggle-wrap">
                              <input type="checkbox" id="chk_<?php echo $rid; ?>_<?php echo $key; ?>" data-role="<?php echo $rid; ?>" data-key="<?php echo $key; ?>" <?php echo $checked ? 'checked' : ''; ?> <?php echo $isSuperAdmin ? 'disabled' : ''; ?> onchange="toggleMenu(this)">
                              <span class="toggle-track"></span>
                            </label>
                          </div>
                        <?php endforeach; ?>
                        <div style="margin-bottom:8px;"></div>
                      <?php endforeach; ?>

                      <?php if ($isSuperAdmin) : ?>
                        <div class="text-center py-2">
                          <small class="text-muted"><i class="ri-shield-check-line"></i>
                            Super Admin memiliki akses penuh ke semua menu dan tidak dapat diubah.</small>
                        </div>
                      <?php endif; ?>
                    </div>
                  <?php endforeach; ?>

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
  <script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
  <script>
    // Pindah tab role
    function switchTab(id_role, btn) {
      document.querySelectorAll('.role-panel').forEach(function(p) {
        p.style.display = 'none';
      });
      document.querySelectorAll('.role-tab-btn').forEach(function(b) {
        b.classList.remove('active');
      });
      document.getElementById('panel_' + id_role).style.display = 'block';
      btn.classList.add('active');
    }

    // Toggle menu via AJAX
    function toggleMenu(checkbox) {
      var id_role = checkbox.dataset.role;
      var menu_key = checkbox.dataset.key;
      var dotId = 'dot_' + id_role + '_' + menu_key;
      var dot = document.getElementById(dotId);

      checkbox.disabled = true;
      dot.classList.add('show');

      $.ajax({
        url: '<?php echo base_url("Back_RoleMenu/toggle"); ?>',
        type: 'POST',
        data: {
          id_role: id_role,
          menu_key: menu_key
        },
        dataType: 'json',
        success: function(res) {
          if (res.status === 'success') {
            dot.style.background = res.state === 'enabled' ? '#22c55e' : '#f43f5e';
            setTimeout(function() {
              dot.classList.remove('show');
              dot.style.background = '#f59e0b';
            }, 1000);
          } else {
            // Revert toggle jika error (mis: Super Admin)
            checkbox.checked = !checkbox.checked;
            Swal.fire({
              icon: 'warning',
              title: 'Tidak Bisa Diubah',
              text: res.message,
              confirmButtonColor: '#4f46e5',
              timer: 2500,
              timerProgressBar: true
            });
            dot.classList.remove('show');
          }
        },
        error: function() {
          checkbox.checked = !checkbox.checked;
          dot.classList.remove('show');
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Gagal menyimpan perubahan.',
            confirmButtonColor: '#4f46e5'
          });
        },
        complete: function() {
          checkbox.disabled = false;
        }
      });
    }
  </script>
</body>

</html>

<?php
// Helper untuk ikon menu
function getMenuIcon($key)
{
  $icons = [
    'dashboard'          => 'bx bx-home-circle',
    'scan_absen'         => 'bx bx-qr-scan',
    'laporan_absen'      => 'bx bx-bar-chart-alt-2',
    'cuti_karyawan'      => 'bx bx-calendar-check',
    'master_data'        => 'bx bx-server',
    'karyawan'           => 'bx bx-user',
    'jabatan'            => 'bx bx-briefcase',
    'jam_kerja'          => 'bx bx-time',
    'hari_libur'         => 'bx bx-calendar-event',
    'cuti_bersama'       => 'bx bx-calendar-minus',
    'hak_cuti_jabatan'   => 'bx bx-id-card',
    'potongan_poin'      => 'bx bx-error-circle',
    'kasbon'             => 'bx bx-money',
    'laporan_gaji'       => 'bx bx-spreadsheet',
    'penggajian_bulanan' => 'bx bx-money-withdraw',
    'kelola_admin'       => 'bx bx-shield-quarter',
    'kelola_menu'        => 'bx bx-menu',
  ];
  return $icons[$key] ?? 'bx bx-circle';
}
?>