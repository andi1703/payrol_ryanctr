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
      orientation: 'bottom auto'
    }).datepicker('setDate', sevenDaysAgo);
    $('#dpTanggalSelesai').datepicker({
      format: 'dd/mm/yyyy',
      autoclose: true,
      todayHighlight: true,
      language: 'id',
      orientation: 'bottom auto'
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
          theme: 'bootstrap-5'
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
            '<input type="checkbox" class="jabatan-cb" value="' + j.jabatan_id + '" data-label="' + $('<span>').text(j.nama_jabatan).html() + '">' +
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

      if (karyawanId) params.karyawan_id = karyawanId;
      if (jabatanId) params.jabatan_id = jabatanId;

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
            var dataHarian = currentData.filter(function(row) {
              return row.tipe_gaji === 'harian';
            });
            var dataBulanan = currentData.filter(function(row) {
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
          $('#btnTampilkan').prop('disabled', false).html('<i class="bx bx-search-alt"></i> Tampilkan Data');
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

      // Build header dengan format: Mon, 24 | Mon, 25 | etc
      var headerHtml = '<tr>';
      headerHtml += '<th rowspan="3" class="text-center align-middle" style="position: sticky; left: 0; z-index: 10; min-width: 40px; background: #5a6c7d; color: white; font-size: 11px; font-weight: 600;">No</th>';
      headerHtml += '<th rowspan="3" class="text-center align-middle" style="position: sticky; left: 40px; z-index: 10; min-width: 180px; background: #5a6c7d; color: white; font-size: 12px; font-weight: 600;">Nama Karyawan</th>';
      headerHtml += '<th rowspan="3" class="text-center align-middle" style="position: sticky; left: 220px; z-index: 10; min-width: 140px; white-space: nowrap; background: #5a6c7d; color: white; font-size: 12px; font-weight: 600;">Jabatan</th>';

      // Get week of month for header
      var firstDate = dates[0] ? new Date(dates[0]) : new Date();
      var weekNum = Math.ceil(firstDate.getDate() / 7);
      var monthName = firstDate.toLocaleString('id-ID', {
        month: 'long'
      });

      // Date columns
      headerHtml += '<th colspan="' + (dates.length * 3) + '" class="text-center" style="background: #7c9cbf; color: white; font-size: 12px; font-weight: 600;">' + monthName + ' (WEEK ' + weekNum + ')</th>';

      // Summary columns
      var keteranganColspan = (tipeGaji === 'Harian') ? 5 : 6;
      headerHtml += '<th colspan="' + keteranganColspan + '" class="text-center" style="background: #8e9aaf; color: white; font-weight: 600;">Keterangan</th>';
      headerHtml += '</tr>';

      // Row 2: Day names and dates
      headerHtml += '<tr>';
      dates.forEach(function(date) {
        var d = new Date(date);
        var dayOfWeek = d.getDay(); // 0 = Sunday, 6 = Saturday
        var dayName = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'][dayOfWeek];
        var dayNum = d.getDate();

        // Check libur nasional dan cuti bersama
        var holidayInfo = isNationalHoliday(date);
        var cutiInfo = isCutiBersama(date);

        // Warna merah untuk Sabtu, Minggu (Weekend), Libur Nasional, dan Cuti Bersama
        var isWeekend = (dayOfWeek === 0 || dayOfWeek === 6);
        var isHoliday = isWeekend || holidayInfo.isHoliday || cutiInfo.isCuti;

        var bgColor = isHoliday ? '#ffb3ba' : '#a8c5dd';
        var textColor = isHoliday ? '#8b1e2b' : '#2c3e50';
        var borderColor = isHoliday ? '#ff9199' : '#95b8d1';

        // Build display text
        var displayText = '<span style="font-size: 11px;">' + dayName + ', ' + dayNum + '</span>';

        // Icon: libur nasional = 🇮🇩, cuti bersama = 🏖️, weekend = 🏖️
        var holidayIcon = '';
        if (holidayInfo.isHoliday) {
          holidayIcon = ' 🇮🇩';
          // Perpendek nama libur untuk display
          var shortName = holidayInfo.name;
          // Potong jika terlalu panjang (max 40 karakter)
          if (shortName.length > 40) {
            shortName = shortName.substring(0, 37) + '...';
          }
          // Tampilkan nama libur nasional di bawah tanggal
          displayText += holidayIcon + '<br><span style="font-size: 10px; font-weight: 500; font-style: italic; line-height: 1.3;">"' + shortName + '"</span>';
        } else if (cutiInfo.isCuti) {
          holidayIcon = ' 🏖️';
          // Perpendek nama cuti untuk display
          var shortName = cutiInfo.name;
          if (shortName.length > 40) {
            shortName = shortName.substring(0, 37) + '...';
          }
          // Tampilkan nama cuti bersama di bawah tanggal
          displayText += holidayIcon + '<br><span style="font-size: 10px; font-weight: 500; font-style: italic; line-height: 1.3;">"' + shortName + '"</span>';
        } else if (isWeekend) {
          holidayIcon = ' 🏖️';
          displayText += holidayIcon;
        }

        headerHtml += '<th colspan="3" class="text-center" style="background: ' + bgColor + '; color: ' + textColor + '; border: 1px solid ' + borderColor + '; font-weight: 600; padding: 8px 4px; line-height: 1.3; vertical-align: middle;">' + displayText + '</th>';
      });

      // Summary headers
      headerHtml += '<th rowspan="2" class="text-center align-middle" style="background: #8e9aaf; color: white; font-size: 11px; font-weight: 600;">HADIR</th>';
      headerHtml += '<th rowspan="2" class="text-center align-middle" style="background: #8e9aaf; color: white; font-size: 11px; font-weight: 600;">ALFA</th>';
      headerHtml += '<th rowspan="2" class="text-center align-middle" style="background: #8e9aaf; color: white; font-size: 11px; font-weight: 600;">TELAT</th>';
      headerHtml += '<th rowspan="2" class="text-center align-middle" style="background: #8e9aaf; color: white; font-size: 11px; font-weight: 600;">BACKUP</th>';

      // Different column for Harian vs Bulanan
      if (tipeGaji === 'Harian') {
        headerHtml += '<th rowspan="2" class="text-center align-middle" style="background: #8e9aaf; color: white; min-width: 11px; font-size: 11px; font-weight: 600;">OT</th>';
      } else {
        headerHtml += '<th rowspan="2" class="text-center align-middle" style="background: #8e9aaf; color: white; font-size: 11px; font-weight: 600;">CUTI</th>';
        headerHtml += '<th rowspan="2" class="text-center align-middle" style="background: #8e9aaf; color: white; font-size: 11px; font-weight: 600;">OT</th>';
      }
      headerHtml += '</tr>';

      // Row 3: REGULAR, BACKUP, OT sub-columns
      headerHtml += '<tr>';
      dates.forEach(function(date) {
        var d = new Date(date);
        var dayOfWeek = d.getDay();
        var holidayInfo = isNationalHoliday(date);
        var cutiInfo = isCutiBersama(date);
        var isWeekend = (dayOfWeek === 0 || dayOfWeek === 6);
        var isHoliday = isWeekend || holidayInfo.isHoliday || cutiInfo.isCuti;

        // Warna berbeda untuk weekend dan libur nasional
        if (isHoliday) {
          headerHtml += '<th class="text-center" style="min-width: 100px; background: #ffe8ea; color: #8b1e2b; font-weight: 600; font-size: 11px; border: 1px solid #ffcfd3;">REGULAR</th>';
          headerHtml += '<th class="text-center" style="min-width: 90px; background: #fff0f0; color: #8b1e2b; font-weight: 600; font-size: 11px; border: 1px solid #ffd8db;">BACKUP</th>';
          headerHtml += '<th class="text-center" style="min-width: 70px; background: #ffe0e3; color: #8b1e2b; font-weight: 600; font-size: 11px; border: 1px solid #ffc5ca;">OT</th>';
        } else {
          headerHtml += '<th class="text-center" style="min-width: 100px; background: #e8f4f0; color: #2d6a4f; font-weight: 600; font-size: 11px; border: 1px solid #d4e9e2;">REGULAR</th>';
          headerHtml += '<th class="text-center" style="min-width: 90px; background: #fff9e6; color: #7d6608; font-weight: 600; font-size: 11px; border: 1px solid #f5ebc7;">BACKUP</th>';
          headerHtml += '<th class="text-center" style="min-width: 70px; background: #e8f1fa; color: #1e5288; font-weight: 600; font-size: 11px; border: 1px solid #cfe0f0;">OT</th>';
        }
      });
      headerHtml += '</tr>';

      $(headerSelector).html(headerHtml);

      // Prepare totals containers for this pivot
      var hadirSet = new Set();
      var telatSet = new Set();
      var izinSet = new Set();
      var alphaSet = new Set();
      var cutiSet = new Set();
      var otCountTotal = 0;

      // Build body
      var bodyHtml = '';
      var no = 1;

      $.each(groupedData, function(key, karyawan) {
        bodyHtml += '<tr>';
        bodyHtml += '<td class="text-center" style="position: sticky; left: 0; z-index: 5; background: #fafbfc; font-weight: 600; color: #5a6c7d; border-right: 1px solid #dee2e6;">' + no++ + '</td>';
        bodyHtml += '<td style="position: sticky; left: 40px; z-index: 5; background: #fff; font-weight: 600; color: #2c3e50; font-size: 13px; border-right: 1px solid #dee2e6;">' + karyawan.nama + '</td>';
        bodyHtml += '<td style="position: sticky; left: 220px; z-index: 5; background: #fff; color: #5a6c7d; font-size: 13px; white-space: nowrap; border-right: 1px solid #dee2e6;">' + karyawan.jabatan + '</td>';

        // Date columns
        var totalHadir = 0;
        var totalAlfa = 0;
        var totalTelat = 0;
        var totalBackup = 0;
        var totalOT = 0;
        var totalCuti = 0;
        var totalGajiHarian = 0;

        dates.forEach(function(date) {
          var dayRecords = karyawan.records[date] || {
            regular: null,
            backup: null,
            ot: null
          };

          // Check if weekend, national holiday, or cuti bersama
          var d = new Date(date);
          var holidayInfo = isNationalHoliday(date);
          var cutiInfo = isCutiBersama(date);
          var isWeekend = (d.getDay() === 0 || d.getDay() === 6);
          var isHoliday = isWeekend || holidayInfo.isHoliday || cutiInfo.isCuti;

          // Check if future date (don't mark as ALFA for future dates)
          var today = new Date();
          today.setHours(0, 0, 0, 0);
          var currentDate = new Date(date);
          currentDate.setHours(0, 0, 0, 0);
          var isFutureDate = currentDate > today;

          // REGULAR column
          bodyHtml += buildCellContent(dayRecords.regular, 'regular', isHoliday, karyawan.status, isFutureDate);
          if (dayRecords.regular) {
            var status = (dayRecords.regular.status_kehadiran || '').toLowerCase();
            if (status === 'hadir') totalHadir++;
            else if (status === 'telat') {
              totalHadir++;
              totalTelat++;
            } else if (status === 'alpha') totalAlfa++;
            else if (status === 'cuti') totalCuti++;

            // Calculate gaji harian
            if (status === 'hadir' || status === 'telat') {
              totalGajiHarian += karyawan.gaji_pokok;
            }
          } else {
            // Auto count ALFA untuk karyawan aktif di hari kerja tanpa scan
            // HANYA untuk tanggal hari ini atau sebelumnya (bukan masa depan)
            if (!isHoliday && karyawan.status === 'Y' && !isFutureDate) {
              totalAlfa++;
            }
          }

          // BACKUP column
          bodyHtml += buildCellContent(dayRecords.backup, 'backup', isHoliday, karyawan.status, isFutureDate);
          if (dayRecords.backup) {
            totalBackup++;
            totalGajiHarian += karyawan.gaji_pokok;
          }

          // OT column
          bodyHtml += buildCellContent(dayRecords.ot, 'ot', isHoliday, karyawan.status, isFutureDate);
          if (dayRecords.ot) {
            totalOT++;
          }
        });

        // Summary columns
        bodyHtml += '<td class="text-center fw-bold" style="background: #e8f4f0; color: #2d6a4f;">' + (totalHadir > 0 ? totalHadir : '-') + '</td>';
        bodyHtml += '<td class="text-center fw-bold" style="background: #ffe8ea; color: #8b1e2b;">' + (totalAlfa > 0 ? totalAlfa : '-') + '</td>';
        bodyHtml += '<td class="text-center fw-bold" style="background: #fff9e6; color: #7d6608;">' + (totalTelat > 0 ? totalTelat : '-') + '</td>';
        bodyHtml += '<td class="text-center fw-bold" style="background: #fff9e6; color: #7d6608;">' + (totalBackup > 0 ? totalBackup : '-') + '</td>';

        // Different column for Harian vs Bulanan
        if (tipeGaji === 'Harian') {
          bodyHtml += '<td class="text-center fw-bold" style="background: #e8f1fa; color: #1e5288;">' + (totalOT > 0 ? totalOT : '-') + '</td>';
        } else {
          bodyHtml += '<td class="text-center fw-bold" style="background: #e6f4f7; color: #1e5f7a;">' + (totalCuti > 0 ? totalCuti : '-') + '</td>';
          bodyHtml += '<td class="text-center fw-bold" style="background: #ede9f7; color: #4a2d8a;">' + (totalOT > 0 ? totalOT : '-') + '</td>';
        }

        // Track per-employee flags for summary counts
        if (totalHadir > 0) hadirSet.add(karyawan.karyawan_id || karyawan.nip || karyawan.nama);
        if (totalTelat > 0) telatSet.add(karyawan.karyawan_id || karyawan.nip || karyawan.nama);
        if (totalAlfa > 0) alphaSet.add(karyawan.karyawan_id || karyawan.nip || karyawan.nama);
        if (totalCuti > 0) cutiSet.add(karyawan.karyawan_id || karyawan.nip || karyawan.nama);
        // Izin/sakit detection: check if any regular record has status 'izin' or 'sakit'
        var hadIzin = false;
        dates.forEach(function(date) {
          var rec = karyawan.records[date] || {
            regular: null,
            backup: null,
            ot: null
          };
          if (rec.regular) {
            var s = (rec.regular.status_kehadiran || '').toString().toLowerCase();
            if (s === 'izin' || s === 'sakit') hadIzin = true;
          }
        });
        if (hadIzin) izinSet.add(karyawan.karyawan_id || karyawan.nip || karyawan.nama);

        // accumulate OT count
        otCountTotal += totalOT;

        bodyHtml += '</tr>';
      });

      if (bodyHtml === '') {
        bodyHtml = '<tr><td colspan="100" class="text-center text-muted py-3">Tidak ada data karyawan dengan tipe gaji ' + tipeGaji.toLowerCase() + '</td></tr>';
      }

      $(bodySelector).html(bodyHtml);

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
        bgColor = isHoliday ? '#ffe4b3' : '#ffd89b';
        textColor = '#7d4f01';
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

      var tooltip = 'IN: ' + jamMasuk + ' | OUT: ' + jamPulang;
      // Include jenis cuti/sakit in tooltip when available
      if ((record.jenis_cuti || '').toString().trim() !== '') {
        tooltip += ' | Jenis: ' + record.jenis_cuti;
      }

      // Add work duration to tooltip
      if (workDuration) {
        tooltip += ' | Durasi: ' + workDuration.formatted;
      }

      if (record.durasi_keterlambatan > 0) {
        tooltip += ' | Telat: ' + record.durasi_keterlambatan + ' menit';
      }

      // Tambah info nama karyawan yang dibackup ke tooltip
      var namaDiganti = (record.nama_karyawan_diganti || '').toString().trim();
      if (kategori === 'backup' && namaDiganti !== '') {
        tooltip += ' | Backup untuk: ' + namaDiganti + '';
      }

      // Tambah keterangan lembur ke tooltip OT
      var keteranganLembur = (record.keterangan || '').toString().trim();
      if (kategori === 'ot' && keteranganLembur !== '') {
        tooltip += ' | Keterangan: ' + keteranganLembur;
      }

      // Build ultra-compact time display
      var timeDisplay = '';
      if (jamPulang !== '-') {
        timeDisplay = jamMasuk + '→' + jamPulang;
      } else {
        timeDisplay = jamMasuk;
      }

      // Format duration more compact
      var durationDisplay = '';
      if (workDuration) {
        durationDisplay = '<div style="font-size: 9.5px; opacity: 0.75; font-weight: 600; line-height: 1.2; margin-top: 2px;">⏱' + workDuration.hours + ':' + (workDuration.minutes < 10 ? '0' : '') + workDuration.minutes + '</div>';
      }

      // Label nama karyawan yang dibackup (tampil di cell)
      var backupInfoDisplay = '';
      if (kategori === 'backup' && namaDiganti !== '') {
        var shortName = namaDiganti.split(' ').slice(0, 2).join(' ');
        backupInfoDisplay = '<div style="font-size: 9px; margin-top: 2px; padding: 1px 3px; background: rgba(0,0,0,0.12); border-radius: 3px; line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 88px;" title="Backup untuk: ' + namaDiganti + ' (tidak hadir)">📋 ' + shortName + '</div>';
      }

      // Keterangan lembur inline di cell OT
      var otKeteranganDisplay = '';
      if (kategori === 'ot' && keteranganLembur !== '') {
        var shortKet = keteranganLembur.length > 18 ? keteranganLembur.substring(0, 16) + '…' : keteranganLembur;
        otKeteranganDisplay = '<div style="font-size: 9px; margin-top: 2px; padding: 1px 3px; background: rgba(0,0,0,0.12); border-radius: 3px; line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 88px;" title="' + keteranganLembur + '">📝 ' + shortKet + '</div>';
      }

      cellContent = '<td class="text-center" style="background: ' + bgColor + '; color: ' + textColor + '; font-size: 11px; font-weight: 600; cursor: pointer; border: 1px solid #e8e8e8; padding: 4px 3px; vertical-align: middle;" title="' + tooltip + '">';
      if (statusText) {
        cellContent += '<div style="font-size: 11px; line-height: 1.3; margin-bottom: 3px; font-weight: 700;">' + statusText + '</div>';
      }
      cellContent += '<div style="font-size: 10.5px; opacity: 0.9; font-weight: 600; line-height: 1.2; font-family: Consolas, Monaco, monospace;">' + timeDisplay + '</div>';
      cellContent += durationDisplay;
      cellContent += backupInfoDisplay;
      cellContent += otKeteranganDisplay;
      cellContent += '</td>';

      return cellContent;
    }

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