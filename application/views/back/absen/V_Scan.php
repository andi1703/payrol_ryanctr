<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, maximum-scale=1.0">
  <title>Scan Absensi - Ryan Catering</title>

  <link href="<?php echo base_url('assets_back/css/bootstrap.min.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets_back/css/icons.min.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets_back/libs/select2/css/select2.min.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet">

  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      -webkit-tap-highlight-color: transparent;
    }

    body {
      background: #f1f5f9;
      min-height: 100vh;
      margin: 0;
      padding: 0;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      font-size: 14px;
      color: #1e293b;
      -webkit-overflow-scrolling: touch;
      touch-action: manipulation;
    }

    /* ── Header ── */
    .scan-header {
      background: #fff;
      border-bottom: 1px solid #e2e8f0;
      padding: 10px 16px;
      display: flex;
      align-items: center;
      gap: 12px;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
    }

    .scan-header .logo-circle {
      width: 48px;
      height: 48px;
      background: transparent;
      border-radius: 50%;
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      overflow: hidden;
    }

    .scan-header .logo-circle img {
      width: 48px;
      height: 48px;
      object-fit: contain;
    }

    .scan-header .header-brand {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .scan-header .brand-logo-inline {
      height: 28px;
      width: auto;
      object-fit: contain;
      display: block;
    }

    .scan-header .header-text h6 {
      margin: 0;
      font-weight: 700;
      font-size: 15px;
      color: #0f172a;
    }

    .scan-header .header-text .sub {
      font-size: 11px;
      color: #64748b;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .scan-header .header-text .sub .clock-val {
      color: #ea580c;
      font-weight: 700;
    }

    /* ── Wrapper ── */
    .scan-body {
      max-width: 480px;
      margin: 0 auto;
      padding: 14px 12px 60px;
    }

    /* ── Instruction ── */
    .instruction {
      text-align: center;
      font-size: 12px;
      font-weight: 600;
      color: #475569;
      margin-bottom: 10px;
    }

    /* ── Category Buttons ── */
    .kategori-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 8px;
      margin-bottom: 10px;
    }

    .btn-kategori {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 64px;
      padding: 8px 4px;
      border-radius: 12px;
      border: 2px solid #e2e8f0;
      background: #fff;
      color: #64748b;
      font-size: 9px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .3px;
      cursor: pointer;
      transition: all .2s;
      line-height: 1.2;
      text-align: center;
      -webkit-user-select: none;
      user-select: none;
      box-shadow: 0 1px 3px rgba(0, 0, 0, .07);
    }

    .btn-kategori .bx {
      font-size: 18px;
      margin-bottom: 2px;
    }

    .btn-kategori:active {
      transform: scale(.95);
    }

    .btn-kategori.active {
      color: #fff;
      border-color: transparent;
      box-shadow: 0 4px 10px rgba(0, 0, 0, .15);
    }

    .btn-regular.active {
      background: #10b981;
    }

    .btn-backup.active {
      background: #f59e0b;
    }

    .btn-lembur.active {
      background: #3b82f6;
    }

    .btn-ijin.active {
      background: #06b6d4;
    }

    .btn-sakit.active {
      background: #ef4444;
    }

    .btn-cuti.active {
      background: #8b5cf6;
    }

    /* ── Card section ── */
    .scan-card {
      background: #fff;
      border-radius: 14px;
      padding: 14px;
      box-shadow: 0 1px 4px rgba(0, 0, 0, .08);
      margin-bottom: 10px;
    }

    .scan-card-header {
      display: flex;
      align-items: center;
      gap: 6px;
      font-weight: 700;
      font-size: 13px;
      margin-bottom: 10px;
    }

    /* ── Form elements ── */
    .form-label-sm {
      font-size: 11px;
      font-weight: 700;
      color: #64748b;
      text-transform: uppercase;
      letter-spacing: .4px;
      margin-bottom: 4px;
      display: block;
    }

    .form-control-sm,
    .form-select-sm {
      font-size: 13px;
      border-radius: 8px;
      border: 1.5px solid #e2e8f0;
      background: #f8fafc;
      color: #1e293b;
    }

    .form-control-sm:focus,
    .form-select-sm:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, .15);
      background: #fff;
    }

    /* ── Buttons ── */
    .btn-laporan {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      width: 100%;
      padding: 11px;
      background: #1e293b;
      color: #fff;
      border: none;
      border-radius: 12px;
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
      transition: all .15s;
      text-decoration: none;
      box-shadow: 0 2px 6px rgba(0, 0, 0, .12);
    }

    .btn-laporan:hover {
      background: #0f172a;
      color: #fff;
    }

    .btn-laporan:active {
      transform: scale(.98);
    }

    .btn-stop-scan {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 10px 32px;
      background: #fff;
      border: 2px solid #fecdd3;
      color: #ef4444;
      border-radius: 999px;
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
      transition: all .15s;
      box-shadow: 0 2px 8px rgba(239, 68, 68, .1);
      min-height: 46px;
    }

    .btn-stop-scan:hover {
      background: #fef2f2;
    }

    .btn-stop-scan:active {
      transform: scale(.96);
    }

    .btn-start-cam {
      display: none;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 10px 24px;
      background: #f97316;
      color: #fff;
      border: none;
      border-radius: 999px;
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
      transition: all .15s;
      min-height: 46px;
    }

    .btn-start-cam:active {
      transform: scale(.96);
    }

    .btn-manual-toggle {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 18px;
      background: #f1f5f9;
      color: #64748b;
      border: none;
      border-radius: 999px;
      font-weight: 700;
      font-size: 12px;
      cursor: pointer;
      transition: all .15s;
    }

    .btn-manual-toggle:hover {
      color: #1e293b;
      background: #e2e8f0;
    }

    .btn-proses {
      flex: 1;
      padding: 14px;
      border: none;
      border-radius: 12px;
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
      transition: all .15s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      background: #10b981;
      color: #fff;
      box-shadow: 0 4px 12px rgba(16, 185, 129, .25);
    }

    .btn-proses:active {
      transform: scale(.97);
    }

    .btn-pulang {
      flex: 1;
      padding: 14px;
      border: 2px solid #10b981;
      border-radius: 12px;
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
      transition: all .15s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      background: #fff;
      color: #10b981;
    }

    .btn-pulang:hover {
      background: #f0fdf4;
    }

    .btn-pulang:active {
      transform: scale(.97);
    }

    /* ── Camera status ── */
    #cameraStatus {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 8px 12px;
      border-radius: 10px;
      margin-bottom: 10px;
      font-size: 12px;
      font-weight: 700;
      background: #ecfdf5;
      color: #064e3b;
      border: 1px solid #a7f3d0;
    }

    #cameraStatus .dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #10b981;
      animation: pulse 1.5s infinite;
      flex-shrink: 0;
    }

    @keyframes pulse {

      0%,
      100% {
        opacity: 1;
      }

      50% {
        opacity: .4;
      }
    }

    /* ── QR Reader ── */
    #reader {
      width: 100%;
      background: #0f172a;
      border-radius: 16px;
      overflow: hidden;
      border: 4px solid #fff;
      box-shadow: 0 8px 24px rgba(0, 0, 0, .2);
      position: relative;
      min-height: 260px;
    }

    #reader video {
      width: 100% !important;
      border-radius: 12px;
    }

    #reader img[alt="Info icon"] {
      display: none !important;
    }

    /* ── Manual input ── */
    #manualInput {
      display: none;
    }

    /* ── Hasil scan ── */
    #hasilScan {
      display: none;
    }

    #hasilScan.show {
      display: block;
    }

    /* ── Forms (hidden by default, shown on category click) ── */
    #formPilihBackup,
    #formKeteranganLembur,
    #formIjin,
    #formSakit,
    #formCuti {
      display: none;
    }

    /* ── Select2 tweaks ── */
    .select2-container--default .select2-selection--single {
      height: 36px;
      border: 1.5px solid #e2e8f0;
      border-radius: 8px;
      background: #f8fafc;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
      line-height: 36px;
      font-size: 13px;
      color: #1e293b;
      padding-left: 10px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 36px;
    }

    /* Batasi tinggi dropdown + scroll */
    .select2-container--default .select2-results__options {
      max-height: 220px;
      overflow-y: auto;
    }

    .select2-container--default .select2-results__option {
      font-size: 13px;
      padding: 6px 10px;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field {
      border: 1.5px solid #e2e8f0;
      border-radius: 6px;
      font-size: 13px;
      padding: 5px 8px;
    }

    .select2-dropdown {
      border: 1.5px solid #e2e8f0;
      border-radius: 8px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, .12);
      z-index: 9999;
    }

    /* ── Info cuti box ── */
    #infoCutiContainer {
      display: none;
    }

    .cuti-info-table td {
      padding: 3px 6px;
      font-size: 12px;
    }

    .cuti-info-table .val {
      font-weight: 700;
    }

    .badge-kat {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
    }

    /* ── Responsive tweak ── */
    @media (max-width: 360px) {
      .btn-kategori {
        min-height: 58px;
        font-size: 8px;
      }

      .btn-kategori .bx {
        font-size: 16px;
      }

      .scan-body {
        padding: 10px 8px 60px;
      }
    }
  </style>
