<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
  <title>Log Kehadiran Harian - Ryan Catering</title>
  <link href="<?php echo base_url('assets_back/css/bootstrap.min.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets_back/css/icons.min.css'); ?>" rel="stylesheet">

  <style>
    /* ======================================================
       BASE
    ====================================================== */
    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      margin: 0;
      padding: 0;
      font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      font-size: 14px;
      color: #374151;
    }

    /* ======================================================
       LAYOUT WRAPPER
    ====================================================== */
    .page-wrapper {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      padding: 0;
    }

    /* ======================================================
       STICKY HEADER
    ====================================================== */
    .lap-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 14px 16px 12px;
      display: flex;
      align-items: center;
      gap: 12px;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 12px rgba(0, 0, 0, .2);
    }

    .btn-back {
      background: rgba(255, 255, 255, .2);
      border: none;
      color: #fff;
      width: 36px;
      height: 36px;
      border-radius: 10px;
      font-size: 20px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      flex-shrink: 0;
      transition: background .15s;
    }

    .btn-back:hover {
      background: rgba(255, 255, 255, .35);
      color: #fff;
    }

    .header-info {
      flex: 1;
    }

    .header-info h5 {
      margin: 0;
      color: #fff;
      font-weight: 700;
      font-size: 16px;
      line-height: 1.2;
    }

    .header-info small {
      color: rgba(255, 255, 255, .78);
      font-size: 12px;
    }

    .header-badge {
      background: rgba(255, 255, 255, .2);
      color: #fff;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 700;
      white-space: nowrap;
    }

    /* ======================================================
       DATE BAR
    ====================================================== */
    .date-bar {
      background: #fff;
      padding: 10px 14px;
      display: flex;
      align-items: center;
      gap: 8px;
      border-bottom: 1px solid #e5e7eb;
      flex-shrink: 0;
    }

    .date-bar label {
      font-size: 12px;
      font-weight: 600;
      color: #6b7280;
      white-space: nowrap;
    }

    .date-bar input[type=date] {
      flex: 1;
      min-width: 0;
      border: 1.5px solid #d1d5db;
      border-radius: 8px;
      padding: 6px 10px;
      font-size: 13px;
      outline: none;
      color: #374151;
      max-width: 160px;
      transition: border-color .15s;
    }

    .date-bar input[type=date]:focus {
      border-color: #667eea;
    }

    .btn-tampilkan {
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 7px 16px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      white-space: nowrap;
      transition: opacity .15s;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .btn-tampilkan:hover {
      opacity: .85;
    }

    .btn-tampilkan i {
      font-size: 15px;
    }

    /* ======================================================
       MAIN CONTENT CARD
    ====================================================== */
    .content-card {
      background: #fff;
      flex: 1;
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }

    /* ======================================================
       SUMMARY CHIPS
    ====================================================== */
    .summary-bar {
      padding: 10px 14px 8px;
      display: flex;
      gap: 6px;
      flex-wrap: wrap;
      border-bottom: 1px solid #f3f4f6;
    }

    .sum-chip {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 5px 11px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 700;
      white-space: nowrap;
    }

    .sum-chip i {
      font-size: 14px;
    }

    .chip-hadir {
      background: #dcfce7;
      color: #166534;
    }

    .chip-telat {
      background: #fef9c3;
      color: #854d0e;
    }

    .chip-ijin {
      background: #dbeafe;
      color: #1e40af;
    }

    .chip-sakit {
      background: #fee2e2;
      color: #991b1b;
    }

    .chip-cuti {
      background: #ede9fe;
      color: #5b21b6;
    }

    .chip-total {
      background: #f3f4f6;
      color: #374151;
    }

    /* ======================================================
       JABATAN TABS
    ====================================================== */
    /* ── Panel-primary nav tabs ── */
    .tabs-bar {
      display: flex;
      overflow-x: auto;
      flex-shrink: 0;
      scrollbar-width: none;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 6px 8px 0;
      gap: 2px;
    }

    .tabs-bar::-webkit-scrollbar {
      display: none;
    }

    .tab-btn {
      padding: 8px 14px;
      border: 1px solid transparent;
      border-bottom: none;
      border-radius: 6px 6px 0 0;
      background: transparent;
      font-size: 13px;
      font-weight: 600;
      color: rgba(255, 255, 255, .85);
      cursor: pointer;
      white-space: nowrap;
      transition: background .15s, color .15s;
      flex-shrink: 0;
      line-height: 1.4;
    }

    .tab-btn:hover:not(.active) {
      background: rgba(255, 255, 255, .18);
      color: #fff;
      border-color: rgba(255, 255, 255, .2);
    }

    .tab-btn.active {
      background: #fff;
      color: #667eea;
      border-color: rgba(255, 255, 255, .4);
      border-bottom-color: transparent;
    }

    /* ======================================================
       SCROLLABLE TABLE AREA
    ====================================================== */
    .table-area {
      flex: 1;
      overflow-y: auto;
      -webkit-overflow-scrolling: touch;
    }

    /* ======================================================
       DESKTOP TABLE
    ====================================================== */
    .log-table {
      width: 100%;
      border-collapse: collapse;
    }

    .log-table thead th {
      position: sticky;
      top: 0;
      background: #f9fafb;
      padding: 7px 8px;
      text-align: left;
      font-weight: 700;
      color: #6b7280;
      border-bottom: 1.5px solid #e5e7eb;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: .4px;
      white-space: nowrap;
      z-index: 2;
    }

    .log-table tbody tr:hover td {
      background: #fafbff;
    }

    .log-table td {
      padding: 7px 8px;
      border-bottom: 1px solid #f3f4f6;
      vertical-align: middle;
    }

    .td-nama-text {
      font-weight: 600;
      color: #1f2937;
      font-size: 13px;
      line-height: 1.3;
    }

    .time-cell {
      font-weight: 600;
      font-size: 12px;
      color: #374151;
      white-space: nowrap;
    }

    .time-cell.blank {
      color: #d1d5db;
    }

    /* ======================================================
       STATUS BADGE
    ====================================================== */
    .status-badge {
      display: inline-block;
      padding: 2px 8px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      white-space: nowrap;
    }

    .st-hadir {
      background: #dcfce7;
      color: #166534;
    }

    .st-telat {
      background: #fef9c3;
      color: #854d0e;
    }

    .st-ijin {
      background: #dbeafe;
      color: #1e40af;
    }

    .st-sakit {
      background: #fee2e2;
      color: #991b1b;
    }

    .st-cuti {
      background: #ede9fe;
      color: #5b21b6;
    }

    /* ======================================================
       MOBILE — keep table, just shrink further
    ====================================================== */
    @media (max-width: 480px) {
      .lap-header {
        padding: 10px 12px 9px;
      }

      .header-info h5 {
        font-size: 14px;
      }

      .date-bar {
        padding: 8px 10px;
      }

      .summary-bar {
        padding: 7px 10px 6px;
      }

      .tabs-bar {
        padding: 4px 4px 0;
        gap: 1px;
      }

      .tab-btn {
        padding: 7px 10px;
        font-size: 12px;
      }

      .log-table thead th {
        padding: 6px 6px;
        font-size: 10px;
      }

      .log-table td {
        padding: 6px 6px;
      }

      .td-nama-text {
        font-size: 12px;
      }

      .time-cell {
        font-size: 11px;
      }

      .status-badge {
        font-size: 10px;
        padding: 2px 6px;
      }

      /* hide # col on tiny screens */
      .td-no {
        display: none;
      }

      .jab-section-header {
        font-size: 10px;
        padding: 5px 8px;
      }
    }

    /* ======================================================
       EMPTY / LOADING STATES
    ====================================================== */
    .state-empty,
    .state-loading,
    .state-error {
      text-align: center;
      padding: 60px 20px 40px;
      color: #9ca3af;
    }

    .state-empty i,
    .state-loading i,
    .state-error i {
      font-size: 48px;
      display: block;
      margin-bottom: 14px;
    }

    .state-empty p,
    .state-loading p,
    .state-error p {
      font-size: 15px;
      font-weight: 600;
      margin: 0;
    }

    .state-empty small,
    .state-loading small,
    .state-error small {
      font-size: 12px;
    }

    .state-error i {
      color: #f87171;
    }

    /* ======================================================
       SEARCH BAR
    ====================================================== */
    .search-bar {
      padding: 8px 14px 6px;
      border-bottom: 1px solid #f3f4f6;
    }

    .search-input {
      width: 100%;
      border: 1.5px solid #e5e7eb;
      border-radius: 10px;
      padding: 7px 12px 7px 34px;
      font-size: 13px;
      outline: none;
      background: #f9fafb url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E") 11px center / 14px no-repeat;
      transition: border-color .15s;
    }

    .search-input:focus {
      border-color: #667eea;
      background-color: #fff;
    }

    /* ======================================================
       JABATAN SECTION HEADER (Semua tab collapsed groups)
    ====================================================== */
    .jab-section-header {
      padding: 7px 14px;
      background: #f8fafc;
      border-bottom: 1px solid #e5e7eb;
      font-size: 12px;
      font-weight: 700;
      color: #6b7280;
      text-transform: uppercase;
      letter-spacing: .5px;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .jab-section-header .jab-count {
      background: #e5e7eb;
      color: #374151;
      border-radius: 20px;
      padding: 1px 7px;
      font-size: 11px;
    }
  </style>
</head>

<body>
  <div class="page-wrapper">

    <!-- ===================== STICKY HEADER ===================== -->
    <header class="lap-header">
      <a href="<?php echo base_url('Back_Absen/scan'); ?>" class="btn-back" title="Kembali ke Scan">
        <!-- Inline SVG arrow to ensure visibility even if icon font fails to load -->
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
          <path d="M15 18l-6-6 6-6" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
      </a>
      <div class="header-info">
        <h5><i class="bx bx-line-chart me-1"></i> Laporan Kehadiran Harian PT Ryan Catering</h5>
        <small id="headerTanggalLabel">Memuat...</small> <span id="liveClock" style="font-size:13px;font-weight:700;color:#ffffff;white-space:nowrap;letter-spacing:.02em;"></span>
      </div>
    </header>

    <!-- ===================== DATE BAR ===================== -->
    <div class="date-bar">
      <label for="tanggalInput"><i class="bx bx-calendar" style="color:#667eea;font-size:16px;vertical-align:middle;"></i></label>
      <input type="date" id="tanggalInput">
      <button class="btn-tampilkan" id="btnTampilkan">
        <i class="bx bx-search-alt"></i> Tampilkan
      </button>
    </div>

    <!-- ===================== MAIN CARD ===================== -->
    <div class="content-card">

      <!-- Summary -->
      <div class="summary-bar" id="summaryBar">
        <!-- chips injected by JS -->
      </div>

      <!-- Search -->
      <div class="search-bar">
        <input type="text" class="search-input" id="searchInput" placeholder="Cari nama karyawan...">
      </div>

      <!-- Tabs -->
      <div class="tabs-bar" id="tabsBar">
        <!-- tabs injected by JS -->
      </div>

      <!-- Table Area -->
      <div class="table-area" id="tableArea">
        <div class="state-loading">
          <i class="bx bx-loader-alt bx-spin"></i>
          <p>Memuat data...</p>
        </div>
      </div>

    </div><!-- /.content-card -->

  </div><!-- /.page-wrapper -->

  <!-- Scripts -->
  <script src="<?php echo base_url('assets_back/libs/jquery/jquery.min.js'); ?>"></script>
  <script>
    const BASE_URL = '<?php echo base_url(); ?>';
  </script>
  <script>
    (function() {
      'use strict';

      /* ============================================================
         State
      ============================================================ */
      var allData = []; // raw [{jabatan, karyawan:[...]}]
      var activeTab = 0; // 0 = Semua, 1+ = jabatan index
      var searchQuery = '';

      /* ============================================================
         Status config
      ============================================================ */
      var STATUS = {
        hadir: {
          label: 'HADIR',
          cls: 'st-hadir',
          icon: 'bx-check-circle'
        },
        telat: {
          label: 'Telat',
          cls: 'st-telat',
          icon: 'bx-time-five'
        },
        ijin: {
          label: 'Ijin',
          cls: 'st-ijin',
          icon: 'bx-message-square-detail'
        },
        sakit: {
          label: 'Sakit',
          cls: 'st-sakit',
          icon: 'bx-plus-medical'
        },
        cuti: {
          label: 'Cuti',
          cls: 'st-cuti',
          icon: 'bx-calendar-x'
        },
      };

      /* ============================================================
         Helpers
      ============================================================ */
      function esc(str) {
        return String(str || '')
          .replace(/&/g, '&amp;').replace(/</g, '&lt;')
          .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
      }

      function todayISO() {
        var d = new Date();
        var mm = String(d.getMonth() + 1).padStart(2, '0');
        var dd = String(d.getDate()).padStart(2, '0');
        return d.getFullYear() + '-' + mm + '-' + dd;
      }

      function formatTanggal(iso) {
        var days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        var bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        var d = new Date(iso + 'T00:00:00');
        return days[d.getDay()] + ', ' + d.getDate() + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
      }

      /* ============================================================
         Fetch
      ============================================================ */
      function fetchData(tanggal) {
        showLoading();
        fetch(BASE_URL + 'Back_Laporan_Absen/api_scan_harian?tanggal=' + tanggal)
          .then(function(r) {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
          })
          .then(function(json) {
            if (json.status !== 'success') throw new Error(json.message || 'Gagal');
            allData = json.data || [];
            activeTab = 0;
            renderAll(tanggal, json.total || 0);
          })
          .catch(function(err) {
            showError('Gagal memuat data: ' + err.message);
          });
      }

      /* ============================================================
         Render all
      ============================================================ */
      function renderAll(tanggal, total) {
        // Header
        document.getElementById('headerTanggalLabel').textContent = formatTanggal(tanggal);

        renderSummary();
        renderTabs();
        renderTable();
      }

      /* ============================================================
         Summary chips
      ============================================================ */
      function renderSummary() {
        var counts = {
          hadir: 0,
          telat: 0,
          ijin: 0,
          sakit: 0,
          cuti: 0
        };
        var total = 0;

        allData.forEach(function(jab) {
          jab.karyawan.forEach(function(k) {
            total++;
            if (counts[k.status] !== undefined) counts[k.status]++;
          });
        });

        var chips = [{
            key: 'total',
            label: 'Total',
            icon: 'bx-group',
            cls: 'chip-total',
            val: total
          },
          {
            key: 'hadir',
            label: 'HADIR',
            icon: 'bx-check-circle',
            cls: 'chip-hadir',
            val: counts.hadir
          },
          {
            key: 'telat',
            label: 'Telat',
            icon: 'bx-time-five',
            cls: 'chip-telat',
            val: counts.telat
          },
          {
            key: 'ijin',
            label: 'Ijin',
            icon: 'bx-message-alt',
            cls: 'chip-ijin',
            val: counts.ijin
          },
          {
            key: 'sakit',
            label: 'Sakit',
            icon: 'bx-plus-medical',
            cls: 'chip-sakit',
            val: counts.sakit
          },
          {
            key: 'cuti',
            label: 'Cuti',
            icon: 'bx-calendar-x',
            cls: 'chip-cuti',
            val: counts.cuti
          },
        ].filter(function(c) {
          return c.key === 'total' || c.val > 0;
        });

        var html = chips.map(function(c) {
          return '<span class="sum-chip ' + c.cls + '">' +
            '<i class="bx ' + c.icon + '"></i>' +
            c.label + ': <strong>' + c.val + '</strong>' +
            '</span>';
        }).join('');

        document.getElementById('summaryBar').innerHTML = html || '<span class="sum-chip chip-total">Belum ada data</span>';
      }

      /* ============================================================
         Normalize jabatan — merge e.g. "Nutritionist A/B/C" → "Nutritionist"
      ============================================================ */
      function normalizeJabatan(jab) {
        return String(jab || '').replace(/\s+[A-Za-z](\s*\(\d+\))?$/, '').replace(/\s+\d+$/, '').trim();
      }

      function getMergedGroups() {
        // Merge allData groups by normalized jabatan name
        var merged = {};
        var order = [];
        allData.forEach(function(jab) {
          var key = normalizeJabatan(jab.jabatan);
          if (!merged[key]) {
            merged[key] = {
              jabatan: key,
              origNames: [],
              karyawan: []
            };
            order.push(key);
          }
          merged[key].origNames.push(jab.jabatan);
          merged[key].karyawan = merged[key].karyawan.concat(jab.karyawan);
        });
        return order.map(function(k) {
          return merged[k];
        });
      }

      /* ============================================================
         Tabs
      ============================================================ */
      function renderTabs() {
        var groups = getMergedGroups();

        var totalAll = groups.reduce(function(s, g) {
          return s + g.karyawan.length;
        }, 0);

        var html = '<button class="tab-btn' + (activeTab === 0 ? ' active' : '') + '" data-tab="0">' +
          'Semua (' + totalAll + ')</button>';

        groups.forEach(function(g, i) {
          html += '<button class="tab-btn' + (activeTab === i + 1 ? ' active' : '') + '" data-tab="' + (i + 1) + '">' +
            esc(g.jabatan) + ' (' + g.karyawan.length + ')</button>';
        });

        var bar = document.getElementById('tabsBar');
        bar.innerHTML = html;

        bar.querySelectorAll('.tab-btn').forEach(function(btn) {
          btn.addEventListener('click', function() {
            activeTab = parseInt(this.dataset.tab);
            bar.querySelectorAll('.tab-btn').forEach(function(b) {
              b.classList.remove('active');
            });
            this.classList.add('active');
            renderTable();
          });
        });
      }

      /* ============================================================
         Table
      ============================================================ */
      function renderTable() {
        var groups = getMergedGroups();

        // Build row list based on active tab & search
        var rows = [];

        if (activeTab === 0) {
          // Semua - show jabatan section headers
          groups.forEach(function(g) {
            var filtered = filterKaryawan(g.karyawan);
            if (filtered.length > 0) {
              rows.push({
                type: 'header',
                jabatan: g.jabatan,
                count: filtered.length
              });
              filtered.forEach(function(k, i) {
                rows.push({
                  type: 'row',
                  k: k,
                  no: i + 1
                });
              });
            }
          });
        } else {
          var g = groups[activeTab - 1];
          if (g) {
            filterKaryawan(g.karyawan).forEach(function(k, i) {
              rows.push({
                type: 'row',
                k: k,
                no: i + 1
              });
            });
          }
        }

        var area = document.getElementById('tableArea');

        if (rows.length === 0) {
          area.innerHTML = '<div class="state-empty">' +
            '<i class="bx bx-calendar-x"></i>' +
            '<p>Belum ada absensi</p>' +
            '<small>' + (searchQuery ? 'Coba ubah kata pencarian' : 'Tidak ada karyawan yang scan pada tanggal ini') + '</small>' +
            '</div>';
          return;
        }

        var tableRows = '';
        var rowNo = 0;

        rows.forEach(function(r) {
          if (r.type === 'header') {
            tableRows += '<tr>' +
              '<td colspan="5" style="padding:0;border-bottom:none;">' +
              '<div class="jab-section-header">' +
              '<i class="bx bx-buildings"></i>' +
              esc(r.jabatan) +
              '<span class="jab-count">' + r.count + '</span>' +
              '</div></td></tr>';
          } else {
            rowNo++;
            var k = r.k;
            var cfg = STATUS[k.status] || {
              label: k.status,
              cls: 'st-hadir',
              icon: 'bx-check'
            };
            var masukCell = k.jam_masuk && k.jam_masuk !== '-' ?
              '<span class="time-cell">' + esc(k.jam_masuk) + '</span>' :
              '<span class="time-cell blank">–</span>';
            var pulangCell = k.jam_pulang && k.jam_pulang !== '-' ?
              '<span class="time-cell">' + esc(k.jam_pulang) + '</span>' :
              '<span class="time-cell blank">–</span>';

            var statusCell = '<span class="status-badge ' + cfg.cls + '">' + cfg.label + '</span>';
            if (k.status === 'telat' && k.menit_telat > 0) {
              var jam = Math.floor(k.menit_telat / 60);
              var mnt = k.menit_telat % 60;
              var durasiLabel = jam > 0 ? jam + ' Jam ' + mnt + ' Menit' : mnt + ' Menit';
              statusCell += '<div style="font-size:10px;font-weight:700;color:#92400e;margin-top:2px;">' + durasiLabel + '</div>';
            }
            tableRows += '<tr>' +
              '<td class="td-no" style="color:#c4c8d0;font-size:11px;width:28px;text-align:center;">' + rowNo + '</td>' +
              '<td class="td-nama"><span class="td-nama-text">' + esc(k.nama) + '</span></td>' +
              '<td>' + masukCell + '</td>' +
              '<td>' + pulangCell + '</td>' +
              '<td>' + statusCell + '</td>' +
              '</tr>';
          }
        });

        area.innerHTML = '<table class="log-table">' +
          '<thead><tr>' +
          '<th class="td-no" style="width:28px;">#</th>' +
          '<th>Nama</th>' +
          '<th>Masuk</th>' +
          '<th>Pulang</th>' +
          '<th>Status</th>' +
          '</tr></thead>' +
          '<tbody>' + tableRows + '</tbody>' +
          '</table>';
      }

      /* ============================================================
         Filter helper
      ============================================================ */
      function filterKaryawan(list) {
        if (!searchQuery) return list;
        var q = searchQuery.toLowerCase();
        return list.filter(function(k) {
          return (k.nama || '').toLowerCase().includes(q) ||
            (k.nip || '').toLowerCase().includes(q);
        });
      }

      /* ============================================================
         State helpers
      ============================================================ */
      function showLoading() {
        document.getElementById('tableArea').innerHTML =
          '<div class="state-loading">' +
          '<i class="bx bx-loader-alt bx-spin"></i>' +
          '<p>Memuat data...</p>' +
          '</div>';
        document.getElementById('summaryBar').innerHTML = '';
        document.getElementById('tabsBar').innerHTML = '';
      }

      function showError(msg) {
        document.getElementById('tableArea').innerHTML =
          '<div class="state-error">' +
          '<i class="bx bx-error-circle"></i>' +
          '<p>Terjadi Kesalahan</p>' +
          '<small>' + esc(msg) + '</small>' +
          '</div>';
      }

      /* ============================================================
         Init
      ============================================================ */
      document.addEventListener('DOMContentLoaded', function() {
        var input = document.getElementById('tanggalInput');
        var btnLoad = document.getElementById('btnTampilkan');
        var search = document.getElementById('searchInput');

        // Live clock
        function tickClock() {
          var now = new Date();
          var hh = String(now.getHours()).padStart(2, '0');
          var mm = String(now.getMinutes()).padStart(2, '0');
          var ss = String(now.getSeconds()).padStart(2, '0');
          var el = document.getElementById('liveClock');
          if (el) el.textContent = hh + ':' + mm + ':' + ss;
        }
        tickClock();
        setInterval(tickClock, 1000);

        // Set default date = today
        var today = todayISO();
        input.value = today;

        // Auto-load
        fetchData(today);

        // Tampilkan button
        btnLoad.addEventListener('click', function() {
          var val = input.value;
          if (!val) return;
          activeTab = 0;
          searchQuery = '';
          search.value = '';
          fetchData(val);
        });

        // Enter key on date input
        input.addEventListener('keydown', function(e) {
          if (e.key === 'Enter') btnLoad.click();
        });

        // Search
        var searchTimer;
        search.addEventListener('input', function() {
          clearTimeout(searchTimer);
          searchTimer = setTimeout(function() {
            searchQuery = search.value.trim();
            renderTable();
          }, 250);
        });
      });

    })();
  </script>
</body>

</html>