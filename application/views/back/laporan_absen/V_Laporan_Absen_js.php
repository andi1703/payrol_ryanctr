<script src="<?php echo base_url('assets_back/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js'); ?>"></script>
<script src="<?php echo base_url('assets_back/libs/bootstrap-datepicker/locales/bootstrap-datepicker.id.min.js'); ?>"></script>
<script>
  // Silence noisy console.log for this module while preserving console.warn/error
  if (typeof console !== 'undefined') {
    console._orig_log = console.log ? console.log.bind(console) : function() {};
    console.log = function() {};
  }

  var currentData = [];
  var dateRange = [];
  var karyawanList = [];
  var jabatanList = [];
  var nationalHolidays = []; // Store hari libur nasional dari DATABASE LOKAL (tb_hari_libur)
  var cutiBersamaList = []; // Store cuti bersama dari DATABASE LOKAL (tb_cuti_bersama)
  var tipMap = {};
  var tipIdx = 0;

  $(document).ready(function() {
    console.log('=== Laporan Absensi JS Loaded ===');
    console.log('jQuery version:', $.fn.jquery);
    console.log('Bootstrap:', typeof bootstrap !== 'undefined' ? 'Loaded' : 'NOT Loaded');

    // Check critical elements
    var criticalElements = ['#tanggalMulai', '#tanggalSelesai', '#filterKaryawan', '#filterJabatan', '#btnTampilkan', '#btnReset'];
    criticalElements.forEach(function(selector) {
      var el = $(selector);
      console.log(selector + ':', el.length > 0 ? 'FOUND' : 'NOT FOUND');
    });

    // Load initial data
    loadKaryawanList();
    loadJabatanList();
    loadNationalHolidays(new Date().getFullYear()); // Load hari libur nasional
    loadCutiBersama(new Date().getFullYear()); // Load cuti bersama

    // ===== Multi-Select Jabatan: Event Handlers =====
    // Toggle panel open/close when trigger is clicked
    $(document).on('click', '#jabatanMultiselectTrigger', function(e) {
      e.stopPropagation();
      var $panel = $('#jabatanMultiselectPanel');
      var $trigger = $('#jabatanMultiselectTrigger');
      $panel.toggleClass('open');
      $trigger.toggleClass('active');
      $('#jabatanChevron').toggleClass('bx-chevron-down bx-chevron-up');
    });

    // Close panel on outside click
    $(document).on('click', function(e) {
      if (!$(e.target).closest('#jabatanMultiselectWrapper').length) {
        $('#jabatanMultiselectPanel').removeClass('open');
        $('#jabatanMultiselectTrigger').removeClass('active');
        $('#jabatanChevron').removeClass('bx-chevron-up').addClass('bx-chevron-down');
      }
    });

    // Select All
    $(document).on('click', '#jabatanSelectAll', function(e) {
      e.preventDefault();
      e.stopPropagation();
      $('#jabatanCheckboxList input[type="checkbox"]').prop('checked', true);
      updateJabatanFilterValue();
    });

    // Clear All
    $(document).on('click', '#jabatanClearAll', function(e) {
      e.preventDefault();
      e.stopPropagation();
      $('#jabatanCheckboxList input[type="checkbox"]').prop('checked', false);
      updateJabatanFilterValue();
    });

    // Individual checkbox change
    $(document).on('change', '#jabatanCheckboxList input[type="checkbox"]', function() {
      updateJabatanFilterValue();
    });

    // Checkbox row cek
    $(document).on('change', '.cb-row', function() {
      var $tr = $(this).closest('tr');
      if ($(this).is(':checked')) {
        $tr.addClass('row-checked');
        $tr.find('td[style*="position:sticky"]').css('background', '#dcfce7');
      } else {
        $tr.removeClass('row-checked');
        $tr.find('td').each(function() {
          if ($(this).attr('style') && $(this).attr('style').indexOf('position:sticky') !== -1) {
            var isNama = $(this).attr('style').indexOf('left:64px') !== -1;
            $(this).css('background', isNama ? '#fff' : '#fafbfc');
          }
        });
      }
    });

    $(document).on('change', '.cb-select-all', function() {
      var $table = $(this).closest('table');
      var checked = $(this).is(':checked');
      $table.find('.cb-row').prop('checked', checked).trigger('change');
    });

    // Initialize Bootstrap tabs (for Bootstrap 4)
    console.log('Initializing tabs...');
    $('#gajiTabs a[data-toggle="tab"]').on('click', function(e) {
      e.preventDefault();
      var target = $(this).attr('href');
      console.log('Tab clicked:', $(this).attr('id'), 'Target:', target);

      // Remove active from all tabs
      $('#gajiTabs .nav-link').removeClass('active');
      $('.tab-content .tab-pane').removeClass('show active');

      // Add active to clicked tab
      $(this).addClass('active');
      $(target).addClass('show active');
    });

    // Init bootstrap-datepicker (format: dd/mm/yyyy)
    var sevenDaysAgo = new Date();
    sevenDaysAgo.setDate(sevenDaysAgo.getDate() - 7);
    $('#dpTanggalMulai').datepicker({
      format: 'dd/mm/yyyy',
      autoclose: true,
      todayHighlight: true,
      language: 'id',
      orientation: 'bottom auto',
      container: '.table-container'
    }).datepicker('setDate', sevenDaysAgo);
    $('#dpTanggalSelesai').datepicker({
      format: 'dd/mm/yyyy',
      autoclose: true,
      todayHighlight: true,
      language: 'id',
      orientation: 'bottom auto',
      container: '.table-container'
    }).datepicker('setDate', new Date());

    // Trigger tab show event for Bootstrap 4 compatibility
    $('#gajiTabs a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
      console.log('Tab shown:', $(this).attr('id'));
    });

    // Reset Filter
    $('#btnReset').on('click', function() {
      console.log('Reset filter clicked');
      var sevenDaysAgo = new Date();
      sevenDaysAgo.setDate(sevenDaysAgo.getDate() - 7);
      $('#dpTanggalMulai').datepicker('setDate', sevenDaysAgo);
      $('#dpTanggalSelesai').datepicker('setDate', new Date());
      $('#filterKaryawan').val('').trigger('change'); // Trigger change for Select2
      // Reset multi-select jabatan
      $('#jabatanCheckboxList input.jabatan-cb').prop('checked', false);
      $('#filterJabatan').val('');
      $('#jabatanTriggerLabel').text('- Semua Jabatan -');
      $('#jabatanSelectedCount').remove();
      $('#filterTipeGaji').val('');
      $('#summarySection').hide();
      $('#btnExportExcel').hide();
      $('#tableAbsensiHarian tbody, #tableAbsensiBulanan tbody').html('');
      $('#tableAbsensiHarian thead, #tableAbsensiBulanan thead').html('');
      currentData = [];
      dateRange = [];
    });

    // Tampilkan Data
    $('#btnTampilkan').on('click', function() {
      console.log('Tampilkan data clicked');
      loadData();
    });

    // Export Excel
    $('#btnExportExcel').on('click', function() {
      if (currentData.length === 0) {
        Swal.fire('Peringatan', 'Tidak ada data untuk diekspor!', 'warning');
        return;
      }

      var params = getFilterParams();
      params.export = 'excel';

      window.location.href = '<?php echo base_url("Back_Laporan_Absen/export_laporan"); ?>?' + $.param(params);
    });

    // Load karyawan list
    function loadKaryawanList() {
      console.log('Loading karyawan list...');
      $.getJSON('<?php echo base_url("Back_Karyawan/get_all"); ?>', function(data) {
        karyawanList = data;
        var options = '<option value="">Semua Karyawan</option>';
        data.forEach(function(k) {
          options += '<option value="' + k.id + '">' + k.nama + ' (' + k.nip + ')</option>';
        });
        $('#filterKaryawan').html(options);

        // Initialize Select2 for searchable dropdown
        $('#filterKaryawan').select2({
          placeholder: 'Pilih Karyawan',
          allowClear: true,
          width: '100%',
          theme: 'bootstrap-5',
          dropdownParent: $('.table-container')
        });

        console.log('Karyawan list loaded:', data.length, 'items');
      }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error('Failed to load karyawan list:', textStatus, errorThrown);
      });
    }

    // Load jabatan list
    function loadJabatanList() {
      console.log('Loading jabatan list...');
      $.getJSON('<?php echo base_url("Back_Jabatan/get_all"); ?>', function(data) {
        jabatanList = data;
        var html = '';
        data.forEach(function(j) {
          html += '<label class="jabatan-checkbox-item">' +
            '<input type="checkbox" class="jabatan-cb" value="' + $('<span>').text(j.nama_jabatan).html() + '" data-label="' + $('<span>').text(j.nama_jabatan).html() + '">' +
            '<span>' + $('<span>').text(j.nama_jabatan).html() + '</span>' +
            '</label>';
        });
        $('#jabatanCheckboxList').html(html);
        updateJabatanFilterValue();
        console.log('Jabatan list loaded:', data.length, 'items');
      }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error('Failed to load jabatan list:', textStatus, errorThrown);
      });
    }

    // Helper: update hidden #filterJabatan and trigger label
    function updateJabatanFilterValue() {
      var checked = [];
      var labels = [];
      $('#jabatanCheckboxList input.jabatan-cb:checked').each(function() {
        checked.push($(this).val());
        labels.push($(this).data('label'));
      });
      $('#filterJabatan').val(checked.join(','));
      var $label = $('#jabatanTriggerLabel');
      var $count = $('#jabatanTriggerLabel').siblings('.jabatan-trigger-count');
      if (checked.length === 0) {
        $label.text('- Semua Jabatan -');
        $('#jabatanTriggerLabel').next('.jabatan-trigger-count').remove();
      } else if (checked.length === 1) {
        $label.text(labels[0]);
        $('#jabatanTriggerLabel').next('.jabatan-trigger-count').remove();
      } else {
        $label.text(labels[0] + ', ...');
        if ($('#jabatanTriggerLabel').next('.jabatan-trigger-count').length === 0) {
          $('#jabatanTriggerLabel').after('<span class="jabatan-trigger-count" id="jabatanSelectedCount"></span>');
        }
        $('#jabatanSelectedCount').text('+' + (checked.length - 1));
      }
    }

    // Load National Holidays dari Database Lokal
    function loadNationalHolidays(year) {
      $.ajax({
        url: '<?php echo base_url("Back_HariLibur/get_by_year"); ?>',
        method: 'GET',
        data: {
          year: year
        },
        dataType: 'json',
        success: function(response) {
          if (response.status === 'success' && Array.isArray(response.data)) {
            nationalHolidays = response.data.filter(function(holiday) {
              return holiday.is_national_holiday === true;
            });

            var source = response.source === 'database' ? 'Database Lokal' : 'Eksternal';
            console.log('✅ Loaded ' + nationalHolidays.length + ' national holidays for ' + year + ' (Source: ' + source + ')');
            console.log('National Holidays:', nationalHolidays);
          } else {
            console.warn('⚠️ No holiday data available');
            nationalHolidays = [];
          }
        },
        error: function(xhr, status, error) {
          console.warn('⚠️ Failed to load national holidays:', error);
          console.log('Will continue with weekend detection only');
          nationalHolidays = [];
        }
      });
    }

    // Load Cuti Bersama dari Database Lokal
    function loadCutiBersama(year) {
      $.ajax({
        url: '<?php echo base_url("Back_CutiBersama/get_by_year"); ?>',
        method: 'GET',
        data: {
          year: year
        },
        dataType: 'json',
        success: function(response) {
          if (response.status === 'success' && Array.isArray(response.data)) {
            cutiBersamaList = response.data;
            console.log('✅ Loaded ' + cutiBersamaList.length + ' cuti bersama for ' + year);
            console.log('Cuti Bersama:', cutiBersamaList);
          } else {
            console.warn('⚠️ No cuti bersama data available');
            cutiBersamaList = [];
          }
        },
        error: function(xhr, status, error) {
          console.warn('⚠️ Failed to load cuti bersama:', error);
          cutiBersamaList = [];
        }
      });
    }

    // Check if date is national holiday
    function isNationalHoliday(dateString) {
      if (!nationalHolidays || nationalHolidays.length === 0) {
        return {
          isHoliday: false,
          name: ''
        };
      }

      var holiday = nationalHolidays.find(function(h) {
        return h.holiday_date === dateString;
      });

      if (holiday) {
        return {
          isHoliday: true,
          name: holiday.holiday_name,
          emoji: '🇮🇩',
          type: 'libur_nasional'
        };
      }

      return {
        isHoliday: false,
        name: ''
      };
    }

    // Check if date is cuti bersama
    function isCutiBersama(dateString) {
      if (!cutiBersamaList || cutiBersamaList.length === 0) {
        return {
          isCuti: false,
          name: ''
        };
      }

      var cuti = cutiBersamaList.find(function(c) {
        return dateString >= c.tanggal_mulai && dateString <= c.tanggal_selesai;
      });

      if (cuti) {
        return {
          isCuti: true,
          name: cuti.nama_cuti,
          emoji: '🏖️',
          type: 'cuti_bersama'
        };
      }

      return {
        isCuti: false,
        name: ''
      };
    }

    // Function to get filter parameters
    function getFilterParams() {
      var mulaiRaw = $('#tanggalMulai').val(); // dd/mm/yyyy
      var selesaiRaw = $('#tanggalSelesai').val();

      function toYMD(dmy) {
        if (!dmy) return '';
        var p = dmy.split('/');
        return p.length === 3 ? p[2] + '-' + p[1] + '-' + p[0] : '';
      }
      var params = {
        filter_type: 'periode',
        tanggal_mulai: toYMD(mulaiRaw),
        tanggal_selesai: toYMD(selesaiRaw)
      };

      // Tambahan filter karyawan dan jabatan
      var karyawanId = $('#filterKaryawan').val();
      var jabatanId = $('#filterJabatan').val();
      var tipeGaji = $('#filterTipeGaji').val();

      if (karyawanId) params.karyawan_id = karyawanId;
      if (jabatanId) params.jabatan_nama = jabatanId;
      if (tipeGaji) params.tipe_gaji = tipeGaji;

      return params;
    }

    // Function to load data
    function loadData() {
      var params = getFilterParams();
      console.log('Loading data with params:', params);

      // Validasi
      if (params.filter_type === 'harian' && !params.tanggal) {
        Swal.fire('Peringatan', 'Pilih tanggal terlebih dahulu!', 'warning');
        return;
      }
      if (params.filter_type === 'periode' && (!params.tanggal_mulai || !params.tanggal_selesai)) {
        Swal.fire('Peringatan', 'Pilih tanggal mulai dan selesai!', 'warning');
        return;
      }
      if (params.filter_type === 'bulanan' && (!params.bulan || !params.tahun)) {
        Swal.fire('Peringatan', 'Pilih bulan terlebih dahulu!', 'warning');
        return;
      }

      $.ajax({
        url: '<?php echo base_url("Back_Laporan_Absen/get_laporan_absensi"); ?>',
        type: 'GET',
        data: params,
        dataType: 'json',
        beforeSend: function() {
          $('#btnTampilkan').prop('disabled', true).html('<i class="bx bx-loader bx-spin"></i> Loading...');
        },
        success: function(response) {
          console.log('Response received:', response);

          if (response.status === 'success') {
            currentData = response.data;
            console.log('Total data received:', currentData.length);

            // Generate date range (always periode)
            var startDate = params.tanggal_mulai;
            var endDate = params.tanggal_selesai;

            dateRange = generateDateRange(startDate, endDate);
            console.log('Date range:', dateRange);

            // Separate data by tipe_gaji
            var tipeGajiFilter = params.tipe_gaji || '';
            var dataHarian = (tipeGajiFilter === 'bulanan') ? [] : currentData.filter(function(row) {
              return row.tipe_gaji === 'harian';
            });
            var dataBulanan = (tipeGajiFilter === 'harian') ? [] : currentData.filter(function(row) {
              return row.tipe_gaji === 'bulanan';
            });

            console.log('Data Harian:', dataHarian.length, 'rows');
            console.log('Data Bulanan:', dataBulanan.length, 'rows');

            // Debug: Show all unique karyawan
            var uniqueKaryawan = {};
            currentData.forEach(function(row) {
              var key = row.karyawan_id || row.nama_karyawan;
              if (!uniqueKaryawan[key]) {
                uniqueKaryawan[key] = {
                  nama: row.nama_karyawan,
                  tipe_gaji: row.tipe_gaji,
                  count: 0
                };
              }
              uniqueKaryawan[key].count++;
            });
            console.log('Unique Karyawan:', uniqueKaryawan);

            // Update tab labels with counts
            var uniqueHarian = {};
            var uniqueBulanan = {};
            dataHarian.forEach(function(row) {
              uniqueHarian[row.karyawan_id] = true;
            });
            dataBulanan.forEach(function(row) {
              uniqueBulanan[row.karyawan_id] = true;
            });

            $('#tab-harian').html('<i class="bx bx-calendar-check"></i> Gaji Harian <span class="badge bg-success ms-1">' + Object.keys(uniqueHarian).length + '</span>');
            $('#tab-bulanan').html('<i class="bx bx-calendar-week"></i> Gaji Bulanan <span class="badge bg-primary ms-1">' + Object.keys(uniqueBulanan).length + '</span>');

            // Build pivot tables and collect summary totals
            tipMap = {};
            tipIdx = 0; // reset tooltip map before each render
            var totalsHarian = buildPivotTable(dataHarian, dateRange, 'Harian');
            var totalsBulanan = buildPivotTable(dataBulanan, dateRange, 'Bulanan');

            // Combine sets for unique-employee stats
            var hadirSet = new Set();
            var telatSet = new Set();
            var izinSet = new Set();
            var alphaSet = new Set();
            var cutiSet = new Set();

            if (totalsHarian) {
              totalsHarian.hadirSet.forEach(function(id) {
                hadirSet.add(id);
              });
              totalsHarian.telatSet.forEach(function(id) {
                telatSet.add(id);
              });
              totalsHarian.izinSet.forEach(function(id) {
                izinSet.add(id);
              });
              totalsHarian.alphaSet.forEach(function(id) {
                alphaSet.add(id);
              });
              totalsHarian.cutiSet.forEach(function(id) {
                cutiSet.add(id);
              });
            }
            if (totalsBulanan) {
              totalsBulanan.hadirSet.forEach(function(id) {
                hadirSet.add(id);
              });
              totalsBulanan.telatSet.forEach(function(id) {
                telatSet.add(id);
              });
              totalsBulanan.izinSet.forEach(function(id) {
                izinSet.add(id);
              });
              totalsBulanan.alphaSet.forEach(function(id) {
                alphaSet.add(id);
              });
              totalsBulanan.cutiSet.forEach(function(id) {
                cutiSet.add(id);
              });
            }

            // OT occurrences: sum of both
            var otTotal = (totalsHarian ? totalsHarian.otCount : 0) + (totalsBulanan ? totalsBulanan.otCount : 0);

            // Update summary DOM
            $('#statHadir').text(hadirSet.size);
            $('#statTelat').text(telatSet.size);
            $('#statIzin').text(izinSet.size);
            $('#statAlpha').text(alphaSet.size);
            if ($('#statOT').length) $('#statOT').text(otTotal);
            if ($('#statCuti').length) $('#statCuti').text(cutiSet.size);
            $('#summarySection').fadeIn();
            $('#btnExportExcel').fadeIn(); // Show export button
            setTimeout(initRichTip, 50);

            // Show notification if one tab is empty
            if (Object.keys(uniqueHarian).length === 0 && Object.keys(uniqueBulanan).length > 0) {
              console.log('No data for Gaji Harian, switching to Gaji Bulanan tab');
              $('#tab-bulanan').tab('show').trigger('click');
            } else if (Object.keys(uniqueBulanan).length === 0 && Object.keys(uniqueHarian).length > 0) {
              console.log('No data for Gaji Bulanan, staying on Gaji Harian tab');
            }
          } else {
            Swal.fire('Error', response.message || 'Gagal memuat data', 'error');
          }
        },
        error: function(xhr, status, error) {
          console.error('AJAX Error:', xhr, status, error);
          Swal.fire('Error', 'Terjadi kesalahan: ' + error, 'error');
        },
        complete: function() {
          $('#btnTampilkan').prop('disabled', false).html('<i class="bx bx-search-alt"></i> Tampilkan');
        }
      });
    }

    // Generate date range array
    function generateDateRange(startDate, endDate) {
      var dates = [];
      var current = new Date(startDate);
      var end = new Date(endDate);

      while (current <= end) {
        dates.push(formatDateYMD(current));
        current.setDate(current.getDate() + 1);
      }

      return dates;
    }

    // Format date to YYYY-MM-DD
    function formatDateYMD(date) {
      var d = new Date(date),
        month = '' + (d.getMonth() + 1),
        day = '' + d.getDate(),
        year = d.getFullYear();

      if (month.length < 2) month = '0' + month;
      if (day.length < 2) day = '0' + day;

      return [year, month, day].join('-');
    }

    // Format date for display
    function formatDateDisplay(dateStr) {
      var parts = dateStr.split('-');
      return parts[2] + '/' + parts[1];
    }

    // Build pivot table (format baru sesuai gambar)
    /* Fix sticky header top offsets for multi-row thead */
    function fixStickyHeader(tableId) {
      // Run twice: once quick, once after guaranteed paint
      function doFix() {
        var table = document.querySelector('#tableAbsensi' + tableId);
        if (!table) return;
        var thead = table.querySelector('thead');
        if (!thead) return;
        var rows = thead.querySelectorAll('tr');
        var cumTop = 0;
        rows.forEach(function(row) {
          var h = row.getBoundingClientRect().height || row.offsetHeight || 28;
          row.querySelectorAll('th').forEach(function(th) {
            th.style.position = 'sticky';
            th.style.top = cumTop + 'px';
            // Preserve existing background; if none set, use header dark color
            if (!th.style.backgroundColor && !th.className.includes('bg-')) {
              th.style.backgroundColor = '#1a1a2e';
            }
            var curZ = parseInt(th.style.zIndex) || 0;
            if (curZ < 4) th.style.zIndex = '4';
          });
          cumTop += h;
        });
      }
      setTimeout(doFix, 30);
      setTimeout(doFix, 200);
    }

    function buildPivotTable(data, dates, tipeGaji) {
      console.log('=== buildPivotTable ===');
      console.log('Tipe Gaji:', tipeGaji);
      console.log('Total Data:', data.length);
      console.log('Dates:', dates);

      var tableId = tipeGaji; // 'Harian' or 'Bulanan'
      var headerSelector = '#tableHeader' + tableId;
      var bodySelector = '#tableBody' + tableId;

      // Group data by karyawan
      var groupedData = {};

      data.forEach(function(row) {
        var key = row.karyawan_id || row.nama_karyawan;
        if (!groupedData[key]) {
          groupedData[key] = {
            karyawan_id: row.karyawan_id,
            nip: row.nik || row.nip || '-',
            nama: row.nama_karyawan || '-',
            jabatan: row.jabatan || row.nama_jabatan || '-',
            status: row.status_karyawan || '-',
            gaji_pokok: parseFloat(row.gaji_pokok || 0),
            tipe_gaji: row.tipe_gaji || 'harian',
            records: {}
          };
        }

        // Store record by date and kategori
        if (row.tanggal) {
          if (!groupedData[key].records[row.tanggal]) {
            groupedData[key].records[row.tanggal] = {
              regular: null,
              backup: null,
              ot: null
            };
          }

          var kategori = (row.kategori_absen || 'normal').toLowerCase();
          if (kategori === 'backup') {
            groupedData[key].records[row.tanggal].backup = row;
          } else if (kategori === 'lembur' || kategori === 'overtime') {
            groupedData[key].records[row.tanggal].ot = row;
          } else {
            groupedData[key].records[row.tanggal].regular = row;
          }
        }
      });

      console.log('Grouped data keys:', Object.keys(groupedData));
      console.log('Grouped data:', groupedData);

      // ── Header: 3 rows, 3 cols per day (REG / BAK / OT) ──
      var firstDate = dates[0] ? new Date(dates[0]) : new Date();
      var weekNum = Math.ceil(firstDate.getDate() / 7);
      var monthName = firstDate.toLocaleString('id-ID', {
        month: 'long',
        year: 'numeric'
      });
      var totColspan = (tipeGaji === 'Harian') ? 4 : 5;
      var S = 'background:#5a6c7d;color:white;font-size:11px;font-weight:600;padding:6px 4px;';

      // Row 1
      var headerHtml = '<tr>';
      headerHtml += '<th rowspan="3" class="text-center align-middle" style="position:sticky;left:0;z-index:10;min-width:30px;' + S + '"><input type="checkbox" class="cb-select-all" title="Pilih Semua"></th>';
      headerHtml += '<th rowspan="3" class="text-center align-middle" style="position:sticky;left:30px;z-index:10;min-width:34px;' + S + '">No</th>';
      headerHtml += '<th rowspan="3" class="text-center align-middle" style="position:sticky;left:64px;z-index:10;min-width:190px;' + S + '">Nama Karyawan</th>';
      headerHtml += '<th colspan="' + (dates.length * 3) + '" class="text-center" style="background:#7c9cbf;color:white;font-size:11px;font-weight:600;padding:5px 4px;">' + monthName + ' &nbsp;|&nbsp; WEEK ' + weekNum + '</th>';
      headerHtml += '<th colspan="' + totColspan + '" class="text-center" style="background:#4b5563;color:white;font-size:11px;font-weight:600;padding:5px 4px;">TOTAL</th>';
      headerHtml += '</tr>';

      // Row 2: day headers (colspan=3 each)
      headerHtml += '<tr>';
      dates.forEach(function(date) {
        var d = new Date(date);
        var dow = d.getDay();
        var dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        var dayName = dayNames[dow];
        var dayDisp = String(d.getDate()).padStart(2, '0') + '/' + String(d.getMonth() + 1).padStart(2, '0');
        var hInfo = isNationalHoliday(date);
        var cInfo = isCutiBersama(date);
        var isWeekend = (dow === 0 || dow === 6);
        var isHol = isWeekend || hInfo.isHoliday || cInfo.isCuti;
        var bg = isHol ? '#ffb3ba' : '#a8c5dd';
        var tc = isHol ? '#8b1e2b' : '#1a3a52';
        var icon = hInfo.isHoliday ? ' 🇮🇩' : (isHol ? ' 🏖️' : '');
        headerHtml += '<th colspan="3" class="text-center" style="background:' + bg + ';color:' + tc + ';font-size:11px;font-weight:700;padding:5px 2px;border:1px solid rgba(0,0,0,.08);">' + dayName + ', ' + dayDisp + icon + '</th>';
      });
      // total summary row-2 labels span row2+3
      var totLbls = ['REG', 'TELAT', 'BAK', 'OT'];
      if (tipeGaji !== 'Harian') totLbls = ['REG', 'TELAT', 'BAK', 'CUTI', 'OT'];
      totLbls.forEach(function(l) {
        headerHtml += '<th rowspan="2" class="text-center align-middle" style="min-width:34px;background:#4b5563;color:white;font-size:10px;font-weight:700;padding:4px 2px;">' + l + '</th>';
      });
      headerHtml += '</tr>';

      // Row 3: REG / BAK / OT per day
      headerHtml += '<tr>';
      dates.forEach(function(date) {
        var d = new Date(date);
        var dow = d.getDay();
        var hInfo = isNationalHoliday(date);
        var cInfo = isCutiBersama(date);
        var isHol = (dow === 0 || dow === 6) || hInfo.isHoliday || cInfo.isCuti;
        var regBg = isHol ? '#ffe8ea' : '#e8f4f0';
        var regTc = isHol ? '#8b1e2b' : '#166534';
        var bakBg = isHol ? '#fff0f0' : '#fff9e6';
        var bakTc = isHol ? '#8b1e2b' : '#854d0e';
        var otBg = isHol ? '#ffe0e3' : '#dbeafe';
        var otTc = isHol ? '#8b1e2b' : '#1d4ed8';
        headerHtml += '<th class="text-center" style="min-width:50px;background:' + regBg + ';color:' + regTc + ';font-size:10px;font-weight:700;padding:3px 2px;border:1px solid rgba(0,0,0,.06);">REG</th>';
        headerHtml += '<th class="text-center" style="min-width:46px;background:' + bakBg + ';color:' + bakTc + ';font-size:10px;font-weight:700;padding:3px 2px;border:1px solid rgba(0,0,0,.06);">BAK</th>';
        headerHtml += '<th class="text-center" style="min-width:42px;background:' + otBg + ';color:' + otTc + ';font-size:10px;font-weight:700;padding:3px 2px;border:1px solid rgba(0,0,0,.06);">OT</th>';
      });
      headerHtml += '</tr>';
      $(headerSelector).html(headerHtml);

      // ── Body ──
      var hadirSet = new Set(),
        telatSet = new Set(),
        izinSet = new Set(),
        alphaSet = new Set(),
        cutiSet = new Set();
      var otCountTotal = 0;
      var bodyHtml = '';
      var no = 1;

      $.each(groupedData, function(key, karyawan) {
        bodyHtml += '<tr>';
        bodyHtml += '<td class="text-center" style="position:sticky;left:0;z-index:5;background:#fafbfc;padding:4px 2px;border-right:1px solid #dee2e6;"><input type="checkbox" class="cb-row"></td>';
        bodyHtml += '<td class="text-center" style="position:sticky;left:30px;z-index:5;background:#fafbfc;font-weight:600;color:#5a6c7d;font-size:11px;padding:4px 3px;border-right:1px solid #dee2e6;">' + no++ + '</td>';
        bodyHtml += '<td style="position:sticky;left:64px;z-index:5;background:#fff;border-right:2px solid #dee2e6;padding:4px 8px;line-height:1.3;"><div style="font-weight:600;color:#1e293b;font-size:12px;">' + karyawan.nama + '</div><div style="color:#6b7280;font-size:10px;">' + karyawan.jabatan + '</div></td>';

        var totHadir = 0,
          totAlfa = 0,
          totTelat = 0,
          totBak = 0,
          totOT = 0,
          totCuti = 0;

        dates.forEach(function(date) {
          var rec = karyawan.records[date] || {
            regular: null,
            backup: null,
            ot: null
          };
          var d = new Date(date);
          var dow = d.getDay();
          var hInfo = isNationalHoliday(date);
          var cInfo = isCutiBersama(date);
          var isHol = (dow === 0 || dow === 6) || hInfo.isHoliday || cInfo.isCuti;
          var today = new Date();
          today.setHours(0, 0, 0, 0);
          var cur = new Date(date);
          cur.setHours(0, 0, 0, 0);
          var isFut = cur > today;
          var dd2 = date.substr(8, 2) + '/' + date.substr(5, 2) + '/' + date.substr(0, 4);

          // helper: build one cell
          function makeCell(row, catLabel) {
            if (!row) {
              // auto ALFA on regular weekday
              if (catLabel === 'REG' && !isHol && !isFut && karyawan.status === 'Y') {
                totAlfa++;
                return '<td class="text-center" style="background:#ffb3ba;color:#8b1e2b;font-size:11px;font-weight:700;padding:4px 2px;border:1px solid rgba(0,0,0,.07);">ALFA</td>';
              }
              var empBg = isHol ? '#fff5f7' : '#f9fafb';
              return '<td style="background:' + empBg + ';border:1px solid rgba(0,0,0,.05);padding:4px 2px;"></td>';
            }
            var jm = formatTime(row.jam_scan_masuk) || '-';
            var jp = formatTime(row.jam_scan_pulang) || '-';
            var st = (row.status_kehadiran || '').toLowerCase();
            var dur = calculateWorkDuration(jm, jp);
            var bg2, tc2, label;
            if (catLabel === 'REG') {
              if (st === 'cuti') {
                bg2 = '#a8d8ea';
                tc2 = '#1e5f7a';
                label = 'CUTI';
                totCuti++;
              } else if (st === 'sakit') {
                bg2 = '#f0cfe6';
                tc2 = '#6a1f4a';
                label = 'SAKIT';
              } else if (st === 'izin') {
                bg2 = '#b8c5d6';
                tc2 = '#3a4a5c';
                label = 'IZIN';
              } else if (st === 'alpha') {
                bg2 = '#ffb3ba';
                tc2 = '#8b1e2b';
                label = 'ALFA';
                totAlfa++;
              } else if (st === 'telat') {
                bg2 = '#ffd89b';
                tc2 = '#7d4f01';
                label = '<div style="line-height:1.2;">' + jm + '<br><span style="font-size:9px;font-weight:800;color:#b45309;letter-spacing:.3px;">TELAT</span></div>';
                totHadir++;
                totTelat++;
              } else {
                bg2 = isHol ? '#d4edda' : '#a8dabc';
                tc2 = '#1e5631';
                label = jm;
                totHadir++;
              }
            } else if (catLabel === 'BAK') {
              bg2 = '#fff9e6';
              tc2 = '#854d0e';
              label = jm;
              totBak++;
            } else {
              bg2 = '#dbeafe';
              tc2 = '#1d4ed8';
              label = jm;
              totOT++;
            }
            // tooltip
            var tipRows = [
              ['Jam Masuk', jm],
              ['Jam Pulang', jp]
            ];
            if (dur) tipRows.push(['Total Kerja', dur.hours + 'j ' + (dur.minutes < 10 ? '0' : '') + dur.minutes + 'm']);
            if (row.durasi_keterlambatan > 0) tipRows.push(['Keterlambatan', '<span style="color:#fbbf24;">\u26a0 ' + row.durasi_keterlambatan + ' mnt</span>']);
            if (catLabel === 'REG' && row.keterangan) tipRows.push(['Keterangan', row.keterangan]);
            if (catLabel === 'REG' && row.jenis_cuti) tipRows.push(['Jenis Cuti', row.jenis_cuti]);
            if (catLabel === 'BAK' && row.nama_karyawan_diganti) tipRows.push(['Gantikan', row.nama_karyawan_diganti]);
            if (catLabel === 'BAK' && row.keterangan) tipRows.push(['Alasan', row.keterangan]);
            if (catLabel === 'OT' && row.keterangan) tipRows.push(['Keterangan', row.keterangan]);
            var tipKey = 'tip_' + tipIdx;
            tipMap[tipKey] = tipRows.map(function(r) {
              return '<div class="ttr"><span class="ttl">' + r[0] + '</span><span class="ttv">' + r[1] + '</span></div>';
            }).join('');
            tipIdx++;
            var ta = ' data-tip="' + tipKey + '" data-tipname="' + karyawan.nama + '" data-tipdate="' + dd2 + '"';
            return '<td class="text-center" style="background:' + bg2 + ';color:' + tc2 + ';font-size:11px;font-weight:700;padding:4px 2px;border:1px solid rgba(0,0,0,.07);cursor:pointer;"' + ta + '>' + label + '</td>';
          }

          bodyHtml += makeCell(rec.regular, 'REG');
          bodyHtml += makeCell(rec.backup, 'BAK');
          bodyHtml += makeCell(rec.ot, 'OT');
        });

        // totals
        bodyHtml += '<td class="text-center fw-bold" style="background:#e8f4f0;color:#166534;font-size:11px;">' + (totHadir > 0 ? totHadir : '-') + '</td>';
        bodyHtml += '<td class="text-center fw-bold" style="background:#ffb3ba;color:#8b1e2b;font-size:11px;">' + (totTelat > 0 ? totTelat : '-') + '</td>';
        bodyHtml += '<td class="text-center fw-bold" style="background:#fff9e6;color:#854d0e;font-size:11px;">' + (totBak > 0 ? totBak : '-') + '</td>';
        if (tipeGaji === 'Harian') {
          bodyHtml += '<td class="text-center fw-bold" style="background:#dbeafe;color:#1d4ed8;font-size:11px;">' + (totOT > 0 ? totOT : '-') + '</td>';
        } else {
          bodyHtml += '<td class="text-center fw-bold" style="background:#ede9fe;color:#4c1d95;font-size:11px;">' + (totCuti > 0 ? totCuti : '-') + '</td>';
          bodyHtml += '<td class="text-center fw-bold" style="background:#dbeafe;color:#1d4ed8;font-size:11px;">' + (totOT > 0 ? totOT : '-') + '</td>';
        }

        if (totHadir > 0) hadirSet.add(karyawan.karyawan_id || karyawan.nip || karyawan.nama);
        if (totTelat > 0) telatSet.add(karyawan.karyawan_id || karyawan.nip || karyawan.nama);
        if (totAlfa > 0) alphaSet.add(karyawan.karyawan_id || karyawan.nip || karyawan.nama);
        if (totCuti > 0) cutiSet.add(karyawan.karyawan_id || karyawan.nip || karyawan.nama);
        dates.forEach(function(dt) {
          var r = (karyawan.records[dt] || {}).regular;
          if (r) {
            var s = (r.status_kehadiran || '').toLowerCase();
            if (s === 'izin' || s === 'sakit') izinSet.add(karyawan.karyawan_id || karyawan.nip || karyawan.nama);
          }
        });
        otCountTotal += totOT;
        bodyHtml += '</tr>';
      });

      if (!bodyHtml) bodyHtml = '<tr><td colspan="100" class="text-center text-muted py-3">Tidak ada data</td></tr>';
      $(bodySelector).html(bodyHtml);
      fixStickyHeader(tableId);

      // Return totals for caller to aggregate across Harian/Bulanan
      return {
        hadirSet: hadirSet,
        telatSet: telatSet,
        izinSet: izinSet,
        alphaSet: alphaSet,
        cutiSet: cutiSet,
        otCount: otCountTotal
      };
    }

    // Calculate work duration in hours and minutes
    function calculateWorkDuration(jamMasuk, jamPulang) {
      if (!jamMasuk || !jamPulang || jamMasuk === '-' || jamPulang === '-') {
        return null;
      }

      try {
        // Parse time strings (format: HH:MM)
        var masukParts = jamMasuk.split(':');
        var pulangParts = jamPulang.split(':');

        if (masukParts.length < 2 || pulangParts.length < 2) {
          return null;
        }

        var masukMinutes = parseInt(masukParts[0]) * 60 + parseInt(masukParts[1]);
        var pulangMinutes = parseInt(pulangParts[0]) * 60 + parseInt(pulangParts[1]);

        // Handle case where pulang is next day (e.g., shift malam)
        var durationMinutes = pulangMinutes - masukMinutes;
        if (durationMinutes < 0) {
          durationMinutes += 24 * 60; // Add 24 hours
        }

        var hours = Math.floor(durationMinutes / 60);
        var minutes = durationMinutes % 60;

        return {
          hours: hours,
          minutes: minutes,
          totalMinutes: durationMinutes,
          formatted: hours + 'j ' + minutes + 'm'
        };
      } catch (e) {
        console.error('Error calculating duration:', e);
        return null;
      }
    }

    // Build cell content for each date-kategori combination
    function buildCellContent(record, kategori, isHoliday, employeeStatus, isFutureDate) {
      if (!record) {
        var bgColor = '';
        var displayText = '-';
        var textColor = '#ddd';

        if (isHoliday) {
          // Warna pink muda untuk weekend/libur nasional kosong
          if (kategori === 'regular') bgColor = '#fff5f7';
          else if (kategori === 'backup') bgColor = '#fffbfc';
          else if (kategori === 'ot') bgColor = '#fff5f7';
        } else {
          // Weekday kosong
          if (kategori === 'regular') {
            // Auto ALFA untuk karyawan aktif yang tidak scan regular di hari kerja
            // HANYA untuk tanggal hari ini atau sebelumnya (bukan masa depan)
            if (employeeStatus === 'Y' && !isFutureDate) {
              bgColor = '#ffb3ba'; // Background merah muda untuk ALFA
              textColor = '#8b1e2b'; // Text color merah gelap
              displayText = 'ALFA';
            } else {
              bgColor = '#f8fafb';
            }
          } else if (kategori === 'backup') {
            bgColor = '#fffef8';
          } else if (kategori === 'ot') {
            bgColor = '#f8fafb';
          }
        }

        var cellStyle = 'background: ' + bgColor + '; color: ' + textColor + '; border: 1px solid #f0f0f0; padding: 4px 3px;';
        cellStyle += ' font-size: 11px; font-weight: 500;';

        return '<td class="text-center" style="' + cellStyle + '">' + displayText + '</td>';
      }

      var status = (record.status_kehadiran || '').toLowerCase();
      var jamMasuk = formatTime(record.jam_scan_masuk) || '-';
      var jamPulang = formatTime(record.jam_scan_pulang) || '-';
      var workDuration = calculateWorkDuration(jamMasuk, jamPulang);

      var cellContent = '';
      var cellClass = '';
      var bgColor = '';
      var textColor = '';
      var statusText = '';

      if (status === 'hadir') {
        statusText = '';
        bgColor = isHoliday ? '#d4edda' : '#a8dabc';
        textColor = '#1e5631';
      } else if (status === 'telat') {
        statusText = '';
        bgColor = isHoliday ? '#ffcdd2' : '#ffb3ba';
        textColor = '#8b1e2b';
      } else if (status === 'alpha') {
        statusText = 'ALFA';
        bgColor = isHoliday ? '#ffc9ce' : '#ffb3ba';
        textColor = '#8b1e2b';
      } else if (status === 'cuti') {
        var jenisCuti = (record.jenis_cuti || '').toString().toLowerCase();
        if (jenisCuti === 'sakit') {
          statusText = 'CUTI (Sakit)';
          bgColor = isHoliday ? '#f6e6f0' : '#f0cfe6';
          textColor = '#6a1f4a';
        } else {
          statusText = 'CUTI (Tahunan)';
          bgColor = isHoliday ? '#c4e5ef' : '#a8d8ea';
          textColor = '#1e5f7a';
        }
      } else if (status === 'izin') {
        statusText = 'IZIN';
        bgColor = isHoliday ? '#d4dbe5' : '#b8c5d6';
        textColor = '#3a4a5c';
      } else {
        statusText = status ? status.toUpperCase() : 'Wajib';
        bgColor = isHoliday ? '#ffe8ea' : '#f0f0f0';
        textColor = isHoliday ? '#8b1e2b' : '#555';
      }

      if (kategori === 'ot') {
        statusText = '';
        bgColor = isHoliday ? '#c4d9ec' : '#a8c5dd';
        textColor = '#1e4d6b';
      }

      // Build ultra-compact time display
      var timeDisplay = jamMasuk;

      // Build rich tooltip HTML
      var tipRows = [];
      var tl = kategori === 'regular' ? 'Regular' : kategori === 'backup' ? 'Backup' : 'Overtime';
      tipRows.push(['Tipe', tl]);
      if (jamMasuk !== '-') tipRows.push(['Jam Masuk', jamMasuk]);
      if (jamPulang !== '-') tipRows.push(['Jam Pulang', jamPulang]);
      if (workDuration) tipRows.push(['Total Kerja', workDuration.hours + 'j ' + (workDuration.minutes < 10 ? '0' : '') + workDuration.minutes + 'm']);
      if (record.durasi_keterlambatan > 0) tipRows.push(['Keterlambatan', '<span style="color:#fbbf24;">⚠ ' + record.durasi_keterlambatan + ' menit</span>']);
      if (statusText && statusText !== '') tipRows.push(['Status', statusText]);
      var namaDiganti2 = (record.nama_karyawan_diganti || '').toString().trim();
      if (namaDiganti2) tipRows.push(['Menggantikan', namaDiganti2]);
      var alasanBackup = (record.alasan_backup || record.keterangan || '').toString().trim();
      if (kategori === 'backup' && alasanBackup) tipRows.push(['Alasan', alasanBackup]);
      var ketLembur = (record.keterangan || '').toString().trim();
      if (kategori === 'ot' && ketLembur) tipRows.push(['Keterangan', ketLembur]);
      if (record.jenis_cuti) tipRows.push(['Jenis Cuti', record.jenis_cuti]);

      var tipHtml = '';
      if (tipRows.length > 0) {
        tipHtml += tipRows.map(function(r) {
          return '<div class="ttr"><span class="ttl">' + r[0] + '</span><span class="ttv">' + r[1] + '</span></div>';
        }).join('');
      }

      var tipKey = '';
      if (tipHtml) {
        tipKey = 'tip_' + tipIdx;
        tipMap[tipKey] = tipHtml;
        tipIdx++;
      }

      var tipAttr = tipKey ? ' data-tip="' + tipKey + '" data-tipname="' + (record.nama_karyawan || '') + '" data-tipdate="' + (record.tanggal || '') + '"' : '';

      cellContent = '<td class="text-center" style="background: ' + bgColor + '; color: ' + textColor + '; font-size: 11px; font-weight: 700; cursor: pointer; border: 1px solid #e8e8e8; padding: 5px 3px; vertical-align: middle;"' + tipAttr + '>';
      if (statusText) {
        cellContent += '<div style="font-size: 10px; line-height: 1.3; font-weight: 700;">' + statusText + '</div>';
      } else {
        cellContent += '<div style="font-size: 11px; font-family: Consolas, Monaco, monospace; line-height: 1.3;">' + timeDisplay + '</div>';
      }
      cellContent += '</td>';

      return cellContent;
    }

    // ── Rich Tooltip ──────────────────────────────────────
    function initRichTip() {
      var $tip = $('#richTip');
      var $content = $('#richTipContent');
      if (!$tip.length) return;

      $(document).off('mouseenter.richtip', '[data-tip]')
        .on('mouseenter.richtip', '[data-tip]', function(e) {
          var key = $(this).attr('data-tip');
          var nama = $(this).attr('data-tipname') || '';
          var tgl = $(this).attr('data-tipdate') || '';
          var html = tipMap[key];
          if (!html) return;
          var header = '';
          if (nama || tgl) {
            var dd = tgl ? tgl.substr(8, 2) + '/' + tgl.substr(5, 2) + '/' + tgl.substr(0, 4) : '';
            header = '<div class="tth">' + nama + (dd ? ' &middot; ' + dd : '') + '</div>';
          }
          $content.html(header + html);
          $tip.css({
            display: 'block',
            left: (e.clientX + 8) + 'px',
            top: (e.clientY + 8) + 'px'
          });
        })
        .off('mousemove.richtip', '[data-tip]')
        .on('mousemove.richtip', '[data-tip]', function(e) {
          var vw = $(window).width(),
            tipW = $tip.outerWidth() + 20;
          var lx = e.clientX + 8;
          if (lx + tipW > vw) lx = e.clientX - tipW;
          $tip.css({
            left: lx + 'px',
            top: (e.clientY + 8) + 'px'
          });
        })
        .off('mouseleave.richtip', '[data-tip]')
        .on('mouseleave.richtip', '[data-tip]', function() {
          $tip.hide();
        });
    }
    // ─────────────────────────────────────────────────────────

    // Format rupiah
    function formatRupiah(angka) {
      if (!angka || angka === 0) return 'Rp0';
      var number_string = angka.toString().replace(/[^,\d]/g, ''),
        split = number_string.split(','),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

      if (ribuan) {
        var separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
      }

      rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
      return 'Rp' + rupiah;
    }

    // Update statistics
    function updateStatistics(data) {
      var hadir = 0,
        telat = 0,
        izin = 0,
        alpha = 0,
        ot = 0;

      data.forEach(function(row) {
        var status = (row.status_kehadiran || '').toLowerCase();
        if (status === 'hadir') hadir++;
        else if (status === 'telat') telat++;
        else if (status === 'izin' || status === 'sakit') izin++;
        else if (status === 'alpha') alpha++;
        else if (status === 'ot' || status === 'overtime') ot++;
      });

      $('#statHadir').text(hadir);
      $('#statTelat').text(telat);
      $('#statIzin').text(izin);
      $('#statAlpha').text(alpha);
      // Update OT count if element exists
      if ($('#statOT').length) {
        $('#statOT').text(ot);
      }
    }

    // Helper function to format time
    function formatTime(timeString) {
      if (!timeString) return '-';

      // If datetime format (2026-02-16 08:30:00)
      if (timeString.length > 8) {
        return timeString.substr(11, 5);
      }
      // If time only (08:30:00)
      return timeString.substr(0, 5);
    }
  });
</script>