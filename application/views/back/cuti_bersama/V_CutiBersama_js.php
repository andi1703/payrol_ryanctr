<script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
<script>
  let table;

  $(document).ready(function() {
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
      url: '<?php echo base_url("Back_CutiBersama/get_data_cuti_bersama"); ?>',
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
                <td class="td-tgl-mulai">${formatTanggal(row.tanggal_mulai)}</td>
                <td class="td-tgl-selesai">${formatTanggal(row.tanggal_selesai)}</td>
                <td class="td-nama">${row.nama_cuti || '-'}</td>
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

        $('#show_data_cuti_bersama').html(html);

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
        Swal.fire('Error!', 'Gagal memuat data cuti bersama', 'error');
      }
    });
  }

  function tambah_data() {
    $('#formCutiBersama')[0].reset();
    $('[name="id"]').val('');
    $('[name="stat"]').val('add');
    $('#form-modal-cuti-bersama-form .modal-title').text('Tambah Cuti Bersama');
    showModal('#form-modal-cuti-bersama-form');
  }

  $('#formCutiBersama').on('submit', function(e) {
    e.preventDefault();

    const $btn = $(this).find('button[type="submit"]');
    $btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i>Menyimpan...');

    $.ajax({
      url: '<?php echo base_url("Back_CutiBersama/save_data"); ?>',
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
          hideModal('#form-modal-cuti-bersama-form');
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
      url: '<?php echo base_url("Back_CutiBersama/get_cuti_bersama_by_id"); ?>',
      type: 'POST',
      data: {
        id: id
      },
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success' && response.data) {
          const data = response.data;
          $('[name="id"]').val(data.id);
          $('[name="tanggal_mulai"]').val(data.tanggal_mulai);
          $('[name="tanggal_selesai"]').val(data.tanggal_selesai);
          $('[name="nama_cuti"]').val(data.nama_cuti);
          $('[name="keterangan"]').val(data.keterangan);
          $('[name="stat"]').val('edit');
          $('#form-modal-cuti-bersama-form .modal-title').text('Edit Cuti Bersama');
          showModal('#form-modal-cuti-bersama-form');
        } else {
          Swal.fire('Error!', response.message || 'Data tidak ditemukan', 'error');
        }
      },
      error: function(xhr, status, error) {
        console.error('Error:', error);
        Swal.fire('Error!', 'Gagal mengambil data cuti bersama', 'error');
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
          url: '<?php echo base_url("Back_CutiBersama/delete_data"); ?>',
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