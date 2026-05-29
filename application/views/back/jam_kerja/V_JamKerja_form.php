<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/clockpicker/0.0.7/jquery-clockpicker.min.css">
  <style>
    .table-input td {
      vertical-align: middle;
    }

    .cp-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }

    .cp-wrap .form-control {
      padding-right: 36px;
      font-weight: 600;
      font-size: 14px;
      color: #1e293b;
      background: #f8fafc;
      border-color: #e2e8f0;
      cursor: pointer;
    }

    .cp-wrap .form-control:focus {
      background: #fff;
      border-color: #6366f1;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
    }

    .cp-wrap .cp-icon {
      position: absolute;
      right: 10px;
      color: #6366f1;
      font-size: 17px;
      pointer-events: none;
    }

    .clockpicker-popover {
      z-index: 9999 !important;
    }

    .status-toggle {
      display: inline-flex;
      border-radius: 20px;
      overflow: hidden;
      border: 1px solid #dee2e6;
    }

    .status-toggle .toggle-btn {
      padding: 5px 14px;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      border: none;
      background: #f1f5f9;
      color: #94a3b8;
      transition: background 0.2s, color 0.2s;
      user-select: none;
    }

    .status-toggle .toggle-btn.aktif-btn.active {
      background: #16a34a;
      color: #fff;
    }

    .status-toggle .toggle-btn.nonaktif-btn.active {
      background: #dc2626;
      color: #fff;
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
                  <h4 class="mb-0 font-size-18"><?php echo $form_title; ?></h4>
                  <p class="mb-0 text-muted">Atur jam kerja per hari</p>
                </div>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo base_url('Back_JamKerja'); ?>">Jam Kerja</a></li>
                    <li class="breadcrumb-item active">Form</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h5 class="mb-0"><?php echo $form_title; ?></h5>
                </div>
                <div class="card-body">
                  <form action="<?php echo base_url('Back_JamKerja/save'); ?>" method="POST">
                    <input type="hidden" name="stat" value="<?php echo $stat; ?>">
                    <input type="hidden" name="jam_kerja_master_id" value="<?php echo isset($master['jam_kerja_master_id']) ? $master['jam_kerja_master_id'] : ''; ?>">

                    <div class="mb-4">
                      <label class="form-label">Nama</label>
                      <input type="text" name="nama" class="form-control" value="<?php echo isset($master['nama']) ? htmlspecialchars($master['nama']) : ''; ?>" required>
                    </div>

                    <div class="table-responsive">
                      <table class="table table-bordered table-input">
                        <thead class="table-light">
                          <tr>
                            <th style="width: 160px;">Hari</th>
                            <th style="width: 170px;">Masuk</th>
                            <th style="width: 170px;">Batas Telat</th>
                            <th style="width: 170px;">Pulang</th>
                            <th style="width: 160px;">Total Jam Kerja</th>
                            <th style="width: 160px;">Aktif</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($details as $day => $row) : ?>
                            <tr>
                              <td><?php echo $day; ?></td>
                              <td>
                                <div class="cp-wrap">
                                  <input type="text" name="jam_masuk[<?php echo $day; ?>]" class="form-control jam-masuk cp-input" data-day="<?php echo $day; ?>" value="<?php echo $row['jam_masuk']; ?>" placeholder="00:00" autocomplete="off" required>
                                  <i class="bx bx-time-five cp-icon"></i>
                                </div>
                              </td>
                              <td>
                                <div class="cp-wrap">
                                  <input type="text" name="jam_telat[<?php echo $day; ?>]" class="form-control cp-input" value="<?php echo $row['jam_telat']; ?>" placeholder="00:00" autocomplete="off" required>
                                  <i class="bx bx-time-five cp-icon"></i>
                                </div>
                              </td>
                              <td>
                                <div class="cp-wrap">
                                  <input type="text" name="jam_pulang[<?php echo $day; ?>]" class="form-control jam-pulang cp-input" data-day="<?php echo $day; ?>" value="<?php echo $row['jam_pulang']; ?>" placeholder="00:00" autocomplete="off" required>
                                  <i class="bx bx-time-five cp-icon"></i>
                                </div>
                              </td>
                              <td>
                                <span id="total_<?php echo $day; ?>" class="badge" style="font-size:13px;padding:7px 12px;background:#e0f2fe;color:#0369a1;border-radius:8px;white-space:nowrap;">-</span>
                              </td>
                              <td>
                                <?php $isAktif = ($row['active'] === 'Y'); ?>
                                <input type="hidden" name="active[<?php echo $day; ?>]" id="active_<?php echo $day; ?>" value="<?php echo $row['active']; ?>">
                                <div class="status-toggle">
                                  <button type="button" class="toggle-btn aktif-btn <?php echo $isAktif ? 'active' : ''; ?>" onclick="setStatus('<?php echo $day; ?>', 'Y')">
                                    <i class="bx bx-check me-1"></i>Aktif
                                  </button>
                                  <button type="button" class="toggle-btn nonaktif-btn <?php echo !$isAktif ? 'active' : ''; ?>" onclick="setStatus('<?php echo $day; ?>', 'N')">
                                    <i class="bx bx-x me-1"></i>Nonaktif
                                  </button>
                                </div>
                              </td>
                            </tr>
                          <?php endforeach; ?>
                        </tbody>
                      </table>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                      <a href="<?php echo base_url('Back_JamKerja'); ?>" class="btn btn-light">Batal</a>
                      <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                  </form>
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/clockpicker/0.0.7/jquery-clockpicker.min.js"></script>
  <script>
    $(document).ready(function() {

      function parseJam(val) {
        if (!val) return null;
        var parts = val.split(':').map(Number);
        if (parts.length < 2 || isNaN(parts[0]) || isNaN(parts[1])) return null;
        return parts;
      }

      function hitungTotalJam(day) {
        var masuk = $('[data-day="' + day + '"].jam-masuk').val();
        var pulang = $('[data-day="' + day + '"].jam-pulang').val();
        var el = document.getElementById('total_' + day);
        var mParts = parseJam(masuk);
        var pParts = parseJam(pulang);
        if (!mParts || !pParts) {
          el.textContent = '-';
          el.style.background = '#e0f2fe';
          el.style.color = '#0369a1';
          return;
        }
        var totalMenit = (pParts[0] * 60 + pParts[1]) - (mParts[0] * 60 + mParts[1]);
        if (totalMenit < 0) totalMenit += 24 * 60;
        var jam = Math.floor(totalMenit / 60);
        var menit = totalMenit % 60;
        el.textContent = menit > 0 ? jam + ' jam ' + menit + ' mnt' : jam + ' jam';
        el.style.background = totalMenit >= 480 ? '#dcfce7' : '#fef9c3';
        el.style.color = totalMenit >= 480 ? '#166534' : '#854d0e';
      }

      // Init clockpicker
      $('.cp-input').each(function() {
        var $input = $(this);
        var day = $input.data('day') || null;
        $input.clockpicker({
          autoclose: true,
          twelvehour: false,
          afterDone: function() {
            if (day) hitungTotalJam(day);
          }
        });
      });

      // Update on change/input
      $(document).on('change input', '.jam-masuk, .jam-pulang', function() {
        var day = $(this).data('day');
        if (day) hitungTotalJam(day);
      });

      function setStatus(day, val) {
        document.getElementById('active_' + day).value = val;
        var toggle = document.getElementById('active_' + day).nextElementSibling;
        toggle.querySelector('.aktif-btn').classList.toggle('active', val === 'Y');
        toggle.querySelector('.nonaktif-btn').classList.toggle('active', val === 'N');
      }
      window.setStatus = setStatus;

      // Initialize totals on page load
      $('.jam-masuk').each(function() {
        var day = $(this).data('day');
        if (day) hitungTotalJam(day);
      });

    });
  </script>

</body>

</html>