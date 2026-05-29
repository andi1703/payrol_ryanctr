<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <?php $this->load->view('back_partial/title-meta'); ?>
  <?php $this->load->view('back_partial/head-css'); ?>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    /* ─── Base reset for all dashboard cards ─────────────── */
    .db-card {
      border: none !important;
      border-radius: 16px !important;
      box-shadow: 0 2px 16px rgba(0, 0, 0, .07);
      transition: box-shadow .2s;
    }

    .db-card:hover {
      box-shadow: 0 6px 24px rgba(0, 0, 0, .12);
    }

    .db-card .db-card-header {
      border-radius: 16px 16px 0 0 !important;
      padding: 14px 18px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 8px;
    }

    .db-card .db-card-header h6 {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: .02em;
      margin: 0;
    }

    /* ─── Stat cards ──────────────────────────────────────── */
    .stat-card {
      border: none !important;
      border-radius: 16px !important;
      overflow: hidden;
      position: relative;
      transition: transform .18s, box-shadow .18s;
    }

    .stat-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 28px rgba(0, 0, 0, .18) !important;
    }

    .stat-card .card-body {
      padding: 1.1rem 1.3rem .9rem;
      position: relative;
      z-index: 1;
    }

    .stat-card .stat-icon-box {
      width: 46px;
      height: 46px;
      border-radius: 12px;
      background: rgba(255, 255, 255, .22);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      color: #fff;
      flex-shrink: 0;
    }

    .stat-card .stat-label {
      font-size: 10.5px;
      font-weight: 700;
      letter-spacing: .07em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, .80);
    }

    .stat-card .stat-value {
      font-size: 2rem;
      font-weight: 800;
      line-height: 1.1;
      color: #fff;
    }

    .stat-card .stat-pill {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      background: rgba(255, 255, 255, .20);
      color: rgba(255, 255, 255, .95);
      border-radius: 30px;
      padding: 2px 9px;
      font-size: 10.5px;
      font-weight: 600;
      margin-top: 6px;
      white-space: nowrap;
    }

    .stat-card .stat-divider {
      border-top: 1px solid rgba(255, 255, 255, .18);
      margin: 10px 0 8px;
    }

    /* Colour variants */
    .stat-card-blue {
      background: linear-gradient(140deg, #4e73df, #224abe) !important;
      box-shadow: 0 4px 18px rgba(78, 115, 223, .32) !important;
    }

    .stat-card-green {
      background: linear-gradient(140deg, #1cc88a, #13855c) !important;
      box-shadow: 0 4px 18px rgba(28, 200, 138, .32) !important;
    }

    .stat-card-teal {
      background: linear-gradient(140deg, #36b9cc, #1a7a8a) !important;
      box-shadow: 0 4px 18px rgba(54, 185, 204, .32) !important;
    }

    .stat-card-orange {
      background: linear-gradient(140deg, #f6c23e, #d4a017) !important;
      box-shadow: 0 4px 18px rgba(246, 194, 62, .32) !important;
    }

    .stat-card-red {
      background: linear-gradient(140deg, #e74a3b, #9e1c0e) !important;
      box-shadow: 0 4px 18px rgba(231, 74, 59, .32) !important;
    }

    /* ─── Chart card ──────────────────────────────────────── */
    .chart-card {
      border: none !important;
      border-radius: 16px !important;
      box-shadow: 0 2px 16px rgba(0, 0, 0, .07);
    }

    .chart-card .card-body {
      padding: 1rem 1.1rem .8rem;
    }

    /* Chart card fills full card height */
    .chart-card-wrap {
      min-height: 0;
    }

    .chart-card-wrap .card-body {
      padding: 12px;
    }

    .chart-container {
      position: relative;
      width: 100%;
      height: 420px;
      overflow: hidden;
    }

    .chart-container canvas {
      display: block !important;
    }

    @media(max-width:991.98px) {
      .chart-container {
        height: 300px;
      }
    }

    @media(max-width:575.98px) {
      .chart-container {
        height: 220px;
      }
    }

    /* ─── Absen detail list ───────────────────────────────── */
    .absen-list {
      max-height: 340px;
      overflow-y: auto;
      overflow-x: hidden;
    }

    /* Compact table inside absen-list */
    .absen-list table thead th {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .03em;
      text-transform: uppercase;
      padding: 5px 6px;
      border-bottom: 1px solid #dee2e6;
      white-space: nowrap;
    }

    .absen-list table tbody td {
      padding: 5px 6px;
      vertical-align: middle;
    }

    .absen-list table tbody tr:last-child td {
      border-bottom: none;
    }

    /* ─── Late table ──────────────────────────────────────── */
    .analytics-card {
      border: none !important;
      border-radius: 16px !important;
      box-shadow: 0 2px 16px rgba(0, 0, 0, .07);
    }

    .late-table-wrap {
      max-height: 420px;
      overflow-y: auto;
      scrollbar-width: thin;
      scrollbar-color: #dee2e6 transparent;
    }

    .late-table-wrap table thead th {
      position: sticky;
      top: 0;
      z-index: 2;
      background: #fff7f7;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .04em;
      text-transform: uppercase;
      color: #6b7280;
      padding: 7px 10px;
      border-bottom: 1.5px solid #fde8e8;
      white-space: nowrap;
    }

    .late-table-wrap table tbody td {
      padding: 7px 10px;
      vertical-align: middle;
      border-bottom: 1px solid #f9fafb;
      font-size: 12.5px;
    }

    .late-table-wrap table tbody tr:hover td {
      background: #fff8f5;
    }

    .badge-late-low {
      background: linear-gradient(135deg, #ffc107, #f59e0b);
      color: #000;
      border-radius: 20px;
      padding: 3px 9px;
      font-size: 11px;
      font-weight: 700;
    }

    .badge-late-mid {
      background: linear-gradient(135deg, #fd7e14, #ea580c);
      color: #fff;
      border-radius: 20px;
      padding: 3px 9px;
      font-size: 11px;
      font-weight: 700;
    }

    .badge-late-high {
      background: linear-gradient(135deg, #dc3545, #b91c1c);
      color: #fff;
      border-radius: 20px;
      padding: 3px 9px;
      font-size: 11px;
      font-weight: 700;
    }

    .late-bar {
      display: inline-block;
      height: 5px;
      border-radius: 3px;
      vertical-align: middle;
      margin-left: 5px;
      opacity: .7;
    }

    /* ── Belum Absen card ──────────────────────────────────── */
    #belum_absen_table {
      scrollbar-width: thin;
      scrollbar-color: #dee2e6 transparent;
    }

    .belum-absen-group-header {
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: #6b7280;
      padding: 5px 0 4px;
      border-bottom: 1.5px solid #e9ecef;
      margin-bottom: 6px;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .belum-absen-item {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 5px 6px;
      border-radius: 8px;
      margin-bottom: 2px;
      transition: background .12s;
    }

    .belum-absen-item:hover {
      background: #f8f9fa;
    }

    .belum-absen-avatar {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: linear-gradient(135deg, #667eea, #764ba2);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 13px;
      font-weight: 700;
      flex-shrink: 0;
    }

    /* ─── Cuti summary card ───────────────────────────────── */
    .cuti-card {
      border: none !important;
      border-radius: 16px !important;
      box-shadow: 0 2px 16px rgba(0, 0, 0, .07);
    }

    .cuti-card .card-header {
      border-radius: 16px 16px 0 0 !important;
    }

    #cuti_summary_table {
      font-size: 12.5px;
    }

    #cuti_summary_table .cuti-scroll-wrap {
      max-height: 420px;
      overflow-y: auto;
      position: relative;
      scrollbar-width: thin;
      scrollbar-color: #dee2e6 transparent;
    }

    #cuti_summary_table table {
      width: 100%;
      border-collapse: collapse;
    }

    #cuti_summary_table thead th {
      position: sticky;
      top: 0;
      z-index: 2;
      background: #f5f3ff;
      border-bottom: 2px solid #e9d5ff;
      font-size: 10.5px;
      font-weight: 700;
      letter-spacing: .05em;
      text-transform: uppercase;
      color: #6b7280;
      padding: 8px 10px;
      white-space: nowrap;
    }

    #cuti_summary_table td {
      padding: 7px 10px;
      vertical-align: middle;
      border-bottom: 1px solid #faf5ff;
    }

    #cuti_summary_table tbody tr:hover td {
      background: #fdf4ff;
    }

    .cuti-stat-pill {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 28px;
      padding: 2px 7px;
      border-radius: 20px;
      font-size: 11.5px;
      font-weight: 700;
    }

    .cuti-stat-hak {
      background: #ede9fe;
      color: #5b21b6;
    }

    .cuti-stat-pakai {
      background: #fee2e2;
      color: #991b1b;
    }

    .cuti-stat-pending {
      background: #fef9c3;
      color: #854d0e;
    }

    .cuti-stat-sisa-ok {
      background: #dcfce7;
      color: #166534;
    }

    .cuti-stat-sisa-warn {
      background: #fee2e2;
      color: #991b1b;
    }

    /* ─── Generic content card ────────────────────────────── */
    .content-card {
      border: none !important;
      border-radius: 16px !important;
      box-shadow: 0 2px 16px rgba(0, 0, 0, .07);
    }

    .content-card .card-header {
      border-radius: 16px 16px 0 0 !important;
    }

    /* ─── Section divider label ───────────────────────────── */
    .section-label {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: #6c757d;
      padding: 4px 0 8px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .section-label::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #dee2e6;
    }

    /* ─── Refresh btn style ───────────────────────────────── */
    .btn-icon-sm {
      width: 30px;
      height: 30px;
      padding: 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 8px;
      font-size: 15px;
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
              <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18"><?= isset($title) ? $title : 'Absen Dashboard' ?></h4>
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item active">Dashboard</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <!-- ── Section: Stat Cards ────────────────────────── -->
          <div class="section-label mb-1"><i class="bx bx-stats me-1"></i> Ringkasan Hari Ini</div>
          <div class="row g-3 mb-3">

            <!-- Total Absen -->
            <div class="col-xl col-md-4 col-6">
              <div class="card stat-card stat-card-blue h-100">
                <div class="card-body">
                  <div class="d-flex align-items-start justify-content-between">
                    <div>
                      <div class="stat-label">Total Absen</div>
                      <div class="stat-value mt-1" id="total_absen">0</div>
                    </div>
                    <div class="stat-icon-box"><i class="bx bx-calendar-check"></i></div>
                  </div>
                  <div class="stat-divider"></div>
                  <div class="stat-pill"><i class="bx bx-group me-1"></i><span id="hadir_sub">dari 0 karyawan</span></div>
                </div>
              </div>
            </div>

            <!-- Absen Masuk -->
            <div class="col-xl col-md-4 col-6">
              <div class="card stat-card stat-card-green h-100">
                <div class="card-body">
                  <div class="d-flex align-items-start justify-content-between">
                    <div>
                      <div class="stat-label">Absen Masuk</div>
                      <div class="stat-value mt-1" id="masuk_absen">0</div>
                    </div>
                    <div class="stat-icon-box"><i class="bx bx-log-in"></i></div>
                  </div>
                  <div class="stat-divider"></div>
                  <div class="stat-pill"><i class="bx bx-walk me-1"></i>Check-in hari ini</div>
                </div>
              </div>
            </div>

            <!-- Absen Pulang -->
            <div class="col-xl col-md-4 col-6">
              <div class="card stat-card stat-card-teal h-100">
                <div class="card-body">
                  <div class="d-flex align-items-start justify-content-between">
                    <div>
                      <div class="stat-label">Absen Pulang</div>
                      <div class="stat-value mt-1" id="pulang_absen">0</div>
                    </div>
                    <div class="stat-icon-box"><i class="bx bx-log-out"></i></div>
                  </div>
                  <div class="stat-divider"></div>
                  <div class="stat-pill"><i class="bx bx-run me-1"></i>Check-out hari ini</div>
                </div>
              </div>
            </div>

            <!-- Kehadiran Hari Ini -->
            <div class="col-xl col-md-4 col-6">
              <div class="card stat-card stat-card-orange h-100">
                <div class="card-body">
                  <div class="d-flex align-items-start justify-content-between">
                    <div>
                      <div class="stat-label">Kehadiran</div>
                      <div class="stat-value mt-1" id="avg_kehadiran">0%</div>
                    </div>
                    <div class="stat-icon-box"><i class="bx bx-trending-up"></i></div>
                  </div>
                  <div class="stat-divider"></div>
                  <div class="stat-pill" id="kehadiran_sub"><i class="bx bx-group me-1"></i>dari 0 karyawan</div>
                </div>
              </div>
            </div>

            <!-- Karyawan Terlambat -->
            <div class="col-xl col-md-4 col-6">
              <div class="card stat-card stat-card-red h-100">
                <div class="card-body">
                  <div class="d-flex align-items-start justify-content-between">
                    <div>
                      <div class="stat-label">Terlambat</div>
                      <div class="stat-value mt-1" id="total_terlambat">0</div>
                    </div>
                    <div class="stat-icon-box"><i class="bx bx-alarm-exclamation"></i></div>
                  </div>
                  <div class="stat-divider"></div>
                  <div class="d-flex gap-1 flex-wrap mt-1">
                    <span class="stat-pill p-0 px-1" style="font-size:10px;"><span id="stat_late_low">0</span> ringan</span>
                    <span class="stat-pill p-0 px-1" style="font-size:10px;"><span id="stat_late_high">0</span> berat</span>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <!-- ── Section: Grafik & Aktivitas ───────────────── -->
          <div class="section-label mt-3 mb-1"><i class="bx bx-line-chart me-1"></i> Grafik &amp; Aktivitas</div>
          <div class="row g-3 mb-3">

            <!-- Chart -->
            <div class="col-xl-8 col-12">
              <div class="db-card chart-card-wrap card h-100">
                <div class="db-card-header text-white" style="background:linear-gradient(140deg,#667eea,#764ba2);">
                  <h6 class="text-white mb-0"><i class="bx bx-bar-chart-alt-2 me-2"></i> Grafik Kehadiran <span id="chart_period_label">7 Hari</span> Terakhir</h6>
                  <div class="d-flex align-items-center gap-2">
                    <small class="text-white d-none d-sm-inline" style="font-size:10.5px;opacity:.75;">Update otomatis setiap menit</small>
                    <div class="btn-group btn-group-sm" role="group">
                      <button type="button" class="btn btn-chart-period active" data-hari="7" style="background:rgba(255,255,255,.30);color:#fff;border:1px solid rgba(255,255,255,.4);font-size:11px;font-weight:700;border-radius:6px 0 0 6px;">7 Hari</button>
                      <button type="button" class="btn btn-chart-period" data-hari="30" style="background:rgba(255,255,255,.12);color:rgba(255,255,255,.8);border:1px solid rgba(255,255,255,.4);font-size:11px;font-weight:600;border-radius:0 6px 6px 0;">30 Hari</button>
                    </div>
                  </div>
                </div>
                <div class="card-body px-3 pt-2 pb-2">
                  <div class="chart-container">
                    <canvas id="absenTrend"></canvas>
                  </div>
                </div>
              </div>
            </div>

            <!-- Log Absen Hari Ini -->
            <div class="col-xl-4 col-12">
              <div class="db-card card h-100">
                <div class="db-card-header text-white" style="background:linear-gradient(140deg,#11998e,#38ef7d);">
                  <div>
                    <h6 class="text-white mb-0"><i class="bx bx-list-ul me-2"></i> Detail Absen Hari Ini</h6>
                    <small id="last_updated" class="text-white" style="font-size:10.5px;opacity:.75;">—</small>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-icon-sm btn-light" id="btn_refresh" title="Refresh"><i class="bx bx-refresh"></i></button>
                    <button class="btn btn-sm btn-light py-0 px-2" id="btn_toggle_rows" style="font-size:11px;">Tampilkan Semua</button>
                  </div>
                </div>
                <div class="card-body px-3 pt-2 pb-2">
                  <!-- Summary pills -->
                  <!-- <div class="d-flex align-items-center gap-2 flex-wrap mb-2 mt-1">
                    <span class="badge rounded-pill" id="pill_total" style="background:#e9ecef;color:#374151;font-size:11.5px;font-weight:700;">Total: 0</span>
                    <span class="badge rounded-pill" id="pill_hadir" style="background:#d1fae5;color:#065f46;font-size:11.5px;font-weight:700;">HADIR: 0</span>
                    <span class="badge rounded-pill" id="pill_telat" style="background:#fef3c7;color:#92400e;font-size:11.5px;font-weight:700;">Telat: 0</span>
                  </div> -->
                  <!-- Search -->
                  <!-- <div class="mb-2">
                    <input type="text" id="absen_search" class="form-control form-control-sm" placeholder="&#x1F50D; Cari nama karyawan..." style="font-size:12px;border-radius:8px;">
                  </div> -->
                  <div id="absen_loader" class="text-center my-3" style="display:none;">
                    <div class="spinner-border spinner-border-sm text-success" role="status"></div>
                    <div class="mt-1 text-muted" style="font-size:12px;">Memuat data...</div>
                  </div>
                  <div id="absen_table" class="absen-list">Tidak ada data</div>
                </div>
              </div>
            </div>

          </div>

          <!-- ── Section: Pie Chart Kehadiran ─────────────────── -->
          <div class="section-label mt-3 mb-1"><i class="bx bx-pie-chart-alt-2 me-1"></i> Persentase Kehadiran Hari Ini</div>
          <div class="row g-3 mb-3">
            <div class="col-xl-4 col-md-6 col-12">
              <div class="db-card chart-card-wrap card h-100">
                <div class="db-card-header text-white" style="background:linear-gradient(140deg,#f093fb,#f5576c);">
                  <h6 class="text-white mb-0"><i class="bx bx-pie-chart-alt-2 me-2"></i> Distribusi Kehadiran</h6>
                  <small class="text-white" style="font-size:10.5px;opacity:.75;" id="pie_updated">—</small>
                </div>
                <div class="card-body px-3 pt-3 pb-3">
                  <div style="position:relative;height:260px;">
                    <canvas id="kehadiranPie"></canvas>
                  </div>
                  <div id="pie_legend" class="d-flex flex-wrap justify-content-center gap-2 mt-3"></div>
                </div>
              </div>
            </div>
            <div class="col-xl-8 col-md-6 col-12">
              <div class="db-card card h-100">
                <div class="db-card-header text-white" style="background:linear-gradient(140deg,#4e73df,#224abe);">
                  <h6 class="text-white mb-0"><i class="bx bx-bar-chart me-2"></i> Rincian Persentase Kehadiran</h6>
                </div>
                <div class="card-body px-4 pt-3 pb-3 d-flex flex-column justify-content-center">
                  <div id="pie_stats_breakdown">
                    <div class="text-muted text-center py-3">Memuat data...</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- ── Section: Analitik, Cuti & Belum Absen ─────────── -->
          <div class="section-label mt-3 mb-1"><i class="bx bx-bar-chart-alt-2 me-1"></i> Analitik, Hak Cuti &amp; Belum Absen</div>
          <div class="row g-3">

            <!-- Daftar Terlambat -->
            <div class="col-xl-4 col-12">
              <div class="db-card card h-100">
                <div class="db-card-header" style="background:linear-gradient(135deg,#f12711 0%,#f5af19 100%);">
                  <div class="d-flex align-items-center gap-2">
                    <div style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                      <i class="bx bx-alarm-exclamation text-white" style="font-size:18px;"></i>
                    </div>
                    <div>
                      <h6 class="text-white mb-0" style="font-size:13px;font-weight:700;">Karyawan Terlambat</h6>
                      <div style="font-size:11px;color:rgba(255,255,255,.7);">Hari ini</div>
                    </div>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <small class="text-white" id="late_updated" style="font-size:10.5px;opacity:.7;">&mdash;</small>
                    <button class="btn btn-icon-sm" id="btn_late_refresh" title="Refresh" style="background:rgba(255,255,255,.2);color:#fff;border:none;"><i class="bx bx-refresh"></i></button>
                  </div>
                </div>
                <div class="card-body px-3 pt-2 pb-2">
                  <div class="d-flex align-items-center gap-2 flex-wrap mb-2 pt-1">
                    <small class="text-muted fw-semibold" id="late_count_info" style="font-size:11.5px;">0 karyawan terlambat</small>
                    <span class="badge badge-late-low">Ringan &lt;30 mnt</span>
                    <span class="badge badge-late-high">Berat &ge;30 mnt</span>
                  </div>
                  <div id="late_loader" class="text-center my-3" style="display:none;">
                    <div class="spinner-border spinner-border-sm text-danger" role="status"></div>
                    <div class="mt-1 text-muted" style="font-size:12px;">Memuat...</div>
                  </div>
                  <div id="late_table" class="late-table-wrap">Tidak ada data</div>
                </div>
              </div>
            </div>

            <!-- Ringkasan Hak Cuti Karyawan -->
            <div class="col-xl-5 col-12">
              <div class="db-card cuti-card card h-100">
                <div class="db-card-header" style="background:linear-gradient(135deg,#4776e6 0%,#8e54e9 100%);">
                  <div class="d-flex align-items-center gap-2">
                    <div style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                      <i class="bx bx-calendar-check text-white" style="font-size:18px;"></i>
                    </div>
                    <div>
                      <h6 class="text-white mb-0" style="font-size:13px;font-weight:700;">Ringkasan Hak Cuti Karyawan</h6>
                      <small class="text-white fw-semibold" id="cuti_rows_count" style="font-size:11px;opacity:.8;">0 entri</small>
                    </div>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <div class="form-check form-switch mb-0 d-flex align-items-center gap-1">
                      <input class="form-check-input" type="checkbox" id="filter_show_all" style="cursor:pointer;">
                      <label class="form-check-label text-white small" for="filter_show_all" style="opacity:.8;font-size:11.5px;">Semua karyawan</label>
                    </div>
                    <button id="btn_cuti_refresh" class="btn btn-icon-sm" title="Refresh" style="background:rgba(255,255,255,.2);color:#fff;border:none;"><i class="bx bx-refresh"></i></button>
                  </div>
                </div>
                <div id="cuti_summary_card" class="card-body px-3 pt-2 pb-2">
                  <div id="cuti_summary_loader" class="text-center my-3" style="display:none;">
                    <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                    <div class="mt-1 text-muted" style="font-size:12px;">Memuat data cuti...</div>
                  </div>
                  <div id="cuti_summary_table">Tidak ada data</div>
                </div>
              </div>
            </div>

            <!-- Karyawan Belum Absen -->
            <div class="col-xl-3 col-12">
              <div class="db-card card h-100">
                <div class="db-card-header" style="background:linear-gradient(135deg,#434343 0%,#000000 100%);">
                  <div class="d-flex align-items-center gap-2">
                    <div style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                      <i class="bx bx-user-x text-white" style="font-size:18px;"></i>
                    </div>
                    <div>
                      <div class="d-flex align-items-center gap-2">
                        <h6 class="text-white mb-0" style="font-size:13px;font-weight:700;">Karyawan Belum Absen Hari Ini</h6>
                        <span id="belum_absen_count" class="d-inline-flex align-items-center px-2 py-0" style="background:rgba(255,255,255,.2);border-radius:20px;font-size:11.5px;font-weight:700;color:#fff;">0 orang</span>
                      </div>
                      <div style="font-size:11px;color:rgba(255,255,255,.6);">Daftar karyawan yang belum scan masuk</div>
                    </div>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-icon-sm" id="btn_belum_absen_refresh" title="Refresh" style="background:rgba(255,255,255,.15);color:#fff;border:none;"><i class="bx bx-refresh"></i></button>
                  </div>
                </div>
                <div class="card-body px-3 pt-2 pb-2">
                  <div id="belum_absen_loader" class="text-center my-3" style="display:none;">
                    <div class="spinner-border spinner-border-sm text-secondary" role="status"></div>
                    <div class="mt-1 text-muted" style="font-size:12px;">Memuat...</div>
                  </div>
                  <div id="belum_absen_table" style="max-height:420px;overflow-y:auto;overflow-x:hidden;scrollbar-width:thin;scrollbar-color:#dee2e6 transparent;">Tidak ada data</div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
    <div style="height:40px;"></div>

    <?php $this->load->view('back_partial/footer'); ?>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>
  <?php $this->load->view('dashboard/dashboard_absen_js'); ?>

</body>

</html>