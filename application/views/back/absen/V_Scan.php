<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, maximum-scale=1.0">
  <title>Scan Absensi - Ryan Catering</title>
  <link href="<?php echo base_url('assets_back/css/bootstrap.min.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets_back/css/icons.min.css'); ?>" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link href="<?php echo base_url('assets_back/libs/select2/css/select2.min.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet">
  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      -webkit-tap-highlight-color: transparent;
    }

    html,
    body {
      height: 100%;
      margin: 0;
      padding: 0;
      overflow: hidden;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      font-size: 14px;
      color: #1e293b;
      touch-action: manipulation;
      background: #000;
    }

    /* ─── FULLSCREEN CAMERA ─── */
    #cameraLayer {
      position: fixed;
      inset: 0;
      z-index: 0;
      background: #0f172a;
    }

    #reader {
      width: 100%;
      height: 100%;
    }

    #reader video {
      width: 100% !important;
      height: 100% !important;
      object-fit: cover !important;
      border-radius: 0 !important;
    }

    #reader img[alt="Info icon"],
    #reader #html5-qrcode-anchor-scan-type-change,
    #reader #html5-qrcode-select-camera,
    #reader #html5-qrcode-button-camera-start,
    #reader #html5-qrcode-button-camera-stop {
      display: none !important;
    }

    /* ── Suppress html5-qrcode's own white border box ── */
    #reader #qr-shaded-region {
      border: none !important;
      box-shadow: none !important;
    }

    /* Remove the internal corner divs it draws */
    #reader #qr-shaded-region>div {
      display: none !important;
    }

    /* ── Custom corner bracket overlay ── */
    .scan-corners {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -62%);
      z-index: 10;
      width: min(240px, 62vw);
      height: min(240px, 62vw);
      pointer-events: none;
      box-shadow: 0 0 0 100vmax rgba(0, 0, 0, 0.55);
      border-radius: 2px;
    }

    .scan-corners .c {
      position: absolute;
      width: 26px;
      height: 26px;
      border-color: #fff;
      border-style: solid;
      border-radius: 3px;
    }

    .scan-corners .tl {
      top: 0;
      left: 0;
      border-width: 4px 0 0 4px;
    }

    .scan-corners .tr {
      top: 0;
      right: 0;
      border-width: 4px 4px 0 0;
    }

    .scan-corners .bl {
      bottom: 0;
      left: 0;
      border-width: 0 0 4px 4px;
    }

    .scan-corners .br {
      bottom: 0;
      right: 0;
      border-width: 0 4px 4px 0;
    }

    .scan-line {
      position: absolute;
      left: 6px;
      right: 6px;
      height: 2px;
      background: linear-gradient(90deg, transparent, #22c55e, transparent);
      animation: scanMove 2s linear infinite;
      top: 6px;
    }

    @keyframes scanMove {
      0% {
        top: 6px;
        opacity: 1;
      }

      90% {
        top: calc(100% - 6px);
        opacity: 1;
      }

      100% {
        top: calc(100% - 6px);
        opacity: 0;
      }
    }

    /* top bar */
    .cam-topbar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 20;
      padding: calc(env(safe-area-inset-top, 0px) + 10px) 16px 12px;
      display: flex;
      align-items: center;
      gap: 10px;
      background: linear-gradient(to bottom, rgba(0, 0, 0, .65) 0%, transparent 100%);
    }

    .back-btn {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255, 255, 255, .18);
      border: none;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      cursor: pointer;
      text-decoration: none;
      flex-shrink: 0;
    }

    .topbar-brand {
      flex: 1;
    }

    .topbar-brand-name {
      font-size: 14px;
      font-weight: 700;
      color: #fff;
      line-height: 1.1;
    }

    .topbar-brand-sub {
      font-size: 11px;
      color: rgba(255, 255, 255, .7);
    }

    .cam-icon-btn {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255, 255, 255, .18);
      border: none;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      cursor: pointer;
    }

    /* hint below scan box */
    .scan-hint {
      position: fixed;
      z-index: 20;
      left: 0;
      right: 0;
      text-align: center;
      color: rgba(255, 255, 255, .85);
      font-size: 12px;
      font-weight: 600;
      pointer-events: none;
      top: calc(50% - 62% * 0.5 + min(120px, 31vw) + 18px);
    }

    /* ─── BOTTOM SHEET ─── */
    .bottom-sheet {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      z-index: 30;
      background: #fff;
      border-radius: 22px 22px 0 0;
      box-shadow: 0 -6px 32px rgba(0, 0, 0, .22);
      max-height: 78vh;
      overflow-y: auto;
      -webkit-overflow-scrolling: touch;
      transition: max-height .3s ease;
    }

    .sheet-handle {
      width: 38px;
      height: 4px;
      background: #e2e8f0;
      border-radius: 2px;
      margin: 10px auto 0;
    }

    .sheet-body {
      padding: 8px 16px calc(env(safe-area-inset-bottom, 0px) + 24px);
    }

    /* status pill */
    .cam-status-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 12px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
      background: #ecfdf5;
      color: #065f46;
      border: 1px solid #a7f3d0;
      margin-bottom: 8px;
    }

    .cam-status-pill .dot {
      width: 7px;
      height: 7px;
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
        opacity: .3;
      }
    }

    /* mode buttons */
    .mode-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
      margin-bottom: 8px;
    }

    .btn-mode {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 14px 8px 12px;
      border-radius: 14px;
      border: 2px solid #e2e8f0;
      background: #f8fafc;
      cursor: pointer;
      font-size: 11px;
      font-weight: 700;
      color: #475569;
      transition: all .15s;
      -webkit-user-select: none;
      user-select: none;
      text-align: center;
      line-height: 1.2;
    }

    .btn-mode .mode-icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 26px;
    }

    .btn-mode-scan .mode-icon {
      background: #dcfce7;
      color: #15803d;
    }

    .btn-mode-scan.active {
      border-color: #86efac;
      background: #f0fdf4;
      color: #15803d;
    }

    .btn-mode-isc .mode-icon {
      background: #ede9fe;
      color: #7c3aed;
    }

    .btn-mode-isc.active {
      border-color: #c4b5fd;
      background: #f5f3ff;
      color: #7c3aed;
    }

    /* camera select */
    .cam-select-wrap {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 8px;
    }

    .cam-select-wrap .cam-label {
      font-size: 10px;
      font-weight: 700;
      color: #94a3b8;
      white-space: nowrap;
      text-transform: uppercase;
      letter-spacing: .3px;
    }

    #cameraSelect {
      flex: 1;
      font-size: 12px;
      border: 1.5px solid #e2e8f0;
      border-radius: 8px;
      background: #f8fafc;
      padding: 5px 8px;
      color: #334155;
    }

    /* action row */
    .action-row {
      display: flex;
      gap: 8px;
      margin-bottom: 0;
    }

    .btn-stop-scan {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      padding: 10px;
      background: #fff;
      border: 2px solid #fecdd3;
      color: #ef4444;
      border-radius: 12px;
      font-weight: 700;
      font-size: 12px;
      cursor: pointer;
      transition: all .15s;
    }

    .btn-stop-scan:active {
      background: #fef2f2;
      transform: scale(.97);
    }

    .btn-start-cam {
      display: none;
      flex: 1;
      align-items: center;
      justify-content: center;
      gap: 5px;
      padding: 10px;
      background: #f97316;
      color: #fff;
      border: none;
      border-radius: 12px;
      font-weight: 700;
      font-size: 12px;
      cursor: pointer;
      transition: all .15s;
    }

    .btn-start-cam:active {
      transform: scale(.97);
      opacity: .9;
    }

    .btn-laporan {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      padding: 10px;
      background: #1e293b;
      color: #fff;
      border: none;
      border-radius: 12px;
      font-weight: 700;
      font-size: 12px;
      cursor: pointer;
      text-decoration: none;
      transition: all .15s;
    }

    .btn-laporan:hover {
      background: #0f172a;
      color: #fff;
    }

    .btn-laporan:active {
      transform: scale(.97);
    }

    /* ISC */
    .isc-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 8px;
      margin-bottom: 10px;
    }

    .btn-isc {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 52px;
      border-radius: 12px;
      border: 2px solid #e2e8f0;
      background: #f8fafc;
      font-size: 9px;
      font-weight: 700;
      text-transform: uppercase;
      cursor: pointer;
      gap: 3px;
      transition: all .15s;
      color: #64748b;
    }

    .btn-isc .bx {
      font-size: 18px;
    }

    .btn-isc.active {
      color: #fff;
      border-color: transparent;
    }

    .btn-isc-ijin.active {
      background: #06b6d4;
    }

    .btn-isc-sakit.active {
      background: #ef4444;
    }

    .btn-isc-cuti.active {
      background: #8b5cf6;
    }

    /* scan card */
    .scan-card {
      background: #f8fafc;
      border-radius: 14px;
      padding: 12px;
      border: 1.5px solid #e2e8f0;
      margin-bottom: 8px;
    }

    /* hasil scan redesign */
    .hasilscan-profile {
      display: flex;
      align-items: center;
      gap: 12px;
      padding-bottom: 14px;
      margin-bottom: 14px;
      border-bottom: 1.5px solid #f1f5f9;
    }

    .hasilscan-avatar {
      width: 62px;
      height: 62px;
      object-fit: cover;
      border-radius: 50%;
      border: 2.5px solid #e5e7eb;
      flex-shrink: 0;
    }

    .hasilscan-nama {
      font-size: 17px;
      font-weight: 700;
      color: #0f172a;
      line-height: 1.2;
    }

    .hasilscan-jabatan {
      font-size: 13px;
      color: #6b7280;
      margin-top: 3px;
    }

    .hasilscan-label {
      font-size: 10px;
      font-weight: 700;
      color: #94a3b8;
      text-transform: uppercase;
      letter-spacing: .5px;
      margin-bottom: 8px;
    }

    .scan-card-header {
      display: flex;
      align-items: center;
      gap: 6px;
      font-weight: 700;
      font-size: 13px;
      margin-bottom: 10px;
    }

    .form-label-sm {
      font-size: 10px;
      font-weight: 700;
      color: #94a3b8;
      text-transform: uppercase;
      letter-spacing: .4px;
      margin-bottom: 3px;
      display: block;
    }

    #hasilScan {
      display: none;
    }

    #hasilScan.show {
      display: block;
    }

    /* category picker */
    .kat-picker {
      display: flex;
      gap: 7px;
      margin-bottom: 10px;
    }

    .btn-kat-pick {
      flex: 1;
      padding: 10px 4px;
      border-radius: 10px;
      border: 2px solid #e2e8f0;
      background: #fff;
      cursor: pointer;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .5px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all .15s;
      color: #64748b;
      line-height: 1;
      text-align: center;
    }

    .btn-kat-pick:active {
      transform: scale(.95);
    }

    .btn-kat-pick.active {
      color: #fff;
      border-color: transparent;
      box-shadow: 0 3px 8px rgba(0, 0, 0, .15);
    }

    .btn-kat-pick.kat-regular.active {
      background: #10b981;
    }

    .btn-kat-pick.kat-backup.active {
      background: #f59e0b;
    }

    .btn-kat-pick.kat-lembur.active {
      background: #3b82f6;
    }

    /* confirm */
    .btn-proses {
      width: 100%;
      padding: 13px;
      border: none;
      border-radius: 12px;
      font-weight: 700;
      font-size: 14px;
      cursor: pointer;
      transition: all .15s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      background: #10b981;
      color: #fff;
      box-shadow: 0 4px 14px rgba(16, 185, 129, .28);
    }

    .btn-proses:active {
      transform: scale(.97);
      opacity: .9;
    }

    /* form controls */
    .form-control-sm,
    .form-select-sm {
      font-size: 13px;
      border-radius: 8px;
      border: 1.5px solid #e2e8f0;
      background: #fff;
      color: #1e293b;
    }

    .form-control-sm:focus,
    .form-select-sm:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    /* select2 */
    .select2-container--default .select2-selection--single {
      height: 36px;
      border: 1.5px solid #e2e8f0;
      border-radius: 8px;
      background: #fff;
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

    /* misc */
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

    /* SCANMANUAL */
    /* #manualInput {
      display: none;
    } */

    #formIjin,
    #formSakit,
    #formCuti {
      display: none;
    }
  </style>
