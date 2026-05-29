<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Ryan Catering Payroll</title>

  <!-- Bootstrap & Icons -->
  <link href="<?php echo base_url('assets_back/css/bootstrap.min.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets_back/css/icons.min.css'); ?>" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
  <link href="<?php echo base_url('assets_back/css/gfont-nunito.css'); ?>" rel="stylesheet">

  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: 'Nunito', sans-serif;
      background: linear-gradient(135deg, #1e293b 0%, #0f172a 60%, #1e3a5f 100%);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* ── Background pattern ─────────────────────── */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image:
        radial-gradient(circle at 20% 20%, rgba(79, 70, 229, .15) 0%, transparent 40%),
        radial-gradient(circle at 80% 80%, rgba(16, 185, 129, .1) 0%, transparent 40%);
      pointer-events: none;
    }

    /* ── Card ────────────────────────────────────── */
    .login-wrapper {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 420px;
      padding: 20px;
    }

    .login-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, .35), 0 4px 16px rgba(0, 0, 0, .2);
      overflow: hidden;
    }

    /* ── Header ─────────────────────────────────── */
    .login-header {
      background: linear-gradient(135deg, #1e293b, #334155);
      padding: 28px 32px 24px;
      text-align: center;
    }

    .login-header .brand-logo {
      display: inline-block;
      margin-bottom: 12px;
    }

    .login-header .brand-logo img {
      width: 160px;
      height: auto;
      filter: drop-shadow(0 4px 12px rgba(0, 0, 0, .4));
    }

    .login-header h4 {
      color: #fff;
      font-size: 18px;
      font-weight: 800;
      margin: 0 0 4px;
      letter-spacing: -.3px;
    }

    .login-header p {
      color: #94a3b8;
      font-size: 12px;
      margin: 0;
    }

    /* ── Body ────────────────────────────────────── */
    .login-body {
      padding: 28px 32px 32px;
    }

    .form-label {
      font-size: 12px;
      font-weight: 700;
      color: #374151;
      margin-bottom: 5px;
    }

    .input-group .form-control {
      font-size: 13px;
      border-right: none;
      border-radius: 8px 0 0 8px;
      padding: 10px 14px;
      border-color: #e2e8f0;
      background: #f8fafc;
    }

    .input-group .form-control:focus {
      border-color: #4f46e5;
      background: #fff;
      box-shadow: none;
    }

    .input-group .form-control:focus+.btn-outline-secondary {
      border-color: #4f46e5;
    }

    .input-group-text,
    .btn-outline-secondary {
      border-color: #e2e8f0;
      background: #f8fafc;
      border-radius: 0 8px 8px 0 !important;
      border-left: none;
      color: #94a3b8;
      font-size: 16px;
      padding: 0 14px;
    }

    .input-group .form-control:not(:last-child) {
      border-right: none;
    }

    /* standalone (username) input */
    .form-control-standalone {
      font-size: 13px;
      border-radius: 8px;
      padding: 10px 14px;
      border-color: #e2e8f0;
      background: #f8fafc;
      width: 100%;
      border: 1px solid #e2e8f0;
    }

    .form-control-standalone:focus {
      outline: none;
      border-color: #4f46e5;
      background: #fff;
      box-shadow: 0 0 0 3px rgba(79, 70, 229, .1);
    }

    /* ── Submit Button ───────────────────────────── */
    .btn-login {
      width: 100%;
      background: linear-gradient(135deg, #4f46e5, #7c3aed);
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 11px;
      font-size: 14px;
      font-weight: 700;
      letter-spacing: .2px;
      cursor: pointer;
      transition: opacity .15s, transform .1s;
      margin-top: 4px;
    }

    .btn-login:hover {
      opacity: .92;
    }

    .btn-login:active {
      transform: scale(.98);
    }

    .btn-login:disabled {
      opacity: .65;
      cursor: not-allowed;
    }

    /* ── Alert ────────────────────────────────────── */
    #login-alert {
      display: none;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 600;
      padding: 10px 14px;
      margin-bottom: 16px;
    }

    /* ── Footer text ─────────────────────────────── */
    .login-footer {
      text-align: center;
      padding: 0 32px 20px;
      font-size: 11px;
      color: #94a3b8;
    }

    /* ── Loading spinner inside button ──────────── */
    .spinner-border-sm {
      width: 14px;
      height: 14px;
      border-width: 2px;
      vertical-align: -2px;
      margin-right: 6px;
    }
  </style>
</head>

<body>
  <div class="login-wrapper">
    <div class="login-card">

      <!-- Header -->
      <div class="login-header">
        <div class="brand-logo">
          <img src="<?php echo base_url('assets_back/images/logo.png'); ?>" alt="Ryan Catering">
        </div>
        <h4>Ryan Catering</h4>
        <p>Sistem Payroll &amp; Presensi Karyawan</p>
      </div>

      <!-- Body -->
      <div class="login-body">
        <div id="login-alert" class="alert" role="alert"></div>

        <form id="formLogin" autocomplete="off">

          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" id="inp_username" class="form-control-standalone" placeholder="Masukkan username Anda" required autofocus>
          </div>

          <div class="mb-4">
            <label class="form-label">Password</label>
            <div class="input-group">
              <input type="password" name="password" id="inp_password" class="form-control" placeholder="Masukkan password Anda" required>
              <button type="button" class="btn btn-outline-secondary" id="btn_toggle" tabindex="-1" title="Tampilkan / Sembunyikan">
                <i class="ri-eye-line" id="ico_eye"></i>
              </button>
            </div>
          </div>

          <button type="submit" class="btn-login" id="btn_login">
            <i class="ri-login-circle-line me-1"></i> Masuk ke Sistem
          </button>

        </form>
      </div>

      <div class="login-footer">
        &copy; <?php echo date('Y'); ?> Ryan Catering &mdash; All rights reserved
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="<?php echo base_url('assets_back/libs/jquery/jquery.min.js'); ?>"></script>
  <script>
    // Toggle password visibility
    $('#btn_toggle').on('click', function() {
      var inp = $('#inp_password');
      var ico = $('#ico_eye');
      if (inp.attr('type') === 'password') {
        inp.attr('type', 'text');
        ico.removeClass('ri-eye-line').addClass('ri-eye-off-line');
      } else {
        inp.attr('type', 'password');
        ico.removeClass('ri-eye-off-line').addClass('ri-eye-line');
      }
    });

    function showAlert(type, msg) {
      var $a = $('#login-alert');
      $a.removeClass('alert-danger alert-success alert-warning')
        .addClass('alert-' + type)
        .html(msg)
        .fadeIn(200);
    }

    // Proses Login
    $('#formLogin').on('submit', function(e) {
      e.preventDefault();

      var $btn = $('#btn_login');
      $btn.prop('disabled', true)
        .html('<span class="spinner-border spinner-border-sm"></span>Memverifikasi...');

      $('#login-alert').hide();

      $.ajax({
        url: '<?php echo base_url("Auth/proses"); ?>',
        type: 'POST',
        data: {
          username: $('#inp_username').val(),
          password: $('#inp_password').val()
        },
        dataType: 'json',
        success: function(res) {
          if (res.status === 'success') {
            showAlert('success', '<i class="ri-checkbox-circle-line me-1"></i>' + res.message);
            setTimeout(function() {
              window.location.href = res.redirect;
            }, 800);
          } else {
            showAlert('danger', '<i class="ri-error-warning-line me-1"></i>' + res.message);
            $btn.prop('disabled', false)
              .html('<i class="ri-login-circle-line me-1"></i> Masuk ke Sistem');
          }
        },
        error: function() {
          showAlert('danger', 'Terjadi kesalahan koneksi. Coba lagi.');
          $btn.prop('disabled', false)
            .html('<i class="ri-login-circle-line me-1"></i> Masuk ke Sistem');
        }
      });
    });

    // Enter key on username → focus password
    $('#inp_username').on('keydown', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        $('#inp_password').focus();
      }
    });
  </script>
</body>

</html>