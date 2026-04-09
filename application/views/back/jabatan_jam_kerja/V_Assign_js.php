<script>
  $(document).ready(function() {
    'use strict';

    const modal_tambah = new bootstrap.Modal(document.getElementById('modal_tambah'));
    const modal_detail = new bootstrap.Modal(document.getElementById('modal_detail'));

    // Initialize Select2 for multiple selection
    $('#select_template').select2({
      placeholder: 'Pilih satu atau lebih template',
      allowClear: true,
      width: '100%',
      dropdownParent: $('#modal_tambah')
    });

    // Button Tambah Jam Kerja
    $('#btn_tambah').on('click', function() {
      $('#form_tambah')[0].reset();
      $('#select_template').val(null).trigger('change'); // Reset select2
      modal_tambah.show();
    });

    // Save Jam Kerja
    $('#btn_save').on('click', function() {
      const formData = $('#form_tambah').serialize();

      // Validasi
      const selected = $('#select_template').val();
      if (!selected || selected.length === 0) {
        Swal.fire('Peringatan', 'Pilih minimal 1 template jam kerja', 'warning');
        return;
      }

      $.ajax({
        url: '<?= base_url("Back_JabatanJamKerja/save") ?>',
        type: 'POST',
        data: formData,
        dataType: 'json',
        beforeSend: function() {
          $('#btn_save').prop('disabled', true).html('<i class="spinner-border spinner-border-sm"></i> Menyimpan...');
        },
        success: function(response) {
          if (response.status === 'success') {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil',
              text: response.message,
              showConfirmButton: false,
              timer: 1500
            }).then(() => {
              window.location.reload();
            });
          } else {
            Swal.fire('Error', response.message, 'error');
            $('#btn_save').prop('disabled', false).html('Simpan');
          }
        },
        error: function() {
          Swal.fire('Error', 'Terjadi kesalahan saat menyimpan data', 'error');
          $('#btn_save').prop('disabled', false).html('Simpan');
        }
      });
    });

    // Toggle Active Status
    $(document).on('change', '.toggle-status', function() {
      const jabatan_jam_kerja_id = $(this).data('id');
      const is_checked = $(this).is(':checked');
      const active_status = is_checked ? 'Y' : 'N';
      const card = $(this).closest('.template-card');

      $.ajax({
        url: '<?= base_url("Back_JabatanJamKerja/toggle") ?>',
        type: 'POST',
        data: {
          jabatan_jam_kerja_id: jabatan_jam_kerja_id,
          active: active_status
        },
        dataType: 'json',
        success: function(response) {
          if (response.status === 'success') {
            // Update card appearance
            if (is_checked) {
              card.removeClass('inactive').addClass('active');
            } else {
              card.removeClass('active').addClass('inactive');
            }

            // Toast notification
            Swal.fire({
              icon: 'success',
              title: 'Berhasil',
              text: response.message,
              toast: true,
              position: 'top-end',
              showConfirmButton: false,
              timer: 3000,
              timerProgressBar: true
            });
          } else {
            Swal.fire('Error', response.message, 'error');
            // Revert toggle
            $(this).prop('checked', !is_checked);
          }
        }.bind(this),
        error: function() {
          Swal.fire('Error', 'Gagal mengubah status', 'error');
          // Revert toggle
          $(this).prop('checked', !is_checked);
        }.bind(this)
      });
    });

    // Delete Assignment
    $(document).on('click', '.btn-delete', function() {
      const jabatan_jam_kerja_id = $(this).data('id');
      const nama_template = $(this).data('nama');

      Swal.fire({
        title: 'Konfirmasi Hapus',
        text: `Hapus jam kerja "${nama_template}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6'
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: '<?= base_url("Back_JabatanJamKerja/delete") ?>',
            type: 'POST',
            data: {
              jabatan_jam_kerja_id: jabatan_jam_kerja_id
            },
            dataType: 'json',
            success: function(response) {
              if (response.status === 'success') {
                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil',
                  text: response.message,
                  showConfirmButton: false,
                  timer: 1500
                }).then(() => {
                  window.location.reload();
                });
              } else {
                Swal.fire('Error', response.message, 'error');
              }
            },
            error: function() {
              Swal.fire('Error', 'Gagal menghapus data', 'error');
            }
          });
        }
      });
    });

    // View Detail Jam Kerja
    $(document).on('click', '.view-detail', function(e) {
      e.preventDefault();
      const jam_kerja_master_id = $(this).data('id');

      $('#detail_content').html('<div class="text-center"><div class="spinner-border" role="status"></div></div>');
      modal_detail.show();

      $.ajax({
        url: '<?= base_url("Back_JabatanJamKerja/get_detail") ?>',
        type: 'GET',
        data: {
          jam_kerja_master_id: jam_kerja_master_id
        },
        dataType: 'json',
        success: function(response) {
          if (response.status === 'success' && response.data.length > 0) {
            let html = '<table class="table table-bordered table-sm">';
            html += '<thead class="table-light">';
            html += '<tr><th>Hari</th><th>Jam Masuk</th><th>Batas Telat</th><th>Jam Pulang</th><th>Status</th></tr>';
            html += '</thead><tbody>';

            response.data.forEach(function(item) {
              const status_badge = item.active === 'Y' ?
                '<span class="badge bg-success">Aktif</span>' :
                '<span class="badge bg-secondary">Nonaktif</span>';

              html += `<tr>
                <td><strong>${item.hari}</strong></td>
                <td>${item.jam_masuk}</td>
                <td>${item.jam_telat}</td>
                <td>${item.jam_pulang}</td>
                <td>${status_badge}</td>
              </tr>`;
            });

            html += '</tbody></table>';
            $('#detail_content').html(html);
          } else {
            $('#detail_content').html('<div class="alert alert-warning">Detail tidak ditemukan</div>');
          }
        },
        error: function() {
          $('#detail_content').html('<div class="alert alert-danger">Gagal memuat detail</div>');
        }
      });
    });
  });
</script>