<script>
  // ─── Data dari PHP ────────────────────────────────────────────────────────
  var rolesData = <?php echo json_encode($roles); ?>;
  var karyawanData = <?php echo json_encode($karyawan_opsi); ?>;

  // ─── Helpers Modal (Bootstrap 4 / 5 compatible) ──────────────────────────
  function showModal(sel) {
    try {
      if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        var el = document.querySelector(sel);
        var inst = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
        inst.show();
        return;
      }
    } catch (e) {}
    if ($.fn.modal) $(sel).modal('show');
  }

  function hideModal(sel) {
    try {
      if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        var el = document.querySelector(sel);
        var inst = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
        inst.hide();
        return;
      }
    } catch (e) {}
    if ($.fn.modal) $(sel).modal('hide');
  }

  // ─── Inisialisasi DataTable ───────────────────────────────────────────────
  $(document).ready(function() {
    if ($.fn.DataTable) {
      $('#datatable').DataTable({
        order: [
          [2, 'asc']
        ],
        pageLength: 25,
        language: {
          search: "Cari:",
          lengthMenu: "Tampilkan _MENU_ data",
          emptyTable: "Belum ada akun administrator terdaftar",
          zeroRecords: "Data tidak ditemukan",
          info: "Menampilkan _START_–_END_ dari _TOTAL_ data",
          infoEmpty: "Tidak ada data",
          infoFiltered: "(difilter dari _MAX_ total)",
          paginate: {
            first: "Pertama",
            last: "Terakhir",
            next: "Selanjutnya",
            previous: "Sebelumnya"
          }
        }
      });
    }

    // Toggle password visibility
    $('#btn_toggle_pass').on('click', function() {
      var inp = $('#user_password');
      var ico = $('#ico_pass');
      if (inp.attr('type') === 'password') {
        inp.attr('type', 'text');
        ico.removeClass('ri-eye-line').addClass('ri-eye-off-line');
      } else {
        inp.attr('type', 'password');
        ico.removeClass('ri-eye-off-line').addClass('ri-eye-line');
      }
    });

    // Form submit
    $('#formUser').on('submit', function(e) {
      e.preventDefault();
      var mode = $('#user_mode').val();
      var url = mode === 'tambah' ?
        '<?php echo base_url("Back_User/tambah_proses"); ?>' :
        '<?php echo base_url("Back_User/edit_proses"); ?>';

      var btnSimpan = $('#btn_simpan_user');
      btnSimpan.prop('disabled', true).text('Menyimpan...');

      $.ajax({
        url: url,
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(res) {
          if (res.status === 'success') {
            hideModal('#modalUserForm');
            Swal.fire({
              icon: 'success',
              title: 'Berhasil!',
              text: res.message,
              confirmButtonColor: '#4f46e5',
              timer: 2000,
              timerProgressBar: true
            }).then(function() {
              location.reload();
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Gagal',
              html: res.message,
              confirmButtonColor: '#4f46e5'
            });
          }
        },
        error: function() {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan koneksi.',
            confirmButtonColor: '#4f46e5'
          });
        },
        complete: function() {
          btnSimpan.prop('disabled', false).text('Simpan');
        }
      });
    });
  });

  // ─── Isi dropdown Role ────────────────────────────────────────────────────
  function populateRoles(selectedId) {
    var $sel = $('#user_id_role').empty().append('<option value="">— Pilih Role —</option>');
    $.each(rolesData, function(i, r) {
      var opt = $('<option>').val(r.id_role).text(r.nama_role);
      if (selectedId && r.id_role == selectedId) opt.prop('selected', true);
      $sel.append(opt);
    });
  }

  // ─── Isi dropdown Karyawan (tambah) ──────────────────────────────────────
  function populateKaryawan() {
    var $sel = $('#user_id_karyawan').empty().append('<option value="">— Pilih Karyawan —</option>');
    $.each(karyawanData, function(i, k) {
      $sel.append($('<option>').val(k.id).text('[' + k.nip + '] ' + k.nama));
    });
  }

  // ─── Modal Tambah ─────────────────────────────────────────────────────────
  function tambah_user_modal() {
    // Reset form
    $('#formUser')[0].reset();
    $('#user_mode').val('tambah');
    $('#user_id_user').val('');
    $('#modalUserTitle').text('Tambah Akses Admin');

    // Tampilkan/sembunyikan baris yang tepat
    $('#row_karyawan').show();
    $('#row_nama_edit').hide();
    $('#row_status').hide();
    $('#lbl_password').html('Password <span class="text-danger">*</span>');
    $('#hint_password').text('Minimal 6 karakter.');
    $('#user_password').attr('required', true);

    populateKaryawan();
    populateRoles(null);
    showModal('#modalUserForm');
  }

  // ─── Modal Edit ───────────────────────────────────────────────────────────
  function edit_user_modal(id_user) {
    $.ajax({
      url: '<?php echo base_url("Back_User/get_detail_ajax"); ?>/' + id_user,
      type: 'GET',
      dataType: 'json',
      success: function(data) {
        if (!data || !data.id_user) {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Data tidak ditemukan.'
          });
          return;
        }
        // Set form values
        $('#user_mode').val('edit');
        $('#user_id_user').val(data.id_user);
        $('#modalUserTitle').text('Edit Akses Admin');

        // Sembunyikan dropdown karyawan, tampilkan nama readonly
        $('#row_karyawan').hide();
        $('#user_id_karyawan').removeAttr('required');
        $('#row_nama_edit').show();
        $('#user_nama_edit').val(data.nama);
        $('#row_status').show();

        $('#user_username').val(data.username);
        $('#user_password').val('').removeAttr('required');
        $('#lbl_password').html('Password Baru <small class="text-muted">(kosongkan jika tidak diubah)</small>');
        $('#hint_password').text('Kosongkan jika tidak ingin mengubah password.');

        populateRoles(data.id_role);
        $('#user_is_active').val(data.is_active);

        showModal('#modalUserForm');
      },
      error: function() {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Gagal memuat data user.'
        });
      }
    });
  }

  // ─── Hapus Admin ─────────────────────────────────────────────────────────
  function hapus_user_proses(id_user) {
    Swal.fire({
      title: 'Cabut Akses Admin?',
      text: 'Akun ini akan dihapus permanen dan tidak bisa login lagi.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc2626',
      cancelButtonColor: '#6b7280',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then(function(result) {
      if (result.isConfirmed) {
        $.ajax({
          url: '<?php echo base_url("Back_User/hapus_proses"); ?>/' + id_user,
          type: 'POST',
          dataType: 'json',
          success: function(res) {
            if (res.status === 'success') {
              Swal.fire({
                icon: 'success',
                title: 'Dihapus!',
                text: res.message,
                confirmButtonColor: '#4f46e5',
                timer: 2000,
                timerProgressBar: true
              }).then(function() {
                location.reload();
              });
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: res.message,
                confirmButtonColor: '#4f46e5'
              });
            }
          },
          error: function() {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'Terjadi kesalahan koneksi.',
              confirmButtonColor: '#4f46e5'
            });
          }
        });
      }
    });
  }
</script>