<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
  <title>Laporan Kehadiran Harian - Ryan Catering</title>
  <link href="<?php echo base_url('assets_back/css/bootstrap.min.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets_back/css/icons.min.css'); ?>" rel="stylesheet">
  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    body {
      background: #f2f2f0;
      margin: 0;
      font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      font-size: 13px;
      color: #1a1a2e;
      height: 100dvh;
      overflow: hidden;
    }

    .page-wrapper {
      display: flex;
      flex-direction: column;
      height: 100%;
      overflow: hidden;
    }

    /* ── Header ─────────────────────────────── */
    .lap-header {
      background: #1a1a2e;
      padding: 12px 16px;
      display: flex;
      align-items: center;
      gap: 12px;
      position: sticky;
      top: 0;
      z-index: 300;
      box-shadow: 0 2px 10px rgba(0, 0, 0, .35);
    }

    .btn-back {
      background: rgba(255, 255, 255, .1);
      border: 1px solid rgba(255, 255, 255, .18);
      color: #fff;
      width: 34px;
      height: 34px;
      border-radius: 8px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      flex-shrink: 0;
      transition: background .15s;
    }

    .btn-back:hover {
      background: rgba(255, 255, 255, .2);
    }

    .header-info {
      flex: 1;
      min-width: 0;
    }

    .header-info h5 {
      margin: 0;
      color: #fff;
      font-weight: 800;
      font-size: 14px;
      line-height: 1.25;
      letter-spacing: -.2px;
    }

    .header-info small {
      color: rgba(255, 255, 255, .55);
      font-size: 11px;
      display: block;
      margin-top: 2px;
    }

    #liveClock {
      font-weight: 700;
      font-size: 11px;
    }

    /* ── Filter bar ─────────────────────────── */
    .filter-bar {
      background: #fff;
      padding: 10px 14px;
      border-bottom: 1px solid #e8e8e5;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 8px;
    }

    .filter-date {
      border: 1.5px solid #d4d4d0;
      border-radius: 7px;
      padding: 7px 12px;
      font-size: 14px;
      font-weight: 600;
      color: #1a1a2e;
      outline: none;
      background: #fafaf8;
      min-width: 155px;
      transition: border-color .15s;
    }

    .filter-date:focus {
      border-color: #00c4b4;
      background: #fff;
    }

    .btn-tampilkan {
      background: #00b4d8;
      color: #fff;
      border: none;
      border-radius: 7px;
      padding: 8px 20px;
      font-size: 13px;
      font-weight: 800;
      cursor: pointer;
      white-space: nowrap;
      letter-spacing: .2px;
      transition: background .15s, transform .1s;
    }

    .btn-tampilkan:hover {
      background: #0096c7;
    }

    .btn-tampilkan:active {
      transform: scale(.97);
    }

    /* ── Summary chips ─────────────────────── */
    .summary-bar {
      background: #fff;
      padding: 8px 14px;
      border-bottom: 1px solid #ebebea;
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      align-items: center;
    }

    .chip {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 4px 11px;
      border-radius: 6px;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: .3px;
    }

    .chip-total {
      background: #1a1a2e;
      color: #e2e2f0;
    }

    .chip-hadir {
      background: #059669;
      color: #fff;
    }

    .chip-telat {
      background: #d97706;
      color: #fff;
    }

    .chip-alfa {
      background: #dc2626;
      color: #fff;
    }

    .chip-ijin {
      background: #2563eb;
      color: #fff;
    }

    .chip-sakit {
      background: #7c3aed;
      color: #fff;
    }

    .chip-cuti {
      background: #0284c7;
      color: #fff;
    }

    /* ── Search ─────────────────────────────── */
    .search-bar {
      background: #fff;
      padding: 8px 14px;
      border-bottom: 1px solid #ebebea;
    }

    .search-input {
      width: 100%;
      max-width: 340px;
      border: 1.5px solid #e2e2df;
      border-radius: 7px;
      padding: 7px 12px 7px 34px;
      font-size: 13px;
      outline: none;
      background: #fafaf8 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E") 11px center/14px no-repeat;
      transition: border-color .15s;
    }

    .search-input:focus {
      border-color: #00c4b4;
      background: #fff;
    }

    /* ── Jabatan tabs (Adaptive) ────────────── */
    .jabatan-tabs {
      background: #1a1a2e;
      display: flex;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      scrollbar-width: none;
      transform: translateY(4px);
      position: relative;
      z-index: 10;
      padding: 0 4px;
      gap: 2px;
    }

    .jabatan-tabs::-webkit-scrollbar {
      display: none;
    }

    .jab-tab {
      padding: 7px 13px 11px;
      font-size: 12px;
      font-weight: 700;
      color: rgba(255, 255, 255, .5);
      white-space: nowrap;
      cursor: pointer;
      position: relative;
      overflow: hidden;
      flex-shrink: 0;
      background: transparent;
      border-radius: 5px 5px 0 0;
      transition: color .25s;
      letter-spacing: .2px;
    }

    .jab-tab::before {
      z-index: -1;
      position: absolute;
      content: "";
      width: 100%;
      height: 120%;
      top: 0;
      left: 0;
      background-color: rgba(0, 196, 180, .25);
      transform: translateY(100%);
      transition-duration: .25s;
      border-radius: 5px 5px 0 0;
    }

    .jab-tab:hover {
      color: rgba(255, 255, 255, .85);
    }

    .jab-tab:hover::before {
      transform: translateY(70%);
    }

    .jab-tab.active {
      color: #1a1a2e;
    }

    .jab-tab.active::before {
      transition-duration: .5s;
      background-color: #fff;
      transform: translateY(0);
    }

    /* ── Table area ─────────────────────────── */
    .table-area {
      flex: 1;
      background: #fff;
      position: relative;
      z-index: 5;
      overflow-y: auto;
      min-height: 0;
    }

    .att-table {
      width: 100%;
      border-collapse: collapse;
    }

    .att-table thead th {
      background: #ffffff;
      padding: 7px 10px;
      font-size: 10px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .8px;
      color: rgba(0, 0, 0, 0.55);
      border-bottom: none;
      text-align: left;
      position: sticky;
      top: 0;
      z-index: 2;
      box-shadow: 0 2px 0 #ebebea;
    }

    .att-table thead th:not(:first-child) {
      text-align: center;
    }

    .att-table tbody tr {
      border-bottom: 1px solid #f4f4f2;
    }

    .att-table tbody tr:last-child {
      border-bottom: none;
    }

    .att-table tbody tr:nth-child(even) td {
      background: #fafaf8;
    }

    .att-table tbody tr:hover td {
      background: #f0fdfb !important;
    }

    .att-table td {
      padding: 7px 10px;
      vertical-align: middle;
    }

    .att-table td:not(:first-child) {
      text-align: center;
    }

    .td-nama {
      font-weight: 700;
      font-size: 13px;
      color: #111;
      line-height: 1.3;
    }

    .td-sub {
      font-size: 10px;
      color: #94a3b8;
      font-weight: 600;
      margin-top: 1px;
      line-height: 1.2;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 180px;
    }

    .td-jam {
      font-size: 13px;
      font-weight: 800;
      color: #1a1a2e;
      font-family: monospace;
    }

    .td-jam.dash {
      color: #d4d4ce;
      font-weight: 800;
    }

    /* ── Status badges ─────────────────────── */
    .badge-status {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 5px;
      font-size: 10px;
      font-weight: 800;
      letter-spacing: .4px;
    }

    .badge-hadir {
      background: #059669;
      color: #fff;
    }

    .badge-telat {
      background: #d97706;
      color: #fff;
    }

    .badge-alfa {
      background: #dc2626;
      color: #fff;
    }

    .badge-ijin {
      background: #2563eb;
      color: #fff;
    }

    .badge-sakit {
      background: #7c3aed;
      color: #fff;
    }

    .badge-cuti {
      background: #0284c7;
      color: #fff;
    }

    /* Row Nutritionist alfa highlight */
    .row-alfa-nutri td {
      background: #fff5f5 !important;
    }

    /* ── State boxes ───────────────────────── */
    .state-box {
      padding: 60px 20px;
      text-align: center;
      color: #a0a09a;
    }

    .state-box i {
      font-size: 48px;
      display: block;
      margin-bottom: 12px;
    }

    .state-box p {
      font-size: 15px;
      font-weight: 700;
      margin: 0 0 4px;
      color: #555;
    }

    .state-box small {
      font-size: 12px;
    }
  </style>
