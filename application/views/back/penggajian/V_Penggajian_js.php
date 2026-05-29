<script>
$(function () {
  'use strict';

  // ── Helpers ──────────────────────────────────────────────────────────────

  /**
   * Format angka ke Rupiah tanpa simbol, contoh: 75.000
   */
  function fmtRp(n) {
    if (!n || n === 0) return '-';
    return parseInt(n).toLocaleString('id-ID');
  }

  /**
   * Format ke Rupiah dengan "Rp" prefix, contoh: Rp 75.000
   */
  function fmtRpFull(n) {
    return 'Rp ' + parseInt(n || 0).toLocaleString('id-ID');
  }

  /**
   * Format tanggal YYYY-MM-DD ke tampilan "17 Apr 2026"
   */
  function fmtTgl(d) {
    if (!d) return d;
    var bln = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
    var p = d.split('-');
    return parseInt(p[2], 10) + ' ' + bln[parseInt(p[1], 10) - 1] + ' ' + p[0];
  }

  // ── State ─────────────────────────────────────────────────────────────────
  var lastData = null;

  // ── UI helpers ────────────────────────────────────────────────────────────
  function showLoading() {
    $('#emptyState').hide();
    $('#tableArea').hide();
    $('#summaryCards').hide();
    $('#loadingState').show();
  }

  function showEmpty(msg) {
    $('#loadingState').hide();
    $('#tableArea').hide();
    $('#summaryCards').hide();
    $('#emptyState').show();
    if (msg) {
      $('#emptyState').html('<i class="bx bx-info-circle" style="font-size:2.5rem;opacity:.4;"></i><p class="mt-2">' + msg + '</p>');
    } else {
      $('#emptyState').html('<i class="bx bx-table" style="font-size:3rem;opacity:.3;"></i><p class="mt-2">Pilih bulan lalu klik <strong>Tampilkan</strong></p>');
    }
  }

  function showTable() {
    $('#loadingState').hide();
    $('#emptyState').hide();
    $('#tableArea').show();
    $('#summaryCards').css('display', '');
  }

  // ── Render pivot table ────────────────────────────────────────────────────
  function renderTable(resp) {
    var dates    = resp.tanggal_list;   // ['2026-04-01', ...]
    var rows     = resp.data;           // per karyawan
    var grandT   = resp.grand_total;
    var grandPD  = resp.grand_per_date; // per date totals

    // ── Build <thead> ──────────────────────────────────────────────────────
    // Row 1: tanggal header (colspan 3 per date) + fixed columns
    var h1 = '<tr>';
    h1 += '<th class="col-no" rowspan="2" style="min-width:40px;">No</th>';
    h1 += '<th class="col-nama" rowspan="2" style="min-width:160px;text-align:left;">Nama Karyawan</th>';

    dates.forEach(function (d) {
      var tgl = new Date(d + 'T00:00:00'); // avoid timezone shift
      var day  = tgl.getDate();
      var dow  = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'][tgl.getDay()];
      h1 += '<th colspan="3" style="min-width:180px;">' + dow + ' ' + day + '</th>';
    });

    // Total columns (colspan 3 + 1 grand)
    h1 += '<th colspan="3" class="col-total" style="min-width:200px;background:#d4dcff!important;">Total</th>';
    h1 += '</tr>';

    // Row 2: sub-headers R | B | OT per date, then total subs
    var h2 = '<tr>';
    dates.forEach(function () {
      h2 += '<th class="sub-header-r" style="min-width:60px;">R</th>';
      h2 += '<th class="sub-header-b" style="min-width:60px;">B</th>';
      h2 += '<th class="sub-header-o" style="min-width:60px;">OT</th>';
    });
    h2 += '<th class="sub-header-r" style="min-width:64px;background:#c8e6c9!important;color:#2e7d32!important;">R</th>';
    h2 += '<th class="sub-header-b" style="min-width:64px;background:#bbdefb!important;color:#1565c0!important;">B</th>';
    h2 += '<th class="sub-header-o" style="min-width:64px;background:#ffe0b2!important;color:#e65100!important;">OT</th>';
    h2 += '</tr>';

    $('#tblHead').html(h1 + h2);

    // ── Build <tbody> ──────────────────────────────────────────────────────
    var bodyHtml = '';
    rows.forEach(function (k, idx) {
      bodyHtml += '<tr>';
      bodyHtml += '<td class="col-no">' + (idx + 1) + '</td>';
      bodyHtml += '<td class="col-nama">';
      bodyHtml +=   '<div style="font-weight:600;">' + $('<div>').text(k.nama).html() + '</div>';
      bodyHtml +=   '<div style="font-size:11px;color:#888;">' + $('<div>').text(k.jabatan).html() + '</div>';
      bodyHtml += '</td>';

      dates.forEach(function (d) {
        var h = k.hari[d];
        if (h) {
          bodyHtml += '<td class="cell-regular">' + (h.regular ? fmtRp(h.regular) : '<span class="cell-empty">-</span>') + '</td>';
          bodyHtml += '<td class="cell-backup">'  + (h.backup  ? fmtRp(h.backup)  : '<span class="cell-empty">-</span>') + '</td>';
          bodyHtml += '<td class="cell-ot">'      + (h.ot      ? fmtRp(h.ot)      : '<span class="cell-empty">-</span>') + '</td>';
        } else {
          bodyHtml += '<td><span class="cell-empty">-</span></td>';
          bodyHtml += '<td><span class="cell-empty">-</span></td>';
          bodyHtml += '<td><span class="cell-empty">-</span></td>';
        }
      });

      // Totals
      bodyHtml += '<td class="cell-regular col-grand-total">' + (k.total_regular ? fmtRp(k.total_regular) : '<span class="cell-empty">-</span>') + '</td>';
      bodyHtml += '<td class="cell-backup col-grand-total">'  + (k.total_backup  ? fmtRp(k.total_backup)  : '<span class="cell-empty">-</span>') + '</td>';
      bodyHtml += '<td class="cell-ot col-grand-total">'      + (k.total_ot      ? fmtRp(k.total_ot)      : '<span class="cell-empty">-</span>') + '</td>';

      bodyHtml += '</tr>';
    });

    $('#tblBody').html(bodyHtml);

    // ── Build <tfoot> (grand total) ────────────────────────────────────────
    var footHtml = '<tr>';
    footHtml += '<td class="col-no" style="text-align:center;color:#3a5bd9;">-</td>';
    footHtml += '<td class="col-nama" style="font-weight:700;color:#3a5bd9;">GRAND TOTAL</td>';

    dates.forEach(function (d) {
      var g = grandPD[d] || { regular: 0, backup: 0, ot: 0 };
      footHtml += '<td style="color:#2e7d32;">' + (g.regular ? fmtRp(g.regular) : '-') + '</td>';
      footHtml += '<td style="color:#1565c0;">' + (g.backup  ? fmtRp(g.backup)  : '-') + '</td>';
      footHtml += '<td style="color:#e65100;">' + (g.ot      ? fmtRp(g.ot)      : '-') + '</td>';
    });

    footHtml += '<td style="color:#2e7d32;font-weight:700;">' + fmtRp(grandT.regular) + '</td>';
    footHtml += '<td style="color:#1565c0;font-weight:700;">' + fmtRp(grandT.backup)  + '</td>';
    footHtml += '<td style="color:#e65100;font-weight:700;">' + fmtRp(grandT.ot)      + '</td>';
    footHtml += '</tr>';

    $('#tblFoot').html(footHtml);

    // ── Update summary cards ───────────────────────────────────────────────
    $('#sumRegular').text(fmtRpFull(grandT.regular));
    $('#sumBackup').text(fmtRpFull(grandT.backup));
    $('#sumOT').text(fmtRpFull(grandT.ot));
    $('#sumTotal').text(fmtRpFull(grandT.total));
  }

  // ── Fetch data ────────────────────────────────────────────────────────────
  function fetchData() {
    var tglMulai   = $('#inputTglMulai').val();
    var tglSelesai = $('#inputTglSelesai').val();
    var jabatan    = $('#selectJabatan').val();

    if (!tglMulai || !tglSelesai) {
      Swal.fire({ icon: 'warning', title: 'Pilih Tanggal', text: 'Silakan isi tanggal mulai dan selesai.', confirmButtonColor: '#4a6cf7' });
      return;
    }
    if (tglMulai > tglSelesai) {
      Swal.fire({ icon: 'warning', title: 'Tanggal Tidak Valid', text: 'Tanggal mulai tidak boleh lebih besar dari tanggal selesai.', confirmButtonColor: '#4a6cf7' });
      return;
    }

    showLoading();

    $.ajax({
      url: '<?php echo base_url('Back_Penggajian/get_data'); ?>',
      type: 'GET',
      data: { tgl_mulai: tglMulai, tgl_selesai: tglSelesai, jabatan: jabatan },
      dataType: 'json',
      success: function (resp) {
        if (resp.status !== 'success') {
          showEmpty('<span style="color:#dc3545;">' + (resp.message || 'Terjadi kesalahan.') + '</span>');
          return;
        }
        if (!resp.data || resp.data.length === 0) {
          showEmpty('Tidak ada data penggajian untuk <strong>' + fmtTgl(tglMulai) + '</strong> s/d <strong>' + fmtTgl(tglSelesai) + '</strong>' + (jabatan ? ' – ' + jabatan : '') + '.');
          return;
        }
        lastData = resp;
        renderTable(resp);
        showTable();
      },
      error: function () {
        showEmpty('<span style="color:#dc3545;">Gagal menghubungi server. Coba lagi.</span>');
      }
    });
  }

  // ── Event bindings ────────────────────────────────────────────────────────
  $('#btnTampilkan').on('click', fetchData);

  // Auto-adjust tglSelesai min when tglMulai changes
  $('#inputTglMulai').on('change', function () {
    var v = $(this).val();
    if (v && $('#inputTglSelesai').val() < v) {
      $('#inputTglSelesai').val(v);
    }
  });

  // Print
  $('#btnPrint').on('click', function () {
    if (!lastData) {
      Swal.fire({ icon: 'info', title: 'Belum ada data', text: 'Tampilkan data terlebih dahulu.', confirmButtonColor: '#4a6cf7' });
      return;
    }
    window.print();
  });
});
</script>

<style>
  @media print {
    .filter-section, #summaryCards, .page-title-right, .topnav, .footer, #btnPrint, #btnTampilkan,
    .vertical-menu, #layout-wrapper > .topbar, .breadcrumb { display: none !important; }
    .main-content { margin: 0 !important; padding: 0 !important; }
    .table-wrapper { box-shadow: none; border: 1px solid #ccc; overflow: visible; }
    #tblPenggajian { font-size: 10px; }
  }
</style>
