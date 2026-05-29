<script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
<script>
  let table;
  let jabatanList = [];

  $(document).ready(function() {
    load_jabatan();
    load_data();
  });

  // Helpers to show/hide modal compatible with Bootstrap 4 and 5
  function showModal(selector) {
    try {
      if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const el = document.querySelector(selector);
        if (!el) return;
        let inst = bootstrap.Modal.getInstance(el);
        if (!inst) inst = new bootstrap.Modal(el);
        inst.show();
        return;
      }
    } catch (e) {}
    if ($.fn.modal) {
      $(selector).modal('show');
    } else {
      $(selector).show();
    }
  }

  function hideModal(selector) {
    try {
      if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const el = document.querySelector(selector);
        if (!el) return;
        let inst = bootstrap.Modal.getInstance(el);
        if (!inst) inst = new bootstrap.Modal(el);
        inst.hide();
        return;
      }
    } catch (e) {}
    if ($.fn.modal) {
      $(selector).modal('hide');
    } else {
      $(selector).hide();
    }
  }

  function load_jabatan() {
    $.ajax({
      url: '<?php echo base_url("Back_Jabatan/get_all"); ?>',
      type: 'GET',
      dataType: 'json',
      success: function(response) {
        jabatanList = response;
        let options = '<option value="">-- Pilih Jabatan --</option>';
        response.forEach(function(item) {
          options += `<option value="${item.id}">${item.jabatan}</option>`;
        });
        $('#jabatan_id').html(options);

        // Initialize Select2 (dropdownParent required inside modal)
        if ($.fn.select2) {
          $('#jabatan_id').select2({
            placeholder: '-- Pilih Jabatan --',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#form-modal-hak-cuti-form')
          });
          $('#jenis_cuti').select2({
            placeholder: '-- Pilih Jenis Cuti --',
            allowClear: true,
            width: '100%',
            minimumResultsForSearch: Infinity,
            dropdownParent: $('#form-modal-hak-cuti-form')
          });
        }
      },
      error: function(xhr, status, error) {
        console.error('Error loading jabatan:', error);
      }
    });
  }

  function load_data() {
    $.ajax({
      url: '<?php echo base_url("Back_HakCutiJabatan/get_data_hak_cuti"); ?>',
      type: 'POST',
      dataType: 'json',
      success: function(response) {
        if ($.fn.DataTable.isDataTable('#datatable')) {
          $('#datatable').DataTable().destroy();
        }

        let html = '';
        if (response.show_data && response.show_data.length > 0) {
          response.show_data.forEach((row, index) => {
            const jenisBadgeMap = {
              tahunan: '<span class="badge-tahunan">Cuti Tahunan</span>',
              sakit: '<span class="badge-sakit">Cuti Sakit</span>',
              izin: '<span class="badge-izin">Cuti Izin</span>',
              lainnya: '<span class="badge-lainnya">Lainnya</span>'
            };
            const jenisBadge = jenisBadgeMap[row.jenis_cuti] || `<span class="badge-lainnya">${row.jenis_cuti || '-'}</span>`;
            html += `
              <tr>
                <td class="text-center">${index + 1}</td>
                <td class="td-jabatan">${row.nama_jabatan || '-'}</td>
                <td class="text-center">${jenisBadge}</td>
                <td class="text-center"><span class="badge-hari">${row.jumlah_cuti_tahunan} hari</span></td>
                <td class="td-ket">${row.keterangan || '-'}</td>
                <td class="text-center">
                  <div class="aksi-grup">
                    <button class="aksi-btn aksi-edit" onclick="edit_data(${row.id})" title="Edit">
                      <i class="ri-edit-line"></i>
                    </button>
                    <button class="aksi-btn aksi-hapus" onclick="hapus_data(${row.id})" title="Hapus">
                      <i class="ri-delete-bin-line"></i>
                    </button>
                  </div>
                </td>
              </tr>`;
          });
        } else {
          html = '<tr><td colspan="6" class="text-center text-muted">Tidak ada data</td></tr>';
        }

        $('#show_data_hak_cuti').html(html);

        // Initialize DataTable
        table = $('#datatable').DataTable({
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
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Data tidak ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            infoFiltered: "(difilter dari _MAX_ total data)",
            paginate: {
              first: "Pertama",
              last: "Terakhir",
              next: "Selanjutnya",
              previous: "Sebelumnya"
            }
          }
        });
      },
      error: function(xhr, status, error) {
        console.error('Error loading data:', error);
        Swal.fire('Error!', 'Gagal memuat data hak cuti', 'error');
      }
    });
  }

  function tambah_data() {
    $('#formHakCuti')[0].reset();
    $('[name="id"]').val('');
    $('[name="stat"]').val('add');
    if ($.fn.select2) {
      $('#jabatan_id').val(null).trigger('change');
      $('#jenis_cuti').val(null).trigger('change');
    } else {
      $('#jabatan_id').val('');
      $('#jenis_cuti').val('');
    }
    $('#form-modal-hak-cuti-form .modal-title').text('Tambah Hak Cuti Jabatan');
    showModal('#form-modal-hak-cuti-form');
  }

  $('#formHakCuti').on('submit', function(e) {
    e.preventDefault();

    const stat = $('[name="stat"]').val();

    // Validate jabatan selection
    const selectedJabatan = $('#jabatan_id').val();
    if (!selectedJabatan || selectedJabatan === '') {
      Swal.fire('Validasi', 'Pilih jabatan terlebih dahulu', 'warning');
      return;
    }

    // Validate jenis cuti
    if (!$('#jenis_cuti').val()) {
      Swal.fire('Validasi', 'Pilih jenis cuti terlebih dahulu', 'warning');
      return;
    }

    const $btn = $(this).find('button[type="submit"]');
    $btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i>Menyimpan...');

    $.ajax({
      url: '<?php echo base_url("Back_HakCutiJabatan/save_data"); ?>',
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function(response) {
        $btn.prop('disabled', false).html('Simpan');

        if (response.status === 'success') {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: response.message,
            timer: 2000,
            showConfirmButton: false
          });
          hideModal('#form-modal-hak-cuti-form');
          load_data();
        } else {
          Swal.fire('Error!', response.message, 'error');
        }
      },
      error: function(xhr, status, error) {
        $btn.prop('disabled', false).html('Simpan');
        console.error('Error:', error);
        Swal.fire('Error!', 'Terjadi kesalahan saat menyimpan data', 'error');
      }
    });
  });

  function edit_data(id) {
    $.ajax({
      url: '<?php echo base_url("Back_HakCutiJabatan/get_hak_cuti_by_id"); ?>',
      type: 'POST',
      data: {
        id: id
      },
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success' && response.data) {
          const data = response.data;

          $('[name="id"]').val(data.id);
          $('[name="stat"]').val('edit');

          // Set jabatan value (Select2)
          if ($.fn.select2) {
            $('#jabatan_id').val(data.jabatan_id).trigger('change');
          } else {
            $('#jabatan_id').val(data.jabatan_id);
          }

          if ($.fn.select2) {
            $('#jenis_cuti').val(data.jenis_cuti || '').trigger('change');
          } else {
            $('#jenis_cuti').val(data.jenis_cuti || '');
          }
          $('[name="jumlah_cuti_tahunan"]').val(data.jumlah_cuti_tahunan);
          $('[name="keterangan"]').val(data.keterangan);

          $('#form-modal-hak-cuti-form .modal-title').text('Edit Hak Cuti Jabatan');
          showModal('#form-modal-hak-cuti-form');
        } else {
          Swal.fire('Error!', response.message || 'Data tidak ditemukan', 'error');
        }
      },
      error: function(xhr, status, error) {
        console.error('Error:', error);
        Swal.fire('Error!', 'Gagal mengambil data hak cuti', 'error');
      }
    });
  }

  function hapus_data(id) {
    Swal.fire({
      title: 'Yakin ingin menghapus?',
      text: 'Data yang dihapus tidak dapat dikembalikan!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: '<?php echo base_url("Back_HakCutiJabatan/delete_data"); ?>',
          type: 'POST',
          data: 'id=' + id,
          dataType: 'json',
          success: function(response) {
            if (response.status === 'success') {
              Swal.fire({
                icon: 'success',
                title: 'Terhapus!',
                text: response.message,
                timer: 2000,
                showConfirmButton: false
              });
              load_data();
            } else {
              Swal.fire('Error!', response.message, 'error');
            }
          },
          error: function(xhr, status, error) {
            console.error('Error:', error);
            console.error('Response:', xhr.responseText);
            Swal.fire('Error!', 'Gagal menghapus data', 'error');
          }
        });
      }
    });
  }
</script>