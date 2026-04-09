<script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
<script src="<?php echo base_url('assets_back/libs/select2/js/select2.min.js'); ?>"></script>
<script>
  const BASE = '<?php echo base_url(); ?>';

  // ── Global store cicilan manual ───────────────────────────────
  var _cicilanManual = []; // nominal per baris (index = cicilan_ke - 1)
  var _cicilanManualDates = []; // tanggal per baris  (index = cicilan_ke - 1)

  // ── Format Rupiah ─────────────────────────────────────────────
  function rupiah(n) {
    n = parseFloat(n) || 0;
    return 'Rp ' + n.toLocaleString('id-ID', {
      minimumFractionDigits: 0
    });
  }

  function esc(str) {
    return String(str || '')
      .replace(/&/g, '&amp;').replace(/</g, '&lt;')
      .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  // ── Format input Rupiah (Rp 50.000.000) ───────────────────────
  function format_input_rupiah(input) {
    var raw = $(input).val().replace(/[^0-9]/g, '');
    var num = parseInt(raw, 10) || 0;
    $('#inp-jumlah').val(num); // simpan nilai murni ke hidden
    $(input).val(num > 0 ? 'Rp ' + num.toLocaleString('id-ID') : '');
  }

  // ── Load Karyawan Options ─────────────────────────────────────
  function init_select2_karyawan(selector, placeholder) {
    $(selector).select2({
      placeholder: placeholder || 'Pilih Karyawan',
      allowClear: true,
      width: '100%',
      language: {
        noResults: function() {
          return 'Karyawan tidak ditemukan';
        },
        searching: function() {
          return 'Mencari...';
        }
      }
    });
  }

  function load_karyawan_options(callback) {
    $.ajax({
      url: BASE + 'Back_Karyawan/get_all_json',
      type: 'GET',
      dataType: 'json',
      success: function(rows) {
        // Filter list (#filterKaryawan)
        if ($('#filterKaryawan').length) {
          var optsFilter = '<option value="">-- Semua Karyawan --</option>';
          (rows || []).forEach(function(r) {
            optsFilter += '<option value="' + r.id + '">' + esc(r.nama) + (r.nip ? ' (' + esc(r.nip) + ')' : '') + '</option>';
          });
          $('#filterKaryawan').html(optsFilter);
          if (!$('#filterKaryawan').hasClass('select2-hidden-accessible')) {
            init_select2_karyawan('#filterKaryawan', '-- Semua Karyawan --');
          }
        }

        // Form input (#inp-karyawan)
        if ($('#inp-karyawan').length) {
          var optsForm = '<option value="">-- Pilih Karyawan --</option>';
          (rows || []).forEach(function(r) {
            optsForm += '<option value="' + r.id + '">' + esc(r.nama) + (r.nip ? ' (' + esc(r.nip) + ')' : '') + '</option>';
          });
          $('#inp-karyawan').html(optsForm);
          if (!$('#inp-karyawan').hasClass('select2-hidden-accessible')) {
            init_select2_karyawan('#inp-karyawan', '-- Pilih Karyawan --');
          }
        }

        if (typeof callback === 'function') callback();
      }
    });
  }

  // ── Summary Cards ─────────────────────────────────────────────
  function load_summary() {
    $.getJSON(BASE + 'Back_Kasbon/get_summary', function(d) {
      $('#val-piutang').text(rupiah(d.total_piutang));
      $('#val-aktif').text(d.jumlah_aktif + ' kasbon');
      $('#val-lunas').text(d.jumlah_lunas + ' kasbon');
    });
  }

  // ── Load Tabel List ───────────────────────────────────────────
  function load_data() {
    var status = $('#filterStatus').val();
    var id_karyawan = $('#filterKaryawan').val();

    $.ajax({
      url: BASE + 'Back_Kasbon/get_data',
      type: 'GET',
      data: {
        status: status,
        id_karyawan: id_karyawan
      },
      dataType: 'json',
      success: function(rows) {
        if (!rows || rows.length === 0) {
          $('#tbody-kasbon').html('<tr><td colspan="10" class="text-center text-muted py-4">Tidak ada data</td></tr>');
          return;
        }

        var html = '';
        rows.forEach(function(r, i) {
          var bayar = parseInt(r.tenor) - parseInt(r.sisa_termin);
          var pct = r.tenor > 0 ? Math.round(bayar / r.tenor * 100) : 0;
          var badgeClass = r.status === 'aktif' ? 'bg-success' : 'bg-secondary';

          html += '<tr>' +
            '<td>' + (i + 1) + '</td>' +
            '<td>' +
            '<div class="fw-bold">' + esc(r.nama_karyawan) + '</div>' +
            '<small class="text-muted">' + esc(r.jabatan || '') + '</small>' +
            '</td>' +
            '<td>' + (r.tanggal ? r.tanggal.slice(0, 10) : '-') + '</td>' +
            '<td class="text-primary fw-bold">' + rupiah(r.jumlah) + '</td>' +
            '<td class="text-center">' + r.tenor + (r.jenis_cicilan === 'mingguan' ? ' mgg' : ' bln') + '</td>' +
            '<td class="text-warning fw-bold">' + rupiah(r.cicilan) + '<br><small class="text-muted">' + (r.jenis_cicilan === 'mingguan' ? '/minggu' : '/bulan') + '</small></td>' +
            '<td class="text-danger fw-bold">' + rupiah(r.sisa) + '</td>' +
            '<td style="min-width:100px;">' +
            '<div class="progress" style="height:6px">' +
            '<div class="progress-bar bg-success" style="width:' + pct + '%"></div>' +
            '</div>' +
            '<small class="text-muted">' + bayar + '/' + r.tenor + '</small>' +
            '</td>' +
            '<td><span class="badge ' + badgeClass + '">' + r.status.toUpperCase() + '</span></td>' +
            '<td>' +
            '<a href="' + BASE + 'Back_Kasbon/detail/' + r.id + '" class="btn btn-info btn-sm py-0 px-1" title="Detail">' +
            '<i class="bx bx-show"></i>' +
            '</a> ' +
            (r.status === 'aktif' ?
              '<a href="' + BASE + 'Back_Kasbon/form?id=' + r.id + '" class="btn btn-warning btn-sm py-0 px-1" title="Edit">' +
              '<i class="bx bx-edit"></i></a> ' :
              '') +
            '<button class="btn btn-danger btn-sm py-0 px-1" onclick="hapus_kasbon(' + r.id + ')" title="Hapus">' +
            '<i class="bx bx-trash"></i>' +
            '</button>' +
            '</td>' +
            '</tr>';
        });
        $('#tbody-kasbon').html(html);
      },
      error: function() {
        Swal.fire('Error!', 'Gagal memuat data', 'error');
      }
    });
  }

  // ── Tambah Kasbon (redirect ke form) ─────────────────────────
  function tambah_kasbon() {
    window.location.href = BASE + 'Back_Kasbon/form';
  }

  // ── Simpan Kasbon (dari V_Kasbon_form.php) ────────────────────
  function simpan_kasbon() {
    var id_karyawan = $('#inp-karyawan').val();
    var tanggal = $('#inp-tanggal').val();
    var jumlah = $('#inp-jumlah').val();
    var tenor = $('#inp-tenor').val();
    var jenis_cicilan = $('#inp-jenis-cicilan').val() || 'bulanan';
    var mode_cicilan = $('input[name="mode_cicilan"]:checked').val() || 'auto';
    var cicilan_detail = $('#inp-cicilan-detail').val();
    var keterangan = $('#inp-keterangan').val();
    var stat = $('#inp-stat').val();
    var id = $('#inp-id').val();

    if (!id_karyawan || !tanggal || !jumlah || !tenor) {
      Swal.fire('Peringatan', 'Semua field bertanda * wajib diisi', 'warning');
      return;
    }

    // Validasi mode manual
    if (mode_cicilan === 'manual') {
      var detail = [];
      try {
        detail = JSON.parse(cicilan_detail || '[]');
      } catch (e) {}
      if (detail.length === 0) {
        Swal.fire('Peringatan', 'Mode manual: isi nominal tiap cicilan terlebih dahulu', 'warning');
        return;
      }
      var totalManual = detail.reduce(function(a, b) {
        return a + b;
      }, 0);
      if (totalManual !== parseFloat(jumlah)) {
        Swal.fire('Peringatan', 'Total cicilan manual (' + rupiah(totalManual) + ') belum sama dengan total pinjaman (' + rupiah(jumlah) + ')', 'warning');
        return;
      }
    }

    Swal.fire({
      title: 'Simpan Kasbon?',
      text: 'Pastikan data sudah benar.',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Ya, Simpan',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#6c757d'
    }).then(function(result) {
      if (!result.isConfirmed) return;

      $.ajax({
        url: BASE + 'Back_Kasbon/save',
        type: 'POST',
        data: {
          stat: stat,
          id: id,
          id_karyawan: id_karyawan,
          tanggal: tanggal,
          jumlah: jumlah,
          tenor: tenor,
          jenis_cicilan: jenis_cicilan,
          mode_cicilan: mode_cicilan,
          cicilan_detail: mode_cicilan === 'manual' ? cicilan_detail : '',
          keterangan: keterangan
        },
        dataType: 'json',
        success: function(res) {
          if (res.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: res.message,
                timer: 1800,
                showConfirmButton: false
              })
              .then(function() {
                window.location.href = BASE + 'Back_Kasbon';
              });
          } else {
            Swal.fire('Gagal!', res.message, 'error');
          }
        },
        error: function() {
          Swal.fire('Error!', 'Terjadi kesalahan pada server', 'error');
        }
      });
    });
  }

  // ── Hapus Kasbon ──────────────────────────────────────────────
  function hapus_kasbon(id) {
    Swal.fire({
      title: 'Hapus Kasbon?',
      text: 'Data kasbon dan semua riwayat log akan dihapus permanen!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#ef4444',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then(function(result) {
      if (!result.isConfirmed) return;
      $.ajax({
        url: BASE + 'Back_Kasbon/delete',
        type: 'POST',
        data: {
          id: id
        },
        dataType: 'json',
        success: function(res) {
          if (res.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Dihapus!',
                text: res.message,
                timer: 1500,
                showConfirmButton: false
              })
              .then(function() {
                load_data();
                load_summary();
              });
          } else {
            Swal.fire('Gagal!', res.message, 'error');
          }
        },
        error: function() {
          Swal.fire('Error!', 'Terjadi kesalahan pada server', 'error');
        }
      });
    });
  }

  // ── Ambil Senin berikutnya dari tanggal tertentu ─────────────
  function next_monday(dateObj) {
    var d = new Date(dateObj);
    var day = d.getDay();
    var diff = day === 0 ? 1 : (8 - day) % 7 || 7;
    d.setDate(d.getDate() + diff);
    return d;
  }

  // ── Label periode per index (1-based) ─────────────────────────
  function periode_label(i, jenis, tglObj) {
    if (jenis === 'mingguan') {
      var mingguAwal = next_monday(tglObj);
      var wDate = new Date(mingguAwal);
      wDate.setDate(mingguAwal.getDate() + (i - 1) * 7);
      return 'Minggu ' + i + ' (' + wDate.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
      }) + ')';
    } else {
      var m = new Date(tglObj.getFullYear(), tglObj.getMonth() + i, 1);
      return m.toLocaleDateString('id-ID', {
        month: 'long',
        year: 'numeric'
      });
    }
  }

  // ── Default tanggal cicilan ke-i ─────────────────────────────
  function default_date(i, jenis, tglObj) {
    if (jenis === 'mingguan') {
      var maw = next_monday(tglObj);
      var d = new Date(maw);
      d.setDate(maw.getDate() + (i - 1) * 7);
      return d.toISOString().split('T')[0];
    } else {
      var m = new Date(tglObj.getFullYear(), tglObj.getMonth() + i, 1);
      return m.toISOString().split('T')[0];
    }
  }

  // ── Render baris tabel input manual ──────────────────────────
  function render_manual_rows(resetValues) {
    var tenor = parseInt($('#inp-tenor').val()) || 0;
    var tgl = $('#inp-tanggal').val();
    var jenis = $('#inp-jenis-cicilan').val() || 'bulanan';
    var jumlah = parseFloat($('#inp-jumlah').val()) || 0;
    var tglObj = tgl ? new Date(tgl) : new Date();

    $('#lbl-target-manual').text(rupiah(jumlah));

    if (tenor <= 0 || jumlah <= 0) {
      $('#tbody-manual').html('<tr><td colspan="3" class="text-center text-muted py-2">Isi Total Pinjaman dan Tenor terlebih dahulu</td></tr>');
      $('#wrap-cicilan-manual').show();
      $('#wrap-cicilan-auto').hide();
      return;
    }

    var rata = Math.round(jumlah / tenor);

    // Inisialisasi/resize global arrays, pertahankan nilai yang sudah diedit
    if (resetValues || _cicilanManual.length === 0) {
      _cicilanManual = [];
      _cicilanManualDates = [];
      for (var k = 0; k < tenor; k++) {
        _cicilanManual.push(rata);
        _cicilanManualDates.push(default_date(k + 1, jenis, tglObj));
      }
    } else if (_cicilanManual.length !== tenor) {
      while (_cicilanManual.length < tenor) {
        _cicilanManual.push(rata);
        _cicilanManualDates.push(default_date(_cicilanManual.length, jenis, tglObj));
      }
      _cicilanManual = _cicilanManual.slice(0, tenor);
      _cicilanManualDates = _cicilanManualDates.slice(0, tenor);
    }

    var html = '';
    for (var i = 1; i <= tenor; i++) {
      var val = _cicilanManual[i - 1] || rata;
      var dtv = _cicilanManualDates[i - 1] || '';
      var disp = val > 0 ? 'Rp ' + val.toLocaleString('id-ID') : '';
      html += '<tr>' +
        '<td class="text-center fw-bold align-middle" style="width:40px">' + i + '</td>' +
        '<td style="width:170px"><input type="date" class="form-control form-control-sm inp-cicilan-tgl" data-idx="' + (i - 1) + '" value="' + dtv + '"></td>' +
        '<td><input type="text" class="form-control form-control-sm inp-cicilan-manual" data-idx="' + (i - 1) + '" value="' + disp + '" autocomplete="off"></td>' +
        '</tr>';
    }
    $('#tbody-manual').html(html);
    $('#wrap-cicilan-manual').show();
    $('#wrap-cicilan-auto').hide();
    update_manual_total();
  }

  // ── Update total & JSON cicilan manual ────────────────────────
  function update_manual_total() {
    var total = 0;
    var jumlah = parseFloat($('#inp-jumlah').val()) || 0;
    var detail = [];

    for (var k = 0; k < _cicilanManual.length; k++) {
      var nom = _cicilanManual[k] || 0;
      var tgl = _cicilanManualDates[k] || '';
      total += nom;
      detail.push({
        tanggal: tgl,
        nominal: nom
      });
    }

    $('#lbl-total-manual').text(rupiah(total));
    $('#inp-cicilan-detail').val(JSON.stringify(detail));

    var match = (jumlah > 0 && total === jumlah);
    $('#lbl-total-manual').toggleClass('text-success', match).toggleClass('text-danger', !match);
    if (jumlah > 0) {
      $('#alert-manual-mismatch').toggleClass('d-none', match);
    }
    build_manual_preview(detail);
  }

  // ── Preview kanan dari data manual ───────────────────────────
  function build_manual_preview(detail) {
    var sisa = parseFloat($('#inp-jumlah').val()) || 0;
    var html = '';

    for (var i = 0; i < detail.length; i++) {
      var nom = detail[i].nominal || 0;
      var tgl = detail[i].tanggal || '';
      var lbl = tgl ? new Date(tgl + 'T00:00:00').toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
      }) : '-';
      sisa = Math.max(sisa - nom, 0);
      html += '<tr>' +
        '<td class="text-center fw-bold">' + (i + 1) + '</td>' +
        '<td>' + lbl + '</td>' +
        '<td class="text-danger">' + rupiah(nom) + '</td>' +
        '<td>' + rupiah(sisa) + '</td>' +
        '</tr>';
      if (sisa === 0) break;
    }
    $('#tbody-preview').html(html);
    $('#wrap-preview').show();
  }
  // ── Preview Jadwal Cicilan (auto mode) ────────────────────────
  function hitung_cicilan() {
    var jumlah = parseFloat($('#inp-jumlah').val()) || 0;
    var tenor = parseInt($('#inp-tenor').val()) || 0;
    var tgl = $('#inp-tanggal').val();
    var jenis = $('#inp-jenis-cicilan').val() || 'bulanan';
    var mode = $('input[name="mode_cicilan"]:checked').val() || 'auto';

    if (mode === 'manual') {
      // Re-render hanya jika tenor berubah
      var existingRows = $('#tbody-manual .inp-cicilan-manual').length;
      if (existingRows !== tenor) {
        render_manual_rows(); // akan resize _cicilanManual
      } else {
        $('#lbl-target-manual').text(rupiah(jumlah));
        update_manual_total();
      }
      return;
    }

    // AUTO mode
    if (jumlah <= 0 || tenor <= 0) {
      $('#inp-cicilan').val('');
      $('#wrap-preview').hide();
      return;
    }

    var cicilan = Math.round(jumlah / tenor);
    $('#inp-cicilan').val(rupiah(cicilan));
    $('#lbl-jumlah').text(rupiah(jumlah));

    var html = '';
    var sisa = jumlah;
    var tglObj = tgl ? new Date(tgl) : new Date();

    for (var i = 1; i <= tenor; i++) {
      sisa = Math.max(sisa - cicilan, 0);
      html += '<tr>' +
        '<td class="text-center fw-bold">' + i + '</td>' +
        '<td>' + periode_label(i, jenis, tglObj) + '</td>' +
        '<td class="text-danger">' + rupiah(cicilan) + '</td>' +
        '<td>' + rupiah(sisa) + '</td>' +
        '</tr>';
      if (sisa === 0) break;
    }
    $('#tbody-preview').html(html);
    $('#wrap-preview').show();
  }

  // ── Load Laporan (V_Kasbon_laporan.php) ───────────────────────
  function load_laporan() {
    var awal = $('#fPeriodeAwal').val();
    var akhir = $('#fPeriodeAkhir').val();

    if (!awal || !akhir) {
      Swal.fire('Peringatan', 'Periode harus diisi', 'warning');
      return;
    }

    $('#laporan-spinner').removeClass('d-none');

    $.ajax({
      url: BASE + 'Back_Kasbon/api_laporan',
      type: 'GET',
      data: {
        periode_awal: awal,
        periode_akhir: akhir
      },
      dataType: 'json',
      success: function(res) {
        $('#laporan-spinner').addClass('d-none');
        if (res.status !== 'success' || !res.data.length) {
          $('#tbody-laporan').html('<tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data pada periode ini</td></tr>');
          $('#tfoot-nominal').text('Rp 0');
          return;
        }

        var html = '';
        var total = 0;
        res.data.forEach(function(r, i) {
          total += parseFloat(r.nominal) || 0;
          html += '<tr>' +
            '<td>' + (i + 1) + '</td>' +
            '<td><div class="fw-bold">' + esc(r.nama_karyawan) + '</div>' +
            '<small class="text-muted">' + esc(r.jabatan || '') + '</small></td>' +
            '<td>' + esc(r.jabatan || '-') + '</td>' +
            '<td>' + esc(r.periode) + '</td>' +
            '<td class="text-center">' + r.cicilan_ke + '</td>' +
            '<td class="text-danger fw-bold">' + rupiah(r.nominal) + '</td>' +
            '<td>' + rupiah(r.sisa_setelah) + '</td>' +
            '</tr>';
        });

        $('#tbody-laporan').html(html);
        $('#tfoot-nominal').text(rupiah(total));
        $('#lbl-periode').text(awal === akhir ? awal : awal + ' s/d ' + akhir);
      },
      error: function() {
        $('#laporan-spinner').addClass('d-none');
        Swal.fire('Error!', 'Gagal memuat laporan', 'error');
      }
    });
  }

  // ── Boot per halaman ──────────────────────────────────────────
  $(document).ready(function() {
    // Halaman list
    if ($('#tbl-kasbon').length) {
      // Select2 untuk filter Status
      if ($('#filterStatus').length) {
        $('#filterStatus').select2({
          minimumResultsForSearch: Infinity,
          width: '100%',
          placeholder: '-- Semua Status --'
        });
      }
      load_karyawan_options();
      load_data();
      load_summary();
    }

    // Halaman laporan
    if ($('#tbl-laporan').length && !$('#inp-karyawan').length) {
      load_laporan();
    }

    // Form: inisialisasi Select2 untuk jenis cicilan
    if ($('#inp-jenis-cicilan').length) {
      $('#inp-jenis-cicilan').select2({
        minimumResultsForSearch: Infinity,
        width: '100%',
        placeholder: '-- Pilih Jenis Cicilan --',
        language: {
          noResults: function() {
            return 'Tidak ada pilihan';
          }
        }
      });
    }

    // Form: mode toggle
    $(document).on('change', 'input[name="mode_cicilan"]', function() {
      var mode = $(this).val();
      if (mode === 'manual') {
        $('#wrap-cicilan-auto').hide();
        _cicilanManual = [];
        _cicilanManualDates = [];
        render_manual_rows();
      } else {
        $('#wrap-cicilan-manual').hide();
        $('#wrap-cicilan-auto').show();
        hitung_cicilan();
      }
    });

    // Form: tanggal cicilan manual berubah
    $(document).on('change', '.inp-cicilan-tgl', function() {
      var idx = parseInt($(this).data('idx'));
      _cicilanManualDates[idx] = $(this).val();
      update_manual_total();
    });

    // Form: nominal cicilan manual
    $(document).on('focus', '.inp-cicilan-manual', function() {
      var idx = parseInt($(this).data('idx'));
      var raw = _cicilanManual[idx] || 0;
      $(this).val(raw > 0 ? raw : '');
    });
    $(document).on('input', '.inp-cicilan-manual', function() {
      var idx = parseInt($(this).data('idx'));
      var raw = parseInt($(this).val().replace(/[^0-9]/g, ''), 10) || 0;
      _cicilanManual[idx] = raw;
      update_manual_total();
    });
    $(document).on('blur', '.inp-cicilan-manual', function() {
      var idx = parseInt($(this).data('idx'));
      var raw = _cicilanManual[idx] || 0;
      $(this).val(raw > 0 ? 'Rp ' + raw.toLocaleString('id-ID') : '');
    });

    // Form: auto hitung cicilan
    $(document).on('input', '#inp-jumlah-display', function() {
      format_input_rupiah(this);
      hitung_cicilan();
    });

    $(document).on('input change', '#inp-tenor, #inp-tanggal, #inp-jenis-cicilan', function() {
      // Update label tenor & cicilan sesuai jenis
      var jenis = $('#inp-jenis-cicilan').val();
      if (jenis === 'mingguan') {
        $('#lbl-tenor').html('Tenor (Minggu) <span class="text-danger">*</span>');
        $('#hint-tenor').text('Jumlah minggu cicilan, misal 8 = 2 bulan cicilan mingguan');
        $('#lbl-cicilan').text('Cicilan/Minggu (auto)');
        $('#inp-tenor').attr('max', 260);
      } else {
        $('#lbl-tenor').html('Tenor (Bulan) <span class="text-danger">*</span>');
        $('#hint-tenor').text('Jumlah bulan cicilan');
        $('#lbl-cicilan').text('Cicilan/Bulan (auto)');
        $('#inp-tenor').attr('max', 60);
      }
      hitung_cicilan();
    });
  });
</script>