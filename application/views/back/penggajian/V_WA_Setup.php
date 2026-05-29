<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta'); ?>
  <?php $this->load->view('back_partial/head-css'); ?>
  <style>
    .wa-card {
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0, 0, 0, .1);
    }

    .wa-header {
      background: linear-gradient(135deg, #075e54, #25d366);
      color: #fff;
      padding: 28px 32px;
    }

    .wa-header h4 {
      font-size: 22px;
      font-weight: 800;
      margin: 0;
    }

    .wa-header p {
      margin: 4px 0 0;
      opacity: .85;
      font-size: 14px;
    }

    .status-chip {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 18px;
      border-radius: 50px;
      font-weight: 700;
      font-size: 14px;
    }

    .status-chip.ready {
      background: #dcfce7;
      color: #166534;
    }

    .status-chip.qr {
      background: #fef9c3;
      color: #92400e;
    }

    .status-chip.offline {
      background: #fee2e2;
      color: #991b1b;
    }

    .status-chip.initializing {
      background: #e0e7ff;
      color: #3730a3;
    }

    .dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: currentColor;
    }

    .step-box {
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 20px 24px;
      margin-bottom: 16px;
    }

    .step-box h6 {
      font-weight: 700;
      margin-bottom: 6px;
      font-size: 15px;
    }

    .step-num {
      width: 28px;
      height: 28px;
      background: #4a6cf7;
      color: #fff;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 13px;
      margin-right: 10px;
      flex-shrink: 0;
    }

    .qr-frame {
      border: 4px solid #25d366;
      border-radius: 12px;
      padding: 8px;
      display: inline-block;
    }

    pre.cmd {
      background: #1a1a2e;
      color: #7ee787;
      padding: 14px 18px;
      border-radius: 8px;
      font-size: 13px;
      margin: 0;
      overflow-x: auto;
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
                  <h4 class="mb-0">Setup WhatsApp Auto-Send</h4>
                  <p class="text-muted mb-0">Kirim slip gaji + PDF otomatis via WhatsApp Web</p>
                </div>
                <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="<?php echo base_url('Back_Penggajian_Bulanan'); ?>">Penggajian</a></li>
                  <li class="breadcrumb-item active">Setup WA</li>
                </ol>
              </div>
            </div>
          </div>

          <div class="row">

            <!-- Kiri: Status & QR -->
            <div class="col-lg-5">
              <div class="card wa-card mb-4">
                <div class="wa-header">
                  <h4><i class="bx bxl-whatsapp me-2"></i>Status Layanan WA</h4>
                  <p>WA Service berjalan di background (port 3001)</p>
                </div>
                <div class="card-body p-4">
                  <div class="d-flex align-items-center gap-3 mb-4">
                    <span id="statusChip" class="status-chip offline">
                      <span class="dot"></span><span id="statusText">Memeriksa...</span>
                    </span>
                    <button class="btn btn-sm btn-outline-secondary" id="btnRefreshStatus">
                      <i class="bx bx-refresh me-1"></i>Refresh
                    </button>
                  </div>

                  <!-- QR code area -->
                  <div id="qrArea" style="display:none; text-align:center;">
                    <p class="text-muted small mb-3">Scan QR ini dengan WhatsApp di HP Anda:</p>
                    <div class="qr-frame d-inline-block">
                      <img id="qrImg" src="" alt="QR Code" style="width:220px;height:220px;">
                    </div>
                    <p class="text-muted small mt-3">
                      <i class="bx bx-mobile me-1"></i>
                      WhatsApp → Perangkat Tertaut → Tambahkan Perangkat
                    </p>
                  </div>

                  <div id="readyArea" style="display:none;" class="text-center py-3">
                    <div style="font-size:56px;">✅</div>
                    <h5 class="text-success mt-2 mb-1">WhatsApp Terhubung!</h5>
                    <p class="text-muted small">Layanan siap mengirim pesan & PDF slip gaji.</p>
                    <button class="btn btn-sm btn-outline-danger mt-2" id="btnLogoutWA">
                      <i class="bx bx-log-out me-1"></i>Logout WhatsApp
                    </button>
                  </div>

                  <div id="offlineArea">
                    <div class="alert alert-warning mb-0 py-2">
                      <i class="bx bx-error me-1"></i>
                      WA Service belum berjalan. Ikuti langkah di sebelah kanan.
                    </div>
                  </div>
                </div>
              </div>

              <!-- Test kirim -->
              <div class="card" id="testCard" style="display:none;">
                <div class="card-header"><strong><i class="bx bx-test-tube me-1"></i>Test Kirim WA</strong></div>
                <div class="card-body">
                  <div class="mb-3">
                    <label class="form-label small fw-bold">Nomor WA (format: 08xx / 628xx)</label>
                    <input type="text" class="form-control" id="testPhone" placeholder="08123456789">
                  </div>
                  <div class="mb-3">
                    <label class="form-label small fw-bold">Pesan</label>
                    <textarea class="form-control" id="testMsg" rows="3">Halo! Ini adalah test kirim dari Payrol Ryan Catering 🎉</textarea>
                  </div>
                  <button class="btn btn-success w-100" id="btnTestSend">
                    <i class="bx bxl-whatsapp me-1"></i>Kirim Test
                  </button>
                  <div id="testResult" class="mt-2"></div>
                </div>
              </div>
            </div>

            <!-- Kanan: Panduan -->
            <div class="col-lg-7">
              <div class="card wa-card">
                <div class="card-header" style="background:#f8faff; padding:18px 24px;">
                  <strong style="font-size:15px;"><i class="bx bx-info-circle me-2 text-primary"></i>Cara Menjalankan WA Service</strong>
                </div>
                <div class="card-body p-4">

                  <!-- Cara mudah -->
                  <div class="alert alert-success py-3 mb-4" style="border-left:4px solid #25d366;">
                    <div class="d-flex align-items-start gap-3">
                      <span style="font-size:28px;">🚀</span>
                      <div>
                        <strong style="font-size:14px;">Cara Tercepat — Double-click file BAT</strong>
                        <p class="mb-1 mt-1 small text-muted">Buka folder project di File Explorer, masuk ke folder <code>wa-service</code>, lalu double-click:</p>
                        <pre class="cmd" style="margin-bottom:6px;">C:\laragon\www\payrol_ryanctr\wa-service\Jalankan_WA_Service.bat</pre>
                        <p class="mb-0 small text-muted">File ini otomatis menggunakan Node.js Laragon yang benar. Tidak perlu setup CMD.</p>
                      </div>
                    </div>
                  </div>

                  <div class="text-center text-muted small mb-4" style="font-style:italic;">— atau jalankan manual via CMD —</div>

                  <div class="step-box">
                    <div class="d-flex align-items-center mb-2">
                      <span class="step-num">1</span>
                      <h6 class="mb-0">Buka CMD, pindah ke folder wa-service</h6>
                    </div>
                    <pre class="cmd">cd C:\laragon\www\payrol_ryanctr\wa-service</pre>
                  </div>

                  <div class="step-box">
                    <div class="d-flex align-items-center mb-2">
                      <span class="step-num">2</span>
                      <h6 class="mb-0">Install dependensi (sekali saja)</h6>
                    </div>
                    <pre class="cmd">C:\laragon\bin\nodejs\node-v18\npm.cmd install</pre>
                  </div>

                  <div class="step-box">
                    <div class="d-flex align-items-center mb-2">
                      <span class="step-num">3</span>
                      <h6 class="mb-0">Jalankan service dengan Node Laragon</h6>
                    </div>
                    <pre class="cmd">C:\laragon\bin\nodejs\node-v18\node.exe server.js</pre>
                    <p class="text-muted small mt-2 mb-0">
                      <i class="bx bx-error-circle text-warning me-1"></i>
                      Jangan pakai <code>node server.js</code> biasa — Node.js Laragon tidak ada di PATH Windows standar.
                    </p>
                    <p class="text-muted small mt-1 mb-0">Biarkan jendela CMD tetap terbuka selama pengiriman.</p>
                  </div>

                  <div class="step-box">
                    <div class="d-flex align-items-center mb-2">
                      <span class="step-num">4</span>
                      <h6 class="mb-0">Scan QR Code</h6>
                    </div>
                    <p class="text-muted small mb-1">
                      Setelah service berjalan, QR code akan muncul di panel kiri.<br>
                      Scan dengan WhatsApp di HP: <strong>⋮ → Perangkat Tertaut → Tautkan Perangkat</strong>
                    </p>
                    <p class="text-muted small mb-0">Setelah berhasil, sesi tersimpan otomatis — tidak perlu scan ulang kecuali logout.</p>
                  </div>

                  <div class="step-box" style="border-color:#25d366;">
                    <div class="d-flex align-items-center mb-2">
                      <span class="step-num" style="background:#25d366;">5</span>
                      <h6 class="mb-0">Kirim Slip Gaji Otomatis</h6>
                    </div>
                    <p class="text-muted small mb-1">
                      Kembali ke halaman Penggajian Bulanan → pilih periode →
                      centang karyawan (atau biarkan kosong untuk semua) →
                      klik <strong>Kirim WA Otomatis</strong>.
                    </p>
                    <p class="text-muted small mb-0">
                      <i class="bx bx-check-circle text-success me-1"></i>
                      Pesan teks + PDF slip gaji dikirim langsung ke WA karyawan tanpa klik manual.
                    </p>
                  </div>

                  <div class="alert alert-warning py-2 mb-0 small">
                    <i class="bx bx-info-circle me-1"></i>
                    <strong>Chromium Puppeteer</strong> digunakan oleh WA Service tersimpan di:<br>
                    <code>C:\Users\ryanc\.cache\puppeteer\chrome\win64-146.0.7680.31\chrome-win64\chrome.exe</code><br>
                    Jika QR tidak muncul lama, hapus folder <code>wa-service\wa-session\session\</code> lalu restart service.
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
  <script>
    var BASE = '<?php echo base_url(); ?>';
    var refreshTimer = null;

    function checkStatus() {
      $.get(BASE + 'Back_Penggajian_Bulanan/api_wa_service_status')
        .done(function(res) {
          var chip = $('#statusChip');
          var txt = $('#statusText');
          var qrArea = $('#qrArea');
          var readyA = $('#readyArea');
          var offlineA = $('#offlineArea');
          var testCard = $('#testCard');

          chip.removeClass('ready qr offline initializing');
          qrArea.hide();
          readyA.hide();
          offlineA.hide();
          testCard.hide();

          if (res.status === 'ready') {
            chip.addClass('ready');
            txt.text('Terhubung ✅');
            readyA.show();
            testCard.show();
            clearInterval(refreshTimer);
          } else if (res.status === 'qr') {
            chip.addClass('qr');
            txt.text('Menunggu Scan QR');
            if (res.qr) {
              $('#qrImg').attr('src', res.qr);
              qrArea.show();
            }
            // Auto refresh tiap 5 detik
            clearInterval(refreshTimer);
            refreshTimer = setInterval(checkStatus, 5000);
          } else if (res.status === 'offline') {
            chip.addClass('offline');
            txt.text('Service Offline');
            offlineA.show();
          } else {
            chip.addClass('initializing');
            txt.text('Menginisialisasi...');
            offlineA.show();
            clearInterval(refreshTimer);
            refreshTimer = setInterval(checkStatus, 3000);
          }
        })
        .fail(function() {
          $('#statusChip').removeClass('ready qr initializing').addClass('offline');
          $('#statusText').text('Service Offline');
          $('#offlineArea').show();
          $('#qrArea').hide();
          $('#readyArea').hide();
          $('#testCard').hide();
        });
    }

    $('#btnRefreshStatus').on('click', checkStatus);

    $('#btnTestSend').on('click', function() {
      var phone = $('#testPhone').val().trim();
      var msg = $('#testMsg').val().trim();
      if (!phone || !msg) {
        alert('Isi nomor dan pesan terlebih dahulu');
        return;
      }
      $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Mengirim...');
      $('#testResult').html('');
      $.ajax({
        url: BASE + 'Back_Penggajian_Bulanan/api_send_wa_auto_test',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({
          phone: phone,
          message: msg
        }),
        success: function(res) {
          var cls = res.success ? 'alert-success' : 'alert-danger';
          $('#testResult').html('<div class="alert ' + cls + ' py-2 small mb-0">' + (res.success ? '✅ Terkirim!' : '❌ ' + res.error) + '</div>');
        },
        error: function() {
          $('#testResult').html('<div class="alert alert-danger py-2 small mb-0">Gagal koneksi ke WA Service</div>');
        },
        complete: function() {
          $('#btnTestSend').prop('disabled', false).html('<i class="bx bxl-whatsapp me-1"></i>Kirim Test');
        }
      });
    });

    // Logout WhatsApp
    $('#btnLogoutWA').on('click', function() {
      Swal.fire({
        title: 'Logout WhatsApp?',
        html: 'Sesi akan dihapus dan QR Code baru perlu di-scan ulang.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#e53935',
      }).then(function(r) {
        if (!r.isConfirmed) return;
        $.get('http://localhost:3001/logout')
          .always(function() {
            Swal.fire({
              title: 'Logout Berhasil',
              text: 'WhatsApp telah diputus. Silakan scan QR baru untuk menghubungkan kembali.',
              icon: 'success',
              timer: 2500,
              showConfirmButton: false,
            }).then(function() {
              checkStatus();
            });
          });
      });
    });

    // Cek status saat load
    checkStatus();
  </script>
</body>

</html>