<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta'); ?>
  <?php $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <?php
  $item   = $item ?? [];
  $bln_id = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
  list($y, $m) = explode('-', $item['periode'] ?? date('Y-m'));
  $label_full = $bln_id[(int)$m] . ' ' . $y;
  function fRp($n)
  {
    return 'Rp ' . number_format((float)($n ?? 0), 0, ',', '.');
  }
  $avatarSrc = !empty($item['avatar'])
    ? base_url('sw-content/avatar/' . $item['avatar'])
    : base_url('assets_back/images/users/avatar-default.png');
  ?>
  <style>
    body,
    .main-content {
      font-family: 'Plus Jakarta Sans', sans-serif !important;
      background: #f1f5f9 !important
    }

    .payroll-wrap {
      max-width: 900px;
      margin: 24px auto;
      background: #fff;
      border-radius: 32px;
      box-shadow: 0 8px 40px rgba(30, 30, 60, .13);
      border: 1px solid #e2e8f0;
      overflow: hidden
    }

    .payroll-header {
      background: #1e1e2d;
      padding: 32px 36px 28px;
      position: relative;
      overflow: hidden
    }

    .payroll-header::after {
      content: '';
      position: absolute;
      top: -48px;
      right: -48px;
      width: 200px;
      height: 200px;
      background: rgba(99, 102, 241, .15);
      border-radius: 50%;
      pointer-events: none
    }

    .payroll-avatar img {
      width: 64px;
      height: 64px;
      border-radius: 18px;
      object-fit: cover
    }

    .payroll-name {
      font-size: 22px;
      font-weight: 800;
      color: #fff;
      letter-spacing: -.3px;
      margin: 0
    }

    .payroll-sub {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-top: 6px;
      flex-wrap: wrap
    }

    .payroll-nip {
      background: rgba(99, 102, 241, .25);
      color: #a5b4fc;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 9px;
      border-radius: 20px;
      border: 1px solid rgba(99, 102, 241, .3)
    }

    .payroll-meta {
      color: #94a3b8;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: .18em;
      text-transform: uppercase
    }

    .payroll-summary {
      display: flex;
      gap: 10px;
      flex-wrap: wrap
    }

    .sum-box {
      background: rgba(255, 255, 255, .06);
      border: 1px solid rgba(255, 255, 255, .1);
      border-radius: 18px;
      padding: 10px 20px;
      text-align: center;
      min-width: 100px
    }

    .sum-box.highlight {
      background: #6366f1;
      border-color: #6366f1;
      box-shadow: 0 4px 16px rgba(99, 102, 241, .35)
    }

    .sum-label {
      font-size: 9px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .15em;
      margin-bottom: 4px;
      display: block
    }

    .sum-label.green {
      color: #34d399
    }

    .sum-label.red {
      color: #f87171
    }

    .sum-label.white {
      color: #c7d2fe
    }

    .sum-val {
      font-size: 13px;
      font-weight: 700;
      color: #fff
    }

    .payroll-body {
      padding: 32px 36px
    }

    .sec-head {
      display: flex;
      align-items: center;
      gap: 10px;
      border-bottom: 1px solid #f1f5f9;
      padding-bottom: 14px;
      margin-bottom: 20px
    }

    .sec-icon {
      width: 32px;
      height: 32px;
      border-radius: 9px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      flex-shrink: 0
    }

    .sec-icon.green {
      background: #ecfdf5;
      color: #059669
    }

    .sec-icon.red {
      background: #fef2f2;
      color: #dc2626
    }

    .sec-title {
      font-size: 13px;
      font-weight: 800;
      color: #1e293b;
      letter-spacing: -.2px
    }

    .fc {
      background: #fff;
      border: 1.5px solid #e2e8f0;
      border-radius: 16px;
      padding: 12px 16px;
      transition: border-color .15s, box-shadow .15s
    }

    .fc:focus-within {
      border-color: #6366f1;
      box-shadow: 0 0 0 4px rgba(99, 102, 241, .1)
    }

    .fc label {
      display: block;
      font-size: 10px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .12em;
      color: #94a3b8;
      margin-bottom: 4px
    }

    .fc .fc-inner {
      display: flex;
      align-items: center
    }

    .fc .rp-prefix {
      font-size: 11px;
      font-weight: 700;
      color: #cbd5e1;
      margin-right: 4px;
      flex-shrink: 0
    }

    .fc input {
      width: 100%;
      border: none;
      outline: none;
      background: transparent;
      font-size: 17px;
      font-weight: 800;
      color: #1e293b;
      text-align: right;
      font-family: inherit
    }

    .fc input.red-val {
      color: #ef4444
    }

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0
    }

    input[type=number] {
      -moz-appearance: textfield
    }

    .fc .kasbon-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 4px
    }

    .fc .kasbon-row label {
      margin: 0
    }

    .btn-riwayat {
      font-size: 9px;
      font-weight: 700;
      color: #6366f1;
      background: #eef2ff;
      border: none;
      border-radius: 6px;
      padding: 3px 9px;
      cursor: pointer
    }

    .payroll-footer {
      margin-top: 32px;
      padding-top: 24px;
      border-top: 1px solid #f1f5f9;
      display: flex;
      gap: 24px;
      flex-wrap: wrap;
      align-items: flex-end
    }

    .footer-catatan {
      flex: 1;
      min-width: 200px
    }

    .footer-status {
      width: 220px;
      flex-shrink: 0
    }

    .footer-label {
      font-size: 10px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .12em;
      color: #94a3b8;
      display: block;
      margin-bottom: 8px
    }

    .footer-catatan textarea {
      width: 100%;
      background: #f8fafc;
      border: 1.5px solid #e2e8f0;
      border-radius: 16px;
      padding: 14px 16px;
      font-size: 12px;
      font-weight: 500;
      font-family: inherit;
      outline: none;
      resize: none;
      transition: border-color .15s
    }

    .footer-catatan textarea:focus {
      border-color: #6366f1;
      background: #fff
    }

    .footer-status .status-select-wrap {
      position: relative
    }

    .footer-status select {
      width: 100%;
      background: #0f172a;
      color: #fff;
      border: none;
      border-radius: 16px;
      padding: 14px 44px 14px 18px;
      font-size: 12px;
      font-weight: 700;
      font-family: inherit;
      outline: none;
      cursor: pointer;
      appearance: none
    }

    .footer-status .chev {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #64748b;
      pointer-events: none;
      font-size: 16px
    }

    .payroll-actions {
      display: flex;
      gap: 14px;
      margin-top: 28px
    }

    .btn-batal {
      flex: 1;
      padding: 16px;
      background: #f1f5f9;
      color: #64748b;
      font-weight: 700;
      font-size: 14px;
      border: none;
      border-radius: 18px;
      cursor: pointer;
      transition: background .15s;
      font-family: inherit
    }

    .btn-batal:hover {
      background: #e2e8f0
    }

    .btn-simpan {
      flex: 2;
      padding: 16px;
      background: #6366f1;
      color: #fff;
      font-weight: 800;
      font-size: 14px;
      border: none;
      border-radius: 18px;
      cursor: pointer;
      box-shadow: 0 8px 24px rgba(99, 102, 241, .3);
      transition: background .15s, transform .1s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      font-family: inherit
    }

    .btn-simpan:hover {
      background: #4f46e5
    }

    .btn-simpan:active {
      transform: scale(.98)
    }

    .btn-simpan:disabled {
      opacity: .6;
      cursor: not-allowed;
      transform: none
    }

    .payroll-bar {
      background: #f8fafc;
      border-top: 1px solid #f1f5f9;
      padding: 14px 36px;
      display: flex;
      justify-content: space-between;
      align-items: center
    }

    .payroll-bar-label {
      font-size: 9px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .3em;
      color: #cbd5e1
    }

    .payroll-bar-icons {
      display: flex;
      gap: 16px;
      color: #cbd5e1;
      font-size: 14px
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

          <form id="formEdit">
            <div class="payroll-wrap">

              <!-- ── HEADER ── -->
              <div class="payroll-header">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:24px;flex-wrap:wrap;position:relative;z-index:1">
                  <div style="display:flex;align-items:center;gap:18px">
                    <div class="payroll-avatar">
                      <img src="<?php echo $avatarSrc; ?>" alt="" onerror="this.src='<?php echo base_url('assets_back/images/users/avatar-default.png'); ?>'">
                    </div>
                    <div>
                      <p class="payroll-name"><?php echo htmlspecialchars($item['nama'] ?? ''); ?></p>
                      <div class="payroll-sub">
                        <span class="payroll-nip"><?php echo htmlspecialchars($item['nip'] ?? '-'); ?></span>
                        <span class="payroll-meta"><?php echo htmlspecialchars($item['jabatan'] ?? ''); ?> &bull; <?php echo $label_full; ?></span>
                      </div>
                    </div>
                  </div>
                  <div class="payroll-summary">
                    <div class="sum-box">
                      <span class="sum-label green">Pendapatan</span>
                      <div class="sum-val" id="sum-pendapatan"><?php echo fRp(($item['gaji_pokok'] ?? 0) + ($item['lembur'] ?? 0) + ($item['thr'] ?? 0) + ($item['pendapatan_lain'] ?? 0)); ?></div>
                    </div>
                    <div class="sum-box">
                      <span class="sum-label red">Potongan</span>
                      <div class="sum-val" id="sum-potongan"><?php echo fRp(($item['potongan_bpjs'] ?? 0) + ($item['potongan_poin'] ?? 0) + ($item['potongan_kasbon'] ?? 0) + ($item['potongan_ijin_sakit'] ?? 0) + ($item['potongan_lain'] ?? 0)); ?></div>
                    </div>
                    <div class="sum-box highlight">
                      <span class="sum-label white">Gaji Bersih</span>
                      <?php
                      $pdp = ($item['gaji_pokok'] ?? 0) + ($item['lembur'] ?? 0) + ($item['thr'] ?? 0) + ($item['pendapatan_lain'] ?? 0);
                      $pot = ($item['potongan_bpjs'] ?? 0) + ($item['potongan_poin'] ?? 0) + ($item['potongan_kasbon'] ?? 0) + ($item['potongan_ijin_sakit'] ?? 0) + ($item['potongan_lain'] ?? 0);
                      ?>
                      <div class="sum-val" id="sum-netto" style="font-size:15px;font-weight:900"><?php echo fRp($pdp - $pot); ?></div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- ── FORM BODY ── -->
              <div class="payroll-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px">

                  <!-- Kolom Pendapatan -->
                  <div>
                    <div class="sec-head">
                      <div class="sec-icon green"><i class="bx bx-plus-circle"></i></div>
                      <span class="sec-title">Rincian Pendapatan</span>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:14px">
                      <div class="fc">
                        <label>Gaji Pokok</label>
                        <div class="fc-inner"><span class="rp-prefix">Rp</span>
                          <input type="number" name="gaji_pokok" id="gaji_pokok" class="calc-input" value="<?php echo (float)($item['gaji_pokok'] ?? 0); ?>" min="0">
                        </div>
                      </div>
                      <div class="fc">
                        <label>Lembur</label>
                        <div class="fc-inner"><span class="rp-prefix">Rp</span>
                          <input type="number" name="lembur" id="lembur" class="calc-input" value="<?php echo (float)($item['lembur'] ?? 0); ?>" min="0">
                        </div>
                      </div>
                      <div class="fc">
                        <label>THR (Tunjangan Hari Raya)</label>
                        <div class="fc-inner"><span class="rp-prefix">Rp</span>
                          <input type="number" name="thr" id="thr" class="calc-input" value="<?php echo (float)($item['thr'] ?? 0); ?>" min="0" style="color:#6366f1">
                        </div>
                      </div>
                      <div class="fc">
                        <label>Pendapatan Lainnya</label>
                        <div class="fc-inner"><span class="rp-prefix">Rp</span>
                          <input type="number" name="pendapatan_lain" id="pendapatan_lain" class="calc-input" value="<?php echo (float)($item['pendapatan_lain'] ?? 0); ?>" min="0">
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Kolom Potongan -->
                  <div>
                    <div class="sec-head">
                      <div class="sec-icon red"><i class="bx bx-minus-circle"></i></div>
                      <span class="sec-title">Rincian Potongan</span>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:14px">
                      <div class="fc">
                        <label>BPJS TK / Kesehatan</label>
                        <div class="fc-inner"><span class="rp-prefix">Rp</span>
                          <input type="number" name="potongan_bpjs" id="potongan_bpjs" class="calc-input red-val" value="<?php echo (float)($item['potongan_bpjs'] ?? 0); ?>" min="0">
                        </div>
                      </div>
                      <div class="fc">
                        <label>Poin/Ijin/Sakit/Telat</label>
                        <div class="fc-inner"><span class="rp-prefix">Rp</span>
                          <input type="number" name="potongan_poin" id="potongan_poin" class="calc-input red-val" value="<?php echo (float)(($item['potongan_poin'] ?? 0) + ($item['potongan_ijin_sakit'] ?? 0)); ?>" min="0">
                        </div>
                      </div>
                      <div class="fc">
                        <div class="kasbon-row">
                          <label>Kasbon</label>
                          <button type="button" class="btn-riwayat" onclick="window.open('<?php echo base_url('Back_Kasbon'); ?>','_blank')">Riwayat</button>
                        </div>
                        <div class="fc-inner"><span class="rp-prefix">Rp</span>
                          <input type="number" name="potongan_kasbon" id="potongan_kasbon" class="calc-input red-val" value="<?php echo (float)($item['potongan_kasbon'] ?? 0); ?>" min="0">
                        </div>
                      </div>
                      <div class="fc">
                        <label>Potongan Lainnya</label>
                        <div class="fc-inner"><span class="rp-prefix">Rp</span>
                          <input type="number" name="potongan_lain" id="potongan_lain" class="calc-input red-val" value="<?php echo (float)($item['potongan_lain'] ?? 0); ?>" min="0">
                        </div>
                      </div>
                    </div>
                  </div>

                </div>

                <!-- Footer: Catatan + Status + Buttons -->
                <div class="payroll-footer">
                  <div class="footer-catatan">
                    <span class="footer-label">Catatan Internal</span>
                    <textarea name="catatan" id="catatan" rows="2" placeholder="Tulis catatan di sini..."><?php echo htmlspecialchars($item['catatan'] ?? ''); ?></textarea>
                  </div>
                  <div class="footer-status">
                    <span class="footer-label">Status Payroll</span>
                    <div class="status-select-wrap">
                      <select name="status" id="statusGaji">
                        <option value="final" <?php echo ($item['status'] ?? '') === 'final' ? 'selected' : ''; ?>>FINAL (SIAP KIRIM)</option>
                        <option value="draft" <?php echo ($item['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>DRAFT (PROSES)</option>
                      </select>
                      <i class="bx bx-chevron-down chev"></i>
                    </div>
                  </div>
                </div>

                <div class="payroll-actions">
                  <button type="button" class="btn-batal" onclick="window.location.href='<?php echo base_url('Back_Penggajian_Bulanan/detail/' . $item['id']); ?>'">Batal</button>
                  <button type="submit" class="btn-simpan" id="btnSimpan">
                    <i class="bx bx-save" style="font-size:18px"></i>
                    Simpan Perubahan Payroll
                  </button>
                </div>
              </div>

              <!-- Bottom Bar -->
              <div class="payroll-bar">
                <span class="payroll-bar-label">Payroll Management System v3.0</span>
                <div class="payroll-bar-icons">
                  <i class="bx bx-shield-check"></i>
                  <i class="bx bx-lock"></i>
                </div>
              </div>

            </div>
          </form>

        </div>
      </div>
      <?php $this->load->view('back_partial/footer'); ?>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>
  <script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
  <script>
    (function() {
      var BASE = '<?php echo base_url(); ?>';
      var EDIT_ID = <?php echo (int)($item['id'] ?? 0); ?>;

      function fmt(n) {
        var v = Math.round(parseFloat(n) || 0);
        return 'Rp ' + v.toLocaleString('id-ID');
      }

      function recalc() {
        var gp = parseFloat($('#gaji_pokok').val()) || 0;
        var lb = parseFloat($('#lembur').val()) || 0;
        var thr = parseFloat($('#thr').val()) || 0;
        var pl = parseFloat($('#pendapatan_lain').val()) || 0;
        var bpjs = parseFloat($('#potongan_bpjs').val()) || 0;
        var poin = parseFloat($('#potongan_poin').val()) || 0;
        var kb = parseFloat($('#potongan_kasbon').val()) || 0;
        var ptl = parseFloat($('#potongan_lain').val()) || 0;

        var totPdp = gp + lb + thr + pl;
        var totPot = bpjs + poin + kb + ptl;
        var bersih = totPdp - totPot;

        $('#sum-pendapatan').text(fmt(totPdp));
        $('#sum-potongan').text(fmt(totPot));
        $('#sum-netto').text(fmt(bersih));
      }

      $(document).on('input', '.calc-input', recalc);

      $('#formEdit').on('submit', function(e) {
        e.preventDefault();
        var $btn = $('#btnSimpan');
        $btn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin" style="font-size:18px"></i> Menyimpan...');
        $.ajax({
          url: BASE + 'Back_Penggajian_Bulanan/api_update/' + EDIT_ID,
          method: 'POST',
          data: $(this).serialize(),
          dataType: 'json',
        }).done(function(res) {
          if (res.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Tersimpan!',
                text: res.message,
                timer: 1800,
                showConfirmButton: false
              })
              .then(function() {
                if (res.redirect) window.location.href = res.redirect;
              });
          } else {
            Swal.fire('Gagal', res.message || 'Terjadi kesalahan.', 'error');
          }
        }).fail(function() {
          Swal.fire('Error', 'Gagal terhubung ke server.', 'error');
        }).always(function() {
          $btn.prop('disabled', false).html('<i class="bx bx-save" style="font-size:18px"></i> Simpan Perubahan Payroll');
        });
      });
    })();
  </script>
</body>

</html>