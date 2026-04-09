<script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
<script>
  const BASE = '<?php echo base_url(); ?>';
  let dtTable;
  let _karyawanList = [];
  let _kategoriList = [];

  // ── Modal helpers ─────────────────────────────────────────────────────────
  function showModal(id) {
    try {
      if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const el = document.getElementById(id);
        (bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el)).show();
        return;
      }
    } catch (e) {}
    $('#' + id).modal('show');
  }

  function hideModal(id) {
    try {
      if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const el = document.getElementById(id);
        (bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el)).hide();
        return;
      }
    } catch (e) {}
    $('#' + id).modal('hide');
  }

  // ── Boot ──────────────────────────────────────────────────────────────────
  $(document).ready(function() {
    $.when(load_karyawan(), load_kategori()).done(function() {
      load_jabatan_multiselect();
      load_data();
    });

    // ── Jabatan Multiselect Events ────────────────────────────────────────
    $(document).on('click', '#jabatanMultiselectTrigger', function(e) {
      e.stopPropagation();
      $('#jabatanMultiselectPanel').toggleClass('open');
      $('#jabatanMultiselectTrigger').toggleClass('active');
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
      render_karyawan_filter();
    });

    $('#fKaryawan').on('change', load_data);
  });

  // ── Load dropdown data ────────────────────────────────────────────────────
  function load_karyawan() {
    return $.ajax({
      url: BASE + 'Back_Pelanggaran/get_karyawan_list',
      type: 'GET',
      dataType: 'json',
      success: function(rows) {
        _karyawanList = rows || [];
        render_karyawan_filter();
        render_karyawan_modal('');
      }
    });
  }

  function load_jabatan_multiselect() {
    $.ajax({
      url: BASE + 'Back_Jabatan/get_all',
      type: 'GET',
      dataType: 'json',
      success: function(data) {
        var html = '';
        (data || []).forEach(function(j) {
          var name = escHtml(j.jabatan || '');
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

  function render_karyawan_filter() {
    const selectedJabatans = $('#jabatanCheckboxList input.jabatan-cb:checked').map(function() {
      return $(this).val();
    }).get();
    const filtered = selectedJabatans.length > 0 ?
      _karyawanList.filter(k => selectedJabatans.includes(k.jabatan)) :
      _karyawanList;
    let opts = '<option value="">Semua Karyawan</option>';
    filtered.forEach(k => {
      opts += `<option value="${k.id}">${escHtml(k.nip ? k.nip + ' - ' + k.nama : k.nama)} (${escHtml(k.jabatan || '-')})</option>`;
    });
    $('#fKaryawan').html(opts);
  }

  function render_karyawan_modal(jabatan) {
    const filtered = jabatan ? _karyawanList.filter(k => k.jabatan === jabatan) : _karyawanList;
    let opts = '<option value="">— Pilih Karyawan —</option>';
    filtered.forEach(k => {
      opts += `<option value="${k.id}">${escHtml(k.nip ? k.nip + ' - ' + k.nama : k.nama)} (${escHtml(k.jabatan || '-')})</option>`;
    });
    $('#ipKaryawanId').html(opts);
  }

  function load_kategori() {
    return $.ajax({
      url: BASE + 'Back_Pelanggaran/get_kategori?aktif=1',
      type: 'GET',
      dataType: 'json',
      success: function(rows) {
        _kategoriList = rows || [];
        let opts = '<option value="">— Pilih Kategori —</option>';
        rows.forEach(k => {
          opts += `<option value="${k.id}" data-custom="${k.is_custom}" data-nominal="${k.nominal}" data-poin="${k.nilai_poin}" data-warna="${k.warna}">${escHtml(k.nama_kategori)}</option>`;
        });
        $('#ipKategoriId').html(opts);
      }
    });
  }

  // ── Load & Render Table ───────────────────────────────────────────────────
  function load_data() {
    const params = {
      tgl_awal: $('#fTglAwal').val(),
      tgl_akhir: $('#fTglAkhir').val(),
      jabatan: $('#filterJabatan').val(),
      karyawan_id: $('#fKaryawan').val(),
    };

    $.ajax({
      url: BASE + 'Back_Pelanggaran/get_data',
      type: 'GET',
      data: params,
      dataType: 'json',
      success: function(res) {
        if ($.fn.DataTable.isDataTable('#datatable')) {
          $('#datatable').DataTable().destroy();
        }

        const rows = res.data || [];
        let html = '';
        if (rows.length > 0) {
          rows.forEach(function(p, i) {
            const warna = p.warna || '#e2e8f0';
            const r = parseInt(warna.slice(1, 3), 16) || 200;
            const g = parseInt(warna.slice(3, 5), 16) || 200;
            const b = parseInt(warna.slice(5, 7), 16) || 200;
            const bright = (r * 299 + g * 587 + b * 114) / 1000;
            const txtClr = bright > 128 ? '#333' : '#fff';

            const tgl = p.tanggal ? new Date(p.tanggal).toLocaleDateString('id-ID', {
              day: '2-digit',
              month: 'short',
              year: 'numeric'
            }) : '-';
            const nominal = parseFloat(p.nominal).toLocaleString('id-ID');
            const ket = p.keterangan ? escHtml(p.keterangan) : '<span class="text-muted">-</span>';

            html += `
              <tr>
                <td class="text-center">${i+1}</td>
                <td>
                  <div class="fw-bold">${escHtml(p.nama_karyawan || '-')}</div>
                  <small class="text-muted">${escHtml(p.jabatan || '')}${p.nip ? ' · ' + escHtml(p.nip) : ''}</small>
                </td>
                <td>${tgl}</td>
                <td>
                  <span class="color-badge" style="background:${warna};color:${txtClr};">
                    ${escHtml(p.nama_kategori || '-')}
                  </span>
                </td>
                <td class="text-wrap small">${ket}</td>
                <td class="text-end fw-bold text-danger">Rp ${nominal}</td>
                <td class="text-center">
                  <div class="btn-group">
                    <button class="btn btn-sm btn-warning" onclick="edit_data(${p.id})" title="Edit">
                      <i class="ri-edit-line"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="hapus_data(${p.id}, '${escHtml(p.nama_karyawan)}')" title="Hapus">
                      <i class="ri-delete-bin-line"></i>
                    </button>
                  </div>
                </td>
              </tr>`;
          });
        } else {
          html = '<tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data pelanggaran</td></tr>';
        }

        $('#show_data_pelanggaran').html(html);

        dtTable = $('#datatable').DataTable({
          order: [
            [2, 'desc'],
            [1, 'asc']
          ],
          pageLength: 25,
          language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            zeroRecords: 'Data tidak ditemukan',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(dari _MAX_ total)',
            paginate: {
              first: 'Awal',
              last: 'Akhir',
              next: '›',
              previous: '‹'
            }
          }
        });

        // summary
        if (rows.length > 0) {
          const totalNominal = rows.reduce((s, p) => s + parseFloat(p.nominal || 0), 0);
          $('#sumTotal').text(rows.length + ' data');
          $('#sumNominal').text('Rp ' + totalNominal.toLocaleString('id-ID'));
          $('#summaryRow').removeClass('d-none');
        } else {
          $('#summaryRow').addClass('d-none');
        }
      },
      error: function() {
        Swal.fire('Error!', 'Gagal memuat data pelanggaran', 'error');
      }
    });
  }

  // ── Tambah ────────────────────────────────────────────────────────────────
  function tambah_data() {
    resetForm();
    $('#modalInputTitle').text('Tambah Pelanggaran');
    showModal('modal-input-pelanggaran');
  }

  // ── Edit ──────────────────────────────────────────────────────────────────
  function edit_data(id) {
    $.ajax({
      url: BASE + 'Back_Pelanggaran/get_by_id',
      type: 'POST',
      data: {
        id: id
      },
      dataType: 'json',
      success: function(res) {
        if (res.status !== 'success') {
          Swal.fire('Error!', res.message, 'error');
          return;
        }
        const d = res.data;
        resetForm();
        $('#ipId').val(d.id);
        $('#ipStat').val('edit');
        $('#ipKaryawanId').val(d.karyawan_id);
        $('#ipTanggal').val(d.tanggal);
        $('#ipKategoriId').val(d.kategori_id).trigger('change');
        if (d.is_custom == 1) $('#ipNominal').val(d.nominal);
        $('#ipKeterangan').val(d.keterangan || '');
        $('#modalInputTitle').text('Edit Pelanggaran');
        showModal('modal-input-pelanggaran');
      },
      error: function() {
        Swal.fire('Error!', 'Gagal memuat data', 'error');
      }
    });
  }

  // ── Kategori change → show/hide nominal ──────────────────────────────────
  function onKategoriChange(sel) {
    const opt = $(sel).find('option:selected');
    const isCustom = opt.data('custom') == 1;
    const nominal = opt.data('nominal') || 0;
    const poin = opt.data('poin') || 0;
    const warna = opt.data('warna') || '';

    if (isCustom) {
      $('#rowNominalInput').removeClass('d-none');
      $('#ipKategoriInfo').html('<i class="bx bx-info-circle text-info"></i> Nominal diisi manual.');
    } else {
      $('#rowNominalInput').addClass('d-none');
      $('#ipKategoriInfo').html(
        `<i class="bx bx-money text-success"></i> Potongan: <strong>Rp ${parseFloat(nominal).toLocaleString('id-ID')}</strong>` +
        (poin > 0 ? ` · <strong>${poin} poin</strong>` : '')
      );
    }
  }

  // ── Submit ────────────────────────────────────────────────────────────────
  $('#formInputPelanggaran').on('submit', function(e) {
    e.preventDefault();
    const $btn = $('#btnIpSimpan');
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...');

    $.ajax({
      url: BASE + 'Back_Pelanggaran/save_data',
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function(res) {
        $btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i>Simpan');
        if (res.status === 'success') {
          hideModal('modal-input-pelanggaran');
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: res.message,
            timer: 1800,
            showConfirmButton: false
          });
          load_data();
        } else {
          Swal.fire('Gagal!', res.message, 'error');
        }
      },
      error: function() {
        $btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i>Simpan');
        Swal.fire('Error!', 'Terjadi kesalahan pada server', 'error');
      }
    });
  });

  // ── Hapus ─────────────────────────────────────────────────────────────────
  function hapus_data(id, nama) {
    Swal.fire({
      title: 'Hapus Pelanggaran?',
      html: `Catatan pelanggaran <strong>${escHtml(nama)}</strong> akan dihapus.`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: '<i class="ri-delete-bin-line me-1"></i>Ya, Hapus',
      cancelButtonText: 'Batal',
    }).then(function(result) {
      if (!result.isConfirmed) return;
      $.ajax({
        url: BASE + 'Back_Pelanggaran/delete_data',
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
            });
            load_data();
          } else {
            Swal.fire('Gagal!', res.message, 'error');
          }
        },
        error: function() {
          Swal.fire('Error!', 'Gagal menghapus data', 'error');
        }
      });
    });
  }

  // ── Helpers ───────────────────────────────────────────────────────────────
  function resetForm() {
    $('#formInputPelanggaran')[0].reset();
    $('#ipId').val('');
    $('#ipStat').val('tambah');
    $('#ipTanggal').val('<?php echo date("Y-m-d"); ?>');
    $('#ipNominal').val(0);
    $('#rowNominalInput').addClass('d-none');
    $('#ipKategoriInfo').html('');
    render_karyawan_modal('');
    load_kategori();
  }

  // ── Reset Filter ─────────────────────────────────────────────────────────
  function reset_filter() {
    $('#fTglAwal').val('<?php echo date('Y-m-01'); ?>');
    $('#fTglAkhir').val('<?php echo date('Y-m-t'); ?>');
    $('#jabatanCheckboxList input.jabatan-cb').prop('checked', false);
    updateJabatanFilterValue();
    render_karyawan_filter();
    $('#fKaryawan').val('');
    load_data();
  }

  // ── Sync Telat dari Absensi ─────────────────────────────────────────────
  function sync_telat() {
    // Deteksi bulan/tahun dari filter tanggal awal
    const tglAwal = $('#fTglAwal').val() || '<?php echo date("Y-m-01"); ?>';
    const parts = tglAwal.split('-');
    const bulan = parseInt(parts[1]);
    const tahun = parseInt(parts[0]);
    const BULAN = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    Swal.fire({
      title: 'Sync Keterlambatan?',
      html: 'Import data telat dari laporan absensi<br><strong>' +
        BULAN[bulan] + ' ' + tahun + '</strong> ke data pelanggaran.<br>' +
        '<small class="text-muted">Yang sudah ada tidak akan digandakan.</small>',
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#f59e0b',
      cancelButtonColor: '#6c757d',
      confirmButtonText: '<i class="bx bx-sync me-1"></i>Ya, Sync',
      cancelButtonText: 'Batal',
    }).then(function(result) {
      if (!result.isConfirmed) return;

      const $btn = $('#btnSyncTelat');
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
          $btn.prop('disabled', false).html('<i class="bx bx-sync me-1"></i>Sync Telat dari Absensi');
          if (res.status === 'success') {
            Swal.fire({
              icon: res.inserted > 0 ? 'success' : 'info',
              title: res.inserted > 0 ? 'Berhasil!' : 'Info',
              text: res.message,
              timer: 2500,
              showConfirmButton: false
            });
            load_data();
          } else {
            Swal.fire('Gagal!', res.message, 'error');
          }
        },
        error: function() {
          $btn.prop('disabled', false).html('<i class="bx bx-sync me-1"></i>Sync Telat dari Absensi');
          Swal.fire('Error!', 'Terjadi kesalahan pada server', 'error');
        }
      });
    });
  }

  function escHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }
</script>