</head>

<body>

  <!-- ─── FULLSCREEN CAMERA ─── -->
  <div id="cameraLayer">
    <div id="reader"></div>
  </div>

  <!-- scan corner frame overlay -->
  <div class="scan-corners" id="scanFrame">
    <div class="c tl"></div>
    <div class="c tr"></div>
    <div class="c bl"></div>
    <div class="c br"></div>
    <div class="scan-line"></div>
  </div>

  <!-- scan hint text -->
  <div class="scan-hint" id="scanHint">Arahkan kamera ke QR Code karyawan</div>

  <!-- ─── TOP BAR ─── -->
  <div class="cam-topbar">
    <a href="<?php echo base_url('Back_Absen'); ?>" class="back-btn">
      <img src="<?php echo base_url('file/logo/logo-sm.png'); ?>" alt="logo" style="width:26px;height:26px;object-fit:contain;">
    </a>
    <div class="topbar-brand">
      <div class="topbar-brand-name">PT RYAN CATERING</div>
      <div class="topbar-brand-sub">
        <span id="tglHeader"></span> &nbsp;&bull;&nbsp; <span id="clockHeader" style="color:#fbbf24;font-weight:700;"></span>
      </div>
    </div>
    <button class="cam-icon-btn" id="btnFlash" title="Flash" style="display:none;"><i class="bx bx-bolt-circle"></i></button>
  </div>

  <!-- ─── BOTTOM SHEET ─── -->
  <div class="bottom-sheet" id="bottomSheet">
    <div class="sheet-handle"></div>
    <div class="sheet-body">

      <!-- status pill -->
      <div id="cameraStatus" class="cam-status-pill">
        <span class="dot"></span>
        <span>Memulai kamera...</span>
      </div>

      <!-- mode buttons -->
      <div class="mode-row">
        <button id="btnModeScan" class="btn-mode btn-mode-scan active" type="button">
          <span class="mode-icon"><i class="bx bx-qr-scan"></i></span>
          Scan Absen
        </button>
        <button id="btnModeISC" class="btn-mode btn-mode-isc" type="button">
          <span class="mode-icon"><i class="bx bx-clipboard"></i></span>
          Ijin / Sakit / Cuti
        </button>
      </div>

      <!-- camera select -->
      <div class="cam-select-wrap" id="camSelectWrap">
        <span class="cam-label"><i class="bx bx-camera"></i></span>
        <select id="cameraSelect" class="form-select-sm">
          <option value="">Memuat kamera...</option>
        </select>
      </div>

      <!-- action buttons -->
      <div class="action-row" id="actionRow">
        <button id="btnStopScanning" class="btn-stop-scan" type="button">
          <i class="bx bx-stop-circle"></i> Stop
        </button>
        <button id="btnStartCamera" class="btn-start-cam" type="button">
          <i class="bx bx-camera"></i> Aktifkan
        </button>
        <a href="<?php echo base_url('Back_Absen/scan_laporan'); ?>" class="btn-laporan">
          <i class="bx bx-clipboard"></i> Laporan
        </a>
      </div>

      <!-- manual input (hidden) -->
      <div id="manualInput" class="scan-card mt-2" style="border:2px solid #e2e8f0;">
        <div class="scan-card-header text-secondary"><i class="bx bx-edit fs-5"></i> Input QR Manual</div>
        <div class="input-group">
          <input type="text" id="txtManualQR" class="form-control form-control-sm" placeholder="QR-2695" style="font-family:monospace;font-size:15px;border-radius:8px 0 0 8px;">
          <button id="btnSubmitManual" class="btn btn-success btn-sm fw-bold" style="border-radius:0 8px 8px 0;"><i class="bx bx-check-circle"></i></button>
        </div>
      </div>

      <!-- ISC panel -->
      <div id="panelIjinSakitCuti" style="display:none;" class="mt-2">
        <div class="isc-grid">
          <button id="btnIjin" class="btn-isc btn-isc-ijin" type="button"><i class="bx bx-message-square-detail"></i>IJIN</button>
          <button id="btnSakit" class="btn-isc btn-isc-sakit" type="button"><i class="bx bx-plus-medical"></i>SAKIT</button>
          <button id="btnCuti" class="btn-isc btn-isc-cuti" type="button"><i class="bx bx-calendar-x"></i>CUTI</button>
        </div>

        <!-- Form IJIN -->
        <div id="formIjin" class="scan-card" style="border:2px solid #67e8f9;">
          <div class="scan-card-header" style="color:#0891b2;"><i class="bx bx-message-square-detail"></i> Input Ijin</div>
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
          <button id="btnSaveIjin" class="btn btn-sm w-100 fw-bold" style="background:#06b6d4;color:#fff;border-radius:10px;padding:9px;"><i class="bx bx-save"></i> Simpan Ijin</button>
        </div>

        <!-- Form SAKIT -->
        <div id="formSakit" class="scan-card" style="border:2px solid #fca5a5;">
          <div class="scan-card-header text-danger"><i class="bx bx-plus-medical"></i> Input Sakit</div>
          <div class="mb-2">
            <label class="form-label-sm">Pilih Karyawan</label>
            <select id="selectSakitKaryawan" class="form-select form-select-sm w-100">
              <option value="">-- Pilih Karyawan --</option>
            </select>
          </div>
          <div class="mb-2">
            <label class="form-label-sm">Keterangan</label>
            <textarea id="txtKeteranganSakit" class="form-control form-control-sm" rows="2" placeholder="Keterangan sakit..."></textarea>
          </div>
          <button id="btnSaveSakit" class="btn btn-sm w-100 fw-bold" style="background:#ef4444;color:#fff;border-radius:10px;padding:9px;"><i class="bx bx-save"></i> Simpan Sakit</button>
        </div>

        <!-- Form CUTI -->
        <div id="formCuti" class="scan-card" style="border:2px solid #c4b5fd;position:relative;">
          <div class="scan-card-header" style="color:#7c3aed;"><i class="bx bx-calendar-x"></i> Input Cuti</div>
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
              <option value="">-- Pilih Pengganti (Opsional) --</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label-sm">Keterangan / Alasan Cuti <span style="color:#dc3545;">*</span></label>
            <textarea id="txtKeteranganCuti" class="form-control form-control-sm" rows="3" placeholder="Contoh: Cuti tahunan, keperluan keluarga, dll..." style="resize:none;"></textarea>
          </div>
          <button id="btnSaveCuti" class="btn btn-sm w-100 fw-bold" style="background:#8b5cf6;color:#fff;border-radius:10px;padding:9px;"><i class="bx bx-save"></i> Simpan Cuti</button>
        </div>
      </div><!-- /#panelIjinSakitCuti -->

      <!-- hasil scan -->
      <div id="hasilScan" class="scan-card mt-2">

        <!-- profile row -->
        <div class="hasilscan-profile">
          <img id="scanAvatar" src="<?php echo base_url('assets_back/images/users/avatar-1.jpg'); ?>" onerror="this.src='<?php echo base_url('assets_back/images/users/avatar-1.jpg'); ?>'" class="hasilscan-avatar" alt="avatar">
          <div style="flex:1;min-width:0;">
            <div id="namaKaryawan" class="hasilscan-nama">-</div>
            <div id="jabatanKaryawan" class="hasilscan-jabatan">-</div>
            <span id="labelPengganti" class="badge-kat" style="background:#fef3c7;color:#92400e;display:none;font-size:11px;margin-top:4px;display:inline-block;"><i class="bx bx-user-plus"></i> Pengganti</span>
          </div>
        </div>

        <!-- hidden nik for JS -->
        <div id="nikKaryawan" style="display:none;">-</div>

        <!-- category picker -->
        <div id="scanKategoriPicker">
          <div class="hasilscan-label">Absen Sebagai :</div>
          <div class="kat-picker">
            <button id="btnKatRegular" class="btn-kat-pick kat-regular" type="button">REGULAR</button>
            <button id="btnKatBackup" class="btn-kat-pick kat-backup" type="button">BACKUP</button>
            <button id="btnKatLembur" class="btn-kat-pick kat-lembur" type="button">OVERTIME</button>
          </div>
        </div>

        <!-- inline backup form -->
        <div id="inlineFormBackup" style="display:none;background:#fffbeb;border:1.5px solid #fde68a;border-radius:10px;padding:10px;margin-bottom:10px;">
          <div class="form-label-sm mb-1" style="color:#d97706;"><i class="bx bx-user-x"></i> Menggantikan siapa?</div>
          <select id="selectBackupKaryawan" class="form-select form-select-sm w-100 mb-2">
            <option value="">-- Pilih Karyawan yang Tidak Masuk --</option>
          </select>
          <div class="form-label-sm mb-1" style="color:#d97706;">Alasan</div>
          <textarea id="txtAlasanBackup" class="form-control form-control-sm" rows="2" placeholder="Contoh: Sakit, Ijin, dll"></textarea>
        </div>

        <!-- inline overtime form -->
        <div id="inlineFormLembur" style="display:none;background:#eff6ff;border:1.5px solid #93c5fd;border-radius:10px;padding:10px;margin-bottom:10px;">
          <div class="form-label-sm mb-1" style="color:#1d4ed8;"><i class="bx bx-time"></i> Keterangan Overtime</div>
          <textarea id="txtKeteranganLembur" class="form-control form-control-sm" rows="2" placeholder="Contoh: Project deadline, dll"></textarea>
        </div>

        <!-- backup display -->
        <div id="infoBackup" style="display:none;" class="mb-2 p-2 rounded-3" style="background:#fffbeb;border:1px solid #fde68a;">
          <p class="form-label-sm mb-1" style="color:#d97706;">MENGGANTIKAN</p>
          <div id="namaBackup" class="fw-bold text-warning-emphasis">-</div>
          <div id="alasanBackup" class="fst-italic" style="font-size:12px;color:#92400e;">-</div>
        </div>

        <!-- precheck inline badge -->
        <div id="precheckBadge" style="display:none;margin-bottom:10px;border-radius:10px;overflow:hidden;"></div>

        <!-- confirm -->
        <div id="scanConfirmSection" style="display:none;">
          <button id="btnProses" class="btn-proses" type="button">
            <i class="bx bx-check-circle"></i> Check-In
          </button>
        </div>
      </div><!-- /#hasilScan -->

    </div><!-- /.sheet-body -->
  </div><!-- /.bottom-sheet -->

  <!-- SCRIPTS -->
  <script src="<?php echo base_url('assets_back/libs/jquery/jquery.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.all.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets_back/libs/select2/js/select2.full.min.js'); ?>"></script>
  <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

  <script>
    const BASE_URL = '<?php echo base_url(); ?>';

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
      const tgl = document.getElementById('tglHeader');
      const clk = document.getElementById('clockHeader');
      if (tgl) tgl.textContent = now.toLocaleDateString('id-ID', dateOpts);
      if (clk) clk.textContent = now.toLocaleTimeString('id-ID', timeOpts);
      setTimeout(updateClock, 1000);
    })();
  </script>

  <?php $this->load->view('back/absen/V_Scan_js'); ?>

</body>

</html>