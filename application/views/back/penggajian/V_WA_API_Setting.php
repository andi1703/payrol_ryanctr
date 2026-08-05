<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta'); ?>
  <?php $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    .wa-api-card {
      border-radius: 14px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, .08);
      overflow: hidden;
      border: 0;
    }

    .wa-api-head {
      background: linear-gradient(135deg, #0b6b3f, #1ca86a);
      color: #fff;
      padding: 20px 24px;
    }

    .wa-api-head h4 {
      margin: 0;
      font-weight: 800;
      font-size: 20px;
    }

    .wa-api-head p {
      margin: 6px 0 0;
      opacity: .9;
      font-size: 13px;
    }

    .hint-box {
      border-left: 4px solid #25d366;
      background: #f0fff5;
      color: #0f5132;
      border-radius: 8px;
      padding: 12px 14px;
      font-size: 13px;
      margin-bottom: 18px;
    }

    .token-note {
      font-size: 12px;
      color: #64748b;
    }

    .token-status {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 10px 12px;
      font-size: 12px;
      color: #334155;
      margin-top: 8px;
    }

    .token-status.empty {
      background: #fff7ed;
      border-color: #fed7aa;
      color: #9a3412;
    }
  </style>
</head>

<body data-sidebar="dark" data-layout="vertical">
  <div id="layout-wrapper">
    <?php $this->load->view('back_partial/topbar'); ?>
    <?php $this->load->view('back_partial/sidebar'); ?>

    <div class="main-content">
      <div class="page-content">
        <div class="container-fluid">

          <div class="row mb-3">
            <div class="col-12">
              <div class="page-title-box d-flex align-items-center justify-content-between">
                <div>
                  <h4 class="mb-0">Setting Token WA API</h4>
                  <p class="text-muted mb-0">Atur mode pengiriman otomatis slip gaji via WhatsApp</p>
                </div>
                <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                  <li class="breadcrumb-item active">Setting Token WA API</li>
                </ol>
              </div>
            </div>
          </div>

          <div class="row justify-content-center">
            <div class="col-lg-8">
              <div class="card wa-api-card">
                <div class="wa-api-head">
                  <h4><i class="bx bx-key me-2"></i>Konfigurasi Pengiriman WA Otomatis</h4>
                  <p>Pilih mode kirim: WA Service (scan QR) atau Token WA API</p>
                </div>

                <div class="card-body p-4">
                  <div class="hint-box">
                    Mode <strong>Token WA API</strong> akan dipakai oleh tombol <strong>Kirim WA Otomatis</strong> di Penggajian Bulanan.
                    Jika token belum valid, pengiriman akan gagal.
                  </div>

                  <form id="frmWaApiSetting">
                    <div class="mb-3">
                      <label class="form-label fw-bold">Mode Pengiriman</label>
                      <select class="form-select" name="mode" id="modeWa">
                        <option value="wa_service" <?php echo ($setting['mode'] === 'wa_service') ? 'selected' : ''; ?>>WA Service (QR Scan)</option>
                        <option value="wa_api_token" <?php echo ($setting['mode'] === 'wa_api_token') ? 'selected' : ''; ?>>Token WA API</option>
                      </select>
                    </div>

                    <div id="tokenFields">
                      <div class="mb-3">
                        <label class="form-label fw-bold">API URL</label>
                        <input type="url" class="form-control" name="api_url" id="apiUrl" value="<?php echo htmlspecialchars($setting['api_url'] ?? 'https://api.fonnte.com/send'); ?>" placeholder="https://api.fonnte.com/send">
                        <div class="token-note mt-1">Contoh untuk Fonnte: https://api.fonnte.com/send</div>
                      </div>

                      <div class="mb-3">
                        <label class="form-label fw-bold">Token WA API</label>
                        <input type="password" class="form-control" name="api_token" id="apiToken" placeholder="Isi token baru jika ingin mengganti">
                        <div class="token-note mt-1">Kosongkan jika tidak ingin mengganti token yang tersimpan.</div>
                        <div id="tokenSavedInfo" class="token-status <?php echo !empty($has_token) ? '' : 'empty'; ?>">
                          <?php if (!empty($has_token)) : ?>
                            Token tersimpan: <strong><?php echo htmlspecialchars($token_masked); ?></strong>
                            <?php if (!empty($setting['updated_at'])) : ?>
                              <br><span class="text-muted">Update terakhir: <?php echo htmlspecialchars($setting['updated_at']); ?></span>
                            <?php endif; ?>
                          <?php else : ?>
                            Belum ada token tersimpan.
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>

                    <div class="d-flex gap-2">
                      <button type="submit" class="btn btn-success" id="btnSave">
                        <i class="bx bx-save me-1"></i>Simpan Setting
                      </button>
                      <a href="<?php echo base_url('Back_Penggajian_Bulanan'); ?>" class="btn btn-outline-secondary">
                        Kembali ke Penggajian
                      </a>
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
  <script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
  <script>
    (function() {
      var modeEl = document.getElementById('modeWa');
      var tokenFields = document.getElementById('tokenFields');
      var form = document.getElementById('frmWaApiSetting');
      var btnSave = document.getElementById('btnSave');
      var tokenSavedInfo = document.getElementById('tokenSavedInfo');
      var toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2800,
        timerProgressBar: true,
      });

      function escapeHtml(text) {
        return String(text || '')
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/\"/g, '&quot;')
          .replace(/'/g, '&#039;');
      }

      function updateTokenInfo(hasToken, tokenMasked, updatedAt) {
        if (!tokenSavedInfo) return;

        if (hasToken) {
          tokenSavedInfo.classList.remove('empty');
          var html = 'Token tersimpan: <strong>' + escapeHtml(tokenMasked || '') + '</strong>';
          if (updatedAt) {
            html += '<br><span class="text-muted">Update terakhir: ' + escapeHtml(updatedAt) + '</span>';
          }
          tokenSavedInfo.innerHTML = html;
        } else {
          tokenSavedInfo.classList.add('empty');
          tokenSavedInfo.textContent = 'Belum ada token tersimpan.';
        }
      }

      function refreshModeView() {
        tokenFields.style.display = (modeEl.value === 'wa_api_token') ? 'block' : 'none';
      }

      modeEl.addEventListener('change', refreshModeView);
      refreshModeView();

      form.addEventListener('submit', function(e) {
        e.preventDefault();

        btnSave.disabled = true;
        btnSave.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i>Menyimpan...';

        var formData = new FormData(form);
        fetch('<?php echo base_url('Back_WaApiSetting/api_save'); ?>', {
            method: 'POST',
            body: formData,
          })
          .then(function(r) {
            return r.json();
          })
          .then(function(res) {
            if (res.status === 'success') {
              toast.fire({
                icon: 'success',
                title: res.message || 'Setting tersimpan',
              });
              updateTokenInfo(res.has_token, res.token_masked, res.updated_at);
              document.getElementById('apiToken').value = '';
            } else {
              toast.fire({
                icon: 'error',
                title: res.message || 'Tidak dapat menyimpan setting',
              });
            }
          })
          .catch(function() {
            toast.fire({
              icon: 'error',
              title: 'Terjadi kesalahan saat menyimpan setting.',
            });
          })
          .finally(function() {
            btnSave.disabled = false;
            btnSave.innerHTML = '<i class="bx bx-save me-1"></i>Simpan Setting';
          });
      });
    })();
  </script>
</body>

</html>
