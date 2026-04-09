<script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
<script>
  const BASE = '<?php echo base_url(); ?>';

  const BULAN_NAMES = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei',
    'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
  ];
  // 0=Sun = Minggu
  const DOW_CHARS = ['M', 'S', 'S', 'R', 'K', 'J', 'S'];
  const DOW_FULL = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

  // ── Boot ──────────────────────────────────────────────────────────────────
  $(document).ready(function() {
    load_jabatan_multiselect();
    load_laporan();
    load_legend();

    // Toggle panel
    $(document).on('click', '#jabatanMultiselectTrigger', function(e) {
      e.stopPropagation();
      $('#jabatanMultiselectPanel').toggleClass('open');
      $('#jabatanMultiselectTrigger').toggleClass('active');
      $('#jabatanChevron').toggleClass('bx-chevron-down bx-chevron-up');
    });

    // Close on outside click
    $(document).on('click', function(e) {
      if (!$(e.target).closest('#jabatanMultiselectWrapper').length) {
        $('#jabatanMultiselectPanel').removeClass('open');
        $('#jabatanMultiselectTrigger').removeClass('active');
        $('#jabatanChevron').removeClass('bx-chevron-up').addClass('bx-chevron-down');
      }
    });

    // Pilih Semua
    $(document).on('click', '#jabatanSelectAll', function(e) {
      e.preventDefault();
      e.stopPropagation();
      $('#jabatanCheckboxList input.jabatan-cb').prop('checked', true);
      updateJabatanFilterValue();
    });

    // Hapus Semua
    $(document).on('click', '#jabatanClearAll', function(e) {
      e.preventDefault();
      e.stopPropagation();
      $('#jabatanCheckboxList input.jabatan-cb').prop('checked', false);
      updateJabatanFilterValue();
    });

    // Checkbox change
    $(document).on('change', '#jabatanCheckboxList input.jabatan-cb', function() {
      updateJabatanFilterValue();
    });
  });

  // ── Jabatan Multiselect ───────────────────────────────────────────────────
  function load_jabatan_multiselect() {
    $.ajax({
      url: BASE + 'Back_Jabatan/get_all',
      type: 'GET',
      dataType: 'json',
      success: function(rows) {
        var html = '';
        (rows || []).forEach(function(r) {
          var name = esc(r.jabatan || '');
          html += '<label class="jabatan-checkbox-item">' +
            '<input type="checkbox" class="jabatan-cb" value="' + name + '" data-label="' + name + '">' +
            '<span>' + name + '</span>' +
            '</label>';
        });
        $('#jabatanCheckboxList').html(html || '<div class="p-2 text-muted small">Tidak ada jabatan</div>');
      },
      error: function() {
        $('#jabatanCheckboxList').html('<div class="p-2 text-danger small"><i class="bx bx-error-circle me-1"></i>Gagal memuat jabatan</div>');
      }
    });
  }

  function updateJabatanFilterValue() {
    var checked = [],
      labels = [];
    $('#jabatanCheckboxList input.jabatan-cb:checked').each(function() {
      checked.push($(this).val());
      labels.push($(this).data('label'));
    });
    $('#filterJabatan').val(checked.join(','));
    var $label = $('#jabatanTriggerLabel');
    $('#jabatanSelectedCount').remove();
    if (checked.length === 0) {
      $label.text('- Semua Jabatan -');
    } else if (checked.length === 1) {
      $label.text(labels[0]);
    } else {
      $label.text(labels[0] + ', ...');
      $label.after('<span class="jabatan-trigger-count" id="jabatanSelectedCount">+' + (checked.length - 1) + '</span>');
    }
  }

  // ── Legend ────────────────────────────────────────────────────────────────
  function load_legend() {
    $.getJSON(BASE + 'Back_Pelanggaran/get_kategori?aktif=1', function(rows) {
      let html = '';
      rows.forEach(function(k) {
        html += '<span class="legend-item">' +
          '<span class="legend-box" style="background:' + k.warna + '"></span>' +
          '<span style="font-size:11px">' + esc(k.nama_kategori) +
          (k.nilai_poin > 0 ? ' (' + k.nilai_poin + ' poin)' : '') +
          '</span></span>';
      });
      $('#legend-list').html(html);
    });
  }

  // ── Load Laporan ──────────────────────────────────────────────────────────
  function load_laporan() {
    const tgl_awal = $('#fTglAwal').val();
    const tgl_akhir = $('#fTglAkhir').val();
    const jabatan = $('#filterJabatan').val();

    if (!tgl_awal || !tgl_akhir) {
      Swal.fire('Peringatan', 'Periode tanggal harus diisi', 'warning');
      return;
    }

    $('#laporan-spinner').removeClass('d-none');
    $('#wrap-laporan').addClass('d-none');

    $.ajax({
      url: BASE + 'Back_Pelanggaran/api_laporan_bulanan',
      type: 'GET',
      data: {
        tgl_awal: tgl_awal,
        tgl_akhir: tgl_akhir,
        jabatan: jabatan
      },
      dataType: 'json',
      success: function(res) {
        $('#laporan-spinner').addClass('d-none');
        $('#wrap-laporan').removeClass('d-none');
        if (res.status !== 'success') {
          Swal.fire('Error!', 'Gagal memuat data laporan', 'error');
          return;
        }
        renderHeader(tgl_awal, tgl_akhir, jabatan);
        renderTable(res);
        renderNotes(res);
      },
      error: function() {
        $('#laporan-spinner').addClass('d-none');
        $('#wrap-laporan').removeClass('d-none');
        Swal.fire('Error!', 'Gagal memuat data laporan', 'error');
      }
    });
  }

  // ── Render report header labels ───────────────────────────────────────────
  function renderHeader(tgl_awal, tgl_akhir, jabatan) {
    var months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
    var fmtDate = function(d) {
      if (!d) return '—';
      var p = d.split('-');
      if (p.length < 3) return d;
      return parseInt(p[2], 10) + ' ' + (months[parseInt(p[1], 10)] || p[1]) + ' ' + p[0];
    };
    $('#lhBulan').text(fmtDate(tgl_awal) + ' s/d ' + fmtDate(tgl_akhir));
    $('#lhLokasi').text(jabatan ? jabatan.split(',').join(', ') : 'Semua');
  }

  // ── Render Table ──────────────────────────────────────────────────────────
  function renderTable(res) {
    const {
      karyawan,
      lookup,
      bulan,
      tahun
    } = res;
    const hari_mulai = res.hari_mulai || 1;
    const hari_akhir = res.hari_akhir || res.jumlah_hari;
    const numCols = hari_akhir - hari_mulai + 1;
    const liberDays = res.hari_libur || {};

    // -- THEAD --
    let head1 = '<tr class="th-main">' +
      '<th rowspan="2" class="col-no">NO</th>' +
      '<th rowspan="2" class="col-nama">NAMA</th>';

    let head2 = '<tr class="th-dow">';

    for (let d = hari_mulai; d <= hari_akhir; d++) {
      const dow = new Date(tahun, bulan - 1, d).getDay();
      const isRed = (dow === 0 || dow === 6) || !!liberDays[d];
      const tipLibur = liberDays[d] ? ' title="' + esc(liberDays[d]) + '"' : '';
      const redStyle = isRed ? ' style="background:#dc2626;color:#fff;"' : '';
      head1 += '<th class="col-day"' + redStyle + tipLibur + '>' + d + '</th>';
      head2 += '<th class="col-day"' + redStyle + '>' + DOW_CHARS[dow] + '</th>';
    }

    head1 += '<th rowspan="2" class="col-totpoin">TOTAL<br>POIN</th>' +
      '<th rowspan="2" class="col-nilaipoin">NOMINAL<br>/POIN</th>' +
      '<th rowspan="2" class="col-nominal">TOTAL<br>POTONGAN</th>' +
      '</tr>';
    head2 += '</tr>';

    $('#thead-laporan').html(head1 + head2);

    // -- TBODY --
    const groups = [];
    let curGroup = null;
    karyawan.forEach(function(k) {
      const jab = k.jabatan || 'Lainnya';
      if (!curGroup || curGroup.jabatan !== jab) {
        curGroup = {
          jabatan: jab,
          rows: []
        };
        groups.push(curGroup);
      }
      curGroup.rows.push(k);
    });

    let bodyHtml = '';
    let grandTotPoin = 0;
    let grandTotNominal = 0;

    groups.forEach(function(g) {
      const colSpan = 2 + numCols + 3;

      let no = 0;
      let grpTotPoin = 0;
      let grpTotNominal = 0;
      let grpRowHtml = '';

      g.rows.forEach(function(k) {
        const kid = parseInt(k.id);
        let rowPoin = 0;
        let rowNominal = 0;
        let cells = '';

        for (let d = hari_mulai; d <= hari_akhir; d++) {
          const cell = (lookup[kid] && lookup[kid][d]) ? lookup[kid][d] : null;
          if (cell && cell.poin > 0) {
            rowPoin += cell.poin;
            rowNominal += cell.nominal;
            const warna = cell.warna || '#fff';
            const bright = brightness(warna);
            const txtClr = bright > 145 ? '#111' : '#fff';
            const tipText = cell.detail ? cell.detail.replace(/'/g, '&#039;') : '';
            const dow = new Date(tahun, bulan - 1, d).getDay();
            const dowCls = dow === 5 ? ' is-jum' : '';
            cells += '<td class="day-cell col-day' + dowCls + '" ' +
              'style="background:' + warna + ';color:' + txtClr + '" ' +
              'title="' + tipText + '">' + cell.poin + '</td>';
          } else {
            cells += '<td class="col-day"></td>';
          }
        }

        if (rowPoin === 0) return;

        no++;
        grpTotPoin += rowPoin;
        grpTotNominal += rowNominal;

        const nominalFmt = 'Rp ' + rowNominal.toLocaleString('id-ID');

        grpRowHtml += '<tr>' +
          '<td>' + no + '</td>' +
          '<td class="col-nama">' + esc(k.nama) + '</td>' +
          cells +
          '<td class="col-totpoin fw-bold">' + rowPoin + '</td>' +
          '<td class="col-nilaipoin text-muted" style="font-size:10px">Rp 1.000</td>' +
          '<td class="col-nominal text-danger fw-bold">' + nominalFmt + '</td>' +
          '</tr>';
      });

      if (grpTotPoin > 0) {
        bodyHtml += '<tr>' +
          '<td colspan="' + colSpan + '" class="row-group">' +
          g.jabatan.toUpperCase() +
          '</td></tr>';
        bodyHtml += grpRowHtml;

        grandTotPoin += grpTotPoin;
        grandTotNominal += grpTotNominal;

        bodyHtml += '<tr>' +
          '<td colspan="' + (2 + numCols) + '" class="row-group-sub">' +
          'Subtotal ' + esc(g.jabatan) + '</td>' +
          '<td class="col-totpoin fw-bold">' + grpTotPoin + '</td>' +
          '<td></td>' +
          '<td class="col-nominal fw-bold text-danger">' +
          'Rp ' + grpTotNominal.toLocaleString('id-ID') + '</td>' +
          '</tr>';
      }
    });

    // Grand total
    bodyHtml += '<tr class="row-grand">' +
      '<td colspan="' + (2 + numCols) + '" style="text-align:right !important;padding-right:8px;">GRAND TOTAL</td>' +
      '<td class="col-totpoin">' + grandTotPoin + '</td>' +
      '<td></td>' +
      '<td class="col-nominal text-danger">Rp ' + grandTotNominal.toLocaleString('id-ID') + '</td>' +
      '</tr>';

    $('#tbody-laporan').html(bodyHtml);
  }

  // ── Render Notes ──────────────────────────────────────────────────────────
  function renderNotes(res) {
    const {
      karyawan,
      lookup
    } = res;
    const hari_mulai = res.hari_mulai || 1;
    const hari_akhir = res.hari_akhir || res.jumlah_hari;

    // Group notes by day
    const byDay = {};
    for (let d = hari_mulai; d <= hari_akhir; d++) {
      karyawan.forEach(function(k) {
        const kid = parseInt(k.id);
        const cell = lookup[kid] && lookup[kid][d];
        if (!cell || !cell.detail) return;
        if (!byDay[d]) byDay[d] = [];
        // Shorten detail: strip " (sync dari absensi)" noise, keep core label
        const detail = cell.detail
          .replace(/\s*\(sync dari absensi\)/gi, '')
          .replace(/\(Telat \d+ menit\)\s*/gi, '')
          .trim()
          .replace(/,\s*,/g, ',')
          .replace(/,\s*$/, '');
        byDay[d].push({
          nama: k.nama,
          detail: detail
        });
      });
    }

    const days = Object.keys(byDay).map(Number).sort(function(a, b) {
      return a - b;
    });

    if (days.length === 0) {
      $('#notes-list').html('<span class="text-muted">Tidak ada pelanggaran pada periode ini.</span>');
      return;
    }

    let html = '<table class="notes-table">';
    days.forEach(function(d) {
      const label = pad2(d) + ' ' + BULAN_NAMES[res.bulan];
      byDay[d].forEach(function(n, i) {
        html += '<tr>' +
          (i === 0 ?
            '<td class="notes-td-day" rowspan="' + byDay[d].length + '">' + label + '</td>' :
            '') +
          '<td class="notes-td-nama">' + esc(n.nama) + '</td>' +
          '<td class="notes-td-detail">' + esc(n.detail) + '</td>' +
          '</tr>';
      });
    });
    html += '</table>';
    $('#notes-list').html(html);
  }

  // ── Sync Telat dari Absensi (from laporan page) ────────────────────────
  function sync_telat_laporan() {
    var tglParts = ($('#fTglAwal').val() || '').split('-');
    const bulan = tglParts.length >= 2 ? parseInt(tglParts[1], 10) : new Date().getMonth() + 1;
    const tahun = tglParts.length >= 1 ? parseInt(tglParts[0], 10) : new Date().getFullYear();
    const label = BULAN_NAMES[bulan] + ' ' + tahun;

    Swal.fire({
      title: 'Sync Keterlambatan?',
      html: 'Import data telat dari laporan absensi<br><strong>' + label + '</strong> ke data pelanggaran.<br>' +
        '<small class="text-muted">Yang sudah ada tidak akan digandakan.</small>',
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#f59e0b',
      cancelButtonColor: '#6c757d',
      confirmButtonText: '<i class="bx bx-sync me-1"></i>Ya, Sync',
      cancelButtonText: 'Batal',
    }).then(function(result) {
      if (!result.isConfirmed) return;

      const $btn = $('#btnSyncLaporan');
      $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Sync...');

      $.ajax({
        url: BASE + 'Back_Pelanggaran/sync_telat',
        type: 'POST',
        data: {
          bulan: bulan,
          tahun: tahun
        },
        dataType: 'json',
        success: function(res) {
          $btn.prop('disabled', false).html('<i class="bx bx-sync me-1"></i>Sync Telat');
          if (res.status === 'success') {
            Swal.fire({
              icon: res.inserted > 0 ? 'success' : 'info',
              title: res.inserted > 0 ? 'Berhasil!' : 'Info',
              text: res.message,
              timer: 2200,
              showConfirmButton: false
            }).then(function() {
              if (res.inserted > 0) load_laporan(); // reload table
            });
          } else {
            Swal.fire('Gagal!', res.message, 'error');
          }
        },
        error: function() {
          $btn.prop('disabled', false).html('<i class="bx bx-sync me-1"></i>Sync Telat');
          Swal.fire('Error!', 'Terjadi kesalahan pada server', 'error');
        }
      });
    });
  }

  // ── Export Excel ──────────────────────────────────────────────────────────
  function exportExcel() {
    const tgl_awal = $('#fTglAwal').val();
    const tgl_akhir = $('#fTglAkhir').val();
    const jabatan = $('#filterJabatan').val();
    window.location.href = BASE + 'Back_Pelanggaran/export_excel?tgl_awal=' + tgl_awal +
      '&tgl_akhir=' + tgl_akhir + '&jabatan=' + encodeURIComponent(jabatan);
  }

  // ── Print ─────────────────────────────────────────────────────────────────
  function cetakLaporan() {
    window.print();
  }

  // ── Fullscreen ────────────────────────────────────────────────────────────
  function toggleFullscreen() {
    const card = document.getElementById('laporan-card');
    const icon = document.getElementById('iconFullscreen');
    const btn = document.getElementById('btnFullscreen');
    const isFs = card.classList.contains('is-fullscreen');

    if (!isFs) {
      // Try native Fullscreen API first
      if (card.requestFullscreen) {
        card.requestFullscreen().then(function() {
          card.classList.add('is-fullscreen');
        }).catch(function() {
          // Fallback: CSS overlay fullscreen
          card.classList.add('is-fullscreen');
          document.body.classList.add('laporan-fullscreen');
        });
      } else {
        card.classList.add('is-fullscreen');
        document.body.classList.add('laporan-fullscreen');
      }
      icon.className = 'bx bx-exit-fullscreen';
      btn.innerHTML = '<i class="bx bx-exit-fullscreen" id="iconFullscreen"></i> Keluar Penuh';
      btn.title = 'Keluar Layar Penuh';
      card.scrollTop = 0;
    } else {
      if (document.fullscreenElement) {
        document.exitFullscreen();
      }
      card.classList.remove('is-fullscreen');
      document.body.classList.remove('laporan-fullscreen');
      icon.className = 'bx bx-fullscreen';
      btn.innerHTML = '<i class="bx bx-fullscreen" id="iconFullscreen"></i> Layar Penuh';
      btn.title = 'Layar Penuh';
    }
  }

  // Exit fullscreen when user presses Escape (native API fires fullscreenchange)
  document.addEventListener('fullscreenchange', function() {
    if (!document.fullscreenElement) {
      var card = document.getElementById('laporan-card');
      var btn = document.getElementById('btnFullscreen');
      if (card) card.classList.remove('is-fullscreen');
      document.body.classList.remove('laporan-fullscreen');
      if (btn) btn.innerHTML = '<i class="bx bx-fullscreen" id="iconFullscreen"></i> Layar Penuh';
    }
  });


  function brightness(hex) {
    hex = hex.replace('#', '');
    if (hex.length !== 6) return 200;
    const r = parseInt(hex.slice(0, 2), 16);
    const g = parseInt(hex.slice(2, 4), 16);
    const b = parseInt(hex.slice(4, 6), 16);
    return (r * 299 + g * 587 + b * 114) / 1000;
  }

  function esc(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function pad2(n) {
    return n < 10 ? '0' + n : '' + n;
  }
</script>