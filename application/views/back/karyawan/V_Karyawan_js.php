<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
<!-- Select2 JS (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  let table;

  $(document).ready(function() {
    // Initialize DataTable on existing data
    table = $('#datatable').DataTable({
      order: [
        [3, 'asc']
      ],
      pageLength: 25,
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

    load_dropdown();

    // Flatpickr date pickers (format: dd/mm/yyyy, value sent as YYYY-MM-DD)
    flatpickr('#tanggal_lahir', {
      dateFormat: 'Y-m-d',
      altInput: true,
      altFormat: 'd/m/Y',
      allowInput: true
    });
    flatpickr('#tanggal_masuk', {
      dateFormat: 'Y-m-d',
      altInput: true,
      altFormat: 'd/m/Y',
      allowInput: true
    });

    // Bind add button
    $(document).on('click', '#btnTambah', function(e) {
      e.preventDefault();
      tambah_data();
    });
    // Keep selects as plain Bootstrap selects (no search box)

    // Toggle password visibility
    $(document).on('click', '#togglePassword', function() {
      const $pw = $('#password');
      if (!$pw.length) return;
      const type = $pw.attr('type') === 'password' ? 'text' : 'password';
      $pw.attr('type', type);
      $(this).find('i').toggleClass('fa-eye fa-eye-slash');
    });

    // Close modal buttons fallback (support data-dismiss and data-bs-dismiss)
    $(document).on('click', '[data-dismiss], [data-bs-dismiss], .btn-close', function(e) {
      // find closest modal
      const $modal = $(this).closest('.modal');
      if ($modal.length) hideModal('#' + $modal.attr('id'));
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

  function load_data() {
    $.ajax({
      url: '<?php echo base_url("Back_Karyawan/get_data_karyawan"); ?>',
      type: 'POST',
      dataType: 'json',
      success: function(response) {
        console.log('Data karyawan loaded:', response);

        // Destroy DataTable if exists
        if ($.fn.DataTable.isDataTable('#datatable')) {
          $('#datatable').DataTable().clear().destroy();
        }

        // Build rows
        let rows = [];
        if (response.show_data && response.show_data.length > 0) {
          response.show_data.forEach((row, index) => {
            const qrCode = row.qr_code || '-';
            const qrImg = (qrCode && qrCode !== '-') ?
              '<img src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&data=' + encodeURIComponent(qrCode) + '" class="img-thumbnail" style="max-width:60px">' :
              '-';

            // Avatar
            const avatar = (row.avatar && row.avatar !== '-') ?
              '<?= base_url("uploads/avatar/") ?>' + row.avatar :
              '<?= base_url("assets_back/images/users/avatar-1.jpg") ?>';
            const avatarImg = '<img src="' + avatar + '" class="rounded-circle img-thumbnail" style="width:50px; height:50px; object-fit:cover;" alt="Foto">';

            // Tipe Gaji Badge
            const tipeGajiBadge = (row.tipe_gaji && row.tipe_gaji.toLowerCase() === 'bulanan') ?
              '<span class="badge bg-primary">' + row.tipe_gaji.toUpperCase() + '</span>' :
              '<span class="badge bg-success">' + (row.tipe_gaji || '-').toUpperCase() + '</span>';

            // Masa Kerja
            let masaKerja = '-';
            if (row.tanggal_masuk && row.tanggal_masuk !== '0000-00-00') {
              const masuk = new Date(row.tanggal_masuk);
              const now = new Date();
              let years = now.getFullYear() - masuk.getFullYear();
              let months = now.getMonth() - masuk.getMonth();
              if (months < 0) {
                years--;
                months += 12;
              }
              let mk = '';
              if (years > 0) mk += years + ' thn ';
              if (months > 0) mk += months + ' bln';
              masaKerja = mk.trim() || '< 1 bln';
            }

            const tr = '<tr>' +
              '<td class="text-center align-middle">' + (index + 1) + '</td>' +
              '<td class="text-center align-middle">' + avatarImg + '</td>' +
              '<td class="text-center align-middle">' + (row.nip || '-') + '</td>' +
              '<td class="align-middle"><strong>' + (row.nama || '-') + '</strong></td>' +
              '<td class="text-center align-middle">' + (row.jenis_kelamin || '-') + '</td>' +
              '<td class="text-center align-middle">' + (row.jabatan || '-') + '</td>' +
              '<td class="text-center align-middle"><small>' + masaKerja + '</small></td>' +
              '<td class="text-center align-middle">' + (row.whatsapp || '-') + '</td>' +
              '<td class="text-center align-middle">' + tipeGajiBadge + '</td>' +
              '<td class="text-center align-middle">' + qrImg + '</td>' +
              '<td class="text-center align-middle">' +
              '<div class="btn-group">' +
              '<button class="btn btn-sm btn-info" onclick="detail_data(' + row.id + ')" title="Detail">' +
              '<i class="ri-eye-line"></i>' +
              '</button>' +
              '<button class="btn btn-sm btn-warning" onclick="edit_data(' + row.id + ')" title="Edit">' +
              '<i class="ri-edit-line"></i>' +
              '</button>' +
              '<button class="btn btn-sm btn-danger" onclick="hapus_data(' + row.id + ')" title="Hapus">' +
              '<i class="ri-delete-bin-line"></i>' +
              '</button>' +
              '</div>' +
              '</td>' +
              '</tr>';
            rows.push(tr);
          });
        } else {
          rows.push('<tr><td colspan="10" class="text-center text-muted">Tidak ada data</td></tr>');
        }

        // Insert HTML into tbody
        const html = rows.join('');
        console.log('Total rows to insert:', rows.length);
        console.log('HTML length:', html.length);
        $('#show_data_karyawan').html(html);
        console.log('Tbody children:', $('#show_data_karyawan').children().length);

        // Initialize DataTable after DOM is updated
        setTimeout(function() {
          table = $('#datatable').DataTable({
            retrieve: true,
            order: [
              [1, 'asc']
            ],
            pageLength: 25,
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
          console.log('DataTable initialized');
        }, 100);
      },
      error: function(xhr, status, error) {
        console.error('Error loading data:', error);
        console.error('Status:', status);
        console.error('Response:', xhr.responseText);

        let errorMsg = 'Gagal memuat data karyawan';
        if (xhr.responseText) {
          try {
            const errData = JSON.parse(xhr.responseText);
            if (errData.error) errorMsg += ': ' + errData.error;
          } catch (e) {
            console.error('Response text:', xhr.responseText);
          }
        }

        Swal.fire('Error!', errorMsg, 'error');

        // Show empty data message
        $('#show_data_karyawan').html('<tr><td colspan="10" class="text-center text-danger">Error: ' + errorMsg + '</td></tr>');
      }
    });
  }

  function load_dropdown() {
    // Load data lokasi (jika ada)
    $.get('<?= site_url("back_karyawan/get_lokasi") ?>', function(data) {
      let options = '<option value="" disabled selected>-- Pilih Lokasi Kankor --</option>';
      data.forEach(item => {
        options += `<option value="${item.lokasi_id}">${item.nama_lokasi}</option>`;
      });
      $('#lokasi_id').html(options);
    }, 'json');

    // Load data jabatan dari master data tb_jabatan
    $.get('<?= site_url("Back_Karyawan/get_jabatan") ?>', function(data) {
      let options = '<option value="" disabled selected>-- Pilih Jabatan --</option>';
      if (data && data.length > 0) {
        data.forEach(item => {
          // Use jabatan name as value (not ID)
          options += `<option value="${item.jabatan}">${item.jabatan}</option>`;
        });
      }
      $('#jabatan').html(options);
    }, 'json').fail(function() {
      console.error('Gagal memuat data jabatan');
      $('#jabatan').html('<option value="" disabled selected>Gagal memuat data</option>');
    });
  }

  // Currency helpers: format number with dot thousand separator, parse from formatted string
  function formatRupiah(num) {
    if (num === null || num === undefined || num === '') return '0';
    // Parse as float first to handle decimal values from database
    num = parseFloat(num) || 0;
    // Round to integer
    num = Math.round(num);
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  function parseRupiah(str) {
    if (!str) return 0;
    // remove non-digits
    const digits = String(str).replace(/[^0-9]/g, '');
    return digits === '' ? 0 : parseInt(digits, 10);
  }

  // BPJS calculation: Total=10%, PT=7%, Karyawan=3% (info card only, input is manual)
  function hitungBPJS() {
    const gaji = parseInt($('#gaji_pokok').val()) || 0;
    const total = Math.round(gaji * 0.10);
    const pt = Math.round(gaji * 0.07);
    const kary = Math.round(gaji * 0.03);
    $('#bpjs_total_display').text('Rp ' + formatRupiah(total));
    $('#bpjs_pt_display').text('Rp ' + formatRupiah(pt));
    $('#bpjs_kary_display').text('Rp ' + formatRupiah(kary));
  }

  // Manual BPJS input handler
  $(document).on('input', '#bpjs_karyawan_display', function() {
    const raw = parseRupiah($(this).val());
    $(this).val('Rp ' + formatRupiah(raw));
    $('#potongan_bpjs').val(raw);
  });

  // format display input on typing
  $(document).on('input', '#gaji_pokok_display', function() {
    const raw = parseRupiah($(this).val());
    $(this).val('Rp ' + formatRupiah(raw));
    $('#gaji_pokok').val(raw);
    hitungBPJS();
  });

  // Open 'Tambah' modal and reset form
  function tambah_data() {
    $('#formKaryawan')[0].reset();
    $('[name="id"]').val('');
    $('[name="stat"]').val('add');
    $('#form-modal-karyawan-form .modal-title').text('Tambah Karyawan');
    // ensure gaji_pokok is reset without decimals
    $('#gaji_pokok').val('0');
    $('#gaji_pokok_display').val('Rp 0');
    hitungBPJS();
    $('#bpjs_karyawan_display').val('Rp 0');
    $('#potongan_bpjs').val(0);
    // Set default password for new entry
    $('#password').val('123456').attr('placeholder', 'Default: 123456');
    $('#passwordHint').show();
    // Reset date pickers to today
    var today = new Date().toISOString().slice(0, 10);
    if (document.querySelector('#tanggal_lahir') && document.querySelector('#tanggal_lahir')._flatpickr) {
      document.querySelector('#tanggal_lahir')._flatpickr.setDate(today);
    }
    if (document.querySelector('#tanggal_masuk') && document.querySelector('#tanggal_masuk')._flatpickr) {
      document.querySelector('#tanggal_masuk')._flatpickr.setDate(today);
    }
    // Clear avatar preview
    removeAvatarPreview();
    // Auto-fill NIP
    $('#nip').val('Memuat...').prop('readonly', true);
    $.getJSON('<?php echo base_url("Back_Karyawan/get_next_nip"); ?>', function(res) {
      if (res.status === 'success') {
        $('#nip').val(res.nip);
      } else {
        $('#nip').val('').prop('readonly', false);
      }
    }).fail(function() {
      $('#nip').val('').prop('readonly', false);
    });
    showModal('#form-modal-karyawan-form');
  }

  // Detail data function
  function detail_data(id) {
    $.ajax({
      url: '<?php echo base_url("Back_Karyawan/get_karyawan_by_id"); ?>',
      type: 'POST',
      data: {
        id: id
      },
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success' && response.data) {
          const d = response.data;

          // Foto/Avatar
          if (d.avatar && d.avatar !== '-') {
            $('#detail_foto').attr('src', '<?php echo base_url("uploads/avatar/"); ?>' + d.avatar);
          } else {
            $('#detail_foto').attr('src', '<?php echo base_url("assets_back/images/users/avatar-1.jpg"); ?>');
          }

          // QR Code
          if (d.qr_code && d.qr_code !== '-') {
            $('#detail_qr').html('<img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' + encodeURIComponent(d.qr_code) + '" class="img-thumbnail" alt="QR Code">');
          } else {
            $('#detail_qr').html('<span class="text-muted">-</span>');
          }

          // Data Pribadi
          $('#detail_nama').text(d.nama || '-');
          $('#detail_nip').text(d.nip || '-');
          $('#detail_email').text(d.email || '-');

          // Tempat Tanggal Lahir
          let ttl = '-';
          if (d.tempat_lahir || d.tanggal_lahir) {
            ttl = (d.tempat_lahir || '') + (d.tempat_lahir && d.tanggal_lahir ? ', ' : '') + (d.tanggal_lahir || '');
          }
          $('#detail_ttl').text(ttl);

          // Jenis Kelamin - support multiple formats
          console.log('Jenis Kelamin dari DB:', d.jenis_kelamin);
          let jenisKelamin = '-';
          if (d.jenis_kelamin) {
            const jk = d.jenis_kelamin.toString().toUpperCase();
            if (jk === 'L' || jk === 'LAKI-LAKI' || jk === 'LAKI') {
              jenisKelamin = 'Laki-laki';
            } else if (jk === 'P' || jk === 'PEREMPUAN' || jk === 'WANITA') {
              jenisKelamin = 'Perempuan';
            } else {
              jenisKelamin = d.jenis_kelamin; // Show original value if not recognized
            }
          }
          $('#detail_jenis_kelamin').text(jenisKelamin);
          $('#detail_jabatan').text(d.jabatan || '-');
          $('#detail_whatsapp').text(d.whatsapp || '-');
          $('#detail_alamat').text(d.alamat || '-');

          // Tanggal Masuk & Masa Kerja
          if (d.tanggal_masuk && d.tanggal_masuk !== '0000-00-00' && d.tanggal_masuk !== null) {
            $('#detail_tanggal_masuk').text(d.tanggal_masuk);
            var masuk = new Date(d.tanggal_masuk);
            var now = new Date();
            var years = now.getFullYear() - masuk.getFullYear();
            var months = now.getMonth() - masuk.getMonth();
            if (months < 0) {
              years--;
              months += 12;
            }
            var days = now.getDate() - masuk.getDate();
            if (days < 0) {
              months--;
              if (months < 0) {
                years--;
                months += 11;
              }
            }
            var masaKerja = '';
            if (years > 0) masaKerja += years + ' tahun ';
            if (months > 0) masaKerja += months + ' bulan';
            if (!masaKerja.trim()) masaKerja = '< 1 bulan';
            $('#detail_masa_kerja').text(masaKerja.trim());
          } else {
            $('#detail_tanggal_masuk').text('-');
            $('#detail_masa_kerja').text('-');
          }

          // Informasi Gaji
          $('#detail_tipe_gaji').text(d.tipe_gaji || '-');
          $('#detail_gaji_pokok').text('Rp ' + formatRupiah(d.gaji_pokok || 0));
          $('#detail_potongan_bpjs').text('Rp ' + formatRupiah(d.potongan_bpjs || 0));

          // Store ID for edit button
          $('#modal-detail-karyawan').data('current-id', id);

          showModal('#modal-detail-karyawan');
        } else {
          Swal.fire('Error!', response.message || 'Data tidak ditemukan', 'error');
        }
      },
      error: function(xhr, status, error) {
        console.error('Error:', error);
        Swal.fire('Error!', 'Gagal mengambil data karyawan', 'error');
      }
    });
  }

  // Close detail modal and open edit modal
  function closeDetailAndEdit() {
    const id = $('#modal-detail-karyawan').data('current-id');
    hideModal('#modal-detail-karyawan');
    setTimeout(function() {
      edit_data(id);
    }, 300);
  }

  // Form submit (tambah / update)
  $('#formKaryawan').on('submit', function(e) {
    e.preventDefault();

    const $btn = $('#formKaryawan').find('button[type="submit"]');
    $btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i>Menyimpan...');

    // ensure hidden gaji_pokok is synced from display before submit
    const display = $('#gaji_pokok_display').val();
    $('#gaji_pokok').val(parseRupiah(display));
    hitungBPJS();
    // sync manual BPJS input to hidden field
    $('#potongan_bpjs').val(parseRupiah($('#bpjs_karyawan_display').val()));

    // Use FormData to support file upload
    const formData = new FormData(this);

    $.ajax({
      url: '<?php echo base_url("Back_Karyawan/save_data"); ?>',
      type: 'POST',
      data: formData,
      dataType: 'json',
      processData: false, // Required for FormData
      contentType: false, // Required for FormData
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
          hideModal('#form-modal-karyawan-form');
          setTimeout(function() {
            location.reload();
          }, 1500);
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
      url: '<?php echo base_url("Back_Karyawan/get_karyawan_by_id"); ?>',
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

          Object.keys(data).forEach(key => {
            const $el = $('[name="' + key + '"]');
            if ($el.length) {
              // Skip file input fields (cannot be set programmatically)
              if ($el.attr('type') === 'file' || key === 'avatar') {
                return; // Skip this field
              }

              if (key === 'gaji_pokok') {
                const raw = parseFloat(data[key]) || 0;
                const intVal = Math.round(raw);
                $el.val(intVal);
                $('#gaji_pokok_display').val('Rp ' + formatRupiah(intVal));
                hitungBPJS();
              } else if (key === 'potongan_bpjs') {
                const raw = parseFloat(data[key]) || 0;
                const intVal = Math.round(raw);
                $el.val(intVal);
                $('#bpjs_karyawan_display').val('Rp ' + formatRupiah(intVal));
              } else if ((key === 'tanggal_lahir' || key === 'tanggal_masuk') && $el[0] && $el[0]._flatpickr) {
                $el[0]._flatpickr.setDate(data[key] || '', true, 'Y-m-d');
              } else {
                $el.val(data[key]);
              }
              if ($el.hasClass('select2-hidden-accessible')) $el.trigger('change');
            }
          });

          $('[name="password"]').val('').attr('placeholder', 'Kosongkan jika tidak diubah');
          $('#passwordHint').hide();

          // Show existing avatar preview if available
          if (data.avatar && data.avatar !== '-') {
            const avatarUrl = '<?php echo base_url("uploads/avatar/"); ?>' + data.avatar;
            $('#preview-avatar').attr('src', avatarUrl);
            $('#avatar-preview').show();
          } else {
            $('#preview-avatar').attr('src', '');
            $('#avatar-preview').hide();
          }

          $('#form-modal-karyawan-form .modal-title').text('Edit Karyawan');
          $('#nip').prop('readonly', false);
          showModal('#form-modal-karyawan-form');
        } else {
          Swal.fire('Error!', response.message || 'Data tidak ditemukan', 'error');
        }
      },
      error: function(xhr, status, error) {
        console.error('Error:', error);
        Swal.fire('Error!', 'Gagal mengambil data karyawan', 'error');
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
          url: '<?php echo base_url("Back_Karyawan/delete_data"); ?>',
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
              setTimeout(function() {
                location.reload();
              }, 1500);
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

  // Avatar / Foto preview handlers (supports old #foto and new #avatar)
  $(document).on('change', '#foto, #avatar', function(e) {
    const file = this.files && this.files[0];
    if (!file) return;
    const url = URL.createObjectURL(file);
    // prefer new preview ids
    if ($('#preview-avatar').length) {
      $('#preview-avatar').attr('src', url);
      $('#avatar-preview').show();
    }
    if ($('#preview-foto').length) {
      $('#preview-foto').attr('src', url);
      $('#foto-preview').show();
    }
  });

  function removeAvatarPreview() {
    if ($('#avatar').length) $('#avatar').val('');
    if ($('#preview-avatar').length) $('#preview-avatar').attr('src', '');
    if ($('#avatar-preview').length) $('#avatar-preview').hide();
    // keep old handlers for backward compatibility
    if ($('#foto').length) $('#foto').val('');
    if ($('#preview-foto').length) $('#preview-foto').attr('src', '');
    if ($('#foto-preview').length) $('#foto-preview').hide();
  }

  // ==================== TOGGLE STATUS AKTIF / RESIGN ====================

  function toggleStatus(id, checkbox) {
    const nama = $(checkbox).closest('tr').find('.nama-karyawan').text().trim() || 'karyawan ini';
    const willDeactivate = !checkbox.checked; // user unchecked = will set resign

    Swal.fire({
      title: willDeactivate ? 'Nonaktifkan Karyawan?' : 'Aktifkan Kembali?',
      html: willDeactivate ?
        '<b>' + nama + '</b> akan ditandai sebagai <b>Resign / Nonaktif</b>.<br>Data tetap tersimpan dan bisa diaktifkan kembali kapan saja.' :
        '<b>' + nama + '</b> akan diaktifkan kembali.',
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: willDeactivate ? '#dc2626' : '#16a34a',
      cancelButtonColor: '#6b7280',
      confirmButtonText: willDeactivate ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan',
      cancelButtonText: 'Batal'
    }).then(function(result) {
      if (result.isConfirmed) {
        $.ajax({
          url: '<?php echo base_url("Back_Karyawan/toggle_status"); ?>',
          type: 'POST',
          data: {
            id: id
          },
          dataType: 'json',
          success: function(response) {
            if (response.status === 'success') {
              const newStatus = response.new_status;
              const $tr = $(checkbox).closest('tr');

              // Update row visual
              if (newStatus === 'N') {
                $tr.addClass('row-resign').attr('data-status', 'nonaktif');
                $tr.find('.nama-karyawan').siblings('.badge-resign').remove();
                $tr.find('.nama-karyawan').after('<span class="badge-resign">RESIGN</span>');
              } else {
                $tr.removeClass('row-resign').attr('data-status', 'aktif');
                $tr.find('.badge-resign').remove();
              }

              // Sync checkbox state
              checkbox.checked = (newStatus === 'Y');
              $(checkbox).closest('label').attr('title', newStatus === 'Y' ?
                'Klik untuk nonaktifkan (Resign)' :
                'Klik untuk aktifkan kembali');

              // Re-apply current filter
              const activeTab = $('.filter-tab.active').data('filter') || 'semua';
              applyFilterKaryawan(activeTab);

              Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: response.message,
                timer: 1800,
                showConfirmButton: false
              });
            } else {
              // Revert checkbox
              checkbox.checked = !checkbox.checked;
              Swal.fire('Error!', response.message, 'error');
            }
          },
          error: function() {
            checkbox.checked = !checkbox.checked;
            Swal.fire('Error!', 'Gagal mengubah status karyawan', 'error');
          }
        });
      } else {
        // User cancelled — revert checkbox
        checkbox.checked = !checkbox.checked;
      }
    });
  }

  // ==================== FILTER TABS (Semua / Aktif / Nonaktif) ====================

  function filterKaryawan(filter, btn) {
    // Update active tab
    $('.filter-tab').removeClass('active');
    $(btn).addClass('active').data('filter', filter);
    applyFilterKaryawan(filter);
  }

  function applyFilterKaryawan(filter) {
    $('#datatable tbody tr').each(function() {
      const status = $(this).attr('data-status'); // 'aktif' | 'nonaktif'
      if (filter === 'semua') {
        $(this).show();
      } else if (filter === 'aktif') {
        $(this).toggle(status === 'aktif');
      } else if (filter === 'nonaktif') {
        $(this).toggle(status === 'nonaktif');
      }
    });
  }

  // Store filter on button for re-use
  $(document).ready(function() {
    $('.filter-tab').each(function() {
      $(this).data('filter', $(this).text().trim().toLowerCase() === 'semua' ? 'semua' :
        $(this).text().trim().toLowerCase() === 'aktif' ? 'aktif' : 'nonaktif');
    });
  });

  // ==================== IMPORT EXCEL FUNCTIONS ====================
  let importData = [];

  function openImportModal() {
    resetImport();
    showModal('#modal-import-karyawan');
  }

  function resetImport() {
    $('#formUploadExcel')[0].reset();
    $('#upload-section').show();
    $('#preview-section').hide();
    $('#btn-import').hide();
    $('#preview-tbody').empty();
    $('#warning-section').hide();
    importData = [];
  }

  // Handle upload & preview
  $('#formUploadExcel').on('submit', function(e) {
    e.preventDefault();

    const fileInput = $('#file_excel')[0];
    if (!fileInput.files || !fileInput.files[0]) {
      Swal.fire('Error!', 'Silakan pilih file terlebih dahulu', 'error');
      return;
    }

    const file = fileInput.files[0];
    const fileSize = file.size / 1024 / 1024; // MB

    if (fileSize > 2) {
      Swal.fire('Error!', 'Ukuran file maksimal 2MB', 'error');
      return;
    }

    const formData = new FormData();
    formData.append('file_excel', file);

    // Show loading
    Swal.fire({
      title: 'Memproses...',
      html: 'Membaca file Excel...',
      allowOutsideClick: false,
      onBeforeOpen: () => {
        Swal.showLoading();
      }
    });

    $.ajax({
      url: '<?php echo base_url("Back_Karyawan/preview_import"); ?>',
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      success: function(response) {
        Swal.close();

        if (response.status === 'success') {
          importData = response.data;
          displayPreview(response.data);
          $('#upload-section').hide();
          $('#preview-section').show();
          $('#btn-import').show();
          $('#total-rows').text(response.data.length);
        } else {
          Swal.fire('Error!', response.message || 'Gagal membaca file', 'error');
        }
      },
      error: function(xhr, status, error) {
        Swal.close();
        console.error('Error:', error);
        console.error('Status:', status);
        console.error('Response:', xhr.responseText);

        let errorMsg = 'Terjadi kesalahan saat upload file';
        if (xhr.responseText) {
          try {
            let resp = JSON.parse(xhr.responseText);
            errorMsg = resp.message || errorMsg;
          } catch (e) {
            errorMsg += ': ' + xhr.responseText.substring(0, 200);
          }
        }

        Swal.fire('Error!', errorMsg, 'error');
      }
    });
  });

  function displayPreview(data) {
    let html = '';
    let warnings = [];
    let hasError = false;

    data.forEach((row, index) => {
      let rowClass = 'row-success';
      let statusBadge = '<span class="badge bg-success">OK</span>';
      let rowWarnings = [];

      // Validasi required fields
      if (!row.nama || row.nama.trim() === '') {
        rowWarnings.push('Nama wajib diisi');
        rowClass = 'row-error';
        hasError = true;
      }

      if (!row.whatsapp || row.whatsapp.trim() === '') {
        rowWarnings.push('WhatsApp wajib diisi');
        rowClass = 'row-error';
        hasError = true;
      }

      // Validasi jenis kelamin
      if (row.jenis_kelamin && !['L', 'P', 'l', 'p'].includes(row.jenis_kelamin)) {
        rowWarnings.push('Jenis Kelamin harus L atau P');
        rowClass = 'row-warning';
      }

      // Validasi tipe gaji
      if (row.tipe_gaji && !['bulanan', 'harian', 'Bulanan', 'Harian'].includes(row.tipe_gaji)) {
        rowWarnings.push('Tipe Gaji harus bulanan atau harian');
        rowClass = 'row-warning';
      }

      if (rowWarnings.length > 0) {
        statusBadge = '<span class="badge bg-warning" title="' + rowWarnings.join(', ') + '">!</span>';
        warnings.push(`Baris ${index + 1}: ${rowWarnings.join(', ')}`);
      }

      html += `
        <tr class="${rowClass}">
          <td>${index + 1}</td>
          <td>${row.nama || '-'}</td>
          <td>${row.nip || '-'}</td>
          <td>${row.email || '-'}</td>
          <td>${row.tempat_lahir || '-'}</td>
          <td>${row.tanggal_lahir || '-'}</td>
          <td>${row.tanggal_masuk || '-'}</td>
          <td>${row.jenis_kelamin || '-'}</td>
          <td>${row.jabatan || '-'}</td>
          <td>${row.whatsapp || '-'}</td>
          <td>${row.alamat || '-'}</td>
          <td>${row.tipe_gaji || '-'}</td>
          <td class="text-end">${row.gaji_pokok ? 'Rp ' + formatRupiah(row.gaji_pokok) : '-'}</td>
          <td class="text-center">${statusBadge}</td>
        </tr>
      `;
    });

    $('#preview-tbody').html(html);

    if (warnings.length > 0) {
      let warningHtml = '';
      warnings.forEach(w => {
        warningHtml += `<li>${w}</li>`;
      });
      $('#warning-list').html(warningHtml);
      $('#warning-section').show();
    }

    if (hasError) {
      $('#btn-import').prop('disabled', true).html('<i class="ri-error-warning-line me-2"></i>Ada Error - Perbaiki Data');
    } else {
      $('#btn-import').prop('disabled', false).html('<i class="ri-download-line me-2"></i>Proses Import');
    }
  }

  function processImport() {
    if (importData.length === 0) {
      Swal.fire('Error!', 'Tidak ada data untuk diimport', 'error');
      return;
    }

    Swal.fire({
      title: 'Konfirmasi Import',
      html: `Anda akan mengimport <strong>${importData.length}</strong> data karyawan.<br>Lanjutkan?`,
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#28a745',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Ya, Import!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        // Show progress
        Swal.fire({
          title: 'Memproses Import...',
          html: 'Mohon tunggu, sedang menyimpan data...',
          allowOutsideClick: false,
          onBeforeOpen: () => {
            Swal.showLoading();
          }
        });

        $.ajax({
          url: '<?php echo base_url("Back_Karyawan/process_import"); ?>',
          type: 'POST',
          data: JSON.stringify({
            data: importData
          }),
          contentType: 'application/json',
          dataType: 'json',
          success: function(response) {
            Swal.close();

            if (response.status === 'success') {
              let errorDetail = '';
              if (response.errors && response.errors.length > 0) {
                errorDetail = '<div class="text-start mt-3" style="max-height: 200px; overflow-y: auto;"><strong>Detail Error:</strong><ul class="mb-0">';
                response.errors.forEach(function(err) {
                  errorDetail += '<li class="text-danger small">' + err + '</li>';
                });
                errorDetail += '</ul></div>';
              }

              Swal.fire({
                icon: response.failed > 0 ? 'warning' : 'success',
                title: response.failed > 0 ? 'Import Selesai dengan Error' : 'Berhasil!',
                html: `${response.message}<br><br>` +
                  `<strong>Berhasil:</strong> ${response.imported || 0}<br>` +
                  `<strong>Gagal:</strong> ${response.failed || 0}` +
                  errorDetail,
                width: '600px',
                showConfirmButton: true,
                confirmButtonText: 'OK'
              }).then(() => {
                hideModal('#modal-import-karyawan');
                location.reload();
              });
            } else {
              Swal.fire('Error!', response.message || 'Gagal import data', 'error');
            }
          },
          error: function(xhr, status, error) {
            Swal.close();
            console.error('Error:', error);
            console.error('Status:', status);
            console.error('Response:', xhr.responseText);

            let errorMsg = 'Terjadi kesalahan saat import data';
            if (xhr.responseText) {
              try {
                let resp = JSON.parse(xhr.responseText);
                errorMsg = resp.message || errorMsg;
              } catch (e) {
                errorMsg += ': ' + xhr.responseText.substring(0, 200);
              }
            }

            Swal.fire('Error!', errorMsg, 'error');
          }
        });
      }
    });
  }
</script>