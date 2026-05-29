<script src="<?php echo base_url('assets_back/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js'); ?>"></script>
<script src="<?php echo base_url('assets_back/libs/bootstrap-datepicker/locales/bootstrap-datepicker.id.min.js'); ?>"></script>
<script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
<script>
  let table;

  $(document).ready(function() {
    load_data();

    // Init bootstrap-datepicker
    $('#dpTanggalLibur').datepicker({
      format: 'dd/mm/yyyy',
      autoclose: true,
      todayHighlight: true,
      language: 'id',
      orientation: 'bottom auto'
    }).on('changeDate', function(e) {
      // Sync hidden field as YYYY-MM-DD
      var d = e.date;
      if (!d) return;
      var ymd = d.getFullYear() + '-' +
        String(d.getMonth() + 1).padStart(2, '0') + '-' +
        String(d.getDate()).padStart(2, '0');
      $('#tanggal_libur').val(ymd);
    });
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

  function formatTanggal(tanggal) {
    if (!tanggal) return '-';
    const date = new Date(tanggal);
    const options = {
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    };
    return date.toLocaleDateString('id-ID', options);
  }

  function load_data() {
    $.ajax({
      url: '<?php echo base_url("Back_HariLibur/get_data_hari_libur"); ?>',
      type: 'POST',
      dataType: 'json',
      success: function(response) {
        if ($.fn.DataTable.isDataTable('#datatable')) {
          $('#datatable').DataTable().destroy();
        }

        let html = '';
        if (response.show_data && response.show_data.length > 0) {
          response.show_data.forEach((row, index) => {
            html += `
              <tr>
                <td class="text-center">${index + 1}</td>
                <td class="td-tanggal">${formatTanggal(row.tanggal_libur)}</td>
                <td class="td-nama">${row.nama_libur || '-'}</td>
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
          html = '<tr><td colspan="5" class="text-center text-muted">Tidak ada data</td></tr>';
        }

        $('#show_data_hari_libur').html(html);

        // Initialize DataTable
        table = $('#datatable').DataTable({
          order: [
            [1, 'desc']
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
        Swal.fire('Error!', 'Gagal memuat data hari libur', 'error');
      }
    });
  }

  function tambah_data() {
    $('#formHariLibur')[0].reset();
    $('#tanggal_libur_display').val('');
    $('#tanggal_libur').val('');
    $('#dpTanggalLibur').datepicker('update', '');
    $('[name="id"]').val('');
    $('[name="stat"]').val('add');
    $('#form-modal-hari-libur-form .modal-title').text('Tambah Hari Libur');
    showModal('#form-modal-hari-libur-form');
  }

  $('#formHariLibur').on('submit', function(e) {
    e.preventDefault();

    const $btn = $(this).find('button[type="submit"]');
    $btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i>Menyimpan...');

    $.ajax({
      url: '<?php echo base_url("Back_HariLibur/save_data"); ?>',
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
          hideModal('#form-modal-hari-libur-form');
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
      url: '<?php echo base_url("Back_HariLibur/get_hari_libur_by_id"); ?>',
      type: 'POST',
      data: {
        id: id
      },
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success' && response.data) {
          const data = response.data;
          $('[name="id"]').val(data.id);
          // Set datepicker display and hidden field
          if (data.tanggal_libur) {
            var parts = data.tanggal_libur.split('-');
            var display = parts[2] + '/' + parts[1] + '/' + parts[0];
            $('#tanggal_libur_display').val(display);
            $('#dpTanggalLibur').datepicker('setDate', new Date(data.tanggal_libur));
            $('#tanggal_libur').val(data.tanggal_libur);
          }
          $('[name="nama_libur"]').val(data.nama_libur);
          $('[name="keterangan"]').val(data.keterangan);
          $('[name="stat"]').val('edit');
          $('#form-modal-hari-libur-form .modal-title').text('Edit Hari Libur');
          showModal('#form-modal-hari-libur-form');
        } else {
          Swal.fire('Error!', response.message || 'Data tidak ditemukan', 'error');
        }
      },
      error: function(xhr, status, error) {
        console.error('Error:', error);
        Swal.fire('Error!', 'Gagal mengambil data hari libur', 'error');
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
          url: '<?php echo base_url("Back_HariLibur/delete_data"); ?>',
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