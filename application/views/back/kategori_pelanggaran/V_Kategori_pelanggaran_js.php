<script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
<script>
  const BASE = '<?php echo base_url(); ?>';
  let dtTable;

  // ── Modal helpers (Bootstrap 4 & 5) ──────────────────────────────────────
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
    load_data();
    $('#kpWarna').on('input', function() {
      $('#kpWarnaHex').val($(this).val());
      updatePreview();
    });
    $('#kpNama').on('input', updatePreview);
  });

  // ── Load & Render Table ───────────────────────────────────────────────────
  function load_data() {
    $.ajax({
      url: BASE + 'Back_Kategori_Poin/get_kategori',
      type: 'GET',
      dataType: 'json',
      success: function(rows) {
        if ($.fn.DataTable.isDataTable('#datatable')) {
          $('#datatable').DataTable().destroy();
        }

        let html = '';
        if (rows && rows.length > 0) {
          rows.forEach(function(k, i) {
            const nominalText = k.is_custom == 1 ?
              '<span class="badge-nominal-cust">Custom</span>' :
              '<span class="td-nominal">Rp ' + parseFloat(k.nominal).toLocaleString('id-ID') + '</span>';

            const statusBadge = k.aktif === 'Y' ?
              '<span class="badge-aktif">Aktif</span>' :
              '<span class="badge-nonaktif">Non-aktif</span>';

            const customBadge = k.is_custom == 1 ?
              '<span class="badge-custom-ya">Ya</span>' :
              '<span class="badge-custom-tdk">Tidak</span>';

            html += `
              <tr>
                <td class="text-center">${i + 1}</td>
                <td class="td-nama">${k.nama_kategori}</td>
                <td class="text-center">
                  <span class="color-preview" style="background:${k.warna}" title="${k.warna}"></span>
                </td>
                <td class="text-center">
                  <span class="poin-badge">${k.nilai_poin != null ? k.nilai_poin : 0} poin</span>
                </td>
                <td class="text-end">${nominalText}</td>
                <td class="text-center">${customBadge}</td>
                <td class="text-center">${statusBadge}</td>
                <td class="text-center">
                  <div class="aksi-grup">
                    <button class="aksi-btn aksi-edit" onclick="edit_data(${k.id})" title="Edit">
                      <i class="ri-edit-line"></i>
                    </button>
                    <button class="aksi-btn aksi-hapus" onclick="hapus_data(${k.id}, '${escHtml(k.nama_kategori)}')" title="Hapus">
                      <i class="ri-delete-bin-line"></i>
                    </button>
                  </div>
                </td>
              </tr>`;
          });
        } else {
          html = '<tr><td colspan="8" class="text-center text-muted py-4">Belum ada data kategori</td></tr>';
        }

        $('#show_data_kategori').html(html);
        dtTable = $('#datatable').DataTable({
          order: [
            [1, 'asc']
          ],
          pageLength: 25,
          columnDefs: [{
            orderable: false,
            targets: 0
          }],
          rowCallback: function(row, data, index) {
            var info = this.api().page.info();
            $('td:eq(0)', row).html(info.start + index + 1);
          },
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
      },
      error: function() {
        Swal.fire('Error!', 'Gagal memuat data kategori', 'error');
      }
    });
  }

  // ── Tambah ────────────────────────────────────────────────────────────────
  function tambah_data() {
    resetForm();
    $('#modalKategoriTitle').text('Tambah Kategori Pelanggaran');
    showModal('modal-kategori-pelanggaran');
  }

  // ── Edit ──────────────────────────────────────────────────────────────────
  function edit_data(id) {
    $.ajax({
      url: BASE + 'Back_Kategori_Poin/get_kategori_by_id',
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
        $('#kpId').val(d.id);
        $('#kpStat').val('edit');
        $('#kpNama').val(d.nama_kategori);
        $('#kpNominal').val(d.nominal);
        $('#kpNilaiPoin').val(d.nilai_poin || 0);
        $('#kpWarna').val(d.warna);
        $('#kpWarnaHex').val(d.warna);
        $('#kpUrutan').val(d.urutan || 0);
        const isCustom = d.is_custom == 1;
        $('#kpIsCustom').prop('checked', isCustom);
        $('#rowNominal').toggle(!isCustom);
        updatePreview();
        $('#modalKategoriTitle').text('Edit Kategori Pelanggaran');
        showModal('modal-kategori-pelanggaran');
      },
      error: function() {
        Swal.fire('Error!', 'Gagal memuat data', 'error');
      }
    });
  }

  // ── Simpan ────────────────────────────────────────────────────────────────
  $('#formKategoriPelanggaran').on('submit', function(e) {
    e.preventDefault();
    const isCustom = $('#kpIsCustom').is(':checked');
    if (!isCustom && $('#kpNominal').val() < 0) {
      Swal.fire('Perhatian!', 'Nominal tidak boleh kosong', 'warning');
      return;
    }
    const $btn = $('#btnKpSimpan');
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...');

    $.ajax({
      url: BASE + 'Back_Kategori_Poin/save_kategori',
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function(res) {
        $btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i>Simpan');
        if (res.status === 'success') {
          hideModal('modal-kategori-pelanggaran');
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
      title: 'Hapus Kategori?',
      html: `Kategori <strong>${nama}</strong> akan dihapus.<br><small class="text-muted">Tidak bisa dihapus jika sudah digunakan.</small>`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: '<i class="ri-delete-bin-line me-1"></i>Ya, Hapus',
      cancelButtonText: 'Batal',
    }).then(function(result) {
      if (!result.isConfirmed) return;
      $.ajax({
        url: BASE + 'Back_Kategori_Poin/delete_kategori',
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
    $('#formKategoriPelanggaran')[0].reset();
    $('#kpId').val('');
    $('#kpStat').val('tambah');
    $('#kpWarna').val('#fef9c3');
    $('#kpWarnaHex').val('#fef9c3');
    $('#kpNominal').val(0);
    $('#kpNilaiPoin').val(0);
    $('#kpUrutan').val(0);
    $('#kpIsCustom').prop('checked', false);
    $('#rowNominal').show();
    updatePreview();
  }

  function toggleNominalCustom() {
    const isCustom = $('#kpIsCustom').is(':checked');
    $('#rowNominal').toggle(!isCustom);
    if (isCustom) $('#kpNominal').val(0);
  }

  function syncColorFromText(hex) {
    if (/^#[0-9A-Fa-f]{6}$/.test(hex)) {
      $('#kpWarna').val(hex);
      updatePreview();
    }
  }

  function updatePreview() {
    const warna = $('#kpWarna').val() || '#fef9c3';
    const nama = $('#kpNama').val() || 'Nama Kategori';
    const r = parseInt(warna.slice(1, 3), 16);
    const g = parseInt(warna.slice(3, 5), 16);
    const b = parseInt(warna.slice(5, 7), 16);
    const bright = (r * 299 + g * 587 + b * 114) / 1000;
    $('#kpPreview').text(nama).css({
      background: warna,
      color: bright > 128 ? '#333' : '#fff',
      borderColor: warna
    });
  }

  function escHtml(str) {
    return String(str).replace(/'/g, "\\'").replace(/"/g, '&quot;');
  }
</script>