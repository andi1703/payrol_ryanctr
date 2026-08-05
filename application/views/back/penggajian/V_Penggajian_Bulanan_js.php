<script>
  $(function() {
    'use strict';

    var BASE = '<?php echo base_url(); ?>';
    var BULAN_ID = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    var tahun = new Date().getFullYear();
    var bulan = new Date().getMonth() + 1; // 1-12
    var lastData = [];
    // cache: key = 'YYYY-MM', value = {data, summary}
    var cache = {};

    // ── Hapus var lama yang digantikan ────────────────────────────────────────
    // (dideklarasikan ulang di atas, baris ini kosong)

    // ── Format Helpers ────────────────────────────────────────────────────────

    function fmtRp(n) {
      var v = parseFloat(n) || 0;
      return 'Rp ' + Math.round(v).toLocaleString('id-ID');
    }

    function getPeriode() {
      return tahun + '-' + String(bulan).padStart(2, '0');
    }

    function fmtBulan(ym) {
      if (!ym) return '';
      var p = ym.split('-');
      return BULAN_ID[parseInt(p[1], 10)] + ' ' + p[0];
    }

    // ── UI State ─────────────────────────────────────────────────────────────

    // showEmpty: showBtn=true  → tampilkan tombol Buat Data Gaji
    //            showBtn=false → sembunyikan tombol (misal data memang kosong)
    function showLoading() {
      $('#loadingState').show();
      $('#emptyState').hide();
      $('#tableArea').hide();
      $('#summaryWrap').addClass('d-none');
      $('#toolbarWrap').addClass('d-none');
    }

    function showEmpty(msg, showBtn) {
      $('#loadingState').hide();
      $('#tableArea').hide();
      $('#summaryWrap').addClass('d-none');
      $('#toolbarWrap').addClass('d-none');
      $('#emptyState').show();
      if (msg) $('#emptyMsg').html(msg);
      if (showBtn === false) {
        $('#btnBuatData').hide();
      } else {
        $('#btnBuatData').show();
      }
    }

    function showTable() {
      $('#loadingState').hide();
      $('#emptyState').hide();
      $('#tableArea').show();
      $('#summaryWrap').removeClass('d-none');
      $('#toolbarWrap').removeClass('d-none');
    }

    // ── Render ────────────────────────────────────────────────────────────────

    function renderSummary(s) {
      $('#sumKaryawan').text(s.total_karyawan || lastData.length);
      $('#sumPendapatan').text(fmtRp(s.total_pendapatan || 0));
      $('#sumPotongan').text(fmtRp(s.total_potongan || 0));
      $('#sumBersih').text(fmtRp(s.total_gaji_bersih || 0));
    }

    function renderTable(list) {
      var tbody = $('#tbodyGaji').empty();
      var totPdp = 0,
        totPot = 0,
        totBrsih = 0;

      list.forEach(function(r, idx) {
        totPdp += parseFloat(r.total_pendapatan) || 0;
        totPot += parseFloat(r.total_potongan) || 0;
        totBrsih += parseFloat(r.gaji_bersih) || 0;

        var isSaved = r.id ? true : false;
        var statusBadge = isSaved ?
          (r.status === 'final' ?
            '<span class="badge-final">FINAL</span>' :
            '<span class="badge-draft">DRAFT</span>') :
          '<span class="badge-new">BARU</span>';

        var chkCell = isSaved ?
          '<input type="checkbox" class="chk-row" data-id="' + r.id + '" data-nama="' + escHtml(r.nama) + '">' :
          '';

        var aksiBtn = '';
        if (isSaved) {
          aksiBtn += '<button class="btn btn-outline-primary btn-aksi me-1 btn-detail-gaji" ' +
            'data-id="' + r.id + '" title="Detail Keuangan">' +
            '<i class="bx bx-file"></i></button>';
          aksiBtn += '<button class="btn btn-outline-success btn-aksi me-1 btn-wa" ' +
            'data-id="' + r.id + '" title="Kirim WhatsApp">' +
            '<i class="bx bxl-whatsapp"></i></button>';
          aksiBtn += '<a href="' + BASE + 'Back_Penggajian_Bulanan/print_slip/' + r.id + '" ' +
            'target="_blank" class="btn btn-outline-secondary btn-aksi" title="Print Slip">' +
            '<i class="bx bx-printer"></i></a>';
        } else {
          aksiBtn += '<span class="text-muted small"><i class="bx bx-info-circle me-1"></i>Simpan dulu</span>';
        }

        var row = '<tr data-idx="' + idx + '">' +
          '<td class="text-center">' + chkCell + '</td>' +
          '<td class="text-center text-muted">' + (idx + 1) + '</td>' +
          '<td>' +
          '<div class="td-nama">' + escHtml(r.nama) + '</div>' +
          '<div class="td-jab">' + escHtml(r.jabatan || '') + '</div>' +
          '</td>' +
          '<td class="text-end td-rp green">' + fmtRp(r.total_pendapatan) + '</td>' +
          '<td class="text-end td-rp red">' + fmtRp(r.total_potongan) + '</td>' +
          '<td class="text-end td-rp navy">' + fmtRp(r.gaji_bersih) + '</td>' +
          '<td class="text-center">' + statusBadge + '</td>' +
          '<td class="text-center">' + aksiBtn + '</td>' +
          '</tr>';

        tbody.append(row);
      });

      $('#footPendapatan').html('<span class="text-success">' + fmtRp(totPdp) + '</span>');
      $('#footPotongan').html('<span class="text-danger">' + fmtRp(totPot) + '</span>');
      $('#footBersih').html('<span class="fw-bold">' + fmtRp(totBrsih) + '</span>');

      // Reset checkbox state
      $('#chkAll').prop('checked', false);
      updateSelectionUI();
    }

    function escHtml(s) {
      return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    // ── Fetch Data ────────────────────────────────────────────────────────────

    function fetchData() {
      var periode = getPeriode();
      var jabatan = $('#inputJabatan').val();
      var cacheKey = periode + '|' + jabatan;

      showLoading();

      $.get(BASE + 'Back_Penggajian_Bulanan/api_get_data', {
          periode: periode,
          jabatan: jabatan
        })
        .done(function(res) {
          if (res.status !== 'success') {
            showEmpty(res.message || 'Gagal memuat data.');
            return;
          }
          lastData = res.data || [];
          if (lastData.length === 0) {
            showEmpty('Tidak ada karyawan aktif bergaji bulanan untuk periode ini.', false);
            return;
          }

          var summary = res.summary || {};
          if (!summary.total_karyawan) {
            var totPdp = 0,
              totPot = 0,
              totBrsih = 0;
            lastData.forEach(function(r) {
              totPdp += parseFloat(r.total_pendapatan) || 0;
              totPot += parseFloat(r.total_potongan) || 0;
              totBrsih += parseFloat(r.gaji_bersih) || 0;
            });
            summary = {
              total_karyawan: lastData.length,
              total_pendapatan: totPdp,
              total_potongan: totPot,
              total_gaji_bersih: totBrsih,
            };
          }

          renderSummary(summary);
          renderTable(lastData);
          showTable();

          var savedCount = lastData.filter(function(r) {
            return r.id;
          }).length;
          if (savedCount < lastData.length) {
            $('#infoSaved').html('<i class="bx bx-info-circle text-warning me-1"></i>' +
              (lastData.length - savedCount) + ' data belum disimpan. Klik <strong>Simpan Semua</strong>.');
          } else {
            $('#infoSaved').html('<i class="bx bx-check-circle text-success me-1"></i>' +
              'Semua data sudah tersimpan untuk periode <strong>' + fmtBulan(periode) + '</strong>.');
          }
        })
        .fail(function() {
          showEmpty('Gagal terhubung ke server. Coba lagi.', false);
        });
    }

    // ── Simpan Semua ─────────────────────────────────────────────────────────

    $('#btnSimpanSemua').on('click', function() {
      if (!lastData.length) return;
      var periode = getPeriode();

      Swal.fire({
        title: 'Simpan Data Penggajian',
        html: 'Simpan data penggajian <strong>' + fmtBulan(periode) + '</strong> untuk semua karyawan?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#4a6cf7',
      }).then(function(result) {
        if (!result.isConfirmed) return;

        Swal.fire({
          title: 'Menyimpan...',
          allowOutsideClick: false,
          didOpen: function() {
            Swal.showLoading();
          }
        });

        $.ajax({
          url: BASE + 'Back_Penggajian_Bulanan/api_save_all',
          method: 'POST',
          contentType: 'application/json',
          data: JSON.stringify({
            periode: periode,
            rows: lastData
          }),
          dataType: 'json',
        }).done(function(res) {
          if (res.status === 'success') {
            Swal.fire('Berhasil!', res.message, 'success').then(function() {
              fetchData();
            });
          } else {
            Swal.fire('Gagal', res.message || 'Terjadi kesalahan.', 'error');
          }
        }).fail(function() {
          Swal.fire('Error', 'Gagal terhubung ke server.', 'error');
        });
      });
    });

    // ── Export Excel ──────────────────────────────────────────────────────────

    $('#btnExcel').on('click', function() {
      window.location.href = BASE + 'Back_Penggajian_Bulanan/export_excel/' + getPeriode();
    });

    // ── Checkbox: Select All ──────────────────────────────────────────────────

    $('#chkAll').on('change', function() {
      var checked = $(this).prop('checked');
      $('.chk-row').prop('checked', checked);
      updateSelectionUI();
    });

    $(document).on('change', '.chk-row', function() {
      var total = $('.chk-row').length;
      var selected = $('.chk-row:checked').length;
      $('#chkAll').prop('indeterminate', selected > 0 && selected < total);
      $('#chkAll').prop('checked', selected === total && total > 0);
      updateSelectionUI();
    });

    function updateSelectionUI() {
      var selected = $('.chk-row:checked').length;
      if (selected > 0) {
        $('#lblBtnWA').text('Kirim Terpilih (' + selected + ') Otomatis');
        $('#btnKirimWA').css({
          'background': '#059669'
        });
      } else {
        $('#lblBtnWA').text('Kirim Semua WA Otomatis');
        $('#btnKirimWA').css({
          'background': '#25d366'
        });
      }
    }

    // ── Bulk WA Engine ────────────────────────────────────────────────────────

    var _bwaQueue = []; // [{id, nama, wa_number}]
    var _bwaIdx = 0; // index antrian saat ini
    var _bwaMessages = {}; // cache pesan per id

    function openBulkWAModal(ids) {
      if (!ids || ids.length === 0) {
        Swal.fire('Perhatian', 'Tidak ada karyawan yang dipilih atau memiliki nomor WA.', 'warning');
        return;
      }
      _bwaQueue = ids;
      _bwaIdx = 0;
      _bwaMessages = {};

      // Render tabel antrian
      var html = '';
      ids.forEach(function(item, i) {
        html += '<tr id="bwa-row-' + item.id + '">' +
          '<td class="text-center text-muted ps-3" style="width:36px;">' + (i + 1) + '</td>' +
          '<td>' +
          '<div class="fw-bold" style="font-size:13px;">' + escHtml(item.nama) + '</div>' +
          '<div class="small text-muted">' + (item.wa || '-') + '</div>' +
          '</td>' +
          '<td class="text-center pe-3" id="bwa-status-' + item.id + '">' +
          '<span class="badge" style="background:#e5e7eb;color:#6b7280;font-size:10px;">Menunggu</span>' +
          '</td>' +
          '</tr>';
      });
      $('#tbodyBulkWA').html(html);
      $('#bwaProgBar').css('width', '0%');
      $('#bwaProgLabel').text('Siap dikirim. Klik "Mulai Kirim".');
      $('#bwaProgNum').text('0 / ' + ids.length);
      $('#btnBulkWAStart').show().prop('disabled', false)
        .html('<i class="bx bx-play me-1"></i>Mulai Kirim');
      $('#btnBulkWANext').hide();

      $('#modalBulkWA').modal('show');
    }

    function bwaLoadAndOpen(id) {
      if (_bwaMessages[id]) {
        bwaOpenCurrent();
        return;
      }
      $('#bwa-status-' + id).html(
        '<span class="badge" style="background:#fef9c3;color:#92400e;font-size:10px;">' +
        '<i class="bx bx-loader-alt bx-spin me-1"></i>Memuat</span>'
      );
      $.get(BASE + 'Back_Penggajian_Bulanan/api_wa_message/' + id)
        .done(function(res) {
          if (res.status === 'success') {
            _bwaMessages[id] = res;
            bwaOpenCurrent();
          } else {
            bwaMarkFailed(id, res.message || 'Gagal');
            bwaAdvance();
          }
        })
        .fail(function() {
          bwaMarkFailed(id, 'Server error');
          bwaAdvance();
        });
    }

    function bwaOpenCurrent() {
      var item = _bwaQueue[_bwaIdx];
      var res = _bwaMessages[item.id];
      if (!res || !res.wa_number) {
        bwaMarkFailed(item.id, 'No WA tidak valid');
        bwaAdvance();
        return;
      }

      // Update status → sedang kirim
      $('#bwa-status-' + item.id).html(
        '<span class="badge" style="background:#dcfce7;color:#166534;font-size:10px;">Membuka WA...</span>'
      );

      var url = 'https://wa.me/' + res.wa_number + '?text=' + encodeURIComponent(res.message);
      window.open(url, '_blank');

      // Mark sent
      $('#bwa-status-' + item.id).html(
        '<span class="badge" style="background:#bbf7d0;color:#14532d;font-size:10px;"><i class="bx bx-check me-1"></i>Terkirim</span>'
      );

      var done = _bwaIdx + 1;
      var total = _bwaQueue.length;
      $('#bwaProgBar').css('width', Math.round(done / total * 100) + '%');
      $('#bwaProgNum').text(done + ' / ' + total);

      if (done >= total) {
        $('#bwaProgLabel').text('Semua selesai! (' + total + ' karyawan)');
        $('#btnBulkWANext').hide();
        $('#btnBulkWAStart').show().prop('disabled', true)
          .html('<i class="bx bx-check me-1"></i>Selesai');
      } else {
        _bwaIdx++;
        $('#bwaProgLabel').text('Selesai ' + done + ' dari ' + total + '. Klik "Kirim Berikutnya".');
        $('#btnBulkWAStart').hide();
        $('#btnBulkWANext').show();
      }
    }

    function bwaMarkFailed(id, msg) {
      $('#bwa-status-' + id).html(
        '<span class="badge bg-danger" style="font-size:10px;" title="' + escHtml(msg) + '">Gagal</span>'
      );
    }

    function bwaAdvance() {
      _bwaIdx++;
      if (_bwaIdx < _bwaQueue.length) {
        var next = _bwaQueue[_bwaIdx];
        bwaLoadAndOpen(next.id);
      }
    }

    $('#btnBulkWAStart').on('click', function() {
      if (!_bwaQueue.length) return;
      $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Memuat...');
      bwaLoadAndOpen(_bwaQueue[_bwaIdx].id);
    });

    $('#btnBulkWANext').on('click', function() {
      $(this).prop('disabled', true);
      var item = _bwaQueue[_bwaIdx];
      bwaLoadAndOpen(item.id);
      setTimeout(function() {
        $('#btnBulkWANext').prop('disabled', false);
      }, 500);
    });

    $('#btnTutupBulkWA, #btnTutupBulkWA2').on('click', function() {
      $('#modalBulkWA').modal('hide');
    });

    // ── Helper: ambil IDs terpilih atau semua ────────────────────────────────

    function getSelectedIds() {
      var ids = [];
      $('.chk-row:checked').each(function() {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        var row = lastData.find(function(r) {
          return String(r.id) === String(id);
        });
        ids.push({
          id: id,
          nama: nama,
          wa: row ? (row.whatsapp || '') : ''
        });
      });
      return ids;
    }

    function getSemuaIds() {
      var ids = [];
      lastData.forEach(function(r) {
        if (r.id) ids.push({
          id: r.id,
          nama: r.nama,
          wa: r.whatsapp || ''
        });
      });
      return ids;
    }

    // ── Tombol Kirim WA Otomatis ──────────────────────────────────────────────

    $('#btnKirimWA').on('click', function() {
      var selected = $('.chk-row:checked').length;
      var ids;
      if (selected > 0) {
        ids = $('.chk-row:checked').map(function() {
          return $(this).data('id');
        }).get();
      } else {
        ids = lastData.filter(function(r) {
          return r.id;
        }).map(function(r) {
          return r.id;
        });
      }
      if (!ids.length) {
        Swal.fire('Perhatian', 'Belum ada data tersimpan untuk dikirim.', 'warning');
        return;
      }
      kirimAutoOtomatis(ids);
    });

    // ── Mode Otomatis: kirim berdasarkan mode setting ─────────────────────────

    function kirimAutoOtomatis(ids) {
      $.get(BASE + 'Back_Penggajian_Bulanan/api_wa_channel_config')
        .done(function(res) {
          var mode = (res && res.mode) ? res.mode : 'wa_service';

          if (mode === 'wa_api_token') {
            if (!res.is_ready) {
              Swal.fire({
                title: 'Token WA API Belum Lengkap',
                html: '<p class="mb-2">Mode kirim saat ini: <strong>Token WA API</strong>.</p>' +
                  '<p class="text-muted small mb-0">Silakan isi API URL dan token di menu Setting Token WA API terlebih dahulu.</p>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Buka Setting WA API',
                cancelButtonText: 'Tutup',
              }).then(function(r) {
                if (r.isConfirmed) window.open(BASE + 'Back_WaApiSetting', '_blank');
              });
              return;
            }

            Swal.fire({
              title: 'Kirim Otomatis via Token WA API?',
              html: '<p>Akan mengirim <strong>' + ids.length + '</strong> slip gaji ke WhatsApp karyawan menggunakan mode Token WA API.</p>' +
                '<p class="text-muted small mb-0">Proses berjalan di background, harap tunggu hingga selesai.</p>',
              icon: 'question',
              showCancelButton: true,
              confirmButtonText: '<i class="bx bxl-whatsapp me-1"></i>Ya, Kirim Sekarang',
              cancelButtonText: 'Batal',
              confirmButtonColor: '#25d366',
            }).then(function(r) {
              if (!r.isConfirmed) return;
              eksekusiAutoSend(ids);
            });
            return;
          }

          // Default: mode WA Service, cek status service dulu
          $.get(BASE + 'Back_Penggajian_Bulanan/api_wa_service_status')
            .done(function(statusRes) {
              if (!statusRes.is_ready) {
                Swal.fire({
                  title: 'WA Service Belum Aktif',
                  html: 'Status: <strong>' + (statusRes.status || 'offline') + '</strong><br>' +
                    '<p class="mt-2 mb-0 text-muted small">Jalankan <code>node server.js</code> di folder <code>wa-service</code> terlebih dahulu, ' +
                    'lalu scan QR code di halaman Setup WA.</p>',
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonText: 'Buka Setup WA',
                  cancelButtonText: 'Tutup',
                }).then(function(r) {
                  if (r.isConfirmed) window.open(BASE + 'Back_Penggajian_Bulanan/wa_setup', '_blank');
                });
                return;
              }

              Swal.fire({
                title: 'Kirim Otomatis via WA?',
                html: '<p>Akan mengirim <strong>' + ids.length + '</strong> slip gaji (teks + PDF) langsung ke WhatsApp karyawan.</p>' +
                  '<p class="text-muted small mb-0">Proses berjalan di background, harap tunggu hingga selesai.</p>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: '<i class="bx bxl-whatsapp me-1"></i>Ya, Kirim Sekarang',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#25d366',
              }).then(function(r) {
                if (!r.isConfirmed) return;
                eksekusiAutoSend(ids);
              });
            })
            .fail(function() {
              Swal.fire('WA Service Offline', 'Gagal menjangkau WA Service. Pastikan sudah dijalankan.', 'error');
            });
        })
        .fail(function() {
          Swal.fire('Setting WA Tidak Tersedia', 'Gagal membaca konfigurasi mode WA. Silakan coba lagi.', 'error');
        });
    }

    // Kirim satu per satu (per ID) — tidak timeout, progress real-time
    function eksekusiAutoSend(ids) {
      // Bangun tabel antrian
      var html = '';
      ids.forEach(function(id, i) {
        var rec = lastData.find(function(r) {
          return String(r.id) === String(id);
        });
        var nama = rec ? rec.nama : 'Karyawan #' + id;
        html += '<tr id="bwa-row-' + id + '">' +
          '<td class="text-center text-muted ps-3" style="width:36px;">' + (i + 1) + '</td>' +
          '<td><div class="fw-bold" style="font-size:13px;">' + escHtml(nama) + '</div></td>' +
          '<td class="text-center pe-3" id="bwa-status-' + id + '">' +
          '<span class="badge" style="background:#e5e7eb;color:#6b7280;font-size:10px;">Menunggu</span>' +
          '</td></tr>';
      });
      $('#tbodyBulkWA').html(html);
      $('#btnBulkWAStart').hide();
      $('#btnBulkWANext').hide();
      $('#bwaProgBar').css('width', '0%');
      $('#bwaProgLabel').text('Memulai pengiriman...');
      $('#bwaProgNum').text('0 / ' + ids.length);
      $('#modalBulkWA').modal('show');

      var done = 0;
      var gagal = 0;

      // Kirim satu per satu secara berurutan (recursive)
      function kirimSatu(index) {
        if (index >= ids.length) {
          // Selesai semua
          $('#bwaProgBar').css('width', '100%');
          $('#bwaProgLabel').text('✅ Selesai! Terkirim: ' + (done - gagal) + ', Gagal: ' + gagal);
          return;
        }

        var id = ids[index];
        $('#bwa-status-' + id).html(
          '<span class="badge" style="background:#fef9c3;color:#92400e;font-size:10px;">' +
          '<i class="bx bx-loader-alt bx-spin me-1"></i>Mengirim</span>'
        );
        $('#bwaProgLabel').text('Mengirim ' + (index + 1) + ' dari ' + ids.length + '...');

        $.ajax({
          url: BASE + 'Back_Penggajian_Bulanan/api_send_wa_auto/' + id,
          type: 'GET',
          timeout: 60000, // 60 detik per karyawan
          success: function(res) {
            done++;
            if (res.status === 'success') {
              $('#bwa-status-' + id).html(
                '<span class="badge" style="background:#bbf7d0;color:#14532d;font-size:10px;">✅ Terkirim</span>'
              );
            } else {
              gagal++;
              var errMsg = res.message || 'Gagal';
              $('#bwa-status-' + id).html(
                '<span class="badge" style="background:#fee2e2;color:#991b1b;font-size:10px;">❌ Gagal</span>' +
                '<br><small class="text-danger" style="font-size:10px;">' + escHtml(errMsg) + '</small>'
              );
            }
          },
          error: function(xhr, status) {
            done++;
            gagal++;
            var msg = status === 'timeout' ? 'Timeout' : 'Error';
            $('#bwa-status-' + id).html(
              '<span class="badge" style="background:#fee2e2;color:#991b1b;font-size:10px;">❌ ' + msg + '</span>'
            );
          },
          complete: function() {
            var pct = Math.round((done) / ids.length * 100);
            $('#bwaProgBar').css('width', pct + '%');
            $('#bwaProgNum').text(done + ' / ' + ids.length);
            // Jeda kecil antar pengiriman lalu lanjut ke berikutnya
            setTimeout(function() {
              kirimSatu(index + 1);
            }, 500);
          }
        });
      }

      kirimSatu(0);
    }

    // ── Tombol Detail Keuangan ────────────────────────────────────────────────

    $(document).on('click', '.btn-detail-gaji', function() {
      openDetailGaji($(this).data('id'));
    });

    // ── Kirim WA ──────────────────────────────────────────────────────────────

    $(document).on('click', '.btn-wa', function() {
      var id = $(this).data('id');
      $.get(BASE + 'Back_Penggajian_Bulanan/api_wa_message/' + id)
        .done(function(res) {
          if (res.status !== 'success') {
            Swal.fire('Error', res.message, 'error');
            return;
          }
          Swal.fire({
            title: 'Kirim ke WhatsApp',
            html: '<p class="mb-2">Pesan akan dikirim ke nomor: <strong>' + res.wa_number + '</strong></p>' +
              '<textarea class="form-control" id="waPreview" rows="10" style="font-size:12px;">' + res.message + '</textarea>',
            showCancelButton: true,
            confirmButtonText: '<i class="bx bxl-whatsapp me-1"></i>Buka WhatsApp',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#25d366',
            width: 600,
          }).then(function(result) {
            if (result.isConfirmed) {
              var msg = $('#waPreview').val();
              window.open('https://wa.me/' + res.wa_number + '?text=' + encodeURIComponent(msg), '_blank');
            }
          });
        })
        .fail(function() {
          Swal.fire('Error', 'Gagal mengambil data.', 'error');
        });
    });

    // ── Year Navigation ───────────────────────────────────────────────────────

    function updateYearLabel() {
      $('#labelTahun').text(tahun);
    }

    function resetAndFetch() {
      lastData = [];
      updateYearLabel();
      checkAndLoad();
    }

    $('#btnPrevYear').on('click', function() {
      tahun--;
      resetAndFetch();
    });

    $('#btnNextYear').on('click', function() {
      tahun++;
      resetAndFetch();
    });

    // ── Month Tab Click ───────────────────────────────────────────────────────

    $('#monthTabs').on('click', '.m-tab', function() {
      bulan = parseInt($(this).data('month'), 10);
      $('.m-tab').removeClass('active');
      $(this).addClass('active');
      lastData = [];
      checkAndLoad();
    });

    // ── Tombol Buat Data Gaji ─────────────────────────────────────────────────

    $('#btnBuatData').on('click', function() {
      fetchData();
    });

    // ── checkAndLoad: cek apakah bulan sudah punya data tersimpan ────────────────

    function checkAndLoad() {
      var periode = getPeriode();
      $('#loadingState').show();
      $('#emptyState').hide();
      $('#tableArea').hide();
      $('#summaryWrap').addClass('d-none');
      $('#toolbarWrap').addClass('d-none');

      $.get(BASE + 'Back_Penggajian_Bulanan/api_check_periode', {
          periode: periode
        })
        .done(function(res) {
          if (res.status === 'success' && res.count > 0) {
            // Sudah ada data tersimpan → langsung load
            fetchData();
          } else {
            // Belum ada data → tampilkan tombol
            showEmpty('Klik <strong>Buat Data Gaji</strong> untuk membuat data gaji bulan ini.');
          }
        })
        .fail(function() {
          showEmpty('Gagal terhubung ke server.', false);
        });
    }

    // ── Jabatan Change ────────────────────────────────────────────────────────

    $('#inputJabatan').on('change', function() {
      // Hanya re-fetch jika data sudah pernah dimuat
      if (lastData.length > 0 || $('#tableArea').is(':visible')) {
        fetchData();
      }
    });

    // ── Modal Detail Keuangan ─────────────────────────────────────────────────

    function fmtNum(n) {
      return Math.round(parseFloat(n) || 0).toLocaleString('id-ID');
    }

    function parseInp(sel) {
      return parseFloat($(sel).val().replace(/\./g, '').replace(',', '.')) || 0;
    }

    function recalcModal() {
      var pdp = parseInp('#mdgGajiPokok') + parseInp('#mdgLembur') +
        parseInp('#mdgThr') + parseInp('#mdgPdpLain');
      var pot = parseInp('#mdgBpjs') + parseInp('#mdgPoin') +
        parseInp('#mdgKasbon') + parseInp('#mdgPotLain');
      var bersih = pdp - pot;
      $('#mdgSumPdp').text('Rp ' + fmtNum(pdp));
      $('#mdgSumPot').text('Rp ' + fmtNum(pot));
      $('#mdgTotPdp').text('Rp ' + fmtNum(pdp));
      $('#mdgTotPot').text('Rp ' + fmtNum(pot));
      $('#mdgBersih').text('Rp ' + fmtNum(bersih));
    }

    // Format input saat user ketik (auto ribuan)
    $(document).on('input', '.inp-rp', function() {
      var raw = $(this).val().replace(/[^\d]/g, '');
      if (raw) $(this).val(parseInt(raw, 10).toLocaleString('id-ID'));
      recalcModal();
    });

    function openDetailGaji(id) {
      $('#mdgNama').text('Memuat...');
      $('#mdgSub').text('');
      $('#modalDetailGaji').modal('show');

      $.get(BASE + 'Back_Penggajian_Bulanan/api_get_by_id/' + id)
        .done(function(res) {
          if (res.status !== 'success') {
            alert('Gagal memuat data: ' + res.message);
            return;
          }
          var d = res.data;
          $('#mdgId').val(d.id);
          $('#mdgNama').text(d.nama || '-');
          $('#mdgSub').text((d.nip ? d.nip + '  ·  ' : '') + (d.jabatan || '') + '  ·  ' + fmtBulan(d.periode));

          // Isi field pendapatan
          $('#mdgGajiPokok').val(fmtNum(d.gaji_pokok));
          $('#mdgLembur').val(fmtNum(d.lembur));
          $('#mdgThr').val(fmtNum(d.thr));
          $('#mdgPdpLain').val(fmtNum(d.pendapatan_lain));

          // Isi field potongan
          $('#mdgBpjs').val(fmtNum(d.potongan_bpjs));
          $('#mdgPoin').val(fmtNum((parseFloat(d.potongan_poin) || 0) + (parseFloat(d.potongan_ijin_sakit) || 0)));
          $('#mdgKasbon').val(fmtNum(d.potongan_kasbon));
          $('#mdgPotLain').val(fmtNum(d.potongan_lain));

          // Catatan & status
          $('#mdgCatatan').val(d.catatan || '');
          $('#mdgStatus').val(d.status || 'draft');

          recalcModal();
        })
        .fail(function() {
          alert('Gagal menghubungi server.');
        });
    }

    $('#btnSimpanDetail').on('click', function() {
      var id = $('#mdgId').val();
      if (!id) return;
      var $btn = $(this);
      $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...');

      $.post(BASE + 'Back_Penggajian_Bulanan/api_update_inline/' + id, {
          gaji_pokok: parseInp('#mdgGajiPokok'),
          lembur: parseInp('#mdgLembur'),
          thr: parseInp('#mdgThr'),
          pendapatan_lain: parseInp('#mdgPdpLain'),
          potongan_bpjs: parseInp('#mdgBpjs'),
          potongan_poin: parseInp('#mdgPoin'),
          potongan_kasbon: parseInp('#mdgKasbon'),
          potongan_ijin_sakit: 0,
          potongan_lain: parseInp('#mdgPotLain'),
          catatan: $('#mdgCatatan').val(),
          status: $('#mdgStatus').val(),
        })
        .done(function(res) {
          $btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i>Simpan Perubahan');
          if (res.status === 'success') {
            Swal.fire({
              icon: 'success',
              title: 'Tersimpan!',
              text: res.message,
              timer: 1500,
              showConfirmButton: false
            });
            $('#modalDetailGaji').modal('hide');
            // Update baris di lastData & re-render
            var d = res.data;
            var idx = lastData.findIndex(function(r) {
              return String(r.id) === String(d.id);
            });
            if (idx !== -1) {
              lastData[idx] = $.extend(lastData[idx], d);
              renderTable(lastData);
              renderSummary({
                total_karyawan: lastData.length,
                total_pendapatan: lastData.reduce(function(s, r) {
                  return s + parseFloat(r.total_pendapatan || 0);
                }, 0),
                total_potongan: lastData.reduce(function(s, r) {
                  return s + parseFloat(r.total_potongan || 0);
                }, 0),
                total_gaji_bersih: lastData.reduce(function(s, r) {
                  return s + parseFloat(r.gaji_bersih || 0);
                }, 0),
              });
            } else {
              fetchData();
            }
          } else {
            Swal.fire('Gagal!', res.message, 'error');
          }
        })
        .fail(function() {
          $btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i>Simpan Perubahan');
          Swal.fire('Error!', 'Gagal menghubungi server.', 'error');
        });
    });

    // ── Init: cari bulan terakhir yang ada data, lalu aktifkan tab-nya ──────────

    function initToLastSavedMonth() {
      // Cek semua 12 bulan tahun ini sekaligus (12 request paralel)
      var requests = [];
      for (var m = 12; m >= 1; m--) {
        var p = tahun + '-' + String(m).padStart(2, '0');
        requests.push({
          bulan: m,
          periode: p
        });
      }

      // Buat semua request paralel
      var ajaxCalls = requests.map(function(r) {
        return $.get(BASE + 'Back_Penggajian_Bulanan/api_check_periode', {
            periode: r.periode
          })
          .then(function(res) {
              return {
                bulan: r.bulan,
                count: (res.status === 'success' ? res.count : 0)
              };
            },
            function() {
              return {
                bulan: r.bulan,
                count: 0
              };
            });
      });

      $.when.apply($, ajaxCalls).done(function() {
        // arguments = array of { bulan, count }, urutan sama dengan ajaxCalls (Des..Jan)
        var results = Array.prototype.slice.call(arguments);
        // Jika $.when dipanggil dengan 1 item, argumen tidak dibungkus array
        if (ajaxCalls.length === 1) results = [results];

        // Cari bulan tertinggi yang punya count > 0
        var lastSaved = 0;
        results.forEach(function(r) {
          if (r.count > 0 && r.bulan > lastSaved) lastSaved = r.bulan;
        });

        if (lastSaved > 0) {
          bulan = lastSaved;
        }
        // Aktifkan tab yang sesuai
        $('.m-tab').removeClass('active');
        $('.m-tab[data-month="' + bulan + '"]').addClass('active');
        updateYearLabel();
        checkAndLoad();
      });
    }

    initToLastSavedMonth();

    // ── WA Service Status Dot ─────────────────────────────────────────────
    function cekWaServiceDot() {
      $.ajax({
        url: BASE + 'Back_Penggajian_Bulanan/api_wa_service_status',
        type: 'GET',
        timeout: 3000,
        success: function(res) {
          if (res.is_ready) {
            $('#waServiceDot').css({
              background: '#25d366'
            }).attr('title', 'WA Terhubung');
            $('#btnWaService').attr('title', 'WA Service: Terhubung ✅');
          } else {
            $('#waServiceDot').css({
              background: '#f59e0b'
            }).attr('title', 'WA Belum Scan QR');
            $('#btnWaService').attr('title', 'WA Service: Belum scan QR ⚠️');
          }
        },
        error: function() {
          $('#waServiceDot').css({
            background: '#ef4444'
          }).attr('title', 'WA Service Mati');
          $('#btnWaService').attr('title', 'WA Service: Tidak berjalan ❌');
        }
      });
    }
    cekWaServiceDot();
    setInterval(cekWaServiceDot, 10000); // cek tiap 10 detik

  });
</script>