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
    var $el = typeof input === 'string' ? $(input) : $(input);
    var raw = $el.val().replace(/[^0-9]/g, '');
    var num = parseInt(raw, 10) || 0;
    $('#inp-jumlah').val(num); // simpan nilai murni ke hidden
    $el.val(num > 0 ? 'Rp ' + num.toLocaleString('id-ID') : '');
  }

  // ── Jabatan Multiselect ────────────────────────────────────────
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
            '<span>' + name + '</span></label>';
        });
        $('#jabatanCheckboxList').html(html || '<div class="p-2 text-muted small">Tidak ada jabatan</div>');
      },
      error: function() {
        $('#jabatanCheckboxList').html('<div class="p-2 text-danger small">Gagal memuat jabatan</div>');
      }
    });
  }

  // ── Global karyawan cache ───────────────────────────────────
  var _allKaryawanRows = [];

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
    // Filter dropdown karyawan berdasarkan jabatan terpilih
    filter_karyawan_by_jabatan(checked);
  }

  function filter_karyawan_by_jabatan(jabatanArr) {
    var filtered = jabatanArr.length === 0 ?
      _allKaryawanRows :
      _allKaryawanRows.filter(function(r) {
        return jabatanArr.indexOf(r.jabatan) !== -1;
      });
    var opts = '<option value="">-- Semua Karyawan --</option>';
    filtered.forEach(function(r) {
      opts += '<option value="' + r.id + '">' + esc(r.nama) + (r.nip ? ' (' + esc(r.nip) + ')' : '') + '</option>';
    });
    var $sel = $('#filterKaryawan');
    if ($sel.hasClass('select2-hidden-accessible')) {
      $sel.val('').trigger('change');
      $sel.html(opts).trigger('change');
    } else {
      $sel.html(opts);
    }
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
        _allKaryawanRows = rows || [];

        // Filter list (#filterKaryawan)
        if ($('#filterKaryawan').length) {
          var optsFilter = '<option value="">-- Semua Karyawan --</option>';
          _allKaryawanRows.forEach(function(r) {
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

    $('#tbody-kasbon').html('<tr><td colspan="9" class="text-center text-muted py-4"><i class="bx bx-loader bx-spin me-1"></i>Memuat data...</td></tr>');

    $.ajax({
      url: BASE + 'Back_Kasbon/get_data',
      type: 'GET',
      data: {
        status: status,
        id_karyawan: id_karyawan,
        jabatan: $('#filterJabatan').val()
      },
      dataType: 'json',
      success: function(rows) {
        if (!rows || rows.length === 0) {
          $('#tbody-kasbon').html('<tr><td colspan="9" class="text-center text-muted py-4">Tidak ada data kasbon</td></tr>');
          return;
        }

        var html = '';
        rows.forEach(function(r, i) {
          var totalBayar = parseFloat(r.jumlah) - parseFloat(r.sisa);
          var cicilanKe = parseInt(r.tenor) - parseInt(r.sisa_termin);
          var isLunas = r.status === 'lunas';

          var badgeStatus = isLunas ?
            '<span class="badge badge-final-soft">LUNAS</span>' :
            '<span class="badge badge-aktif-soft">AKTIF</span>';

          var cicilanLabel = cicilanKe > 0 ?
            '<span class="cicilan-badge">CICILAN KE-' + cicilanKe + '</span>' :
            '';

          var tglPengajuan = r.tanggal ? new Date(r.tanggal).toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
          }) : '-';

          html += '<tr>' +
            '<td class="text-center"><input type="checkbox" class="chk-kasbon" value="' + r.id + '"></td>' +
            '<td class="text-center">' + (i + 1) + '</td>' +
            '<td>' +
            '<div class="fw-semibold nama-kasbon">' + esc(r.nama_karyawan) + '</div>' +
            '<div class="jabatan-kasbon">' + esc(r.jabatan || '') + '</div>' +
            '</td>' +
            '<td><span class="fw-semibold text-dark" style="font-size:13px">' + tglPengajuan + '</span></td>' +
            '<td><span class="text-success fw-bold">' + rupiah(r.jumlah) + '</span></td>' +
            '<td>' +
            '<div class="text-danger fw-bold">' + rupiah(totalBayar) + '</div>' +
            cicilanLabel +
            '</td>' +
            '<td class="fw-bold">' + rupiah(r.sisa) + '</td>' +
            '<td>' + badgeStatus + '</td>' +
            '<td class="text-center">' +
            '<div class="aksi-grup">' +
            '<button class="aksi-btn aksi-tambah" onclick="buka_modal_tambah(' + r.id_karyawan + ',\'' + esc(r.nama_karyawan) + '\')" title="Tambah Kasbon"><i class="bx bx-plus"></i></button>' +
            (r.status === 'aktif' ?
              '<button class="aksi-btn aksi-bayar" onclick="buka_modal_bayar_list(' + r.id + ',' + r.id_karyawan + ',' + (parseInt(r.tenor) - parseInt(r.sisa_termin) + 1) + ',\'' + esc(r.nama_karyawan) + '\',' + r.sisa + ')" title="Bayar Cicilan"><i class="bx bx-dollar-circle"></i></button>' :
              ''
            ) +
            '<button class="aksi-btn aksi-detail" onclick="buka_detail_kasbon(' + r.id + ')" title="Detail"><i class="bx bx-show"></i></button>' +
            '<button class="aksi-btn aksi-hapus" onclick="hapus_kasbon(' + r.id + ')" title="Hapus"><i class="bx bx-trash"></i></button>' +
            '</div>' +
            '</td>' +
            '</tr>';
        });
        $('#tbody-kasbon').html(html);

        // Check-all toggle
        $('#chk-all').off('change').on('change', function() {
          $('.chk-kasbon').prop('checked', $(this).is(':checked'));
        });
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

  // ── Modal Tambah Kasbon dari List ────────────────────────────
  function buka_modal_tambah(id_karyawan, nama) {
    $('#tk-id-karyawan').val(id_karyawan);
    $('#modalTambahLabel').text('Tambah Kasbon — ' + nama);
    $('#tk-tanggal').val(new Date().toISOString().split('T')[0]);
    $('#tk-nominal-display').val('');
    $('#tk-nominal').val('');
    $('#tk-keterangan').val('');
    $('#modalTambahKasbon').modal('show');
  }

  function simpan_kasbon_modal() {
    var id_karyawan = $('#tk-id-karyawan').val();
    var tanggal = $('#tk-tanggal').val();
    var keterangan = $('#tk-keterangan').val();
    var raw = $('#tk-nominal-display').val().replace(/[^0-9]/g, '');
    var jumlah = parseInt(raw, 10) || 0;
    $('#tk-nominal').val(jumlah);

    if (!tanggal || jumlah <= 0) {
      Swal.fire('Peringatan', 'Tanggal dan Nominal wajib diisi', 'warning');
      return;
    }

    Swal.fire({
      title: 'Simpan Kasbon?',
      text: 'Pastikan data sudah benar.',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Ya, Simpan',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#4f46e5',
      cancelButtonColor: '#6c757d'
    }).then(function(result) {
      if (!result.isConfirmed) return;
      $.ajax({
        url: BASE + 'Back_Kasbon/save',
        type: 'POST',
        data: {
          stat: 'add',
          id: '',
          id_karyawan: id_karyawan,
          tanggal: tanggal,
          jumlah: jumlah,
          keterangan: keterangan
        },
        dataType: 'json',
        success: function(res) {
          if (res.status === 'success') {
            $('#modalTambahKasbon').modal('hide');
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: res.message,
                timer: 1800,
                showConfirmButton: false
              })
              .then(function() {
                load_data();
                load_summary();
              });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Gagal!',
              text: res.message
            });
          }
        },
        error: function() {
          Swal.fire('Error!', 'Terjadi kesalahan pada server', 'error');
        }
      });
    });
  }

  // ── Simpan Kasbon (dari V_Kasbon_form.php) ────────────────────
  function simpan_kasbon() {
    var id_karyawan = $('#inp-karyawan').val();
    var tanggal = $('#inp-tanggal').val();
    var keterangan = $('#inp-keterangan').val();
    var stat = $('#inp-stat').val();
    var id = $('#inp-id').val();

    // Pastikan nilai hidden #inp-jumlah ter-update dari display
    format_input_rupiah('#inp-jumlah-display');
    var jumlah = $('#inp-jumlah').val();

    if (!id_karyawan || !tanggal || !jumlah || jumlah == 0) {
      Swal.fire('Peringatan', 'Semua field bertanda * wajib diisi', 'warning');
      return;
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

  // ── Modal Detail Kasbon ───────────────────────────────────────
  function buka_detail_kasbon(id_kasbon) {
    // Reset modal
    $('#mdTimeline').html('<div class="text-center text-muted py-5"><i class="bx bx-loader bx-spin" style="font-size:28px"></i></div>');
    $('#mdNama').text('—');
    $('#mdJabatan').text('');
    $('#mdTotalKasbon').text('Rp 0');
    $('#mdTotalBayar').text('Rp 0');
    $('#mdSisa').text('Rp 0');
    $('#modalDetailKasbon').modal('show');

    // Fetch data kasbon dulu, lalu log
    $.ajax({
      url: BASE + 'Back_Kasbon/get_by_id',
      type: 'POST',
      data: {
        id: id_kasbon
      },
      dataType: 'json'
    }).done(function(res) {
      var kasbon = (res && res.data) ? res.data : {};
      $.ajax({
        url: BASE + 'Back_Kasbon/get_log',
        type: 'GET',
        data: {
          id_kasbon: id_kasbon
        },
        dataType: 'json'
      }).done(function(log) {
        log = log || [];

        $('#mdNama').text(kasbon.nama_karyawan || '—');
        $('#mdJabatan').text(kasbon.jabatan || '');

        var totalBayar = 0;
        log.forEach(function(l) {
          if (l.tipe !== 'tambah') totalBayar += parseFloat(l.nominal) || 0;
        });
        var totalKasbon = parseFloat(kasbon.jumlah) || 0;
        var sisa = Math.max(totalKasbon - totalBayar, 0);

        $('#mdTotalKasbon').text('Rp ' + totalKasbon.toLocaleString('id-ID'));
        $('#mdTotalBayar').text('Rp ' + totalBayar.toLocaleString('id-ID'));
        $('#mdSisa').text('Rp ' + sisa.toLocaleString('id-ID'));

        var html = '';

        // Pembayaran cicilan & tambah kasbon (terbaru di atas)
        var logSorted = log.slice().reverse();
        logSorted.forEach(function(l) {
          var isTambah = l.tipe === 'tambah';
          var isLunas = !isTambah && l.sisa_setelah <= 0;
          var tgl = l.created_at ? new Date(l.created_at).toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short'
          }) : '-';
          if (isTambah) {
            html += '<div style="display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid #f1f5f9">' +
              '<div style="width:36px;height:36px;border-radius:9px;background:#fee2e2;display:flex;align-items:center;justify-content:center;flex-shrink:0">' +
              '<i class="bx bx-trending-down" style="color:#ef4444;font-size:17px"></i>' +
              '</div>' +
              '<div style="flex:1;min-width:0">' +
              '<div style="font-weight:700;font-size:13px;color:#111827">Tambah Kasbon</div>' +
              '<div style="font-size:11px;color:#6b7280;margin-top:1px">' + esc(l.keterangan || '-') + '</div>' +
              '</div>' +
              '<div style="text-align:right;flex-shrink:0">' +
              '<div style="font-weight:700;font-size:13px;color:#ef4444">-' + rupiah(l.nominal) + '</div>' +
              '<div style="font-size:11px;color:#94a3b8;margin-top:1px">' + tgl + '</div>' +
              '</div>' +
              '</div>';
          } else {
            html += '<div style="display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid #f1f5f9">' +
              '<div style="width:36px;height:36px;border-radius:9px;background:#e0f9f0;display:flex;align-items:center;justify-content:center;flex-shrink:0">' +
              '<i class="bx bx-trending-up" style="color:#0d9488;font-size:17px"></i>' +
              '</div>' +
              '<div style="flex:1;min-width:0">' +
              '<div style="font-weight:700;font-size:13px;color:#111827">Pembayaran' + (isLunas ? ' <span style="background:#dcfce7;color:#16a34a;font-size:10px;padding:2px 6px;border-radius:4px;font-weight:700">Lunas</span>' : '') + '</div>' +
              '<div style="font-size:11px;color:#6b7280;margin-top:1px">Cicilan ke-' + l.cicilan_ke + '</div>' +
              '</div>' +
              '<div style="text-align:right;flex-shrink:0">' +
              '<div style="font-weight:700;font-size:13px;color:#16a34a">+' + rupiah(l.nominal) + '</div>' +
              '<div style="font-size:11px;color:#94a3b8;margin-top:1px">' + tgl + '</div>' +
              '</div>' +
              '</div>';
          }
        });

        // Pinjaman awal (paling bawah)
        var tglPinjam = kasbon.tanggal ? new Date(kasbon.tanggal).toLocaleDateString('id-ID', {
          day: '2-digit',
          month: 'short'
        }) : '-';
        html += '<div style="display:flex;align-items:center;gap:14px;padding:12px 0">' +
          '<div style="width:36px;height:36px;border-radius:9px;background:#fee2e2;display:flex;align-items:center;justify-content:center;flex-shrink:0">' +
          '<i class="bx bx-trending-down" style="color:#ef4444;font-size:17px"></i>' +
          '</div>' +
          '<div style="flex:1;min-width:0">' +
          '<div style="font-weight:700;font-size:13px;color:#111827">Kasbon</div>' +
          '<div style="font-size:11px;color:#6b7280;margin-top:1px">' + esc(kasbon.keterangan || '-') + '</div>' +
          '</div>' +
          '<div style="text-align:right;flex-shrink:0">' +
          '<div style="font-weight:700;font-size:13px;color:#ef4444">-' + rupiah(kasbon.jumlah) + '</div>' +
          '<div style="font-size:11px;color:#94a3b8;margin-top:1px">' + tglPinjam + '</div>' +
          '</div>' +
          '</div>';

        $('#mdTimeline').html(html);
      }).fail(function() {
        $('#mdTimeline').html('<div class="text-center text-danger py-4">Gagal memuat log</div>');
      });
    }).fail(function() {
      $('#mdTimeline').html('<div class="text-center text-danger py-4">Gagal memuat data</div>');
    });
  }

  // ── Modal Bayar dari List ─────────────────────────────────────
  function buka_modal_bayar_list(id_kasbon, id_karyawan, cicilan_ke, nama, sisa) {
    $('#mb-id-kasbon').val(id_kasbon);
    $('#mb-id-karyawan').val(id_karyawan);
    $('#modalBayarLabel').text('Cicilan ke-' + cicilan_ke + ': ' + nama);
    // Pre-fill nominal dengan sisa, format rupiah
    var sisa_num = parseFloat(sisa) || 0;
    $('#mb-nominal').val(sisa_num > 0 ? 'Rp ' + sisa_num.toLocaleString('id-ID') : '0');
    $('#mb-catatan').val('');
    $('#modalBayarKasbon').modal('show');
  }

  function proses_bayar_modal() {
    var id_kasbon = $('#mb-id-kasbon').val();
    var id_karyawan = $('#mb-id-karyawan').val();
    var nominalRaw = $('#mb-nominal').val().replace(/[^0-9]/g, '');
    var nominal = parseInt(nominalRaw, 10) || 0;
    var catatan = $('#mb-catatan').val();
    var bulanIni = new Date().toISOString().slice(0, 7);

    if (nominal <= 0) {
      Swal.fire('Peringatan', 'Nominal pembayaran harus lebih dari 0', 'warning');
      return;
    }

    $('#modalBayarKasbon').modal('hide');

    $.ajax({
      url: BASE + 'Back_Kasbon/bayar_cicilan',
      type: 'POST',
      data: {
        id_kasbon: id_kasbon,
        id_karyawan: id_karyawan,
        periode: bulanIni,
        nominal: nominal,
        catatan: catatan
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
          }).then(function() {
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
    $('#lbl-jumlah-preview').text(rupiah(jumlah) + ' · ' + tenor + ' ' + (jenis === 'mingguan' ? 'minggu' : 'bulan') + ' · ' + rupiah(cicilan) + '/' + (jenis === 'mingguan' ? 'minggu' : 'bln'));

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

  // ── Filter tabs ───────────────────────────────────────────────
  function setKasbonFilter(val, el) {
    $('#filterStatus').val(val);
    $('.filter-tab').removeClass('active');
    $(el).addClass('active');
    load_data();
  }

  function resetFilter() {
    // Reset jabatan
    $('#jabatanCheckboxList input.jabatan-cb').prop('checked', false);
    $('#filterJabatan').val('');
    $('#jabatanTriggerLabel').text('- Semua Jabatan -');
    $('#jabatanSelectedCount').remove();
    $('#jabatanMultiselectPanel').removeClass('open');
    $('#jabatanMultiselectTrigger').removeClass('active');
    $('#jabatanChevron').removeClass('bx-chevron-up').addClass('bx-chevron-down');
    // Reset karyawan (kembalikan semua)
    filter_karyawan_by_jabatan([]);
    if ($('#filterKaryawan').hasClass('select2-hidden-accessible')) {
      $('#filterKaryawan').val('').trigger('change');
    } else {
      $('#filterKaryawan').val('');
    }
    load_data();
  }

  function cetak_kasbon() {
    var params = new URLSearchParams({
      status: $('#filterStatus').val(),
      id_karyawan: $('#filterKaryawan').val(),
      jabatan: $('#filterJabatan').val()
    });
    window.open(BASE + 'Back_Kasbon/print_kasbon?' + params.toString(), '_blank');
  }

  // ── Boot per halaman ──────────────────────────────────────────
  $(document).ready(function() {
    // Halaman list
    if ($('#tbl-kasbon').length) {
      // Select2 untuk filter Status (hanya jika elemen <select>, bukan hidden)
      if ($('#filterStatus').is('select')) {
        $('#filterStatus').select2({
          minimumResultsForSearch: Infinity,
          width: '100%',
          placeholder: '-- Semua Status --'
        });
      }
      load_jabatan_multiselect();
      load_karyawan_options();
      load_data();
      load_summary();

      // Jabatan multiselect events
      $(document).on('click', '#jabatanMultiselectTrigger', function(e) {
        e.stopPropagation();
        $('#jabatanMultiselectPanel').toggleClass('open');
        $(this).toggleClass('active');
        $('#jabatanChevron').toggleClass('bx-chevron-down bx-chevron-up');
      });
      $(document).on('click', function(e) {
        if (!$(e.target).closest('#jabatanMultiselectWrapper').length) {
          $('#jabatanMultiselectPanel').removeClass('open');
          $('#jabatanMultiselectTrigger').removeClass('active');
          $('#jabatanChevron').removeClass('bx-chevron-up').addClass('bx-chevron-down');
        }
      });
      $(document).on('click', '#jabatanSelectAll', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $('#jabatanCheckboxList input.jabatan-cb').prop('checked', true);
        updateJabatanFilterValue();
      });
      $(document).on('click', '#jabatanClearAll', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $('#jabatanCheckboxList input.jabatan-cb').prop('checked', false);
        updateJabatanFilterValue();
      });
      $(document).on('change', '#jabatanCheckboxList input.jabatan-cb', function() {
        updateJabatanFilterValue();
      });

      // Format rupiah saat mengetik di modal nominal
      $(document).on('input', '#mb-nominal, #tk-nominal-display', function() {
        var raw = $(this).val().replace(/[^0-9]/g, '');
        var num = parseInt(raw, 10) || 0;
        $(this).val(num > 0 ? 'Rp ' + num.toLocaleString('id-ID') : '');
      });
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