<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta'); ?>
  <?php $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    /* ── Summary Cards ─────────────────────────── */
    .stat-row {
      display: flex;
      gap: 16px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .stat-card {
      flex: 1;
      min-width: 200px;
      border-radius: 12px;
      padding: 14px 18px;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .stat-card .ico {
      font-size: 30px;
      opacity: .8;
      flex-shrink: 0;
    }

    .stat-card .info .lbl {
      font-size: 10px;
      opacity: .85;
      text-transform: uppercase;
      letter-spacing: .5px;
      font-weight: 600;
    }

    .stat-card .info .val {
      font-size: 18px;
      font-weight: 800;
      margin-top: 3px;
      line-height: 1;
    }

    .stat-card.c1 {
      background: linear-gradient(135deg, #4a6cf7, #7c4dff);
    }

    .stat-card.c2 {
      background: linear-gradient(135deg, #059669, #34d399);
    }

    .stat-card.c3 {
      background: linear-gradient(135deg, #dc2626, #f87171);
    }

    .stat-card.c4 {
      background: linear-gradient(135deg, #1a1a2e, #4a6cf7);
    }

    /* ── Main Panel ────────────────────────────── */
    .main-panel {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0, 0, 0, .12);
    }

    /* ── Top Bar ───────────────────────────────── */
    .top-bar {
      background: #1a1a2e;
      padding: 12px 18px;
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .year-nav {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .btn-year {
      background: rgba(255, 255, 255, .12);
      border: 1px solid rgba(255, 255, 255, .2);
      color: #fff;
      width: 30px;
      height: 30px;
      border-radius: 7px;
      font-size: 16px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background .15s;
      flex-shrink: 0;
      line-height: 1;
    }

    .btn-year:hover {
      background: rgba(255, 255, 255, .25);
    }

    #labelTahun {
      color: #fff;
      font-size: 18px;
      font-weight: 800;
      min-width: 52px;
      text-align: center;
    }

    .vdiv {
      width: 1px;
      height: 26px;
      background: rgba(255, 255, 255, .2);
      flex-shrink: 0;
    }

    .jab-select {
      background: rgba(255, 255, 255, .1);
      border: 1px solid rgba(255, 255, 255, .2);
      color: #fff;
      border-radius: 7px;
      padding: 5px 10px;
      font-size: 13px;
      min-width: 160px;
    }

    .jab-select option {
      background: #1a1a2e;
      color: #fff;
    }

    /* Toolbar on right */
    .tb-actions {
      margin-left: auto;
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }

    .tb-actions .btn {
      font-size: 12px;
      padding: 5px 14px;
      border-radius: 7px;
      font-weight: 600;
    }

    .tb-info {
      color: rgba(255, 255, 255, .55);
      font-size: 11px;
      max-width: 260px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    /* ── Month Tabs ────────────────────────────── */
    .month-tabs {
      background: #16213e;
      display: flex;
      overflow-x: auto;
      scrollbar-width: none;
      border-bottom: 3px solid #4a6cf7;
      padding: 0 4px;
    }

    .month-tabs::-webkit-scrollbar {
      display: none;
    }

    .m-tab {
      flex: 1;
      min-width: 52px;
      padding: 10px 6px;
      font-size: 12px;
      font-weight: 700;
      color: rgba(255, 255, 255, .4);
      cursor: pointer;
      border-bottom: 3px solid transparent;
      margin-bottom: -3px;
      white-space: nowrap;
      text-align: center;
      transition: color .2s, background .2s, border-color .2s;
      user-select: none;
    }

    .m-tab:hover {
      color: rgba(255, 255, 255, .8);
      background: rgba(255, 255, 255, .05);
    }

    .m-tab.active {
      color: #fff;
      border-bottom-color: #4a6cf7;
      background: rgba(74, 108, 247, .2);
    }

    /* ── Table Area ────────────────────────────── */
    .table-area-wrap {
      background: #fff;
    }

    #tblGaji {
      font-size: 13px;
      width: 100%;
    }

    #tblGaji thead th {
      background: #f8faff;
      color: #374151;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .4px;
      text-transform: uppercase;
      padding: 11px 14px;
      white-space: nowrap;
      border-bottom: 2px solid #e5e7eb;
      border-top: none;
    }

    #tblGaji tbody td {
      padding: 10px 14px;
      vertical-align: middle;
      border-color: #f3f4f6;
    }

    #tblGaji tbody tr:hover td {
      background: #f5f7ff;
    }

    #tblGaji tfoot td {
      background: #f1f5f9;
      font-weight: 700;
      font-size: 13px;
      border-top: 2px solid #e2e8f0;
      padding: 10px 14px;
    }

    .td-nama {
      font-weight: 700;
      font-size: 13px;
      line-height: 1.3;
    }

    .td-jab {
      font-size: 11px;
      color: #94a3b8;
      font-weight: 600;
    }

    .td-rp {
      font-weight: 700;
      font-family: monospace;
      font-size: 13px;
    }

    .td-rp.green {
      color: #059669;
    }

    .td-rp.red {
      color: #dc2626;
    }

    .td-rp.navy {
      color: #1e293b;
    }

    .badge-draft {
      background: #fef9c3;
      color: #a16207;
      font-size: 10px;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 5px;
    }

    .badge-final {
      background: #dcfce7;
      color: #166534;
      font-size: 10px;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 5px;
    }

    .badge-new {
      background: #e0e7ff;
      color: #3730a3;
      font-size: 10px;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 5px;
    }

    .btn-aksi {
      font-size: 12px;
      padding: 4px 9px;
      border-radius: 6px;
    }

    /* ── States ────────────────────────────────── */
    #emptyState,
    #loadingState {
      text-align: center;
      padding: 60px 20px;
      color: #94a3b8;
    }

    #emptyState i,
    #loadingState i {
      font-size: 3rem;
      display: block;
      margin-bottom: 10px;
      opacity: .35;
    }

    #emptyState p,
    #loadingState p {
      font-size: 14px;
      font-weight: 600;
      color: #6b7280;
      margin: 0;
    }

    /* ── Modal Edit Modern ─────────────────────── */
    #modalDetailGaji .modal-content {
      border-radius: 20px;
      overflow: hidden;
      border: none
    }

    .mdg-header {
      background: #1e1e2d;
      padding: 24px 28px 20px;
      position: relative;
      overflow: hidden
    }

    .mdg-header::after {
      content: '';
      position: absolute;
      top: -40px;
      right: -40px;
      width: 160px;
      height: 160px;
      background: rgba(99, 102, 241, .15);
      border-radius: 50%;
      pointer-events: none
    }

    .mdg-avatar {
      width: 48px;
      height: 48px;
      border-radius: 14px;
      background: linear-gradient(135deg, #6366f1, #8b5cf6);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      color: #fff;
      flex-shrink: 0
    }

    .mdg-name {
      font-size: 18px;
      font-weight: 800;
      color: #fff;
      margin: 0;
      letter-spacing: -.2px
    }

    .mdg-sub {
      color: #94a3b8;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: .15em;
      text-transform: uppercase;
      margin-top: 4px
    }

    .mdg-summary {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      margin-top: 16px;
      position: relative;
      z-index: 1
    }

    .mdg-sum-box {
      background: rgba(255, 255, 255, .06);
      border: 1px solid rgba(255, 255, 255, .1);
      border-radius: 14px;
      padding: 8px 16px;
      text-align: center;
      flex: 1;
      min-width: 80px
    }

    .mdg-sum-box.hl {
      background: #6366f1;
      border-color: #6366f1;
      box-shadow: 0 4px 14px rgba(99, 102, 241, .35)
    }

    .mdg-sum-label {
      font-size: 9px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .12em;
      display: block;
      margin-bottom: 3px
    }

    .mdg-sum-label.g {
      color: #34d399
    }

    .mdg-sum-label.r {
      color: #f87171
    }

    .mdg-sum-label.w {
      color: #c7d2fe
    }

    .mdg-sum-val {
      font-size: 12px;
      font-weight: 700;
      color: #fff
    }

    .mdg-body {
      padding: 24px 28px
    }

    .mdg-sec-head {
      display: flex;
      align-items: center;
      gap: 8px;
      border-bottom: 1px solid #f1f5f9;
      padding-bottom: 10px;
      margin-bottom: 14px
    }

    .mdg-sec-icon {
      width: 28px;
      height: 28px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      flex-shrink: 0
    }

    .mdg-sec-icon.g {
      background: #ecfdf5;
      color: #059669
    }

    .mdg-sec-icon.r {
      background: #fef2f2;
      color: #dc2626
    }

    .mdg-sec-title {
      font-size: 12px;
      font-weight: 800;
      color: #1e293b;
      letter-spacing: -.1px
    }

    .mdg-fc {
      background: #fff;
      border: 1.5px solid #e2e8f0;
      border-radius: 12px;
      padding: 10px 14px;
      transition: border-color .15s, box-shadow .15s
    }

    .mdg-fc:focus-within {
      border-color: #6366f1;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, .1)
    }

    .mdg-fc label {
      display: block;
      font-size: 9px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .12em;
      color: #94a3b8;
      margin-bottom: 3px
    }

    .mdg-fc .fi {
      display: flex;
      align-items: center
    }

    .mdg-fc .rp {
      font-size: 10px;
      font-weight: 700;
      color: #cbd5e1;
      margin-right: 4px;
      flex-shrink: 0
    }

    .mdg-fc input {
      width: 100%;
      border: none;
      outline: none;
      background: transparent;
      font-size: 15px;
      font-weight: 800;
      color: #1e293b;
      text-align: right;
      font-family: inherit
    }

    .mdg-fc input.rv {
      color: #ef4444
    }

    .mdg-footer-inner {
      margin-top: 20px;
      padding-top: 16px;
      border-top: 1px solid #f1f5f9;
      display: flex;
      gap: 16px;
      flex-wrap: wrap;
      align-items: flex-end
    }

    .mdg-cat {
      flex: 1;
      min-width: 160px
    }

    .mdg-stat {
      width: 180px;
      flex-shrink: 0
    }

    .mdg-flabel {
      font-size: 9px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .12em;
      color: #94a3b8;
      display: block;
      margin-bottom: 6px
    }

    .mdg-cat textarea {
      width: 100%;
      background: #f8fafc;
      border: 1.5px solid #e2e8f0;
      border-radius: 12px;
      padding: 10px 12px;
      font-size: 12px;
      font-family: inherit;
      outline: none;
      resize: none;
      transition: border-color .15s
    }

    .mdg-cat textarea:focus {
      border-color: #6366f1;
      background: #fff
    }

    .mdg-stat .ss {
      position: relative
    }

    .mdg-stat select {
      width: 100%;
      background: #0f172a;
      color: #fff;
      border: none;
      border-radius: 12px;
      padding: 10px 36px 10px 14px;
      font-size: 12px;
      font-weight: 700;
      font-family: inherit;
      outline: none;
      cursor: pointer;
      appearance: none
    }

    .mdg-stat .sv {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: #64748b;
      pointer-events: none;
      font-size: 14px
    }

    .mdg-modal-footer {
      background: #f8fafc;
      padding: 14px 20px;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      border-top: 1px solid #e9ecef
    }

    .mdg-btn-cancel {
      padding: 10px 20px;
      background: #f1f5f9;
      color: #64748b;
      font-weight: 700;
      font-size: 13px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      font-family: inherit;
      transition: background .15s
    }

    .mdg-btn-cancel:hover {
      background: #e2e8f0
    }

    .mdg-btn-save {
      padding: 10px 24px;
      background: #6366f1;
      color: #fff;
      font-weight: 800;
      font-size: 13px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      box-shadow: 0 4px 14px rgba(99, 102, 241, .3);
      transition: background .15s;
      display: flex;
      align-items: center;
      gap: 8px;
      font-family: inherit
    }

    .mdg-btn-save:hover {
      background: #4f46e5
    }

    .mdg-btn-save:disabled {
      opacity: .6;
      cursor: not-allowed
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

          <!-- Page Title -->
          <div class="row mb-3">
            <div class="col-12">
              <div class="page-title-box d-flex align-items-center justify-content-between">
                <div>
                  <h4 class="mb-0 font-size-18">Penggajian Bulanan</h4>
                  <p class="text-muted mb-0 mt-1">Rekapitulasi gaji karyawan bulanan per periode</p>
                </div>
                <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                  <li class="breadcrumb-item active">Penggajian Bulanan</li>
                </ol>
              </div>
            </div>
          </div>

          <!-- Summary Cards (hidden until data loaded) -->
          <div class="stat-row d-none" id="summaryWrap">
            <div class="stat-card c1">
              <i class="bx bx-group ico"></i>
              <div class="info">
                <div class="lbl">Total Karyawan</div>
                <div class="val" id="sumKaryawan">0</div>
              </div>
            </div>
            <div class="stat-card c2">
              <i class="bx bx-trending-up ico"></i>
              <div class="info">
                <div class="lbl">Total Pendapatan</div>
                <div class="val" id="sumPendapatan">Rp 0</div>
              </div>
            </div>
            <div class="stat-card c3">
              <i class="bx bx-minus-circle ico"></i>
              <div class="info">
                <div class="lbl">Total Potongan</div>
                <div class="val" id="sumPotongan">Rp 0</div>
              </div>
            </div>
            <div class="stat-card c4">
              <i class="bx bx-wallet ico"></i>
              <div class="info">
                <div class="lbl">Total Gaji Bersih</div>
                <div class="val" id="sumBersih">Rp 0</div>
              </div>
            </div>
          </div>

          <!-- Main Panel -->
          <div class="main-panel">

            <!-- Top Bar: year nav + jabatan + toolbar (right) -->
            <div class="top-bar">
              <div class="year-nav">
                <button class="btn-year" id="btnPrevYear">&#8249;</button>
                <span id="labelTahun"><?php echo date('Y'); ?></span>
                <button class="btn-year" id="btnNextYear">&#8250;</button>
              </div>
              <div class="vdiv"></div>
              <select id="inputJabatan" class="jab-select">
                <option value="">-- Semua Jabatan --</option>
                <?php foreach ($jabatan_list as $j) : ?>
                  <option value="<?php echo htmlspecialchars($j['jabatan']); ?>">
                    <?php echo htmlspecialchars($j['jabatan']); ?>
                  </option>
                <?php endforeach; ?>
              </select>

              <!-- Toolbar (hidden until data loaded) -->
              <div class="tb-actions d-none" id="toolbarWrap">
                <button class="btn btn-success btn-sm" id="btnSimpanSemua">
                  <i class="bx bx-save me-1"></i>Simpan Semua
                </button>
                <button class="btn btn-info btn-sm text-white" id="btnExcel">
                  <i class="bx bx-table me-1"></i>Excel
                </button>

                <!-- Tombol WA Otomatis -->
                <button class="btn btn-sm" id="btnKirimWA" style="background:#25d366;color:#fff;border-radius:7px;">
                  <i class="bx bx-bot me-1"></i><span id="lblBtnWA">Kirim Semua WA Otomatis</span>
                </button>

                <a class="btn btn-sm btn-outline-secondary" href="<?php echo base_url('Back_Penggajian_Bulanan/wa_setup'); ?>" target="_blank" title="Setup WA Service">
                  <i class="bx bx-cog"></i>
                </a>
                <span class="tb-info" id="infoSaved"></span>
              </div>
            </div>

            <!-- Month Tabs -->
            <div class="month-tabs" id="monthTabs">
              <?php
              $bln = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
              $curM = (int) date('n');
              foreach ($bln as $i => $b) :
                $active = ($i + 1 === $curM) ? ' active' : '';
              ?>
                <div class="m-tab<?php echo $active; ?>" data-month="<?php echo $i + 1; ?>">
                  <?php echo $b; ?>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Table Area -->
            <div class="table-area-wrap">
              <div id="loadingState">
                <i class="bx bx-loader-alt bx-spin"></i>
                <p>Memuat data...</p>
              </div>
              <div id="emptyState" style="display:none">
                <i class="bx bx-spreadsheet" id="emptyIcon"></i>
                <p id="emptyMsg">Pilih bulan lalu klik tombol di bawah untuk memuat data.</p>
                <button class="btn btn-primary mt-3" id="btnBuatData" style="display:none">
                  <i class="bx bx-refresh me-1"></i>Buat Data Gaji
                </button>
              </div>
              <div id="tableArea" style="display:none; overflow-x:auto;">
                <table class="table table-hover mb-0" id="tblGaji">
                  <thead>
                    <tr>
                      <th style="width:36px;text-align:center;">
                        <input type="checkbox" id="chkAll" title="Pilih Semua">
                      </th>
                      <th style="width:40px">No</th>
                      <th>Nama Karyawan</th>
                      <th class="text-end">Total Pendapatan</th>
                      <th class="text-end">Total Potongan</th>
                      <th class="text-end">Gaji Diterima</th>
                      <th class="text-center">Status</th>
                      <th class="text-center" style="min-width:180px">Aksi</th>
                    </tr>
                  </thead>
                  <tbody id="tbodyGaji"></tbody>
                  <tfoot>
                    <tr>
                      <td></td>
                      <td colspan="2" class="ps-3">TOTAL</td>
                      <td class="text-end" id="footPendapatan">-</td>
                      <td class="text-end" id="footPotongan">-</td>
                      <td class="text-end" id="footBersih">-</td>
                      <td></td>
                      <td></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>

          </div><!-- /main-panel -->

        </div><!-- /container-fluid -->
      </div><!-- /page-content -->
      <?php $this->load->view('back_partial/footer'); ?>
    </div><!-- /main-content -->
  </div><!-- /layout-wrapper -->

  <?php $this->load->view('back_partial/vendor-scripts'); ?>
  <script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>

  <!-- ── Modal Detail Keuangan ─────────────────────────────────────────── -->
  <div class="modal fade" id="modalDetailGaji" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">

        <!-- HEADER -->
        <div class="mdg-header">
          <div style="display:flex;justify-content:space-between;align-items:flex-start;position:relative;z-index:1">
            <div style="display:flex;align-items:center;gap:14px">
              <div class="mdg-avatar"><i class="bx bx-user"></i></div>
              <div>
                <p class="mdg-name" id="mdgNama">Memuat...</p>
                <p class="mdg-sub" id="mdgSub"></p>
              </div>
            </div>
            <button type="button" class="close" data-dismiss="modal" style="color:#fff;opacity:.7;font-size:22px;background:none;border:none;line-height:1;padding:0">&times;</button>
          </div>
          <!-- Summary cards -->
          <div class="mdg-summary">
            <div class="mdg-sum-box">
              <span class="mdg-sum-label g">Pendapatan</span>
              <div class="mdg-sum-val" id="mdgTotPdp">—</div>
            </div>
            <div class="mdg-sum-box">
              <span class="mdg-sum-label r">Potongan</span>
              <div class="mdg-sum-val" id="mdgTotPot">—</div>
            </div>
            <div class="mdg-sum-box hl">
              <span class="mdg-sum-label w">Gaji Bersih</span>
              <div class="mdg-sum-val" id="mdgBersih" style="font-size:14px;font-weight:900">—</div>
            </div>
          </div>
        </div>

        <!-- BODY -->
        <div class="modal-body p-0">
          <form id="formDetailGaji">
            <input type="hidden" id="mdgId">
            <div class="mdg-body">
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

                <!-- Kolom Pendapatan -->
                <div>
                  <div class="mdg-sec-head">
                    <div class="mdg-sec-icon g"><i class="bx bx-plus-circle"></i></div>
                    <span class="mdg-sec-title">Pendapatan</span>
                  </div>
                  <div style="display:flex;flex-direction:column;gap:10px">
                    <div class="mdg-fc">
                      <label>Gaji Pokok</label>
                      <div class="fi"><span class="rp">Rp</span>
                        <input type="text" class="inp-rp" id="mdgGajiPokok" name="gaji_pokok" placeholder="0">
                      </div>
                    </div>
                    <div class="mdg-fc">
                      <label>Lembur</label>
                      <div class="fi"><span class="rp">Rp</span>
                        <input type="text" class="inp-rp" id="mdgLembur" name="lembur" placeholder="0">
                      </div>
                    </div>
                    <div class="mdg-fc">
                      <label>THR</label>
                      <div class="fi"><span class="rp">Rp</span>
                        <input type="text" class="inp-rp" id="mdgThr" name="thr" placeholder="0" style="color:#6366f1">
                      </div>
                    </div>
                    <div class="mdg-fc">
                      <label>Pendapatan Lainnya</label>
                      <div class="fi"><span class="rp">Rp</span>
                        <input type="text" class="inp-rp" id="mdgPdpLain" name="pendapatan_lain" placeholder="0">
                      </div>
                    </div>
                    <div style="background:#ecfdf5;border-radius:10px;padding:8px 14px;display:flex;justify-content:space-between;align-items:center">
                      <span style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#059669">Total</span>
                      <span style="font-size:13px;font-weight:800;color:#059669" id="mdgSumPdp">—</span>
                    </div>
                  </div>
                </div>

                <!-- Kolom Potongan -->
                <div>
                  <div class="mdg-sec-head">
                    <div class="mdg-sec-icon r"><i class="bx bx-minus-circle"></i></div>
                    <span class="mdg-sec-title">Potongan</span>
                  </div>
                  <div style="display:flex;flex-direction:column;gap:10px">
                    <div class="mdg-fc">
                      <label>BPJS TK / Kesehatan</label>
                      <div class="fi"><span class="rp">Rp</span>
                        <input type="text" class="inp-rp rv" id="mdgBpjs" name="potongan_bpjs" placeholder="0">
                      </div>
                    </div>
                    <div class="mdg-fc">
                      <label>Poin/Ijin/Sakit/Telat</label>
                      <div class="fi"><span class="rp">Rp</span>
                        <input type="text" class="inp-rp rv" id="mdgPoin" name="potongan_poin" placeholder="0">
                      </div>
                    </div>
                    <div class="mdg-fc">
                      <label>Kasbon</label>
                      <div class="fi"><span class="rp">Rp</span>
                        <input type="text" class="inp-rp rv" id="mdgKasbon" name="potongan_kasbon" placeholder="0">
                      </div>
                    </div>
                    <div class="mdg-fc">
                      <label>Potongan Lainnya</label>
                      <div class="fi"><span class="rp">Rp</span>
                        <input type="text" class="inp-rp rv" id="mdgPotLain" name="potongan_lain" placeholder="0">
                      </div>
                    </div>
                    <div style="background:#fef2f2;border-radius:10px;padding:8px 14px;display:flex;justify-content:space-between;align-items:center">
                      <span style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#dc2626">Total</span>
                      <span style="font-size:13px;font-weight:800;color:#dc2626" id="mdgSumPot">—</span>
                    </div>
                  </div>
                </div>

              </div><!-- /grid -->

              <!-- Footer: Catatan + Status -->
              <div class="mdg-footer-inner">
                <div class="mdg-cat">
                  <span class="mdg-flabel">Catatan Internal</span>
                  <textarea id="mdgCatatan" name="catatan" rows="2" placeholder="Catatan opsional..."></textarea>
                </div>
                <div class="mdg-stat">
                  <span class="mdg-flabel">Status Payroll</span>
                  <div class="ss">
                    <select id="mdgStatus" name="status">
                      <option value="final">FINAL (SIAP KIRIM)</option>
                      <option value="draft">DRAFT (PROSES)</option>
                    </select>
                    <i class="bx bx-chevron-down sv"></i>
                  </div>
                </div>
              </div>

            </div><!-- /mdg-body -->
          </form>
        </div><!-- /modal-body -->

        <!-- FOOTER -->
        <div class="mdg-modal-footer">
          <button type="button" class="mdg-btn-cancel" data-dismiss="modal">Tutup</button>
          <button type="button" class="mdg-btn-save" id="btnSimpanDetail">
            <i class="bx bx-save" style="font-size:16px"></i>
            Simpan Perubahan
          </button>
        </div>

      </div>
    </div>
  </div>
  <!-- /Modal Detail Keuangan -->

  <!-- ── Modal Kirim WA Massal ─────────────────────────────────────────── -->
  <div class="modal fade" id="modalBulkWA" tabindex="-1" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content" style="border-radius:12px;overflow:hidden;">

        <div class="modal-header" style="background:linear-gradient(135deg,#075e54,#25d366);padding:14px 22px;">
          <h5 class="modal-title text-white mb-0">
            <i class="bx bxl-whatsapp me-2"></i>Kirim Slip Gaji via WA
          </h5>
          <button type="button" class="close text-white" id="btnTutupBulkWA"><span>&times;</span></button>
        </div>

        <div class="modal-body p-0">
          <!-- Info + progress bar -->
          <div class="px-4 pt-3 pb-2">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="small text-muted" id="bwaProgLabel">Menunggu...</span>
              <span class="small fw-bold" id="bwaProgNum">0 / 0</span>
            </div>
            <div class="progress" style="height:6px;border-radius:4px;">
              <div id="bwaProgBar" class="progress-bar bg-success" style="width:0%;transition:width .3s;"></div>
            </div>
          </div>

          <!-- List karyawan -->
          <div style="max-height:380px;overflow-y:auto;">
            <table class="table table-sm mb-0" style="font-size:13px;" id="tblBulkWA">
              <tbody id="tbodyBulkWA"></tbody>
            </table>
          </div>
        </div>

        <div class="modal-footer" style="background:#f8faff;gap:8px;">
          <button type="button" class="btn btn-light btn-sm" id="btnTutupBulkWA2">Tutup</button>
          <button type="button" class="btn btn-sm" id="btnBulkWANext" style="background:#25d366;color:#fff;min-width:160px;display:none;">
            <i class="bx bxl-whatsapp me-1"></i>Kirim Berikutnya
          </button>
          <button type="button" class="btn btn-sm" id="btnBulkWAStart" style="background:#25d366;color:#fff;min-width:160px;">
            <i class="bx bx-play me-1"></i>Mulai Kirim
          </button>
        </div>

      </div>
    </div>
  </div>
  <!-- /Modal Kirim WA Massal -->
</body>

</html>