</head>

<body>
  <div class="page-wrapper">
    <header class="lap-header">
      <a href="<?php echo base_url('Back_Absen/scan'); ?>" class="btn-back" title="Kembali">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
          <path d="M15 18l-6-6 6-6" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
      </a>
      <div class="header-info">
        <h5>Report Absen Karyawan PT Ryan Catering</h5>
        <small><span id="headerSub">—</span> <span id="liveClock" style="font-weight:700;"></span></small>
      </div>
    </header>
    <div class="filter-bar">
      <input type="date" id="tanggalInput" class="filter-date">
      <button class="btn-tampilkan" id="btnTampilkan">Tampilkan</button>
    </div>
    <div class="summary-bar" id="summaryBar" style="display:none;"></div>
    <div class="search-bar">
      <input type="text" class="search-input" id="searchInput" placeholder="Cari nama karyawan...">
    </div>
    <div class="jabatan-tabs" id="jabatanTabs"></div>
    <div class="table-area" id="tableArea">
      <div class="state-box"><i class="bx bx-calendar-alt"></i>
        <p>Pilih tanggal dan klik Tampilkan</p>
      </div>
    </div>
  </div>
  <script src="<?php echo base_url('assets_back/libs/jquery/jquery.min.js'); ?>"></script>
  <script>
    (function() {
      'use strict';
      var BASE = '<?php echo base_url(); ?>';
      var apiData = null,
        activeJab = 'Semua',
        searchQ = '',
        _tanggalDitampilkan = '';

      function esc(s) {
        return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
      }

      function fmtTelat(menit) {
        if (!menit || menit <= 0) return '';
        var jam = Math.floor(menit / 60);
        var sisa = menit % 60;
        if (jam > 0 && sisa > 0) return jam + ' jam ' + sisa + ' menit';
        if (jam > 0) return jam + ' jam';
        return sisa + ' menit';
      }
      var DAY_ID = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
      var MON_ID = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

      function todayISO() {
        var d = new Date();
        return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
      }

      function fmtLong(iso) {
        var d = new Date(iso + 'T00:00:00');
        return DAY_ID[d.getDay()] + ', ' + d.getDate() + ' ' + MON_ID[d.getMonth()] + ' ' + d.getFullYear();
      }

      // Normalize jabatan: strip single trailing letter (A/B/C/...) to merge sub-groups
      function normJab(jab) {
        return String(jab || '').replace(/\s+[A-Z]$/i, '').trim();
      }

      // Cek apakah jabatan termasuk Nutritionist
      function isNutritionist(jab) {
        return /^nutritionist/i.test(String(jab || '').trim());
      }

      function getAllKar() {
        if (!apiData) return [];
        var l = [];
        apiData.data.forEach(function(jab) {
          jab.karyawan.forEach(function(k) {
            k._jabatan = jab.jabatan;
            k._jabatan_norm = normJab(jab.jabatan);
            l.push(k);
          });
        });
        return l;
      }

      function getJabList() {
        if (!apiData) return [];
        // Tampilkan tab jabatan yang punya minimal 1 karyawan hadir (non-alfa),
        // ATAU jabatan Nutritionist (selalu tampilkan meski semua alfa)
        var hadirDepts = {};
        getAllKar().forEach(function(k) {
          if (k.status !== 'alfa') hadirDepts[k._jabatan_norm] = true;
          // Nutritionist selalu tampil
          if (isNutritionist(k._jabatan_norm)) hadirDepts[k._jabatan_norm] = true;
        });
        var seen = {},
          list = [];
        apiData.data.forEach(function(j) {
          var norm = normJab(j.jabatan);
          if (!hadirDepts[norm]) return;
          if (!seen[norm]) {
            seen[norm] = true;
            list.push(norm);
          }
        });
        return list;
      }

      function fetchData(tanggal) {
        showLoading();
        fetch(BASE + 'Back_Laporan_Absen/api_log_harian_jabatan?tanggal=' + tanggal)
          .then(function(r) {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
          })
          .then(function(json) {
            if (json.status !== 'success') throw new Error(json.message || 'Gagal');
            apiData = json;
            renderAll();
          })
          .catch(function(e) {
            showError('Gagal memuat data: ' + e.message);
          });
      }

      function renderAll() {
        if (!apiData) return;
        document.getElementById('headerSub').textContent = fmtLong(apiData.tanggal || '') + ' ▸';
        _tanggalDitampilkan = apiData.tanggal || todayISO();
        var allKar = getAllKar();
        // Untuk tampilan: non-alfa + Nutritionist yang alfa (dalam window ALFA)
        var alfaWindowAktif = isNutriAlfaWindowNow(_tanggalDitampilkan);
        var displayKar = allKar.filter(function(k) {
          if (k.status !== 'alfa') return true;
          if (isNutritionist(k._jabatan_norm)) return true; // selalu sertakan Nutri di list
          return false;
        });
        var jabList = getJabList();
        if (activeJab !== 'Semua' && jabList.indexOf(activeJab) === -1) activeJab = 'Semua';
        renderSummary(displayKar);
        renderTabs(jabList, displayKar);
        renderTable(displayKar);
      }

      function renderSummary(allKar) {
        var alfaWindowAktif = isNutriAlfaWindowNow(_tanggalDitampilkan);
        var c = {
          total: 0,
          hadir: 0,
          telat: 0,
          alfa: 0,
          ijin: 0,
          sakit: 0,
          cuti: 0
        };
        allKar.forEach(function(k) {
          c.total++;
          var s = k.status || 'alfa';
          // Jika Nutritionist alfa tapi belum masuk window → jangan hitung sebagai ALFA
          if (s === 'alfa' && isNutritionist(k._jabatan_norm) && !alfaWindowAktif) {
            // Tidak dihitung sebagai ALFA, tidak dihitung sebagai HADIR juga
            return;
          }
          if (c[s] !== undefined) c[s]++;
          else c.alfa++;
        });
        var chips = [{
          cls: 'chip-total',
          lbl: 'Total',
          val: c.total
        }, {
          cls: 'chip-hadir',
          lbl: 'HADIR',
          val: c.hadir
        }];
        if (c.telat) chips.push({
          cls: 'chip-telat',
          lbl: 'TELAT',
          val: c.telat
        });
        if (c.alfa) chips.push({
          cls: 'chip-alfa',
          lbl: 'ALFA',
          val: c.alfa
        });
        if (c.ijin) chips.push({
          cls: 'chip-ijin',
          lbl: 'IJIN',
          val: c.ijin
        });
        if (c.sakit) chips.push({
          cls: 'chip-sakit',
          lbl: 'SAKIT',
          val: c.sakit
        });
        if (c.cuti) chips.push({
          cls: 'chip-cuti',
          lbl: 'CUTI',
          val: c.cuti
        });
        document.getElementById('summaryBar').style.display = 'flex';
        document.getElementById('summaryBar').innerHTML = chips.map(function(c) {
          return '<span class="chip ' + c.cls + '">' + c.lbl + ': <strong>' + c.val + '</strong></span>';
        }).join('');
      }

      function renderTabs(jabList, displayKar) {
        // Hitung karyawan alfa per jabatan (hanya yang dalam window ALFA aktif)
        var alfaWindowAktif = isNutriAlfaWindowNow(_tanggalDitampilkan);
        var alfaByDept = {};
        getAllKar().forEach(function(k) {
          if (k.status === 'alfa' && isNutritionist(k._jabatan_norm) && alfaWindowAktif) {
            alfaByDept[k._jabatan_norm] = (alfaByDept[k._jabatan_norm] || 0) + 1;
          }
        });
        var html = '<div class="jab-tab' + (activeJab === 'Semua' ? ' active' : '') + '" data-jab="Semua">Semua (' + displayKar.length + ')</div>';
        jabList.forEach(function(jab) {
          var alfaCount = alfaByDept[jab] || 0;
          var alfaBadge = (alfaCount > 0)
            ? ' <span style="background:#dc2626;color:#fff;border-radius:9px;padding:1px 6px;font-size:9px;font-weight:800;">' + alfaCount + '</span>'
            : '';
          html += '<div class="jab-tab' + (activeJab === jab ? ' active' : '') + '" data-jab="' + esc(jab) + '">' + esc(jab) + alfaBadge + '</div>';
        });
        document.getElementById('jabatanTabs').innerHTML = html;
      }

      // Jadwal masuk Nutritionist: 09:00 (pagi) dan 21:00 (malam)
      // ALFA hanya muncul jika:
      //   Pagi : jam sekarang > 11:00 DAN < 12:00  (lebih 2 jam dari 09:00, sebelum reset 12:00)
      //   Malam: jam sekarang > 23:00 DAN < 24:00  (lebih 2 jam dari 21:00, sebelum reset 00:00)
      // Di luar window itu, Nutritionist yang belum absen TIDAK tampil ALFA.

      /**
       * Cek apakah saat ini adalah "window ALFA" untuk Nutritionist.
       * @param {string} tanggal - tanggal yang sedang ditampilkan (YYYY-MM-DD)
       * @returns {boolean} true jika badge ALFA boleh tampil
       */
      function isNutriAlfaWindowNow(tanggal) {
        // Hanya berlaku untuk hari ini
        var todayStr = todayISO();
        if (tanggal !== todayStr) return true; // data historis: selalu tampilkan ALFA

        var now = new Date();
        var h = now.getHours();
        var m = now.getMinutes();
        var totalMenit = h * 60 + m;

        // Window pagi : 11:00 (660) <= jam < 12:00 (720)
        var pagi_start  = 11 * 60; // 11:00
        var pagi_end    = 12 * 60; // 12:00 (reset)

        // Window malam: 23:00 (1380) <= jam < 24:00 (1440)
        var malam_start = 23 * 60; // 23:00
        var malam_end   = 24 * 60; // 00:00 tengah malam (reset)

        var dalamWindowPagi  = (totalMenit >= pagi_start  && totalMenit < pagi_end);
        var dalamWindowMalam = (totalMenit >= malam_start && totalMenit < malam_end);

        return dalamWindowPagi || dalamWindowMalam;
      }


      function renderTable(displayKar) {
        var list = displayKar.filter(function(k) {
          if (activeJab !== 'Semua' && k._jabatan_norm !== activeJab) return false;
          if (searchQ) {
            var q = searchQ.toLowerCase();
            if ((k.nama || '').toLowerCase().indexOf(q) === -1 && (k.nip || '').toLowerCase().indexOf(q) === -1) return false;
          }
          return true;
        });
        var area = document.getElementById('tableArea');
        if (list.length === 0) {
          area.innerHTML = '<div class="state-box"><i class="bx bx-calendar-x"></i><p>Tidak ada data</p><small>' + (searchQ ? 'Coba ubah kata pencarian' : 'Belum ada kehadiran pada tanggal ini') + '</small></div>';
          return;
        }
        var rows = '';
        list.forEach(function(k) {
          var st = k.status || 'alfa',
            jm = k.jam_masuk && k.jam_masuk !== '-' ? k.jam_masuk : null,
            jp = k.jam_pulang && k.jam_pulang !== '-' ? k.jam_pulang : null;

          // Tentukan apakah baris ini Nutritionist yang belum absen (status alfa)
          var isNutriAlfa = isNutritionist(k._jabatan_norm) && st === 'alfa';

          // Apakah window ALFA aktif saat ini?
          var alfaWindowAktif = isNutriAlfaWindowNow(_tanggalDitampilkan);

          // Jika Nutri alfa tapi belum masuk window ALFA → tampil sebagai "belum absen" (dash)
          var tampilAlfaBadge = isNutriAlfa && alfaWindowAktif;

          var rowClass = tampilAlfaBadge ? ' class="row-alfa-nutri"' : '';

          rows += '<tr' + rowClass + '>';
          rows += '<td><div class="td-nama">' + esc(k.nama) + '</div>' +
            (activeJab === 'Semua' ? '<div class="td-sub">' + esc(k._jabatan_norm) + '</div>' : '') +
            '</td>';

          if (isNutriAlfa && !alfaWindowAktif) {
            // Belum masuk window ALFA: tampilkan dash saja, tanpa badge ALFA
            rows += '<td><span class="td-jam dash">—</span></td>';
            rows += '<td><span class="td-jam dash">—</span></td>';
            rows += '<td><span class="td-jam dash" style="font-size:11px;">—</span></td>';
          } else if (tampilAlfaBadge) {
            // Dalam window ALFA: tampilkan badge ALFA merah
            rows += '<td><span class="td-jam dash">—</span></td>';
            rows += '<td><span class="td-jam dash">—</span></td>';
            // Kolom status: badge ALFA merah
            rows += '<td><span class="badge-status badge-alfa">ALFA</span></td>';
          } else {
            rows += '<td><span class="td-jam' + (jm ? '' : ' dash') + '">' + esc(jm || '—') + '</span></td>';
            rows += '<td><span class="td-jam' + (jp ? '' : ' dash') + '">' + esc(jp || '—') + '</span></td>';
            var badgeTd;
            if (st === 'telat' && k.menit_telat > 0) {
              badgeTd = '<span class="badge-status badge-telat">TELAT</span>' +
                '<div style="font-size:10px;color:#92400e;margin-top:2px;font-weight:700;">' + fmtTelat(k.menit_telat) + '</div>';
            } else {
              badgeTd = '<span class="badge-status badge-' + esc(st) + '">' + st.toUpperCase() + '</span>';
            }
            rows += '<td>' + badgeTd + '</td>';
          }
          rows += '</tr>';
        });
        area.innerHTML = '<table class="att-table"><thead><tr><th>NAMA</th><th>MASUK</th><th>PULANG</th><th>STATUS</th></tr></thead><tbody>' + rows + '</tbody></table>';
      }

      function showLoading() {
        document.getElementById('tableArea').innerHTML = '<div class="state-box"><i class="bx bx-loader-alt bx-spin"></i><p>Memuat data...</p></div>';
        document.getElementById('summaryBar').style.display = 'none';
        document.getElementById('jabatanTabs').innerHTML = '';
        activeJab = 'Semua';
      }

      function showError(msg) {
        document.getElementById('tableArea').innerHTML = '<div class="state-box"><i class="bx bx-error-circle" style="color:#f87171;"></i><p>Gagal memuat</p><small>' + esc(msg) + '</small></div>';
      }

      function initClock() {
        var el = document.getElementById('liveClock');

        function tick() {
          var n = new Date();
          el.textContent = String(n.getHours()).padStart(2, '0') + ':' + String(n.getMinutes()).padStart(2, '0') + ':' + String(n.getSeconds()).padStart(2, '0');
        }
        tick();
        setInterval(tick, 1000);
      }
      document.addEventListener('DOMContentLoaded', function() {
        initClock();
        var tanggalEl = document.getElementById('tanggalInput'),
          btn = document.getElementById('btnTampilkan'),
          searchEl = document.getElementById('searchInput');
        tanggalEl.value = todayISO();
        fetchData(tanggalEl.value);
        btn.addEventListener('click', function() {
          if (!tanggalEl.value) return;
          activeJab = 'Semua';
          searchEl.value = '';
          searchQ = '';
          fetchData(tanggalEl.value);
        });
        tanggalEl.addEventListener('keydown', function(e) {
          if (e.key === 'Enter') btn.click();
        });
        var stimer;
        searchEl.addEventListener('input', function() {
          clearTimeout(stimer);
          stimer = setTimeout(function() {
            searchQ = searchEl.value.trim();
            if (apiData) {
              var displayKar = getAllKar().filter(function(k) {
                if (k.status !== 'alfa') return true;
                if (isNutritionist(k._jabatan_norm)) return true;
                return false;
              });
              renderTable(displayKar);
            }
          }, 220);
        });
        document.getElementById('jabatanTabs').addEventListener('click', function(e) {
          var tab = e.target.closest('.jab-tab');
          if (!tab) return;
          activeJab = tab.dataset.jab;
          var displayKar = getAllKar().filter(function(k) {
            if (k.status !== 'alfa') return true;
            if (isNutritionist(k._jabatan_norm)) return true;
            return false;
          });
          renderTabs(getJabList(), displayKar);
          renderTable(displayKar);
        });
      });
    })();
  </script>
</body>

</html>