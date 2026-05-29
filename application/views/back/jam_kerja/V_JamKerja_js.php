<script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
<script>
  let table;

  $(document).ready(function() {
    load_data();
    show_status_alert();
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

  function show_status_alert() {
    const params = new URLSearchParams(window.location.search);
    const status = params.get('status');
    const message = params.get('message');

    if (status && message) {
      Swal.fire({
        icon: status === 'success' ? 'success' : 'error',
        title: status === 'success' ? 'Berhasil!' : 'Gagal!',
        text: message,
        timer: 2500,
        showConfirmButton: false
      });
      // remove query string
      if (history.replaceState) {
        const url = window.location.href.split('?')[0];
        history.replaceState(null, '', url);
      }
    }
  }

  function load_data() {
    $.ajax({
      url: '<?php echo base_url("Back_JamKerja/get_data"); ?>',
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
                <td>${row.nama || '-'}</td>
                <td class="text-center">
                  <span class="badge-jamkerja" onclick="detail_data(${row.jam_kerja_master_id})">Jam kerja</span>
                </td>
                <td class="text-center">
                  <div class="aksi-grup">
                    <button class="aksi-btn aksi-detail" onclick="detail_data(${row.jam_kerja_master_id})" title="Detail">
                      <i class="ri-eye-line"></i>
                    </button>
                    <a class="aksi-btn aksi-edit" href="<?php echo base_url('Back_JamKerja/edit/'); ?>${row.jam_kerja_master_id}" title="Edit">
                      <i class="ri-edit-line"></i>
                    </a>
                    <button class="aksi-btn aksi-hapus" onclick="hapus_data(${row.jam_kerja_master_id})" title="Hapus">
                      <i class="ri-delete-bin-line"></i>
                    </button>
                  </div>
                </td>
              </tr>`;
          });
        } else {
          html = '<tr><td colspan="4" class="text-center text-muted">Tidak ada data</td></tr>';
        }

        $('#show_data_jam_kerja').html(html);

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
        Swal.fire('Error!', 'Gagal memuat data jam kerja', 'error');
      }
    });
  }

  function detail_data(id) {
    $.ajax({
      url: '<?php echo base_url("Back_JamKerja/get_detail"); ?>',
      type: 'POST',
      data: {
        id: id
      },
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success') {
          const master = response.master;
          const details = response.details || [];
          $('#detail_jam_kerja_title').text('Jam Kerja ' + (master.nama || ''));

          let html = '';
          details.forEach(row => {
            html += `
              <tr>
                <td>${row.hari}</td>
                <td>${row.jam_masuk}</td>
                <td>${row.jam_telat}</td>
                <td>${row.jam_pulang}</td>
              </tr>`;
          });

          if (html === '') {
            html = '<tr><td colspan="4" class="text-center text-muted">Tidak ada data</td></tr>';
          }

          $('#detail_jam_kerja_body').html(html);
          showModal('#modal-jam-kerja-detail');
        } else {
          Swal.fire('Error!', response.message || 'Data tidak ditemukan', 'error');
        }
      },
      error: function(xhr, status, error) {
        console.error('Error:', error);
        Swal.fire('Error!', 'Gagal mengambil detail jam kerja', 'error');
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
          url: '<?php echo base_url("Back_JamKerja/delete_data"); ?>',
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
            Swal.fire('Error!', 'Gagal menghapus data', 'error');
          }
        });
      }
    });
  }
</script>