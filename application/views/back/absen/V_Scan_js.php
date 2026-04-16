<!-- V_Scan_js.php START -->
<script>
  // Silence development console.log noise for this module
  if (typeof console !== 'undefined') {
    console._orig_log = console.log ? console.log.bind(console) : function() {};
    console.log = function() {};
  }
</script>
<script>
  /**
   * Scan Absensi - JavaScript Functions
   * Ryan Catering System
   */

  console.log('✅ V_Scan_js.php loaded successfully');
  console.log('🔄 Script initializing...');

  let html5QrCode;
  let currentKaryawanId = null;
  let currentKaryawanData = null;
  let kategoriAbsen = 'regular'; // regular, backup, lembur
  let backupData = {
    karyawanYangDiganti: null,
    namaYangDiganti: null
  };

  // Camera state management
  let isScanning = false;
  let isCameraInitializing = false;
  let cameraStartTimeout = null;

  // IMMEDIATE: Attach button events ASAP (native JS, no jQuery needed)
  document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ DOM Ready - Attaching buttons IMMEDIATELY');
    attachButtonEventsImmediate();
  });

  // Fallback: If DOMContentLoaded already fired
  if (document.readyState === 'loading') {
    console.log('Document still loading...');
  } else {
    console.log('✅ Document already loaded - Attaching buttons NOW');
    attachButtonEventsImmediate();
  }

  function attachButtonEventsImmediate() {

    // ── Helpers ────────────────────────────────────────────
    function addTap(el, fn) {
      if (!el) return;
      el.addEventListener('click', fn);
      el.addEventListener('touchend', function(e) {
        e.preventDefault();
        fn(e);
      });
    }

    const panelISC = document.getElementById('panelIjinSakitCuti');
    const manualDiv = document.getElementById('manualInput');
    const camSelectWrap = document.getElementById('camSelectWrap');
    const scanFrame = document.getElementById('scanFrame');
    const scanHint = document.getElementById('scanHint');
    const btnStop = document.getElementById('btnStopScanning');

    // ── Mode: Scan Absen ───────────────────────────────────
    function setModeScan() {
      if (panelISC) panelISC.style.display = 'none';
      if (camSelectWrap) camSelectWrap.style.display = 'flex';
      if (btnStop) btnStop.style.display = 'flex';
      if (manualDiv) manualDiv.style.display = 'none';
      if (scanFrame) scanFrame.style.display = 'block';
      if (scanHint) scanHint.style.display = 'block';
      var hasilScan = document.getElementById('hasilScan');
      if (hasilScan) hasilScan.classList.remove('show');
      // Toggle active state
      var bScan = document.getElementById('btnModeScan');
      var bISC = document.getElementById('btnModeISC');
      if (bScan) bScan.classList.add('active');
      if (bISC) bISC.classList.remove('active');
      startScanner();
    }

    // ── Mode: Ijin / Sakit / Cuti ─────────────────────────
    function setModeISC() {
      if (panelISC) panelISC.style.display = 'block';
      if (camSelectWrap) camSelectWrap.style.display = 'none';
      if (btnStop) btnStop.style.display = 'none';
      if (manualDiv) manualDiv.style.display = 'none';
      if (scanFrame) scanFrame.style.display = 'none';
      if (scanHint) scanHint.style.display = 'none';
      var hasilScan = document.getElementById('hasilScan');
      if (hasilScan) hasilScan.classList.remove('show');
      // Toggle active state
      var bScan = document.getElementById('btnModeScan');
      var bISC = document.getElementById('btnModeISC');
      if (bScan) bScan.classList.remove('active');
      if (bISC) bISC.classList.add('active');
      // Hide all ISC forms & reset buttons
      ['formIjin', 'formSakit', 'formCuti'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) el.style.display = 'none';
      });
      ['btnIjin', 'btnSakit', 'btnCuti'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) el.classList.remove('active');
      });
      stopScanner();
    }

    addTap(document.getElementById('btnModeScan'), function(e) {
      e.preventDefault();
      setModeScan();
    });
    addTap(document.getElementById('btnModeISC'), function(e) {
      e.preventDefault();
      setModeISC();
    });

    // ── ISC sub-buttons ────────────────────────────────────
    function handleISCBtn(btnId, formId, selectId) {
      addTap(document.getElementById(btnId), function(e) {
        e.preventDefault();
        e.stopPropagation();
        // Deactivate siblings
        ['btnIjin', 'btnSakit', 'btnCuti'].forEach(function(id) {
          var b = document.getElementById(id);
          if (b) b.classList.remove('active');
        });
        ['formIjin', 'formSakit', 'formCuti'].forEach(function(id) {
          var f = document.getElementById(id);
          if (f) f.style.display = 'none';
        });
        var btn = document.getElementById(btnId);
        var form = document.getElementById(formId);
        if (btn) btn.classList.add('active');
        if (form) form.style.display = 'block';
        if (selectId) {
          setTimeout(function() {
            if (typeof loadKaryawanListForDropdown !== 'undefined') loadKaryawanListForDropdown(selectId);
          }, 100);
        }
      });
    }
    handleISCBtn('btnIjin', 'formIjin', 'selectIjinKaryawan');
    handleISCBtn('btnSakit', 'formSakit', 'selectSakitKaryawan');
    handleISCBtn('btnCuti', 'formCuti', null);

    // Extra cuti dropdowns
    addTap(document.getElementById('btnCuti'), function() {
      setTimeout(function() {
        if (typeof loadKaryawanListForDropdown !== 'undefined') {
          var cutiApiUrl = (BASE_URL.endsWith('/') ? BASE_URL : BASE_URL + '/') + 'Back_Karyawan/get_karyawan_with_hak_cuti';
          loadKaryawanListForDropdown('selectCutiKaryawan', cutiApiUrl);
          loadKaryawanListForDropdown('selectKaryawanPengganti');
        }
      }, 150);
    });

    // ── Category picker inside #hasilScan ─────────────────
    function handleKatPick(btnId, kat) {
      addTap(document.getElementById(btnId), function(e) {
        e.preventDefault();
        e.stopPropagation();
        kategoriAbsen = kat;
        ['btnKatRegular', 'btnKatBackup', 'btnKatLembur'].forEach(function(id) {
          var b = document.getElementById(id);
          if (b) b.classList.remove('active');
        });
        var btn = document.getElementById(btnId);
        if (btn) btn.classList.add('active');

        var inlineBackup = document.getElementById('inlineFormBackup');
        var inlineLembur = document.getElementById('inlineFormLembur');
        if (inlineBackup) inlineBackup.style.display = (kat === 'backup') ? 'block' : 'none';
        if (inlineLembur) inlineLembur.style.display = (kat === 'lembur') ? 'block' : 'none';

        if (kat === 'backup') {
          setTimeout(function() {
            if (typeof loadKaryawanListForDropdown !== 'undefined') loadKaryawanListForDropdown('selectBackupKaryawan');
          }, 100);
        }

        // Show confirm section first (instant feedback)
        var confirmSection = document.getElementById('scanConfirmSection');
        if (confirmSection) confirmSection.style.display = 'block';

        // Fetch precheck and show inline badge (no popup)
        var precheckBadge = document.getElementById('precheckBadge');
        if (precheckBadge && currentKaryawanId) {
          precheckBadge.innerHTML = '';
          precheckBadge.style.display = 'none';
          $.getJSON(BASE_URL + 'Back_Absen/api_precheck_masuk', {
              karyawan_id: currentKaryawanId
            })
            .done(function(precheck) {
              if (!precheck || precheck.status !== 'success') return;
              var _jam = precheck.jam_sekarang || new Date().toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
              });
              var isTelat = precheck.status_kehadiran === 'telat' && precheck.durasi_formatted;
              var topBg = isTelat ? '#dc2626' : '#22c55e';
              var botBg = isTelat ? '#b91c1c' : '#16a34a';
              var topTxt = isTelat ? ('TERLAMBAT ' + precheck.durasi_formatted) : 'TEPAT WAKTU';
              precheckBadge.innerHTML =
                '<div style="background:' + topBg + ';color:#fff;padding:9px 12px 7px;text-align:center;">' +
                '<div style="font-size:13px;font-weight:800;letter-spacing:1px;">' + topTxt + '</div>' +
                '</div>' +
                '<div style="background:' + botBg + ';color:#fff;padding:6px 12px 10px;text-align:center;">' +
                '<div style="font-size:9px;font-weight:700;opacity:.85;letter-spacing:1px;">JAM MASUK</div>' +
                '<div style="font-size:20px;font-weight:800;letter-spacing:2px;">' + _jam + '</div>' +
                '</div>';
              precheckBadge.style.display = 'block';
            });
        }
      });
    }
    handleKatPick('btnKatRegular', 'regular');
    handleKatPick('btnKatBackup', 'backup');
    handleKatPick('btnKatLembur', 'lembur');

    console.log('✅ All button events attached (new flow)!');
    console.log('🟢 BUTTONS ARE READY TO CLICK!');
  }

  // Wait for jQuery to be ready for AJAX features
  (function waitForJQuery() {
    if (typeof jQuery === 'undefined') {
      console.warn('jQuery not ready yet, waiting...');
      setTimeout(waitForJQuery, 100);
      return;
    }

    console.log('✅ jQuery is ready! Starting jQuery-dependent features...');

    // Log device and connection info for debugging
    console.log('📱 Device Info:', {
      userAgent: navigator.userAgent,
      isMobile: /Android|iPhone|iPad|iPod/i.test(navigator.userAgent),
      isLocalhost: window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1',
      hostname: window.location.hostname,
      origin: window.location.origin,
      touchSupport: 'ontouchstart' in window || navigator.maxTouchPoints > 0
    });

    initScanApp();
  })();

  function initScanApp() {
    $(document).ready(function() {
      console.log('✅ jQuery initialization...');
      console.log('jQuery version:', $.fn.jquery);
      console.log('Select2 available:', typeof $.fn.select2 !== 'undefined' ? '✅ YES' : '❌ NO');
      if (typeof $.fn.select2 !== 'undefined') {
        console.log('✅ Select2 loaded successfully - dropdown search ready!');
      } else {
        console.error('❌ Select2 library NOT loaded! Dropdown search will NOT work.');
      }
      console.log('User Agent:', navigator.userAgent);
      console.log('Touch Support:', 'ontouchstart' in window);

      // Add visual feedback for debugging
      $('body').on('touchstart click', function(e) {
        console.log('Body event detected:', e.type, 'Target:', e.target.tagName);
      });

      // Check if Html5Qrcode is available
      if (typeof Html5Qrcode === 'undefined') {
        console.error('Html5Qrcode library not loaded!');
        $('#cameraSelect').html('<option value="">Error: Library tidak ter-load</option>');
        // Don't return, allow manual input to work
        console.log('Continuing without camera scanner...');
      } else {

        // Initialize
        loadKaryawanList();

        // Check for PC accessing via IP (will fail camera)
        const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
        const isLocalhost = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1';

        if (!isMobile && !isLocalhost) {
          // PC accessing via IP address - show warning immediately
          console.warn('⚠️ PC detected accessing via IP - Camera access will fail!');
          setTimeout(() => {
            Swal.fire({
              icon: 'warning',
              title: '💻 Akses dari PC/Laptop',
              html: '<div style="text-align: left;">' +
                '<p><strong>⚠️ Kamera tidak bisa diakses dari PC via IP address!</strong></p>' +
                '<hr>' +
                '<p><strong>SOLUSI:</strong></p>' +
                '<ol style="line-height: 1.8;">' +
                '<li>Buka Chrome/Firefox di PC ini</li>' +
                '<li>Akses melalui <strong>localhost</strong>:<br>' +
                '<code style="background: #f0f0f0; padding: 5px; display: block; margin: 5px 0;"><strong>http://localhost/payrol_ryanctr/Back_Absen/scan</strong></code></li>' +
                '<li>Atau gunakan IP ini:<br>' +
                '<code style="background: #f0f0f0; padding: 5px; display: block; margin: 5px 0;"><strong>http://127.0.0.1/payrol_ryanctr/Back_Absen/scan</strong></code></li>' +
                '</ol>' +
                '<hr>' +
                '<p><strong>💡 Tips:</strong> Bookmark link localhost agar mudah diakses!</p>' +
                '<hr>' +
                '<p>Atau gunakan <strong>Input QR Manual</strong> sebagai alternatif 👇</p>' +
                '</div>',
              confirmButtonText: '✅ Saya Mengerti',
              showCancelButton: true,
              cancelButtonText: '📝 Gunakan Input Manual',
              allowOutsideClick: false,
              customClass: {
                htmlContainer: 'text-start',
                confirmButton: 'btn btn-primary',
                cancelButton: 'btn btn-secondary'
              }
            }).then((result) => {
              if (result.isDismissed || result.dismiss === Swal.DismissReason.cancel) {
                // User chose manual input
                $('#btnToggleManual').click();
              }
            });
          }, 800);

          // Don't attempt to start camera - it will fail anyway
          $('#cameraSelect').html('<option value="">Gunakan localhost untuk akses kamera</option>');
          showStatus('⚠️ Gunakan localhost untuk kamera (PC)', 'warning');
          $('#btnStartCamera').hide(); // Hide manual camera button too
        } else {
          // Mobile or localhost - safe to try camera
          setTimeout(() => {
            console.log('Starting scanner...');
            startScanner();
          }, 500);
        }
      }

      // NOTE: Kategori buttons already attached with native JS (see attachButtonEventsImmediate)
      console.log('✓ Skipping jQuery button attachment (already done with native JS)');

      // Stop Scanning - Use event delegation with touch
      $(document).on('click touchend', '#btnStopScanning', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Stop scanning clicked');
        stopScanner();
        return false;
      });

      // Manual Start Camera (backup button) - Use event delegation with touch
      $(document).on('click touchend', '#btnStartCamera', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('🎬 Manual camera start triggered');

        // Check if already initializing
        if (isScanning || isCameraInitializing) {
          console.log('⚠️ Camera already running, skipping manual start');
          return false;
        }

        showStatus('Memulai kamera...', 'info');

        // Completely reset Html5Qrcode instance to ensure clean state
        console.log('🔄 Resetting Html5Qrcode instance...');
        if (html5QrCode) {
          try {
            html5QrCode.clear();
          } catch (e) {
            console.log('Clear failed (expected if not started):', e);
          }
          html5QrCode = null;
        }

        // Detect device type and use appropriate method
        const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
        const isLocalhost = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1';

        setTimeout(() => {
          if (isMobile) {
            console.log('📱 Mobile detected - using facingMode method');
            tryStartWithFacingMode();
          } else if (isLocalhost) {
            console.log('💻 PC detected - using PC-optimized method');
            tryStartCameraForPC();
          } else {
            tryStartWithFacingMode();
          }
        }, 500);

        return false;
      });

      // Toggle manual input - Use event delegation with touch
      $(document).on('click touchend', '#btnToggleManual', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Toggle manual clicked:', e.type);

        const manualDiv = $('#manualInput');
        const cameraSelectWrap = $('#camSelectWrap');

        if (manualDiv.is(':visible')) {
          manualDiv.slideUp();
          cameraSelectWrap.slideDown();
          $(this).html('<i class="bx bx-keyboard"></i> Atau Input QR Code Manual');
          console.log('Switched to camera mode');
        } else {
          manualDiv.slideDown();
          cameraSelectWrap.slideUp();
          $(this).html('<i class="bx bx-video"></i> Atau Gunakan Kamera');
          setTimeout(() => $('#txtManualQR').focus(), 300);
          console.log('Switched to manual input mode');
        }
        return false;
      });

      // Submit manual QR - Use event delegation with touch
      $(document).on('click touchend', '#btnSubmitManual', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Submit manual QR clicked:', e.type);
        processManualQR();
        return false;
      });

      // Enter key on manual input
      $(document).on('keypress', '#txtManualQR', function(e) {
        if (e.which === 13) { // Enter key
          e.preventDefault();
          console.log('Enter key pressed');
          processManualQR();
          return false;
        }
      });

      // Process Absen — validate category is picked, then show confirmation popup
      $(document).on('click touchend', '#btnProses', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var anyActive = document.querySelector('#scanKategoriPicker .btn-kat-pick.active');
        if (!anyActive) {
          Swal.fire('Peringatan', 'Pilih kategori absen terlebih dahulu.', 'warning');
          return false;
        }
        showCheckinConfirmation();
        return false;
      });

      // Absen Pulang (manual button) - Use event delegation with touch
      $(document).on('click touchend', '#btnProsesPulang', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Process pulang clicked:', e.type);
        prosesPulangManual();
        return false;
      });

      // Save Ijin - Use event delegation with touch
      $(document).on('click touchend', '#btnSaveIjin', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Save ijin clicked:', e.type);
        saveIjin();
        return false;
      });

      // Save Sakit - Use event delegation with touch
      $(document).on('click touchend', '#btnSaveSakit', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Save sakit clicked:', e.type);
        saveSakit();
        return false;
      });

      // Save Cuti - Use event delegation with touch
      $(document).on('click touchend', '#btnSaveCuti', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Save cuti clicked:', e.type);
        saveCuti();
        return false;
      });

      // Select Karyawan for Cuti - Load sisa hak cuti
      $(document).on('change', '#selectCutiKaryawan', function() {
        const karyawanId = $(this).val();
        if (karyawanId) {
          const namaKaryawan = $(this).find('option:selected').text();
          loadSisaHakCuti(karyawanId, namaKaryawan);

          // Filter karyawan pengganti (exclude selected cuti karyawan)
          filterKaryawanPengganti(karyawanId);
        } else {
          $('#infoCutiContainer').slideUp();
          // Reset karyawan pengganti dropdown
          $('#selectKaryawanPengganti').val('').trigger('change');
          loadKaryawanListForDropdown('selectKaryawanPengganti');
        }
      });

      // Date change for Cuti - Calculate days and check availability
      $(document).on('change', '#txtTanggalMulaiCuti, #txtTanggalSelesaiCuti', function() {
        calculateCutiDays();
      });

      // Refresh sisa hak cuti
      $(document).on('click', '#btnRefreshCuti', function() {
        const karyawanId = $('#selectCutiKaryawan').val();
        const namaKaryawan = $('#selectCutiKaryawan').find('option:selected').text();
        if (karyawanId) {
          $(this).html('<i class="bx bx-loader bx-spin"></i>');
          loadSisaHakCuti(karyawanId, namaKaryawan);
        }
      });

      // When jenis cuti changes, recalculate and highlight info
      $(document).on('change', '#selectJenisCuti', function() {
        const jenis = $(this).val();
        highlightCutiInfo(jenis);
        calculateCutiDays();
      });

      // Note: btnSaveLembur removed - lembur now uses QR scan
      // User fills keterangan, then scans QR for karyawan

      // Note: btnSaveBackup removed - backup now uses QR scan for karyawan pengganti
      // User selects "karyawan yang tidak masuk" + reason, then scans QR for replacement
    }); // End of $(document).ready
  } // End of initScanApp()

  /**
   * Play voice notification using Web Speech API
   * Android Chrome fix: resume() before speak(), delay after cancel(), keep-alive interval
   */

  var _cachedVoices = [];

  function _loadVoices() {
    var v = window.speechSynthesis ? window.speechSynthesis.getVoices() : [];
    if (v.length) _cachedVoices = v;
    return _cachedVoices;
  }

  if (window.speechSynthesis) {
    window.speechSynthesis.onvoiceschanged = _loadVoices;
    _loadVoices();
  }

  // Android Chrome: speechSynthesis bisa auto-pause setelah idle.
  // Keep-alive: paksa resume setiap 5 detik agar selalu siap.
  setInterval(function() {
    if (window.speechSynthesis && !window.speechSynthesis.speaking) {
      window.speechSynthesis.pause();
      window.speechSynthesis.resume();
    }
  }, 5000);

  // Unlock saat sentuhan/klik pertama (buka "audio context" di browser mobile)
  function _unlockSpeech() {
    if (!window.speechSynthesis) return;
    // Speak satu spasi sangat cepat dan sangat pelan — cukup untuk unlock
    var u = new SpeechSynthesisUtterance(' ');
    u.volume = 0.01;
    u.rate = 10;
    window.speechSynthesis.speak(u);
    _loadVoices();
  }
  document.addEventListener('touchstart', _unlockSpeech, {
    passive: true
  });
  document.addEventListener('click', _unlockSpeech);

  function _pickBestVoice() {
    var voices = _loadVoices();
    var v = voices.find(function(x) {
      return /google.*indonesia/i.test(x.name);
    });
    if (v) return v;
    v = voices.find(function(x) {
      return x.lang === 'id-ID';
    });
    if (v) return v;
    v = voices.find(function(x) {
      return x.lang && x.lang.startsWith('ms');
    });
    if (v) return v;
    v = voices.find(function(x) {
      return x.lang && x.lang.startsWith('en') &&
        /female|woman|samantha|karen|moira|fiona|victoria/i.test(x.name);
    });
    if (v) return v;
    return null;
  }

  // Fallback beep jika speech benar-benar tidak berbunyi
  function _playBeepFallback(type) {
    try {
      var AC = window.AudioContext || window.webkitAudioContext;
      if (!AC) return;
      var ctx = new AC();
      var osc = ctx.createOscillator();
      var gain = ctx.createGain();
      osc.connect(gain);
      gain.connect(ctx.destination);
      if (type === 'late') {
        osc.frequency.setValueAtTime(520, ctx.currentTime);
        osc.frequency.setValueAtTime(380, ctx.currentTime + 0.18);
      } else if (type === 'checkout') {
        osc.frequency.setValueAtTime(700, ctx.currentTime);
      } else {
        osc.frequency.setValueAtTime(780, ctx.currentTime);
        osc.frequency.setValueAtTime(1050, ctx.currentTime + 0.14);
      }
      gain.gain.setValueAtTime(0.28, ctx.currentTime);
      gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.45);
      osc.start(ctx.currentTime);
      osc.stop(ctx.currentTime + 0.45);
    } catch (e) {
      /* ignore */
    }
  }

  function _doSpeak(text, type) {
    try {
      if (!window.speechSynthesis) {
        _playBeepFallback(type);
        return;
      }

      window.speechSynthesis.cancel();

      // Android Chrome KRITIS: harus ada jeda setelah cancel() sebelum speak()
      // + resume() untuk memastikan synthesizer tidak dalam state paused
      setTimeout(function() {
        try {
          window.speechSynthesis.resume();

          var utter = new SpeechSynthesisUtterance(text);
          utter.lang = 'id-ID';
          utter.rate = 0.97;
          utter.pitch = 1.05;
          utter.volume = 1.0;

          var best = _pickBestVoice();
          if (best) utter.voice = best;

          // Jika 2 detik setelah speak() belum onstart → fallback beep
          var spoken = false;
          utter.onstart = function() {
            spoken = true;
          };
          utter.onerror = function() {
            if (!spoken) _playBeepFallback(type);
          };
          setTimeout(function() {
            if (!spoken) _playBeepFallback(type);
          }, 2000);

          window.speechSynthesis.speak(utter);
        } catch (e2) {
          _playBeepFallback(type);
        }
      }, 80); // 80ms jeda — cukup untuk Android, tidak terasa delay di pengguna
    } catch (e) {
      _playBeepFallback(type);
    }
  }

  function playScanSound(type) {
    var textMap = {
      'success': 'Selamat bekerja',
      'late': 'Kamu terlambat, selamat bekerja',
      'checkout': 'Terima kasih'
    };
    var text = textMap[type] || 'Selamat bekerja';

    // Voices belum dimuat? Tunggu 350ms (Android async)
    if (window.speechSynthesis && _loadVoices().length === 0) {
      setTimeout(function() {
        _doSpeak(text, type);
      }, 350);
    } else {
      _doSpeak(text, type);
    }
  }

  /**
   * Build card HTML untuk popup scan result (masuk/telat/pulang)
   * type: 'checkin_ok' | 'checkin_late' | 'checkout'
   */
  function buildScanCard(type, opts) {
    // opts: { nama, jabatan, avatarUrl, jam, telatFormatted }
    var nama = opts.nama || '-';
    var jabatan = opts.jabatan || '-';
    var jam = opts.jam || '-';
    var avatarUrl = opts.avatarUrl || BASE_URL + 'assets_back/images/users/avatar-1.jpg';

    var badgeHtml, jamLabel;
    if (type === 'checkin_ok') {
      badgeHtml = '<div style="background:#22c55e;color:#fff;border-radius:8px 8px 0 0;padding:14px 12px 10px;text-align:center;">' +
        '<div style="font-size:17px;font-weight:800;letter-spacing:1px;">TEPAT WAKTU</div>' +
        '</div>' +
        '<div style="background:#16a34a;color:#fff;border-radius:0 0 8px 8px;padding:8px 12px 14px;text-align:center;">' +
        '<div style="font-size:10px;font-weight:700;opacity:.85;letter-spacing:1px;">JAM MASUK</div>' +
        '<div style="font-size:22px;font-weight:800;letter-spacing:2px;">' + jam + '</div>' +
        '</div>';
    } else if (type === 'checkin_late') {
      var telatLabel = opts.telatFormatted || '';
      badgeHtml = '<div style="background:#dc2626;color:#fff;border-radius:8px 8px 0 0;padding:14px 12px 10px;text-align:center;">' +
        '<div style="font-size:15px;font-weight:800;letter-spacing:1px;">TERLAMBAT' + (telatLabel ? ' ' + telatLabel : '') + '</div>' +
        '</div>' +
        '<div style="background:#b91c1c;color:#fff;border-radius:0 0 8px 8px;padding:8px 12px 14px;text-align:center;">' +
        '<div style="font-size:10px;font-weight:700;opacity:.85;letter-spacing:1px;">JAM MASUK</div>' +
        '<div style="font-size:22px;font-weight:800;letter-spacing:2px;">' + jam + '</div>' +
        '</div>';
    } else {
      // checkout
      badgeHtml = '<div style="background:#0891b2;color:#fff;border-radius:8px 8px 0 0;padding:14px 12px 10px;text-align:center;">' +
        '<div style="font-size:17px;font-weight:800;letter-spacing:1px;">ABSEN PULANG</div>' +
        '</div>' +
        '<div style="background:#0e7490;color:#fff;border-radius:0 0 8px 8px;padding:8px 12px 14px;text-align:center;">' +
        '<div style="font-size:10px;font-weight:700;opacity:.85;letter-spacing:1px;">JAM PULANG</div>' +
        '<div style="font-size:22px;font-weight:800;letter-spacing:2px;">' + jam + '</div>' +
        '</div>';
    }

    return '<div style="display:flex;flex-direction:column;align-items:center;padding:8px 4px 0;">' +
      '<img src="' + avatarUrl + '" ' +
      'onerror="this.src=\'' + BASE_URL + 'assets_back/images/users/avatar-1.jpg\'" ' +
      'style="width:90px;height:90px;object-fit:cover;border-radius:50%;border:3px solid #e5e7eb;margin-bottom:10px;">' +
      '<div style="font-size:18px;font-weight:700;color:#1f2937;margin-bottom:2px;">' + nama + '</div>' +
      '<div style="font-size:13px;color:#6b7280;margin-bottom:14px;">' + jabatan + '</div>' +
      badgeHtml +
      '</div>';
  }

  /**
   * Show auto-dismiss scan result popup dengan card UI, play sound, lalu restart scanner.
   */
  function showScanToast(type, opts) {
    playScanSound(type === 'checkin_late' ? 'late' : (type === 'checkout' ? 'checkout' : 'success'));
    Swal.fire({
      html: buildScanCard(type, opts),
      timer: 5000,
      timerProgressBar: true,
      showConfirmButton: false,
      padding: '20px 16px 24px',
      width: '340px',
      background: '#fff',
      customClass: {
        popup: 'scan-result-card'
      }
    });
    setTimeout(function() {
      currentKaryawanId = null;
      currentKaryawanData = null;
      $('#hasilScan').removeClass('show');
      $('#btnProses').prop('disabled', false).html('<i class="bx bx-check-circle"></i> Check-In');
      startScanner();
    }, 5200);
  }

  /**
   * Tampilkan popup konfirmasi check-in sebelum menyimpan data.
   * - Untuk regular: cek dulu apakah ini check-in atau check-out
   * - Untuk backup/lembur: sudah dipastikan check-in (checkout ditangani sebelumnya)
   */
  function showCheckinConfirmation() {
    var _now = new Date();
    var today = _now.getFullYear() + '-' + String(_now.getMonth() + 1).padStart(2, '0') + '-' + String(_now.getDate()).padStart(2, '0');

    // Cek dulu apakah ada sesi yang belum check-out — jika ada, tunjukkan checkout popup dulu
    $.getJSON(BASE_URL + 'Back_Absen/api_check_absensi_today/' + currentKaryawanId)
      .done(function(res) {
        if (res && res.status === 'success' && res.count > 0) {

          // 1. Prioritas pertama: sesi lupa pulang dari HARI SEBELUMNYA
          var prevUnchecked = res.data.filter(function(r) {
            var rDate = r.tanggal || (r.jam_scan_masuk ? r.jam_scan_masuk.substring(0, 10) : '');
            return !r.jam_scan_pulang && rDate !== today;
          });
          if (prevUnchecked.length > 0) {
            showCheckoutConfirmation(prevUnchecked[0].kategori_absen, prevUnchecked[0].jam_scan_masuk);
            return;
          }

          // 2. Sesi hari ini yang belum check-out
          var kategoriToCheck = kategoriAbsen === 'regular' ? 'normal' : kategoriAbsen;
          var todayUnchecked = res.data.filter(function(r) {
            var rDate = r.tanggal || (r.jam_scan_masuk ? r.jam_scan_masuk.substring(0, 10) : '');
            return r.kategori_absen === kategoriToCheck && rDate === today && !r.jam_scan_pulang;
          });
          if (todayUnchecked.length > 0) {
            showCheckoutConfirmation(kategoriToCheck, todayUnchecked[0].jam_scan_masuk);
            return;
          }
        }

        // Tidak ada sesi pending → langsung proses check-in (no popup)
        prosesAbsen();
      })
      .fail(function() {
        prosesAbsen();
      });
  }

  function _fetchPrecheckAndShowPopup() {
    // Kept for compatibility — not called in new flow
    prosesAbsen();
  }

  /**
   * Tampilkan popup konfirmasi CHECK-OUT sebelum menyimpan data pulang.
   * @param {string} kategori  - kategori absen yang belum checkout
   * @param {string|null} jamMasukLama - datetime masuk sesi lama (untuk notif lupa pulang)
   */
  function showCheckoutConfirmation(kategori, jamMasuk) {
    var _kd = currentKaryawanData || {};
    var _nama = _kd.nama || _kd.nama_karyawan || '-';
    var _jabatan = _kd.jabatan || _kd.jabatan_nama || '-';
    var _avatarUrl = (_kd.avatar && _kd.avatar !== '-') ?
      BASE_URL + 'uploads/avatar/' + _kd.avatar :
      BASE_URL + 'assets_back/images/users/avatar-1.jpg';

    var _now = new Date();
    var _jamSekarang = _now.toLocaleTimeString('id-ID', {
      hour: '2-digit',
      minute: '2-digit'
    });

    // Kategori label untuk judul popup
    var _katLabel = kategori === 'normal' ? 'REGULAR' :
      kategori === 'backup' ? 'BACKUP' :
      kategori === 'lembur' ? 'OVERTIME' : (kategori || '').toUpperCase();

    // Hitung durasi kerja jika jam masuk tersedia
    var durasiHtml = '';
    if (jamMasuk) {
      var _masukDate = new Date(jamMasuk);
      var diffMs = _now - _masukDate;
      if (diffMs > 0) {
        var diffMin = Math.floor(diffMs / 60000);
        var jamKerja = Math.floor(diffMin / 60);
        var menitKerja = diffMin % 60;
        var durasiText = (jamKerja > 0 ? jamKerja + ' JAM ' : '') + menitKerja + ' MENIT';
        durasiHtml = '<div style="font-size:11px;font-weight:700;letter-spacing:.5px;margin-top:7px;opacity:.9;">TOTAL JAM KERJA : ' + durasiText + '</div>';
      }
    }

    // Keterangan sesi lama jika ini dari lupa absen pulang hari sebelumnya
    var infoLamaHtml = '';
    if (jamMasuk) {
      var _masukDay = new Date(jamMasuk).toDateString();
      var _todayStr = _now.toDateString();
      if (_masukDay !== _todayStr) {
        var _katLabelDisplay = kategori === 'normal' ? 'Regular' :
          kategori === 'backup' ? 'Backup' :
          kategori === 'lembur' ? 'Overtime' : kategori;
        var _tglLama = new Date(jamMasuk).toLocaleString('id-ID', {
          day: '2-digit',
          month: '2-digit',
          year: 'numeric',
          hour: '2-digit',
          minute: '2-digit'
        });
        infoLamaHtml =
          '<div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:8px 12px;margin-bottom:12px;width:100%;text-align:center;">' +
          '<div style="font-size:11px;color:#dc2626;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;">⚠ Lupa Absen Pulang</div>' +
          '<div style="font-size:12px;color:#7f1d1d;">Masuk: <strong>' + _tglLama + '</strong> (' + _katLabelDisplay + ')</div>' +
          '</div>';
      }
    }

    var badgeHtml =
      '<div style="background:#0891b2;color:#fff;border-radius:8px 8px 0 0;padding:12px 12px 10px;text-align:center;">' +
      '<div style="font-size:15px;font-weight:800;letter-spacing:1px;">CHECK-OUT &nbsp;&bull;&nbsp; ' + _katLabel + '</div>' +
      '</div>' +
      '<div style="background:#0e7490;color:#fff;border-radius:0 0 8px 8px;padding:8px 12px 14px;text-align:center;">' +
      '<div style="font-size:10px;font-weight:700;opacity:.85;letter-spacing:1px;">JAM PULANG</div>' +
      '<div style="font-size:22px;font-weight:800;letter-spacing:2px;">' + _jamSekarang + '</div>' +
      durasiHtml +
      '</div>';

    var cardHtml =
      '<div style="display:flex;flex-direction:column;align-items:center;padding:8px 4px 0;">' +
      '<img src="' + _avatarUrl + '" ' +
      'onerror="this.src=\'' + BASE_URL + 'assets_back/images/users/avatar-1.jpg\'" ' +
      'style="width:90px;height:90px;object-fit:cover;border-radius:50%;border:3px solid #e5e7eb;margin-bottom:10px;">' +
      '<div style="font-size:18px;font-weight:700;color:#1f2937;margin-bottom:2px;">' + _nama + '</div>' +
      '<div style="font-size:13px;color:#6b7280;margin-bottom:' + (infoLamaHtml ? '10px' : '14px') + ';">' + _jabatan + '</div>' +
      infoLamaHtml +
      badgeHtml +
      '</div>';

    Swal.fire({
      html: cardHtml,
      showConfirmButton: true,
      confirmButtonText: '<i class="bx bx-log-out"></i>&nbsp; CHECK-OUT',
      confirmButtonColor: '#0891b2',
      showCancelButton: true,
      cancelButtonText: 'Batal',
      padding: '20px 16px 24px',
      width: '340px',
      background: '#fff',
      customClass: {
        popup: 'scan-result-card'
      }
    }).then(function(result) {
      if (result.isConfirmed) {
        processCheckout(kategori);
      } else {
        currentKaryawanId = null;
        currentKaryawanData = null;
        $('#hasilScan').removeClass('show');
        $('#btnProses').prop('disabled', false).html('<i class="bx bx-check-circle"></i> Check-In');
        startScanner();
      }
    });
  }

  function _showCheckinPopup(precheck) {
    var _kd = currentKaryawanData || {};
    var _nama = _kd.nama || _kd.nama_karyawan || '-';
    var _jabatan = _kd.jabatan || _kd.jabatan_nama || '-';
    var _avatarUrl = (_kd.avatar && _kd.avatar !== '-') ?
      BASE_URL + 'uploads/avatar/' + _kd.avatar :
      BASE_URL + 'assets_back/images/users/avatar-1.jpg';

    var _jamSekarang = (precheck && precheck.jam_sekarang) ? precheck.jam_sekarang : new Date().toLocaleTimeString('id-ID', {
      hour: '2-digit',
      minute: '2-digit'
    });

    var badgeHtml = '';
    if (precheck && precheck.status === 'success' && precheck.status_kehadiran === 'telat' && precheck.durasi_formatted) {
      badgeHtml =
        '<div style="background:#dc2626;color:#fff;border-radius:8px 8px 0 0;padding:14px 12px 10px;text-align:center;">' +
        '<div style="font-size:15px;font-weight:800;letter-spacing:1px;">TERLAMBAT ' + precheck.durasi_formatted + '</div>' +
        '</div>' +
        '<div style="background:#b91c1c;color:#fff;border-radius:0 0 8px 8px;padding:8px 12px 14px;text-align:center;">' +
        '<div style="font-size:10px;font-weight:700;opacity:.85;letter-spacing:1px;">JAM MASUK</div>' +
        '<div style="font-size:22px;font-weight:800;letter-spacing:2px;">' + _jamSekarang + '</div>' +
        '</div>';
    } else if (precheck && precheck.status === 'success') {
      badgeHtml =
        '<div style="background:#22c55e;color:#fff;border-radius:8px 8px 0 0;padding:14px 12px 10px;text-align:center;">' +
        '<div style="font-size:17px;font-weight:800;letter-spacing:1px;">TEPAT WAKTU</div>' +
        '</div>' +
        '<div style="background:#16a34a;color:#fff;border-radius:0 0 8px 8px;padding:8px 12px 14px;text-align:center;">' +
        '<div style="font-size:10px;font-weight:700;opacity:.85;letter-spacing:1px;">JAM MASUK</div>' +
        '<div style="font-size:22px;font-weight:800;letter-spacing:2px;">' + _jamSekarang + '</div>' +
        '</div>';
    }

    var cardHtml =
      '<div style="display:flex;flex-direction:column;align-items:center;padding:8px 4px 0;">' +
      '<img src="' + _avatarUrl + '" ' +
      'onerror="this.src=\'' + BASE_URL + 'assets_back/images/users/avatar-1.jpg\'" ' +
      'style="width:90px;height:90px;object-fit:cover;border-radius:50%;border:3px solid #e5e7eb;margin-bottom:10px;">' +
      '<div style="font-size:18px;font-weight:700;color:#1f2937;margin-bottom:2px;">' + _nama + '</div>' +
      '<div style="font-size:13px;color:#6b7280;margin-bottom:14px;">' + _jabatan + '</div>' +
      badgeHtml +
      '</div>';

    Swal.fire({
      html: cardHtml,
      showConfirmButton: true,
      confirmButtonText: '<i class="bx bx-check-circle"></i>&nbsp; CHECK-IN',
      confirmButtonColor: '#0891b2',
      showCancelButton: true,
      cancelButtonText: 'Batal',
      padding: '20px 16px 24px',
      width: '340px',
      background: '#fff',
      customClass: {
        popup: 'scan-result-card',
        confirmButton: 'swal2-confirm swal2-styled',
        cancelButton: 'swal2-cancel swal2-styled'
      }
    }).then(function(result) {
      if (result.isConfirmed) {
        prosesAbsen();
      } else {
        currentKaryawanId = null;
        currentKaryawanData = null;
        $('#hasilScan').removeClass('show');
        startScanner();
      }
    });
  }

  /**
   * Show status message in UI
   */
  function showStatus(message, type = 'info') {
    const statusDiv = $('#cameraStatus');
    statusDiv.show();

    var dotColor = '#10b981'; // green default
    if (type === 'error') {
      statusDiv.css({
        'background': '#fef2f2',
        'color': '#991b1b',
        'border-color': '#fecaca'
      });
      dotColor = '#ef4444';
    } else if (type === 'success') {
      statusDiv.css({
        'background': '#ecfdf5',
        'color': '#065f46',
        'border-color': '#a7f3d0'
      });
      dotColor = '#10b981';
    } else if (type === 'warning') {
      statusDiv.css({
        'background': '#fffbeb',
        'color': '#92400e',
        'border-color': '#fde68a'
      });
      dotColor = '#f59e0b';
    } else {
      statusDiv.css({
        'background': '#eff6ff',
        'color': '#1e40af',
        'border-color': '#93c5fd'
      });
      dotColor = '#3b82f6';
    }

    statusDiv.html('<span class="dot" style="background:' + dotColor + ';"></span> ' + message);
  }

  /**
   * Start QR Code Scanner
   */
  function startScanner() {
    // Prevent concurrent initializations
    if (isScanning || isCameraInitializing) {
      console.log('⚠️ Scanner already running or initializing, skipping...');
      return;
    }

    // Check if reader element exists
    if (!document.getElementById('reader')) {
      console.error('❌ Reader element not found');
      showStatus('Error: Element reader tidak ditemukan', 'error');
      return;
    }

    console.log('📷 Starting scanner...');
    isCameraInitializing = true;

    // Stop existing scanner first if any
    if (html5QrCode) {
      console.log('⏹️ Stopping existing scanner first...');
      stopScanner().then(() => {
        console.log('✅ Existing scanner stopped, starting new one...');
        setTimeout(() => initializeCamera(), 300);
      }).catch(() => {
        // If stopping fails, try to initialize anyway
        setTimeout(() => initializeCamera(), 500);
      });
      return;
    } else {
      initializeCamera();
    }
  }

  function initializeCamera() {
    console.log('🔧 Initializing Html5Qrcode...');
    html5QrCode = new Html5Qrcode("reader");

    // Update dropdown to show loading
    const cameraSelect = $('#cameraSelect');
    cameraSelect.html('<option value="">Memuat kamera...</option>');
    showStatus('Mengakses kamera...', 'info');

    // Get cameras
    Html5Qrcode.getCameras().then(devices => {
      console.log('📹 Cameras found:', devices.length);
      showStatus('Kamera ditemukan: ' + devices.length, 'success');
      isCameraInitializing = false;

      if (devices && devices.length > 0) {
        cameraSelect.empty();
        cameraSelect.append('<option value="">Pilih Kamera...</option>');

        devices.forEach((device, index) => {
          const label = device.label || `Kamera ${index + 1}`;
          cameraSelect.append(`<option value="${device.id}">${label}</option>`);
        });

        // Prioritas: gunakan back camera untuk mobile
        let selectedCameraId = devices[0].id;

        // Cari back/environment camera (biasanya untuk mobile)
        const backCamera = devices.find(device =>
          device.label.toLowerCase().includes('back') ||
          device.label.toLowerCase().includes('rear') ||
          device.label.toLowerCase().includes('environment')
        );

        if (backCamera) {
          selectedCameraId = backCamera.id;
          console.log('Using back camera:', backCamera);
        }

        cameraSelect.val(selectedCameraId);
        startCameraWithId(selectedCameraId);

        // Camera change event with debouncing
        cameraSelect.off('change').on('change', function() {
          const selectedCamera = $(this).val();
          if (selectedCamera) {
            console.log('📷 Camera changed to:', selectedCamera);

            // Clear any pending timeout
            if (cameraStartTimeout) {
              clearTimeout(cameraStartTimeout);
              cameraStartTimeout = null;
            }

            // Stop current scanner and wait before starting new one
            stopScanner().then(() => {
              cameraStartTimeout = setTimeout(() => {
                console.log('▶️ Starting new camera after delay...');
                startCameraWithId(selectedCamera);
              }, 500);
            }).catch((err) => {
              console.error('❌ Error stopping scanner:', err);
              // Try to start anyway after longer delay
              cameraStartTimeout = setTimeout(() => {
                startCameraWithId(selectedCamera);
              }, 800);
            });
          }
        });
      } else {
        cameraSelect.html('<option value="">Tidak ada kamera</option>');
        showStatus('Tidak ada kamera yang ditemukan', 'error');
        $('#btnStartCamera').show();
        isCameraInitializing = false;
      }
    }).catch(err => {
      console.error('❌ Error getting cameras:', err);
      console.log('Error details:', {
        name: err.name,
        message: err.message
      });
      isCameraInitializing = false;

      // Destroy the Html5Qrcode instance - it's in a bad state
      console.log('🗑️ Destroying Html5Qrcode instance due to error');
      try {
        if (html5QrCode) {
          // Clear the instance - it's in transition/bad state
          html5QrCode = null;
        }
      } catch (e) {
        console.log('Error destroying instance:', e);
      }

      cameraSelect.html('<option value="">Error: Tidak dapat akses kamera</option>');

      let errorMessage = 'Tidak dapat mengakses kamera.';
      let statusMessage = 'Gagal mengakses kamera';

      if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
        errorMessage += '<br><br><strong>💻 Izin kamera ditolak!</strong><br>' +
          '<strong>Cara mengizinkan di PC:</strong><br>' +
          '1. Klik ikon 🔒 (gembok) di address bar<br>' +
          '2. Cari "Camera" atau "Kamera"<br>' +
          '3. Pilih "Allow" atau "Izinkan"<br>' +
          '4. Refresh halaman (tekan F5)';
        statusMessage = 'Izin kamera ditolak - Klik ikon gembok di address bar';
      } else if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
        errorMessage += '<br><br><strong>Tidak ada kamera ditemukan!</strong><br>' +
          'Pastikan webcam terpasang dan driver terinstall.';
        statusMessage = 'Tidak ada kamera ditemukan di PC ini';
      } else if (err.name === 'NotReadableError' || err.name === 'TrackStartError') {
        errorMessage += '<br><br><strong>⚠️ Kamera sedang digunakan aplikasi lain!</strong><br>' +
          'Tutup aplikasi berikut dan coba lagi:<br>' +
          '• Zoom, Microsoft Teams, Skype<br>' +
          '• Google Meet tab lain<br>' +
          '• OBS, Discord, dll';
        statusMessage = 'Kamera digunakan aplikasi lain - Tutup Zoom/Teams/Skype';
      } else if (err.name === 'OverconstrainedError') {
        errorMessage += '<br><br>Kamera tidak mendukung konfigurasi yang diminta.';
        statusMessage = 'Konfigurasi kamera tidak didukung.';
      } else if (err.name === 'NotSupportedError') {
        errorMessage += '<br><br>Browser Anda tidak mendukung akses kamera.<br>Gunakan browser modern seperti Chrome atau Firefox.';
        statusMessage = 'Browser tidak mendukung akses kamera.';
      } else if (err.name === 'TypeError') {
        errorMessage += '<br><br><strong>Koneksi tidak aman!</strong><br>Akses kamera memerlukan HTTPS atau localhost.';
        statusMessage = 'Koneksi tidak aman. Gunakan HTTPS.';
      } else {
        statusMessage = 'Error: ' + (err.message || 'Unknown error');
      }

      showStatus(statusMessage, 'error');
      $('#btnStartCamera').show();

      // Detect if accessing from mobile
      const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
      const isLocalhost = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1';
      const currentUrl = window.location.href;

      // Show alert with context-specific instructions
      setTimeout(() => {
        let instructionHTML = '';

        if (isMobile && !isLocalhost) {
          // Mobile accessing via IP address
          instructionHTML = '<div style="text-align: left;">' +
            '<p>📱 <strong>Akses dari HP/Mobile memerlukan setup khusus!</strong></p>' +
            '<hr>' +
            '<p><strong>CARA AKTIFKAN KAMERA DI HP:</strong></p>' +
            '<ol style="line-height: 1.8;">' +
            '<li>Buka Chrome di HP, ketik di address bar:<br>' +
            '<code style="background: #f0f0f0; padding: 5px; display: block; margin: 5px 0; font-size: 11px;">chrome://flags/#unsafely-treat-insecure-origin-as-secure</code></li>' +
            '<li><strong>Enable</strong> flag tersebut</li>' +
            '<li>Masukkan alamat IP (tanpa path):<br>' +
            '<code style="background: #f0f0f0; padding: 5px; display: block; margin: 5px 0;">' + window.location.origin + '</code></li>' +
            '<li>Klik <strong>Relaunch</strong></li>' +
            '<li>Buka lagi aplikasi ini</li>' +
            '</ol>' +
            '<hr>' +
            '<p><strong>Atau gunakan Input QR Manual</strong> (lebih mudah) 👇</p>' +
            '</div>';
        } else if (!isLocalhost) {
          // Desktop accessing via IP address
          instructionHTML = '<div style="text-align: left;">' +
            '<p>💻 <strong>PC/Laptop tidak bisa akses kamera via IP!</strong></p>' +
            '<hr>' +
            '<p><strong>🔧 CARA MENGAKTIFKAN KAMERA:</strong></p>' +
            '<ol style="line-height: 1.8;">' +
            '<li>Buka browser di PC ini (Chrome/Firefox)</li>' +
            '<li>Akses melalui localhost:<br>' +
            '<code style="background: #fff3cd; padding: 8px; display: block; margin: 5px 0; border: 2px solid #ffc107; font-weight: bold;">http://localhost/payrol_ryanctr/Back_Absen/scan</code></li>' +
            '<li>Atau gunakan:<br>' +
            '<code style="background: #fff3cd; padding: 8px; display: block; margin: 5px 0; border: 2px solid #ffc107; font-weight: bold;">http://127.0.0.1/payrol_ryanctr/Back_Absen/scan</code></li>' +
            '</ol>' +
            '<hr>' +
            '<p><strong>📌 Kenapa?</strong><br>' +
            'Browser memblokir akses kamera pada koneksi non-HTTPS (kecuali localhost)</p>' +
            '<hr>' +
            '<p><strong>Atau gunakan Input QR Manual</strong> 👇</p>' +
            '</div>';
        } else {
          // Localhost but still error (permission issue)
          instructionHTML = '<div style="text-align: left;">' +
            '<p>💻 <strong>Kamera tidak dapat diakses di PC ini</strong></p>' +
            '<hr>' +
            '<p><strong>🔍 Kemungkinan penyebab:</strong></p>' +
            '<ol style="line-height: 1.8;">' +
            '<li><strong>Izin kamera ditolak</strong><br>' +
            '→ Klik ikon <strong>🔒</strong> atau <strong>🎥</strong> di address bar (kiri atas)<br>' +
            '→ Pilih "Allow" atau "Izinkan" untuk kamera<br>' +
            '→ Refresh halaman (F5)</li>' +
            '<li><strong>Kamera digunakan aplikasi lain</strong><br>' +
            '→ Tutup Zoom, Skype, Teams, atau aplikasi video lainnya<br>' +
            '→ Refresh halaman</li>' +
            '<li><strong>Tidak ada kamera</strong><br>' +
            '→ Pastikan webcam terpasang dan driver terinstall<br>' +
            '→ Coba di Device Manager (Windows)</li>' +
            '<li><strong>Browser tidak support</strong><br>' +
            '→ Gunakan Chrome atau Firefox versi terbaru<br>' +
            '→ Update browser Anda</li>' +
            '</ol>' +
            '<hr>' +
            '<p><strong>💡 Solusi Cepat:</strong> Gunakan <strong>Input QR Manual</strong> 👇</p>' +
            '</div>';
        }

        Swal.fire({
          icon: 'warning',
          title: 'Kamera Tidak Dapat Diakses',
          html: instructionHTML,
          confirmButtonText: 'Mengerti',
          showCancelButton: true,
          cancelButtonText: '📝 Gunakan Input Manual',
          customClass: {
            htmlContainer: 'text-start'
          }
        }).then((result) => {
          if (result.isDismissed) {
            // User chose manual input
            $('#btnToggleManual').click();
          }
        });
      }, 1000);

      // For localhost (PC with permission granted), auto-retry with different method
      if (isLocalhost) {
        console.log('🔄 Localhost detected - will auto-retry with simpler method in 2s');
        setTimeout(() => {
          if (!isScanning && !isCameraInitializing) {
            console.log('🔄 Auto-retrying camera with PC-friendly config...');
            tryStartCameraForPC();
          }
        }, 2000);
      } else {
        console.log('💡 Click "Aktifkan Kamera" button to try alternative camera method');
      }
    });
  }

  /**
   * Fallback method for PC: try to start camera with minimal constraints
   */
  function tryStartCameraForPC() {
    // Prevent concurrent attempts
    if (isScanning || isCameraInitializing) {
      console.log('⚠️ Camera already active or initializing, skipping');
      return;
    }

    console.log('💻 tryStartCameraForPC called - Using PC-optimized config');
    isCameraInitializing = true;
    showStatus('Mencoba akses kamera PC...', 'info');

    // Create fresh Html5Qrcode instance
    if (!html5QrCode) {
      console.log('🔧 Creating fresh Html5Qrcode instance');
      try {
        html5QrCode = new Html5Qrcode("reader");
      } catch (e) {
        console.error('❌ Failed to create Html5Qrcode instance:', e);
        isCameraInitializing = false;
        showStatus('Gagal membuat instance kamera', 'error');
        $('#btnStartCamera').show();
        return;
      }
    }

    // Simpler config for PC webcam
    const config = {
      fps: 10,
      qrbox: {
        width: 250,
        height: 250
      }
    };

    // Method 1: Try without any constraints (let browser choose)
    console.log('🔹 Attempt 1: No constraints (auto-select camera)');
    Html5Qrcode.getCameras().then(devices => {
      if (devices && devices.length > 0) {
        console.log('✅ Found', devices.length, 'camera(s)');
        const firstCamera = devices[0];
        console.log('🎬 Starting first camera:', firstCamera.label || firstCamera.id);

        return html5QrCode.start(
          firstCamera.id,
          config,
          (decodedText) => {
            onScanSuccess(decodedText);
          },
          (error) => {
            /* ignore scan errors */
          }
        );
      } else {
        throw new Error('No cameras found');
      }
    }).then(() => {
      console.log('✅ Camera started successfully!');
      isScanning = true;
      isCameraInitializing = false;
      $('#cameraSelect').html('<option value="">Kamera Aktif</option>');
      $('#btnStopScanning').show();
      $('#btnStartCamera').hide();
      showStatus('Kamera aktif - Arahkan ke QR Code', 'success');
    }).catch(err => {
      console.error('❌ Method 1 failed:', err.message);
      // Method 2: Try with facingMode user (front camera / PC webcam default)
      console.log('🔹 Attempt 2: Using facingMode "user" (PC webcam)');

      html5QrCode.start({
          facingMode: "user"
        },
        config,
        (decodedText) => {
          onScanSuccess(decodedText);
        },
        (error) => {
          /* ignore */
        }
      ).then(() => {
        console.log('✅ Camera started with facingMode: user');
        isScanning = true;
        isCameraInitializing = false;
        $('#cameraSelect').html('<option value="">Webcam PC</option>');
        $('#btnStopScanning').show();
        $('#btnStartCamera').hide();
        showStatus('Kamera aktif - Arahkan ke QR Code', 'success');
      }).catch(err2 => {
        console.error('❌ Method 2 failed:', err2.message);
        // Method 3: Ultimate fallback - any video device
        console.log('🔹 Attempt 3: Requesting any video device');

        html5QrCode.start({
            video: true
          }, {
            fps: 10,
            qrbox: 250
          },
          (decodedText) => {
            onScanSuccess(decodedText);
          },
          (error) => {
            /* ignore */
          }
        ).then(() => {
          console.log('✅ Camera started with basic video constraint');
          isScanning = true;
          isCameraInitializing = false;
          $('#cameraSelect').html('<option value="">Kamera</option>');
          $('#btnStopScanning').show();
          $('#btnStartCamera').hide();
          showStatus('Kamera aktif - Arahkan ke QR Code', 'success');
        }).catch(err3 => {
          console.error('❌ All 3 methods failed:', err3.message);
          isCameraInitializing = false;

          Swal.fire({
            icon: 'error',
            title: 'Kamera Tidak Bisa Diakses',
            html: '<p><strong>Sudah dicoba 3 metode, semua gagal.</strong></p>' +
              '<hr>' +
              '<p><strong>Coba solusi ini:</strong></p>' +
              '<ol>' +
              '<li><strong>Refresh halaman</strong> (tekan F5)</li>' +
              '<li><strong>Restart browser</strong> (tutup semua tab)</li>' +
              '<li><strong>Cek Device Manager</strong> (Windows):<br>Pastikan webcam terdeteksi dan driver OK</li>' +
              '<li><strong>Tutup aplikasi lain</strong> yang pakai kamera:<br>Zoom, Teams, Skype, Discord</li>' +
              '</ol>' +
              '<hr>' +
              '<p><strong>Atau gunakan Input QR Manual</strong> 👇</p>',
            confirmButtonText: 'Coba Refresh',
            showCancelButton: true,
            cancelButtonText: '📝 Input Manual'
          }).then((result) => {
            if (result.isConfirmed) {
              location.reload();
            } else if (result.isDismissed) {
              $('#btnToggleManual').click();
            }
          });

          showStatus('Gagal akses kamera. Gunakan Input Manual.', 'error');
          $('#btnStartCamera').show();
        });
      });
    });
  }

  /**
   * Fallback method: try to start camera with facingMode (for mobile)
   */
  function tryStartWithFacingMode() {
    // Prevent concurrent attempts
    if (isScanning || isCameraInitializing) {
      console.log('⚠️ Camera already active or initializing, skipping fallback');
      return;
    }

    console.log('🔄 tryStartWithFacingMode called (Mobile mode)');
    isCameraInitializing = true;
    showStatus('Mencoba metode alternatif...', 'info');

    // Create fresh Html5Qrcode instance if needed
    if (!html5QrCode) {
      console.log('🔧 Creating fresh Html5Qrcode instance for fallback');
      try {
        html5QrCode = new Html5Qrcode("reader");
      } catch (e) {
        console.error('❌ Failed to create Html5Qrcode instance:', e);
        isCameraInitializing = false;
        showStatus('Gagal membuat instance kamera', 'error');
        return;
      }
    }

    const config = {
      fps: 10,
      qrbox: {
        width: 250,
        height: 250
      },
      aspectRatio: 1.0
    };

    // Try with environment (back camera) for mobile
    html5QrCode.start({
        facingMode: "environment"
      },
      config,
      (decodedText, decodedResult) => {
        onScanSuccess(decodedText);
      },
      (errorMessage) => {
        // Scanning error (ignore)
      }
    ).then(() => {
      console.log('✅ Camera started with facingMode: environment');
      isScanning = true;
      isCameraInitializing = false;
      $('#cameraSelect').html('<option value="">Kamera Belakang (Auto)</option>');
      $('#btnStopScanning').show();
      $('#btnStartCamera').hide();
      showStatus('Kamera aktif - Arahkan ke QR Code', 'success');
    }).catch(err => {
      console.error('❌ Fallback (environment) failed:', err);
      isCameraInitializing = false;
      showStatus('Kamera belakang gagal, mencoba kamera depan...', 'info');

      // Last resort: try user (front camera)
      html5QrCode.start({
          facingMode: "user"
        },
        config,
        (decodedText, decodedResult) => {
          onScanSuccess(decodedText);
        },
        (errorMessage) => {
          // Scanning error (ignore)
        }
      ).then(() => {
        console.log('✅ Camera started with facingMode: user');
        isScanning = true;
        isCameraInitializing = false;
        $('#cameraSelect').html('<option value="">Kamera Depan (Auto)</option>');
        $('#btnStopScanning').show();
        $('#btnStartCamera').hide();
        showStatus('Kamera aktif - Arahkan ke QR Code', 'success');
      }).catch(err => {
        console.error('❌ All camera methods failed:', err);
        isCameraInitializing = false;
        showStatus('Semua metode kamera gagal. Coba refresh halaman.', 'error');
        $('#btnStartCamera').show();
      });
    });
  }

  /**
   * Start camera with specific ID
   */
  function startCameraWithId(cameraId) {
    if (!cameraId) {
      console.error('No camera ID provided');
      showStatus('Error: ID kamera tidak valid', 'error');
      return;
    }

    console.log('Starting camera with ID:', cameraId);
    showStatus('Memulai kamera...', 'info');

    // Use simpler config for better compatibility
    const config = {
      fps: 10,
      qrbox: {
        width: 250,
        height: 250
      }
    };

    html5QrCode.start(
      cameraId,
      config,
      (decodedText, decodedResult) => {
        // QR Code detected
        onScanSuccess(decodedText);
      },
      (errorMessage) => {
        // Scanning error (ignore - ini normal saat scanning)
      }
    ).then(() => {
      console.log('✅ Camera started successfully with ID:', cameraId);
      isScanning = true;
      isCameraInitializing = false;
      $('#btnStopScanning').show();
      $('#btnStartCamera').hide();
      showStatus('Kamera aktif - Arahkan ke QR Code', 'success');
    }).catch(err => {
      console.error('❌ Error starting camera:', err);
      isCameraInitializing = false;
      showStatus('Gagal memulai kamera: ' + (err.message || err), 'error');
      $('#btnStartCamera').show();
    });
  }

  /**
   * Stop QR Code Scanner
   * Returns a Promise for proper async handling
   */
  function stopScanner() {
    return new Promise((resolve, reject) => {
      if (html5QrCode && isScanning) {
        console.log('⏹️ Stopping scanner...');
        html5QrCode.stop().then(() => {
          isScanning = false;
          isCameraInitializing = false;
          $('#btnStopScanning').hide();
          console.log('✅ Scanner stopped successfully');
          resolve();
        }).catch(err => {
          console.error('❌ Error stopping scanner:', err);
          // Even if stop fails, reset flags
          isScanning = false;
          isCameraInitializing = false;
          // Don't reject - allow continuation
          resolve();
        });
      } else {
        console.log('⚠️ Scanner not running, nothing to stop');
        isScanning = false;
        isCameraInitializing = false;
        resolve();
      }
    });
  }

  /**
   * Process Manual QR Code Input
   */
  function processManualQR() {
    const qrCode = $('#txtManualQR').val().trim();

    if (!qrCode) {
      Swal.fire({
        icon: 'warning',
        title: 'Input Kosong',
        text: 'Masukkan kode QR terlebih dahulu',
        confirmButtonText: 'OK'
      });
      $('#txtManualQR').focus();
      return;
    }

    console.log('Manual QR input:', qrCode);

    // Process as if scanned
    onScanSuccess(qrCode);

    // Clear input
    $('#txtManualQR').val('');
  }

  /**
   * Handle successful QR code scan
   */
  function onScanSuccess(qrCodeData) {
    // Stop scanner temporarily
    stopScanner();

    console.log('QR Code scanned:', qrCodeData);
    console.log('Kategori Absen:', kategoriAbsen);

    // Parse QR code - format: "QR-8371" or just "8371"
    let karyawanId = qrCodeData;
    if (qrCodeData.includes('-')) {
      karyawanId = qrCodeData.split('-')[1];
    }

    console.log('Karyawan QR Code:', karyawanId);

    // For all categories: fetch karyawan data and let fetchKaryawanAndProcess handle logic
    // No validation here - validation happens inside based on check-in/checkout state
    fetchKaryawanAndProcess(karyawanId);
  }

  /**
   * Fetch karyawan data and process — Hybrid Smart Detection
   *   0 active sessions → check-in with category picker
   *   1 active session  → auto checkout popup
   *   2+ active sessions → user picks which session to close
   */
  function fetchKaryawanAndProcess(karyawanId) {
    $.ajax({
      url: BASE_URL + 'Back_Karyawan/get_by_id/' + karyawanId,
      type: 'GET',
      dataType: 'json',
      success: function(response) {

        if (response.status && response.status === 'error') {
          Swal.fire('Error', response.message || 'Karyawan tidak ditemukan', 'error');
          setTimeout(() => startScanner(), 2000);
          return;
        }

        if (response && (response.karyawan_id || response.id)) {
          currentKaryawanId = response.karyawan_id || response.id;
          currentKaryawanData = response;

          // Populate hasilScan info
          var namaKaryawan = response.nama || response.nama_karyawan || '-';
          $('#namaKaryawan').text(namaKaryawan);
          $('#nikKaryawan').text(response.nip || response.nik || '-');
          $('#jabatanKaryawan').text(response.jabatan || response.jabatan_nama || '-');
          var _avatarSrc = (response.avatar && response.avatar !== '-') ?
            BASE_URL + 'uploads/avatar/' + response.avatar :
            BASE_URL + 'assets_back/images/users/avatar-1.jpg';
          $('#scanAvatar').attr('src', _avatarSrc);
          $('#labelPengganti').hide();
          $('#infoBackup').hide();

          // ── Hybrid Smart Detection ────────────────────────
          $.getJSON(BASE_URL + 'Back_Absen/api_check_absensi_today/' + currentKaryawanId)
            .done(function(res) {
              var unchecked = ((res.status === 'success' && res.data) ? res.data : [])
                .filter(function(r) {
                  return !r.jam_scan_pulang;
                });

              if (unchecked.length === 0) {
                // No active session → show check-in category picker
                _showCheckinPicker();
              } else if (unchecked.length === 1) {
                // Exactly 1 active → auto checkout
                showCheckoutConfirmation(unchecked[0].kategori_absen, unchecked[0].jam_scan_masuk);
              } else {
                // 2+ active sessions → let user choose
                _showMultiSessionCheckout(unchecked);
              }
            })
            .fail(function() {
              // Fallback → show check-in picker
              _showCheckinPicker();
            });

        } else {
          Swal.fire('Error', 'Data karyawan tidak lengkap', 'error');
          setTimeout(() => startScanner(), 2000);
        }
      },
      error: function(xhr, status, error) {
        console.error('AJAX Error:', xhr, status, error);
        Swal.fire('Error', 'Gagal mengambil data karyawan: ' + error, 'error');
        setTimeout(() => startScanner(), 2000);
      }
    });
  }

  /** Show hasilScan with category picker (check-in mode) */
  function _showCheckinPicker() {
    // Reset category selection so user must explicitly choose
    kategoriAbsen = null;
    ['btnKatRegular', 'btnKatBackup', 'btnKatLembur'].forEach(function(id) {
      var b = document.getElementById(id);
      if (b) b.classList.remove('active');
    });
    var inlineBackup = document.getElementById('inlineFormBackup');
    var inlineLembur = document.getElementById('inlineFormLembur');
    var confirmSection = document.getElementById('scanConfirmSection');
    var precheckBadge = document.getElementById('precheckBadge');
    if (inlineBackup) inlineBackup.style.display = 'none';
    if (inlineLembur) inlineLembur.style.display = 'none';
    if (confirmSection) confirmSection.style.display = 'none';
    if (precheckBadge) {
      precheckBadge.innerHTML = '';
      precheckBadge.style.display = 'none';
    }
    $('#scanKategoriPicker').show();
    $('#hasilScan').addClass('show');
    // Scroll bottom sheet to top so card is visible
    var sheet = document.getElementById('bottomSheet');
    if (sheet) sheet.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  }

  /** Show session selection popup when 2+ active sessions exist */
  function _showMultiSessionCheckout(sessions) {
    var _kd = currentKaryawanData || {};
    var _nama = _kd.nama || _kd.nama_karyawan || '-';
    var _jabatan = _kd.jabatan || _kd.jabatan_nama || '';
    var _avatarUrl = (_kd.avatar && _kd.avatar !== '-') ?
      BASE_URL + 'uploads/avatar/' + _kd.avatar :
      BASE_URL + 'assets_back/images/users/avatar-1.jpg';

    var btnsHtml = '';
    sessions.forEach(function(r) {
      var katLabel = r.kategori_absen === 'normal' ? 'Regular' :
        r.kategori_absen === 'backup' ? 'Backup' :
        r.kategori_absen === 'lembur' ? 'Overtime' : r.kategori_absen;
      var jamMasuk = r.jam_scan_masuk ? r.jam_scan_masuk.substring(11, 16) : '-';
      var bg = r.kategori_absen === 'normal' ? '#dcfce7' :
        r.kategori_absen === 'backup' ? '#fef9c3' : '#dbeafe';
      var txt = r.kategori_absen === 'normal' ? '#15803d' :
        r.kategori_absen === 'backup' ? '#92400e' : '#1d4ed8';
      btnsHtml +=
        '<button class="swal-session-btn" data-kat="' + r.kategori_absen + '" ' +
        'style="padding:10px 14px;border-radius:10px;border:none;cursor:pointer;font-weight:700;' +
        'background:' + bg + ';color:' + txt + ';width:100%;">' +
        katLabel + ' &mdash; Masuk ' + jamMasuk + '</button>';
    });

    Swal.fire({
      html: '<div style="display:flex;flex-direction:column;align-items:center;padding:4px 0 0;">' +
        '<img src="' + _avatarUrl + '" onerror="this.src=\'' + BASE_URL + 'assets_back/images/users/avatar-1.jpg\'" ' +
        'style="width:72px;height:72px;object-fit:cover;border-radius:50%;border:3px solid #e5e7eb;margin-bottom:8px;">' +
        '<div style="font-size:17px;font-weight:700;color:#1f2937;margin-bottom:2px;">' + _nama + '</div>' +
        '<div style="font-size:12px;color:#6b7280;margin-bottom:14px;">' + _jabatan + '</div>' +
        '<div style="font-size:12px;color:#374151;font-weight:600;margin-bottom:8px;">Ada beberapa sesi aktif. Checkout yang mana?</div>' +
        '<div style="display:flex;flex-direction:column;gap:8px;width:100%;">' + btnsHtml + '</div>' +
        '</div>',
      showConfirmButton: false,
      showCancelButton: true,
      cancelButtonText: 'Batal',
      padding: '20px 16px 24px',
      width: '340px',
      background: '#fff',
      didOpen: function() {
        document.querySelectorAll('.swal-session-btn').forEach(function(btn) {
          btn.addEventListener('click', function() {
            var kat = this.getAttribute('data-kat');
            Swal.close();
            processCheckout(kat);
          });
        });
      }
    }).then(function(result) {
      if (result.isDismissed) {
        currentKaryawanId = null;
        currentKaryawanData = null;
        $('#hasilScan').removeClass('show');
        startScanner();
      }
    });
  }

  /**
   * Process Absen (unified for all categories)
   */
  function prosesAbsen() {
    if (!currentKaryawanId) {
      Swal.fire('Error', 'Scan QR Code terlebih dahulu', 'warning');
      return;
    }
    // Prepare form data for masuk
    const formData = {
      karyawan_id: currentKaryawanId,
      kategori_absen: kategoriAbsen === 'regular' ? 'normal' : kategoriAbsen
    };

    if (kategoriAbsen === 'backup') {
      const karyawanYangDiganti = $('#selectBackupKaryawan').val();
      if (!karyawanYangDiganti) {
        Swal.fire('Peringatan', 'Pilih karyawan yang tidak masuk terlebih dahulu!', 'warning');
        $('#btnProses').prop('disabled', false).html('<i class="bx bx-check-circle"></i> Check-In');
        return;
      }
      formData.backup_untuk_karyawan_id = karyawanYangDiganti;
      formData.alasan_backup = 'Backup'; // Default alasan
    }

    if (kategoriAbsen === 'lembur') {
      const keterangan = $('#txtKeteranganLembur').val().trim();
      if (!keterangan) {
        Swal.fire('Peringatan', 'Isi keterangan lembur terlebih dahulu untuk check-in!', 'warning');
        $('#btnProses').prop('disabled', false).html('<i class="bx bx-check-circle"></i> Check-In');
        return;
      }
      formData.keterangan = keterangan;
    }

    $('#btnProses').prop('disabled', true).html('<i class="bx bx-loader bx-spin"></i> Processing...');

    // Check if there's already an absensi record today for this karyawan with same kategori
    $.getJSON(BASE_URL + 'Back_Absen/api_check_absensi_today/' + currentKaryawanId)
      .done(function(res) {
        if (res.status === 'success' && res.count > 0) {
          const _now = new Date();
          const today = _now.getFullYear() + '-' + String(_now.getMonth() + 1).padStart(2, '0') + '-' + String(_now.getDate()).padStart(2, '0'); // YYYY-MM-DD format (local timezone)

          // Filter records by current kategori AND tanggal hari ini (bukan dari shift kemarin)
          const kategoriToCheck = kategoriAbsen === 'regular' ? 'normal' : kategoriAbsen;
          const todayRecordsForKategori = res.data.filter(function(record) {
            const recordDate = record.tanggal || (record.jam_scan_masuk ? record.jam_scan_masuk.substring(0, 10) : '');
            return record.kategori_absen === kategoriToCheck && recordDate === today;
          });

          if (todayRecordsForKategori.length > 0) {
            const todayRecord = todayRecordsForKategori[0];

            // If they already scanned masuk but belum pulang for this kategori -> show checkout confirmation
            if (!todayRecord.jam_scan_pulang) {
              $('#btnProses').prop('disabled', false).html('<i class="bx bx-check-circle"></i> Check-In');
              showCheckoutConfirmation(kategoriToCheck, todayRecord.jam_scan_masuk);
              return; // done
            }

            // Already scanned pulang today for this kategori
            Swal.fire('Gagal', 'Karyawan sudah scan masuk dan pulang untuk kategori ' + kategoriAbsen.toUpperCase() + ' hari ini', 'error');
            $('#btnProses').prop('disabled', false).html('<i class="bx bx-check-circle"></i> Check-In');
            return;
          }
        }

        // No record today for this kategori -> proceed to scan masuk
        $.ajax({
          url: BASE_URL + 'Back_Absen/api_scan_masuk',
          type: 'POST',
          data: formData,
          dataType: 'json',
          success: function(response) {
            console.log('🎯 API Scan Masuk Response:', response);

            if (response.status === 'success') {
              var _kd2 = currentKaryawanData || {};
              var _av2 = (_kd2.avatar && _kd2.avatar !== '-') ? BASE_URL + 'uploads/avatar/' + _kd2.avatar : '';
              // jam_scan dari API berformat 'H:i:s' (08:30:00) atau datetime '2026-04-07 08:30:00'
              var _rawJam2 = response.jam_scan || '';
              var _jam2 = _rawJam2.length >= 16 ?
                _rawJam2.substring(11, 16) // datetime → ambil HH:MM
                :
                (_rawJam2.length >= 5 ?
                  _rawJam2.substring(0, 5) // 'H:i:s' → ambil HH:MM
                  :
                  new Date().toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit'
                  }));
              var _type2 = response.status_kehadiran === 'telat' ? 'checkin_late' : 'checkin_ok';
              var _telat2 = (response.status_kehadiran === 'telat' && response.keterlambatan) ? response.keterlambatan.durasi_formatted : '';
              showScanToast(_type2, {
                nama: _kd2.nama || _kd2.nama_karyawan || '-',
                jabatan: _kd2.jabatan || _kd2.jabatan_nama || '-',
                avatarUrl: _av2,
                jam: _jam2,
                telatFormatted: _telat2
              });
            } else {
              console.error('❌ API returned error:', response.message);
              if (response.require_checkout) {
                // Karyawan belum absen pulang — tampilkan popup konfirmasi checkout
                const tglLama = response.jam_masuk_lama ?
                  new Date(response.jam_masuk_lama).toLocaleString('id-ID', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                  }) : '';
                const kategoriLama = response.kategori_absen_lama || 'normal';
                const kategoriLabel = kategoriLama === 'normal' ? 'Regular' :
                  kategoriLama === 'backup' ? 'Backup' :
                  kategoriLama === 'lembur' ? 'Overtime' : kategoriLama;

                var _kd = currentKaryawanData || {};
                var _avatarUrl2 = (_kd.avatar && _kd.avatar !== '-') ?
                  BASE_URL + 'uploads/avatar/' + _kd.avatar :
                  BASE_URL + 'assets_back/images/users/avatar-1.jpg';
                var _nama2 = _kd.nama || _kd.nama_karyawan || '-';
                var _jabatan2 = _kd.jabatan || _kd.jabatan_nama || '-';
                var _nowInline = new Date();
                var _jamSekarang2 = _nowInline.toLocaleTimeString('id-ID', {
                  hour: '2-digit',
                  minute: '2-digit'
                });

                // Kategori label
                var _katLabelInline = kategoriLama === 'normal' ? 'REGULAR' :
                  kategoriLama === 'backup' ? 'BACKUP' :
                  kategoriLama === 'lembur' ? 'OVERTIME' : (kategoriLama || '').toUpperCase();

                // Durasi kerja
                var durasiHtmlInline = '';
                if (response.jam_masuk_lama) {
                  var _masukInline = new Date(response.jam_masuk_lama);
                  var diffMsInline = _nowInline - _masukInline;
                  if (diffMsInline > 0) {
                    var diffMinInline = Math.floor(diffMsInline / 60000);
                    var jamKerjaInline = Math.floor(diffMinInline / 60);
                    var menitKerjaInline = diffMinInline % 60;
                    var durasiTextInline = (jamKerjaInline > 0 ? jamKerjaInline + ' JAM ' : '') + menitKerjaInline + ' MENIT';
                    durasiHtmlInline = '<div style="font-size:11px;font-weight:700;letter-spacing:.5px;margin-top:7px;opacity:.9;">TOTAL JAM KERJA : ' + durasiTextInline + '</div>';
                  }
                }

                var badgeHtml2 =
                  '<div style="background:#0891b2;color:#fff;border-radius:8px 8px 0 0;padding:12px 12px 10px;text-align:center;">' +
                  '<div style="font-size:15px;font-weight:800;letter-spacing:1px;">CHECK-OUT &nbsp;&bull;&nbsp; ' + _katLabelInline + '</div>' +
                  '</div>' +
                  '<div style="background:#0e7490;color:#fff;border-radius:0 0 8px 8px;padding:8px 12px 14px;text-align:center;">' +
                  '<div style="font-size:10px;font-weight:700;opacity:.85;letter-spacing:1px;">JAM PULANG</div>' +
                  '<div style="font-size:22px;font-weight:800;letter-spacing:2px;">' + _jamSekarang2 + '</div>' +
                  durasiHtmlInline +
                  '</div>';

                var cardHtml2 =
                  '<div style="display:flex;flex-direction:column;align-items:center;padding:8px 4px 0;">' +
                  '<img src="' + _avatarUrl2 + '" ' +
                  'onerror="this.src=\'' + BASE_URL + 'assets_back/images/users/avatar-1.jpg\'" ' +
                  'style="width:90px;height:90px;object-fit:cover;border-radius:50%;border:3px solid #e5e7eb;margin-bottom:10px;">' +
                  '<div style="font-size:18px;font-weight:700;color:#1f2937;margin-bottom:2px;">' + _nama2 + '</div>' +
                  '<div style="font-size:13px;color:#6b7280;margin-bottom:8px;">' + _jabatan2 + '</div>' +
                  (tglLama ? '<div style="font-size:11px;color:#ef4444;font-weight:600;margin-bottom:12px;">Masuk sebelumnya: ' + tglLama + ' (' + kategoriLabel + ')</div>' : '') +
                  badgeHtml2 +
                  '</div>';

                Swal.fire({
                  html: cardHtml2,
                  showConfirmButton: true,
                  confirmButtonText: '<i class="bx bx-log-out"></i>&nbsp; CHECK-OUT Sekarang',
                  confirmButtonColor: '#0891b2',
                  showCancelButton: true,
                  cancelButtonText: 'Batal',
                  padding: '20px 16px 24px',
                  width: '340px',
                  background: '#fff',
                  customClass: {
                    popup: 'scan-result-card'
                  }
                }).then(function(result) {
                  if (result.isConfirmed) {
                    processCheckout(kategoriLama);
                  } else {
                    currentKaryawanId = null;
                    currentKaryawanData = null;
                    $('#hasilScan').removeClass('show');
                    startScanner();
                  }
                });
              } else if (typeof Swal !== 'undefined') {
                Swal.fire('Gagal', response.message || 'Terjadi kesalahan', 'error');
              } else {
                alert('Gagal: ' + (response.message || 'Terjadi kesalahan'));
              }
              $('#btnProses').prop('disabled', false).html('<i class="bx bx-check-circle"></i> Check-In');
            }
          },
          error: function(xhr, status, error) {
            console.error('Error:', error);
            Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            $('#btnProses').prop('disabled', false).html('<i class="bx bx-check-circle"></i> Check-In');
          }
        });
      })
      .fail(function() {
        Swal.fire('Error', 'Gagal memeriksa status absensi hari ini', 'error');
        $('#btnProses').prop('disabled', false).html('<i class="bx bx-check-circle"></i> Check-In');
      });
  }

  /**
   * Load list of karyawan for backup dropdown
   */
  function loadKaryawanList() {
    console.log('🔄 Loading karyawan list...');
    console.log('BASE_URL:', BASE_URL);

    // Ensure BASE_URL ends with /
    const baseUrl = BASE_URL.endsWith('/') ? BASE_URL : BASE_URL + '/';
    const apiUrl = baseUrl + 'Back_Karyawan/get_all';

    console.log('API URL:', apiUrl);

    $.ajax({
      url: apiUrl,
      type: 'GET',
      dataType: 'json',
      timeout: 10000, // 10 second timeout
      success: function(response) {
        console.log('✅ Karyawan List Response:', response);
        console.log('Response type:', typeof response, 'Is Array:', Array.isArray(response));

        const select = $('#selectBackupKaryawan');
        select.empty();
        select.append('<option value="">-- Pilih Karyawan yang Tidak Masuk --</option>');

        if (Array.isArray(response) && response.length > 0) {
          console.log('📝 Adding', response.length, 'karyawan to dropdown');
          response.forEach(function(karyawan) {
            const id = karyawan.karyawan_id || karyawan.id;
            const nama = karyawan.nama_karyawan || karyawan.nama || 'Unknown';
            const nik = karyawan.nik || karyawan.nip || '';

            select.append(`<option value="${id}">${nama} ${nik ? '(' + nik + ')' : ''}</option>`);
            console.log('  - Added:', nama, nik);
          });
          console.log('✅ Dropdown populated successfully!');
        } else if (Array.isArray(response) && response.length === 0) {
          console.warn('⚠️ Response is empty array!');
          select.append('<option value="">Tidak ada data karyawan</option>');
        } else {
          console.error('❌ Response is not an array!', response);
          select.append('<option value="">Format data tidak valid</option>');
        }
      },
      error: function(xhr, status, error) {
        console.error('❌ Failed to load karyawan list:');
        console.error('  URL:', apiUrl);
        console.error('  Status:', status);
        console.error('  Error:', error);
        console.error('  XHR Status:', xhr.status);
        console.error('  Response Text:', xhr.responseText);

        const select = $('#selectBackupKaryawan');
        select.empty();

        let errorMsg = 'Error: Gagal memuat data';

        if (xhr.status === 404) {
          errorMsg = 'Error 404: API tidak ditemukan';
          console.error('💡 Possible solutions:');
          console.error('   1. Check if Back_Karyawan controller exists');
          console.error('   2. Check if get_all() method exists');
          console.error('   3. Check .htaccess rewrite rules');
        } else if (xhr.status === 500) {
          errorMsg = 'Error 500: Server error';
          console.error('💡 Check PHP error logs');
        } else if (xhr.status === 0) {
          errorMsg = 'Error: Tidak dapat terhubung';
          console.error('💡 Possible solutions:');
          console.error('   1. Check if server is running');
          console.error('   2. Check CORS settings');
          console.error('   3. Check network connection');
        }

        select.append(`<option value="">${errorMsg}</option>`);

        // Show alert to user
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: 'error',
            title: 'Gagal Memuat Data',
            html: `<div style="text-align: left;">
              <p><strong>URL:</strong> ${apiUrl}</p>
              <p><strong>Status:</strong> ${xhr.status} ${status}</p>
              <p><strong>Error:</strong> ${error}</p>
              <hr>
              <p style="font-size: 13px;">Buka Console untuk detail lebih lanjut</p>
            </div>`,
            confirmButtonText: 'OK'
          });
        } else {
          alert('Error: Gagal memuat daftar karyawan\n\nStatus: ' + xhr.status + '\nURL: ' + apiUrl);
        }
      }
    });
  }

  /**
   * Reset form after successful scan
   */
  function resetForm() {
    currentKaryawanId = null;
    currentKaryawanData = null;
    kategoriAbsen = null;
    backupData = {
      karyawanYangDiganti: null,
      namaYangDiganti: null
    };

    $('#hasilScan').removeClass('show');

    // Reset category picker
    ['btnKatRegular', 'btnKatBackup', 'btnKatLembur'].forEach(function(id) {
      var b = document.getElementById(id);
      if (b) b.classList.remove('active');
    });
    $('#inlineFormBackup').hide();
    $('#inlineFormLembur').hide();
    $('#scanConfirmSection').hide();
    $('#scanKategoriPicker').show();

    $('#selectBackupKaryawan').val('');
    $('#txtKeteranganLembur').val('');

    $('#btnProses').prop('disabled', false).html('<i class="bx bx-check-circle"></i> Konfirmasi Check-In');
  }

  /**
   * Proses Pulang via tombol manual
   */
  function prosesPulangManual() {
    if (!currentKaryawanId) {
      Swal.fire('Info', 'Scan QR Code terlebih dahulu untuk memilih karyawan.', 'info');
      return;
    }

    $('#btnProsesPulang').prop('disabled', true).html('<i class="bx bx-loader bx-spin"></i> Processing...');

    // Cek absensi hari ini (termasuk shift malam yang belum check-out)
    $.getJSON(BASE_URL + 'Back_Absen/api_check_absensi_today/' + currentKaryawanId)
      .done(function(res) {
        if (res.status === 'success' && res.count > 0) {
          // Find all records that haven't checked out yet (termasuk dari hari sebelumnya untuk night shift)
          const uncheckedOutRecords = res.data.filter(function(record) {
            return !record.jam_scan_pulang;
          });

          if (uncheckedOutRecords.length === 0) {
            Swal.fire('Info', 'Semua absensi sudah check-out', 'info');
            $('#btnProsesPulang').prop('disabled', false).html('<i class="bx bx-log-out"></i> Absen Pulang');
            return;
          }

          // If multiple unchecked records, let user choose
          if (uncheckedOutRecords.length > 1) {
            let optionsHtml = '<select id="selectKategoriCheckout" class="swal2-select" style="display:block;">';
            uncheckedOutRecords.forEach(function(record) {
              const kategoriLabel = record.kategori_absen === 'normal' ? 'Regular' :
                record.kategori_absen === 'backup' ? 'Backup' :
                record.kategori_absen === 'lembur' ? 'Overtime' : record.kategori_absen;
              const jamMasuk = record.jam_scan_masuk ? record.jam_scan_masuk.substring(11, 16) : '-';
              const tanggalRecord = record.tanggal || record.jam_scan_masuk.substring(0, 10);
              const _nowOpt = new Date();
              const tanggalSekarang = _nowOpt.getFullYear() + '-' + String(_nowOpt.getMonth() + 1).padStart(2, '0') + '-' + String(_nowOpt.getDate()).padStart(2, '0');
              const isNightShift = tanggalRecord !== tanggalSekarang;
              const labelTanggal = isNightShift ? ' [' + tanggalRecord + ']' : '';
              optionsHtml += '<option value="' + record.kategori_absen + '">' + kategoriLabel + ' (Masuk: ' + jamMasuk + labelTanggal + ')</option>';
            });
            optionsHtml += '</select>';

            Swal.fire({
              title: 'Pilih Kategori Check-Out',
              html: '<p>Ada beberapa absensi yang belum check-out. Pilih kategori:</p>' + optionsHtml,
              icon: 'question',
              showCancelButton: true,
              confirmButtonText: 'Check-Out',
              cancelButtonText: 'Batal',
              preConfirm: () => {
                return document.getElementById('selectKategoriCheckout').value;
              }
            }).then((result) => {
              if (result.isConfirmed) {
                processCheckout(result.value);
              } else {
                $('#btnProsesPulang').prop('disabled', false).html('<i class="bx bx-log-out"></i> Absen Pulang');
              }
            });
          } else {
            // Only one unchecked record, checkout directly
            const todayRecord = uncheckedOutRecords[0];
            const kategoriLabel = todayRecord.kategori_absen === 'normal' ? 'Regular' :
              todayRecord.kategori_absen === 'backup' ? 'Backup' :
              todayRecord.kategori_absen === 'lembur' ? 'Overtime' : todayRecord.kategori_absen;
            const jamMasuk = todayRecord.jam_scan_masuk ? todayRecord.jam_scan_masuk.substring(11, 16) : '-';
            const tanggalRecord = todayRecord.tanggal || todayRecord.jam_scan_masuk.substring(0, 10);
            const _nowSingle = new Date();
            const tanggalSekarang = _nowSingle.getFullYear() + '-' + String(_nowSingle.getMonth() + 1).padStart(2, '0') + '-' + String(_nowSingle.getDate()).padStart(2, '0');
            const isNightShift = tanggalRecord !== tanggalSekarang;
            const infoNightShift = isNightShift ? '<p style="color:#ff9800;"><strong>🌙 Shift Malam</strong><br>Masuk: ' + tanggalRecord + ' ' + jamMasuk + '</p>' : '';

            Swal.fire({
              title: 'Konfirmasi Check-Out',
              html: '<p>Check-out untuk kategori <strong>' + kategoriLabel + '</strong>?</p>' +
                (isNightShift ? infoNightShift : '<p>Jam Masuk: <strong>' + jamMasuk + '</strong></p>'),
              icon: 'question',
              showCancelButton: true,
              confirmButtonText: 'Ya, Check-Out',
              cancelButtonText: 'Batal'
            }).then((result) => {
              if (result.isConfirmed) {
                processCheckout(todayRecord.kategori_absen);
              } else {
                $('#btnProsesPulang').prop('disabled', false).html('<i class="bx bx-log-out"></i> Absen Pulang');
              }
            });
          }
        } else {
          Swal.fire('Info', 'Belum ada absensi masuk yang aktif. Gunakan Check-In untuk scan masuk terlebih dahulu.', 'info');
          $('#btnProsesPulang').prop('disabled', false).html('<i class="bx bx-log-out"></i> Absen Pulang');
        }
      })
      .fail(function() {
        Swal.fire('Error', 'Gagal memeriksa status absensi hari ini', 'error');
        $('#btnProsesPulang').prop('disabled', false).html('<i class="bx bx-log-out"></i> Absen Pulang');
      });
  }

  // Helper function to process checkout
  function processCheckout(kategoriAbsen) {
    $.post(BASE_URL + 'Back_Absen/api_scan_pulang', {
      karyawan_id: currentKaryawanId,
      kategori_absen: kategoriAbsen
    }, function(resp) {
      if (resp.status === 'success') {
        var _kd3 = currentKaryawanData || (resp.karyawan ? resp.karyawan : {});
        var _av3 = (_kd3.avatar && _kd3.avatar !== '-') ? BASE_URL + 'uploads/avatar/' + _kd3.avatar : '';
        var _jam3 = resp.jam_scan ? resp.jam_scan.substring(0, 5) : new Date().toLocaleTimeString('id-ID', {
          hour: '2-digit',
          minute: '2-digit'
        });
        showScanToast('checkout', {
          nama: _kd3.nama || _kd3.nama_karyawan || '-',
          jabatan: _kd3.jabatan || _kd3.jabatan_nama || '-',
          avatarUrl: _av3,
          jam: _jam3
        });
      } else {
        Swal.fire('Gagal', resp.message || 'Gagal check-out', 'error');
        $('#btnProsesPulang').prop('disabled', false).html('<i class="bx bx-log-out"></i> Absen Pulang');
      }
    }, 'json').fail(function() {
      Swal.fire('Error', 'Gagal memproses check-out', 'error');
      $('#btnProsesPulang').prop('disabled', false).html('<i class="bx bx-log-out"></i> Absen Pulang');
    });
  }

  /**
   * Load karyawan list for any dropdown (reusable function)
   */
  function loadKaryawanListForDropdown(selectId, apiOverride) {
    console.log('🔄 Loading karyawan list for dropdown:', selectId);

    const baseUrl = BASE_URL.endsWith('/') ? BASE_URL : BASE_URL + '/';
    const apiUrl = apiOverride || (baseUrl + 'Back_Karyawan/get_all');

    $.ajax({
      url: apiUrl,
      type: 'GET',
      dataType: 'json',
      timeout: 10000,
      success: function(response) {
        console.log('✅ Karyawan List Response:', response);

        const select = $('#' + selectId);
        select.empty();
        select.append('<option value="">-- Pilih Karyawan --</option>');

        if (Array.isArray(response) && response.length > 0) {
          // Sort karyawan by name alphabetically (A-Z)
          response.sort(function(a, b) {
            const namaA = (a.nama_karyawan || a.nama || '').toUpperCase();
            const namaB = (b.nama_karyawan || b.nama || '').toUpperCase();
            if (namaA < namaB) return -1;
            if (namaA > namaB) return 1;
            return 0;
          });

          response.forEach(function(karyawan) {
            const id = karyawan.karyawan_id || karyawan.id;
            const nama = karyawan.nama_karyawan || karyawan.nama || 'Unknown';
            const nik = karyawan.nik || karyawan.nip || '';

            select.append(`<option value="${id}">${nama} ${nik ? nik : ''}</option>`);
          });
          console.log('✅ Dropdown populated successfully!');

          // Initialize Select2 for this dropdown
          console.log('🎯 Initializing Select2 for:', selectId);
          if (typeof $.fn.select2 !== 'undefined') {
            select.select2({
              width: '100%',
              placeholder: '-- Pilih Karyawan --',
              allowClear: true,
              dropdownAutoWidth: false,
              language: {
                noResults: function() {
                  return 'Tidak ditemukan';
                },
                searching: function() {
                  return 'Mencari...';
                }
              }
            });
            console.log('✅ Select2 initialized for:', selectId);
          } else {
            console.error('❌ Select2 library not loaded! Cannot initialize dropdown search.');
          }
        } else {
          select.append('<option value="">Tidak ada data karyawan</option>');
        }
      },
      error: function(xhr, status, error) {
        console.error('❌ Failed to load karyawan list:', error);
        const select = $('#' + selectId);
        select.empty();
        select.append('<option value="">Error: Gagal memuat data</option>');
      }
    });
  }

  /**
   * Filter Karyawan Pengganti (exclude selected cuti karyawan)
   */
  function filterKaryawanPengganti(excludeKaryawanId) {
    console.log('🔄 Loading karyawan pengganti list (excluding ID:', excludeKaryawanId, ')');

    const baseUrl = BASE_URL.endsWith('/') ? BASE_URL : BASE_URL + '/';
    const apiUrl = baseUrl + 'Back_Karyawan/get_all';

    $.ajax({
      url: apiUrl,
      type: 'GET',
      dataType: 'json',
      timeout: 10000,
      success: function(response) {
        console.log('✅ Karyawan List Response:', response);

        const select = $('#selectKaryawanPengganti');
        select.empty();
        select.append('<option value="">-- Pilih Karyawan Pengganti (Opsional) --</option>');

        if (Array.isArray(response) && response.length > 0) {
          // Sort karyawan by name alphabetically (A-Z)
          response.sort(function(a, b) {
            const namaA = (a.nama_karyawan || a.nama || '').toUpperCase();
            const namaB = (b.nama_karyawan || b.nama || '').toUpperCase();
            if (namaA < namaB) return -1;
            if (namaA > namaB) return 1;
            return 0;
          });

          response.forEach(function(karyawan) {
            const id = karyawan.karyawan_id || karyawan.id;
            const nama = karyawan.nama_karyawan || karyawan.nama || 'Unknown';
            const nik = karyawan.nik || karyawan.nip || '';

            // Exclude the selected cuti karyawan
            if (id != excludeKaryawanId) {
              select.append(`<option value="${id}">${nama} ${nik ? nik : ''}</option>`);
            }
          });
          console.log('✅ Karyawan Pengganti dropdown populated (excluding ID:', excludeKaryawanId, ')');

          // Re-initialize Select2 for this dropdown
          if (typeof $.fn.select2 !== 'undefined') {
            // Destroy old Select2 if exists
            if (select.hasClass("select2-hidden-accessible")) {
              select.select2('destroy');
            }

            // Initialize new Select2
            select.select2({
              width: '100%',
              placeholder: '-- Pilih Karyawan Pengganti (Opsional) --',
              allowClear: true,
              dropdownParent: $('#formCuti'),
              language: {
                noResults: function() {
                  return 'Tidak ditemukan';
                },
                searching: function() {
                  return 'Mencari...';
                }
              }
            });
            console.log('✅ Select2 re-initialized for karyawan pengganti');
          }
        } else {
          select.append('<option value="">Tidak ada data karyawan</option>');
        }
      },
      error: function(xhr, status, error) {
        console.error('❌ Failed to load karyawan pengganti list:', error);
        const select = $('#selectKaryawanPengganti');
        select.empty();
        select.append('<option value="">Error: Gagal memuat data</option>');
      }
    });
  }

  /**
   * Note: saveBackup() function removed
   * Backup now uses QR scan flow:
   * 1. User selects karyawan yang tidak masuk (dropdown)
   * 2. User enters alasan backup (textarea)
   * 3. User scans QR of karyawan pengganti (camera)
   * 4. onScanSuccess validates and stores data
   * 5. prosesAbsen saves to database via api_scan_masuk
   */

  /**
   * Note: saveLembur() function removed
   * Lembur now uses QR scan flow:
   * 1. User enters keterangan lembur (textarea)
   * 2. User scans QR of karyawan (camera)
   * 3. onScanSuccess validates keterangan
   * 4. prosesAbsen saves to database via api_scan_masuk with kategori='lembur'
   */

  /**
   * Save Ijin Data
   */
  function saveIjin() {
    const karyawanId = $('#selectIjinKaryawan').val();
    const alasan = $('#txtAlasanIjin').val();

    // Validation
    if (!karyawanId) {
      Swal.fire('Validasi', 'Pilih karyawan terlebih dahulu', 'warning');
      return;
    }

    if (!alasan || alasan.trim() === '') {
      Swal.fire('Validasi', 'Masukkan alasan ijin', 'warning');
      return;
    }

    const $btn = $('#btnSaveIjin');
    $btn.prop('disabled', true).html('<i class="bx bx-loader bx-spin"></i> Menyimpan...');

    $.ajax({
      url: BASE_URL + 'Back_Absen/api_save_ijin',
      type: 'POST',
      data: {
        karyawan_id: karyawanId,
        alasan: alasan
      },
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success') {
          Swal.fire('Berhasil', response.message || 'Data ijin berhasil disimpan', 'success').then(() => {
            // Reset form
            $('#selectIjinKaryawan').val('');
            $('#txtAlasanIjin').val('');
            $btn.prop('disabled', false).html('<i class="bx bx-save"></i> Simpan Data Ijin');
          });
        } else {
          Swal.fire('Gagal', response.message || 'Gagal menyimpan data ijin', 'error');
          $btn.prop('disabled', false).html('<i class="bx bx-save"></i> Simpan Data Ijin');
        }
      },
      error: function(xhr, status, error) {
        console.error('Error saving ijin:', error);
        Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
        $btn.prop('disabled', false).html('<i class="bx bx-save"></i> Simpan Data Ijin');
      }
    });
  }

  /**
   * Save Sakit Data
   */
  function saveSakit() {
    const karyawanId = $('#selectSakitKaryawan').val();
    const keterangan = $('#txtKeteranganSakit').val();

    // Validation
    if (!karyawanId) {
      Swal.fire('Validasi', 'Pilih karyawan terlebih dahulu', 'warning');
      return;
    }

    if (!keterangan || keterangan.trim() === '') {
      Swal.fire('Validasi', 'Masukkan keterangan sakit', 'warning');
      return;
    }

    const $btn = $('#btnSaveSakit');
    $btn.prop('disabled', true).html('<i class="bx bx-loader bx-spin"></i> Menyimpan...');

    $.ajax({
      url: BASE_URL + 'Back_Absen/api_save_sakit',
      type: 'POST',
      data: {
        karyawan_id: karyawanId,
        keterangan: keterangan
      },
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success') {
          Swal.fire('Berhasil', response.message || 'Data sakit berhasil disimpan', 'success').then(() => {
            // Reset form
            $('#selectSakitKaryawan').val('');
            $('#txtKeteranganSakit').val('');
            $btn.prop('disabled', false).html('<i class="bx bx-save"></i> Simpan Data Sakit');
          });
        } else {
          Swal.fire('Gagal', response.message || 'Gagal menyimpan data sakit', 'error');
          $btn.prop('disabled', false).html('<i class="bx bx-save"></i> Simpan Data Sakit');
        }
      },
      error: function(xhr, status, error) {
        console.error('Error saving sakit:', error);
        Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
        $btn.prop('disabled', false).html('<i class="bx bx-save"></i> Simpan Data Sakit');
      }
    });
  }

  /**
   * Load Sisa Hak Cuti Karyawan
   */
  function loadSisaHakCuti(karyawanId, namaKaryawan) {
    console.log('Loading sisa hak cuti for:', karyawanId);

    $.ajax({
      url: BASE_URL + 'Back_Absen/api_get_sisa_cuti',
      type: 'GET',
      data: {
        karyawan_id: karyawanId,
        tahun: new Date().getFullYear()
      },
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success') {
          const data = response.data;
          console.log('Sisa hak cuti loaded:', data);

          // Update display (tahunan + sakit)
          $('#namaKaryawanCuti').text('(' + namaKaryawan + ')');
          $('#hakCutiTahunan').text(data.hak_cuti_tahunan);
          $('#hakCutiSakit').text(data.hak_cuti_sakit || 0);
          $('#totalCutiBersama').text(data.total_cuti_bersama);
          $('#cutiTerpakai').text(data.cuti_terpakai);
          $('#cutiSakitTerpakai').text(data.cuti_sakit_terpakai || 0);
          $('#sisaCuti').text(data.sisa_cuti);
          $('#sisaCutiSakit').text(data.sisa_cuti_sakit);

          // Show or hide pending row
          if (data.cuti_pending > 0) {
            $('#cutiPending').text(data.cuti_pending);
            $('#rowCutiPending').show();
          } else {
            $('#rowCutiPending').hide();
          }

          if (data.cuti_pending_sakit > 0) {
            $('#cutiPendingSakit').text(data.cuti_pending_sakit);
            $('#rowCutiPendingSakit').show();
          } else {
            $('#rowCutiPendingSakit').hide();
          }

          // Color code sisa cuti
          const $sisaCuti = $('#sisaCuti');
          if (data.sisa_cuti <= 0) {
            $sisaCuti.css('color', '#dc3545'); // Red
          } else if (data.sisa_cuti <= 3) {
            $sisaCuti.css('color', '#ffc107'); // Yellow
          } else {
            $sisaCuti.css('color', '#28a745'); // Green
          }

          const $sisaCutiSakit = $('#sisaCutiSakit');
          if ((data.sisa_cuti_sakit || 0) <= 0) {
            $sisaCutiSakit.css('color', '#dc3545');
          } else if ((data.sisa_cuti_sakit || 0) <= 3) {
            $sisaCutiSakit.css('color', '#ffc107');
          } else {
            $sisaCutiSakit.css('color', '#28a745');
          }

          // Show container
          $('#infoCutiContainer').slideDown();
          $('#btnRefreshCuti').html('<i class="bx bx-refresh"></i>');

          // Recalculate if dates are already selected
          calculateCutiDays();

          // Also update highlight based on currently selected jenis cuti
          const currentJenis = $('#selectJenisCuti').val();
          highlightCutiInfo(currentJenis);
        } else {
          console.error('Failed to load sisa hak cuti:', response.message);
          Swal.fire('Error', response.message || 'Gagal memuat data hak cuti', 'error');
        }
      },
      error: function(xhr, status, error) {
        console.error('Error loading sisa hak cuti:', error);
        Swal.fire('Error', 'Terjadi kesalahan saat memuat data hak cuti', 'error');
      }
    });
  }

  /**
   * Calculate Cuti Days and Check Availability
   */
  function calculateCutiDays() {
    const tanggalMulai = $('#txtTanggalMulaiCuti').val();
    const tanggalSelesai = $('#txtTanggalSelesaiCuti').val();

    if (!tanggalMulai || !tanggalSelesai) {
      $('#txtJumlahHariCuti').hide();
      return;
    }

    // Calculate days
    const start = new Date(tanggalMulai);
    const end = new Date(tanggalSelesai);

    if (end < start) {
      $('#txtJumlahHariCuti').hide();
      return;
    }

    const diffTime = Math.abs(end - start);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

    // Show jumlah hari
    $('#jumlahHariText').text(diffDays);
    $('#txtJumlahHariCuti').slideDown();

    // Check availability if karyawan selected
    const karyawanId = $('#selectCutiKaryawan').val();
    if (karyawanId) {
      const jenisCutiSelected = $('#selectJenisCuti').val() || 'tahunan';
      // choose appropriate sisa value based on jenis
      const sisaCuti = jenisCutiSelected === 'sakit' ? (parseInt($('#sisaCutiSakit').text()) || 0) : (parseInt($('#sisaCuti').text()) || 0);

      if (diffDays > sisaCuti) {
        // Show warning
        const $jumlahHariText = $('#jumlahHariText');
        $jumlahHariText.css('color', '#dc3545');
        $jumlahHariText.css('font-weight', 'bold');
        $('#txtJumlahHariCuti').css('color', '#dc3545');
        $('#txtJumlahHariCuti').html(
          '<i class="bx bx-error-circle"></i> <strong>' + diffDays + ' hari diminta</strong> ' +
          '(Sisa cuti hanya ' + sisaCuti + ' hari) ⚠️'
        );
      } else if (diffDays === sisaCuti) {
        // Exactly matches - show info
        const $jumlahHariText = $('#jumlahHariText');
        $jumlahHariText.css('color', '#ffc107');
        $jumlahHariText.css('font-weight', 'bold');
        $('#txtJumlahHariCuti').css('color', '#ffc107');
        $('#txtJumlahHariCuti').html(
          '<i class="bx bx-info-circle"></i> <span id="jumlahHariText">' + diffDays + '</span> hari ' +
          '(Semua sisa cuti akan terpakai) ℹ️'
        );
      } else {
        // OK - show normal
        const $jumlahHariText = $('#jumlahHariText');
        $jumlahHariText.css('color', '#28a745');
        $jumlahHariText.css('font-weight', 'normal');
        $('#txtJumlahHariCuti').css('color', '#6c757d');
        $('#txtJumlahHariCuti').html(
          '<i class="bx bx-calendar"></i> <span id="jumlahHariText">' + diffDays + '</span> hari cuti ' +
          '(Sisa setelahnya: ' + (sisaCuti - diffDays) + ' hari) ✓'
        );
      }
    }
  }

  // Highlight the info panel rows based on selected jenis cuti
  function highlightCutiInfo(jenis) {
    // Reset styles
    $('#hakCutiTahunan').closest('tr').css({
      'background': '',
      'font-weight': ''
    });
    $('#sisaCuti').closest('tr').css({
      'background': '',
      'font-weight': ''
    });
    $('#hakCutiSakit').closest('tr').css({
      'background': '',
      'font-weight': ''
    });
    $('#sisaCutiSakit').closest('tr').css({
      'background': '',
      'font-weight': ''
    });

    if (jenis === 'sakit') {
      $('#hakCutiSakit').closest('tr').css({
        'background': '#fff7f8',
        'font-weight': '700'
      });
      $('#sisaCutiSakit').closest('tr').css({
        'background': '#fff7f8',
        'font-weight': '700'
      });
    } else {
      // default to tahunan
      $('#hakCutiTahunan').closest('tr').css({
        'background': '#f3fff6',
        'font-weight': '700'
      });
      $('#sisaCuti').closest('tr').css({
        'background': '#f3fff6',
        'font-weight': '700'
      });
    }
  }

  /**
   * Save Cuti Data
   */
  function saveCuti() {
    const karyawanId = $('#selectCutiKaryawan').val();
    const tanggalMulai = $('#txtTanggalMulaiCuti').val();
    const tanggalSelesai = $('#txtTanggalSelesaiCuti').val();
    const jenisCuti = $('#selectJenisCuti').val();
    const keterangan = $('#txtKeteranganCuti').val();
    const karyawanPenggantiId = $('#selectKaryawanPengganti').val(); // Added: Karyawan Pengganti

    // Validation
    if (!karyawanId) {
      Swal.fire('Validasi', 'Pilih karyawan terlebih dahulu', 'warning');
      return;
    }

    if (!tanggalMulai) {
      Swal.fire('Validasi', 'Masukkan tanggal mulai cuti', 'warning');
      return;
    }

    if (!tanggalSelesai) {
      Swal.fire('Validasi', 'Masukkan tanggal selesai cuti', 'warning');
      return;
    }

    if (!jenisCuti) {
      Swal.fire('Validasi', 'Pilih jenis cuti terlebih dahulu', 'warning');
      return;
    }

    if (!keterangan || keterangan.trim() === '') {
      Swal.fire('Validasi', 'Masukkan keterangan/alasan cuti', 'warning');
      return;
    }

    // Check if end date is after start date
    if (new Date(tanggalSelesai) < new Date(tanggalMulai)) {
      Swal.fire('Validasi', 'Tanggal selesai harus setelah tanggal mulai', 'warning');
      return;
    }

    const $btn = $('#btnSaveCuti');
    $btn.prop('disabled', true).html('<i class="bx bx-loader bx-spin"></i> Menyimpan...');

    // Build data object
    const postData = {
      karyawan_id: karyawanId,
      tanggal_mulai: tanggalMulai,
      tanggal_selesai: tanggalSelesai,
      jenis_cuti: jenisCuti,
      keterangan: keterangan
    };

    // Add karyawan_pengganti_id if selected
    if (karyawanPenggantiId) {
      postData.karyawan_pengganti_id = karyawanPenggantiId;
    }

    $.ajax({
      url: BASE_URL + 'Back_Absen/api_save_cuti',
      type: 'POST',
      data: postData,
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success') {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            html: response.message || 'Data cuti berhasil disimpan',
            confirmButtonText: 'OK'
          }).then(() => {
            // Reset form
            $('#selectCutiKaryawan').val('').trigger('change');
            $('#selectKaryawanPengganti').val('').trigger('change'); // Reset karyawan pengganti
            $('#selectJenisCuti').val('').trigger('change');
            $('#txtTanggalMulaiCuti').val('');
            $('#txtTanggalSelesaiCuti').val('');
            $('#txtKeteranganCuti').val('');
            $('#txtJumlahHariCuti').hide();
            $('#infoCutiContainer').slideUp();
            $btn.prop('disabled', false).html('<i class="bx bx-save"></i> Simpan Data Cuti');
          });
        } else {
          // Error - could be insufficient leave
          let errorHtml = response.message || 'Gagal menyimpan data cuti';

          // If there's data about sisa_cuti and diminta
          if (response.data && response.data.sisa_cuti !== undefined && response.data.diminta !== undefined) {
            errorHtml += '<br><br><div style="text-align: left; background: #f8f9fa; padding: 12px; border-radius: 5px; margin-top: 10px;">' +
              '<strong>Detail:</strong><br>' +
              '• Sisa hak cuti: <strong>' + response.data.sisa_cuti + ' hari</strong><br>' +
              '• Cuti diminta: <strong>' + response.data.diminta + ' hari</strong><br>' +
              '• Kekurangan: <strong style="color: #dc3545;">' + (response.data.diminta - response.data.sisa_cuti) + ' hari</strong><br><br>' +
              '<small style="color: #6c757d;">💡 Catatan: Hak cuti sudah dikurangi dengan cuti bersama perusahaan</small>' +
              '</div>';
          }

          Swal.fire({
            icon: 'error',
            title: 'Tidak Dapat Menyimpan',
            html: errorHtml,
            confirmButtonText: 'Mengerti'
          });
          $btn.prop('disabled', false).html('<i class="bx bx-save"></i> Simpan Data Cuti');
        }
      },
      error: function(xhr, status, error) {
        console.error('Error saving cuti:', error);
        Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
        $btn.prop('disabled', false).html('<i class="bx bx-save"></i> Simpan Data Cuti');
      }
    });
  }
</script>