</head>

<body>

  <!-- ═══ HEADER ═══ -->
  <header class="scan-header">
    <div class="logo-circle">
      <img src="<?php echo base_url('assets_back/images/logo.png'); ?>" alt="Logo" onerror="this.style.display='none'">
    </div>
    <div class="header-text flex-grow-1">
      <div class="header-brand">
        <h6 style="margin:0;">RYAN CATERING</h6>
      </div>
      <div class="sub">
        <span id="tglHeader"></span>
        <span style="width:3px;height:3px;background:#cbd5e1;border-radius:50%;display:inline-block;"></span>
        <span class="clock-val" id="clockHeader"></span>
      </div>
    </div>
    <a href="<?php echo base_url('Back_Absen'); ?>" class="btn btn-sm btn-outline-secondary" title="Dashboard">
      <i class="bx bx-arrow-back"></i>
    </a>
  </header>

  <!-- ═══ MAIN ═══ -->
  <div class="scan-body">

    <!-- Instruction -->
    <p class="instruction">Pilih Kategori Absen, kemudian Scan QR Code</p>

    <!-- ── Category Grid ── -->
    <div class="kategori-grid">
      <button id="btnRegular" class="btn-kategori btn-regular active" type="button">
        <i class="bx bx-user-check"></i>
        ABSEN REGULAR
      </button>
      <button id="btnBackup" class="btn-kategori btn-backup" type="button">
        <i class="bx bx-user-plus"></i>
        ABSEN BACKUP
      </button>
      <button id="btnLembur" class="btn-kategori btn-lembur" type="button">
        <i class="bx bx-time"></i>
        ABSEN OVERTIME
      </button>
      <button id="btnIjin" class="btn-kategori btn-ijin" type="button">
        <i class="bx bx-message-square-detail"></i>
        IJIN
      </button>
      <button id="btnSakit" class="btn-kategori btn-sakit" type="button">
        <i class="bx bx-plus-medical"></i>
        SAKIT
      </button>
      <button id="btnCuti" class="btn-kategori btn-cuti" type="button">
        <i class="bx bx-calendar-x"></i>
        CUTI
      </button>
    </div>

    <!-- ── Laporan button ── -->
    <div class="mb-2">
      <a href="<?php echo base_url('Back_Absen/scan_laporan'); ?>" class="btn-laporan">
        <i class="bx bx-clipboard"></i> Laporan Absen Hari Ini
      </a>
    </div>

    <!-- ── Form BACKUP ── -->
    <div id="formPilihBackup" class="scan-card" style="border:2px solid #fcd34d;">
      <div class="scan-card-header text-warning"><i class="bx bx-user-plus fs-5"></i> Input Data Backup</div>
      <div class="mb-2">
        <label class="form-label-sm">Karyawan yang Tidak Masuk</label>
        <select id="selectBackupKaryawan" class="form-select form-select-sm w-100">
          <option value="">-- Pilih Karyawan yang Tidak Masuk --</option>
        </select>
      </div>
      <div class="mb-2">
        <label class="form-label-sm">Alasan Backup</label>
        <textarea id="txtAlasanBackup" class="form-control form-control-sm" rows="2" placeholder="Contoh: Sakit, Ijin, dll"></textarea>
      </div>
      <p class="text-muted" style="font-size:11px;"><i class="bx bx-info-circle"></i> Setelah mengisi form, scan QR Code karyawan <strong>pengganti</strong> di bawah.</p>
    </div>

    <!-- ── Form LEMBUR ── -->
    <div id="formKeteranganLembur" class="scan-card" style="border:2px solid #93c5fd;">
      <div class="scan-card-header text-primary"><i class="bx bx-time fs-5"></i> Input Data Overtime</div>
      <div class="mb-2">
        <label class="form-label-sm">Keterangan Overtime</label>
        <textarea id="txtKeteranganLembur" class="form-control form-control-sm" rows="2" placeholder="Contoh: Project deadline, dll"></textarea>
      </div>
      <p class="text-muted" style="font-size:11px;"><i class="bx bx-info-circle"></i> Setelah mengisi keterangan, scan QR Code karyawan di bawah.</p>
    </div>

    <!-- ── Form IJIN ── -->
    <div id="formIjin" class="scan-card" style="border:2px solid #67e8f9;">
      <div class="scan-card-header" style="color:#0891b2;"><i class="bx bx-message-square-detail fs-5"></i> Input Data Ijin</div>
      <div class="mb-2">
        <label class="form-label-sm">Pilih Karyawan</label>
        <select id="selectIjinKaryawan" class="form-select form-select-sm w-100">
          <option value="">-- Pilih Karyawan --</option>
        </select>
      </div>
      <div class="mb-2">
        <label class="form-label-sm">Alasan Ijin</label>
        <textarea id="txtAlasanIjin" class="form-control form-control-sm" rows="2" placeholder="Masukkan alasan ijin..."></textarea>
      </div>
      <button id="btnSaveIjin" class="btn btn-sm w-100 fw-bold" style="background:#06b6d4;color:#fff;border-radius:10px;padding:9px;">
        <i class="bx bx-save"></i> Simpan Data Ijin
      </button>
    </div>

    <!-- ── Form SAKIT ── -->
    <div id="formSakit" class="scan-card" style="border:2px solid #fca5a5;">
      <div class="scan-card-header text-danger"><i class="bx bx-plus-medical fs-5"></i> Input Data Sakit</div>
      <div class="mb-2">
        <label class="form-label-sm">Pilih Karyawan</label>
        <select id="selectSakitKaryawan" class="form-select form-select-sm w-100">
          <option value="">-- Pilih Karyawan --</option>
        </select>
      </div>
      <div class="mb-2">
        <label class="form-label-sm">Keterangan Sakit</label>
        <textarea id="txtKeteranganSakit" class="form-control form-control-sm" rows="2" placeholder="Keterangan sakit..."></textarea>
      </div>
      <button id="btnSaveSakit" class="btn btn-sm w-100 fw-bold" style="background:#ef4444;color:#fff;border-radius:10px;padding:9px;">
        <i class="bx bx-save"></i> Simpan Data Sakit
      </button>
    </div>

    <!-- ── Form CUTI ── -->
    <div id="formCuti" class="scan-card" style="border:2px solid #c4b5fd;">
      <div class="scan-card-header" style="color:#7c3aed;"><i class="bx bx-calendar-x fs-5"></i> Input Data Cuti</div>

      <!-- Sisa Hak Cuti (hidden until karyawan selected) -->
      <div id="infoCutiContainer" class="mb-3 p-2 rounded-3" style="background:#f5f3ff;border:1px solid #ddd6fe;font-size:12px;">
        <div class="d-flex justify-content-between align-items-center mb-1 pb-1" style="border-bottom:1px solid #ddd6fe;">
          <strong style="color:#6d28d9;font-size:11px;text-transform:uppercase;">Hak Cuti <span id="namaKaryawanCuti"></span></strong>
          <button id="btnRefreshCuti" class="btn btn-sm p-0" style="color:#7c3aed;background:none;border:none;"><i class="bx bx-refresh"></i></button>
        </div>
        <table class="cuti-info-table w-100">
          <tr>
            <td>Cuti Tahunan</td>
            <td>:</td>
            <td class="val" id="hakCutiTahunan">-</td>
          </tr>
          <tr>
            <td>Cuti Sakit</td>
            <td>:</td>
            <td class="val" id="hakCutiSakit">-</td>
          </tr>
          <tr>
            <td>Cuti Bersama</td>
            <td>:</td>
            <td class="val" id="totalCutiBersama">-</td>
          </tr>
          <tr style="color:#ef4444;">
            <td>Terpakai</td>
            <td>:</td>
            <td class="val" id="cutiTerpakai">-</td>
          </tr>
          <tr style="color:#ef4444;">
            <td>Sakit Terpakai</td>
            <td>:</td>
            <td class="val" id="cutiSakitTerpakai">-</td>
          </tr>
          <tr id="rowCutiPending" style="display:none;">
            <td>Pending</td>
            <td>:</td>
            <td class="val text-warning" id="cutiPending">-</td>
          </tr>
          <tr id="rowCutiPendingSakit" style="display:none;">
            <td>Pending Sakit</td>
            <td>:</td>
            <td class="val text-warning" id="cutiPendingSakit">-</td>
          </tr>
          <tr style="border-top:1px solid #ddd6fe;font-weight:700;color:#059669;">
            <td>Sisa Cuti</td>
            <td>:</td>
            <td class="val" id="sisaCuti">-</td>
          </tr>
          <tr style="font-weight:700;color:#0891b2;">
            <td>Sisa Sakit</td>
            <td>:</td>
            <td class="val" id="sisaCutiSakit">-</td>
          </tr>
        </table>
      </div>

      <div class="mb-2">
        <label class="form-label-sm">Pilih Karyawan</label>
        <select id="selectCutiKaryawan" class="form-select form-select-sm w-100">
          <option value="">-- Pilih Karyawan --</option>
        </select>
      </div>
      <div class="row g-2 mb-2">
        <div class="col-6">
          <label class="form-label-sm">Mulai</label>
          <input type="date" id="txtTanggalMulaiCuti" class="form-control form-control-sm">
        </div>
        <div class="col-6">
          <label class="form-label-sm">Selesai</label>
          <input type="date" id="txtTanggalSelesaiCuti" class="form-control form-control-sm">
        </div>
      </div>
      <div class="mb-2">
        <label class="form-label-sm">Jenis Cuti</label>
        <select id="selectJenisCuti" class="form-select form-select-sm">
          <option value="tahunan">Tahunan</option>
          <option value="sakit">Sakit</option>
          <option value="izin_khusus">Izin Khusus</option>
          <option value="cuti_bersama">Cuti Bersama</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label-sm">Karyawan Pengganti (Opsional)</label>
        <select id="selectKaryawanPengganti" class="form-select form-select-sm w-100">
          <option value="">-- Pilih Karyawan Pengganti (Opsional) --</option>
        </select>
      </div>
      <button id="btnSaveCuti" class="btn btn-sm w-100 fw-bold" style="background:#8b5cf6;color:#fff;border-radius:10px;padding:9px;">
        <i class="bx bx-save"></i> Simpan Data Cuti
      </button>
    </div>

    <!-- ── Camera select ── -->
    <div class="camera-select mb-2">
      <label class="form-label-sm">Pilih Kamera</label>
      <select id="cameraSelect" class="form-select form-select-sm">
        <option value="">Memuat daftar kamera...</option>
      </select>
    </div>

    <!-- ── Status bar ── -->
    <div id="cameraStatus">
      <span class="dot"></span>
      <span>Memulai kamera...</span>
    </div>

    <!-- ── Manual input toggle ── -->
    <!-- <div class="text-center mb-2">
      <button id="btnToggleManual" class="btn-manual-toggle" type="button">
        <i class="bx bx-keyboard"></i> Atau Input QR Code Manual
      </button>
    </div> -->

    <!-- ── Manual input panel ── -->
    <div id="manualInput" class="scan-card mb-2" style="border:2px solid #e2e8f0;">
      <div class="scan-card-header text-secondary"><i class="bx bx-edit fs-5"></i> Input QR Code Manual</div>
      <div class="input-group">
        <input type="text" id="txtManualQR" class="form-control form-control-sm" placeholder="Masukkan kode QR (Contoh: QR-2695)" style="font-family:monospace;font-size:15px;border-radius:8px 0 0 8px;">
        <button id="btnSubmitManual" class="btn btn-success btn-sm fw-bold" style="border-radius:0 8px 8px 0;">
          <i class="bx bx-check-circle"></i> Proses
        </button>
      </div>
    </div>

    <!-- ── QR Reader ── -->
    <div class="mb-2">
      <div id="reader"></div>
    </div>

    <!-- ── Hasil Scan ── -->
    <div id="hasilScan" class="scan-card" style="border:2px solid #e2e8f0;">
      <div class="d-flex align-items-center justify-content-between mb-3 pb-2" style="border-bottom:1px solid #f1f5f9;">
        <h6 class="mb-0 fw-bold text-dark">Data Karyawan</h6>
        <span id="labelPengganti" class="badge-kat" style="background:#fef3c7;color:#92400e;display:none;">
          <i class="bx bx-user-plus"></i> Pengganti
        </span>
      </div>

      <div class="mb-2">
        <div class="form-label-sm">Nama Lengkap</div>
        <div id="namaKaryawan" class="fw-bold fs-6 text-dark">-</div>
      </div>
      <div class="row g-2 mb-2">
        <div class="col-6">
          <div class="form-label-sm">NIK / NIP</div>
          <div id="nikKaryawan" class="fw-semibold text-secondary">-</div>
        </div>
        <div class="col-6">
          <div class="form-label-sm">Jabatan</div>
          <div id="jabatanKaryawan" class="fw-semibold text-secondary">-</div>
        </div>
      </div>

      <div id="infoBackup" style="display:none;" class="mb-3 p-3 rounded-3" style="background:#fffbeb;border:1px solid #fde68a;">
        <p class="form-label-sm mb-1" style="color:#d97706;">MENGGANTIKAN</p>
        <div id="namaBackup" class="fw-bold text-warning-emphasis">-</div>
        <div id="alasanBackup" class="fst-italic" style="font-size:12px;color:#92400e;">-</div>
      </div>

      <div class="d-flex gap-2">
        <button id="btnProses" class="btn-proses" type="button">
          <i class="bx bx-check-circle"></i> Check-In
        </button>
        <button id="btnProsesPulang" class="btn-pulang" type="button">
          <i class="bx bx-log-out"></i> Absen Pulang
        </button>
      </div>
    </div>

    <!-- ── Bottom controls ── -->
    <div class="text-center d-flex gap-2 justify-content-center mt-2 mb-3">
      <button id="btnStopScanning" class="btn-stop-scan" type="button">
        <i class="bx bx-stop-circle"></i> Stop Scanner
      </button>
      <button id="btnStartCamera" class="btn-start-cam" type="button">
        <i class="bx bx-camera"></i> Aktifkan Kamera
      </button>
    </div>

  </div><!-- /.scan-body -->

  <!-- ═══ SCRIPTS ═══ -->
  <script src="<?php echo base_url('assets_back/libs/jquery/jquery.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.all.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/select2/js/select2.full.min.js'); ?>"></script>
  <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

  <script>
    const BASE_URL = '<?php echo base_url(); ?>';

    // Clock & date display in header
    (function updateClock() {
      const now = new Date();
      const dateOpts = {
        day: 'numeric',
        month: 'short',
        year: 'numeric'
      };
      const timeOpts = {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
      };
      document.getElementById('tglHeader').textContent = now.toLocaleDateString('id-ID', dateOpts);
      document.getElementById('clockHeader').textContent = now.toLocaleTimeString('id-ID', timeOpts);
      setTimeout(updateClock, 1000);
    })();
  </script>

  <?php $this->load->view('back/absen/V_Scan_js'); ?>

</body>

</html>